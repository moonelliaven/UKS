<?php

namespace App\Http\Controllers;

use App\Models\Kunjungan;
use App\Models\DetailKunjungan;
use App\Models\Siswa;
use App\Models\Obat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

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

        $requestedObats = $this->aggregateObatQuantities($data);

        DB::transaction(function () use ($data, $requestedObats) {

            $kunjungan = Kunjungan::create([
                'siswa_id' => $data['siswa_id'],
                'tanggal_keluhan' => $data['tanggal_keluhan'],
                'keluhan' => $data['keluhan'],
            ]);

            $this->syncObatDetailsAndStock($kunjungan, $requestedObats);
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

        $requestedObats = $this->aggregateObatQuantities($data);

        DB::transaction(function () use ($data, $kunjungan, $requestedObats) {

            $kunjungan->update([
                'siswa_id' => $data['siswa_id'],
                'tanggal_keluhan' => $data['tanggal_keluhan'],
                'keluhan' => $data['keluhan'],
            ]);

            $this->syncObatDetailsAndStock($kunjungan, $requestedObats, true);
        });

        return redirect()->route('admin.kunjungan.index')
            ->with('success', 'Data kunjungan berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Kunjungan $kunjungan)
    {
        DB::transaction(function () use ($kunjungan) {
            $kunjungan->load('detailKunjungans');

            $obatIds = $kunjungan->detailKunjungans
                ->pluck('obat_id')
                ->unique()
                ->sort()
                ->values();

            if ($obatIds->isNotEmpty()) {
                $obats = Obat::whereIn('id', $obatIds)
                    ->orderBy('id')
                    ->lockForUpdate()
                    ->get()
                    ->keyBy('id');

                foreach ($kunjungan->detailKunjungans as $detail) {
                    if ($obat = $obats->get($detail->obat_id)) {
                        $obat->jumlah_stok += $detail->jumlah_obat;
                        $obat->save();
                    }
                }
            }

            $kunjungan->delete();
        });

        return redirect()->route('admin.kunjungan.index')
            ->with('success', 'Kunjungan berhasil dihapus.');
    }

    /**
     * Aggregate requested medicine quantities by obat_id.
     *
     * @return array<int, int>
     */
    private function aggregateObatQuantities(array $data): array
    {
        $totals = [];

        foreach ($data['obat_id'] ?? [] as $index => $obatId) {
            $id = (int) $obatId;
            $jumlah = (int) ($data['jumlah_obat'][$index] ?? 1);
            $totals[$id] = ($totals[$id] ?? 0) + $jumlah;
        }

        return $totals;
    }

    /**
     * Restore existing visit medicine stock (if updating) and deduct newly requested quantities.
     *
     * @param array<int, int> $requestedObats
     */
    private function syncObatDetailsAndStock(
        Kunjungan $kunjungan,
        array $requestedObats,
        bool $restoreExisting = false
    ): void {
        $existingDetails = $restoreExisting
            ? $kunjungan->detailKunjungans()->get()
            : collect();

        $allObatIds = collect(array_keys($requestedObats))
            ->merge($existingDetails->pluck('obat_id'))
            ->unique()
            ->sort()
            ->values();

        if ($allObatIds->isEmpty()) {
            return;
        }

        $obats = Obat::whereIn('id', $allObatIds)
            ->orderBy('id')
            ->lockForUpdate()
            ->get()
            ->keyBy('id');

        if ($restoreExisting) {
            foreach ($existingDetails as $detail) {
                if ($obat = $obats->get($detail->obat_id)) {
                    $obat->jumlah_stok += $detail->jumlah_obat;
                    $obat->save();
                }
            }

            $kunjungan->detailKunjungans()->delete();
        }

        foreach ($requestedObats as $obatId => $jumlah) {
            $obat = $obats->get($obatId);

            if (! $obat || $obat->jumlah_stok < $jumlah) {
                $nama = $obat ? $obat->nama_obat : "ID {$obatId}";
                $tersedia = $obat ? $obat->jumlah_stok : 0;

                throw ValidationException::withMessages([
                    'obat_id' => "Stok obat {$nama} tidak mencukupi (tersedia: {$tersedia}, diminta: {$jumlah}).",
                ]);
            }

            $obat->jumlah_stok -= $jumlah;
            $obat->save();

            DetailKunjungan::create([
                'kunjungan_id' => $kunjungan->id,
                'obat_id' => $obatId,
                'jumlah_obat' => $jumlah,
            ]);
        }
    }
}
