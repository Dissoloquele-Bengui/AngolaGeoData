<?php

namespace App\Queries\Geografia;

use App\Models\Provincia;
use Illuminate\Database\Eloquent\Builder;

final class ProvinciaListQuery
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
        $this->query = Provincia::query()
            ->select('provincias.*');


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
            '(SELECT COUNT(*) FROM municipios WHERE municipios.it_id_provincia = provincias.id) as municipio_count'
        ));
        $this->query->addSelect(\DB::raw(
            '(SELECT COUNT(*) FROM governadores WHERE governadores.it_id_provincia = provincias.id) as governador_count'
        ));
        $this->query->addSelect(\DB::raw(
            '(SELECT COUNT(*) FROM vice_governadores WHERE vice_governadores.it_id_provincia = provincias.id) as vice_governador_count'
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

        if (isset($this->filters['dt_data_fundacao_from'])) {
            $this->query->whereDate('provincias.dt_data_fundacao', '>=', $this->filters['dt_data_fundacao_from']);
        }
        if (isset($this->filters['dt_data_fundacao_to'])) {
            $this->query->whereDate('provincias.dt_data_fundacao', '<=', $this->filters['dt_data_fundacao_to']);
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
            'it_codigo',
            'vc_nome',
            'vc_capital',
            'vc_linguas',
            'vc_etnias',
            'vc_extensao',
            'vc_densidade_populacional',
            'dt_data_fundacao',
            'it_numero_municipios',
            'municipio_count',
            'governador_count',
            'vice_governador_count',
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