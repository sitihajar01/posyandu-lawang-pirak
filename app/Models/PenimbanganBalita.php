<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class PenimbanganBalita extends Model
{
    use HasFactory;

    protected $table = 'penimbangan_balita';

    protected $guarded = [];

    protected $casts = [
        'tgl_timbang' => 'date',
    ];

    public function balita(): BelongsTo
    {
        return $this->belongsTo(Balita::class);
    }

    public function kader(): BelongsTo
    {
        return $this->belongsTo(User::class, 'kader_id');
    }

    public function pemeriksaanBidan(): HasOne
    {
        return $this->hasOne(PemeriksaanBidanBalita::class, 'penimbangan_balita_id');
    }
}
