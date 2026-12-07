{{-- resources/views/components/table/status-badge.blade.php --}}
{{--
    Badge de status para colunas de tabela e cards.
    Mapeia valores de status para cores e labels Bootstrap.

    Uso:
        <x-table.status-badge :status="$item->en_status" />
        <x-table.status-badge status="approved" />
        <x-table.status-badge :status="$item->en_status" :map="$customMap" />

    Map customizado (opcional):
        :map="['published' => ['label' => 'Publicado', 'color' => 'success']]"
--}}
@props([
    'status',
    'map' => [],
])

@php
    // Mapa padrão de status → [label, color]
    // Cores disponíveis: primary, secondary, success, danger, warning, info, dark
    $defaultMap = [
        // Genéricos
        'active'      => ['label' => 'Activo',      'color' => 'success'],
        'inactive'    => ['label' => 'Inactivo',    'color' => 'secondary'],
        'pending'     => ['label' => 'Pendente',    'color' => 'warning'],
        'cancelled'   => ['label' => 'Cancelado',   'color' => 'danger'],
        'completed'   => ['label' => 'Concluído',   'color' => 'primary'],
        'scheduled'   => ['label' => 'Agendado',    'color' => 'info'],
        'archived'    => ['label' => 'Arquivado',   'color' => 'dark'],
        'deleted'     => ['label' => 'Eliminado',   'color' => 'danger'],

        // Aprovação
        'draft'       => ['label' => 'Rascunho',    'color' => 'secondary'],
        'submitted'   => ['label' => 'Submetido',   'color' => 'info'],
        'approved'    => ['label' => 'Aprovado',    'color' => 'success'],
        'rejected'    => ['label' => 'Rejeitado',   'color' => 'danger'],
        'in_review'   => ['label' => 'Em revisão',  'color' => 'warning'],

        // Pagamentos
        'paid'        => ['label' => 'Pago',        'color' => 'success'],
        'unpaid'      => ['label' => 'Por pagar',   'color' => 'danger'],
        'partial'     => ['label' => 'Parcial',     'color' => 'warning'],
        'refunded'    => ['label' => 'Reembolsado', 'color' => 'info'],

        // Stock
        'in_stock'    => ['label' => 'Em stock',    'color' => 'success'],
        'out_of_stock'=> ['label' => 'Sem stock',   'color' => 'danger'],
        'low_stock'   => ['label' => 'Stock baixo', 'color' => 'warning'],

        // Booleanos
        'true'        => ['label' => 'Sim',         'color' => 'success'],
        'false'       => ['label' => 'Não',         'color' => 'secondary'],
        '1'           => ['label' => 'Sim',         'color' => 'success'],
        '0'           => ['label' => 'Não',         'color' => 'secondary'],
    ];

    // Merge com mapa customizado (o custom tem prioridade)
    $resolvedMap = array_merge($defaultMap, $map);

    $key     = strtolower((string) $status);
    $config  = $resolvedMap[$key] ?? null;
    $label   = $config['label'] ?? ucfirst(str_replace('_', ' ', $key));
    $color   = $config['color'] ?? 'secondary';
@endphp

<span class="badge bg-label-{{ $color }}">
    {{ $label }}
</span>
