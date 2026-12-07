<?php

namespace App\Queries\Sistema;

use App\Models\Module;
use Illuminate\Database\Eloquent\Builder;

final class ModuleListQuery
{
    private Builder $query;

    public function __construct(
        private ?string $search = null,
        private ?array $filters = [],
        private ?string $sortBy = 'id',
        private string $sortDirection = 'desc',
        private ?int $perPage = 15,
        private bool $withTrashed = false,
        private bool $onlyTrashed = false
    ) {
        $this->query = Module::query()
            ->select('modules.*');


        if ($this->withTrashed) {
            $this->query->withTrashed();
        }

        if ($this->onlyTrashed) {
            $this->query->onlyTrashed();
        }
    }


    /**
     * Subqueries de agregação para relações hasMany — COUNT e outros agregados inline.
     */
    public function applyAggregations(): static
    {
        $this->query->addSelect(\DB::raw(
            '(SELECT COUNT(*) FROM menu_groups WHERE menu_groups.it_id_module = modules.id) as group_count'
        ));

        return $this;
    }

    /**
     * Aplica busca full-text nos campos de texto da entidade.
     */
    public function applySearch(): static
    {
        if (filled($this->search)) {
            $search = '%' . $this->search . '%';

            $this->query->where(function (Builder $q) use ($search) {
                $q->orWhere('modules.vc_name', 'like', $search);
                $q->orWhere('modules.vc_slug', 'like', $search);
                $q->orWhere('modules.tx_description', 'like', $search);
                $q->orWhere('modules.vc_icon', 'like', $search);
            });
        }

        return $this;
    }

    /**
     * Aplica filtros específicos por tipo de campo.
     */
    public function applyFilters(): static
    {
        if (empty($this->filters)) {
            return $this;
        }

        if (isset($this->filters['bl_is_active'])) {
            $this->query->where('modules.bl_is_active', filter_var($this->filters['bl_is_active'], FILTER_VALIDATE_BOOLEAN));
        }

        return $this;
    }

    /**
     * Aplica ordenação segura contra SQL injection via whitelist de colunas.
     */
    public function applySorting(): static
    {
        $allowedColumns = [
            'id',
            'created_at',
            'updated_at',
            'vc_name',
            'vc_slug',
            'vc_icon',
            'it_order',
            'bl_is_active',
            'it_order',               'group_count',
        ];

        $sortBy = in_array($this->sortBy, $allowedColumns)
            ? $this->sortBy
            : 'id';

        $this->query->orderBy($sortBy, $this->sortDirection === 'asc' ? 'asc' : 'desc');

        return $this;
    }

    /**
     * Retorna o Builder final — pronto para DataTable, paginate() ou get().
     */
    public function getQuery(): Builder
    {
        return $this->query;
    }

    /**
     * Factory estático para instanciação encadeada.
     */
    public static function make(
        ?string $search = null,
        ?array $filters = [],
        ?string $sortBy = 'id',
        string $sortDirection = 'desc',
        ?int $perPage = 15,
        bool $withTrashed = false,
        bool $onlyTrashed = false
    ): static {
        return new static($search, $filters, $sortBy, $sortDirection, $perPage, $withTrashed, $onlyTrashed);
    }
}
