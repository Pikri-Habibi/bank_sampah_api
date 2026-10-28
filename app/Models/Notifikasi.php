<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Notifikasi extends Model
{
    protected $table = 'notifikasis';

    protected $fillable = [
        'id_pengguna_nasabah',
        'id_pengguna_petugas',
        'judul',
        'pesan',
        'tipe',
        'dibaca',
    ];

    // Relasi ke Nasabah
    public function nasabah()
    {
        return $this->belongsTo(
            Nasabah::class,
            'id_pengguna_nasabah',
            'id_pengguna_nasabah'
        );
    }

    // Relasi ke Petugas
    public function petugas()
    {
        return $this->belongsTo(
            Petugas::class,
            'id_pengguna_petugas',
            'id_pengguna_petugas'
        );
    }
}