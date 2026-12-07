<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Permissões iniciais por papel. Idempotente (upsert).
 *
 * - super-admin: acesso total sem linhas nesta tabela (bypass no PermissionResolver)
 *   — é o único que gere Papéis, Acções, Módulos, Grupos de Menu e Menus.
 * - admin: gere os dados nacionais (Divisão Administrativa), corre o scraper
 *   e gere utilizadores.
 *
 * Depois do seed, as permissões editam-se no painel: Sistema → Papéis → editar
 * (matriz Menu × Acção).
 */
class RoleMenuPermissionSeeder extends Seeder
{
    /** @var array<string, array<string, string[]>> papel → rota do menu → acções */
    private const PERMISSOES = [
        'admin' => [
            'geografia.provincia.index'       => ['read', 'create', 'update', 'delete', 'restore', 'export'],
            'geografia.municipio.index'       => ['read', 'create', 'update', 'delete', 'restore', 'export'],
            'geografia.comuna.index'          => ['read', 'create', 'update', 'delete', 'restore'],
            'geografia.distrito.index'        => ['read', 'create', 'update', 'delete', 'restore'],
            'geografia.governador.index'      => ['read', 'create', 'update', 'delete', 'restore'],
            'geografia.vice_governador.index' => ['read', 'create', 'update', 'delete', 'restore'],
            // read = ver execuções; create = correr o scraper e importar os dados
            'geografia.scraper.index'         => ['read', 'create'],
            'sistema.user.index'              => ['read', 'create', 'update', 'delete', 'export'],
        ],
    ];

    public function run(): void
    {
        $roles   = DB::table('roles')->pluck('id', 'vc_name');
        $actions = DB::table('actions')->pluck('id', 'vc_name');
        $menus   = DB::table('menus')->pluck('id', 'vc_route_name');

        $rows = [];
        foreach (self::PERMISSOES as $papel => $porMenu) {
            if (!isset($roles[$papel])) {
                continue;
            }
            foreach ($porMenu as $rota => $accoes) {
                if (!isset($menus[$rota])) {
                    continue;
                }
                foreach ($accoes as $accao) {
                    if (!isset($actions[$accao])) {
                        continue;
                    }
                    $rows[] = [
                        'it_id_role'   => $roles[$papel],
                        'it_id_menu'   => $menus[$rota],
                        'it_id_action' => $actions[$accao],
                        'bl_granted'   => true,
                        'created_at'   => now(),
                        'updated_at'   => now(),
                    ];
                }
            }
        }

        foreach (array_chunk($rows, 100) as $chunk) {
            DB::table('role_menu_permissions')->upsert(
                $chunk,
                ['it_id_role', 'it_id_menu', 'it_id_action'],
                ['bl_granted', 'updated_at']
            );
        }

        // As permissões ficam em cache por papel — limpa para reflectir o seed.
        foreach ($roles as $id) {
            \App\Services\Auth\PermissionResolver::forgetCache((int) $id);
        }

        $this->command?->info('RoleMenuPermissionSeeder: ' . count($rows) . ' permissões semeadas.');
    }
}
