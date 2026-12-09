<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PemeriksaanLansia extends Model
{
    use HasFactory;

    protected $table = 'pemeriksaan_lansia';

    protected $guarded = [];

    protected $casts = [
        'tgl_periksa' => 'date',
        'rujukan_puskesmas' => 'boolean',
        'diverifikasi_at' => 'datetime',
    ];

    public function lansia(): BelongsTo
    {
        return $this->belongsTo(Lansia::class);
    }

    public function petugas(): BelongsTo
    {
        return $this->belongsTo(User::class, 'petugas_id');
    }

    public function verifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'diverifikasi_oleh');
    }
}
