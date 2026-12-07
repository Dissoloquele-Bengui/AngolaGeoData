{{-- resources/views/components/modals/confirm-delete.blade.php --}}
{{--
    Modal de confirmação de eliminação.
    Incluir UMA VEZ por página (ex: no layout ou no final de cada index/show).
    Recebe os dados via data attributes dos botões que o disparam.

    Uso no layout ou nas páginas:
        <x-modals.confirm-delete />

    Os botões que disparam este modal (ex: em actions-column) devem ter:
        data-bs-toggle="modal"
        data-bs-target="#confirmDeleteModal"
        data-action="{{ route('users.destroy', $item) }}"
        data-item-name="{{ $item->vc_name }}"
        data-force="true"   ← opcional, para force delete
--}}

<div class="modal fade" id="confirmDeleteModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content">

            <div class="modal-header border-0 pb-0">
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
            </div>

            <div class="modal-body text-center px-4 pb-2">
                <div class="avatar avatar-lg bg-label-danger rounded-circle mx-auto mb-3">
                    <i class="icon-base bx bx-trash icon-md text-danger"></i>
                </div>
                <h5 class="mb-1" id="confirmDeleteTitle">Eliminar registo</h5>
                <p class="text-muted small mb-0" id="confirmDeleteMessage">
                    Tem a certeza que deseja eliminar
                    <strong id="confirmDeleteName"></strong>?
                    Esta acção pode ser revertida através dos eliminados.
                </p>
                <p class="text-danger small mt-2 d-none" id="confirmForceDeleteMessage">
                    <i class="icon-base bx bx-error me-1"></i>
                    Eliminação permanente — esta acção <strong>não pode ser desfeita</strong>.
                </p>
            </div>

            <div class="modal-footer border-0 justify-content-center gap-2 pt-2">
                <button type="button" class="btn btn-label-secondary" data-bs-dismiss="modal">
                    Cancelar
                </button>
                <form id="confirmDeleteForm" method="POST" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-danger" id="confirmDeleteBtn">
                        <i class="icon-base bx bx-trash me-1"></i>
                        Eliminar
                    </button>
                </form>
            </div>

        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const modal = document.getElementById('confirmDeleteModal');
    if (!modal) return;

    modal.addEventListener('show.bs.modal', function (event) {
        const btn       = event.relatedTarget;
        const action    = btn.getAttribute('data-action');
        const itemName  = btn.getAttribute('data-item-name') || '';
        const isForce   = btn.getAttribute('data-force') === 'true';
        const isBulk    = btn.getAttribute('data-bulk') === 'true';

        // Actualiza form action
        document.getElementById('confirmDeleteForm').action = action;

        // Actualiza mensagem
        document.getElementById('confirmDeleteName').textContent = itemName;

        const forceMsg = document.getElementById('confirmForceDeleteMessage');
        const stdMsg   = document.getElementById('confirmDeleteMessage');

        if (isForce) {
            forceMsg.classList.remove('d-none');
            document.getElementById('confirmDeleteTitle').textContent = 'Eliminar permanentemente';
        } else {
            forceMsg.classList.add('d-none');
            document.getElementById('confirmDeleteTitle').textContent = isBulk
                ? 'Eliminar seleccionados'
                : 'Eliminar registo';
        }

        if (isBulk) {
            stdMsg.innerHTML = 'Tem a certeza que deseja eliminar os registos seleccionados?';
            // Adiciona os IDs seleccionados como campos hidden
            const tableId = btn.getAttribute('data-table-id');
            if (tableId && typeof getSelectedIds === 'function') {
                const ids = getSelectedIds('#' + tableId);
                const form = document.getElementById('confirmDeleteForm');
                form.querySelectorAll('input[name="ids[]"]').forEach(el => el.remove());
                ids.forEach(id => {
                    const inp = document.createElement('input');
                    inp.type  = 'hidden';
                    inp.name  = 'ids[]';
                    inp.value = id;
                    form.appendChild(inp);
                });
            }
        }
    });
});
</script>
@endpush
