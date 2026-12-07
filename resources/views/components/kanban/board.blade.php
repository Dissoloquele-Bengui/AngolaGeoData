@props([
    'updateUrl' => null,
])

<div class="gap-3 pb-3 overflow-auto kanban-board d-flex"
     data-update-url="{{ $updateUrl }}"
     id="kanban-board-{{ uniqid() }}">
    {{ $slot }}
</div>

<script>
(function initKanban() {
    if (typeof Sortable === 'undefined') {
        setTimeout(initKanban, 150);
        return;
    }

    document.querySelectorAll('.kanban-column-body').forEach(function (col) {
        Sortable.create(col, {
            group:     'kanban',
            animation: 150,
            handle:    '.kanban-card',
            onEnd: function (evt) {
                const card      = evt.item;
                const id        = card.dataset.id;
                const newStatus = evt.to.closest('.kanban-column').dataset.status;
                const board     = evt.to.closest('.kanban-board');
                const url       = (board.dataset.updateUrl || '').replace(':id', id);

                if (!url || !id) return;

                fetch(url, {
                    method: 'PATCH',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content ?? '',
                    },
                    body: JSON.stringify({ status: newStatus }),
                })
                .then(function (r) {
                    return r.json().then(function (data) {
                        return { ok: r.ok, data };
                    });
                })
                .then(function ({ ok, data }) {
                    if (ok && data.success) {
                        kanbanToast('success', data.message ?? 'Estado actualizado com sucesso.');
                    } else {
                        // Reverter o card para a coluna original
                        evt.from.insertBefore(card, evt.from.children[evt.oldIndex] ?? null);
                        kanbanToast('error', data.message ?? 'Erro ao actualizar o estado.');
                    }
                    // Actualizar contadores das colunas afectadas
                    [evt.from, evt.to].forEach(function (col) {
                        const column = col.closest('.kanban-column');
                        if (!column) return;
                        const badge = column.querySelector('.kanban-count');
                        if (badge) badge.textContent = col.querySelectorAll('.kanban-card').length;
                    });
                })
                .catch(function () {
                    evt.from.insertBefore(card, evt.from.children[evt.oldIndex] ?? null);
                    kanbanToast('error', 'Erro de rede. Tente novamente.');
                });
            },
        });
    });
})();

/**
 * Mostra um toastr — usa a lib toastr se disponível,
 * caso contrário cai para o sistema de toast nativo do Bootstrap (Sneat).
 */
function kanbanToast(type, message) {
    // 1. toastr.js (plugin mais comum no Sneat)
    if (typeof toastr !== 'undefined') {
        toastr.options = {
            closeButton:   true,
            progressBar:   true,
            positionClass: 'toast-top-right',
            timeOut:       4000,
        };
        toastr[type === 'error' ? 'error' : 'success'](message);
        return;
    }

    // 2. Fallback: toast Bootstrap nativo
    const bg      = type === 'error' ? 'bg-danger' : 'bg-success';
    const iconCls = type === 'error' ? 'bx-x-circle'    : 'bx-check-circle';
    const id      = 'kanban-toast-' + Date.now();

    const html = `
        <div id="${id}" class="toast align-items-center text-white ${bg} border-0 position-fixed top-0 end-0 m-3"
             role="alert" style="z-index:9999; min-width:280px;" data-bs-delay="4000">
            <div class="d-flex">
                <div class="toast-body d-flex align-items-center gap-2">
                    <i class="bx ${iconCls} fs-5"></i>
                    ${message}
                </div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
            </div>
        </div>`;

    document.body.insertAdjacentHTML('beforeend', html);
    const toastEl = document.getElementById(id);
    const bsToast = new bootstrap.Toast(toastEl);
    bsToast.show();
    toastEl.addEventListener('hidden.bs.toast', () => toastEl.remove());
}
</script>