<?php

namespace App\Http\Controllers\Painel\Sistema;

use App\Http\Controllers\Controller;
use App\Contracts\Sistema\RoleRepositoryInterface;
use App\Actions\Sistema\Role\CreateRoleAction;
use App\Actions\Sistema\Role\UpdateRoleAction;
use App\Actions\Sistema\Role\DeleteRoleAction;
use App\Models\Role;
use App\DTO\Sistema\Role\CreateRoleDTO;
use App\DTO\Sistema\Role\UpdateRoleDTO;
use App\Http\Requests\Sistema\Role\StoreRoleRequest;
use App\Http\Requests\Sistema\Role\UpdateRoleRequest;
use App\Actions\Sistema\Role\ReorderRoleAction;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Controller para gestão de Papéis no painel.
 *
 * Orquestra: FormRequest → DTO → Action → Repository
 * Capabilities activas: sortable
 */
class RoleController extends Controller
{


    public function __construct(
        private RoleRepositoryInterface    $repository,
        private CreateRoleAction  $createAction,
        private UpdateRoleAction  $updateAction,
        private DeleteRoleAction  $deleteAction,
        private ReorderRoleAction $reorderAction,
    ) {}

    // ────────────────────────────────────────────────────────────
    // CORE — listagem, CRUD, soft delete, restore
    // ────────────────────────────────────────────────────────────

    public function index(): View
    {
        $this->authorize('viewAny', Role::class);
        $items = $this->repository->all();
        return view('sistema.role.index', compact('items'));
    }

    public function create(): View
    {
        $this->authorize('create', Role::class);
        return view('sistema.role.create', [
        ]);
    }

    public function store(StoreRoleRequest $request): JsonResponse|RedirectResponse
    {
        $this->authorize('create', Role::class);
        try {
            $model = $this->createAction->execute(
                CreateRoleDTO::fromValidated($request->validated())
            );
            
            if ($request->expectsJson()) {
                return response()->json(['success' => true, 'id' => $model->id]);
            }

            return redirect()
                ->route('sistema.role.index')
                ->with('toast_success', 'Papel criado com sucesso');
        } catch (\Throwable $th) {
            return $this->errorResponse('Erro ao criar Papel', $th, $request->expectsJson());
        }
    }

    public function show(string $id): View|RedirectResponse
    {

        try {
            $item = $this->repository->findOrFail((int) $id);
             $this->authorize('view', $item);
            $users = $item->users;
            return view('sistema.role.show', [
                'item' => $item,
                'users' => $users,
            ]);
        } catch (\Throwable $th) {
            return $this->errorResponse('Papel não encontrado', $th);
        }
    }

    public function edit(string $id): View|RedirectResponse
    {
        try {
            $item = $this->repository->findOrFail((int) $id);
             $this->authorize('update', $item);
            return view('sistema.role.edit', [
                'item' => $item,
            ]);
        } catch (\Throwable $th) {
            return $this->errorResponse('Erro ao carregar Papel para edição', $th);
        }
    }

    public function update(UpdateRoleRequest $request, string $id): JsonResponse|RedirectResponse
    {
         $this->authorize('update', $this->repository->findOrFail((int) $id));
        try {
            $model = $this->updateAction->execute(
                UpdateRoleDTO::fromValidated((int) $id, $request->validated())
            );
            if ($request->expectsJson()) {
                return response()->json(['success' => true, 'id' => $model->id]);
            }

            return redirect()
                ->route('sistema.role.edit', $id)
                ->with('toast_success', 'Papel actualizado com sucesso');
        } catch (\Throwable $th) {
            return $this->errorResponse('Erro ao actualizar Papel', $th, $request->expectsJson());
        }
    }

    public function destroy(string $id): RedirectResponse
    {
        try {
            $this->authorize('delete', $this->repository->findOrFail((int) $id));
            $this->deleteAction->execute((int) $id);
            return redirect()
                ->route('sistema.role.index')
                ->with('toast_success', 'Papel eliminado com sucesso');
        } catch (\Throwable $th) {
            return $this->errorResponse('Erro ao eliminar Papel', $th);
        }
    }

    public function purge(string $id): RedirectResponse
    {
        try {
             $this->authorize('forceDelete', $this->repository->findTrashedOrFail((int) $id));
            $this->repository->purge((int) $id);
            return redirect()
                ->route('sistema.role.trashed')
                ->with('toast_success', 'Papel eliminado permanentemente');
        } catch (\Throwable $th) {
            return $this->errorResponse('Erro ao eliminar permanentemente Papel', $th);
        }
    }

    public function restore(string $id): RedirectResponse
    {
        try {
            $this->authorize('restore', $this->repository->findTrashedOrFail((int) $id));

            $this->repository->restore((int) $id);
            

            return redirect()
                ->route('sistema.role.index')
                ->with('toast_success', 'Papel restaurado com sucesso');
        } catch (\Throwable $th) {
            return $this->errorResponse('Erro ao restaurar Papel', $th);
        }
    }

    public function trashed(): View
    {
        $this->authorize('viewAny', Role::class);
        $items = $this->repository->trashed();
        return view('sistema.role.trashed', compact('items'));
    }

    public function restoreAll(): RedirectResponse
    {
        try {
            $this->authorize('restoreAny', Role::class);
            $this->repository->restoreAll();
            return redirect()
                ->route('sistema.role.index')
                ->with('toast_success', 'Todos os Papéis foram restaurados');
        } catch (\Throwable $th) {
            return $this->errorResponse('Erro ao restaurar todos os Papéis', $th);
        }
    }

    public function deleteAll(): RedirectResponse
    {
        try {
            $this->authorize('deleteAny', Role::class);
            $this->repository->purgeAll();
            return redirect()
                ->route('sistema.role.index')
                ->with('toast_success', 'Todos os Papéis foram eliminados permanentemente');
        } catch (\Throwable $th) {
            return $this->errorResponse('Erro ao eliminar permanentemente todos os Papéis', $th);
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

        $query = \App\Models\Role::query();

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

        // Pesquisa full-text no campo nome_registro
        if (!empty($search)) {
            $term = '%' . $search . '%';
            $query->where('vc_name', 'like', $term);
        }

        $total = $query->count();
        $items = $query
            ->orderBy('vc_name')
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
    private function _select2Label(\App\Models\Role $item): string
    {
        $nomeRegistro = 'vc_name';

        if (str_contains($nomeRegistro, '-')) {
            $fields = explode('-', $nomeRegistro);
            $parts  = array_filter(array_map(fn($f) => (string) ($item->$f ?? ''), $fields));
            return implode(' — ', $parts);
        }

        return (string) ($item->$nomeRegistro ?? "#{$item->id}");
    }










    // ────────────────────────────────────────────────────────────
    // SORTABLE
    // ────────────────────────────────────────────────────────────

    public function reorder(Request $request): JsonResponse
    {
        try {
            $ids = $request->input('ids', []);
            $this->reorderAction->execute($ids);
            return response()->json(['success' => true]);
        } catch (\Throwable $th) {
            return response()->json(['success' => false, 'message' => $th->getMessage()], 500);
        }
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