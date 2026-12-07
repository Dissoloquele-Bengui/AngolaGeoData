<?php

namespace App\DTO\Sistema\Menu;

readonly class UpdateMenuDTO
{
    public function __construct(
        public int $id,
        public ?int $it_id_group,
        public ?string $vc_name,
        public ?string $vc_slug,
        public ?string $vc_route_name,
        public ?string $vc_icon,
        public ?int $it_order,
        public ?bool $bl_is_active,
    ) {}

    public static function fromValidated(int $id, array $data): self
    {
        return new self(
            id: $id,
            it_id_group: isset($data['it_id_group']) ? (int) $data['it_id_group'] : null,
            vc_name: $data['vc_name'] ?? null,
            vc_slug: $data['vc_slug'] ?? null,
            vc_route_name: $data['vc_route_name'] ?? null,
            vc_icon: $data['vc_icon'] ?? null,
            it_order: isset($data['it_order']) ? (int) $data['it_order'] : null,
            bl_is_active: array_key_exists('bl_is_active', $data) ? (bool) $data['bl_is_active'] : null,
        );
    }

    public function toArray(): array
    {
        return array_filter([
            'it_id_group'   => $this->it_id_group,
            'vc_name'       => $this->vc_name,
            'vc_slug'       => $this->vc_slug,
            'vc_route_name' => $this->vc_route_name,
            'vc_icon'       => $this->vc_icon,
            'it_order'      => $this->it_order,
            'bl_is_active'  => $this->bl_is_active,
        ], fn ($value) => $value !== null);
    }
}
