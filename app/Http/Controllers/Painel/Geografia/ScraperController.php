<?php

namespace App\Http\Controllers\Painel\Geografia;

use App\Http\Controllers\Controller;
use App\Models\Comuna;
use App\Models\Distrito;
use App\Models\Municipio;
use App\Models\Provincia;
use App\Models\ScraperRun;
use App\Services\Scraper\ScraperService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use RuntimeException;
use Throwable;

/**
 * Recolha de dados: corre o scraper Python das fontes oficiais e importa o
 * resultado para a base de dados.
 */
class ScraperController extends Controller
{
    public function __construct(private ScraperService $service) {}

    public function index(): View
    {
        $this->authorize('viewAny', ScraperRun::class);

        $ficheiro = config('scraper.data_file');

        return view('geografia.scraper.index', [
            'runs'     => ScraperRun::with('user')->latest('id')->paginate(15),
            'activa'   => ScraperRun::activas()->latest('id')->first(),
            'ficheiro' => [
                'caminho'    => str_replace(base_path() . '/', '', $ficheiro),
                'existe'     => is_file($ficheiro),
                'modificado' => is_file($ficheiro) ? \Carbon\Carbon::createFromTimestamp(filemtime($ficheiro)) : null,
                'resumo'     => $this->service->resumoDoFicheiro(),
            ],
            'baseDados' => [
                'provincias' => Provincia::count(),
                'municipios' => Municipio::count(),
                'comunas'    => Comuna::count(),
                'distritos'  => Distrito::count(),
            ],
            'filaSincrona' => config('queue.default') === 'sync',
        ]);
    }

    /** Inicia uma execução do scraper (em fila). */
    public function store(Request $request): RedirectResponse
    {
        $this->authorize('create', ScraperRun::class);

        try {
            $run = $this->service->iniciar(auth()->id(), $request->boolean('bl_importar'));
        } catch (RuntimeException $e) {
            return back()->with('toast_error', $e->getMessage());
        }

        return redirect()
            ->route('geografia.scraper.show', $run->id)
            ->with('toast_success', 'Execução do scraper iniciada.');
    }

    public function show(int $id): View
    {
        $run = ScraperRun::with('user')->findOrFail($id);
        $this->authorize('view', $run);

        return view('geografia.scraper.show', [
            'run'          => $run,
            'filaSincrona' => config('queue.default') === 'sync',
        ]);
    }

    /** Estado em JSON, para a página de detalhe ir actualizando. */
    public function status(int $id): JsonResponse
    {
        $run = ScraperRun::findOrFail($id);
        $this->authorize('view', $run);

        return response()->json([
            'en_status'  => $run->en_status,
            'label'      => $run->estadoLabel(),
            'cor'        => $run->estadoCor(),
            'terminou'   => $run->terminou(),
            'duracao'    => $run->duracao(),
            'lt_output'  => $run->lt_output,
            'importado'  => (bool) $run->ts_imported_at,
        ]);
    }

    /** Importa o ficheiro de dados actual para a base de dados. */
    public function importar(Request $request): RedirectResponse
    {
        $this->authorize('create', ScraperRun::class);

        $run = $request->filled('run_id') ? ScraperRun::findOrFail((int) $request->input('run_id')) : null;
        if ($run && $run->en_status !== ScraperRun::SUCESSO) {
            return back()->with('toast_error', 'Só é possível importar os dados de uma execução concluída.');
        }

        try {
            $saida = $this->service->importar($run);
        } catch (Throwable $e) {
            report($e);
            return back()->with('toast_error', 'Erro ao importar os dados: ' . $e->getMessage());
        }

        $resumo = collect(explode("\n", $saida))->first(fn ($l) => str_contains($l, 'AngolaGeoData:')) ?? 'Dados importados.';

        return back()->with('toast_success', trim(str_replace('🇦🇴', '', $resumo)));
    }
}
