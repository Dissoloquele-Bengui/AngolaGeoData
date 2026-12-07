{{-- resources/views/components/actions/reorder-button.blade.php --}}
{{--
    Botão que activa/desactiva o modo de reordenação (capability sortable).
    Quando activo, as linhas mostram o sortable-handle e o SortableJS fica activo.

    Uso:
        <x-actions.reorder-button tableId="users-table" :url="route('users.reorder')" />
--}}
@props([
    'tableId',
    'url',
    'label'       => 'Reordenar',
    'labelActive' => 'Guardar ordem',
    'size'        => 'md',
])

@php
    $btnId   = 'reorder-btn-' . $tableId;
    $btnSize = $size === 'sm' ? 'btn-sm' : '';
@endphp

<button
    type="button"
    id="{{ $btnId }}"
    class="btn btn-outline-secondary {{ $btnSize }}"
    data-reorder-table="{{ $tableId }}"
    data-reorder-url="{{ $url }}"
    data-active="false"
    onclick="toggleReorderMode(this)"
>
    <i class="icon-base bx bx-sort me-1"></i>
    <span class="reorder-label">{{ $label }}</span>
</button>

@push('scripts')
<script>
function toggleReorderMode(btn) {
    const tableId  = btn.dataset.reorderTable;
    const url      = btn.dataset.reorderUrl;
    const isActive = btn.dataset.active === 'true';

    if (!isActive) {
        // Activar modo reordenação
        btn.dataset.active = 'true';
        btn.classList.remove('btn-outline-secondary');
        btn.classList.add('btn-warning');
        btn.querySelector('.reorder-label').textContent = '{{ $labelActive }}';
        btn.querySelector('.icon-base').className = 'icon-base bx bx-save me-1';

        // Mostrar handles
        document.querySelectorAll('#' + tableId + ' .sort-handle').forEach(el => {
            el.style.display = '';
        });

        // Inicializar SortableJS na tbody
        const tbody = document.querySelector('#' + tableId + ' tbody');
        if (tbody && typeof Sortable !== 'undefined' && !tbody._sortable) {
            tbody._sortable = Sortable.create(tbody, {
                handle: '.sort-handle',
                animation: 150,
            });
        }
    } else {
        // Guardar nova ordem
        btn.disabled = true;
        btn.querySelector('.icon-base').className = 'icon-base bx bx-loader bx-spin me-1';

        const rows = document.querySelectorAll('#' + tableId + ' tbody tr[data-id]');
        const ids  = Array.from(rows).map(r => r.dataset.id);

        fetch(url, {
            method: 'PATCH',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            },
            body: JSON.stringify({ ids }),
        }).then(() => {
            btn.dataset.active = 'false';
            btn.classList.remove('btn-warning');
            btn.classList.add('btn-outline-secondary');
            btn.querySelector('.reorder-label').textContent = '{{ $label }}';
            btn.querySelector('.icon-base').className = 'icon-base bx bx-sort me-1';
            btn.disabled = false;

            // Esconder handles
            document.querySelectorAll('#' + tableId + ' .sort-handle').forEach(el => {
                el.style.display = 'none';
            });

            if (typeof showToast === 'function') {
                showToast('Ordem guardada com sucesso!', 'success');
            }
        });
    }
}
</script>
@endpush
