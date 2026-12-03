<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HargaSampah;
use App\Models\JenisSampah;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class JenisSampahController extends Controller
{
    public function index()
    {
        $data = JenisSampah::whereHas('harga')
            ->with([
                'harga' => function ($query) {
                    $query->latest('id_harga')->limit(1);
                }
            ])
            ->get();

        return response()->json($data);
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_sampah' => 'required|string|max:255',
        ], [
            'nama_sampah.required' => 'Nama sampah wajib diisi.',
        ]);

        // Cek apakah nama sampah sudah pernah terdaftar
        $jenisSampah = JenisSampah::where(
            'nama_sampah',
            $request->nama_sampah
        )->first();

        // Jika ditemukan dan statusnya nonaktif, aktifkan kembali
        if ($jenisSampah) {

            if ($jenisSampah->status == 0) {
                $jenisSampah->update([
                    'status' => 1
                ]);

                return response()->json([
                    'message' => 'Jenis sampah berhasil diaktifkan kembali.',
                    'data' => $jenisSampah
                ], 200);
            }

            // Jika sudah aktif, tolak pendaftaran
            return response()->json([
                'message' => 'Jenis sampah sudah terdaftar.'
            ], 422);
        }

        // Jika belum pernah terdaftar, buat data baru
        $data = JenisSampah::create([
            'nama_sampah' => $request->nama_sampah,
            'status' => 1
        ]);

        return response()->json([
            'message' => 'Jenis sampah berhasil ditambahkan.',
            'data' => $data
        ], 201);
    }

    

    public function storeWithHarga(Request $request)
    {
        $request->validate(
            [
                'nama_sampah' => 'required|string|max:255|regex:/^[A-Za-z0-9_() ]+$/',
                'harga_per_gram' => 'required|numeric|min:0|max:100000',
                'status' => 'required|boolean',
            ],
            [
                'nama_sampah.required' => 'Nama sampah wajib diisi.',
                'nama_sampah.regex' => 'Nama sampah hanya boleh berisi huruf, angka, spasi, underscore (_) dan tanda kurung ().',
                'harga_per_gram.required' => 'Harga per gram wajib diisi.',
                'harga_per_gram.numeric' => 'Harga per gram harus berupa angka.',
                'harga_per_gram.min' => 'Harga per gram tidak boleh kurang dari Rp0.',
                'harga_per_gram.max' => 'Harga per gram tidak boleh lebih dari Rp100.000.',
                'status.required' => 'Status wajib dipilih.',
                'status.boolean' => 'Status harus berupa Aktif atau Nonaktif.',
            ]
        );

        return DB::transaction(function () use ($request) {

            // Cari jenis sampah berdasarkan nama, termasuk yang nonaktif
            $jenisSampah = JenisSampah::whereRaw(
                'LOWER(nama_sampah) = ?',
                [strtolower(trim($request->nama_sampah))]
            )->first();

            if ($jenisSampah) {

                // Tolak jika jenis sampah masih aktif
                if ($jenisSampah->status == 1) {
                    return response()->json([
                        'message' => 'Jenis sampah sudah tersedia.'
                    ], 422);
                }

                // Aktifkan kembali jenis sampah lama
                $jenisSampah->update([
                    'status' => $request->status,
                ]);

            } else {

                // Buat jenis sampah baru
                $jenisSampah = JenisSampah::create([
                    'nama_sampah' => trim($request->nama_sampah),
                    'status' => $request->status,
                ]);
            }

            // Buat harga baru
            $hargaSampah = HargaSampah::create([
                'id_jenis_sampah' => $jenisSampah->id_jenis_sampah,
                'harga_per_gram' => $request->harga_per_gram,
                'tanggal_berlaku' => now(),
                'status' => $request->status,
            ]);

            return response()->json([
                'message' => 'Jenis sampah berhasil ditambahkan.',
                'data' => [
                    'jenis_sampah' => $jenisSampah,
                    'harga_sampah' => $hargaSampah,
                ]
            ], 201);
        });
    }
    public function update(Request $request, $id)
    {
        $request->validate(
            [
                'nama_sampah' => 'required|string|max:255|regex:/^[A-Za-z0-9_() ]+$/',
                'harga_per_gram' => 'required|numeric|min:0|max:100000',
                'status' => 'required|boolean',
            ],
            [
                'nama_sampah.required' => 'Nama sampah wajib diisi.',
                'nama_sampah.regex' => 'Nama sampah hanya boleh berisi huruf, angka, spasi, underscore (_) dan tanda kurung ().',

                'harga_per_gram.required' => 'Harga per gram wajib diisi.',
                'harga_per_gram.numeric' => 'Harga per gram harus berupa angka.',
                'harga_per_gram.min' => 'Harga per gram tidak boleh kurang dari Rp0.',
                'harga_per_gram.max' => 'Harga per gram tidak boleh lebih dari Rp100.000.',

                'status.required' => 'Status wajib dipilih.',
                'status.boolean' => 'Status harus berupa Aktif atau Nonaktif.',
            ]
        );

        $jenisSampah = JenisSampah::findOrFail($id);

        // Cek duplikat, tetapi abaikan data yang sedang diedit
        $sudahAda = JenisSampah::whereRaw(
            'LOWER(nama_sampah) = ?',
            [strtolower($request->nama_sampah)]
        )
        ->where('id_jenis_sampah', '!=', $id)
        ->exists();

        if ($sudahAda) {
            return response()->json([
                'message' => 'Jenis sampah sudah tersedia.'
            ], 422);
        }

        return DB::transaction(function () use ($request, $jenisSampah) {

            // Update jenis sampah
            $jenisSampah->update([
                'nama_sampah' => $request->nama_sampah,
                'status' => $request->status,
            ]);

            // Ambil harga terbaru milik jenis sampah ini
            $hargaSampah = $jenisSampah->harga()
                ->latest('id_harga')
                ->first();

            if ($hargaSampah) {
                $hargaSampah->update([
                    'harga_per_gram' => $request->harga_per_gram,
                    'status' => $request->status,
                    'tanggal_berlaku' => now(),
                ]);
            }

            return response()->json([
                'message' => 'Jenis sampah berhasil diperbarui',
                'data' => [
                    'jenis_sampah' => $jenisSampah,
                    'harga_sampah' => $hargaSampah,
                ]
            ]);
        });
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
