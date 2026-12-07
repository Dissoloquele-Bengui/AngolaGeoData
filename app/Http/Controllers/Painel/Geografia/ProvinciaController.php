<?php

namespace App\Http\Controllers\Painel\Geografia;

use App\Http\Controllers\Controller;
use App\Contracts\Geografia\ProvinciaRepositoryInterface;
use App\Actions\Geografia\Provincia\CreateProvinciaAction;
use App\Actions\Geografia\Provincia\UpdateProvinciaAction;
use App\Actions\Geografia\Provincia\DeleteProvinciaAction;
use App\Models\Provincia;
use App\DTO\Geografia\Provincia\CreateProvinciaDTO;
use App\DTO\Geografia\Provincia\UpdateProvinciaDTO;
use App\Http\Requests\Geografia\Provincia\StoreProvinciaRequest;
use App\Http\Requests\Geografia\Provincia\UpdateProvinciaRequest;
use App\Actions\Geografia\Provincia\ExportProvinciaAction;
use App\DataTables\Geografia\ProvinciaDataTable;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Controller para gestão de Províncias no painel.
 *
 * Orquestra: FormRequest → DTO → Action → Repository
 * Capabilities activas: exportable
 */
class ProvinciaController extends Controller
{


    public function __construct(
        private ProvinciaRepositoryInterface    $repository,
        private CreateProvinciaAction  $createAction,
        private UpdateProvinciaAction  $updateAction,
        private DeleteProvinciaAction  $deleteAction,
        private ExportProvinciaAction         $exportAction,
    ) {}

    // ────────────────────────────────────────────────────────────
    // CORE — listagem, CRUD, soft delete, restore
    // ────────────────────────────────────────────────────────────

    public function index(ProvinciaDataTable $dataTable): mixed
    {
        $this->authorize('viewAny', Provincia::class);
        if (request()->ajax()) {
            return $dataTable->dataTable($dataTable->query())->toJson();
        }

        return view('geografia.provincia.index', [
            'dataTable' => $dataTable->html(),
        ]);
    }

    public function create(): View
    {
        $this->authorize('create', Provincia::class);
        return view('geografia.provincia.create', [
        ]);
    }

    public function store(StoreProvinciaRequest $request): JsonResponse|RedirectResponse
    {
        $this->authorize('create', Provincia::class);
        try {
            $model = $this->createAction->execute(
                CreateProvinciaDTO::fromValidated($request->validated())
            );
            
            if ($request->expectsJson()) {
                return response()->json(['success' => true, 'id' => $model->id]);
            }

            return redirect()
                ->route('geografia.provincia.index')
                ->with('toast_success', 'Província criado com sucesso');
        } catch (\Throwable $th) {
            return $this->errorResponse('Erro ao criar Província', $th, $request->expectsJson());
        }
    }

    public function show(string $id): View|RedirectResponse
    {

        try {
            $item = $this->repository->findOrFail((int) $id);
             $this->authorize('view', $item);
            $municipios = $item->municipios;
            $governadors = $item->governadors;
            $vice_governadors = $item->vice_governadors;
            return view('geografia.provincia.show', [
                'item' => $item,
                'municipios' => $municipios,
                'governadors' => $governadors,
                'vice_governadors' => $vice_governadors,
            ]);
        } catch (\Throwable $th) {
            return $this->errorResponse('Província não encontrado', $th);
        }
    }

    public function edit(string $id): View|RedirectResponse
    {
        try {
            $item = $this->repository->findOrFail((int) $id);
             $this->authorize('update', $item);
            return view('geografia.provincia.edit', [
                'item' => $item,
            ]);
        } catch (\Throwable $th) {
            return $this->errorResponse('Erro ao carregar Província para edição', $th);
        }
    }

    public function update(UpdateProvinciaRequest $request, string $id): JsonResponse|RedirectResponse
    {
         $this->authorize('update', $this->repository->findOrFail((int) $id));
        try {
            $model = $this->updateAction->execute(
                UpdateProvinciaDTO::fromValidated((int) $id, $request->validated())
            );
            if ($request->expectsJson()) {
                return response()->json(['success' => true, 'id' => $model->id]);
            }

            return redirect()
                ->route('geografia.provincia.edit', $id)
                ->with('toast_success', 'Província actualizado com sucesso');
        } catch (\Throwable $th) {
            return $this->errorResponse('Erro ao actualizar Província', $th, $request->expectsJson());
        }
    }

    public function destroy(string $id): RedirectResponse
    {
        try {
            $this->authorize('delete', $this->repository->findOrFail((int) $id));
            $this->deleteAction->execute((int) $id);
            return redirect()
                ->route('geografia.provincia.index')
                ->with('toast_success', 'Província eliminado com sucesso');
        } catch (\Throwable $th) {
            return $this->errorResponse('Erro ao eliminar Província', $th);
        }
    }

    public function purge(string $id): RedirectResponse
    {
        try {
             $this->authorize('forceDelete', $this->repository->findTrashedOrFail((int) $id));
            $this->repository->purge((int) $id);
            return redirect()
                ->route('geografia.provincia.trashed')
                ->with('toast_success', 'Província eliminado permanentemente');
        } catch (\Throwable $th) {
            return $this->errorResponse('Erro ao eliminar permanentemente Província', $th);
        }
    }

    public function restore(string $id): RedirectResponse
    {
        try {
            $this->authorize('restore', $this->repository->findTrashedOrFail((int) $id));

            $this->repository->restore((int) $id);
            

            return redirect()
                ->route('geografia.provincia.index')
                ->with('toast_success', 'Província restaurado com sucesso');
        } catch (\Throwable $th) {
            return $this->errorResponse('Erro ao restaurar Província', $th);
        }
    }

    public function trashed(ProvinciaDataTable $dataTable): mixed
    {
        $this->authorize('viewAny', Provincia::class);
        return $dataTable->forTrashed()->render('geografia.provincia.trashed');
    }

    public function restoreAll(): RedirectResponse
    {
        try {
            $this->authorize('restoreAny', Provincia::class);
            $this->repository->restoreAll();
            return redirect()
                ->route('geografia.provincia.index')
                ->with('toast_success', 'Todos os Províncias foram restaurados');
        } catch (\Throwable $th) {
            return $this->errorResponse('Erro ao restaurar todos os Províncias', $th);
        }
    }

    public function deleteAll(): RedirectResponse
    {
        try {
            $this->authorize('deleteAny', Provincia::class);
            $this->repository->purgeAll();
            return redirect()
                ->route('geografia.provincia.index')
                ->with('toast_success', 'Todos os Províncias foram eliminados permanentemente');
        } catch (\Throwable $th) {
            return $this->errorResponse('Erro ao eliminar permanentemente todos os Províncias', $th);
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

        $query = \App\Models\Provincia::query();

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

        // Pesquisa full-text no campo nome_registro
        if (!empty($search)) {
            $term = '%' . $search . '%';
            $query->where('vc_nome', 'like', $term);
        }

        $total = $query->count();
        $items = $query
            ->orderBy('vc_nome')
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
    private function _select2Label(\App\Models\Provincia $item): string
    {
        $nomeRegistro = 'vc_nome';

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
        ]);
        return $this->exportAction->execute($format, $filters);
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