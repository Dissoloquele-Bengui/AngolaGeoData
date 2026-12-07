<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Os CRUDs de RBAC vindos do banco-sol (Acções, Módulos, Grupos de Menu e
 * Menus) têm reciclagem (eliminar, restaurar, eliminados). As tabelas base
 * do Express Code não tinham deleted_at.
 */
return new class extends Migration
{
    private const TABELAS = ['actions', 'modules', 'menu_groups', 'menus'];

    public function up(): void
    {
        foreach (self::TABELAS as $tabela) {
            if (!Schema::hasColumn($tabela, 'deleted_at')) {
                Schema::table($tabela, fn (Blueprint $table) => $table->softDeletes());
            }
        }
    }

    public function down(): void
    {
        foreach (self::TABELAS as $tabela) {
            if (Schema::hasColumn($tabela, 'deleted_at')) {
                Schema::table($tabela, fn (Blueprint $table) => $table->dropSoftDeletes());
            }
        }
    }
};
