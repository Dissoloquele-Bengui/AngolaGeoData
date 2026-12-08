@extends('site.layout')

@section('conteudo')
@php
    $milhoes = fn (?int $n) => $n ? number_format($n / 1_000_000, 1, ',', ' ') . ' M' : '—';
    $inteiro = fn (int $n) => number_format($n, 0, ',', ' ');
@endphp

{{-- ── Herói ──────────────────────────────────────────────────────────── --}}
<section class="heroi">
    <div class="container">
        <div class="simbolo-grande">@include('site.partials.simbolo', ['tamanho' => 96])</div>
        <h1>Angola<span class="t-geo">Geo</span><span class="t-data">Data</span></h1>
        <p class="lead">
            A API aberta dos dados de Angola — províncias, municípios, comunas, distritos,
            governadores e vice-governadores, prontos para developers.
        </p>
        <div class="chips" aria-label="Endpoints principais">
            <a class="chip" href="{{ route('site.docs') }}#provincias"><span class="metodo">GET</span><span class="rota">/v1/provincias</span></a>
            <a class="chip" href="{{ route('site.docs') }}#municipios">/municipios</a>
            <a class="chip" href="{{ route('site.docs') }}#comunas">/comunas</a>
            <a class="chip" href="{{ route('site.docs') }}#governo"><span class="t-data">/governadores</span></a>
        </div>
        <div class="accoes">
            <a class="botao botao-primario" href="{{ route('site.docs') }}">Ler a documentação</a>
            <a class="botao" href="{{ url('/api/v1/provincias') }}">Ver /v1/provincias em JSON</a>
        </div>
    </div>
</section>

{{-- ── Números (da base de dados) ────────────────────────────────────── --}}
<div class="container">
    <div class="numeros" aria-label="Dados disponíveis">
        <div class="numero"><strong>{{ $inteiro($estatisticas['provincias']) }}</strong><span>províncias</span></div>
        <div class="numero"><strong>{{ $inteiro($estatisticas['municipios']) }}</strong><span>municípios</span></div>
        <div class="numero"><strong>{{ $inteiro($estatisticas['comunas']) }}</strong><span>comunas</span></div>
        <div class="numero"><strong>{{ $inteiro($estatisticas['governadores']) }}</strong><span>governadores provinciais</span></div>
    </div>
</div>

{{-- ── Exemplo real ──────────────────────────────────────────────────── --}}
<section class="seccao">
    <div class="container">
        <div class="seccao-cabecalho">
            <span class="eyebrow">Em 30 segundos</span>
            <h2>Um pedido, dados prontos a usar</h2>
            <p>Sem chave, sem registo. Faça um GET e receba JSON com a divisão administrativa
               actualizada a partir das fontes oficiais.</p>
        </div>
        <div class="duas-colunas">
            <div class="janela">
                <div class="janela-topo"><i></i><i></i><i></i>{{ parse_url($baseApi, PHP_URL_HOST) }}</div>
                <pre style="padding-bottom:6px"><span class="prompt">$</span> curl <span class="cmd-url">{{ $baseApi }}/provincias/11</span></pre>
                @if($exemplo)
                    <pre data-json style="padding-top:0">{{ $exemplo }}</pre>
                @endif
                <div class="janela-rodape"><span class="ok">200 OK</span> application/json · resposta real (listas encurtadas)</div>
            </div>

            @if($luanda)
                <div class="cartao">
                    <div class="provincia-topo">
                        @include('site.partials.simbolo', ['tamanho' => 40])
                        <div>
                            <h3>{{ mb_convert_case($luanda->vc_nome, MB_CASE_TITLE) }}</h3>
                            <small>PROVÍNCIA · CÓDIGO {{ $luanda->it_codigo }}</small>
                        </div>
                    </div>
                    <div class="metricas">
                        <div class="metrica"><span>Municípios</span><strong>{{ $luanda->municipios_count }}</strong></div>
                        <div class="metrica"><span>População</span><strong>{{ $milhoes($luanda->it_populacao) }}</strong></div>
                        <div class="metrica"><span>Área</span><strong>{{ $luanda->vc_extensao ?? '—' }}</strong></div>
                        <div class="metrica"><span>Capital</span><strong>{{ $luanda->vc_capital ? mb_convert_case($luanda->vc_capital, MB_CASE_TITLE) : '—' }}</strong></div>
                    </div>
                    @if($gov = $luanda->governadors->first())
                        <p class="governador">Governador · <b>{{ $gov->vc_nome }}</b></p>
                    @endif
                </div>
            @endif
        </div>
    </div>
</section>

{{-- ── Sobre o projecto ──────────────────────────────────────────────── --}}
<section class="seccao" id="sobre">
    <div class="container">
        <div class="seccao-cabecalho">
            <span class="eyebrow">Sobre o projecto</span>
            <h2>Porque existe o AngolaGeoData</h2>
            <p>Quem desenvolve aplicações para Angola precisa de listas fiáveis de províncias e
               municípios — para formulários, moradas, relatórios, mapas. Essa informação está
               espalhada por vários portais do governo, em páginas pensadas para ler, não para
               programar. Com a nova divisão político-administrativa (21 províncias, 326
               municípios), as listas antigas deixaram de servir.</p>
            <p>O AngolaGeoData junta esses dados num só sítio, num formato estável, e mantém-nos
               actualizados.</p>
        </div>

        <div class="cartoes">
            <div class="cartao">
                <span class="passo">01 · RECOLHA</span>
                <h3>Fontes oficiais</h3>
                <p>Um scraper recolhe os dados dos portais do governo: províncias, governadores,
                   vice-governadores, municípios, administradores e comunas.</p>
            </div>
            <div class="cartao">
                <span class="passo">02 · REVISÃO</span>
                <h3>Painel de gestão</h3>
                <p>Cada recolha é importada sem apagar dados: um campo que a fonte deixe de
                   publicar não se perde. Os dados podem ser revistos e corrigidos no painel.</p>
            </div>
            <div class="cartao">
                <span class="passo">03 · API</span>
                <h3>Aberta e gratuita</h3>
                <p>API REST só de leitura, sem autenticação, com paginação, filtros e pesquisa.
                   Os dados também estão disponíveis em JSON e PHP no repositório.</p>
            </div>
        </div>

        <div class="fontes">
            <span class="muted">Fontes:</span>
            <code>governo.gov.ao</code>
            <code>iapi.gov.ao</code>
            <code>plataformacipra.gov.ao</code>
        </div>
    </div>
</section>

{{-- ── Contribuir ────────────────────────────────────────────────────── --}}
<section class="seccao">
    <div class="container">
        <div class="duas-colunas">
            <div>
                <span class="eyebrow">Código aberto</span>
                <h2>Encontrou um erro nos dados?</h2>
                <p class="muted">Os dados vêm das fontes oficiais e podem ter lacunas — há províncias
                   sem governador publicado e municípios sem data de fundação. Abra uma issue no
                   GitHub com a correcção e a fonte, ou contribua com código.</p>
                <div class="accoes" style="display:flex;gap:12px;flex-wrap:wrap">
                    <a class="botao botao-primario" href="https://github.com/Dissoloquele-Bengui/AngolaGeoData/issues" rel="noopener">Reportar um problema</a>
                    <a class="botao" href="https://github.com/Dissoloquele-Bengui/AngolaGeoData" rel="noopener">Ver o código</a>
                </div>
            </div>
            <div class="cartao">
                <h3>Construído com</h3>
                <p>Laravel 11 · PHP 8.3 · MySQL · Python (scraper). Base gerada com o Express Code
                   e publicada sob a licença MIT.</p>
            </div>
        </div>
    </div>
</section>
@endsection
