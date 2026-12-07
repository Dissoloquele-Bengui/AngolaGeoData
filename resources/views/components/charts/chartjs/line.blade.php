@props([
    'chartId',
    'title'      => null,
    'subtitle'   => null,
    'dataUrl'    => null,
    'series'     => [],
    'categories' => [],
    'height'     => 350,
    'fill'       => false,
    'tension'    => 0.4,
    'period'     => false,
    'yPrefix'    => '',
    'ySuffix'    => '',
    'autoRefresh'=> false,
    'refreshSeconds' => 60,
])

@php
    $defaultColors = ['#696cff','#71dd37','#ff3e1d','#ffab00','#03c3ec','#8592a3'];
    $staticDatasets = array_map(function ($s, $i) use ($defaultColors, $fill) {
        $color = $s['color'] ?? $defaultColors[$i % count($defaultColors)];
        return [
            'label'           => $s['label'] ?? '',
            'data'            => $s['data'] ?? [],
            'borderColor'     => $color,
            'backgroundColor' => $fill ? $color . '26' : 'transparent',
            'fill'            => $fill,
            'tension'         => {{ $tension }},
            'pointRadius'     => 4,
            'borderWidth'     => 2,
        ];
    }, $series, array_keys($series));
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
        @if($hasDataUrl)
            <div id="{{ $chartId }}-loading" class="position-absolute top-50 start-50 translate-middle">
                <div class="spinner-border text-primary" role="status"><span class="visually-hidden">Carregando...</span></div>
            </div>
        @endif
        <div class="chart-wrapper" style="{{ $hasDataUrl ? 'opacity: 0; transition: opacity 0.3s' : '' }}">
            <canvas id="{{ $chartId }}" class="chartjs" data-height="{{ $height }}"></canvas>
        </div>
        <div id="{{ $chartId }}-error" class="alert alert-danger d-none small mb-0 mt-2"></div>
    </div>
</div>

@push('scripts')
<script>
(function () {
    const canvas = document.getElementById('{{ $chartId }}');
    const loadingEl = document.getElementById('{{ $chartId }}-loading');
    const errorEl = document.getElementById('{{ $chartId }}-error');
    const wrapper = canvas?.closest('.chart-wrapper');
    const useAjax = {{ $hasDataUrl ? 'true' : 'false' }};

    if (!canvas || typeof Chart === 'undefined') return;
    canvas.height = {{ $height }};

    const baseOptions = {
        responsive: true,
        maintainAspectRatio: false,
        plugins: { legend: { display: false } },
        scales: {
            y: { ticks: { callback: val => '{{ $yPrefix }}' + val + '{{ $ySuffix }}' }, grid: { color: 'rgba(var(--bs-body-color-rgb), .08)' } },
            x: { grid: { display: false } }
        }
    };

    let chart = null;

    function renderChart(datasets, labels) {
        const config = {
            type: 'line',
            data: { labels, datasets },
            options: { ...baseOptions, plugins: { ...baseOptions.plugins, legend: { display: datasets.length > 1 } } }
        };

        if (chart) {
            chart.data.labels = labels;
            chart.data.datasets = datasets;
            chart.update();
        } else {
            chart = new Chart(canvas.getContext('2d'), config);
        }

        if (loadingEl) loadingEl.style.display = 'none';
        if (wrapper) wrapper.style.opacity = '1';
        if (errorEl) errorEl.classList.add('d-none');
    }

    function showError(msg) {
        if (loadingEl) loadingEl.style.display = 'none';
        if (errorEl) { errorEl.textContent = msg; errorEl.classList.remove('d-none'); }
        console.error('[ChartJS]', msg);
    }

    function fetchData(period = null) {
        if (!useAjax) { renderChart({!! json_encode($staticDatasets) !!}, {!! json_encode($categories) !!}); return; }

        const url = new URL('{!! $dataUrl !!}');
        if (period) url.searchParams.set('period', period);

        fetch(url, { headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' } })
        .then(res => { if (!res.ok) throw new Error('Erro HTTP: ' + res.status); return res.json(); })
        .then(data => {
            let datasets, labels = data.categories || data.labels || [];
            const defaults = ['#696cff','#71dd37','#ff3e1d','#ffab00','#03c3ec','#8592a3'];
            
            if (data.series && Array.isArray(data.series)) {
                datasets = data.series.map((s, i) => ({
                    label: s.name || s.label || `Série ${i+1}`,
                    data: s.data || [],
                    borderColor: s.color ?? defaults[i%defaults.length],
                    backgroundColor: (s.color ?? defaults[i%defaults.length]) + '26',
                    fill: {{ $fill ? 'true' : 'false' }},
                    tension: {{ $tension }},
                    pointRadius: 4, borderWidth: 2
                }));
            } else {
                datasets = [{ label: '', data: data.data || data.series || [], borderColor: defaults[0], backgroundColor: defaults[0]+'26', fill: {{ $fill ? 'true' : 'false' }}, tension: {{ $tension }}, pointRadius: 4, borderWidth: 2 }];
            }
            renderChart(datasets, labels);
        })
        .catch(err => showError('Falha ao carregar dados: ' + err.message));
    }

    document.addEventListener('DOMContentLoaded', () => fetchData());

    @if($period)
    const card = canvas.closest('.card');
    if (card) {
        card.querySelectorAll('[data-period]').forEach(btn => {
            btn.addEventListener('click', e => { e.preventDefault(); fetchData(btn.dataset.period); });
        });
    }
    @endif

    @if($autoRefresh && $hasDataUrl)
    setInterval(() => fetchData(), {{ $refreshSeconds * 1000 }});
    @endif

    @if(!$hasDataUrl)
    renderChart({!! json_encode($staticDatasets) !!}, {!! json_encode($categories) !!});
    @endif
})();
</script>
@endpush