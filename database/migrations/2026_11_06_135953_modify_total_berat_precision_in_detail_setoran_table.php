<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('detail_setoran', function (Blueprint $table) {
            $table->decimal('total_berat', 10, 3)->change();
        });
    }

    public function down(): void
    {
        Schema::table('detail_setoran', function (Blueprint $table) {
            $table->decimal('total_berat', 4, 2)->change();
        });
    }
};