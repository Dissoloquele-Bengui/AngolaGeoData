<?php

namespace App\Http\Controllers\Api\Geografia;

use App\Http\Controllers\Controller;
use App\Models\Distrito;
use App\Contracts\Geografia\DistritoRepositoryInterface;
use App\Actions\Geografia\Distrito\CreateDistritoAction;
use App\Actions\Geografia\Distrito\UpdateDistritoAction;
use App\Actions\Geografia\Distrito\DeleteDistritoAction;
use App\DTO\Geografia\Distrito\CreateDistritoDTO;
use App\DTO\Geografia\Distrito\UpdateDistritoDTO;
use App\Http\Requests\Geografia\Distrito\StoreDistritoRequest;
use App\Http\Requests\Geografia\Distrito\UpdateDistritoRequest;
use App\Http\Resources\Geografia\DistritoResource;
use App\Http\Resources\Geografia\DistritoCollection;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * @group Divisão Administrativa
 *
 * Endpoints para gestão de Distritos.
 */
class DistritoController extends Controller
{
    public function __construct(
        private DistritoRepositoryInterface  $repository,
        private CreateDistritoAction $createAction,
        private UpdateDistritoAction $updateAction,
        private DeleteDistritoAction $deleteAction,
    ) {}

    // ────────────────────────────────────────────────────────────
    // LISTAGEM
    // ────────────────────────────────────────────────────────────

    /**
     * Listar Distritos
     *
     * Devolve lista paginada de Distritos.
     *
     * @authenticated
     * @queryParam per_page integer Itens por página (5-100). Example: 15
     * @queryParam page integer Número da página. Example: 1
     * @queryParam search string Pesquisa full-text. Example: exemplo
     * @queryParam updated_since string Data ISO para sync incremental. Example: 2026-07-01T00:00:00Z
     * @queryParam it_id_municipio integer Filtrar por Município. Example: 1
     * @response 200 {"success":true,"message":"Distritos recuperados com sucesso","data":{"current_page":1,"data":[{}],"total":0,"per_page":15}}
     * @response 403 {"success":false,"message":"Sem permissão para listar Distritos"}
     * @response 500 {"success":false,"message":"Erro ao recuperar Distritos","error":"mensagem do erro"}
     */
    public function index(Request $request): JsonResponse
    {
        try {
            $this->authorize('viewAny', Distrito::class);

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
                'message' => 'Distritos recuperados com sucesso',
                'data'    => new DistritoCollection(
                    $this->repository->paginate($perPage, $filters)
                ),
            ]);

        } catch (\Illuminate\Auth\Access\AuthorizationException $e) {
            return $this->errorResponse('Sem permissão para listar Distritos', $e, 403);
        } catch (\Throwable $th) {
            return $this->errorResponse('Erro ao recuperar Distritos', $th);
        }
    }

    // ────────────────────────────────────────────────────────────
    // SHOW
    // ────────────────────────────────────────────────────────────

    /**
     * Ver Distrito
     *
     * Devolve os dados de Distrito pelo ID.
     *
     * @authenticated
     * @urlParam id integer required ID Distrito. Example: 1
     * @response 200 {"success":true,"message":"Distrito recuperado com sucesso","data":{}}
     * @response 403 {"success":false,"message":"Sem permissão"}
     * @response 404 {"success":false,"message":"Distrito não encontrado"}
     * @response 500 {"success":false,"message":"Erro ao recuperar Distrito","error":"mensagem do erro"}
     */
    public function show(string $id): JsonResponse
    {
        try {
            $item = $this->repository->findById((int) $id);

            if (!$item) {
                return response()->json([
                    'success' => false,
                    'message' => 'Distrito não encontrado',
                ], 404);
            }

            $this->authorize('view', $item);

            return response()->json([
                'success' => true,
                'message' => 'Distrito recuperado com sucesso',
                'data'    => new DistritoResource($item),
            ]);

        } catch (\Illuminate\Auth\Access\AuthorizationException $e) {
            return $this->errorResponse('Sem permissão para ver este registo', $e, 403);
        } catch (\Throwable $th) {
            return $this->errorResponse('Erro ao recuperar Distrito', $th);
        }
    }

    // ────────────────────────────────────────────────────────────
    // STORE
    // ────────────────────────────────────────────────────────────

    /**
     * Criar Distrito
     *
     * Cria um novo Distrito.
     *
     * @authenticated
     * @bodyParam it_id_municipio foreignId required Município. Example: 1
     * @bodyParam vc_nome string required Nome. Example: "exemplo"
     * @response 201 {"success":true,"message":"Distrito criado com sucesso","data":{}}
     * @response 403 {"success":false,"message":"Sem permissão para criar"}
     * @response 422 {"success":false,"message":"Erro de validação","errors":{}}
     * @response 500 {"success":false,"message":"Erro ao criar Distrito","error":"mensagem do erro"}
     */
    public function store(StoreDistritoRequest $request): JsonResponse
    {
        try {
            $this->authorize('create', Distrito::class);

            $model = $this->createAction->execute(
                CreateDistritoDTO::fromValidated($request->validated())
            );

            return response()->json([
                'success' => true,
                'message' => 'Distrito criado com sucesso',
                'data'    => new DistritoResource($model),
            ], 201);

        } catch (\Illuminate\Auth\Access\AuthorizationException $e) {
            return $this->errorResponse('Sem permissão para criar Distrito', $e, 403);
        } catch (\Throwable $th) {
            return $this->errorResponse('Erro ao criar Distrito', $th);
        }
    }

    // ────────────────────────────────────────────────────────────
    // UPDATE
    // ────────────────────────────────────────────────────────────

    /**
     * Actualizar Distrito
     *
     * Actualiza um Distrito existente.
     *
     * @authenticated
     * @urlParam id integer required ID Distrito. Example: 1
     * @bodyParam it_id_municipio foreignId optional Município. Example: 1
     * @bodyParam vc_nome string optional Nome. Example: "exemplo"
     * @response 200 {"success":true,"message":"Distrito actualizado com sucesso","data":{}}
     * @response 403 {"success":false,"message":"Sem permissão para actualizar"}
     * @response 404 {"success":false,"message":"Distrito não encontrado"}
     * @response 422 {"success":false,"message":"Erro de validação","errors":{}}
     * @response 500 {"success":false,"message":"Erro ao actualizar Distrito","error":"mensagem do erro"}
     */
    public function update(UpdateDistritoRequest $request, string $id): JsonResponse
    {
        try {
            $item = $this->repository->findById((int) $id);

            if (!$item) {
                return response()->json([
                    'success' => false,
                    'message' => 'Distrito não encontrado',
                ], 404);
            }

            $this->authorize('update', $item);

            $model = $this->updateAction->execute(
                UpdateDistritoDTO::fromValidated((int) $id, $request->validated())
            );

            return response()->json([
                'success' => true,
                'message' => 'Distrito actualizado com sucesso',
                'data'    => new DistritoResource($model),
            ]);

        } catch (\Illuminate\Auth\Access\AuthorizationException $e) {
            return $this->errorResponse('Sem permissão para actualizar este registo', $e, 403);
        } catch (\Throwable $th) {
            return $this->errorResponse('Erro ao actualizar Distrito', $th);
        }
    }

    // ────────────────────────────────────────────────────────────
    // DELETE
    // ────────────────────────────────────────────────────────────

    /**
     * Eliminar Distrito
     *
     * Soft delete de Distrito pelo ID.
     *
     * @authenticated
     * @urlParam id integer required ID Distrito. Example: 1
     * @response 200 {"success":true,"message":"Distrito eliminado com sucesso"}
     * @response 403 {"success":false,"message":"Sem permissão para eliminar"}
     * @response 404 {"success":false,"message":"Distrito não encontrado"}
     * @response 500 {"success":false,"message":"Erro ao eliminar Distrito","error":"mensagem do erro"}
     */
    public function destroy(string $id): JsonResponse
    {
        try {
            $item = $this->repository->findById((int) $id);

            if (!$item) {
                return response()->json([
                    'success' => false,
                    'message' => 'Distrito não encontrado',
                ], 404);
            }

            $this->authorize('delete', $item);
            $this->deleteAction->execute((int) $id);

            return response()->json([
                'success' => true,
                'message' => 'Distrito eliminado com sucesso',
            ]);

        } catch (\Illuminate\Auth\Access\AuthorizationException $e) {
            return $this->errorResponse('Sem permissão para eliminar este registo', $e, 403);
        } catch (\Throwable $th) {
            return $this->errorResponse('Erro ao eliminar Distrito', $th);
        }
    }

    /**
     * Eliminar permanentemente Distrito
     *
     * Force delete de Distrito pelo ID.
     *
     * @authenticated
     * @urlParam id integer required ID Distrito. Example: 1
     * @response 200 {"success":true,"message":"Distrito eliminado permanentemente"}
     * @response 403 {"success":false,"message":"Sem permissão"}
     * @response 500 {"success":false,"message":"Erro ao eliminar permanentemente Distrito","error":"mensagem do erro"}
     */
    public function purge(string $id): JsonResponse
    {
        try {
            $item = $this->repository->findById((int) $id);

            if (!$item) {
                return response()->json([
                    'success' => false,
                    'message' => 'Distrito não encontrado',
                ], 404);
            }

            $this->authorize('forceDelete', $item);
            $this->repository->purge((int) $id);

            return response()->json([
                'success' => true,
                'message' => 'Distrito eliminado permanentemente',
            ]);

        } catch (\Illuminate\Auth\Access\AuthorizationException $e) {
            return $this->errorResponse('Sem permissão para eliminar permanentemente', $e, 403);
        } catch (\Throwable $th) {
            return $this->errorResponse('Erro ao eliminar permanentemente Distrito', $th);
        }
    }

    /**
     * Restaurar Distrito
     *
     * Restaura Distrito soft-deleted pelo ID.
     *
     * @authenticated
     * @urlParam id integer required ID Distrito. Example: 1
     * @response 200 {"success":true,"message":"Distrito restaurado com sucesso"}
     * @response 403 {"success":false,"message":"Sem permissão para restaurar"}
     * @response 500 {"success":false,"message":"Erro ao restaurar Distrito","error":"mensagem do erro"}
     */
    public function restore(string $id): JsonResponse
    {
        try {
            $item = Distrito::withTrashed()->findOrFail((int) $id);
            $this->authorize('restore', $item);
            $this->repository->restore((int) $id);

            return response()->json([
                'success' => true,
                'message' => 'Distrito restaurado com sucesso',
            ]);

        } catch (\Illuminate\Auth\Access\AuthorizationException $e) {
            return $this->errorResponse('Sem permissão para restaurar', $e, 403);
        } catch (\Throwable $th) {
            return $this->errorResponse('Erro ao restaurar Distrito', $th);
        }
    }

    // ────────────────────────────────────────────────────────────
    // TRASHED
    // ────────────────────────────────────────────────────────────

    /**
     * Listar Distritos eliminados
     *
     * Devolve lista paginada de Distritos soft-deleted.
     *
     * @authenticated
     * @queryParam per_page integer Itens por página (5-100). Example: 15
     * @queryParam page integer Número da página. Example: 1
     * @response 200 {"success":true,"message":"Distritos eliminados recuperados com sucesso","data":{}}
     * @response 403 {"success":false,"message":"Sem permissão"}
     * @response 500 {"success":false,"message":"Erro ao recuperar Distritos eliminados","error":"mensagem do erro"}
     */
    public function trashed(Request $request): JsonResponse
    {
        try {
            $this->authorize('viewAny', Distrito::class);

            $perPage = min(100, max(5, (int) $request->get('per_page', 15)));

            return response()->json([
                'success' => true,
                'message' => 'Distritos eliminados recuperados com sucesso',
                'data'    => new DistritoCollection(
                    $this->repository->trashedPaginated($perPage)
                ),
            ]);

        } catch (\Illuminate\Auth\Access\AuthorizationException $e) {
            return $this->errorResponse('Sem permissão', $e, 403);
        } catch (\Throwable $th) {
            return $this->errorResponse('Erro ao recuperar Distritos eliminados', $th);
        }
    }

    /**
     * Restaurar todos os Distritos eliminados
     *
     * @authenticated
     * @response 200 {"success":true,"message":"Todos os Distritos foram restaurados"}
     * @response 403 {"success":false,"message":"Sem permissão"}
     * @response 500 {"success":false,"message":"Erro ao restaurar todos","error":"mensagem do erro"}
     */
    public function restoreAll(): JsonResponse
    {
        try {
            $this->authorize('viewAny', Distrito::class);
            $this->repository->restoreAll();

            return response()->json([
                'success' => true,
                'message' => 'Todos os Distritos foram restaurados',
            ]);

        } catch (\Illuminate\Auth\Access\AuthorizationException $e) {
            return $this->errorResponse('Sem permissão', $e, 403);
        } catch (\Throwable $th) {
            return $this->errorResponse('Erro ao restaurar todos os Distritos', $th);
        }
    }

    /**
     * Eliminar permanentemente todos os Distritos eliminados
     *
     * @authenticated
     * @response 200 {"success":true,"message":"Todos os Distritos foram eliminados permanentemente"}
     * @response 403 {"success":false,"message":"Sem permissão"}
     * @response 500 {"success":false,"message":"Erro ao eliminar permanentemente todos","error":"mensagem do erro"}
     */
    public function deleteAll(): JsonResponse
    {
        try {
            $this->authorize('viewAny', Distrito::class);
            $this->repository->purgeAll();

            return response()->json([
                'success' => true,
                'message' => 'Todos os Distritos foram eliminados permanentemente',
            ]);

        } catch (\Illuminate\Auth\Access\AuthorizationException $e) {
            return $this->errorResponse('Sem permissão', $e, 403);
        } catch (\Throwable $th) {
            return $this->errorResponse('Erro ao eliminar permanentemente todos os Distritos', $th);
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