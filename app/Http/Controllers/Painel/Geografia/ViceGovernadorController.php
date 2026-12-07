<?php

namespace App\Http\Controllers\Painel\Geografia;

use App\Http\Controllers\Controller;
use App\Contracts\Geografia\ProvinciaRepositoryInterface;
use App\Contracts\Geografia\ViceGovernadorRepositoryInterface;
use App\Actions\Geografia\ViceGovernador\CreateViceGovernadorAction;
use App\Actions\Geografia\ViceGovernador\UpdateViceGovernadorAction;
use App\Actions\Geografia\ViceGovernador\DeleteViceGovernadorAction;
use App\Models\ViceGovernador;
use App\DTO\Geografia\ViceGovernador\CreateViceGovernadorDTO;
use App\DTO\Geografia\ViceGovernador\UpdateViceGovernadorDTO;
use App\Http\Requests\Geografia\ViceGovernador\StoreViceGovernadorRequest;
use App\Http\Requests\Geografia\ViceGovernador\UpdateViceGovernadorRequest;
use App\DataTables\Geografia\ViceGovernadorDataTable;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Controller para gestão de Vice-Governadores no painel.
 *
 * Orquestra: FormRequest → DTO → Action → Repository
 * Capabilities activas: nenhuma
 */
class ViceGovernadorController extends Controller
{


    public function __construct(
        private ViceGovernadorRepositoryInterface    $repository,
        private CreateViceGovernadorAction  $createAction,
        private UpdateViceGovernadorAction  $updateAction,
        private DeleteViceGovernadorAction  $deleteAction,
        private ProvinciaRepositoryInterface $provinciaRepository,
    ) {}

    // ────────────────────────────────────────────────────────────
    // CORE — listagem, CRUD, soft delete, restore
    // ────────────────────────────────────────────────────────────

    public function index(ViceGovernadorDataTable $dataTable): mixed
    {
        $this->authorize('viewAny', ViceGovernador::class);
        if (request()->ajax()) {
            return $dataTable->dataTable($dataTable->query())->toJson();
        }

        return view('geografia.vice_governador.index', [
            'dataTable' => $dataTable->html(),
        ]);
    }

    public function create(): View
    {
        $this->authorize('create', ViceGovernador::class);
        $provincias = $this->provinciaRepository->all();
        return view('geografia.vice_governador.create', [
            'provincias' => $provincias,
        ]);
    }

    public function store(StoreViceGovernadorRequest $request): JsonResponse|RedirectResponse
    {
        $this->authorize('create', ViceGovernador::class);
        try {
            $model = $this->createAction->execute(
                CreateViceGovernadorDTO::fromValidated($request->validated())
            );
            
            if ($request->expectsJson()) {
                return response()->json(['success' => true, 'id' => $model->id]);
            }

            return redirect()
                ->route('geografia.vice_governador.index')
                ->with('toast_success', 'Vice-Governador criado com sucesso');
        } catch (\Throwable $th) {
            return $this->errorResponse('Erro ao criar Vice-Governador', $th, $request->expectsJson());
        }
    }

    public function show(string $id): View|RedirectResponse
    {

        try {
            $item = $this->repository->findOrFail((int) $id);
             $this->authorize('view', $item);
            $provincias = $this->provinciaRepository->all();
            return view('geografia.vice_governador.show', [
                'item' => $item,
                'provincias' => $provincias,
            ]);
        } catch (\Throwable $th) {
            return $this->errorResponse('Vice-Governador não encontrado', $th);
        }
    }

    public function edit(string $id): View|RedirectResponse
    {
        try {
            $item = $this->repository->findOrFail((int) $id);
             $this->authorize('update', $item);
            $provincias = $this->provinciaRepository->all();
            return view('geografia.vice_governador.edit', [
                'item' => $item,
                'provincias' => $provincias,
            ]);
        } catch (\Throwable $th) {
            return $this->errorResponse('Erro ao carregar Vice-Governador para edição', $th);
        }
    }

    public function update(UpdateViceGovernadorRequest $request, string $id): JsonResponse|RedirectResponse
    {
         $this->authorize('update', $this->repository->findOrFail((int) $id));
        try {
            $model = $this->updateAction->execute(
                UpdateViceGovernadorDTO::fromValidated((int) $id, $request->validated())
            );
            if ($request->expectsJson()) {
                return response()->json(['success' => true, 'id' => $model->id]);
            }

            return redirect()
                ->route('geografia.vice_governador.edit', $id)
                ->with('toast_success', 'Vice-Governador actualizado com sucesso');
        } catch (\Throwable $th) {
            return $this->errorResponse('Erro ao actualizar Vice-Governador', $th, $request->expectsJson());
        }
    }

    public function destroy(string $id): RedirectResponse
    {
        try {
            $this->authorize('delete', $this->repository->findOrFail((int) $id));
            $this->deleteAction->execute((int) $id);
            return redirect()
                ->route('geografia.vice_governador.index')
                ->with('toast_success', 'Vice-Governador eliminado com sucesso');
        } catch (\Throwable $th) {
            return $this->errorResponse('Erro ao eliminar Vice-Governador', $th);
        }
    }

    public function purge(string $id): RedirectResponse
    {
        try {
             $this->authorize('forceDelete', $this->repository->findTrashedOrFail((int) $id));
            $this->repository->purge((int) $id);
            return redirect()
                ->route('geografia.vice_governador.trashed')
                ->with('toast_success', 'Vice-Governador eliminado permanentemente');
        } catch (\Throwable $th) {
            return $this->errorResponse('Erro ao eliminar permanentemente Vice-Governador', $th);
        }
    }

    public function restore(string $id): RedirectResponse
    {
        try {
            $this->authorize('restore', $this->repository->findTrashedOrFail((int) $id));

            $this->repository->restore((int) $id);
            

            return redirect()
                ->route('geografia.vice_governador.index')
                ->with('toast_success', 'Vice-Governador restaurado com sucesso');
        } catch (\Throwable $th) {
            return $this->errorResponse('Erro ao restaurar Vice-Governador', $th);
        }
    }

    public function trashed(ViceGovernadorDataTable $dataTable): mixed
    {
        $this->authorize('viewAny', ViceGovernador::class);
        return $dataTable->forTrashed()->render('geografia.vice_governador.trashed');
    }

    public function restoreAll(): RedirectResponse
    {
        try {
            $this->authorize('restoreAny', ViceGovernador::class);
            $this->repository->restoreAll();
            return redirect()
                ->route('geografia.vice_governador.index')
                ->with('toast_success', 'Todos os Vice-Governadores foram restaurados');
        } catch (\Throwable $th) {
            return $this->errorResponse('Erro ao restaurar todos os Vice-Governadores', $th);
        }
    }

    public function deleteAll(): RedirectResponse
    {
        try {
            $this->authorize('deleteAny', ViceGovernador::class);
            $this->repository->purgeAll();
            return redirect()
                ->route('geografia.vice_governador.index')
                ->with('toast_success', 'Todos os Vice-Governadores foram eliminados permanentemente');
        } catch (\Throwable $th) {
            return $this->errorResponse('Erro ao eliminar permanentemente todos os Vice-Governadores', $th);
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

        $query = \App\Models\ViceGovernador::query();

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
    private function _select2Label(\App\Models\ViceGovernador $item): string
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