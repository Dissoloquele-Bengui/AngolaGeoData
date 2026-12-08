@extends('site.layout')

@section('titulo', 'Documentação da API — AngolaGeoData')
@section('descricao', 'Documentação da API pública AngolaGeoData: endpoints, parâmetros, paginação, erros e exemplos de resposta.')

@section('conteudo')
@php
    $caminhoHtml = fn (string $c) => preg_replace('/\{(\w+)\}/', '<span class="param">{$1}</span>', e($c));
    $ancora = fn (string $c) => 'ep-' . trim(preg_replace('/[^a-z0-9]+/', '-', strtolower($c)), '-');
@endphp
<div class="container docs">
    <aside class="docs-indice" aria-label="Índice da documentação">
        <h4>Começar</h4>
        <a href="#introducao">Introdução</a>
        <a href="#regras">Regras de utilização</a>
        <a href="#paginacao">Paginação</a>
        <a href="#erros">Erros</a>
        <h4>Endpoints</h4>
        @foreach($grupos as $grupo)
            <a href="#{{ $grupo['id'] }}">{{ $grupo['titulo'] }}</a>
        @endforeach
        <h4>Referência</h4>
        <a href="#objectos">Objectos</a>
        <a href="#gestao">API de gestão</a>
    </aside>

    <div class="docs-conteudo">
        <section id="introducao">
            <span class="eyebrow">Documentação · v1</span>
            <h1>API AngolaGeoData</h1>
            <p class="lead">API REST só de leitura com a divisão político-administrativa de Angola.
               Todas as respostas são JSON em UTF-8 e os dados vêm das fontes oficiais do governo.</p>
            <div class="base-url"><span>URL base</span><code>{{ $baseApi }}</code></div>

            <div class="bloco-codigo" style="margin-top:20px">
                <span class="etiqueta">Primeiro pedido</span>
                <button type="button" class="copiar" data-copiar="cmd-primeiro">Copiar</button>
                <pre id="cmd-primeiro">curl {{ $baseApi }}/provincias</pre>
            </div>
        </section>

        <section id="regras">
            <h2>Regras de utilização</h2>
            <div class="info-grelha">
                <div class="cartao"><strong>Sem autenticação</strong><p>Os endpoints públicos não precisam de chave nem de registo.</p></div>
                <div class="cartao"><strong>{{ $limite }} pedidos / minuto</strong><p>Por endereço IP. A resposta traz <code>X-RateLimit-Remaining</code>; acima do limite devolve <code>429</code>.</p></div>
                <div class="cartao"><strong>CORS aberto</strong><p>Pode chamar a API directamente do browser, a partir de qualquer domínio.</p></div>
            </div>
            <p>Envie <code>Accept: application/json</code>. As datas vêm no formato <code>AAAA-MM-DD</code>;
               os campos sem informação na fonte vêm a <code>null</code>.</p>
        </section>

        <section id="paginacao">
            <h2>Paginação</h2>
            <p>As listas de municípios, comunas e distritos são paginadas (50 por página, até 500 com
               <code>per_page</code>). As de províncias, governadores e vice-governadores vêm completas.</p>
            <div class="bloco-codigo">
                <span class="etiqueta">Estrutura de uma lista paginada</span>
                <pre data-json>{
  "data": [ … ],
  "links": { "first": "…?page=1", "last": "…?page=7", "prev": null, "next": "…?page=2" },
  "meta": { "current_page": 1, "last_page": 7, "per_page": 50, "total": 326 }
}</pre>
            </div>
        </section>

        <section id="erros">
            <h2>Erros</h2>
            <div class="tabela"><table>
                <thead><tr><th>Código</th><th>Quando</th><th>Corpo</th></tr></thead>
                <tbody>
                    <tr><td><code>404</code></td><td>O recurso não existe (ex.: <code>/provincias/99</code>).</td><td><code>{"message": "Recurso não encontrado."}</code></td></tr>
                    <tr><td><code>422</code></td><td>Parâmetro inválido (ex.: <code>/pesquisa</code> sem <code>q</code>).</td><td><code>{"message": "…", "errors": {"q": ["…"]}}</code></td></tr>
                    <tr><td><code>429</code></td><td>Limite de {{ $limite }} pedidos por minuto excedido.</td><td><code>{"message": "Too Many Attempts."}</code></td></tr>
                </tbody>
            </table></div>
        </section>

        @foreach($grupos as $grupo)
            <section id="{{ $grupo['id'] }}">
                <h2>{{ $grupo['titulo'] }}</h2>
                <p class="muted">{{ $grupo['descricao'] }}</p>

                @foreach($grupo['endpoints'] as [$metodo, $caminho, $descricao, $params, $exemploCaminho])
                    @php($id = $ancora($caminho))
                    <article class="endpoint" id="{{ $id }}">
                        <div class="endpoint-cabecalho">
                            <span class="metodo-get">{{ $metodo }}</span>
                            <span class="endpoint-caminho">{!! $caminhoHtml($caminho) !!}</span>
                        </div>
                        <div class="endpoint-corpo">
                            <p>{{ $descricao }}</p>

                            @if($params)
                                <div class="tabela"><table>
                                    <thead><tr><th>Parâmetro</th><th>Tipo</th><th>Descrição</th></tr></thead>
                                    <tbody>
                                        @foreach($params as [$nome, $tipo, $desc])
                                            <tr><td><code>{{ $nome }}</code></td><td class="tipo">{{ $tipo }}</td><td>{{ $desc }}</td></tr>
                                        @endforeach
                                    </tbody>
                                </table></div>
                            @endif

                            @if($exemploCaminho)
                                <div class="bloco-codigo">
                                    <span class="etiqueta">Pedido</span>
                                    <button type="button" class="copiar" data-copiar="{{ $id }}-cmd">Copiar</button>
                                    <pre id="{{ $id }}-cmd">curl "{{ $baseApi }}{{ $exemploCaminho }}"</pre>
                                </div>
                                <div class="bloco-codigo">
                                    <span class="etiqueta">Resposta</span>
                                    <pre id="{{ $id }}-res" data-json>{{ $exemplos[$exemploCaminho] ?? 'Sem exemplo disponível — use o botão Experimentar.' }}</pre>
                                </div>
                                <button type="button" class="botao experimentar"
                                        data-experimentar="{{ $baseApi }}{{ $exemploCaminho }}"
                                        data-destino="{{ $id }}-res" data-estado="{{ $id }}-estado">
                                    Experimentar agora
                                </button>
                                <p class="resultado-estado" id="{{ $id }}-estado" aria-live="polite">
                                    Exemplo com dados reais; listas longas encurtadas.
                                </p>
                            @endif
                        </div>
                    </article>
                @endforeach
            </section>
        @endforeach

        <section id="objectos">
            <h2>Objectos</h2>
            <p class="muted">Campos devolvidos por cada tipo de registo.</p>
            @foreach($objectos as $nome => $campos)
                <h3 style="font-size:1.2rem;margin-top:28px">{{ $nome }}</h3>
                <div class="tabela"><table>
                    <thead><tr><th>Campo</th><th>Tipo</th><th>Descrição</th></tr></thead>
                    <tbody>
                        @foreach($campos as [$campo, $tipo, $desc])
                            <tr><td><code>{{ $campo }}</code></td><td class="tipo">{{ $tipo }}</td><td>{{ $desc }}</td></tr>
                        @endforeach
                    </tbody>
                </table></div>
            @endforeach
            <p class="aviso"><strong>Nota sobre <code>populacao</code>:</strong> a fonte oficial publica
               este valor com o nome "Densidade Populacional", mas trata-se da população total da
               província. A API devolve-o como número inteiro.</p>
        </section>

        <section id="gestao">
            <h2>API de gestão</h2>
            <p>Para administrar os dados existe uma API autenticada (Laravel Sanctum) em
               <code>/api/v1/geografia/*</code>, com criar, editar, eliminar e restaurar. O acesso é
               dado por um administrador e depende das permissões do papel do utilizador.</p>
            <div class="bloco-codigo">
                <span class="etiqueta">Obter um token</span>
                <button type="button" class="copiar" data-copiar="cmd-login">Copiar</button>
                <pre id="cmd-login">curl -X POST {{ $baseApi }}/auth/login \
  -H "Accept: application/json" \
  -d email=utilizador@exemplo.ao -d password=…</pre>
            </div>
            <p class="muted">Depois, envie <code>Authorization: Bearer &lt;token&gt;</code> em cada pedido.</p>
        </section>
    </div>
</div>
@endsection
