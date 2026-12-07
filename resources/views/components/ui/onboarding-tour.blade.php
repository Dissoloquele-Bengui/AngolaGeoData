{{-- resources/views/components/ui/onboarding-tour.blade.php --}}
{{--
    Tour de onboarding com Driver.js.
    Incluir na página onde o tour deve correr.

    Uso:
        <x-ui.onboarding-tour
            tourKey="users-index"
            :steps="[
                ['element' => '#btn-create-user',  'title' => 'Criar utilizador',    'description' => 'Clique aqui para criar um novo utilizador.'],
                ['element' => '#users-table',       'title' => 'Lista de utilizadores','description' => 'Aqui pode ver e gerir todos os utilizadores.'],
                ['element' => '#filter-panel',      'title' => 'Filtros',             'description' => 'Use os filtros para encontrar utilizadores rapidamente.'],
            ]"
        />

    tourKey — chave única usada para guardar no localStorage se o utilizador já viu o tour.
    Adicionar <x-ui.onboarding-button tourKey="users-index" /> em qualquer parte da página
    para permitir re-iniciar o tour manualmente.
--}}
@props([
    'tourKey',
    'steps'    => [],
    'autoStart'=> true,    {{-- inicia automaticamente se o utilizador ainda não viu --}}
    'lang'     => 'pt',
])

@push('scripts')
<script>
(function () {
    'use strict';

    const TOUR_KEY  = 'tour_seen_{{ $tourKey }}';
    const steps     = {!! json_encode($steps) !!};
    const autoStart = {{ $autoStart ? 'true' : 'false' }};

    if (!steps.length) return;

    function buildDriver() {
        return window.driver.js.driver({
            animate: true,
            overlayOpacity: 0.6,
            showProgress: true,
            showButtons: ['next', 'previous', 'close'],
            nextBtnText: 'Seguinte →',
            prevBtnText: '← Anterior',
            doneBtnText: 'Concluir',
            progressText: '{{"{current}"}} de {{"{total}"}}',
            steps: steps.map(function (s) {
                return {
                    element: s.element,
                    popover: {
                        title:       s.title || '',
                        description: s.description || '',
                        side:        s.side || 'bottom',
                        align:       s.align || 'start',
                    }
                };
            }),
            onDestroyed: function () {
                localStorage.setItem(TOUR_KEY, '1');
            }
        });
    }

    // Expõe função global para o botão de re-início
    window['startTour_{{ $tourKey }}'] = function () {
        buildDriver().drive();
    };

    // Auto-start se ainda não viu
    if (autoStart && !localStorage.getItem(TOUR_KEY)) {
        document.addEventListener('DOMContentLoaded', function () {
            // Pequeno delay para garantir que a página está renderizada
            setTimeout(function () {
                buildDriver().drive();
            }, 600);
        });
    }
})();
</script>
@endpush
