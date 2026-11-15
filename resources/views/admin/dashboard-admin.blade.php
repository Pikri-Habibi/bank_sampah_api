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



        /* =========================
           MAIN CONTENT
        ========================= */

        .main {
            margin-left: 230px;
            padding: 32px;
            min-height: 100vh;
        }

        .page-header {
            margin-bottom: 25px;
        }

        .page-header h1 {
            font-size: 27px;
            margin-bottom: 6px;
        }

        .page-header p {
            color: #7a8784;
            font-size: 14px;
        }

        /* =========================
           ALERT
        ========================= */

        .attention {
            border: 1px solid #f2a51a;
            background: #fffaf0;

            border-radius: 9px;

            padding: 14px 17px;

            margin-bottom: 17px;

            display: flex;
            align-items: flex-start;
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
            margin-bottom: 7px;
        }

        .attention-item {
            color: #3d6d5c;
            font-size: 12px;
            margin-bottom: 4px;
        }

        /* =========================
           STATISTICS CARDS
        ========================= */

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 16px;
            margin-bottom: 17px;
        }

        .stat-card {
            background: white;
            border-radius: 13px;

            padding: 19px;

            min-height: 125px;

            box-shadow: 0 3px 12px rgba(0,0,0,0.06);

            position: relative;
        }

        .stat-title {
            color: #68736f;
            font-size: 12px;
            margin-bottom: 15px;
        }

        .stat-value {
            font-size: 25px;
            font-weight: bold;
            color: #17212e;
            margin-bottom: 9px;
        }

        .stat-description {
            font-size: 11px;
            color: #12a36a;
        }

        .stat-description.orange {
            color: #f08a19;
        }

        .stat-icon {
            position: absolute;

            top: 18px;
            right: 18px;

            width: 32px;
            height: 32px;

            border-radius: 9px;

            display: flex;
            align-items: center;
            justify-content: center;

            font-size: 17px;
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

        /* STATUS AMAN */
        .attention.safe {
            border-color: #8bd5b3;
            background: #effaf4;
        }

        .attention.safe .attention-icon {
            color: #16a56b;
        }

        .attention.safe .attention-title {
            color: #16784f;
        }

        .attention.safe .attention-item {
            color: #3d6d5c;
        }

        /* =========================
           CHARTS
        ========================= */

        .charts-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
            margin-bottom: 17px;
        }

        .chart-card {
            background: white;
            border-radius: 13px;

            padding: 19px;

            box-shadow: 0 3px 12px rgba(0,0,0,0.06);
        }

        .chart-title {
            font-size: 14px;
            font-weight: bold;
            margin-bottom: 22px;
        }

        /* BAR CHART */

        .bar-chart {
            height: 115px;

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
        }

        .bar {
            width: 25px;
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

        /* LINE CHART */

        .line-chart {
            height: 115px;
            position: relative;
            border-bottom: 1px solid #e9eeec;
        }

        .line-grid {
            position: absolute;
            left: 0;
            right: 0;
            height: 1px;
            background: #edf1ef;
        }

        .grid-1 {
            top: 20%;
        }

        .grid-2 {
            top: 50%;
        }

        .grid-3 {
            top: 80%;
        }

        .line {
            position: absolute;
            left: 7%;
            right: 7%;
            top: 20px;
            height: 75px;
        }

        .line svg {
            width: 100%;
            height: 100%;
            overflow: visible;
        }

        .line-path {
            fill: none;
            stroke: #4eb17f;
            stroke-width: 2;
        }

        .line-point {
            fill: #4eb17f;
        }

        .line-labels {
            display: flex;
            justify-content: space-between;

            margin-top: 8px;
            padding: 0 8px;
        }

        .line-labels span {
            font-size: 10px;
            color: #7e8986;
        }

        /* =========================
           TRANSACTIONS
        ========================= */

        .transaction-card {
            background: white;
            border-radius: 13px;

            box-shadow: 0 3px 12px rgba(0,0,0,0.06);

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
        }

        td {
            padding: 14px 19px;

            font-size: 11px;

            border-top: 1px solid #edf1ef;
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

        .badge-pending {
            background: #fff3e4;
            color: #ef8a18;
        }

        .badge-approved {
            background: #e7f8ef;
            color: #20a269;
        }

        /* =========================
        WASTE TYPE CHART
        ========================= */

        .waste-row {
            display: grid;
            grid-template-columns: 100px 1fr 70px;
            align-items: center;
            gap: 10px;
        }

        .waste-bar-wrapper {
            height: 12px;
            background: #edf3f0;
            border-radius: 10px;
            overflow: hidden;
        }

        .waste-bar {
            height: 100%;
            background: #4eb17f;
            border-radius: 10px;
            min-width: 2px;
        }

        .waste-value {
            font-size: 10px;
            color: #65716d;
            text-align: right;
            font-weight: 600;
        }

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
            margin-bottom: 7px;
        }

        .waste-name {
            font-size: 12px;
            font-weight: bold;
            color: #30433d;
        }

        .waste-value {
            font-size: 10px;
            color: #7a8783;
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

        /* =========================
           RESPONSIVE
        ========================= */

        @media (max-width: 1000px) {

            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .charts-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 700px) {

            .sidebar {
                width: 190px;
            }

            .main {
                margin-left: 190px;
                padding: 20px;
            }

            .stats-grid {
                grid-template-columns: 1fr;
            }

            .page-header h1 {
                font-size: 23px;
            }

            table {
                min-width: 650px;
            }

            .transaction-card {
                overflow-x: auto;
            }
        }
    </style>
</head>

<body>

    <!-- =========================
         SIDEBAR
    ========================== -->

    @include('layouts.sidebar-admin')

    <!-- =========================
         MAIN CONTENT
    ========================== -->

    <main class="main">

        <!-- HEADER -->

        <div class="page-header">

            <h1>
                Dashboard Admin
            </h1>

            <p>
                Ringkasan aktivitas Bank Sampah Griya Ayu
            </p>

        </div>



        <!-- =========================
             PERLU PERHATIAN
        ========================== -->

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

                    <div class="attention-title">
                        Perlu Perhatian
                    </div>

                    <div class="attention-item">
                        {{ $penarikanMenunggu }} penarikan menunggu diproses →
                    </div>

                @else

                    <div class="attention-title">
                        Semua Aman
                    </div>

                    <div class="attention-item">
                        Tidak ada pengajuan yang perlu diproses.
                    </div>

                @endif

            </div>

        </div>



        <!-- =========================
             STATISTICS
        ========================== -->

        <div class="stats-grid">

            <!-- CARD 1 -->

            <div class="stat-card">

                <div class="stat-title">
                    Total Nasabah Aktif
                </div>

                <div class="stat-value">
                    {{ $totalNasabahAktif }}
                </div>

                <div class="stat-description">
                    nasabah terdaftar
                </div>

                <div class="stat-icon icon-blue">
                    ♧
                </div>

            </div>


            <!-- CARD 2 -->

            <div class="stat-card">

                <div class="stat-title">
                    Total Sampah Terkumpul
                </div>

                <div class="stat-value">
                    {{ number_format($totalBeratSampah, 0, ',', '.') }} gram
                </div>

                <div class="stat-description">
                    total berat seluruh setoran
                </div>

                <div class="stat-icon icon-orange">
                    ♻
                </div>

            </div>


            <!-- CARD 3 -->

            <div class="stat-card">

                <div class="stat-title">
                    Total Petugas Aktif
                </div>

                <div class="stat-value">
                    {{ $totalPetugasAktif }}
                </div>

                <div class="stat-description">
                    petugas aktif
                </div>

                <div class="stat-icon icon-orange">
                    ▣
                </div>

            </div>


            <!-- CARD 4 -->

            <div class="stat-card">

                <div class="stat-title">
                    Total Nilai Setoran
                </div>

                <div class="stat-value">
                    Rp {{ number_format($totalPendapatan, 0, ',', '.') }}
                </div>

                <div class="stat-description">
                    total nilai transaksi
                </div>

                <div class="stat-icon icon-green">
                    ↗
                </div>

            </div>


            <!-- CARD 5 -->

            <div class="stat-card">

                <div class="stat-title">
                    Penarikan Pending
                </div>

                <div class="stat-value">
                    {{ $penarikanMenunggu }}
                </div>

                <div class="stat-description">
                    perlu diproses
                </div>

                <div class="stat-icon icon-green">
                    ↓
                </div>

            </div>


            <!-- CARD 6 -->

            <div class="stat-card">

                <div class="stat-title">
                    Transaksi Disetujui
                </div>

                <div class="stat-value">
                    {{ $transaksiDisetujui }}
                </div>

                <div class="stat-description">
                    sudah divalidasi
                </div>

                <div class="stat-icon icon-green">
                    ✓
                </div>

            </div>

        </div>



        <!-- =========================
             CHARTS
        ========================== -->

        <div class="charts-grid">

            <!-- BAR CHART -->

            <div class="chart-card">

                <div class="chart-title">
                    Nilai Setoran per Bulan
                </div>

                <div class="bar-chart">

                    @php
                        $nilaiMaksimal = max($grafikNilaiSetoran ?: [1]);
                    @endphp

                    @foreach ($grafikBulan as $index => $bulan)
                        @php
                            $nilai = $grafikNilaiSetoran[$index] ?? 0;

                            $tinggi = $nilaiMaksimal > 0
                                ? ($nilai / $nilaiMaksimal) * 90
                                : 0;
                        @endphp

                        <div class="bar-container">

                            <div
                                class="bar {{ $nilai == $nilaiMaksimal && $nilaiMaksimal > 0 ? 'dark' : '' }}"
                                style="height: {{ $tinggi }}px;"
                                title="Rp {{ number_format($nilai, 0, ',', '.') }}"
                            ></div>

                            <span class="month">
                                {{ $bulan }}
                            </span>

                        </div>
                    @endforeach

                </div>

            </div>



            <!-- LINE CHART -->

            <div class="chart-card">

                <div class="chart-title">
                    Jumlah Berat Sampah per Jenis
                </div>

                <div class="waste-chart">

                    @foreach ($namaSampah as $index => $nama)
                        @php
                            $berat = $beratSampah[$index] ?? 0;

                            // Target 1 ton = 1.000.000 gram
                            $targetGram = 1000000;

                            $persentase = min(($berat / $targetGram) * 100, 100);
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

                </div>

            </div>

        </div>



        <!-- =========================
            TRANSAKSI TERBARU
        ========================= -->

        <div class="transaction-card">

            <div class="transaction-header">

                <div class="transaction-title">
                    Transaksi Terbaru
                </div>

                <a href="#" class="see-all">
                    Lihat semua
                </a>

            </div>


            <table>

                <thead>

                    <tr>

                        <th>
                            No. Transaksi
                        </th>

                        <th>
                            Nasabah
                        </th>

                        <th>
                            Tanggal
                        </th>

                        <th>
                            Nilai
                        </th>

                        <th>
                            Status
                        </th>

                    </tr>

                </thead>


                <tbody>

                    @forelse ($setoranTerbaru as $setoran)

                        @php
                            $nilaiSetoran = $setoran->detailSetoran->sum(function ($detail) {
                                return (float) $detail->total_berat
                                    * (float) $detail->harga_per_kg;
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
                                style="
                                    text-align: center;
                                    color: #7b8783;
                                    padding: 25px 19px;
                                "
                            >
                                Belum ada transaksi setoran.
                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

</body>
</html>
