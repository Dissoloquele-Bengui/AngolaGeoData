{{--
    resources/views/components/form/permission-matrix.blade.php

    Props:
      name        → nome base do array no POST (ex: "permissions")
      label       → título da secção
      rowsUrl     → rota select2 da entidade linha (ex: route('sistema.menu.select2'))
      colsUrl     → rota select2 da entidade coluna (ex: route('sistema.action.select2'))
      rowKey      → campo ID da linha no resultado select2 (default: "id")
      rowLabel    → campo label da linha no resultado select2 (default: "text")
      colKey      → campo ID da coluna (default: "id")
      colLabel    → campo label da coluna (default: "text")
      granted     → JSON string [row_id => [col_id => bool]]
      helpText    → texto de ajuda
      maxHeight   → altura máxima com scroll (default: "420px")
--}}
@props([
    'name',
    'label'     => '',
    'rowsUrl',
    'colsUrl',
    'rowKey'    => 'id',
    'rowLabel'  => 'text',
    'colKey'    => 'id',
    'colLabel'  => 'text',
    'granted'   => '[]',
    'helpText'  => null,
    'maxHeight' => '420px',
])

@php
    $componentId = 'pm_' . Str::slug($name, '_');
@endphp

<div class="pm-wrapper" id="{{ $componentId }}"
     data-rows-url="{{ $rowsUrl }}"
     data-cols-url="{{ $colsUrl }}"
     data-row-key="{{ $rowKey }}"
     data-row-label="{{ $rowLabel }}"
     data-col-key="{{ $colKey }}"
     data-col-label="{{ $colLabel }}"
     data-name="{{ $name }}"
     data-granted="{{ $granted }}">

    {{-- Header --}}
    <div class="pm-header">
        @if($label)
        <div class="pm-title-group">
            <span class="pm-title">{{ $label }}</span>
            <span class="pm-count pm-count--loading">
                <i class="bx bx-loader-alt bx-spin"></i>
            </span>
        </div>
        @endif
        <div class="pm-actions">
            <button type="button" class="pm-btn" data-pm-action="check-all" data-target="{{ $componentId }}">
                <i class="bx bx-check-square"></i> Marcar tudo
            </button>
            <button type="button" class="pm-btn" data-pm-action="uncheck-all" data-target="{{ $componentId }}">
                <i class="bx bx-square"></i> Desmarcar tudo
            </button>
        </div>
    </div>

    {{-- Área da tabela — preenchida pelo JS --}}
    <div class="pm-scroll-wrap" style="max-height: {{ $maxHeight }}">
        <div class="pm-loading-state">
            <i class="bx bx-loader-alt bx-spin"></i>
            <span>A carregar permissões...</span>
        </div>
        <table class="pm-table" style="display:none">
            <thead class="pm-thead"><tr></tr></thead>
            <tbody class="pm-tbody"></tbody>
        </table>
    </div>

    @if($helpText)
        <p class="pm-help">{{ $helpText }}</p>
    @endif
</div>

@once
@push('styles')
<style>
/* ── Permission Matrix ───────────────────────────────────────── */
.pm-wrapper { border:1px solid #e4e6ea; border-radius:10px; overflow:hidden; background:#fff; }

.pm-header { display:flex; align-items:center; justify-content:space-between; gap:1rem; padding:.75rem 1rem; background:#f8f8fb; border-bottom:1px solid #e4e6ea; flex-wrap:wrap; }
.pm-title-group { display:flex; align-items:center; gap:.5rem; }
.pm-title { font-size:.82rem; font-weight:600; color:#566a7f; letter-spacing:.3px; text-transform:uppercase; }
.pm-count { display:inline-flex; align-items:center; padding:.1rem .45rem; background:#e8e8ff; color:#696cff; border-radius:20px; font-size:.72rem; font-weight:600; }
.pm-count--loading { background:#f0f0f0; color:#a1acb8; }

.pm-actions { display:flex; align-items:center; gap:.4rem; flex-wrap:wrap; }
.pm-btn { display:inline-flex; align-items:center; gap:.25rem; padding:.25rem .6rem; border-radius:6px; font-size:.75rem; font-weight:500; border:1px solid #dfe3e7; background:#fff; color:#566a7f; cursor:pointer; transition:all .15s; white-space:nowrap; }
.pm-btn:hover { background:#696cff; color:#fff; border-color:#696cff; }
.pm-btn i { font-size:.85rem; }
.pm-btn--col { background:#f8f8fb; }

.pm-scroll-wrap { overflow:auto; scrollbar-width:thin; scrollbar-color:#c4c6d0 transparent; }
.pm-scroll-wrap::-webkit-scrollbar { width:5px; height:5px; }
.pm-scroll-wrap::-webkit-scrollbar-thumb { background:#c4c6d0; border-radius:10px; }

.pm-loading-state { display:flex; flex-direction:column; align-items:center; gap:.5rem; padding:2.5rem; color:#a1acb8; font-size:.82rem; }
.pm-loading-state i { font-size:1.8rem; }

.pm-table { width:100%; border-collapse:collapse; font-size:.82rem; }
.pm-thead { position:sticky; top:0; z-index:2; }
.pm-th { padding:.6rem .75rem; background:#f8f8fb; color:#8592a3; font-weight:600; font-size:.73rem; letter-spacing:.4px; text-transform:uppercase; border-bottom:1px solid #e4e6ea; white-space:nowrap; }
.pm-th--label { text-align:left; min-width:180px; position:sticky; left:0; z-index:3; background:#f8f8fb; }
.pm-th--action { text-align:center; min-width:80px; }
.pm-th--all { text-align:center; width:50px; }

.pm-tr { border-bottom:1px solid #f0f2f5; transition:background .1s; }
.pm-tr:last-child { border-bottom:none; }
.pm-tr:hover { background:#f8f8fb; }
.pm-tr--has-grants .pm-row-label { color:#696cff; }

.pm-td { padding:.5rem .75rem; vertical-align:middle; }
.pm-td--label { position:sticky; left:0; background:#fff; z-index:1; min-width:180px; transition:background .1s; }
.pm-tr:hover .pm-td--label { background:#f8f8fb; }
.pm-td--action { text-align:center; }
.pm-td--all { text-align:center; }

.pm-row-label { font-weight:500; color:#566a7f; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; max-width:240px; display:block; }

.pm-toggle { display:inline-flex; align-items:center; justify-content:center; cursor:pointer; margin:0; }
.pm-toggle__input { display:none; }
.pm-toggle__track { position:relative; width:34px; height:18px; background:#dfe3e7; border-radius:18px; transition:background .2s; }
.pm-toggle__thumb { position:absolute; top:2px; left:2px; width:14px; height:14px; background:#fff; border-radius:50%; box-shadow:0 1px 3px rgba(0,0,0,.18); transition:transform .2s; }
.pm-toggle__input:checked + .pm-toggle__track { background:#696cff; }
.pm-toggle__input:checked + .pm-toggle__track .pm-toggle__thumb { transform:translateX(16px); }
.pm-toggle:hover .pm-toggle__track { box-shadow:0 0 0 3px rgba(105,108,255,.15); }

.pm-row-toggle { width:28px; height:28px; border-radius:6px; border:1px solid #dfe3e7; background:#f8f8fb; color:#8592a3; cursor:pointer; display:inline-flex; align-items:center; justify-content:center; transition:all .15s; padding:0; }
.pm-row-toggle:hover { background:#696cff; color:#fff; border-color:#696cff; }

.pm-empty-state { display:flex; flex-direction:column; align-items:center; gap:.4rem; padding:2rem; color:#a1acb8; font-size:.82rem; }
.pm-empty-state i { font-size:2rem; }

.pm-help { padding:.5rem 1rem; margin:0; font-size:.75rem; color:#a1acb8; border-top:1px solid #f0f2f5; background:#fafafa; }

/* Col toggle buttons adicionados dinamicamente */
.pm-col-toggles { display:flex; align-items:center; gap:.4rem; flex-wrap:wrap; }
</style>
@endpush
@endonce

@push('scripts')
<script>
(function () {
    var wrap     = document.getElementById('{{ $componentId }}');
    if (!wrap) return;

    var rowsUrl  = wrap.dataset.rowsUrl;
    var colsUrl  = wrap.dataset.colsUrl;
    var rowKey   = wrap.dataset.rowKey;
    var rowLabel = wrap.dataset.rowLabel;
    var colKey   = wrap.dataset.colKey;
    var colLabel = wrap.dataset.colLabel;
    var name     = wrap.dataset.name;
    var granted  = {};
    try { granted = JSON.parse(wrap.dataset.granted || '{}'); } catch(e) {}

    var thead     = wrap.querySelector('.pm-thead tr');
    var tbody     = wrap.querySelector('.pm-tbody');
    var table     = wrap.querySelector('.pm-table');
    var loadingEl = wrap.querySelector('.pm-loading-state');
    var countEl   = wrap.querySelector('.pm-count');
    var actionsEl = wrap.querySelector('.pm-actions');

    // ── Fetch ambas as listas em paralelo ─────────────────────
    Promise.all([
        fetch(rowsUrl + '?per_page=200').then(function(r){ return r.json(); }),
        fetch(colsUrl + '?per_page=200').then(function(r){ return r.json(); })
    ]).then(function(results) {
        var rows = results[0].results || [];
        var cols = results[1].results || [];

        if (!rows.length && !cols.length) {
            loadingEl.innerHTML = '<i class="bx bx-shield-x"></i><span>Sem dados disponíveis</span>';
            return;
        }

        buildMatrix(rows, cols);
        loadingEl.style.display = 'none';
        table.style.display     = '';

        // Actualizar contador
        if (countEl) {
            countEl.classList.remove('pm-count--loading');
            countEl.textContent = rows.length + ' ' + (rows.length === 1 ? 'item' : 'itens');
        }

        // Adicionar botões toggle por coluna
        var colTogglesDiv = document.createElement('div');
        colTogglesDiv.className = 'pm-col-toggles';
        cols.forEach(function(col) {
            var cKey = col[colKey];
            var cLbl = col[colLabel];
            var btn  = document.createElement('button');
            btn.type      = 'button';
            btn.className = 'pm-btn pm-btn--col';
            btn.innerHTML = '<i class="bx bx-toggle-left"></i> ' + cLbl;
            btn.addEventListener('click', function() {
                toggleCol(cKey);
            });
            colTogglesDiv.appendChild(btn);
        });
        actionsEl.appendChild(colTogglesDiv);

    }).catch(function(err) {
        loadingEl.innerHTML = '<i class="bx bx-error"></i><span>Erro ao carregar dados</span>';
        console.error('permission-matrix load error:', err);
    });

    // ── Construir a tabela ────────────────────────────────────
    function buildMatrix(rows, cols) {
        // Head
        thead.innerHTML = '';
        var thLabel = document.createElement('th');
        thLabel.className   = 'pm-th pm-th--label';
        thLabel.textContent = 'Item';
        thead.appendChild(thLabel);

        cols.forEach(function(col) {
            var th = document.createElement('th');
            th.className   = 'pm-th pm-th--action';
            th.textContent = col[colLabel];
            thead.appendChild(th);
        });

        var thAll = document.createElement('th');
        thAll.className   = 'pm-th pm-th--all';
        thAll.textContent = '';
        thead.appendChild(thAll);

        // Body
        tbody.innerHTML = '';
        rows.forEach(function(row) {
            var rKey = String(row[rowKey]);
            var rLbl = row[rowLabel];
            var tr   = document.createElement('tr');
            tr.className        = 'pm-tr';
            tr.dataset.row      = rKey;

            // Celula label
            var tdLabel = document.createElement('td');
            tdLabel.className = 'pm-td pm-td--label';
            var span = document.createElement('span');
            span.className   = 'pm-row-label';
            span.textContent = rLbl;
            tdLabel.appendChild(span);
            tr.appendChild(tdLabel);

            // Checkboxes
            cols.forEach(function(col) {
                var cKey      = String(col[colKey]);
                var isGranted = !!(granted[rKey] && granted[rKey][cKey]);
                var inputId   = '{{ $componentId }}_' + rKey + '_' + cKey;

                var td    = document.createElement('td');
                td.className = 'pm-td pm-td--action';

                var label = document.createElement('label');
                label.className = 'pm-toggle';
                label.htmlFor   = inputId;

                var cb = document.createElement('input');
                cb.type      = 'checkbox';
                cb.id        = inputId;
                cb.name      = name + '[' + rKey + '][' + cKey + ']';
                cb.value     = '1';
                cb.className = 'pm-toggle__input pm-cb';
                cb.dataset.row = rKey;
                cb.dataset.col = cKey;
                cb.checked   = isGranted;
                cb.addEventListener('change', function() { updateRowState(tr); });

                var track = document.createElement('span');
                track.className = 'pm-toggle__track';
                var thumb = document.createElement('span');
                thumb.className = 'pm-toggle__thumb';
                track.appendChild(thumb);

                label.appendChild(cb);
                label.appendChild(track);
                td.appendChild(label);
                tr.appendChild(td);
            });

            // Botão toggle linha
            var tdAll = document.createElement('td');
            tdAll.className = 'pm-td pm-td--all';
            var btnRow = document.createElement('button');
            btnRow.type      = 'button';
            btnRow.className = 'pm-row-toggle';
            btnRow.title     = 'Alternar todos desta linha';
            btnRow.innerHTML = '<i class="bx bx-transfer"></i>';
            btnRow.addEventListener('click', function() { toggleRow(rKey); });
            tdAll.appendChild(btnRow);
            tr.appendChild(tdAll);

            tbody.appendChild(tr);
            updateRowState(tr);
        });
    }

    // ── Helpers ───────────────────────────────────────────────
    function updateRowState(tr) {
        var anyChecked = tr.querySelectorAll('.pm-cb:checked').length > 0;
        tr.classList.toggle('pm-tr--has-grants', anyChecked);
    }

    function toggleRow(rKey) {
        var cbs       = wrap.querySelectorAll('.pm-cb[data-row="' + rKey + '"]');
        var allChecked = Array.from(cbs).every(function(cb){ return cb.checked; });
        cbs.forEach(function(cb){
            cb.checked = !allChecked;
            var tr = cb.closest('.pm-tr');
            if (tr) updateRowState(tr);
        });
    }

    function toggleCol(cKey) {
        var cbs        = wrap.querySelectorAll('.pm-cb[data-col="' + cKey + '"]');
        var allChecked = Array.from(cbs).every(function(cb){ return cb.checked; });
        cbs.forEach(function(cb){
            cb.checked = !allChecked;
            var tr = cb.closest('.pm-tr');
            if (tr) updateRowState(tr);
        });
    }

    // ── Botões globais ────────────────────────────────────────
    document.querySelectorAll('[data-pm-action][data-target="{{ $componentId }}"]')
        .forEach(function(btn) {
            btn.addEventListener('click', function() {
                var action = btn.dataset.pmAction;
                if (action === 'check-all') {
                    wrap.querySelectorAll('.pm-cb').forEach(function(cb){
                        cb.checked = true;
                        var tr = cb.closest('.pm-tr');
                        if (tr) updateRowState(tr);
                    });
                }
                if (action === 'uncheck-all') {
                    wrap.querySelectorAll('.pm-cb').forEach(function(cb){
                        cb.checked = false;
                        var tr = cb.closest('.pm-tr');
                        if (tr) updateRowState(tr);
                    });
                }
            });
        });
})();
</script>
@endpush