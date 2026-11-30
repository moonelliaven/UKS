<?php

namespace App\Exports;

use App\Models\Kunjungan;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class KunjunganExport implements FromCollection, WithHeadings, WithMapping
{
    public function collection()
    {
        return Kunjungan::with([
            'siswa',
            'detailKunjungans.obat'
        ])->get();
    }

    public function headings(): array
    {
        return [
            'No',
            'Nama Siswa',
            'Tanggal Keluhan',
            'Keluhan',
            'Obat',
        ];
    }

    public function map($kunjungan): array
    {
        return [
            $kunjungan->id,
            $kunjungan->siswa->nama ?? '-',
            $kunjungan->tanggal_keluhan,
            $kunjungan->keluhan,
            $kunjungan->detailKunjungans
                ->map(fn ($detail) => ($detail->obat->nama_obat ?? '-') . ' (' . $detail->jumlah_obat . ')')
                ->implode(', ') ?: '-',
        ];
    }
}