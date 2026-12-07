{{-- resources/views/components/ui/business-rule-warn.blade.php --}}
{{--
    Aviso de regra de negócio com strategy: warn ou suggest.
    Não bloqueia o submit — apenas avisa o utilizador.

    Uso (strategy: warn):
        <x-ui.business-rule-warn message="O cliente tem pagamentos em atraso." />

    Uso (strategy: suggest — mostra alternativas clicáveis):
        <x-ui.business-rule-warn
            message="A data seleccionada está ocupada."
            :suggestions="[
                ['label' => '14 Jan 2025 às 10:00', 'values' => ['ts_starts_at' => '2025-01-14 10:00']],
                ['label' => '14 Jan 2025 às 14:30', 'values' => ['ts_starts_at' => '2025-01-14 14:30']],
            ]"
        />
--}}
@props([
    'message'     => null,
    'title'       => 'Atenção',
    'suggestions' => [],   {{-- array de ['label' => '...', 'values' => ['campo' => 'valor']] --}}
    'dismissible' => true,
])

@if($message || $slot->isNotEmpty())
    <div class="alert alert-warning {{ $dismissible ? 'alert-dismissible' : '' }} mb-3" role="alert">
        <div class="d-flex align-items-start gap-2">
            <span class="alert-icon rounded-circle flex-shrink-0">
                <i class="icon-base bx bx-error icon-sm"></i>
            </span>
            <div class="flex-grow-1">
                @if($title)
                    <h6 class="alert-heading mb-1">{{ $title }}</h6>
                @endif

                @if($slot->isNotEmpty())
                    {{ $slot }}
                @elseif($message)
                    <p class="mb-0 small">{{ $message }}</p>
                @endif

                {{-- Sugestões clicáveis --}}
                @if(!empty($suggestions))
                    <div class="mt-2">
                        <small class="text-muted d-block mb-1">Alternativas disponíveis:</small>
                        <div class="d-flex flex-wrap gap-2">
                            @foreach($suggestions as $suggestion)
                                <button
                                    type="button"
                                    class="btn btn-sm btn-outline-warning suggestion-btn"
                                    data-values="{{ json_encode($suggestion['values'] ?? []) }}"
                                    onclick="applySuggestion(this)"
                                >
                                    <i class="icon-base bx bx-calendar-check me-1"></i>
                                    {{ $suggestion['label'] }}
                                </button>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>
        </div>

        @if($dismissible)
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fechar"></button>
        @endif
    </div>
@endif

@if(!empty($suggestions))
    @push('scripts')
    <script>
    function applySuggestion(btn) {
        const values = JSON.parse(btn.getAttribute('data-values') || '{}');
        Object.entries(values).forEach(function ([field, value]) {
            // Tenta preencher inputs, selects e flatpickr
            const el = document.querySelector(`[name="${field}"]`);
            if (!el) return;

            if (el._flatpickr) {
                el._flatpickr.setDate(value);
            } else if (el.tagName === 'SELECT' && el.classList.contains('select2-hidden-accessible')) {
                $(el).val(value).trigger('change');
            } else {
                el.value = value;
                el.dispatchEvent(new Event('input', { bubbles: true }));
                el.dispatchEvent(new Event('change', { bubbles: true }));
            }
        });

        // Remove o alerta de aviso após aplicar
        btn.closest('.alert')?.remove();
    }
    </script>
    @endpush
@endif
