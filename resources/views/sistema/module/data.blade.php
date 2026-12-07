<!--
    data.blade.php — Partial da coluna "actions" do DataTable Yajra
    Referenciado em: {Entity}DataTable.php → addColumn('actions', fn($item) => view('{gr}.{sr}.data', compact('item')))

    Para entidades com modal de edit, o botão Editar chama openModalEdit'($item->id)'
    em vez de navegar para a página de edição.
    O modal (#modalCreateEdit) é incluído no index via @include('{gr}.{sr}._modal_form').
-->

<x-table.actions-column
    showUrl="{{ route('sistema.module.show', $item->id) }}"
    <!-- Sem embedded: edição via modal inline -->
    editModal="true"
    editModalId="{{ $item->id }}"
    deleteUrl="{{ route('sistema.module.destroy', $item->id) }}"
    :itemId="$item->id"
    :itemName="$item->vc_name"
>




</x-table.actions-column>