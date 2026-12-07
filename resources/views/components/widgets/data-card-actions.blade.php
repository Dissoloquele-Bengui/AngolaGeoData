{{-- resources/views/components/widgets/data-card-actions.blade.php --}}
@props([
    'editUrl'    => null,
    'deleteUrl'  => null,
    'backUrl'    => null,
    'itemId'     => null,
    'itemName'   => null,
    'canEdit'    => true,
    'canDelete'  => true,
    'size'       => 'sm',
])

@php $btnSize = $size === 'sm' ? 'btn-sm' : ''; @endphp

<div class="flex-wrap gap-2 d-flex align-items-center">

    @if($backUrl)
        <a href="{{ $backUrl }}" class="btn btn-label-secondary {{ $btnSize }}">
            <i class="icon-base bx bx-arrow-back me-1"></i> Voltar
        </a>
    @endif

    {{ $slot }}

    @if($editUrl && $canEdit)
        <a href="{{ $editUrl }}" class="btn btn-primary {{ $btnSize }}">
            <i class="icon-base bx bx-edit-alt me-1"></i> Editar
        </a>
    @endif

    @if($deleteUrl && $canDelete)
        <button
            type="button"
            class="btn btn-danger {{ $btnSize }}"
            data-bs-toggle="modal"
            data-bs-target="#confirmDeleteModal"
            data-action="{{ $deleteUrl }}"
            data-item-id="{{ $itemId }}"
            data-item-name="{{ $itemName }}"
        >
            <i class="icon-base bx bx-trash me-1"></i> Eliminar
        </button>
    @endif

</div>
