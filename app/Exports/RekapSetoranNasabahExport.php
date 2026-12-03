<?php

namespace App\Exports;

use App\Models\Nasabah;
use App\Models\Setoran;
use App\Models\JenisSampah;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;

class RekapSetoranNasabahExport implements FromCollection, WithEvents
{
    protected $tanggalMulai;
    protected $tanggalAkhir;
    protected $namaNasabah;
    protected $namaPetugas;
    protected $jenisSampah;

    public function __construct(
        $tanggalMulai = null,
        $tanggalAkhir = null,
        $namaNasabah = null,
        $namaPetugas = null
    ) {
        $this->tanggalMulai = $tanggalMulai;
        $this->tanggalAkhir = $tanggalAkhir;
        $this->namaNasabah = $namaNasabah;
        $this->namaPetugas = $namaPetugas;

        $this->jenisSampah = JenisSampah::orderBy('nama_sampah')->get();
    }

    public function collection(): Collection
    {
        $query = Setoran::with([
            'nasabah.user',
            'detailSetoran.jenisSampah',
        ]);

        if ($this->tanggalMulai) {
            $query->whereRaw(
                'COALESCE(setoran.created_at, setoran.tgl_setoran) >= ?',
                [$this->tanggalMulai . ' 00:00:00']
            );
        }

        if ($this->tanggalAkhir) {
            $query->whereRaw(
                'COALESCE(setoran.created_at, setoran.tgl_setoran) <= ?',
                [$this->tanggalAkhir . ' 23:59:59']
            );
        }

        // Filter nama nasabah
        if ($this->namaNasabah) {
            $nama = trim($this->namaNasabah);

            $query->whereHas('nasabah', function ($q) use ($nama) {
                $q->where('nama_lengkap', 'like', '%' . $nama . '%')
                    ->orWhereHas('user', function ($userQuery) use ($nama) {
                        $userQuery->where('name', 'like', '%' . $nama . '%');
                    });
            });
        }

        // Filter nama petugas
        if ($this->namaPetugas) {
            $nama = trim($this->namaPetugas);

            $query->whereHas('petugas.user', function ($q) use ($nama) {
                $q->where('name', 'like', '%' . $nama . '%');
            });
        }

        $setoran = $query->get();

        // Ambil nasabah yang memiliki setoran sesuai filter
        $idNasabahTerpilih = $setoran
            ->pluck('id_pengguna_nasabah')
            ->unique();

        $nasabahQuery = Nasabah::with('user');

        $nasabahQuery->whereIn(
            'id_pengguna_nasabah',
            $idNasabahTerpilih
        );

        $nasabah = $nasabahQuery->get();

        $rekap = [];

        foreach ($nasabah as $itemNasabah) {
            $idNasabah = $itemNasabah->id_pengguna_nasabah;

            $rekap[$idNasabah] = [
                'nama' => $itemNasabah->nama_lengkap
                    ?? $itemNasabah->user?->name
                    ?? '-',
                'jenis' => [],
                'total_gram' => 0,
                'total_rupiah' => 0,
            ];

            foreach ($this->jenisSampah as $jenis) {
                $rekap[$idNasabah]['jenis'][$jenis->id_jenis_sampah] = [
                    'gram' => 0,
                    'rupiah' => 0,
                ];
            }
        }

        foreach ($setoran as $transaksi) {
            $idNasabah = $transaksi->id_pengguna_nasabah;

            if (!isset($rekap[$idNasabah])) {
                continue;
            }

            foreach ($transaksi->detailSetoran as $detail) {
                $idJenis = $detail->id_jenis_sampah;

                if (!isset($rekap[$idNasabah]['jenis'][$idJenis])) {
                    continue;
                }

                $gram = (float) $detail->total_berat * 1000;
                $rupiah = $gram * (float) $detail->harga_per_gram;

                $rekap[$idNasabah]['jenis'][$idJenis]['gram'] += $gram;
                $rekap[$idNasabah]['jenis'][$idJenis]['rupiah'] += $rupiah;

                $rekap[$idNasabah]['total_gram'] += $gram;
                $rekap[$idNasabah]['total_rupiah'] += $rupiah;
            }
        }

        $hasil = collect();

        foreach ($rekap as $data) {
            $baris = [
                'nama' => $data['nama'],
            ];

            foreach ($this->jenisSampah as $jenis) {
                $nilai = $data['jenis'][$jenis->id_jenis_sampah];

                $baris[$jenis->nama_sampah . '_gram'] = $nilai['gram'];
                $baris[$jenis->nama_sampah . '_rupiah'] = $nilai['rupiah'];
            }

            $baris['total_gram'] = $data['total_gram'];
            $baris['total_rupiah'] = $data['total_rupiah'];

            $hasil->push($baris);
        }

        return $hasil;
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();

                $jumlahKolom = 1 + ($this->jenisSampah->count() * 2) + 2;

                $kolomAkhir = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex(
                    $jumlahKolom
                );

                // Sisipkan 3 baris untuk judul, periode, dan header kelompok.
                $sheet->insertNewRowBefore(1, 5);

                // =========================
                // JUDUL LAPORAN
                // =========================

                $sheet->mergeCells("A1:{$kolomAkhir}1");

                $sheet->setCellValue(
                    'A1',
                    'LAPORAN REKAPITULASI SETORAN SAMPAH'
                );

                $sheet->getStyle("A1:{$kolomAkhir}1")->applyFromArray([
                    'font' => [
                        'bold' => true,
                        'size' => 14,
                    ],
                    'alignment' => [
                        'horizontal' => 'center',
                        'vertical' => 'center',
                    ],
                ]);

                $sheet->getRowDimension(1)->setRowHeight(25);

                // =========================
                // PERIODE LAPORAN
                // =========================

                $periode = 'Semua Periode';

                if ($this->tanggalMulai && $this->tanggalAkhir) {
                    $periode = Carbon::parse($this->tanggalMulai)->format('d/m/Y')
                        . ' - '
                        . Carbon::parse($this->tanggalAkhir)->format('d/m/Y');
                } elseif ($this->tanggalMulai) {
                    $periode = 'Mulai ' . Carbon::parse($this->tanggalMulai)->format('d/m/Y');
                } elseif ($this->tanggalAkhir) {
                    $periode = 'Sampai ' . Carbon::parse($this->tanggalAkhir)->format('d/m/Y');
                }

                $sheet->mergeCells("A2:{$kolomAkhir}2");
                $sheet->setCellValue('A2', 'Periode: ' . $periode);

                $sheet->getStyle("A2:{$kolomAkhir}2")->applyFromArray([
                    'font' => [
                        'italic' => true,
                    ],
                    'alignment' => [
                        'horizontal' => 'center',
                        'vertical' => 'center',
                    ],
                ]);

                // =========================
                // HEADER KELOMPOK
                // =========================

                $sheet->mergeCells('A4:A5');
                $sheet->setCellValue('A4', 'Nama Nasabah');

                $kolomSekarang = 2;

                foreach ($this->jenisSampah as $jenis) {
                    $kolomMulai = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex(
                        $kolomSekarang
                    );

                    $kolomSelesai = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex(
                        $kolomSekarang + 1
                    );

                    $sheet->mergeCells(
                        "{$kolomMulai}4:{$kolomSelesai}4"
                    );

                    $sheet->setCellValue(
                        "{$kolomMulai}4",
                        $jenis->nama_sampah
                    );

                    $sheet->setCellValue(
                        "{$kolomMulai}5",
                        'Gram'
                    );

                    $sheet->setCellValue(
                        "{$kolomSelesai}5",
                        'Rupiah'
                    );

                    $kolomSekarang += 2;
                }

                // Kelompok total
                $kolomTotalMulai = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex(
                    $kolomSekarang
                );

                $kolomTotalSelesai = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex(
                    $kolomSekarang + 1
                );

                $sheet->mergeCells(
                    "{$kolomTotalMulai}4:{$kolomTotalSelesai}4"
                );

                $sheet->setCellValue("{$kolomTotalMulai}4", 'Total');
                $sheet->setCellValue("{$kolomTotalMulai}5", 'Gram');
                $sheet->setCellValue("{$kolomTotalSelesai}5", 'Rupiah');

                // =========================
                // FORMAT HEADER
                // =========================

                $sheet->getStyle("A4:{$kolomAkhir}5")->applyFromArray([
                    'font' => [
                        'bold' => true,
                    ],
                    'alignment' => [
                        'horizontal' => 'center',
                        'vertical' => 'center',
                        'wrapText' => true,
                    ],
                    'fill' => [
                        'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                        'startColor' => [
                            'rgb' => 'E6F4EF',
                        ],
                    ],
                    'borders' => [
                        'allBorders' => [
                            'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                            'color' => [
                                'rgb' => '000000',
                            ],
                        ],
                    ],
                ]);

                $sheet->getRowDimension(4)->setRowHeight(22);
                $sheet->getRowDimension(5)->setRowHeight(20);

                // =========================
                // GRAND TOTAL
                // =========================

                $barisDataAkhir = $sheet->getHighestRow();
                $barisGrandTotal = $barisDataAkhir + 1;

                $sheet->setCellValue('A' . $barisGrandTotal, 'GRAND TOTAL');

                for ($kolom = 2; $kolom <= $jumlahKolom; $kolom++) {
                    $hurufKolom = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex(
                        $kolom
                    );

                    if ($barisDataAkhir >= 6) {
                        $rumus = "=SUM({$hurufKolom}6:{$hurufKolom}{$barisDataAkhir})";
                    } else {
                        $rumus = '=0';
                    }

                    $sheet->setCellValue(
                        $hurufKolom . $barisGrandTotal,
                        $rumus
                    );
                }

                $sheet->getStyle("A{$barisGrandTotal}:{$kolomAkhir}{$barisGrandTotal}")
                    ->applyFromArray([
                        'font' => [
                            'bold' => true,
                        ],
                        'fill' => [
                            'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                            'startColor' => [
                                'rgb' => 'E6F4EF',
                            ],
                        ],
                        'borders' => [
                            'allBorders' => [
                                'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                                'color' => [
                                    'rgb' => '000000',
                                ],
                            ],
                        ],
                    ]);

                // =========================
                // FORMAT ANGKA
                // =========================

                if ($barisGrandTotal >= 6) {
                    $sheet->getStyle("B6:{$kolomAkhir}{$barisGrandTotal}")
                        ->getNumberFormat()
                        ->setFormatCode('#,##0.##');
                }

                // =========================
                // BORDER DATA
                // =========================

                if ($barisDataAkhir >= 6) {
                    $sheet->getStyle("A6:{$kolomAkhir}{$barisDataAkhir}")
                        ->getBorders()
                        ->getAllBorders()
                        ->setBorderStyle(
                            \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN
                        );
                }

                // =========================
                // LEBAR KOLOM
                // =========================

                foreach (range(1, $jumlahKolom) as $kolom) {
                    $hurufKolom = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex(
                        $kolom
                    );

                    $sheet->getColumnDimension($hurufKolom)->setAutoSize(true);
                }

                // Bekukan kolom nama dan header tabel.
                $sheet->freezePane('B6');
            },
        ];
    }
}
