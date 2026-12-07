{{-- resources/views/components/form/upload.blade.php --}}
{{--
    Upload de ficheiro simples (sem Dropzone).
    Para upload múltiplo com preview usar form/dropzone ou media/media-upload-zone.

    Uso:
        <x-form.upload name="fp_avatar" label="Foto de perfil" accept="image/*" col="col-md-6" />
        <x-form.upload name="fp_document" label="Documento" accept=".pdf,.doc,.docx" :preview="true" />
--}}
@props([
    'name'       => '',
    'label'      => null,
    'col'        => 'col-12',
    'required'   => false,
    'disabled'   => false,
    'accept'     => '*/*',
    'multiple'   => false,
    'preview'    => false,    {{-- mostra preview da imagem após selecção --}}
    'currentUrl' => null,     {{-- URL do ficheiro actual (edit) --}}
    'help'       => null,
    'maxSize'    => null,     {{-- MB, validação client-side --}}
    'id'         => null,
])

@php
    $fieldId = $id ?? 'upload-' . preg_replace('/[^a-zA-Z0-9_-]/', '_', $name) . '-' . uniqid();
    $isImage  = str_contains($accept, 'image');
@endphp

<div class="{{ $col }}">
    @if($label)
        <label class="form-label" for="{{ $fieldId }}">
            {{ $label }}
            @if($required)<span class="text-danger">*</span>@endif
        </label>
    @endif

    {{-- Preview do ficheiro actual --}}
    @if($currentUrl && $preview && $isImage)
        <div class="mb-2">
            <img
                id="{{ $fieldId }}-current"
                src="{{ $currentUrl }}"
                alt="Ficheiro actual"
                class="rounded"
                style="max-height:100px;max-width:200px;object-fit:cover"
            />
        </div>
    @elseif($currentUrl)
        <div class="mb-2">
            <a href="{{ $currentUrl }}" target="_blank" class="btn btn-sm btn-outline-secondary">
                <i class="icon-base bx bx-file me-1"></i>Ver ficheiro actual
            </a>
        </div>
    @endif

    {{-- Preview da nova selecção --}}
    @if($preview && $isImage)
        <div id="{{ $fieldId }}-preview-wrap" class="{{ $currentUrl ? '' : 'd-none' }} mb-2">
            <img
                id="{{ $fieldId }}-preview"
                src="#"
                alt="Preview"
                class="rounded"
                style="max-height:100px;max-width:200px;object-fit:cover"
            />
        </div>
    @endif

    <input
        type="file"
        id="{{ $fieldId }}"
        name="{{ $name }}{{ $multiple ? '[]' : '' }}"
        class="form-control @error($name) is-invalid @enderror"
        accept="{{ $accept }}"
        {{ $multiple ? 'multiple' : '' }}
        {{ $required ? 'required' : '' }}
        {{ $disabled ? 'disabled' : '' }}
    />

    @error($name)
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror

    @if($help)
        <div class="form-text">{{ $help }}</div>
    @elseif($maxSize)
        <div class="form-text">Tamanho máximo: {{ $maxSize }}MB.</div>
    @endif
</div>

@if($preview && $isImage)
    @push('scripts')
    <script>
    document.addEventListener('DOMContentLoaded', function () {
        const input   = document.getElementById('{{ $fieldId }}');
        const preview = document.getElementById('{{ $fieldId }}-preview');
        const wrap    = document.getElementById('{{ $fieldId }}-preview-wrap');
        if (!input || !preview) return;

        input.addEventListener('change', function () {
            const file = this.files[0];
            if (!file || !file.type.startsWith('image/')) return;
            const reader = new FileReader();
            reader.onload = e => {
                preview.src = e.target.result;
                wrap.classList.remove('d-none');
            };
            reader.readAsDataURL(file);
        });

        @if($maxSize)
        input.addEventListener('change', function () {
            const maxBytes = {{ $maxSize }} * 1024 * 1024;
            if (this.files[0] && this.files[0].size > maxBytes) {
                alert('O ficheiro excede o tamanho máximo de {{ $maxSize }}MB.');
                this.value = '';
                wrap.classList.add('d-none');
            }
        });
        @endif
    });
    </script>
    @endpush
@endif
