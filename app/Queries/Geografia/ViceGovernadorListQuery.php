<?php

namespace App\Queries\Geografia;

use App\Models\ViceGovernador;
use Illuminate\Database\Eloquent\Builder;

final class ViceGovernadorListQuery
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
        $this->query = ViceGovernador::query()
            ->select('vice_governadores.*');

        // Eager loading para show/edit — não interfere com os joins do DataTable
        $this->query->with([
            'provincia',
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
            'provincias as provincia',
            'vice_governadores.it_id_provincia',
            '=',
            'provincia.id'
        )->addSelect('provincia.vc_nome as provincia_vc_nome');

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

        if (isset($this->filters['it_id_provincia'])) {
            $this->query->where('vice_governadores.it_id_provincia', $this->filters['it_id_provincia']);
        }

        if (isset($this->filters['dt_data_nomeacao_from'])) {
            $this->query->whereDate('vice_governadores.dt_data_nomeacao', '>=', $this->filters['dt_data_nomeacao_from']);
        }
        if (isset($this->filters['dt_data_nomeacao_to'])) {
            $this->query->whereDate('vice_governadores.dt_data_nomeacao', '<=', $this->filters['dt_data_nomeacao_to']);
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
            'vc_setor',
            'dt_data_nomeacao',
            'vc_imagem',
            'provincia_vc_nome',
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