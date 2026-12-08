<?php

namespace Tests\Unit\Policies;

use App\Models\Role;
use App\Models\User;
use App\Policies\RolePolicy;
use Tests\TestCase;

/**
 * RolePolicy — permissões vindas de role_menu_permissions (PermissionResolver).
 * A gestão de papéis é só do super-admin: o admin não a tem por omissão.
 */
class RolePolicyTest extends TestCase
{
    use ComPermissoes;

    private RolePolicy $policy;

    protected function setUp(): void
    {
        parent::setUp();
        $this->prepararPermissoes();
        $this->policy = new RolePolicy();
    }

    public function test_super_admin_pode_tudo(): void
    {
        $sa = $this->utilizadorComPapel('super-admin');
        $papel = Role::first();

        foreach (['viewAny', 'create', 'deleteAny', 'restoreAny', 'forceDeleteAny'] as $accao) {
            $this->assertTrue($this->policy->{$accao}($sa), $accao);
        }
        foreach (['view', 'update', 'delete', 'restore', 'forceDelete'] as $accao) {
            $this->assertTrue($this->policy->{$accao}($sa, $papel), $accao);
        }
    }

    public function test_admin_nao_gere_papeis(): void
    {
        $admin = $this->utilizadorComPapel('admin');

        $this->assertFalse($this->policy->viewAny($admin));
        $this->assertFalse($this->policy->create($admin));
        $this->assertFalse($this->policy->update($admin, Role::first()));
        $this->assertFalse($this->policy->delete($admin, Role::first()));
    }

    public function test_papel_sem_permissoes_nao_tem_acesso(): void
    {
        $this->assertFalse($this->policy->viewAny($this->utilizadorComPapel('leitor')));
    }

    public function test_permissao_concedida_na_matriz_passa_a_valer(): void
    {
        $leitor = $this->utilizadorComPapel('leitor');
        $this->assertFalse($this->policy->viewAny($leitor));

        $this->conceder('leitor', 'sistema.role.index', 'read');

        $this->assertTrue($this->policy->viewAny($leitor));
        $this->assertFalse($this->policy->create($leitor));
    }
}
