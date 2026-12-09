<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Lansia extends Model
{
    use HasFactory;

    protected $table = 'lansia';

    protected $guarded = [];

    protected $casts = [
        'tgl_lahir' => 'date',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function pemeriksaans(): HasMany
    {
        return $this->hasMany(PemeriksaanLansia::class)
            ->orderByDesc('tgl_periksa')
            ->orderByDesc('id');
    }

    public function latestPemeriksaan(): HasOne
    {
        return $this->hasOne(PemeriksaanLansia::class)->latestOfMany(['tgl_periksa', 'id']);
    }

    public function getUmurTahunAttribute(): int
    {
        return $this->tgl_lahir ? Carbon::parse($this->tgl_lahir)->age : 0;
    }
}
