<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('detail_laporan_penyerahan_induk', function (Blueprint $table) {
            $table->id('id_detail_laporan');

            $table->unsignedBigInteger('id_laporan');
            $table->unsignedBigInteger('id_jenis_sampah');

            // Berat otomatis dari detail setoran yang belum dialokasikan
            $table->decimal('berat_otomatis', 12, 3)->default(0);

            // Berat akhir yang digunakan dalam laporan
            $table->decimal('berat_kg', 12, 3)->default(0);

            // Harga jual ke Bank Sampah Induk
            $table->decimal('harga_per_kg', 15, 2)->default(0);

            // Berat akhir x harga per kg
            $table->decimal('subtotal', 15, 2)->default(0);

            $table->timestamps();

            $table->foreign('id_laporan')
                ->references('id_laporan')
                ->on('laporan_penyerahan_induk')
                ->onDelete('cascade');

            $table->foreign('id_jenis_sampah')
                ->references('id_jenis_sampah')
                ->on('jenis_sampah');

            $table->unique(
                ['id_laporan', 'id_jenis_sampah'],
                'laporan_jenis_sampah_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('detail_laporan_penyerahan_induk');
    }
};