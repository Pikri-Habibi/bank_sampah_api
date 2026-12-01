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
    Schema::create('petugas', function (Blueprint $table) {
        $table->ulid('id_pengguna_petugas')->primary();
        $table->ulid('user_id');
            $table->foreign('user_id')->references('id')->on('users')->cascadeOnDelete();
$table->string('nama_lengkap');
        $table->string('no_telepon');
        $table->timestamps();
    });
}

public function down(): void
{
    Schema::dropIfExists('petugas');
}
};
