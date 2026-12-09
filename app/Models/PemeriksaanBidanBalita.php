<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PemeriksaanBidanBalita extends Model
{
    use HasFactory;

    protected $table = 'pemeriksaan_bidan_balita';

    protected $guarded = [];

    protected $casts = [
        'rujukan_puskesmas' => 'boolean',
    ];

    public function penimbangan(): BelongsTo
    {
        return $this->belongsTo(PenimbanganBalita::class, 'penimbangan_balita_id');
    }

    public function bidan(): BelongsTo
    {
        return $this->belongsTo(User::class, 'bidan_id');
    }
}
