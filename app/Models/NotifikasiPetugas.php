<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NotifikasiPetugas extends Model
{
    protected $table = 'notifikasis';

    protected $primaryKey = 'id';

    protected $fillable = [
        'id_pengguna_petugas',
        'judul',
        'pesan',
        'tipe',
        'dibaca',
    ];

    public function petugas()
    {
        return $this->belongsTo(
            Petugas::class,
            'id_pengguna_petugas',
            'id_pengguna_petugas'
        );
    }
}