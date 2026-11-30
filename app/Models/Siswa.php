<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Siswa extends Model
{
    protected $fillable = [
        'nisn',
        'password',
        'nama',
        'kelas',
        'jurusan',
        'jenis_kelamin',
        'no_hp',
    ];

    protected $hidden = [
        'password',
    ];

    public function kunjungans() {
        return $this->hasMany(Kunjungan::class);
    }
}

