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
        Schema::create('provincias', function (Blueprint $table) {
            $table->id();

            $table->integer('it_codigo');
            $table->string('vc_nome');
            $table->string('vc_capital')->nullable();
            $table->string('vc_linguas')->nullable();
            $table->string('vc_etnias')->nullable();
            $table->string('vc_extensao')->nullable();
            $table->string('vc_densidade_populacional')->nullable();
            $table->date('dt_data_fundacao')->nullable();
            $table->integer('it_numero_municipios')->nullable();


            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('provincias');
    }
};