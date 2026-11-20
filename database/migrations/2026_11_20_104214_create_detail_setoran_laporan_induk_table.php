<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('detail_setoran_laporan_induk', function (Blueprint $table) {
            $table->id('id_detail_alokasi');

            $table->unsignedBigInteger('id_laporan');
            $table->unsignedBigInteger('id_detail_laporan');
            $table->unsignedBigInteger('id_detail');

            $table->timestamps();

            $table->foreign('id_laporan')
                ->references('id_laporan')
                ->on('laporan_penyerahan_induk')
                ->onDelete('cascade');

            $table->foreign('id_detail_laporan')
                ->references('id_detail_laporan')
                ->on('detail_laporan_penyerahan_induk')
                ->onDelete('cascade');

            $table->foreign('id_detail')
                ->references('id_detail')
                ->on('detail_setoran');

            // Satu detail setoran hanya boleh masuk ke satu laporan
            $table->unique('id_detail', 'detail_setoran_laporan_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('detail_setoran_laporan_induk');
    }
};