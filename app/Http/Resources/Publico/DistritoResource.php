<?php

namespace App\Http\Resources\Publico;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin \App\Models\Distrito */
class DistritoResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'           => $this->id,
            'nome'         => $this->vc_nome,
            'municipio_id' => $this->it_id_municipio,
            'municipio'    => $this->whenLoaded('municipio', fn () => [
                'id'        => $this->municipio->id,
                'nome'      => $this->municipio->vc_nome,
                'provincia' => $this->municipio->relationLoaded('provincia') ? [
                    'id'   => $this->municipio->provincia->id,
                    'nome' => $this->municipio->provincia->vc_nome,
                ] : null,
            ]),
        ];
    }
}
