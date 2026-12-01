<?php

    namespace App\Models;

    use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUlids;

    class HargaSampah extends Model
    {
            use HasUlids;

        protected $table = 'harga_sampah';

        protected $primaryKey = 'id_harga';

        public $incrementing = false;
        protected $keyType = 'string';

        protected $fillable = [
            'id_jenis_sampah',
            'id_pengguna_admin',
            'harga_per_gram',
            'tanggal_berlaku',
            'status',
        ];

        public function jenisSampah()
        {
            return $this->belongsTo(
                JenisSampah::class,
                'id_jenis_sampah',
                'id_jenis_sampah'
            );
        }
    }