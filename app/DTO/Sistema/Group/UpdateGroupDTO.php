<?php

namespace App\DTO\Sistema\Group;

readonly class UpdateGroupDTO
{
    public function __construct(
        public int $id,

        // ── Atributos do pai ─────────────────────────────────────────
        public ?int $it_id_module,
        public ?string $vc_name,
        public ?string $vc_slug,
        public ?string $tx_description,
        public ?string $vc_icon,
        public ?int $it_order,
        public ?bool $bl_is_active,
    ) {}

    /**
     * Cria o DTO a partir do ID da rota e do array validado pelo FormRequest.
     * Usa array_key_exists para distinguir "não enviado" (null) de "enviado vazio" ([]).
     */
    public static function fromValidated(int $id, array $data): self
    {
        return new self(
            id: $id,
            it_id_module: $data['it_id_module'] ?? null,
            vc_name: $data['vc_name'] ?? null,
            vc_slug: $data['vc_slug'] ?? null,
            tx_description: $data['tx_description'] ?? null,
            vc_icon: $data['vc_icon'] ?? null,
            it_order: $data['it_order'] ?? null,
            bl_is_active: $data['bl_is_active'] ?? null,
        );
    }

    /**
     * Converte o DTO para array excluindo nulls e arrays de filhos.
     * Só actualiza os campos do pai efectivamente enviados.
     */
    public function toArray(): array
    {
        return array_filter([
            'it_id_module' => $this->it_id_module,
            'vc_name' => $this->vc_name,
            'vc_slug' => $this->vc_slug,
            'tx_description' => $this->tx_description,
            'vc_icon' => $this->vc_icon,
            'it_order' => $this->it_order,
            'bl_is_active' => $this->bl_is_active,
        ], fn($value) => $value !== null);
    }
}