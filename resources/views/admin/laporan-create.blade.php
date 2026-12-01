<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Buat Laporan Penyerahan - SIRAYA</title>

    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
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
            max-width: 1250px;
            margin: auto;
        }

        .header {
            margin-bottom: 25px;
        }

        .header h1 {
            margin: 0 0 7px;
            color: #153b38;
            font-size: 27px;
        }

        .header p {
            margin: 0;
            color: #71807d;
            font-size: 14px;
        }

        .form-card {
            padding: 25px;
            background: white;
            border-radius: 14px;
            box-shadow: 0 3px 12px rgba(15, 60, 53, 0.06);
        }

        .section-title {
            margin: 0 0 20px;
            color: #153b38;
            font-size: 17px;
        }

        .field {
            display: flex;
            flex-direction: column;
            gap: 8px;
            margin-bottom: 22px;
        }

        .field label {
            color: #536560;
            font-size: 13px;
            font-weight: 600;
        }

        .field input {
            width: 100%;
            height: 42px;
            padding: 0 12px;
            border: 1px solid #d9e2df;
            border-radius: 8px;
            outline: none;
            font-family: inherit;
        }

        .field input:focus {
            border-color: #2d765d;
            box-shadow: 0 0 0 3px rgba(45, 118, 93, 0.10);
        }

        .table-wrapper {
            width: 100%;
            overflow-x: auto;
        }

        .jenis-table {
            width: 100%;
            min-width: 850px;
            border-collapse: collapse;
        }

        .jenis-table thead {
            background: #f5f8f7;
        }

        .jenis-table th {
            padding: 13px;
            color: #536560;
            font-size: 11px;
            text-align: left;
            text-transform: uppercase;
            border-bottom: 1px solid #e5ece9;
        }

        .jenis-table td {
            padding: 13px;
            border-bottom: 1px solid #edf1f0;
            font-size: 13px;
        }

        .jenis-table input {
            width: 130px;
            height: 37px;
            padding: 0 10px;
            border: 1px solid #d9e2df;
            border-radius: 7px;
            outline: none;
        }

        .jenis-table input:focus {
            border-color: #2d765d;
        }

        .berat-otomatis {
            color: #536560;
            font-weight: 600;
        }

        .subtotal {
            color: #16715e;
            font-weight: 700;
        }

        .total-section {
            display: flex;
            justify-content: flex-end;
            margin-top: 22px;
        }

        .total-card {
            width: 320px;
            padding: 18px;
            background: #f5f8f7;
            border-radius: 10px;
        }

        .total-row {
            display: flex;
            justify-content: space-between;
            gap: 15px;
            margin-bottom: 12px;
            font-size: 13px;
        }

        .total-row:last-child {
            margin-bottom: 0;
            padding-top: 12px;
            border-top: 1px solid #dce6e2;
            font-weight: 700;
            color: #153b38;
        }

        .action-buttons {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            margin-top: 25px;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 11px 18px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
            border: 1px solid transparent;
        }

        .btn-back {
            color: #536560;
            background: white;
            border-color: #d9e2df;
        }

        .btn-save {
            color: white;
            background: #123d36;
            border-color: #123d36;
        }

        .btn-save:hover {
            background: #0d302b;
        }

        .empty {
            padding: 35px;
            text-align: center;
            color: #899693;
        }

        .error-message {
            margin-bottom: 18px;
            padding: 13px 15px;
            color: #a12b2b;
            background: #fff0f0;
            border-radius: 8px;
            font-size: 13px;
        }

        @media (max-width: 900px) {
            .laporan-main {
                margin-left: 0;
                padding: 25px 18px 40px;
            }
        }

        @media (max-width: 600px) {
            .form-card {
                padding: 17px;
            }

            .action-buttons {
                flex-direction: column;
            }

            .btn {
                width: 100%;
            }

            .total-card {
                width: 100%;
            }
        }

        /* =========================================
        DARK MODE - BUAT LAPORAN PENYERAHAN SIRAYA
        ========================================= */

        /* Background halaman */
        html.dark-mode body {
            background: #0b1b17 !important;
            color: #e2e8f0 !important;
        }

        /* Header tetap di luar card */
        html.dark-mode .header h1 {
            color: #f1f5f9 !important;
        }

        html.dark-mode .header p {
            color: #a8bbb3 !important;
        }

        /* Container tidak memiliki background sendiri */
        html.dark-mode .laporan-container {
            background: transparent !important;
        }

        /* Card informasi laporan */
        html.dark-mode .form-card {
            background: #132a25 !important;
            border: 1px solid #29443d !important;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.12) !important;
        }

        /* Judul bagian */
        html.dark-mode .section-title {
            color: #f1f5f9 !important;
        }

        /* Label dan input tanggal */
        html.dark-mode .field label {
            color: #c5d8d0 !important;
        }

        html.dark-mode .field input {
            background: #0d211c !important;
            color: #f1f5f9 !important;
            border: 1px solid #34564b !important;
            color-scheme: dark;
        }

        html.dark-mode .field input:focus {
            border-color: #2dd4a0 !important;
            box-shadow: 0 0 0 3px rgba(45, 212, 160, 0.12) !important;
        }

        /* Tabel */
        html.dark-mode .jenis-table thead,
        html.dark-mode .jenis-table th {
            background: #1b352e !important;
        }

        html.dark-mode .jenis-table th {
            color: #b6d0c5 !important;
            border-bottom: 1px solid #315248 !important;
        }

        html.dark-mode .jenis-table td {
            color: #e2e8f0 !important;
            border-bottom: 1px solid #29443d !important;
        }

        /* Input berat dan harga */
        html.dark-mode .jenis-table input {
            background: #0d211c !important;
            color: #f1f5f9 !important;
            border: 1px solid #34564b !important;
            color-scheme: dark;
        }

        html.dark-mode .jenis-table input:focus {
            border-color: #2dd4a0 !important;
            outline: none;
            box-shadow: 0 0 0 2px rgba(45, 212, 160, 0.12) !important;
        }

        /* Berat dan subtotal */
        html.dark-mode .berat-otomatis {
            color: #c5d8d0 !important;
        }

        html.dark-mode .subtotal {
            color: #34d399 !important;
        }

        /* Ringkasan total */
        html.dark-mode .total-card {
            background: #1b352e !important;
            border: 1px solid #315248 !important;
        }

        html.dark-mode .total-row {
            color: #c5d8d0 !important;
        }

        html.dark-mode .total-row:last-child {
            color: #f1f5f9 !important;
            border-top-color: #3a5a4e !important;
        }

        html.dark-mode .total-row strong {
            color: #f1f5f9 !important;
        }

        /* Tombol */
        html.dark-mode .btn-back {
            background: #1b352e !important;
            color: #d1e5dc !important;
            border-color: #315248 !important;
        }

        html.dark-mode .btn-back:hover {
            background: #285044 !important;
            color: #ffffff !important;
        }

        html.dark-mode .btn-save {
            background: #176b57 !important;
            color: #ffffff !important;
            border-color: #23866d !important;
        }

        html.dark-mode .btn-save:hover {
            background: #21866d !important;
        }

        /* Kondisi kosong */
        html.dark-mode .empty {
            color: #a8bbb3 !important;
        }

        /* Pesan validasi */
        html.dark-mode .error-message {
            background: #3b2020 !important;
            color: #fecaca !important;
            border: 1px solid #7f3030 !important;
        }

        html.dark-mode .error-message strong {
            color: #fee2e2 !important;
        }

        html.dark-mode .error-message li {
            color: #fecaca !important;
        }

    </style>
</head>

<body>

    @include('layouts.sidebar-admin')

    <main class="laporan-main">
        <div class="header">
            <h1>Buat Laporan Penyerahan</h1>
            <p>
                Catat stok sampah yang akan diserahkan kepada Bank Sampah Induk.
            </p>
        </div>
        <div class="laporan-container">

            <form action="{{ route('admin.laporan.store') }}" method="POST">

                @csrf

                <div class="form-card">

                    <h2 class="section-title">
                        Informasi Laporan
                    </h2>

                    @if($errors->any())
                        <div class="error-message">
                            <strong>Periksa kembali data berikut:</strong>

                            <ul>
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <div class="field">

                        <label for="tanggal_laporan">
                            Tanggal Pendataan
                        </label>

                        <input
                            type="date"
                            id="tanggal_laporan"
                            name="tanggal_laporan"
                            value="{{ old('tanggal_laporan', date('Y-m-d')) }}"
                            required
                        >

                    </div>

                    <h2 class="section-title">
                        Rincian Stok Sampah
                    </h2>

                    <div class="table-wrapper">

                        <table class="jenis-table">

                            <thead>
                                <tr>
                                    <th>Jenis Sampah</th>
                                    <th>Berat Otomatis (Kg)</th>
                                    <th>Berat Final (Kg)</th>
                                    <th>Harga BSI / Kg</th>
                                    <th>Subtotal</th>
                                </tr>
                            </thead>

                            <tbody>

                                @forelse($jenisSampah as $index => $jenis)

                                    <tr>

                                        <td>
                                            {{ $jenis->nama_sampah }}

                                            <input
                                                type="hidden"
                                                name="items[{{ $index }}][id_jenis_sampah]"
                                                value="{{ $jenis->id_jenis_sampah }}"
                                            >
                                        </td>

                                        <td class="berat-otomatis">
                                            {{ rtrim(rtrim(number_format($jenis->berat_otomatis, 3, ',', '.'), '0'), ',') }}

                                            <input
                                                type="hidden"
                                                name="items[{{ $index }}][berat_otomatis]"
                                                value="{{ $jenis->berat_otomatis }}"
                                            >
                                        </td>

                                        <td>
                                            <input
                                                type="number"
                                                class="input-berat"
                                                name="items[{{ $index }}][berat_kg]"
                                                value="{{ old("items.$index.berat_kg", rtrim(rtrim(number_format($jenis->berat_otomatis, 3, '.', ''), '0'), '.')) }}"
                                                min="0"
                                                max="500"
                                                step="0.001"
                                                title="Maksimal 500 kg"
                                                required
                                            >
                                        </td>

                                        <td>
                                            <input
                                                type="number"
                                                class="input-harga"
                                                name="items[{{ $index }}][harga_per_kg]"
                                                value="{{ old("items.$index.harga_per_kg", '') }}"
                                                min="0"
                                                step="0.01"
                                            >
                                        </td>

                                        <td class="subtotal">
                                            Rp <span class="subtotal-value">0</span>
                                        </td>

                                    </tr>

                                @empty

                                    <tr>
                                        <td colspan="5" class="empty">
                                            Belum ada jenis sampah aktif.
                                        </td>
                                    </tr>

                                @endforelse

                            </tbody>

                        </table>

                    </div>

                    <div class="total-section">

                        <div class="total-card">

                            <div class="total-row">
                                <span>Total Berat</span>
                                <strong id="total-berat">0 Kg</strong>
                            </div>

                            <div class="total-row">
                                <span>Total Nominal</span>
                                <strong id="total-nominal">Rp 0</strong>
                            </div>

                        </div>

                    </div>

                    <div class="action-buttons">

                        <a
                            href="{{ route('admin.laporan') }}"
                            class="btn btn-back"
                        >
                            <i class="fa-solid fa-arrow-left"></i>
                            Kembali
                        </a>

                        <button type="submit" class="btn btn-save">
                            <i class="fa-solid fa-floppy-disk"></i>
                            Simpan Draft
                        </button>

                    </div>

                </div>

            </form>

        </div>

    </main>

    <script>
        function formatAngka(angka, desimal = 0) {
            return Number(angka).toLocaleString('id-ID', {
                minimumFractionDigits: desimal,
                maximumFractionDigits: desimal
            });
        }

        // Format berat tanpa angka nol yang tidak diperlukan
        function formatBerat(angka) {
            return Number(angka).toLocaleString('id-ID', {
                maximumFractionDigits: 3
            });
        }

        function hitungTotal() {

            let totalBerat = 0;
            let totalNominal = 0;

            document.querySelectorAll('.jenis-table tbody tr').forEach(row => {

                const inputBerat = row.querySelector('.input-berat');
                const inputHarga = row.querySelector('.input-harga');

                if (!inputBerat || !inputHarga) {
                    return;
                }

                const berat = parseFloat(inputBerat.value) || 0;
                const harga = parseFloat(inputHarga.value) || 0;

                const subtotal = berat * harga;

                row.querySelector('.subtotal-value').textContent =
                    formatAngka(subtotal);

                totalBerat += berat;
                totalNominal += subtotal;

            });

            // Total berat
            document.getElementById('total-berat').textContent =
                formatBerat(totalBerat) + ' Kg';

            // Total nominal
            document.getElementById('total-nominal').textContent =
                'Rp ' + formatAngka(totalNominal);

        }

        // Hitung ulang ketika berat atau harga berubah
        document.querySelectorAll('.input-berat, .input-harga')
            .forEach(input => {
                input.addEventListener('input', hitungTotal);
            });

        // Hitung saat halaman pertama kali dibuka
        hitungTotal();
    </script>

</body>
</html>