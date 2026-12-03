
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"
    >

    <title>Dashboard Admin - Bank Sampah Griya Ayu</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            background: #f4f8f7;
            color: #172b27;
        }

        /* MAIN CONTENT */

        .main {
            margin-left: 230px;
            padding: 30px 32px;
            min-height: 100vh;
        }

        .page-header {
            margin-bottom: 24px;
        }

        .page-header h1 {
            font-size: 27px;
            margin-bottom: 6px;
        }

        .page-header p {
            color: #7a8784;
            font-size: 14px;
        }

        /* PERLU PERHATIAN */

        .attention {
            border: 1px solid #1af2ae;
            background: #473615;
            border-radius: 10px;
            padding: 14px 17px;
            margin-bottom: 22px;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .attention-icon {
            font-size: 20px;
            color: #e58a00;
        }

        .attention-title {
            color: #a65300;
            font-size: 13px;
            font-weight: bold;
            margin-bottom: 5px;
        }

        .attention-item {
            color: #3d6d5c;
            font-size: 12px;
        }

        .attention.safe {
            border-color: #8bd5b3;
            background: #effaf4;
        }

        .attention.safe .attention-icon,
        .attention.safe .attention-title {
            color: #16784f;
        }

        /* SECTION HEADER */

        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 13px;
        }

        .section-title {
            font-size: 15px;
            font-weight: bold;
            color: #68736f;
        }

        .section-subtitle {
            font-size: 11px;
            color: #87918e;
            margin-top: 4px;
        }

        /* MAIN STATISTICS */

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 15px;
            margin-bottom: 25px;
        }

        .stat-card {
            background: white;
            border-radius: 12px;
            padding: 18px;
            min-height: 122px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.045);
            position: relative;
        }

        .stat-title {
            color: #68736f;
            font-size: 12px;
            margin-bottom: 17px;
            padding-right: 35px;
        }

        .stat-value {
            font-size: 24px;
            font-weight: bold;
            color: #17212e;
            margin-bottom: 8px;
            overflow-wrap: anywhere;
        }

        .stat-description {
            font-size: 11px;
            color: #12a36a;
        }

        .stat-icon {
            position: absolute;
            top: 16px;
            right: 16px;
            width: 32px;
            height: 32px;
            border-radius: 9px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 15px;
        }

        .icon-blue {
            background: #eef5ff;
            color: #357cf0;
        }

        .icon-green {
            background: #edf9f2;
            color: #16aa68;
        }

        .icon-orange {
            background: #fff4e8;
            color: #f18b20;
        }

        /* SECONDARY STATISTICS */

        .secondary-stats {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 14px;
            margin-bottom: 26px;
        }

        .secondary-stat {
            background: white;
            border-radius: 11px;
            padding: 15px 18px;
            display: flex;
            align-items: center;
            gap: 13px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.04);
        }

        .secondary-icon {
            width: 38px;
            height: 38px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            font-size: 15px;
        }

        .secondary-label {
            color: #7a8783;
            font-size: 11px;
            margin-bottom: 5px;
        }

        .secondary-value {
            font-size: 19px;
            font-weight: bold;
            color: #68736f;
        }

        /* CHARTS */

        .charts-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
            margin-bottom: 23px;
        }

        .chart-card {
            background: white;
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.045);
            min-width: 0;
        }

        .chart-title {
            font-size: 14px;
            font-weight: bold;
            margin-bottom: 24px;
        }

        /* BAR CHART */

        .bar-value {
            font-size: 9px;
            color: #52635c;
            font-weight: bold;
            white-space: nowrap;
            margin-bottom: 0;
        }

        .bar-chart {
            height: 145px;
            display: flex;
            align-items: flex-end;
            justify-content: space-around;
            border-bottom: 1px solid #e9eeec;
        }

        .bar-container {
            height: 100%;
            display: flex;
            flex-direction: column;
            justify-content: flex-end;
            align-items: center;
            gap: 7px;
            flex: 1;
        }

        .bar {
            width: 22px;
            max-width: 65%;
            background: #4eb17f;
            border-radius: 4px 4px 0 0;
        }

        .bar.dark {
            background: #276f58;
        }

        .month {
            font-size: 10px;
            color: #7e8986;
            margin-bottom: -19px;
        }

        /* WASTE TYPE CHART */

        .waste-chart {
            display: flex;
            flex-direction: column;
            gap: 18px;
        }

        .waste-item {
            width: 100%;
        }

        .waste-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
            margin-bottom: 7px;
        }

        .waste-name {
            font-size: 12px;
            font-weight: bold;
            color: #68736f;
        }

        .waste-value {
            font-size: 10px;
            color: #7a8783;
            text-align: right;
        }

        .waste-progress {
            width: 100%;
            height: 9px;
            background: #edf2ef;
            border-radius: 10px;
            overflow: hidden;
        }

        .waste-progress-bar {
            height: 100%;
            background: #4eb17f;
            border-radius: 10px;
            min-width: 2px;
        }

        /* TRANSACTIONS */

        .transaction-card {
            background: white;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.045);
            overflow: hidden;
        }

        .transaction-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 19px;
            border-bottom: 1px solid #edf1ef;
        }

        .transaction-title {
            font-size: 14px;
            font-weight: bold;
        }

        .see-all {
            color: #0eaa69;
            text-decoration: none;
            font-size: 11px;
            font-weight: bold;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        thead {
            background: #f8faf9;
        }

        th {
            text-align: left;
            padding: 12px 19px;
            font-size: 10px;
            font-weight: normal;
            color: #697671;
            white-space: nowrap;
        }

        td {
            padding: 14px 19px;
            font-size: 11px;
            border-top: 1px solid #edf1ef;
            white-space: nowrap;
        }

        .customer {
            font-weight: bold;
            color: #202a36;
        }

        .date {
            color: #7b8783;
        }

        .transaction-value {
            color: #0ba968;
            font-weight: bold;
        }

        .badge {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 9px;
        }

        .badge-approved {
            background: #e7f8ef;
            color: #20a269;
        }

        /* ANIMASI DASHBOARD */

        /* Kartu statistik muncul bertahap */
        .stat-card,
        .secondary-stat {
            opacity: 0;
            animation: cardEntrance 0.6s ease forwards;
        }

        .stat-card:nth-child(1) { animation-delay: 0.1s; }
        .stat-card:nth-child(2) { animation-delay: 0.2s; }
        .stat-card:nth-child(3) { animation-delay: 0.3s; }
        .stat-card:nth-child(4) { animation-delay: 0.4s; }

        .secondary-stat:nth-child(1) { animation-delay: 0.45s; }
        .secondary-stat:nth-child(2) { animation-delay: 0.55s; }
        .secondary-stat:nth-child(3) { animation-delay: 0.65s; }

        @keyframes cardEntrance {
            from {
                opacity: 0;
                transform: translateY(18px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Grafik batang tumbuh dari bawah */
        .bar {
            transform: scaleY(0);
            transform-origin: bottom;
            animation: barGrow 1s cubic-bezier(0.22, 1, 0.36, 1) forwards;
        }

        .bar-container:nth-child(1) .bar { animation-delay: 0.2s; }
        .bar-container:nth-child(2) .bar { animation-delay: 0.3s; }
        .bar-container:nth-child(3) .bar { animation-delay: 0.4s; }
        .bar-container:nth-child(4) .bar { animation-delay: 0.5s; }
        .bar-container:nth-child(5) .bar { animation-delay: 0.6s; }
        .bar-container:nth-child(6) .bar { animation-delay: 0.7s; }
        .bar-container:nth-child(7) .bar { animation-delay: 0.8s; }
        .bar-container:nth-child(8) .bar { animation-delay: 0.9s; }
        .bar-container:nth-child(9) .bar { animation-delay: 1s; }
        .bar-container:nth-child(10) .bar { animation-delay: 1.1s; }
        .bar-container:nth-child(11) .bar { animation-delay: 1.2s; }
        .bar-container:nth-child(12) .bar { animation-delay: 1.3s; }

        @keyframes barGrow {
            to {
                transform: scaleY(1);
            }
        }

        /* Grafik progres sampah terisi dari kiri */
        .waste-progress-bar {
            transform: scaleX(0);
            transform-origin: left;
            animation: progressGrow 1.2s ease-out forwards;
        }

        .waste-item:nth-child(1) .waste-progress-bar {
            animation-delay: 0.3s;
        }

        .waste-item:nth-child(2) .waste-progress-bar {
            animation-delay: 0.45s;
        }

        .waste-item:nth-child(3) .waste-progress-bar {
            animation-delay: 0.6s;
        }

        .waste-item:nth-child(4) .waste-progress-bar {
            animation-delay: 0.75s;
        }

        .waste-item:nth-child(5) .waste-progress-bar {
            animation-delay: 0.9s;
        }

        @keyframes progressGrow {
            to {
                transform: scaleX(1);
            }
        }

        /* Pengaturan aksesibilitas */
        @media (prefers-reduced-motion: reduce) {
            .stat-card,
            .secondary-stat,
            .bar,
            .waste-progress-bar {
                animation: none;
                opacity: 1;
                transform: none;
            }
        }


        /* RESPONSIVE */

        @media (max-width: 1200px) {
            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 1000px) {
            .charts-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 700px) {
            .main {
                margin-left: 190px;
                padding: 20px;
            }

            .stats-grid {
                grid-template-columns: 1fr;
            }

            .secondary-stats {
                grid-template-columns: 1fr;
            }

            .page-header h1 {
                font-size: 23px;
            }
        }
    </style>
</head>

<body>

    @include('layouts.sidebar-admin')

    <main class="main">

        <!-- HEADER -->

        <div class="page-header">
            <h1>Dashboard Admin</h1>
            <p>Ringkasan aktivitas Bank Sampah Griya Ayu</p>
        </div>

        <!-- PERLU PERHATIAN -->

        <div class="attention {{ $penarikanMenunggu == 0 ? 'safe' : '' }}">

            <div class="attention-icon">
                @if ($penarikanMenunggu > 0)
                    <i class="fa-solid fa-clock"></i>
                @else
                    <i class="fa-solid fa-circle-check"></i>
                @endif
            </div>

            <div>
                @if ($penarikanMenunggu > 0)
                    <div class="attention-title">Perlu Perhatian</div>

                    <div class="attention-item">
                        {{ $penarikanMenunggu }} penarikan menunggu diproses
                    </div>
                @else
                    <div class="attention-title">Semua Aman</div>

                    <div class="attention-item">
                        Tidak ada pengajuan yang perlu diproses.
                    </div>
                @endif
            </div>

        </div>

        <!-- RINGKASAN UTAMA -->

        <div class="section-header">
            <div>
                <div class="section-title">Ringkasan Utama</div>
                <div class="section-subtitle">
                    Kondisi keuangan dan operasional bank sampah
                </div>
            </div>
        </div>

        <div class="stats-grid">

            <!-- KAS BANK SAMPAH -->

            <div class="stat-card">
                <div class="stat-title">Kas Bank Sampah</div>

                <div class="stat-value">
                    Rp <span class="count-up"
                        data-count="{{ $saldoKas }}">0</span>
                </div>

                <div class="stat-description">uang tunai tersedia</div>

                <div class="stat-icon icon-green">
                    <i class="fa-solid fa-wallet"></i>
                </div>
            </div>

            <!-- SALDO NASABAH -->

            <div class="stat-card">
                <div class="stat-title">Total Saldo Nasabah</div>

                <div class="stat-value">
                    Rp <span class="count-up" data-count="{{ $totalSaldoNasabah }}">0</span>
                </div>

                <div class="stat-description">hak saldo seluruh nasabah</div>

                <div class="stat-icon icon-blue">
                    <i class="fa-solid fa-users"></i>
                </div>
            </div>

            <!-- BERAT SAMPAH -->

            <div class="stat-card">
                <div class="stat-title">Sampah Terkumpul</div>

                <div class="stat-value">
                    <span class="count-up" data-count="{{ $totalBeratSampah }}">0</span> gram
                </div>

                <div class="stat-description">total berat seluruh setoran</div>

                <div class="stat-icon icon-orange">
                    <i class="fa-solid fa-recycle"></i>
                </div>
            </div>

            <!-- NILAI SETORAN -->

            <div class="stat-card">
                <div class="stat-title">Total Nilai Setoran</div>

                <div class="stat-value">
                    Rp <span class="count-up" data-count="{{ $totalPendapatan }}">0</span>
                </div>

                <div class="stat-description">total nilai transaksi</div>

                <div class="stat-icon icon-green">
                    <i class="fa-solid fa-arrow-trend-up"></i>
                </div>
            </div>

        </div>

        <!-- STATISTIK PENGGUNA DAN TRANSAKSI -->

        <div class="section-header">
            <div>
                <div class="section-title">Statistik Aktivitas</div>
                <div class="section-subtitle">
                    Ringkasan pengguna dan transaksi
                </div>
            </div>
        </div>

        <div class="secondary-stats">

            <div class="secondary-stat">
                <div class="secondary-icon icon-blue">
                    <i class="fa-solid fa-user-group"></i>
                </div>

                <div>
                    <div class="secondary-label">Nasabah Aktif</div>
                    <div class="secondary-value">
                        {{ $totalNasabahAktif }}
                    </div>
                </div>
            </div>

            <div class="secondary-stat">
                <div class="secondary-icon icon-orange">
                    <i class="fa-solid fa-user-shield"></i>
                </div>

                <div>
                    <div class="secondary-label">Petugas Aktif</div>
                    <div class="secondary-value">
                        {{ $totalPetugasAktif }}
                    </div>
                </div>
            </div>

            <div class="secondary-stat">
                <div class="secondary-icon icon-green">
                    <i class="fa-solid fa-circle-check"></i>
                </div>

                <div>
                    <div class="secondary-label">Setoran Berhasil</div>
                    <div class="secondary-value">
                        {{ $transaksiDisetujui }}
                    </div>
                </div>
            </div>

        </div>

        <!-- GRAFIK -->

        <div class="section-header">
            <div>
                <div class="section-title">Statistik Bank Sampah</div>
                <div class="section-subtitle">
                    Perkembangan setoran dan jenis sampah
                </div>
            </div>
        </div>

        <div class="charts-grid">

            
        <!-- GRAFIK BERAT SAMPAH PER BULAN -->

        <div class="chart-card">

            <div class="chart-title">
                Berat Sampah Terkumpul per Bulan
            </div>

            <div class="bar-chart">

                @php
                    $beratMaksimal = max($grafikBeratBulanan ?: [1]);
                @endphp

                @foreach ($grafikBulan as $index => $bulan)

                    @php
                        $berat = $grafikBeratBulanan[$index] ?? 0;

                        $tinggi = $beratMaksimal > 0
                            ? ($berat / $beratMaksimal) * 110
                            : 0;
                    @endphp

                    <div class="bar-container">

                        <span class="bar-value">
                            {{ number_format($berat, 0, ',', '.') }}
                        </span>

                        <div
                            class="bar {{ $berat == $beratMaksimal && $beratMaksimal > 0 ? 'dark' : '' }}"
                            style="height: {{ $tinggi }}px;"
                            title="{{ number_format($berat, 0, ',', '.') }} gram"
                        ></div>

                        <span class="month">
                            {{ $bulan }}
                        </span>

                    </div>

                @endforeach

            </div>

        </div>


            <!-- GRAFIK BERAT SAMPAH -->

            <div class="chart-card">

                <div class="chart-title">
                    Jumlah Berat Sampah per Jenis
                </div>

                <div class="waste-chart">

                    @foreach ($namaSampah as $index => $nama)

                        @php
                            $berat = $beratSampah[$index] ?? 0;

                            $targetGram = 1000000;

                            $persentase = min(
                                ($berat / $targetGram) * 100,
                                100
                            );
                        @endphp

                        <div class="waste-item">

                            <div class="waste-header">

                                <span class="waste-name">
                                    {{ $nama }}
                                </span>

                                <span class="waste-value">
                                    {{ number_format($berat, 0, ',', '.') }} gram / 1 ton
                                </span>

                            </div>

                            <div class="waste-progress">
                                <div
                                    class="waste-progress-bar"
                                    style="width: {{ $persentase }}%;"
                                ></div>
                            </div>

                        </div>

                    @endforeach

                    @if (count($namaSampah) === 0)
                        <div style="text-align:center; color:#87918e; font-size:12px; padding:25px 0;">
                            Belum ada data sampah.
                        </div>
                    @endif

                </div>

            </div>

        </div>

        <!-- TRANSAKSI TERBARU -->

        <div class="transaction-card">

            <div class="transaction-header">

                <div class="transaction-title">
                    Transaksi Terbaru
                </div>

                <a href="/admin/transaksi/history" class="see-all">
                    Lihat semua
                </a>

            </div>

            <div class="table-wrapper">

                <table>

                    <thead>
                        <tr>
                            <th>No. Transaksi</th>
                            <th>Nasabah</th>
                            <th>Petugas</th>
                            <th>Tanggal</th>
                            <th>Nilai</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse ($setoranTerbaru as $setoran)

                            @php
                                $nilaiSetoran = $setoran->detailSetoran->sum(function ($detail) {
                                    return (float) $detail->total_berat
                                        * 1000
                                        * (float) $detail->harga_per_gram;
                                });

                                $nomorTransaksi = 'TRX-' .
                                    date('Ymd', strtotime($setoran->tgl_setoran)) .
                                    '-' .
                                    str_pad($setoran->id_setoran, 3, '0', STR_PAD_LEFT);
                            @endphp

                            <tr>

                                <td>
                                    {{ $nomorTransaksi }}
                                </td>

                                <td class="customer">
                                    {{ $setoran->nasabah->user->name ?? 'Tidak diketahui' }}
                                </td>

                                <td class="petugas">
                                    {{ $setoran->petugas->user->name ?? 'Tidak diketahui' }}
                                </td>

                                <td class="date">
                                    {{ date('d-m-Y', strtotime($setoran->tgl_setoran)) }}
                                </td>

                                <td class="transaction-value">
                                    Rp {{ number_format($nilaiSetoran, 0, ',', '.') }}
                                </td>

                                <td>
                                    <span class="badge badge-approved">
                                        Disetujui
                                    </span>
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td
                                    colspan="5"
                                    style="text-align:center; color:#7b8783; padding:25px 19px;"
                                >
                                    Belum ada transaksi setoran.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </main>
    <script>
    document.addEventListener('DOMContentLoaded', () => {
        const counters = document.querySelectorAll('.count-up');
        const duration = 1800;

        counters.forEach(counter => {
            const target = Number(counter.dataset.count);

            if (!Number.isFinite(target)) return;

            const startTime = performance.now();

            function animate(currentTime) {
                const progress = Math.min(
                    (currentTime - startTime) / duration,
                    1
                );

                // Efek perlambatan menjelang angka akhir
                const easeOut = 1 - Math.pow(1 - progress, 4);

                const currentValue = Math.floor(target * easeOut);

                counter.textContent = currentValue.toLocaleString('id-ID');

                if (progress < 1) {
                    requestAnimationFrame(animate);
                } else {
                    counter.textContent = target.toLocaleString('id-ID');
                }
            }

            requestAnimationFrame(animate);
        });
    });
    </script>
</body>
</html>
