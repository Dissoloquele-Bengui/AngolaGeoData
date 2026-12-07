<?php

namespace App\Http\Resources\Sistema;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\Sistema\RoleResource;

class UserResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,

            // ── Atributos ────────────────────────────────────────────
            'vc_name' => $this->vc_name,
            'vc_email' => $this->vc_email,
            'fp_profile_photo_path' => $this->fp_profile_photo_path,
            'en_status' => $this->en_status,
            'it_id_role' => $this->it_id_role !== null ? (int) $this->it_id_role : null,

            // ── Nome registro das relações (via QueryObject joins) ────
            'role_vc_name' => $this->role_vc_name,

            // ── Relações — só carregadas se eager loaded ──────────────
            'role' => new RoleResource($this->whenLoaded('role')),

            // ── Timestamps ───────────────────────────────────────────
            'created_at' => $this->created_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString(),
            'deleted_at' => $this->whenNotNull($this->deleted_at?->toISOString()),
        ];
    }
}