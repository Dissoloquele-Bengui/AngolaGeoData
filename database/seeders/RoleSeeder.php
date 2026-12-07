<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        $roles = [
            // ── Base — presentes em todos os projectos ──────────────────────
            [
                'vc_name'        => 'super-admin',
                'tx_description' => 'Acesso total ao sistema, bypass de todas as permissões.',
            ],
            [
                'vc_name'        => 'admin',
                'tx_description' => 'Administrador com acesso às operações base do sistema.',
            ],
        ];

        foreach ($roles as $role) {
            DB::table('roles')->updateOrInsert(
                ['vc_name' => $role['vc_name']],
                array_merge($role, ['created_at' => now(), 'updated_at' => now()])
            );
        }
    }
}