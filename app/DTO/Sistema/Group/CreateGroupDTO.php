<?php

namespace App\DTO\Sistema\Group;

readonly class CreateGroupDTO
{
    public function __construct(
        // ── Atributos do pai ─────────────────────────────────────────
        public int $it_id_module,
        public string $vc_name,
        public string $vc_slug,
        public ?string $tx_description,
        public ?string $vc_icon,
        public ?int $it_order,
        public ?bool $bl_is_active,
    ) {}

    /**
     * Cria o DTO a partir do array validado pelo FormRequest.
     */
    public static function fromValidated(array $data): self
    {
        return new self(
            it_id_module: $data['it_id_module'],
            vc_name: $data['vc_name'],
            vc_slug: $data['vc_slug'],
            tx_description: $data['tx_description'] ?? null,
            vc_icon: $data['vc_icon'] ?? null,
            it_order: $data['it_order'] ?? null,
            bl_is_active: $data['bl_is_active'] ?? null,
        );
    }

    /**
     * Converte o DTO para array — usado pelo Repository no create().
     * Exclui filhos embedded, pivot_rico e arrays de IDs (tratados pelas Actions/sync).
     */
    public function toArray(): array
    {
        return [
        'it_id_module' => $this->it_id_module,
        'vc_name' => $this->vc_name,
        'vc_slug' => $this->vc_slug,
        'tx_description' => $this->tx_description,
        'vc_icon' => $this->vc_icon,
        'it_order' => $this->it_order,
        'bl_is_active' => $this->bl_is_active ?? false,
        ];
    }
}