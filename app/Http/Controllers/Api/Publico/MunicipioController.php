<?php

namespace App\Http\Controllers\Api\Publico;

use App\Http\Resources\Publico\ComunaResource;
use App\Http\Resources\Publico\DistritoResource;
use App\Http\Resources\Publico\MunicipioResource;
use App\Models\Municipio;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

/**
 * @group Público — Municípios
 */
class MunicipioController extends PublicoController
{
    /**
     * Listar municípios (paginado)
     *
     * @queryParam q string Pesquisa por nome. Example: viana
     * @queryParam provincia_id integer Filtrar por província. Example: 11
     * @queryParam per_page integer Itens por página (1-500). Example: 50
     */
    public function index(Request $request): AnonymousResourceCollection
    {
        $query = Municipio::query()
            ->with('provincia')
            ->withCount(['comunas', 'distritos'])
            ->orderBy('vc_nome');

        $this->pesquisarNome($query, $request->query('q'));
        if ($request->filled('provincia_id')) {
            $query->where('it_id_provincia', (int) $request->query('provincia_id'));
        }

        return MunicipioResource::collection($query->paginate($this->porPagina($request))->withQueryString());
    }

    /** Ver município (com província, comunas e distritos) */
    public function show(int $id): MunicipioResource
    {
        $municipio = Municipio::query()
            ->with([
                'provincia',
                'comunas'   => fn ($q) => $q->orderBy('vc_nome'),
                'distritos' => fn ($q) => $q->orderBy('vc_nome'),
            ])
            ->withCount(['comunas', 'distritos'])
            ->findOrFail($id);

        return new MunicipioResource($municipio);
    }

    /** Comunas de um município */
    public function comunas(int $id): AnonymousResourceCollection
    {
        $municipio = Municipio::findOrFail($id);
        return ComunaResource::collection($municipio->comunas()->orderBy('vc_nome')->get());
    }

    /** Distritos de um município */
    public function distritos(int $id): AnonymousResourceCollection
    {
        $municipio = Municipio::findOrFail($id);
        return DistritoResource::collection($municipio->distritos()->orderBy('vc_nome')->get());
    }
}
