{{-- resources/views/components/widgets/kpi-card-trend.blade.php --}}
{{--
    Variante do KPI card com mini-gráfico sparkline (ApexCharts).
    Ideal para métricas que evoluem ao longo do tempo.

    Uso:
        <x-widgets.kpi-card-trend
            title="Receita"
            value="$4.679"
            :trend="28.42"
            trendLabel="vs mês anterior"
            chartId="revenue-spark"
            :chartData="[30, 40, 35, 50, 49, 60, 70, 91]"
            color="success"
        />
--}}
@props([
    'title',
    'value',
    'trend'      => null,
    'trendLabel' => null,
    'subtitle'   => null,
    'chartId',
    'chartData'  => [],
    'chartType'  => 'line',    {{-- line | bar | area --}}
    'color'      => 'primary',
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

    $colorMap = [
        'primary'   => '#696cff',
        'success'   => '#71dd37',
        'danger'    => '#ff3e1d',
        'warning'   => '#ffab00',
        'info'      => '#03c3ec',
        'secondary' => '#8592a3',
    ];
    $chartColor = $colorMap[$color] ?? $colorMap['primary'];
@endphp

<div class="card h-100"
     @if($url) style="cursor:pointer" onclick="window.location='{{ $url }}'" @endif>
    <div class="card-body">

        <div class="d-flex justify-content-between align-items-start mb-3">
            <div>
                <p class="text-heading mb-1 fw-medium">{{ $title }}</p>
                <h4 class="mb-0">
                    @if($prefix)<span class="text-muted fs-6 me-1">{{ $prefix }}</span>@endif
                    {{ $value }}
                    @if($suffix)<span class="text-muted fs-6 ms-1">{{ $suffix }}</span>@endif
                </h4>
            </div>
            @if($trend !== null)
                <span class="badge bg-label-{{ $trendColor }}">
                    <i class="icon-base bx {{ $trendIcon }} me-1"></i>{{ $trendValue }}
                </span>
            @endif
        </div>

        @if($trendLabel || $subtitle)
            <p class="text-body-secondary small mb-3">{{ $trendLabel ?? $subtitle }}</p>
        @endif

    </div>

    {{-- Mini gráfico sparkline --}}
    @if(count($chartData))
        <div id="{{ $chartId }}" class="px-2 pb-1"></div>
    @endif
</div>

@if(count($chartData))
    @push('scripts')
    <script>
    (function () {
        const options = {
            series: [{ data: {!! json_encode($chartData) !!} }],
            chart: {
                type: '{{ $chartType }}',
                height: 60,
                sparkline: { enabled: true },
                toolbar: { show: false },
            },
            stroke: { curve: 'smooth', width: 2 },
            fill: {
                type: 'gradient',
                gradient: {
                    shadeIntensity: 0.6,
                    opacityFrom: 0.4,
                    opacityTo: 0.1,
                }
            },
            colors: ['{{ $chartColor }}'],
            tooltip: {
                x: { show: false },
                y: { formatter: val => val }
            }
        };

        const el = document.getElementById('{{ $chartId }}');
        if (el && typeof ApexCharts !== 'undefined') {
            new ApexCharts(el, options).render();
        }
    })();
    </script>
    @endpush
@endif
