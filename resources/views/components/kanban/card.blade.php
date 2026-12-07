{{-- resources/views/components/kanban/card.blade.php --}}
{{--
    Card individual do Kanban — arrastável entre colunas.

    Uso:
        <x-kanban.card
            :item="$order"
            color="warning"
            :showUrl="route('orders.show', $order)"
            :editUrl="route('orders.edit', $order)"
        />

    O $item deve ter pelo menos:
        $item->id
        $item->vc_name ou $item->nome_registro (título do card)

    Campos opcionais detectados automaticamente:
        $item->vc_code          — código/referência
        $item->en_status        — badge de status
        $item->user / assignee  — avatar do responsável
        $item->due_date         — data limite com alerta se expirada
        $item->priority         — prioridade (low/medium/high/urgent)
--}}
@props([
    'item',
    'color'   => 'secondary',
    'showUrl' => null,
    'editUrl' => null,
    'fields'  => [],    {{-- campos extra: [['label'=>'...','value'=>'...']] --}}
])

@php
    $title    = $item->vc_name
        ?? $item->vc_title
        ?? $item->nome_registro
        ?? 'Sem título';

    $code     = $item->vc_code ?? $item->vc_reference ?? null;
    $status   = $item->en_status ?? null;
    $dueDate  = $item->ts_due_date ?? $item->due_date ?? null;
    $isOverdue = $dueDate && \Carbon\Carbon::parse($dueDate)->isPast();

    $priorityMap = [
        'low'    => ['label' => 'Baixa',   'color' => 'secondary'],
        'medium' => ['label' => 'Média',   'color' => 'info'],
        'high'   => ['label' => 'Alta',    'color' => 'warning'],
        'urgent' => ['label' => 'Urgente', 'color' => 'danger'],
    ];
    $priority = isset($item->en_priority) ? ($priorityMap[$item->en_priority] ?? null) : null;
@endphp

<div
    class="card border shadow-sm kanban-card"
    data-id="{{ $item->id }}"
    style="cursor:grab"
>
    {{-- Handle de drag --}}
    <div class="kanban-drag-handle position-absolute top-0 end-0 p-2 opacity-0 hover-opacity-100"
         style="transition:opacity .15s">
        <i class="icon-base bx bx-dots-vertical-rounded text-muted"></i>
    </div>

    <div class="card-body p-3">

        {{-- Header: código + prioridade --}}
        @if($code || $priority)
            <div class="d-flex align-items-center justify-content-between mb-2">
                @if($code)
                    <small class="text-muted fw-medium">#{{ $code }}</small>
                @endif
                @if($priority)
                    <span class="badge bg-label-{{ $priority['color'] }} ms-auto">
                        {{ $priority['label'] }}
                    </span>
                @endif
            </div>
        @endif

        {{-- Título --}}
        <p class="mb-2 fw-medium small lh-sm">
            @if($showUrl)
                <a href="{{ $showUrl }}" class="text-heading stretched-link-hack">
                    {{ $title }}
                </a>
            @else
                {{ $title }}
            @endif
        </p>

        {{-- Badge de status --}}
        @if($status)
            <div class="mb-2">
                <span class="badge bg-label-{{ $color }} kanban-status-badge">
                    {{ ucfirst(str_replace('_', ' ', $status)) }}
                </span>
            </div>
        @endif

        {{-- Campos extra --}}
        @foreach($fields as $field)
            @if($field['value'] ?? null)
                <div class="d-flex align-items-center gap-1 mb-1 small text-muted">
                    @if($field['icon'] ?? null)
                        <i class="icon-base {{ $field['icon'] }} icon-xs"></i>
                    @endif
                    {{ $field['value'] }}
                </div>
            @endif
        @endforeach

        {{-- Slot para conteúdo extra --}}
        @if($slot->isNotEmpty())
            <div class="mt-2">{{ $slot }}</div>
        @endif

        {{-- Footer: data + responsável + acções --}}
        <div class="d-flex align-items-center justify-content-between mt-3 pt-2 border-top">

            {{-- Data limite --}}
            @if($dueDate)
                <small class="{{ $isOverdue ? 'text-danger' : 'text-muted' }} d-flex align-items-center gap-1">
                    <i class="icon-base bx bx-calendar{{ $isOverdue ? '-x' : '' }} icon-xs"></i>
                    {{ \Carbon\Carbon::parse($dueDate)->format('d/m/Y') }}
                </small>
            @else
                <span></span>
            @endif

            {{-- Acções --}}
            <div class="d-flex gap-1">
                @if($editUrl)
                    <a
                        href="{{ $editUrl }}"
                        class="btn btn-icon btn-xs btn-text-secondary"
                        title="Editar"
                        onclick="event.stopPropagation()"
                    >
                        <i class="icon-base bx bx-edit-alt icon-xs"></i>
                    </a>
                @endif
                @if($showUrl)
                    <a
                        href="{{ $showUrl }}"
                        class="btn btn-icon btn-xs btn-text-secondary"
                        title="Ver detalhes"
                        onclick="event.stopPropagation()"
                    >
                        <i class="icon-base bx bx-show icon-xs"></i>
                    </a>
                @endif
            </div>
        </div>

    </div>
</div>

@once
    @push('scripts')
    <script>
    // Mostrar handle ao hover
    document.addEventListener('mouseover', e => {
        const card = e.target.closest('.kanban-card');
        if (card) card.querySelector('.kanban-drag-handle')?.classList.add('opacity-100');
    });
    document.addEventListener('mouseout', e => {
        const card = e.target.closest('.kanban-card');
        if (card) card.querySelector('.kanban-drag-handle')?.classList.remove('opacity-100');
    });
    </script>
    @endpush
@endonce
