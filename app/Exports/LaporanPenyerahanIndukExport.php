<?php

namespace App\Exports;

use App\Models\LaporanPenyerahanInduk;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Events\AfterSheet;

class LaporanPenyerahanIndukExport implements FromCollection, WithHeadings, WithEvents, WithColumnWidths
{
    protected $idLaporan;

    public function __construct($idLaporan)
    {
        $this->idLaporan = $idLaporan;
    }

    protected function getLaporan(): LaporanPenyerahanInduk
    {
        return LaporanPenyerahanInduk::with(['detailLaporan.jenisSampah'])
            ->findOrFail($this->idLaporan);
    }

    public function collection(): Collection
    {
        $laporan = $this->getLaporan();

        $baris = $laporan->detailLaporan->map(function ($detail) use ($laporan) {
            return [
                'id_laporan' => $laporan->nomor_laporan,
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
            'id_laporan' => '',
            'tanggal' => '',
            'status' => '',
            'jenis_sampah' => 'TOTAL',
            'berat_otomatis' => '',
            'berat_final' => $totalBerat,
            'harga_per_kg' => '',
            'subtotal' => $totalNominal,
        ]);

        return $baris;
    }

    public function headings(): array
    {
        return [
            'Nomor Laporan',
            'Tanggal Pendataan',
            'Status',
            'Jenis Sampah',
            'Berat Otomatis (Kg)',
            'Berat Final (Kg)',
            'Harga BSI / Kg',
            'Subtotal',
        ];
    }

    public function columnWidths(): array
    {
        return [
            'A' => 30,
            'B' => 20,
            'C' => 22,
            'D' => 25,
            'E' => 22,
            'F' => 20,
            'G' => 22,
            'H' => 22,
        ];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {

                $sheet = $event->sheet->getDelegate();

                $laporan = $this->getLaporan();

                $jumlahDetail = $laporan->detailLaporan->count();

                // Pindahkan tabel ke bawah untuk menyediakan ruang header.
                $sheet->insertNewRowBefore(1, 4);

                // =====================================
                // IDENTITAS DAN JUDUL LAPORAN
                // =====================================

                $sheet->mergeCells('A1:H1');
                $sheet->setCellValue('A1', 'SIRAYA | BANK SAMPAH GRIYA AYU');

                $sheet->mergeCells('A2:H2');
                $sheet->setCellValue(
                    'A2',
                    'LAPORAN PENYERAHAN SAMPAH KE BANK SAMPAH INDUK'
                );

                $sheet->mergeCells('A3:B3');
                $sheet->setCellValue('A3', 'NOMOR LAPORAN');

                $sheet->mergeCells('C3:D3');
                $sheet->setCellValue('C3', $laporan->nomor_laporan);

                $sheet->mergeCells('E3:F3');
                $sheet->setCellValue('E3', 'TANGGAL');

                $sheet->mergeCells('G3:H3');
                $sheet->setCellValue(
                    'G3',
                    $laporan->tanggal_laporan->format('d/m/Y')
                );

                $sheet->mergeCells('A4:B4');
                $sheet->setCellValue('A4', 'STATUS');

                $sheet->mergeCells('C4:H4');
                $sheet->setCellValue('C4', strtoupper($laporan->status));

                // =====================================
                // JUDUL
                // =====================================

                $sheet->getStyle('A1:H1')->applyFromArray([
                    'font' => [
                        'bold' => true,
                        'size' => 16,
                        'color' => ['rgb' => 'FFFFFF'],
                    ],
                    'fill' => [
                        'fillType' => 'solid',
                        'startColor' => ['rgb' => '145C48'],
                    ],
                    'alignment' => [
                        'horizontal' => 'center',
                        'vertical' => 'center',
                    ],
                ]);

                $sheet->getStyle('A2:H2')->applyFromArray([
                    'font' => [
                        'bold' => true,
                        'size' => 12,
                        'color' => ['rgb' => '145C48'],
                    ],
                    'alignment' => [
                        'horizontal' => 'center',
                        'vertical' => 'center',
                    ],
                ]);

                // =====================================
                // INFORMASI LAPORAN
                // =====================================

                $sheet->getStyle('A3:H4')->applyFromArray([
                    'font' => [
                        'size' => 10,
                        'color' => ['rgb' => '334155'],
                    ],
                    'alignment' => [
                        'vertical' => 'center',
                    ],
                    'borders' => [
                        'allBorders' => [
                            'borderStyle' => 'thin',
                            'color' => ['rgb' => 'D1D5DB'],
                        ],
                    ],
                ]);

                $sheet->getStyle('A3:B4')->applyFromArray([
                    'font' => [
                        'bold' => true,
                        'color' => ['rgb' => '145C48'],
                    ],
                ]);

                $sheet->getStyle('E3:F3')->applyFromArray([
                    'font' => [
                        'bold' => true,
                        'color' => ['rgb' => '145C48'],
                    ],
                ]);

                // =====================================
                // HEADER TABEL
                // =====================================

                $sheet->getStyle('A5:H5')->applyFromArray([
                    'font' => [
                        'bold' => true,
                        'color' => ['rgb' => 'FFFFFF'],
                        'size' => 10,
                    ],
                    'fill' => [
                        'fillType' => 'solid',
                        'startColor' => ['rgb' => '145C48'],
                    ],
                    'alignment' => [
                        'horizontal' => 'center',
                        'vertical' => 'center',
                        'wrapText' => true,
                    ],
                    'borders' => [
                        'allBorders' => [
                            'borderStyle' => 'thin',
                            'color' => ['rgb' => '145C48'],
                        ],
                    ],
                ]);

                // =====================================
                // ISI TABEL
                // =====================================

                $barisAwal = 6;
                $barisAkhir = 5 + $jumlahDetail;
                $barisTotal = $barisAkhir + 1;

                if ($jumlahDetail > 0) {

                    $sheet->getStyle("A{$barisAwal}:H{$barisAkhir}")
                        ->applyFromArray([
                            'font' => [
                                'size' => 10,
                                'color' => ['rgb' => '334155'],
                            ],
                            'alignment' => [
                                'vertical' => 'center',
                            ],
                            'borders' => [
                                'allBorders' => [
                                    'borderStyle' => 'thin',
                                    'color' => ['rgb' => 'D1D5DB'],
                                ],
                            ],
                        ]);

                    // Warna selang-seling untuk mempermudah pembacaan.
                    for ($row = $barisAwal; $row <= $barisAkhir; $row++) {
                        if (($row - $barisAwal) % 2 === 1) {
                            $sheet->getStyle("A{$row}:H{$row}")
                                ->getFill()
                                ->setFillType('solid');

                            $sheet->getStyle("A{$row}:H{$row}")
                                ->getFill()
                                ->getStartColor()
                                ->setRGB('F0F7F4');
                        }
                    }
                }

                // =====================================
                // FORMAT ANGKA
                // =====================================

                $sheet->getStyle("E{$barisAwal}:F{$barisTotal}")
                    ->getNumberFormat()
                    ->setFormatCode('#,##0.000');

                $sheet->getStyle("G{$barisAwal}:H{$barisTotal}")
                    ->getNumberFormat()
                    ->setFormatCode('"Rp" #,##0');

                $sheet->getStyle("E{$barisAwal}:H{$barisTotal}")
                    ->getAlignment()
                    ->setHorizontal('right');

                // =====================================
                // BARIS TOTAL
                // =====================================

                $sheet->getStyle("A{$barisTotal}:H{$barisTotal}")
                    ->applyFromArray([
                        'font' => [
                            'bold' => true,
                            'color' => ['rgb' => 'FFFFFF'],
                            'size' => 10,
                        ],
                        'fill' => [
                            'fillType' => 'solid',
                            'startColor' => ['rgb' => '145C48'],
                        ],
                        'alignment' => [
                            'vertical' => 'center',
                        ],
                        'borders' => [
                            'allBorders' => [
                                'borderStyle' => 'thin',
                                'color' => ['rgb' => '145C48'],
                            ],
                        ],
                    ]);

                // =====================================
                // UKURAN BARIS
                // =====================================

                $sheet->getRowDimension(1)->setRowHeight(30);
                $sheet->getRowDimension(2)->setRowHeight(25);
                $sheet->getRowDimension(3)->setRowHeight(23);
                $sheet->getRowDimension(4)->setRowHeight(23);
                $sheet->getRowDimension(5)->setRowHeight(35);

                for ($row = $barisAwal; $row <= $barisTotal; $row++) {
                    $sheet->getRowDimension($row)->setRowHeight(23);
                }

                // =====================================
                // PENGATURAN CETAK
                // =====================================

                $sheet->freezePane('A6');

                if ($jumlahDetail > 0) {
                    $sheet->setAutoFilter("A5:H{$barisAkhir}");
                }

                $sheet->getPageSetup()
                    ->setOrientation(
                        \PhpOffice\PhpSpreadsheet\Worksheet\PageSetup::ORIENTATION_LANDSCAPE
                    );

                $sheet->getPageSetup()
                    ->setPaperSize(
                        \PhpOffice\PhpSpreadsheet\Worksheet\PageSetup::PAPERSIZE_A4
                    );

                $sheet->getPageSetup()->setFitToWidth(1);
                $sheet->getPageSetup()->setFitToHeight(0);
                $sheet->getPageSetup()->setFitToPage(true);

                $sheet->getPageMargins()->setTop(0.5);
                $sheet->getPageMargins()->setBottom(0.5);
                $sheet->getPageMargins()->setLeft(0.3);
                $sheet->getPageMargins()->setRight(0.3);
            },
        ];
    }
}
