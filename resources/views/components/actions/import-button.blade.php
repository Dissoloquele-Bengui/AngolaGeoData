{{-- resources/views/components/actions/import-button.blade.php --}}
{{--
    Botão que abre o modal de importação (x-modals.import).

    Uso:
        <x-actions.import-button />
        <x-actions.import-button label="Importar utilizadores" />
--}}
@props([
    'label'   => 'Importar',
    'size'    => 'md',
    'modalId' => 'importModal',
])

@php $btnSize = $size === 'sm' ? 'btn-sm' : ''; @endphp

<button
    type="button"
    class="btn btn-outline-primary {{ $btnSize }}"
    data-bs-toggle="modal"
    data-bs-target="#{{ $modalId }}"
>
    <i class="icon-base bx bx-import me-1"></i>
    {{ $label }}
</button>
