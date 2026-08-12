<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Casts\SafeEncrypted;

class Lapinhar extends Model
{
    protected $fillable = [
        'user_id',
        'nomor_surat',
        'tanggal_surat',
        'staf_lapangan',
        'sumber_informasi',
        'bidang',
        'peristiwa',
        'pendapat',
        'status',
        'status_verifikasi',
        'tanggal_dibuka',
        'tanggal_ditutup',
    ];

    protected $casts = [
        'tanggal_surat' => 'date',
        'peristiwa' => SafeEncrypted::class,
        'pendapat' => SafeEncrypted::class,
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
