@props([
    'status'    => '',
    'label'     => '',
    'color'     => 'secondary',
    'items'     => collect(),
    'updateUrl' => null,
    'showUrl'   => null,
    'editUrl'   => null,
    'createUrl' => null,   {{-- URL de criação com status pré-definido (opcional) --}}
    'storeUrl'  => null,   {{-- URL de store para formulário inline (opcional) --}}
    'mini'      => false,  {{-- true → usa card-mini em vez de card completo --}}
])

@php
    $colorMap = [
        'primary'   => ['bg' => 'bg-primary',   'text' => 'text-white', 'border' => 'border-primary'],
        'secondary' => ['bg' => 'bg-secondary',  'text' => 'text-white', 'border' => 'border-secondary'],
        'success'   => ['bg' => 'bg-success',    'text' => 'text-white', 'border' => 'border-success'],
        'danger'    => ['bg' => 'bg-danger',     'text' => 'text-white', 'border' => 'border-danger'],
        'warning'   => ['bg' => 'bg-warning',    'text' => 'text-dark',  'border' => 'border-warning'],
        'info'      => ['bg' => 'bg-info',       'text' => 'text-white', 'border' => 'border-info'],
    ];
    $c = $colorMap[$color] ?? $colorMap['secondary'];
@endphp

<div class="flex-shrink-0 kanban-column d-flex flex-column"
     data-status="{{ $status }}"
     style="width: 280px; min-height: 200px;">

    {{-- Cabeçalho --}}
    <div class="d-flex align-items-center justify-content-between px-3 py-2 rounded-top {{ $c['bg'] }} {{ $c['text'] }}">
        <span class="fw-semibold small">{{ $label }}</span>
        <span class="bg-white bg-opacity-25 badge kanban-count">{{ $items->count() }}</span>
    </div>

    {{-- Cards --}}
    <div class="gap-2 p-2 kanban-column-body d-flex flex-column bg-body-secondary rounded-bottom flex-grow-1"
         style="min-height: 120px;">

        @forelse($items as $item)
            @if($mini)
                {{-- Versão compacta --}}
                <x-kanban.card-mini
                    :item="$item"
                    :color="$color"
                    :showUrl="$showUrl ? str_replace(':id', $item->id, $showUrl) : null"
                />
            @else
                {{-- Versão completa --}}
                <x-kanban.card
                    :item="$item"
                    :color="$color"
                    :showUrl="$showUrl ? str_replace(':id', $item->id, $showUrl) : null"
                    :editUrl="$editUrl ? str_replace(':id', $item->id, $editUrl) : null"
                />
            @endif
        @empty
            <div class="py-4 text-center text-muted" style="font-size: 0.8rem;">
                <i class="mb-1 bx bx-inbox fs-4 d-block"></i>
                Sem registos
            </div>
        @endforelse

        {{-- Slot para cards personalizados --}}
        @if($slot->isNotEmpty())
            {{ $slot }}
        @endif

    </div>

    {{-- Botão de adicionar (rodapé da coluna) --}}
    @if($createUrl || $storeUrl)
        <div class="p-2 border-top bg-body-secondary rounded-bottom">
            <x-kanban.add-card
                :status="$status"
                :createUrl="$createUrl"
                :storeUrl="$storeUrl"
                :inline="(bool) $storeUrl"
            />
        </div>
    @endif

</div>