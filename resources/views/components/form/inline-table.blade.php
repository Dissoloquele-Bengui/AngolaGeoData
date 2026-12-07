{{--
    resources/views/components/form/inline-table.blade.php

    Props:
      name          → nome base do array no POST
      label         → título da secção
      rowsUrl       → rota select2 da entidade linha (carrega via AJAX)
      rowKeyField   → campo ID da linha no resultado (default: "id")
      rowLabelField → campo label da linha (default: "text")
      existingUrl   → rota para buscar valores actuais (opcional, ex: route('...show', $item) + ?inline=1)
      existing      → JSON string com valores actuais [row_key => [col => val, pivot_id => x]]
      columns       → array de dicts descrevendo colunas editáveis
      helpText      → texto de ajuda
      maxHeight     → altura máxima com scroll (default: "360px")
      selectAll     → true para botões marcar/desmarcar tudo
--}}
@props([
    'name',
    'label'          => '',
    'rowsUrl',
    'rowKeyField'    => 'id',
    'rowLabelField'  => 'text',
    'existing'       => '{}',
    'columns'        => [],
    'helpText'       => null,
    'maxHeight'      => '360px',
    'selectAll'      => false,
])

@php
    $componentId = 'ilt_' . Str::slug($name, '_');
    $hasBooleans = collect($columns)->where('type', 'boolean')->count() > 0;
@endphp

<div class="ilt-wrapper" id="{{ $componentId }}"
     data-rows-url="{{ $rowsUrl }}"
     data-row-key="{{ $rowKeyField }}"
     data-row-label="{{ $rowLabelField }}"
     data-name="{{ $name }}"
     data-existing="{{ $existing }}">

    {{-- Header --}}
    <div class="ilt-header">
        @if($label)
        <div class="ilt-title-group">
            <span class="ilt-title">{{ $label }}</span>
            <span class="ilt-count ilt-count--loading">
                <i class="bx bx-loader-alt bx-spin"></i>
            </span>
        </div>
        @endif

        @if($selectAll && $hasBooleans)
        <div class="ilt-actions">
            <button type="button" class="ilt-btn-action" data-ilt-action="check-all" data-target="{{ $componentId }}">
                <i class="bx bx-check-square"></i> Marcar tudo
            </button>
            <button type="button" class="ilt-btn-action" data-ilt-action="uncheck-all" data-target="{{ $componentId }}">
                <i class="bx bx-square"></i> Desmarcar tudo
            </button>
            {{-- Botões por coluna boolean — gerados pelo JS após carregar colunas --}}
            <div class="ilt-col-toggles"></div>
        </div>
        @endif
    </div>

    {{-- Área da tabela --}}
    <div class="ilt-scroll-wrap" style="max-height: {{ $maxHeight }}">
        <div class="ilt-loading-state">
            <i class="bx bx-loader-alt bx-spin"></i>
            <span>A carregar dados...</span>
        </div>
        <table class="ilt-table" style="display:none">
            <thead class="ilt-thead"><tr></tr></thead>
            <tbody class="ilt-tbody"></tbody>
        </table>
    </div>

    @if($helpText)
        <p class="ilt-help">{{ $helpText }}</p>
    @endif
</div>

@once
@push('styles')
<style>
/* ── Inline Table ────────────────────────────────────────────── */
.ilt-wrapper { border:1px solid #e4e6ea; border-radius:10px; overflow:hidden; background:#fff; }

.ilt-header { display:flex; align-items:center; justify-content:space-between; gap:1rem; padding:.75rem 1rem; background:#f8f8fb; border-bottom:1px solid #e4e6ea; flex-wrap:wrap; }
.ilt-title-group { display:flex; align-items:center; gap:.5rem; }
.ilt-title { font-size:.82rem; font-weight:600; color:#566a7f; letter-spacing:.3px; text-transform:uppercase; }
.ilt-count { display:inline-flex; align-items:center; padding:.1rem .45rem; background:#e8e8ff; color:#696cff; border-radius:20px; font-size:.72rem; font-weight:600; }
.ilt-count--loading { background:#f0f0f0; color:#a1acb8; }
.ilt-actions { display:flex; align-items:center; gap:.4rem; flex-wrap:wrap; }
.ilt-col-toggles { display:flex; gap:.4rem; flex-wrap:wrap; }

.ilt-btn-action { display:inline-flex; align-items:center; gap:.25rem; padding:.25rem .6rem; border-radius:6px; font-size:.75rem; font-weight:500; border:1px solid #dfe3e7; background:#fff; color:#566a7f; cursor:pointer; transition:all .15s; white-space:nowrap; }
.ilt-btn-action:hover { background:#696cff; color:#fff; border-color:#696cff; }
.ilt-btn-action i { font-size:.85rem; }

.ilt-scroll-wrap { overflow:auto; scrollbar-width:thin; scrollbar-color:#c4c6d0 transparent; }
.ilt-scroll-wrap::-webkit-scrollbar { width:5px; height:5px; }
.ilt-scroll-wrap::-webkit-scrollbar-thumb { background:#c4c6d0; border-radius:10px; }

.ilt-loading-state { display:flex; flex-direction:column; align-items:center; gap:.5rem; padding:2.5rem; color:#a1acb8; font-size:.82rem; }
.ilt-loading-state i { font-size:1.8rem; }

.ilt-table { width:100%; border-collapse:collapse; font-size:.82rem; }
.ilt-thead { position:sticky; top:0; z-index:2; }
.ilt-th { padding:.6rem .85rem; background:#f8f8fb; color:#8592a3; font-weight:600; font-size:.75rem; letter-spacing:.4px; text-transform:uppercase; border-bottom:1px solid #e4e6ea; white-space:nowrap; }
.ilt-th--label { text-align:left; min-width:180px; position:sticky; left:0; z-index:3; background:#f8f8fb; }
.ilt-th--bool  { text-align:center; width:70px; }
.ilt-th--field { text-align:left; min-width:120px; }

.ilt-tr { border-bottom:1px solid #f0f2f5; transition:background .1s; }
.ilt-tr:last-child { border-bottom:none; }
.ilt-tr:hover { background:#f8f8fb; }
.ilt-tr:hover .ilt-row-label { color:#696cff; }
.ilt-tr--dirty { background:#fffbf0 !important; }
.ilt-tr--dirty .ilt-row-label::after { content:' •'; color:#ffab00; font-weight:700; }

.ilt-td { padding:.55rem .85rem; vertical-align:middle; }
.ilt-td--label { min-width:180px; position:sticky; left:0; background:#fff; z-index:1; transition:background .1s; }
.ilt-tr:hover .ilt-td--label { background:#f8f8fb; }
.ilt-td--bool  { text-align:center; width:70px; }
.ilt-td--field { min-width:120px; }

.ilt-row-label { font-weight:500; color:#566a7f; transition:color .15s; display:block; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; max-width:260px; }

.ilt-toggle { display:inline-flex; align-items:center; justify-content:center; cursor:pointer; margin:0; }
.ilt-toggle__input { display:none; }
.ilt-toggle__track { position:relative; width:34px; height:18px; background:#dfe3e7; border-radius:18px; transition:background .2s; flex-shrink:0; }
.ilt-toggle__thumb { position:absolute; top:2px; left:2px; width:14px; height:14px; background:#fff; border-radius:50%; box-shadow:0 1px 3px rgba(0,0,0,.2); transition:transform .2s; }
.ilt-toggle__input:checked + .ilt-toggle__track { background:#696cff; }
.ilt-toggle__input:checked + .ilt-toggle__track .ilt-toggle__thumb { transform:translateX(16px); }
.ilt-toggle:hover .ilt-toggle__track { box-shadow:0 0 0 3px rgba(105,108,255,.15); }

.ilt-input { width:100%; padding:.3rem .55rem; border:1px solid #dfe3e7; border-radius:6px; font-size:.8rem; color:#566a7f; background:#fff; transition:border-color .15s,box-shadow .15s; min-width:80px; }
.ilt-input:focus { outline:none; border-color:#696cff; box-shadow:0 0 0 3px rgba(105,108,255,.12); }
.ilt-input--textarea { resize:none; min-height:32px; overflow:hidden; }
.ilt-select { width:100%; padding:.3rem .55rem; border:1px solid #dfe3e7; border-radius:6px; font-size:.8rem; color:#566a7f; background:#fff; cursor:pointer; transition:border-color .15s; }
.ilt-select:focus { outline:none; border-color:#696cff; box-shadow:0 0 0 3px rgba(105,108,255,.12); }

.ilt-td--empty { padding:2rem; text-align:center; }
.ilt-empty-state { display:flex; flex-direction:column; align-items:center; gap:.4rem; color:#a1acb8; font-size:.82rem; }
.ilt-empty-state i { font-size:1.75rem; }
.ilt-help { padding:.5rem 1rem; margin:0; font-size:.75rem; color:#a1acb8; border-top:1px solid #f0f2f5; background:#fafafa; }
</style>
@endpush
@endonce

@push('scripts')
<script>
(function () {
    var wrap = document.getElementById('{{ $componentId }}');
    if (!wrap) return;

    var rowsUrl      = wrap.dataset.rowsUrl;
    var rowKey       = wrap.dataset.rowKey;
    var rowLabel     = wrap.dataset.rowLabel;
    var name         = wrap.dataset.name;
    var existing     = {};
    try { existing = JSON.parse(wrap.dataset.existing || '{}'); } catch(e) {}

    var columns = @json($columns);

    var thead     = wrap.querySelector('.ilt-thead tr');
    var tbody     = wrap.querySelector('.ilt-tbody');
    var table     = wrap.querySelector('.ilt-table');
    var loadingEl = wrap.querySelector('.ilt-loading-state');
    var countEl   = wrap.querySelector('.ilt-count');
    var colToggles = wrap.querySelector('.ilt-col-toggles');

    // ── Fetch rows ────────────────────────────────────────────
    fetch(rowsUrl + '?per_page=200')
        .then(function(r) { return r.json(); })
        .then(function(data) {
            var rows = data.results || [];
            buildTable(rows);
            loadingEl.style.display = 'none';
            table.style.display     = '';
            if (countEl) {
                countEl.classList.remove('ilt-count--loading');
                countEl.textContent = rows.length + ' ' + (rows.length === 1 ? 'item' : 'itens');
            }
            // Botões toggle por coluna boolean
            if (colToggles) {
                columns.forEach(function(col) {
                    if (col.type !== 'boolean') return;
                    var btn = document.createElement('button');
                    btn.type      = 'button';
                    btn.className = 'ilt-btn-action';
                    btn.innerHTML = '<i class="bx bx-toggle-left"></i> ' + col.label;
                    btn.addEventListener('click', function() { toggleCol(col.name); });
                    colToggles.appendChild(btn);
                });
            }
        })
        .catch(function(err) {
            loadingEl.innerHTML = '<i class="bx bx-error"></i><span>Erro ao carregar</span>';
            console.error('inline-table load error:', err);
        });

    // ── Construir tabela ──────────────────────────────────────
    function buildTable(rows) {
        // Head
        thead.innerHTML = '';
        var thLbl = document.createElement('th');
        thLbl.className   = 'ilt-th ilt-th--label';
        thLbl.textContent = 'Item';
        thead.appendChild(thLbl);

        columns.forEach(function(col) {
            var th = document.createElement('th');
            th.className   = 'ilt-th ' + (col.type === 'boolean' ? 'ilt-th--bool' : 'ilt-th--field');
            th.textContent = col.label;
            thead.appendChild(th);
        });

        // Body
        tbody.innerHTML = '';
        if (!rows.length) {
            var tr = document.createElement('tr');
            tr.className = 'ilt-tr';
            var td = document.createElement('td');
            td.className   = 'ilt-td ilt-td--empty';
            td.colSpan     = columns.length + 1;
            td.innerHTML   = '<div class="ilt-empty-state"><i class="bx bx-table"></i><span>Sem dados</span></div>';
            tr.appendChild(td);
            tbody.appendChild(tr);
            return;
        }

        rows.forEach(function(row, idx) {
            var rKey    = String(row[rowKey]);
            var rLabel  = row[rowLabel];
            var exRow   = existing[rKey] || {};
            var pivotId = exRow['pivot_id'] || null;

            var tr = document.createElement('tr');
            tr.className  = 'ilt-tr';
            tr.dataset.row = idx;

            // Hidden: row key
            tr.appendChild(hidden(name + '[' + idx + '][' + rowKey + ']', rKey));
            // Hidden: pivot_id se existir
            if (pivotId) tr.appendChild(hidden(name + '[' + idx + '][pivot_id]', pivotId));

            // Label
            var tdLbl = document.createElement('td');
            tdLbl.className = 'ilt-td ilt-td--label';
            var span = document.createElement('span');
            span.className   = 'ilt-row-label';
            span.textContent = rLabel;
            tdLbl.appendChild(span);
            tr.appendChild(tdLbl);

            // Colunas
            columns.forEach(function(col) {
                var val    = exRow[col.name] !== undefined ? exRow[col.name] : null;
                var inputId = '{{ $componentId }}_' + idx + '_' + col.name;
                var inputNm = name + '[' + idx + '][' + col.name + ']';
                var td = document.createElement('td');
                td.className = 'ilt-td ' + (col.type === 'boolean' ? 'ilt-td--bool' : 'ilt-td--field');

                if (col.type === 'boolean') {
                    var lbl = document.createElement('label');
                    lbl.className = 'ilt-toggle';
                    lbl.htmlFor   = inputId;
                    var cb = document.createElement('input');
                    cb.type      = 'checkbox';
                    cb.id        = inputId;
                    cb.name      = inputNm;
                    cb.value     = '1';
                    cb.className = 'ilt-toggle__input';
                    cb.dataset.col = col.name;
                    cb.checked   = !!val;
                    cb.addEventListener('change', function() { markDirty(tr); });
                    var track = document.createElement('span');
                    track.className = 'ilt-toggle__track';
                    var thumb = document.createElement('span');
                    thumb.className = 'ilt-toggle__thumb';
                    track.appendChild(thumb);
                    lbl.appendChild(cb);
                    lbl.appendChild(track);
                    td.appendChild(lbl);

                } else if (col.type === 'select') {
                    var sel = document.createElement('select');
                    sel.id        = inputId;
                    sel.name      = inputNm;
                    sel.className = 'ilt-select';
                    sel.addEventListener('change', function() { markDirty(tr); });
                    var opts = col.options || {};
                    Object.keys(opts).forEach(function(optVal) {
                        var opt = document.createElement('option');
                        opt.value    = optVal;
                        opt.textContent = opts[optVal];
                        if (String(val) === String(optVal)) opt.selected = true;
                        sel.appendChild(opt);
                    });
                    td.appendChild(sel);

                } else if (col.type === 'textarea') {
                    var ta = document.createElement('textarea');
                    ta.id        = inputId;
                    ta.name      = inputNm;
                    ta.className = 'ilt-input ilt-input--textarea';
                    ta.rows      = 1;
                    ta.value     = val || '';
                    ta.addEventListener('change', function() { markDirty(tr); });
                    ta.addEventListener('input', function() {
                        ta.style.height = 'auto';
                        ta.style.height = ta.scrollHeight + 'px';
                    });
                    td.appendChild(ta);

                } else {
                    var inp = document.createElement('input');
                    inp.type      = col.type === 'number' ? 'number' : 'text';
                    inp.id        = inputId;
                    inp.name      = inputNm;
                    inp.className = 'ilt-input';
                    inp.value     = val !== null ? val : '';
                    if (col.step)        inp.step        = col.step;
                    if (col.min != null) inp.min         = col.min;
                    if (col.max != null) inp.max         = col.max;
                    if (col.placeholder) inp.placeholder = col.placeholder;
                    inp.addEventListener('change', function() { markDirty(tr); });
                    td.appendChild(inp);
                }

                tr.appendChild(td);
            });

            tbody.appendChild(tr);
        });
    }

    // ── Helpers ───────────────────────────────────────────────
    function hidden(n, v) {
        var el = document.createElement('input');
        el.type  = 'hidden';
        el.name  = n;
        el.value = v;
        return el;
    }

    function markDirty(tr) {
        tr.classList.add('ilt-tr--dirty');
    }

    function toggleCol(colName) {
        var cbs = wrap.querySelectorAll('.ilt-toggle__input[data-col="' + colName + '"]');
        var allChecked = Array.from(cbs).every(function(cb) { return cb.checked; });
        cbs.forEach(function(cb) {
            cb.checked = !allChecked;
            markDirty(cb.closest('.ilt-tr'));
        });
    }

    // ── Botões globais ────────────────────────────────────────
    document.querySelectorAll('[data-ilt-action][data-target="{{ $componentId }}"]')
        .forEach(function(btn) {
            btn.addEventListener('click', function() {
                var action = btn.dataset.iltAction;
                if (action === 'check-all') {
                    wrap.querySelectorAll('.ilt-toggle__input').forEach(function(cb) {
                        cb.checked = true; markDirty(cb.closest('.ilt-tr'));
                    });
                }
                if (action === 'uncheck-all') {
                    wrap.querySelectorAll('.ilt-toggle__input').forEach(function(cb) {
                        cb.checked = false; markDirty(cb.closest('.ilt-tr'));
                    });
                }
            });
        });
})();
</script>
@endpush