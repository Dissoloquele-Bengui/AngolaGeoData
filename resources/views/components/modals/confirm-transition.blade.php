{{-- resources/views/components/modals/confirm-transition.blade.php --}}
<div class="modal fade" id="confirmTransitionModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <div class="modal-header border-0 pb-0">
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
            </div>

            <div class="modal-body px-4 pb-2">

                <div class="text-center mb-4">
                    <div class="avatar avatar-lg bg-label-warning rounded-circle mx-auto mb-3">
                        <i class="icon-base bx bx-question-mark icon-md text-warning"></i>
                    </div>
                    <h5 class="mb-1">Confirmar acção</h5>
                    <p class="text-muted small mb-0">
                        Tem a certeza que deseja
                        <strong id="confirmTransitionLabel"></strong>
                        este registo?
                    </p>
                </div>

                <div class="mb-3">
                    <label for="confirmTransitionComment" class="form-label small fw-medium">
                        Comentário
                        <span id="confirmTransitionCommentRequired" class="text-danger d-none">*</span>
                        <span id="confirmTransitionCommentOptional" class="text-muted fw-normal">(opcional)</span>
                    </label>
                    <textarea
                        id="confirmTransitionComment"
                        name="tx_comment"
                        class="form-control form-control-sm"
                        rows="3"
                        placeholder="Adicione um comentário sobre esta transição..."
                    ></textarea>
                    <div class="invalid-feedback" id="confirmTransitionCommentError">
                        O comentário é obrigatório para esta transição.
                    </div>
                </div>

            </div>

            <div class="modal-footer border-0 justify-content-center gap-2 pt-0">
                <button type="button" class="btn btn-label-secondary waves-effect" data-bs-dismiss="modal">
                    Cancelar
                </button>
                <button type="submit" form="confirmTransitionForm" id="confirmTransitionBtn" class="btn btn-primary waves-effect waves-light">
                    Confirmar
                </button>
            </div>

        </div>
    </div>
</div>

{{-- Form fora do modal para evitar nesting de forms --}}
<form id="confirmTransitionForm" method="POST" action="">
    @csrf
    <input type="hidden" name="tx_comment" id="confirmTransitionCommentHidden" />
</form>

@push('scripts')
<script>
(function () {
    const modalEl = document.getElementById('confirmTransitionModal');
    if (!modalEl) return;

    let requiresComment = false;

    // ── Ao abrir ────────────────────────────────────────────────────────────
    modalEl.addEventListener('show.bs.modal', function (event) {
        const trigger = event.relatedTarget;
        if (!trigger) return;

        requiresComment = trigger.dataset.requiresComment === 'true';

        const label = trigger.dataset.label ?? 'Confirmar';
        const color = trigger.dataset.color ?? 'primary';
        const url   = trigger.dataset.action ?? '';

        // Actualiza a action do form
        document.getElementById('confirmTransitionForm').action = url;

        // Label visual
        document.getElementById('confirmTransitionLabel').textContent = label.toLowerCase();

        // Botão de confirmação
        const btn = document.getElementById('confirmTransitionBtn');
        btn.className   = `btn btn-${color} waves-effect waves-light`;
        btn.textContent = label;

        // Comentário obrigatório ou opcional
        document.getElementById('confirmTransitionCommentRequired').classList.toggle('d-none', !requiresComment);
        document.getElementById('confirmTransitionCommentOptional').classList.toggle('d-none',  requiresComment);

        // Limpar estado anterior
        const textarea = document.getElementById('confirmTransitionComment');
        textarea.value = '';
        textarea.classList.remove('is-invalid');
    });

    // ── Ao fechar ───────────────────────────────────────────────────────────
    modalEl.addEventListener('hidden.bs.modal', function () {
        requiresComment = false;
        const textarea  = document.getElementById('confirmTransitionComment');
        textarea.value  = '';
        textarea.classList.remove('is-invalid');
        document.getElementById('confirmTransitionForm').action = '';
    });

    // ── Submit — valida antes de submeter ───────────────────────────────────
    document.getElementById('confirmTransitionForm').addEventListener('submit', function (e) {
        const textarea = document.getElementById('confirmTransitionComment');
        const comment  = textarea.value.trim();

        if (requiresComment && !comment) {
            e.preventDefault();
            textarea.classList.add('is-invalid');
            document.getElementById('confirmTransitionCommentError').textContent =
                'O comentário é obrigatório para esta transição.';
            textarea.focus();
            return;
        }

        // Sincroniza o textarea com o hidden input do form
        document.getElementById('confirmTransitionCommentHidden').value = comment;
        textarea.classList.remove('is-invalid');
    });
})();
</script>
@endpush