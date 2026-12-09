<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class JadwalPosyandu extends Model
{
    use HasFactory;

    protected $table = 'jadwal_posyandu';

    protected $guarded = [];

    protected $casts = [
        'tgl_kegiatan' => 'date',
        'disinkronkan_at' => 'datetime',
    ];

    public function bidanSinkron(): BelongsTo
    {
        return $this->belongsTo(User::class, 'disinkronkan_oleh');
    }
}
