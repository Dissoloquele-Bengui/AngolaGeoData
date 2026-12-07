<?php

namespace App\DataTables\Geografia;

use App\Queries\Geografia\ViceGovernadorListQuery;
use Illuminate\Database\Eloquent\Builder;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Button;
use Yajra\DataTables\Html\Column;

class ViceGovernadorDataTable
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
        return ViceGovernadorListQuery::make(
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
            ->filterColumn('vc_nome', function ($query, $keyword) {
                $query->where('vice_governadores.vc_nome', 'like', "%{$keyword}%");
            })
            ->filterColumn('vc_setor', function ($query, $keyword) {
                $query->where('vice_governadores.vc_setor', 'like', "%{$keyword}%");
            })
            ->filterColumn('vc_imagem', function ($query, $keyword) {
                $query->where('vice_governadores.vc_imagem', 'like', "%{$keyword}%");
            })
            ->filterColumn('provincia_vc_nome', function ($query, $keyword) {
                $query->where('provincia.vc_nome', 'like', "%{$keyword}%");
            })



            ->editColumn('dt_data_nomeacao', fn($row) => $row->dt_data_nomeacao
                ? \Carbon\Carbon::parse($row->dt_data_nomeacao)->format('d/m/Y')
                : '—')



            ->editColumn('provincia_vc_nome', fn($row) => $row->provincia_vc_nome ?? '—')


            ->addColumn('actions', function ($row) {
                // Na lista de eliminados: restaurar e eliminar de vez.
                if ($this->onlyTrashed) {
                    return view('geografia.vice_governador.data_trashed', ['item' => $row])->render();
                }

                // ── Edição Rápida via Modal ───────────────────────────────────
                $dataJson = htmlspecialchars(json_encode($row->toArray()), ENT_QUOTES, 'UTF-8');
                $quickEditBtn = sprintf(
                    '<button type="button" class="btn btn-sm btn-icon btn-label-warning waves-effect"
                        onclick="window.openModalViceGovernadorEdit(%s, %s)" data-id="%s" title="Edição Rápida">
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
                    'route_show'   => route('geografia.vice_governador.show',    $row->id),
                    'route_edit'   => route('geografia.vice_governador.edit',    $row->id),
                    'route_delete' => route('geografia.vice_governador.destroy', $row->id),
                    'model'        => 'geografia.vice_governador',
                ])->render();

                return $actionsHtml;
            })
            ->addColumn('show_url',    fn($row) => route('geografia.vice_governador.show',    $row->id))
            ->addColumn('edit_url',    fn($row) => route('geografia.vice_governador.edit',    $row->id))
            ->addColumn('destroy_url', fn($row) => route('geografia.vice_governador.destroy', $row->id))
            ->rawColumns([
                'actions',
            ]);
    }

    public function html(): HtmlBuilder
    {
        return $this->builder
            ->setTableId('vice_governador-table')
            ->columns($this->getColumns())
            ->minifiedAjax(route('geografia.vice_governador.index'))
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
            Column::make('vc_nome')
                ->title('Nome'),
            Column::make('vc_setor')
                ->title('Sector'),
            Column::make('dt_data_nomeacao')
                ->title('Data de nomeação'),
            Column::make('vc_imagem')
                ->title('Imagem (URL)'),

            Column::make('provincia_vc_nome')
                ->title('Província'),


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
        return 'ViceGovernador_' . date('YmdHis');
    }
}