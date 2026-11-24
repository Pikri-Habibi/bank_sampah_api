
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Ubah nama kolom harga pada tabel harga_sampah
        Schema::table('harga_sampah', function (Blueprint $table) {
            $table->renameColumn('harga_per_kg', 'harga_per_gram');
        });

        // 2. Ubah nama kolom harga pada tabel detail_setoran
        Schema::table('detail_setoran', function (Blueprint $table) {
            $table->renameColumn('harga_per_kg', 'harga_per_gram');
        });

        // 3. Konversi harga lama dari Rp/kg menjadi Rp/gram
        DB::table('harga_sampah')->update([
            'harga_per_gram' => DB::raw('harga_per_gram / 1000')
        ]);

        DB::table('detail_setoran')->update([
            'harga_per_gram' => DB::raw('harga_per_gram / 1000')
        ]);

        // 4. Sesuaikan presisi kolom harga
        Schema::table('harga_sampah', function (Blueprint $table) {
            $table->decimal('harga_per_gram', 8, 2)->change();
        });

        Schema::table('detail_setoran', function (Blueprint $table) {
            $table->decimal('harga_per_gram', 8, 2)->change();
        });
    }

    public function down(): void
    {
        // 1. Kembalikan nilai harga menjadi Rp/kg
        DB::table('harga_sampah')->update([
            'harga_per_gram' => DB::raw('harga_per_gram * 1000')
        ]);

        DB::table('detail_setoran')->update([
            'harga_per_gram' => DB::raw('harga_per_gram * 1000')
        ]);

        // 2. Kembalikan presisi kolom
        Schema::table('harga_sampah', function (Blueprint $table) {
            $table->decimal('harga_per_gram', 10, 2)->change();
        });

        Schema::table('detail_setoran', function (Blueprint $table) {
            $table->decimal('harga_per_gram', 10, 2)->change();
        });

        // 3. Kembalikan nama kolom
        Schema::table('harga_sampah', function (Blueprint $table) {
            $table->renameColumn('harga_per_gram', 'harga_per_kg');
        });

        Schema::table('detail_setoran', function (Blueprint $table) {
            $table->renameColumn('harga_per_gram', 'harga_per_kg');
        });
    }
};
