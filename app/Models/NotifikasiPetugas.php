<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUlids;

class NotifikasiPetugas extends Model
{
        use HasUlids;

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