<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUlids;

class DetailSetoran extends Model
{
    use HasUlids;

    protected $table = 'detail_setoran';
    protected $primaryKey = 'id_detail';

    public $incrementing = false;
    protected $keyType = 'string';

    protected $guarded = [];

    public function uniqueIds(): array
    {
        return ['id_detail'];
    }

    // Relasi ke tabel Setoran
    public function setoran()
    {
        return $this->belongsTo(Setoran::class, 'id_setoran', 'id_setoran');
    }

    // Relasi ke tabel Jenis Sampah
    public function jenisSampah()
    {
        return $this->belongsTo(
            JenisSampah::class,
            'id_jenis_sampah',
            'id_jenis_sampah'
        );
    }
}