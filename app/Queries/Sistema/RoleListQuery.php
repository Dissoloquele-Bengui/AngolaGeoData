<?php

namespace App\Queries\Sistema;

use App\Models\Role;
use Illuminate\Database\Eloquent\Builder;

final class RoleListQuery
{
    private Builder $query;

    public function __construct(
        private ?array $filters = [],
        private ?string $sortBy = 'id',
        private string $sortDirection = 'desc',
        private ?int $perPage = 15,
        private bool $withTrashed = false,
        private bool $onlyTrashed = false
    ) {
        $this->query = Role::query()
            ->select('roles.*');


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
            '(SELECT COUNT(*) FROM users WHERE users.it_id_role = roles.id) as user_count'
        ));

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
            'it_order',               'user_count',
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
        ?array $filters = [],
        ?string $sortBy = 'id',
        string $sortDirection = 'desc',
        ?int $perPage = 15,
        bool $withTrashed = false,
        bool $onlyTrashed = false
    ): static {
        return new static($filters, $sortBy, $sortDirection, $perPage, $withTrashed, $onlyTrashed);
    }
}