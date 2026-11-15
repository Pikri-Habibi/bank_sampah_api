<?php

namespace App\Http\Controllers\Admin;

use App\Exports\LaporanSetoranExport;
use Maatwebsite\Excel\Facades\Excel;
use App\Http\Controllers\Controller;
use App\Models\Setoran;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $query = Setoran::with([
            'nasabah',
            'petugas',
            'detailSetoran.jenisSampah'
        ]);

        // Filter tanggal mulai
        if ($request->filled('tanggal_mulai')) {
            $query->whereDate('tgl_setoran', '>=', $request->tanggal_mulai);
        }

        // Filter tanggal akhir
        if ($request->filled('tanggal_akhir')) {
            $query->whereDate('tgl_setoran', '<=', $request->tanggal_akhir);
        }

        $setoran = $query
            ->orderBy('tgl_setoran', 'desc')
            ->get();

        $totalTransaksi = $setoran->count();

        $totalBerat = $setoran->sum(function ($item) {
            return $item->detailSetoran->sum('total_berat');
        }) * 1000;

        $totalNominal = $setoran->sum(function ($item) {
            return $item->detailSetoran->sum(function ($detail) {
                return $detail->total_berat * $detail->harga_per_kg;
            });
        });

        return view('admin.laporan', compact(
            'setoran',
            'totalTransaksi',
            'totalBerat',
            'totalNominal'
        ));
    }
    public function exportExcel(Request $request)
    {
        return Excel::download(
            new LaporanSetoranExport(
                $request->tanggal_mulai,
                $request->tanggal_akhir
            ),
            'laporan-setoran.xlsx'
        );
    }

    // ========== API Export Excel ==========
    public function exportExcelApi(Request $request)
    {
        $request->validate([
            'tanggal_mulai' => ['required|date'],
            'tanggal_akhir' => [
                'nullable',
                'date',
                'after_or_equal:tanggal_mulai'
            ],
        ]);

        return Excel::download(
            new LaporanSetoranExport(
                $request->tanggal_mulai,
                $request->tanggal_akhir
            ),
            'laporan-setoran.xlsx'
        );
    }

    // ========== API Get Setoran ==========
    public function getSetoranApi()
    {
        $setoran = Setoran::with([
            'nasabah',
            'petugas',
            'detailSetoran.jenisSampah'
        ])
            ->orderBy('tgl_setoran', 'desc')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $setoran
        ]);
    }
}
