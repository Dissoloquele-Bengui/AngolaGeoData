<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tabela polimórfica de media para Utilizadores.
     *
     * Suporta imagens, documentos e qualquer tipo de ficheiro.
     * Pode ser partilhada entre entidades (morph).
     */
    public function up(): void
    {
        Schema::create('users_media', function (Blueprint $table) {
            $table->id();

            $table->foreignId('it_id_user')
                  ->constrained(
                      table: 'users',
                      indexName: 'users_media_user_fk'
                  )
                  ->onDelete('cascade');

            $table->string('vc_collection', 100)
                  ->default('default')
                  ->comment('Colecção: default, gallery, documents, avatars...');

            $table->string('vc_file_name')->comment('Nome original do ficheiro');
            $table->string('vc_path')->comment('Caminho no storage');
            $table->string('vc_disk', 50)->default('public')->comment('Disco do storage');
            $table->string('vc_mime_type', 100)->nullable()->comment('Tipo MIME');

            $table->enum('en_type', ['image', 'document', 'video', 'audio', 'other'])
                  ->default('other');

            $table->unsignedBigInteger('it_file_size')->nullable()->comment('Tamanho em bytes');
            $table->integer('it_order')->default(0)->comment('Ordem de exibição');

            $table->foreignId('it_id_uploaded_by')
                  ->nullable()
                  ->constrained(
                      table: 'users',
                      indexName: 'users_media_upby_fk'
                  )
                  ->onDelete('set null');

            $table->timestamps();

            // Índices
            $table->index('it_id_user', 'users_media_user_idx');
            $table->index(['it_id_user', 'vc_collection'], 'users_media_coll_idx');
           
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('users_media');
    }
};