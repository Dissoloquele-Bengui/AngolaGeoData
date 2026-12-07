<?php

namespace App\DTO\Sistema\Action;

readonly class UpdateActionDTO
{
    public function __construct(
        public int $id,

        // ── Atributos do pai ─────────────────────────────────────────
        public ?string $vc_name,
        public ?string $tx_description,
    ) {}

    /**
     * Cria o DTO a partir do ID da rota e do array validado pelo FormRequest.
     * Usa array_key_exists para distinguir "não enviado" (null) de "enviado vazio" ([]).
     */
    public static function fromValidated(int $id, array $data): self
    {
        return new self(
            id: $id,
            vc_name: $data['vc_name'] ?? null,
            tx_description: $data['tx_description'] ?? null,
        );
    }

    /**
     * Converte o DTO para array excluindo nulls e arrays de filhos.
     * Só actualiza os campos do pai efectivamente enviados.
     */
    public function toArray(): array
    {
        return array_filter([
            'vc_name' => $this->vc_name,
            'tx_description' => $this->tx_description,
        ], fn($value) => $value !== null);
    }
}