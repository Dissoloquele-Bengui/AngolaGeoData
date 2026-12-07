<?php

namespace App\Http\Controllers\Painel\Geografia;

use App\Http\Controllers\Controller;
use App\Contracts\Geografia\MunicipioRepositoryInterface;
use App\Contracts\Geografia\DistritoRepositoryInterface;
use App\Actions\Geografia\Distrito\CreateDistritoAction;
use App\Actions\Geografia\Distrito\UpdateDistritoAction;
use App\Actions\Geografia\Distrito\DeleteDistritoAction;
use App\Models\Distrito;
use App\DTO\Geografia\Distrito\CreateDistritoDTO;
use App\DTO\Geografia\Distrito\UpdateDistritoDTO;
use App\Http\Requests\Geografia\Distrito\StoreDistritoRequest;
use App\Http\Requests\Geografia\Distrito\UpdateDistritoRequest;
use App\DataTables\Geografia\DistritoDataTable;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Controller para gestão de Distritos no painel.
 *
 * Orquestra: FormRequest → DTO → Action → Repository
 * Capabilities activas: nenhuma
 */
class DistritoController extends Controller
{


    public function __construct(
        private DistritoRepositoryInterface    $repository,
        private CreateDistritoAction  $createAction,
        private UpdateDistritoAction  $updateAction,
        private DeleteDistritoAction  $deleteAction,
        private MunicipioRepositoryInterface $municipioRepository,
    ) {}

    // ────────────────────────────────────────────────────────────
    // CORE — listagem, CRUD, soft delete, restore
    // ────────────────────────────────────────────────────────────

    public function index(DistritoDataTable $dataTable): mixed
    {
        $this->authorize('viewAny', Distrito::class);
        if (request()->ajax()) {
            return $dataTable->dataTable($dataTable->query())->toJson();
        }

        return view('geografia.distrito.index', [
            'dataTable' => $dataTable->html(),
        ]);
    }

    public function create(): View
    {
        $this->authorize('create', Distrito::class);
        $municipios = $this->municipioRepository->all();
        return view('geografia.distrito.create', [
            'municipios' => $municipios,
        ]);
    }

    public function store(StoreDistritoRequest $request): JsonResponse|RedirectResponse
    {
        $this->authorize('create', Distrito::class);
        try {
            $model = $this->createAction->execute(
                CreateDistritoDTO::fromValidated($request->validated())
            );
            
            if ($request->expectsJson()) {
                return response()->json(['success' => true, 'id' => $model->id]);
            }

            return redirect()
                ->route('geografia.distrito.index')
                ->with('toast_success', 'Distrito criado com sucesso');
        } catch (\Throwable $th) {
            return $this->errorResponse('Erro ao criar Distrito', $th, $request->expectsJson());
        }
    }

    public function show(string $id): View|RedirectResponse
    {

        try {
            $item = $this->repository->findOrFail((int) $id);
             $this->authorize('view', $item);
            $municipios = $this->municipioRepository->all();
            return view('geografia.distrito.show', [
                'item' => $item,
                'municipios' => $municipios,
            ]);
        } catch (\Throwable $th) {
            return $this->errorResponse('Distrito não encontrado', $th);
        }
    }

    public function edit(string $id): View|RedirectResponse
    {
        try {
            $item = $this->repository->findOrFail((int) $id);
             $this->authorize('update', $item);
            $municipios = $this->municipioRepository->all();
            return view('geografia.distrito.edit', [
                'item' => $item,
                'municipios' => $municipios,
            ]);
        } catch (\Throwable $th) {
            return $this->errorResponse('Erro ao carregar Distrito para edição', $th);
        }
    }

    public function update(UpdateDistritoRequest $request, string $id): JsonResponse|RedirectResponse
    {
         $this->authorize('update', $this->repository->findOrFail((int) $id));
        try {
            $model = $this->updateAction->execute(
                UpdateDistritoDTO::fromValidated((int) $id, $request->validated())
            );
            if ($request->expectsJson()) {
                return response()->json(['success' => true, 'id' => $model->id]);
            }

            return redirect()
                ->route('geografia.distrito.edit', $id)
                ->with('toast_success', 'Distrito actualizado com sucesso');
        } catch (\Throwable $th) {
            return $this->errorResponse('Erro ao actualizar Distrito', $th, $request->expectsJson());
        }
    }

    public function destroy(string $id): RedirectResponse
    {
        try {
            $this->authorize('delete', $this->repository->findOrFail((int) $id));
            $this->deleteAction->execute((int) $id);
            return redirect()
                ->route('geografia.distrito.index')
                ->with('toast_success', 'Distrito eliminado com sucesso');
        } catch (\Throwable $th) {
            return $this->errorResponse('Erro ao eliminar Distrito', $th);
        }
    }

    public function purge(string $id): RedirectResponse
    {
        try {
             $this->authorize('forceDelete', $this->repository->findTrashedOrFail((int) $id));
            $this->repository->purge((int) $id);
            return redirect()
                ->route('geografia.distrito.trashed')
                ->with('toast_success', 'Distrito eliminado permanentemente');
        } catch (\Throwable $th) {
            return $this->errorResponse('Erro ao eliminar permanentemente Distrito', $th);
        }
    }

    public function restore(string $id): RedirectResponse
    {
        try {
            $this->authorize('restore', $this->repository->findTrashedOrFail((int) $id));

            $this->repository->restore((int) $id);
            

            return redirect()
                ->route('geografia.distrito.index')
                ->with('toast_success', 'Distrito restaurado com sucesso');
        } catch (\Throwable $th) {
            return $this->errorResponse('Erro ao restaurar Distrito', $th);
        }
    }

    public function trashed(DistritoDataTable $dataTable): mixed
    {
        $this->authorize('viewAny', Distrito::class);
        return $dataTable->forTrashed()->render('geografia.distrito.trashed');
    }

    public function restoreAll(): RedirectResponse
    {
        try {
            $this->authorize('restoreAny', Distrito::class);
            $this->repository->restoreAll();
            return redirect()
                ->route('geografia.distrito.index')
                ->with('toast_success', 'Todos os Distritos foram restaurados');
        } catch (\Throwable $th) {
            return $this->errorResponse('Erro ao restaurar todos os Distritos', $th);
        }
    }

    public function deleteAll(): RedirectResponse
    {
        try {
            $this->authorize('deleteAny', Distrito::class);
            $this->repository->purgeAll();
            return redirect()
                ->route('geografia.distrito.index')
                ->with('toast_success', 'Todos os Distritos foram eliminados permanentemente');
        } catch (\Throwable $th) {
            return $this->errorResponse('Erro ao eliminar permanentemente todos os Distritos', $th);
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

        $query = \App\Models\Distrito::query();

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
        if ($request->filled('it_id_municipio')) {
            $query->where('it_id_municipio', $request->get('it_id_municipio'));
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
    private function _select2Label(\App\Models\Distrito $item): string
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