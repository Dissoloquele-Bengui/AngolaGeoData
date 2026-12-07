<?php

namespace App\Repositories\Geografia;

use App\Contracts\Geografia\ProvinciaRepositoryInterface;
use App\Models\Provincia;
use App\DTO\Geografia\Provincia\CreateProvinciaDTO;
use App\DTO\Geografia\Provincia\UpdateProvinciaDTO;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;


class ProvinciaRepository implements ProvinciaRepositoryInterface
{
    /**
     * Devolve todos os registos sem paginação.
     * Usado em selects, dropdowns e dependencies().
     */
    public function all(): Collection
    {
        return Provincia::query()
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
        return $this->applyFilters(Provincia::query(), $filters)
            
            ->orderBy('id', 'desc')
            ->paginate($perPage);
    }

    /**
     * Encontra um registo pelo ID.
     * Devolve null se não existir.
     */
    public function findById(int $id): ?Provincia
    {
        return Provincia::query()
            ->find($id);
    }

    /**
     * Encontra um registo pelo ID ou lança ModelNotFoundException.
     */
    public function findOrFail(int $id): Provincia
    {
        return Provincia::query()
            ->findOrFail($id);
    }

    /**
     * Encontra um registo soft-deleted pelo ID ou lança ModelNotFoundException.
     * Usado nos métodos purge() e restore() do controller para autorização.
     */
    public function findTrashedOrFail(int $id): Provincia
    {
        return Provincia::withTrashed()->findOrFail($id);
    }

    // ────────────────────────────────────────────────────────────
    // ESCRITA
    // ────────────────────────────────────────────────────────────

    public function create(CreateProvinciaDTO $dto): Provincia
    {
        return Provincia::create($dto->toArray());
    }

    public function update(UpdateProvinciaDTO $dto): Provincia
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
        return Provincia::withTrashed()->findOrFail($id)->forceDelete();
    }

    public function restore(int $id): bool
    {
        return Provincia::withTrashed()->findOrFail($id)->restore();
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
        return Provincia::onlyTrashed()
            ->orderBy('deleted_at', 'desc')
            ->get();
    }

    /**
     * Devolve registos soft-deleted com paginação.
     * Usado na listagem API (trashed).
     */
    public function trashedPaginated(int $perPage = 15): LengthAwarePaginator
    {
        return Provincia::onlyTrashed()
            ->orderBy('deleted_at', 'desc')
            ->paginate($perPage);
    }

    public function restoreAll(): void
    {
        Provincia::onlyTrashed()->restore();
    }

    public function purgeAll(): void
    {
        Provincia::onlyTrashed()->forceDelete();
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
        $query = Provincia::query();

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
        return Provincia::query()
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
        if (!empty($filters['vc_nome'])) {
            $query->where('vc_nome', 'like', '%' . $filters['vc_nome'] . '%');
        }
        if (!empty($filters['vc_capital'])) {
            $query->where('vc_capital', 'like', '%' . $filters['vc_capital'] . '%');
        }
        if (!empty($filters['vc_linguas'])) {
            $query->where('vc_linguas', 'like', '%' . $filters['vc_linguas'] . '%');
        }
        if (!empty($filters['vc_etnias'])) {
            $query->where('vc_etnias', 'like', '%' . $filters['vc_etnias'] . '%');
        }
        if (!empty($filters['vc_extensao'])) {
            $query->where('vc_extensao', 'like', '%' . $filters['vc_extensao'] . '%');
        }
        if (!empty($filters['vc_densidade_populacional'])) {
            $query->where('vc_densidade_populacional', 'like', '%' . $filters['vc_densidade_populacional'] . '%');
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
    private function resolveNomeRegistro(Provincia $item): string
    {
        return (string) ($item->vc_nome ?? "#{$item->id}");
    }
}