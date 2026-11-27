<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HargaSampah;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\QueryException;

class HargaSampahController extends Controller
{
    public function index()
    {
        $hargaSampah = HargaSampah::with('jenisSampah')->get();

        return response()->json($hargaSampah);
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_jenis_sampah' => 'required|exists:jenis_sampah,id_jenis_sampah',
            'harga_per_gram' => 'required|numeric|min:0|max:100000',
        ], [
            'harga_per_gram.required' => 'Harga per gram wajib diisi.',
            'harga_per_gram.numeric' => 'Harga per gram harus berupa angka.',
            'harga_per_gram.min' => 'Harga per gram tidak boleh kurang dari Rp0.',  
            'harga_per_gram.max' => 'Harga per gram tidak boleh lebih dari Rp100.000.',
        ]);

        $harga = HargaSampah::create([
            'id_jenis_sampah' => $request->id_jenis_sampah,
            'harga_per_gram' => $request->harga_per_gram,
            'tanggal_berlaku' => now(),
        ]);

        return response()->json([
            'message' => 'Harga sampah berhasil ditambahkan',
            'data' => $harga
        ], 201);
    }

    public function update(Request $request, $id)
    {
        $harga = HargaSampah::findOrFail($id);

        $request->validate([
            'nama_sampah' => 'required|string|max:255|unique:jenis_sampah,nama_sampah|regex:/^[A-Za-z0-9_() ]+$/' . $harga->id_jenis_sampah . ',id_jenis_sampah',
            'harga_per_gram' => 'required|numeric|min:0|max:100000',
            'status' => 'required|boolean',
        ], [
            'harga_per_gram.required' => 'Harga per gram wajib diisi.',
            'harga_per_gram.numeric' => 'Harga per gram harus berupa angka.',
            'harga_per_gram.min' => 'Harga per gram tidak boleh kurang dari Rp0.',
            'harga_per_gram.max' => 'Harga per gram tidak boleh lebih dari Rp100.000.',
        ]);

        $harga->jenisSampah->update([
            'nama_sampah' => $request->nama_sampah,
        ]);

        $harga->update([
            'harga_per_gram' => $request->harga_per_gram,
            'status' => $request->status,
            'tanggal_berlaku' => now(),
        ]);

        return response()->json([
            'message' => 'Data sampah berhasil diperbarui',
            'data' => $harga->load('jenisSampah')
        ]);
    }

    public function destroy($id)
    {
        try {
            DB::transaction(function () use ($id) {

                $harga = HargaSampah::findOrFail($id);

                $jenisSampah = $harga->jenisSampah;

                // Hapus data harga
                $harga->delete();

                // Nonaktifkan jenis sampah
                if ($jenisSampah) {
                    $jenisSampah->update([
                        'status' => 0
                    ]);
                }
            });

            return response()->json([
                'message' => 'Jenis sampah berhasil dinonaktifkan.'
            ]);

        } catch (\Illuminate\Database\QueryException $e) {

            return response()->json([
                'message' => 'Jenis sampah gagal dinonaktifkan.'
            ], 422);
        }
    }
}
