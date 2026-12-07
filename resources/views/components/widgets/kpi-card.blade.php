{{-- resources/views/components/widgets/kpi-card.blade.php --}}
{{--
    Card KPI principal para dashboards.
    Baseado no padrão card-border-shadow-* do Sneat.

    Uso:
        <x-widgets.kpi-card
            title="Total de Utilizadores"
            value="1.234"
            icon="bx bx-user"
            color="primary"
            :trend="12.5"
            trendLabel="vs mês anterior"
            :url="route('users.index')"
        />

    Cores disponíveis: primary | success | danger | warning | info | secondary
--}}
@props([
    'title',
    'value',
    'icon'        => 'bx bx-bar-chart',
    'color'       => 'primary',
    'trend'       => null,        {{-- número positivo ou negativo, ex: 12.5 ou -3.2 --}}
    'trendLabel'  => null,        {{-- ex: 'vs mês anterior' --}}
    'subtitle'    => null,        {{-- linha abaixo do valor --}}
    'url'         => null,        {{-- torna o card clicável --}}
    'prefix'      => null,        {{-- ex: '$' --}}
    'suffix'      => null,        {{-- ex: '%' --}}
])

@php
    $trendPositive = $trend !== null && $trend >= 0;
    $trendColor    = $trendPositive ? 'success' : 'danger';
    $trendIcon     = $trendPositive ? 'bx-up-arrow-alt' : 'bx-down-arrow-alt';
    $trendValue    = $trend !== null ? abs($trend) . '%' : null;
@endphp

<div class="card card-border-shadow-{{ $color }} h-100 {{ $url ? 'cursor-pointer' : '' }}"
     @if($url) onclick="window.location='{{ $url }}'" style="cursor:pointer" @endif>
    <div class="card-body">

        <div class="d-flex align-items-center mb-3">
            <div class="avatar me-4">
                <span class="avatar-initial rounded bg-label-{{ $color }}">
                    <i class="icon-base {{ $icon }} icon-lg"></i>
                </span>
            </div>
            <h4 class="mb-0">
                @if($prefix)<span class="text-muted fs-6 me-1">{{ $prefix }}</span>@endif
                {{ $value }}
                @if($suffix)<span class="text-muted fs-6 ms-1">{{ $suffix }}</span>@endif
            </h4>
        </div>

        <p class="mb-1 fw-medium">{{ $title }}</p>

        @if($trend !== null || $subtitle)
            <p class="mb-0 small">
                @if($trend !== null)
                    <span class="text-{{ $trendColor }} fw-medium me-1">
                        <i class="icon-base bx {{ $trendIcon }}"></i>
                        {{ $trendValue }}
                    </span>
                @endif
                @if($trendLabel || $subtitle)
                    <span class="text-body-secondary">{{ $trendLabel ?? $subtitle }}</span>
                @endif
            </p>
        @endif

    </div>
</div>
