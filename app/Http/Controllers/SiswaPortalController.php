<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use App\Models\Kunjungan;

class SiswaPortalController extends Controller
{
    public function dashboard()
    {
        $siswa = Siswa::findOrFail(session('user_id'));

        $totalKunjungan = Kunjungan::where(
            'siswa_id',
            $siswa->id
        )->count();

        $kunjunganTerakhir = Kunjungan::where(
            'siswa_id',
            $siswa->id
        )
        ->latest('tanggal_keluhan')
        ->first();

        return view('siswa.dashboard', compact(
            'siswa',
            'totalKunjungan',
            'kunjunganTerakhir'
        ));
    }
}
