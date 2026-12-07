{{-- resources/views/components/charts/apexcharts/donut.blade.php --}}
@props([
    'chartId',
    'title'       => null,
    'subtitle'    => null,
    'dataUrl'     => null,  // ← Nova prop: URL para fetch AJAX
    'series'      => [],    // ← Mantém para fallback estático
    'labels'      => [],
    'colors'      => [],
    'height'      => 350,
    'legend'      => 'bottom',
    'centerLabel' => null,
    'centerValue' => null,
    'period'      => false,
    'autoRefresh' => false, // ← Opcional: refresh automático
    'refreshSeconds' => 60,
])

@php
    $defaultColors  = ['#696cff','#71dd37','#ff3e1d','#ffab00','#03c3ec','#8592a3'];
    $resolvedColors = count($colors) ? $colors : array_slice($defaultColors, 0, count($series));
    $hasDataUrl = filled($dataUrl);
@endphp

<div class="card h-100">
    @if($title || $period)
        <div class="card-header d-flex align-items-center justify-content-between">
            <div>
                @if($title)<h5 class="card-title mb-0">{{ $title }}</h5>@endif
                @if($subtitle)<small class="text-body-secondary">{{ $subtitle }}</small>@endif
            </div>
            @if($period)
                <div class="dropdown">
                    <button type="button" class="btn dropdown-toggle px-0" data-bs-toggle="dropdown">
                        <i class="icon-base bx bx-calendar"></i>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a href="javascript:void(0);" class="dropdown-item" data-period="today">Hoje</a></li>
                        <li><a href="javascript:void(0);" class="dropdown-item" data-period="week">Última semana</a></li>
                        <li><a href="javascript:void(0);" class="dropdown-item" data-period="month">Último mês</a></li>
                        <li><a href="javascript:void(0);" class="dropdown-item" data-period="year">Último ano</a></li>
                    </ul>
                </div>
            @endif
        </div>
    @endif
    <div class="card-body position-relative">
        {{-- Loading state --}}
        @if($hasDataUrl)
            <div id="{{ $chartId }}-loading" class="position-absolute top-50 start-50 translate-middle">
                <div class="spinner-border text-primary" role="status">
                    <span class="visually-hidden">Carregando...</span>
                </div>
            </div>
        @endif
        {{-- Chart container --}}
        <div id="{{ $chartId }}" style="{{ $hasDataUrl ? 'opacity: 0; transition: opacity 0.3s' : '' }}"></div>
        {{-- Error state --}}
        <div id="{{ $chartId }}-error" class="alert alert-danger d-none small mb-0"></div>
    </div>
</div>

@push('scripts')
<script>
(function () {
    const chartId = '{{ $chartId }}';
    const el = document.getElementById(chartId);
    const loadingEl = document.getElementById(chartId + '-loading');
    const errorEl = document.getElementById(chartId + '-error');
    
    if (!el || typeof ApexCharts === 'undefined') return;

    const baseConfig = {
        series:  [],
        labels:  [],
        colors:  {!! json_encode($resolvedColors) !!},
        chart:   { type: 'donut', height: {{ $height }} },
        legend:  { position: '{{ $legend }}' },
        plotOptions: {
            pie: {
                donut: {
                    size: '70%',
                    labels: {
                        show: {{ $centerLabel || $centerValue ? 'true' : 'false' }},
                        total: {
                            show: true,
                            label: '{{ $centerLabel ?? 'Total' }}',
                            formatter: () => '{{ $centerValue ?? '' }}',
                        }
                    }
                }
            }
        },
        stroke:  { show: false },
        tooltip: { theme: document.documentElement.getAttribute('data-bs-theme') || 'light' },
    };

    let chart = null;

    function renderChart(series, labels) {
        const config = {
            ...baseConfig,
            series: series,
            labels: labels,
        };

        if (chart) {
            chart.updateOptions(config);
        } else {
            chart = new ApexCharts(el, config);
            chart.render();
        }

        // Mostra o gráfico e esconde loading
        if (loadingEl) loadingEl.style.display = 'none';
        el.style.opacity = '1';
        if (errorEl) errorEl.classList.add('d-none');
    }

    function showError(message) {
        if (loadingEl) loadingEl.style.display = 'none';
        if (errorEl) {
            errorEl.textContent = message;
            errorEl.classList.remove('d-none');
        }
        console.error('[Chart]', message);
    }

    function fetchData(period = null) {
        if (!'{{ $hasDataUrl ? 'true' : 'false' }}') {
            // Fallback estático
            renderChart({!! json_encode($series) !!}, {!! json_encode($labels) !!});
            return;
        }

        const url = new URL('{!! $dataUrl !!}');
        if (period) url.searchParams.set('period', period);

        fetch(url, {
            headers: {
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(res => {
            if (!res.ok) throw new Error('Erro HTTP: ' + res.status);
            return res.json();
        })
        .then(data => {
            // Suporta formato { series, labels } ou array direto
            const series = data.series ?? data.data ?? data;
            const labels = data.labels ?? data.categories ?? [];
            renderChart(series, labels);
        })
        .catch(err => showError('Falha ao carregar dados: ' + err.message));
    }

    // Inicialização
    document.addEventListener('DOMContentLoaded', () => fetchData());

    // Period selector
    @if($period)
    document.querySelectorAll('[data-period]').forEach(btn => 
        btn.addEventListener('click', (e) => {
            e.preventDefault();
            fetchData(btn.dataset.period);
        }));
    @endif

    // Auto-refresh opcional
    @if($autoRefresh && $hasDataUrl)
    setInterval(() => fetchData(), {{ $refreshSeconds * 1000 }});
    @endif

    // Fallback estático se não houver dataUrl
    @if(!$hasDataUrl)
    renderChart({!! json_encode($series) !!}, {!! json_encode($labels) !!});
    @endif
})();
</script>
@endpush