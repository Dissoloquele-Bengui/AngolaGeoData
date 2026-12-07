<?php

namespace App\DTO\Geografia\Distrito;

readonly class CreateDistritoDTO
{
    public function __construct(
        // ── Atributos do pai ─────────────────────────────────────────
        public int $it_id_municipio,
        public string $vc_nome,
    ) {}

    /**
     * Cria o DTO a partir do array validado pelo FormRequest.
     */
    public static function fromValidated(array $data): self
    {
        return new self(
            it_id_municipio: $data['it_id_municipio'],
            vc_nome: $data['vc_nome'],
        );
    }

    /**
     * Converte o DTO para array — usado pelo Repository no create().
     * Exclui filhos embedded, pivot_rico e arrays de IDs (tratados pelas Actions/sync).
     */
    public function toArray(): array
    {
        return [
        'it_id_municipio' => $this->it_id_municipio,
        'vc_nome' => $this->vc_nome,
        ];
    }
}