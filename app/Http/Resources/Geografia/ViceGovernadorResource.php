<?php

namespace App\Http\Resources\Geografia;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\Geografia\ProvinciaResource;

class ViceGovernadorResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,

            // ── Atributos ────────────────────────────────────────────
            'it_id_provincia' => $this->it_id_provincia !== null ? (int) $this->it_id_provincia : null,
            'vc_nome' => $this->vc_nome,
            'vc_setor' => $this->vc_setor,
            'dt_data_nomeacao' => $this->dt_data_nomeacao?->format('Y-m-d'),
            'vc_imagem' => $this->vc_imagem,

            // ── Nome registro das relações (via QueryObject joins) ────
            'provincia_vc_nome' => $this->provincia_vc_nome,

            // ── Relações — só carregadas se eager loaded ──────────────
            'provincia' => new ProvinciaResource($this->whenLoaded('provincia')),

            // ── Timestamps ───────────────────────────────────────────
            'created_at' => $this->created_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString(),
            'deleted_at' => $this->whenNotNull($this->deleted_at?->toISOString()),
        ];
    }
}