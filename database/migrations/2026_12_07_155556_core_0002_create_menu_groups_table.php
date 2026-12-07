<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tabela base do sistema de navegação — grupos de menu dentro de um módulo.
     * Sempre gerada: MenuGroupSeeder / MenuSeeder dependem dela.
     */
    public function up(): void
    {
        Schema::create('menu_groups', function (Blueprint $table) {
            $table->id();

            $table->foreignId('it_id_module')->constrained('modules', 'id', 'fk_menu_groups_module')->onDelete('cascade');
            $table->string('vc_name');
            $table->string('vc_slug');
            $table->text('tx_description')->nullable();
            $table->string('vc_icon')->nullable();
            $table->integer('it_order')->default(0);
            $table->boolean('bl_is_active')->default(true);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('menu_groups');
    }
};