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
        Schema::create('vice_governadores', function (Blueprint $table) {
            $table->id();

            $table->string('vc_nome');
            $table->string('vc_setor')->nullable();
            $table->date('dt_data_nomeacao')->nullable();
            $table->string('vc_imagem')->nullable();

            $table->foreignId('it_id_provincia')->constrained('provincias', 'id', 'fk_vice_governadores_provincia')->onDelete('cascade');

            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vice_governadores');
    }
};