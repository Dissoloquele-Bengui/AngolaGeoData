<?php

namespace App\DTO\Geografia\Municipio;

readonly class UpdateMunicipioDTO
{
    public function __construct(
        public int $id,

        // ── Atributos do pai ─────────────────────────────────────────
        public ?int $it_id_provincia,
        public ?string $vc_nome,
        public ?string $vc_administrador,
        public ?string $dt_data_fundacao,
        public ?int $it_numero_comunas,
        public ?int $it_numero_distritos,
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
            vc_administrador: $data['vc_administrador'] ?? null,
            dt_data_fundacao: $data['dt_data_fundacao'] ?? null,
            it_numero_comunas: $data['it_numero_comunas'] ?? null,
            it_numero_distritos: $data['it_numero_distritos'] ?? null,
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
            'vc_administrador' => $this->vc_administrador,
            'dt_data_fundacao' => $this->dt_data_fundacao,
            'it_numero_comunas' => $this->it_numero_comunas,
            'it_numero_distritos' => $this->it_numero_distritos,
        ], fn($value) => $value !== null);
    }
}