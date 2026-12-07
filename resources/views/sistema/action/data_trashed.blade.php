<!--
    data_trashed.blade.php — Partial da coluna "actions" do DataTable de eliminados
    Referenciado em: {Entity}DataTable.php (método trashed) → addColumn('actions', fn($item) => view('{gr}.{sr}.data_trashed', compact('item')))
-->

<x-table.actions-column
    restoreUrl="{{ route('sistema.action.restore', $item->id) }}"
    forceDeleteUrl="{{ route('sistema.action.purge', $item->id) }}"
    :itemId="$item->id"
    :itemName="$item->vc_name"
/>