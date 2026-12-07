{{-- resources/views/components/ui/onboarding-step.blade.php --}}
{{--
    Wrapper que adiciona um atributo data-tour-step a um elemento existente.
    Útil para marcar elementos na página sem precisar de IDs.
    O Driver.js usa o atributo data para identificar o elemento.

    Uso:
        <x-ui.onboarding-step step="create-button" description="Cria um novo registo">
            <a href="{{ route('users.create') }}" class="btn btn-primary">
                Criar utilizador
            </a>
        </x-ui.onboarding-step>

    No array de steps do tour, referenciar como:
        ['element' => '[data-tour-step="create-button"]', 'title' => '...', 'description' => '...']
--}}
@props([
    'step',          {{-- identificador único do step --}}
    'title'       => null,
    'description' => null,
])

<span
    data-tour-step="{{ $step }}"
    @if($title) data-tour-title="{{ $title }}" @endif
    @if($description) data-tour-description="{{ $description }}" @endif
    class="d-contents"
>
    {{ $slot }}
</span>
