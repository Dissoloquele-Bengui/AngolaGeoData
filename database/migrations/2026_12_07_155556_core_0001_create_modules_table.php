<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tabela base do sistema de navegação — módulos de topo do menu.
     * Sempre gerada: ModuleSeeder / MenuGroupSeeder dependem dela.
     */
    public function up(): void
    {
        Schema::create('modules', function (Blueprint $table) {
            $table->id();

            $table->string('vc_name');
            $table->string('vc_slug')->unique();
            $table->text('tx_description')->nullable();
            $table->string('vc_icon')->nullable();
            $table->integer('it_order')->default(0);
            $table->boolean('bl_is_active')->default(true);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('modules');
    }
};