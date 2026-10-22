<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class PengingatJadwalKegiatan extends Notification
{
    use Queueable;

    protected $pesan;
    protected $url;
    protected $namaKegiatan;
    protected $waktu;
    protected $lokasi;

    public function __construct($namaKegiatan, $waktu, $lokasi, $url = '/jadwal')
    {
        $this->namaKegiatan = $namaKegiatan;
        $this->waktu = $waktu;
        $this->lokasi = $lokasi;
        $this->url = $url;
        $this->pesan = "Pengingat Jadwal: \"{$namaKegiatan}\" pada {$waktu} di {$lokasi}";
    }

    public function via($notifiable): array
    {
        return ['database'];
    }

    public function toArray($notifiable): array
    {
        return [
            'kategori'      => 'jadwal',
            'nama_kegiatan' => $this->namaKegiatan,
            'waktu'         => $this->waktu,
            'lokasi'        => $this->lokasi,
            'pesan'         => $this->pesan,
            'url'           => $this->url,
        ];
    }
}
