<?php

namespace App\Livewire\Kerawanan;

use App\Models\Kerawanan;
use App\Models\User;
use App\Notifications\LaporanPetugasBaru;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Layout;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Notification;

#[Layout('layouts.app')]
class KerawananIndex extends Component
{
    use WithPagination;

    // Filter & Search
    public $search = '';
    public $filter_tingkat_rawan = '';
    public $filter_bidang = '';

    // Modal State
    public $showModal = false;
    public $is_edit = false;
    public $kerawanan_id;

    // Form Properties
    public $kecamatan;
    public $latitude;
    public $longitude;
    public $alamat_spesifik;
    public $bidang = 'Ekonomi & Keuangan';
    public $potensi_ancaman;
    public $sumber_informasi;
    public $tingkat_rawan = 'sedang';
    public $upaya_pencegahan;
    public $status_verifikasi = 'pending';

    // List Kecamatan Banjarmasin dengan pusat koordinat default
    public $daftarKecamatan = [
        'Banjarmasin Tengah'  => ['lat' => -3.3194, 'lng' => 114.5908],
        'Banjarmasin Barat'   => ['lat' => -3.3145, 'lng' => 114.5683],
        'Banjarmasin Selatan' => ['lat' => -3.3482, 'lng' => 114.5921],
        'Banjarmasin Utara'   => ['lat' => -3.2871, 'lng' => 114.5985],
        'Banjarmasin Timur'   => ['lat' => -3.3289, 'lng' => 114.6190],
    ];

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function updatedFilterTingkatRawan()
    {
        $this->resetPage();
    }

    public function updatedFilterBidang()
    {
        $this->resetPage();
    }

    // Auto update koordinat bila user memilih kecamatan dan koordinat masih kosong
    public function updatedKecamatan($value)
    {
        if (isset($this->daftarKecamatan[$value]) && (!$this->latitude || !$this->longitude)) {
            $this->latitude = $this->daftarKecamatan[$value]['lat'];
            $this->longitude = $this->daftarKecamatan[$value]['lng'];
        }
    }

    protected function rules()
    {
        return [
            'kecamatan'        => 'required|string',
            'latitude'         => 'required|numeric|between:-90,90',
            'longitude'        => 'required|numeric|between:-180,180',
            'alamat_spesifik'  => 'nullable|string|max:255',
            'bidang'           => 'required|string',
            'potensi_ancaman'  => 'required|string|min:5',
            'sumber_informasi' => 'nullable|string',
            'tingkat_rawan'    => 'required|in:tinggi,sedang,rendah',
            'upaya_pencegahan' => 'nullable|string',
        ];
    }

    public function render()
    {
        $query = Kerawanan::with('user');

        if ($this->search) {
            $query->where(function ($q) {
                $q->where('kecamatan', 'like', '%' . $this->search . '%')
                    ->orWhere('potensi_ancaman', 'like', '%' . $this->search . '%')
                    ->orWhere('bidang', 'like', '%' . $this->search . '%')
                    ->orWhere('alamat_spesifik', 'like', '%' . $this->search . '%');
            });
        }

        if ($this->filter_tingkat_rawan) {
            $query->where('tingkat_rawan', $this->filter_tingkat_rawan);
        }

        if ($this->filter_bidang) {
            $query->where('bidang', $this->filter_bidang);
        }

        $kerawanans = $query->latest()->paginate(10);

        // Ambil semua data titik untuk dipetakan di Leaflet (hanya yang memiliki latitude & longitude)
        $mapPoints = Kerawanan::whereNotNull('latitude')
            ->whereNotNull('longitude')
            ->get()
            ->map(function ($item) {
                return [
                    'id'               => $item->id,
                    'kecamatan'        => $item->kecamatan,
                    'alamat_spesifik'  => $item->alamat_spesifik ?? $item->kecamatan,
                    'bidang'           => $item->bidang,
                    'tingkat_rawan'    => $item->tingkat_rawan,
                    'potensi_ancaman'  => $item->potensi_ancaman,
                    'upaya_pencegahan' => $item->upaya_pencegahan,
                    'sumber_informasi' => $item->sumber_informasi,
                    'status'           => $item->status_verifikasi,
                    'latitude'         => (float) $item->latitude,
                    'longitude'        => (float) $item->longitude,
                ];
            });

        // Summary Counts
        $totalRawan = Kerawanan::count();
        $totalTinggi = Kerawanan::where('tingkat_rawan', 'tinggi')->count();
        $totalSedang = Kerawanan::where('tingkat_rawan', 'sedang')->count();
        $totalRendah = Kerawanan::where('tingkat_rawan', 'rendah')->count();

        return view('livewire.kerawanan.kerawanan-index', [
            'kerawanans'  => $kerawanans,
            'mapPoints'   => $mapPoints,
            'totalRawan'  => $totalRawan,
            'totalTinggi' => $totalTinggi,
            'totalSedang' => $totalSedang,
            'totalRendah' => $totalRendah,
        ]);
    }

    public function create()
    {
        $this->resetInput();
        $this->kecamatan = 'Banjarmasin Tengah';
        $this->latitude = -3.3194;
        $this->longitude = 114.5908;
        $this->is_edit = false;
        $this->showModal = true;
    }

    public function edit($id)
    {
        $data = Kerawanan::findOrFail($id);

        $this->kerawanan_id     = $id;
        $this->kecamatan        = $data->kecamatan;
        $this->latitude         = $data->latitude;
        $this->longitude        = $data->longitude;
        $this->alamat_spesifik  = $data->alamat_spesifik;
        $this->bidang           = $data->bidang;
        $this->potensi_ancaman  = $data->potensi_ancaman;
        $this->sumber_informasi = $data->sumber_informasi;
        $this->tingkat_rawan    = $data->tingkat_rawan;
        $this->upaya_pencegahan = $data->upaya_pencegahan;
        $this->status_verifikasi = $data->status_verifikasi;

        $this->is_edit = true;
        $this->showModal = true;
    }

    public function store()
    {
        $this->validate();

        $dataToSave = [
            'kecamatan'        => $this->kecamatan,
            'latitude'         => $this->latitude,
            'longitude'        => $this->longitude,
            'alamat_spesifik'  => $this->alamat_spesifik,
            'bidang'           => $this->bidang,
            'potensi_ancaman'  => $this->potensi_ancaman,
            'sumber_informasi' => $this->sumber_informasi,
            'tingkat_rawan'    => $this->tingkat_rawan,
            'upaya_pencegahan' => $this->upaya_pencegahan,
        ];

        if (Auth::user()->role === 'admin') {
            $dataToSave['status_verifikasi'] = $this->status_verifikasi;
        }

        if ($this->is_edit) {
            $kerawanan = Kerawanan::findOrFail($this->kerawanan_id);
            $kerawanan->update($dataToSave);
            session()->flash('message', 'Data titik kerawanan berhasil diperbarui.');
        } else {
            $dataToSave['user_id'] = Auth::id();
            $dataToSave['status_verifikasi'] = Auth::user()->role === 'admin' ? 'disetujui' : 'pending';
            $kerawanan = Kerawanan::create($dataToSave);

            // Kirim notifikasi jika petugas submit laporan baru
            $admins = User::where('role', 'admin')->get();
            if ($admins->isNotEmpty()) {
                Notification::send($admins, new LaporanPetugasBaru(
                    'PETA KERAWANAN',
                    $this->kecamatan . ' - Rawan ' . ucfirst($this->tingkat_rawan),
                    Auth::user()->name,
                    route('kerawanan.index')
                ));
            }

            session()->flash('message', 'Titik kerawanan baru berhasil ditambahkan.');
        }

        $this->showModal = false;
        $this->resetInput();
        $this->dispatch('refreshMap');
    }

    public function updateStatus($id, $status)
    {
        if (Auth::user()->role !== 'admin') return;
        $validStatuses = ['pending', 'disetujui', 'ditolak'];
        if (!in_array($status, $validStatuses)) return;

        Kerawanan::findOrFail($id)->update(['status_verifikasi' => $status]);
        session()->flash('message', 'Status verifikasi kerawanan berhasil diubah menjadi ' . strtoupper($status) . '.');
        $this->dispatch('refreshMap');
    }

    public function delete($id)
    {
        $data = Kerawanan::findOrFail($id);
        if (Auth::user()->role !== 'admin' && Auth::id() !== $data->user_id) {
            session()->flash('message', 'Anda tidak berhak menghapus data ini.');
            return;
        }

        $data->delete();
        session()->flash('message', 'Data kerawanan berhasil dihapus.');
        $this->dispatch('refreshMap');
    }

    private function resetInput()
    {
        $this->reset([
            'kecamatan', 'latitude', 'longitude', 'alamat_spesifik',
            'potensi_ancaman', 'sumber_informasi', 'upaya_pencegahan', 'kerawanan_id'
        ]);
        $this->bidang = 'Ekonomi & Keuangan';
        $this->tingkat_rawan = 'sedang';
        $this->status_verifikasi = 'pending';
    }
}
