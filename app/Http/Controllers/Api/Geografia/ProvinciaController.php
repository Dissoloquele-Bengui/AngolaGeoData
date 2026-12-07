<?php

namespace App\Http\Controllers\Api\Geografia;

use App\Http\Controllers\Controller;
use App\Models\Provincia;
use App\Contracts\Geografia\ProvinciaRepositoryInterface;
use App\Actions\Geografia\Provincia\CreateProvinciaAction;
use App\Actions\Geografia\Provincia\UpdateProvinciaAction;
use App\Actions\Geografia\Provincia\DeleteProvinciaAction;
use App\DTO\Geografia\Provincia\CreateProvinciaDTO;
use App\DTO\Geografia\Provincia\UpdateProvinciaDTO;
use App\Http\Requests\Geografia\Provincia\StoreProvinciaRequest;
use App\Http\Requests\Geografia\Provincia\UpdateProvinciaRequest;
use App\Http\Resources\Geografia\ProvinciaResource;
use App\Http\Resources\Geografia\ProvinciaCollection;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * @group Divisão Administrativa
 *
 * Endpoints para gestão de Províncias.
 */
class ProvinciaController extends Controller
{
    public function __construct(
        private ProvinciaRepositoryInterface  $repository,
        private CreateProvinciaAction $createAction,
        private UpdateProvinciaAction $updateAction,
        private DeleteProvinciaAction $deleteAction,
    ) {}

    // ────────────────────────────────────────────────────────────
    // LISTAGEM
    // ────────────────────────────────────────────────────────────

    /**
     * Listar Províncias
     *
     * Devolve lista paginada de Províncias.
     *
     * @authenticated
     * @queryParam per_page integer Itens por página (5-100). Example: 15
     * @queryParam page integer Número da página. Example: 1
     * @queryParam search string Pesquisa full-text. Example: exemplo
     * @queryParam updated_since string Data ISO para sync incremental. Example: 2026-07-01T00:00:00Z
     * @response 200 {"success":true,"message":"Províncias recuperados com sucesso","data":{"current_page":1,"data":[{}],"total":0,"per_page":15}}
     * @response 403 {"success":false,"message":"Sem permissão para listar Províncias"}
     * @response 500 {"success":false,"message":"Erro ao recuperar Províncias","error":"mensagem do erro"}
     */
    public function index(Request $request): JsonResponse
    {
        try {
            $this->authorize('viewAny', Provincia::class);

            $perPage = min(100, max(5, (int) $request->get('per_page', 15)));
            $filters = $request->only([
                'search',
                'dt_data_fundacao_from',
                'dt_data_fundacao_to',
            ]);

            // Sync incremental — filtra por updated_at > updated_since
            if ($request->filled('updated_since')) {
                $filters['updated_since'] = $request->input('updated_since');
            }

            return response()->json([
                'success' => true,
                'message' => 'Províncias recuperados com sucesso',
                'data'    => new ProvinciaCollection(
                    $this->repository->paginate($perPage, $filters)
                ),
            ]);

        } catch (\Illuminate\Auth\Access\AuthorizationException $e) {
            return $this->errorResponse('Sem permissão para listar Províncias', $e, 403);
        } catch (\Throwable $th) {
            return $this->errorResponse('Erro ao recuperar Províncias', $th);
        }
    }

    // ────────────────────────────────────────────────────────────
    // SHOW
    // ────────────────────────────────────────────────────────────

    /**
     * Ver Província
     *
     * Devolve os dados de Província pelo ID.
     *
     * @authenticated
     * @urlParam id integer required ID Província. Example: 1
     * @response 200 {"success":true,"message":"Província recuperado com sucesso","data":{}}
     * @response 403 {"success":false,"message":"Sem permissão"}
     * @response 404 {"success":false,"message":"Província não encontrado"}
     * @response 500 {"success":false,"message":"Erro ao recuperar Província","error":"mensagem do erro"}
     */
    public function show(string $id): JsonResponse
    {
        try {
            $item = $this->repository->findById((int) $id);

            if (!$item) {
                return response()->json([
                    'success' => false,
                    'message' => 'Província não encontrado',
                ], 404);
            }

            $this->authorize('view', $item);

            return response()->json([
                'success' => true,
                'message' => 'Província recuperado com sucesso',
                'data'    => new ProvinciaResource($item),
            ]);

        } catch (\Illuminate\Auth\Access\AuthorizationException $e) {
            return $this->errorResponse('Sem permissão para ver este registo', $e, 403);
        } catch (\Throwable $th) {
            return $this->errorResponse('Erro ao recuperar Província', $th);
        }
    }

    // ────────────────────────────────────────────────────────────
    // STORE
    // ────────────────────────────────────────────────────────────

    /**
     * Criar Província
     *
     * Cria um novo Província.
     *
     * @authenticated
     * @bodyParam it_codigo integer required Código. Example: 1
     * @bodyParam vc_nome string required Nome. Example: "exemplo"
     * @bodyParam vc_capital string optional Capital. Example: "exemplo"
     * @bodyParam vc_linguas string optional Línguas. Example: "exemplo"
     * @bodyParam vc_etnias string optional Etnias. Example: "exemplo"
     * @bodyParam vc_extensao string optional Extensão territorial. Example: "exemplo"
     * @bodyParam vc_densidade_populacional string optional Densidade populacional. Example: "exemplo"
     * @bodyParam dt_data_fundacao date optional Data de fundação. Example: "2024-01-01"
     * @bodyParam it_numero_municipios integer optional Número de municípios. Example: 1
     * @response 201 {"success":true,"message":"Província criado com sucesso","data":{}}
     * @response 403 {"success":false,"message":"Sem permissão para criar"}
     * @response 422 {"success":false,"message":"Erro de validação","errors":{}}
     * @response 500 {"success":false,"message":"Erro ao criar Província","error":"mensagem do erro"}
     */
    public function store(StoreProvinciaRequest $request): JsonResponse
    {
        try {
            $this->authorize('create', Provincia::class);

            $model = $this->createAction->execute(
                CreateProvinciaDTO::fromValidated($request->validated())
            );

            return response()->json([
                'success' => true,
                'message' => 'Província criado com sucesso',
                'data'    => new ProvinciaResource($model),
            ], 201);

        } catch (\Illuminate\Auth\Access\AuthorizationException $e) {
            return $this->errorResponse('Sem permissão para criar Província', $e, 403);
        } catch (\Throwable $th) {
            return $this->errorResponse('Erro ao criar Província', $th);
        }
    }

    // ────────────────────────────────────────────────────────────
    // UPDATE
    // ────────────────────────────────────────────────────────────

    /**
     * Actualizar Província
     *
     * Actualiza um Província existente.
     *
     * @authenticated
     * @urlParam id integer required ID Província. Example: 1
     * @bodyParam it_codigo integer optional Código. Example: 1
     * @bodyParam vc_nome string optional Nome. Example: "exemplo"
     * @bodyParam vc_capital string optional Capital. Example: "exemplo"
     * @bodyParam vc_linguas string optional Línguas. Example: "exemplo"
     * @bodyParam vc_etnias string optional Etnias. Example: "exemplo"
     * @bodyParam vc_extensao string optional Extensão territorial. Example: "exemplo"
     * @bodyParam vc_densidade_populacional string optional Densidade populacional. Example: "exemplo"
     * @bodyParam dt_data_fundacao date optional Data de fundação. Example: "2024-01-01"
     * @bodyParam it_numero_municipios integer optional Número de municípios. Example: 1
     * @response 200 {"success":true,"message":"Província actualizado com sucesso","data":{}}
     * @response 403 {"success":false,"message":"Sem permissão para actualizar"}
     * @response 404 {"success":false,"message":"Província não encontrado"}
     * @response 422 {"success":false,"message":"Erro de validação","errors":{}}
     * @response 500 {"success":false,"message":"Erro ao actualizar Província","error":"mensagem do erro"}
     */
    public function update(UpdateProvinciaRequest $request, string $id): JsonResponse
    {
        try {
            $item = $this->repository->findById((int) $id);

            if (!$item) {
                return response()->json([
                    'success' => false,
                    'message' => 'Província não encontrado',
                ], 404);
            }

            $this->authorize('update', $item);

            $model = $this->updateAction->execute(
                UpdateProvinciaDTO::fromValidated((int) $id, $request->validated())
            );

            return response()->json([
                'success' => true,
                'message' => 'Província actualizado com sucesso',
                'data'    => new ProvinciaResource($model),
            ]);

        } catch (\Illuminate\Auth\Access\AuthorizationException $e) {
            return $this->errorResponse('Sem permissão para actualizar este registo', $e, 403);
        } catch (\Throwable $th) {
            return $this->errorResponse('Erro ao actualizar Província', $th);
        }
    }

    // ────────────────────────────────────────────────────────────
    // DELETE
    // ────────────────────────────────────────────────────────────

    /**
     * Eliminar Província
     *
     * Soft delete de Província pelo ID.
     *
     * @authenticated
     * @urlParam id integer required ID Província. Example: 1
     * @response 200 {"success":true,"message":"Província eliminado com sucesso"}
     * @response 403 {"success":false,"message":"Sem permissão para eliminar"}
     * @response 404 {"success":false,"message":"Província não encontrado"}
     * @response 500 {"success":false,"message":"Erro ao eliminar Província","error":"mensagem do erro"}
     */
    public function destroy(string $id): JsonResponse
    {
        try {
            $item = $this->repository->findById((int) $id);

            if (!$item) {
                return response()->json([
                    'success' => false,
                    'message' => 'Província não encontrado',
                ], 404);
            }

            $this->authorize('delete', $item);
            $this->deleteAction->execute((int) $id);

            return response()->json([
                'success' => true,
                'message' => 'Província eliminado com sucesso',
            ]);

        } catch (\Illuminate\Auth\Access\AuthorizationException $e) {
            return $this->errorResponse('Sem permissão para eliminar este registo', $e, 403);
        } catch (\Throwable $th) {
            return $this->errorResponse('Erro ao eliminar Província', $th);
        }
    }

    /**
     * Eliminar permanentemente Província
     *
     * Force delete de Província pelo ID.
     *
     * @authenticated
     * @urlParam id integer required ID Província. Example: 1
     * @response 200 {"success":true,"message":"Província eliminado permanentemente"}
     * @response 403 {"success":false,"message":"Sem permissão"}
     * @response 500 {"success":false,"message":"Erro ao eliminar permanentemente Província","error":"mensagem do erro"}
     */
    public function purge(string $id): JsonResponse
    {
        try {
            $item = $this->repository->findById((int) $id);

            if (!$item) {
                return response()->json([
                    'success' => false,
                    'message' => 'Província não encontrado',
                ], 404);
            }

            $this->authorize('forceDelete', $item);
            $this->repository->purge((int) $id);

            return response()->json([
                'success' => true,
                'message' => 'Província eliminado permanentemente',
            ]);

        } catch (\Illuminate\Auth\Access\AuthorizationException $e) {
            return $this->errorResponse('Sem permissão para eliminar permanentemente', $e, 403);
        } catch (\Throwable $th) {
            return $this->errorResponse('Erro ao eliminar permanentemente Província', $th);
        }
    }

    /**
     * Restaurar Província
     *
     * Restaura Província soft-deleted pelo ID.
     *
     * @authenticated
     * @urlParam id integer required ID Província. Example: 1
     * @response 200 {"success":true,"message":"Província restaurado com sucesso"}
     * @response 403 {"success":false,"message":"Sem permissão para restaurar"}
     * @response 500 {"success":false,"message":"Erro ao restaurar Província","error":"mensagem do erro"}
     */
    public function restore(string $id): JsonResponse
    {
        try {
            $item = Provincia::withTrashed()->findOrFail((int) $id);
            $this->authorize('restore', $item);
            $this->repository->restore((int) $id);

            return response()->json([
                'success' => true,
                'message' => 'Província restaurado com sucesso',
            ]);

        } catch (\Illuminate\Auth\Access\AuthorizationException $e) {
            return $this->errorResponse('Sem permissão para restaurar', $e, 403);
        } catch (\Throwable $th) {
            return $this->errorResponse('Erro ao restaurar Província', $th);
        }
    }

    // ────────────────────────────────────────────────────────────
    // TRASHED
    // ────────────────────────────────────────────────────────────

    /**
     * Listar Províncias eliminados
     *
     * Devolve lista paginada de Províncias soft-deleted.
     *
     * @authenticated
     * @queryParam per_page integer Itens por página (5-100). Example: 15
     * @queryParam page integer Número da página. Example: 1
     * @response 200 {"success":true,"message":"Províncias eliminados recuperados com sucesso","data":{}}
     * @response 403 {"success":false,"message":"Sem permissão"}
     * @response 500 {"success":false,"message":"Erro ao recuperar Províncias eliminados","error":"mensagem do erro"}
     */
    public function trashed(Request $request): JsonResponse
    {
        try {
            $this->authorize('viewAny', Provincia::class);

            $perPage = min(100, max(5, (int) $request->get('per_page', 15)));

            return response()->json([
                'success' => true,
                'message' => 'Províncias eliminados recuperados com sucesso',
                'data'    => new ProvinciaCollection(
                    $this->repository->trashedPaginated($perPage)
                ),
            ]);

        } catch (\Illuminate\Auth\Access\AuthorizationException $e) {
            return $this->errorResponse('Sem permissão', $e, 403);
        } catch (\Throwable $th) {
            return $this->errorResponse('Erro ao recuperar Províncias eliminados', $th);
        }
    }

    /**
     * Restaurar todos os Províncias eliminados
     *
     * @authenticated
     * @response 200 {"success":true,"message":"Todos os Províncias foram restaurados"}
     * @response 403 {"success":false,"message":"Sem permissão"}
     * @response 500 {"success":false,"message":"Erro ao restaurar todos","error":"mensagem do erro"}
     */
    public function restoreAll(): JsonResponse
    {
        try {
            $this->authorize('viewAny', Provincia::class);
            $this->repository->restoreAll();

            return response()->json([
                'success' => true,
                'message' => 'Todos os Províncias foram restaurados',
            ]);

        } catch (\Illuminate\Auth\Access\AuthorizationException $e) {
            return $this->errorResponse('Sem permissão', $e, 403);
        } catch (\Throwable $th) {
            return $this->errorResponse('Erro ao restaurar todos os Províncias', $th);
        }
    }

    /**
     * Eliminar permanentemente todos os Províncias eliminados
     *
     * @authenticated
     * @response 200 {"success":true,"message":"Todos os Províncias foram eliminados permanentemente"}
     * @response 403 {"success":false,"message":"Sem permissão"}
     * @response 500 {"success":false,"message":"Erro ao eliminar permanentemente todos","error":"mensagem do erro"}
     */
    public function deleteAll(): JsonResponse
    {
        try {
            $this->authorize('viewAny', Provincia::class);
            $this->repository->purgeAll();

            return response()->json([
                'success' => true,
                'message' => 'Todos os Províncias foram eliminados permanentemente',
            ]);

        } catch (\Illuminate\Auth\Access\AuthorizationException $e) {
            return $this->errorResponse('Sem permissão', $e, 403);
        } catch (\Throwable $th) {
            return $this->errorResponse('Erro ao eliminar permanentemente todos os Províncias', $th);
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