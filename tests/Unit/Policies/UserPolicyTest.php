<?php

namespace Tests\Unit\Policies;

use App\Models\User;
use App\Policies\UserPolicy;
use Tests\TestCase;

/**
 * UserPolicy — o admin gere utilizadores (ler, criar, editar, eliminar),
 * mas não restaura nem elimina permanentemente; isso fica com o super-admin.
 */
class UserPolicyTest extends TestCase
{
    use ComPermissoes;

    private UserPolicy $policy;

    protected function setUp(): void
    {
        parent::setUp();
        $this->prepararPermissoes();
        $this->policy = new UserPolicy();
    }

    public function test_admin_gere_utilizadores(): void
    {
        $admin = $this->utilizadorComPapel('admin');
        $outro = $this->utilizadorComPapel('leitor');

        $this->assertTrue($this->policy->viewAny($admin));
        $this->assertTrue($this->policy->view($admin, $outro));
        $this->assertTrue($this->policy->create($admin));
        $this->assertTrue($this->policy->update($admin, $outro));
        $this->assertTrue($this->policy->delete($admin, $outro));
    }

    public function test_admin_nao_restaura_nem_elimina_permanentemente(): void
    {
        $admin = $this->utilizadorComPapel('admin');
        $outro = $this->utilizadorComPapel('leitor');

        $this->assertFalse($this->policy->restore($admin, $outro));
        $this->assertFalse($this->policy->forceDelete($admin, $outro));
    }

    public function test_super_admin_pode_tudo(): void
    {
        $sa = $this->utilizadorComPapel('super-admin');
        $outro = $this->utilizadorComPapel('leitor');

        $this->assertTrue($this->policy->restore($sa, $outro));
        $this->assertTrue($this->policy->forceDelete($sa, $outro));
    }

    public function test_papel_sem_permissoes_nao_ve_utilizadores(): void
    {
        $leitor = $this->utilizadorComPapel('leitor');

        $this->assertFalse($this->policy->viewAny($leitor));
        $this->assertFalse($this->policy->view($leitor, $this->utilizadorComPapel('admin')));
    }
}
