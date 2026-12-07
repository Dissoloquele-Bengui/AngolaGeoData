@props([
    'name',
    'label'            => '',
    'options'          => [],
    'value'            => null,
    'placeholder'      => 'Seleccionar...',
    'required'         => false,
    'disabled'         => false,
    'multiple'         => false,
    'ajax'             => false,
    'ajaxUrl'          => null,
    'preloadedOptions' => [], // [['id' => 1, 'text' => 'Label']] — para Select2 Ajax mostrar labels correctos
    'col'              => 'col-12',
    'helpText'         => null,
    'id'               => null,
])
@php $fieldId = $id ?? 'field_' . Str::slug($name, '_'); @endphp

<div class="{{ $col }} mb-3">
    @if($label)
        <label for="{{ $fieldId }}" class="form-label">
            {{ $label }}
            @if($required)<span class="text-danger">*</span>@endif
        </label>
    @endif

    <select
        id="{{ $fieldId }}"
        name="{{ $name }}{{ $multiple ? '[]' : '' }}"
        class="form-select @error($name) is-invalid @enderror"
        data-placeholder="{{ $placeholder }}"
        @if($ajax && $ajaxUrl) data-ajax-url="{{ $ajaxUrl }}" @endif
        @if($required) required @endif
        @if($disabled) disabled @endif
        @if($multiple) multiple @endif
        {{ $attributes }}
    >
        {{-- Placeholder vazio (select simples não-ajax) --}}
        @if(!$multiple && !$ajax)
            <option value="">{{ $placeholder }}</option>
        @endif

        @if($ajax)
            {{--
                Select2 com Ajax — as opções não são carregadas via HTML,
                são carregadas dinamicamente pelo Select2.
                Mas para o modo edit precisamos de pré-carregar as opções
                já seleccionadas, caso contrário o Select2 mostra o ID em vez do label.

                preloadedOptions aceita:
                  - Select simples:   [['id' => 1, 'text' => 'Nome']]
                  - Select múltiplo:  [['id' => 1, 'text' => 'A'], ['id' => 2, 'text' => 'B']]
            --}}
            @if($multiple)
                {{-- Múltiplo: pré-carrega cada opção seleccionada --}}
                @if(count($preloadedOptions))
                    @foreach($preloadedOptions as $opt)
                        <option value="{{ $opt['id'] }}" selected>{{ $opt['text'] }}</option>
                    @endforeach
                @elseif(is_array($value) && count($value))
                    {{-- Fallback: se preloadedOptions não foi passado, mostra IDs (degraded) --}}
                    @foreach($value as $v)
                        <option value="{{ $v }}" selected>{{ $v }}</option>
                    @endforeach
                @endif
            @else
                {{-- Simples: pré-carrega a opção seleccionada --}}
                @if(count($preloadedOptions))
                    <option value="{{ $preloadedOptions[0]['id'] }}" selected>
                        {{ $preloadedOptions[0]['text'] }}
                    </option>
                @elseif($value)
                    {{-- Fallback: mostra ID (degraded) --}}
                    <option value="{{ $value }}" selected>{{ $value }}</option>
                @endif
            @endif
        @else
            {{-- Select estático com options passadas via prop --}}
            @foreach($options as $optValue => $optLabel)
                <option value="{{ $optValue }}"
                    {{ (string) (old($name, $value)) === (string) $optValue ? 'selected' : '' }}>
                    {{ $optLabel }}
                </option>
            @endforeach
        @endif
    </select>

    @error($name)
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror

    @if($helpText)
        <div class="form-text text-muted">{{ $helpText }}</div>
    @endif
</div>

@once
<style>
    .select2-container { z-index: 1060; }
    .select2-dropdown  { z-index: 1060; }
</style>
@endonce

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    if (typeof window.initSelect2 === 'function') {
        const el = document.getElementById('{{ $fieldId }}');
        if (el) window.initSelect2(el.closest('.mb-3') ?? el.parentElement);
    }
});
</script>
@endpush