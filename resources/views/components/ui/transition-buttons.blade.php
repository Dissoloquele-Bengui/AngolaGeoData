{{-- resources/views/components/ui/transition-buttons.blade.php --}}
{{--
    Botões de transição de status para entidades status_dependent.
    Cada transição faz POST para a rota de mudança de status.
    Usa modal de confirmação para transições destrutivas (reject, cancel).

    Uso:
        <x-ui.transition-buttons
            :item="$item"
            :transitions="$transitions"
        />

    $transitions é um array de transições disponíveis para o utilizador actual:
        [
            ['label' => 'Submeter',  'action' => 'submit',  'color' => 'primary',  'icon' => 'bx bx-send',       'confirm' => false],
            ['label' => 'Aprovar',   'action' => 'approve', 'color' => 'success',  'icon' => 'bx bx-check',      'confirm' => true],
            ['label' => 'Rejeitar',  'action' => 'reject',  'color' => 'danger',   'icon' => 'bx bx-x',          'confirm' => true, 'needs_comment' => true],
            ['label' => 'Cancelar',  'action' => 'cancel',  'color' => 'warning',  'icon' => 'bx bx-ban',        'confirm' => true],
        ]

    A rota de transição deve ser: PATCH /{entity}/{id}/transition/{action}
    Ou pode ser passada directamente em cada transição: 'url' => route(...)
--}}
@props([
    'item',
    'transitions'  => [],
    'routePattern' => null,   {{-- ex: 'orders.transition' — gera route($routePattern, [$item, $action]) --}}
    'size'         => 'md',   {{-- sm | md --}}
])

@php
    $btnSize = $size === 'sm' ? 'btn-sm' : '';
@endphp

@if(count($transitions))
    <div class="d-flex flex-wrap gap-2 align-items-center">
        @foreach($transitions as $transition)
            @php
                $action       = $transition['action'];
                $label        = $transition['label'];
                $color        = $transition['color'] ?? 'secondary';
                $icon         = $transition['icon'] ?? 'bx bx-chevron-right';
                $needsConfirm = $transition['confirm'] ?? false;
                $needsComment = $transition['needs_comment'] ?? false;

                // URL da transição
                $url = $transition['url']
                    ?? ($routePattern ? route($routePattern, [$item, $action]) : '#');
            @endphp

            @if($needsComment)
                {{--
                    Transição que requer comentário (ex: Rejeitar)
                    Abre o modal reject-form que tem um campo de texto
                --}}
                <button
                    type="button"
                    class="btn btn-{{ $color }} {{ $btnSize }}"
                    data-bs-toggle="modal"
                    data-bs-target="#rejectFormModal"
                    data-action="{{ $url }}"
                    data-label="{{ $label }}"
                >
                    <i class="icon-base {{ $icon }} me-1"></i>
                    {{ $label }}
                </button>

            @elseif($needsConfirm)
                {{-- Transição que requer confirmação simples --}}
                <button
                    type="button"
                    class="btn btn-{{ $color }} {{ $btnSize }}"
                    data-bs-toggle="modal"
                    data-bs-target="#confirmTransitionModal"
                    data-action="{{ $url }}"
                    data-label="{{ $label }}"
                    data-color="{{ $color }}"
                >
                    <i class="icon-base {{ $icon }} me-1"></i>
                    {{ $label }}
                </button>

            @else
                {{-- Transição directa — POST imediato --}}
                <form action="{{ $url }}" method="POST" class="d-inline">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="btn btn-{{ $color }} {{ $btnSize }}">
                        <i class="icon-base {{ $icon }} me-1"></i>
                        {{ $label }}
                    </button>
                </form>
            @endif

        @endforeach
    </div>
@endif

{{-- Modal de confirmação de transição simples --}}
<div class="modal fade" id="confirmTransitionModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Confirmar acção</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
            </div>
            <div class="modal-body text-center py-4">
                <i class="icon-base bx bx-question-mark bx-lg text-warning mb-3 d-block"></i>
                <p class="mb-0">
                    Tem a certeza que deseja
                    <strong id="transition-label-text"></strong>
                    este registo?
                </p>
            </div>
            <div class="modal-footer justify-content-center">
                <button type="button" class="btn btn-label-secondary" data-bs-dismiss="modal">
                    Cancelar
                </button>
                <form id="transition-form" method="POST" class="d-inline">
                    @csrf
                    <button type="submit" id="transition-confirm-btn" class="btn btn-primary">
                        Confirmar
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const modal = document.getElementById('confirmTransitionModal');
    if (!modal) return;

    modal.addEventListener('show.bs.modal', function (event) {
        const btn    = event.relatedTarget;
        const action = btn.getAttribute('data-action');
        const label  = btn.getAttribute('data-label');
        const color  = btn.getAttribute('data-color') || 'primary';

        document.getElementById('transition-label-text').textContent = label;
        document.getElementById('transition-form').action = action;

        const confirmBtn = document.getElementById('transition-confirm-btn');
        confirmBtn.className = `btn btn-${color}`;
        confirmBtn.textContent = label;
    });
});
</script>
@endpush
