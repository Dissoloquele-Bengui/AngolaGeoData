<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tabela base do sistema de navegação — itens de menu (uma entrada por rota index).
     * Sempre gerada: MenuSeeder / RoleMenuPermissionSeeder dependem dela.
     */
    public function up(): void
    {
        Schema::create('menus', function (Blueprint $table) {
            $table->id();

            $table->foreignId('it_id_group')->constrained('menu_groups', 'id', 'fk_menus_group')->onDelete('cascade');
            $table->string('vc_name');
            $table->string('vc_slug');
            $table->string('vc_route_name')->unique();
            $table->string('vc_icon')->nullable();
            $table->integer('it_order')->default(0);
            $table->boolean('bl_is_active')->default(true);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('menus');
    }
};