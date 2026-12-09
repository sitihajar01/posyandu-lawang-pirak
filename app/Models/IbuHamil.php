<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class IbuHamil extends Model
{
    use HasFactory;

    protected $table = 'ibu_hamil';

    protected $guarded = [];

    protected $casts = [
        'tgl_lahir' => 'date',
        'hpht' => 'date',
        'hpl' => 'date',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function pemeriksaans(): HasMany
    {
        return $this->hasMany(PemeriksaanIbuHamil::class)
            ->orderByDesc('tgl_periksa')
            ->orderByDesc('id');
    }

    public function latestPemeriksaan(): HasOne
    {
        return $this->hasOne(PemeriksaanIbuHamil::class)->latestOfMany(['tgl_periksa', 'id']);
    }
}
