<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Tiket extends Model
{
    use HasFactory;

    protected $table = 'tiket';

    protected $fillable = [
        'nomor_tiket',
        'pelapor_id',
        'kategori_id',
        'teknisi_id',
        'judul',
        'deskripsi',
        'prioritas',
        'status',
        'lampiran',
    ];

    public function pelapor(): BelongsTo
    {
        return $this->belongsTo(Pelapor::class, 'pelapor_id');
    }

    public function kategori(): BelongsTo
    {
        return $this->belongsTo(KategoriTiket::class, 'kategori_id');
    }

    public function teknisi(): BelongsTo
    {
        return $this->belongsTo(Teknisi::class, 'teknisi_id');
    }

    public function komentar(): HasMany
    {
        return $this->hasMany(KomentarTiket::class, 'tiket_id');
    }
}