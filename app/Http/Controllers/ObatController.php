<?php

namespace App\Http\Controllers;

use App\Models\Obat;
use Illuminate\Http\Request;

class ObatController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $obats = Obat::all();
        return view('admin.obat.index', compact('obats'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.obat.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_obat' => 'required|string|max:255',
            'kategori' => 'required|string|max:255',
            'jumlah_stok' => 'required|integer|min:0',
            'satuan' => 'required|string|max:255',
            'tanggal_kadaluarsa' => 'required|date',
        ]);

        Obat::create($request->only([
            'nama_obat',
            'kategori',
            'jumlah_stok',
            'satuan',
            'tanggal_kadaluarsa'
        ]));

        return redirect()->route('admin.obat.index')
            ->with('success', 'Obat berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Obat $obat)
    {
        return view('admin.obat.show', compact('obat'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $obat = Obat::findOrFail($id);
        return view('admin.obat.edit', compact('obat'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Obat $obat)
    {
        $data = $request->validate([
            'nama_obat' => 'required|string|max:255',
            'kategori' => 'required|string|max:255',
            'jumlah_stok' => 'required|integer|min:0',
            'satuan' => 'required|string|max:255',
            'tanggal_kadaluarsa' => 'required|date',
        ]);

        $obat->update($data);

        return redirect()->route('admin.obat.index')
            ->with('success', 'Data obat berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Obat $obat)
    {
        $obat->delete();

        return redirect()->route('admin.obat.index')
            ->with('success', 'Obat berhasil dihapus.');
    }
}
