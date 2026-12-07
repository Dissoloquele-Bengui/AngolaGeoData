{{-- resources/views/components/actions/template-button.blade.php --}}
{{--
    Botão de download do template de importação.

    Uso:
        <x-actions.template-button :url="route('users.import.template')" />
--}}
@props([
    'url',
    'label' => 'Template',
    'size'  => 'md',
])

@php $btnSize = $size === 'sm' ? 'btn-sm' : ''; @endphp

<a
    href="{{ $url }}"
    class="btn btn-outline-info {{ $btnSize }}"
    {{-- Impede que bibliotecas de SPA tentem carregar o Excel via AJAX --}}
    data-turbo="false" 
    data-no-swup
    {{-- target="_blank" ajuda a isolar a requisição de qualquer script da página atual --}}
    target="_blank" 
    title="Descarregar modelo de importação"
>
    <i class="icon-base bx bx-file me-1"></i>
    {{ $label }}
</a>
