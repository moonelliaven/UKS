<?php

namespace App\Http\Controllers;

use App\Models\Kunjungan;
use App\Models\DetailKunjungan;
use App\Models\Siswa;
use App\Models\Obat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class KunjunganController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $kunjungans = Kunjungan::with([
            'siswa',
            'detailKunjungans.obat'
        ])->get();

        return view('admin.kunjungan.index', compact('kunjungans'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $siswas = Siswa::all();
        $obats = Obat::all();

        return view('admin.kunjungan.create', compact('siswas', 'obats'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'siswa_id' => 'required|exists:siswas,id',
            'tanggal_keluhan' => 'required|date',
            'keluhan' => 'required|string',

            // Obat bersifat opsional
            'obat_id' => 'nullable|array',
            'obat_id.*' => 'required|exists:obats,id',
            'jumlah_obat' => 'nullable|array',
            'jumlah_obat.*' => 'required|integer|min:1',
        ]);

        DB::transaction(function () use ($data) {

            $kunjungan = Kunjungan::create([
                'siswa_id' => $data['siswa_id'],
                'tanggal_keluhan' => $data['tanggal_keluhan'],
                'keluhan' => $data['keluhan'],
            ]);

            // Simpan obat hanya jika ada
            foreach ($data['obat_id'] ?? [] as $index => $obatId) {
                DetailKunjungan::create([
                    'kunjungan_id' => $kunjungan->id,
                    'obat_id' => $obatId,
                    'jumlah_obat' => $data['jumlah_obat'][$index],
                ]);
            }
        });

        return redirect()->route('admin.kunjungan.index')
            ->with('success', 'Kunjungan berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Kunjungan $kunjungan)
    {
        $kunjungan->load([
            'siswa',
            'detailKunjungans.obat'
        ]);

        return view('admin.kunjungan.show', compact('kunjungan'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $kunjungan = Kunjungan::with('detailKunjungans.obat')
            ->findOrFail($id);

        $siswas = Siswa::all();
        $obats = Obat::all();

        return view('admin.kunjungan.edit', compact(
            'kunjungan',
            'siswas',
            'obats'
        ));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Kunjungan $kunjungan)
    {
        $data = $request->validate([
            'siswa_id' => 'required|exists:siswas,id',
            'tanggal_keluhan' => 'required|date',
            'keluhan' => 'required|string',

            // Obat bersifat opsional
            'obat_id' => 'nullable|array',
            'obat_id.*' => 'required|exists:obats,id',
            'jumlah_obat' => 'nullable|array',
            'jumlah_obat.*' => 'required|integer|min:1',
        ]);

        DB::transaction(function () use ($data, $kunjungan) {

            $kunjungan->update([
                'siswa_id' => $data['siswa_id'],
                'tanggal_keluhan' => $data['tanggal_keluhan'],
                'keluhan' => $data['keluhan'],
            ]);

            // Hapus detail obat lama
            $kunjungan->detailKunjungans()->delete();

            // Simpan detail obat terbaru jika ada
            foreach ($data['obat_id'] ?? [] as $index => $obatId) {
                DetailKunjungan::create([
                    'kunjungan_id' => $kunjungan->id,
                    'obat_id' => $obatId,
                    'jumlah_obat' => $data['jumlah_obat'][$index],
                ]);
            }
        });

        return redirect()->route('admin.kunjungan.index')
            ->with('success', 'Data kunjungan berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Kunjungan $kunjungan)
    {
        $kunjungan->delete();

        return redirect()->route('admin.kunjungan.index')
            ->with('success', 'Kunjungan berhasil dihapus.');
    }
}
