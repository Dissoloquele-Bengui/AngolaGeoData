@props([
    'chartId',
    'title'   => null,
    'subtitle'=> null,
    'dataUrl' => null,
    'series'  => [],
    'labels'  => [],
    'colors'  => [],
    'height'  => 300,
    'doughnut'=> false,
    'period'  => false,
    'autoRefresh' => false,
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
        plugins: { legend: { position: 'bottom' } }
    };

    let chart = null;

    function renderChart(dataValues, labels, colors) {
        const dataset = {
            data: dataValues,
            backgroundColor: colors.map(c => c + 'cc'),
            borderColor: colors,
            borderWidth: 2,
        };
        const config = {
            type: '{{ $doughnut ? "doughnut" : "pie" }}',
            data: { labels, datasets: [dataset] },
            options: baseOptions
        };

        if (chart) {
            chart.data.labels = labels;
            chart.data.datasets[0] = dataset;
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
        if (!useAjax) {
            renderChart({!! json_encode($series) !!}, {!! json_encode($labels) !!}, {!! json_encode($resolvedColors) !!});
            return;
        }

        const url = new URL('{!! $dataUrl !!}');
        if (period) url.searchParams.set('period', period);

        fetch(url, { headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' } })
        .then(res => { if (!res.ok) throw new Error('Erro HTTP: ' + res.status); return res.json(); })
        .then(data => {
            const dataValues = data.series ?? data.data ?? [];
            const labels = data.labels ?? data.categories ?? [];
            const defaults = ['#696cff','#71dd37','#ff3e1d','#ffab00','#03c3ec','#8592a3'];
            const colors = data.colors ?? [...{!! json_encode($resolvedColors) !!}];
            
            // Garantir que há cores suficientes
            while(colors.length < dataValues.length) colors.push(defaults[colors.length % defaults.length]);
            renderChart(dataValues, labels, colors.slice(0, dataValues.length));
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
    renderChart({!! json_encode($series) !!}, {!! json_encode($labels) !!}, {!! json_encode($resolvedColors) !!});
    @endif
})();
</script>
@endpush