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
        Schema::create('notifikasi_nasabah', function (Blueprint $table) {
            $table->id('id_notifikasi');
            $table->unsignedBigInteger('id_pengguna_nasabah');
            $table->string('judul', 150);
            $table->text('pesan');
            $table->string('tipe', 30)->default('informasi');
            $table->boolean('dibaca')->default(false);
            $table->timestamps();

            $table->index('id_pengguna_nasabah');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('notifikasi_nasabah');
    }
};
