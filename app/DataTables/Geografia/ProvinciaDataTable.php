<?php

namespace App\DataTables\Geografia;

use App\Queries\Geografia\ProvinciaListQuery;
use Illuminate\Database\Eloquent\Builder;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Button;
use Yajra\DataTables\Html\Column;

class ProvinciaDataTable
{
    private bool $onlyTrashed = false;

    public function __construct(
        private HtmlBuilder $builder
    ) {}

    public function forTrashed(): static
    {
        $this->onlyTrashed = true;
        return $this;
    }

    public function render(string $view, array $data = [], array $mergeData = []): mixed
    {
        if (request()->ajax()) {
            return $this->dataTable($this->query())->toJson();
        }

        return view($view, array_merge($data, [
            'dataTable' => $this->html(),
        ], $mergeData));
    }

    public function query(): Builder
    {
        return ProvinciaListQuery::make(
            filters:       request('filters', []),
            sortBy:        request('order_column', 'id'),
            sortDirection: request('order_direction', 'desc'),
            withTrashed:   request()->boolean('with_trashed'),
            onlyTrashed:   $this->onlyTrashed ?: request()->boolean('only_trashed'),
        )
        ->applyAggregations()
        ->applyFilters()
        ->applySorting()
        ->getQuery();
    }

    public function dataTable(mixed $query): EloquentDataTable
    {
        return (new EloquentDataTable($query))
            ->setRowId('id')
            ->filterColumn('vc_nome', function ($query, $keyword) {
                $query->where('provincias.vc_nome', 'like', "%{$keyword}%");
            })
            ->filterColumn('vc_capital', function ($query, $keyword) {
                $query->where('provincias.vc_capital', 'like', "%{$keyword}%");
            })
            ->filterColumn('vc_linguas', function ($query, $keyword) {
                $query->where('provincias.vc_linguas', 'like', "%{$keyword}%");
            })
            ->filterColumn('vc_etnias', function ($query, $keyword) {
                $query->where('provincias.vc_etnias', 'like', "%{$keyword}%");
            })
            ->filterColumn('vc_extensao', function ($query, $keyword) {
                $query->where('provincias.vc_extensao', 'like', "%{$keyword}%");
            })
            ->filterColumn('vc_densidade_populacional', function ($query, $keyword) {
                $query->where('provincias.vc_densidade_populacional', 'like', "%{$keyword}%");
            })








            ->editColumn('dt_data_fundacao', fn($row) => $row->dt_data_fundacao
                ? \Carbon\Carbon::parse($row->dt_data_fundacao)->format('d/m/Y')
                : '—')




            ->editColumn('municipio_count', fn($row) => $row->municipio_count ?? 0)
            ->editColumn('governador_count', fn($row) => $row->governador_count ?? 0)
            ->editColumn('vicegovernador_count', fn($row) => $row->vicegovernador_count ?? 0)
            ->editColumn('vice_governador_count', fn($row) => $row->vice_governador_count !== null
                ? number_format((float) $row->vice_governador_count, 2, ',', '.')
                : '—')

            ->addColumn('actions', function ($row) {
                // Na lista de eliminados: restaurar e eliminar de vez.
                if ($this->onlyTrashed) {
                    return view('geografia.provincia.data_trashed', ['item' => $row])->render();
                }

                // ── Edição Rápida via Modal ───────────────────────────────────
                $dataJson = htmlspecialchars(json_encode($row->toArray()), ENT_QUOTES, 'UTF-8');
                $quickEditBtn = sprintf(
                    '<button type="button" class="btn btn-sm btn-icon btn-label-warning waves-effect"
                        onclick="window.openModalProvinciaEdit(%s, %s)" data-id="%s" title="Edição Rápida">
                        <i class="bx bx-edit-alt"></i>
                    </button>',
                    $row->id,
                    $dataJson,
                    $row->id
                );

                // ── Botões padrão (Show / Edit / Delete) ─────────────────────
                $actionsHtml = view('components.datatable.actions', [
                    'id'           => $row->id,
                    'item_name'    => $row->vc_nome,
                    'route_show'   => route('geografia.provincia.show',    $row->id),
                    'route_edit'   => route('geografia.provincia.edit',    $row->id),
                    'route_delete' => route('geografia.provincia.destroy', $row->id),
                    'model'        => 'geografia.provincia',
                ])->render();

                return $actionsHtml;
            })
            ->addColumn('show_url',    fn($row) => route('geografia.provincia.show',    $row->id))
            ->addColumn('edit_url',    fn($row) => route('geografia.provincia.edit',    $row->id))
            ->addColumn('destroy_url', fn($row) => route('geografia.provincia.destroy', $row->id))
            ->rawColumns([
                'actions',
            ]);
    }

    public function html(): HtmlBuilder
    {
        return $this->builder
            ->setTableId('provincia-table')
            ->columns($this->getColumns())
            ->minifiedAjax(route('geografia.provincia.index'))
            ->orderBy(0, 'desc')
            ->selectStyleSingle()
            ->buttons([
                Button::make('excel'),
                Button::make('csv'),
                Button::make('pdf'),
                Button::make('reset'),
                Button::make('reload'),
            ]);
    }

    protected function getColumns(): array
    {
        return [
            Column::make('id')
                ->title('ID')
                ->width(60),
            Column::make('it_codigo')
                ->title('Código'),
            Column::make('vc_nome')
                ->title('Nome'),
            Column::make('vc_capital')
                ->title('Capital'),
            Column::make('vc_linguas')
                ->title('Línguas'),
            Column::make('vc_etnias')
                ->title('Etnias'),
            Column::make('vc_extensao')
                ->title('Extensão territorial'),
            Column::make('vc_densidade_populacional')
                ->title('Densidade populacional'),
            Column::make('dt_data_fundacao')
                ->title('Data de fundação'),
            Column::make('it_numero_municipios')
                ->title('Número de municípios'),


            Column::make('municipio_count')
                ->title('Nº Municipios')
                ->width(80),
            Column::make('governador_count')
                ->title('Nº Governadors')
                ->width(80),
            Column::make('vicegovernador_count')
                ->title('Nº ViceGovernadors')
                ->width(80),
            Column::make('vice_governador_count')
                ->title('Vice Governador Count')
                ->width(80),

            Column::computed('actions')
                ->title('Acções')
                ->exportable(false)
                ->printable(false)
                ->width(200)
                ->addClass('text-center'),
        ];
    }

    protected function filename(): string
    {
        return 'Provincia_' . date('YmdHis');
    }
}