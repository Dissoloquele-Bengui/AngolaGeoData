<?php

namespace App\Queries\Sistema;

use App\Models\Action;
use Illuminate\Database\Eloquent\Builder;

final class ActionListQuery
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
        $this->query = Action::query()
            ->select('actions.*');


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
            '(SELECT COUNT(*) FROM role_menu_permissions WHERE role_menu_permissions.it_id_action = actions.id) as role_menu_permission_count'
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
                $q->orWhere('actions.vc_name', 'like', $search);
                $q->orWhere('actions.tx_description', 'like', $search);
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
