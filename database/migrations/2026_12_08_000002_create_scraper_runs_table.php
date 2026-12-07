<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('scraper_runs', function (Blueprint $table) {
            $table->id();
            $table->string('en_status', 20)->default('pending'); // pending, running, success, failed
            $table->boolean('bl_importar')->default(false);      // importar para a BD no fim
            $table->foreignId('it_id_user')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('ts_started_at')->nullable();
            $table->timestamp('ts_finished_at')->nullable();
            $table->integer('it_exit_code')->nullable();
            $table->longText('lt_output')->nullable();
            $table->json('js_resumo')->nullable();
            $table->timestamp('ts_imported_at')->nullable();
            $table->timestamps();

            $table->index(['en_status', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('scraper_runs');
    }
};
