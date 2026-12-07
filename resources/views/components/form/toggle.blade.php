{{-- resources/views/components/form/toggle.blade.php --}}
{{--
    Toggle/Switch (form-check form-switch do Bootstrap/Sneat).
    Equivalente ao switch.blade.php do Grok — nome normalizado para a lista original.

    Uso:
        <x-form.toggle name="bl_active" label="Activo" :checked="$item->bl_active" />
        <x-form.toggle name="bl_featured" label="Destaque" col="col-md-4" />
--}}
@props([
    'name'     => '',
    'label'    => null,
    'checked'  => false,
    'value'    => 1,
    'col'      => 'col-12',
    'disabled' => false,
    'help'     => null,
    'id'       => null,
    'color'    => 'primary',   {{-- primary | success | danger | warning --}}
    'inline'   => false,       {{-- inline: sem coluna wrapper --}}
])

@php
    $fieldId  = $id ?? 'toggle-' . preg_replace('/[^a-zA-Z0-9_-]/', '_', $name) . '-' . uniqid();
    $isChecked = old($name, $checked ? $value : null) == $value;
@endphp

@if($inline)
    {{-- Versão inline sem wrapper de coluna --}}
    <div class="form-check form-switch form-check-{{ $color }}">
        <input
            class="form-check-input"
            type="checkbox"
            id="{{ $fieldId }}"
            name="{{ $name }}"
            value="1"
            {{ $isChecked ? 'checked' : '' }}
            {{ $disabled ? 'disabled' : '' }}
        />
        @if($label)
            <label class="form-check-label" for="{{ $fieldId }}">{{ $label }}</label>
        @endif
    </div>
@else
    <div class="{{ $col }}">
        <div class="form-check form-switch form-check-{{ $color }} mt-2">
            <input
                class="form-check-input"
                type="checkbox"
                id="{{ $fieldId }}"
                name="{{ $name }}"
                value="{{ $value }}"
                {{ $isChecked ? 'checked' : '' }}
                {{ $disabled ? 'disabled' : '' }}
            />
            @if($label)
                <label class="form-check-label" for="{{ $fieldId }}">{{ $label }}</label>
            @endif
        </div>
        @if($help)
            <div class="form-text">{{ $help }}</div>
        @endif
    </div>
@endif
