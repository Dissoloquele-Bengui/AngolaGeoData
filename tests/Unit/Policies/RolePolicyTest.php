<?php

namespace Tests\Unit\Policies;

use Tests\TestCase;
use App\Models\User;
use App\Models\Role;
use App\Policies\RolePolicy;

/**
 * Testes unitários — RolePolicy
 *
 * Cobre cada método da Policy com os roles declarados no JSON.
 * Testa: acesso permitido, acesso negado, acesso owner.
 */
class RolePolicyTest extends TestCase
{
    private RolePolicy $policy;

    protected function setUp(): void
    {
        parent::setUp();
        $this->policy = new RolePolicy();
    }

    // ── Helpers ───────────────────────────────────────────────────────────────

    private function _userComRole(string $role): User
    {
        $user = new User();
        $user->id = rand(1, 9999);
        // Simula o relacionamento role->vc_name sem BD
        $user->setRelation('role', (object) ['vc_name' => $role]);
        return $user;
    }

    private function _modelo(int $userId = 1): Role
    {
        $model = new Role();
        return $model;
    }

    // ── viewAny ───────────────────────────────────────────────────────────────

    /** @test */
    public function view_any_permitido_para_roles_autorizados(): void
    {
        $this->assertTrue($this->policy->viewAny($this->_userComRole('super-admin')),
            "Role 'super-admin' deve poder listar");
    }

    /** @test */
    public function view_any_negado_para_role_sem_permissao(): void
    {
        $user = $this->_userComRole('visitor');
        $this->assertFalse($this->policy->viewAny($user));
    }

    // ── create ────────────────────────────────────────────────────────────────

    /** @test */
    public function create_permitido_para_roles_autorizados(): void
    {
        $this->assertTrue($this->policy->create($this->_userComRole('super-admin')),
            "Role 'super-admin' deve poder criar");
    }


    // ── update ────────────────────────────────────────────────────────────────

    /** @test */
    public function update_permitido_para_roles_autorizados(): void
    {
        $model = $this->_modelo(999);
        $this->assertTrue($this->policy->update($this->_userComRole('super-admin'), $model),
            "Role 'super-admin' deve poder actualizar");
    }


    // ── delete ────────────────────────────────────────────────────────────────

    /** @test */
    public function delete_permitido_para_roles_autorizados(): void
    {
        $model = $this->_modelo(999);
        $this->assertTrue($this->policy->delete($this->_userComRole('super-admin'), $model),
            "Role 'super-admin' deve poder eliminar");
    }

    // ── restore / forceDelete ─────────────────────────────────────────────────

    /** @test */
    public function restore_permitido_para_super_admin(): void
    {
        $model = $this->_modelo();
        $this->assertTrue($this->policy->restore($this->_userComRole('super-admin'), $model));
    }

    /** @test */
    public function role_desconhecido_nao_tem_acesso(): void
    {
        $user  = $this->_userComRole('hacker');
        $model = $this->_modelo();

        $this->assertFalse($this->policy->viewAny($user));
        $this->assertFalse($this->policy->create($user));
        $this->assertFalse($this->policy->update($user, $model));
        $this->assertFalse($this->policy->delete($user, $model));
    }
}