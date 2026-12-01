<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUlids;

class TransaksiKeuangan extends Model
{
        use HasUlids;

    protected $table = 'transaksi_keuangan';
    protected $primaryKey = 'id_transaksi_keuangan';

    public $incrementing = false;
    protected $keyType = 'string';
    protected $guarded = [];

    protected $casts = [
        'nominal' => 'decimal:2',
        'tanggal_transaksi' => 'date',
    ];

    public function pencatat()
    {
        return $this->belongsTo(User::class, 'id_user');
    }

    public function penarikan()
    {
        return $this->belongsTo(Penarikan::class, 'id_penarikan');
    }

    public function detailPenjualan()
    {
        return $this->hasMany(DetailPenjualanInduk::class, 'id_transaksi_keuangan', 'id_transaksi_keuangan');
    }
}
