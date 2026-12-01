<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Detail Laporan - SIRAYA</title>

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

        .main {
            margin-left: 230px;
            min-height: 100vh;
            padding: 35px 40px 50px;
        }

        .container {
            max-width: 1250px;
            margin: auto;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 20px;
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

        .card {
            padding: 24px;
            margin-bottom: 22px;
            background: white;
            border-radius: 14px;
            box-shadow: 0 3px 12px rgba(15, 60, 53, 0.06);
        }

        .card-title {
            margin: 0 0 20px;
            color: #153b38;
            font-size: 17px;
        }

        .info-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
        }

        .info-label {
            margin-bottom: 7px;
            color: #899693;
            font-size: 12px;
        }

        .info-value {
            color: #243b37;
            font-size: 14px;
            font-weight: 700;
        }

        .status {
            display: inline-block;
            padding: 6px 11px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
        }

        .status-draft {
            color: #9a6900;
            background: #fff4dc;
        }

        .status-siap {
            color: #23619a;
            background: #e2f0ff;
        }

        .status-selesai {
            color: #167346;
            background: #e1f5e9;
        }

        .table-wrapper {
            width: 100%;
            overflow-x: auto;
        }

        table {
            width: 100%;
            min-width: 800px;
            border-collapse: collapse;
        }

        thead {
            background: #f5f8f7;
        }

        th {
            padding: 14px;
            border-bottom: 1px solid #e5ece9;
            color: #536560;
            font-size: 11px;
            text-align: left;
            text-transform: uppercase;
        }

        td {
            padding: 14px;
            border-bottom: 1px solid #edf1f0;
            color: #344541;
            font-size: 13px;
        }

        tbody tr:last-child td {
            border-bottom: none;
        }

        .nominal {
            color: #16715e;
            font-weight: 700;
        }

        .total-box {
            display: flex;
            justify-content: flex-end;
            margin-top: 20px;
        }

        .total-content {
            width: 330px;
            padding: 18px;
            border-radius: 10px;
            background: #f5f8f7;
        }

        .total-row {
            display: flex;
            justify-content: space-between;
            gap: 15px;
            margin-bottom: 13px;
            font-size: 13px;
        }

        .total-row:last-child {
            margin: 0;
            padding-top: 13px;
            border-top: 1px solid #dce6e2;
            color: #153b38;
            font-weight: 700;
        }

        .actions {
            display: flex;
            justify-content: flex-end;
            flex-wrap: wrap;
            gap: 10px;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 11px 16px;
            border: 1px solid transparent;
            border-radius: 8px;
            font-family: inherit;
            font-size: 12px;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
        }

        .btn-back {
            color: #536560;
            background: white;
            border-color: #d9e2df;
        }

        .btn-edit {
            color: white;
            background: #24745d;
        }

        .btn-excel {
            color: #167346;
            background: white;
            border-color: #167346;
        }

        .btn-print {
            color: #23619a;
            background: white;
            border-color: #23619a;
        }

        .btn-ready {
            color: white;
            background: #23619a;
        }

        .btn-done {
            color: white;
            background: #167346;
        }

        .btn-delete {
            color: #b42318;
            background: white;
            border-color: #e2b5b1;
        }

        button {
            font-family: inherit;
        }

        .alert {
            margin-bottom: 20px;
            padding: 13px 16px;
            border-radius: 8px;
            color: #167346;
            background: #e1f5e9;
            font-size: 13px;
        }

        @media (max-width: 900px) {
            .main {
                margin-left: 0;
                padding: 25px 18px 40px;
            }
        }

        @media (max-width: 650px) {
            .header {
                flex-direction: column;
            }

            .info-grid {
                grid-template-columns: 1fr;
            }

            .actions {
                flex-direction: column;
            }

            .btn {
                width: 100%;
            }

            .total-content {
                width: 100%;
            }
        }

        /* =========================================================
        DARK MODE - DETAIL LAPORAN PENYERAHAN
        ========================================================= */

        /* Background halaman */
        html.dark-mode body {
            background: #0b1b17;
            color: #e2e8f0;
        }

        /* Header halaman */
        html.dark-mode .header h1 {
            color: #f1f5f9;
        }

        html.dark-mode .header p {
            color: #a8bbb3;
        }

        /* Card */
        html.dark-mode .card {
            background: #132a25;
            border: 1px solid #29443d;
            box-shadow: 0 3px 12px rgba(0, 0, 0, 0.15);
        }

        /* Judul card */
        html.dark-mode .card-title {
            color: #f1f5f9;
        }

        /* Informasi laporan */
        html.dark-mode .info-label {
            color: #9fb5ac;
        }

        html.dark-mode .info-value {
            color: #e2e8f0;
        }

        /* Status laporan */
        html.dark-mode .status-draft {
            color: #fcd34d;
            background: #493817;
        }

        html.dark-mode .status-siap {
            color: #93c5fd;
            background: #193b5b;
        }

        html.dark-mode .status-selesai {
            color: #86efac;
            background: #16432e;
        }

        /* Tabel */
        html.dark-mode thead {
            background: #1b352e;
        }

        html.dark-mode th {
            color: #c5d8d0;
            border-bottom-color: #355248;
        }

        html.dark-mode td {
            color: #d5e3dc;
            border-bottom-color: #29443d;
        }

        html.dark-mode tbody tr:last-child td {
            border-bottom: none;
        }

        /* Nominal */
        html.dark-mode .nominal {
            color: #6ee7b7;
        }

        /* Kotak total */
        html.dark-mode .total-content {
            background: #1b352e;
            border: 1px solid #355248;
        }

        html.dark-mode .total-row {
            color: #d5e3dc;
        }

        html.dark-mode .total-row strong {
            color: #f1f5f9;
        }

        html.dark-mode .total-row:last-child {
            color: #6ee7b7;
            border-top-color: #456458;
        }

        /* Tombol kembali */
        html.dark-mode .btn-back {
            color: #d5e3dc;
            background: #1b352e;
            border-color: #456458;
        }

        html.dark-mode .btn-back:hover {
            background: #285044;
        }

        /* Tombol edit */
        html.dark-mode .btn-edit {
            color: #ffffff;
            background: #176b57;
        }

        html.dark-mode .btn-edit:hover {
            background: #21866d;
        }

        /* Tombol export Excel */
        html.dark-mode .btn-excel {
            color: #6ee7b7;
            background: #132a25;
            border-color: #21866d;
        }

        html.dark-mode .btn-excel:hover {
            background: #1b4035;
        }

        /* Tombol cetak */
        html.dark-mode .btn-print {
            color: #93c5fd;
            background: #132a25;
            border-color: #3975a8;
        }

        html.dark-mode .btn-print:hover {
            background: #1b354b;
        }

        /* Tombol siap diserahkan */
        html.dark-mode .btn-ready {
            color: #ffffff;
            background: #245f91;
        }

        html.dark-mode .btn-ready:hover {
            background: #3078b0;
        }

        /* Tombol sudah diserahkan */
        html.dark-mode .btn-done {
            color: #ffffff;
            background: #176b45;
        }

        html.dark-mode .btn-done:hover {
            background: #21865a;
        }

        /* Tombol hapus */
        html.dark-mode .btn-delete {
            color: #fca5a5;
            background: #132a25;
            border-color: #8f3939;
        }

        html.dark-mode .btn-delete:hover {
            background: #482323;
        }

        /* Alert sukses */
        html.dark-mode .alert {
            color: #86efac;
            background: #16432e;
            border: 1px solid #286344;
        }

        /* Form tombol aksi */
        .actions form {
            display: inline-flex;
            margin: 0;
        }

        /* Responsif tombol aksi */
        @media (max-width: 650px) {
            .actions form {
                width: 100%;
            }

            .actions form .btn {
                width: 100%;
            }
        }

        /* =====================================================
        DELETE MODAL - DETAIL LAPORAN
        ===================================================== */

        .modal {
            display: none;
            position: fixed;
            inset: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            z-index: 2000;
            overflow-y: auto;
            padding: 40px 20px;
        }

        .modal.active {
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .modal-content {
            background-color: white;
            border-radius: 12px;
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.2);
            width: 100%;
            max-width: 420px;
            padding: 24px;
            position: relative;
            animation: slideUp 0.25s ease-out;
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .delete-modal-content {
            text-align: center;
        }

        .delete-icon {
            width: 56px;
            height: 56px;
            background-color: #fee2e2;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 16px;
        }

        .delete-icon i {
            font-size: 26px;
            color: #dc2626;
        }

        .delete-title {
            font-size: 17px;
            font-weight: 600;
            color: #111827;
            margin: 0 0 8px;
        }

        .delete-message {
            font-size: 14px;
            color: #6b7280;
            margin: 0 0 20px;
            line-height: 1.6;
        }

        .delete-message strong {
            color: #111827;
        }

        .modal-actions {
            display: flex;
            gap: 10px;
            margin-top: 20px;
        }

        .modal-actions .btn {
            flex: 1;
            padding: 10px 16px;
            border-radius: 8px;
            font-weight: 600;
            border: none;
            cursor: pointer;
            font-size: 14px;
            font-family: inherit;
        }

        .btn-cancel {
            background-color: #f3f4f6;
            color: #374151;
        }

        .btn-cancel:hover {
            background-color: #e5e7eb;
        }

        .btn-danger {
            background-color: #dc2626;
            color: white;
        }

        .btn-danger:hover {
            background-color: #b91c1c;
        }

        /* DARK MODE */
        html.dark-mode .modal-content {
            background: #142421;
            border: 1px solid #29443d;
        }

        html.dark-mode .delete-title,
        html.dark-mode .delete-message strong {
            color: #eef6f4;
        }

        html.dark-mode .delete-message {
            color: #a9bdb7;
        }

        html.dark-mode .delete-icon {
            background: #482323;
        }

        html.dark-mode .delete-icon i {
            color: #f87171;
        }

        html.dark-mode .btn-cancel {
            background: #263a35;
            color: #e4efec;
        }

        html.dark-mode .btn-cancel:hover {
            background: #344e46;
        }

        html.dark-mode .btn-danger {
            background: #dc2626;
            color: white;
        }

        html.dark-mode .btn-danger:hover {
            background: #b91c1c;
        }

        /* =====================================================
        MODAL SIAP DISERAHKAN
        ===================================================== */

        .siap-modal-content {
            text-align: center;
        }

        .siap-icon {
            width: 56px;
            height: 56px;
            background: #dbeafe;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 16px;
        }

        .siap-icon i {
            font-size: 26px;
            color: #2563eb;
        }

        .siap-title {
            font-size: 17px;
            font-weight: 600;
            color: #111827;
            margin: 0 0 8px;
        }

        .siap-message {
            font-size: 14px;
            color: #6b7280;
            margin: 0 0 20px;
            line-height: 1.6;
        }

        .siap-message strong {
            color: #111827;
        }

        .btn-confirm-ready {
            background: #23619a;
            color: white;
        }

        .btn-confirm-ready:hover {
            background: #1d4f7d;
        }

        /* DARK MODE */
        html.dark-mode .siap-icon {
            background: #193b5b;
        }

        html.dark-mode .siap-icon i {
            color: #93c5fd;
        }

        html.dark-mode .siap-title,
        html.dark-mode .siap-message strong {
            color: #eef6f4;
        }

        html.dark-mode .siap-message {
            color: #a9bdb7;
        }

        html.dark-mode .btn-confirm-ready {
            background: #245f91;
            color: white;
        }

        html.dark-mode .btn-confirm-ready:hover {
            background: #3078b0;
        }

        /* =====================================================
        MODAL SUDAH DISERAHKAN
        ===================================================== */

        .sudah-modal-content {
            text-align: center;
        }

        .sudah-icon {
            width: 56px;
            height: 56px;
            background: #dcfce7;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 16px;
        }

        .sudah-icon i {
            font-size: 26px;
            color: #16a34a;
        }

        .sudah-title {
            font-size: 17px;
            font-weight: 600;
            color: #111827;
            margin: 0 0 8px;
        }

        .sudah-message {
            font-size: 14px;
            color: #6b7280;
            margin: 0 0 20px;
            line-height: 1.6;
        }

        .sudah-message strong {
            color: #111827;
        }

        .btn-confirm-done {
            background: #167346;
            color: white;
        }

        .btn-confirm-done:hover {
            background: #125c38;
        }

        /* DARK MODE */
        html.dark-mode .sudah-icon {
            background: #16432e;
        }

        html.dark-mode .sudah-icon i {
            color: #86efac;
        }

        html.dark-mode .sudah-title,
        html.dark-mode .sudah-message strong {
            color: #eef6f4;
        }

        html.dark-mode .sudah-message {
            color: #a9bdb7;
        }

        html.dark-mode .btn-confirm-done {
            background: #176b45;
            color: white;
        }

        html.dark-mode .btn-confirm-done:hover {
            background: #21865a;
        }
    </style>
</head>

<body>

    @include('layouts.sidebar-admin')

    <main class="main">

        <div class="header">
            <div>
                <h1>Detail Laporan Penyerahan</h1>
                <p>Rincian stok sampah untuk Bank Sampah Induk.</p>
            </div>
        </div>

        <div class="container">

            @if(session('success'))
                <div class="alert">
                    <i class="fa-solid fa-circle-check"></i>
                    {{ session('success') }}
                </div>
            @endif


            {{-- INFORMASI LAPORAN --}}
            <div class="card">

                <h2 class="card-title">
                    Informasi Laporan
                </h2>

                <div class="info-grid">

                    <div>
                        <div class="info-label">Nomor Laporan</div>
                        <div class="info-value">
                            #{{ str_pad($nomorLaporan, 2, '0', STR_PAD_LEFT) }}
                        </div>
                    </div>

                    <div>
                        <div class="info-label">Tanggal Pendataan</div>
                        <div class="info-value">
                            {{ $laporan->tanggal_laporan->format('d/m/Y') }}
                        </div>
                    </div>

                    <div>
                        <div class="info-label">Status</div>

                        <div class="info-value">

                            @if($laporan->status === 'draft')
                                <span class="status status-draft">Draft</span>

                            @elseif($laporan->status === 'siap_diserahkan')
                                <span class="status status-siap">Siap Diserahkan</span>

                            @else
                                <span class="status status-selesai">Sudah Diserahkan</span>
                            @endif

                        </div>
                    </div>

                </div>

            </div>


            {{-- RINCIAN SAMPAH --}}
            <div class="card">

                <h2 class="card-title">
                    Rincian Stok Sampah
                </h2>

                <div class="table-wrapper">

                    <table>

                        <thead>
                            <tr>
                                <th>No.</th>
                                <th>Jenis Sampah</th>
                                <th>Berat Otomatis (Kg)</th>
                                <th>Berat Final (Kg)</th>
                                <th>Harga BSI / Kg</th>
                                <th>Subtotal</th>
                            </tr>
                        </thead>

                        <tbody>

                            @forelse($laporan->detailLaporan as $index => $detail)

                                <tr>

                                    <td>{{ $index + 1 }}</td>

                                    <td>
                                        {{ $detail->jenisSampah->nama_sampah ?? '-' }}
                                    </td>

                                    <td>
                                        {{ number_format($detail->berat_otomatis, 3, ',', '.') }}
                                    </td>

                                    <td>
                                        {{ rtrim(rtrim(number_format($detail->berat_kg, 3, ',', '.'), '0'), ',') }}
                                    </td>

                                    <td>
                                        Rp {{ number_format($detail->harga_per_kg, 0, ',', '.') }}
                                    </td>

                                    <td class="nominal">
                                        Rp {{ number_format($detail->subtotal, 0, ',', '.') }}
                                    </td>

                                </tr>

                            @empty

                                <tr>
                                    <td colspan="6" style="text-align:center;">
                                        Belum ada rincian sampah.
                                    </td>
                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>


                {{-- TOTAL --}}
                <div class="total-box">

                    <div class="total-content">

                        <div class="total-row">
                            <span>Total Berat</span>

                            <strong>
                                {{ rtrim(rtrim(number_format($totalBerat, 3, ',', '.'), '0'), ',') }} Kg
                            </strong>
                        </div>

                        <div class="total-row">
                            <span>Total Nominal</span>

                            <strong>
                                Rp {{ number_format($totalNominal, 0, ',', '.') }}
                            </strong>
                        </div>

                    </div>

                </div>

            </div>


            {{-- AKSI --}}
            <div class="card">

                <div class="actions">

                    <a href="{{ route('admin.laporan') }}" class="btn btn-back">
                        <i class="fa-solid fa-arrow-left"></i>
                        Kembali
                    </a>

                    @if($laporan->status === 'draft')

                        <a
                            href="{{ route('admin.laporan.edit', $laporan->id_laporan) }}"
                            class="btn btn-edit"
                        >
                            <i class="fa-solid fa-pen"></i>
                            Edit
                        </a>

                        <form
                            id="formHapusLaporan"
                            action="{{ route('admin.laporan.destroy', $laporan->id_laporan) }}"
                            method="POST"
                        >
                            @csrf
                            @method('DELETE')

                            <button
                                type="button"
                                class="btn btn-delete"
                                onclick="konfirmasiHapusLaporan()"
                            >
                                <i class="fa-solid fa-trash"></i>
                                Hapus
                            </button>
                        </form>

                        <form
                            id="formSiapDiserahkan"
                            action="{{ route('admin.laporan.status', $laporan->id_laporan) }}"
                            method="POST"
                        >
                            @csrf
                            @method('PATCH')

                            <input
                                type="hidden"
                                name="status"
                                value="siap_diserahkan"
                            >

                            <button
                                type="button"
                                class="btn btn-ready"
                                onclick="konfirmasiSiapDiserahkan()"
                            >
                                <i class="fa-solid fa-box"></i>
                                Siap Diserahkan
                            </button>
                        </form>

                    @elseif($laporan->status === 'siap_diserahkan')

                        <form
                            id="formSudahDiserahkan"
                            action="{{ route('admin.laporan.status', $laporan->id_laporan) }}"
                            method="POST"
                        >
                            @csrf
                            @method('PATCH')

                            <input
                                type="hidden"
                                name="status"
                                value="sudah_diserahkan"
                            >

                            <button
                                type="button"
                                class="btn btn-done"
                                onclick="konfirmasiSudahDiserahkan()"
                            >
                                <i class="fa-solid fa-circle-check"></i>
                                Sudah Diserahkan
                            </button>
                        </form>

                    @endif

                    <a
                        href="{{ route('admin.laporan.export.excel', $laporan->id_laporan) }}"
                        class="btn btn-excel"
                    >
                        <i class="fa-solid fa-file-excel"></i>
                        Export Excel
                    </a>

                    <a
                        href="{{ route('admin.laporan.print', $laporan->id_laporan) }}"
                        target="_blank"
                        class="btn btn-print"
                    >
                        <i class="fa-solid fa-print"></i>
                        Cetak
                    </a>

                </div>

            </div>

        </div>

    </main>
    <!-- DELETE MODAL LAPORAN -->
    <div id="deleteLaporanModal" class="modal">

        <div class="modal-content delete-modal-content">

            <div class="delete-icon">
                <i class="fa-solid fa-triangle-exclamation"></i>
            </div>

            <h3 class="delete-title">
                Hapus Laporan
            </h3>

            <p class="delete-message">
                Apakah Anda yakin ingin menghapus
                <strong>Laporan #{{ str_pad($nomorLaporan, 2, '0', STR_PAD_LEFT) }}</strong>
                Tindakan ini tidak dapat dibatalkan.
            </p>

            <div class="modal-actions">

                <button
                    type="button"
                    class="btn btn-cancel"
                    onclick="tutupPopupHapus()"
                >
                    Batal
                </button>

                <button
                    type="button"
                    class="btn btn-danger"
                    onclick="prosesHapusLaporan()"
                >
                    Ya, Hapus
                </button>

            </div>

        </div>
    </div>

    <!-- MODAL SIAP DISERAHKAN -->
    <div id="siapDiserahkanModal" class="modal">

        <div class="modal-content siap-modal-content">

            <div class="siap-icon">
                <i class="fa-solid fa-box"></i>
            </div>

            <h3 class="siap-title">
                Siap Diserahkan
            </h3>

            <p class="siap-message">
                Apakah Anda yakin ingin mengubah
                <strong>Laporan #{{ str_pad($nomorLaporan, 2, '0', STR_PAD_LEFT) }}</strong>
                menjadi siap diserahkan?
                <br><br>
                Laporan akan dikunci dan setoran yang memenuhi syarat akan dialokasikan.
            </p>

            <div class="modal-actions">

                <button
                    type="button"
                    class="btn btn-cancel"
                    onclick="tutupPopupSiapDiserahkan()"
                >
                    Batal
                </button>

                <button
                    type="button"
                    class="btn btn-confirm-ready"
                    onclick="prosesSiapDiserahkan()"
                >
                    Ya, Lanjutkan
                </button>

            </div>

        </div>

    </div>

    <!-- MODAL SUDAH DISERAHKAN -->
    <div id="sudahDiserahkanModal" class="modal">

        <div class="modal-content sudah-modal-content">

            <div class="sudah-icon">
                <i class="fa-solid fa-circle-check"></i>
            </div>

            <h3 class="sudah-title">
                Konfirmasi Penyerahan
            </h3>

            <p class="sudah-message">
                Apakah Anda yakin bahwa
                <strong>Laporan #{{ str_pad($nomorLaporan, 2, '0', STR_PAD_LEFT) }}</strong>
                benar-benar sudah diserahkan ke Bank Sampah Induk?
                <br><br>
                Setelah dikonfirmasi, status laporan akan berubah menjadi
                <strong>Sudah Diserahkan</strong>.
            </p>

            <div class="modal-actions">

                <button
                    type="button"
                    class="btn btn-cancel"
                    onclick="tutupPopupSudahDiserahkan()"
                >
                    Batal
                </button>

                <button
                    type="button"
                    class="btn btn-confirm-done"
                    onclick="prosesSudahDiserahkan()"
                >
                    Ya, Sudah Diserahkan
                </button>

            </div>

        </div>

    </div>
    <script>
        function konfirmasiHapusLaporan() {
            document
                .getElementById('deleteLaporanModal')
                .classList.add('active');
        }

        function tutupPopupHapus() {
            document
                .getElementById('deleteLaporanModal')
                .classList.remove('active');
        }

        function prosesHapusLaporan() {
            document
                .getElementById('formHapusLaporan')
                .submit();
        }

        window.addEventListener('click', function(event) {
            const modalHapus = document.getElementById('deleteLaporanModal');
            const modalSiap = document.getElementById('siapDiserahkanModal');
            const modalSudah = document.getElementById('sudahDiserahkanModal');

            if (event.target === modalHapus) {
                tutupPopupHapus();
            }

            if (event.target === modalSiap) {
                tutupPopupSiapDiserahkan();
            }

            if (event.target === modalSudah) {
                tutupPopupSudahDiserahkan();
            }
        });

        function konfirmasiSiapDiserahkan() {
            document
                .getElementById('siapDiserahkanModal')
                .classList.add('active');
        }

        function tutupPopupSiapDiserahkan() {
            document
                .getElementById('siapDiserahkanModal')
                .classList.remove('active');
        }

        function prosesSiapDiserahkan() {
            document
                .getElementById('formSiapDiserahkan')
                .submit();
        }

        function konfirmasiSudahDiserahkan() {
            document
                .getElementById('sudahDiserahkanModal')
                .classList.add('active');
        }

        function tutupPopupSudahDiserahkan() {
            document
                .getElementById('sudahDiserahkanModal')
                .classList.remove('active');
        }

        function prosesSudahDiserahkan() {
            document
                .getElementById('formSudahDiserahkan')
                .submit();
        }
    </script>
</body>
</html>