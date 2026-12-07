<?php

namespace App\Http\Resources\Publico;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin \App\Models\Provincia */
class ProvinciaResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'                     => $this->id,
            'codigo'                 => $this->it_codigo,
            'nome'                   => $this->vc_nome,
            'capital'                => $this->vc_capital,
            'linguas'                => self::lista($this->vc_linguas),
            'etnias'                 => self::lista($this->vc_etnias),
            'extensao'               => $this->vc_extensao,
            'densidade_populacional' => $this->vc_densidade_populacional,
            'data_fundacao'          => $this->dt_data_fundacao?->format('Y-m-d'),
            'numero_municipios'      => $this->whenCounted('municipios', fn ($n) => $n, $this->it_numero_municipios),
            'governador'             => $this->when(
                $this->relationLoaded('governadors'),
                fn () => $this->governadors->first() ? new GovernadorResource($this->governadors->first()) : null,
            ),
            'vice_governadores'      => ViceGovernadorResource::collection($this->whenLoaded('vice_governadors')),
            'municipios'             => MunicipioResource::collection($this->whenLoaded('municipios')),
        ];
    }

    /** "Português, Kimbundu" → ["Português", "Kimbundu"] */
    public static function lista(?string $valor): array
    {
        return array_values(array_filter(array_map('trim', explode(',', (string) $valor))));
    }
}
