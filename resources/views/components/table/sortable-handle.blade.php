{{-- resources/views/components/table/sortable-handle.blade.php --}}
{{--
    Ícone de drag para reordenação com SortableJS.
    Usado em modo reorder quando a capability `sortable` está activa.

    Uso:
        <x-table.sortable-handle />

    O SortableJS é inicializado no x-table.index quando sortable=true.
    Este componente é usado em tabelas simples (não DataTables):

        @foreach($items as $item)
            <tr data-id="{{ $item->id }}">
                <td><x-table.sortable-handle /></td>
                <td>{{ $item->vc_name }}</td>
                ...
            </tr>
        @endforeach

    Para inicializar manualmente numa tabela simples:
        <script>
        Sortable.create(document.querySelector('#my-table tbody'), {
            handle: '.sort-handle',
            animation: 150,
            onEnd: function() { ... }
        });
        </script>
--}}
@props([
    'title' => 'Arrastar para reordenar',
])

<span
    class="sort-handle d-inline-flex align-items-center text-muted"
    style="cursor: grab; touch-action: none;"
    title="{{ $title }}"
    aria-label="{{ $title }}"
>
    <i class="bx bx-menu icon-md"></i>
</span>
