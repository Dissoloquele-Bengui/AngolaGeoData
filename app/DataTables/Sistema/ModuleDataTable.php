<?php

namespace App\DataTables\Sistema;

use App\Queries\Sistema\ModuleListQuery;
use Illuminate\Database\Eloquent\Builder;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Button;
use Yajra\DataTables\Html\Column;

class ModuleDataTable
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
        return ModuleListQuery::make(
            search:        null,
            filters:       request('filters', []),
            sortBy:        request('order_column', 'id'),
            sortDirection: request('order_direction', 'desc'),
            withTrashed:   request()->boolean('with_trashed'),
            onlyTrashed:   $this->onlyTrashed ?: request()->boolean('only_trashed'),
        )
        ->applyAggregations()
        ->applySearch()
        ->applyFilters()
        ->applySorting()
        ->getQuery();
    }

    public function dataTable(mixed $query): EloquentDataTable
    {
        return (new EloquentDataTable($query))
            ->setRowId('id')
            ->filterColumn('vc_name', function ($query, $keyword) {
                $query->where('modules.vc_name', 'like', "%{$keyword}%");
            })
            ->filterColumn('vc_slug', function ($query, $keyword) {
                $query->where('modules.vc_slug', 'like', "%{$keyword}%");
            })
            ->filterColumn('tx_description', function ($query, $keyword) {
                $query->where('modules.tx_description', 'like', "%{$keyword}%");
            })
            ->filterColumn('vc_icon', function ($query, $keyword) {
                $query->where('modules.vc_icon', 'like', "%{$keyword}%");
            })
            ->editColumn('bl_is_active', fn($row) => $row->bl_is_active
                ? '<span class="badge bg-label-success">Sim</span>'
                : '<span class="badge bg-label-secondary">Não</span>')



            ->editColumn('group_count', fn($row) => $row->group_count ?? 0)

            ->addColumn('actions', function ($row) {

                // ── Edição Rápida via Modal ───────────────────────────────────
                $dataJson = htmlspecialchars(json_encode($row->toArray()), ENT_QUOTES, 'UTF-8');
                $quickEditBtn = sprintf(
                    '<button type="button" class="btn btn-sm btn-icon btn-label-warning waves-effect"
                        onclick="window.openModalModuleEdit(%s, %s)" data-id="%s" title="Edição Rápida">
                        <i class="bx bx-edit-alt"></i>
                    </button>',
                    $row->id,
                    $dataJson,
                    $row->id
                );

                // ── Botões padrão (Show / Edit / Delete) ─────────────────────
                $actionsHtml = view('components.datatable.actions', [
                    // Guards de RBAC: o componente esconde cada acção que a Policy recusar.
                    'model'        => $row,
                    'id'           => $row->id,
                    'item_name'    => $row->vc_name,
                    'route_show'   => route('sistema.module.show',    $row->id),
                    'route_edit'   => route('sistema.module.edit',    $row->id),
                    'route_delete' => route('sistema.module.destroy', $row->id),
                ])->render();

                return $actionsHtml;
            })
            ->addColumn('show_url',    fn($row) => route('sistema.module.show',    $row->id))
            ->addColumn('edit_url',    fn($row) => route('sistema.module.edit',    $row->id))
            ->addColumn('destroy_url', fn($row) => route('sistema.module.destroy', $row->id))
            ->rawColumns([
                'actions',
                'bl_is_active',
            ]);
    }

    public function html(): HtmlBuilder
    {
        return $this->builder
            ->setTableId('module-table')
            ->columns($this->getColumns())
            ->minifiedAjax(route('sistema.module.index'))
            ->orderBy(0, 'desc')
            ->selectStyleSingle()
            ->buttons([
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
            Column::make('vc_name')
                ->title('Nome do Módulo'),
            Column::make('vc_slug')
                ->title('Slug'),
            Column::make('tx_description')
                ->title('Descrição'),
            Column::make('vc_icon')
                ->title('Ícone'),
            Column::make('it_order')
                ->title('Ordem'),
            Column::make('bl_is_active')
                ->title('Activo'),


            Column::make('group_count')
                ->title('Nº Groups')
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
        return 'Module_' . date('YmdHis');
    }
}