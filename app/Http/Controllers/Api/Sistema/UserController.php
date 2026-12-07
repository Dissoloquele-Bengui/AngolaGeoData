<?php

namespace App\Http\Controllers\Api\Sistema;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Contracts\Sistema\UserRepositoryInterface;
use App\Actions\Sistema\User\CreateUserAction;
use App\Actions\Sistema\User\UpdateUserAction;
use App\Actions\Sistema\User\DeleteUserAction;
use App\DTO\Sistema\User\CreateUserDTO;
use App\DTO\Sistema\User\UpdateUserDTO;
use App\Http\Requests\Sistema\User\StoreUserRequest;
use App\Http\Requests\Sistema\User\UpdateUserRequest;
use App\Http\Resources\Sistema\UserResource;
use App\Http\Resources\Sistema\UserCollection;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * @group Sistema
 *
 * Endpoints para gestão de Utilizadores.
 */
class UserController extends Controller
{
    public function __construct(
        private UserRepositoryInterface  $repository,
        private CreateUserAction $createAction,
        private UpdateUserAction $updateAction,
        private DeleteUserAction $deleteAction,
    ) {}

    // ────────────────────────────────────────────────────────────
    // LISTAGEM
    // ────────────────────────────────────────────────────────────

    /**
     * Listar Utilizadores
     *
     * Devolve lista paginada de Utilizadores.
     *
     * @authenticated
     * @queryParam per_page integer Itens por página (5-100). Example: 15
     * @queryParam page integer Número da página. Example: 1
     * @queryParam search string Pesquisa full-text. Example: exemplo
     * @queryParam updated_since string Data ISO para sync incremental. Example: 2026-07-01T00:00:00Z
     * @queryParam en_status string Filtrar por Estado. Example: active
     * @queryParam it_id_role integer Filtrar por Papel. Example: 1
     * @response 200 {"success":true,"message":"Utilizadores recuperados com sucesso","data":{"current_page":1,"data":[{}],"total":0,"per_page":15}}
     * @response 403 {"success":false,"message":"Sem permissão para listar Utilizadores"}
     * @response 500 {"success":false,"message":"Erro ao recuperar Utilizadores","error":"mensagem do erro"}
     */
    public function index(Request $request): JsonResponse
    {
        try {
            $this->authorize('viewAny', User::class);

            $perPage = min(100, max(5, (int) $request->get('per_page', 15)));
            $filters = $request->only([
                'search',
                'en_status',
                'it_id_role',
            ]);

            // Sync incremental — filtra por updated_at > updated_since
            if ($request->filled('updated_since')) {
                $filters['updated_since'] = $request->input('updated_since');
            }

            return response()->json([
                'success' => true,
                'message' => 'Utilizadores recuperados com sucesso',
                'data'    => new UserCollection(
                    $this->repository->paginate($perPage, $filters)
                ),
            ]);

        } catch (\Illuminate\Auth\Access\AuthorizationException $e) {
            return $this->errorResponse('Sem permissão para listar Utilizadores', $e, 403);
        } catch (\Throwable $th) {
            return $this->errorResponse('Erro ao recuperar Utilizadores', $th);
        }
    }

    // ────────────────────────────────────────────────────────────
    // SHOW
    // ────────────────────────────────────────────────────────────

    /**
     * Ver Utilizador
     *
     * Devolve os dados de Utilizador pelo ID.
     *
     * @authenticated
     * @urlParam id integer required ID Utilizador. Example: 1
     * @response 200 {"success":true,"message":"Utilizador recuperado com sucesso","data":{}}
     * @response 403 {"success":false,"message":"Sem permissão"}
     * @response 404 {"success":false,"message":"Utilizador não encontrado"}
     * @response 500 {"success":false,"message":"Erro ao recuperar Utilizador","error":"mensagem do erro"}
     */
    public function show(string $id): JsonResponse
    {
        try {
            $item = $this->repository->findById((int) $id);

            if (!$item) {
                return response()->json([
                    'success' => false,
                    'message' => 'Utilizador não encontrado',
                ], 404);
            }

            $this->authorize('view', $item);

            return response()->json([
                'success' => true,
                'message' => 'Utilizador recuperado com sucesso',
                'data'    => new UserResource($item),
            ]);

        } catch (\Illuminate\Auth\Access\AuthorizationException $e) {
            return $this->errorResponse('Sem permissão para ver este registo', $e, 403);
        } catch (\Throwable $th) {
            return $this->errorResponse('Erro ao recuperar Utilizador', $th);
        }
    }

    // ────────────────────────────────────────────────────────────
    // STORE
    // ────────────────────────────────────────────────────────────

    /**
     * Criar Utilizador
     *
     * Cria um novo Utilizador.
     *
     * @authenticated
     * @bodyParam vc_name string required Nome. Example: "exemplo"
     * @bodyParam vc_email string required Email. Example: "exemplo"
     * @bodyParam vc_password string required Password. Example: "exemplo"
     * @bodyParam fp_profile_photo_path file optional Fotografia. Example: "exemplo"
     * @bodyParam en_status enum required Estado. Example: "exemplo"
     * @bodyParam it_id_role foreignId optional Papel. Example: 1
     * @response 201 {"success":true,"message":"Utilizador criado com sucesso","data":{}}
     * @response 403 {"success":false,"message":"Sem permissão para criar"}
     * @response 422 {"success":false,"message":"Erro de validação","errors":{}}
     * @response 500 {"success":false,"message":"Erro ao criar Utilizador","error":"mensagem do erro"}
     */
    public function store(StoreUserRequest $request): JsonResponse
    {
        try {
            $this->authorize('create', User::class);

            $model = $this->createAction->execute(
                CreateUserDTO::fromValidated($request->validated())
            );

            return response()->json([
                'success' => true,
                'message' => 'Utilizador criado com sucesso',
                'data'    => new UserResource($model),
            ], 201);

        } catch (\Illuminate\Auth\Access\AuthorizationException $e) {
            return $this->errorResponse('Sem permissão para criar Utilizador', $e, 403);
        } catch (\Throwable $th) {
            return $this->errorResponse('Erro ao criar Utilizador', $th);
        }
    }

    // ────────────────────────────────────────────────────────────
    // UPDATE
    // ────────────────────────────────────────────────────────────

    /**
     * Actualizar Utilizador
     *
     * Actualiza um Utilizador existente.
     *
     * @authenticated
     * @urlParam id integer required ID Utilizador. Example: 1
     * @bodyParam vc_name string optional Nome. Example: "exemplo"
     * @bodyParam vc_email string optional Email. Example: "exemplo"
     * @bodyParam vc_password string optional Password. Example: "exemplo"
     * @bodyParam fp_profile_photo_path file optional Fotografia. Example: "exemplo"
     * @bodyParam en_status enum optional Estado. Example: "exemplo"
     * @bodyParam it_id_role foreignId optional Papel. Example: 1
     * @response 200 {"success":true,"message":"Utilizador actualizado com sucesso","data":{}}
     * @response 403 {"success":false,"message":"Sem permissão para actualizar"}
     * @response 404 {"success":false,"message":"Utilizador não encontrado"}
     * @response 422 {"success":false,"message":"Erro de validação","errors":{}}
     * @response 500 {"success":false,"message":"Erro ao actualizar Utilizador","error":"mensagem do erro"}
     */
    public function update(UpdateUserRequest $request, string $id): JsonResponse
    {
        try {
            $item = $this->repository->findById((int) $id);

            if (!$item) {
                return response()->json([
                    'success' => false,
                    'message' => 'Utilizador não encontrado',
                ], 404);
            }

            $this->authorize('update', $item);

            $model = $this->updateAction->execute(
                UpdateUserDTO::fromValidated((int) $id, $request->validated())
            );

            return response()->json([
                'success' => true,
                'message' => 'Utilizador actualizado com sucesso',
                'data'    => new UserResource($model),
            ]);

        } catch (\Illuminate\Auth\Access\AuthorizationException $e) {
            return $this->errorResponse('Sem permissão para actualizar este registo', $e, 403);
        } catch (\Throwable $th) {
            return $this->errorResponse('Erro ao actualizar Utilizador', $th);
        }
    }

    // ────────────────────────────────────────────────────────────
    // DELETE
    // ────────────────────────────────────────────────────────────

    /**
     * Eliminar Utilizador
     *
     * Soft delete de Utilizador pelo ID.
     *
     * @authenticated
     * @urlParam id integer required ID Utilizador. Example: 1
     * @response 200 {"success":true,"message":"Utilizador eliminado com sucesso"}
     * @response 403 {"success":false,"message":"Sem permissão para eliminar"}
     * @response 404 {"success":false,"message":"Utilizador não encontrado"}
     * @response 500 {"success":false,"message":"Erro ao eliminar Utilizador","error":"mensagem do erro"}
     */
    public function destroy(string $id): JsonResponse
    {
        try {
            $item = $this->repository->findById((int) $id);

            if (!$item) {
                return response()->json([
                    'success' => false,
                    'message' => 'Utilizador não encontrado',
                ], 404);
            }

            $this->authorize('delete', $item);
            $this->deleteAction->execute((int) $id);

            return response()->json([
                'success' => true,
                'message' => 'Utilizador eliminado com sucesso',
            ]);

        } catch (\Illuminate\Auth\Access\AuthorizationException $e) {
            return $this->errorResponse('Sem permissão para eliminar este registo', $e, 403);
        } catch (\Throwable $th) {
            return $this->errorResponse('Erro ao eliminar Utilizador', $th);
        }
    }

    /**
     * Eliminar permanentemente Utilizador
     *
     * Force delete de Utilizador pelo ID.
     *
     * @authenticated
     * @urlParam id integer required ID Utilizador. Example: 1
     * @response 200 {"success":true,"message":"Utilizador eliminado permanentemente"}
     * @response 403 {"success":false,"message":"Sem permissão"}
     * @response 500 {"success":false,"message":"Erro ao eliminar permanentemente Utilizador","error":"mensagem do erro"}
     */
    public function purge(string $id): JsonResponse
    {
        try {
            $item = $this->repository->findById((int) $id);

            if (!$item) {
                return response()->json([
                    'success' => false,
                    'message' => 'Utilizador não encontrado',
                ], 404);
            }

            $this->authorize('forceDelete', $item);
            $this->repository->purge((int) $id);

            return response()->json([
                'success' => true,
                'message' => 'Utilizador eliminado permanentemente',
            ]);

        } catch (\Illuminate\Auth\Access\AuthorizationException $e) {
            return $this->errorResponse('Sem permissão para eliminar permanentemente', $e, 403);
        } catch (\Throwable $th) {
            return $this->errorResponse('Erro ao eliminar permanentemente Utilizador', $th);
        }
    }

    /**
     * Restaurar Utilizador
     *
     * Restaura Utilizador soft-deleted pelo ID.
     *
     * @authenticated
     * @urlParam id integer required ID Utilizador. Example: 1
     * @response 200 {"success":true,"message":"Utilizador restaurado com sucesso"}
     * @response 403 {"success":false,"message":"Sem permissão para restaurar"}
     * @response 500 {"success":false,"message":"Erro ao restaurar Utilizador","error":"mensagem do erro"}
     */
    public function restore(string $id): JsonResponse
    {
        try {
            $item = User::withTrashed()->findOrFail((int) $id);
            $this->authorize('restore', $item);
            $this->repository->restore((int) $id);

            return response()->json([
                'success' => true,
                'message' => 'Utilizador restaurado com sucesso',
            ]);

        } catch (\Illuminate\Auth\Access\AuthorizationException $e) {
            return $this->errorResponse('Sem permissão para restaurar', $e, 403);
        } catch (\Throwable $th) {
            return $this->errorResponse('Erro ao restaurar Utilizador', $th);
        }
    }

    // ────────────────────────────────────────────────────────────
    // TRASHED
    // ────────────────────────────────────────────────────────────

    /**
     * Listar Utilizadores eliminados
     *
     * Devolve lista paginada de Utilizadores soft-deleted.
     *
     * @authenticated
     * @queryParam per_page integer Itens por página (5-100). Example: 15
     * @queryParam page integer Número da página. Example: 1
     * @response 200 {"success":true,"message":"Utilizadores eliminados recuperados com sucesso","data":{}}
     * @response 403 {"success":false,"message":"Sem permissão"}
     * @response 500 {"success":false,"message":"Erro ao recuperar Utilizadores eliminados","error":"mensagem do erro"}
     */
    public function trashed(Request $request): JsonResponse
    {
        try {
            $this->authorize('viewAny', User::class);

            $perPage = min(100, max(5, (int) $request->get('per_page', 15)));

            return response()->json([
                'success' => true,
                'message' => 'Utilizadores eliminados recuperados com sucesso',
                'data'    => new UserCollection(
                    $this->repository->trashedPaginated($perPage)
                ),
            ]);

        } catch (\Illuminate\Auth\Access\AuthorizationException $e) {
            return $this->errorResponse('Sem permissão', $e, 403);
        } catch (\Throwable $th) {
            return $this->errorResponse('Erro ao recuperar Utilizadores eliminados', $th);
        }
    }

    /**
     * Restaurar todos os Utilizadores eliminados
     *
     * @authenticated
     * @response 200 {"success":true,"message":"Todos os Utilizadores foram restaurados"}
     * @response 403 {"success":false,"message":"Sem permissão"}
     * @response 500 {"success":false,"message":"Erro ao restaurar todos","error":"mensagem do erro"}
     */
    public function restoreAll(): JsonResponse
    {
        try {
            $this->authorize('viewAny', User::class);
            $this->repository->restoreAll();

            return response()->json([
                'success' => true,
                'message' => 'Todos os Utilizadores foram restaurados',
            ]);

        } catch (\Illuminate\Auth\Access\AuthorizationException $e) {
            return $this->errorResponse('Sem permissão', $e, 403);
        } catch (\Throwable $th) {
            return $this->errorResponse('Erro ao restaurar todos os Utilizadores', $th);
        }
    }

    /**
     * Eliminar permanentemente todos os Utilizadores eliminados
     *
     * @authenticated
     * @response 200 {"success":true,"message":"Todos os Utilizadores foram eliminados permanentemente"}
     * @response 403 {"success":false,"message":"Sem permissão"}
     * @response 500 {"success":false,"message":"Erro ao eliminar permanentemente todos","error":"mensagem do erro"}
     */
    public function deleteAll(): JsonResponse
    {
        try {
            $this->authorize('viewAny', User::class);
            $this->repository->purgeAll();

            return response()->json([
                'success' => true,
                'message' => 'Todos os Utilizadores foram eliminados permanentemente',
            ]);

        } catch (\Illuminate\Auth\Access\AuthorizationException $e) {
            return $this->errorResponse('Sem permissão', $e, 403);
        } catch (\Throwable $th) {
            return $this->errorResponse('Erro ao eliminar permanentemente todos os Utilizadores', $th);
        }
    }


    // ────────────────────────────────────────────────────────────
    // HELPER
    // ────────────────────────────────────────────────────────────

    private function errorResponse(string $message, \Throwable $th, int $status = 500): JsonResponse
    {
        return response()->json([
            'success' => false,
            'message' => $message,
            // A mensagem interna (SQL, caminhos) só sai com APP_DEBUG=true.
            'error'   => config('app.debug') ? $th->getMessage() : null,
        ], $status);
    }
}