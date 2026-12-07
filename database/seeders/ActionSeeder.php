<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ActionSeeder extends Seeder
{
    public function run(): void
    {
        $actions = [
            // ── Base — presentes em todos os projectos ──────────────────────
            ['vc_name' => 'create',       'tx_description' => 'Criar novos registos.'],
            ['vc_name' => 'read',         'tx_description' => 'Visualizar registos.'],
            ['vc_name' => 'update',       'tx_description' => 'Editar registos existentes.'],
            ['vc_name' => 'delete',       'tx_description' => 'Apagar registos (soft delete).'],
            ['vc_name' => 'restore',      'tx_description' => 'Restaurar registos apagados.'],
            ['vc_name' => 'force_delete', 'tx_description' => 'Apagar registos permanentemente.'],
            // ── Exportable ──────────────────────────────────────────────────
            ['vc_name' => 'export', 'tx_description' => 'Exportar dados para ficheiro.'],
            // ── Sortable ────────────────────────────────────────────────────
            ['vc_name' => 'reorder', 'tx_description' => 'Reordenar registos manualmente.'],
        ];

        foreach ($actions as $action) {
            DB::table('actions')->updateOrInsert(
                ['vc_name' => $action['vc_name']],
                array_merge($action, ['created_at' => now(), 'updated_at' => now()])
            );
        }
    }
}