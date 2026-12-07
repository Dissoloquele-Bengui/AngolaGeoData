{{-- resources/views/components/table/bulk-actions.blade.php --}}
{{--
    Barra de acções em massa para DataTables com checkboxes.
    Aparece apenas quando há linhas seleccionadas.

    Uso (é instanciado automaticamente pelo x-table.index quando bulkActions=true):
        <x-table.bulk-actions tableId="users-table" :deleteUrl="route('users.bulk-destroy')" />

    As acções customizadas são passadas via slot:
        <x-table.bulk-actions tableId="users-table" :deleteUrl="route('users.bulk-destroy')">
            <button class="btn btn-sm btn-outline-warning" onclick="bulkExport()">
                <i class="bx bx-export me-1"></i> Exportar seleccionados
            </button>
        </x-table.bulk-actions>
--}}
@props([
    'tableId',
    'deleteUrl'  => null,
    'exportUrl'  => null,
    'canDelete'  => true,
])

<div id="bulk-bar-{{ $tableId }}"
     class="d-none alert alert-secondary d-flex align-items-center
            justify-content-between flex-wrap gap-2 mb-4 p-3 rounded">

    <span class="text-body">
        <strong id="bulk-count-{{ $tableId }}">0</strong>
        registo(s) seleccionado(s)
    </span>

    <div class="d-flex align-items-center gap-2 flex-wrap">

        {{-- Slot para acções customizadas --}}
        {{ $slot }}

        @if($exportUrl)
            <button
                type="button"
                class="btn btn-sm btn-outline-primary"
                onclick="bulkAction('{{ $exportUrl }}', '#{{ $tableId }}')"
            >
                <i class="bx bx-export me-1"></i> Exportar
            </button>
        @endif

        @if($deleteUrl && $canDelete)
            <button
                type="button"
                class="btn btn-sm btn-danger"
                data-bs-toggle="modal"
                data-bs-target="#confirmDeleteModal"
                data-action="{{ $deleteUrl }}"
                data-bulk="true"
                data-table-id="{{ $tableId }}"
            >
                <i class="bx bx-trash me-1"></i> Eliminar seleccionados
            </button>
        @endif

        <button
            type="button"
            class="btn btn-sm btn-outline-secondary"
            onclick="clearSelection('#{{ $tableId }}')"
        >
            <i class="bx bx-x me-1"></i> Limpar
        </button>

    </div>
</div>

@push('scripts')
<script>
function getSelectedIds(tableId) {
    const ids = [];
    document.querySelectorAll(tableId + ' .dt-checkboxes:checked').forEach(function (cb) {
        const row = cb.closest('tr');
        const dt  = window['dt_' + tableId.replace('#', '')];
        if (dt) {
            const data = dt.row(row).data();
            if (data && data.id) ids.push(data.id);
        }
    });
    return ids;
}

function clearSelection(tableId) {
    document.querySelectorAll(tableId + ' .dt-checkboxes').forEach(cb => {
        cb.checked = false;
        cb.dispatchEvent(new Event('change'));
    });
    const selectAll = document.querySelector(tableId + '_wrapper #select-all-' + tableId.replace('#', ''));
    if (selectAll) selectAll.checked = false;
}

function bulkAction(url, tableId) {
    const ids = getSelectedIds(tableId);
    if (!ids.length) return;

    fetch(url, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
        },
        body: JSON.stringify({ ids }),
    }).then(response => {
        if (response.ok) {
            clearSelection(tableId);
            const dtKey = 'dt_' + tableId.replace('#', '');
            if (window[dtKey]) window[dtKey].ajax.reload();
        }
    });
}
</script>
@endpush
