<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LaporanPenyerahanInduk extends Model
{
    protected $table = 'laporan_penyerahan_induk';

    protected $primaryKey = 'id_laporan';

    protected $fillable = [
        'tanggal_laporan',
        'status',
    ];

    protected $casts = [
        'tanggal_laporan' => 'date:Y-m-d',
    ];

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
