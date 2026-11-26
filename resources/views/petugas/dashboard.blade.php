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
    <title>Dashboard Petugas</title>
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



        /* ===== MAIN CONTENT ===== */
        .main {
            margin-left: 230px;
            padding: 32px 36px;
            min-height: 100vh;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 28px;
            flex-wrap: wrap;
            gap: 16px;
        }

        .topbar h2 {
            margin: 0;
            font-size: 24px;
            color: #16715e;
        }

        .btn {
            display: inline-block;
            background: #0f766e;
            color: white;
            text-decoration: none;
            padding: 10px 18px;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 500;
            border: none;
            cursor: pointer;
            transition: background 0.2s ease, transform 0.1s ease;
        }

        .btn:hover {
            background: #0b5e58;
        }

        .btn:active {
            transform: scale(0.98);
        }

        .btn-secondary {
            background: #2563eb;
        }

        .btn-secondary:hover {
            background: #1d4ed8;
        }

        /* ===== ALERTS ===== */
        .alert-success {
            background: #dcfce7;
            color: #166534;
            padding: 12px 16px;
            border-radius: 8px;
            margin-bottom: 16px;
            border-left: 4px solid #22c55e;
        }

        .alert-error {
            background: #fee2e2;
            color: #991b1b;
            padding: 12px 16px;
            border-radius: 8px;
            margin-bottom: 16px;
            border-left: 4px solid #ef4444;
        }

        /* ===== CARDS ===== */
        .cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 18px;
            margin-bottom: 28px;
        }

        .card {
            background: white;
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.06);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
            border-left: 4px solid #2c8069;
        }

        .card:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 18px rgba(0,0,0,0.1);
        }

        .card .label {
            color: #6b7280;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            font-weight: 600;
        }

        .card .value {
            font-size: 26px;
            font-weight: bold;
            margin-top: 8px;
            color: #16715e;
        }

        /* ===== BOX ===== */
        .box {
            background: white;
            border-radius: 12px;
            padding: 24px;
            margin-bottom: 24px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.06);
        }

        .box h3 {
            margin: 0 0 16px 0;
            font-size: 17px;
            color: #16715e;
        }

        /* ===== FORM ===== */
        .search-form {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
            align-items: flex-end;
        }

        .form-group {
            flex: 1;
            min-width: 220px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            font-size: 13px;
            color: #374151;
        }

        .form-group input {
            width: 100%;
            padding: 10px 14px;
            border: 1px solid #d1d5db;
            border-radius: 8px;
            font-size: 14px;
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
            outline: none;
        }

        .form-group input:focus {
            border-color: #2c8069;
            box-shadow: 0 0 0 3px rgba(44, 128, 105, 0.15);
        }

        /* ===== TABLE ===== */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 12px;
        }

        th {
            padding: 12px 14px;
            border-bottom: 2px solid #e5e7eb;
            text-align: left;
            font-size: 12px;
            text-transform: uppercase;
            color: #6b7280;
            letter-spacing: 0.5px;
            background: #f9fafb;
        }

        td {
            padding: 12px 14px;
            border-bottom: 1px solid #f3f4f6;
            font-size: 14px;
        }

        tr:hover td {
            background: #f9fafb;
        }

        .empty-state {
            color: #9ca3af;
            font-style: italic;
            padding: 16px 0;
            text-align: center;
        }

        /* ==================================================
            NOTIFIKASI
            ================================================== */

            .notification-wrapper {
                position: relative;
            }

            .notification-button {
                position: relative;
                width: 42px;
                height: 42px;
                border: none;
                border-radius: 10px;
                background: white;
                color: #2d765d;
                display: flex;
                align-items: center;
                justify-content: center;
                font-size: 18px;
                cursor: pointer;
                box-shadow: 0 3px 12px rgba(0, 0, 0, 0.05);
                transition: 0.2s;
            }

            .notification-button:hover {
                background: #eaf5f1;
            }

            .notification-badge {
                position: absolute;
                top: -4px;
                right: -4px;
                min-width: 17px;
                height: 17px;
                padding: 0 4px;
                border-radius: 50%;
                background: #e53935;
                color: white;
                font-size: 9px;
                font-weight: bold;
                display: flex;
                align-items: center;
                justify-content: center;
                border: 2px solid #f4f8f7;
            }

            .notification-dropdown {
                position: absolute;
                top: 50px;
                right: 0;
                width: 350px;
                background: white;
                border-radius: 12px;
                box-shadow: 0 8px 25px rgba(0, 0, 0, 0.12);
                padding: 0;
                display: none;
                z-index: 1000;
                overflow: hidden;
            }

            .notification-dropdown.show {
                display: block;
            }

            .notification-header {
                padding: 15px 17px;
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
                padding: 14px 17px;
                border-bottom: 1px solid #edf1ef;
                cursor: pointer;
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
            .card-info {
                margin-top: 8px;
                font-size: 12px;
                color: #0f766e;
            }

            .dashboard-grid {
                display: grid;
                grid-template-columns: 1fr 1fr;
                gap: 20px;
                margin-bottom: 24px;
            }

            .recent-transactions {
                margin-top: 0px;
                width: 100%;
                grid-column: 1 / -1;
            }

            .chart-box {
                min-height: 360px;
            }

            .box-header {
                display: flex;
                justify-content: space-between;
                align-items: flex-start;
                margin-bottom: 10px;
            }

            .box-header h3 {
                margin: 0;
            }

            .box-subtitle {
                font-size: 12px;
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
            }
            .bar-chart-container {
                position: relative;
                height: 280px;
                overflow-y: auto;
                padding-right: 6px;
            }

            .bar-chart-inner {
                position: relative;
                min-height: 280px;
            }

            .month-filter {
                border: 1px solid #dce8e3;
                border-radius: 8px;
                padding: 7px 10px;
                font-size: 12px;
                color: #315c50;
                background: #ffffff;
                cursor: pointer;
                outline: none;
            }

            .month-filter:focus {
                border-color: #2c8069;
            }
            

        /* ===== RESPONSIVE ===== */
        @media (max-width: 768px) {
            .sidebar {
                width: 200px;
                padding: 16px 14px;
            }

            .main {
                margin-left: 200px;
                padding: 24px 20px;
            }

            .cards {
                grid-template-columns: 1fr 1fr;
            }

            .table-container {
                width: 100%;
                overflow-x: auto;
            }

            .dashboard-table {
                width: 100%;
                border-collapse: collapse;
                font-size: 12px;
            }

            .dashboard-table th {
                padding: 12px 10px;
                text-align: left;
                color: #71847f;
                font-weight: 600;
                border-bottom: 1px solid #edf1ef;
                white-space: nowrap;
            }

            .dashboard-table td {
                padding: 13px 10px;
                color: #315c50;
                border-bottom: 1px solid #f0f3f2;
            }

            .dashboard-table tbody tr:hover {
                background: #f8fbfa;
            }

            .nominal {
                font-weight: 600;
                color: #2c8069 !important;
            }

            .status-badge {
                display: inline-block;
                padding: 5px 9px;
                border-radius: 20px;
                font-size: 10px;
                font-weight: 600;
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
        }

        @media (max-width: 600px) {
            .sidebar {
                width: 64px;
                padding: 16px 10px;
                align-items: center;
            }

            .dashboard-grid {
                grid-template-columns: 1fr;
            }

            .brand-text,
            .menu-title,
            .menu a span:not(.menu-icon),
            .petugas-info > div,
            .sidebar-bottom .logout {
                display: none;
            }

            .brand {
                justify-content: center;
                margin-bottom: 24px;
            }

            .menu a {
                justify-content: center;
                padding: 12px;
            }

            .main {
                margin-left: 64px;
                padding: 20px 16px;
            }

            .cards {
                grid-template-columns: 1fr;
            }

            .topbar {
                flex-direction: column;
                align-items: flex-start;
            }
        }
    </style>
</head>
<body>

    @include('layouts.sidebar-petugas')

    <div class="main">
        <div class="topbar">
            <h2>Dashboard Petugas</h2>

            <div class="notification-wrapper">
                <button
                    type="button"
                    class="notification-button"
                    onclick="toggleNotifications()"
                >
                    <i class="fa-solid fa-bell"></i>

                    @if($jumlahNotifikasiBelumDibaca > 0)
                        <span class="notification-badge">
                            {{ $jumlahNotifikasiBelumDibaca }}
                        </span>
                    @endif
                </button>

                <div class="notification-dropdown" id="notificationDropdown">
                    <div class="notification-header">
                        Notifikasi
                    </div>

                    <div class="notification-list">
                        @forelse($notifikasi as $item)
                            <div class="notification-item {{ !$item->dibaca ? 'unread' : '' }}">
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

        @if(session('success'))
            <div class="alert-success">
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

        <div class="cards">

            {{-- KAS BANK SAMPAH --}}
            <div class="card">
                <div class="label">KAS BANK SAMPAH</div>
                <div class="value">Rp {{ number_format($saldoKas, 0, ',', '.') }}</div>
                <div class="card-info">Kas tunai tersedia</div>
            </div>

            {{-- TOTAL SALDO NASABAH --}}
            <div class="card">
                <div class="label">TOTAL SALDO NASABAH</div>
                <div class="value">Rp {{ number_format($totalSaldo, 0, ',', '.') }}</div>
                <div class="card-info">Hak saldo seluruh nasabah</div>
            </div>

            {{-- NASABAH --}}
            <div class="card">
                <div class="label">NASABAH AKTIF</div>
                <div class="value">{{ $totalNasabah }}</div>
                <div class="card-info">
                    Nasabah terdaftar
                </div>
            </div>

            {{-- SETORAN HARI INI --}}
            <div class="card">
                <div class="label">SETORAN HARI INI</div>
                <div class="value">
                    Rp {{ number_format($nilaiSetoranHariIni, 0, ',', '.') }}
                </div>
                <div class="card-info">
                    {{ $setoranHariIni }} transaksi setoran
                </div>
            </div>

            {{-- SAMPAH HARI INI --}}
            <div class="card">
                <div class="label">SAMPAH TERKUMPUL HARI INI</div>
                <div class="value">
                    {{ number_format($beratSampahHariIni, 0, ',', '.') }} gram
                </div>
                <div class="card-info">
                    Total berat sampah
                </div>
            </div>

            {{-- PENARIKAN PENDING --}}
            <div class="card">
                <div class="label">PENARIKAN PENDING</div>
                <div class="value">{{ $pendingPenarikan }}</div>
                <div class="card-info">
                    Perlu diproses
                </div>
            </div>

        </div>

        <div class="dashboard-grid">

            {{-- CHART SETORAN 7 HARI --}}
            <div class="box chart-box">
                <div class="box-header">
                    <h3>Setoran Sampah 7 Hari Terakhir</h3>
                    <span class="box-subtitle">Total berat sampah</span>
                </div>

                <div class="chart-container">
                    <canvas id="setoran7HariChart"></canvas>
                </div>
            </div>

            {{-- CHART KOMPOSISI SAMPAH --}}
            <div class="box chart-box">
                <div class="box-header">
                    <div>
                        <h3>Komposisi Jenis Sampah</h3>
                        <span class="box-subtitle">Total berat berdasarkan jenis</span>
                    </div>

                    <form method="GET" action="{{ route('petugas.dashboard') }}">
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
                        <div class="notification-empty">
                            Belum ada data setoran pada bulan ini.
                        </div>
                    @else
                        <div class="bar-chart-inner">
                            <canvas id="komposisiSampahChart"></canvas>
                        </div>
                    @endif

                </div>
            </div>
            <div class="box recent-transactions">

                <div class="box-header">
                    <div>
                        <h3>Transaksi Setoran Terbaru</h3>
                        <span class="box-subtitle">
                            5 transaksi terakhir
                        </span>
                    </div>

                    <span class="panel-link">
                        Terbaru
                    </span>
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
                                    @endphp

                                    <tr>

                                        <td>
                                            {{ \Carbon\Carbon::parse($setoran->tgl_setoran)->format('d M Y') }}
                                        </td>

                                        <td>
                                            {{ $setoran->nasabah->nama_lengkap ?? '-' }}
                                        </td>

                                        <td>
                                            @foreach($setoran->detailSetoran as $detail)

                                                {{ $detail->jenisSampah->nama_sampah ?? '-' }}

                                                @if(!$loop->last)
                                                    ,
                                                @endif

                                            @endforeach
                                        </td>

                                        <td>
                                            {{ number_format($totalBerat, 0, ',', '.') }} gram
                                        </td>

                                        <td class="nominal">
                                            Rp {{ number_format($totalNominal, 0, ',', '.') }}
                                        </td>

                                        <td>
                                            <span class="status-badge status-{{ $setoran->status }}">
                                                {{ ucfirst($setoran->status ?? '-') }}
                                            </span>
                                        </td>

                                    </tr>

                                @endforeach

                            </tbody>

                        </table>

                    </div>

                @else

                    <div class="empty">
                        Belum ada transaksi setoran.
                    </div>

                @endif

            </div>

        </div>
    </div>
    
    <script>
        function toggleNotifications() {
            const dropdown = document.getElementById('notificationDropdown');

            if (!dropdown) {
                return;
            }

            if (dropdown.classList.contains('show')) {
                dropdown.classList.remove('show');

                fetch("{{ route('petugas.notifikasi.baca') }}", {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        const badge = document.querySelector('.notification-badge');

                        if (badge) {
                            badge.remove();
                        }

                        const unreadItems =
                            document.querySelectorAll('.notification-item.unread');

                        unreadItems.forEach(item => {
                            item.classList.remove('unread');
                        });
                    }
                })
                .catch(error => {
                    console.error('Gagal menandai notifikasi:', error);
                });

            } else {
                dropdown.classList.add('show');
            }
        }

        // ==========================================
        // GRAFIK SETORAN 7 HARI TERAKHIR
        // Satuan: KG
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
                        backgroundColor: 'rgba(44, 128, 105, 0.12)',

                        borderWidth: 3,
                        tension: 0.35,
                        fill: true,

                        pointRadius: 4,
                        pointHoverRadius: 6,

                        pointBackgroundColor: '#2c8069',
                        pointBorderColor: '#ffffff',
                        pointBorderWidth: 2
                    }]
                },

                options: {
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
                        y: {
                            beginAtZero: true,

                            ticks: {
                                callback: function(value) {
                                    return Number(value).toLocaleString('id-ID', {
                                        maximumFractionDigits: 3
                                    });
                                }
                            },

                            title: {
                                display: true,
                                text: 'Berat (kg)'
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
        // Satuan: KG
        // ==========================================

        const komposisiSampahData = @json($komposisiSampah);

        const labelsKomposisi = komposisiSampahData.map(
            item => item.nama_sampah
        );

        const dataKomposisi = komposisiSampahData.map(
            item => Number(item.total_berat)
        );

        const komposisiCtx = document.getElementById('komposisiSampahChart');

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
                        borderRadius: 6,
                        borderSkipped: false,
                        barPercentage: 0.55,
                        categoryPercentage: 0.7,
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

                            ticks: {
                                callback: function(value) {
                                    return Number(value).toLocaleString('id-ID', {
                                        maximumFractionDigits: 3
                                    });
                                }
                            },

                            title: {
                                display: true,
                                text: 'Berat (kg)'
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
