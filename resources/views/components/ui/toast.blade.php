{{-- resources/views/components/ui/toast.blade.php --}}
{{--
    Container global de toasts. Incluir UMA VEZ no layout (app.blade.php).
    Expõe a função JS global showToast() para disparar toasts programaticamente.

    Uso no layout:
        <x-ui.toast />

    Uso em JavaScript (qualquer página):
        showToast('Registo guardado com sucesso!', 'success')
        showToast('Erro ao eliminar.', 'danger')
        showToast('Atenção: campos obrigatórios.', 'warning')
        showToast('A processar...', 'info')

    Uso via session flash no controller:
        session()->flash('toast_success', 'Utilizador criado com sucesso!');
        session()->flash('toast_error', 'Erro ao guardar.');
--}}

{{-- Container de posicionamento fixo --}}
<div
    id="toast-container"
    class="toast-container position-fixed bottom-0 end-0 p-3"
    style="z-index: 1090"
    aria-live="polite"
    aria-atomic="true"
></div>

{{-- Flash messages do servidor → dispara toast automaticamente --}}
@if(session('toast_success'))
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            showToast(@json(session('toast_success')), 'success');
        });
    </script>
@endif
@if(session('toast_error') || session('toast_danger'))
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            showToast(@json(session('toast_error') ?? session('toast_danger')), 'danger');
        });
    </script>
@endif
@if(session('toast_warning'))
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            showToast(@json(session('toast_warning')), 'warning');
        });
    </script>
@endif
@if(session('toast_info'))
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            showToast(@json(session('toast_info')), 'info');
        });
    </script>
@endif

@push('scripts')
<script>
/**
 * showToast(message, type, title, delay)
 *
 * @param {string} message  — Texto da mensagem
 * @param {string} type     — success | danger | warning | info | primary | secondary
 * @param {string} title    — Título opcional (usa label do tipo por defeito)
 * @param {number} delay    — Milissegundos antes de fechar (0 = manual)
 */
function showToast(message, type = 'info', title = null, delay = 4000) {
    const iconMap = {
        success:   { icon: 'bx-check-circle',  label: 'Sucesso'     },
        danger:    { icon: 'bx-error-circle',   label: 'Erro'        },
        warning:   { icon: 'bx-error',          label: 'Atenção'     },
        info:      { icon: 'bx-info-circle',    label: 'Informação'  },
        primary:   { icon: 'bx-bell',           label: 'Aviso'       },
        secondary: { icon: 'bx-bell',           label: 'Aviso'       },
    };

    const cfg        = iconMap[type] || iconMap.info;
    const toastTitle = title || cfg.label;
    const toastId    = 'toast-' + Date.now();
    const autoHide   = delay > 0;

    const html = `
        <div id="${toastId}"
             class="bs-toast toast fade show bg-${type}"
             role="alert"
             aria-live="assertive"
             aria-atomic="true"
             ${autoHide ? `data-bs-delay="${delay}" data-bs-autohide="true"` : 'data-bs-autohide="false"'}>
            <div class="toast-header">
                <i class="icon-base bx ${cfg.icon} me-2"></i>
                <div class="me-auto fw-medium">${toastTitle}</div>
                <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Fechar"></button>
            </div>
            <div class="toast-body">${message}</div>
        </div>`;

    const container = document.getElementById('toast-container');
    container.insertAdjacentHTML('beforeend', html);

    const el      = document.getElementById(toastId);
    const bsToast = new bootstrap.Toast(el, { autohide: autoHide, delay });
    bsToast.show();

    // Remove do DOM após fechar
    el.addEventListener('hidden.bs.toast', () => el.remove());
}
</script>
@endpush
