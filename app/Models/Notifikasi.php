<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUlids;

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

    public function nasabah()
    {
        return $this->belongsTo(
            Nasabah::class,
            'id_pengguna_nasabah',
            'id_pengguna_nasabah'
        );
    }
}
