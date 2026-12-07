<?php

namespace App\Http\Controllers\Api\Geografia;

use App\Http\Controllers\Controller;
use App\Models\Comuna;
use App\Contracts\Geografia\ComunaRepositoryInterface;
use App\Actions\Geografia\Comuna\CreateComunaAction;
use App\Actions\Geografia\Comuna\UpdateComunaAction;
use App\Actions\Geografia\Comuna\DeleteComunaAction;
use App\DTO\Geografia\Comuna\CreateComunaDTO;
use App\DTO\Geografia\Comuna\UpdateComunaDTO;
use App\Http\Requests\Geografia\Comuna\StoreComunaRequest;
use App\Http\Requests\Geografia\Comuna\UpdateComunaRequest;
use App\Http\Resources\Geografia\ComunaResource;
use App\Http\Resources\Geografia\ComunaCollection;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * @group Divisão Administrativa
 *
 * Endpoints para gestão de Comunas.
 */
class ComunaController extends Controller
{
    public function __construct(
        private ComunaRepositoryInterface  $repository,
        private CreateComunaAction $createAction,
        private UpdateComunaAction $updateAction,
        private DeleteComunaAction $deleteAction,
    ) {}

    // ────────────────────────────────────────────────────────────
    // LISTAGEM
    // ────────────────────────────────────────────────────────────

    /**
     * Listar Comunas
     *
     * Devolve lista paginada de Comunas.
     *
     * @authenticated
     * @queryParam per_page integer Itens por página (5-100). Example: 15
     * @queryParam page integer Número da página. Example: 1
     * @queryParam search string Pesquisa full-text. Example: exemplo
     * @queryParam updated_since string Data ISO para sync incremental. Example: 2026-07-01T00:00:00Z
     * @queryParam it_id_municipio integer Filtrar por Município. Example: 1
     * @response 200 {"success":true,"message":"Comunas recuperados com sucesso","data":{"current_page":1,"data":[{}],"total":0,"per_page":15}}
     * @response 403 {"success":false,"message":"Sem permissão para listar Comunas"}
     * @response 500 {"success":false,"message":"Erro ao recuperar Comunas","error":"mensagem do erro"}
     */
    public function index(Request $request): JsonResponse
    {
        try {
            $this->authorize('viewAny', Comuna::class);

            $perPage = min(100, max(5, (int) $request->get('per_page', 15)));
            $filters = $request->only([
                'search',
                'it_id_municipio',
            ]);

            // Sync incremental — filtra por updated_at > updated_since
            if ($request->filled('updated_since')) {
                $filters['updated_since'] = $request->input('updated_since');
            }

            return response()->json([
                'success' => true,
                'message' => 'Comunas recuperados com sucesso',
                'data'    => new ComunaCollection(
                    $this->repository->paginate($perPage, $filters)
                ),
            ]);

        } catch (\Illuminate\Auth\Access\AuthorizationException $e) {
            return $this->errorResponse('Sem permissão para listar Comunas', $e, 403);
        } catch (\Throwable $th) {
            return $this->errorResponse('Erro ao recuperar Comunas', $th);
        }
    }

    // ────────────────────────────────────────────────────────────
    // SHOW
    // ────────────────────────────────────────────────────────────

    /**
     * Ver Comuna
     *
     * Devolve os dados de Comuna pelo ID.
     *
     * @authenticated
     * @urlParam id integer required ID Comuna. Example: 1
     * @response 200 {"success":true,"message":"Comuna recuperado com sucesso","data":{}}
     * @response 403 {"success":false,"message":"Sem permissão"}
     * @response 404 {"success":false,"message":"Comuna não encontrado"}
     * @response 500 {"success":false,"message":"Erro ao recuperar Comuna","error":"mensagem do erro"}
     */
    public function show(string $id): JsonResponse
    {
        try {
            $item = $this->repository->findById((int) $id);

            if (!$item) {
                return response()->json([
                    'success' => false,
                    'message' => 'Comuna não encontrado',
                ], 404);
            }

            $this->authorize('view', $item);

            return response()->json([
                'success' => true,
                'message' => 'Comuna recuperado com sucesso',
                'data'    => new ComunaResource($item),
            ]);

        } catch (\Illuminate\Auth\Access\AuthorizationException $e) {
            return $this->errorResponse('Sem permissão para ver este registo', $e, 403);
        } catch (\Throwable $th) {
            return $this->errorResponse('Erro ao recuperar Comuna', $th);
        }
    }

    // ────────────────────────────────────────────────────────────
    // STORE
    // ────────────────────────────────────────────────────────────

    /**
     * Criar Comuna
     *
     * Cria um novo Comuna.
     *
     * @authenticated
     * @bodyParam it_id_municipio foreignId required Município. Example: 1
     * @bodyParam vc_nome string required Nome. Example: "exemplo"
     * @response 201 {"success":true,"message":"Comuna criado com sucesso","data":{}}
     * @response 403 {"success":false,"message":"Sem permissão para criar"}
     * @response 422 {"success":false,"message":"Erro de validação","errors":{}}
     * @response 500 {"success":false,"message":"Erro ao criar Comuna","error":"mensagem do erro"}
     */
    public function store(StoreComunaRequest $request): JsonResponse
    {
        try {
            $this->authorize('create', Comuna::class);

            $model = $this->createAction->execute(
                CreateComunaDTO::fromValidated($request->validated())
            );

            return response()->json([
                'success' => true,
                'message' => 'Comuna criado com sucesso',
                'data'    => new ComunaResource($model),
            ], 201);

        } catch (\Illuminate\Auth\Access\AuthorizationException $e) {
            return $this->errorResponse('Sem permissão para criar Comuna', $e, 403);
        } catch (\Throwable $th) {
            return $this->errorResponse('Erro ao criar Comuna', $th);
        }
    }

    // ────────────────────────────────────────────────────────────
    // UPDATE
    // ────────────────────────────────────────────────────────────

    /**
     * Actualizar Comuna
     *
     * Actualiza um Comuna existente.
     *
     * @authenticated
     * @urlParam id integer required ID Comuna. Example: 1
     * @bodyParam it_id_municipio foreignId optional Município. Example: 1
     * @bodyParam vc_nome string optional Nome. Example: "exemplo"
     * @response 200 {"success":true,"message":"Comuna actualizado com sucesso","data":{}}
     * @response 403 {"success":false,"message":"Sem permissão para actualizar"}
     * @response 404 {"success":false,"message":"Comuna não encontrado"}
     * @response 422 {"success":false,"message":"Erro de validação","errors":{}}
     * @response 500 {"success":false,"message":"Erro ao actualizar Comuna","error":"mensagem do erro"}
     */
    public function update(UpdateComunaRequest $request, string $id): JsonResponse
    {
        try {
            $item = $this->repository->findById((int) $id);

            if (!$item) {
                return response()->json([
                    'success' => false,
                    'message' => 'Comuna não encontrado',
                ], 404);
            }

            $this->authorize('update', $item);

            $model = $this->updateAction->execute(
                UpdateComunaDTO::fromValidated((int) $id, $request->validated())
            );

            return response()->json([
                'success' => true,
                'message' => 'Comuna actualizado com sucesso',
                'data'    => new ComunaResource($model),
            ]);

        } catch (\Illuminate\Auth\Access\AuthorizationException $e) {
            return $this->errorResponse('Sem permissão para actualizar este registo', $e, 403);
        } catch (\Throwable $th) {
            return $this->errorResponse('Erro ao actualizar Comuna', $th);
        }
    }

    // ────────────────────────────────────────────────────────────
    // DELETE
    // ────────────────────────────────────────────────────────────

    /**
     * Eliminar Comuna
     *
     * Soft delete de Comuna pelo ID.
     *
     * @authenticated
     * @urlParam id integer required ID Comuna. Example: 1
     * @response 200 {"success":true,"message":"Comuna eliminado com sucesso"}
     * @response 403 {"success":false,"message":"Sem permissão para eliminar"}
     * @response 404 {"success":false,"message":"Comuna não encontrado"}
     * @response 500 {"success":false,"message":"Erro ao eliminar Comuna","error":"mensagem do erro"}
     */
    public function destroy(string $id): JsonResponse
    {
        try {
            $item = $this->repository->findById((int) $id);

            if (!$item) {
                return response()->json([
                    'success' => false,
                    'message' => 'Comuna não encontrado',
                ], 404);
            }

            $this->authorize('delete', $item);
            $this->deleteAction->execute((int) $id);

            return response()->json([
                'success' => true,
                'message' => 'Comuna eliminado com sucesso',
            ]);

        } catch (\Illuminate\Auth\Access\AuthorizationException $e) {
            return $this->errorResponse('Sem permissão para eliminar este registo', $e, 403);
        } catch (\Throwable $th) {
            return $this->errorResponse('Erro ao eliminar Comuna', $th);
        }
    }

    /**
     * Eliminar permanentemente Comuna
     *
     * Force delete de Comuna pelo ID.
     *
     * @authenticated
     * @urlParam id integer required ID Comuna. Example: 1
     * @response 200 {"success":true,"message":"Comuna eliminado permanentemente"}
     * @response 403 {"success":false,"message":"Sem permissão"}
     * @response 500 {"success":false,"message":"Erro ao eliminar permanentemente Comuna","error":"mensagem do erro"}
     */
    public function purge(string $id): JsonResponse
    {
        try {
            $item = $this->repository->findById((int) $id);

            if (!$item) {
                return response()->json([
                    'success' => false,
                    'message' => 'Comuna não encontrado',
                ], 404);
            }

            $this->authorize('forceDelete', $item);
            $this->repository->purge((int) $id);

            return response()->json([
                'success' => true,
                'message' => 'Comuna eliminado permanentemente',
            ]);

        } catch (\Illuminate\Auth\Access\AuthorizationException $e) {
            return $this->errorResponse('Sem permissão para eliminar permanentemente', $e, 403);
        } catch (\Throwable $th) {
            return $this->errorResponse('Erro ao eliminar permanentemente Comuna', $th);
        }
    }

    /**
     * Restaurar Comuna
     *
     * Restaura Comuna soft-deleted pelo ID.
     *
     * @authenticated
     * @urlParam id integer required ID Comuna. Example: 1
     * @response 200 {"success":true,"message":"Comuna restaurado com sucesso"}
     * @response 403 {"success":false,"message":"Sem permissão para restaurar"}
     * @response 500 {"success":false,"message":"Erro ao restaurar Comuna","error":"mensagem do erro"}
     */
    public function restore(string $id): JsonResponse
    {
        try {
            $item = Comuna::withTrashed()->findOrFail((int) $id);
            $this->authorize('restore', $item);
            $this->repository->restore((int) $id);

            return response()->json([
                'success' => true,
                'message' => 'Comuna restaurado com sucesso',
            ]);

        } catch (\Illuminate\Auth\Access\AuthorizationException $e) {
            return $this->errorResponse('Sem permissão para restaurar', $e, 403);
        } catch (\Throwable $th) {
            return $this->errorResponse('Erro ao restaurar Comuna', $th);
        }
    }

    // ────────────────────────────────────────────────────────────
    // TRASHED
    // ────────────────────────────────────────────────────────────

    /**
     * Listar Comunas eliminados
     *
     * Devolve lista paginada de Comunas soft-deleted.
     *
     * @authenticated
     * @queryParam per_page integer Itens por página (5-100). Example: 15
     * @queryParam page integer Número da página. Example: 1
     * @response 200 {"success":true,"message":"Comunas eliminados recuperados com sucesso","data":{}}
     * @response 403 {"success":false,"message":"Sem permissão"}
     * @response 500 {"success":false,"message":"Erro ao recuperar Comunas eliminados","error":"mensagem do erro"}
     */
    public function trashed(Request $request): JsonResponse
    {
        try {
            $this->authorize('viewAny', Comuna::class);

            $perPage = min(100, max(5, (int) $request->get('per_page', 15)));

            return response()->json([
                'success' => true,
                'message' => 'Comunas eliminados recuperados com sucesso',
                'data'    => new ComunaCollection(
                    $this->repository->trashedPaginated($perPage)
                ),
            ]);

        } catch (\Illuminate\Auth\Access\AuthorizationException $e) {
            return $this->errorResponse('Sem permissão', $e, 403);
        } catch (\Throwable $th) {
            return $this->errorResponse('Erro ao recuperar Comunas eliminados', $th);
        }
    }

    /**
     * Restaurar todos os Comunas eliminados
     *
     * @authenticated
     * @response 200 {"success":true,"message":"Todos os Comunas foram restaurados"}
     * @response 403 {"success":false,"message":"Sem permissão"}
     * @response 500 {"success":false,"message":"Erro ao restaurar todos","error":"mensagem do erro"}
     */
    public function restoreAll(): JsonResponse
    {
        try {
            $this->authorize('viewAny', Comuna::class);
            $this->repository->restoreAll();

            return response()->json([
                'success' => true,
                'message' => 'Todos os Comunas foram restaurados',
            ]);

        } catch (\Illuminate\Auth\Access\AuthorizationException $e) {
            return $this->errorResponse('Sem permissão', $e, 403);
        } catch (\Throwable $th) {
            return $this->errorResponse('Erro ao restaurar todos os Comunas', $th);
        }
    }

    /**
     * Eliminar permanentemente todos os Comunas eliminados
     *
     * @authenticated
     * @response 200 {"success":true,"message":"Todos os Comunas foram eliminados permanentemente"}
     * @response 403 {"success":false,"message":"Sem permissão"}
     * @response 500 {"success":false,"message":"Erro ao eliminar permanentemente todos","error":"mensagem do erro"}
     */
    public function deleteAll(): JsonResponse
    {
        try {
            $this->authorize('viewAny', Comuna::class);
            $this->repository->purgeAll();

            return response()->json([
                'success' => true,
                'message' => 'Todos os Comunas foram eliminados permanentemente',
            ]);

        } catch (\Illuminate\Auth\Access\AuthorizationException $e) {
            return $this->errorResponse('Sem permissão', $e, 403);
        } catch (\Throwable $th) {
            return $this->errorResponse('Erro ao eliminar permanentemente todos os Comunas', $th);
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