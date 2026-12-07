<?php

namespace App\Http\Controllers\Painel\Sistema;

use App\Http\Controllers\Controller;
use App\Repositories\Sistema\ModuleRepository;
use App\Actions\Sistema\Module\CreateModuleAction;
use App\Actions\Sistema\Module\UpdateModuleAction;
use App\Actions\Sistema\Module\DeleteModuleAction;
use App\DTO\Sistema\Module\CreateModuleDTO;
use App\DTO\Sistema\Module\UpdateModuleDTO;
use App\Http\Requests\Sistema\Module\StoreModuleRequest;
use App\Http\Requests\Sistema\Module\UpdateModuleRequest;
use App\Actions\Sistema\Module\ReorderModuleAction;
use App\DataTables\Sistema\ModuleDataTable;
use App\Models\Module;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Controller para gestão de Módulos do Sistema no painel.
 *
 * Orquestra: FormRequest → DTO → Action → Repository
 * Capabilities activas: sortable
 */
class ModuleController extends Controller
{
    public function __construct(
        private ModuleRepository    $repository,
        private CreateModuleAction  $createAction,
        private UpdateModuleAction  $updateAction,
        private DeleteModuleAction  $deleteAction,
        private ReorderModuleAction $reorderAction,
    ) {}

    // ────────────────────────────────────────────────────────────
    // CORE — listagem, CRUD, soft delete, restore
    // ────────────────────────────────────────────────────────────

    public function index(ModuleDataTable $dataTable): mixed
    {
        $this->authorize('viewAny', Module::class);
        if (request()->ajax()) {
            return $dataTable->dataTable($dataTable->query())->toJson();
        }

        return view('sistema.module.index', [
            'dataTable' => $dataTable->html(),
        ]);
    }

    public function create(): View
    {
        $this->authorize('create', Module::class);
        return view('sistema.module.create', [
        ]);
    }

    public function store(StoreModuleRequest $request): JsonResponse|RedirectResponse
    {
        $this->authorize('create', Module::class);
        try {
            $model = $this->createAction->execute(
                CreateModuleDTO::fromValidated($request->validated())
            );

            if ($request->expectsJson()) {
                return response()->json(['success' => true, 'id' => $model->id]);
            }

            return redirect()
                ->route('sistema.module.index')
                ->with('toast_success', 'Módulo do Sistema criado com sucesso');
        } catch (\Throwable $th) {
            return $this->errorResponse('Erro ao criar Módulo do Sistema', $th, $request->expectsJson());
        }
    }

    public function show(string $id): View
    {
        try {
            $item = $this->repository->findOrFail((int) $id);
            $this->authorize('view', $item);
            $groups = $item->groups;
            return view('sistema.module.show', [
                'item' => $item,
                'groups' => $groups,
            ]);
        } catch (\Throwable $th) {
            return $this->errorResponse('Módulo do Sistema não encontrado', $th);
        }
    }

    public function edit(string $id): View
    {
        try {
            $item = $this->repository->findOrFail((int) $id);
            $this->authorize('update', $item);
            return view('sistema.module.edit', [
                'item' => $item,
            ]);
        } catch (\Throwable $th) {
            return $this->errorResponse('Erro ao carregar Módulo do Sistema para edição', $th);
        }
    }

    public function update(UpdateModuleRequest $request, string $id): JsonResponse|RedirectResponse
    {
        $this->authorize('update', $this->repository->findOrFail((int) $id));
        try {
            $model = $this->updateAction->execute(
                UpdateModuleDTO::fromValidated((int) $id, $request->validated())
            );
            if ($request->expectsJson()) {
                return response()->json(['success' => true, 'id' => $model->id]);
            }

            return redirect()
                ->route('sistema.module.edit', $id)
                ->with('toast_success', 'Módulo do Sistema actualizado com sucesso');
        } catch (\Throwable $th) {
            return $this->errorResponse('Erro ao actualizar Módulo do Sistema', $th, $request->expectsJson());
        }
    }

    public function destroy(string $id): RedirectResponse
    {
        $this->authorize('delete', $this->repository->findOrFail((int) $id));
        try {
            $this->deleteAction->execute((int) $id);
            return redirect()
                ->route('sistema.module.index')
                ->with('toast_success', 'Módulo do Sistema eliminado com sucesso');
        } catch (\Throwable $th) {
            return $this->errorResponse('Erro ao eliminar Módulo do Sistema', $th);
        }
    }

    public function purge(string $id): RedirectResponse
    {
        $this->authorize('forceDelete', Module::withTrashed()->findOrFail((int) $id));
        try {
            $this->repository->purge((int) $id);
            return redirect()
                ->route('sistema.module.trashed')
                ->with('toast_success', 'Módulo do Sistema eliminado permanentemente');
        } catch (\Throwable $th) {
            return $this->errorResponse('Erro ao eliminar permanentemente Módulo do Sistema', $th);
        }
    }

    public function restore(string $id): RedirectResponse
    {
        $this->authorize('restore', Module::withTrashed()->findOrFail((int) $id));
        try {
            $this->repository->restore((int) $id);

            return redirect()
                ->route('sistema.module.index')
                ->with('toast_success', 'Módulo do Sistema restaurado com sucesso');
        } catch (\Throwable $th) {
            return $this->errorResponse('Erro ao restaurar Módulo do Sistema', $th);
        }
    }

    public function trashed(ModuleDataTable $dataTable): mixed
    {
        $this->authorize('viewAny', Module::class);
        return $dataTable->forTrashed()->render('sistema.module.trashed');
    }

    public function restoreAll(): RedirectResponse
    {
        $this->authorize('deleteAny', Module::class);
        try {
            $this->repository->restoreAll();
            return redirect()
                ->route('sistema.module.index')
                ->with('toast_success', 'Todos os Módulos do Sistema foram restaurados');
        } catch (\Throwable $th) {
            return $this->errorResponse('Erro ao restaurar todos os Módulos do Sistema', $th);
        }
    }

    public function deleteAll(): RedirectResponse
    {
        $this->authorize('deleteAny', Module::class);
        try {
            $this->repository->purgeAll();
            return redirect()
                ->route('sistema.module.index')
                ->with('toast_success', 'Todos os Módulos do Sistema foram eliminados permanentemente');
        } catch (\Throwable $th) {
            return $this->errorResponse('Erro ao eliminar permanentemente todos os Módulos do Sistema', $th);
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
        $this->authorize('viewAny', Module::class);
        $search  = $request->get('q', '');
        $page    = max(1, (int) $request->get('page', 1));
        $perPage = min(50, max(5, (int) $request->get('per_page', 20)));
        $byId    = $request->get('id');

        $query = \App\Models\Module::query();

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
    private function _select2Label(\App\Models\Module $item): string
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
