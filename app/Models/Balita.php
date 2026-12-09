<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Balita extends Model
{
    use HasFactory;

    protected $table = 'balita';

    protected $guarded = [];

    protected $casts = [
        'tgl_lahir' => 'date',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function penimbangans(): HasMany
    {
        return $this->hasMany(PenimbanganBalita::class)
            ->orderByDesc('tgl_timbang')
            ->orderByDesc('id');
    }

    public function latestPenimbangan(): HasOne
    {
        return $this->hasOne(PenimbanganBalita::class)->latestOfMany(['tgl_timbang', 'id']);
    }

    public function getUmurBulanAttribute(): int
    {
        return $this->tgl_lahir ? Carbon::parse($this->tgl_lahir)->diffInMonths(now()) : 0;
    }
}
