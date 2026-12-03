<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Laporan Penyerahan BSI - SIRAYA</title>

    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"
    >

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 0;
            background: #f4f7f6;
            color: #172b27;
            font-family: Arial, Helvetica, sans-serif;
        }

        .laporan-main {
            margin-left: 230px;
            min-height: 100vh;
            padding: 35px 40px 50px;
        }

        .laporan-container {
            width: 100%;
            max-width: 1250px;
            margin: 0 auto;
            border-radius: 14px;
        }

        .laporan-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            margin-bottom: 25px;
        }

        .laporan-header h1 {
            margin: 0 0 6px;
            font-size: 28px;
            color: #153b38;
        }

        .laporan-header p {
            margin: 0;
            font-size: 14px;
            color: #71807d;
        }

        .btn-tambah {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 12px 18px;
            background: #123d36;
            color: white;
            border: 1px solid #123d36;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            white-space: nowrap;
            transition: 0.2s;
        }

        .btn-tambah:hover {
            background: #0d302b;
            color: white;
            transform: translateY(-1px);
        }

        .laporan-summary {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 18px;
            margin-bottom: 22px;
        }

        .summary-card {
            background: white;
            border-radius: 14px;
            padding: 20px;
            box-shadow: 0 3px 12px rgba(15, 60, 53, 0.06);
        }

        .summary-label {
            margin-bottom: 10px;
            font-size: 12px;
            color: #7b8b88;
        }

        .summary-value {
            font-size: 27px;
            font-weight: 700;
            color: #153b38;
        }

        .laporan-table-card {
            background: white;
            border-radius: 14px;
            padding: 22px;
            box-shadow: 0 3px 12px rgba(15, 60, 53, 0.06);

        }

        .laporan-table-header {
            margin-bottom: 18px;
        }

        .laporan-table-title {
            margin: 0;
            font-size: 18px;
            color: #172b2b;
        }

        .laporan-table-subtitle {
            margin: 5px 0 0;
            font-size: 12px;
            color: #899693;
        }

        .table-wrapper {
            width: 100%;
            overflow-x: auto;
        }

        .laporan-table {
            width: 100%;
            min-width: 850px;
            border-collapse: collapse;
        }

        .laporan-table thead {
            background: #f5f8f7;
        }

        .laporan-table th {
            padding: 14px;
            border-bottom: 1px solid #e5ece9;
            color: #536560;
            font-size: 11px;
            text-align: left;
            text-transform: uppercase;
            white-space: nowrap;
        }

        .laporan-table td {
            padding: 15px 14px;
            border-bottom: 1px solid #edf1f0;
            color: #344541;
            font-size: 13px;
            white-space: nowrap;
        }

        .laporan-table tbody tr:hover {
            background: #f9fbfa;
        }

        .laporan-table tbody tr:last-child td {
            border-bottom: none;
        }

        .status {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
        }

        .status-draft {
            background: #fff4dc;
            color: #9a6900;
        }

        .status-siap {
            background: #e2f0ff;
            color: #23619a;
        }

        .status-selesai {
            background: #e1f5e9;
            color: #167346;
        }

        .btn-detail {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            padding: 8px 12px;
            border-radius: 7px;
            background: #123d36;
            color: white;
            font-size: 12px;
            font-weight: 600;
            text-decoration: none;
        }

        .btn-detail:hover {
            background: #0d302b;
            color: white;
        }

        .laporan-empty {
            padding: 50px 20px;
            text-align: center;
            color: #899693;
        }

        .laporan-empty-icon {
            width: 48px;
            height: 48px;
            margin: 0 auto 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            background: #eef5f2;
            color: #6b8981;
            font-size: 20px;
        }

        .laporan-empty-title {
            margin-bottom: 5px;
            font-size: 14px;
            font-weight: 600;
            color: #536560;
        }

        .laporan-empty-text {
            font-size: 12px;
        }

        /* =========================
        PAGINATION - SAMA DENGAN KELOLA SAMPAH
        ========================= */

        .table-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 18px;
            gap: 12px;
        }

        .table-info {
            color: #7b8783;
            font-size: 12px;
        }

        .pagination {
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .page-btn {
            width: 28px;
            height: 28px;
            border: 1px solid #dfe6e3;
            background: white;
            color: #172b27;
            border-radius: 6px;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
        }

        .page-btn.active {
            background: #2d765d;
            color: white;
            border-color: #2d765d;
        }

        .page-btn:disabled {
            opacity: 0.4;
            cursor: not-allowed;
        }

        .page-btn:not(:disabled):hover {
            border-color: #2d765d;
            color: #2d765d;
        }

        @media (max-width: 1000px) {
            .laporan-summary {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 900px) {
            .laporan-main {
                margin-left: 0;
                padding: 25px 18px 40px;
            }
        }

        @media (max-width: 600px) {
            .laporan-header {
                align-items: flex-start;
                flex-direction: column;
            }

            .laporan-summary {
                grid-template-columns: 1fr;
            }

            .btn-tambah {
                width: 100%;
            }
        }

        /* Hilangkan background tambahan pada area konten laporan */
        html.dark-mode body .laporan-container {
            background: transparent !important;
            border: none !important;
            box-shadow: none !important;
        }

        /* =========================================
        PERBAIKAN KONTRAS MODE GELAP
        HALAMAN LAPORAN PENYERAHAN SIRAYA
        ========================================= */

        /* Judul halaman */
        .laporan-header h1 {
            color: #f1f5f9 !important;
        }

        .laporan-header p {
            color: #a8bbb3 !important;
        }

        /* Tombol buat laporan */
        .btn-tambah {
            background: #176b57 !important;
            border-color: #23866d !important;
            color: #ffffff !important;
        }

        .btn-tambah:hover {
            background: #21866d !important;
            color: #ffffff !important;
        }

        /* Kartu ringkasan */
        .summary-card {
            background: #132a25 !important;
            border: 1px solid #29443d !important;
        }

        .summary-label {
            color: #a8bbb3 !important;
        }

        .summary-value {
            color: #f1f5f9 !important;
        }

        /* Kartu tabel */
        .laporan-table-card {
            background: #132a25 !important;
            border: 1px solid #29443d !important;
        }

        .laporan-table-title {
            color: #f1f5f9 !important;
        }

        .laporan-table-subtitle {
            color: #a8bbb3 !important;
        }

        /* Header tabel */
        .laporan-table thead {
            background: #1b352e !important;
        }

        .laporan-table th {
            background: #1b352e !important;
            color: #b6d0c5 !important;
            border-bottom: 1px solid #315248 !important;
        }

        /* Isi tabel */
        .laporan-table td {
            color: #e2e8f0 !important;
            border-bottom: 1px solid #29443d !important;
        }

        .laporan-table tbody tr:hover {
            background: #1d3a31 !important;
        }

        .laporan-table tbody tr:last-child td {
            border-bottom: none !important;
        }

        /* Badge status */
        .status-draft {
            background: #713f12 !important;
            color: #fde68a !important;
        }

        .status-siap {
            background: #1e3a5f !important;
            color: #bfdbfe !important;
        }

        .status-selesai {
            background: #14532d !important;
            color: #bbf7d0 !important;
        }

        /* Tombol detail */
        .btn-detail {
            background: #176b57 !important;
            color: #ffffff !important;
        }

        .btn-detail:hover {
            background: #21866d !important;
            color: #ffffff !important;
        }

        /* Tampilan ketika belum ada laporan */
        .laporan-empty {
            color: #a8bbb3 !important;
        }

        .laporan-empty-icon {
            background: #1b352e !important;
            color: #a8c9bc !important;
        }

        .laporan-empty-title {
            color: #e2e8f0 !important;
        }

        .laporan-empty-text {
            color: #a8bbb3 !important;
        }

        /* Pagination Laravel */
        .pagination-wrapper nav > div {
            background: transparent !important;
        }

        .pagination-wrapper nav span,
        .pagination-wrapper nav a {
            color: #d1e5dc !important;
        }

        .pagination-wrapper nav a {
            background: #1b352e !important;
            border-color: #315248 !important;
        }

        .pagination-wrapper nav a:hover {
            background: #285044 !important;
        }

        .pagination-wrapper nav span[aria-current="page"] span {
            background: #21866d !important;
            color: #ffffff !important;
            border-color: #21866d !important;
        }

        .pagination-wrapper nav span[aria-disabled="true"] {
            color: #71877d !important;
        }

    </style>
</head>

<body>

    {{-- SIDEBAR --}}
    @include('layouts.sidebar-admin')

    <main class="laporan-main">

        <div class="laporan-container">

            {{-- HEADER --}}
            <div class="laporan-header">

                <div>
                    <h1>Laporan Penyerahan ke Bank Sampah Induk</h1>

                    <p>
                        Pendataan stok sampah yang akan diserahkan kepada Bank Sampah Induk.
                    </p>
                </div>

                <a
                    href="{{ route('admin.laporan.create') }}"
                    class="btn-tambah"
                >
                    <i class="fa-solid fa-plus"></i>
                    Buat Laporan
                </a>

            </div>


            {{-- RINGKASAN --}}
            <div class="laporan-summary">

                <div class="summary-card">
                    <div class="summary-label">
                        Total Laporan
                    </div>

                    <div class="summary-value">
                        {{ $totalLaporan }}
                    </div>
                </div>

                <div class="summary-card">
                    <div class="summary-label">
                        Draft
                    </div>

                    <div class="summary-value">
                        {{ $totalDraft }}
                    </div>
                </div>

                <div class="summary-card">
                    <div class="summary-label">
                        Siap Diserahkan
                    </div>

                    <div class="summary-value">
                        {{ $totalSiapDiserahkan }}
                    </div>
                </div>

                <div class="summary-card">
                    <div class="summary-label">
                        Sudah Diserahkan
                    </div>

                    <div class="summary-value">
                        {{ $totalSudahDiserahkan }}
                    </div>
                </div>

            </div>


            {{-- DAFTAR LAPORAN --}}
            <div class="laporan-table-card">

                <div class="laporan-table-header">

                    <h2 class="laporan-table-title">
                        Daftar Laporan Penyerahan
                    </h2>

                    <p class="laporan-table-subtitle">
                        Riwayat pendataan stok sampah untuk Bank Sampah Induk.
                    </p>

                </div>


                @if($laporan->isEmpty())

                    <div class="laporan-empty">

                        <div class="laporan-empty-icon">
                            <i class="fa-solid fa-file-circle-xmark"></i>
                        </div>

                        <div class="laporan-empty-title">
                            Belum ada laporan penyerahan
                        </div>

                        <div class="laporan-empty-text">
                            Klik tombol Buat Laporan untuk mulai mendata stok sampah.
                        </div>

                    </div>

                @else

                    <div class="table-wrapper">

                        <table class="laporan-table">

                            <thead>
                                <tr>
                                    <th>No.</th>
                                    <th>Nomor Laporan</th>
                                    <th>Tanggal Pendataan</th>
                                    <th>Jumlah Jenis Sampah</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>

                            <tbody>

                                @foreach($laporan as $item)

                                    <tr>

                                        <td>
                                            {{ $laporan->firstItem() + $loop->index }}
                                        </td>

                                        <td>
                                            <strong>{{ $item->nomor_laporan }}</strong>
                                        </td>

                                        <td>
                                            {{ $item->tanggal_laporan->format('d/m/Y') }}
                                        </td>

                                        <td>
                                            {{ $item->detail_laporan_count }} jenis
                                        </td>

                                        <td>

                                            @if($item->status === 'draft')

                                                <span class="status status-draft">
                                                    Draft
                                                </span>

                                            @elseif($item->status === 'siap_diserahkan')

                                                <span class="status status-siap">
                                                    Siap Diserahkan
                                                </span>

                                            @else

                                                <span class="status status-selesai">
                                                    Sudah Diserahkan
                                                </span>

                                            @endif

                                        </td>

                                        <td>
                                            <a
                                                href="{{ route('admin.laporan.show', $item->id_laporan) }}"
                                                class="btn-detail"
                                            >
                                                <i class="fa-solid fa-eye"></i>
                                                Detail
                                            </a>
                                        </td>

                                    </tr>

                                @endforeach

                            </tbody>

                        </table>

                    </div>

                    <div class="table-footer">
                        <div class="table-info">
                            Menampilkan
                            {{ $laporan->firstItem() ?? 0 }}
                            -
                            {{ $laporan->lastItem() ?? 0 }}
                            dari
                            {{ $laporan->total() }}
                            data
                        </div>

                        <div class="pagination">
                            @if ($laporan->lastPage() > 1)

                                <a
                                    href="{{ $laporan->previousPageUrl() ?? '#' }}"
                                    class="page-btn"
                                    style="{{ $laporan->onFirstPage() ? 'pointer-events:none;' : '' }}"
                                >‹</a>

                                @php
                                    $halamanAwal = max(1, $laporan->currentPage() - 2);
                                    $halamanAkhir = min(
                                        $laporan->lastPage(),
                                        $halamanAwal + 4
                                    );

                                    $halamanAwal = max(1, $halamanAkhir - 4);
                                @endphp

                                @for ($halaman = $halamanAwal; $halaman <= $halamanAkhir; $halaman++)
                                    <a
                                        href="{{ $laporan->url($halaman) }}"
                                        class="page-btn {{ $halaman === $laporan->currentPage() ? 'active' : '' }}"
                                    >
                                        {{ $halaman }}
                                    </a>
                                @endfor

                                <a
                                    href="{{ $laporan->nextPageUrl() ?? '#' }}"
                                    class="page-btn"
                                    style="{{ !$laporan->hasMorePages() ? 'pointer-events:none;' : '' }}"
                                >›</a>

                            @endif
                        </div>
                    </div>

                @endif

            </div>

        </div>

    </main>

</body>
</html>