<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tabela de auditoria dedicada para Utilizador.
     * Gerada automaticamente pela capability "auditable".
     *
     * Regista apenas os campos que mudaram em cada operação,
     * sem tabela polimórfica partilhada.
     */
    public function up(): void
    {
        Schema::create('users_histories', function (Blueprint $table) {
            $table->id();

            $table->foreignId('it_id_user')
                  ->constrained(
                      table: 'users',
                      indexName: 'users_hist_user_fk'
                  )
                  ->onDelete('cascade');
                  
            $table->foreignId('it_id_changed_by')
                  ->nullable()
                  ->constrained(
                      table: 'users',
                      indexName: 'users_hist_chby_fk'
                  )
                  ->onDelete('set null');





            $table->enum('en_action', ['created', 'updated', 'deleted']);

            $table->json('js_changed_fields')->nullable();

            $table->timestamp('ts_occurred_at')->useCurrent();

            // Índices para consulta eficiente na timeline do show
            $table->index(
                ['it_id_user', 'ts_occurred_at'],
                'users_hist_idx'
            );
            $table->index(
                'it_id_changed_by',
                'users_hist_chby_idx'
            );
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('users_histories');
    }
};