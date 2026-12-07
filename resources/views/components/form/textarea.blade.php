@props([
    'name',
    'label'       => '',
    'value'       => '',
    'placeholder' => '',
    'required'    => false,
    'disabled'    => false,
    'readonly'    => false,
    'rows'        => 4,
    'col'         => 'col-12',
    'helpText'    => null,
    'maxlength'   => null,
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

    <textarea
        id="{{ $fieldId }}"
        name="{{ $name }}"
        rows="{{ $rows }}"
        placeholder="{{ $placeholder }}"
        class="form-control @error($name) is-invalid @enderror"
        {{ $required   ? 'required'  : '' }}
        {{ $disabled   ? 'disabled'  : '' }}
        {{ $readonly   ? 'readonly'  : '' }}
        {{ $maxlength  ? 'maxlength='.$maxlength : '' }}
        {{ $attributes }}
    >{{ old($name, $value) }}</textarea>

    @if($maxlength)
        <div class="d-flex justify-content-end">
            <small class="text-muted" id="{{ $fieldId }}_counter">
                <span id="{{ $fieldId }}_count">{{ strlen(old($name, $value)) }}</span>/{{ $maxlength }}
            </small>
        </div>
    @endif

    @error($name)
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror

    @if($helpText)
        <div class="form-text text-muted">{{ $helpText }}</div>
    @endif
</div>

@if($maxlength)
@push('scripts')
<script>
(function () {
    const ta    = document.getElementById('{{ $fieldId }}');
    const count = document.getElementById('{{ $fieldId }}_count');
    if (!ta || !count) return;
    ta.addEventListener('input', () => { count.textContent = ta.value.length; });
})();
</script>
@endpush
@endif
