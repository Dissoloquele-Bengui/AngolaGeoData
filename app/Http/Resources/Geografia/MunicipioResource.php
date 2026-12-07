<?php

namespace App\Http\Resources\Geografia;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\Geografia\ProvinciaResource;
use App\Http\Resources\Geografia\ComunaResource;
use App\Http\Resources\Geografia\DistritoResource;

class MunicipioResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,

            // ── Atributos ────────────────────────────────────────────
            'it_id_provincia' => $this->it_id_provincia !== null ? (int) $this->it_id_provincia : null,
            'vc_nome' => $this->vc_nome,
            'vc_administrador' => $this->vc_administrador,
            'dt_data_fundacao' => $this->dt_data_fundacao?->format('Y-m-d'),
            'it_numero_comunas' => $this->it_numero_comunas !== null ? (int) $this->it_numero_comunas : null,
            'it_numero_distritos' => $this->it_numero_distritos !== null ? (int) $this->it_numero_distritos : null,

            // ── Nome registro das relações (via QueryObject joins) ────
            'provincia_vc_nome' => $this->provincia_vc_nome,

            // ── Relações — só carregadas se eager loaded ──────────────
            'provincia' => new ProvinciaResource($this->whenLoaded('provincia')),
            'comunas' => ComunaResource::collection($this->whenLoaded('comunas')),
            'distritos' => DistritoResource::collection($this->whenLoaded('distritos')),

            // ── Timestamps ───────────────────────────────────────────
            'created_at' => $this->created_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString(),
            'deleted_at' => $this->whenNotNull($this->deleted_at?->toISOString()),
        ];
    }
}