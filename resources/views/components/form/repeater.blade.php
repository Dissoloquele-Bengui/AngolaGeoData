@props([
    'name',
    'label'    => '',
    'fields'   => [],
    'values'   => [],
    'col'      => 'col-12',
    'minRows'  => 0,
    'maxRows'  => null,
    'sortable' => true,
    'helpText' => null,
    'sumTarget' => null, // name do campo (fora do repeater) que recebe a soma de sumField
    'sumField'  => null, // name do campo (dentro de cada linha) a somar
])

@php
    $repeaterId  = 'repeater_' . Str::slug($name, '_');
    $initialRows = !empty($values) ? $values : ($minRows > 0 ? array_fill(0, $minRows, []) : [[]]);
@endphp

<div class="{{ $col }} mb-3" id="{{ $repeaterId }}_wrapper">
    @if($label)
        <label class="form-label fw-semibold">
            {{ $label }}
        </label>
    @endif

    {{-- Rows container --}}
    <div id="{{ $repeaterId }}_rows">
        @foreach($initialRows as $rowIndex => $rowValues)
            @include('components.form.repeater-row', [
                'name'     => $name,
                'index'    => $rowIndex,
                'fields'   => $fields,
                'values'   => $rowValues,
                'sortable' => $sortable,
                'removable'=> $rowIndex >= $minRows,
            ])
        @endforeach
    </div>

    {{-- Add row button --}}
    <button
        type="button"
        class="mt-2 btn btn-outline-primary btn-sm"
        id="{{ $repeaterId }}_add"
        @if($maxRows) data-max="{{ $maxRows }}" @endif
    >
        <i class="ri-add-line me-1"></i> Adicionar linha
    </button>

    @if($helpText)
        <div class="mt-1 form-text text-muted">{{ $helpText }}</div>
    @endif
</div>

{{-- Template de linha vazia (hidden) --}}
<template id="{{ $repeaterId }}_template">
    @include('components.form.repeater-row', [
        'name'      => $name,
        'index'     => '__INDEX__',
        'fields'    => $fields,
        'values'    => [],
        'sortable'  => $sortable,
        'removable' => true,
    ])
</template>

@push('scripts')
<script>
(function () {
    const wrapper = document.getElementById('{{ $repeaterId }}_wrapper');
    const rows    = document.getElementById('{{ $repeaterId }}_rows');
    const addBtn  = document.getElementById('{{ $repeaterId }}_add');
    const tmpl    = document.getElementById('{{ $repeaterId }}_template');
    const maxRows   = {{ $maxRows ?? 'null' }};
    const sumTarget = @json($sumTarget);
    const sumField  = @json($sumField);

    if (!wrapper || !rows || !addBtn || !tmpl) return;

    // ── Somar uma coluna calculada de todas as linhas para um campo fora do repeater ──
    function updateSumTarget() {
        if (!sumTarget || !sumField) return;
        const targetEl = document.querySelector('[name="' + sumTarget + '"]');
        if (!targetEl) return;

        let total = 0;
        rows.querySelectorAll('.repeater-row').forEach(function (row) {
            const el = row.querySelector('[name$="[' + sumField + ']"]');
            total += el ? (parseFloat(el.value) || 0) : 0;
        });
        targetEl.value = total.toFixed(2);
        targetEl.dispatchEvent(new Event('change', { bubbles: true }));
    }

    // ── Recalcular campos com data-computed-formula numa linha ─────────────────
    function initComputedFields(row) {
        row.querySelectorAll('[data-computed-formula]').forEach(function (outEl) {
            const formula = outEl.dataset.computedFormula;
            const tokens  = formula.match(/[a-z][a-z0-9_]*/gi) || [];

            function recompute() {
                let expr = formula;
                tokens.forEach(function (tok) {
                    const srcEl = row.querySelector('[name$="[' + tok + ']"]');
                    const val   = srcEl ? (parseFloat(srcEl.value) || 0) : 0;
                    expr = expr.replace(new RegExp('\\b' + tok + '\\b', 'g'), val);
                });
                if (/^[\d\s+\-*/.()]+$/.test(expr)) {
                    try {
                        const result = Function('"use strict";return (' + expr + ')')();
                        outEl.value = isFinite(result) ? result.toFixed(2) : '';
                    } catch (e) { /* fórmula inválida — ignora */ }
                }
                updateSumTarget();
            }

            tokens.forEach(function (tok) {
                const srcEl = row.querySelector('[name$="[' + tok + ']"]');
                if (srcEl && srcEl !== outEl) {
                    srcEl.addEventListener('input', recompute);
                    srcEl.addEventListener('change', recompute);
                }
            });
            recompute();
        });
    }

    // ── Inicializar Select2 Ajax numa linha ───────────────────────────────────
    function initAjaxSelects(row) {
        if (typeof window.initSelect2 === 'function') {
            window.initSelect2(row);
        }
    }

    // ── Inicializar Flatpickr numa linha ──────────────────────────────────────
    function initFlatpickr(row) {
        if (typeof flatpickr === 'undefined') return;

        row.querySelectorAll('.flatpickr-input-row').forEach(el => {
            // Evitar dupla inicialização
            if (el._flatpickr) return;

            const enableTime = el.dataset.enableTime === 'true';
            flatpickr(el, {
                dateFormat  : enableTime ? 'Y-m-d H:i' : 'Y-m-d',
                altInput    : true,
                altFormat   : enableTime ? 'd/m/Y H:i' : 'd/m/Y',
                enableTime,
                time_24hr   : true,
            });
        });
    }

    // ── Inicializar todos os plugins numa linha ────────────────────────────────
    function initRow(row) {
        initAjaxSelects(row);
        initFlatpickr(row);
        initComputedFields(row);
    }

    // ── Reindexar nomes e IDs após reordenação/remoção ───────────────────────
    function reindex() {
        rows.querySelectorAll('.repeater-row').forEach((row, i) => {
            row.querySelectorAll('[name]').forEach(el => {
                el.name = el.name.replace(/\[\d+\]/, '[' + i + ']');
            });
            row.querySelectorAll('[id]').forEach(el => {
                el.id = el.id.replace(/__\d+__/, '__' + i + '__');
            });
        });
    }

    function getCount() {
        return rows.querySelectorAll('.repeater-row').length;
    }

    function updateAddButton() {
        addBtn.disabled = maxRows && getCount() >= maxRows;
    }

    function bindRemove(row) {
        const btn = row.querySelector('.btn-remove-row');
        if (btn) {
            btn.addEventListener('click', function () {
                // Destruir Select2 antes de remover para evitar memory leaks
                if (typeof $ !== 'undefined' && $.fn.select2) {
                    $(row).find('.select2-ajax-row, .select2-init').each(function () {
                        if ($(this).hasClass('select2-hidden-accessible')) {
                            $(this).select2('destroy');
                        }
                    });
                }
                row.remove();
                reindex();
                updateAddButton();
                updateSumTarget();
            });
        }
    }

    // ── Adicionar nova linha ──────────────────────────────────────────────────
    addBtn.addEventListener('click', function () {
        const idx  = getCount();
        const html = tmpl.innerHTML.replaceAll('__INDEX__', idx);
        const div  = document.createElement('div');
        div.innerHTML = html;
        const row  = div.firstElementChild;
        rows.appendChild(row);

        bindRemove(row);
        initRow(row);       // ← inicializa Select2 Ajax + Flatpickr
        updateAddButton();
    });

    // ── Init nas linhas existentes (carregadas do servidor) ──────────────────
    rows.querySelectorAll('.repeater-row').forEach(row => {
        bindRemove(row);
        initRow(row);
    });

    // ── Sortable ──────────────────────────────────────────────────────────────
    @if($sortable)
    if (typeof Sortable !== 'undefined') {
        Sortable.create(rows, {
            handle   : '.repeater-drag-handle',
            animation: 150,
            onEnd    : reindex,
        });
    }
    @endif

    updateAddButton();
})();
</script>
@endpush
