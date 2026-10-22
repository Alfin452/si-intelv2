<div class="-m-4 sm:-m-6 lg:-m-8 p-4 sm:p-6 lg:p-8 bg-[#182a20] min-h-[calc(100vh-4rem)] relative text-slate-200">
    <div class="max-w-7xl mx-auto space-y-6">

    <!-- Header & Action -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 bg-[#24382d] p-6 rounded-2xl border border-white/5 shadow-xl">
        <div>
            <div class="flex items-center gap-3">
                <div class="p-2.5 bg-rose-500/10 border border-rose-500/20 rounded-xl text-rose-400">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                </div>
                <div>
                    <h1 class="text-xl font-black text-white tracking-tight uppercase">Peta Kerawanan Intelijen</h1>
                    <p class="text-xs text-slate-400 mt-0.5">Pemetaan Geografis Titik Rawan Konflik & Ambang Gangguan Wilayah Hukum</p>
                </div>
            </div>
        </div>

        <button wire:click="create" class="bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-500 hover:to-teal-500 text-white text-xs font-bold py-2.5 px-4 rounded-xl shadow-lg shadow-emerald-600/20 transition-all active:scale-95 flex items-center gap-2 border border-emerald-400/30">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
            Tambah Titik Rawan
        </button>
    </div>

    <!-- Alert Flash Message -->
    @if (session()->has('message'))
        <div class="bg-emerald-500/10 border-l-4 border-emerald-500 p-4 rounded-xl text-emerald-300 text-xs flex items-center justify-between shadow-lg">
            <span class="font-medium">{{ session('message') }}</span>
        </div>
    @endif

    <!-- Statistic Summary Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-[#24382d] p-5 rounded-2xl border border-white/5 shadow-lg flex items-center justify-between">
            <div>
                <p class="text-[10px] font-black uppercase tracking-widest text-slate-400">Total Titik Kerawanan</p>
                <h3 class="text-2xl font-black text-white mt-1">{{ number_format($totalRawan) }}</h3>
                <span class="text-[10px] text-slate-400">Terdaftar di sistem</span>
            </div>
            <div class="p-3 bg-white/5 rounded-xl text-slate-300">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"></path></svg>
            </div>
        </div>

        <div class="bg-[#24382d] p-5 rounded-2xl border border-white/5 shadow-lg flex items-center justify-between">
            <div>
                <p class="text-[10px] font-black uppercase tracking-widest text-rose-400">Tingkat Rawan Tinggi</p>
                <h3 class="text-2xl font-black text-rose-400 mt-1">{{ number_format($totalTinggi) }}</h3>
                <span class="text-[10px] text-slate-400">Prioritas Atensi</span>
            </div>
            <div class="p-3 bg-rose-500/10 rounded-xl text-rose-400 border border-rose-500/20">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
            </div>
        </div>

        <div class="bg-[#24382d] p-5 rounded-2xl border border-white/5 shadow-lg flex items-center justify-between">
            <div>
                <p class="text-[10px] font-black uppercase tracking-widest text-amber-400">Tingkat Rawan Sedang</p>
                <h3 class="text-2xl font-black text-amber-400 mt-1">{{ number_format($totalSedang) }}</h3>
                <span class="text-[10px] text-slate-400">Pengawasan Rutin</span>
            </div>
            <div class="p-3 bg-amber-500/10 rounded-xl text-amber-400 border border-amber-500/20">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            </div>
        </div>

        <div class="bg-[#24382d] p-5 rounded-2xl border border-white/5 shadow-lg flex items-center justify-between">
            <div>
                <p class="text-[10px] font-black uppercase tracking-widest text-emerald-400">Tingkat Rawan Rendah</p>
                <h3 class="text-2xl font-black text-emerald-400 mt-1">{{ number_format($totalRendah) }}</h3>
                <span class="text-[10px] text-slate-400">Kondisi Kondusif</span>
            </div>
            <div class="p-3 bg-emerald-500/10 rounded-xl text-emerald-400 border border-emerald-500/20">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            </div>
        </div>
    </div>

    <!-- Interactive Geographic Map Section -->
    <div class="bg-[#24382d] rounded-2xl p-5 border border-white/5 shadow-xl space-y-4">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3 pb-3 border-b border-white/5">
            <div>
                <h2 class="text-base font-bold text-white flex items-center gap-2">
                    <span class="w-2.5 h-2.5 rounded-full bg-emerald-500 animate-ping"></span>
                    Visualisasi Peta Digital (OpenStreetMap)
                </h2>
                <p class="text-xs text-slate-400 mt-0.5">Klik marker untuk melihat detail intelijen dan potensi ancaman pada lokasi terkait.</p>
            </div>

            <!-- Legend Badge -->
            <div class="flex items-center gap-3 text-[11px] font-semibold bg-[#182a20] px-3.5 py-1.5 rounded-xl border border-white/5">
                <span class="text-slate-400">Keterangan:</span>
                <span class="flex items-center gap-1.5 text-rose-400">
                    <span class="w-2.5 h-2.5 rounded-full bg-rose-500"></span> Tinggi
                </span>
                <span class="flex items-center gap-1.5 text-amber-400">
                    <span class="w-2.5 h-2.5 rounded-full bg-amber-500"></span> Sedang
                </span>
                <span class="flex items-center gap-1.5 text-emerald-400">
                    <span class="w-2.5 h-2.5 rounded-full bg-emerald-500"></span> Rendah
                </span>
            </div>
        </div>

        <!-- Map Container with Alpine.js -->
        <script>
            window.__kerawananMapPoints = @json($mapPoints);
        </script>
        <div 
            wire:ignore 
            x-data="{
                init() {
                    this.$nextTick(() => {
                        window.initKerawananMainMap(this.$refs.mainMapContainer, window.__kerawananMapPoints);
                    });
                    Livewire.on('refreshMap', () => {
                        this.$nextTick(() => {
                            window.initKerawananMainMap(this.$refs.mainMapContainer, window.__kerawananMapPoints);
                        });
                    });
                }
            }"
            class="relative w-full h-[450px] rounded-xl overflow-hidden border border-white/10 shadow-inner z-10"
        >
            <div x-ref="mainMapContainer" id="kerawanan-main-map" class="w-full h-full bg-[#182a20]" style="min-height: 450px; height: 450px;"></div>
        </div>
    </div>

    <!-- Table & Filters Section -->
    <div class="bg-[#24382d] rounded-2xl border border-white/5 shadow-xl overflow-hidden">
        <div class="p-5 border-b border-white/5 flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
            <div>
                <h3 class="text-base font-bold text-white">Daftar Titik Kerawanan Wilayah</h3>
                <p class="text-xs text-slate-400">Tabel data detail kerawanan yang terdokumentasi dalam sistem.</p>
            </div>

            <div class="flex flex-wrap items-center gap-3 w-full md:w-auto">
                <input wire:model.live.debounce.300ms="search" type="text" placeholder="Cari kecamatan, ancaman..." class="bg-[#182a20] border border-white/10 text-slate-200 text-xs rounded-xl px-4 py-2.5 focus:ring-1 focus:ring-emerald-500 w-full sm:w-60 placeholder-slate-500">

                <select wire:model.live="filter_tingkat_rawan" class="bg-[#182a20] border border-white/10 text-slate-200 text-xs rounded-xl px-3 py-2.5 focus:ring-1 focus:ring-emerald-500">
                    <option value="">Semua Tingkat</option>
                    <option value="tinggi">Rawan Tinggi</option>
                    <option value="sedang">Rawan Sedang</option>
                    <option value="rendah">Rawan Rendah</option>
                </select>

                <select wire:model.live="filter_bidang" class="bg-[#182a20] border border-white/10 text-slate-200 text-xs rounded-xl px-3 py-2.5 focus:ring-1 focus:ring-emerald-500">
                    <option value="">Semua Bidang</option>
                    <option value="Ekonomi & Keuangan">Ekonomi & Keuangan</option>
                    <option value="Pertahanan & Keamanan">Pertahanan & Keamanan</option>
                    <option value="Sosial Budaya">Sosial Budaya</option>
                    <option value="Politik & Ideologi">Politik & Ideologi</option>
                    <option value="Ideologi & Ketertiban">Ideologi & Ketertiban</option>
                </select>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-slate-300">
                <thead class="bg-[#182a20] text-slate-400 font-black uppercase text-[10px] tracking-wider border-b border-white/5">
                    <tr>
                        <th class="px-5 py-3.5">Kecamatan & Titik</th>
                        <th class="px-5 py-3.5">Koordinat (Lat, Lng)</th>
                        <th class="px-5 py-3.5">Bidang Intelijen</th>
                        <th class="px-5 py-3.5">Potensi Ancaman</th>
                        <th class="px-5 py-3.5">Tingkat Rawan</th>
                        <th class="px-5 py-3.5">Status</th>
                        <th class="px-5 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/5">
                    @forelse($kerawanans as $item)
                        <tr class="hover:bg-white/[0.02] transition">
                            <td class="px-5 py-4">
                                <span class="font-bold text-white block">{{ $item->kecamatan }}</span>
                                <span class="text-[11px] text-slate-400">{{ $item->alamat_spesifik ?? '-' }}</span>
                            </td>
                            <td class="px-5 py-4 font-mono text-[11px] text-emerald-400">
                                {{ $item->latitude ? number_format($item->latitude, 5) : '-' }}, {{ $item->longitude ? number_format($item->longitude, 5) : '-' }}
                            </td>
                            <td class="px-5 py-4 font-semibold text-slate-200">
                                {{ $item->bidang }}
                            </td>
                            <td class="px-5 py-4 max-w-xs">
                                <p class="line-clamp-2 text-slate-300">{{ $item->potensi_ancaman }}</p>
                                @if($item->upaya_pencegahan)
                                    <p class="text-[10px] text-slate-500 mt-1 italic">Upaya: {{ Str::limit($item->upaya_pencegahan, 40) }}</p>
                                @endif
                            </td>
                            <td class="px-5 py-4">
                                @if($item->tingkat_rawan === 'tinggi')
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-black uppercase bg-rose-500/10 text-rose-400 border border-rose-500/20">Tinggi</span>
                                @elseif($item->tingkat_rawan === 'sedang')
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-black uppercase bg-amber-500/10 text-amber-400 border border-amber-500/20">Sedang</span>
                                @else
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-black uppercase bg-emerald-500/10 text-emerald-400 border border-emerald-500/20">Rendah</span>
                                @endif
                            </td>
                            <td class="px-5 py-4">
                                @if($item->status_verifikasi === 'disetujui')
                                    <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-emerald-500/10 text-emerald-300">Disetujui</span>
                                @elseif($item->status_verifikasi === 'ditolak')
                                    <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-rose-500/10 text-rose-300">Ditolak</span>
                                @else
                                    <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-amber-500/10 text-amber-300">Pending</span>
                                @endif
                            </td>
                            <td class="px-5 py-4 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    @if(auth()->user()->role === 'admin' && $item->status_verifikasi === 'pending')
                                        <button wire:click="updateStatus({{ $item->id }}, 'disetujui')" title="Setujui" class="p-1.5 bg-emerald-500/20 hover:bg-emerald-500 text-emerald-400 hover:text-white rounded-lg transition">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                        </button>
                                        <button wire:click="updateStatus({{ $item->id }}, 'ditolak')" title="Tolak" class="p-1.5 bg-rose-500/20 hover:bg-rose-500 text-rose-400 hover:text-white rounded-lg transition">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                                        </button>
                                    @endif
                                    <button wire:click="edit({{ $item->id }})" title="Edit" class="p-1.5 bg-white/5 hover:bg-white/10 text-slate-300 hover:text-white rounded-lg transition">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                                    </button>
                                    <button wire:click="delete({{ $item->id }})" wire:confirm="Hapus data titik kerawanan ini?" title="Hapus" class="p-1.5 bg-rose-500/10 hover:bg-rose-600 text-rose-400 hover:text-white rounded-lg transition">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-5 py-8 text-center text-slate-500">
                                Belum ada data titik kerawanan yang sesuai kriteria pencarian.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-4 border-t border-white/5">
            {{ $kerawanans->links() }}
        </div>
    </div>

    <!-- Modal Form (Input / Edit dengan Mini Picker Map) -->
    @if($showModal)
    <div class="fixed inset-0 z-[100] overflow-y-auto">
        <div class="flex items-center justify-center min-h-screen p-4">
            <div class="fixed inset-0 bg-[#0f1713]/80 backdrop-blur-sm transition-opacity" wire:click="$set('showModal', false)"></div>

            <div class="relative bg-[#24382d] rounded-2xl shadow-2xl w-full max-w-2xl overflow-hidden border border-white/10 z-10">
                <div class="px-6 py-5 border-b border-white/5 flex justify-between items-center bg-[#182a20]">
                    <div>
                        <h3 class="text-base font-bold text-white">{{ $is_edit ? 'Edit Titik Kerawanan' : 'Tambah Titik Kerawanan Baru' }}</h3>
                        <p class="text-xs text-slate-400">Tentukan letak geografis dan analisis potensi kerawanan.</p>
                    </div>
                    <button wire:click="$set('showModal', false)" class="text-slate-400 hover:text-white transition">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </button>
                </div>

                <form wire:submit.prevent="store" class="p-6 space-y-4">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-slate-300 mb-1">Kecamatan <span class="text-rose-400">*</span></label>
                            <select wire:model.live="kecamatan" class="w-full bg-[#182a20] border border-white/10 rounded-xl px-4 py-2.5 text-xs text-white focus:ring-1 focus:ring-emerald-500">
                                @foreach(array_keys($daftarKecamatan) as $kec)
                                    <option value="{{ $kec }}">{{ $kec }}</option>
                                @endforeach
                            </select>
                            @error('kecamatan') <span class="text-rose-400 text-[10px]">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-300 mb-1">Bidang Intelijen <span class="text-rose-400">*</span></label>
                            <select wire:model="bidang" class="w-full bg-[#182a20] border border-white/10 rounded-xl px-4 py-2.5 text-xs text-white focus:ring-1 focus:ring-emerald-500">
                                <option value="Ekonomi & Keuangan">Ekonomi & Keuangan</option>
                                <option value="Pertahanan & Keamanan">Pertahanan & Keamanan</option>
                                <option value="Sosial Budaya">Sosial Budaya</option>
                                <option value="Politik & Ideologi">Politik & Ideologi</option>
                                <option value="Ideologi & Ketertiban">Ideologi & Ketertiban</option>
                            </select>
                            @error('bidang') <span class="text-rose-400 text-[10px]">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <!-- Mini Picker Map with Alpine.js -->
                    <div>
                        <div class="flex justify-between items-center mb-1.5">
                            <label class="block text-xs font-semibold text-slate-300">
                                Tentukan Titik di Peta (Klik / Geser marker untuk auto-fill koordinat)
                            </label>
                            <span class="text-[10px] text-emerald-400 font-mono font-bold bg-emerald-500/10 px-2 py-0.5 rounded border border-emerald-500/20">
                                Lat: {{ $latitude ?? '-' }}, Lng: {{ $longitude ?? '-' }}
                            </span>
                        </div>
                        <div 
                            wire:ignore
                            x-data="{
                                init() {
                                    this.$nextTick(() => {
                                        window.initKerawananPickerMap(this.$refs.pickerContainer, $wire);
                                    });
                                }
                            }"
                            class="relative w-full h-52 rounded-xl overflow-hidden border border-white/10 shadow-inner z-10"
                        >
                            <div x-ref="pickerContainer" id="kerawanan-picker-map" class="w-full h-full bg-[#182a20]" style="min-height: 208px; height: 208px;"></div>
                        </div>
                        <p class="text-[10px] text-slate-400 mt-1">💡 Klik lokasi di peta atau geser pin marker untuk memperbarui koordinat secara presisi.</p>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-slate-300 mb-1">Latitude <span class="text-rose-400">*</span></label>
                            <input wire:model.live.debounce.400ms="latitude" type="text" placeholder="-3.31940" class="w-full bg-[#182a20] border border-white/10 rounded-xl px-4 py-2 text-xs font-mono text-emerald-400 focus:ring-1 focus:ring-emerald-500">
                            @error('latitude') <span class="text-rose-400 text-[10px]">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-300 mb-1">Longitude <span class="text-rose-400">*</span></label>
                            <input wire:model.live.debounce.400ms="longitude" type="text" placeholder="114.59080" class="w-full bg-[#182a20] border border-white/10 rounded-xl px-4 py-2 text-xs font-mono text-emerald-400 focus:ring-1 focus:ring-emerald-500">
                            @error('longitude') <span class="text-rose-400 text-[10px]">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-300 mb-1">Alamat Spesifik / Nama Lokasi</label>
                        <input wire:model="alamat_spesifik" type="text" placeholder="Contoh: Kawasan Pasar Sudimampir, Dermaga Trisakti..." class="w-full bg-[#182a20] border border-white/10 rounded-xl px-4 py-2.5 text-xs text-white focus:ring-1 focus:ring-emerald-500">
                        @error('alamat_spesifik') <span class="text-rose-400 text-[10px]">{{ $message }}</span> @enderror
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-slate-300 mb-1">Tingkat Kerawanan <span class="text-rose-400">*</span></label>
                            <select wire:model="tingkat_rawan" class="w-full bg-[#182a20] border border-white/10 rounded-xl px-4 py-2.5 text-xs text-white focus:ring-1 focus:ring-emerald-500">
                                <option value="tinggi">🔴 Tinggi (Perlu Tindakan Khusus)</option>
                                <option value="sedang">🟡 Sedang (Pantauan Rutin)</option>
                                <option value="rendah">🟢 Rendah (Kondusif)</option>
                            </select>
                            @error('tingkat_rawan') <span class="text-rose-400 text-[10px]">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-300 mb-1">Sumber Informasi</label>
                            <input wire:model="sumber_informasi" type="text" placeholder="Misal: Informan / Laporan Masyarakat" class="w-full bg-[#182a20] border border-white/10 rounded-xl px-4 py-2.5 text-xs text-white focus:ring-1 focus:ring-emerald-500">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-300 mb-1">Potensi Ancaman / Permasalahan <span class="text-rose-400">*</span></label>
                        <textarea wire:model="potensi_ancaman" rows="3" placeholder="Uraikan potensi ancaman atau isu kerawanan di titik ini..." class="w-full bg-[#182a20] border border-white/10 rounded-xl px-4 py-2.5 text-xs text-white focus:ring-1 focus:ring-emerald-500"></textarea>
                        @error('potensi_ancaman') <span class="text-rose-400 text-[10px]">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-300 mb-1">Upaya Pencegahan / Saran Tindak Lanjut</label>
                        <textarea wire:model="upaya_pencegahan" rows="2" placeholder="Langkah mitigasi yang disarankan pimpinan..." class="w-full bg-[#182a20] border border-white/10 rounded-xl px-4 py-2.5 text-xs text-white focus:ring-1 focus:ring-emerald-500"></textarea>
                    </div>

                    @if(auth()->user()->role === 'admin')
                    <div>
                        <label class="block text-xs font-semibold text-slate-300 mb-1">Status Verifikasi</label>
                        <select wire:model="status_verifikasi" class="w-full bg-[#182a20] border border-white/10 rounded-xl px-4 py-2.5 text-xs text-white focus:ring-1 focus:ring-emerald-500">
                            <option value="pending">Pending</option>
                            <option value="disetujui">Disetujui</option>
                            <option value="ditolak">Ditolak</option>
                        </select>
                    </div>
                    @endif

                    <div class="pt-4 border-t border-white/5 flex justify-end gap-2">
                        <button type="button" wire:click="$set('showModal', false)" class="px-4 py-2.5 text-xs font-semibold text-slate-400 hover:text-white bg-white/5 rounded-xl transition">Batal</button>
                        <button type="submit" class="px-5 py-2.5 bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-500 hover:to-teal-500 text-white text-xs font-bold rounded-xl shadow-lg shadow-emerald-600/20 transition">Simpan Titik</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    @endif
    </div>
</div>
