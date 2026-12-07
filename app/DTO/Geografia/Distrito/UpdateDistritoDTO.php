<?php

namespace App\DTO\Geografia\Distrito;

readonly class UpdateDistritoDTO
{
    public function __construct(
        public int $id,

        // ── Atributos do pai ─────────────────────────────────────────
        public ?int $it_id_municipio,
        public ?string $vc_nome,
    ) {}

    /**
     * Cria o DTO a partir do ID da rota e do array validado pelo FormRequest.
     * Usa array_key_exists para distinguir "não enviado" (null) de "enviado vazio" ([]).
     */
    public static function fromValidated(int $id, array $data): self
    {
        return new self(
            id: $id,
            it_id_municipio: $data['it_id_municipio'] ?? null,
            vc_nome: $data['vc_nome'] ?? null,
        );
    }

    /**
     * Converte o DTO para array excluindo nulls e arrays de filhos.
     * Só actualiza os campos do pai efectivamente enviados.
     */
    public function toArray(): array
    {
        return array_filter([
            'it_id_municipio' => $this->it_id_municipio,
            'vc_nome' => $this->vc_nome,
        ], fn($value) => $value !== null);
    }
}