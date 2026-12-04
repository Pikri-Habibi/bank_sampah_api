<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Keuangan - SIRAYA</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <style>
        *{box-sizing:border-box}body{margin:0;background:#f4f7fb;font-family:'Segoe UI',Arial,sans-serif;color:#1f2937}.main{margin-left:230px;padding:30px;min-height:100vh}.heading{display:flex;justify-content:space-between;align-items:center;gap:16px;margin-bottom:22px}.heading h1{font-size:25px;color:#0f463d;margin:0}.muted{color:#6b7280;font-size:13px}.cards{display:grid;grid-template-columns:repeat(auto-fit,minmax(210px,1fr));gap:16px;margin-bottom:24px}.card,.panel{background:#fff;border-radius:13px;padding:20px;box-shadow:0 4px 14px rgba(0,0,0,.05)}.card small{color:#6b7280;font-weight:600}.card strong{display:block;font-size:25px;margin-top:8px;color:#0f463d}.green {
            color: #15803d;
        }

        .red {
            color: #b91c1c;
        }.panel{margin-bottom:22px}.panel h2{font-size:18px;color:#0f463d;margin:0 0 16px}.form-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:14px}.field label{display:block;font-size:13px;font-weight:600;margin-bottom:7px}.field input,.field select,.field textarea{width:100%;padding:10px 12px;border:1px solid #d1d5db;border-radius:8px;font:inherit;background:#fff}.field textarea{min-height:75px;resize:vertical}.full{grid-column:1/-1}.btn{border:0;background:#0f766e;color:#fff;padding:11px 17px;border-radius:8px;font-weight:600;cursor:pointer}.btn:hover{background:#0b5e58}.btn-light{background:#e6f2ee;color:#0f463d}.btn-danger{background:#fee2e2;color:#991b1b;padding:7px 10px}.detail-row{display:grid;grid-template-columns:2fr 1fr 1fr auto;gap:8px;margin-bottom:9px}.detail-row input,.detail-row select{min-width:0;padding:9px;border:1px solid #d1d5db;border-radius:7px}table{width:100%;border-collapse:collapse}th,td{text-align:left;padding:12px 10px;border-bottom:1px solid #e5e7eb;font-size:13px;vertical-align:top}th{background:#f8fafc;color:#64748b;font-size:11px;text-transform:uppercase}.tag{display:inline-block;padding:4px 8px;border-radius:20px;font-size:11px;font-weight:700}.in{background:#dcfce7;color:#166534}.out{background:#fee2e2;color:#991b1b}.alert{padding:12px 15px;border-radius:8px;margin-bottom:16px;background:#dcfce7;color:#166534}.errors{background:#fee2e2;color:#991b1b;padding:12px 15px;border-radius:8px;margin-bottom：１６ｐｘ}.table-wrap{overflow-x:auto}.detail-text {
            display: flex;
            flex-direction: column;
            gap: 5px;
            min-width: 180px;
        }

        .detail-title {
            font-weight: 600;
            color: #334155;
            line-height: 1.5;
        }

        .detail-code {
            display: inline-block;
            width: fit-content;
            padding: 3px 7px;
            border-radius: 5px;
            background: #f1f5f9;
            color: #64748b;
            font-size: 11px;
            font-family: monospace;
            overflow-wrap: anywhere;
        }

        html.dark-mode .detail-title {
            color: #e4efec;
        }

        html.dark-mode .detail-code {
            background: #1a302b;
            color: #a9beb8;
        }

        .proof a{color:#0f766e;text-decoration:none;font-weight:600}.pagination{margin-top:１５ｐｘ}.help{font-size:１２ｐｘ;color:#64748b;margin-top:５ｐｘ}
        .filter-form {
            background: #f8fafc;
            padding: 16px;
            border-radius: 10px;
            margin-bottom: 18px;
        }

        .filter-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 13px;
        }

        .filter-actions {
            display: flex;
            justify-content: flex-end;
            gap: 8px;
            margin-top: 14px;
        }

        .filter-actions a {
            text-decoration: none;
        }

        .table-info {
            color: #64748b;
            font-size: 12px;
            margin-bottom: 10px;
        }

        .pagination-custom {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 14px;
            margin-top: 20px;
            padding-top: 16px;
            border-top: 1px solid #e5e7eb;
        }

        .pagination-info {
            color: #64748b;
            font-size: 13px;
        }

        .pagination-info strong {
            color: #334155;
        }

        .pagination-nav {
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .page-btn {
            display: inline-flex;
            justify-content: center;
            align-items: center;
            min-width: 36px;
            height: 36px;
            padding: 0 10px;
            border: 1px solid #e2e8f0;
            border-radius: 7px;
            background: #fff;
            color: #334155;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
            transition: .2s;
        }

        .page-btn:hover:not(.disabled):not(.active) {
            background: #e6f2ee;
            border-color: #0f766e;
            color: #0f766e;
        }

        .page-btn.active {
            background: #0f766e;
            border-color: #0f766e;
            color: #fff;
            cursor: default;
        }

        .page-btn.disabled {
            color: #cbd5e1;
            background: #f8fafc;
            cursor: not-allowed;
        }

        @media(max-width:600px) {
            .pagination-custom {
                flex-direction: column;
                align-items: flex-start;
            }
        }


        @media(max-width:900px) {
            .filter-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media(max-width:768px) {
            .filter-grid {
                grid-template-columns: 1fr;
            }

            .filter-actions {
                flex-wrap: wrap;
            }
        }

        @media(max-width:768px){.main{margin-left:64px;padding:18px}.form-grid{grid-template-columns:1fr}.detail-row{grid-template-columns:1fr 1fr}.detail-row select{grid-column:1/-1}.heading{align-items:flex-start;flex-direction:column}}

        /* =========================================
        MODE GELAP - MANAJEMEN KEUANGAN SIRAYA
        ========================================= */

        html.dark-mode body {
            background: #0d1715;
            color: #e4efec;
        }

        html.dark-mode .main {
            color: #e4efec;
        }

        html.dark-mode .heading h1,
        html.dark-mode .panel h2 {
            color: #e4efec;
        }

        html.dark-mode .muted,
        html.dark-mode .help {
            color: #93aba4;
        }

        /* KARTU DAN PANEL */

        html.dark-mode .card,
        html.dark-mode .panel {
            background: #142421;
            border: 1px solid #1f3631;
            box-shadow: 0 4px 14px rgba(0, 0, 0, .15);
        }

        html.dark-mode .card small {
            color: #a9beb8;
        }

        html.dark-mode .card strong {
            color: #42c9a5;
        }

        html.dark-mode .green {
            color: #4ade80;
        }

        html.dark-mode .red {
            color: #fb7185;
        }

        /* FORM INPUT */

        html.dark-mode .field label {
            color: #dce9e5;
        }

        html.dark-mode .field input,
        html.dark-mode .field select,
        html.dark-mode .field textarea,
        html.dark-mode .detail-row input,
        html.dark-mode .detail-row select {
            background: #0e1c19;
            color: #e4efec;
            border: 1px solid #304b43;
            color-scheme: dark;
        }

        html.dark-mode .field input::placeholder,
        html.dark-mode .field textarea::placeholder,
        html.dark-mode .detail-row input::placeholder {
            color: #829991;
        }

        html.dark-mode .field input:focus,
        html.dark-mode .field select:focus,
        html.dark-mode .field textarea:focus,
        html.dark-mode .detail-row input:focus,
        html.dark-mode .detail-row select:focus {
            border-color: #2dd4a5;
            outline: none;
            box-shadow: 0 0 0 3px rgba(45, 212, 165, .12);
        }


        /* FILTER MODE GELAP */

        html.dark-mode .filter-form {
            background: #142421;
            border: 1px solid #1f3631;
        }

        html.dark-mode .filter-form .field label {
            color: #dce9e5;
        }

        html.dark-mode .filter-form .field input,
        html.dark-mode .filter-form .field select {
            background: #0e1c19;
            color: #e4efec;
            border: 1px solid #304b43;
            color-scheme: dark;
        }

        html.dark-mode .filter-form .field input::placeholder {
            color: #829991;
        }

        html.dark-mode .filter-form .field input:focus,
        html.dark-mode .filter-form .field select:focus {
            border-color: #2dd4a5;
            outline: none;
            box-shadow: 0 0 0 3px rgba(45, 212, 165, .12);
        }

        html.dark-mode .filter-actions .btn-light {
            background: #24443b;
            color: #d1fae5;
        }

        html.dark-mode .filter-actions .btn-light:hover {
            background: #31594d;
        }


        /* TABEL RIWAYAT */

        html.dark-mode table {
            color: #e4efec;
        }

        html.dark-mode th {
            background: #1a302b;
            color: #b9ccc5;
            border-bottom: 1px solid #30463f;
        }

        html.dark-mode td {
            color: #dce9e5;
            border-bottom: 1px solid #263b35;
        }

        html.dark-mode tbody tr {
            background: #142421;
        }

        html.dark-mode tbody tr:hover {
            background: #1b332d;
        }

        html.dark-mode .table-info {
            color: #93aba4;
        }

        /* TAG TRANSAKSI */

        html.dark-mode .tag.in {
            background: #14532d;
            color: #bbf7d0;
        }

        html.dark-mode .tag.out {
            background: #7f1d1d;
            color: #fecaca;
        }

        /* BUKTI TRANSAKSI */

        html.dark-mode .proof a {
            color: #5eead4;
        }

        html.dark-mode .proof a:hover {
            color: #99f6e4;
        }

        /* ALERT */

        html.dark-mode .alert {
            background: #123d2c;
            color: #bbf7d0;
            border: 1px solid #166534;
        }

        html.dark-mode .errors {
            background: #451a1a;
            color: #fecaca;
            border: 1px solid #991b1b;
        }

        /* BUTTON */

        html.dark-mode .btn-light {
            background: #24443b;
            color: #d1fae5;
        }

        html.dark-mode .btn-light:hover {
            background: #31594d;
        }

        html.dark-mode .btn-danger {
            background: #7f1d1d;
            color: #fecaca;
        }

        /* PAGINATION */

        html.dark-mode .pagination-custom {
            border-top-color: #30463f;
        }

        html.dark-mode .pagination-info {
            color: #a9beb8;
        }

        html.dark-mode .pagination-info strong {
            color: #e4efec;
        }

        html.dark-mode .page-btn {
            background: #1a302b;
            color: #dce9e5;
            border-color: #30463f;
        }

        html.dark-mode .page-btn:hover:not(.disabled):not(.active) {
            background: #24483e;
            border-color: #2dd4a5;
            color: #5eead4;
        }

        html.dark-mode .page-btn.active {
            background: #0f766e;
            border-color: #0f766e;
            color: #ffffff;
        }

        html.dark-mode .page-btn.disabled {
            background: #172622;
            color: #60756e;
            border-color: #263b35;
        }

    </style>
</head>
<body>
    @include('layouts.sidebar-admin')
    <main class="main">
        <div class="heading">
            <div><h1>Manajemen Keuangan</h1><div class="muted">Pencatatan kas Bank Sampah Griya Ayu</div></div>
        </div>

        @if(session('success'))<div class="alert">{{ session('success') }}</div>@endif
        @if($errors->any())<div class="errors"><strong>Periksa kembali:</strong><ul style="margin:6px 0 0;padding-left:20px">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif

        <section class="cards">
            <div class="card"><small><i class="fa-solid fa-wallet"></i> Kas Tunai Bank Sampah</small><strong>Rp {{ number_format($saldoKas,0,',','.') }}</strong><div class="muted">Uang kas yang tercatat tersedia</div></div>
            <div class="card"><small><i class="fa-solid fa-users"></i> Total Saldo Nasabah</small><strong>Rp {{ number_format($totalSaldoNasabah,0,',','.') }}</strong><div class="muted">Kewajiban saldo seluruh nasabah</div></div>
            <div class="card"><small><i class="fa-solid fa-arrow-down"></i> Pemasukan Bulan Ini</small><strong class="green">Rp {{ number_format($pemasukanBulanIni,0,',','.') }}</strong></div>
            <div class="card"><small><i class="fa-solid fa-arrow-up"></i> Pengeluaran Bulan Ini</small><strong class="red">Rp {{ number_format($pengeluaranBulanIni,0,',','.') }}</strong></div>
        </section>

        <section class="panel">
            <h2><i class="fa-solid fa-circle-plus"></i> Catat Transaksi Keuangan</h2>
            <form method="POST" action="{{ route('admin.keuangan.store') }}" enctype="multipart/form-data" id="formKeuangan">
                @csrf
                <div class="form-grid">

                    <div class="field"><label>Jenis Transaksi</label>
                        <select name="jenis_transaksi" id="jenisTransaksi" required><option value="pemasukan">Pemasukan</option><option value="pengeluaran">Pengeluaran</option></select></div>
                    <div class="field"><label>Kategori</label><select name="kategori" id="kategori" required>

                        <option value="saldo_awal" @selected(!$saldoAwalSudahAda)>Saldo Awal Kas</option>
                        <option value="tambahan_modal" @selected($saldoAwalSudahAda)>Tambahan Modal</option>
                        <option value="penjualan_induk">Penjualan ke Bank Sampah Induk</option>
                        <option value="operasional">Pengeluaran Operasional</option>
                        <option value="lainnya">Lainnya</option>
                    </select>@if($saldoAwalSudahAda)<div class="help">Saldo awal sudah pernah dicatat. Gunakan Tambahan Modal untuk dana berikutnya.</div>@endif</div>
                    <div class="field" id="nominalField"><label>Nominal (Rp)</label><input type="number" name="nominal" id="nominal" min="1" step="0.01" placeholder="Contoh: 100000"></div>
                    <div class="field"><label>Tanggal Transaksi</label><input type="date" name="tanggal_transaksi" value="{{ old('tanggal_transaksi', today()->toDateString()) }}" required></div>
                    <div class="field full"><label>Keterangan</label><textarea name="keterangan" placeholder="Tuliskan keterangan transaksi..." onkeydown="blokirKarakterSearch(event)" oninput="this.value = this.value.replace(/[^A-Za-z0-9_() .,!]/g, ''); searchTable()">{{ old('keterangan') }}</textarea></div>
                    <div class="field full" id="detailPenjualan" style="display:none">
                        <label>Detail Penjualan Sampah ke Induk</label>
                        <div id="barisPenjualan">
                            <div class="detail-row">
                                <select name="detail_penjualan[0][id_jenis_sampah]" required><option value="">Pilih jenis sampah</option>@foreach(\App\Models\JenisSampah::where('status',true)->orderBy('nama_sampah')->get() as $jenis)<option value="{{ $jenis->id_jenis_sampah }}">{{ $jenis->nama_sampah }}</option>@endforeach</select>
                                <input type="number" name="detail_penjualan[0][berat_kg]" min="0.001" step="0.001" placeholder="Berat (kg)" required>
                                <input type="number" name="detail_penjualan[0][harga_per_kg]" min="0.01" step="0.01" placeholder="Harga per kg (Rp)" required>
                                <button type="button" class="btn btn-danger" onclick="hapusBaris(this)"><i class="fa-solid fa-trash"></i></button>
                            </div>
                        </div>
                        <button type="button" class="btn btn-light" onclick="tambahBaris()"><i class="fa-solid fa-plus"></i> Tambah jenis sampah</button>
                        <div class="help">Total penjualan dihitung otomatis oleh server dari berat (kg) × harga per kg setiap jenis sampah.</div>
                    </div>
                    <div class="field full"><label>Bukti Transaksi (JPG, PNG, PDF maksimal 5 MB)</label><input type="file" name="bukti_transaksi" accept=".jpg,.jpeg,.png,.pdf" id="bukti"><div class="help">Wajib untuk penjualan ke induk dan pengeluaran operasional.</div></div>
                    <div class="full"><button type="submit" class="btn"><i class="fa-solid fa-floppy-disk"></i> Simpan Transaksi</button></div>
                </div>
            </form>
        </section>

        
        <section class="panel">
            <h2><i class="fa-solid fa-clock-rotate-left"></i> Riwayat Transaksi Keuangan</h2>

            <!-- Filter dan Pencarian -->
            <form method="GET" action="{{ route('admin.keuangan.index') }}" class="filter-form">
                <div class="filter-grid">
                    <div class="field">
                        <label for="q">Pencarian</label>
                        <input
                            type="text"
                            id="q"
                            name="q"
                            value="{{ request('q') }}"
                            placeholder="Kode, keterangan, atau pencatat..."onkeydown="blokirKarakterSearch(event)" oninput="this.value = this.value.replace(/[^A-Za-z0-9_()]/g, ''); searchTable()"
                        >
                    </div>

                    <div class="field">
                        <label for="filterJenis">Jenis Transaksi</label>
                        <select name="jenis_transaksi" id="filterJenis">
                            <option value="">Semua Jenis</option>
                            <option value="pemasukan" @selected(request('jenis_transaksi') === 'pemasukan')>
                                Pemasukan
                            </option>
                            <option value="pengeluaran" @selected(request('jenis_transaksi') === 'pengeluaran')>
                                Pengeluaran
                            </option>
                        </select>
                    </div>

                    <div class="field">
                        <label for="filterKategori">Kategori</label>
                        <select name="kategori" id="filterKategori">
                            <option value="">Semua Kategori</option>
                            <option value="saldo_awal" @selected(request('kategori') === 'saldo_awal')>
                                Saldo Awal
                            </option>
                            <option value="tambahan_modal" @selected(request('kategori') === 'tambahan_modal')>
                                Tambahan Modal
                            </option>
                            <option value="penjualan_induk" @selected(request('kategori') === 'penjualan_induk')>
                                Penjualan ke Induk
                            </option>
                            <option value="operasional" @selected(request('kategori') === 'operasional')>
                                Operasional
                            </option>
                            <option value="lainnya" @selected(request('kategori') === 'lainnya')>
                                Lainnya
                            </option>
                        </select>
                    </div>

                    <div class="field">
                        <label for="tanggalDari">Dari Tanggal</label>
                        <input
                            type="date"
                            name="tanggal_dari"
                            id="tanggalDari"
                            value="{{ request('tanggal_dari') }}"
                        >
                    </div>

                    <div class="field">
                        <label for="tanggalSampai">Sampai Tanggal</label>
                        <input
                            type="date"
                            name="tanggal_sampai"
                            id="tanggalSampai"
                            value="{{ request('tanggal_sampai') }}"
                        >
                    </div>
                </div>

                <div class="filter-actions">
                    <a href="{{ route('admin.keuangan.index') }}" class="btn btn-light">
                        <i class="fa-solid fa-rotate-left"></i> Reset
                    </a>

                    <button type="submit" class="btn">
                        <i class="fa-solid fa-filter"></i> Terapkan Filter
                    </button>
                </div>
            </form>

            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Kode / Tanggal</th>
                            <th>Jenis / Kategori</th>
                            <th>Detail</th>
                            <th>Nominal</th>
                            <th>Pencatat</th>
                            <th>Bukti</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($transaksi as $item)
                            <tr>
                                <td>
                                    <strong>{{ $item->kode_transaksi }}</strong>
                                    <br>
                                    <span class="muted">
                                        {{ $item->tanggal_transaksi?->format('d-m-Y') }}
                                    </span>
                                </td>

                                <td>
                                    <span class="tag {{ $item->jenis_transaksi === 'pemasukan' ? 'in' : 'out' }}">
                                        {{ ucfirst($item->jenis_transaksi) }}
                                    </span>
                                    <br>
                                    {{ str_replace('_', ' ', ucfirst($item->kategori)) }}
                                </td>

                                <td>
                                    <div class="detail-text">

                                        @if($item->keterangan)
                                            @php
                                                $judulDetail = preg_replace(
                                                    '/\s+#?[0-9A-HJKMNP-TV-Z]{26}$/i',
                                                    '',
                                                    $item->keterangan
                                                );
                                            @endphp

                                            <span class="detail-title">
                                                {{ $judulDetail }}
                                            </span>
                                        @else
                                            <span class="muted">-</span>
                                        @endif

                                        @if($item->detailPenjualan->isNotEmpty())
                                            <ul style="margin:6px 0;padding-left:17px">
                                                @foreach($item->detailPenjualan as $detail)
                                                    <li>
                                                        {{ $detail->jenisSampah?->nama_sampah }}:
                                                        {{ number_format((float)$detail->berat_kg, 3, ',', '.') }} kg
                                                        × Rp{{ number_format((float)$detail->harga_per_kg, 2, ',', '.') }}/kg
                                                    </li>
                                                @endforeach
                                            </ul>
                                        @endif

                                    </div>
                                </td>

                                <td>
                                    <strong class="{{ $item->jenis_transaksi === 'pemasukan' ? 'green' : 'red' }}">
                                        {{ $item->jenis_transaksi === 'pemasukan' ? '+' : '-' }}Rp
                                        {{ number_format((float)$item->nominal, 0, ',', '.') }}
                                    </strong>
                                </td>

                                <td>{{ $item->pencatat?->name ?? '-' }}</td>

                                <td class="proof">
                                    @if($item->bukti_transaksi)
                                        <a
                                            href="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($item->bukti_transaksi) }}"
                                            target="_blank"
                                            rel="noopener noreferrer"
                                        >
                                            Lihat bukti
                                        </a>
                                    @else
                                        -
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" style="text-align:center;color:#94a3b8;padding:25px">
                                    Tidak ada transaksi yang sesuai dengan pencarian atau filter.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
  
            <div class="pagination-custom">
                <div class="pagination-info">
                    Menampilkan
                    <strong>{{ $transaksi->firstItem() ?? 0 }}–{{ $transaksi->lastItem() ?? 0 }}</strong>
                    dari
                    <strong>{{ number_format($transaksi->total(), 0, ',', '.') }}</strong>
                    transaksi
                </div>

                @if($transaksi->lastPage() > 1)
                    <div class="pagination-nav">

                        {{-- Tombol sebelumnya --}}
                        @if($transaksi->onFirstPage())
                            <span class="page-btn disabled">
                                <i class="fa-solid fa-chevron-left"></i>
                            </span>
                        @else
                            <a href="{{ $transaksi->previousPageUrl() }}" class="page-btn">
                                <i class="fa-solid fa-chevron-left"></i>
                            </a>
                        @endif

                        {{-- Nomor halaman --}}
                        @foreach($transaksi->getUrlRange(
                            max(1, $transaksi->currentPage() - 2),
                            min($transaksi->lastPage(), $transaksi->currentPage() + 2)
                        ) as $halaman => $url)
                            <a
                                href="{{ $url }}"
                                class="page-btn {{ $transaksi->currentPage() == $halaman ? 'active' : '' }}"
                            >
                                {{ $halaman }}
                            </a>
                        @endforeach

                        {{-- Tombol berikutnya --}}
                        @if($transaksi->hasMorePages())
                            <a href="{{ $transaksi->nextPageUrl() }}" class="page-btn">
                                <i class="fa-solid fa-chevron-right"></i>
                            </a>
                        @else
                            <span class="page-btn disabled">
                                <i class="fa-solid fa-chevron-right"></i>
                            </span>
                        @endif

                    </div>
                @endif
            </div>

        </section>

    </main>
<script>
let nomorBaris = 1;
const daftarJenis = @json(\App\Models\JenisSampah::where('status', true)->orderBy('nama_sampah')->get(['id_jenis_sampah','nama_sampah']));
const jenisSelect = document.getElementById('jenisTransaksi');
const kategoriSelect = document.getElementById('kategori');
const detailBox = document.getElementById('detailPenjualan');
const nominalField = document.getElementById('nominalField');
const nominalInput = document.getElementById('nominal');

function sinkronForm(){
    const kategori = kategoriSelect.value;
    const jual = kategori === 'penjualan_induk';

    detailBox.style.display = jual ? 'block' : 'none';
    nominalField.style.display = jual ? 'none' : 'block';

    nominalInput.required = !jual;

    // Tentukan jenis transaksi berdasarkan kategori.
    if (kategori === 'operasional') {
        jenisSelect.value = 'pengeluaran';
    } else if (['saldo_awal', 'tambahan_modal', 'penjualan_induk'].includes(kategori)) {
        jenisSelect.value = 'pemasukan';
    }

    // Hanya kategori yang jenis transaksinya sudah ditentukan
    // yang mengunci dropdown.
    const jenisDikunci = [
        'saldo_awal',
        'tambahan_modal',
        'penjualan_induk',
        'operasional'
    ].includes(kategori);

    jenisSelect.disabled = jenisDikunci;

    let mirror = document.getElementById('jenisMirror');

    if (!mirror) {
        mirror = document.createElement('input');
        mirror.type = 'hidden';
        mirror.name = 'jenis_transaksi';
        mirror.id = 'jenisMirror';
        document.getElementById('formKeuangan').appendChild(mirror);
    }

    mirror.value = jenisSelect.value;
    mirror.disabled = !jenisDikunci;

    jenisSelect.name = jenisDikunci ? '' : 'jenis_transaksi';

    document.querySelectorAll('#barisPenjualan select, #barisPenjualan input').forEach(el => {
        el.required = jual;
        el.disabled = !jual;
    });
}

kategoriSelect.addEventListener('change', sinkronForm);
jenisSelect.addEventListener('change', () => { if (jenisSelect.value === 'pengeluaran' && kategoriSelect.value !== 'operasional') kategoriSelect.value='lainnya'; sinkronForm(); });
function tambahBaris(){
    const index = nomorBaris++;
    const row = document.createElement('div'); row.className='detail-row';
    const select = document.createElement('select'); select.name=`detail_penjualan[${index}][id_jenis_sampah]`; select.innerHTML='<option value="">Pilih jenis sampah</option>';
    daftarJenis.forEach(j => { const opt=document.createElement('option'); opt.value=j.id_jenis_sampah; opt.textContent=j.nama_sampah; select.appendChild(opt); });
    const berat=document.createElement('input'); berat.type='number'; berat.name=`detail_penjualan[${index}][berat_kg]`; berat.min='0.001'; berat.step='0.001'; berat.placeholder='Berat (kg)';
    const harga=document.createElement('input'); harga.type='number'; harga.name=`detail_penjualan[${index}][harga_per_kg]`; harga.min='0.01'; harga.step='0.01'; harga.placeholder='Harga per kg (Rp)';
    const del=document.createElement('button'); del.type='button'; del.className='btn btn-danger'; del.innerHTML='<i class="fa-solid fa-trash"></i>'; del.onclick=()=>hapusBaris(del);
    row.append(select,berat,harga,del); document.getElementById('barisPenjualan').appendChild(row); sinkronForm();
}
function hapusBaris(button){const rows=document.querySelectorAll('#barisPenjualan .detail-row'); if(rows.length>1) button.closest('.detail-row').remove();}
sinkronForm();
</script>
</body>
</html>
