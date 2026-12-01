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
        Schema::create('setoran', function (Blueprint $table) {
            $table->ulid('id_setoran')->primary();
            $table->ulid('id_pengguna_nasabah');
            $table->foreign('id_pengguna_nasabah')->references('id_pengguna_nasabah')->on('nasabah')->cascadeOnDelete();
$table->ulid('id_pengguna_petugas');
            $table->foreign('id_pengguna_petugas')->references('id_pengguna_petugas')->on('petugas')->cascadeOnDelete();
$table->ulid('id_harga')->nullable();
            $table->foreign('id_harga')->references('id_harga')->on('harga_sampah')->cascadeOnDelete();

            $table->date('tgl_setoran');
            $table->string('status');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('setoran');
    }
};
