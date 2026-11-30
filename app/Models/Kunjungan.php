<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Kunjungan extends Model
{
    protected $fillable = [
        'siswa_id',
        'tanggal_keluhan',
        'keluhan',
    ];

    public function siswa()
    {
        return $this->belongsTo(Siswa::class);
    }

    public function detailKunjungans()
    {
        return $this->hasMany(DetailKunjungan::class);
    }
}