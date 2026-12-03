<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;

class LaporanPenyerahanInduk extends Model
{
    use HasUlids;

    protected $table = 'laporan_penyerahan_induk';

    public $incrementing = false;
    protected $keyType = 'string';

    protected $primaryKey = 'id_laporan';

    protected $fillable = [
        'tanggal_laporan',
        'status',
    ];

    protected $casts = [
        'tanggal_laporan' => 'date:Y-m-d',
    ];

    protected static function booted(): void
    {
        // Nomor otomatis ketika laporan baru dibuat
        static::creating(function ($laporan) {
            $laporan->nomor_laporan = $laporan->buatNomorLaporan();
        });

        // Buat nomor baru jika tanggal laporan draft diubah
        static::updating(function ($laporan) {
            if ($laporan->isDirty('tanggal_laporan')) {
                $laporan->nomor_laporan = $laporan->buatNomorLaporan();
            }
        });
    }

    protected function buatNomorLaporan(): string
    {
        $tanggal = Carbon::parse($this->tanggal_laporan);

        $tahun = (int) $tanggal->format('Y');
        $bulan = (int) $tanggal->format('n');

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

        return DB::transaction(function () use (
            $tahun,
            $bulan,
            $bulanRomawi
        ) {
            // Pastikan penghitung untuk tahun tersebut tersedia
            DB::table('nomor_laporan_counters')->insertOrIgnore([
                'tahun' => $tahun,
                'nomor_terakhir' => 0,
            ]);

            // Kunci baris agar nomor tidak ganda
            $counter = DB::table('nomor_laporan_counters')
                ->where('tahun', $tahun)
                ->lockForUpdate()
                ->first();

            $nomorBerikutnya = $counter->nomor_terakhir + 1;

            DB::table('nomor_laporan_counters')
                ->where('tahun', $tahun)
                ->update([
                    'nomor_terakhir' => $nomorBerikutnya,
                ]);

            return sprintf(
                'LAP/BSI/%03d/%s/%d',
                $nomorBerikutnya,
                $bulanRomawi[$bulan],
                $tahun
            );
        });
    }

    public function detailLaporan()
    {
        return $this->hasMany(
            DetailLaporanPenyerahanInduk::class,
            'id_laporan',
            'id_laporan'
        );
    }

    public function detailAlokasiSetoran()
    {
        return $this->hasMany(
            DetailSetoranLaporanInduk::class,
            'id_laporan',
            'id_laporan'
        );
    }
}
