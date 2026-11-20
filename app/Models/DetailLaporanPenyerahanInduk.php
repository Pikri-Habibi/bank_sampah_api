<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetailLaporanPenyerahanInduk extends Model
{
    protected $table = 'detail_laporan_penyerahan_induk';

    protected $primaryKey = 'id_detail_laporan';

    protected $fillable = [
        'id_laporan',
        'id_jenis_sampah',
        'berat_otomatis',
        'berat_kg',
        'harga_per_kg',
        'subtotal',
    ];

    protected $casts = [
        'berat_otomatis' => 'decimal:3',
        'berat_kg' => 'decimal:3',
        'harga_per_kg' => 'decimal:2',
        'subtotal' => 'decimal:2',
    ];

    public function laporan()
    {
        return $this->belongsTo(
            LaporanPenyerahanInduk::class,
            'id_laporan',
            'id_laporan'
        );
    }

    public function jenisSampah()
    {
        return $this->belongsTo(
            JenisSampah::class,
            'id_jenis_sampah',
            'id_jenis_sampah'
        );
    }

    public function detailAlokasiSetoran()
    {
        return $this->hasMany(
            DetailSetoranLaporanInduk::class,
            'id_detail_laporan',
            'id_detail_laporan'
        );
    }
}