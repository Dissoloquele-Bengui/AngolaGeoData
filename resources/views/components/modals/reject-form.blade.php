{{-- resources/views/components/modals/reject-form.blade.php --}}
{{--
    Modal de rejeição com campo de comentário obrigatório.
    Usado na capability approvable e em transições com needs_comment: true.

    Uso:
        <x-modals.reject-form />

    Disparado por botões com:
        data-bs-target="#rejectFormModal"
        data-action="{{ route('orders.reject', $item) }}"
        data-label="Rejeitar"          ← opcional
        data-placeholder="Motivo..."   ← opcional
--}}

<div class="modal fade" id="rejectFormModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title" id="rejectFormTitle">
                    <i class="icon-base bx bx-x-circle me-2 text-danger"></i>
                    Rejeitar
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
            </div>

            <form id="rejectForm" method="POST">
                @csrf

                <div class="modal-body">

                    <div class="alert alert-warning d-flex gap-2 mb-4">
                        <i class="icon-base bx bx-error flex-shrink-0 mt-1"></i>
                        <span class="small">
                            É obrigatório indicar o motivo da rejeição.
                            Este comentário ficará registado e será visível para o autor.
                        </span>
                    </div>

                    <div class="mb-3">
                        <label for="reject-comment" class="form-label">
                            Motivo da rejeição
                            <span class="text-danger">*</span>
                        </label>
                        <textarea
                            id="reject-comment"
                            name="tx_comment"
                            class="form-control"
                            rows="4"
                            placeholder="Descreva o motivo da rejeição..."
                            required
                            minlength="10"
                            maxlength="1000"
                        ></textarea>
                        <div class="form-text d-flex justify-content-between">
                            <span>Mínimo 10 caracteres.</span>
                            <span>
                                <span id="reject-char-count">0</span>/1000
                            </span>
                        </div>
                        <div class="invalid-feedback">
                            O motivo da rejeição é obrigatório (mínimo 10 caracteres).
                        </div>
                    </div>

                    {{-- Slot para campos extras (ex: data de resolução esperada) --}}
                    {{ $slot }}

                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-label-secondary" data-bs-dismiss="modal">
                        Cancelar
                    </button>
                    <button type="submit" class="btn btn-danger" id="rejectSubmitBtn">
                        <i class="icon-base bx bx-x me-1"></i>
                        <span id="rejectSubmitLabel">Rejeitar</span>
                    </button>
                </div>

            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const modal    = document.getElementById('rejectFormModal');
    const textarea = document.getElementById('reject-comment');
    const counter  = document.getElementById('reject-char-count');

    if (!modal) return;

    // Contador de caracteres
    if (textarea && counter) {
        textarea.addEventListener('input', function () {
            counter.textContent = this.value.length;
        });
    }

    // Preenche o form com os dados do botão que abriu o modal
    modal.addEventListener('show.bs.modal', function (event) {
        const btn         = event.relatedTarget;
        const action      = btn.getAttribute('data-action');
        const label       = btn.getAttribute('data-label') || 'Rejeitar';
        const placeholder = btn.getAttribute('data-placeholder') || 'Descreva o motivo da rejeição...';

        document.getElementById('rejectForm').action = action;
        document.getElementById('rejectFormTitle').innerHTML =
            `<i class="icon-base bx bx-x-circle me-2 text-danger"></i>${label}`;
        document.getElementById('rejectSubmitLabel').textContent = label;
        if (textarea) textarea.placeholder = placeholder;
    });

    // Reset ao fechar
    modal.addEventListener('hidden.bs.modal', function () {
        const form = document.getElementById('rejectForm');
        if (form) form.reset();
        if (counter) counter.textContent = '0';
        if (textarea) textarea.classList.remove('is-invalid');
    });

    // Validação antes de submeter
    const form = document.getElementById('rejectForm');
    if (form) {
        form.addEventListener('submit', function (e) {
            if (!textarea.value.trim() || textarea.value.trim().length < 10) {
                e.preventDefault();
                textarea.classList.add('is-invalid');
                textarea.focus();
            } else {
                textarea.classList.remove('is-invalid');
            }
        });
    }
});
</script>
@endpush
