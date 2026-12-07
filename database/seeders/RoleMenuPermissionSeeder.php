<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Semeia as permissões iniciais por role a partir das policies definidas no JSON.
 * Usa upsert — é seguro correr múltiplas vezes (idempotente).
 *
 * Mapeamento policy → action:
 *   viewAny / view  → read
 *   create          → create
 *   update          → update
 *   delete          → delete
 *   restore         → restore
 *   forceDelete     → force_delete
 *   [exportable]    → export
 *   [importable]    → import
 *   [versioned]     → publish
 *   [sortable]      → reorder
 *
 * Gerado automaticamente — não editar manualmente.
 */
class RoleMenuPermissionSeeder extends Seeder
{
    public function run(): void
    {
        // ── Lookups base ──────────────────────────────────────────────────────
        $roles   = DB::table('roles')->pluck('id', 'vc_name');
        $actions = DB::table('actions')->pluck('id', 'vc_name');
        $menus   = DB::table('menus')->pluck('id', 'vc_route_name');

        $rows = [];

        // ── Permissões por entidade ───────────────────────────────────────────

        // Papel
        // Mapeamento: role → lista de action names













        // Utilizador
        // Mapeamento: role → lista de action names











        if (isset($roles['admin'], $menus['sistema.user.index'])) {
            if (isset($actions['read'])) {
                $rows[] = [
                    'it_id_role'   => $roles['admin'],
                    'it_id_menu'   => $menus['sistema.user.index'],
                    'it_id_action' => $actions['read'],
                    'bl_granted'   => true,
                    'created_at'   => now(),
                    'updated_at'   => now(),
                ];
            }
            if (isset($actions['create'])) {
                $rows[] = [
                    'it_id_role'   => $roles['admin'],
                    'it_id_menu'   => $menus['sistema.user.index'],
                    'it_id_action' => $actions['create'],
                    'bl_granted'   => true,
                    'created_at'   => now(),
                    'updated_at'   => now(),
                ];
            }
            if (isset($actions['update'])) {
                $rows[] = [
                    'it_id_role'   => $roles['admin'],
                    'it_id_menu'   => $menus['sistema.user.index'],
                    'it_id_action' => $actions['update'],
                    'bl_granted'   => true,
                    'created_at'   => now(),
                    'updated_at'   => now(),
                ];
            }
            if (isset($actions['delete'])) {
                $rows[] = [
                    'it_id_role'   => $roles['admin'],
                    'it_id_menu'   => $menus['sistema.user.index'],
                    'it_id_action' => $actions['delete'],
                    'bl_granted'   => true,
                    'created_at'   => now(),
                    'updated_at'   => now(),
                ];
            }
            if (isset($actions['export'])) {
                $rows[] = [
                    'it_id_role'   => $roles['admin'],
                    'it_id_menu'   => $menus['sistema.user.index'],
                    'it_id_action' => $actions['export'],
                    'bl_granted'   => true,
                    'created_at'   => now(),
                    'updated_at'   => now(),
                ];
            }
        }


        // ── Upsert em lotes de 100 ────────────────────────────────────────────
        foreach (array_chunk($rows, 100) as $chunk) {
            DB::table('role_menu_permissions')->upsert(
                $chunk,
                ['it_id_role', 'it_id_menu', 'it_id_action'],  // unique keys
                ['bl_granted', 'updated_at']                     // campos a actualizar
            );
        }

        $this->command->info('RoleMenuPermissionSeeder: ' . count($rows) . ' permissões semeadas.');
    }
}