<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Casts\SafeEncrypted;

class Wna extends Model
{
    protected $fillable = [
        'user_id',
        'nama_lengkap',
        'tempat_lahir',
        'tanggal_lahir',
        'negara_asal',
        'nomor_paspor',
        'tujuan_kunjungan',
        'sponsor',
        'tempat_tinggal',
        'kasus',
        'masa_berlaku_izin',
        'status_verifikasi',
        'foto'
    ];

    protected $casts = [
        'tanggal_lahir' => 'date',
        'masa_berlaku_izin' => 'date', 
        
        'nomor_paspor' => SafeEncrypted::class,
        'tempat_tinggal' => SafeEncrypted::class,
        'tujuan_kunjungan' => SafeEncrypted::class,
        'sponsor' => SafeEncrypted::class,
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}