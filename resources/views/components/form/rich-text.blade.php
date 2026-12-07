{{-- resources/views/components/form/rich-text.blade.php --}}
{{--
    Editor de texto rico com Summernote.

    Uso:
        <x-form.rich-text
            name="tx_description"
            label="Descrição"
            :value="$item->tx_description"
            col="col-12"
        />
--}}
@props([
    'name'        => '',
    'label'       => null,
    'value'       => null,
    'col'         => 'col-12',
    'required'    => false,
    'disabled'    => false,
    'placeholder' => 'Escreva aqui...',
    'height'      => 200,
    'help'        => null,
    'id'          => null,
    'toolbar'     => null,   {{-- null = toolbar padrão --}}
    'minHeight'   => null,
    'maxHeight'   => null,
])

@php
    $fieldId = $id ?? 'rich-text-' . preg_replace('/[^a-zA-Z0-9_-]/', '_', $name) . '-' . uniqid();

    $defaultToolbar = [
        ['style',  ['style']],
        ['font',   ['bold', 'italic', 'underline', 'strikethrough', 'clear']],
        ['para',   ['ul', 'ol', 'paragraph']],
        ['insert', ['link', 'picture', 'hr']],
        ['view',   ['codeview']],
    ];

    $resolvedToolbar = $toolbar ?? $defaultToolbar;
@endphp

<div class="{{ $col }}">
    @if($label)
        <label class="form-label" for="{{ $fieldId }}">
            {{ $label }}
            @if($required)<span class="text-danger">*</span>@endif
        </label>
    @endif

    <div class="@error($name) is-invalid @enderror">
        <textarea
            id="{{ $fieldId }}"
            name="{{ $name }}"
            class="form-control summernote @error($name) is-invalid @enderror"
            {{ $required ? 'required' : '' }}
            {{ $disabled ? 'disabled' : '' }}
        >{{ old($name, $value) }}</textarea>
    </div>

    @error($name)
        <div class="invalid-feedback d-block">{{ $message }}</div>
    @enderror

    @if($help)
        <div class="form-text">{{ $help }}</div>
    @endif
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const el = document.getElementById('{{ $fieldId }}');
    if (!el || typeof $(el).summernote !== 'function') return;

    $(el).summernote({
        placeholder: '{{ $placeholder }}',
        height:      {{ $height }},
        @if($minHeight) minHeight: {{ $minHeight }}, @endif
        @if($maxHeight) maxHeight: {{ $maxHeight }}, @endif
        disabled:    {{ $disabled ? 'true' : 'false' }},
        toolbar:     {!! json_encode($resolvedToolbar) !!},
        lang:        'pt-PT',
        callbacks: {
            onInit: function () {
                // Dark mode compatibility
                const isDark = document.documentElement.getAttribute('data-bs-theme') === 'dark';
                if (isDark) {
                    $(this).closest('.note-editor').addClass('dark-editor');
                }
            }
        }
    });
});
</script>
@endpush
