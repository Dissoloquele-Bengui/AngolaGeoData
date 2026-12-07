{{-- resources/views/components/kanban/card-mini.blade.php --}}
{{--
    Versão compacta do card Kanban — apenas título e badge.
    Útil para colunas com muitos itens ou boards de alta densidade.

    Uso:
        <x-kanban.card-mini
            :item="$item"
            color="warning"
            :showUrl="route('orders.show', $item)"
        />
--}}
@props([
    'item',
    'color'   => 'secondary',
    'showUrl' => null,
])

@php
    $title = $item->vc_name
        ?? $item->vc_title
        ?? $item->nome_registro
        ?? 'Sem título';
    $code  = $item->vc_code ?? $item->vc_reference ?? null;
@endphp

<div
    class="card border shadow-none kanban-card py-2 px-3 d-flex flex-row align-items-center gap-2"
    data-id="{{ $item->id }}"
    style="cursor:grab"
>
    <i class="icon-base bx bx-menu text-muted kanban-drag-handle flex-shrink-0" style="cursor:grab"></i>

    <div class="flex-grow-1 overflow-hidden">
        <p class="mb-0 small fw-medium text-truncate">
            @if($showUrl)
                <a href="{{ $showUrl }}" class="text-heading">{{ $title }}</a>
            @else
                {{ $title }}
            @endif
        </p>
        @if($code)
            <small class="text-muted">#{{ $code }}</small>
        @endif
    </div>

    <span class="badge bg-label-{{ $color }} flex-shrink-0 kanban-status-badge">
        {{ ucfirst(str_replace('_', ' ', $item->en_status ?? '')) }}
    </span>
</div>
