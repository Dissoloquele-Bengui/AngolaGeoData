<?php

namespace App\DTO\Sistema\Role;

readonly class UpdateRoleDTO
{
    /**
     * @param  array<int, array<int, mixed>>|null  $role_menu_permissions
     *         Matriz de permissões no formato [it_id_menu => [it_id_action => "1"]].
     *         null = não foi enviada, não se toca. [] = enviada vazia, revoga tudo.
     */
    public function __construct(
        public int $id,
        public ?string $vc_name,
        public ?string $tx_description,
        public ?array $role_menu_permissions = null,
    ) {}

    public static function fromValidated(int $id, array $data): self
    {
        return new self(
            id: $id,
            vc_name: $data['vc_name'] ?? null,
            tx_description: $data['tx_description'] ?? null,
            // A UpdateRoleAction lê esta propriedade para decidir se sincroniza
            // a matriz. Não existir aqui não a deixava apenas por sincronizar:
            // o acesso levantava "Undefined property", que o Laravel converte
            // em ErrorException e abortava a transacção inteira — por isso
            // nem o nome nem a descrição chegavam a ser gravados.
            role_menu_permissions: $data['role_menu_permissions'] ?? null,
        );
    }

    public function toArray(): array
    {
        return array_filter([
            'vc_name'        => $this->vc_name,
            'tx_description' => $this->tx_description,
        ], fn ($value) => $value !== null);
    }
}
