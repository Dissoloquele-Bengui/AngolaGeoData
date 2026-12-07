@props([
    'name',
    'label'       => '',
    'type'        => 'text',
    'value'       => '',
    'placeholder' => '',
    'required'    => false,
    'readonly'    => false,
    'disabled'    => false,
    'col'         => 'col-12',
    'prefix'      => null,
    'suffix'      => null,
    'helpText'    => null,
    'min'         => null,
    'max'         => null,
    'step'        => null,
    'id'          => null,
])

@php $fieldId = $id ?? 'field_' . $name; @endphp

<div class="{{ $col }} mb-3">
    @if($label)
        <label for="{{ $fieldId }}" class="form-label">
            {{ $label }}
            @if($required)
                <span class="text-danger">*</span>
            @endif
        </label>
    @endif

    @if($prefix || $suffix)
        <div class="input-group">
            @if($prefix)
                <span class="input-group-text">{{ $prefix }}</span>
            @endif
            <input
                type="{{ $type }}"
                id="{{ $fieldId }}"
                name="{{ $name }}"
                value="{{ old($name, $value) }}"
                placeholder="{{ $placeholder }}"
                class="form-control @error($name) is-invalid @enderror"
                {{ $required  ? 'required'  : '' }}
                {{ $readonly  ? 'readonly'  : '' }}
                {{ $disabled  ? 'disabled'  : '' }}
                {{ $min !== null ? 'min='.$min : '' }}
                {{ $max !== null ? 'max='.$max : '' }}
                {{ $step !== null ? 'step='.$step : '' }}
                {{ $attributes }}
            />
            @if($suffix)
                <span class="input-group-text">{{ $suffix }}</span>
            @endif
            @error($name)
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
    @else
        <input
            type="{{ $type }}"
            id="{{ $fieldId }}"
            name="{{ $name }}"
            value="{{ old($name, $value) }}"
            placeholder="{{ $placeholder }}"
            class="form-control @error($name) is-invalid @enderror"
            {{ $required  ? 'required'  : '' }}
            {{ $readonly  ? 'readonly'  : '' }}
            {{ $disabled  ? 'disabled'  : '' }}
            {{ $min !== null ? 'min='.$min : '' }}
            {{ $max !== null ? 'max='.$max : '' }}
            {{ $step !== null ? 'step='.$step : '' }}
            {{ $attributes }}
        />
        @error($name)
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    @endif

    @if($helpText)
        <div class="form-text text-muted">{{ $helpText }}</div>
    @endif
</div>
