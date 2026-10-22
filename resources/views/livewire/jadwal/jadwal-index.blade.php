<div class="-m-4 sm:-m-6 lg:-m-8 p-4 sm:p-6 lg:p-8 bg-[#182a20] min-h-[calc(100vh-4rem)] relative text-slate-200">
    <div class="max-w-7xl mx-auto space-y-6">

    <!-- Header & Action -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 bg-[#24382d] p-6 rounded-2xl border border-white/5 shadow-xl">
        <div>
            <div class="flex items-center gap-3">
                <div class="p-2.5 bg-purple-500/10 border border-purple-500/20 rounded-xl text-purple-400">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                </div>
                <div>
                    <h1 class="text-xl font-black text-white tracking-tight uppercase">Jadwal & Agenda Kegiatan Intelijen</h1>
                    <p class="text-xs text-slate-400 mt-0.5">Manajemen Waktu Pelaksanaan Operasi, Rapat Koordinasi, JMS, dan Penyuluhan Hukum</p>
                </div>
            </div>
        </div>

        <button wire:click="create" class="bg-gradient-to-r from-purple-600 to-indigo-600 hover:from-purple-500 hover:to-indigo-500 text-white text-xs font-bold py-2.5 px-4 rounded-xl shadow-lg shadow-purple-600/20 transition-all active:scale-95 flex items-center gap-2 border border-purple-400/30">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
            Jadwalkan Kegiatan Baru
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
                <p class="text-[10px] font-black uppercase tracking-widest text-slate-400">Total Seluruh Agenda</p>
                <h3 class="text-2xl font-black text-white mt-1">{{ number_format($totalJadwal) }}</h3>
                <span class="text-[10px] text-slate-400">Kegiatan Terdaftar</span>
            </div>
            <div class="p-3 bg-white/5 rounded-xl text-slate-300">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
            </div>
        </div>

        <div class="bg-[#24382d] p-5 rounded-2xl border border-white/5 shadow-lg flex items-center justify-between">
            <div>
                <p class="text-[10px] font-black uppercase tracking-widest text-purple-400">Akan Dilaksanakan</p>
                <h3 class="text-2xl font-black text-purple-400 mt-1">{{ number_format($totalTerjadwal) }}</h3>
                <span class="text-[10px] text-slate-400">Status Terjadwal</span>
            </div>
            <div class="p-3 bg-purple-500/10 rounded-xl text-purple-400 border border-purple-500/20">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            </div>
        </div>

        <div class="bg-[#24382d] p-5 rounded-2xl border border-white/5 shadow-lg flex items-center justify-between">
            <div>
                <p class="text-[10px] font-black uppercase tracking-widest text-amber-400">Sedang Berlangsung</p>
                <h3 class="text-2xl font-black text-amber-400 mt-1">{{ number_format($totalBerlangsung) }}</h3>
                <span class="text-[10px] text-slate-400">Sedang Digelar</span>
            </div>
            <div class="p-3 bg-amber-500/10 rounded-xl text-amber-400 border border-amber-500/20">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
            </div>
        </div>

        <div class="bg-[#24382d] p-5 rounded-2xl border border-white/5 shadow-lg flex items-center justify-between">
            <div>
                <p class="text-[10px] font-black uppercase tracking-widest text-emerald-400">Kegiatan Selesai</p>
                <h3 class="text-2xl font-black text-emerald-400 mt-1">{{ number_format($totalSelesai) }}</h3>
                <span class="text-[10px] text-slate-400">Tuntas Terlaksana</span>
            </div>
            <div class="p-3 bg-emerald-500/10 rounded-xl text-emerald-400 border border-emerald-500/20">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            </div>
        </div>
    </div>

    <!-- Visual Activity Realization Progress Bar -->
    @if($totalJadwal > 0)
    <div class="bg-[#24382d] p-4 rounded-2xl border border-white/5 shadow-lg">
        <div class="flex justify-between items-center text-xs text-slate-300 mb-2">
            <span class="font-bold flex items-center gap-2">
                <span class="w-2 h-2 rounded-full bg-purple-400"></span>
                Visualisasi Realisasi Agenda Kegiatan Intelijen
            </span>
            <span class="text-slate-400 font-mono text-[11px]">{{ round(($totalSelesai / max($totalJadwal, 1)) * 100) }}% Tuntas Terlaksana</span>
        </div>
        <div class="w-full bg-[#182a20] rounded-full h-3 flex overflow-hidden p-0.5 border border-white/5">
            <div class="bg-purple-500 h-full rounded-l-full transition-all duration-700" style="width: {{ ($totalTerjadwal / max($totalJadwal, 1)) * 100 }}%" title="Terjadwal: {{ $totalTerjadwal }}"></div>
            <div class="bg-amber-400 h-full transition-all duration-700" style="width: {{ ($totalBerlangsung / max($totalJadwal, 1)) * 100 }}%" title="Berlangsung: {{ $totalBerlangsung }}"></div>
            <div class="bg-emerald-500 h-full rounded-r-full transition-all duration-700" style="width: {{ ($totalSelesai / max($totalJadwal, 1)) * 100 }}%" title="Selesai: {{ $totalSelesai }}"></div>
        </div>
        <div class="flex items-center gap-4 mt-2 text-[10px] text-slate-400">
            <span class="flex items-center gap-1.5"><span class="w-2 h-2 rounded-full bg-purple-500"></span> Terjadwal ({{ $totalTerjadwal }})</span>
            <span class="flex items-center gap-1.5"><span class="w-2 h-2 rounded-full bg-amber-400"></span> Berlangsung ({{ $totalBerlangsung }})</span>
            <span class="flex items-center gap-1.5"><span class="w-2 h-2 rounded-full bg-emerald-500"></span> Selesai ({{ $totalSelesai }})</span>
        </div>
    </div>
    @endif

    <!-- Table & Filters Section -->
    <div class="bg-[#24382d] rounded-2xl border border-white/5 shadow-xl overflow-hidden">
        <div class="p-5 border-b border-white/5 flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
            <div>
                <h3 class="text-base font-bold text-white">Kalender & Daftar Kegiatan</h3>
                <p class="text-xs text-slate-400">Jadwal terinci dengan penanggung jawab dan lokasi pelaksanaan.</p>
            </div>

            <div class="flex flex-wrap items-center gap-3 w-full md:w-auto">
                <input wire:model.live.debounce.300ms="search" type="text" placeholder="Cari nama kegiatan, PIC, lokasi..." class="bg-[#182a20] border border-white/10 text-slate-200 text-xs rounded-xl px-4 py-2.5 focus:ring-1 focus:ring-emerald-500 w-full sm:w-60 placeholder-slate-500">

                <select wire:model.live="filter_kategori" class="bg-[#182a20] border border-white/10 text-slate-200 text-xs rounded-xl px-3 py-2.5 focus:ring-1 focus:ring-emerald-500">
                    <option value="">Semua Kategori</option>
                    @foreach($kategoriList as $kat)
                        <option value="{{ $kat }}">{{ $kat }}</option>
                    @endforeach
                </select>

                <select wire:model.live="filter_status" class="bg-[#182a20] border border-white/10 text-slate-200 text-xs rounded-xl px-3 py-2.5 focus:ring-1 focus:ring-emerald-500">
                    <option value="">Semua Status</option>
                    <option value="terjadwal">Terjadwal</option>
                    <option value="berlangsung">Sedang Berlangsung</option>
                    <option value="selesai">Selesai</option>
                    <option value="dibatalkan">Dibatalkan</option>
                </select>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-slate-300">
                <thead class="bg-[#182a20] text-slate-400 font-black uppercase text-[10px] tracking-wider border-b border-white/5">
                    <tr>
                        <th class="px-5 py-3.5">Tanggal & Waktu</th>
                        <th class="px-5 py-3.5">Nama Kegiatan & Lokasi</th>
                        <th class="px-5 py-3.5">Kategori</th>
                        <th class="px-5 py-3.5">Penanggung Jawab / Target</th>
                        <th class="px-5 py-3.5">Status</th>
                        <th class="px-5 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/5">
                    @forelse($jadwals as $item)
                        @php
                            $isHariIni = \Carbon\Carbon::parse($item->tanggal_kegiatan)->isToday();
                            $isBesok = \Carbon\Carbon::parse($item->tanggal_kegiatan)->isTomorrow();
                        @endphp
                        <tr class="hover:bg-white/[0.02] transition {{ $isHariIni ? 'bg-purple-500/[0.04]' : '' }}">
                            <td class="px-5 py-4 whitespace-nowrap">
                                <div class="flex items-center gap-3">
                                    <div class="text-center px-3 py-2 rounded-xl border {{ $isHariIni ? 'bg-purple-500/20 border-purple-500/40 text-purple-300' : 'bg-white/5 border-white/10 text-slate-300' }}">
                                        <span class="text-xs font-black block leading-none">{{ \Carbon\Carbon::parse($item->tanggal_kegiatan)->format('d') }}</span>
                                        <span class="text-[9px] uppercase font-bold text-slate-400 block mt-0.5">{{ \Carbon\Carbon::parse($item->tanggal_kegiatan)->format('M') }}</span>
                                    </div>
                                    <div>
                                        <span class="font-bold text-white block text-xs">
                                            {{ \Carbon\Carbon::parse($item->tanggal_kegiatan)->isoFormat('dddd') }}
                                        </span>
                                        <span class="text-[10px] text-slate-400 font-mono">
                                            {{ $item->jam_mulai ? substr($item->jam_mulai, 0, 5) : '00:00' }} - {{ $item->jam_selesai ? substr($item->jam_selesai, 0, 5) : 'Selesai' }} WITA
                                        </span>
                                        @if($isHariIni)
                                            <span class="inline-block mt-0.5 text-[9px] font-black text-purple-400 bg-purple-500/10 px-1.5 py-0.2 rounded border border-purple-500/20">Hari Ini!</span>
                                        @elseif($isBesok)
                                            <span class="inline-block mt-0.5 text-[9px] font-black text-cyan-400 bg-cyan-500/10 px-1.5 py-0.2 rounded border border-cyan-500/20">Besok</span>
                                        @endif
                                    </div>
                                </div>
                            </td>

                            <td class="px-5 py-4">
                                <span class="font-bold text-white block text-[13px]">{{ $item->nama_kegiatan }}</span>
                                <div class="flex items-center gap-1.5 text-[11px] text-slate-400 mt-1">
                                    <svg class="w-3.5 h-3.5 text-emerald-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path></svg>
                                    <span class="truncate max-w-xs">{{ $item->lokasi }}</span>
                                </div>
                                @if($item->keterangan)
                                    <p class="text-[10px] text-slate-500 mt-1 italic line-clamp-1">{{ $item->keterangan }}</p>
                                @endif
                            </td>

                            <td class="px-5 py-4">
                                <span class="px-2.5 py-1 rounded-lg text-[10px] font-black uppercase tracking-wider bg-white/5 border border-white/10 text-slate-200">
                                    {{ $item->kategori }}
                                </span>
                            </td>

                            <td class="px-5 py-4">
                                <span class="font-semibold text-slate-200 block">{{ $item->penanggung_jawab }}</span>
                                @if($item->peserta_target)
                                    <span class="text-[10px] text-slate-400 block mt-0.5">Target: {{ $item->peserta_target }}</span>
                                @endif
                            </td>

                            <td class="px-5 py-4">
                                @if($item->status === 'terjadwal')
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-black uppercase bg-purple-500/10 text-purple-400 border border-purple-500/20 flex items-center gap-1.5 w-fit">
                                        <span class="w-1.5 h-1.5 rounded-full bg-purple-400"></span> Terjadwal
                                    </span>
                                @elseif($item->status === 'berlangsung')
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-black uppercase bg-amber-500/10 text-amber-400 border border-amber-500/20 flex items-center gap-1.5 w-fit animate-pulse">
                                        <span class="w-1.5 h-1.5 rounded-full bg-amber-400"></span> Berlangsung
                                    </span>
                                @elseif($item->status === 'selesai')
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-black uppercase bg-emerald-500/10 text-emerald-400 border border-emerald-500/20 flex items-center gap-1.5 w-fit">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span> Selesai
                                    </span>
                                @else
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-black uppercase bg-slate-500/10 text-slate-400 border border-slate-500/20 flex items-center gap-1.5 w-fit">
                                        <span class="w-1.5 h-1.5 rounded-full bg-slate-400"></span> Dibatalkan
                                    </span>
                                @endif
                            </td>

                            <td class="px-5 py-4 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    <div class="relative" x-data="{ openStatus: false }">
                                        <button @click="openStatus = !openStatus" title="Ubah Status" class="p-1.5 bg-white/5 hover:bg-white/10 text-slate-300 hover:text-white rounded-lg transition">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 5v.01M12 12v.01M12 19v.01M12 6a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2z"></path></svg>
                                        </button>
                                        <div x-show="openStatus" @click.away="openStatus = false" style="display: none;" class="absolute right-0 mt-1 w-36 bg-[#1a2621] border border-white/10 rounded-xl shadow-2xl py-1 z-30 text-left">
                                            <button wire:click="updateStatus({{ $item->id }}, 'terjadwal')" @click="openStatus = false" class="block w-full px-3 py-1.5 text-[11px] text-purple-300 hover:bg-white/5">Set Terjadwal</button>
                                            <button wire:click="updateStatus({{ $item->id }}, 'berlangsung')" @click="openStatus = false" class="block w-full px-3 py-1.5 text-[11px] text-amber-300 hover:bg-white/5">Set Berlangsung</button>
                                            <button wire:click="updateStatus({{ $item->id }}, 'selesai')" @click="openStatus = false" class="block w-full px-3 py-1.5 text-[11px] text-emerald-300 hover:bg-white/5">Set Selesai</button>
                                            <button wire:click="updateStatus({{ $item->id }}, 'dibatalkan')" @click="openStatus = false" class="block w-full px-3 py-1.5 text-[11px] text-rose-300 hover:bg-white/5">Set Dibatalkan</button>
                                        </div>
                                    </div>

                                    <button wire:click="edit({{ $item->id }})" title="Edit" class="p-1.5 bg-white/5 hover:bg-white/10 text-slate-300 hover:text-white rounded-lg transition">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                                    </button>
                                    <button wire:click="delete({{ $item->id }})" wire:confirm="Yakin ingin menghapus agenda kegiatan ini?" title="Hapus" class="p-1.5 bg-rose-500/10 hover:bg-rose-600 text-rose-400 hover:text-white rounded-lg transition">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-8 text-center text-slate-500">
                                Belum ada jadwal kegiatan yang sesuai filter pencarian.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-4 border-t border-white/5">
            {{ $jadwals->links() }}
        </div>
    </div>

    <!-- Modal Form (Input / Edit) -->
    @if($showModal)
    <div class="fixed inset-0 z-[100] overflow-y-auto">
        <div class="flex items-center justify-center min-h-screen p-4">
            <div class="fixed inset-0 bg-[#0f1713]/80 backdrop-blur-sm transition-opacity" wire:click="$set('showModal', false)"></div>

            <div class="relative bg-[#24382d] rounded-2xl shadow-2xl w-full max-w-xl overflow-hidden border border-white/10 z-10">
                <div class="px-6 py-5 border-b border-white/5 flex justify-between items-center bg-[#182a20]">
                    <div>
                        <h3 class="text-base font-bold text-white">{{ $is_edit ? 'Edit Jadwal Kegiatan' : 'Agenda Kegiatan Baru' }}</h3>
                        <p class="text-xs text-slate-400">Atur rincian waktu, lokasi, dan penanggung jawab kegiatan.</p>
                    </div>
                    <button wire:click="$set('showModal', false)" class="text-slate-400 hover:text-white transition">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </button>
                </div>

                <form wire:submit.prevent="store" class="p-6 space-y-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-300 mb-1">Nama Kegiatan <span class="text-rose-400">*</span></label>
                        <input wire:model="nama_kegiatan" type="text" placeholder="Misal: Rapat Koordinasi Kominda, Jaksa Masuk Sekolah..." class="w-full bg-[#182a20] border border-white/10 rounded-xl px-4 py-2.5 text-xs text-white focus:ring-1 focus:ring-emerald-500">
                        @error('nama_kegiatan') <span class="text-rose-400 text-[10px]">{{ $message }}</span> @enderror
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-slate-300 mb-1">Kategori Kegiatan <span class="text-rose-400">*</span></label>
                            <select wire:model="kategori" class="w-full bg-[#182a20] border border-white/10 rounded-xl px-4 py-2.5 text-xs text-white focus:ring-1 focus:ring-emerald-500">
                                @foreach($kategoriList as $kat)
                                    <option value="{{ $kat }}">{{ $kat }}</option>
                                @endforeach
                            </select>
                            @error('kategori') <span class="text-rose-400 text-[10px]">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-300 mb-1">Tanggal Pelaksanaan <span class="text-rose-400">*</span></label>
                            <input wire:model="tanggal_kegiatan" type="date" class="w-full bg-[#182a20] border border-white/10 rounded-xl px-4 py-2.5 text-xs text-white focus:ring-1 focus:ring-emerald-500">
                            @error('tanggal_kegiatan') <span class="text-rose-400 text-[10px]">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-slate-300 mb-1">Jam Mulai</label>
                            <input wire:model="jam_mulai" type="time" class="w-full bg-[#182a20] border border-white/10 rounded-xl px-4 py-2.5 text-xs text-white focus:ring-1 focus:ring-emerald-500">
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-300 mb-1">Jam Selesai</label>
                            <input wire:model="jam_selesai" type="time" class="w-full bg-[#182a20] border border-white/10 rounded-xl px-4 py-2.5 text-xs text-white focus:ring-1 focus:ring-emerald-500">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-300 mb-1">Lokasi / Tempat Pelaksanaan <span class="text-rose-400">*</span></label>
                        <input wire:model="lokasi" type="text" placeholder="Contoh: Aula Kejaksaan Negeri Banjarmasin, SMAN 2 Banjarmasin..." class="w-full bg-[#182a20] border border-white/10 rounded-xl px-4 py-2.5 text-xs text-white focus:ring-1 focus:ring-emerald-500">
                        @error('lokasi') <span class="text-rose-400 text-[10px]">{{ $message }}</span> @enderror
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-slate-300 mb-1">Penanggung Jawab (PIC) <span class="text-rose-400">*</span></label>
                            <input wire:model="penanggung_jawab" type="text" placeholder="Nama Jaksa / Staf..." class="w-full bg-[#182a20] border border-white/10 rounded-xl px-4 py-2.5 text-xs text-white focus:ring-1 focus:ring-emerald-500">
                            @error('penanggung_jawab') <span class="text-rose-400 text-[10px]">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-300 mb-1">Peserta / Target Sasaran</label>
                            <input wire:model="peserta_target" type="text" placeholder="Contoh: Siswa, Tokoh Agama, Kominda..." class="w-full bg-[#182a20] border border-white/10 rounded-xl px-4 py-2.5 text-xs text-white focus:ring-1 focus:ring-emerald-500">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-slate-300 mb-1">Status Kegiatan <span class="text-rose-400">*</span></label>
                            <select wire:model="status" class="w-full bg-[#182a20] border border-white/10 rounded-xl px-4 py-2.5 text-xs text-white focus:ring-1 focus:ring-emerald-500">
                                <option value="terjadwal">Terjadwal</option>
                                <option value="berlangsung">Sedang Berlangsung</option>
                                <option value="selesai">Selesai</option>
                                <option value="dibatalkan">Dibatalkan</option>
                            </select>
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-300 mb-1">Keterangan / Uraian Agenda</label>
                        <textarea wire:model="keterangan" rows="3" placeholder="Catatan teknis, rundown, persiapan perlengkapan..." class="w-full bg-[#182a20] border border-white/10 rounded-xl px-4 py-2.5 text-xs text-white focus:ring-1 focus:ring-emerald-500"></textarea>
                    </div>

                    <div class="pt-4 border-t border-white/5 flex justify-end gap-2">
                        <button type="button" wire:click="$set('showModal', false)" class="px-4 py-2.5 text-xs font-semibold text-slate-400 hover:text-white bg-white/5 rounded-xl transition">Batal</button>
                        <button type="submit" class="px-5 py-2.5 bg-gradient-to-r from-purple-600 to-indigo-600 hover:from-purple-500 hover:to-indigo-500 text-white text-xs font-bold rounded-xl shadow-lg shadow-purple-600/20 transition">Simpan Agenda</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    @endif
    </div>
</div>
