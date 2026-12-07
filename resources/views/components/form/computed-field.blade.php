@props([
    'name',
    'label'    => '',
    'formula'  => '',
    'trigger'  => 'realtime',   // 'realtime' | 'on_save'
    'col'      => 'col-12',
    'helpText' => null,
    'value'    => null,
    'prefix'   => null,
    'suffix'   => null,
    'id'       => null,
])

@php
    $fieldId = $id ?? 'computed_' . $name;

    // Extrai campos da fórmula (tokens que começam com prefixo de tipo)
    preg_match_all('/\b(vc_|tx_|it_|dc_|fl_|dt_|ts_|bl_|en_|fp_)\w+/', $formula, $matches);
    $formulaFields = array_unique($matches[0]);
@endphp

<div class="{{ $col }} mb-3">
    @if($label)
        <label for="{{ $fieldId }}" class="form-label">
            {{ $label }}
            @if($trigger === 'realtime')
                <span class="badge bg-label-info ms-1" style="font-size:0.7rem;">Auto</span>
            @endif
        </label>
    @endif

    <div class="{{ ($prefix || $suffix) ? 'input-group' : '' }}">
        @if($prefix)
            <span class="input-group-text">{{ $prefix }}</span>
        @endif

        <input
            type="text"
            id="{{ $fieldId }}"
            name="{{ $name }}"
            value="{{ old($name, $value) }}"
            class="form-control bg-body-secondary"
            readonly
            tabindex="-1"
            {{ $attributes }}
        />

        @if($suffix)
            <span class="input-group-text">{{ $suffix }}</span>
        @endif
    </div>

    @if($helpText)
        <div class="form-text text-muted">{{ $helpText }}</div>
    @elseif($trigger === 'realtime')
        <div class="form-text text-muted">
            <i class="ri-function-line me-1"></i>
            Calculado automaticamente: <code>{{ $formula }}</code>
        </div>
    @else
        <div class="form-text text-muted">
            <i class="ri-server-line me-1"></i>
            Calculado ao guardar.
        </div>
    @endif
</div>

@if($trigger === 'realtime' && !empty($formulaFields))
@push('scripts')
<script>
(function () {
    const output        = document.getElementById('{{ $fieldId }}');
    const formulaFields = @json($formulaFields);
    const formula       = {{ json_encode($formula) }};

    if (!output) return;

    function computeValue() {
        let expr = formula;

        for (const field of formulaFields) {
            const el    = document.querySelector('[name="' + field + '"]');
            const val   = el ? (parseFloat(el.value) || 0) : 0;
            const regex = new RegExp('\\b' + field.replace(/[.*+?^${}()|[\]\\]/g, '\\$&') + '\\b', 'g');
            expr        = expr.replace(regex, val);
        }

        try {
            // Only allow safe arithmetic expressions
            if (/^[\d\s\+\-\*\/\.\(\)]+$/.test(expr)) {
                const result = eval(expr); // eslint-disable-line no-eval
                output.value = isNaN(result) || !isFinite(result) ? '' : parseFloat(result.toFixed(4));
            }
        } catch (e) {
            output.value = '';
        }
    }

    // Bind to all formula fields
    for (const field of formulaFields) {
        const el = document.querySelector('[name="' + field + '"]');
        if (el) {
            el.addEventListener('input',  computeValue);
            el.addEventListener('change', computeValue);
        }
    }

    // Initial compute
    computeValue();

    // Re-bind when new repeater rows are added (delegated)
    document.addEventListener('repeater:row:added', computeValue);
})();
</script>
@endpush
@endif
