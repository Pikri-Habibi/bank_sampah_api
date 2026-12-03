
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Laporan Penyerahan BSI - SIRAYA</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 30px;
            color: #222;
            font-family: Arial, Helvetica, sans-serif;
            font-size: 12px;
        }

        .print-container {
            max-width: 900px;
            margin: auto;
        }

        .header {
            text-align: center;
            padding-bottom: 18px;
            margin-bottom: 22px;
            border-bottom: 2px solid #222;
        }

        .header h2 {
            margin: 0 0 6px;
            font-size: 20px;
        }

        .header p {
            margin: 0;
            font-size: 12px;
        }

        .info {
            margin-bottom: 22px;
            line-height: 1.8;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            padding: 10px 8px;
            border: 1px solid #777;
            text-align: left;
        }

        th {
            background: #eeeeee;
            text-align: center;
        }

        .number {
            text-align: right;
        }

        .total {
            margin-top: 20px;
            width: 350px;
            margin-left: auto;
        }

        .total td {
            border: none;
            padding: 6px 8px;
        }

        .total tr:last-child {
            border-top: 1px solid #333;
            font-weight: bold;
        }

        .signature {
            width: 100%;
            margin-top: 65px;
            border-collapse: collapse;
            table-layout: fixed;
        }

        .signature td {
            width: 50%;
            text-align: center;
            vertical-align: top;
            padding: 0;
        }

        .signature .space {
            height: 65px;
        }

        .signature div {
            width: 220px;
        }

        .signature .space {
            height: 65px;
        }

        .print-actions {
            margin-bottom: 25px;
            text-align: right;
        }

        .print-actions button {
            padding: 10px 18px;
            border: none;
            border-radius: 6px;
            background: #123d36;
            color: white;
            cursor: pointer;
        }

        @media print {
            body {
                padding: 0;
            }

            .print-actions {
                display: none;
            }
        }
    </style>
</head>

<body>

<div class="print-container">

    <div class="print-actions">
        <button onclick="window.print()">
            Cetak Laporan
        </button>
    </div>

    <div class="header">
        <h2>BANK SAMPAH GRIYA AYU</h2>
        <p>LAPORAN PENYERAHAN KE BANK SAMPAH INDUK</p>
    </div>

    <div class="info">
        <strong>Nomor Laporan:</strong>
        {{ $laporan->nomor_laporan }}
        <br>

        <strong>Tanggal Pendataan:</strong>
        {{ $laporan->tanggal_laporan->format('d/m/Y') }}
        <br>

        <strong>Status:</strong>
        {{ str_replace('_', ' ', ucfirst($laporan->status)) }}
    </div>

    <table>
        <thead>
            <tr>
                <th>No.</th>
                <th>Jenis Sampah</th>
                <th>Berat Otomatis (Kg)</th>
                <th>Berat Final (Kg)</th>
                <th>Harga BSI/Kg</th>
                <th>Subtotal</th>
            </tr>
        </thead>

        <tbody>
            @foreach($laporan->detailLaporan as $index => $detail)
                <tr>
                    <td style="text-align:center;">
                        {{ $index + 1 }}
                    </td>

                    <td>
                        {{ $detail->jenisSampah->nama_sampah ?? '-' }}
                    </td>

                    <td class="number">
                        {{ number_format($detail->berat_otomatis, 3, ',', '.') }}
                    </td>

                    <td class="number">
                        {{ number_format($detail->berat_kg, 3, ',', '.') }}
                    </td>

                    <td class="number">
                        Rp {{ number_format($detail->harga_per_kg, 0, ',', '.') }}
                    </td>

                    <td class="number">
                        Rp {{ number_format($detail->subtotal, 0, ',', '.') }}
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <table class="total">
        <tr>
            <td>Total Berat</td>
            <td class="number">
                <strong>
                    {{ number_format($totalBerat, 3, ',', '.') }} Kg
                </strong>
            </td>
        </tr>

        <tr>
            <td>Total Nominal</td>
            <td class="number">
                Rp {{ number_format($totalNominal, 0, ',', '.') }}
            </td>
        </tr>
    </table>

    <table class="signature">
        <tr>
            <td>
                <strong>TTD PENERIMA (MITRA BSI)</strong>
                <div class="space"></div>
                (................................)
            </td>

            <td>
                <strong>TTD KETUA</strong>
                <div class="space"></div>
                (................................)
            </td>
        </tr>
    </table>

</div>

</body>
</html>
