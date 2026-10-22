<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Carbon\Carbon;

class JadwalKegiatan extends Model
{
    protected $fillable = [
        'user_id',
        'nama_kegiatan',
        'kategori',
        'tanggal_kegiatan',
        'jam_mulai',
        'jam_selesai',
        'lokasi',
        'penanggung_jawab',
        'peserta_target',
        'status',
        'keterangan',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_kegiatan' => 'date',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Helper untuk mengecek apakah jadwal akan datang dalam rentang H-1 / hari ini
    public function scopeMendatang($query)
    {
        return $query->where('status', 'terjadwal')
            ->whereDate('tanggal_kegiatan', '>=', Carbon::now()->toDateString())
            ->orderBy('tanggal_kegiatan', 'asc')
            ->orderBy('jam_mulai', 'asc');
    }
}
