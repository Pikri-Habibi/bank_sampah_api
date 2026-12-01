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
    Schema::create('harga_sampah', function (Blueprint $table) {
        $table->ulid('id_harga')->primary();

        $table->ulid('id_jenis_sampah');
        $table->foreign('id_jenis_sampah')->references('id_jenis_sampah')->on('jenis_sampah')->cascadeOnDelete();

        $table->ulid('id_pengguna_admin')->nullable();

        $table->decimal('harga_per_kg', 6, 2);

        $table->date('tanggal_berlaku');

        $table->boolean('status')->default(true);

        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('harga_sampah');
    }
};
