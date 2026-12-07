{{-- Acções de uma linha na tabela de eliminados: restaurar e eliminar de vez. --}}
@props([
    'restoreUrl'     => null,
    'forceDeleteUrl' => null,
    'itemId'         => null,
    'itemName'       => null,
])

<div class="d-flex gap-1 justify-content-end">
    @if($restoreUrl)
        <form method="POST" action="{{ $restoreUrl }}" class="d-inline">
            @csrf
            <button type="submit" class="btn btn-sm btn-icon btn-label-success" title="Restaurar">
                <i class="bx bx-undo"></i>
            </button>
        </form>
    @endif

    @if($forceDeleteUrl)
        <button type="button"
                class="btn btn-sm btn-icon btn-label-danger"
                title="Eliminar permanentemente"
                data-bs-toggle="modal"
                data-bs-target="#confirmDeleteModal"
                data-action="{{ $forceDeleteUrl }}"
                data-item-id="{{ $itemId }}"
                data-item-name="{{ $itemName ?? $itemId }}"
                data-force="true">
            <i class="bx bx-trash"></i>
        </button>
    @endif
</div>
