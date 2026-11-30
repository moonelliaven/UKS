<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ExcelController extends Controller
{
    public function kunjunganExcel()
    {
        return Excel::download(
            new KunjunganExport,
            'data-kunjungan.xlsx'
        );
    }
}
