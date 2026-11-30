<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Siswa;

class SiswaSeeder extends Seeder
{
public function run(): void
{
    Siswa::insert([
            [
                'nama' => 'Ahmad Fauzan',
                'kelas' => 'XI 1',
                'jurusan' => 'PPLG',
                'jenis_kelamin' => 'laki-laki',
                'no_hp' => '08',
            ],
            [
                'nama' => 'Rizky Pratama',
                'kelas' => 'XI 1',
                'jurusan' => 'PPLG',
                'jenis_kelamin' => 'laki-laki',
                'no_hp' => '08',
            ],
            [
                'nama' => 'Dinda Putri',
                'kelas' => 'XI 2',
                'jurusan' => 'PPLG',
                'jenis_kelamin' => 'perempuan',
                'no_hp' => '08',
            ],
        ]);
    }
}
