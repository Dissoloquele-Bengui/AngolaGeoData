<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * A fonte chama "Densidade Populacional" a um valor que é a população total
 * da província (Luanda: "8 816 297"). A coluna passa a it_populacao (inteiro)
 * e os valores existentes são convertidos ("8 816 297" → 8816297; "00" → null).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('provincias', function (Blueprint $table) {
            $table->unsignedBigInteger('it_populacao')->nullable()->after('vc_etnias');
        });

        DB::table('provincias')->select('id', 'vc_densidade_populacional')->orderBy('id')->each(function ($p) {
            $digitos = preg_replace('/\D/', '', (string) $p->vc_densidade_populacional);
            $valor = ($digitos === '' || (int) $digitos === 0) ? null : (int) $digitos;
            DB::table('provincias')->where('id', $p->id)->update(['it_populacao' => $valor]);
        });

        Schema::table('provincias', function (Blueprint $table) {
            $table->dropColumn('vc_densidade_populacional');
        });
    }

    public function down(): void
    {
        Schema::table('provincias', function (Blueprint $table) {
            $table->string('vc_densidade_populacional')->nullable();
        });

        DB::table('provincias')->select('id', 'it_populacao')->orderBy('id')->each(function ($p) {
            DB::table('provincias')->where('id', $p->id)->update([
                'vc_densidade_populacional' => $p->it_populacao === null ? null : number_format($p->it_populacao, 0, '', ' '),
            ]);
        });

        Schema::table('provincias', function (Blueprint $table) {
            $table->dropColumn('it_populacao');
        });
    }
};
