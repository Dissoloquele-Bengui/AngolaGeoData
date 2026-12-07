<?php

namespace App\Http\Controllers\Api\Publico;

use App\Http\Resources\Publico\ComunaResource;
use App\Http\Resources\Publico\DistritoResource;
use App\Http\Resources\Publico\MunicipioResource;
use App\Http\Resources\Publico\ProvinciaResource;
use App\Models\Comuna;
use App\Models\Distrito;
use App\Models\Governador;
use App\Models\Municipio;
use App\Models\Provincia;
use App\Models\ViceGovernador;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * @group Público — Resumo e pesquisa
 */
class ResumoController extends PublicoController
{
    /** Totais da divisão político-administrativa */
    public function estatisticas(): JsonResponse
    {
        return response()->json(['data' => [
            'provincias'        => Provincia::count(),
            'municipios'        => Municipio::count(),
            'comunas'           => Comuna::count(),
            'distritos'         => Distrito::count(),
            'governadores'      => Governador::count(),
            'vice_governadores' => ViceGovernador::count(),
        ]]);
    }

    /**
     * Pesquisa global por nome (províncias, municípios, comunas e distritos)
     *
     * @queryParam q string required Termo a pesquisar (mín. 2 caracteres). Example: kilamba
     */
    public function pesquisa(Request $request): JsonResponse
    {
        $request->validate(
            ['q' => ['required', 'string', 'min:2', 'max:100']],
            [
                'q.required' => 'Indique o termo a pesquisar no parâmetro q.',
                'q.min'      => 'O termo de pesquisa deve ter pelo menos 2 caracteres.',
                'q.max'      => 'O termo de pesquisa não pode ter mais de 100 caracteres.',
            ],
        );
        $q = $request->query('q');
        $limite = 20;

        return response()->json(['data' => [
            'provincias' => ProvinciaResource::collection(
                $this->pesquisarNome(Provincia::query(), $q)->orderBy('vc_nome')->limit($limite)->get()
            ),
            'municipios' => MunicipioResource::collection(
                $this->pesquisarNome(Municipio::query()->with('provincia'), $q)->orderBy('vc_nome')->limit($limite)->get()
            ),
            'comunas'    => ComunaResource::collection(
                $this->pesquisarNome(Comuna::query()->with('municipio.provincia'), $q)->orderBy('vc_nome')->limit($limite)->get()
            ),
            'distritos'  => DistritoResource::collection(
                $this->pesquisarNome(Distrito::query()->with('municipio.provincia'), $q)->orderBy('vc_nome')->limit($limite)->get()
            ),
        ]]);
    }
}
