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
    </style>
</head>

<body>

    @include('layouts.sidebar-admin')

    <main class="main">

        <div class="container">

            <div class="header">
                <div>
                    <h1>Detail Laporan Penyerahan</h1>
                    <p>Rincian stok sampah untuk Bank Sampah Induk.</p>
                </div>
            </div>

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
                            #{{ $laporan->id_laporan }}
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
                                        {{ number_format($detail->berat_kg, 3, ',', '.') }}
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
                                {{ number_format($totalBerat, 3, ',', '.') }} Kg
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
                            action="{{ route('admin.laporan.destroy', $laporan->id_laporan) }}"
                            method="POST"
                            onsubmit="return confirm('Yakin ingin menghapus Draft laporan ini?')"
                        >
                            @csrf
                            @method('DELETE')

                            <button type="submit" class="btn btn-delete">
                                <i class="fa-solid fa-trash"></i>
                                Hapus
                            </button>
                        </form>

                        <form
                            action="{{ route('admin.laporan.status', $laporan->id_laporan) }}"
                            method="POST"
                            onsubmit="return confirm('Laporan akan dikunci dan setoran yang memenuhi syarat akan dialokasikan. Lanjutkan?')"
                        >
                            @csrf
                            @method('PATCH')

                            <input
                                type="hidden"
                                name="status"
                                value="siap_diserahkan"
                            >

                            <button type="submit" class="btn btn-ready">
                                <i class="fa-solid fa-box"></i>
                                Siap Diserahkan
                            </button>
                        </form>

                    @elseif($laporan->status === 'siap_diserahkan')

                        <form
                            action="{{ route('admin.laporan.status', $laporan->id_laporan) }}"
                            method="POST"
                            onsubmit="return confirm('Apakah sampah dalam laporan ini benar-benar sudah diserahkan ke Bank Sampah Induk?')"
                        >
                            @csrf
                            @method('PATCH')

                            <input
                                type="hidden"
                                name="status"
                                value="sudah_diserahkan"
                            >

                            <button type="submit" class="btn btn-done">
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

</body>
</html>