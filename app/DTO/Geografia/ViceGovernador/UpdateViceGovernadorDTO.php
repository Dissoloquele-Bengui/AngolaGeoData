<?php

namespace App\DTO\Geografia\ViceGovernador;

readonly class UpdateViceGovernadorDTO
{
    public function __construct(
        public int $id,

        // ── Atributos do pai ─────────────────────────────────────────
        public ?int $it_id_provincia,
        public ?string $vc_nome,
        public ?string $vc_setor,
        public ?string $dt_data_nomeacao,
        public ?string $vc_imagem,
    ) {}

    /**
     * Cria o DTO a partir do ID da rota e do array validado pelo FormRequest.
     * Usa array_key_exists para distinguir "não enviado" (null) de "enviado vazio" ([]).
     */
    public static function fromValidated(int $id, array $data): self
    {
        return new self(
            id: $id,
            it_id_provincia: $data['it_id_provincia'] ?? null,
            vc_nome: $data['vc_nome'] ?? null,
            vc_setor: $data['vc_setor'] ?? null,
            dt_data_nomeacao: $data['dt_data_nomeacao'] ?? null,
            vc_imagem: $data['vc_imagem'] ?? null,
        );
    }

    /**
     * Converte o DTO para array excluindo nulls e arrays de filhos.
     * Só actualiza os campos do pai efectivamente enviados.
     */
    public function toArray(): array
    {
        return array_filter([
            'it_id_provincia' => $this->it_id_provincia,
            'vc_nome' => $this->vc_nome,
            'vc_setor' => $this->vc_setor,
            'dt_data_nomeacao' => $this->dt_data_nomeacao,
            'vc_imagem' => $this->vc_imagem,
        ], fn($value) => $value !== null);
    }
}