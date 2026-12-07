<!--
    data.blade.php — Partial da coluna "actions" do DataTable Yajra
    Referenciado em: {Entity}DataTable.php → addColumn('actions', fn($item) => view('{gr}.{sr}.data', compact('item')))

    Para entidades com modal de edit, o botão Editar chama openModalEdit'($item->id)'
    em vez de navegar para a página de edição.
    O modal (#modalCreateEdit) é incluído no index via @include('{gr}.{sr}._modal_form').
-->

<x-table.actions-column
    showUrl="{{ route('geografia.provincia.show', $item->id) }}"
    <!-- Sem embedded: edição via modal inline -->
    editModal="true"
    editModalId="{{ $item->id }}"
    deleteUrl="{{ route('geografia.provincia.destroy', $item->id) }}"
    :itemId="$item->id"
    :itemName="$item->vc_nome"
>


    <!-- ── Exportar registo individual ────────────────────────────── -->
    <li><hr class="my-1 dropdown-divider"></li>
    <li>
        <a class="dropdown-item" href="{{ route('geografia.provincia.export', ['id' => $item->id]) }}">
            <i class="bx bx-download me-2 text-secondary"></i> Exportar
        </a>
    </li>


</x-table.actions-column>