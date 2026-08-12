<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Casts\SafeEncrypted;

class Ormas extends Model
{
    protected $fillable = [
        'user_id',
        'nama_organisasi',
        'nama_pimpinan', 
        'alamat_sekretariat',
        'bentuk_organisasi',
        'status_legalitas',
        'nomor_sk',
        'kegiatan_utama',
        'jumlah_anggota',
        'afiliasi',
        'status_pengawasan',
        'status_verifikasi',
        'batas_waktu', // <--- Tambahan Batas Waktu
        'foto_lambang'
    ];

    protected $casts = [
        'batas_waktu' => 'date', // Otomatis format tanggal
        
        'alamat_sekretariat' => SafeEncrypted::class,
        'kegiatan_utama' => SafeEncrypted::class,
        'afiliasi' => SafeEncrypted::class,
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}