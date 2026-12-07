{{-- resources/views/components/table/actions-column.blade.php --}}
{{--
    Botões de acção (Ver / Editar / Eliminar) para uma linha de uma tabela
    simples (não-DataTable) — usado sobretudo por entidades `lookup`.
    O botão Eliminar dispara o modal partilhado <x-modals.confirm-delete />
    (deve estar incluído uma vez na página).
--}}
@props([
    'show'     => null,
    'edit'     => null,
    'delete'   => null,
    'model'    => null,
    'id'       => null,
    'itemName' => null,
])

<div class="dropdown d-flex justify-content-end">
    <button
        type="button"
        class="btn btn-icon btn-sm btn-text-secondary rounded-pill dropdown-toggle hide-arrow"
        data-bs-toggle="dropdown"
        aria-expanded="false"
    >
        <i class="bx bx-dots-vertical-rounded icon-md"></i>
    </button>

    <div class="dropdown-menu dropdown-menu-end">

        @isset($show)
        <a class="dropdown-item" href="{{ $show }}">
            <i class="bx bx-show me-2"></i> Ver detalhes
        </a>
        @endisset

        @isset($edit)
        <a class="dropdown-item" href="{{ $edit }}">
            <i class="bx bx-edit-alt me-2"></i> Editar
        </a>
        @endisset

        @isset($show, $edit)
        <div class="dropdown-divider"></div>
        @endisset

        @isset($delete)
        <button
            type="button"
            class="dropdown-item text-danger"
            data-bs-toggle="modal"
            data-bs-target="#confirmDeleteModal"
            data-action="{{ $delete }}"
            data-item-id="{{ $id }}"
            data-item-name="{{ $itemName ?? $id }}"
        >
            <i class="bx bx-trash me-2"></i> Eliminar
        </button>
        @endisset

    </div>
</div>
