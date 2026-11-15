<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Laporan Setoran - Bank Sampah Griya Ayu</title>

    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"
    >

    <style>
        /* =====================================================
           RESET KHUSUS HALAMAN LAPORAN
           ===================================================== */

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


        /* =====================================================
           AREA UTAMA
           ===================================================== */

        .laporan-main {
            margin-left: 230px;
            min-height: 100vh;
            padding: 35px 40px 50px;
        }

        .laporan-container {
            width: 100%;
            max-width: 1250px;
            margin: 0 auto;
        }


        /* =====================================================
           HEADER
           ===================================================== */

        .laporan-header {
            margin-bottom: 25px;
        }

        .laporan-header h1 {
            margin: 0 0 6px;
            font-size: 28px;
            font-weight: 700;
            color: #153b38;
        }

        .laporan-header p {
            margin: 0;
            font-size: 14px;
            color: #71807d;
        }


        /* =====================================================
           FILTER
           ===================================================== */

        .laporan-filter {
            background: #ffffff;
            border-radius: 14px;
            padding: 20px;
            margin-bottom: 22px;
            box-shadow: 0 3px 12px rgba(15, 60, 53, 0.06);
        }

        .laporan-filter-title {
            margin: 0 0 16px;
            font-size: 15px;
            font-weight: 700;
            color: #243b37;
        }

        .laporan-filter-form {
            display: flex;
            align-items: flex-end;
            gap: 16px;
            flex-wrap: wrap;
        }

        .laporan-field {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .laporan-field label {
            font-size: 12px;
            font-weight: 600;
            color: #536560;
        }

        .laporan-field input {
            width: 190px;
            height: 40px;
            padding: 0 12px;
            border: 1px solid #d9e2df;
            border-radius: 8px;
            background: #ffffff;
            color: #263a36;
            font-family: inherit;
            outline: none;
        }

        .laporan-field input:focus {
            border-color: #2d765d;
            box-shadow: 0 0 0 3px rgba(45, 118, 93, 0.10);
        }

        /* =====================================================
        TOMBOL FILTER & EXPORT
        ===================================================== */

        .laporan-btn-filter,
        .btn-export {
            height: 40px;
            min-width: 125px;

            padding: 0 18px;

            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;

            border-radius: 8px;

            font-family: inherit;
            font-size: 13px;
            font-weight: 600;

            line-height: 1;
            text-decoration: none;
            white-space: nowrap;

            box-sizing: border-box;
            cursor: pointer;

            transition: all 0.2s ease;
        }


        /* =====================================================
        TOMBOL TAMPILKAN
        ===================================================== */

        .laporan-btn-filter {
            background: #123d36;
            color: #ffffff;
            border: 1px solid #123d36;

            box-shadow: 0 2px 6px rgba(18, 61, 54, 0.15);
        }

        .laporan-btn-filter:hover {
            background: #0d302b;
            border-color: #0d302b;
            color: #ffffff;

            box-shadow: 0 4px 10px rgba(18, 61, 54, 0.22);

            transform: translateY(-1px);
        }

        .laporan-btn-filter:active {
            transform: translateY(0);
        }


        /* =====================================================
        TOMBOL EXPORT EXCEL
        ===================================================== */

        .btn-export {
            background: #ffffff;
            color: #123d36;

            border: 1px solid #123d36;

            box-shadow: none;
        }

        .btn-export:hover {
            background: #f0f6f4;
            color: #123d36;

            border-color: #123d36;

            box-shadow: 0 4px 10px rgba(18, 61, 54, 0.12);

            transform: translateY(-1px);
        }

        .btn-export:active {
            transform: translateY(0);
        }


        /* =====================================================
        ICON TOMBOL
        ===================================================== */

        .laporan-btn-filter i,
        .btn-export i {
            font-size: 13px;
        }


        /* =====================================================
           RINGKASAN
           ===================================================== */

        .laporan-summary {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 18px;
            margin-bottom: 22px;
        }

        .laporan-summary-card {
            background: #ffffff;
            border-radius: 14px;
            padding: 20px;
            box-shadow: 0 3px 12px rgba(15, 60, 53, 0.06);
        }

        .laporan-summary-label {
            margin-bottom: 9px;
            font-size: 12px;
            color: #7b8b88;
        }

        .laporan-summary-value {
            font-size: 24px;
            font-weight: 700;
            color: #153b38;
        }


        /* =====================================================
           TABEL
           ===================================================== */

        .laporan-table-card {
            background: #ffffff;
            border-radius: 14px;
            padding: 22px;
            box-shadow: 0 3px 12px rgba(15, 60, 53, 0.06);
        }

        .laporan-table-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 18px;
        }

        .laporan-table-title {
            margin: 0;
            font-size: 18px;
            font-weight: 700;
            color: #172b2b;
        }

        .laporan-table-subtitle {
            margin: 4px 0 0;
            font-size: 12px;
            color: #899693;
        }

        .laporan-table-wrapper {
            width: 100%;
            overflow-x: auto;
        }

        .laporan-table {
            width: 100%;
            min-width: 900px;
            border-collapse: collapse;
        }

        .laporan-table thead {
            background: #f5f8f7;
        }

        .laporan-table th {
            padding: 13px 14px;
            border-bottom: 1px solid #e5ece9;
            color: #536560;
            font-size: 11px;
            font-weight: 700;
            text-align: left;
            text-transform: uppercase;
            white-space: nowrap;
        }

        .laporan-table td {
            padding: 14px;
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

        .laporan-nominal {
            color: #16715e;
            font-weight: 700;
        }


        /* =====================================================
           DATA KOSONG
           ===================================================== */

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

        


        /* =====================================================
           RESPONSIVE
           ===================================================== */

        @media (max-width: 900px) {

            .laporan-main {
                margin-left: 0;
                padding: 25px 18px 40px;
            }

            .laporan-summary {
                grid-template-columns: 1fr;
            }

            .laporan-filter-form {
                align-items: stretch;
                flex-direction: column;
            }

            .laporan-field input {
                width: 100%;
            }

            .laporan-btn-filter {
                width: 100%;
            }

            .header-top {
                display: flex;
                align-items: center;
                justify-content: space-between;
                gap: 20px;
            }

            .header-top {
                display: flex;
                align-items: flex-start;
                justify-content: space-between;
                gap: 20px;
            }
        }
    </style>
</head>


<body>

    {{-- =====================================================
         SIDEBAR
         JANGAN DIUBAH
         ===================================================== --}}

    @include('layouts.sidebar-admin')


    {{-- =====================================================
         MAIN LAPORAN
         ===================================================== --}}

    <main class="laporan-main">

        <div class="laporan-container">


            {{-- =================================================
                 HEADER
                 ================================================= --}}

            <div class="header">

                <div class="header-top">

                    <div class="header">

                        <h1>Laporan Setoran</h1>

                        <p>
                            Daftar transaksi setoran sampah yang tercatat dalam sistem
                        </p>

                    </div>

                </div>

            </div>


            {{-- =================================================
                 FILTER TANGGAL
                 ================================================= --}}

            <div class="laporan-filter">

                <div class="laporan-filter-title">
                    Filter Laporan
                </div>

                <form
                    action="{{ route('admin.laporan') }}"
                    method="GET"
                    class="laporan-filter-form"
                >

                    <div class="laporan-field">

                        <label for="tanggal_mulai">
                            Tanggal Mulai
                        </label>

                        <input
                            type="date"
                            id="tanggal_mulai"
                            name="tanggal_mulai"
                            value="{{ request('tanggal_mulai') }}"
                        >

                    </div>


                    <div class="laporan-field">

                        <label for="tanggal_akhir">
                            Tanggal Akhir
                        </label>

                        <input
                            type="date"
                            id="tanggal_akhir"
                            name="tanggal_akhir"
                            value="{{ request('tanggal_akhir') }}"
                        >

                    </div>


                    <button
                        type="submit"
                        class="laporan-btn-filter"
                    >
                        <i class="fa-solid fa-filter"></i>
                        Tampilkan
                    </button>

                    <a
                        href="{{ route('admin.laporan.export.excel', [
                            'tanggal_mulai' => request('tanggal_mulai'),
                            'tanggal_akhir' => request('tanggal_akhir'),
                        ]) }}"
                        class="btn-export"
                    >
                        <i class="fa-solid fa-file-excel"></i>
                        Export Excel
                    </a>

                </form>

            </div>


            {{-- =================================================
                 RINGKASAN
                 ================================================= --}}

            <div class="laporan-summary">


                {{-- TOTAL TRANSAKSI --}}

                <div class="laporan-summary-card">

                    <div class="laporan-summary-label">
                        Total Transaksi
                    </div>

                    <div class="laporan-summary-value">
                        {{ $totalTransaksi }}
                    </div>

                </div>


                {{-- TOTAL BERAT --}}

                <div class="laporan-summary-card">

                    <div class="laporan-summary-label">
                        Total Berat Sampah
                    </div>

                    <div class="laporan-summary-value">
                        {{ number_format($totalBerat, 0, ',', '.') }}
                        gram
                    </div>

                </div>


                {{-- TOTAL NOMINAL --}}

                <div class="laporan-summary-card">

                    <div class="laporan-summary-label">
                        Total Nominal
                    </div>

                    <div class="laporan-summary-value">
                        Rp {{ number_format($totalNominal, 0, ',', '.') }}
                    </div>

                </div>

            </div>


            {{-- =================================================
                 TABEL LAPORAN
                 ================================================= --}}

            <div class="laporan-table-card">


                <div class="laporan-table-header">

                    <div>

                        <h2 class="laporan-table-title">
                            Daftar Setoran
                        </h2>

                        <p class="laporan-table-subtitle">
                            Riwayat transaksi setoran sampah
                        </p>

                    </div>

                </div>


                @if($setoran->isEmpty())

                    {{-- DATA KOSONG --}}

                    <div class="laporan-empty">

                        <div class="laporan-empty-icon">
                            <i class="fa-solid fa-file-circle-xmark"></i>
                        </div>

                        <div class="laporan-empty-title">
                            Belum ada data setoran
                        </div>

                        <div class="laporan-empty-text">
                            Data transaksi setoran akan muncul di sini.
                        </div>

                    </div>

                @else

                    {{-- TABEL --}}

                    <div class="laporan-table-wrapper">

                        <table class="laporan-table">

                            <thead>

                                <tr>

                                    <th>
                                        Tanggal
                                    </th>

                                    <th>
                                        Nasabah
                                    </th>

                                    <th>
                                        Petugas
                                    </th>

                                    <th>
                                        Jenis Sampah
                                    </th>

                                    <th>
                                        Berat (Gram)
                                    </th>

                                    <th>
                                        Harga / Kg
                                    </th>

                                    <th>
                                        Nominal
                                    </th>

                                </tr>

                            </thead>


                            <tbody>

                                @foreach($setoran as $item)

                                    @foreach($item->detailSetoran as $detail)

                                        <tr>

                                            {{-- TANGGAL --}}

                                            <td>
                                                {{ \Carbon\Carbon::parse($item->tgl_setoran)->format('d/m/Y') }}
                                            </td>


                                            {{-- NASABAH --}}

                                            <td>
                                                {{ $item->nasabah->nama_lengkap ?? '-' }}
                                            </td>


                                            {{-- PETUGAS --}}

                                            <td>
                                                {{ $item->petugas->nama_lengkap ?? '-' }}
                                            </td>


                                            {{-- JENIS SAMPAH --}}

                                            <td>
                                                {{ $detail->jenisSampah->nama_sampah ?? '-' }}
                                            </td>


                                            {{-- BERAT --}}

                                            <td>
                                                {{ number_format($detail->total_berat * 1000, 0, ',', '.') }}
                                                gram
                                            </td>


                                            {{-- HARGA --}}

                                            <td>
                                                Rp
                                                {{ number_format($detail->harga_per_kg, 0, ',', '.') }}
                                            </td>


                                            {{-- NOMINAL --}}

                                            <td class="laporan-nominal">

                                                Rp
                                                {{ number_format(
                                                    $detail->total_berat * $detail->harga_per_kg,
                                                    0,
                                                    ',',
                                                    '.'
                                                ) }}

                                            </td>

                                        </tr>

                                    @endforeach

                                @endforeach

                            </tbody>

                        </table>

                    </div>

                @endif

            </div>

        </div>

    </main>

</body>
</html>