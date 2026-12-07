<?php

namespace App\Http\Resources\Sistema;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Resource mínimo para Role.
 *
 * Esta entidade não tem target "api" — o Resource existe apenas
 * para ser importado por Resources de entidades relacionadas.
 * Não contém imports de outras Resources para evitar dependências
 * circulares com entidades também sem target "api".
 */
class RoleResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,

            // ── Atributos escalares ───────────────────────────────────
            'vc_name' => $this->vc_name,
            'tx_description' => $this->tx_description,

            // ── Timestamps ───────────────────────────────────────────
            'created_at' => $this->created_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString(),
        ];
    }
}