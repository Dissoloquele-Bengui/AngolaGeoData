<?php

namespace App\DataTables\Sistema;

use App\Queries\Sistema\UserListQuery;
use Illuminate\Database\Eloquent\Builder;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Button;
use Yajra\DataTables\Html\Column;

class UserDataTable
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
        return UserListQuery::make(
            filters:       request('filters', []),
            sortBy:        request('order_column', 'id'),
            sortDirection: request('order_direction', 'desc'),
            withTrashed:   request()->boolean('with_trashed'),
            onlyTrashed:   $this->onlyTrashed ?: request()->boolean('only_trashed'),
        )
        ->applyJoins()
        ->applyFilters()
        ->applySorting()
        ->getQuery();
    }

    public function dataTable(mixed $query): EloquentDataTable
    {
        return (new EloquentDataTable($query))
            ->setRowId('id')
            ->filterColumn('vc_name', function ($query, $keyword) {
                $query->where('users.vc_name', 'like', "%{$keyword}%");
            })
            ->filterColumn('vc_email', function ($query, $keyword) {
                $query->where('users.vc_email', 'like', "%{$keyword}%");
            })
            ->filterColumn('vc_password', function ($query, $keyword) {
                $query->where('users.vc_password', 'like', "%{$keyword}%");
            })
            ->filterColumn('en_status', function ($query, $keyword) {
                $query->where('users.en_status', $keyword);
            })
            ->filterColumn('role_vc_name', function ($query, $keyword) {
                $query->where('role.vc_name', 'like', "%{$keyword}%");
            })




            ->editColumn('fp_profile_photo_path', fn($row) => $row->fp_profile_photo_path
                ? '<a href="' . \Storage::url($row->fp_profile_photo_path) . '" target="_blank" class="btn btn-sm btn-icon btn-label-info"><i class="bx bx-file"></i></a>'
                : '—')

            ->editColumn('en_status', function ($row) {
                $badges = [
                    'active' => '<span class="badge bg-label-success">Active</span>',
                    'suspended' => '<span class="badge bg-label-secondary">Suspended</span>',
                    'pending' => '<span class="badge bg-label-warning">Pending</span>',
                ];
                return $badges[$row->en_status] ?? $row->en_status;
            })


            ->editColumn('role_vc_name', fn($row) => $row->role_vc_name ?? '—')


            ->addColumn('actions', function ($row) {
                // Na lista de eliminados: restaurar e eliminar de vez.
                if ($this->onlyTrashed) {
                    return view('sistema.user.data_trashed', ['item' => $row])->render();
                }

                // ── Edição Rápida via Modal ───────────────────────────────────
                $dataJson = htmlspecialchars(json_encode($row->toArray()), ENT_QUOTES, 'UTF-8');
                $quickEditBtn = sprintf(
                    '<button type="button" class="btn btn-sm btn-icon btn-label-warning waves-effect"
                        onclick="window.openModalUserEdit(%s, %s)" data-id="%s" title="Edição Rápida">
                        <i class="bx bx-edit-alt"></i>
                    </button>',
                    $row->id,
                    $dataJson,
                    $row->id
                );

                // ── Botões padrão (Show / Edit / Delete) ─────────────────────
                $actionsHtml = view('components.datatable.actions', [
                    'id'           => $row->id,
                    'item_name'    => $row->vc_name,
                    'route_show'   => route('sistema.user.show',    $row->id),
                    'route_edit'   => route('sistema.user.edit',    $row->id),
                    'route_delete' => route('sistema.user.destroy', $row->id),
                    'model'        => 'sistema.user',
                ])->render();

                return $actionsHtml;
            })
            ->addColumn('show_url',    fn($row) => route('sistema.user.show',    $row->id))
            ->addColumn('edit_url',    fn($row) => route('sistema.user.edit',    $row->id))
            ->addColumn('destroy_url', fn($row) => route('sistema.user.destroy', $row->id))
            ->rawColumns([
                'actions',
                'fp_profile_photo_path',
                'en_status',
            ]);
    }

    public function html(): HtmlBuilder
    {
        return $this->builder
            ->setTableId('user-table')
            ->columns($this->getColumns())
            ->minifiedAjax(route('sistema.user.index'))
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
            Column::make('vc_name')
                ->title('Nome'),
            Column::make('vc_email')
                ->title('Email'),
            Column::make('vc_password')
                ->title('Password'),
            Column::make('fp_profile_photo_path')
                ->title('Fotografia'),
            Column::make('en_status')
                ->title('Estado'),

            Column::make('role_vc_name')
                ->title('Papel'),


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
        return 'User_' . date('YmdHis');
    }
}