<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetailSetoranLaporanInduk extends Model
{
    protected $table = 'detail_setoran_laporan_induk';

    protected $primaryKey = 'id_detail_alokasi';

    protected $fillable = [
        'id_laporan',
        'id_detail_laporan',
        'id_detail',
    ];

    public function laporan()
    {
        return $this->belongsTo(
            LaporanPenyerahanInduk::class,
            'id_laporan',
            'id_laporan'
        );
    }

    public function detailLaporan()
    {
        return $this->belongsTo(
            DetailLaporanPenyerahanInduk::class,
            'id_detail_laporan',
            'id_detail_laporan'
        );
    }

    public function detailSetoran()
    {
        return $this->belongsTo(
            DetailSetoran::class,
            'id_detail',
            'id_detail'
        );
    }
}