{{-- resources/views/components/ui/empty-state.blade.php --}}
{{--
    Estado vazio para páginas inteiras (diferente do table/empty que é para linhas de tabela).
    Usado quando não há dados para mostrar numa secção ou view completa.

    Uso:
        <x-ui.empty-state
            icon="bx bx-folder-open"
            title="Nenhum relatório encontrado"
            description="Ainda não existem relatórios para este período."
            :action="['url' => route('reports.create'), 'label' => 'Criar relatório']"
        />
--}}
@props([
    'icon'        => 'bx bx-inbox',
    'title'       => 'Sem resultados',
    'description' => null,
    'action'      => null,   {{-- ['url' => '...', 'label' => '...', 'icon' => '...'] --}}
    'size'        => 'md',   {{-- sm | md | lg --}}
])

@php
    $sizeMap = [
        'sm' => ['wrap' => 'py-6',  'avatar' => 'avatar-md',  'title' => 'h6', 'iconSize' => 'icon-md'],
        'md' => ['wrap' => 'py-10', 'avatar' => 'avatar-xl',  'title' => 'h5', 'iconSize' => 'icon-lg'],
        'lg' => ['wrap' => 'py-16', 'avatar' => 'avatar-xxl', 'title' => 'h4', 'iconSize' => 'bx-lg'],
    ];
    $s = $sizeMap[$size] ?? $sizeMap['md'];
@endphp

<div class="text-center {{ $s['wrap'] }} px-4">

    <div class="avatar {{ $s['avatar'] }} bg-label-secondary rounded-circle mx-auto mb-4">
        <i class="icon-base {{ $icon }} {{ $s['iconSize'] }}"></i>
    </div>

    <{{ $s['title'] }} class="mb-2">{{ $title }}</{{ $s['title'] }}>

    @if($description)
        <p class="text-muted mb-4 mx-auto" style="max-width:400px">
            {{ $description }}
        </p>
    @endif

    @if($slot->isNotEmpty())
        <div class="mb-4">{{ $slot }}</div>
    @endif

    @if($action)
        <a href="{{ $action['url'] }}" class="btn btn-primary">
            <i class="{{ $action['icon'] ?? 'bx bx-plus' }} me-1"></i>
            {{ $action['label'] ?? 'Criar' }}
        </a>
    @endif

</div>
