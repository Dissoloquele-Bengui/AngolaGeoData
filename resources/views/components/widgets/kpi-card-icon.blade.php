{{-- resources/views/components/widgets/kpi-card-icon.blade.php --}}
{{--
    Variante do KPI card com ícone à direita e badge colorido.
    Baseado no padrão "Session / Time On Site" do Sneat cards-statistics.

    Uso:
        <x-widgets.kpi-card-icon
            title="Sessões"
            value="58.352"
            icon="bx bx-trending-up"
            color="primary"
            :trend="29"
            subtitle="Última semana"
        />
--}}
@props([
    'title',
    'value',
    'icon'       => 'bx bx-bar-chart',
    'color'      => 'primary',
    'trend'      => null,
    'trendLabel' => null,
    'subtitle'   => null,
    'url'        => null,
    'prefix'     => null,
    'suffix'     => null,
])

@php
    $trendPositive = $trend !== null && $trend >= 0;
    $trendColor    = $trendPositive ? 'success' : 'danger';
    $trendIcon     = $trendPositive ? 'bx-up-arrow-alt' : 'bx-down-arrow-alt';
    $trendValue    = $trend !== null
        ? ($trendPositive ? '+' : '') . $trend . '%'
        : null;
@endphp

<div class="card h-100 {{ $url ? '' : '' }}"
     @if($url) style="cursor:pointer" onclick="window.location='{{ $url }}'" @endif>
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-start">

            <div class="card-info flex-grow-1">
                <p class="text-heading mb-1 fw-medium">{{ $title }}</p>

                <div class="d-flex align-items-center mb-1">
                    <h4 class="card-title mb-0 me-2">
                        @if($prefix)<span class="text-muted fs-6 me-1">{{ $prefix }}</span>@endif
                        {{ $value }}
                        @if($suffix)<span class="text-muted fs-6 ms-1">{{ $suffix }}</span>@endif
                    </h4>
                    @if($trend !== null)
                        <span class="text-{{ $trendColor }} small fw-medium">
                            ({{ $trendValue }})
                        </span>
                    @endif
                </div>

                @if($subtitle || $trendLabel)
                    <span class="text-body-secondary small">{{ $trendLabel ?? $subtitle }}</span>
                @endif
            </div>

            <div class="card-icon flex-shrink-0 ms-3">
                <span class="badge bg-label-{{ $color }} rounded p-2">
                    <i class="icon-base {{ $icon }} icon-lg"></i>
                </span>
            </div>

        </div>
    </div>
</div>
