<?php

namespace App\DTO\Sistema\Action;

readonly class CreateActionDTO
{
    public function __construct(
        // ── Atributos do pai ─────────────────────────────────────────
        public string $vc_name,
        public ?string $tx_description,
    ) {}

    /**
     * Cria o DTO a partir do array validado pelo FormRequest.
     */
    public static function fromValidated(array $data): self
    {
        return new self(
            vc_name: $data['vc_name'],
            tx_description: $data['tx_description'] ?? null,
        );
    }

    /**
     * Converte o DTO para array — usado pelo Repository no create().
     * Exclui filhos embedded, pivot_rico e arrays de IDs (tratados pelas Actions/sync).
     */
    public function toArray(): array
    {
        return [
        'vc_name' => $this->vc_name,
        'tx_description' => $this->tx_description,
        ];
    }
}