<?php

namespace App\Http\Controllers\Painel\Sistema;

use App\Http\Controllers\Controller;
use App\Contracts\Sistema\RoleRepositoryInterface;
use App\Contracts\Sistema\UserRepositoryInterface;
use App\Actions\Sistema\User\CreateUserAction;
use App\Actions\Sistema\User\UpdateUserAction;
use App\Actions\Sistema\User\DeleteUserAction;
use App\Models\User;
use App\DTO\Sistema\User\CreateUserDTO;
use App\DTO\Sistema\User\UpdateUserDTO;
use App\Http\Requests\Sistema\User\StoreUserRequest;
use App\Http\Requests\Sistema\User\UpdateUserRequest;
use App\Actions\Sistema\User\ExportUserAction;
use App\Actions\Sistema\User\UploadMediaUserAction;
use App\Actions\Sistema\User\DeleteMediaUserAction;
use App\Http\Requests\Sistema\User\ReorderMediaUserRequest;
use App\Http\Requests\Sistema\User\MediaUserRequest;
use App\Http\Requests\Sistema\User\UpdateStatusUserRequest;
use App\DataTables\Sistema\UserDataTable;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Controller para gestão de Utilizadores no painel.
 *
 * Orquestra: FormRequest → DTO → Action → Repository
 * Capabilities activas: exportable, media, auditable
 */
class UserController extends Controller
{


    public function __construct(
        private UserRepositoryInterface    $repository,
        private CreateUserAction  $createAction,
        private UpdateUserAction  $updateAction,
        private DeleteUserAction  $deleteAction,
        private RoleRepositoryInterface $roleRepository,
        private ExportUserAction         $exportAction,
        private UploadMediaUserAction $uploadMediaAction,
        private DeleteMediaUserAction $deleteMediaAction,
    ) {}

    // ────────────────────────────────────────────────────────────
    // CORE — listagem, CRUD, soft delete, restore
    // ────────────────────────────────────────────────────────────

    public function index(UserDataTable $dataTable): mixed
    {
        $this->authorize('viewAny', User::class);
        if (request()->ajax()) {
            return $dataTable->dataTable($dataTable->query())->toJson();
        }

        return view('sistema.user.index', [
            'dataTable' => $dataTable->html(),
        ]);
    }

    public function create(): View
    {
        $this->authorize('create', User::class);
        $roles = $this->roleRepository->all();
        return view('sistema.user.create', [
            'roles' => $roles,
        ]);
    }

    public function store(StoreUserRequest $request): JsonResponse|RedirectResponse
    {
        $this->authorize('create', User::class);
        try {
            $model = $this->createAction->execute(
                CreateUserDTO::fromValidated($request->validated())
            );
            
            if ($request->expectsJson()) {
                return response()->json(['success' => true, 'id' => $model->id]);
            }

            return redirect()
                ->route('sistema.user.index')
                ->with('toast_success', 'Utilizador criado com sucesso');
        } catch (\Throwable $th) {
            return $this->errorResponse('Erro ao criar Utilizador', $th, $request->expectsJson());
        }
    }

    public function show(string $id): View|RedirectResponse
    {

        try {
            $item = $this->repository->findOrFail((int) $id);
             $this->authorize('view', $item);
            $roles = $this->roleRepository->all();
            return view('sistema.user.show', [
                'item' => $item,
                'roles' => $roles,
            ]);
        } catch (\Throwable $th) {
            return $this->errorResponse('Utilizador não encontrado', $th);
        }
    }

    public function edit(string $id): View|RedirectResponse
    {
        try {
            $item = $this->repository->findOrFail((int) $id);
             $this->authorize('update', $item);
            $roles = $this->roleRepository->all();
            return view('sistema.user.edit', [
                'item' => $item,
                'roles' => $roles,
            ]);
        } catch (\Throwable $th) {
            return $this->errorResponse('Erro ao carregar Utilizador para edição', $th);
        }
    }

    public function update(UpdateUserRequest $request, string $id): JsonResponse|RedirectResponse
    {
         $this->authorize('update', $this->repository->findOrFail((int) $id));
        try {
            $model = $this->updateAction->execute(
                UpdateUserDTO::fromValidated((int) $id, $request->validated())
            );
            if ($request->expectsJson()) {
                return response()->json(['success' => true, 'id' => $model->id]);
            }

            return redirect()
                ->route('sistema.user.edit', $id)
                ->with('toast_success', 'Utilizador actualizado com sucesso');
        } catch (\Throwable $th) {
            return $this->errorResponse('Erro ao actualizar Utilizador', $th, $request->expectsJson());
        }
    }

    public function destroy(string $id): RedirectResponse
    {
        try {
            $this->authorize('delete', $this->repository->findOrFail((int) $id));
            $this->deleteAction->execute((int) $id);
            return redirect()
                ->route('sistema.user.index')
                ->with('toast_success', 'Utilizador eliminado com sucesso');
        } catch (\Throwable $th) {
            return $this->errorResponse('Erro ao eliminar Utilizador', $th);
        }
    }

    public function purge(string $id): RedirectResponse
    {
        try {
             $this->authorize('forceDelete', $this->repository->findTrashedOrFail((int) $id));
            $this->repository->purge((int) $id);
            return redirect()
                ->route('sistema.user.trashed')
                ->with('toast_success', 'Utilizador eliminado permanentemente');
        } catch (\Throwable $th) {
            return $this->errorResponse('Erro ao eliminar permanentemente Utilizador', $th);
        }
    }

    public function restore(string $id): RedirectResponse
    {
        try {
            $this->authorize('restore', $this->repository->findTrashedOrFail((int) $id));

            $this->repository->restore((int) $id);
            

            return redirect()
                ->route('sistema.user.index')
                ->with('toast_success', 'Utilizador restaurado com sucesso');
        } catch (\Throwable $th) {
            return $this->errorResponse('Erro ao restaurar Utilizador', $th);
        }
    }

    public function trashed(UserDataTable $dataTable): mixed
    {
        $this->authorize('viewAny', User::class);
        return $dataTable->forTrashed()->render('sistema.user.trashed');
    }

    public function restoreAll(): RedirectResponse
    {
        try {
            $this->authorize('restoreAny', User::class);
            $this->repository->restoreAll();
            return redirect()
                ->route('sistema.user.index')
                ->with('toast_success', 'Todos os Utilizadores foram restaurados');
        } catch (\Throwable $th) {
            return $this->errorResponse('Erro ao restaurar todos os Utilizadores', $th);
        }
    }

    public function deleteAll(): RedirectResponse
    {
        try {
            $this->authorize('deleteAny', User::class);
            $this->repository->purgeAll();
            return redirect()
                ->route('sistema.user.index')
                ->with('toast_success', 'Todos os Utilizadores foram eliminados permanentemente');
        } catch (\Throwable $th) {
            return $this->errorResponse('Erro ao eliminar permanentemente todos os Utilizadores', $th);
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

        $query = \App\Models\User::query();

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
        if ($request->filled('it_id_role')) {
            $query->where('it_id_role', $request->get('it_id_role'));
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
    private function _select2Label(\App\Models\User $item): string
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
    // EXPORTABLE
    // ────────────────────────────────────────────────────────────

    public function export(Request $request): mixed
    {
        $format  = $request->get('format', 'xlsx');
        $filters = $request->only([
            'en_status',
            'it_id_role',
        ]);
        return $this->exportAction->execute($format, $filters);
    }












    // ────────────────────────────────────────────────────────────
    // MEDIA
    // ────────────────────────────────────────────────────────────

    /**
     * Upload de media via FilePond.
     */
    public function uploadMedia(MediaUserRequest $request, string $id): JsonResponse
    {
        try {
            // O Request já validou o ficheiro 'filepond' neste ponto
            $media = $this->uploadMediaAction->execute(
                (int) $id,
                $request->file('filepond'),
                $request->get('type', 'image')
            );

            return response()->json([
                'success' => true, 
                'media'   => $media,
             ]);
        } catch (\Throwable $th) {
            return response()->json([
                'success' => false, 
                'message' => 'Erro ao processar upload: ' . $th->getMessage()
            ], 500);
        }
    }

    public function reorderMedia(ReorderMediaUserRequest $request, string $id): JsonResponse
    {
        try {
            // A Action recebe o array de IDs já validado
            $this->reorderMediaAction->execute(
                (int) $id,
                $request->validated('ids')
            );

            return response()->json([
                'success' => true,
                'message' => 'Ordem da galeria atualizada com sucesso!'
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'success' => false,
                'message' => 'Falha ao reordenar: ' . $th->getMessage()
            ], 500);
        }
    }

    public function deleteMedia(string $id, string $mediaId): RedirectResponse
    {
        try {
            $this->deleteMediaAction->execute((int) $mediaId);
            return redirect()->back()
                ->with('toast_success', "Media eliminada com sucesso!");

        } catch (\Throwable $th) {
            return $this->errorResponse('Erro ao eliminar a media', $th); 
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