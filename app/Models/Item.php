<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class Item extends Model
{
    protected $fillable = [
        'nama_barang',
        'kategori',
        'jenis',
        'deskripsi',
        'warna',
        'merek',
        'foto',
    ];

    public function laporan(): HasMany
    {
        return $this->hasMany(Laporan::class, 'item_id');
    }

    public function handovers(): HasMany
    {
        return $this->hasMany(HandoverRecord::class, 'item_id');
    }

    public function claims(): HasMany
    {
        return $this->hasMany(Claim::class);
    }

    public function getFotoUrlAttribute(): ?string
    {
        return $this->foto ? Storage::disk('public')->url($this->foto) : null;
    }
}
