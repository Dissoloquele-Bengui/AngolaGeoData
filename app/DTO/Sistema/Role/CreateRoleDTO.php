<?php

namespace App\DTO\Sistema\Role;

readonly class CreateRoleDTO
{
    /**
     * @param  array<int, array<int, mixed>>|null  $role_menu_permissions
     *         Matriz de permissões no formato [it_id_menu => [it_id_action => "1"]].
     */
    public function __construct(
        public string $vc_name,
        public ?string $tx_description,
        public ?array $role_menu_permissions = null,
    ) {}

    public static function fromValidated(array $data): self
    {
        return new self(
            vc_name: $data['vc_name'],
            tx_description: $data['tx_description'] ?? null,
            // Ver nota no UpdateRoleDTO: a CreateRoleAction lê esta
            // propriedade, e sem ela a criação rebentava da mesma maneira.
            role_menu_permissions: $data['role_menu_permissions'] ?? null,
        );
    }

    public function toArray(): array
    {
        return [
            'vc_name'        => $this->vc_name,
            'tx_description' => $this->tx_description,
        ];
    }
}
