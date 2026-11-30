<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Siswa;
use Illuminate\Support\Facades\Hash;

class SiswaSeeder extends Seeder
{
    public function run(): void
    {
        $siswas = [
            [
                'nisn' => '0012345671',
                'password' => Hash::make('siswa12345'),
                'nama' => 'Ahmad Fauzan',
                'kelas' => 'XI 1',
                'jurusan' => 'PPLG',
                'jenis_kelamin' => 'laki-laki',
                'no_hp' => '08',
            ],
            [
                'nisn' => '0012345672',
                'password' => Hash::make('siswa12345'),
                'nama' => 'Rizky Pratama',
                'kelas' => 'XI 1',
                'jurusan' => 'PPLG',
                'jenis_kelamin' => 'laki-laki',
                'no_hp' => '08',
            ],
            [
                'nisn' => '0012345673',
                'password' => Hash::make('siswa12345'),
                'nama' => 'Dinda Putri',
                'kelas' => 'XI 2',
                'jurusan' => 'PPLG',
                'jenis_kelamin' => 'perempuan',
                'no_hp' => '08',
            ],
        ];

        foreach ($siswas as $siswa) {
            Siswa::updateOrCreate(
                ['nisn' => $siswa['nisn']],
                $siswa
            );
        }
    }
}
