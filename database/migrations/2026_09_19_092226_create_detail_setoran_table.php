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
    Schema::create('detail_setoran', function (Blueprint $table) {
        $table->ulid('id_detail')->primary();
        $table->ulid('id_setoran');
            $table->foreign('id_setoran')->references('id_setoran')->on('setoran')->cascadeOnDelete();
$table->ulid('id_jenis_sampah');
            $table->foreign('id_jenis_sampah')->references('id_jenis_sampah')->on('jenis_sampah')->cascadeOnDelete();
$table->decimal('total_berat', 4, 2);
        $table->decimal('harga_per_kg', 8, 2);
        $table->timestamps();
    });
}

public function down(): void
{
    Schema::dropIfExists('detail_setoran');
}
};
