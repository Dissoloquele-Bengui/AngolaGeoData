@props([
    'name',
    'index'     => 0,
    'fields'    => [],
    'values'    => [],
    'sortable'  => true,
    'removable' => true,
])

@php
    $isTemplate = $index === '__INDEX__';
@endphp

<div class="p-3 mb-2 border rounded repeater-row bg-light-subtle position-relative">
    <div class="row g-2 align-items-start">

        {{-- Handle de ordenação --}}
        @if($sortable)
        <div class="col-auto pt-4 d-flex align-items-center">
            <span class="repeater-drag-handle text-muted" style="cursor:grab" title="Arrastar para reordenar">
                <i class="ri-drag-move-line fs-5"></i>
            </span>
        </div>
        @endif

        {{-- Campos --}}
        @foreach($fields as $field)
        @php
            $fieldName  = $field['name']  ?? '';
            $fieldLabel = $field['label'] ?? '';
            $fieldType  = $field['type']  ?? 'text';
            $fieldCol   = $field['col']   ?? 'col-md-4';
            $isRequired = $field['required'] ?? false;
            $isDisabled = $field['disabled'] ?? false;
            $helpText   = $field['help']    ?? null;
            $placeholder= $field['placeholder'] ?? '';
            $min        = $field['min']     ?? null;
            $max        = $field['max']     ?? null;
            $step       = $field['step']    ?? null;
            $isComputed = $field['computed'] ?? false;
            $formula    = $field['formula']  ?? null;

            // Nome do campo com índice para o array PHP
            $inputName = $name . '[' . $index . '][' . $fieldName . ']';

            // ID único — usa __INDEX__ nos templates hidden
            $inputId = 'field_' . $name . '__' . $index . '__' . $fieldName;

            // Valor actual
            $currentValue = $values[$fieldName] ?? null;
        @endphp

        <div class="{{ $fieldCol }}">
            <label for="{{ $inputId }}" class="form-label form-label-sm">
                {{ $fieldLabel }}
                @if($isRequired)<span class="text-danger">*</span>@endif
            </label>

            {{-- ── TEXT / EMAIL / NUMBER / PASSWORD ────────────────────────── --}}
            @if(in_array($fieldType, ['text', 'email', 'number', 'password', 'integer', 'decimal', 'float', 'string']))
            <input
                type="{{ in_array($fieldType, ['integer', 'decimal', 'float']) ? 'number' : ($fieldType === 'string' ? 'text' : $fieldType) }}"
                id="{{ $inputId }}"
                name="{{ $inputName }}"
                value="{{ $isTemplate ? '' : old($inputName, $currentValue) }}"
                placeholder="{{ $placeholder }}"
                class="form-control form-control-sm{{ $isComputed ? ' bg-light-subtle fw-semibold' : '' }}"
                @if($isRequired) required @endif
                @if($isDisabled) disabled @endif
                @if($isComputed) readonly data-computed-formula="{{ $formula }}" tabindex="-1" @endif
                @if($min !== null) min="{{ $min }}" @endif
                @if($max !== null) max="{{ $max }}" @endif
                @if($step !== null) step="{{ $step }}" @endif
            />

            {{-- ── TEXTAREA ──────────────────────────────────────────────── --}}
            @elseif($fieldType === 'textarea' || $fieldType === 'text')
            <textarea
                id="{{ $inputId }}"
                name="{{ $inputName }}"
                rows="{{ $field['rows'] ?? 2 }}"
                placeholder="{{ $placeholder }}"
                class="form-control form-control-sm"
                @if($isRequired) required @endif
                @if($isDisabled) disabled @endif
            >{{ $isTemplate ? '' : old($inputName, $currentValue) }}</textarea>

            {{-- ── BOOLEAN / TOGGLE ──────────────────────────────────────── --}}
            @elseif(in_array($fieldType, ['boolean', 'toggle']))
            <div class="mt-1 form-check form-switch">
                <input
                    type="checkbox"
                    id="{{ $inputId }}"
                    name="{{ $inputName }}"
                    value="1"
                    class="form-check-input"
                    @if(!$isTemplate && old($inputName, $currentValue)) checked @endif
                    @if($isDisabled) disabled @endif
                />
            </div>

            {{-- ── DATE / TIMESTAMP ──────────────────────────────────────── --}}
            @elseif(in_array($fieldType, ['date', 'timestamp', 'datetime']))
            <input
                type="text"
                id="{{ $inputId }}"
                name="{{ $inputName }}"
                value="{{ $isTemplate ? '' : old($inputName, $currentValue) }}"
                placeholder="{{ $placeholder ?: ($fieldType === 'date' ? 'dd/mm/aaaa' : 'dd/mm/aaaa hh:mm') }}"
                class="form-control form-control-sm flatpickr-input-row"
                data-enable-time="{{ $fieldType !== 'date' ? 'true' : 'false' }}"
                @if($isRequired) required @endif
                @if($isDisabled) disabled @endif
                autocomplete="off"
                readonly
            />

            {{-- ── ENUM / SELECT ESTÁTICO ────────────────────────────────── --}}
            @elseif($fieldType === 'enum' || $fieldType === 'select')
            <select
                id="{{ $inputId }}"
                name="{{ $inputName }}"
                class="form-select form-select-sm"
                @if($isRequired) required @endif
                @if($isDisabled) disabled @endif
            >
                <option value="">{{ $placeholder ?: 'Seleccionar...' }}</option>
                @foreach($field['options'] ?? [] as $optVal => $optLabel)
                <option
                    value="{{ $optVal }}"
                    @if(!$isTemplate && old($inputName, $currentValue) == $optVal) selected @endif
                >
                    {{ $optLabel }}
                </option>
                @endforeach
            </select>

            {{-- ── SELECT-AJAX ────────────────────────────────────────────── --}}
            @elseif($fieldType === 'select-ajax' || $fieldType === 'foreignId')
            <select
                id="{{ $inputId }}"
                name="{{ $inputName }}"
                class="form-select form-select-sm select2-ajax-row"
                data-ajax-url="{{ $field['ajaxUrl'] ?? '' }}"
                data-placeholder="{{ $placeholder ?: 'Pesquisar...' }}"
                @if(!empty($field['dependsOn'])) data-depends-on="{{ $field['dependsOn'] }}" @endif
                @if($isRequired) required @endif
                @if($isDisabled) disabled @endif
            >
                {{-- Se já tem valor guardado, pré-carrega a option para o Select2 mostrar o label.
                     $values["{campo}_label"] vem do controller (nome do registo relacionado, já
                     carregado); cai para selectedLabel estático ou para o ID em último recurso. --}}
                @if(!$isTemplate && $currentValue)
                <option value="{{ $currentValue }}" selected>
                    {{ $values[$fieldName . '_label'] ?? $field['selectedLabel'] ?? $currentValue }}
                </option>
                @endif
            </select>

            {{-- ── FILE / UPLOAD ──────────────────────────────────────────── --}}
            @elseif($fieldType === 'file')
            <input
                type="file"
                id="{{ $inputId }}"
                name="{{ $inputName }}"
                class="form-control form-control-sm"
                accept="{{ $field['accept'] ?? '*' }}"
                @if($isDisabled) disabled @endif
            />

            {{-- ── FALLBACK ────────────────────────────────────────────────── --}}
            @else
            <input
                type="text"
                id="{{ $inputId }}"
                name="{{ $inputName }}"
                value="{{ $isTemplate ? '' : old($inputName, $currentValue) }}"
                class="form-control form-control-sm"
                @if($isRequired) required @endif
            />
            @endif

            {{-- Help text --}}
            @if($helpText)
            <div class="form-text text-muted" style="font-size:.75rem">{{ $helpText }}</div>
            @endif
        </div>
        @endforeach

        {{-- Botão remover --}}
        @if($removable)
        <div class="col-auto pt-4 d-flex align-items-center">
            <button type="button" class="btn btn-sm btn-outline-danger btn-remove-row" title="Remover linha">
                <i class="bx bx-trash"></i>
            </button>
        </div>
        @endif

    </div>{{-- /row --}}
</div>
