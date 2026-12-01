<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUlids;

class DetailPenjualanInduk extends Model
{
        use HasUlids;

    protected $table = 'detail_penjualan_induk';
    public $incrementing = false;
    protected $keyType = 'string';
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
