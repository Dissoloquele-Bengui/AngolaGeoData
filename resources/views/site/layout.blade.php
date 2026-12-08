<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('titulo', 'AngolaGeoData — a API aberta dos dados de Angola')</title>
    <meta name="description" content="@yield('descricao', 'API aberta e gratuita com a divisão político-administrativa de Angola: províncias, municípios, comunas, distritos, governadores e vice-governadores.')">
    <meta name="theme-color" content="#0D1117">
    <meta property="og:title" content="@yield('titulo', 'AngolaGeoData')">
    <meta property="og:description" content="A API aberta dos dados de Angola, pronta para developers.">
    <meta property="og:type" content="website">
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    {{-- Aplica o tema guardado antes de pintar, para não piscar. --}}
    <script>
        if (localStorage.getItem('agd-tema') === 'claro') document.documentElement.dataset.tema = 'claro';
    </script>
    @vite(['resources/css/site.css', 'resources/js/site.js'])
</head>
<body>
<a class="skip-link" href="#conteudo">Saltar para o conteúdo</a>

<header class="topo">
    <div class="container">
        <a class="marca" href="{{ route('site.home') }}" aria-label="AngolaGeoData — início">
            @include('site.partials.simbolo', ['tamanho' => 28])
            <span class="wordmark">Angola<span class="geo">Geo</span><span class="data">Data</span></span>
        </a>
        <div class="topo-accoes">
            <button type="button" class="botao-tema" data-alternar-tema aria-label="Alternar tema claro/escuro" aria-pressed="false">
                <svg class="icone-sol" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.9 4.9l1.4 1.4M17.7 17.7l1.4 1.4M2 12h2M20 12h2M4.9 19.1l1.4-1.4M17.7 6.3l1.4-1.4"/></svg>
                <svg class="icone-lua" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M21 12.8A9 9 0 1 1 11.2 3a7 7 0 0 0 9.8 9.8Z"/></svg>
            </button>
            <button type="button" class="botao-menu" data-alternar-menu aria-controls="menu-principal" aria-expanded="false" aria-label="Abrir o menu">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path class="menu-aberto-nao" d="M4 7h16M4 12h16M4 17h16"/><path class="menu-aberto-sim" d="M6 6l12 12M18 6 6 18"/></svg>
            </button>
        </div>
        <nav class="nav" id="menu-principal" aria-label="Principal">
            <a href="{{ route('site.home') }}" @if(request()->routeIs('site.home')) aria-current="page" @endif>Início</a>
            <a href="{{ route('site.docs') }}" @if(request()->routeIs('site.docs')) aria-current="page" @endif>Documentação</a>
            <a href="https://github.com/Dissoloquele-Bengui/AngolaGeoData" rel="noopener">GitHub</a>
            <a href="{{ auth()->check() ? route('system.dashboard.index') : route('login') }}">Painel</a>
        </nav>
    </div>
</header>

<main id="conteudo">
    @yield('conteudo')
</main>

<footer class="rodape">
    <div class="container">
        <a class="marca" href="{{ route('site.home') }}">
            @include('site.partials.simbolo', ['tamanho' => 22])
            <span class="wordmark" style="font-size:1.05rem">Angola<span class="geo">Geo</span><span class="data">Data</span></span>
        </a>
        <nav aria-label="Rodapé">
            <a href="{{ route('site.docs') }}">Documentação</a>
            <a href="{{ url('/api/v1/estatisticas') }}">Estado da API</a>
            <a href="https://github.com/Dissoloquele-Bengui/AngolaGeoData" rel="noopener">Código no GitHub</a>
            <a href="{{ route('login') }}">Painel</a>
        </nav>
        <span>Código aberto (MIT) · dados das fontes oficiais de Angola</span>
    </div>
</footer>
</body>
</html>
