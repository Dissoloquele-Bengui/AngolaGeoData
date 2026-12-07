<?php

namespace App\Http\Resources\Publico;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin \App\Models\Municipio */
class MunicipioResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'                 => $this->id,
            'nome'               => $this->vc_nome,
            'provincia_id'       => $this->it_id_provincia,
            'provincia'          => $this->whenLoaded('provincia', fn () => [
                'id'   => $this->provincia->id,
                'nome' => $this->provincia->vc_nome,
            ]),
            'administrador'      => $this->vc_administrador,
            'data_fundacao'      => $this->dt_data_fundacao?->format('Y-m-d'),
            'numero_comunas'     => $this->whenCounted('comunas', fn ($n) => $n, $this->it_numero_comunas),
            'numero_distritos'   => $this->whenCounted('distritos', fn ($n) => $n, $this->it_numero_distritos),
            'comunas'            => ComunaResource::collection($this->whenLoaded('comunas')),
            'distritos'          => DistritoResource::collection($this->whenLoaded('distritos')),
        ];
    }
}
