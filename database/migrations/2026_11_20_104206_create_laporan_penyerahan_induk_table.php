<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('laporan_penyerahan_induk', function (Blueprint $table) {
            $table->ulid('id_laporan')->primary();

            $table->date('tanggal_laporan');

            $table->enum('status', [
                'draft',
                'siap_diserahkan',
                'sudah_diserahkan',
            ])->default('draft');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('laporan_penyerahan_induk');
    }
};