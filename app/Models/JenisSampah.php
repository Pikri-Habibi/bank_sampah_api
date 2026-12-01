<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUlids;

class JenisSampah extends Model
{
    use HasUlids;

    protected $table = 'jenis_sampah';
    protected $primaryKey = 'id_jenis_sampah';

    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'nama_sampah',
        'status',
    ];

    public function uniqueIds(): array
    {
        return ['id_jenis_sampah'];
    }

    public function harga()
    {
        return $this->hasMany(
            HargaSampah::class,
            'id_jenis_sampah',
            'id_jenis_sampah'
        );
    }
}