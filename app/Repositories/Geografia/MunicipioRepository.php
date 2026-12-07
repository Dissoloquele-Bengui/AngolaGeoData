<?php

namespace App\Repositories\Geografia;

use App\Contracts\Geografia\MunicipioRepositoryInterface;
use App\Models\Municipio;
use App\DTO\Geografia\Municipio\CreateMunicipioDTO;
use App\DTO\Geografia\Municipio\UpdateMunicipioDTO;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;


class MunicipioRepository implements MunicipioRepositoryInterface
{
    /**
     * Devolve todos os registos sem paginação.
     * Usado em selects, dropdowns e dependencies().
     */
    public function all(): Collection
    {
        return Municipio::query()
            ->with('provincia')
            ->orderBy('id', 'desc')
            ->get();
    }





    // ────────────────────────────────────────────────────────────
    // LEITURA
    // ────────────────────────────────────────────────────────────

    /**
     * Devolve registos paginados com filtros e pesquisa textual.
     * Usado nas listagens da API (index).
     *
     * $filters aceita qualquer chave de Filter{N}Request->validated():
     *   search, per_page, enums, FKs, datas (_from / _to).
     */
    public function paginate(int $perPage = 15, array $filters = []): LengthAwarePaginator
    {
        return $this->applyFilters(Municipio::query(), $filters)
            ->with('provincia')
            
            ->orderBy('id', 'desc')
            ->paginate($perPage);
    }

    /**
     * Encontra um registo pelo ID.
     * Devolve null se não existir.
     */
    public function findById(int $id): ?Municipio
    {
        return Municipio::query()
            ->with('provincia')
            ->find($id);
    }

    /**
     * Encontra um registo pelo ID ou lança ModelNotFoundException.
     */
    public function findOrFail(int $id): Municipio
    {
        return Municipio::query()
            ->with('provincia')
            ->findOrFail($id);
    }

    /**
     * Encontra um registo soft-deleted pelo ID ou lança ModelNotFoundException.
     * Usado nos métodos purge() e restore() do controller para autorização.
     */
    public function findTrashedOrFail(int $id): Municipio
    {
        return Municipio::withTrashed()->findOrFail($id);
    }

    // ────────────────────────────────────────────────────────────
    // ESCRITA
    // ────────────────────────────────────────────────────────────

    public function create(CreateMunicipioDTO $dto): Municipio
    {
        return Municipio::create($dto->toArray());
    }

    public function update(UpdateMunicipioDTO $dto): Municipio
    {
        $model = $this->findOrFail($dto->id);
        $model->update($dto->toArray());
        return $model->fresh();
    }

    public function delete(int $id): bool
    {
        return $this->findOrFail($id)->delete();
    }

    public function purge(int $id): bool
    {
        return Municipio::withTrashed()->findOrFail($id)->forceDelete();
    }

    public function restore(int $id): bool
    {
        return Municipio::withTrashed()->findOrFail($id)->restore();
    }

    // ────────────────────────────────────────────────────────────
    // SOFT DELETE — lixeira
    // ────────────────────────────────────────────────────────────

    /**
     * Devolve todos os registos soft-deleted sem paginação.
     * Usado na vista Blade (lookup/web).
     */
    public function trashed(): Collection
    {
        return Municipio::onlyTrashed()
            ->orderBy('deleted_at', 'desc')
            ->get();
    }

    /**
     * Devolve registos soft-deleted com paginação.
     * Usado na listagem API (trashed).
     */
    public function trashedPaginated(int $perPage = 15): LengthAwarePaginator
    {
        return Municipio::onlyTrashed()
            ->orderBy('deleted_at', 'desc')
            ->paginate($perPage);
    }

    public function restoreAll(): void
    {
        Municipio::onlyTrashed()->restore();
    }

    public function purgeAll(): void
    {
        Municipio::onlyTrashed()->forceDelete();
    }

    // ────────────────────────────────────────────────────────────
    // SELECT2 / AUTOCOMPLETE
    // ────────────────────────────────────────────────────────────

    /**
     * Devolve opções paginadas para Select2 e campos autocomplete.
     *
     * $ids preenchido → resolve labels de IDs já seleccionados (sem paginação).
     * $search         → filtra por nome_registro.
     * $page/$perPage  → paginação standard.
     */
    public function select2Options(string $search, int $page, int $perPage, ?array $ids = null): array
    {
        $query = Municipio::query();

        // Resolver labels de IDs já seleccionados (inicialização do Select2)
        if ($ids !== null) {
            $items = $query->whereIn('id', array_filter($ids))->get();

            return [
                'results' => $items->map(fn ($item) => [
                    'id'   => $item->id,
                    'text' => $this->resolveNomeRegistro($item),
                ])->values()->toArray(),
            ];
        }

        // Pesquisa textual
        if (!empty($search)) {
            $term = '%' . $search . '%';
            $query->where('vc_nome', 'like', $term);
        }

        $total = $query->count();
        $items = $query
            ->orderBy('vc_nome')
            ->skip(($page - 1) * $perPage)
            ->take($perPage)
            ->get();

        return [
            'results'    => $items->map(fn ($item) => [
                'id'   => $item->id,
                'text' => $this->resolveNomeRegistro($item),
            ])->values()->toArray(),
            'pagination' => [
                'more' => ($page * $perPage) < $total,
            ],
        ];
    }

    // ────────────────────────────────────────────────────────────
    // DATATABLE
    // ────────────────────────────────────────────────────────────

    /**
     * Expõe o QueryBuilder para o DataTable (Yajra).
     */
    public function queryBuilder(): Builder
    {
        return Municipio::query()
            ->with('provincia')
            ->orderBy('id', 'desc');
    }

    // ────────────────────────────────────────────────────────────
    // INTERNOS
    // ────────────────────────────────────────────────────────────

    /**
     * Aplica filtros ao Builder a partir do array validado pelo Filter{N}Request.
     *
     * Chaves reconhecidas:
     *   search          → pesquisa textual no nome_registro
     *   en_*            → filtro exacto em campos enum
     *   bl_*            → filtro exacto em campos boolean
     *   it_id_*         → filtro por FK
     *   vc_, tx_      → LIKE nos campos de texto
     *   dt_x/ts_x_from  → data >= valor
     *   dt_x/ts_x_to    → data <= valor
     *
     * Chaves desconhecidas (ex: per_page) são ignoradas silenciosamente.
     */
    private function applyFilters(Builder $query, array $filters): Builder
    {
        // ── Pesquisa textual ──────────────────────────────────────────────────
        if (!empty($filters['search'])) {
            $term = '%' . $filters['search'] . '%';
            $query->where('vc_nome', 'like', $term);
        }

        // ── Filtros por atributo ──────────────────────────────────────────────
        if (!empty($filters['it_id_provincia'])) {
            $query->where('it_id_provincia', (int) $filters['it_id_provincia']);
        }
        if (!empty($filters['vc_nome'])) {
            $query->where('vc_nome', 'like', '%' . $filters['vc_nome'] . '%');
        }
        if (!empty($filters['vc_administrador'])) {
            $query->where('vc_administrador', 'like', '%' . $filters['vc_administrador'] . '%');
        }
        if (!empty($filters['dt_data_fundacao_from'])) {
            $query->whereDate('dt_data_fundacao', '>=', $filters['dt_data_fundacao_from']);
        }
        if (!empty($filters['dt_data_fundacao_to'])) {
            $query->whereDate('dt_data_fundacao', '<=', $filters['dt_data_fundacao_to']);
        }

        return $query;
    }

    /**
     * Resolve o label de exibição para Select2 / autocomplete.
     * Suporta campos compostos separados por hífen no nome_registro.
     */
    private function resolveNomeRegistro(Municipio $item): string
    {
        return (string) ($item->vc_nome ?? "#{$item->id}");
    }
}