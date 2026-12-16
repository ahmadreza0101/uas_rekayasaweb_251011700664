<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pelapor extends Model
{
    use HasFactory;

    protected $table = 'pelapor';

    protected $fillable = [
        'user_id',
        'divisi',
        'no_telepon',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function tiket(): HasMany
    {
        return $this->hasMany(Tiket::class, 'pelapor_id');
    }
}