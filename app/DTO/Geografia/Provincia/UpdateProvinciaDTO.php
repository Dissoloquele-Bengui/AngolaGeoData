<?php

namespace App\DTO\Geografia\Provincia;

readonly class UpdateProvinciaDTO
{
    public function __construct(
        public int $id,

        // ── Atributos do pai ─────────────────────────────────────────
        public ?int $it_codigo,
        public ?string $vc_nome,
        public ?string $vc_capital,
        public ?string $vc_linguas,
        public ?string $vc_etnias,
        public ?string $vc_extensao,
        public ?string $vc_densidade_populacional,
        public ?string $dt_data_fundacao,
        public ?int $it_numero_municipios,
    ) {}

    /**
     * Cria o DTO a partir do ID da rota e do array validado pelo FormRequest.
     * Usa array_key_exists para distinguir "não enviado" (null) de "enviado vazio" ([]).
     */
    public static function fromValidated(int $id, array $data): self
    {
        return new self(
            id: $id,
            it_codigo: $data['it_codigo'] ?? null,
            vc_nome: $data['vc_nome'] ?? null,
            vc_capital: $data['vc_capital'] ?? null,
            vc_linguas: $data['vc_linguas'] ?? null,
            vc_etnias: $data['vc_etnias'] ?? null,
            vc_extensao: $data['vc_extensao'] ?? null,
            vc_densidade_populacional: $data['vc_densidade_populacional'] ?? null,
            dt_data_fundacao: $data['dt_data_fundacao'] ?? null,
            it_numero_municipios: $data['it_numero_municipios'] ?? null,
        );
    }

    /**
     * Converte o DTO para array excluindo nulls e arrays de filhos.
     * Só actualiza os campos do pai efectivamente enviados.
     */
    public function toArray(): array
    {
        return array_filter([
            'it_codigo' => $this->it_codigo,
            'vc_nome' => $this->vc_nome,
            'vc_capital' => $this->vc_capital,
            'vc_linguas' => $this->vc_linguas,
            'vc_etnias' => $this->vc_etnias,
            'vc_extensao' => $this->vc_extensao,
            'vc_densidade_populacional' => $this->vc_densidade_populacional,
            'dt_data_fundacao' => $this->dt_data_fundacao,
            'it_numero_municipios' => $this->it_numero_municipios,
        ], fn($value) => $value !== null);
    }
}