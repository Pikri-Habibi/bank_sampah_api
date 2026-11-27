<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"
    >
    <title>Riwayat Transaksi</title>
    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            background: #f4f7fb;
            margin: 0;
            padding: 0;
            color: #1f2937;
        }

        /* =========================
           MAIN CONTENT
        ========================= */

        .main {
            margin-left: 230px;
            min-height: 100vh;
            padding: 35px 32px 60px;
        }

        .content {
            max-width: 1250px;
            margin: 0 auto;
        }

        .page-header {
            margin-bottom: 28px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            flex-wrap: wrap;
        }

        .page-header-left h1 {
            margin: 0 0 5px;
            font-size: 28px;
            color: #153b38;
        }

        .page-header-left p {
            margin: 0;
            color: #6b7f7b;
            font-size: 14px;
        }

        .count-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: linear-gradient(135deg, #153b38 0%, #154e50 100%);
            color: #fff;
            padding: 9px 16px;
            border-radius: 999px;
            font-size: 13px;
            font-weight: 600;
            box-shadow: 0 4px 12px rgba(21, 59, 56, 0.25);
        }

        .count-badge::before {
            content: "▤";
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 22px;
            height: 22px;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 6px;
            font-size: 12px;
        }

        /* =========================
           CARD
        ========================= */

        .card {
            background: white;
            border-radius: 14px;
            padding: 22px;
            margin-bottom: 20px;
            box-shadow: 0 4px 15px rgba(15, 60, 53, 0.06);
        }

        .card-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            margin-bottom: 18px;
            padding-bottom: 16px;
            border-bottom: 1px solid #edf1f0;
        }

        .card-title {
            margin: 0;
            font-size: 19px;
            color: #172b2b;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .card-title::before {
            content: "";
            display: inline-block;
            width: 5px;
            height: 22px;
            background: linear-gradient(180deg, #2c8069 0%, #319d7c 100%);
            border-radius: 3px;
        }

        .card-description {
            margin: 5px 0 0;
            font-size: 13px;
            color: #7b8b88;
        }

        /* =========================
           SUMMARY CARDS
        ========================= */

        .summary-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 16px;
            margin-bottom: 20px;
        }

        .summary-card {
            background: #fff;
            border-radius: 14px;
            padding: 18px 20px;
            box-shadow: 0 4px 15px rgba(15, 60, 53, 0.06);
            display: flex;
            align-items: center;
            gap: 14px;
            border-left: 4px solid transparent;
            transition: transform 0.15s ease, box-shadow 0.15s ease;
        }

        .summary-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(15, 60, 53, 0.1);
        }

        .summary-icon {
            width: 46px;
            height: 46px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            flex-shrink: 0;
        }

        .summary-card.total {
            border-left-color: #2c8069;
        }

        .summary-card.total .summary-icon {
            background: #e6f4ef;
            color: #2c8069;
        }

        .summary-card.approved {
            border-left-color: #0ea5e9;
        }

        .summary-card.approved .summary-icon {
            background: #e0f2fe;
            color: #0369a1;
        }

        .summary-card.pending {
            border-left-color: #f59e0b;
        }

        .summary-card.pending .summary-icon {
            background: #fef3c7;
            color: #b45309;
        }

        .summary-card.rejected {
            border-left-color: #ef4444;
        }

        .summary-card.rejected .summary-icon {
            background: #fee2e2;
            color: #b91c1c;
        }

        .summary-info {
            flex: 1;
            min-width: 0;
        }

        .summary-label {
            font-size: 12px;
            color: #7b8b88;
            margin-bottom: 4px;
            text-transform: uppercase;
            letter-spacing: 0.3px;
            font-weight: 600;
        }

        .summary-value {
            font-size: 22px;
            font-weight: bold;
            color: #153b38;
            font-variant-numeric: tabular-nums;
        }

        /* =========================
           TABLE
        ========================= */

        .table-wrapper {
            overflow-x: auto;
        }

        .setoran-table {
            width: 100%;
            border-collapse: collapse;
            min-width: 800px;
        }

        .setoran-table th {
            background: #f5f8f7;
            color: #4f625e;
            font-size: 11px;
            text-align: left;
            padding: 13px 14px;
            font-weight: bold;
            white-space: nowrap;
            text-transform: uppercase;
            letter-spacing: 0.3px;
        }

        .setoran-table td {
            padding: 13px 14px;
            border-bottom: 1px solid #edf1f0;
            vertical-align: middle;
            font-size: 13px;
            color: #2b3d3b;
        }

        .setoran-table tbody tr {
            transition: background 0.15s ease;
        }

        .setoran-table tbody tr:hover {
            background: #f9fbfa;
        }

        .setoran-table tbody tr:last-child td {
            border-bottom: 0;
        }

        .setoran-table .waktu {
            color: #6b7f7b;
            font-size: 12.5px;
            white-space: nowrap;
        }

        .setoran-table .jenis-transaksi {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-weight: 600;
            color: #172b2b;
        }

        /* Titik indikator jenis transaksi */
        .setoran-table .jenis-transaksi::before {
            content: "";
            display: inline-block;
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: #2c8069;
        }

        /* Setoran: titik hijau */
        .setoran-table .jenis-transaksi.setoran::before {
            background: #16a34a;
        }

        /* Penarikan: titik merah */
        .setoran-table .jenis-transaksi.penarikan::before {
            background: #ef4444;
        }

        .setoran-table .berat {
            color: #4f625e;
            white-space: nowrap;
        }

        .setoran-table .nominal {
            white-space: nowrap;
            font-weight: bold;
            color: #16715e;
            font-variant-numeric: tabular-nums;
        }

        /* =========================
           STATUS BADGE
        ========================= */

        .status {
            display: inline-block;
            padding: 5px 11px;
            border-radius: 999px;
            font-size: 11.5px;
            font-weight: 600;
            white-space: nowrap;
            border: 1px solid transparent;
        }

        .status-disetujui,
        .status-approved,
        .status-success {
            background: #dcfce7;
            color: #166534;
            border-color: #bbf7d0;
        }

        .status-menunggu,
        .status-pending {
            background: #fef3c7;
            color: #92400e;
            border-color: #fde68a;
        }


        .status-rejected,
        .status-ditolak {
            background: #fee2e2;
            color: #991b1b;
            border-color: #fecaca;
        }
        .status-ditolak,
        .status-rejected {
            background: #fee2e2;
            color: #991b1b;
            border-color: #fecaca;
        }

        /* =========================
           EMPTY STATE
        ========================= */

        .empty-state {
            text-align: center;
            padding: 50px 20px;
            color: #899693;
        }

        .empty-state-icon {
            width: 64px;
            height: 64px;
            margin: 0 auto 14px;
            background: #f5f8f7;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 28px;
        }

        .empty-state-title {
            font-size: 15px;
            font-weight: 600;
            color: #4f625e;
            margin-bottom: 4px;
        }

        .empty-state-text {
            font-size: 13px;
            color: #899693;
        }

        /* =========================
        PAGINATION
        ========================= */

        .pagination-wrapper {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
            margin-top: 22px;
            padding-top: 18px;
            border-top: 1px solid #edf1f0;
        }

        .pagination-info {
            font-size: 13px;
            color: #7b8b88;
        }

        .pagination {
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .pagination a,
        .pagination span {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 36px;
            height: 36px;
            padding: 0 11px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
        }

        .pagination a {
            background: #f5f8f7;
            color: #2c8069;
            transition: 0.2s;
        }

        .pagination a:hover {
            background: #e6f4ef;
        }

        .pagination .active {
            background: #2c8069;
            color: white;
        }

        .pagination .disabled {
            background: #f5f8f7;
            color: #c0cbc7;
            cursor: not-allowed;
        }

        @media (max-width: 600px) {
            .pagination-wrapper {
                flex-direction: column;
                align-items: flex-start;
            }

            .pagination {
                flex-wrap: wrap;
            }
        }

        /* =========================
           RESPONSIVE
        ========================= */

        @media (max-width: 800px) {
            .sidebar {
                width: 190px;
            }

            .main {
                margin-left: 190px;
                padding: 25px 18px;
            }

            .card {
                padding: 18px;
            }

            .summary-value {
                font-size: 19px;
            }
        }

        @media (max-width: 600px) {
            .sidebar {
                position: static;
                width: 100%;
                height: auto;
            }

            .main {
                margin-left: 0;
            }

            .sidebar-bottom {
                margin-top: 20px;
            }

            .page-header {
                align-items: flex-start;
            }

            .page-header-left h1 {
                font-size: 22px;
            }
        }

        /* FILTER RIWAYAT TRANSAKSI */
        .filter-form {
            display: grid;
            grid-template-columns: repeat(4, minmax(150px, 1fr));
            gap: 16px;
            align-items: end;
            padding: 20px;
            margin-bottom: 24px;
            background: var(--card-bg, #fff);
            border: 1px solid var(--border-color, #e5e7eb);
            border-radius: 12px;
        }

        .filter-group {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .filter-group label {
            font-size: 13px;
            font-weight: 600;
            color: var(--text-color, #374151);
        }

        .filter-group input,
        .filter-group select {
            width: 100%;
            min-height: 42px;
            padding: 10px 12px;
            border: 1px solid var(--border-color, #d1d5db);
            border-radius: 8px;
            background: var(--input-bg, #fff);
            color: var(--text-color, #374151);
            font-size: 13px;
            outline: none;
        }

        .filter-group input:focus,
        .filter-group select:focus {
            border-color: #2d765d;
        }

        .filter-actions {
            display: flex;
            gap: 8px;
            grid-column: 1 / -1;
        }

        .btn-filter,
        .btn-reset {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            min-height: 40px;
            padding: 10px 18px;
            border: none;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
        }

        .btn-filter {
            background: #2d765d;
            color: white;
        }

        .btn-reset {
            background: #e5e7eb;
            color: #374151;
        }

        .btn-filter:hover {
            background: #0f463d;
        }

        .btn-reset:hover {
            background: #d1d5db;
        }

        @media (max-width: 900px) {
            .filter-form {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 600px) {
            .filter-form {
                grid-template-columns: 1fr;
            }

            .filter-actions {
                flex-wrap: wrap;
            }
        }


        
        /* =========================================
        PERBAIKAN KONTRAS MODE GELAP
        RIWAYAT TRANSAKSI SIRAYA
        ========================================= */

        /* Card utama */
        html.dark-mode .card {
            background: #132a25 !important;
            color: #e2e8f0 !important;
        }

        /* Judul dan deskripsi */
        html.dark-mode .page-header-left h1,
        html.dark-mode .card-title {
            color: #f1f5f9 !important;
        }

        html.dark-mode .page-header-left p,
        html.dark-mode .card-description {
            color: #a7c0b8 !important;
        }

        html.dark-mode .card-header {
            border-bottom-color: #29443d !important;
        }

        /* Filter */
        html.dark-mode .filter-form {
            background: #1a332d !important;
            border: 1px solid #315248 !important;
        }

        html.dark-mode .filter-group label {
            color: #dbe7e2 !important;
        }

        html.dark-mode .filter-group input,
        html.dark-mode .filter-group select {
            background: #0d211c !important;
            color: #f1f5f9 !important;
            border: 1px solid #34564b !important;
            color-scheme: dark;
        }

        html.dark-mode .filter-group input::placeholder {
            color: #8ba69c !important;
        }

        html.dark-mode .filter-group input:focus,
        html.dark-mode .filter-group select:focus {
            border-color: #2dd4a0 !important;
            box-shadow: 0 0 0 2px rgba(45, 212, 160, 0.12);
        }

        /* Tombol filter */
        html.dark-mode .btn-filter {
            background: #21866d !important;
            color: #ffffff !important;
        }

        html.dark-mode .btn-filter:hover {
            background: #176b57 !important;
        }

        html.dark-mode .btn-reset {
            background: #29443d !important;
            color: #e2e8f0 !important;
        }

        html.dark-mode .btn-reset:hover {
            background: #36584e !important;
        }

        /* Tabel */
        html.dark-mode .setoran-table th {
            background: #1b352e !important;
            color: #a9c9bd !important;
            border-bottom: 1px solid #315248 !important;
        }

        html.dark-mode .setoran-table td {
            color: #e2e8f0 !important;
            border-bottom: 1px solid #29443d !important;
        }

        html.dark-mode .setoran-table tbody tr:hover {
            background: #1d3a31 !important;
        }

        /* Waktu transaksi */
        html.dark-mode .setoran-table .waktu {
            color: #b6c9c1 !important;
        }

        /* Jenis transaksi */
        html.dark-mode .setoran-table .jenis-transaksi {
            color: #e2e8f0 !important;
        }

        html.dark-mode .setoran-table .jenis-transaksi.setoran::before {
            background: #34d399 !important;
        }

        html.dark-mode .setoran-table .jenis-transaksi.penarikan::before {
            background: #f87171 !important;
        }

        /* Detail jenis sampah */
        html.dark-mode .setoran-table td strong {
            color: #f1f5f9 !important;
        }

        html.dark-mode .setoran-table td span[style] {
            color: #a8bbb3 !important;
        }

        /* Berat total */
        html.dark-mode .setoran-table .berat {
            color: #e2e8f0 !important;
        }

        /* Nominal */
        html.dark-mode .setoran-table .nominal {
            color: #34d399 !important;
        }

        /* Status */
        html.dark-mode .status-disetujui,
        html.dark-mode .status-approved,
        html.dark-mode .status-success {
            background: #14532d !important;
            color: #bbf7d0 !important;
            border-color: #166534 !important;
        }

        html.dark-mode .status-menunggu,
        html.dark-mode .status-pending {
            background: #713f12 !important;
            color: #fde68a !important;
            border-color: #a16207 !important;
        }

        html.dark-mode .status-rejected,
        html.dark-mode .status-ditolak {
            background: #7f1d1d !important;
            color: #fecaca !important;
            border-color: #991b1b !important;
        }

        /* Empty state */
        html.dark-mode .empty-state {
            color: #a8bbb3 !important;
        }

        html.dark-mode .empty-state-icon {
            background: #1b352e !important;
            color: #a8c9bc !important;
        }

        html.dark-mode .empty-state-title {
            color: #e2e8f0 !important;
        }

        html.dark-mode .empty-state-text {
            color: #a8bbb3 !important;
        }

        /* Pagination */
        html.dark-mode .pagination-wrapper {
            border-top-color: #29443d !important;
        }

        html.dark-mode .pagination-info {
            color: #a8bbb3 !important;
        }

        html.dark-mode .pagination a {
            background: #1b352e !important;
            color: #6ee7b7 !important;
        }

        html.dark-mode .pagination a:hover {
            background: #285044 !important;
        }

        html.dark-mode .pagination .active {
            background: #21866d !important;
            color: #ffffff !important;
        }

        html.dark-mode .pagination .disabled {
            background: #1b352e !important;
            color: #647b71 !important;
        }

        /* Jumlah transaksi */
        html.dark-mode .count-badge {
            color: #ffffff !important;
        }

        /* MODE GELAP */

        html.dark-mode .modal-detail-content {
            background: #132a25;
        }

        html.dark-mode .modal-detail-header {
            border-bottom-color: #29443d;
        }

        html.dark-mode .modal-detail-header h2,
        html.dark-mode .detail-item strong {
            color: #f1f5f9;
        }

        html.dark-mode .modal-detail-header p,
        html.dark-mode .detail-item label {
            color: #a8bbb3;
        }

        html.dark-mode .modal-detail-close {
            background: #29443d;
            color: #e2e8f0;
        }

        html.dark-mode .detail-section h3 {
            border-bottom-color: #29443d;
            color: #6ee7b7;
        }

        html.dark-mode .detail-table th {
            background: #1b352e;
            color: #a9c9bd;
        }

        html.dark-mode .detail-table td {
            color: #e2e8f0;
            border-bottom-color: #29443d;
        }

        html.dark-mode .detail-total {
            background: #1b352e;
            color: #e2e8f0;
        }

        html.dark-mode .detail-total strong {
            color: #6ee7b7;
        }

        html.dark-mode .modal-detail-footer {
            border-top-color: #29443d;
        }

        @media (max-width: 600px) {
            .modal-detail {
                padding: 10px;
            }

            .modal-detail-content {
                max-height: 90vh;
            }

            .modal-detail-header,
            .modal-detail-body {
                padding: 18px;
            }

            .detail-grid {
                grid-template-columns: 1fr;
            }

            .detail-table {
                font-size: 11px;
            }
        }


    </style>
</head>
<body>
    @include('layouts.sidebar-admin')

    <main class="main">
        <div class="content">

            <!-- HEADER -->
            <div class="page-header">
                <div class="page-header-left">
                    <h1>Riwayat Transaksi</h1>
                    <p>Daftar seluruh transaksi setoran dan penarikan nasabah</p>
                </div>
                <span class="count-badge">{{ $transactions->total() }} transaksi</span>
            </div>

            <!-- CARD TABLE -->
            <div class="card">
                <div class="card-header">
                    <div>
                        <h2 class="card-title">Daftar Transaksi</h2>
                        <p class="card-description">Semua riwayat transaksi yang telah tercatat dalam sistem</p>
                    </div>
                </div>
                
                <form action="{{ route('admin.transaksi.history') }}" method="GET" class="filter-form">
                    <div class="filter-group">
                        <label for="nama_nasabah">Nama Nasabah</label>
                        <input
                            type="text"
                            id="nama_nasabah"
                            name="nama_nasabah"
                            placeholder="Cari nama nasabah..."onkeydown="blokirKarakterSearch(event)" oninput="this.value = this.value.replace(/[^A-Za-z0-9_()]/g, ''); searchTable()"
                            value="{{ request('nama_nasabah') }}"
                        >
                    </div>

                    <div class="filter-group">
                        <label for="nama_petugas">Nama Petugas</label>
                        <input
                            type="text"
                            id="nama_petugas"
                            name="nama_petugas"
                            placeholder="Cari nama petugas..."onkeydown="blokirKarakterSearch(event)" oninput="this.value = this.value.replace(/[^A-Za-z0-9_()]/g, ''); searchTable()"
                            value="{{ request('nama_petugas') }}"
                        >
                    </div>

                    <div class="filter-group">
                        <label for="tanggal_mulai">Dari Tanggal</label>
                        <input
                            type="date"
                            id="tanggal_mulai"
                            name="tanggal_mulai"
                            value="{{ request('tanggal_mulai') }}"
                        >
                    </div>

                    <div class="filter-group">
                        <label for="tanggal_akhir">Sampai Tanggal</label>
                        <input
                            type="date"
                            id="tanggal_akhir"
                            name="tanggal_akhir"
                            value="{{ request('tanggal_akhir') }}"
                        >
                    </div>

                    <div class="filter-group">
                        <label for="jenis_transaksi">Jenis Transaksi</label>
                        <select id="jenis_transaksi" name="jenis_transaksi">
                            <option value="">Semua Transaksi</option>
                            <option value="Setoran" {{ request('jenis_transaksi') == 'Setoran' ? 'selected' : '' }}>
                                Setoran
                            </option>
                            <option value="Penarikan" {{ request('jenis_transaksi') == 'Penarikan' ? 'selected' : '' }}>
                                Penarikan
                            </option>
                        </select>
                    </div>

                    <div class="filter-actions">
                        <button type="submit" class="btn-filter">
                            <i class="fa-solid fa-search"></i> Cari
                        </button>

                        <a href="{{ route('admin.transaksi.history') }}" class="btn-reset">
                            <i class="fa-solid fa-rotate-left"></i> Reset
                        </a>
                    </div>
                </form>

                {{-- TOMBOL EXPORT LAPORAN SETORAN --}}
                <form action="{{ route('admin.transaksi.history.export') }}" method="GET"
                    style="display: flex; justify-content: flex-end; margin-bottom: 20px;">

                    <input type="hidden" name="tanggal_mulai"
                        value="{{ request('tanggal_mulai') }}">

                    <input type="hidden" name="tanggal_akhir"
                        value="{{ request('tanggal_akhir') }}">

                    <button type="submit" class="btn-filter">
                        <i class="fa-solid fa-file-excel"></i>
                        Export Laporan Setoran
                    </button>
                </form>

                @if($transactions->isEmpty())
                    <div class="empty-state">
                        <div class="empty-state-icon">
                            <i class="fa-solid fa-folder-open"></i>
                        </div>
                        <div class="empty-state-title">Belum ada transaksi</div>
                        <div class="empty-state-text">Riwayat transaksi akan muncul di sini setelah ada aktivitas.</div>
                    </div>
                @else
                    <div class="table-wrapper">
                        <table class="setoran-table">
                            <thead>
                                <tr>
                                    <th>Waktu</th>
                                    <th>Jenis</th>
                                    <th>Nasabah</th>
                                    <th>Petugas</th>
                                    <th>Detail Jenis Sampah</th>
                                    <th>Berat Total (Gram)</th>
                                    <th>Nominal</th>
                                    <th>Status</th>
                                </tr>
                            </thead>

                            <tbody>
                                @foreach($transactions as $transaction)
                                    @php($statusClass = strtolower(str_replace(' ', '-', $transaction['status'])))

                                    <tr>
                                        <td class="waktu">
                                            {{ $transaction['waktu']->format('d/m/Y H:i') }}
                                        </td>

                                        <td>
                                            <span class="jenis-transaksi {{ strtolower($transaction['jenis_transaksi']) }}">
                                                {{ $transaction['jenis_transaksi'] }}
                                            </span>
                                        </td>

                                        <td>{{ $transaction['nasabah'] }}</td>

                                        <td>{{ $transaction['petugas'] }}</td>

                                        <td>
                                            @if($transaction['jenis_transaksi'] === 'Setoran' && count($transaction['detail_sampah']) > 0)
                                                <div style="display: flex; flex-direction: column; gap: 5px;">
                                                    @foreach($transaction['detail_sampah'] as $detail)
                                                        <div>
                                                            <strong>{{ $detail['nama_sampah'] }}</strong>
                                                            <span style="color: #64748b;">
                                                                ({{ number_format($detail['berat'], 0, ',', '.') }} gram)
                                                            </span>
                                                        </div>
                                                    @endforeach
                                                </div>
                                            @else
                                                -
                                            @endif
                                        </td>

                                        <td class="berat">
                                            {{ is_numeric($transaction['berat'])
                                                ? number_format((float) $transaction['berat'], 0, ',', '.') . ' gram'
                                                : '-' }}
                                        </td>

                                        <td class="nominal">
                                            Rp {{ number_format((float) $transaction['nominal'], 0, ',', '.') }}
                                        </td>

                                        <td>
                                            <span class="status status-{{ $statusClass }}">
                                                {{ $transaction['status'] }}
                                            </span>
                                        </td>
                                        <td style="text-align: center;">
                                            <button
                                                type="button"
                                                class="btn-detail-transaksi"
                                                data-detail="{{ json_encode($transaction, JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP | JSON_HEX_TAG) }}"
                                                onclick="bukaDetailTransaksi(this)"
                                                title="Lihat Detail Transaksi"
                                                style="
                                                    width: 34px;
                                                    height: 34px;
                                                    border: none;
                                                    border-radius: 8px;
                                                    background: #e6f4ef;
                                                    color: #2c8069;
                                                    cursor: pointer;
                                                    font-size: 14px;
                                                "
                                            >
                                                <i class="fa-solid fa-eye"></i>
                                            </button>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @if($transactions->hasPages())
                        <div class="pagination-wrapper">

                            <div class="pagination-info">
                                Menampilkan
                                {{ $transactions->firstItem() }}
                                -
                                {{ $transactions->lastItem() }}
                                dari
                                {{ $transactions->total() }} transaksi
                            </div>

                            <div class="pagination">
                                @if($transactions->onFirstPage())
                                    <span class="disabled">
                                        <i class="fa-solid fa-chevron-left"></i>
                                    </span>
                                @else
                                    <a href="{{ $transactions->previousPageUrl() }}">
                                        <i class="fa-solid fa-chevron-left"></i>
                                    </a>
                                @endif

                                @foreach($transactions->getUrlRange(1, $transactions->lastPage()) as $page => $url)
                                    @if($page == $transactions->currentPage())
                                        <span class="active">{{ $page }}</span>
                                    @else
                                        <a href="{{ $url }}">{{ $page }}</a>
                                    @endif
                                @endforeach

                                @if($transactions->hasMorePages())
                                    <a href="{{ $transactions->nextPageUrl() }}">
                                        <i class="fa-solid fa-chevron-right"></i>
                                    </a>
                                @else
                                    <span class="disabled">
                                        <i class="fa-solid fa-chevron-right"></i>
                                    </span>
                                @endif
                            </div>

                        </div>
                    @endif
                @endif
            </div>

        </div>
    </main>
</body>
</html>
