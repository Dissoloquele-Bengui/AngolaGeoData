<!--
    data_trashed.blade.php — Partial da coluna "actions" do DataTable de eliminados
    Referenciado em: {Entity}DataTable.php (método trashed) → addColumn('actions', fn($item) => view('{gr}.{sr}.data_trashed', compact('item')))
-->

<x-table.trashed-actions
    restoreUrl="{{ route('geografia.vice_governador.restore', $item->id) }}"
    forceDeleteUrl="{{ route('geografia.vice_governador.purge', $item->id) }}"
    :itemId="$item->id"
    :itemName="$item->vc_nome"
/>