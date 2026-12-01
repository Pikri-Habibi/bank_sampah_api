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
    Schema::create('penarikan', function (Blueprint $table) {
        $table->ulid('id_penarikan')->primary();
        $table->ulid('id_pengguna_nasabah');
            $table->foreign('id_pengguna_nasabah')->references('id_pengguna_nasabah')->on('nasabah')->cascadeOnDelete();
$table->decimal('nominal', 12, 2);
        $table->date('tgl_pengajuan');
        $table->timestamps();
    });
}

public function down(): void
{
    Schema::dropIfExists('penarikan');
}
};
