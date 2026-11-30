<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use App\Models\Obat;
use App\Models\Kunjungan;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Exports\KunjunganExport;
use Maatwebsite\Excel\Facades\Excel;

class PDFController extends Controller
{
    // Export data siswa
    public function siswa()
    {
        $siswas = Siswa::all();
        $pdf = Pdf::loadView('pdf.siswa', compact('siswas'));
        return $pdf->download('data-siswa.pdf');
    }

    // Export data obat
    public function obat()
    {
        $obats = Obat::all();
        $pdf = Pdf::loadView('pdf.obat', compact('obats'));
        return $pdf->download('data-obat.pdf');
    }

    // Export data kunjungan
    public function kunjungan()
    {
        $kunjungans = Kunjungan::with([
            'siswa',
            'detailKunjungans.obat'
        ])->get();

        $pdf = Pdf::loadView('pdf.kunjungan', compact('kunjungans'));

        return $pdf->download('data-kunjungan.pdf');
    }
}