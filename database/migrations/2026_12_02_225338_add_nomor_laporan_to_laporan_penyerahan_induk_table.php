<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Tambahkan kolom nomor laporan
        Schema::table('laporan_penyerahan_induk', function (Blueprint $table) {
            $table->string('nomor_laporan', 50)
                ->nullable()
                ->unique()
                ->after('id_laporan');
        });

        // 2. Buat tabel penghitung nomor per tahun
        Schema::create('nomor_laporan_counters', function (Blueprint $table) {
            $table->unsignedSmallInteger('tahun')->primary();
            $table->unsignedInteger('nomor_terakhir')->default(0);
        });

        // 3. Ambil seluruh laporan lama
        $laporanLama = DB::table('laporan_penyerahan_induk')
            ->orderBy('tanggal_laporan')
            ->orderBy('created_at')
            ->orderBy('id_laporan')
            ->get();

        $counter = [];

        $bulanRomawi = [
            1 => 'I',
            2 => 'II',
            3 => 'III',
            4 => 'IV',
            5 => 'V',
            6 => 'VI',
            7 => 'VII',
            8 => 'VIII',
            9 => 'IX',
            10 => 'X',
            11 => 'XI',
            12 => 'XII',
        ];

        // 4. Berikan nomor untuk setiap laporan lama
        foreach ($laporanLama as $laporan) {
            $tanggal = new DateTimeImmutable(
                $laporan->tanggal_laporan
                    ?? $laporan->created_at
                    ?? date('Y-m-d')
            );

            $tahun = (int) $tanggal->format('Y');
            $bulan = (int) $tanggal->format('n');

            $counter[$tahun] = ($counter[$tahun] ?? 0) + 1;

            $nomor = sprintf(
                'LAP/BSI/%03d/%s/%d',
                $counter[$tahun],
                $bulanRomawi[$bulan],
                $tahun
            );

            DB::table('laporan_penyerahan_induk')
                ->where('id_laporan', $laporan->id_laporan)
                ->update([
                    'nomor_laporan' => $nomor,
                ]);
        }

        // 5. Simpan nomor terakhir setiap tahun
        foreach ($counter as $tahun => $nomorTerakhir) {
            DB::table('nomor_laporan_counters')->insert([
                'tahun' => $tahun,
                'nomor_terakhir' => $nomorTerakhir,
            ]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('nomor_laporan_counters');

        Schema::table('laporan_penyerahan_induk', function (Blueprint $table) {
            $table->dropUnique(['nomor_laporan']);
            $table->dropColumn('nomor_laporan');
        });
    }
};
