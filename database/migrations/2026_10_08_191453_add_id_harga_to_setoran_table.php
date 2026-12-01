<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('setoran', function (Blueprint $table) {
            $table->ulid('id_harga')->nullable()->after('id_pengguna_petugas');
            $table->foreign('id_harga')->references('id_harga')->on('harga_sampah')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('setoran', function (Blueprint $table) {
            $table->dropForeign(['id_harga']);
            $table->dropColumn('id_harga');
        });
    }
};
