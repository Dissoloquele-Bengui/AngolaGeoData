{{-- resources/views/components/ui/business-rule-error.blade.php --}}
{{--
    Área de erros de regras de negócio no topo de formulários.
    Usado em create/edit para entidades com capability `business_rules`.

    Uso:
        <x-ui.business-rule-error :errors="$businessRuleErrors" />

    $businessRuleErrors é um array de strings ou um array associativo:
        ['O stock disponível é insuficiente.', 'A data não pode ser no passado.']
        ou
        [['rule' => 'stock_check', 'message' => '...', 'field' => 'it_quantity']]
--}}
@props([
    'errors' => [],
])

@if(!empty($errors))
    <div class="alert alert-danger alert-dismissible mb-4" role="alert">
        <div class="d-flex align-items-start gap-2">
            <span class="alert-icon rounded-circle flex-shrink-0">
                <i class="icon-base bx bx-error-circle icon-sm"></i>
            </span>
            <div class="flex-grow-1">
                <h6 class="alert-heading mb-2">
                    {{ count($errors) === 1 ? 'Regra de negócio violada' : count($errors) . ' regras de negócio violadas' }}
                </h6>
                <ul class="mb-0 ps-3">
                    @foreach($errors as $error)
                        <li class="small">
                            @if(is_array($error))
                                {{ $error['message'] ?? $error['rule'] ?? json_encode($error) }}
                                @if(isset($error['field']))
                                    <span class="text-muted">(campo: {{ $error['field'] }})</span>
                                @endif
                            @else
                                {{ $error }}
                            @endif
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fechar"></button>
    </div>
@endif
