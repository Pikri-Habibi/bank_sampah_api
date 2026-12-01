<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUlids;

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
