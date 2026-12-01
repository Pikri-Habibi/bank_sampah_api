<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUlids;

class Admin extends Model
{
    use HasUlids;

    protected $table = 'admin';
    protected $primaryKey = 'id_pengguna_admin';

    public $incrementing = false;
    protected $keyType = 'string';

    protected $guarded = [];

    public function uniqueIds(): array
    {
        return ['id_pengguna_admin'];
    }

    // Relasi ke tabel User
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Relasi ke tabel Harga Sampah
    public function hargaSampah()
    {
        return $this->hasMany(HargaSampah::class, 'id_pengguna_admin');
    }
}