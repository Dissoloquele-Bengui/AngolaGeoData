{{-- resources/views/components/ui/breadcrumb.blade.php --}}
{{--
    Uso:
        <x-ui.breadcrumb :items="[
            ['label' => 'Dashboard', 'url' => route('system.dashboard.index')],
            ['label' => 'Utilizadores', 'url' => route('users.index')],
            ['label' => 'Criar'],
        ]" />
--}}
@props([
    'items' => [],   {{-- array de ['label' => '...', 'url' => '...'] — o último sem url é o activo --}}
    'style' => 'default',  {{-- default | chevron | arrow --}}
])

@php
    $iconMap = [
        'chevron' => 'bx bx-chevron-right',
        'arrow'   => 'bx bx-right-arrow-circle',
    ];
    $iconClass = $iconMap[$style] ?? null;
    $olClass   = $iconClass ? 'breadcrumb breadcrumb-custom-icon' : 'breadcrumb';
@endphp

<nav aria-label="breadcrumb">
    <ol class="{{ $olClass }} mb-0">
        @foreach($items as $index => $item)
            @php $isLast = $index === array_key_last($items); @endphp

            <li class="breadcrumb-item {{ $isLast ? 'active' : '' }}"
                @if($isLast) aria-current="page" @endif>

                @if(!$isLast && isset($item['url']))
                    <a href="{{ $item['url'] }}">{{ $item['label'] }}</a>
                    @if($iconClass)
                        <i class="breadcrumb-icon icon-base {{ $iconClass }} align-middle"></i>
                    @endif
                @else
                    {{ $item['label'] }}
                @endif
            </li>
        @endforeach
    </ol>
</nav>
