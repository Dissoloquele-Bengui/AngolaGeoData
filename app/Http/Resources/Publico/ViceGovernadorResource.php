<?php

namespace App\Http\Resources\Publico;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin \App\Models\ViceGovernador */
class ViceGovernadorResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'            => $this->id,
            'nome'          => $this->vc_nome,
            'setor'         => $this->vc_setor,
            'data_nomeacao' => $this->dt_data_nomeacao?->format('Y-m-d'),
            'imagem'        => $this->vc_imagem,
            'provincia_id'  => $this->it_id_provincia,
            'provincia'     => $this->whenLoaded('provincia', fn () => [
                'id'   => $this->provincia->id,
                'nome' => $this->provincia->vc_nome,
            ]),
        ];
    }
}
