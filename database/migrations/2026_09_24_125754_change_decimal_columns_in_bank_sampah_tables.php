<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('harga_sampah', function (Blueprint $table) {
            $table->decimal('harga_per_kg', 10, 2)->change();
        });

        Schema::table('nasabah', function (Blueprint $table) {
            $table->decimal('saldo', 10, 2)->default(0)->change();
        });

        Schema::table('penarikan', function (Blueprint $table) {
            $table->decimal('nominal', 10, 2)->change();
        });

        Schema::table('detail_setoran', function (Blueprint $table) {
            $table->decimal('harga_per_kg', 10, 2)->change();
        });
    }

    public function down(): void
    {
        Schema::table('harga_sampah', function (Blueprint $table) {
            $table->decimal('harga_per_kg', 12, 2)->change();
        });

        Schema::table('nasabah', function (Blueprint $table) {
            $table->decimal('saldo', 12, 2)->default(0)->change();
        });

        Schema::table('penarikan', function (Blueprint $table) {
            $table->decimal('nominal', 12, 2)->change();
        });

        Schema::table('detail_setoran', function (Blueprint $table) {
            $table->decimal('harga_per_kg', 12, 2)->change();
        });
    }
};
