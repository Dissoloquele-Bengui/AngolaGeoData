<?php

namespace App\Repositories\Sistema;

use App\Models\Action;
use App\DTO\Sistema\Action\CreateActionDTO;
use App\DTO\Sistema\Action\UpdateActionDTO;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;


class ActionRepository
{
    /**
     * Devolve todos os registos sem paginação.
     * Usado em selects, dropdowns e dependencies().
     */
    public function all(): Collection
    {
        return Action::query()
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
        return $this->applyFilters(Action::query(), $filters)
            ->orderBy('id', 'desc')
            ->paginate($perPage);
    }

    /**
     * Encontra um registo pelo ID.
     * Devolve null se não existir.
     */
    public function findById(int $id): ?Action
    {
        return Action::query()
            ->find($id);
    }

    /**
     * Encontra um registo pelo ID ou lança ModelNotFoundException.
     */
    public function findOrFail(int $id): Action
    {
        return Action::query()
            ->findOrFail($id);
    }

    /**
     * Encontra um registo soft-deleted pelo ID ou lança ModelNotFoundException.
     * Usado nos métodos purge() e restore() do controller para autorização.
     */
    public function findTrashedOrFail(int $id): Action
    {
        return Action::withTrashed()->findOrFail($id);
    }

    // ────────────────────────────────────────────────────────────
    // ESCRITA
    // ────────────────────────────────────────────────────────────

    public function create(CreateActionDTO $dto): Action
    {
        return Action::create($dto->toArray());
    }

    public function update(UpdateActionDTO $dto): Action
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
        return Action::withTrashed()->findOrFail($id)->forceDelete();
    }

    public function restore(int $id): bool
    {
        return Action::withTrashed()->findOrFail($id)->restore();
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
        return Action::onlyTrashed()
            ->orderBy('deleted_at', 'desc')
            ->get();
    }

    /**
     * Devolve registos soft-deleted com paginação.
     * Usado na listagem API (trashed).
     */
    public function trashedPaginated(int $perPage = 15): LengthAwarePaginator
    {
        return Action::onlyTrashed()
            ->orderBy('deleted_at', 'desc')
            ->paginate($perPage);
    }

    public function restoreAll(): void
    {
        Action::onlyTrashed()->restore();
    }

    public function purgeAll(): void
    {
        Action::onlyTrashed()->forceDelete();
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
        $query = Action::query();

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
            $query->where('vc_name', 'like', $term);
        }

        $total = $query->count();
        $items = $query
            ->orderBy('vc_name')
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
        return Action::query()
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
        /**
     * Aplica filtros básicos da própria entidade ao Builder.
     * Filtros complexos com joins ficam no QueryObject.
     */
    private function applyFilters(Builder $query, array $filters): Builder
    {
        // ── Sync incremental ──────────────────────────────────────────────────
        if (!empty($filters['updated_since'])) {
            $query->where('updated_at', '>', $filters['updated_since']);
        }
        // ── Pesquisa textual ──────────────────────────────────────────────────
        if (!empty($filters['search'])) {
            $term = '%' . $filters['search'] . '%';
            $query->where('vc_name', 'like', $term);
        }

        // ── Filtros por atributo ──────────────────────────────────────────────
        if (!empty($filters['vc_name'])) {
            $query->where('vc_name', 'like', '%' . $filters['vc_name'] . '%');
        }
        if (!empty($filters['tx_description'])) {
            $query->where('tx_description', 'like', '%' . $filters['tx_description'] . '%');
        }
        // ── Sync incremental ──────────────────────────────────────────────────
        if (!empty($filters['updated_since'])) {
            $query->where('updated_at', '>', $filters['updated_since']);
        }
        return $query;
    }

    /**
     * Resolve o label de exibição para Select2 / autocomplete.
     * Suporta campos compostos separados por hífen no nome_registro.
     */
    private function resolveNomeRegistro(Action $item): string
    {
        return (string) ($item->vc_name ?? "#{$item->id}");
    }
}