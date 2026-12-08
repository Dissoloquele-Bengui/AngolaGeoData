<?php

namespace Tests\Unit\Policies;

use App\Models\Action;
use App\Models\Menu;
use App\Models\Role;
use App\Models\RoleMenuPermission;
use App\Models\User;
use Database\Seeders\ActionSeeder;
use Database\Seeders\MenuGroupSeeder;
use Database\Seeders\MenuSeeder;
use Database\Seeders\ModuleSeeder;
use Database\Seeders\RoleMenuPermissionSeeder;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

/** Papéis, menus e permissões iniciais (os mesmos do seed de produção). */
trait ComPermissoes
{
    use RefreshDatabase;

    protected function prepararPermissoes(): void
    {
        $this->seed([RoleSeeder::class, ActionSeeder::class, ModuleSeeder::class,
                     MenuGroupSeeder::class, MenuSeeder::class, RoleMenuPermissionSeeder::class]);
        Role::firstOrCreate(['vc_name' => 'leitor']);
    }

    protected function utilizadorComPapel(string $papel): User
    {
        return User::factory()->create(['it_id_role' => Role::where('vc_name', $papel)->value('id')]);
    }

    protected function conceder(string $papel, string $rota, string $accao): void
    {
        RoleMenuPermission::create([
            'it_id_role'   => Role::where('vc_name', $papel)->value('id'),
            'it_id_menu'   => Menu::where('vc_route_name', $rota)->value('id'),
            'it_id_action' => Action::where('vc_name', $accao)->value('id'),
            'bl_granted'   => true,
        ]);
    }
}
