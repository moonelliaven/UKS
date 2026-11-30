<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Obat;

class ObatSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Obat::insert([
            ['nama_obat' => 'Paracetamol', 
            'kategori' => 'Obat Demam', 
            'jumlah_stok' => '50',
            'satuan' => 'tablet',
            'tanggal_kadaluarsa' => '2009-05-21',],

            ['nama_obat' => 'Antasida', 
            'kategori' => 'Obat Maag', 
            'jumlah_stok' => '30',
            'satuan' => 'tablet',
            'tanggal_kadaluarsa' => '2009-05-22',],

            ['nama_obat' => 'Plester Luka', 
            'kategori' => 'Perlengkapan P3K', 
            'jumlah_stok' => '30',
            'satuan' => 'pcs',
            'tanggal_kadaluarsa' => '2009-05-2',]
        ]);
    }
}
