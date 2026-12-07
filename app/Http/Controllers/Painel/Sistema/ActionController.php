<?php

namespace App\Http\Controllers\Painel\Sistema;

use App\Http\Controllers\Controller;
use App\Repositories\Sistema\ActionRepository;
use App\Actions\Sistema\Action\CreateActionAction;
use App\Actions\Sistema\Action\UpdateActionAction;
use App\Actions\Sistema\Action\DeleteActionAction;
use App\DTO\Sistema\Action\CreateActionDTO;
use App\DTO\Sistema\Action\UpdateActionDTO;
use App\Http\Requests\Sistema\Action\StoreActionRequest;
use App\Http\Requests\Sistema\Action\UpdateActionRequest;
use App\Models\Action;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Controller para gestão de Acções no painel.
 *
 * Orquestra: FormRequest → DTO → Action → Repository
 * Capabilities activas: nenhuma
 */
class ActionController extends Controller
{
    public function __construct(
        private ActionRepository    $repository,
        private CreateActionAction  $createAction,
        private UpdateActionAction  $updateAction,
        private DeleteActionAction  $deleteAction,
    ) {}

    // ────────────────────────────────────────────────────────────
    // CORE — listagem, CRUD, soft delete, restore
    // ────────────────────────────────────────────────────────────

    public function index(): View
    {
        $this->authorize('viewAny', Action::class);
        $items = $this->repository->all();
        return view('sistema.action.index', compact('items'));
    }

    public function create(): View
    {
        $this->authorize('create', Action::class);
        return view('sistema.action.create', [
        ]);
    }

    public function store(StoreActionRequest $request): JsonResponse|RedirectResponse
    {
        $this->authorize('create', Action::class);
        try {
            //dd($request, $request->validated());
            $model = $this->createAction->execute(
                CreateActionDTO::fromValidated($request->validated())
            );

            if ($request->expectsJson()) {
                return response()->json(['success' => true, 'id' => $model->id]);
            }
            
            return redirect()
                ->route('sistema.action.index')
                ->with('toast_success', 'Acção criado com sucesso');
        } catch (\Throwable $th) {
            return $this->errorResponse('Erro ao criar Acção', $th, $request->expectsJson());
        }
    }

    public function show(string $id): View
    {
        try {
            $item = $this->repository->findOrFail((int) $id);
            $this->authorize('view', $item);
            $role_menu_permissions = $item->role_menu_permissions;
            return view('sistema.action.show', [
                'item' => $item,
                'role_menu_permissions' => $role_menu_permissions,
            ]);
        } catch (\Throwable $th) {
            return $this->errorResponse('Acção não encontrado', $th);
        }
    }

    public function edit(string $id): View
    {
        try {
            $item = $this->repository->findOrFail((int) $id);
            $this->authorize('update', $item);
            return view('sistema.action.edit', [
                'item' => $item,
            ]);
        } catch (\Throwable $th) {
            return $this->errorResponse('Erro ao carregar Acção para edição', $th);
        }
    }

    public function update(UpdateActionRequest $request, string $id): JsonResponse|RedirectResponse
    {
        $this->authorize('update', $this->repository->findOrFail((int) $id));
        try {
            $model = $this->updateAction->execute(
                UpdateActionDTO::fromValidated((int) $id, $request->validated())
            );
            if ($request->expectsJson()) {
                return response()->json(['success' => true, 'id' => $model->id]);
            }

            return redirect()
                ->route('sistema.action.edit', $id)
                ->with('toast_success', 'Acção actualizado com sucesso');
        } catch (\Throwable $th) {
            return $this->errorResponse('Erro ao actualizar Acção', $th, $request->expectsJson());
        }
    }

    public function destroy(string $id): RedirectResponse
    {
        $this->authorize('delete', $this->repository->findOrFail((int) $id));
        try {
            $this->deleteAction->execute((int) $id);
            return redirect()
                ->route('sistema.action.index')
                ->with('toast_success', 'Acção eliminado com sucesso');
        } catch (\Throwable $th) {
            return $this->errorResponse('Erro ao eliminar Acção', $th);
        }
    }

    public function purge(string $id): RedirectResponse
    {
        $this->authorize('forceDelete', Action::withTrashed()->findOrFail((int) $id));
        try {
            $this->repository->purge((int) $id);
            return redirect()
                ->route('sistema.action.trashed')
                ->with('toast_success', 'Acção eliminado permanentemente');
        } catch (\Throwable $th) {
            return $this->errorResponse('Erro ao eliminar permanentemente Acção', $th);
        }
    }

    public function restore(string $id): RedirectResponse
    {
        $this->authorize('restore', Action::withTrashed()->findOrFail((int) $id));
        try {
            $this->repository->restore((int) $id);

            return redirect()
                ->route('sistema.action.index')
                ->with('toast_success', 'Acção restaurado com sucesso');
        } catch (\Throwable $th) {
            return $this->errorResponse('Erro ao restaurar Acção', $th);
        }
    }

    public function trashed(): View
    {
        $this->authorize('viewAny', Action::class);
        $items = $this->repository->trashed();
        return view('sistema.action.trashed', compact('items'));
    }

    public function restoreAll(): RedirectResponse
    {
        $this->authorize('deleteAny', Action::class);
        try {
            $this->repository->restoreAll();
            return redirect()
                ->route('sistema.action.index')
                ->with('toast_success', 'Todos os Acções foram restaurados');
        } catch (\Throwable $th) {
            return $this->errorResponse('Erro ao restaurar todos os Acções', $th);
        }
    }

    public function deleteAll(): RedirectResponse
    {
        $this->authorize('deleteAny', Action::class);
        try {
            $this->repository->purgeAll();
            return redirect()
                ->route('sistema.action.index')
                ->with('toast_success', 'Todos os Acções foram eliminados permanentemente');
        } catch (\Throwable $th) {
            return $this->errorResponse('Erro ao eliminar permanentemente todos os Acções', $th);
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
        $this->authorize('viewAny', Action::class);
        $search  = $request->get('q', '');
        $page    = max(1, (int) $request->get('page', 1));
        $perPage = min(50, max(5, (int) $request->get('per_page', 20)));
        $byId    = $request->get('id');

        $query = \App\Models\Action::query();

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
    private function _select2Label(\App\Models\Action $item): string
    {
        $nomeRegistro = 'vc_name';

        if (str_contains($nomeRegistro, '-')) {
            $fields = explode('-', $nomeRegistro);
            $parts  = array_filter(array_map(fn($f) => (string) ($item->$f ?? ''), $fields));
            return implode(' — ', $parts);
        }

        return (string) ($item->$nomeRegistro ?? "#{$item->id}");
    }

    /**
     * Erro inesperado → log + toast (ou JSON). Uma recusa de autorização segue
     * para o handler do Laravel e dá 403. (Vem do Controller base do banco-sol;
     * aqui cada controller tem o seu, como os gerados pelo Express Code.)
     */
    private function errorResponse(string $message, \Throwable $th, bool $isJson = false, array $extra = []): mixed
    {
        if ($th instanceof \Illuminate\Auth\Access\AuthorizationException) {
            throw $th;
        }

        \Illuminate\Support\Facades\Log::error($message, ['exception' => $th]);

        $error = [
            'toast_type'    => 'error',
            'toast_message' => $message,
            'toast_text'    => 'Ocorreu um erro inesperado. Contacte o suporte se o problema persistir.',
        ];

        if ($isJson) {
            return response()->json($error, 500);
        }

        return redirect()->back()->withInput()->with(array_merge($error, $extra));
    }
}
