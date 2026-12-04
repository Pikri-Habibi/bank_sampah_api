<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"
    >

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <title>Dashboard Petugas - SIRAYA</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            background: #f3f6fa;
            margin: 0;
            padding: 0;
            color: #1f2937;
        }

        /* ==============================
           MAIN CONTENT
        ============================== */

        .main {
            margin-left: 230px;
            padding: 28px 32px;
            min-height: 100vh;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 24px;
            gap: 16px;
        }

        .page-title h2 {
            margin: 0;
            font-size: 27px;
            color: #1f2937;
            font-weight: 700;
        }

        .page-title p {
            margin: 5px 0 0;
            font-size: 14px;
            color: #7b8794;
        }

        /* ==============================
           NOTIFICATION
        ============================== */

        .notification-wrapper {
            position: relative;
        }

        .notification-button {
            position: relative;
            width: 44px;
            height: 44px;
            border: none;
            border-radius: 12px;
            background: white;
            color: #16715e;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            cursor: pointer;
            box-shadow: 0 3px 12px rgba(0,0,0,0.05);
            transition: 0.2s;
        }

        .notification-button:hover {
            background: #eaf5f1;
        }

        .notification-badge {
            position: absolute;
            top: -5px;
            right: -5px;
            min-width: 18px;
            height: 18px;
            padding: 0 4px;
            border-radius: 20px;
            background: #e53935;
            color: white;
            font-size: 10px;
            font-weight: bold;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 2px solid #f3f6fa;
        }

        .notification-dropdown {
            position: absolute;
            top: 52px;
            right: 0;
            width: 350px;
            background: white;
            border-radius: 12px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.12);
            display: none;
            z-index: 1000;
            overflow: hidden;
        }

        .notification-dropdown.show {
            display: block;
        }

        .notification-header {
            padding: 16px 18px;
            font-size: 14px;
            font-weight: bold;
            color: #17332e;
            border-bottom: 1px solid #edf1ef;
        }

        .notification-list {
            max-height: 350px;
            overflow-y: auto;
        }

        .notification-item {
            padding: 14px 18px;
            border-bottom: 1px solid #edf1ef;
            transition: background 0.2s;
        }

        .notification-item:hover {
            background: #f7faf8;
        }

        .notification-item.unread {
            background: #f0f8f5;
        }

        .notification-title {
            font-size: 13px;
            font-weight: bold;
            color: #17332e;
        }

        .notification-message {
            margin-top: 5px;
            font-size: 12px;
            line-height: 1.5;
            color: #71847f;
        }

        .notification-time {
            margin-top: 7px;
            font-size: 10px;
            color: #9aa9a5;
        }

        .notification-empty {
            padding: 25px 17px;
            text-align: center;
            font-size: 12px;
            color: #879691;
        }

        /* ==============================
           ALERT
        ============================== */

        .alert-success,
        .alert-error {
            padding: 13px 17px;
            border-radius: 9px;
            margin-bottom: 18px;
            font-size: 13px;
        }

        .alert-success {
            background: #dcfce7;
            color: #166534;
            border: 1px solid #bbf7d0;
        }

        .alert-error {
            background: #fee2e2;
            color: #991b1b;
            border: 1px solid #fecaca;
        }

        /* ==============================
           SECTION HEADING
        ============================== */

        .section-heading {
            margin: 24px 0 13px;
        }

        .section-heading h3 {
            margin: 0;
            font-size: 16px;
            font-weight: 700;
            color: #52615e;
        }

        .section-heading p {
            margin: 4px 0 0;
            font-size: 12px;
            color: #879691;
        }

        /* ==============================
           SUMMARY CARDS
        ============================== */

        .summary-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 16px;
            margin-bottom: 24px;
        }

        .summary-card {
            position: relative;
            background: white;
            border-radius: 13px;
            padding: 20px;
            min-height: 145px;
            box-shadow: 0 4px 13px rgba(31,41,55,0.045);
            transition: transform 0.2s, box-shadow 0.2s;
            overflow: hidden;
        }

        .summary-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(31,41,55,0.08);
        }

        .summary-card-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
        }

        .summary-label {
            font-size: 13px;
            color: #718079;
            font-weight: 500;
        }

        .summary-icon {
            width: 40px;
            height: 40px;
            border-radius: 11px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
            flex-shrink: 0;
        }

        .summary-value {
            margin-top: 12px;
            font-size: 25px;
            font-weight: 750;
            color: #1f2937;
            line-height: 1.2;
            overflow-wrap: anywhere;
        }

        .summary-description {
            margin-top: 8px;
            font-size: 11px;
            color: #89958f;
        }

        .icon-green {
            background: #e9f7ef;
            color: #10a66a;
        }

        .icon-blue {
            background: #edf4ff;
            color: #3478e5;
        }

        .icon-orange {
            background: #fff3e8;
            color: #ed8b25;
        }

        .icon-purple {
            background: #f2edff;
            color: #805ad5;
        }

        .icon-red {
            background: #fff0f0;
            color: #e05252;
        }

        .icon-teal {
            background: #e7f7f5;
            color: #0d9488;
        }

        /* ==============================
           DASHBOARD PANELS
        ============================== */

        .dashboard-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 18px;
            margin-bottom: 22px;
        }

        .panel {
            background: white;
            border-radius: 13px;
            padding: 21px;
            box-shadow: 0 4px 13px rgba(31,41,55,0.045);
            min-width: 0;
        }

        .panel-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 12px;
            margin-bottom: 18px;
        }

        .panel-header h3 {
            margin: 0;
            font-size: 15px;
            color: #25313f;
            font-weight: 700;
        }

        .panel-subtitle {
            display: block;
            margin-top: 5px;
            font-size: 11px;
            color: #879691;
        }

        .chart-container {
            position: relative;
            height: 280px;
        }

        .bar-chart-container {
            position: relative;
            height: 280px;
            overflow-y: auto;
            padding-right: 5px;
        }

        .bar-chart-inner {
            position: relative;
            min-height: 280px;
        }

        .month-filter {
            border: 1px solid #dce8e3;
            border-radius: 8px;
            padding: 7px 9px;
            font-size: 11px;
            color: #315c50;
            background: #fff;
            cursor: pointer;
            outline: none;
            max-width: 135px;
        }

        .month-filter:focus {
            border-color: #2c8069;
        }

        /* ==============================
           TRANSACTION TABLE
        ============================== */

        .recent-transactions {
            grid-column: 1 / -1;
        }

        .table-container {
            width: 100%;
            overflow-x: auto;
        }

        .dashboard-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13px;
        }

        .dashboard-table th {
            padding: 13px 12px;
            text-align: left;
            color: #71847f;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.3px;
            background: #f8faf9;
            border-bottom: 1px solid #edf1ef;
            white-space: nowrap;
        }

        .dashboard-table td {
            padding: 14px 12px;
            color: #465650;
            border-bottom: 1px solid #f0f3f2;
            vertical-align: middle;
        }

        .dashboard-table tbody tr:hover {
            background: #f8fbfa;
        }

        .nominal {
            font-weight: 700;
            color: #238052 !important;
            white-space: nowrap;
        }

        .status-badge {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: 700;
            text-transform: capitalize;
            white-space: nowrap;
        }

        .status-approved {
            background: #e8f6ef;
            color: #238052;
        }

        .status-pending {
            background: #fff4df;
            color: #b7791f;
        }

        .status-rejected {
            background: #fdecec;
            color: #c0392b;
        }

        .status-default {
            background: #edf0f2;
            color: #64748b;
        }

        .empty-state {
            padding: 35px 15px;
            text-align: center;
            color: #9aa6a1;
            font-size: 13px;
        }

        .empty-state i {
            display: block;
            margin-bottom: 10px;
            font-size: 27px;
            color: #c4d2cc;
        }

        /* ==============================
           RESPONSIVE
        ============================== */

        @media (max-width: 1100px) {
            .summary-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .main {
                padding: 25px 22px;
            }
        }

        @media (max-width: 768px) {
            .main {
                margin-left: 200px;
                padding: 22px 18px;
            }

            .dashboard-grid {
                grid-template-columns: 1fr;
            }

            .recent-transactions {
                grid-column: auto;
            }
        }

        @media (max-width: 600px) {
            .main {
                margin-left: 64px;
                padding: 18px 13px;
            }

            .summary-grid {
                grid-template-columns: 1fr;
                gap: 12px;
            }

            .summary-card {
                min-height: 125px;
            }

            .page-title h2 {
                font-size: 22px;
            }

            .topbar {
                align-items: flex-start;
            }

            .notification-dropdown {
                width: min(330px, calc(100vw - 90px));
            }

            .panel {
                padding: 16px;
            }

            .panel-header {
                flex-wrap: wrap;
            }

            .chart-container {
                height: 250px;
            }
        }

        /* ==============================
        DARK MODE - DASHBOARD PETUGAS
        ============================== */

        html.dark-mode body {
            background: #0b1f1a;
            color: #e2e8f0;
        }

        /* JUDUL HALAMAN */
        html.dark-mode .page-title h2 {
            color: #e2e8f0;
        }

        html.dark-mode .page-title p {
            color: #a3b8b1;
        }

        /* JUDUL SECTION */
        html.dark-mode .section-heading h3 {
            color: #d1e5dd;
        }

        html.dark-mode .section-heading p {
            color: #a3b8b1;
        }

        /* KARTU RINGKASAN */
        html.dark-mode .summary-card {
            background: #142a24;
            border: 1px solid #243d35;
        }

        html.dark-mode .summary-label {
            color: #b5c9c1;
        }

        html.dark-mode .summary-value {
            color: #f1f5f9;
        }

        html.dark-mode .summary-description {
            color: #9fb3aa;
        }

        /* PANEL GRAFIK DAN TRANSAKSI */
        html.dark-mode .panel {
            background: #142a24;
            border: 1px solid #243d35;
        }

        html.dark-mode .panel-header h3 {
            color: #e2e8f0;
        }

        html.dark-mode .panel-subtitle {
            color: #a3b8b1;
        }

        /* FILTER BULAN */
        html.dark-mode .month-filter {
            background: #1b352d;
            color: #e2e8f0;
            border-color: #365449;
        }

        html.dark-mode .month-filter:focus {
            border-color: #4caf91;
        }

        /* TABEL TRANSAKSI */
        html.dark-mode .dashboard-table th {
            background: #1b352d;
            color: #b8cec4;
            border-bottom-color: #365047;
        }

        html.dark-mode .dashboard-table td {
            color: #d1ddd7;
            border-bottom-color: #294139;
        }

        html.dark-mode .dashboard-table tbody tr:hover {
            background: #1b352d;
        }

        /* NOMINAL */
        html.dark-mode .nominal {
            color: #6ee7a8 !important;
        }

        /* EMPTY STATE */
        html.dark-mode .empty-state {
            color: #a3b8b1;
        }

        html.dark-mode .empty-state i {
            color: #66877a;
        }

        /* NOTIFIKASI */
        html.dark-mode .notification-dropdown {
            background: #142a24;
            border: 1px solid #365047;
        }

        html.dark-mode .notification-header,
        html.dark-mode .notification-title {
            color: #e2e8f0;
        }

        html.dark-mode .notification-message {
            color: #b5c9c1;
        }

        html.dark-mode .notification-time {
            color: #91a69d;
        }

        html.dark-mode .notification-item {
            border-bottom-color: #294139;
        }

        html.dark-mode .notification-item:hover {
            background: #1b352d;
        }

        html.dark-mode .notification-item.unread {
            background: #203d32;
        }

        html.dark-mode .notification-empty {
            color: #a3b8b1;
        }
    </style>
</head>

<body>

    @include('layouts.sidebar-petugas')

    <div class="main">

        <!-- ==============================
             HEADER
        ============================== -->

        <div class="topbar">

            <div class="page-title">
                <h2>Dashboard Petugas</h2>
                <p>Ringkasan aktivitas operasional Bank Sampah Griya Ayu</p>
            </div>

            <div class="notification-wrapper">

                <button
                    type="button"
                    class="notification-button"
                    onclick="toggleNotifications()"
                >
                    <i class="fa-solid fa-bell"></i>

                    @if($jumlahNotifikasiBelumDibaca > 0)
                        <span class="notification-badge" id="notificationBadge">
                            {{ $jumlahNotifikasiBelumDibaca }}
                        </span>
                    @endif
                </button>

                <div class="notification-dropdown" id="notificationDropdown">

                    <div class="notification-header" style="display:flex; justify-content:space-between; align-items:center;">
                        <span>
                            <i class="fa-regular fa-bell"></i>
                            Notifikasi
                        </span>

                        @if($jumlahNotifikasiBelumDibaca > 0)
                            <button
                                type="button"
                                onclick="markAllNotificationsAsRead()"
                                style="border:none; background:none; color:#16715e; font-size:11px; font-weight:600; cursor:pointer;"
                            >
                                Baca Semua
                            </button>
                        @endif
                    </div>

                    <div class="notification-list">

                        @forelse($notifikasi as $item)

                            <div
                                class="notification-item {{ !$item->dibaca ? 'unread' : '' }}"
                                data-id="{{ $item->id }}"
                                onclick="markNotificationAsRead(this)"
                            >

                                <div class="notification-title">
                                    {{ $item->judul }}
                                </div>

                                <div class="notification-message">
                                    {{ $item->pesan }}
                                </div>

                                <div class="notification-time">
                                    {{ $item->created_at->format('d M Y, H:i') }}
                                </div>

                            </div>

                        @empty

                            <div class="notification-empty">
                                Belum ada notifikasi.
                            </div>

                        @endforelse

                    </div>
                </div>
            </div>
        </div>

        <!-- ==============================
             ALERT
        ============================== -->

        @if(session('success'))
            <div class="alert-success">
                <i class="fa-solid fa-circle-check"></i>
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="alert-error">
                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <!-- ==============================
             RINGKASAN OPERASIONAL
        ============================== -->

        <div class="section-heading">
            <h3>Ringkasan Operasional</h3>
            <p>Informasi aktivitas pelayanan petugas hari ini</p>
        </div>

        <div class="summary-grid">

            <!-- SETORAN HARI INI -->
            <div class="summary-card">

                <div class="summary-card-top">
                    <span class="summary-label">Setoran Hari Ini</span>

                    <div class="summary-icon icon-green">
                        <i class="fa-solid fa-receipt"></i>
                    </div>
                </div>

                <div class="summary-value count-up"
                    data-value="{{ $setoranHariIni }}">0</div>

                <div class="summary-description">
                    Jumlah transaksi setoran tercatat
                </div>

            </div>

            <!-- BERAT SAMPAH -->
            <div class="summary-card">

                <div class="summary-card-top">
                    <span class="summary-label">Sampah Terkumpul Hari Ini</span>

                    <div class="summary-icon icon-orange">
                        <i class="fa-solid fa-recycle"></i>
                    </div>
                </div>

                <div class="summary-value count-up"
                    data-value="{{ $beratSampahHariIni }}"
                    data-suffix=" gram">0 gram</div>

                <div class="summary-description">
                    Total berat sampah yang diterima hari ini
                </div>

            </div>

            <!-- NASABAH DILAYANI -->
            <div class="summary-card">

                <div class="summary-card-top">
                    <span class="summary-label">Nasabah Dilayani</span>

                    <div class="summary-icon icon-blue">
                        <i class="fa-solid fa-users"></i>
                    </div>
                </div>

                <div class="summary-value count-up"
                    data-value="{{ $nasabahDilayaniHariIni }}">0</div>

                <div class="summary-description">
                    Nasabah berbeda yang menyetor hari ini
                </div>

            </div>

            <!-- NILAI SETORAN -->
            <div class="summary-card">

                <div class="summary-card-top">
                    <span class="summary-label">Total Nilai Setoran</span>

                    <div class="summary-icon icon-teal">
                        <i class="fa-solid fa-money-bill-wave"></i>
                    </div>
                </div>

                <div class="summary-value count-up"
                    data-value="{{ $nilaiSetoranHariIni }}"
                    data-prefix="Rp ">Rp 0</div>

                <div class="summary-description">
                    Total nilai transaksi setoran hari ini
                </div>

            </div>

            <!-- PENARIKAN PENDING -->
            <div class="summary-card">

                <div class="summary-card-top">
                    <span class="summary-label">Penarikan Pending</span>

                    <div class="summary-icon icon-red">
                        <i class="fa-solid fa-clock"></i>
                    </div>
                </div>

                <div class="summary-value count-up"
                    data-value="{{ $pendingPenarikan }}">0</div>

                <div class="summary-description">
                    Pengajuan penarikan menunggu proses
                </div>

            </div>

            <!-- JENIS SAMPAH -->
            <div class="summary-card">

                <div class="summary-card-top">
                    <span class="summary-label">Jenis Sampah Disetor</span>

                    <div class="summary-icon icon-purple">
                        <i class="fa-solid fa-layer-group"></i>
                    </div>
                </div>

                <div class="summary-value count-up"
                    data-value="{{ $jenisSampahHariIni }}">0</div>

                <div class="summary-description">
                    Jumlah jenis sampah berbeda hari ini
                </div>

            </div>

        </div>

        <!-- ==============================
             STATISTIK BANK SAMPAH
        ============================== -->

        <div class="section-heading">
            <h3>Statistik Bank Sampah</h3>
            <p>Perkembangan berat setoran dan komposisi jenis sampah</p>
        </div>

        <div class="dashboard-grid">

            <!-- GRAFIK SETORAN 7 HARI -->
            <div class="panel">

                <div class="panel-header">
                    <div>
                        <h3>Berat Sampah Terkumpul</h3>
                        <span class="panel-subtitle">
                            Perkembangan setoran selama 7 hari terakhir
                        </span>
                    </div>

                    <div class="summary-icon icon-green">
                        <i class="fa-solid fa-chart-line"></i>
                    </div>
                </div>

                <div class="chart-container">
                    <canvas id="setoran7HariChart"></canvas>
                </div>

            </div>

            <!-- GRAFIK KOMPOSISI -->
            <div class="panel">

                <div class="panel-header">

                    <div>
                        <h3>Komposisi Jenis Sampah</h3>
                        <span class="panel-subtitle">
                            Total berat berdasarkan jenis sampah
                        </span>
                    </div>

                    <form
                        method="GET"
                        action="{{ route('petugas.dashboard') }}"
                    >
                        <input
                            type="month"
                            name="bulan"
                            value="{{ request('bulan', now()->format('Y-m')) }}"
                            onchange="this.form.submit()"
                            class="month-filter"
                        >
                    </form>

                </div>

                <div class="bar-chart-container">

                    @if($komposisiSampah->isEmpty())

                        <div class="empty-state">
                            <i class="fa-solid fa-chart-column"></i>
                            Belum ada data setoran pada bulan ini.
                        </div>

                    @else

                        <div class="bar-chart-inner">
                            <canvas id="komposisiSampahChart"></canvas>
                        </div>

                    @endif

                </div>

            </div>

        </div>

        <!-- ==============================
             TRANSAKSI TERBARU
        ============================== -->

        <div class="panel recent-transactions">

            <div class="panel-header">

                <div>
                    <h3>Transaksi Setoran Terbaru</h3>
                    <span class="panel-subtitle">
                        Menampilkan 5 transaksi setoran terakhir
                    </span>
                </div>

                <div class="summary-icon icon-blue">
                    <i class="fa-solid fa-clock-rotate-left"></i>
                </div>

            </div>

            @if($transaksiTerbaru->count() > 0)

                <div class="table-container">

                    <table class="dashboard-table">

                        <thead>
                            <tr>
                                <th>Tanggal</th>
                                <th>Nasabah</th>
                                <th>Jenis Sampah</th>
                                <th>Berat</th>
                                <th>Nominal</th>
                                <th>Status</th>
                            </tr>
                        </thead>

                        <tbody>

                            @foreach($transaksiTerbaru as $setoran)

                                @php
                                    $totalBerat = $setoran->detailSetoran
                                        ->sum('total_berat') * 1000;

                                    $totalNominal = $setoran->detailSetoran
                                        ->sum(function ($detail) {
                                            return (float) $detail->total_berat
                                                * 1000
                                                * (float) $detail->harga_per_gram;
                                        });

                                    $status = strtolower($setoran->status ?? '');
                                @endphp

                                <tr>

                                    <td>
                                        {{ \Carbon\Carbon::parse($setoran->tgl_setoran)->format('d M Y') }}
                                    </td>

                                    <td>
                                        {{ $setoran->nasabah->nama_lengkap ?? '-' }}
                                    </td>

                                    <td>
                                        @forelse($setoran->detailSetoran as $detail)

                                            {{ $detail->jenisSampah->nama_sampah ?? '-' }}@if(!$loop->last), @endif

                                        @empty
                                            -
                                        @endforelse
                                    </td>

                                    <td>
                                        {{ number_format($totalBerat, 0, ',', '.') }} gram
                                    </td>

                                    <td class="nominal">
                                        Rp {{ number_format($totalNominal, 0, ',', '.') }}
                                    </td>

                                    <td>

                                        <span class="status-badge
                                            @if($status === 'approved')
                                                status-approved
                                            @elseif($status === 'pending')
                                                status-pending
                                            @elseif($status === 'rejected')
                                                status-rejected
                                            @else
                                                status-default
                                            @endif
                                        ">
                                            {{ ucfirst($setoran->status ?? '-') }}
                                        </span>

                                    </td>

                                </tr>

                            @endforeach

                        </tbody>

                    </table>

                </div>

            @else

                <div class="empty-state">
                    <i class="fa-solid fa-inbox"></i>
                    Belum ada transaksi setoran.
                </div>

            @endif

        </div>

    </div>

    <!-- ==============================
         JAVASCRIPT
    ============================== -->

    
    <script>
        // ==========================================
        // ANIMASI ANGKA DASHBOARD
        // ==========================================

        function animasiAngka() {
            const elemenAngka = document.querySelectorAll('.count-up');
            const durasi = 1500;

            elemenAngka.forEach((elemen) => {
                const nilaiAkhir = Number(elemen.dataset.value) || 0;
                const prefix = elemen.dataset.prefix || '';
                const suffix = elemen.dataset.suffix || '';
                const mulai = performance.now();

                function updateAngka(waktuSekarang) {
                    const progres = Math.min(
                        (waktuSekarang - mulai) / durasi,
                        1
                    );

                    const easing = 1 - Math.pow(1 - progres, 3);
                    const nilaiSekarang = Math.floor(nilaiAkhir * easing);

                    elemen.textContent =
                        prefix + nilaiSekarang.toLocaleString('id-ID') + suffix;

                    if (progres < 1) {
                        requestAnimationFrame(updateAngka);
                    } else {
                        elemen.textContent =
                            prefix + nilaiAkhir.toLocaleString('id-ID') + suffix;
                    }
                }

                requestAnimationFrame(updateAngka);
            });
        }

        animasiAngka();

        // ==========================================
        // NOTIFIKASI
        // ==========================================

        function toggleNotifications() {
            const dropdown = document.getElementById('notificationDropdown');

            if (!dropdown) return;

            dropdown.classList.toggle('show');
        }

        // Membaca satu notifikasi
        function markNotificationAsRead(element) {
            if (!element || !element.classList.contains('unread')) return;

            const id = element.dataset.id;

            fetch(`/petugas/notifikasi/${id}/baca-satu`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                }
            })
            .then(response => {
                if (!response.ok) throw new Error('Gagal membaca notifikasi');
                return response.json();
            })
            .then(data => {
                if (data.success) {
                    element.classList.remove('unread');
                    updateNotificationBadge();
                }
            })
            .catch(error => {
                console.error('Gagal menandai notifikasi:', error);
            });
        }

        // Membaca semua notifikasi
        function markAllNotificationsAsRead() {
            fetch("{{ route('petugas.notifikasi.baca') }}", {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                }
            })
            .then(response => {
                if (!response.ok) throw new Error('Gagal membaca semua notifikasi');
                return response.json();
            })
            .then(data => {
                if (data.success) {
                    document.querySelectorAll('.notification-item.unread')
                        .forEach(item => item.classList.remove('unread'));

                    updateNotificationBadge();

                    const tombol = document.querySelector('.notification-header button');
                    if (tombol) tombol.remove();
                }
            })
            .catch(error => {
                console.error('Gagal menandai semua notifikasi:', error);
            });
        }

        // Memperbarui jumlah badge berdasarkan notifikasi yang belum dibaca
        function updateNotificationBadge() {
            const jumlahBelumDibaca = document.querySelectorAll(
                '.notification-item.unread'
            ).length;

            let badge = document.getElementById('notificationBadge');

            if (jumlahBelumDibaca > 0) {
                if (!badge) {
                    badge = document.createElement('span');
                    badge.id = 'notificationBadge';
                    badge.className = 'notification-badge';
                    document.querySelector('.notification-button').appendChild(badge);
                }

                badge.textContent = jumlahBelumDibaca;
            } else if (badge) {
                badge.remove();
            }

            if (jumlahBelumDibaca === 0) {
                const tombol = document.querySelector('.notification-header button');
                if (tombol) tombol.remove();
            }
        }

        // Menutup dropdown jika mengeklik area luar
        document.addEventListener('click', function(event) {
            const wrapper = document.querySelector('.notification-wrapper');
            const dropdown = document.getElementById('notificationDropdown');

            if (
                wrapper &&
                dropdown &&
                !wrapper.contains(event.target)
            ) {
                dropdown.classList.remove('show');
            }
        });


        // ==========================================
        // GRAFIK SETORAN 7 HARI TERAKHIR
        // GRAFIK GARIS (LINE CHART)
        // ==========================================

        const setoran7HariData = @json($setoran7Hari);

        const labels = setoran7HariData.map(item => {
            const tanggal = new Date(item.tanggal);

            return tanggal.toLocaleDateString('id-ID', {
                day: 'numeric',
                month: 'short'
            });
        });

        const dataBerat = setoran7HariData.map(item => {
            return Number(item.total_berat);
        });

        const ctx = document.getElementById('setoran7HariChart');

        if (ctx) {
            new Chart(ctx, {
                type: 'line',

                data: {
                    labels: labels,

                    datasets: [{
                        label: 'Berat Sampah (kg)',
                        data: dataBerat,

                        borderColor: '#2c8069',
                        backgroundColor: 'rgba(44, 128, 105, 0.13)',

                        borderWidth: 3,
                        fill: true,
                        tension: 0.4,

                        pointRadius: 4,
                        pointHoverRadius: 6,
                        pointBackgroundColor: '#2c8069',
                        pointBorderColor: '#ffffff',
                        pointBorderWidth: 2,

                        pointHoverBackgroundColor: '#17634f',
                        pointHoverBorderColor: '#ffffff'
                    }]
                },

                options: {
                    responsive: true,
                    maintainAspectRatio: false,

                    interaction: {
                        intersect: false,
                        mode: 'index'
                    },

                    plugins: {
                        legend: {
                            display: false
                        },

                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    return Number(context.raw).toLocaleString('id-ID', {
                                        maximumFractionDigits: 3
                                    }) + ' kg';
                                }
                            }
                        }
                    },

                    scales: {
                        y: {
                            beginAtZero: true,

                            grid: {
                                color: '#edf1ef'
                            },

                            ticks: {
                                callback: function(value) {
                                    return Number(value).toLocaleString('id-ID', {
                                        maximumFractionDigits: 3
                                    });
                                }
                            },

                            title: {
                                display: true,
                                text: 'Berat (kg)',
                                color: '#879691',
                                font: {
                                    size: 11
                                }
                            }
                        },

                        x: {
                            grid: {
                                display: false
                            }
                        }
                    }
                }
            });
        }


        // ==========================================
        // GRAFIK KOMPOSISI JENIS SAMPAH
        // GRAFIK BATANG HORIZONTAL
        // ==========================================

        const komposisiSampahData = @json($komposisiSampah);

        const labelsKomposisi = komposisiSampahData.map(
            item => item.nama_sampah
        );

        const dataKomposisi = komposisiSampahData.map(
            item => Number(item.total_berat)
        );

        const komposisiCtx = document.getElementById(
            'komposisiSampahChart'
        );

        if (komposisiCtx) {
            const chartHeight = Math.max(
                280,
                labelsKomposisi.length * 42
            );

            komposisiCtx.parentElement.style.height =
                chartHeight + 'px';

            new Chart(komposisiCtx, {
                type: 'bar',

                data: {
                    labels: labelsKomposisi,

                    datasets: [{
                        label: 'Berat Sampah (kg)',
                        data: dataKomposisi,

                        backgroundColor: '#2c8069',
                        hoverBackgroundColor: '#17634f',

                        borderRadius: 6,
                        borderSkipped: false,

                        barPercentage: 0.55,
                        categoryPercentage: 0.7
                    }]
                },

                options: {
                    indexAxis: 'y',

                    responsive: true,
                    maintainAspectRatio: false,

                    plugins: {
                        legend: {
                            display: false
                        },

                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    return Number(context.raw).toLocaleString('id-ID', {
                                        maximumFractionDigits: 3
                                    }) + ' kg';
                                }
                            }
                        }
                    },

                    scales: {
                        x: {
                            beginAtZero: true,

                            grid: {
                                color: '#edf1ef'
                            },

                            ticks: {
                                callback: function(value) {
                                    return Number(value).toLocaleString('id-ID', {
                                        maximumFractionDigits: 3
                                    });
                                }
                            },

                            title: {
                                display: true,
                                text: 'Berat (kg)',
                                color: '#879691',
                                font: {
                                    size: 11
                                }
                            }
                        },

                        y: {
                            grid: {
                                display: false
                            }
                        }
                    }
                }
            });
        }
    </script>

</body>
</html>
