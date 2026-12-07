{{-- resources/views/components/ui/badge-status.blade.php --}}
{{--
    Badge de status para usar fora de tabelas — no show, no card, no header.
    Usa bg-label-* do Sneat. Versão maior que table/status-badge.

    Uso:
        <x-ui.badge-status :status="$item->en_status" />
        <x-ui.badge-status status="approved" size="lg" />
        <x-ui.badge-status :status="$item->en_status" :map="$customMap" pill />
--}}
@props([
    'status',
    'size'  => 'md',    {{-- sm | md | lg --}}
    'pill'  => false,
    'icon'  => true,    {{-- mostrar ícone antes do label --}}
    'map'   => [],
])

@php
    $defaultMap = [
        'active'       => ['label' => 'Activo',       'color' => 'success',   'icon' => 'bx bx-check-circle'],
        'inactive'     => ['label' => 'Inactivo',     'color' => 'secondary', 'icon' => 'bx bx-minus-circle'],
        'pending'      => ['label' => 'Pendente',     'color' => 'warning',   'icon' => 'bx bx-time-five'],
        'cancelled'    => ['label' => 'Cancelado',    'color' => 'danger',    'icon' => 'bx bx-x-circle'],
        'completed'    => ['label' => 'Concluído',    'color' => 'primary',   'icon' => 'bx bx-check-double'],
        'scheduled'    => ['label' => 'Agendado',     'color' => 'info',      'icon' => 'bx bx-calendar'],
        'archived'     => ['label' => 'Arquivado',    'color' => 'dark',      'icon' => 'bx bx-archive'],
        'draft'        => ['label' => 'Rascunho',     'color' => 'secondary', 'icon' => 'bx bx-edit'],
        'submitted'    => ['label' => 'Submetido',    'color' => 'info',      'icon' => 'bx bx-send'],
        'approved'     => ['label' => 'Aprovado',     'color' => 'success',   'icon' => 'bx bx-check-shield'],
        'rejected'     => ['label' => 'Rejeitado',    'color' => 'danger',    'icon' => 'bx bx-shield-x'],
        'in_review'    => ['label' => 'Em revisão',   'color' => 'warning',   'icon' => 'bx bx-search'],
        'paid'         => ['label' => 'Pago',         'color' => 'success',   'icon' => 'bx bx-money'],
        'unpaid'       => ['label' => 'Por pagar',    'color' => 'danger',    'icon' => 'bx bx-error-circle'],
        'partial'      => ['label' => 'Parcial',      'color' => 'warning',   'icon' => 'bx bx-adjust'],
        'refunded'     => ['label' => 'Reembolsado',  'color' => 'info',      'icon' => 'bx bx-undo'],
        'in_stock'     => ['label' => 'Em stock',     'color' => 'success',   'icon' => 'bx bx-package'],
        'out_of_stock' => ['label' => 'Sem stock',    'color' => 'danger',    'icon' => 'bx bx-package'],
        'low_stock'    => ['label' => 'Stock baixo',  'color' => 'warning',   'icon' => 'bx bx-error'],
        'true'         => ['label' => 'Sim',          'color' => 'success',   'icon' => 'bx bx-check'],
        'false'        => ['label' => 'Não',          'color' => 'secondary', 'icon' => 'bx bx-x'],
        '1'            => ['label' => 'Sim',          'color' => 'success',   'icon' => 'bx bx-check'],
        '0'            => ['label' => 'Não',          'color' => 'secondary', 'icon' => 'bx bx-x'],
    ];

    $resolved  = array_merge($defaultMap, $map);
    $key       = strtolower((string) $status);
    $config    = $resolved[$key] ?? null;
    $label     = $config['label'] ?? ucfirst(str_replace('_', ' ', $key));
    $color     = $config['color'] ?? 'secondary';
    $iconClass = $config['icon'] ?? null;

    $sizeClass = match($size) {
        'sm'    => 'fs-tiny',
        'lg'    => 'fs-6 px-3 py-1',
        default => '',
    };
@endphp

<span class="badge bg-label-{{ $color }} {{ $pill ? 'rounded-pill' : '' }} {{ $sizeClass }}">
    @if($icon && $iconClass)
        <i class="icon-base {{ $iconClass }} me-1"></i>
    @endif
    {{ $label }}
</span>
