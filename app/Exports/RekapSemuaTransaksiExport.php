<?php

namespace App\Exports;

use App\Models\Setoran;
use App\Models\Penarikan;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class RekapSemuaTransaksiExport implements FromCollection, WithHeadings, WithEvents
{
    public function __construct(
        protected ?string $namaNasabah = null,
        protected ?string $tanggalMulai = null,
        protected ?string $tanggalAkhir = null,
        protected ?string $namaPetugas = null
    ) {}

    public function collection(): Collection
    {
        $hasil = collect();

        // DATA SETORAN
        $setoran = Setoran::with([
            'nasabah.user',
            'petugas.user',
            'detailSetoran.jenisSampah',
        ]);

        $this->terapkanFilter($setoran, 'setoran');

        foreach ($setoran->get() as $item) {
            $detail = $item->detailSetoran ?? collect();

            $waktu = $item->created_at ?? $item->tgl_setoran;

            $hasil->push([
                '_waktu' => $waktu
                    ? Carbon::parse($waktu)->timestamp
                    : 0,

                'jenis' => 'Setoran',

                'waktu' => $waktu
                    ? Carbon::parse($waktu)->format('d/m/Y H:i')
                    : '-',

                'nasabah' => $item->nasabah?->nama_lengkap
                    ?? $item->nasabah?->user?->name
                    ?? '-',

                'petugas' => $item->petugas?->nama_lengkap
                    ?? $item->petugas?->user?->name
                    ?? '-',

                'sampah' => $detail
                    ->pluck('jenisSampah.nama_sampah')
                    ->filter()
                    ->unique()
                    ->implode(', ') ?: '-',

                'berat' => $detail->sum(
                    fn ($d) => (float) $d->total_berat * 1000
                ),

                'nominal' => $detail->sum(
                    fn ($d) => (float) $d->total_berat
                        * 1000
                        * (float) $d->harga_per_gram
                ),

                'status' => ucfirst($item->status ?? 'approved'),
            ]);
        }

        // DATA PENARIKAN
        $penarikan = Penarikan::with([
            'nasabah.user',
            'petugas',
        ])->where('status', 'approved');

        $this->terapkanFilter($penarikan, 'penarikan');

        foreach ($penarikan->get() as $item) {
            $waktu = $item->created_at ?? $item->tgl_pengajuan;

            $hasil->push([
                '_waktu' => $waktu
                    ? Carbon::parse($waktu)->timestamp
                    : 0,

                'jenis' => 'Penarikan',

                'waktu' => $waktu
                    ? Carbon::parse($waktu)->format('d/m/Y H:i')
                    : '-',

                'nasabah' => $item->nasabah?->nama_lengkap
                    ?? $item->nasabah?->user?->name
                    ?? '-',

                'petugas' => $item->petugas?->name ?? '-',

                'sampah' => '-',

                'berat' => 0,

                'nominal' => (float) $item->nominal,

                'status' => ucfirst($item->status ?? 'approved'),
            ]);
        }

        return $hasil
            ->sortByDesc('_waktu')
            ->map(fn ($row) => [
                $row['jenis'],
                $row['waktu'],
                $row['nasabah'],
                $row['petugas'],
                $row['sampah'],
                $row['berat'],
                $row['nominal'],
                $row['status'],
            ])
            ->values();
    }

    // FILTER TRANSAKSI
    private function terapkanFilter($query, string $jenis): void
    {
        $nama = trim($this->namaNasabah ?? '');
        $petugas = trim($this->namaPetugas ?? '');

        // Filter nama nasabah
        if ($nama !== '') {
            $query->whereHas('nasabah', function ($q) use ($nama) {
                $q->where(function ($subQuery) use ($nama) {
                    $subQuery
                        ->where('nama_lengkap', 'like', '%' . $nama . '%')
                        ->orWhereHas('user', function ($userQuery) use ($nama) {
                            $userQuery->where(
                                'name',
                                'like',
                                '%' . $nama . '%'
                            );
                        });
                });
            });
        }

        // Filter nama petugas
        if ($petugas !== '') {
            if ($jenis === 'setoran') {
                $query->whereHas('petugas', function ($q) use ($petugas) {
                    $q->where(function ($subQuery) use ($petugas) {
                        $subQuery
                            ->where('nama_lengkap', 'like', '%' . $petugas . '%')
                            ->orWhereHas('user', function ($userQuery) use ($petugas) {
                                $userQuery->where(
                                    'name',
                                    'like',
                                    '%' . $petugas . '%'
                                );
                            });
                    });
                });
            } else {
                $query->whereHas('petugas', function ($q) use ($petugas) {
                    $q->where('name', 'like', '%' . $petugas . '%');
                });
            }
        }

        // Filter tanggal
        $table = $query->getModel()->getTable();

        $kolomTanggal = $jenis === 'setoran'
            ? "COALESCE({$table}.created_at, {$table}.tgl_setoran)"
            : "COALESCE({$table}.created_at, {$table}.tgl_pengajuan)";

        if ($this->tanggalMulai) {
            $query->whereRaw(
                "$kolomTanggal >= ?",
                [$this->tanggalMulai . ' 00:00:00']
            );
        }

        if ($this->tanggalAkhir) {
            $query->whereRaw(
                "$kolomTanggal <= ?",
                [$this->tanggalAkhir . ' 23:59:59']
            );
        }
    }

    // HEADER KOLOM
    public function headings(): array
    {
        return [
            'Jenis Transaksi',
            'Waktu Transaksi',
            'Nama Nasabah',
            'Nama Petugas',
            'Jenis Sampah',
            'Berat (Gram)',
            'Nominal (Rp)',
            'Status',
        ];
    }

    // DESAIN EXCEL
    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();

                $sheet->insertNewRowBefore(1, 4);

                $lastRow = $sheet->getHighestRow();

                // Judul
                $sheet->mergeCells('A1:H1');
                $sheet->setCellValue(
                    'A1',
                    'LAPORAN RIWAYAT TRANSAKSI SIRAYA'
                );

                // Informasi filter
                $sheet->mergeCells('A2:H2');
                $sheet->setCellValue(
                    'A2',
                    'Nama Nasabah: ' .
                    (trim($this->namaNasabah ?? '') ?: 'Semua Nasabah')
                );

                $sheet->mergeCells('A3:H3');
                $periode = 'Semua Periode';

                if ($this->tanggalMulai || $this->tanggalAkhir) {
                    $mulai = $this->tanggalMulai
                        ? Carbon::parse($this->tanggalMulai)->format('d/m/Y')
                        : 'Awal';

                    $akhir = $this->tanggalAkhir
                        ? Carbon::parse($this->tanggalAkhir)->format('d/m/Y')
                        : 'Sekarang';

                    $periode = $mulai . ' - ' . $akhir;
                }

                $sheet->setCellValue('A3', 'Periode: ' . $periode);

                $sheet->mergeCells('A4:H4');
                $sheet->setCellValue(
                    'A4',
                    'Nama Petugas: ' .
                    (trim($this->namaPetugas ?? '') ?: 'Semua Petugas')
                    . ' | Dicetak pada: ' . now()->format('d/m/Y H:i')
                );

                // Judul utama
                $sheet->getStyle('A1:H1')->applyFromArray([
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

                $sheet->getRowDimension(1)->setRowHeight(32);

                // Informasi laporan
                $sheet->getStyle('A2:H4')->applyFromArray([
                    'font' => [
                        'size' => 10,
                        'color' => ['rgb' => '475569'],
                    ],
                    'alignment' => [
                        'vertical' => Alignment::VERTICAL_CENTER,
                    ],
                ]);

                // Header tabel
                $sheet->getStyle('A5:H5')->applyFromArray([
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
                ]);

                $sheet->getRowDimension(5)->setRowHeight(28);

                // Isi tabel
                if ($lastRow >= 6) {
                    $sheet->getStyle("A6:H{$lastRow}")->applyFromArray([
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

                    // Format angka
                    $sheet->getStyle("F6:G{$lastRow}")
                        ->getNumberFormat()
                        ->setFormatCode('#,##0');

                    // Rata tengah
                    foreach (['A', 'B', 'H'] as $column) {
                        $sheet->getStyle("{$column}6:{$column}{$lastRow}")
                            ->getAlignment()
                            ->setHorizontal(Alignment::HORIZONTAL_CENTER);
                    }

                    // Baris selang-seling
                    for ($row = 6; $row <= $lastRow; $row++) {
                        if ($row % 2 === 0) {
                            $sheet->getStyle("A{$row}:H{$row}")
                                ->getFill()
                                ->setFillType(Fill::FILL_SOLID);

                            $sheet->getStyle("A{$row}:H{$row}")
                                ->getFill()
                                ->getStartColor()
                                ->setRGB('F0FDF4');
                        }
                    }

                    // Total transaksi
                    $totalRow = $lastRow + 1;

                    $sheet->setCellValue("A{$totalRow}", 'TOTAL');
                    $sheet->mergeCells("A{$totalRow}:E{$totalRow}");

                    $sheet->setCellValue(
                        "F{$totalRow}",
                        "=SUM(F6:F{$lastRow})"
                    );

                    $sheet->setCellValue(
                        "G{$totalRow}",
                        "=SUM(G6:G{$lastRow})"
                    );

                    $sheet->getStyle("A{$totalRow}:H{$totalRow}")
                        ->applyFromArray([
                            'font' => [
                                'bold' => true,
                                'color' => ['rgb' => 'FFFFFF'],
                            ],
                            'fill' => [
                                'fillType' => Fill::FILL_SOLID,
                                'startColor' => ['rgb' => '145C48'],
                            ],
                            'borders' => [
                                'allBorders' => [
                                    'borderStyle' => Border::BORDER_THIN,
                                    'color' => ['rgb' => '14532D'],
                                ],
                            ],
                        ]);

                    $sheet->getStyle("F{$totalRow}:G{$totalRow}")
                        ->getNumberFormat()
                        ->setFormatCode('#,##0');
                }

                // Lebar kolom
                $widths = [
                    'A' => 20,
                    'B' => 21,
                    'C' => 28,
                    'D' => 25,
                    'E' => 30,
                    'F' => 17,
                    'G' => 20,
                    'H' => 16,
                ];

                foreach ($widths as $column => $width) {
                    $sheet->getColumnDimension($column)
                        ->setWidth($width);
                }

                $sheet->freezePane('A6');
                $sheet->setAutoFilter('A5:H' . $lastRow);
            },
        ];
    }
}
