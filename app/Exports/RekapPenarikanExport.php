<?php

namespace App\Exports;

use App\Models\Penarikan;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class RekapPenarikanExport implements
    FromCollection,
    WithEvents,
    WithColumnWidths
{
    protected ?string $namaNasabah;
    protected ?string $tanggalMulai;
    protected ?string $tanggalAkhir;
    protected ?string $namaPetugas;

    public function __construct(
        ?string $namaNasabah = null,
        ?string $tanggalMulai = null,
        ?string $tanggalAkhir = null,
        ?string $namaPetugas = null
    ) {
        $this->namaNasabah = $namaNasabah;
        $this->tanggalMulai = $tanggalMulai;
        $this->tanggalAkhir = $tanggalAkhir;
        $this->namaPetugas = $namaPetugas;
    }

    public function collection(): Collection
    {
        $query = Penarikan::with(['nasabah.user', 'petugas'])
            ->where('status', 'approved')
            ->orderByDesc('created_at');

        if ($this->namaNasabah) {
            $nama = mb_strtolower(trim($this->namaNasabah));

            $query->whereHas('nasabah', function ($q) use ($nama) {
                $q->where(function ($subQuery) use ($nama) {
                    $subQuery->whereRaw(
                        'LOWER(nama_lengkap) LIKE ?',
                        ['%' . $nama . '%']
                    )->orWhereHas('user', function ($userQuery) use ($nama) {
                        $userQuery->whereRaw(
                            'LOWER(name) LIKE ?',
                            ['%' . $nama . '%']
                        );
                    });
                });
            });
        }

        if ($this->namaPetugas) {
            $nama = mb_strtolower(trim($this->namaPetugas));

            $query->whereHas('petugas', function ($q) use ($nama) {
                $q->whereRaw(
                    'LOWER(name) LIKE ?',
                    ['%' . $nama . '%']
                );
            });
        }

        if ($this->tanggalMulai) {
            $query->whereRaw(
                'COALESCE(penarikan.created_at, penarikan.tgl_pengajuan) >= ?',
                [$this->tanggalMulai . ' 00:00:00']
            );
        }

        if ($this->tanggalAkhir) {
            $query->whereRaw(
                'COALESCE(penarikan.created_at, penarikan.tgl_pengajuan) <= ?',
                [$this->tanggalAkhir . ' 23:59:59']
            );
        }

        return $query->get()->map(function ($penarikan, $index) {
            return [
                $index + 1,
                Carbon::parse(
                    $penarikan->created_at ?? $penarikan->tgl_pengajuan
                )->format('d/m/Y H:i'),
                $penarikan->nasabah?->nama_lengkap
                    ?? $penarikan->nasabah?->user?->name
                    ?? '-',
                $penarikan->petugas?->name ?? '-',
                (float) $penarikan->nominal,
                ucfirst($penarikan->status ?? 'pending'),
            ];
        });
    }

    public function columnWidths(): array
    {
        return [
            'A' => 8,
            'B' => 23,
            'C' => 28,
            'D' => 25,
            'E' => 27,
            'F' => 16,
        ];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();

                // Data dimulai dari baris 7
                $data = $this->collection()->values();
                $totalData = $data->count();

                // =====================================
                // JUDUL LAPORAN
                // =====================================

                $sheet->mergeCells('A1:F1');
                $sheet->setCellValue(
                    'A1',
                    'LAPORAN REKAPITULASI PENARIKAN SIRAYA'
                );

                $sheet->mergeCells('A2:F2');
                $sheet->setCellValue(
                    'A2',
                    'Sistem Manajemen Bank Sampah Griya Ayu'
                );

                // =====================================
                // INFORMASI FILTER
                // =====================================

                $sheet->mergeCells('A3:F3');
                $sheet->setCellValue(
                    'A3',
                    'Nama Nasabah: ' .
                    ($this->namaNasabah ?: 'Semua Nasabah')
                );

                $periode = 'Semua Periode';

                if ($this->tanggalMulai && $this->tanggalAkhir) {
                    $periode = Carbon::parse($this->tanggalMulai)
                        ->format('d/m/Y') . ' - ' .
                        Carbon::parse($this->tanggalAkhir)
                        ->format('d/m/Y');
                } elseif ($this->tanggalMulai) {
                    $periode = 'Mulai ' .
                        Carbon::parse($this->tanggalMulai)
                        ->format('d/m/Y');
                } elseif ($this->tanggalAkhir) {
                    $periode = 'Sampai ' .
                        Carbon::parse($this->tanggalAkhir)
                        ->format('d/m/Y');
                }

                $sheet->mergeCells('A4:F4');
                $sheet->setCellValue(
                    'A4',
                    'Periode: ' . $periode .
                    ' | Dicetak: ' . now()->format('d/m/Y H:i')
                );

                // =====================================
                // HEADER TABEL
                // =====================================

                $headers = [
                    'No',
                    'Tanggal Penarikan',
                    'Nama Nasabah',
                    'Petugas',
                    'Nominal Penarikan (Rp)',
                    'Status',
                ];

                foreach ($headers as $index => $header) {
                    $column = chr(65 + $index);
                    $sheet->setCellValue($column . '6', $header);
                }

                // =====================================
                // MASUKKAN DATA KE EXCEL
                // =====================================

                $row = 7;

                foreach ($data as $item) {
                    foreach (array_values($item) as $index => $value) {
                        $column = chr(65 + $index);
                        $sheet->setCellValue(
                            $column . $row,
                            $value
                        );
                    }

                    $row++;
                }

                $lastDataRow = 6 + $totalData;

                // =====================================
                // STYLE JUDUL
                // =====================================

                $sheet->getStyle('A1:F1')->applyFromArray([
                    'font' => [
                        'bold' => true,
                        'size' => 16,
                        'color' => ['rgb' => 'FFFFFF'],
                    ],
                    'fill' => [
                        'fillType' => Fill::FILL_SOLID,
                        'startColor' => ['rgb' => '145C48'],
                    ],
                    'alignment' => [
                        'horizontal' => Alignment::HORIZONTAL_CENTER,
                        'vertical' => Alignment::VERTICAL_CENTER,
                    ],
                ]);

                $sheet->getStyle('A2:F2')->applyFromArray([
                    'font' => [
                        'italic' => true,
                        'size' => 10,
                        'color' => ['rgb' => '64748B'],
                    ],
                    'alignment' => [
                        'horizontal' => Alignment::HORIZONTAL_CENTER,
                    ],
                ]);

                $sheet->getStyle('A3:F4')->applyFromArray([
                    'font' => [
                        'size' => 10,
                        'color' => ['rgb' => '334155'],
                    ],
                    'alignment' => [
                        'vertical' => Alignment::VERTICAL_CENTER,
                    ],
                ]);

                $sheet->getRowDimension(1)->setRowHeight(32);
                $sheet->getRowDimension(2)->setRowHeight(22);
                $sheet->getRowDimension(3)->setRowHeight(21);
                $sheet->getRowDimension(4)->setRowHeight(21);
                $sheet->getRowDimension(5)->setRowHeight(10);

                // =====================================
                // STYLE HEADER TABEL
                // =====================================

                $sheet->getStyle('A6:F6')->applyFromArray([
                    'font' => [
                        'bold' => true,
                        'color' => ['rgb' => 'FFFFFF'],
                        'size' => 10,
                    ],
                    'fill' => [
                        'fillType' => Fill::FILL_SOLID,
                        'startColor' => ['rgb' => '145C48'],
                    ],
                    'alignment' => [
                        'horizontal' => Alignment::HORIZONTAL_CENTER,
                        'vertical' => Alignment::VERTICAL_CENTER,
                        'wrapText' => true,
                    ],
                    'borders' => [
                        'allBorders' => [
                            'borderStyle' => Border::BORDER_THIN,
                            'color' => ['rgb' => 'FFFFFF'],
                        ],
                    ],
                ]);

                $sheet->getRowDimension(6)->setRowHeight(30);

                // =====================================
                // STYLE DATA
                // =====================================

                if ($totalData > 0) {
                    $sheet->getStyle("A7:F{$lastDataRow}")
                        ->applyFromArray([
                            'font' => [
                                'size' => 10,
                                'color' => ['rgb' => '334155'],
                            ],
                            'alignment' => [
                                'vertical' => Alignment::VERTICAL_CENTER,
                            ],
                            'borders' => [
                                'allBorders' => [
                                    'borderStyle' => Border::BORDER_THIN,
                                    'color' => ['rgb' => 'E2E8F0'],
                                ],
                            ],
                        ]);

                    $sheet->getStyle("A7:B{$lastDataRow}")
                        ->getAlignment()
                        ->setHorizontal(Alignment::HORIZONTAL_CENTER);

                    $sheet->getStyle("E7:E{$lastDataRow}")
                        ->getNumberFormat()
                        ->setFormatCode('"Rp" #,##0');

                    $sheet->getStyle("E7:E{$lastDataRow}")
                        ->getAlignment()
                        ->setHorizontal(Alignment::HORIZONTAL_RIGHT);

                    $sheet->getStyle("F7:F{$lastDataRow}")
                        ->getAlignment()
                        ->setHorizontal(Alignment::HORIZONTAL_CENTER);
                }

                // =====================================
                // TOTAL PENARIKAN
                // =====================================

                $totalRow = max(7, $lastDataRow + 1);

                $sheet->mergeCells("A{$totalRow}:D{$totalRow}");
                $sheet->setCellValue(
                    "A{$totalRow}",
                    'TOTAL SELURUH PENARIKAN'
                );

                if ($totalData > 0) {
                    $sheet->setCellValue(
                        "E{$totalRow}",
                        "=SUM(E7:E{$lastDataRow})"
                    );
                } else {
                    $sheet->setCellValue("E{$totalRow}", 0);
                }

                $sheet->setCellValue(
                    "F{$totalRow}",
                    $totalData . ' Transaksi'
                );

                $sheet->getStyle("A{$totalRow}:F{$totalRow}")
                    ->applyFromArray([
                        'font' => [
                            'bold' => true,
                            'color' => ['rgb' => 'FFFFFF'],
                            'size' => 10,
                        ],
                        'fill' => [
                            'fillType' => Fill::FILL_SOLID,
                            'startColor' => ['rgb' => '145C48'],
                        ],
                        'alignment' => [
                            'vertical' => Alignment::VERTICAL_CENTER,
                        ],
                    ]);

                $sheet->getStyle("A{$totalRow}")
                    ->getAlignment()
                    ->setHorizontal(Alignment::HORIZONTAL_RIGHT);

                $sheet->getStyle("E{$totalRow}")
                    ->getNumberFormat()
                    ->setFormatCode('"Rp" #,##0');

                $sheet->getStyle("E{$totalRow}")
                    ->getAlignment()
                    ->setHorizontal(Alignment::HORIZONTAL_RIGHT);

                $sheet->getStyle("F{$totalRow}")
                    ->getAlignment()
                    ->setHorizontal(Alignment::HORIZONTAL_CENTER);

                $sheet->getRowDimension($totalRow)->setRowHeight(25);

                // =====================================
                // PENGATURAN TAMPILAN
                // =====================================

                $sheet->freezePane('A7');

                $sheet->setAutoFilter(
                    'A6:F' . max(6, $lastDataRow)
                );

                $sheet->getPageSetup()->setOrientation(
                    \PhpOffice\PhpSpreadsheet\Worksheet\PageSetup::ORIENTATION_LANDSCAPE
                );

                $sheet->getPageSetup()->setFitToWidth(1);
                $sheet->getPageSetup()->setFitToHeight(0);
                $sheet->getPageSetup()->setFitToPage(true);
            },
        ];
    }
}
