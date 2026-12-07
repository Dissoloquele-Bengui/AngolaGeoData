<?php

namespace App\Http\Controllers\Api\Publico;

use App\Http\Resources\Publico\GovernadorResource;
use App\Http\Resources\Publico\MunicipioResource;
use App\Http\Resources\Publico\ProvinciaResource;
use App\Http\Resources\Publico\ViceGovernadorResource;
use App\Models\Provincia;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

/**
 * @group Público — Províncias
 */
class ProvinciaController extends PublicoController
{
    /**
     * Listar províncias
     *
     * @queryParam q string Pesquisa por nome. Example: lunda
     * @queryParam include string Relações a incluir: governo, municipios. Example: governo
     */
    public function index(Request $request): AnonymousResourceCollection
    {
        $query = Provincia::query()->withCount('municipios')->orderBy('vc_nome');
        $this->pesquisarNome($query, $request->query('q'));

        $includes = $this->includes($request, ['governo', 'municipios']);
        if (in_array('governo', $includes, true)) {
            $query->with(['governadors', 'vice_governadors']);
        }
        if (in_array('municipios', $includes, true)) {
            $query->with(['municipios' => fn ($q) => $q->orderBy('vc_nome')]);
        }

        return ProvinciaResource::collection($query->get());
    }

    /** Ver província (com governo e municípios) */
    public function show(int $id): ProvinciaResource
    {
        $provincia = Provincia::query()
            ->withCount('municipios')
            ->with([
                'governadors',
                'vice_governadors',
                'municipios' => fn ($q) => $q->withCount(['comunas', 'distritos'])->orderBy('vc_nome'),
            ])
            ->findOrFail($id);

        return new ProvinciaResource($provincia);
    }

    /**
     * Municípios de uma província
     *
     * @queryParam q string Pesquisa por nome. Example: cazen
     */
    public function municipios(Request $request, int $id): AnonymousResourceCollection
    {
        $provincia = Provincia::findOrFail($id);
        $query = $provincia->municipios()->withCount(['comunas', 'distritos'])->orderBy('vc_nome');
        $this->pesquisarNome($query->getQuery(), $request->query('q'));

        return MunicipioResource::collection($query->get());
    }

    /** Governo provincial (governador e vice-governadores) */
    public function governo(int $id): JsonResponse
    {
        $provincia = Provincia::with(['governadors', 'vice_governadors'])->findOrFail($id);

        return response()->json(['data' => [
            'provincia'         => ['id' => $provincia->id, 'nome' => $provincia->vc_nome],
            'governador'        => $provincia->governadors->first()
                ? new GovernadorResource($provincia->governadors->first())
                : null,
            'vice_governadores' => ViceGovernadorResource::collection($provincia->vice_governadors),
        ]]);
    }
}
