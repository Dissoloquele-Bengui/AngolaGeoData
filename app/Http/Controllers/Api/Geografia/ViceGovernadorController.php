<?php

namespace App\Http\Controllers\Api\Geografia;

use App\Http\Controllers\Controller;
use App\Models\ViceGovernador;
use App\Contracts\Geografia\ViceGovernadorRepositoryInterface;
use App\Actions\Geografia\ViceGovernador\CreateViceGovernadorAction;
use App\Actions\Geografia\ViceGovernador\UpdateViceGovernadorAction;
use App\Actions\Geografia\ViceGovernador\DeleteViceGovernadorAction;
use App\DTO\Geografia\ViceGovernador\CreateViceGovernadorDTO;
use App\DTO\Geografia\ViceGovernador\UpdateViceGovernadorDTO;
use App\Http\Requests\Geografia\ViceGovernador\StoreViceGovernadorRequest;
use App\Http\Requests\Geografia\ViceGovernador\UpdateViceGovernadorRequest;
use App\Http\Resources\Geografia\ViceGovernadorResource;
use App\Http\Resources\Geografia\ViceGovernadorCollection;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * @group Divisão Administrativa
 *
 * Endpoints para gestão de Vice-Governadores.
 */
class ViceGovernadorController extends Controller
{
    public function __construct(
        private ViceGovernadorRepositoryInterface  $repository,
        private CreateViceGovernadorAction $createAction,
        private UpdateViceGovernadorAction $updateAction,
        private DeleteViceGovernadorAction $deleteAction,
    ) {}

    // ────────────────────────────────────────────────────────────
    // LISTAGEM
    // ────────────────────────────────────────────────────────────

    /**
     * Listar Vice-Governadores
     *
     * Devolve lista paginada de Vice-Governadores.
     *
     * @authenticated
     * @queryParam per_page integer Itens por página (5-100). Example: 15
     * @queryParam page integer Número da página. Example: 1
     * @queryParam search string Pesquisa full-text. Example: exemplo
     * @queryParam updated_since string Data ISO para sync incremental. Example: 2026-07-01T00:00:00Z
     * @queryParam it_id_provincia integer Filtrar por Província. Example: 1
     * @response 200 {"success":true,"message":"Vice-Governadores recuperados com sucesso","data":{"current_page":1,"data":[{}],"total":0,"per_page":15}}
     * @response 403 {"success":false,"message":"Sem permissão para listar Vice-Governadores"}
     * @response 500 {"success":false,"message":"Erro ao recuperar Vice-Governadores","error":"mensagem do erro"}
     */
    public function index(Request $request): JsonResponse
    {
        try {
            $this->authorize('viewAny', ViceGovernador::class);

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
                'message' => 'Vice-Governadores recuperados com sucesso',
                'data'    => new ViceGovernadorCollection(
                    $this->repository->paginate($perPage, $filters)
                ),
            ]);

        } catch (\Illuminate\Auth\Access\AuthorizationException $e) {
            return $this->errorResponse('Sem permissão para listar Vice-Governadores', $e, 403);
        } catch (\Throwable $th) {
            return $this->errorResponse('Erro ao recuperar Vice-Governadores', $th);
        }
    }

    // ────────────────────────────────────────────────────────────
    // SHOW
    // ────────────────────────────────────────────────────────────

    /**
     * Ver Vice-Governador
     *
     * Devolve os dados de Vice-Governador pelo ID.
     *
     * @authenticated
     * @urlParam id integer required ID Vice-Governador. Example: 1
     * @response 200 {"success":true,"message":"Vice-Governador recuperado com sucesso","data":{}}
     * @response 403 {"success":false,"message":"Sem permissão"}
     * @response 404 {"success":false,"message":"Vice-Governador não encontrado"}
     * @response 500 {"success":false,"message":"Erro ao recuperar Vice-Governador","error":"mensagem do erro"}
     */
    public function show(string $id): JsonResponse
    {
        try {
            $item = $this->repository->findById((int) $id);

            if (!$item) {
                return response()->json([
                    'success' => false,
                    'message' => 'Vice-Governador não encontrado',
                ], 404);
            }

            $this->authorize('view', $item);

            return response()->json([
                'success' => true,
                'message' => 'Vice-Governador recuperado com sucesso',
                'data'    => new ViceGovernadorResource($item),
            ]);

        } catch (\Illuminate\Auth\Access\AuthorizationException $e) {
            return $this->errorResponse('Sem permissão para ver este registo', $e, 403);
        } catch (\Throwable $th) {
            return $this->errorResponse('Erro ao recuperar Vice-Governador', $th);
        }
    }

    // ────────────────────────────────────────────────────────────
    // STORE
    // ────────────────────────────────────────────────────────────

    /**
     * Criar Vice-Governador
     *
     * Cria um novo Vice-Governador.
     *
     * @authenticated
     * @bodyParam it_id_provincia foreignId required Província. Example: 1
     * @bodyParam vc_nome string required Nome. Example: "exemplo"
     * @bodyParam vc_setor string optional Sector. Example: "exemplo"
     * @bodyParam dt_data_nomeacao date optional Data de nomeação. Example: "2024-01-01"
     * @bodyParam vc_imagem string optional Imagem (URL). Example: "exemplo"
     * @response 201 {"success":true,"message":"Vice-Governador criado com sucesso","data":{}}
     * @response 403 {"success":false,"message":"Sem permissão para criar"}
     * @response 422 {"success":false,"message":"Erro de validação","errors":{}}
     * @response 500 {"success":false,"message":"Erro ao criar Vice-Governador","error":"mensagem do erro"}
     */
    public function store(StoreViceGovernadorRequest $request): JsonResponse
    {
        try {
            $this->authorize('create', ViceGovernador::class);

            $model = $this->createAction->execute(
                CreateViceGovernadorDTO::fromValidated($request->validated())
            );

            return response()->json([
                'success' => true,
                'message' => 'Vice-Governador criado com sucesso',
                'data'    => new ViceGovernadorResource($model),
            ], 201);

        } catch (\Illuminate\Auth\Access\AuthorizationException $e) {
            return $this->errorResponse('Sem permissão para criar Vice-Governador', $e, 403);
        } catch (\Throwable $th) {
            return $this->errorResponse('Erro ao criar Vice-Governador', $th);
        }
    }

    // ────────────────────────────────────────────────────────────
    // UPDATE
    // ────────────────────────────────────────────────────────────

    /**
     * Actualizar Vice-Governador
     *
     * Actualiza um Vice-Governador existente.
     *
     * @authenticated
     * @urlParam id integer required ID Vice-Governador. Example: 1
     * @bodyParam it_id_provincia foreignId optional Província. Example: 1
     * @bodyParam vc_nome string optional Nome. Example: "exemplo"
     * @bodyParam vc_setor string optional Sector. Example: "exemplo"
     * @bodyParam dt_data_nomeacao date optional Data de nomeação. Example: "2024-01-01"
     * @bodyParam vc_imagem string optional Imagem (URL). Example: "exemplo"
     * @response 200 {"success":true,"message":"Vice-Governador actualizado com sucesso","data":{}}
     * @response 403 {"success":false,"message":"Sem permissão para actualizar"}
     * @response 404 {"success":false,"message":"Vice-Governador não encontrado"}
     * @response 422 {"success":false,"message":"Erro de validação","errors":{}}
     * @response 500 {"success":false,"message":"Erro ao actualizar Vice-Governador","error":"mensagem do erro"}
     */
    public function update(UpdateViceGovernadorRequest $request, string $id): JsonResponse
    {
        try {
            $item = $this->repository->findById((int) $id);

            if (!$item) {
                return response()->json([
                    'success' => false,
                    'message' => 'Vice-Governador não encontrado',
                ], 404);
            }

            $this->authorize('update', $item);

            $model = $this->updateAction->execute(
                UpdateViceGovernadorDTO::fromValidated((int) $id, $request->validated())
            );

            return response()->json([
                'success' => true,
                'message' => 'Vice-Governador actualizado com sucesso',
                'data'    => new ViceGovernadorResource($model),
            ]);

        } catch (\Illuminate\Auth\Access\AuthorizationException $e) {
            return $this->errorResponse('Sem permissão para actualizar este registo', $e, 403);
        } catch (\Throwable $th) {
            return $this->errorResponse('Erro ao actualizar Vice-Governador', $th);
        }
    }

    // ────────────────────────────────────────────────────────────
    // DELETE
    // ────────────────────────────────────────────────────────────

    /**
     * Eliminar Vice-Governador
     *
     * Soft delete de Vice-Governador pelo ID.
     *
     * @authenticated
     * @urlParam id integer required ID Vice-Governador. Example: 1
     * @response 200 {"success":true,"message":"Vice-Governador eliminado com sucesso"}
     * @response 403 {"success":false,"message":"Sem permissão para eliminar"}
     * @response 404 {"success":false,"message":"Vice-Governador não encontrado"}
     * @response 500 {"success":false,"message":"Erro ao eliminar Vice-Governador","error":"mensagem do erro"}
     */
    public function destroy(string $id): JsonResponse
    {
        try {
            $item = $this->repository->findById((int) $id);

            if (!$item) {
                return response()->json([
                    'success' => false,
                    'message' => 'Vice-Governador não encontrado',
                ], 404);
            }

            $this->authorize('delete', $item);
            $this->deleteAction->execute((int) $id);

            return response()->json([
                'success' => true,
                'message' => 'Vice-Governador eliminado com sucesso',
            ]);

        } catch (\Illuminate\Auth\Access\AuthorizationException $e) {
            return $this->errorResponse('Sem permissão para eliminar este registo', $e, 403);
        } catch (\Throwable $th) {
            return $this->errorResponse('Erro ao eliminar Vice-Governador', $th);
        }
    }

    /**
     * Eliminar permanentemente Vice-Governador
     *
     * Force delete de Vice-Governador pelo ID.
     *
     * @authenticated
     * @urlParam id integer required ID Vice-Governador. Example: 1
     * @response 200 {"success":true,"message":"Vice-Governador eliminado permanentemente"}
     * @response 403 {"success":false,"message":"Sem permissão"}
     * @response 500 {"success":false,"message":"Erro ao eliminar permanentemente Vice-Governador","error":"mensagem do erro"}
     */
    public function purge(string $id): JsonResponse
    {
        try {
            $item = $this->repository->findById((int) $id);

            if (!$item) {
                return response()->json([
                    'success' => false,
                    'message' => 'Vice-Governador não encontrado',
                ], 404);
            }

            $this->authorize('forceDelete', $item);
            $this->repository->purge((int) $id);

            return response()->json([
                'success' => true,
                'message' => 'Vice-Governador eliminado permanentemente',
            ]);

        } catch (\Illuminate\Auth\Access\AuthorizationException $e) {
            return $this->errorResponse('Sem permissão para eliminar permanentemente', $e, 403);
        } catch (\Throwable $th) {
            return $this->errorResponse('Erro ao eliminar permanentemente Vice-Governador', $th);
        }
    }

    /**
     * Restaurar Vice-Governador
     *
     * Restaura Vice-Governador soft-deleted pelo ID.
     *
     * @authenticated
     * @urlParam id integer required ID Vice-Governador. Example: 1
     * @response 200 {"success":true,"message":"Vice-Governador restaurado com sucesso"}
     * @response 403 {"success":false,"message":"Sem permissão para restaurar"}
     * @response 500 {"success":false,"message":"Erro ao restaurar Vice-Governador","error":"mensagem do erro"}
     */
    public function restore(string $id): JsonResponse
    {
        try {
            $item = ViceGovernador::withTrashed()->findOrFail((int) $id);
            $this->authorize('restore', $item);
            $this->repository->restore((int) $id);

            return response()->json([
                'success' => true,
                'message' => 'Vice-Governador restaurado com sucesso',
            ]);

        } catch (\Illuminate\Auth\Access\AuthorizationException $e) {
            return $this->errorResponse('Sem permissão para restaurar', $e, 403);
        } catch (\Throwable $th) {
            return $this->errorResponse('Erro ao restaurar Vice-Governador', $th);
        }
    }

    // ────────────────────────────────────────────────────────────
    // TRASHED
    // ────────────────────────────────────────────────────────────

    /**
     * Listar Vice-Governadores eliminados
     *
     * Devolve lista paginada de Vice-Governadores soft-deleted.
     *
     * @authenticated
     * @queryParam per_page integer Itens por página (5-100). Example: 15
     * @queryParam page integer Número da página. Example: 1
     * @response 200 {"success":true,"message":"Vice-Governadores eliminados recuperados com sucesso","data":{}}
     * @response 403 {"success":false,"message":"Sem permissão"}
     * @response 500 {"success":false,"message":"Erro ao recuperar Vice-Governadores eliminados","error":"mensagem do erro"}
     */
    public function trashed(Request $request): JsonResponse
    {
        try {
            $this->authorize('viewAny', ViceGovernador::class);

            $perPage = min(100, max(5, (int) $request->get('per_page', 15)));

            return response()->json([
                'success' => true,
                'message' => 'Vice-Governadores eliminados recuperados com sucesso',
                'data'    => new ViceGovernadorCollection(
                    $this->repository->trashedPaginated($perPage)
                ),
            ]);

        } catch (\Illuminate\Auth\Access\AuthorizationException $e) {
            return $this->errorResponse('Sem permissão', $e, 403);
        } catch (\Throwable $th) {
            return $this->errorResponse('Erro ao recuperar Vice-Governadores eliminados', $th);
        }
    }

    /**
     * Restaurar todos os Vice-Governadores eliminados
     *
     * @authenticated
     * @response 200 {"success":true,"message":"Todos os Vice-Governadores foram restaurados"}
     * @response 403 {"success":false,"message":"Sem permissão"}
     * @response 500 {"success":false,"message":"Erro ao restaurar todos","error":"mensagem do erro"}
     */
    public function restoreAll(): JsonResponse
    {
        try {
            $this->authorize('viewAny', ViceGovernador::class);
            $this->repository->restoreAll();

            return response()->json([
                'success' => true,
                'message' => 'Todos os Vice-Governadores foram restaurados',
            ]);

        } catch (\Illuminate\Auth\Access\AuthorizationException $e) {
            return $this->errorResponse('Sem permissão', $e, 403);
        } catch (\Throwable $th) {
            return $this->errorResponse('Erro ao restaurar todos os Vice-Governadores', $th);
        }
    }

    /**
     * Eliminar permanentemente todos os Vice-Governadores eliminados
     *
     * @authenticated
     * @response 200 {"success":true,"message":"Todos os Vice-Governadores foram eliminados permanentemente"}
     * @response 403 {"success":false,"message":"Sem permissão"}
     * @response 500 {"success":false,"message":"Erro ao eliminar permanentemente todos","error":"mensagem do erro"}
     */
    public function deleteAll(): JsonResponse
    {
        try {
            $this->authorize('viewAny', ViceGovernador::class);
            $this->repository->purgeAll();

            return response()->json([
                'success' => true,
                'message' => 'Todos os Vice-Governadores foram eliminados permanentemente',
            ]);

        } catch (\Illuminate\Auth\Access\AuthorizationException $e) {
            return $this->errorResponse('Sem permissão', $e, 403);
        } catch (\Throwable $th) {
            return $this->errorResponse('Erro ao eliminar permanentemente todos os Vice-Governadores', $th);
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