<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('municipios', function (Blueprint $table) {
            $table->id();

            $table->string('vc_nome');
            $table->string('vc_administrador')->nullable();
            $table->date('dt_data_fundacao')->nullable();
            $table->integer('it_numero_comunas')->nullable();
            $table->integer('it_numero_distritos')->nullable();

            $table->foreignId('it_id_provincia')->constrained('provincias', 'id', 'fk_municipios_provincia')->onDelete('cascade');

            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('municipios');
    }
};