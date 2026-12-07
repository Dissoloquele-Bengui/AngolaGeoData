<?php

namespace App\Http\Controllers\Api\Publico;

use App\Http\Resources\Publico\GovernadorResource;
use App\Http\Resources\Publico\ViceGovernadorResource;
use App\Models\Governador;
use App\Models\ViceGovernador;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

/**
 * @group Público — Governos provinciais
 */
class GovernoController extends PublicoController
{
    /**
     * Listar governadores provinciais
     *
     * @queryParam q string Pesquisa por nome.
     * @queryParam provincia_id integer Filtrar por província.
     */
    public function governadores(Request $request): AnonymousResourceCollection
    {
        $query = Governador::query()->with('provincia')->orderBy('it_id_provincia');
        $this->pesquisarNome($query, $request->query('q'));
        if ($request->filled('provincia_id')) {
            $query->where('it_id_provincia', (int) $request->query('provincia_id'));
        }

        return GovernadorResource::collection($query->get());
    }

    /**
     * Listar vice-governadores provinciais
     *
     * @queryParam q string Pesquisa por nome.
     * @queryParam provincia_id integer Filtrar por província.
     */
    public function viceGovernadores(Request $request): AnonymousResourceCollection
    {
        $query = ViceGovernador::query()->with('provincia')->orderBy('it_id_provincia');
        $this->pesquisarNome($query, $request->query('q'));
        if ($request->filled('provincia_id')) {
            $query->where('it_id_provincia', (int) $request->query('provincia_id'));
        }

        return ViceGovernadorResource::collection($query->get());
    }
}
