{{-- resources/views/components/form/date-range.blade.php --}}
{{--
    Campo de intervalo de datas com Flatpickr.

    Uso:
        <x-form.date-range
            nameFrom="dt_start"
            nameTo="dt_end"
            label="Período"
            col="col-md-6"
        />

    Ou com um único campo que o Flatpickr gere como range:
        <x-form.date-range
            name="dt_period"
            label="Período"
            :range="true"
        />
--}}
@props([
    'name'        => null,        {{-- campo único com valor "2024-01-01 to 2024-01-31" --}}
    'nameFrom'    => null,        {{-- campo de início --}}
    'nameTo'      => null,        {{-- campo de fim --}}
    'label'       => null,
    'col'         => 'col-12',
    'required'    => false,
    'disabled'    => false,
    'placeholder' => 'Seleccionar período',
    'valueFrom'   => null,
    'valueTo'     => null,
    'value'       => null,
    'help'        => null,
    'enableTime'  => false,
    'minDate'     => null,
    'maxDate'     => null,
    'id'          => null,
])

@php
    $fieldId    = $id ?? ($name ?? $nameFrom . '_range') . '_' . uniqid();
    $isSingle   = !is_null($name);
    $resolvedFrom = old($nameFrom ?? $name, $isSingle ? $value : $valueFrom);
    $resolvedTo   = old($nameTo, $valueTo);
    $dateFormat   = $enableTime ? 'Y-m-d H:i' : 'Y-m-d';
    $altFormat    = $enableTime ? 'd/m/Y H:i' : 'd/m/Y';
@endphp

<div class="{{ $col }}">
    @if($label)
        <label class="form-label">
            {{ $label }}
            @if($required)<span class="text-danger">*</span>@endif
        </label>
    @endif

    @if($isSingle)
        {{-- Campo único — Flatpickr range interno --}}
        <input
            type="text"
            id="{{ $fieldId }}"
            name="{{ $name }}"
            class="form-control @error($name) is-invalid @enderror"
            placeholder="{{ $placeholder }}"
            value="{{ $resolvedFrom }}"
            {{ $required ? 'required' : '' }}
            {{ $disabled ? 'disabled' : '' }}
        />
        @error($name)
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    @else
        {{-- Dois campos separados --}}
        <div class="d-flex align-items-center gap-2">
            <input
                type="text"
                id="{{ $fieldId }}-from"
                name="{{ $nameFrom }}"
                class="form-control @error($nameFrom) is-invalid @enderror"
                placeholder="De"
                value="{{ $resolvedFrom }}"
                {{ $required ? 'required' : '' }}
                {{ $disabled ? 'disabled' : '' }}
            />
            <span class="text-muted flex-shrink-0">—</span>
            <input
                type="text"
                id="{{ $fieldId }}-to"
                name="{{ $nameTo }}"
                class="form-control @error($nameTo) is-invalid @enderror"
                placeholder="Até"
                value="{{ $resolvedTo }}"
                {{ $disabled ? 'disabled' : '' }}
            />
        </div>
        @error($nameFrom)
            <div class="text-danger small mt-1">{{ $message }}</div>
        @enderror
        @error($nameTo)
            <div class="text-danger small mt-1">{{ $message }}</div>
        @enderror
    @endif

    @if($help)
        <div class="form-text">{{ $help }}</div>
    @endif
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const baseConfig = {
        dateFormat:  '{{ $dateFormat }}',
        altFormat:   '{{ $altFormat }}',
        altInput:    true,
        allowInput:  true,
        locale:      'pt',
        enableTime:  {{ $enableTime ? 'true' : 'false' }},
        time_24hr:   true,
        @if($minDate) minDate: '{{ $minDate }}', @endif
        @if($maxDate) maxDate: '{{ $maxDate }}', @endif
    };

    @if($isSingle)
        flatpickr('#{{ $fieldId }}', Object.assign({}, baseConfig, { mode: 'range' }));
    @else
        const fromPicker = flatpickr('#{{ $fieldId }}-from', Object.assign({}, baseConfig, {
            onChange: function (dates) {
                if (dates[0]) toPicker.set('minDate', dates[0]);
            }
        }));
        const toPicker = flatpickr('#{{ $fieldId }}-to', Object.assign({}, baseConfig, {
            onChange: function (dates) {
                if (dates[0]) fromPicker.set('maxDate', dates[0]);
            }
        }));
    @endif
});
</script>
@endpush
