<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUlids;

class Petugas extends Model
{
    use HasUlids;

    protected $table = 'petugas';
    protected $primaryKey = 'id_pengguna_petugas';

    public $incrementing = false;
    protected $keyType = 'string';

    protected $guarded = [];

    // Relasi ke tabel User
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Relasi ke tabel Setoran
    public function setoran()
    {
        return $this->hasMany(Setoran::class, 'id_pengguna_petugas');
    }
}