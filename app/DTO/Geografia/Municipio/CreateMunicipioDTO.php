<?php

namespace App\DTO\Geografia\Municipio;

readonly class CreateMunicipioDTO
{
    public function __construct(
        // ── Atributos do pai ─────────────────────────────────────────
        public int $it_id_provincia,
        public string $vc_nome,
        public ?string $vc_administrador,
        public ?string $dt_data_fundacao,
        public ?int $it_numero_comunas,
        public ?int $it_numero_distritos,
    ) {}

    /**
     * Cria o DTO a partir do array validado pelo FormRequest.
     */
    public static function fromValidated(array $data): self
    {
        return new self(
            it_id_provincia: $data['it_id_provincia'],
            vc_nome: $data['vc_nome'],
            vc_administrador: $data['vc_administrador'] ?? null,
            dt_data_fundacao: $data['dt_data_fundacao'] ?? null,
            it_numero_comunas: $data['it_numero_comunas'] ?? null,
            it_numero_distritos: $data['it_numero_distritos'] ?? null,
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
        'vc_administrador' => $this->vc_administrador,
        'dt_data_fundacao' => $this->dt_data_fundacao,
        'it_numero_comunas' => $this->it_numero_comunas,
        'it_numero_distritos' => $this->it_numero_distritos,
        ];
    }
}