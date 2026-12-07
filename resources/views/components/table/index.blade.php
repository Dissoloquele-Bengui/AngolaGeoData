{{-- resources/views/components/table/index.blade.php --}}
@props([
    'ajaxUrl',
    'columns'     => [],
    'tableId'     => 'datatable-' . uniqid(),
    'order'       => [[0, 'asc']],
    'pageLength'  => 10,
    'exportable'  => false,
    'importable'  => false,
    'sortable'    => false,
    'bulkActions' => false,
    'filters'     => false,
    'cardTitle'   => null,
])

@php
    $columnsJson = json_encode($columns);
    $orderJson   = json_encode($order);

    // Sanitiza o tableId para uso seguro em nomes de funções JS
    // "aluno-table" → "aluno_table"
    $jsFnId = preg_replace('/[^a-zA-Z0-9_]/', '_', $tableId);

    $domString = $exportable ? "lBfrtip" : "lftip";
@endphp

<div class="card">

    @if($cardTitle)
        <div class="py-3 card-header">
            <h5 class="mb-0">{{ $cardTitle }}</h5>
        </div>
    @endif

    <div class="px-4 pt-4 pb-3 card-body">

        {{-- Filters panel --}}
        @if($filters)
            <div class="mb-3 collapse" id="filters-{{ $tableId }}">
                <div class="p-3 border rounded bg-body-secondary">
                    {{ $filters }}
                </div>
            </div>
        @endif

        {{-- Bulk bar --}}
        @if($bulkActions)
            <div id="bulk-bar-{{ $tableId }}"
                 class="flex-wrap gap-2 px-3 py-2 mb-3 d-none alert alert-primary d-flex align-items-center">
                <i class="bx bx-check-square fs-5"></i>
                <span><strong id="bulk-count-{{ $tableId }}">0</strong> registo(s) seleccionado(s)</span>
                <button type="button"
                        class="btn btn-sm btn-danger ms-auto"
                        id="bulk-delete-{{ $tableId }}">
                    <i class="bx bx-trash me-1"></i> Eliminar seleccionados
                </button>
            </div>
        @endif

        {{-- Top bar: length  |  [export] [search] --}}
        <div class="flex-wrap gap-2 mb-3 d-flex align-items-center justify-content-between">
            <div id="{{ $tableId }}_length_portal"></div>
            <div class="gap-2 d-flex align-items-center">
                @if($exportable)
                    <div id="{{ $tableId }}_export_portal"></div>
                @endif
                <div id="{{ $tableId }}_search_portal"></div>
            </div>
        </div>

        {{-- Tabela --}}
        <div class="table-responsive">
            <table id="{{ $tableId }}"
                   class="table align-middle table-hover"
                   style="width:100%">
                <thead class="table-light">
                    <tr>
                        @if($bulkActions)
                            <th style="width:40px" class="pe-0">
                                <div class="mb-0 form-check">
                                    <input class="form-check-input"
                                           type="checkbox"
                                           id="select-all-{{ $tableId }}" />
                                </div>
                            </th>
                        @endif
                        @if($sortable)
                            <th style="width:30px"></th>
                        @endif
                        @foreach($columns as $col)
                            <th>{{ $col['title'] ?? '' }}</th>
                        @endforeach
                    </tr>
                </thead>
            </table>
        </div>

        {{-- Bottom bar: info  |  pagination --}}
        <div class="flex-wrap gap-2 pt-2 mt-3 d-flex align-items-center justify-content-between border-top">
            <div id="{{ $tableId }}_info_portal" class="text-muted small"></div>
            <div id="{{ $tableId }}_pagination_portal"></div>
        </div>

    </div>
</div>

{{--
    O nome da função usa $jsFnId (hífenes substituídos por underscores)
    para garantir um identificador JS válido.
    Ex: "aluno-table" → "aluno_table" → "initDT_aluno_table"
--}}
<script>
(function initDT_{{ $jsFnId }}() {
    if (typeof $ === 'undefined' || !$.fn.dataTable) {
        setTimeout(initDT_{{ $jsFnId }}, 100);
        return;
    }

    // Selectores CSS usam o tableId original (com hífenes) — isso é válido
    const tableSelector = '#{{ $tableId }}';
    const isSortable    = {{ $sortable    ? 'true' : 'false' }};
    const hasBulk       = {{ $bulkActions ? 'true' : 'false' }};

    let columns = {!! $columnsJson !!};

    if (hasBulk) {
        columns.unshift({
            data: null, orderable: false, searchable: false,
            render: () => '<div class="mb-0 form-check"><input class="form-check-input dt-checkboxes" type="checkbox"/></div>',
        });
    }

    if (isSortable) {
        columns.unshift({
            data: null, orderable: false, searchable: false,
            render: () => '<span class="sort-handle text-muted" style="cursor:grab"><i class="bx bx-menu"></i></span>',
        });
    }

    const dtConfig = {
        processing: true,
        serverSide: true,
        ajax      : { url: '{{ $ajaxUrl }}', type: 'GET' },
        columns   : columns,
        order     : {!! $orderJson !!},
        pageLength: {{ $pageLength }},
        dom       : '{{ $domString }}',
        language  : {
            // Definido em linha (sem depender de CDN externo) — o pacote
            // pt-PT.json do CDN produzia "NaN" no rodapé quando a tabela
            // tinha 0 registos, porque infoEmpty/infoFiltered não estavam
            // ambos bem definidos para esse caso.
            sLengthMenu      : '_MENU_',
            search           : '',
            searchPlaceholder: 'Pesquisar...',
            processing       : '<div class="spinner-border spinner-border-sm text-primary" role="status"></div> A carregar...',
            info             : 'Mostrando _START_ a _END_ de _TOTAL_ registos',
            infoEmpty        : 'Nenhum registo disponível',
            infoFiltered     : '(filtrado de _MAX_ registos no total)',
            zeroRecords      : 'Não foram encontrados resultados',
            emptyTable       : 'Não foram encontrados resultados',
            paginate: {
                first   : 'Primeiro',
                last    : 'Último',
                next    : 'Seguinte',
                previous: 'Anterior',
            },
        },
        responsive: true,
        @if($exportable)
        buttons: [
            {
                extend   : 'collection',
                text     : '<i class="bx bx-export me-1"></i> Exportar',
                className: 'btn btn-outline-secondary btn-sm',
                buttons  : [
                    { extend: 'csv',   text: '<i class="bx bx-spreadsheet me-1"></i> CSV'   },
                    { extend: 'excel', text: '<i class="bx bxs-file-doc me-1"></i> Excel' },
                    { extend: 'pdf',   text: '<i class="bx bxs-file-pdf me-1"></i> PDF'   },
                ],
            }
        ],
        @endif
        initComplete: function () {
            setTimeout(function () {
                // ── Length ────────────────────────────────────────────────
                const lengthPortal = document.getElementById('{{ $tableId }}_length_portal');
                const lengthEl     = document.querySelector('#{{ $tableId }}_length');
                if (lengthPortal && lengthEl) {
                    lengthEl.querySelector('select')
                        ?.classList.add('form-select', 'form-select-sm', 'w-auto');
                    lengthPortal.appendChild(lengthEl);
                }

                // ── Search ────────────────────────────────────────────────
                const searchPortal = document.getElementById('{{ $tableId }}_search_portal');
                const searchEl     = document.querySelector('#{{ $tableId }}_filter');
                if (searchPortal && searchEl) {
                    const input = searchEl.querySelector('input');
                    if (input) {
                        input.classList.add('form-control', 'form-control-sm');
                        input.setAttribute('placeholder', 'Pesquisar...');
                        searchEl.innerHTML = '';
                        searchEl.appendChild(input);
                    }
                    searchPortal.appendChild(searchEl);
                }

                @if($exportable)
                // ── Export ────────────────────────────────────────────────
                const exportPortal = document.getElementById('{{ $tableId }}_export_portal');
                const btnWrapper   = document.querySelector('#{{ $tableId }}_wrapper .dt-buttons');
                if (exportPortal && btnWrapper) exportPortal.appendChild(btnWrapper);
                @endif

                // ── Info ──────────────────────────────────────────────────
                const infoPortal = document.getElementById('{{ $tableId }}_info_portal');
                const infoEl     = document.querySelector('#{{ $tableId }}_info');
                if (infoPortal && infoEl) infoPortal.appendChild(infoEl);

                // ── Pagination ────────────────────────────────────────────
                const pagPortal = document.getElementById('{{ $tableId }}_pagination_portal');
                const pagEl     = document.querySelector('#{{ $tableId }}_paginate');
                if (pagPortal && pagEl) pagPortal.appendChild(pagEl);

            }, 0);
        },
    };

    const dt = $(tableSelector).DataTable(dtConfig);

    // ── Select-all ────────────────────────────────────────────────────────────
    if (hasBulk) {
        $('#select-all-{{ $tableId }}').on('change', function () {
            $(tableSelector).find('.dt-checkboxes')
                .prop('checked', this.checked)
                .trigger('change');
        });

        $(tableSelector).on('change', '.dt-checkboxes', function () {
            const total   = $(tableSelector).find('.dt-checkboxes').length;
            const checked = $(tableSelector).find('.dt-checkboxes:checked').length;

            $('#select-all-{{ $tableId }}')
                .prop('indeterminate', checked > 0 && checked < total)
                .prop('checked', checked === total);

            document.getElementById('bulk-bar-{{ $tableId }}')
                ?.classList.toggle('d-none', checked === 0);

            const cnt = document.getElementById('bulk-count-{{ $tableId }}');
            if (cnt) cnt.textContent = checked;
        });
    }
    // ── Bulk delete ───────────────────────────────────────────────────────────
    $('#bulk-delete-{{ $tableId }}').on('click', function () {
        const ids = [];
        $(tableSelector).find('.dt-checkboxes:checked').each(function () {
            const rowData = dt.row($(this).closest('tr')).data();
            if (rowData?.id) ids.push(rowData.id);
        });
    
        if (!ids.length) return;
    
        // Confirmação com SweetAlert2 se disponível, senão confirm() nativo
        const doDelete = () => {
            fetch('{{ $ajaxUrl }}'.replace('/datatable', '/bulk-destroy'), {
                method : 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content ?? '',
                },
                body: JSON.stringify({ ids }),
            })
            .then(r => r.json())
            .then(data => {
                if (data.success) {
                    if (typeof toastr !== 'undefined') {
                        toastr.success(data.message ?? `${ids.length} registo(s) eliminado(s).`);
                    }
                    dt.ajax.reload(null, false);
                    document.getElementById('bulk-bar-{{ $tableId }}')?.classList.add('d-none');
                    $('#select-all-{{ $tableId }}').prop('checked', false);
                } else {
                    if (typeof toastr !== 'undefined') {
                        toastr.error(data.message ?? 'Erro ao eliminar registos.');
                    }
                }
            })
            .catch(() => {
                if (typeof toastr !== 'undefined') toastr.error('Erro de rede.');
            });
        };
    
        if (typeof Swal !== 'undefined') {
            Swal.fire({
                title             : 'Eliminar registos?',
                text              : `Vai eliminar ${ids.length} registo(s). Esta acção não pode ser desfeita.`,
                icon              : 'warning',
                showCancelButton  : true,
                confirmButtonText : 'Sim, eliminar',
                cancelButtonText  : 'Cancelar',
                customClass       : {
                    confirmButton: 'btn btn-danger me-3 waves-effect waves-light',
                    cancelButton : 'btn btn-label-secondary waves-effect',
                },
                buttonsStyling: false,
            }).then(r => { if (r.isConfirmed) doDelete(); });
        } else {
            if (confirm(`Eliminar ${ids.length} registo(s)?`)) doDelete();
        }
    });
    // ── SortableJS ────────────────────────────────────────────────────────────
    @if($sortable)
    (function trySortable() {
        if (typeof Sortable === 'undefined') { setTimeout(trySortable, 100); return; }
        const tbody = document.querySelector(tableSelector + ' tbody');
        if (!tbody) return;
        Sortable.create(tbody, {
            handle   : '.sort-handle',
            animation: 150,
            onEnd    : function () {
                const ids = [];
                $(tableSelector + ' tbody tr').each(function () {
                    const d = dt.row(this).data();
                    if (d?.id) ids.push(d.id);
                });
                fetch('{{ $ajaxUrl }}'.replace('/datatable', '/reorder'), {
                    method : 'PATCH',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content ?? '',
                    },
                    body: JSON.stringify({ ids }),
                });
            },
        });
    })();
    @endif

    // Expõe o objecto DataTable globalmente para uso externo
    window['dt_{{ $tableId }}'] = dt;

})();
</script>
