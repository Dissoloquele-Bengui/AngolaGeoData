<?php

namespace App\DataTables\Sistema;

use App\Queries\Sistema\ActionListQuery;
use Illuminate\Database\Eloquent\Builder;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Button;
use Yajra\DataTables\Html\Column;

class ActionDataTable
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
        return ActionListQuery::make(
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
                $query->where('actions.vc_name', 'like', "%{$keyword}%");
            })
            ->filterColumn('tx_description', function ($query, $keyword) {
                $query->where('actions.tx_description', 'like', "%{$keyword}%");
            })




            ->editColumn('rolemenupermission_count', fn($row) => $row->rolemenupermission_count ?? 0)
            ->editColumn('role_menu_permission_count', fn($row) => $row->role_menu_permission_count !== null
                ? number_format((float) $row->role_menu_permission_count, 2, ',', '.')
                : '—')

            ->addColumn('actions', function ($row) {

                // ── Edição Rápida via Modal ───────────────────────────────────
                $dataJson = htmlspecialchars(json_encode($row->toArray()), ENT_QUOTES, 'UTF-8');
                $quickEditBtn = sprintf(
                    '<button type="button" class="btn btn-sm btn-icon btn-label-warning waves-effect"
                        onclick="window.openModalActionEdit(%s, %s)" data-id="%s" title="Edição Rápida">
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
                    'route_show'   => route('sistema.action.show',    $row->id),
                    'route_edit'   => route('sistema.action.edit',    $row->id),
                    'route_delete' => route('sistema.action.destroy', $row->id),
                ])->render();

                return $actionsHtml;
            })
            ->addColumn('show_url',    fn($row) => route('sistema.action.show',    $row->id))
            ->addColumn('edit_url',    fn($row) => route('sistema.action.edit',    $row->id))
            ->addColumn('destroy_url', fn($row) => route('sistema.action.destroy', $row->id))
            ->rawColumns([
                'actions',
            ]);
    }

    public function html(): HtmlBuilder
    {
        return $this->builder
            ->setTableId('action-table')
            ->columns($this->getColumns())
            ->minifiedAjax(route('sistema.action.index'))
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
                ->title('Nome'),
            Column::make('tx_description')
                ->title('Descrição'),


            Column::make('rolemenupermission_count')
                ->title('Nº RoleMenuPermissions')
                ->width(80),
            Column::make('role_menu_permission_count')
                ->title('Role Menu Permission Count')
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
        return 'Action_' . date('YmdHis');
    }
}