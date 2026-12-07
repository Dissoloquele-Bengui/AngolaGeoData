<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

/**
 * DatabaseSeeder — Orquestrador principal gerado pelo Express Code.
 *
 * Executa seeders na ordem correta (respeitando dependências FK)
 * e factories de todas as entidades em ambiente de desenvolvimento.
 */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('🚀 Iniciando Database Seeding...');

        // ====================== INFRAESTRUTURA ======================
        $this->call([
            // ── 1. Auth base ────────────────────────────────────────────────
            // Sem dependências externas
            RoleSeeder::class,
            ActionSeeder::class,

            // ── 2. Utilizador inicial ───────────────────────────────────────
            // Depende de: roles
            UserSeeder::class,

            // ── 3. Navegação — 3 níveis ─────────────────────────────────────
            // Depende de: nada
            ModuleSeeder::class,
            // Depende de: modules
            MenuGroupSeeder::class,
            // Depende de: groups
            MenuSeeder::class,

            // ── 4. Permissões ───────────────────────────────────────────────
            // Depende de: roles + menus + actions
            RoleMenuPermissionSeeder::class,
        ]);


        // ====================== DADOS DE ANGOLA ======================
        // Dados reais (database/data/angola_municipios.json) — não usar
        // factories aqui: dados fictícios misturar-se-iam com os oficiais.
        $this->call(AngolaGeoDataSeeder::class);

        $this->command->info('🎉 Database seeding finalizado!');
    }
}