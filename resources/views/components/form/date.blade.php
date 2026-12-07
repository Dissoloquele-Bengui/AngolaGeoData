@props([
    'name',
    'label'       => '',
    'value'       => '',
    'placeholder' => '',
    'required'    => false,
    'disabled'    => false,
    'readonly'    => false,
    'col'         => 'col-12',
    'helpText'    => null,
    'enableTime'  => false,
    'noCalendar'  => false,
    'minDate'     => null,
    'maxDate'     => null,
    'dateFormat'  => null,
    'id'          => null,
])

@php
    $fieldId   = $id ?? 'field_' . $name;
    $format    = $dateFormat ?? ($noCalendar ? 'H:i' : ($enableTime ? 'Y-m-d H:i' : 'Y-m-d'));
    $altFormat = $noCalendar ? 'H:i' : ($enableTime ? 'd/m/Y H:i' : 'd/m/Y');
@endphp

<div class="{{ $col }} mb-3">
    @if($label)
        <label for="{{ $fieldId }}" class="form-label">
            {{ $label }}
            @if($required)
                <span class="text-danger">*</span>
            @endif
        </label>
    @endif

    <input
        type="text"
        id="{{ $fieldId }}"
        name="{{ $name }}"
        value="{{ old($name, $value) }}"
        placeholder="{{ $placeholder ?: $altFormat }}"
        class="form-control @error($name) is-invalid @enderror"
        autocomplete="off"
        {{ $required ? 'required' : '' }}
        {{ $disabled ? 'disabled' : '' }}
        {{ $readonly ? 'readonly' : '' }}
        {{ $attributes }}
    />

    @error($name)
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror

    @if($helpText)
        <div class="form-text text-muted">{{ $helpText }}</div>
    @endif
</div>

<script>
(function initFlatpickr_{{ $fieldId }}() {
    if (typeof flatpickr === 'undefined') {
        setTimeout(initFlatpickr_{{ $fieldId }}, 100);
        return;
    }

    const el = document.getElementById('{{ $fieldId }}');
    if (!el) return;

    // Detecta se está dentro de uma modal
    const insideModal = !!el.closest('.modal');

    flatpickr(el, {
        dateFormat : '{{ $format }}',
        altInput   : true,
        altFormat  : '{{ $altFormat }}',
        allowInput : true,
        enableTime : {{ $enableTime ? 'true' : 'false' }},
        noCalendar : {{ $noCalendar ? 'true' : 'false' }},
        time_24hr  : true,
        // static:true renderiza o calendário inline no DOM junto ao input
        // evita o problema de z-index dentro de modais Bootstrap
        static     : insideModal,
        @if($minDate) minDate: '{{ $minDate }}', @endif
        @if($maxDate) maxDate: '{{ $maxDate }}', @endif
    });
})();
</script>