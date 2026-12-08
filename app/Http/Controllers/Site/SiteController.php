<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Comuna;
use App\Models\Governador;
use App\Models\Municipio;
use App\Models\Provincia;
use App\Support\DocumentacaoApi;
use Illuminate\Contracts\Http\Kernel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Facade;
use Illuminate\View\View;
use Throwable;

/**
 * Site público: apresentação do projecto e documentação da API.
 */
class SiteController extends Controller
{
    /** Chave da cache dos exemplos; limpa quando o scraper importa dados. */
    public const CACHE_EXEMPLOS = 'site.exemplos.v1';

    public function home(): View
    {
        $estatisticas = Cache::remember('site.estatisticas.v1', 600, fn () => [
            'provincias'   => Provincia::count(),
            'municipios'   => Municipio::count(),
            'comunas'      => Comuna::count(),
            'governadores' => Governador::count(),
        ]);

        $luanda = Provincia::with('governadors')->withCount('municipios')->find(11);

        return view('site.home', [
            'estatisticas' => $estatisticas,
            'luanda'       => $luanda,
            'exemplo'      => $this->exemplos()['/provincias/11'] ?? null,
            'baseApi'      => url('/api/v1'),
        ]);
    }

    public function docs(): View
    {
        return view('site.docs', [
            'grupos'    => DocumentacaoApi::grupos(),
            'objectos'  => DocumentacaoApi::objectos(),
            'exemplos'  => $this->exemplos(),
            'baseApi'   => url('/api/v1'),
            'limite'    => DocumentacaoApi::LIMITE_POR_MINUTO,
        ]);
    }

    /**
     * Respostas reais da API para cada exemplo da documentação, encurtadas
     * (listas longas ficam com 2 itens) para caberem na página.
     *
     * @return array<string, string> caminho → JSON formatado
     */
    private function exemplos(): array
    {
        return Cache::remember(self::CACHE_EXEMPLOS, 3600, function () {
            $exemplos = [];
            foreach (DocumentacaoApi::exemplos() as $caminho) {
                $dados = $this->pedidoInterno('/api/v1' . $caminho);
                if ($dados !== null) {
                    $json = json_encode(
                        $this->encurtar($dados),
                        JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES
                    );
                    // Indentação de 2 espaços (o PHP usa 4).
                    $exemplos[$caminho] = preg_replace_callback('/^( +)/m', fn ($m) => str_repeat(' ', intdiv(strlen($m[1]), 2)), $json);
                }
            }
            return $exemplos;
        });
    }

    /** Faz um GET à própria API e devolve o JSON (ou null se falhar). */
    private function pedidoInterno(string $caminho): ?array
    {
        $original = app('request');
        try {
            $resposta = app(Kernel::class)->handle(
                Request::create($caminho, 'GET', server: ['HTTP_ACCEPT' => 'application/json'])
            );
            return $resposta->getStatusCode() === 200 ? json_decode($resposta->getContent(), true) : null;
        } catch (Throwable $e) {
            report($e);
            return null;
        } finally {
            // O pedido interno substitui o pedido actual no container.
            app()->instance('request', $original);
            Facade::clearResolvedInstance('request');
            url()->setRequest($original);
        }
    }

    private function encurtar(mixed $valor, int $nivel = 0): mixed
    {
        if (!is_array($valor)) {
            return $valor;
        }
        if (array_is_list($valor) && count($valor) > 3) {
            $resto = count($valor) - 2;
            return [...array_map(fn ($v) => $this->encurtar($v, $nivel + 1), array_slice($valor, 0, 2)), "… mais {$resto}"];
        }
        $resultado = [];
        foreach ($valor as $chave => $v) {
            // Os links de paginação repetem o URL várias vezes: não ajudam no exemplo.
            if ($chave === 'links' && $nivel === 0) {
                continue;
            }
            if ($chave === 'links' && is_array($v) && array_is_list($v)) {
                continue;
            }
            $resultado[$chave] = $this->encurtar($v, $nivel + 1);
        }
        return $resultado;
    }
}
