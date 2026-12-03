<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Model;

class Setoran extends Model
{
    use HasUlids;

    protected $table = 'setoran';

    protected $primaryKey = 'id_setoran';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $guarded = [];

    /**
     * Get the columns that should receive a ULID when the model is created.
     *
     * @return array<int, string>
     */
    public function uniqueIds(): array
    {
        return ['id_setoran'];
    }

    // Relasi ke tabel Nasabah
    public function nasabah()
    {
        return $this->belongsTo(Nasabah::class, 'id_pengguna_nasabah');
    }

    // Relasi ke tabel Petugas
    public function petugas()
    {
        return $this->belongsTo(Petugas::class, 'id_pengguna_petugas');
    }

    // Relasi ke tabel Detail Setoran
    public function detailSetoran()
    {
        return $this->hasMany(DetailSetoran::class, 'id_setoran');
    }
}
