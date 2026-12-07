<?php

namespace App\Queries\Geografia;

use App\Models\Distrito;
use Illuminate\Database\Eloquent\Builder;

final class DistritoListQuery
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
        $this->query = Distrito::query()
            ->select('distritos.*');

        // Eager loading para show/edit — não interfere com os joins do DataTable
        $this->query->with([
            'municipio',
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
            'municipios as municipio',
            'distritos.it_id_municipio',
            '=',
            'municipio.id'
        )->addSelect('municipio.vc_nome as municipio_vc_nome');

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

        if (isset($this->filters['it_id_municipio'])) {
            $this->query->where('distritos.it_id_municipio', $this->filters['it_id_municipio']);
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
            'vc_nome',
            'municipio_vc_nome',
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