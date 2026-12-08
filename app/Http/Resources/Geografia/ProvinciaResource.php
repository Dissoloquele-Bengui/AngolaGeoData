<?php

namespace App\Http\Resources\Geografia;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\Geografia\MunicipioResource;
use App\Http\Resources\Geografia\GovernadorResource;
use App\Http\Resources\Geografia\ViceGovernadorResource;

class ProvinciaResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,

            // ── Atributos ────────────────────────────────────────────
            'it_codigo' => $this->it_codigo !== null ? (int) $this->it_codigo : null,
            'vc_nome' => $this->vc_nome,
            'vc_capital' => $this->vc_capital,
            'vc_linguas' => $this->vc_linguas,
            'vc_etnias' => $this->vc_etnias,
            'vc_extensao' => $this->vc_extensao,
            'it_populacao' => $this->it_populacao !== null ? (int) $this->it_populacao : null,
            'dt_data_fundacao' => $this->dt_data_fundacao?->format('Y-m-d'),
            'it_numero_municipios' => $this->it_numero_municipios !== null ? (int) $this->it_numero_municipios : null,

            // ── Relações — só carregadas se eager loaded ──────────────
            'municipios' => MunicipioResource::collection($this->whenLoaded('municipios')),
            'governadors' => GovernadorResource::collection($this->whenLoaded('governadors')),
            'vice_governadors' => ViceGovernadorResource::collection($this->whenLoaded('vice_governadors')),

            // ── Timestamps ───────────────────────────────────────────
            'created_at' => $this->created_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString(),
            'deleted_at' => $this->whenNotNull($this->deleted_at?->toISOString()),
        ];
    }
}