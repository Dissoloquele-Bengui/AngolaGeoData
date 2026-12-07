<?php

namespace App\Http\Controllers\Api\Publico;

use App\Http\Resources\Publico\ComunaResource;
use App\Models\Comuna;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

/**
 * @group Público — Comunas
 */
class ComunaController extends PublicoController
{
    /**
     * Listar comunas (paginado)
     *
     * @queryParam q string Pesquisa por nome.
     * @queryParam municipio_id integer Filtrar por município.
     * @queryParam provincia_id integer Filtrar por província.
     * @queryParam per_page integer Itens por página (1-500). Example: 50
     */
    public function index(Request $request): AnonymousResourceCollection
    {
        $query = Comuna::query()->with('municipio.provincia')->orderBy('vc_nome');

        $this->pesquisarNome($query, $request->query('q'));
        if ($request->filled('municipio_id')) {
            $query->where('it_id_municipio', (int) $request->query('municipio_id'));
        }
        if ($request->filled('provincia_id')) {
            $provinciaId = (int) $request->query('provincia_id');
            $query->whereHas('municipio', fn ($q) => $q->where('it_id_provincia', $provinciaId));
        }

        return ComunaResource::collection($query->paginate($this->porPagina($request))->withQueryString());
    }

    /** Ver comuna */
    public function show(int $id): ComunaResource
    {
        return new ComunaResource(Comuna::with('municipio.provincia')->findOrFail($id));
    }
}
