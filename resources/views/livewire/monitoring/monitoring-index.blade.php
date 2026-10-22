<div class="-m-4 sm:-m-6 lg:-m-8 p-4 sm:p-6 lg:p-8 bg-[#182a20] min-h-[calc(100vh-4rem)] relative text-slate-200">
    <div class="max-w-7xl mx-auto space-y-6">

    <!-- Header & Action -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 bg-[#24382d] p-6 rounded-2xl border border-white/5 shadow-xl">
        <div>
            <div class="flex items-center gap-3">
                <div class="p-2.5 bg-blue-500/10 border border-blue-500/20 rounded-xl text-blue-400">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>
                </div>
                <div>
                    <h1 class="text-xl font-black text-white tracking-tight uppercase">Monitoring Kasus & Kinerja Pegawai</h1>
                    <p class="text-xs text-slate-400 mt-0.5">Sistem Kendali Terpadu Pelacakan Kasus Laporan & Evaluasi Produktivitas Personil</p>
                </div>
            </div>
        </div>

        <div class="flex items-center gap-3">
            <a href="{{ route('reports.user-stats') }}" target="_blank" class="bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-500 hover:to-teal-500 text-white text-xs font-bold py-2.5 px-4 rounded-xl shadow-lg shadow-emerald-600/20 transition-all active:scale-95 flex items-center gap-2 border border-emerald-400/30">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
                Cetak Rekap Kinerja (PDF)
            </a>
        </div>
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
                <p class="text-[10px] font-black uppercase tracking-widest text-slate-400">Total Kasus & Berkas</p>
                <h3 class="text-2xl font-black text-white mt-1">{{ number_format($totalKasus) }}</h3>
                <span class="text-[10px] text-slate-400">Lintas Seluruh Modul</span>
            </div>
            <div class="p-3 bg-white/5 rounded-xl text-slate-300">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
            </div>
        </div>

        <div class="bg-[#24382d] p-5 rounded-2xl border border-white/5 shadow-lg flex items-center justify-between">
            <div>
                <p class="text-[10px] font-black uppercase tracking-widest text-emerald-400">Kasus Disetujui</p>
                <h3 class="text-2xl font-black text-emerald-400 mt-1">{{ number_format($totalDisetujui) }}</h3>
                <span class="text-[10px] text-slate-400">Terverifikasi Pimpinan</span>
            </div>
            <div class="p-3 bg-emerald-500/10 rounded-xl text-emerald-400 border border-emerald-500/20">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            </div>
        </div>

        <div class="bg-[#24382d] p-5 rounded-2xl border border-white/5 shadow-lg flex items-center justify-between">
            <div>
                <p class="text-[10px] font-black uppercase tracking-widest text-amber-400">Menunggu Verifikasi</p>
                <h3 class="text-2xl font-black text-amber-400 mt-1">{{ number_format($totalPending) }}</h3>
                <span class="text-[10px] text-slate-400">Perlu Tindak Lanjut</span>
            </div>
            <div class="p-3 bg-amber-500/10 rounded-xl text-amber-400 border border-amber-500/20">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            </div>
        </div>

        <div class="bg-[#24382d] p-5 rounded-2xl border border-white/5 shadow-lg flex items-center justify-between">
            <div>
                <p class="text-[10px] font-black uppercase tracking-widest text-rose-400">Laporan Ditolak</p>
                <h3 class="text-2xl font-black text-rose-400 mt-1">{{ number_format($totalDitolak) }}</h3>
                <span class="text-[10px] text-slate-400">Perlu Revisi Staf</span>
            </div>
            <div class="p-3 bg-rose-500/10 rounded-xl text-rose-400 border border-rose-500/20">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            </div>
        </div>
    </div>

    <!-- Tab Navigation -->
    <div class="flex items-center gap-2 border-b border-white/10 pb-2">
        <button wire:click="$set('activeTab', 'kasus')" class="flex items-center gap-2 px-5 py-2.5 rounded-xl text-xs font-bold transition-all {{ $activeTab === 'kasus' ? 'bg-emerald-600 text-white shadow-lg shadow-emerald-600/20' : 'bg-[#24382d] text-slate-400 hover:text-white' }}">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
            Monitoring Kasus & Laporan
        </button>

        <button wire:click="$set('activeTab', 'kinerja')" class="flex items-center gap-2 px-5 py-2.5 rounded-xl text-xs font-bold transition-all {{ $activeTab === 'kinerja' ? 'bg-emerald-600 text-white shadow-lg shadow-emerald-600/20' : 'bg-[#24382d] text-slate-400 hover:text-white' }}">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
            Laporan Kinerja Personil
        </button>
    </div>

    <!-- TAB 1: MONITORING ALUR KASUS LAPORAN -->
    @if($activeTab === 'kasus')
    <div class="bg-[#24382d] rounded-2xl border border-white/5 shadow-xl overflow-hidden">
        <!-- Filter Bar -->
        <div class="p-5 border-b border-white/5 flex flex-col lg:flex-row justify-between items-start lg:items-center gap-4">
            <div>
                <h3 class="text-base font-bold text-white">Alur Pelacakan Kasus Laporan</h3>
                <p class="text-xs text-slate-400">Monitoring real-time seluruh berkas dari petugas lapangan hingga disposisi pimpinan.</p>
            </div>

            <div class="flex flex-wrap items-center gap-2.5 w-full lg:w-auto">
                <input wire:model.live.debounce.300ms="search" type="text" placeholder="Cari kasus, nomor, petugas..." class="bg-[#182a20] border border-white/10 text-slate-200 text-xs rounded-xl px-4 py-2 focus:ring-1 focus:ring-emerald-500 w-full sm:w-52 placeholder-slate-500">

                <select wire:model.live="filter_modul" class="bg-[#182a20] border border-white/10 text-slate-200 text-xs rounded-xl px-3 py-2 focus:ring-1 focus:ring-emerald-500">
                    <option value="">Semua Modul</option>
                    <option value="LAPINHAR">Lapinhar</option>
                    <option value="DPO">DPO</option>
                    <option value="WNA">WNA</option>
                    <option value="ORMAS">Ormas</option>
                    <option value="PAM SDO">PAM SDO</option>
                    <option value="JMS">JMS</option>
                    <option value="KERAWANAN">Kerawanan</option>
                </select>

                <select wire:model.live="filter_status" class="bg-[#182a20] border border-white/10 text-slate-200 text-xs rounded-xl px-3 py-2 focus:ring-1 focus:ring-emerald-500">
                    <option value="">Semua Status</option>
                    <option value="pending">Pending</option>
                    <option value="disetujui">Disetujui</option>
                    <option value="ditolak">Ditolak</option>
                </select>

                <div class="flex items-center gap-1.5 bg-[#182a20] px-3 py-1.5 rounded-xl border border-white/10">
                    <span class="text-[10px] text-slate-400 font-bold">Periode:</span>
                    <input wire:model.live="tanggal_mulai" type="date" class="bg-transparent border-0 text-slate-200 text-xs p-0 focus:ring-0">
                    <span class="text-slate-500 text-xs">-</span>
                    <input wire:model.live="tanggal_selesai" type="date" class="bg-transparent border-0 text-slate-200 text-xs p-0 focus:ring-0">
                </div>
            </div>
        </div>

        <!-- Table of Cases -->
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-slate-300">
                <thead class="bg-[#182a20] text-slate-400 font-black uppercase text-[10px] tracking-wider border-b border-white/5">
                    <tr>
                        <th class="px-5 py-3.5">Modul & Waktu</th>
                        <th class="px-5 py-3.5">Nomor / Identitas Kasus</th>
                        <th class="px-5 py-3.5">Uraian / Perkembangan Kasus</th>
                        <th class="px-5 py-3.5">Petugas Pelapor</th>
                        <th class="px-5 py-3.5">Status Verifikasi</th>
                        <th class="px-5 py-3.5 text-right">Aksi & Disposisi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/5">
                    @forelse($cases as $case)
                        <tr class="hover:bg-white/[0.02] transition">
                            <td class="px-5 py-4 whitespace-nowrap">
                                <span class="px-2.5 py-1 rounded-md text-[10px] font-black uppercase tracking-wider border {{ $case->badge_color }}">
                                    {{ $case->modul }}
                                </span>
                                <span class="text-[10px] text-slate-400 block mt-1.5">
                                    {{ \Carbon\Carbon::parse($case->tanggal)->isoFormat('D MMM YYYY, HH:mm') }}
                                </span>
                            </td>

                            <td class="px-5 py-4 font-semibold text-white max-w-xs">
                                <a href="{{ $case->url }}" wire:navigate class="hover:text-emerald-400 transition underline-offset-2 hover:underline">
                                    {{ $case->nomor_identitas }}
                                </a>
                            </td>

                            <td class="px-5 py-4 max-w-sm">
                                <p class="line-clamp-2 text-slate-300 leading-relaxed">{{ $case->perihal_kasus }}</p>
                            </td>

                            <td class="px-5 py-4 whitespace-nowrap">
                                <span class="font-bold text-slate-200 block">{{ $case->petugas }}</span>
                                <span class="text-[10px] text-slate-500">Personil Lapangan</span>
                            </td>

                            <td class="px-5 py-4 whitespace-nowrap">
                                @if($case->status === 'disetujui')
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-emerald-500/10 text-emerald-300 border border-emerald-500/20 flex items-center gap-1.5 w-fit">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span> Disetujui
                                    </span>
                                @elseif($case->status === 'ditolak')
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-rose-500/10 text-rose-300 border border-rose-500/20 flex items-center gap-1.5 w-fit">
                                        <span class="w-1.5 h-1.5 rounded-full bg-rose-400"></span> Ditolak
                                    </span>
                                @else
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-amber-500/10 text-amber-300 border border-amber-500/20 flex items-center gap-1.5 w-fit animate-pulse">
                                        <span class="w-1.5 h-1.5 rounded-full bg-amber-400"></span> Menunggu
                                    </span>
                                @endif
                            </td>

                            <td class="px-5 py-4 text-right whitespace-nowrap">
                                <div class="flex items-center justify-end gap-2">
                                    @if(auth()->user()->role === 'admin' && $case->status === 'pending')
                                        <button wire:click="updateStatusKasus('{{ $case->modul }}', {{ $case->id }}, 'disetujui')" title="Setujui Berkas" class="p-1.5 bg-emerald-500/20 hover:bg-emerald-500 text-emerald-400 hover:text-white rounded-lg transition">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                        </button>
                                        <button wire:click="updateStatusKasus('{{ $case->modul }}', {{ $case->id }}, 'ditolak')" title="Tolak Berkas" class="p-1.5 bg-rose-500/20 hover:bg-rose-500 text-rose-400 hover:text-white rounded-lg transition">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                                        </button>
                                    @endif
                                    <a href="{{ $case->url }}" wire:navigate title="Buka Modul Terkait" class="p-1.5 bg-white/5 hover:bg-white/10 text-slate-300 hover:text-white rounded-lg transition">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path></svg>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-8 text-center text-slate-500">
                                Tidak ada data kasus atau laporan pada rentang filter ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-4 border-t border-white/5">
            {{ $cases->links() }}
        </div>
    </div>
    @endif

    <!-- TAB 2: LAPORAN KINERJA PEGAWAI / PERSONIL -->
    @if($activeTab === 'kinerja')
    <div class="space-y-6">
        <!-- Leaderboard Top 3 Performers -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            @foreach($pegawaiList->take(3) as $index => $top)
                <div class="bg-[#24382d] p-5 rounded-2xl border border-white/5 shadow-lg relative overflow-hidden">
                    <div class="absolute -right-4 -bottom-4 text-white/5 font-black text-7xl select-none">#{{ $index + 1 }}</div>
                    <div class="flex items-center gap-3.5 relative z-10">
                        <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-emerald-500 to-teal-700 flex items-center justify-center text-white font-black text-base shadow-lg border border-emerald-400/30">
                            {{ substr($top->name, 0, 1) }}
                        </div>
                        <div>
                            <span class="text-[9px] font-black uppercase tracking-widest text-emerald-400">Peringkat #{{ $index + 1 }} Produktivitas</span>
                            <h4 class="text-sm font-bold text-white truncate max-w-[180px]">{{ $top->name }}</h4>
                            <p class="text-[10px] text-slate-400">{{ $top->jabatan }}</p>
                        </div>
                    </div>
                    <div class="mt-4 pt-3 border-t border-white/5 flex justify-between items-center text-xs relative z-10">
                        <span class="text-slate-400 text-[11px]">Total Kontribusi:</span>
                        <span class="font-bold text-white">{{ $top->total_input }} Dokumen</span>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Tabel Detail Kinerja Seluruh Pegawai -->
        <div class="bg-[#24382d] rounded-2xl border border-white/5 shadow-xl overflow-hidden">
            <div class="p-5 border-b border-white/5 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
                <div>
                    <h3 class="text-base font-bold text-white">Rekapitulasi Kinerja Personil Intelijen</h3>
                    <p class="text-xs text-slate-400">Tingkat produktivitas penginputan berkas operasional dan persentase persetujuan pimpinan.</p>
                </div>

                <input wire:model.live.debounce.300ms="search_pegawai" type="text" placeholder="Cari nama personil / NIP..." class="bg-[#182a20] border border-white/10 text-slate-200 text-xs rounded-xl px-4 py-2 focus:ring-1 focus:ring-emerald-500 w-full sm:w-64 placeholder-slate-500">
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs text-slate-300">
                    <thead class="bg-[#182a20] text-slate-400 font-black uppercase text-[10px] tracking-wider border-b border-white/5">
                        <tr>
                            <th class="px-5 py-3.5">Personil Intelijen</th>
                            <th class="px-5 py-3.5">NIP / Jabatan</th>
                            <th class="px-5 py-3.5 text-center">Lapinhar</th>
                            <th class="px-5 py-3.5 text-center">DPO</th>
                            <th class="px-5 py-3.5 text-center">WNA</th>
                            <th class="px-5 py-3.5 text-center">Ormas</th>
                            <th class="px-5 py-3.5 text-center">PAM</th>
                            <th class="px-5 py-3.5 text-center">JMS</th>
                            <th class="px-5 py-3.5 text-center">Kerawanan</th>
                            <th class="px-5 py-3.5 text-center font-bold text-white">Total Berkas</th>
                            <th class="px-5 py-3.5">Approval Rate</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-white/5">
                        @forelse($pegawaiList as $pegawai)
                            <tr class="hover:bg-white/[0.02] transition">
                                <td class="px-5 py-4 whitespace-nowrap">
                                    <div class="flex items-center gap-3">
                                        <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-emerald-500 to-teal-700 flex items-center justify-center text-white font-black text-xs shrink-0 shadow-md">
                                            {{ substr($pegawai->name, 0, 1) }}
                                        </div>
                                        <div>
                                            <span class="font-bold text-white block">{{ $pegawai->name }}</span>
                                            <span class="text-[10px] text-emerald-400 uppercase tracking-widest font-bold">{{ $pegawai->role }}</span>
                                        </div>
                                    </div>
                                </td>

                                <td class="px-5 py-4 whitespace-nowrap">
                                    <span class="text-slate-200 block font-medium">{{ $pegawai->jabatan }}</span>
                                    <span class="text-[10px] text-slate-500 font-mono">{{ $pegawai->nip }}</span>
                                </td>

                                <td class="px-5 py-4 text-center font-semibold text-blue-400">{{ $pegawai->breakdown['lapinhar'] }}</td>
                                <td class="px-5 py-4 text-center font-semibold text-rose-400">{{ $pegawai->breakdown['dpo'] }}</td>
                                <td class="px-5 py-4 text-center font-semibold text-amber-400">{{ $pegawai->breakdown['wna'] }}</td>
                                <td class="px-5 py-4 text-center font-semibold text-indigo-400">{{ $pegawai->breakdown['ormas'] }}</td>
                                <td class="px-5 py-4 text-center font-semibold text-emerald-400">{{ $pegawai->breakdown['pam'] }}</td>
                                <td class="px-5 py-4 text-center font-semibold text-purple-400">{{ $pegawai->breakdown['jms'] }}</td>
                                <td class="px-5 py-4 text-center font-semibold text-teal-400">{{ $pegawai->breakdown['kerawanan'] }}</td>

                                <td class="px-5 py-4 text-center">
                                    <span class="px-2.5 py-1 bg-white/10 rounded-lg font-black text-white text-xs">
                                        {{ $pegawai->total_input }}
                                    </span>
                                </td>

                                <td class="px-5 py-4 whitespace-nowrap">
                                    <div class="flex items-center gap-2">
                                        <div class="w-20 bg-black/30 rounded-full h-1.5 overflow-hidden border border-white/5">
                                            <div class="h-1.5 rounded-full bg-emerald-500" style="width: {{ $pegawai->approval_rate }}%;"></div>
                                        </div>
                                        <span class="text-[11px] font-bold text-emerald-400">{{ $pegawai->approval_rate }}%</span>
                                    </div>
                                    <span class="text-[10px] text-slate-500 block mt-0.5">{{ $pegawai->total_approved }} Disetujui</span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="11" class="px-5 py-8 text-center text-slate-500">
                                    Tidak ada data personil yang sesuai pencarian.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    @endif
    </div>
</div>
