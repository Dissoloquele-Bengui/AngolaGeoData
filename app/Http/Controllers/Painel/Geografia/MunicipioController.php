<?php

namespace App\Http\Controllers\Painel\Geografia;

use App\Http\Controllers\Controller;
use App\Contracts\Geografia\ProvinciaRepositoryInterface;
use App\Contracts\Geografia\MunicipioRepositoryInterface;
use App\Actions\Geografia\Municipio\CreateMunicipioAction;
use App\Actions\Geografia\Municipio\UpdateMunicipioAction;
use App\Actions\Geografia\Municipio\DeleteMunicipioAction;
use App\Models\Municipio;
use App\DTO\Geografia\Municipio\CreateMunicipioDTO;
use App\DTO\Geografia\Municipio\UpdateMunicipioDTO;
use App\Http\Requests\Geografia\Municipio\StoreMunicipioRequest;
use App\Http\Requests\Geografia\Municipio\UpdateMunicipioRequest;
use App\Actions\Geografia\Municipio\ExportMunicipioAction;
use App\DataTables\Geografia\MunicipioDataTable;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Controller para gestão de Municípios no painel.
 *
 * Orquestra: FormRequest → DTO → Action → Repository
 * Capabilities activas: exportable
 */
class MunicipioController extends Controller
{


    public function __construct(
        private MunicipioRepositoryInterface    $repository,
        private CreateMunicipioAction  $createAction,
        private UpdateMunicipioAction  $updateAction,
        private DeleteMunicipioAction  $deleteAction,
        private ProvinciaRepositoryInterface $provinciaRepository,
        private ExportMunicipioAction         $exportAction,
    ) {}

    // ────────────────────────────────────────────────────────────
    // CORE — listagem, CRUD, soft delete, restore
    // ────────────────────────────────────────────────────────────

    public function index(MunicipioDataTable $dataTable): mixed
    {
        $this->authorize('viewAny', Municipio::class);
        if (request()->ajax()) {
            return $dataTable->dataTable($dataTable->query())->toJson();
        }

        return view('geografia.municipio.index', [
            'dataTable' => $dataTable->html(),
        ]);
    }

    public function create(): View
    {
        $this->authorize('create', Municipio::class);
        $provincias = $this->provinciaRepository->all();
        return view('geografia.municipio.create', [
            'provincias' => $provincias,
        ]);
    }

    public function store(StoreMunicipioRequest $request): JsonResponse|RedirectResponse
    {
        $this->authorize('create', Municipio::class);
        try {
            $model = $this->createAction->execute(
                CreateMunicipioDTO::fromValidated($request->validated())
            );
            
            if ($request->expectsJson()) {
                return response()->json(['success' => true, 'id' => $model->id]);
            }

            return redirect()
                ->route('geografia.municipio.index')
                ->with('toast_success', 'Município criado com sucesso');
        } catch (\Throwable $th) {
            return $this->errorResponse('Erro ao criar Município', $th, $request->expectsJson());
        }
    }

    public function show(string $id): View|RedirectResponse
    {

        try {
            $item = $this->repository->findOrFail((int) $id);
             $this->authorize('view', $item);
            $provincias = $this->provinciaRepository->all();
            $comunas = $item->comunas;
            $distritos = $item->distritos;
            return view('geografia.municipio.show', [
                'item' => $item,
                'provincias' => $provincias,
                'comunas' => $comunas,
                'distritos' => $distritos,
            ]);
        } catch (\Throwable $th) {
            return $this->errorResponse('Município não encontrado', $th);
        }
    }

    public function edit(string $id): View|RedirectResponse
    {
        try {
            $item = $this->repository->findOrFail((int) $id);
             $this->authorize('update', $item);
            $provincias = $this->provinciaRepository->all();
            return view('geografia.municipio.edit', [
                'item' => $item,
                'provincias' => $provincias,
            ]);
        } catch (\Throwable $th) {
            return $this->errorResponse('Erro ao carregar Município para edição', $th);
        }
    }

    public function update(UpdateMunicipioRequest $request, string $id): JsonResponse|RedirectResponse
    {
         $this->authorize('update', $this->repository->findOrFail((int) $id));
        try {
            $model = $this->updateAction->execute(
                UpdateMunicipioDTO::fromValidated((int) $id, $request->validated())
            );
            if ($request->expectsJson()) {
                return response()->json(['success' => true, 'id' => $model->id]);
            }

            return redirect()
                ->route('geografia.municipio.edit', $id)
                ->with('toast_success', 'Município actualizado com sucesso');
        } catch (\Throwable $th) {
            return $this->errorResponse('Erro ao actualizar Município', $th, $request->expectsJson());
        }
    }

    public function destroy(string $id): RedirectResponse
    {
        try {
            $this->authorize('delete', $this->repository->findOrFail((int) $id));
            $this->deleteAction->execute((int) $id);
            return redirect()
                ->route('geografia.municipio.index')
                ->with('toast_success', 'Município eliminado com sucesso');
        } catch (\Throwable $th) {
            return $this->errorResponse('Erro ao eliminar Município', $th);
        }
    }

    public function purge(string $id): RedirectResponse
    {
        try {
             $this->authorize('forceDelete', $this->repository->findTrashedOrFail((int) $id));
            $this->repository->purge((int) $id);
            return redirect()
                ->route('geografia.municipio.trashed')
                ->with('toast_success', 'Município eliminado permanentemente');
        } catch (\Throwable $th) {
            return $this->errorResponse('Erro ao eliminar permanentemente Município', $th);
        }
    }

    public function restore(string $id): RedirectResponse
    {
        try {
            $this->authorize('restore', $this->repository->findTrashedOrFail((int) $id));

            $this->repository->restore((int) $id);
            

            return redirect()
                ->route('geografia.municipio.index')
                ->with('toast_success', 'Município restaurado com sucesso');
        } catch (\Throwable $th) {
            return $this->errorResponse('Erro ao restaurar Município', $th);
        }
    }

    public function trashed(MunicipioDataTable $dataTable): mixed
    {
        $this->authorize('viewAny', Municipio::class);
        return $dataTable->forTrashed()->render('geografia.municipio.trashed');
    }

    public function restoreAll(): RedirectResponse
    {
        try {
            $this->authorize('restoreAny', Municipio::class);
            $this->repository->restoreAll();
            return redirect()
                ->route('geografia.municipio.index')
                ->with('toast_success', 'Todos os Municípios foram restaurados');
        } catch (\Throwable $th) {
            return $this->errorResponse('Erro ao restaurar todos os Municípios', $th);
        }
    }

    public function deleteAll(): RedirectResponse
    {
        try {
            $this->authorize('deleteAny', Municipio::class);
            $this->repository->purgeAll();
            return redirect()
                ->route('geografia.municipio.index')
                ->with('toast_success', 'Todos os Municípios foram eliminados permanentemente');
        } catch (\Throwable $th) {
            return $this->errorResponse('Erro ao eliminar permanentemente todos os Municípios', $th);
        }
    }

    // ────────────────────────────────────────────────────────────
    // SELECT2 — opções JSON para campos FK
    // ────────────────────────────────────────────────────────────

    /**
     * Devolve opções paginadas para Select2.
     *
     * GET ?q=texto        → pesquisa no nome_registro
     * GET ?id=1,2,3       → resolve labels de IDs já seleccionados
     * GET ?page=2         → paginação (more: true|false)
     * GET ?per_page=20    → resultados por página (max 50)
     */
    public function select2(Request $request): JsonResponse
    {
        $search  = $request->get('q', '');
        $page    = max(1, (int) $request->get('page', 1));
        $perPage = min(50, max(5, (int) $request->get('per_page', 20)));
        $byId    = $request->get('id');

        $query = \App\Models\Municipio::query();

        // Resolver labels de IDs já seleccionados (Select2 init)
        if ($byId !== null) {
            $ids   = array_filter(explode(',', (string) $byId));
            $items = $query->whereIn('id', $ids)->get();
            return response()->json([
                'results' => $items->map(fn($item) => [
                    'id'   => $item->id,
                    'text' => $this->_select2Label($item),
                ])->values(),
            ]);
        }

        // Filtros de cascata — restringe a lotes/recursos do valor já
        // seleccionado noutro campo do formulário (ex: só lotes da Unidade
        // escolhida). Só aplicado quando o pedido inclui explicitamente o
        // parâmetro — pesquisas sem esse contexto continuam sem filtrar.
        if ($request->filled('it_id_provincia')) {
            $query->where('it_id_provincia', $request->get('it_id_provincia'));
        }

        // Pesquisa full-text no campo nome_registro
        if (!empty($search)) {
            $term = '%' . $search . '%';
            $query->where('vc_nome', 'like', $term);
        }

        $total = $query->count();
        $items = $query
            ->orderBy('vc_nome')
            ->skip(($page - 1) * $perPage)
            ->take($perPage)
            ->get();

        return response()->json([
            'results'    => $items->map(fn($item) => [
                'id'   => $item->id,
                'text' => $this->_select2Label($item),
            ])->values(),
            'pagination' => [
                'more' => ($page * $perPage) < $total,
            ],
        ]);
    }

    /**
     * Monta o label de exibição para o Select2.
     * Suporta campos compostos separados por hífen no nome_registro.
     */
    private function _select2Label(\App\Models\Municipio $item): string
    {
        $nomeRegistro = 'vc_nome';

        if (str_contains($nomeRegistro, '-')) {
            $fields = explode('-', $nomeRegistro);
            $parts  = array_filter(array_map(fn($f) => (string) ($item->$f ?? ''), $fields));
            return implode(' — ', $parts);
        }

        return (string) ($item->$nomeRegistro ?? "#{$item->id}");
    }

    // ────────────────────────────────────────────────────────────
    // EXPORTABLE
    // ────────────────────────────────────────────────────────────

    public function export(Request $request): mixed
    {
        $format  = $request->get('format', 'xlsx');
        $filters = $request->only([
            'it_id_provincia',
        ]);
        return $this->exportAction->execute($format, $filters);
    }

















    // ────────────────────────────────────────────────────────────
    // HELPER
    // ────────────────────────────────────────────────────────────

    private function errorResponse(string $message, \Throwable $th, bool $isJson = false): mixed
    {
        $error = [
            'toast_type'    => 'error',
            'toast_message' => $message,
            'toast_text'    => 'Código de erro: ' . $th->getMessage(),
        ];

        if ($isJson) {
            return response()->json($error, 500);
        }

        return redirect()->back()->with($error);
    }
}