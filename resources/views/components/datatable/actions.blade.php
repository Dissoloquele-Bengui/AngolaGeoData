{{-- View simples para renderização no DataTable (sem componentes Blade) --}}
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

        @isset($route_show)
        <a class="dropdown-item" href="{{ $route_show }}">
            <i class="bx bx-show me-2"></i> Ver detalhes
        </a>
        @endisset

        @isset($route_edit)
        <a class="dropdown-item" href="{{ $route_edit }}">
            <i class="bx bx-edit-alt me-2"></i> Editar
        </a>
        @endisset

        @isset($route_show, $route_edit)
        <div class="dropdown-divider"></div>
        @endisset

        @isset($route_delete)
        <button
            type="button"
            class="dropdown-item text-danger"
            data-bs-toggle="modal"
            data-bs-target="#confirmDeleteModal"
            data-action="{{ $route_delete }}"
            data-item-id="{{ $id }}"
            data-item-name="{{ $item_name ?? $id }}"
        >
            <i class="bx bx-trash me-2"></i> Eliminar
        </button>
        @endisset

    </div>
</div>
