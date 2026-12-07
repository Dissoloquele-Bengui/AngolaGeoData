@extends('layouts.app')

@section('title', 'Execução #' . $run->id . ' — Recolha de dados')

@section('content')

<x-actions.page-actions
    :title="'Execução #' . $run->id"
    :breadcrumbs="[
        ['label' => 'Dashboard', 'url' => route('system.dashboard.index')],
        ['label' => 'Recolha de dados', 'url' => route('geografia.scraper.index')],
        ['label' => 'Execução #' . $run->id],
    ]"
/>

<div class="row g-4">
    <div class="col-lg-4">
        <div class="card">
            <div class="card-body">
                <dl class="row mb-0 small">
                    <dt class="col-5">Estado</dt>
                    <dd class="col-7"><span id="run-estado" class="badge bg-label-{{ $run->estadoCor() }}">{{ $run->estadoLabel() }}</span></dd>

                    <dt class="col-5">Iniciada por</dt>
                    <dd class="col-7">{{ $run->user?->vc_name ?? 'Linha de comandos' }}</dd>

                    <dt class="col-5">Criada</dt>
                    <dd class="col-7">{{ $run->created_at->format('d/m/Y H:i:s') }}</dd>

                    <dt class="col-5">Duração</dt>
                    <dd class="col-7" id="run-duracao">{{ $run->duracao() ?? '—' }}</dd>

                    <dt class="col-5">Código de saída</dt>
                    <dd class="col-7">{{ $run->it_exit_code ?? '—' }}</dd>

                    <dt class="col-5">Importar no fim</dt>
                    <dd class="col-7">{{ $run->bl_importar ? 'Sim' : 'Não' }}</dd>

                    <dt class="col-5">Importada</dt>
                    <dd class="col-7">{{ $run->ts_imported_at?->format('d/m/Y H:i') ?? '—' }}</dd>
                </dl>

                @if($run->js_resumo)
                    <hr>
                    <p class="small mb-0">
                        Recolhido: {{ $run->js_resumo['provincias'] }} províncias,
                        {{ $run->js_resumo['municipios'] }} municípios,
                        {{ $run->js_resumo['comunas'] }} comunas,
                        {{ $run->js_resumo['distritos'] }} distritos.
                    </p>
                @endif

                @if($run->en_status === \App\Models\ScraperRun::SUCESSO && !$run->ts_imported_at)
                    @can('create', \App\Models\ScraperRun::class)
                        <form method="POST" action="{{ route('geografia.scraper.importar') }}" class="mt-3">
                            @csrf
                            <input type="hidden" name="run_id" value="{{ $run->id }}">
                            <button type="submit" class="btn btn-primary btn-sm">
                                <i class="bx bx-import me-1"></i> Importar para a base de dados
                            </button>
                        </form>
                    @endcan
                @endif

                @if($run->en_status === \App\Models\ScraperRun::PENDENTE && !$filaSincrona)
                    <div class="alert alert-warning small mt-3 mb-0">
                        À espera da fila de trabalhos. Se ficar pendente, confirme que
                        <code>php artisan queue:work</code> está a correr no servidor.
                    </div>
                @endif
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card">
            <div class="card-header"><h6 class="mb-0">Output do scraper</h6></div>
            <div class="card-body">
                <pre id="run-output" class="bg-dark text-light p-3 rounded small mb-0"
                     style="max-height: 60vh; overflow: auto; white-space: pre-wrap;">{{ $run->lt_output ?: 'Ainda sem output.' }}</pre>
            </div>
        </div>
    </div>
</div>

@unless($run->terminou())
@push('scripts')
<script>
    (function () {
        const url = @json(route('geografia.scraper.status', $run->id));
        const output = document.getElementById('run-output');
        const timer = setInterval(async () => {
            try {
                const r = await fetch(url, { headers: { 'Accept': 'application/json' } });
                if (!r.ok) return;
                const d = await r.json();
                const noFim = output.scrollTop + output.clientHeight >= output.scrollHeight - 20;
                output.textContent = d.lt_output || 'Ainda sem output.';
                if (noFim) output.scrollTop = output.scrollHeight;
                document.getElementById('run-duracao').textContent = d.duracao || '—';
                const estado = document.getElementById('run-estado');
                estado.textContent = d.label;
                estado.className = 'badge bg-label-' + d.cor;
                if (d.terminou) {
                    clearInterval(timer);
                    window.location.reload();
                }
            } catch (e) { /* tenta de novo no próximo ciclo */ }
        }, 3000);
    })();
</script>
@endpush
@endunless

@endsection
