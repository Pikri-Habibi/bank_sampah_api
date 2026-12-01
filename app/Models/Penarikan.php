<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUlids;

class Penarikan extends Model
{
    use HasUlids;

    protected $table = 'penarikan';
    protected $primaryKey = 'id_penarikan';

    public $incrementing = false;
    protected $keyType = 'string';

    protected $guarded = [];

    protected $casts = [
        'nominal' => 'decimal:2',
        'tgl_pengajuan' => 'date',
        'tanggal_verifikasi' => 'datetime',
    ];

    public function uniqueIds(): array
    {
        return ['id_penarikan'];
    }

    // Relasi ke tabel Nasabah
    public function nasabah()
    {
        return $this->belongsTo(
            Nasabah::class,
            'id_pengguna_nasabah',
            'id_pengguna_nasabah'
        );
    }

    // Relasi ke Petugas yang melakukan verifikasi
    public function petugas()
    {
        return $this->belongsTo(
            User::class,
            'id_petugas'
        );
    }
}