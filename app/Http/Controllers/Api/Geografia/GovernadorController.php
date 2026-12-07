<?php

namespace App\Http\Controllers\Api\Geografia;

use App\Http\Controllers\Controller;
use App\Models\Governador;
use App\Contracts\Geografia\GovernadorRepositoryInterface;
use App\Actions\Geografia\Governador\CreateGovernadorAction;
use App\Actions\Geografia\Governador\UpdateGovernadorAction;
use App\Actions\Geografia\Governador\DeleteGovernadorAction;
use App\DTO\Geografia\Governador\CreateGovernadorDTO;
use App\DTO\Geografia\Governador\UpdateGovernadorDTO;
use App\Http\Requests\Geografia\Governador\StoreGovernadorRequest;
use App\Http\Requests\Geografia\Governador\UpdateGovernadorRequest;
use App\Http\Resources\Geografia\GovernadorResource;
use App\Http\Resources\Geografia\GovernadorCollection;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * @group Divisão Administrativa
 *
 * Endpoints para gestão de Governadores.
 */
class GovernadorController extends Controller
{
    public function __construct(
        private GovernadorRepositoryInterface  $repository,
        private CreateGovernadorAction $createAction,
        private UpdateGovernadorAction $updateAction,
        private DeleteGovernadorAction $deleteAction,
    ) {}

    // ────────────────────────────────────────────────────────────
    // LISTAGEM
    // ────────────────────────────────────────────────────────────

    /**
     * Listar Governadores
     *
     * Devolve lista paginada de Governadores.
     *
     * @authenticated
     * @queryParam per_page integer Itens por página (5-100). Example: 15
     * @queryParam page integer Número da página. Example: 1
     * @queryParam search string Pesquisa full-text. Example: exemplo
     * @queryParam updated_since string Data ISO para sync incremental. Example: 2026-07-01T00:00:00Z
     * @queryParam it_id_provincia integer Filtrar por Província. Example: 1
     * @response 200 {"success":true,"message":"Governadores recuperados com sucesso","data":{"current_page":1,"data":[{}],"total":0,"per_page":15}}
     * @response 403 {"success":false,"message":"Sem permissão para listar Governadores"}
     * @response 500 {"success":false,"message":"Erro ao recuperar Governadores","error":"mensagem do erro"}
     */
    public function index(Request $request): JsonResponse
    {
        try {
            $this->authorize('viewAny', Governador::class);

            $perPage = min(100, max(5, (int) $request->get('per_page', 15)));
            $filters = $request->only([
                'search',
                'it_id_provincia',
                'dt_data_nomeacao_from',
                'dt_data_nomeacao_to',
            ]);

            // Sync incremental — filtra por updated_at > updated_since
            if ($request->filled('updated_since')) {
                $filters['updated_since'] = $request->input('updated_since');
            }

            return response()->json([
                'success' => true,
                'message' => 'Governadores recuperados com sucesso',
                'data'    => new GovernadorCollection(
                    $this->repository->paginate($perPage, $filters)
                ),
            ]);

        } catch (\Illuminate\Auth\Access\AuthorizationException $e) {
            return $this->errorResponse('Sem permissão para listar Governadores', $e, 403);
        } catch (\Throwable $th) {
            return $this->errorResponse('Erro ao recuperar Governadores', $th);
        }
    }

    // ────────────────────────────────────────────────────────────
    // SHOW
    // ────────────────────────────────────────────────────────────

    /**
     * Ver Governador
     *
     * Devolve os dados de Governador pelo ID.
     *
     * @authenticated
     * @urlParam id integer required ID Governador. Example: 1
     * @response 200 {"success":true,"message":"Governador recuperado com sucesso","data":{}}
     * @response 403 {"success":false,"message":"Sem permissão"}
     * @response 404 {"success":false,"message":"Governador não encontrado"}
     * @response 500 {"success":false,"message":"Erro ao recuperar Governador","error":"mensagem do erro"}
     */
    public function show(string $id): JsonResponse
    {
        try {
            $item = $this->repository->findById((int) $id);

            if (!$item) {
                return response()->json([
                    'success' => false,
                    'message' => 'Governador não encontrado',
                ], 404);
            }

            $this->authorize('view', $item);

            return response()->json([
                'success' => true,
                'message' => 'Governador recuperado com sucesso',
                'data'    => new GovernadorResource($item),
            ]);

        } catch (\Illuminate\Auth\Access\AuthorizationException $e) {
            return $this->errorResponse('Sem permissão para ver este registo', $e, 403);
        } catch (\Throwable $th) {
            return $this->errorResponse('Erro ao recuperar Governador', $th);
        }
    }

    // ────────────────────────────────────────────────────────────
    // STORE
    // ────────────────────────────────────────────────────────────

    /**
     * Criar Governador
     *
     * Cria um novo Governador.
     *
     * @authenticated
     * @bodyParam it_id_provincia foreignId required Província. Example: 1
     * @bodyParam vc_nome string required Nome. Example: "exemplo"
     * @bodyParam dt_data_nomeacao date optional Data de nomeação. Example: "2024-01-01"
     * @bodyParam vc_imagem string optional Imagem (URL). Example: "exemplo"
     * @response 201 {"success":true,"message":"Governador criado com sucesso","data":{}}
     * @response 403 {"success":false,"message":"Sem permissão para criar"}
     * @response 422 {"success":false,"message":"Erro de validação","errors":{}}
     * @response 500 {"success":false,"message":"Erro ao criar Governador","error":"mensagem do erro"}
     */
    public function store(StoreGovernadorRequest $request): JsonResponse
    {
        try {
            $this->authorize('create', Governador::class);

            $model = $this->createAction->execute(
                CreateGovernadorDTO::fromValidated($request->validated())
            );

            return response()->json([
                'success' => true,
                'message' => 'Governador criado com sucesso',
                'data'    => new GovernadorResource($model),
            ], 201);

        } catch (\Illuminate\Auth\Access\AuthorizationException $e) {
            return $this->errorResponse('Sem permissão para criar Governador', $e, 403);
        } catch (\Throwable $th) {
            return $this->errorResponse('Erro ao criar Governador', $th);
        }
    }

    // ────────────────────────────────────────────────────────────
    // UPDATE
    // ────────────────────────────────────────────────────────────

    /**
     * Actualizar Governador
     *
     * Actualiza um Governador existente.
     *
     * @authenticated
     * @urlParam id integer required ID Governador. Example: 1
     * @bodyParam it_id_provincia foreignId optional Província. Example: 1
     * @bodyParam vc_nome string optional Nome. Example: "exemplo"
     * @bodyParam dt_data_nomeacao date optional Data de nomeação. Example: "2024-01-01"
     * @bodyParam vc_imagem string optional Imagem (URL). Example: "exemplo"
     * @response 200 {"success":true,"message":"Governador actualizado com sucesso","data":{}}
     * @response 403 {"success":false,"message":"Sem permissão para actualizar"}
     * @response 404 {"success":false,"message":"Governador não encontrado"}
     * @response 422 {"success":false,"message":"Erro de validação","errors":{}}
     * @response 500 {"success":false,"message":"Erro ao actualizar Governador","error":"mensagem do erro"}
     */
    public function update(UpdateGovernadorRequest $request, string $id): JsonResponse
    {
        try {
            $item = $this->repository->findById((int) $id);

            if (!$item) {
                return response()->json([
                    'success' => false,
                    'message' => 'Governador não encontrado',
                ], 404);
            }

            $this->authorize('update', $item);

            $model = $this->updateAction->execute(
                UpdateGovernadorDTO::fromValidated((int) $id, $request->validated())
            );

            return response()->json([
                'success' => true,
                'message' => 'Governador actualizado com sucesso',
                'data'    => new GovernadorResource($model),
            ]);

        } catch (\Illuminate\Auth\Access\AuthorizationException $e) {
            return $this->errorResponse('Sem permissão para actualizar este registo', $e, 403);
        } catch (\Throwable $th) {
            return $this->errorResponse('Erro ao actualizar Governador', $th);
        }
    }

    // ────────────────────────────────────────────────────────────
    // DELETE
    // ────────────────────────────────────────────────────────────

    /**
     * Eliminar Governador
     *
     * Soft delete de Governador pelo ID.
     *
     * @authenticated
     * @urlParam id integer required ID Governador. Example: 1
     * @response 200 {"success":true,"message":"Governador eliminado com sucesso"}
     * @response 403 {"success":false,"message":"Sem permissão para eliminar"}
     * @response 404 {"success":false,"message":"Governador não encontrado"}
     * @response 500 {"success":false,"message":"Erro ao eliminar Governador","error":"mensagem do erro"}
     */
    public function destroy(string $id): JsonResponse
    {
        try {
            $item = $this->repository->findById((int) $id);

            if (!$item) {
                return response()->json([
                    'success' => false,
                    'message' => 'Governador não encontrado',
                ], 404);
            }

            $this->authorize('delete', $item);
            $this->deleteAction->execute((int) $id);

            return response()->json([
                'success' => true,
                'message' => 'Governador eliminado com sucesso',
            ]);

        } catch (\Illuminate\Auth\Access\AuthorizationException $e) {
            return $this->errorResponse('Sem permissão para eliminar este registo', $e, 403);
        } catch (\Throwable $th) {
            return $this->errorResponse('Erro ao eliminar Governador', $th);
        }
    }

    /**
     * Eliminar permanentemente Governador
     *
     * Force delete de Governador pelo ID.
     *
     * @authenticated
     * @urlParam id integer required ID Governador. Example: 1
     * @response 200 {"success":true,"message":"Governador eliminado permanentemente"}
     * @response 403 {"success":false,"message":"Sem permissão"}
     * @response 500 {"success":false,"message":"Erro ao eliminar permanentemente Governador","error":"mensagem do erro"}
     */
    public function purge(string $id): JsonResponse
    {
        try {
            $item = $this->repository->findById((int) $id);

            if (!$item) {
                return response()->json([
                    'success' => false,
                    'message' => 'Governador não encontrado',
                ], 404);
            }

            $this->authorize('forceDelete', $item);
            $this->repository->purge((int) $id);

            return response()->json([
                'success' => true,
                'message' => 'Governador eliminado permanentemente',
            ]);

        } catch (\Illuminate\Auth\Access\AuthorizationException $e) {
            return $this->errorResponse('Sem permissão para eliminar permanentemente', $e, 403);
        } catch (\Throwable $th) {
            return $this->errorResponse('Erro ao eliminar permanentemente Governador', $th);
        }
    }

    /**
     * Restaurar Governador
     *
     * Restaura Governador soft-deleted pelo ID.
     *
     * @authenticated
     * @urlParam id integer required ID Governador. Example: 1
     * @response 200 {"success":true,"message":"Governador restaurado com sucesso"}
     * @response 403 {"success":false,"message":"Sem permissão para restaurar"}
     * @response 500 {"success":false,"message":"Erro ao restaurar Governador","error":"mensagem do erro"}
     */
    public function restore(string $id): JsonResponse
    {
        try {
            $item = Governador::withTrashed()->findOrFail((int) $id);
            $this->authorize('restore', $item);
            $this->repository->restore((int) $id);

            return response()->json([
                'success' => true,
                'message' => 'Governador restaurado com sucesso',
            ]);

        } catch (\Illuminate\Auth\Access\AuthorizationException $e) {
            return $this->errorResponse('Sem permissão para restaurar', $e, 403);
        } catch (\Throwable $th) {
            return $this->errorResponse('Erro ao restaurar Governador', $th);
        }
    }

    // ────────────────────────────────────────────────────────────
    // TRASHED
    // ────────────────────────────────────────────────────────────

    /**
     * Listar Governadores eliminados
     *
     * Devolve lista paginada de Governadores soft-deleted.
     *
     * @authenticated
     * @queryParam per_page integer Itens por página (5-100). Example: 15
     * @queryParam page integer Número da página. Example: 1
     * @response 200 {"success":true,"message":"Governadores eliminados recuperados com sucesso","data":{}}
     * @response 403 {"success":false,"message":"Sem permissão"}
     * @response 500 {"success":false,"message":"Erro ao recuperar Governadores eliminados","error":"mensagem do erro"}
     */
    public function trashed(Request $request): JsonResponse
    {
        try {
            $this->authorize('viewAny', Governador::class);

            $perPage = min(100, max(5, (int) $request->get('per_page', 15)));

            return response()->json([
                'success' => true,
                'message' => 'Governadores eliminados recuperados com sucesso',
                'data'    => new GovernadorCollection(
                    $this->repository->trashedPaginated($perPage)
                ),
            ]);

        } catch (\Illuminate\Auth\Access\AuthorizationException $e) {
            return $this->errorResponse('Sem permissão', $e, 403);
        } catch (\Throwable $th) {
            return $this->errorResponse('Erro ao recuperar Governadores eliminados', $th);
        }
    }

    /**
     * Restaurar todos os Governadores eliminados
     *
     * @authenticated
     * @response 200 {"success":true,"message":"Todos os Governadores foram restaurados"}
     * @response 403 {"success":false,"message":"Sem permissão"}
     * @response 500 {"success":false,"message":"Erro ao restaurar todos","error":"mensagem do erro"}
     */
    public function restoreAll(): JsonResponse
    {
        try {
            $this->authorize('viewAny', Governador::class);
            $this->repository->restoreAll();

            return response()->json([
                'success' => true,
                'message' => 'Todos os Governadores foram restaurados',
            ]);

        } catch (\Illuminate\Auth\Access\AuthorizationException $e) {
            return $this->errorResponse('Sem permissão', $e, 403);
        } catch (\Throwable $th) {
            return $this->errorResponse('Erro ao restaurar todos os Governadores', $th);
        }
    }

    /**
     * Eliminar permanentemente todos os Governadores eliminados
     *
     * @authenticated
     * @response 200 {"success":true,"message":"Todos os Governadores foram eliminados permanentemente"}
     * @response 403 {"success":false,"message":"Sem permissão"}
     * @response 500 {"success":false,"message":"Erro ao eliminar permanentemente todos","error":"mensagem do erro"}
     */
    public function deleteAll(): JsonResponse
    {
        try {
            $this->authorize('viewAny', Governador::class);
            $this->repository->purgeAll();

            return response()->json([
                'success' => true,
                'message' => 'Todos os Governadores foram eliminados permanentemente',
            ]);

        } catch (\Illuminate\Auth\Access\AuthorizationException $e) {
            return $this->errorResponse('Sem permissão', $e, 403);
        } catch (\Throwable $th) {
            return $this->errorResponse('Erro ao eliminar permanentemente todos os Governadores', $th);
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