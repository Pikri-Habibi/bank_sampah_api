<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Model;

class Notifikasi extends Model
{
    use HasUlids;

    protected $table = 'notifikasi_nasabah';

    protected $primaryKey = 'id_notifikasi';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = [
        'id_pengguna_nasabah',
        'judul',
        'pesan',
        'tipe',
        'dibaca',
    ];

    /**
     * Get the columns that should receive a ULID when the model is created.
     *
     * @return array<int, string>
     */
    public function uniqueIds(): array
    {
        return ['id_notifikasi'];
    }

    public function nasabah()
    {
        return $this->belongsTo(
            Nasabah::class,
            'id_pengguna_nasabah',
            'id_pengguna_nasabah'
        );
    }
}
