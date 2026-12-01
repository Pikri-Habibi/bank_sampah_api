<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUlids;

class DetailSetoranLaporanInduk extends Model
{
        use HasUlids;

    protected $table = 'detail_setoran_laporan_induk';

    public $incrementing = false;
    protected $keyType = 'string';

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