<?php

namespace App\Http\Controllers\Admin;

use App\Exports\LaporanSetoranExport;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Http\Controllers\Controller;
use App\Models\Setoran;
use Illuminate\Http\Request;
use App\Models\LaporanPenyerahanInduk;
use App\Models\JenisSampah;
use Illuminate\Support\Facades\DB;
use App\Models\DetailSetoran;
use App\Exports\LaporanPenyerahanIndukExport;
use Illuminate\Validation\ValidationException;

class LaporanController extends Controller
{
    public function index()
    {
        $laporan = LaporanPenyerahanInduk::withCount('detailLaporan')
            ->orderBy('tanggal_laporan', 'desc')
            ->orderBy('id_laporan', 'desc')
            ->paginate(10);

        $totalLaporan = LaporanPenyerahanInduk::count();

        $totalDraft = LaporanPenyerahanInduk::where('status', 'draft')
            ->count();

        $totalSiapDiserahkan = LaporanPenyerahanInduk::where(
            'status',
            'siap_diserahkan'
        )->count();

        $totalSudahDiserahkan = LaporanPenyerahanInduk::where(
            'status',
            'sudah_diserahkan'
        )->count();

        return view('admin.laporan', compact(
            'laporan',
            'totalLaporan',
            'totalDraft',
            'totalSiapDiserahkan',
            'totalSudahDiserahkan'
        ));
    }

    public function indexApi()
    {
        $laporan = LaporanPenyerahanInduk::withCount('detailLaporan')
            ->with('detailLaporan.jenisSampah')
            ->orderBy('tanggal_laporan', 'desc')
            ->orderBy('id_laporan', 'desc')
            ->get();

        return response()->json([
        'success' => true,
            'data' => $laporan,
            'summary' => [
                'total_laporan' => LaporanPenyerahanInduk::count(),
                'draft' => LaporanPenyerahanInduk::where('status', 'draft')->count(),
                'siap_diserahkan' => LaporanPenyerahanInduk::where(
                    'status',
                    'siap_diserahkan'
                )->count(),
                'sudah_diserahkan' => LaporanPenyerahanInduk::where(
                    'status',
                    'sudah_diserahkan'
                )->count(),
            ],
        ]);
    }
    public function createApi()
    {
        
    // Ambil total berat setoran approved yang belum dialokasikan ke laporan BSI.
    $beratBelumDialokasikan = DB::table('detail_setoran as ds')
        ->join('setoran as s', function ($join) {
            $join->on('s.id_setoran', '=', 'ds.id_setoran')
                ->where('s.status', 'approved');
        })
        ->leftJoin(
            'detail_setoran_laporan_induk as alokasi',
            'alokasi.id_detail',
            '=',
            'ds.id_detail'
        )
        ->whereNull('alokasi.id_detail')
        ->groupBy('ds.id_jenis_sampah')
        ->select('ds.id_jenis_sampah')
        ->selectRaw('SUM(ds.total_berat) as berat_otomatis');

    // Gabungkan hasil perhitungan dengan seluruh jenis sampah aktif.
    $jenisSampah = DB::table('jenis_sampah as js')
        ->leftJoinSub(
            $beratBelumDialokasikan,
            'berat_setoran',
            function ($join) {
                $join->on(
                    'berat_setoran.id_jenis_sampah',
                    '=',
                    'js.id_jenis_sampah'
                );
            }
        )
        ->where('js.status', 1)
        ->select(
            'js.id_jenis_sampah',
            'js.nama_sampah',
            DB::raw('COALESCE(berat_setoran.berat_otomatis, 0) as berat_otomatis')
        )
        ->orderBy('js.nama_sampah')
        ->get();

        return response()->json([
            'success' => true,
            'data' => $jenisSampah,
        ]);
    }

    public function storeApi(Request $request)
    {
        $validated = $request->validate([
            'tanggal_laporan' => ['required', 'date'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.id_jenis_sampah' => [
                'required',
                'string',
                'distinct',
                'exists:jenis_sampah,id_jenis_sampah',
            ],
            'items.*.berat_kg' => ['required', 'numeric', 'min:0', 'max:500'],
            'items.*.harga_per_kg' => ['nullable', 'numeric', 'min:0'],
        ]);

        foreach ($validated['items'] as $index => $item) {
            $subtotal = (float) $item['berat_kg']
                * (float) ($item['harga_per_kg'] ?? 0);

            if ($subtotal > 9999999999999.99) {
                throw ValidationException::withMessages([
                    "items.$index.harga_per_kg" =>
                        'Subtotal melebihi batas maksimum yang dapat disimpan.',
                ]);
            }
        }

        foreach ($validated['items'] as $index => $item) {
            if (
                (float) $item['berat_kg'] > 0 &&
                blank($item['harga_per_kg'] ?? null)
            ) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    "items.$index.harga_per_kg" =>
                        'Harga jual BSI wajib diisi jika berat final lebih dari 0 kg.',
                ]);
            }
        }

        $jenisSampahAktif = JenisSampah::where('status', 1)
            ->orderBy('nama_sampah')
            ->get();

        $idJenisAktif = $jenisSampahAktif
            ->pluck('id_jenis_sampah')
            ->map(fn ($id) => (string) $id)
            ->all();

        $idJenisInput = collect($validated['items'])
            ->pluck('id_jenis_sampah')
            ->map(fn ($id) => (string) $id)
            ->all();

        sort($idJenisAktif);
        sort($idJenisInput);

        if ($idJenisAktif !== $idJenisInput) {
            throw ValidationException::withMessages([
                'items' => 'Daftar jenis sampah tidak sesuai dengan jenis sampah aktif.',
            ]);
        }

        $beratOtomatis = DB::table('detail_setoran as ds')
            ->join('setoran as s', 's.id_setoran', '=', 'ds.id_setoran')
            ->where('s.status', 'approved')
            ->whereIn('ds.id_jenis_sampah', $idJenisAktif)
            ->whereNotExists(function ($query) {
                $query->select(DB::raw(1))
                    ->from('detail_setoran_laporan_induk as alokasi')
                    ->whereColumn('alokasi.id_detail', 'ds.id_detail');
            })
            ->groupBy('ds.id_jenis_sampah')
            ->selectRaw('ds.id_jenis_sampah, SUM(ds.total_berat) as total')
            ->pluck('total', 'id_jenis_sampah');

        $itemsInput = collect($validated['items'])
            ->keyBy(fn ($item) => (string) $item['id_jenis_sampah']);

        $laporan = DB::transaction(function () use (
            $validated,
            $jenisSampahAktif,
            $beratOtomatis,
            $itemsInput
        ) {
            $laporan = LaporanPenyerahanInduk::create([
                'tanggal_laporan' => $validated['tanggal_laporan'],
                'status' => 'draft',
            ]);

            foreach ($jenisSampahAktif as $jenis) {
                $idJenis = (string) $jenis->id_jenis_sampah;
                $item = $itemsInput->get($idJenis);

                $beratAuto = (float) $beratOtomatis->get($idJenis, 0);
                $beratFinal = (float) $item['berat_kg'];
                $harga = (float) ($item['harga_per_kg'] ?? 0);

                $laporan->detailLaporan()->create([
                    'id_jenis_sampah' => $idJenis,
                    'berat_otomatis' => $beratAuto,
                    'berat_kg' => $beratFinal,
                    'harga_per_kg' => $harga,
                    'subtotal' => $beratFinal * $harga,
                ]);
            }

            return $laporan;
        });

        return response()->json([
            'success' => true,
            'message' => 'Draft laporan berhasil disimpan.',
        'data' => $laporan->load('detailLaporan.jenisSampah'),
        ], 201);
    }

    public function showApi(LaporanPenyerahanInduk $laporan)
    {
        $laporan->load([
            'detailLaporan.jenisSampah',
            'detailAlokasiSetoran',
        ]);

        return response()->json([
            'success' => true,
            'data' => $laporan,
            'summary' => [
                'total_berat' => $laporan->detailLaporan->sum('berat_kg'),
                'total_nominal' => $laporan->detailLaporan->sum('subtotal'),
            ],
        ]);
    }

    public function updateApi(Request $request, LaporanPenyerahanInduk $laporan)
    {
        if ($laporan->status !== 'draft') {
            return response()->json([
                'success' => false,
                'message' => 'Hanya laporan Draft yang dapat diedit.',
            ], 403);
        }

        $validated = $request->validate([
            'tanggal_laporan' => ['required', 'date'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.id_jenis_sampah' => [
                'required',
                'string',
                'distinct',
                'exists:jenis_sampah,id_jenis_sampah',
            ],
            'items.*.berat_kg' => ['required', 'numeric', 'min:0', 'max:500'],
            'items.*.harga_per_kg' => ['nullable', 'numeric', 'min:0'],
        ]);

        foreach ($validated['items'] as $index => $item) {
            $subtotal = (float) $item['berat_kg']
                * (float) ($item['harga_per_kg'] ?? 0);

            if ($subtotal > 9999999999999.99) {
                throw ValidationException::withMessages([
                    "items.$index.harga_per_kg" =>
                        'Subtotal melebihi batas maksimum yang dapat disimpan.',
                ]);
            }
        }

        foreach ($validated['items'] as $index => $item) {
            if (
                (float) $item['berat_kg'] > 0 &&
                blank($item['harga_per_kg'] ?? null)
            ) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    "items.$index.harga_per_kg" =>
                        'Harga jual BSI wajib diisi jika berat final lebih dari 0 kg.',
                ]);
            }
        }

        $jenisSampahAktif = JenisSampah::where('status', 1)
        ->orderBy('nama_sampah')
            ->get();

        $idJenisAktif = $jenisSampahAktif
            ->pluck('id_jenis_sampah')
            ->map(fn ($id) => (string) $id)
            ->all();

        $idJenisInput = collect($validated['items'])
            ->pluck('id_jenis_sampah')
            ->map(fn ($id) => (string) $id)
            ->all();

        sort($idJenisAktif);
        sort($idJenisInput);

        if ($idJenisAktif !== $idJenisInput) {
            throw ValidationException::withMessages([
                'items' => 'Daftar jenis sampah tidak sesuai dengan jenis sampah aktif.',
            ]);
        }

        $beratOtomatis = DB::table('detail_setoran as ds')
            ->join('setoran as s', 's.id_setoran', '=', 'ds.id_setoran')
            ->where('s.status', 'approved')
            ->whereIn('ds.id_jenis_sampah', $idJenisAktif)
            ->whereNotExists(function ($query) {
                $query->select(DB::raw(1))
                    ->from('detail_setoran_laporan_induk as alokasi')
                    ->whereColumn('alokasi.id_detail', 'ds.id_detail');
            })
            ->groupBy('ds.id_jenis_sampah')
            ->selectRaw('ds.id_jenis_sampah, SUM(ds.total_berat) as total')
            ->pluck('total', 'id_jenis_sampah');

        $itemsInput = collect($validated['items'])
            ->keyBy(fn ($item) => (string) $item['id_jenis_sampah']);

        DB::transaction(function () use (
            $laporan,
            $validated,
            $jenisSampahAktif,
            $beratOtomatis,
            $itemsInput
        ) {
            $laporan = LaporanPenyerahanInduk::where(
                'id_laporan',
                $laporan->id_laporan
            )->lockForUpdate()->firstOrFail();

            if ($laporan->status !== 'draft') {
                abort(403, 'Laporan sudah tidak dapat diubah.');
            }

            $laporan->update([
                'tanggal_laporan' => $validated['tanggal_laporan'],
            ]);

            $laporan->detailLaporan()->delete();

            foreach ($jenisSampahAktif as $jenis) {
                $idJenis = (string) $jenis->id_jenis_sampah;
                $item = $itemsInput->get($idJenis);

                $beratAuto = (float) $beratOtomatis->get($idJenis, 0);
                $beratFinal = (float) $item['berat_kg'];
                $harga = (float) ($item['harga_per_kg'] ?? 0);

                $laporan->detailLaporan()->create([
                    'id_jenis_sampah' => $idJenis,
                    'berat_otomatis' => $beratAuto,
                    'berat_kg' => $beratFinal,
                    'harga_per_kg' => $harga,
                    'subtotal' => $beratFinal * $harga,
                ]);
            }
        });

        return response()->json([
            'success' => true,
            'message' => 'Draft laporan berhasil diperbarui.',
            'data' => $laporan->fresh()->load('detailLaporan.jenisSampah'),
        ]);
    }

    public function destroyApi(LaporanPenyerahanInduk $laporan)
    {
        if ($laporan->status !== 'draft') {
            return response()->json([
                'success' => false,
                'message' => 'Hanya laporan Draft yang dapat dihapus.',
            ], 403);
        }

        $laporan->delete();

        return response()->json([
            'success' => true,
            'message' => 'Laporan Draft berhasil dihapus.',
        ]);
    }

    public function updateStatusApi(
        Request $request,
        LaporanPenyerahanInduk $laporan
    ) {
        $request->validate([
            'status' => ['required', 'in:siap_diserahkan,sudah_diserahkan'],
        ]);

        // Gunakan proses status yang sama dengan method web.
        $response = $this->updateStatus($request, $laporan);

        return response()->json([
            'success' => true,
            'message' => 'Status laporan berhasil diperbarui.',
            'data' => $laporan->fresh()->load('detailLaporan.jenisSampah'),
        ]);
    }


    public function exportExcel(LaporanPenyerahanInduk $laporan)
    {
        return Excel::download(
            new LaporanPenyerahanIndukExport($laporan->id_laporan),
            'laporan-penyerahan-bsi-' . $laporan->id_laporan . '.xlsx'
        );
    }

    // ========== API Export Excel ==========
    public function exportExcelApi(Request $request)
    {
        $request->validate([
            'tanggal_mulai' => ['required', 'date'],
            'tanggal_akhir' => ['nullable', 'date', 'after_or_equal:tanggal_mulai'],
        ]);

        return Excel::download(
            new LaporanSetoranExport(
                $request->tanggal_mulai,
                $request->tanggal_akhir
            ),
            'laporan-setoran.xlsx'
        );
    }

    public function exportPdf(LaporanPenyerahanInduk $laporan)
    {
        $laporan->load('detailLaporan.jenisSampah');

        $totalBerat = $laporan->detailLaporan->sum('berat_kg');
        $totalNominal = $laporan->detailLaporan->sum('subtotal');

        $pdf = Pdf::loadView('admin.laporan-print', compact(
            'laporan',
            'totalBerat',
            'totalNominal'
        ));

        $pdf->setPaper('A4', 'landscape');

        return $pdf->download(
            'laporan-penyerahan-bsi-' . $laporan->id_laporan . '.pdf'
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


    public function create()
    {
    // Ambil total berat setoran approved yang belum dialokasikan ke laporan BSI.
    $beratBelumDialokasikan = DB::table('detail_setoran as ds')
        ->join('setoran as s', function ($join) {
            $join->on('s.id_setoran', '=', 'ds.id_setoran')
                ->where('s.status', 'approved');
        })
        ->leftJoin(
            'detail_setoran_laporan_induk as alokasi',
            'alokasi.id_detail',
            '=',
            'ds.id_detail'
        )
        ->whereNull('alokasi.id_detail')
        ->groupBy('ds.id_jenis_sampah')
        ->select('ds.id_jenis_sampah')
        ->selectRaw('SUM(ds.total_berat) as berat_otomatis');

    // Gabungkan hasil perhitungan dengan seluruh jenis sampah aktif.
    $jenisSampah = DB::table('jenis_sampah as js')
        ->leftJoinSub(
            $beratBelumDialokasikan,
            'berat_setoran',
            function ($join) {
                $join->on(
                    'berat_setoran.id_jenis_sampah',
                    '=',
                    'js.id_jenis_sampah'
                );
            }
        )
        ->where('js.status', 1)
        ->select(
            'js.id_jenis_sampah',
            'js.nama_sampah',
            DB::raw('COALESCE(berat_setoran.berat_otomatis, 0) as berat_otomatis')
        )
        ->orderBy('js.nama_sampah')
        ->get();    
        
        return view('admin.laporan-create', compact('jenisSampah'));
    }


    public function store(Request $request)
    {
        $validated = $request->validate([
            'tanggal_laporan' => ['required', 'date'],

            'items' => ['required', 'array', 'min:1'],

            'items.*.id_jenis_sampah' => [
                'required',
                'string',
                'distinct',
                'exists:jenis_sampah,id_jenis_sampah',
            ],

            'items.*.berat_kg' => [
                'required',
                'numeric',
                'min:0',
                'max:500',
            ],
            'items.*.harga_per_kg' => ['nullable', 'numeric', 'min:0'],
        ]);

        foreach ($validated['items'] as $index => $item) {
            $subtotal = (float) $item['berat_kg']
                * (float) ($item['harga_per_kg'] ?? 0);

            if ($subtotal > 9999999999999.99) {
                throw ValidationException::withMessages([
                    "items.$index.harga_per_kg" =>
                        'Subtotal melebihi batas maksimum yang dapat disimpan.',
                ]);
            }
        }

        foreach ($validated['items'] as $index => $item) {
            if (
                (float) $item['berat_kg'] > 0 &&
                blank($item['harga_per_kg'] ?? null)
            ) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    "items.$index.harga_per_kg" =>
                        'Harga jual BSI wajib diisi jika berat final lebih dari 0 kg.',
                ]);
            }
        }

        // Ambil seluruh jenis sampah yang masih aktif.
        $jenisSampahAktif = JenisSampah::where('status', 1)
            ->orderBy('nama_sampah')
            ->get();

        $idJenisAktif = $jenisSampahAktif
            ->pluck('id_jenis_sampah')
            ->map(fn($id) => (string) $id)
            ->all();

        // Ambil ID jenis sampah yang dikirim dari formulir.
        $idJenisInput = collect($validated['items'])
            ->pluck('id_jenis_sampah')
            ->map(fn($id) => (string) $id)
            ->all();

        sort($idJenisAktif);
        sort($idJenisInput);

        // Pastikan semua jenis aktif dikirim dan tidak ada jenis tambahan.
        if ($idJenisAktif !== $idJenisInput) {
            throw ValidationException::withMessages([
                'items' => 'Daftar jenis sampah tidak sesuai dengan data jenis sampah aktif.',
            ]);
        }

        // Hitung ulang berat otomatis langsung dari database.
        $beratOtomatis = DB::table('detail_setoran as ds')
            ->join('setoran as s', 's.id_setoran', '=', 'ds.id_setoran')
            ->where('s.status', 'approved')
            ->whereIn('ds.id_jenis_sampah', $idJenisAktif)
            ->whereNotExists(function ($query) {
                $query->select(DB::raw(1))
                    ->from('detail_setoran_laporan_induk as alokasi')
                    ->whereColumn('alokasi.id_detail', 'ds.id_detail');
            })
            ->groupBy('ds.id_jenis_sampah')
            ->selectRaw('ds.id_jenis_sampah, SUM(ds.total_berat) as total')
            ->pluck('total', 'id_jenis_sampah');

        // Cocokkan input admin berdasarkan ID jenis sampah.
        $itemsInput = collect($validated['items'])
            ->keyBy(fn($item) => (string) $item['id_jenis_sampah']);

        DB::transaction(function () use (
            $validated,
            $jenisSampahAktif,
            $beratOtomatis,
            $itemsInput
        ) {
            $laporan = LaporanPenyerahanInduk::create([
                'tanggal_laporan' => $validated['tanggal_laporan'],
                'status' => 'draft',
            ]);

            foreach ($jenisSampahAktif as $jenis) {

                $idJenis = (string) $jenis->id_jenis_sampah;
                $item = $itemsInput->get($idJenis);

                $beratAuto = (float) ($beratOtomatis->get($idJenis, 0));
                $beratFinal = (float) $item['berat_kg'];
                $harga = (float) ($item['harga_per_kg'] ?? 0);

                $laporan->detailLaporan()->create([
                    'id_jenis_sampah' => $idJenis,
                    'berat_otomatis' => $beratAuto,
                    'berat_kg' => $beratFinal,
                    'harga_per_kg' => $harga,
                    'subtotal' => $beratFinal * $harga,
                ]);
            }
        });

        return redirect()
            ->route('admin.laporan')
            ->with('success', 'Draft laporan berhasil disimpan.');
    }

    private function getNomorLaporan(LaporanPenyerahanInduk $laporan)
    {
        return LaporanPenyerahanInduk::where(function ($query) use ($laporan) {
            $query->where('tanggal_laporan', '>', $laporan->tanggal_laporan)
                ->orWhere(function ($query) use ($laporan) {
                    $query->whereDate('tanggal_laporan', $laporan->tanggal_laporan)
                        ->where('id_laporan', '>=', $laporan->id_laporan);
                });
        })->count();
    }

    public function show(LaporanPenyerahanInduk $laporan)
    {
        $laporan->load([
            'detailLaporan.jenisSampah',
            'detailAlokasiSetoran',
        ]);

        $totalBerat = $laporan->detailLaporan->sum('berat_kg');
        $nomorLaporan = $this->getNomorLaporan($laporan);
        $totalNominal = $laporan->detailLaporan->sum('subtotal');

        return view('admin.laporan-detail', compact(
            'laporan',
            'totalBerat',
            'totalNominal',
            'nomorLaporan'
        ));
    }


    public function edit(LaporanPenyerahanInduk $laporan)
    {
        if ($laporan->status !== 'draft') {
            abort(403, 'Hanya laporan berstatus draft yang dapat diedit.');
        }

        $laporan->load('detailLaporan.jenisSampah');

        // Ambil total berat setoran approved yang belum dialokasikan ke laporan BSI.
        $beratBelumDialokasikan = DB::table('detail_setoran as ds')
            ->join('setoran as s', function ($join) {
                $join->on('s.id_setoran', '=', 'ds.id_setoran')
                    ->where('s.status', 'approved');
            })
            ->leftJoin(
                'detail_setoran_laporan_induk as alokasi',
                'alokasi.id_detail',
                '=',
                'ds.id_detail'
            )
            ->whereNull('alokasi.id_detail')
            ->groupBy('ds.id_jenis_sampah')
            ->select('ds.id_jenis_sampah')
            ->selectRaw('SUM(ds.total_berat) as berat_otomatis');

        // Gabungkan hasil perhitungan dengan seluruh jenis sampah aktif.
        $jenisSampah = DB::table('jenis_sampah as js')
            ->leftJoinSub(
                $beratBelumDialokasikan,
                'berat_setoran',
                function ($join) {
                    $join->on(
                        'berat_setoran.id_jenis_sampah',
                        '=',
                        'js.id_jenis_sampah'
                    );
                }
            )
            ->where('js.status', 1)
            ->select(
                'js.id_jenis_sampah',
                'js.nama_sampah',
                DB::raw('COALESCE(berat_setoran.berat_otomatis, 0) as berat_otomatis')
            )
            ->orderBy('js.nama_sampah')
            ->get();

        $detailLama = $laporan->detailLaporan->keyBy('id_jenis_sampah');

        $jenisSampah->transform(function ($jenis) use ($detailLama) {
            $detail = $detailLama->get($jenis->id_jenis_sampah);

            $beratOtomatisBaru = (float) $jenis->berat_otomatis;

            // Pertahankan koreksi berat yang sebelumnya dimasukkan admin.
            $selisihKoreksi = $detail
                ? (float) $detail->berat_kg - (float) $detail->berat_otomatis
                : 0;

            $jenis->berat_kg = $beratOtomatisBaru + $selisihKoreksi;

            $jenis->harga_per_kg = $detail
                ? (float) $detail->harga_per_kg
                : 0;

            return $jenis;
        });

        return view('admin.laporan-edit', compact(
            'laporan',
            'jenisSampah'
        ));
    }


    public function update(Request $request, LaporanPenyerahanInduk $laporan)
    {
        if ($laporan->status !== 'draft') {
            abort(403, 'Laporan yang sudah siap diserahkan tidak dapat diubah.');
        }

        $validated = $request->validate([
            'tanggal_laporan' => ['required', 'date'],

            'items' => ['required', 'array', 'min:1'],

            'items.*.id_jenis_sampah' => [
                'required',
                'string',
                'distinct',
                'exists:jenis_sampah,id_jenis_sampah',
            ],

            'items.*.berat_kg' => ['required', 'numeric', 'min:0', 'max:500'],
            'items.*.harga_per_kg' => ['nullable', 'numeric', 'min:0'],
        ]);

        foreach ($validated['items'] as $index => $item) {
            $subtotal = (float) $item['berat_kg']
                * (float) ($item['harga_per_kg'] ?? 0);

            if ($subtotal > 9999999999999.99) {
                throw ValidationException::withMessages([
                    "items.$index.harga_per_kg" =>
                        'Subtotal melebihi batas maksimum yang dapat disimpan.',
                ]);
            }
        }

        foreach ($validated['items'] as $index => $item) {
            if (
                (float) $item['berat_kg'] > 0 &&
                blank($item['harga_per_kg'] ?? null)
            ) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    "items.$index.harga_per_kg" =>
                        'Harga jual BSI wajib diisi jika berat final lebih dari 0 kg.',
                ]);
            }
        }

        $jenisSampahAktif = JenisSampah::where('status', 1)
            ->orderBy('nama_sampah')
            ->get();

        $idJenisAktif = $jenisSampahAktif
            ->pluck('id_jenis_sampah')
            ->map(fn($id) => (string) $id)
            ->all();

        $idJenisInput = collect($validated['items'])
            ->pluck('id_jenis_sampah')
            ->map(fn($id) => (string) $id)
            ->all();

        sort($idJenisAktif);
        sort($idJenisInput);

        if ($idJenisAktif !== $idJenisInput) {
            throw ValidationException::withMessages([
                'items' => 'Daftar jenis sampah tidak sesuai dengan data jenis sampah aktif.',
            ]);
        }

        $beratOtomatis = DB::table('detail_setoran as ds')
            ->join('setoran as s', 's.id_setoran', '=', 'ds.id_setoran')
            ->where('s.status', 'approved')
            ->whereIn('ds.id_jenis_sampah', $idJenisAktif)
            ->whereNotExists(function ($query) {
                $query->select(DB::raw(1))
                    ->from('detail_setoran_laporan_induk as alokasi')
                    ->whereColumn('alokasi.id_detail', 'ds.id_detail');
            })
            ->groupBy('ds.id_jenis_sampah')
            ->selectRaw('ds.id_jenis_sampah, SUM(ds.total_berat) as total')
            ->pluck('total', 'id_jenis_sampah');

        $itemsInput = collect($validated['items'])
            ->keyBy(fn($item) => (string) $item['id_jenis_sampah']);

        DB::transaction(function () use (
            $validated,
            $laporan,
            $jenisSampahAktif,
            $beratOtomatis,
            $itemsInput
        ) {
            $laporan = LaporanPenyerahanInduk::where(
                'id_laporan',
                $laporan->id_laporan
            )->lockForUpdate()->firstOrFail();

            if ($laporan->status !== 'draft') {
                abort(403, 'Laporan sudah tidak dapat diubah.');
            }

            $laporan->update([
                'tanggal_laporan' => $validated['tanggal_laporan'],
            ]);

            $laporan->detailLaporan()->delete();

            foreach ($jenisSampahAktif as $jenis) {

                $idJenis = (string) $jenis->id_jenis_sampah;
                $item = $itemsInput->get($idJenis);

                $beratAuto = (float) ($beratOtomatis->get($idJenis, 0));
                $beratFinal = (float) $item['berat_kg'];
                $harga = (float) ($item['harga_per_kg'] ?? 0);

                $laporan->detailLaporan()->create([
                    'id_jenis_sampah' => $idJenis,
                    'berat_otomatis' => $beratAuto,
                    'berat_kg' => $beratFinal,
                    'harga_per_kg' => $harga,
                    'subtotal' => $beratFinal * $harga,
                ]);
            }
        });

        return redirect()
            ->route('admin.laporan.show', $laporan->id_laporan)
            ->with('success', 'Draft laporan berhasil diperbarui.');
    }

    public function destroy(LaporanPenyerahanInduk $laporan)
    {
        if ($laporan->status !== 'draft') {
            abort(403, 'Hanya laporan Draft yang dapat dihapus.');
        }

        $laporan->delete();

        return redirect()
            ->route('admin.laporan')
            ->with('success', 'Laporan Draft berhasil dihapus.');
    }

    public function updateStatus(Request $request, LaporanPenyerahanInduk $laporan)
    {
        $request->validate([
            'status' => ['required', 'in:siap_diserahkan,sudah_diserahkan'],
        ]);

        DB::transaction(function () use ($request, $laporan) {

            // Kunci laporan agar tidak diproses bersamaan
            $laporan = LaporanPenyerahanInduk::where(
                'id_laporan',
                $laporan->id_laporan
            )->lockForUpdate()->firstOrFail();

            $statusBaru = $request->status;

            // Tahap 1: Draft menjadi Siap Diserahkan
            if (
                $laporan->status === 'draft' &&
                $statusBaru === 'siap_diserahkan'
            ) {
                $jenisSampahAktif = JenisSampah::where('status', 1)
                    ->get();

                $idJenisAktif = $jenisSampahAktif
                    ->pluck('id_jenis_sampah')
                    ->all();

                // Ambil detail setoran approved yang belum dialokasikan
                $detailSetoran = DetailSetoran::whereIn(
                    'id_jenis_sampah',
                    $idJenisAktif
                )
                    ->whereHas('setoran', function ($query) {
                        $query->where('status', 'approved');
                    })
                    ->whereNotExists(function ($query) {
                        $query->select(DB::raw(1))
                            ->from('detail_setoran_laporan_induk as alokasi')
                            ->whereColumn(
                                'alokasi.id_detail',
                                'detail_setoran.id_detail'
                            );
                    })
                    ->orderBy('id_detail')
                    ->lockForUpdate()
                    ->get();

                // Hapus detail jenis sampah yang sudah tidak aktif
                $laporan->detailLaporan()
                    ->whereNotIn('id_jenis_sampah', $idJenisAktif)
                    ->delete();

                // Ambil detail laporan yang masih tersedia
                $detailLaporan = $laporan->detailLaporan()
                    ->get()
                    ->keyBy('id_jenis_sampah');

                // Buat daftar detail laporan untuk semua jenis aktif
                foreach ($jenisSampahAktif as $jenis) {

                    if (! $detailLaporan->has($jenis->id_jenis_sampah)) {

                        $detail = $laporan->detailLaporan()->create([
                            'id_jenis_sampah' => $jenis->id_jenis_sampah,
                            'berat_otomatis' => 0,
                            'berat_kg' => 0,
                            'harga_per_kg' => 0,
                            'subtotal' => 0,
                        ]);

                        $detailLaporan->put(
                            $jenis->id_jenis_sampah,
                            $detail
                        );
                    }
                }

                // Hitung ulang berat berdasarkan detail setoran terbaru
                $beratPerJenis = $detailSetoran->groupBy('id_jenis_sampah');

                foreach ($jenisSampahAktif as $jenis) {

                    $idJenis = $jenis->id_jenis_sampah;

                    $detail = $detailLaporan->get($idJenis);

                    $beratOtomatisBaru = (float) (
                        $beratPerJenis->get($idJenis, collect())
                            ->sum('total_berat')
                    );

                    // Pertahankan selisih koreksi berat dari admin
                    $selisihKoreksi = (float) $detail->berat_kg
                        - (float) $detail->berat_otomatis;

                    $beratFinalBaru = $beratOtomatisBaru + $selisihKoreksi;

                    if ($beratFinalBaru < 0) {
                        throw \Illuminate\Validation\ValidationException::withMessages([
                            'status' => 'Koreksi berat tidak sesuai dengan berat setoran terbaru. Periksa kembali laporan.',
                        ]);
                    }

                    $harga = (float) $detail->harga_per_kg;

                    $detail->update([
                        'berat_otomatis' => $beratOtomatisBaru,
                        'berat_kg' => $beratFinalBaru,
                        'subtotal' => $beratFinalBaru * $harga,
                    ]);
                }

                // Alokasikan setiap detail setoran ke laporan ini
                foreach ($detailSetoran as $item) {

                    $detail = $detailLaporan->get(
                        $item->id_jenis_sampah
                    );

                    $detail->detailAlokasiSetoran()->create([
                        'id_laporan' => $laporan->id_laporan,
                        'id_detail' => $item->id_detail,
                    ]);
                }

                $laporan->update([
                    'status' => 'siap_diserahkan',
                ]);
            }

            // Tahap 2: Siap Diserahkan menjadi Sudah Diserahkan
            elseif (
                $laporan->status === 'siap_diserahkan' &&
                $statusBaru === 'sudah_diserahkan'
            ) {
                $laporan->update([
                    'status' => 'sudah_diserahkan',
                ]);
            }

            else {
                abort(422, 'Perubahan status laporan tidak valid.');
            }
        });

        return redirect()
            ->route('admin.laporan.show', $laporan->id_laporan)
            ->with('success', 'Status laporan berhasil diperbarui.');
    }

    public function print(LaporanPenyerahanInduk $laporan)
    {
        $laporan->load('detailLaporan.jenisSampah');

        $totalBerat = $laporan->detailLaporan->sum('berat_kg');
        $totalNominal = $laporan->detailLaporan->sum('subtotal');

        return view('admin.laporan-print', compact(
            'laporan',
            'totalBerat',
            'totalNominal'
        ));
    }
}
