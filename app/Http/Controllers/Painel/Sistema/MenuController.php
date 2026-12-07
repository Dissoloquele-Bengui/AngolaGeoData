<?php

namespace App\Http\Controllers\Painel\Sistema;

use App\Http\Controllers\Controller;
use App\Repositories\Sistema\GroupRepository;
use App\Repositories\Sistema\MenuRepository;
use App\Actions\Sistema\Menu\CreateMenuAction;
use App\Actions\Sistema\Menu\UpdateMenuAction;
use App\Actions\Sistema\Menu\DeleteMenuAction;
use App\DTO\Sistema\Menu\CreateMenuDTO;
use App\DTO\Sistema\Menu\UpdateMenuDTO;
use App\Http\Requests\Sistema\Menu\StoreMenuRequest;
use App\Http\Requests\Sistema\Menu\UpdateMenuRequest;
use App\Actions\Sistema\Menu\ReorderMenuAction;
use App\DataTables\Sistema\MenuDataTable;
use App\Models\Menu;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Controller para gestão de Menus no painel.
 *
 * Orquestra: FormRequest → DTO → Action → Repository
 * Capabilities activas: sortable
 */
class MenuController extends Controller
{
    public function __construct(
        private MenuRepository    $repository,
        private CreateMenuAction  $createAction,
        private UpdateMenuAction  $updateAction,
        private DeleteMenuAction  $deleteAction,
        private GroupRepository $groupRepository,
        private ReorderMenuAction $reorderAction,
    ) {}

    // ────────────────────────────────────────────────────────────
    // CORE — listagem, CRUD, soft delete, restore
    // ────────────────────────────────────────────────────────────

    public function index(MenuDataTable $dataTable): mixed
    {
        $this->authorize('viewAny', Menu::class);
        if (request()->ajax()) {
            return $dataTable->dataTable($dataTable->query())->toJson();
        }

        return view('sistema.menu.index', [
            'dataTable' => $dataTable->html(),
        ]);
    }

    public function create(): View
    {
        $this->authorize('create', Menu::class);
        $groups = $this->groupRepository->all();
        return view('sistema.menu.create', [
            'groups' => $groups,
        ]);
    }

    public function store(StoreMenuRequest $request): JsonResponse|RedirectResponse
    {
        $this->authorize('create', Menu::class);
        try {
            $model = $this->createAction->execute(
                CreateMenuDTO::fromValidated($request->validated())
            );

            if ($request->expectsJson()) {
                return response()->json(['success' => true, 'id' => $model->id]);
            }

            return redirect()
                ->route('sistema.menu.index')
                ->with('toast_success', 'Menu criado com sucesso');
        } catch (\Throwable $th) {
            return $this->errorResponse('Erro ao criar Menu', $th, $request->expectsJson());
        }
    }

    public function show(string $id): View
    {
        try {
            $item = $this->repository->findOrFail((int) $id);
            $this->authorize('view', $item);
            $groups = $this->groupRepository->all();
            $role_menu_permissions = $item->role_menu_permissions;
            return view('sistema.menu.show', [
                'item' => $item,
                'groups' => $groups,
                'role_menu_permissions' => $role_menu_permissions,
            ]);
        } catch (\Throwable $th) {
            return $this->errorResponse('Menu não encontrado', $th);
        }
    }

    public function edit(string $id): View
    {
        try {
            $item = $this->repository->findOrFail((int) $id);
            $this->authorize('update', $item);
            $groups = $this->groupRepository->all();
            return view('sistema.menu.edit', [
                'item' => $item,
                'groups' => $groups,
            ]);
        } catch (\Throwable $th) {
            return $this->errorResponse('Erro ao carregar Menu para edição', $th);
        }
    }

    public function update(UpdateMenuRequest $request, string $id): JsonResponse|RedirectResponse
    {
        $this->authorize('update', $this->repository->findOrFail((int) $id));
        try {
            $model = $this->updateAction->execute(
                UpdateMenuDTO::fromValidated((int) $id, $request->validated())
            );
            if ($request->expectsJson()) {
                return response()->json(['success' => true, 'id' => $model->id]);
            }

            return redirect()
                ->route('sistema.menu.edit', $id)
                ->with('toast_success', 'Menu actualizado com sucesso');
        } catch (\Throwable $th) {
            return $this->errorResponse('Erro ao actualizar Menu', $th, $request->expectsJson());
        }
    }

    public function destroy(string $id): RedirectResponse
    {
        $this->authorize('delete', $this->repository->findOrFail((int) $id));
        try {
            $this->deleteAction->execute((int) $id);
            return redirect()
                ->route('sistema.menu.index')
                ->with('toast_success', 'Menu eliminado com sucesso');
        } catch (\Throwable $th) {
            return $this->errorResponse('Erro ao eliminar Menu', $th);
        }
    }

    public function purge(string $id): RedirectResponse
    {
        $this->authorize('forceDelete', Menu::withTrashed()->findOrFail((int) $id));
        try {
            $this->repository->purge((int) $id);
            return redirect()
                ->route('sistema.menu.trashed')
                ->with('toast_success', 'Menu eliminado permanentemente');
        } catch (\Throwable $th) {
            return $this->errorResponse('Erro ao eliminar permanentemente Menu', $th);
        }
    }

    public function restore(string $id): RedirectResponse
    {
        $this->authorize('restore', Menu::withTrashed()->findOrFail((int) $id));
        try {
            $this->repository->restore((int) $id);

            return redirect()
                ->route('sistema.menu.index')
                ->with('toast_success', 'Menu restaurado com sucesso');
        } catch (\Throwable $th) {
            return $this->errorResponse('Erro ao restaurar Menu', $th);
        }
    }

    public function trashed(MenuDataTable $dataTable): mixed
    {
        $this->authorize('viewAny', Menu::class);
        return $dataTable->forTrashed()->render('sistema.menu.trashed');
    }

    public function restoreAll(): RedirectResponse
    {
        $this->authorize('deleteAny', Menu::class);
        try {
            $this->repository->restoreAll();
            return redirect()
                ->route('sistema.menu.index')
                ->with('toast_success', 'Todos os Menus foram restaurados');
        } catch (\Throwable $th) {
            return $this->errorResponse('Erro ao restaurar todos os Menus', $th);
        }
    }

    public function deleteAll(): RedirectResponse
    {
        $this->authorize('deleteAny', Menu::class);
        try {
            $this->repository->purgeAll();
            return redirect()
                ->route('sistema.menu.index')
                ->with('toast_success', 'Todos os Menus foram eliminados permanentemente');
        } catch (\Throwable $th) {
            return $this->errorResponse('Erro ao eliminar permanentemente todos os Menus', $th);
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
        $this->authorize('viewAny', Menu::class);
        $search  = $request->get('q', '');
        $page    = max(1, (int) $request->get('page', 1));
        $perPage = min(50, max(5, (int) $request->get('per_page', 20)));
        $byId    = $request->get('id');

        $query = \App\Models\Menu::query();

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
    private function _select2Label(\App\Models\Menu $item): string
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
