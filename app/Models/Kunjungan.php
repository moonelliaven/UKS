<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Kunjungan extends Model
{
    protected $fillable = [
        'siswa_id',
        'tanggal_keluhan',
        'keluhan',
    ];

    public function siswa(): BelongsTo
    {
        return $this->belongsTo(Siswa::class);
    }

    public function detailKunjungans(): HasMany
    {
        return $this->hasMany(DetailKunjungan::class);
    }

    public function obats(): BelongsToMany
    {
        return $this->belongsToMany(Obat::class, 'detail_kunjungans')
            ->withPivot('jumlah_obat')
            ->withTimestamps();
    }
}