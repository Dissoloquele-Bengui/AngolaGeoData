<?php

namespace App\Http\Resources\Geografia;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\Geografia\MunicipioResource;

class DistritoResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,

            // ── Atributos ────────────────────────────────────────────
            'it_id_municipio' => $this->it_id_municipio !== null ? (int) $this->it_id_municipio : null,
            'vc_nome' => $this->vc_nome,

            // ── Nome registro das relações (via QueryObject joins) ────
            'municipio_vc_nome' => $this->municipio_vc_nome,

            // ── Relações — só carregadas se eager loaded ──────────────
            'municipio' => new MunicipioResource($this->whenLoaded('municipio')),

            // ── Timestamps ───────────────────────────────────────────
            'created_at' => $this->created_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString(),
            'deleted_at' => $this->whenNotNull($this->deleted_at?->toISOString()),
        ];
    }
}