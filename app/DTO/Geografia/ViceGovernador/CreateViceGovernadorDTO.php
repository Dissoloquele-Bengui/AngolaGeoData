<?php

namespace App\DTO\Geografia\ViceGovernador;

readonly class CreateViceGovernadorDTO
{
    public function __construct(
        // ── Atributos do pai ─────────────────────────────────────────
        public int $it_id_provincia,
        public string $vc_nome,
        public ?string $vc_setor,
        public ?string $dt_data_nomeacao,
        public ?string $vc_imagem,
    ) {}

    /**
     * Cria o DTO a partir do array validado pelo FormRequest.
     */
    public static function fromValidated(array $data): self
    {
        return new self(
            it_id_provincia: $data['it_id_provincia'],
            vc_nome: $data['vc_nome'],
            vc_setor: $data['vc_setor'] ?? null,
            dt_data_nomeacao: $data['dt_data_nomeacao'] ?? null,
            vc_imagem: $data['vc_imagem'] ?? null,
        );
    }

    /**
     * Converte o DTO para array — usado pelo Repository no create().
     * Exclui filhos embedded, pivot_rico e arrays de IDs (tratados pelas Actions/sync).
     */
    public function toArray(): array
    {
        return [
        'it_id_provincia' => $this->it_id_provincia,
        'vc_nome' => $this->vc_nome,
        'vc_setor' => $this->vc_setor,
        'dt_data_nomeacao' => $this->dt_data_nomeacao,
        'vc_imagem' => $this->vc_imagem,
        ];
    }
}