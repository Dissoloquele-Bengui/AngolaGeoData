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
        Schema::table('users', function (Blueprint $table) {
            $table->string('vc_name')->after('remember_token');
            $table->string('vc_email')->after('remember_token');
            $table->string('vc_password')->after('remember_token');
            $table->string('fp_profile_photo_path')->nullable()->after('remember_token');
            $table->enum('en_status', ["active", "suspended", "pending"])->after('remember_token');
            $table->foreignId('it_id_role')->nullable()->after('remember_token')->constrained('roles', 'id', 'fk_users_role')->onDelete('cascade');
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign('fk_users_role');
            $table->dropColumn('it_id_role');
            $table->dropColumn('fp_profile_photo_path');
            $table->dropColumn('en_status');
            $table->dropSoftDeletes();
        });
    }
};