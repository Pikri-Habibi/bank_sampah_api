<?php

namespace App\Exports;

use App\Models\Setoran;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class LaporanSetoranExport implements FromCollection, WithHeadings
{
    protected $tanggalMulai;
    protected $tanggalAkhir;

    public function __construct($tanggalMulai = null, $tanggalAkhir = null)
    {
        $this->tanggalMulai = $tanggalMulai;
        $this->tanggalAkhir = $tanggalAkhir;
    }

    public function collection(): Collection
    {
        $query = Setoran::with([
            'nasabah',
            'petugas',
            'detailSetoran.jenisSampah',
        ]);

        // Filter tanggal mulai
        if ($this->tanggalMulai) {
            $query->whereDate(
                'tgl_setoran',
                '>=',
                $this->tanggalMulai
            );
        }

        // Filter tanggal akhir
        if ($this->tanggalAkhir) {
            $query->whereDate(
                'tgl_setoran',
                '<=',
                $this->tanggalAkhir
            );
        }

        return $query
            ->orderBy('tgl_setoran', 'desc')
            ->get()
            ->flatMap(function ($setoran) {

                return $setoran->detailSetoran->map(function ($detail) use ($setoran) {

                    return [
                        'tanggal' => \Carbon\Carbon::parse(
                            $setoran->tgl_setoran
                        )->format('d/m/Y'),

                        'nasabah' =>
                            $setoran->nasabah->nama_lengkap ?? '-',

                        'petugas' =>
                            $setoran->petugas->nama_lengkap ?? '-',

                        'jenis_sampah' =>
                            $detail->jenisSampah->nama_sampah ?? '-',

                        'berat' =>
                            (float) $detail->total_berat * 1000,$detail->total_berat,

                        'harga_per_kg' =>
                            $detail->harga_per_kg,

                        'nominal' =>
                            $detail->total_berat *
                            $detail->harga_per_kg,
                    ];
                });

            });
    }

    public function headings(): array
    {
        return [
            'Tanggal',
            'Nasabah',
            'Petugas',
            'Jenis Sampah',
            'Berat (Gram)',
            'Harga / Kg',
            'Nominal',
        ];
    }
}