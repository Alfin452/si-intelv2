<?php

namespace App\Livewire\Jadwal;

use App\Models\JadwalKegiatan;
use App\Models\User;
use App\Notifications\LaporanPetugasBaru;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Layout;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Notification;
use Carbon\Carbon;

#[Layout('layouts.app')]
class JadwalIndex extends Component
{
    use WithPagination;

    // Filter & Search
    public $search = '';
    public $filter_kategori = '';
    public $filter_status = '';

    // Modal State
    public $showModal = false;
    public $is_edit = false;
    public $jadwal_id;

    // Form Properties
    public $nama_kegiatan;
    public $kategori = 'Operasi Intelijen';
    public $tanggal_kegiatan;
    public $jam_mulai = '09:00';
    public $jam_selesai = '12:00';
    public $lokasi;
    public $penanggung_jawab;
    public $peserta_target;
    public $status = 'terjadwal';
    public $keterangan;

    public $kategoriList = [
        'Operasi Intelijen',
        'PAM SDO',
        'JMS',
        'Rapat Koordinasi',
        'Penyuluhan Hukum',
        'Lainnya'
    ];

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function updatedFilterKategori()
    {
        $this->resetPage();
    }

    public function updatedFilterStatus()
    {
        $this->resetPage();
    }

    protected function rules()
    {
        return [
            'nama_kegiatan'    => 'required|string|max:255',
            'kategori'         => 'required|string',
            'tanggal_kegiatan' => 'required|date',
            'jam_mulai'        => 'nullable|string',
            'jam_selesai'      => 'nullable|string',
            'lokasi'           => 'required|string|max:255',
            'penanggung_jawab' => 'required|string|max:255',
            'peserta_target'   => 'nullable|string|max:255',
            'status'           => 'required|in:terjadwal,berlangsung,selesai,dibatalkan',
            'keterangan'       => 'nullable|string',
        ];
    }

    public function render()
    {
        $query = JadwalKegiatan::with('user');

        if ($this->search) {
            $query->where(function ($q) {
                $q->where('nama_kegiatan', 'like', '%' . $this->search . '%')
                    ->orWhere('lokasi', 'like', '%' . $this->search . '%')
                    ->orWhere('penanggung_jawab', 'like', '%' . $this->search . '%')
                    ->orWhere('kategori', 'like', '%' . $this->search . '%');
            });
        }

        if ($this->filter_kategori) {
            $query->where('kategori', $this->filter_kategori);
        }

        if ($this->filter_status) {
            $query->where('status', $this->filter_status);
        }

        $jadwals = $query->orderBy('tanggal_kegiatan', 'desc')
            ->orderBy('jam_mulai', 'desc')
            ->paginate(10);

        // Summary Counts
        $totalJadwal = JadwalKegiatan::count();
        $totalTerjadwal = JadwalKegiatan::where('status', 'terjadwal')->count();
        $totalBerlangsung = JadwalKegiatan::where('status', 'berlangsung')->count();
        $totalSelesai = JadwalKegiatan::where('status', 'selesai')->count();

        return view('livewire.jadwal.jadwal-index', [
            'jadwals'          => $jadwals,
            'totalJadwal'      => $totalJadwal,
            'totalTerjadwal'   => $totalTerjadwal,
            'totalBerlangsung' => $totalBerlangsung,
            'totalSelesai'     => $totalSelesai,
        ]);
    }

    public function create()
    {
        $this->resetInput();
        $this->tanggal_kegiatan = Carbon::now()->addDay()->format('Y-m-d');
        $this->penanggung_jawab = Auth::user()->name;
        $this->is_edit = false;
        $this->showModal = true;
    }

    public function edit($id)
    {
        $data = JadwalKegiatan::findOrFail($id);

        $this->jadwal_id        = $id;
        $this->nama_kegiatan    = $data->nama_kegiatan;
        $this->kategori         = $data->kategori;
        $this->tanggal_kegiatan = Carbon::parse($data->tanggal_kegiatan)->format('Y-m-d');
        $this->jam_mulai        = $data->jam_mulai ? substr($data->jam_mulai, 0, 5) : null;
        $this->jam_selesai      = $data->jam_selesai ? substr($data->jam_selesai, 0, 5) : null;
        $this->lokasi           = $data->lokasi;
        $this->penanggung_jawab = $data->penanggung_jawab;
        $this->peserta_target   = $data->peserta_target;
        $this->status           = $data->status;
        $this->keterangan       = $data->keterangan;

        $this->is_edit = true;
        $this->showModal = true;
    }

    public function store()
    {
        $this->validate();

        $dataToSave = [
            'nama_kegiatan'    => $this->nama_kegiatan,
            'kategori'         => $this->kategori,
            'tanggal_kegiatan' => $this->tanggal_kegiatan,
            'jam_mulai'        => $this->jam_mulai,
            'jam_selesai'      => $this->jam_selesai,
            'lokasi'           => $this->lokasi,
            'penanggung_jawab' => $this->penanggung_jawab,
            'peserta_target'   => $this->peserta_target,
            'status'           => $this->status,
            'keterangan'       => $this->keterangan,
        ];

        if ($this->is_edit) {
            $jadwal = JadwalKegiatan::findOrFail($this->jadwal_id);
            $jadwal->update($dataToSave);
            session()->flash('message', 'Jadwal kegiatan berhasil diperbarui.');
        } else {
            $dataToSave['user_id'] = Auth::id();
            $jadwal = JadwalKegiatan::create($dataToSave);

            // Kirim notifikasi jika petugas submit jadwal baru
            $admins = User::where('role', 'admin')->get();
            if ($admins->isNotEmpty()) {
                Notification::send($admins, new LaporanPetugasBaru(
                    'JADWAL KEGIATAN',
                    $this->nama_kegiatan . ' (' . $this->kategori . ')',
                    Auth::user()->name,
                    route('jadwal.index')
                ));
            }

            session()->flash('message', 'Jadwal kegiatan baru berhasil diagendakan.');
        }

        $this->showModal = false;
        $this->resetInput();
    }

    public function updateStatus($id, $status)
    {
        $validStatuses = ['terjadwal', 'berlangsung', 'selesai', 'dibatalkan'];
        if (!in_array($status, $validStatuses)) return;

        JadwalKegiatan::findOrFail($id)->update(['status' => $status]);
        session()->flash('message', 'Status jadwal kegiatan berhasil diubah menjadi ' . strtoupper($status) . '.');
    }

    public function delete($id)
    {
        $data = JadwalKegiatan::findOrFail($id);
        if (Auth::user()->role !== 'admin' && Auth::id() !== $data->user_id) {
            session()->flash('message', 'Anda tidak berhak menghapus agenda ini.');
            return;
        }

        $data->delete();
        session()->flash('message', 'Jadwal kegiatan berhasil dihapus.');
    }

    private function resetInput()
    {
        $this->reset([
            'nama_kegiatan', 'lokasi', 'peserta_target', 'keterangan', 'jadwal_id'
        ]);
        $this->kategori = 'Operasi Intelijen';
        $this->status = 'terjadwal';
        $this->jam_mulai = '09:00';
        $this->jam_selesai = '12:00';
    }
}
