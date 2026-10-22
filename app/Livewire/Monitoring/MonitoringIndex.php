<?php

namespace App\Livewire\Monitoring;

use App\Models\User;
use App\Models\Lapinhar;
use App\Models\Dpo;
use App\Models\Wna;
use App\Models\Ormas;
use App\Models\PamSdo;
use App\Models\JmsActivity;
use App\Models\Kerawanan;
use App\Models\JadwalKegiatan;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Layout;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

#[Layout('layouts.app')]
class MonitoringIndex extends Component
{
    use WithPagination;

    // Active Tab: 'kasus' (Monitoring Kasus Laporan) atau 'kinerja' (Laporan Kinerja Pegawai)
    public $activeTab = 'kasus';

    // Filters for Monitoring Kasus
    public $search = '';
    public $filter_modul = '';
    public $filter_status = '';
    public $tanggal_mulai;
    public $tanggal_selesai;

    // Filter for Kinerja Pegawai
    public $search_pegawai = '';

    public function mount()
    {
        // Default rentang tanggal bulan ini
        $this->tanggal_mulai = Carbon::now()->startOfMonth()->format('Y-m-d');
        $this->tanggal_selesai = Carbon::now()->endOfMonth()->format('Y-m-d');
    }

    public function updatedActiveTab()
    {
        $this->resetPage();
    }

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function updatedFilterModul()
    {
        $this->resetPage();
    }

    public function updatedFilterStatus()
    {
        $this->resetPage();
    }

    public function render()
    {
        // 1. DATA MONITORING KASUS GABUNGAN
        $allCases = collect();

        // Lapinhar
        if (!$this->filter_modul || $this->filter_modul === 'LAPINHAR') {
            Lapinhar::with('user')->get()->each(function ($item) use ($allCases) {
                $allCases->push((object)[
                    'id'               => $item->id,
                    'modul'            => 'LAPINHAR',
                    'nomor_identitas'  => $item->nomor_surat,
                    'perihal_kasus'    => $item->bidang . ' - ' . $item->peristiwa,
                    'petugas'          => $item->user->name ?? $item->staf_lapangan ?? 'Petugas Intel',
                    'tanggal'          => $item->created_at,
                    'status'           => $item->status_verifikasi,
                    'url'              => route('lapinhar.index'),
                    'badge_color'      => 'text-blue-400 bg-blue-500/10 border-blue-500/20',
                ]);
            });
        }

        // DPO
        if (!$this->filter_modul || $this->filter_modul === 'DPO') {
            Dpo::with('user')->get()->each(function ($item) use ($allCases) {
                $allCases->push((object)[
                    'id'               => $item->id,
                    'modul'            => 'DPO',
                    'nomor_identitas'  => 'Buronan: ' . $item->nama_lengkap,
                    'perihal_kasus'    => 'Kasus: ' . $item->kasus . ' (' . $item->status_pencarian . ')',
                    'petugas'          => $item->user->name ?? 'Penyidik / Intel',
                    'tanggal'          => $item->created_at,
                    'status'           => $item->status_verifikasi,
                    'url'              => route('dpo.index'),
                    'badge_color'      => 'text-rose-400 bg-rose-500/10 border-rose-500/20',
                ]);
            });
        }

        // WNA
        if (!$this->filter_modul || $this->filter_modul === 'WNA') {
            Wna::with('user')->get()->each(function ($item) use ($allCases) {
                $allCases->push((object)[
                    'id'               => $item->id,
                    'modul'            => 'WNA',
                    'nomor_identitas'  => 'Paspor: ' . $item->nomor_paspor,
                    'perihal_kasus'    => 'WNA ' . $item->nama_lengkap . ' (' . $item->negara_asal . ') - Izin s/d ' . ($item->masa_berlaku_izin ?? '-'),
                    'petugas'          => $item->user->name ?? 'Was WNA Intel',
                    'tanggal'          => $item->created_at,
                    'status'           => $item->status_verifikasi,
                    'url'              => route('wna.index'),
                    'badge_color'      => 'text-amber-400 bg-amber-500/10 border-amber-500/20',
                ]);
            });
        }

        // ORMAS
        if (!$this->filter_modul || $this->filter_modul === 'ORMAS') {
            Ormas::with('user')->get()->each(function ($item) use ($allCases) {
                $allCases->push((object)[
                    'id'               => $item->id,
                    'modul'            => 'ORMAS',
                    'nomor_identitas'  => 'SK: ' . ($item->nomor_sk ?? '-'),
                    'perihal_kasus'    => $item->nama_organisasi . ' (Pimpinan: ' . $item->nama_pimpinan . ') - Status: ' . $item->status_pengawasan,
                    'petugas'          => $item->user->name ?? 'Was Ormas Intel',
                    'tanggal'          => $item->created_at,
                    'status'           => $item->status_verifikasi,
                    'url'              => route('ormas.index'),
                    'badge_color'      => 'text-indigo-400 bg-indigo-500/10 border-indigo-500/20',
                ]);
            });
        }

        // PAM SDO
        if (!$this->filter_modul || $this->filter_modul === 'PAM SDO') {
            PamSdo::with('user')->get()->each(function ($item) use ($allCases) {
                $allCases->push((object)[
                    'id'               => $item->id,
                    'modul'            => 'PAM SDO',
                    'nomor_identitas'  => 'Kategori: ' . $item->kategori_pam,
                    'perihal_kasus'    => $item->nama_kegiatan . ' di ' . $item->lokasi,
                    'petugas'          => $item->user->name ?? $item->pelaksana ?? 'Tim PAM Intel',
                    'tanggal'          => $item->created_at,
                    'status'           => $item->status_verifikasi,
                    'url'              => route('pam-sdo.index'),
                    'badge_color'      => 'text-emerald-400 bg-emerald-500/10 border-emerald-500/20',
                ]);
            });
        }

        // JMS
        if (!$this->filter_modul || $this->filter_modul === 'JMS') {
            JmsActivity::with('user')->get()->each(function ($item) use ($allCases) {
                $allCases->push((object)[
                    'id'               => $item->id,
                    'modul'            => 'JMS',
                    'nomor_identitas'  => 'Sekolah: ' . $item->nama_sekolah,
                    'perihal_kasus'    => 'Materi: ' . $item->materi . ' (' . $item->jumlah_peserta . ' Peserta)',
                    'petugas'          => $item->user->name ?? $item->narasumber ?? 'Narasumber JMS',
                    'tanggal'          => $item->created_at,
                    'status'           => $item->status_verifikasi,
                    'url'              => route('jms.index'),
                    'badge_color'      => 'text-purple-400 bg-purple-500/10 border-purple-500/20',
                ]);
            });
        }

        // KERAWANAN
        if (!$this->filter_modul || $this->filter_modul === 'KERAWANAN') {
            Kerawanan::with('user')->get()->each(function ($item) use ($allCases) {
                $allCases->push((object)[
                    'id'               => $item->id,
                    'modul'            => 'KERAWANAN',
                    'nomor_identitas'  => 'Lokasi: ' . $item->kecamatan,
                    'perihal_kasus'    => 'Rawan ' . ucfirst($item->tingkat_rawan) . ' (' . $item->bidang . '): ' . $item->potensi_ancaman,
                    'petugas'          => $item->user->name ?? 'Analis Kerawanan',
                    'tanggal'          => $item->created_at,
                    'status'           => $item->status_verifikasi,
                    'url'              => route('kerawanan.index'),
                    'badge_color'      => 'text-teal-400 bg-teal-500/10 border-teal-500/20',
                ]);
            });
        }

        // Filter search keyword
        if ($this->search) {
            $allCases = $allCases->filter(function ($item) {
                return str_contains(strtolower($item->nomor_identitas), strtolower($this->search))
                    || str_contains(strtolower($item->perihal_kasus), strtolower($this->search))
                    || str_contains(strtolower($item->petugas), strtolower($this->search))
                    || str_contains(strtolower($item->modul), strtolower($this->search));
            });
        }

        // Filter status
        if ($this->filter_status) {
            $allCases = $allCases->filter(function ($item) {
                return $item->status === $this->filter_status;
            });
        }

        // Filter tanggal
        if ($this->tanggal_mulai && $this->tanggal_selesai) {
            $start = Carbon::parse($this->tanggal_mulai)->startOfDay();
            $end = Carbon::parse($this->tanggal_selesai)->endOfDay();
            $allCases = $allCases->filter(function ($item) use ($start, $end) {
                return Carbon::parse($item->tanggal)->between($start, $end);
            });
        }

        $sortedCases = $allCases->sortByDesc('tanggal')->values();

        // KASUS STATS
        $totalKasus = $allCases->count();
        $totalDisetujui = $allCases->where('status', 'disetujui')->count();
        $totalPending = $allCases->where('status', 'pending')->count();
        $totalDitolak = $allCases->where('status', 'ditolak')->count();

        // 2. DATA KINERJA PEGAWAI / PERSONIL
        $queryPegawai = User::query();
        if ($this->search_pegawai) {
            $queryPegawai->where(function ($q) {
                $q->where('name', 'like', '%' . $this->search_pegawai . '%')
                    ->orWhere('nip', 'like', '%' . $this->search_pegawai . '%')
                    ->orWhere('jabatan', 'like', '%' . $this->search_pegawai . '%');
            });
        }

        $pegawaiList = $queryPegawai->get()->map(function ($pegawai) {
            $countLapinhar = Lapinhar::where('user_id', $pegawai->id)->count();
            $countDpo      = Dpo::where('user_id', $pegawai->id)->count();
            $countWna      = Wna::where('user_id', $pegawai->id)->count();
            $countOrmas    = Ormas::where('user_id', $pegawai->id)->count();
            $countPam      = PamSdo::where('user_id', $pegawai->id)->count();
            $countJms      = JmsActivity::where('user_id', $pegawai->id)->count();
            $countKerawanan= Kerawanan::where('user_id', $pegawai->id)->count();
            $countJadwal   = JadwalKegiatan::where('user_id', $pegawai->id)->count();

            $totalInput = $countLapinhar + $countDpo + $countWna + $countOrmas + $countPam + $countJms + $countKerawanan + $countJadwal;

            // Hitung persetujuan
            $approvedLapinhar = Lapinhar::where('user_id', $pegawai->id)->where('status_verifikasi', 'disetujui')->count();
            $approvedDpo      = Dpo::where('user_id', $pegawai->id)->where('status_verifikasi', 'disetujui')->count();
            $approvedWna      = Wna::where('user_id', $pegawai->id)->where('status_verifikasi', 'disetujui')->count();
            $approvedOrmas    = Ormas::where('user_id', $pegawai->id)->where('status_verifikasi', 'disetujui')->count();
            $approvedPam      = PamSdo::where('user_id', $pegawai->id)->where('status_verifikasi', 'disetujui')->count();
            $approvedJms      = JmsActivity::where('user_id', $pegawai->id)->where('status_verifikasi', 'disetujui')->count();
            $approvedKerawanan= Kerawanan::where('user_id', $pegawai->id)->where('status_verifikasi', 'disetujui')->count();

            $totalApproved = $approvedLapinhar + $approvedDpo + $approvedWna + $approvedOrmas + $approvedPam + $approvedJms + $approvedKerawanan;
            $approvalRate = $totalInput > 0 ? round(($totalApproved / $totalInput) * 100, 1) : 0;

            return (object)[
                'id'              => $pegawai->id,
                'name'            => $pegawai->name,
                'nip'             => $pegawai->nip ?? '-',
                'jabatan'         => $pegawai->jabatan ?? 'Staf Intelijen',
                'role'            => $pegawai->role,
                'foto_profil'     => $pegawai->foto_profil,
                'total_input'     => $totalInput,
                'total_approved'  => $totalApproved,
                'approval_rate'   => $approvalRate,
                'breakdown'       => [
                    'lapinhar'  => $countLapinhar,
                    'dpo'       => $countDpo,
                    'wna'       => $countWna,
                    'ormas'     => $countOrmas,
                    'pam'       => $countPam,
                    'jms'       => $countJms,
                    'kerawanan' => $countKerawanan,
                    'jadwal'    => $countJadwal,
                ]
            ];
        })->sortByDesc('total_input')->values();

        // Pagination manual untuk cases
        $perPage = 10;
        $page = $this->getPage();
        $pagedCases = $sortedCases->slice(($page - 1) * $perPage, $perPage)->all();
        $paginator = new \Illuminate\Pagination\LengthAwarePaginator(
            $pagedCases,
            $sortedCases->count(),
            $perPage,
            $page,
            ['path' => route('monitoring.index')]
        );

        return view('livewire.monitoring.monitoring-index', [
            'cases'          => $paginator,
            'totalKasus'     => $totalKasus,
            'totalDisetujui' => $totalDisetujui,
            'totalPending'   => $totalPending,
            'totalDitolak'   => $totalDitolak,
            'pegawaiList'    => $pegawaiList,
        ]);
    }

    public function updateStatusKasus($modul, $id, $status)
    {
        if (Auth::user()->role !== 'admin') return;
        $validStatuses = ['pending', 'disetujui', 'ditolak'];
        if (!in_array($status, $validStatuses)) return;

        switch ($modul) {
            case 'LAPINHAR':
                Lapinhar::findOrFail($id)->update(['status_verifikasi' => $status]);
                break;
            case 'DPO':
                Dpo::findOrFail($id)->update(['status_verifikasi' => $status]);
                break;
            case 'WNA':
                Wna::findOrFail($id)->update(['status_verifikasi' => $status]);
                break;
            case 'ORMAS':
                Ormas::findOrFail($id)->update(['status_verifikasi' => $status]);
                break;
            case 'PAM SDO':
                PamSdo::findOrFail($id)->update(['status_verifikasi' => $status]);
                break;
            case 'JMS':
                JmsActivity::findOrFail($id)->update(['status_verifikasi' => $status]);
                break;
            case 'KERAWANAN':
                Kerawanan::findOrFail($id)->update(['status_verifikasi' => $status]);
                break;
        }

        session()->flash('message', "Status verifikasi berkas [{$modul}] berhasil diubah menjadi " . strtoupper($status));
    }
}
