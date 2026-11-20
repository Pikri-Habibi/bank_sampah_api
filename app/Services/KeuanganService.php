<?php

namespace App\Services;

use App\Models\TransaksiKeuangan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class KeuanganService
{
    /**
     * Catat pergerakan kas. Panggil dari dalam DB::transaction().
     * Baris saldo_kas dikunci agar dua pembayaran tidak memakai kas yang sama.
     */
    public static function catat(array $data): TransaksiKeuangan
    {
        $kas = DB::table('saldo_kas')->where('id', 1)->lockForUpdate()->first();

        if (!$kas) {
            throw new \RuntimeException('Data saldo kas belum tersedia. Jalankan migrasi keuangan.');
        }

        $nominal = round((float) $data['nominal'], 2);

        if ($nominal <= 0) {
            throw ValidationException::withMessages([
                'nominal' => 'Nominal transaksi harus lebih dari nol.',
            ]);
        }

        $saldoSebelum = (float) $kas->saldo_terkini;
        $saldoSesudah = $data['jenis_transaksi'] === 'pemasukan'
            ? $saldoSebelum + $nominal
            : $saldoSebelum - $nominal;

        if ($saldoSesudah < 0) {
            throw ValidationException::withMessages([
                'nominal' => 'Kas tunai bank sampah tidak mencukupi untuk transaksi ini.',
            ]);
        }

        $transaksi = TransaksiKeuangan::create([
            'kode_transaksi' => 'KAS-' . now()->format('YmdHis') . '-' . Str::upper(Str::random(5)),
            'jenis_transaksi' => $data['jenis_transaksi'],
            'kategori' => $data['kategori'],
            'nominal' => $nominal,
            'tanggal_transaksi' => $data['tanggal_transaksi'] ?? today(),
            'keterangan' => $data['keterangan'] ?? null,
            'bukti_transaksi' => $data['bukti_transaksi'] ?? null,
            'id_user' => $data['id_user'],
            'id_penarikan' => $data['id_penarikan'] ?? null,
        ]);

        DB::table('saldo_kas')->where('id', 1)->update([
            'saldo_terkini' => $saldoSesudah,
            'updated_at' => now(),
        ]);

        return $transaksi;
    }
}
