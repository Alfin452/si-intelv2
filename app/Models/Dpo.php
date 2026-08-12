<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Casts\SafeEncrypted;

class Dpo extends Model
{
    protected $fillable = [
        'user_id',
        'nama_lengkap',
        'tempat_lahir',
        'tanggal_lahir',
        'kasus',
        'status_hukum',
        'ciri_fisik',
        'foto',
        'status_pencarian',
        'status_verifikasi',
        'batas_waktu',
    ];

    protected $casts = [
        'tanggal_lahir' => 'date',
        'batas_waktu' => 'date',
        'kasus' => SafeEncrypted::class,
        'ciri_fisik' => SafeEncrypted::class,
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
