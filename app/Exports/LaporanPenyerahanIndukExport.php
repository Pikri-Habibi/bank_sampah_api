<?php

namespace App\Exports;

use App\Models\LaporanPenyerahanInduk;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class LaporanPenyerahanIndukExport implements FromCollection, WithHeadings
{
    protected $idLaporan;

    public function __construct($idLaporan)
    {
        $this->idLaporan = $idLaporan;
    }

    public function collection(): Collection
    {
        $laporan = LaporanPenyerahanInduk::with(['detailLaporan.jenisSampah'])
            ->findOrFail($this->idLaporan);

        $baris = $laporan->detailLaporan->map(function ($detail) use ($laporan) {
            return [
                'id_laporan' => $laporan->id_laporan,
                'tanggal' => $laporan->tanggal_laporan->format('d/m/Y'),
                'status' => $laporan->status,
                'jenis_sampah' => $detail->jenisSampah->nama_sampah ?? '-',
                'berat_otomatis' => (float) $detail->berat_otomatis,
                'berat_final' => (float) $detail->berat_kg,
                'harga_per_kg' => (float) $detail->harga_per_kg,
                'subtotal' => (float) $detail->subtotal,
            ];
        });

        $totalBerat = (float) $laporan->detailLaporan->sum('berat_kg');
        $totalNominal = (float) $laporan->detailLaporan->sum('subtotal');

        $baris->push([
            '',
            '',
            '',
            'TOTAL',
            '',
            $totalBerat,
            '',
            $totalNominal,
        ]);

        return $baris;
    }

    public function headings(): array
    {
        return [
            'ID Laporan',
            'Tanggal Pendataan',
            'Status',
            'Jenis Sampah',
            'Berat Otomatis (Kg)',
            'Berat Final (Kg)',
            'Harga BSI / Kg',
            'Subtotal',
        ];
    }
}