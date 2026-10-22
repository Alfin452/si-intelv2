<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class LaporanPetugasBaru extends Notification
{
    use Queueable;

    protected $pesan;
    protected $url;
    protected $modul;
    protected $petugas;
    protected $judul;

    public function __construct($modul, $judul, $petugas, $url)
    {
        $this->modul = $modul;
        $this->judul = $judul;
        $this->petugas = $petugas;
        $this->url = $url;
        $this->pesan = "Laporan baru [{$modul}]: \"{$judul}\" diajukan oleh {$petugas}";
    }

    public function via($notifiable): array
    {
        return ['database'];
    }

    public function toArray($notifiable): array
    {
        return [
            'kategori' => 'laporan_baru',
            'modul'    => $this->modul,
            'judul'    => $this->judul,
            'petugas'  => $this->petugas,
            'pesan'    => $this->pesan,
            'url'      => $this->url,
        ];
    }
}
