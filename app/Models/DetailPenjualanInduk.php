<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetailPenjualanInduk extends Model
{
    protected $table = 'detail_penjualan_induk';
    protected $primaryKey = 'id_detail_penjualan';
    protected $guarded = [];

    protected $casts = [
        'berat_kg' => 'decimal:3',
        'harga_per_kg' => 'decimal:2',
        'subtotal' => 'decimal:2',
    ];

    public function transaksi()
    {
        return $this->belongsTo(TransaksiKeuangan::class, 'id_transaksi_keuangan', 'id_transaksi_keuangan');
    }

    public function jenisSampah()
    {
        return $this->belongsTo(JenisSampah::class, 'id_jenis_sampah', 'id_jenis_sampah');
    }
}
