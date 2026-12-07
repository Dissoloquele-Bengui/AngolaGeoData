<?php

namespace App\Queries\Sistema;

use App\Models\Menu;
use Illuminate\Database\Eloquent\Builder;

final class MenuListQuery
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
        $this->query = Menu::query()
            ->select('menus.*');

        // Eager loading para show/edit — não interfere com os joins do DataTable
        $this->query->with([
            'group',
        ]);

        if ($this->withTrashed) {
            $this->query->withTrashed();
        }

        if ($this->onlyTrashed) {
            $this->query->onlyTrashed();
        }
    }

    /**
     * Joins com tabelas de relações belongsTo — permite ordenar e filtrar por colunas relacionadas.
     */
    public function applyJoins(): static
    {
        $this->query->leftJoin(
            'menu_groups',
            'menus.it_id_group',
            '=',
            'menu_groups.id'
        )->addSelect('menu_groups.vc_name as group_vc_name');

        return $this;
    }

    /**
     * Subqueries de agregação para relações hasMany — COUNT e outros agregados inline.
     */
    public function applyAggregations(): static
    {
        $this->query->addSelect(\DB::raw(
            '(SELECT COUNT(*) FROM role_menu_permissions WHERE role_menu_permissions.it_id_menu = menus.id) as role_menu_permission_count'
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
                $q->orWhere('menus.vc_name', 'like', $search);
                $q->orWhere('menus.vc_slug', 'like', $search);
                $q->orWhere('menus.vc_route_name', 'like', $search);
                $q->orWhere('menus.vc_icon', 'like', $search);
                $q->orWhere('menu_groups.vc_name', 'like', $search);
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

        if (isset($this->filters['it_id_group'])) {
            $this->query->where('menus.it_id_group', $this->filters['it_id_group']);
        }

        if (isset($this->filters['bl_is_active'])) {
            $this->query->where('menus.bl_is_active', filter_var($this->filters['bl_is_active'], FILTER_VALIDATE_BOOLEAN));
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
            'vc_route_name',
            'vc_icon',
            'it_order',
            'bl_is_active',
            'it_order',               'group_vc_name',
            'role_menu_permission_count',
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
