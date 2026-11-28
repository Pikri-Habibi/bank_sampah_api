<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\HargaSampah;

class NasabahHargaSampahController extends Controller
{
    public function index()
    {
        $hargaSampah = HargaSampah::with('jenisSampah')
            ->where('status', 1)
            ->orderBy('id_jenis_sampah')
            ->get();

        return response()->json($hargaSampah);
    }
}
