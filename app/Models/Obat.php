<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Obat extends Model
{
    protected $fillable = [
        'nama_obat',
        'kategori',
        'jumlah_stok',
        'satuan',
        'tanggal_kadaluarsa',
    ];

    public function detailKunjungans(): HasMany
    {
        return $this->hasMany(DetailKunjungan::class);
    }

    public function kunjungans(): BelongsToMany
    {
        return $this->belongsToMany(Kunjungan::class, 'detail_kunjungans')
            ->withPivot('jumlah_obat')
            ->withTimestamps();
    }
}
