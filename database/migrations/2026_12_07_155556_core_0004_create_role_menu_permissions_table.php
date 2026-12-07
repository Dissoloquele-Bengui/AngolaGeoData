<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tabela base do sistema RBAC — permissões concedidas por role, por item de
     * menu e por acção. Sempre gerada: RoleMenuPermissionSeeder depende dela.
     */
    public function up(): void
    {
        Schema::create('role_menu_permissions', function (Blueprint $table) {
            $table->id();

            $table->foreignId('it_id_role')->constrained('roles', 'id', 'fk_rmp_role')->onDelete('cascade');
            $table->foreignId('it_id_menu')->constrained('menus', 'id', 'fk_rmp_menu')->onDelete('cascade');
            $table->foreignId('it_id_action')->constrained('actions', 'id', 'fk_rmp_action')->onDelete('cascade');
            $table->boolean('bl_granted')->default(true);

            $table->timestamps();

            $table->unique(['it_id_role', 'it_id_menu', 'it_id_action'], 'uq_rmp_role_menu_action');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('role_menu_permissions');
    }
};