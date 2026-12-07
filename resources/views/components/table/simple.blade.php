{{-- resources/views/components/table/simple.blade.php --}}
{{--
    DataTable client-side (sem Ajax) seguindo o padrão Sneat.
    Os dados vêm de $items — sem requests adicionais.

    Uso básico:
        <x-table.simple
            :headers="['Nome', 'Email', 'Estado', 'Ações']"
            :items="$items"
        >
            @foreach($items as $item)
                <tr>
                    <td>{{ $item->vc_name }}</td>
                    <td>{{ $item->vc_email }}</td>
                    <td><x-table.status-badge :status="$item->en_status" /></td>
                    <td>
                        <x-table.actions-column
                            :show="route('users.show', $item)"
                            :edit="route('users.edit', $item)"
                            :delete="route('users.destroy', $item)"
                            :itemId="$item->id"
                            :itemName="$item->vc_name"
                        />
                    </td>
                </tr>
            @endforeach
        </x-table.simple>

    Props:
        headers       — array de strings com os títulos das colunas
        items         — Collection ou array com os registos
        tableId       — ID único da tabela (gerado automaticamente se omitido)
        class         — classes CSS extras para o <table>
        emptyTitle    — título do estado vazio
        emptyMsg      — mensagem do estado vazio
        searchable    — mostra campo de pesquisa (default: true)
        pageLengths   — opções de registos por página (default: [10,25,50,100])
        defaultLength — registos por página ao carregar (default: 10)
        bordered      — adiciona classe table-bordered (default: false)
        striped       — adiciona classe table-striped (default: false)
        compact       — reduz padding das células (default: false)
--}}
@props([
    'headers'       => [],
    'items',
    'tableId'       => null,
    'class'         => '',
    'emptyTitle'    => 'Nenhum registo encontrado',
    'emptyMsg'      => 'Não existem registos para mostrar neste momento.',
    'searchable'    => true,
    'pageLengths'   => [10, 25, 50, 100],
    'defaultLength' => 10,
    'bordered'      => false,
    'striped'       => false,
    'compact'       => false,
])

@php
    $tid   = $tableId ?? 'dt-simple-' . uniqid();
    $rows  = is_array($items) ? collect($items) : $items;
    $tCls  = trim('table table-hover '
        . ($bordered ? 'table-bordered '  : '')
        . ($striped  ? 'table-striped '   : '')
        . ($compact  ? 'table-sm '        : '')
        . $class
    );
@endphp

<div class="card">
    <div class="card-datatable">

        {{-- ── Toolbar ─────────────────────────────────────────────────── --}}
        <div class="dt-toolbar d-flex align-items-center justify-content-between flex-wrap gap-2 p-3 border-bottom">

            {{-- Registos por página --}}
            <div class="d-flex align-items-center gap-2">
                <label class="text-muted small mb-0" for="{{ $tid }}-length">
                    Mostrar
                </label>
                <select id="{{ $tid }}-length"
                        class="form-select form-select-sm"
                        style="width: auto;"
                        onchange="window['{{ $tid }}'].setLength(this.value)">
                    @foreach($pageLengths as $len)
                        <option value="{{ $len }}"
                            {{ $len == $defaultLength ? 'selected' : '' }}>
                            {{ $len }}
                        </option>
                    @endforeach
                </select>
                <span class="text-muted small">registos</span>
            </div>

            {{-- Campo de pesquisa --}}
            @if($searchable)
            <div class="dt-search">
                <div class="input-group input-group-sm" style="width: 220px;">
                    <span class="input-group-text bg-transparent border-end-0">
                        <i class="ri-search-line text-muted" style="font-size: 14px;"></i>
                    </span>
                    <input type="text"
                           id="{{ $tid }}-search"
                           class="form-control border-start-0 ps-0"
                           placeholder="Pesquisar..."
                           oninput="window['{{ $tid }}'].search(this.value)" />
                </div>
            </div>
            @endif

        </div>

        {{-- ── Tabela ──────────────────────────────────────────────────── --}}
        <div class="table-responsive">
            <table id="{{ $tid }}" class="{{ $tCls }}">
                <thead>
                    <tr>
                        @foreach($headers as $idx => $header)
                            <th scope="col"
                                class="dt-th user-select-none"
                                data-col="{{ $idx }}"
                                onclick="window['{{ $tid }}'].sort({{ $idx }})"
                                style="cursor: pointer; white-space: nowrap;">
                                {{ $header }}
                                <span class="dt-sort-icon ms-1 text-muted"
                                      id="{{ $tid }}-sort-{{ $idx }}"
                                      style="font-size: 10px;">↕</span>
                            </th>
                        @endforeach
                    </tr>
                </thead>
                <tbody id="{{ $tid }}-body" class="table-border-bottom-0">
                    @if($rows->isEmpty())
                        <tr>
                            <td colspan="{{ count($headers) }}" class="p-0 border-0">
                                <x-table.empty
                                    :title="$emptyTitle"
                                    :message="$emptyMsg"
                                />
                            </td>
                        </tr>
                    @else
                        {{ $slot }}
                    @endif
                </tbody>
            </table>
        </div>

        {{-- ── Footer — info + paginação ──────────────────────────────── --}}
        @if(!$rows->isEmpty())
        <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 px-3 py-2 border-top">
            <div class="text-muted small" id="{{ $tid }}-info"></div>
            <nav aria-label="Paginação da tabela">
                <ul class="pagination pagination-sm mb-0" id="{{ $tid }}-pager"></ul>
            </nav>
        </div>
        @endif

    </div>
</div>

@push('scripts')
<script>
(function () {
    var tid    = @json($tid);
    var length = parseInt(@json($defaultLength));
    var page   = 1;
    var sortCol   = -1;
    var sortDir   = 1;
    var searchVal = '';

    var tbody = document.getElementById(tid + '-body');
    if (!tbody) return;

    // Captura todas as linhas originais uma vez
    var allRows = Array.from(tbody.querySelectorAll('tr')).map(function (tr) {
        return {
            el:   tr,
            text: tr.textContent.toLowerCase(),
            cells: Array.from(tr.querySelectorAll('td')).map(function (td) {
                return td.textContent.trim().toLowerCase();
            }),
        };
    });

    function filtered() {
        if (!searchVal) return allRows;
        var q = searchVal.toLowerCase();
        return allRows.filter(function (r) { return r.text.includes(q); });
    }

    function sorted(rows) {
        if (sortCol < 0) return rows;
        return rows.slice().sort(function (a, b) {
            var av = a.cells[sortCol] || '';
            var bv = b.cells[sortCol] || '';
            if (av < bv) return -1 * sortDir;
            if (av > bv) return  1 * sortDir;
            return 0;
        });
    }

    function render() {
        var data   = sorted(filtered());
        var total  = data.length;
        var pages  = Math.max(1, Math.ceil(total / length));
        if (page > pages) page = 1;

        var start  = (page - 1) * length;
        var slice  = data.slice(start, start + length);

        // Esconder/mostrar linhas
        allRows.forEach(function (r) { r.el.style.display = 'none'; });
        slice.forEach(function (r)   { r.el.style.display = ''; });

        // Info
        var info = document.getElementById(tid + '-info');
        if (info) {
            var from = total ? start + 1 : 0;
            var to   = Math.min(start + length, total);
            info.textContent = total
                ? 'A mostrar ' + from + ' a ' + to + ' de ' + total + ' registos'
                : 'Nenhum registo encontrado';
        }

        // Paginação
        renderPager(pages);
    }

    function renderPager(pages) {
        var ul = document.getElementById(tid + '-pager');
        if (!ul) return;
        ul.innerHTML = '';

        function li(label, p, disabled, active) {
            var item = document.createElement('li');
            item.className = 'page-item'
                + (disabled ? ' disabled' : '')
                + (active   ? ' active'   : '');
            item.innerHTML = '<a class="page-link" href="#">' + label + '</a>';
            if (!disabled && !active) {
                item.querySelector('a').addEventListener('click', function (e) {
                    e.preventDefault(); page = p; render();
                });
            }
            ul.appendChild(item);
        }

        li('‹', page - 1, page <= 1);

        for (var i = 1; i <= pages; i++) {
            var near = Math.abs(i - page) <= 1;
            var edge = i === 1 || i === pages;

            if (near || edge) {
                li(i, i, false, i === page);
            } else if (Math.abs(i - page) === 2) {
                li('…', null, true);
            }
        }

        li('›', page + 1, page >= pages);
    }

    // API pública — chamada pelos event handlers inline
    window[tid] = {
        search: function (val) {
            searchVal = val;
            page = 1;
            render();
        },
        setLength: function (val) {
            length = parseInt(val);
            page = 1;
            render();
        },
        sort: function (col) {
            if (sortCol === col) {
                sortDir *= -1;
            } else {
                sortCol = col;
                sortDir = 1;
            }

            // Atualizar ícones de ordenação
            document.querySelectorAll('[id^="' + tid + '-sort-"]').forEach(function (el) {
                el.textContent = '↕';
                el.classList.remove('text-primary');
                el.classList.add('text-muted');
            });
            var icon = document.getElementById(tid + '-sort-' + col);
            if (icon) {
                icon.textContent = sortDir === 1 ? '↑' : '↓';
                icon.classList.remove('text-muted');
                icon.classList.add('text-primary');
            }

            page = 1;
            render();
        },
        reload: function () { render(); },
        page:   function (p) { page = p; render(); },
    };

    render();
})();
</script>
@endpush