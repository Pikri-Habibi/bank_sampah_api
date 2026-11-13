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
        if (Schema::hasTable('nasabah') && ! Schema::hasColumn('nasabah', 'foto_profil')) {
            Schema::table('nasabah', function (Blueprint $table) {
                $table->string('foto_profil')->nullable();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('nasabah') && Schema::hasColumn('nasabah', 'foto_profil')) {
            Schema::table('nasabah', function (Blueprint $table) {
                $table->dropColumn('foto_profil');
            });
        }
    }
};
