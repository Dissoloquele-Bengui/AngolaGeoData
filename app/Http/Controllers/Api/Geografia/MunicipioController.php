<?php

namespace App\Http\Controllers\Api\Geografia;

use App\Http\Controllers\Controller;
use App\Models\Municipio;
use App\Contracts\Geografia\MunicipioRepositoryInterface;
use App\Actions\Geografia\Municipio\CreateMunicipioAction;
use App\Actions\Geografia\Municipio\UpdateMunicipioAction;
use App\Actions\Geografia\Municipio\DeleteMunicipioAction;
use App\DTO\Geografia\Municipio\CreateMunicipioDTO;
use App\DTO\Geografia\Municipio\UpdateMunicipioDTO;
use App\Http\Requests\Geografia\Municipio\StoreMunicipioRequest;
use App\Http\Requests\Geografia\Municipio\UpdateMunicipioRequest;
use App\Http\Resources\Geografia\MunicipioResource;
use App\Http\Resources\Geografia\MunicipioCollection;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * @group Divisão Administrativa
 *
 * Endpoints para gestão de Municípios.
 */
class MunicipioController extends Controller
{
    public function __construct(
        private MunicipioRepositoryInterface  $repository,
        private CreateMunicipioAction $createAction,
        private UpdateMunicipioAction $updateAction,
        private DeleteMunicipioAction $deleteAction,
    ) {}

    // ────────────────────────────────────────────────────────────
    // LISTAGEM
    // ────────────────────────────────────────────────────────────

    /**
     * Listar Municípios
     *
     * Devolve lista paginada de Municípios.
     *
     * @authenticated
     * @queryParam per_page integer Itens por página (5-100). Example: 15
     * @queryParam page integer Número da página. Example: 1
     * @queryParam search string Pesquisa full-text. Example: exemplo
     * @queryParam updated_since string Data ISO para sync incremental. Example: 2026-07-01T00:00:00Z
     * @queryParam it_id_provincia integer Filtrar por Província. Example: 1
     * @response 200 {"success":true,"message":"Municípios recuperados com sucesso","data":{"current_page":1,"data":[{}],"total":0,"per_page":15}}
     * @response 403 {"success":false,"message":"Sem permissão para listar Municípios"}
     * @response 500 {"success":false,"message":"Erro ao recuperar Municípios","error":"mensagem do erro"}
     */
    public function index(Request $request): JsonResponse
    {
        try {
            $this->authorize('viewAny', Municipio::class);

            $perPage = min(100, max(5, (int) $request->get('per_page', 15)));
            $filters = $request->only([
                'search',
                'it_id_provincia',
                'dt_data_fundacao_from',
                'dt_data_fundacao_to',
            ]);

            // Sync incremental — filtra por updated_at > updated_since
            if ($request->filled('updated_since')) {
                $filters['updated_since'] = $request->input('updated_since');
            }

            return response()->json([
                'success' => true,
                'message' => 'Municípios recuperados com sucesso',
                'data'    => new MunicipioCollection(
                    $this->repository->paginate($perPage, $filters)
                ),
            ]);

        } catch (\Illuminate\Auth\Access\AuthorizationException $e) {
            return $this->errorResponse('Sem permissão para listar Municípios', $e, 403);
        } catch (\Throwable $th) {
            return $this->errorResponse('Erro ao recuperar Municípios', $th);
        }
    }

    // ────────────────────────────────────────────────────────────
    // SHOW
    // ────────────────────────────────────────────────────────────

    /**
     * Ver Município
     *
     * Devolve os dados de Município pelo ID.
     *
     * @authenticated
     * @urlParam id integer required ID Município. Example: 1
     * @response 200 {"success":true,"message":"Município recuperado com sucesso","data":{}}
     * @response 403 {"success":false,"message":"Sem permissão"}
     * @response 404 {"success":false,"message":"Município não encontrado"}
     * @response 500 {"success":false,"message":"Erro ao recuperar Município","error":"mensagem do erro"}
     */
    public function show(string $id): JsonResponse
    {
        try {
            $item = $this->repository->findById((int) $id);

            if (!$item) {
                return response()->json([
                    'success' => false,
                    'message' => 'Município não encontrado',
                ], 404);
            }

            $this->authorize('view', $item);

            return response()->json([
                'success' => true,
                'message' => 'Município recuperado com sucesso',
                'data'    => new MunicipioResource($item),
            ]);

        } catch (\Illuminate\Auth\Access\AuthorizationException $e) {
            return $this->errorResponse('Sem permissão para ver este registo', $e, 403);
        } catch (\Throwable $th) {
            return $this->errorResponse('Erro ao recuperar Município', $th);
        }
    }

    // ────────────────────────────────────────────────────────────
    // STORE
    // ────────────────────────────────────────────────────────────

    /**
     * Criar Município
     *
     * Cria um novo Município.
     *
     * @authenticated
     * @bodyParam it_id_provincia foreignId required Província. Example: 1
     * @bodyParam vc_nome string required Nome. Example: "exemplo"
     * @bodyParam vc_administrador string optional Administrador. Example: "exemplo"
     * @bodyParam dt_data_fundacao date optional Data de fundação. Example: "2024-01-01"
     * @bodyParam it_numero_comunas integer optional Número de comunas. Example: 1
     * @bodyParam it_numero_distritos integer optional Número de distritos. Example: 1
     * @response 201 {"success":true,"message":"Município criado com sucesso","data":{}}
     * @response 403 {"success":false,"message":"Sem permissão para criar"}
     * @response 422 {"success":false,"message":"Erro de validação","errors":{}}
     * @response 500 {"success":false,"message":"Erro ao criar Município","error":"mensagem do erro"}
     */
    public function store(StoreMunicipioRequest $request): JsonResponse
    {
        try {
            $this->authorize('create', Municipio::class);

            $model = $this->createAction->execute(
                CreateMunicipioDTO::fromValidated($request->validated())
            );

            return response()->json([
                'success' => true,
                'message' => 'Município criado com sucesso',
                'data'    => new MunicipioResource($model),
            ], 201);

        } catch (\Illuminate\Auth\Access\AuthorizationException $e) {
            return $this->errorResponse('Sem permissão para criar Município', $e, 403);
        } catch (\Throwable $th) {
            return $this->errorResponse('Erro ao criar Município', $th);
        }
    }

    // ────────────────────────────────────────────────────────────
    // UPDATE
    // ────────────────────────────────────────────────────────────

    /**
     * Actualizar Município
     *
     * Actualiza um Município existente.
     *
     * @authenticated
     * @urlParam id integer required ID Município. Example: 1
     * @bodyParam it_id_provincia foreignId optional Província. Example: 1
     * @bodyParam vc_nome string optional Nome. Example: "exemplo"
     * @bodyParam vc_administrador string optional Administrador. Example: "exemplo"
     * @bodyParam dt_data_fundacao date optional Data de fundação. Example: "2024-01-01"
     * @bodyParam it_numero_comunas integer optional Número de comunas. Example: 1
     * @bodyParam it_numero_distritos integer optional Número de distritos. Example: 1
     * @response 200 {"success":true,"message":"Município actualizado com sucesso","data":{}}
     * @response 403 {"success":false,"message":"Sem permissão para actualizar"}
     * @response 404 {"success":false,"message":"Município não encontrado"}
     * @response 422 {"success":false,"message":"Erro de validação","errors":{}}
     * @response 500 {"success":false,"message":"Erro ao actualizar Município","error":"mensagem do erro"}
     */
    public function update(UpdateMunicipioRequest $request, string $id): JsonResponse
    {
        try {
            $item = $this->repository->findById((int) $id);

            if (!$item) {
                return response()->json([
                    'success' => false,
                    'message' => 'Município não encontrado',
                ], 404);
            }

            $this->authorize('update', $item);

            $model = $this->updateAction->execute(
                UpdateMunicipioDTO::fromValidated((int) $id, $request->validated())
            );

            return response()->json([
                'success' => true,
                'message' => 'Município actualizado com sucesso',
                'data'    => new MunicipioResource($model),
            ]);

        } catch (\Illuminate\Auth\Access\AuthorizationException $e) {
            return $this->errorResponse('Sem permissão para actualizar este registo', $e, 403);
        } catch (\Throwable $th) {
            return $this->errorResponse('Erro ao actualizar Município', $th);
        }
    }

    // ────────────────────────────────────────────────────────────
    // DELETE
    // ────────────────────────────────────────────────────────────

    /**
     * Eliminar Município
     *
     * Soft delete de Município pelo ID.
     *
     * @authenticated
     * @urlParam id integer required ID Município. Example: 1
     * @response 200 {"success":true,"message":"Município eliminado com sucesso"}
     * @response 403 {"success":false,"message":"Sem permissão para eliminar"}
     * @response 404 {"success":false,"message":"Município não encontrado"}
     * @response 500 {"success":false,"message":"Erro ao eliminar Município","error":"mensagem do erro"}
     */
    public function destroy(string $id): JsonResponse
    {
        try {
            $item = $this->repository->findById((int) $id);

            if (!$item) {
                return response()->json([
                    'success' => false,
                    'message' => 'Município não encontrado',
                ], 404);
            }

            $this->authorize('delete', $item);
            $this->deleteAction->execute((int) $id);

            return response()->json([
                'success' => true,
                'message' => 'Município eliminado com sucesso',
            ]);

        } catch (\Illuminate\Auth\Access\AuthorizationException $e) {
            return $this->errorResponse('Sem permissão para eliminar este registo', $e, 403);
        } catch (\Throwable $th) {
            return $this->errorResponse('Erro ao eliminar Município', $th);
        }
    }

    /**
     * Eliminar permanentemente Município
     *
     * Force delete de Município pelo ID.
     *
     * @authenticated
     * @urlParam id integer required ID Município. Example: 1
     * @response 200 {"success":true,"message":"Município eliminado permanentemente"}
     * @response 403 {"success":false,"message":"Sem permissão"}
     * @response 500 {"success":false,"message":"Erro ao eliminar permanentemente Município","error":"mensagem do erro"}
     */
    public function purge(string $id): JsonResponse
    {
        try {
            $item = $this->repository->findById((int) $id);

            if (!$item) {
                return response()->json([
                    'success' => false,
                    'message' => 'Município não encontrado',
                ], 404);
            }

            $this->authorize('forceDelete', $item);
            $this->repository->purge((int) $id);

            return response()->json([
                'success' => true,
                'message' => 'Município eliminado permanentemente',
            ]);

        } catch (\Illuminate\Auth\Access\AuthorizationException $e) {
            return $this->errorResponse('Sem permissão para eliminar permanentemente', $e, 403);
        } catch (\Throwable $th) {
            return $this->errorResponse('Erro ao eliminar permanentemente Município', $th);
        }
    }

    /**
     * Restaurar Município
     *
     * Restaura Município soft-deleted pelo ID.
     *
     * @authenticated
     * @urlParam id integer required ID Município. Example: 1
     * @response 200 {"success":true,"message":"Município restaurado com sucesso"}
     * @response 403 {"success":false,"message":"Sem permissão para restaurar"}
     * @response 500 {"success":false,"message":"Erro ao restaurar Município","error":"mensagem do erro"}
     */
    public function restore(string $id): JsonResponse
    {
        try {
            $item = Municipio::withTrashed()->findOrFail((int) $id);
            $this->authorize('restore', $item);
            $this->repository->restore((int) $id);

            return response()->json([
                'success' => true,
                'message' => 'Município restaurado com sucesso',
            ]);

        } catch (\Illuminate\Auth\Access\AuthorizationException $e) {
            return $this->errorResponse('Sem permissão para restaurar', $e, 403);
        } catch (\Throwable $th) {
            return $this->errorResponse('Erro ao restaurar Município', $th);
        }
    }

    // ────────────────────────────────────────────────────────────
    // TRASHED
    // ────────────────────────────────────────────────────────────

    /**
     * Listar Municípios eliminados
     *
     * Devolve lista paginada de Municípios soft-deleted.
     *
     * @authenticated
     * @queryParam per_page integer Itens por página (5-100). Example: 15
     * @queryParam page integer Número da página. Example: 1
     * @response 200 {"success":true,"message":"Municípios eliminados recuperados com sucesso","data":{}}
     * @response 403 {"success":false,"message":"Sem permissão"}
     * @response 500 {"success":false,"message":"Erro ao recuperar Municípios eliminados","error":"mensagem do erro"}
     */
    public function trashed(Request $request): JsonResponse
    {
        try {
            $this->authorize('viewAny', Municipio::class);

            $perPage = min(100, max(5, (int) $request->get('per_page', 15)));

            return response()->json([
                'success' => true,
                'message' => 'Municípios eliminados recuperados com sucesso',
                'data'    => new MunicipioCollection(
                    $this->repository->trashedPaginated($perPage)
                ),
            ]);

        } catch (\Illuminate\Auth\Access\AuthorizationException $e) {
            return $this->errorResponse('Sem permissão', $e, 403);
        } catch (\Throwable $th) {
            return $this->errorResponse('Erro ao recuperar Municípios eliminados', $th);
        }
    }

    /**
     * Restaurar todos os Municípios eliminados
     *
     * @authenticated
     * @response 200 {"success":true,"message":"Todos os Municípios foram restaurados"}
     * @response 403 {"success":false,"message":"Sem permissão"}
     * @response 500 {"success":false,"message":"Erro ao restaurar todos","error":"mensagem do erro"}
     */
    public function restoreAll(): JsonResponse
    {
        try {
            $this->authorize('viewAny', Municipio::class);
            $this->repository->restoreAll();

            return response()->json([
                'success' => true,
                'message' => 'Todos os Municípios foram restaurados',
            ]);

        } catch (\Illuminate\Auth\Access\AuthorizationException $e) {
            return $this->errorResponse('Sem permissão', $e, 403);
        } catch (\Throwable $th) {
            return $this->errorResponse('Erro ao restaurar todos os Municípios', $th);
        }
    }

    /**
     * Eliminar permanentemente todos os Municípios eliminados
     *
     * @authenticated
     * @response 200 {"success":true,"message":"Todos os Municípios foram eliminados permanentemente"}
     * @response 403 {"success":false,"message":"Sem permissão"}
     * @response 500 {"success":false,"message":"Erro ao eliminar permanentemente todos","error":"mensagem do erro"}
     */
    public function deleteAll(): JsonResponse
    {
        try {
            $this->authorize('viewAny', Municipio::class);
            $this->repository->purgeAll();

            return response()->json([
                'success' => true,
                'message' => 'Todos os Municípios foram eliminados permanentemente',
            ]);

        } catch (\Illuminate\Auth\Access\AuthorizationException $e) {
            return $this->errorResponse('Sem permissão', $e, 403);
        } catch (\Throwable $th) {
            return $this->errorResponse('Erro ao eliminar permanentemente todos os Municípios', $th);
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