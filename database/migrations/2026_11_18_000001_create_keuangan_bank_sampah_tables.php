<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Baris tunggal untuk mengunci dan menyimpan saldo kas terkini.
        Schema::create('saldo_kas', function (Blueprint $table) {
            $table->unsignedTinyInteger('id')->primary();
            $table->decimal('saldo_terkini', 15, 2)->default(0);
            $table->timestamps();
        });

        DB::table('saldo_kas')->insert([
            'id' => 1,
            'saldo_terkini' => 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        Schema::create('transaksi_keuangan', function (Blueprint $table) {
            $table->ulid('id_transaksi_keuangan')->primary();
            $table->string('kode_transaksi')->unique();
            $table->enum('jenis_transaksi', ['pemasukan', 'pengeluaran']);
            $table->string('kategori', 50);
            $table->decimal('nominal', 15, 2);
            $table->date('tanggal_transaksi');
            $table->text('keterangan')->nullable();
            $table->string('bukti_transaksi')->nullable();
            $table->ulid('id_user');
            $table->foreign('id_user')->references('id')->on('users')->restrictOnDelete();
            $table->ulid('id_penarikan')->nullable()->unique();
            $table->foreign('id_penarikan')->references('id_penarikan')->on('penarikan')->nullOnDelete();
            $table->timestamps();

            $table->index(['jenis_transaksi', 'tanggal_transaksi']);
            $table->index('kategori');
        });

        Schema::create('detail_penjualan_induk', function (Blueprint $table) {
            $table->ulid('id_detail_penjualan')->primary();
            $table->ulid('id_transaksi_keuangan');
            $table->foreign('id_transaksi_keuangan')->references('id_transaksi_keuangan')->on('transaksi_keuangan')->cascadeOnDelete();
            $table->ulid('id_jenis_sampah');
            $table->foreign('id_jenis_sampah')->references('id_jenis_sampah')->on('jenis_sampah')->restrictOnDelete();
            $table->decimal('berat_kg', 12, 3);
            $table->decimal('harga_per_kg', 15, 2);
            $table->decimal('subtotal', 15, 2);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('detail_penjualan_induk');
        Schema::dropIfExists('transaksi_keuangan');
        Schema::dropIfExists('saldo_kas');
    }
};
