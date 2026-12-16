<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class KategoriTiket extends Model
{
    use HasFactory;

    protected $table = 'kategori_tiket';

    protected $fillable = [
        'kode_kategori',
        'nama_kategori',
        'deskripsi',
    ];

    public function tiket(): HasMany
    {
        return $this->hasMany(Tiket::class, 'kategori_id');
    }
}