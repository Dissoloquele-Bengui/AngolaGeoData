@extends('layouts.app')

@section('title', 'Recolha de dados')

@section('content')

<x-actions.page-actions
    title="Recolha de dados"
    :breadcrumbs="[
        ['label' => 'Dashboard', 'url' => route('system.dashboard.index')],
        ['label' => 'Recolha de dados'],
    ]"
/>

<div class="row g-4 mb-4">
    {{-- ── Correr o scraper ─────────────────────────────────────────────── --}}
    <div class="col-lg-5">
        <div class="card h-100">
            <div class="card-header"><h5 class="mb-0"><i class="bx bx-cloud-download me-1"></i> Correr o scraper</h5></div>
            <div class="card-body">
                <p class="text-muted small">
                    Recolhe os dados de <strong>governo.gov.ao</strong> e <strong>iapi.gov.ao</strong>
                    (províncias, governadores, municípios, comunas e distritos) e grava-os em
                    <code>{{ $ficheiro['caminho'] }}</code>. Pode demorar vários minutos.
                </p>

                @if($activa)
                    <div class="alert alert-info mb-0">
                        Já existe uma execução {{ mb_strtolower($activa->estadoLabel()) }}.
                        <a href="{{ route('geografia.scraper.show', $activa->id) }}" class="alert-link">Acompanhar execução #{{ $activa->id }}</a>
                    </div>
                @else
                    @can('create', \App\Models\ScraperRun::class)
                        <form method="POST" action="{{ route('geografia.scraper.store') }}">
                            @csrf
                            <div class="form-check mb-3">
                                <input class="form-check-input" type="checkbox" name="bl_importar" value="1" id="bl_importar" checked>
                                <label class="form-check-label" for="bl_importar">
                                    Importar para a base de dados quando terminar
                                </label>
                            </div>
                            <button type="submit" class="btn btn-primary"
                                    onclick="return confirm('Iniciar a recolha de dados das fontes oficiais?')">
                                <i class="bx bx-play me-1"></i> Correr o scraper
                            </button>
                        </form>
                    @else
                        <p class="text-muted mb-0">Não tem permissão para correr o scraper.</p>
                    @endcan
                @endif

                @unless($filaSincrona)
                    <p class="form-text mt-3 mb-0">
                        A execução corre na fila de trabalhos: o servidor precisa de ter
                        <code>php artisan queue:work</code> a correr.
                    </p>
                @endunless
            </div>
        </div>
    </div>

    {{-- ── Estado dos dados ─────────────────────────────────────────────── --}}
    <div class="col-lg-7">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0"><i class="bx bx-data me-1"></i> Estado dos dados</h5>
                @can('create', \App\Models\ScraperRun::class)
                    @if($ficheiro['existe'])
                        <form method="POST" action="{{ route('geografia.scraper.importar') }}">
                            @csrf
                            <button type="submit" class="btn btn-sm btn-outline-primary"
                                    onclick="return confirm('Importar o ficheiro de dados actual para a base de dados?')">
                                <i class="bx bx-import me-1"></i> Importar ficheiro para a BD
                            </button>
                        </form>
                    @endif
                @endcan
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-sm mb-2">
                        <thead>
                            <tr>
                                <th></th>
                                <th class="text-end">Províncias</th>
                                <th class="text-end">Municípios</th>
                                <th class="text-end">Comunas</th>
                                <th class="text-end">Distritos</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>Ficheiro de dados</td>
                                @foreach(['provincias', 'municipios', 'comunas', 'distritos'] as $k)
                                    <td class="text-end">{{ $ficheiro['resumo'][$k] ?? '—' }}</td>
                                @endforeach
                            </tr>
                            <tr>
                                <td>Base de dados</td>
                                @foreach(['provincias', 'municipios', 'comunas', 'distritos'] as $k)
                                    <td class="text-end">{{ $baseDados[$k] }}</td>
                                @endforeach
                            </tr>
                        </tbody>
                    </table>
                </div>
                <p class="small text-muted mb-0">
                    @if($ficheiro['existe'])
                        Ficheiro actualizado em {{ $ficheiro['modificado']->format('d/m/Y H:i') }}.
                    @else
                        O ficheiro de dados ainda não existe.
                    @endif
                    A importação actualiza os registos existentes e acrescenta os novos. Um campo vazio na fonte não apaga o valor existente; governadores e vice-governadores substituídos vão para os eliminados.
                </p>
            </div>
        </div>
    </div>
</div>

{{-- ── Histórico ──────────────────────────────────────────────────────── --}}
<div class="card">
    <div class="card-header"><h5 class="mb-0">Execuções</h5></div>
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Estado</th>
                    <th>Iniciada por</th>
                    <th>Criada</th>
                    <th>Duração</th>
                    <th>Recolhido</th>
                    <th>Importada</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse($runs as $run)
                    <tr>
                        <td>{{ $run->id }}</td>
                        <td><span class="badge bg-label-{{ $run->estadoCor() }}">{{ $run->estadoLabel() }}</span></td>
                        <td>{{ $run->user?->vc_name ?? 'Linha de comandos' }}</td>
                        <td>{{ $run->created_at->format('d/m/Y H:i') }}</td>
                        <td>{{ $run->duracao() ?? '—' }}</td>
                        <td class="small">
                            @if($run->js_resumo)
                                {{ $run->js_resumo['provincias'] }} prov. · {{ $run->js_resumo['municipios'] }} mun. · {{ $run->js_resumo['comunas'] }} com.
                            @else
                                —
                            @endif
                        </td>
                        <td>{{ $run->ts_imported_at?->format('d/m/Y H:i') ?? '—' }}</td>
                        <td class="text-end">
                            <a href="{{ route('geografia.scraper.show', $run->id) }}" class="btn btn-sm btn-icon btn-text-secondary" title="Ver detalhe">
                                <i class="bx bx-show"></i>
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="text-center text-muted py-4">Ainda não houve execuções.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($runs->hasPages())
        <div class="card-footer">{{ $runs->links() }}</div>
    @endif
</div>

@endsection
