<div wire:poll.15s class="-m-4 sm:-m-6 lg:-m-8 p-4 sm:p-6 lg:p-8 bg-[#182a20] min-h-[calc(100vh-4rem)] text-slate-200 font-sans relative">
    
    <style>
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .animate-fade-in-up {
            animation: fadeInUp 0.6s ease-out forwards;
            opacity: 0;
        }
        .delay-100 { animation-delay: 100ms; }
        .delay-200 { animation-delay: 200ms; }
        .delay-300 { animation-delay: 300ms; }
    </style>

    <div class="absolute inset-0 opacity-10 pointer-events-none" style="background-image: radial-gradient(circle at 15% 50%, rgba(255,255,255,0.08), transparent 25%), radial-gradient(circle at 85% 30%, rgba(255,255,255,0.08), transparent 25%);"></div>

    <div class="max-w-7xl mx-auto space-y-6 relative z-10">

        <div class="space-y-4 animate-fade-in-up">
            @if (session()->has('message'))
                <div class="bg-[#24382d] border-l-4 border-emerald-500 p-4 rounded-xl shadow-lg flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <div class="p-2 bg-emerald-500/20 rounded-lg">
                            <svg class="h-5 w-5 text-emerald-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-sm font-semibold text-white">Berhasil!</h3>
                            <p class="text-xs text-slate-400">{{ session('message') }}</p>
                        </div>
                    </div>
                </div>
            @endif

            @if(isset($periode) && $periode)
                @if($isPeriodeAktif)
                    <div class="bg-[#24382d] border-l-4 border-emerald-500 p-4 rounded-xl shadow-lg flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <svg class="h-5 w-5 text-emerald-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <div>
                                <h3 class="text-sm font-semibold text-white">PORTAL PELAPORAN DIBUKA</h3>
                                <p class="text-xs text-slate-400">Batas Waktu: {{ \Carbon\Carbon::parse($periode->tanggal_buka)->format('d M Y') }} s/d {{ \Carbon\Carbon::parse($periode->tanggal_tutup)->format('d M Y') }}</p>
                            </div>
                        </div>
                    </div>
                @else
                    <div class="bg-[#24382d] border-l-4 border-rose-500 p-4 rounded-xl shadow-lg flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <svg class="h-5 w-5 text-rose-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                            </svg>
                            <div>
                                <h3 class="text-sm font-semibold text-white">PORTAL PELAPORAN DITUTUP</h3>
                                <p class="text-xs text-slate-400">Staf tidak dapat membuat laporan baru di luar batas waktu.</p>
                            </div>
                        </div>
                    </div>
                @endif
            @endif
        </div>

        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-2 animate-fade-in-up delay-100">
            <div>
                <h2 class="text-[15px] font-medium text-white flex items-center gap-2">
                    <span class="font-bold">Hey {{ Auth::user()->name }}</span> - here's what's happening with your intelligence data today
                </h2>
                @if(Auth::user()->role === 'admin')
                <p class="text-xs text-yellow-400 mt-1">Anda memiliki {{ $totalPending ?? 0 }} Laporan yang menunggu verifikasi.</p>
                @endif
            </div>
            
            <div class="flex gap-2">
                @if(Auth::user()->role === 'admin')
                <button wire:click="aturPeriode" class="bg-emerald-600 hover:bg-emerald-500 border border-emerald-400/50 text-white text-xs font-bold py-2 px-4 rounded-lg shadow-lg shadow-emerald-500/20 transition-all active:scale-95 flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    Atur Periode
                </button>
                @endif
            </div>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-3.5 animate-fade-in-up delay-200">
            <div class="bg-[#24382d] rounded-2xl p-4 shadow-lg relative overflow-hidden border border-white/5">
                <div class="relative z-10">
                    <h3 class="text-[9px] font-semibold text-slate-400 uppercase tracking-widest mb-2">Total Lapinhar</h3>
                    <div class="flex items-end justify-between">
                        <span class="text-xl font-bold text-white">{{ number_format($totalLapinhar ?? 0) }}</span>
                        <span class="text-[9px] font-medium text-blue-400">Berkas</span>
                    </div>
                </div>
            </div>

            <div class="bg-[#24382d] rounded-2xl p-4 shadow-lg relative overflow-hidden border border-white/5">
                <div class="relative z-10">
                    <h3 class="text-[9px] font-semibold text-slate-400 uppercase tracking-widest mb-2">Buronan (DPO)</h3>
                    <div class="flex items-end justify-between">
                        <span class="text-xl font-bold text-white">{{ number_format($totalDpo ?? 0) }}</span>
                        <span class="text-[9px] font-medium text-rose-400">Target</span>
                    </div>
                </div>
            </div>

            <div class="bg-[#24382d] rounded-2xl p-4 shadow-lg relative overflow-hidden border border-white/5">
                <div class="relative z-10">
                    <h3 class="text-[9px] font-semibold text-slate-400 uppercase tracking-widest mb-2">Ormas Aktif</h3>
                    <div class="flex items-end justify-between">
                        <span class="text-xl font-bold text-white">{{ number_format($totalOrmas ?? 0) }}</span>
                        <span class="text-[9px] font-medium text-indigo-400">Lembaga</span>
                    </div>
                </div>
            </div>

            <div class="bg-[#24382d] rounded-2xl p-4 shadow-lg relative overflow-hidden border border-white/5">
                <div class="relative z-10">
                    <h3 class="text-[9px] font-semibold text-slate-400 uppercase tracking-widest mb-2">Pengawasan WNA</h3>
                    <div class="flex items-end justify-between">
                        <span class="text-xl font-bold text-white">{{ number_format($totalWna ?? 0) }}</span>
                        <span class="text-[9px] font-medium text-amber-400">Orang</span>
                    </div>
                </div>
            </div>

            <div class="bg-[#24382d] rounded-2xl p-4 shadow-lg relative overflow-hidden border border-white/5">
                <div class="relative z-10">
                    <h3 class="text-[9px] font-semibold text-slate-400 uppercase tracking-widest mb-2">Titik Kerawanan</h3>
                    <div class="flex items-end justify-between">
                        <span class="text-xl font-bold text-white">{{ number_format($totalKerawanan ?? 0) }}</span>
                        <span class="text-[9px] font-medium text-teal-400">Lokasi</span>
                    </div>
                </div>
            </div>

            <div class="bg-[#24382d] rounded-2xl p-4 shadow-lg relative overflow-hidden border border-white/5">
                <div class="relative z-10">
                    <h3 class="text-[9px] font-semibold text-slate-400 uppercase tracking-widest mb-2">Agenda Kegiatan</h3>
                    <div class="flex items-end justify-between">
                        <span class="text-xl font-bold text-white">{{ number_format($totalJadwal ?? 0) }}</span>
                        <span class="text-[9px] font-medium text-purple-400">Jadwal</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 animate-fade-in-up delay-300">
            
            <div class="lg:col-span-2 bg-[#24382d] rounded-[1.25rem] p-6 shadow-lg border border-white/5 flex flex-col">
                <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6">
                    <div>
                        <div class="flex items-center gap-2">
                            <h3 class="text-[15px] font-bold text-white">Grafik Pemetaan & Kegiatan</h3>
                            <span id="activeChartBadge" class="text-[10px] font-black px-2 py-0.5 rounded-full bg-emerald-500/20 text-emerald-300 border border-emerald-500/30 uppercase tracking-wider">Semua Modul</span>
                        </div>
                        <p class="text-[11px] text-slate-400 mt-1">Dinamika kegiatan intelijen Kejari Banjarmasin</p>
                    </div>
                    
                    <div class="flex flex-wrap items-center gap-2">
                        <div class="inline-flex p-1 bg-[#182a20] rounded-xl border border-white/5 text-[11px] font-bold">
                            <button type="button" onclick="switchIntelChart('overview')" id="btn-chart-overview" class="chart-tab-btn active px-3 py-1.5 rounded-lg transition-all text-white bg-emerald-600 shadow-sm">Semua</button>
                            <button type="button" onclick="switchIntelChart('kerawanan')" id="btn-chart-kerawanan" class="chart-tab-btn px-3 py-1.5 rounded-lg transition-all text-slate-400 hover:text-white">Kerawanan</button>
                            <button type="button" onclick="switchIntelChart('jadwal')" id="btn-chart-jadwal" class="chart-tab-btn px-3 py-1.5 rounded-lg transition-all text-slate-400 hover:text-white">Jadwal</button>
                            <button type="button" onclick="switchIntelChart('jms')" id="btn-chart-jms" class="chart-tab-btn px-3 py-1.5 rounded-lg transition-all text-slate-400 hover:text-white">JMS</button>
                            <button type="button" onclick="switchIntelChart('pam')" id="btn-chart-pam" class="chart-tab-btn px-3 py-1.5 rounded-lg transition-all text-slate-400 hover:text-white">PAM SDO</button>
                        </div>

                        <form action="{{ route('reports.pemetaan') }}" method="POST" id="formCetakPemetaan" class="m-0">
                            @csrf
                            <input type="hidden" name="chart_image" id="chart_image_input">
                            <button type="button" onclick="submitCetakPemetaan()" title="Export PDF Grafik" class="text-xs text-slate-300 hover:text-white flex items-center gap-2 bg-white/5 hover:bg-white/10 px-3 py-2 rounded-xl border border-white/5 transition">
                                <svg class="w-4 h-4 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
                                <span class="hidden sm:inline">Export PDF</span>
                            </button>
                        </form>
                    </div>
                </div>
                <div class="flex-1 relative min-h-[280px] w-full bg-[#1e2f25] rounded-xl p-3 border border-white/5" wire:ignore>
                    <canvas id="intelChart"></canvas>
                </div>
            </div>

            <div class="bg-[#24382d] rounded-[1.25rem] p-6 shadow-lg border border-white/5 flex flex-col">
                <div class="flex justify-between items-center mb-8">
                    <h3 class="text-[15px] font-medium text-white">Menunggu Verifikasi</h3>
                    <div class="text-[11px] text-slate-400 flex items-center gap-1 cursor-pointer hover:text-white transition">
                        Total: {{ $totalPending ?? 0 }} <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                    </div>
                </div>
                
                <div class="space-y-6 flex-1">
                    @if(isset($totalPending) && $totalPending > 0)
                        @php
                            $maxPending = max(
                                $pending['lapinhar'] ?? 0, 
                                $pending['dpo'] ?? 0, 
                                $pending['ormas'] ?? 0, 
                                $pending['wna'] ?? 0, 
                                $pending['jms'] ?? 0, 
                                $pending['pam'] ?? 0,
                                1
                            );
                        @endphp

                        @foreach([
                            ['label' => 'Lapinhar', 'route' => 'lapinhar.index', 'count' => $pending['lapinhar'] ?? 0, 'color' => '#5e61ff'],
                            ['label' => 'Data DPO', 'route' => 'dpo.index', 'count' => $pending['dpo'] ?? 0, 'color' => '#34d399'],
                            ['label' => 'Data Ormas', 'route' => 'ormas.index', 'count' => $pending['ormas'] ?? 0, 'color' => '#f43f5e'],
                            ['label' => 'Data WNA', 'route' => 'wna.index', 'count' => $pending['wna'] ?? 0, 'color' => '#eab308'],
                            ['label' => 'PAM SDO', 'route' => 'pam-sdo.index', 'count' => $pending['pam'] ?? 0, 'color' => '#a855f7'],
                            ['label' => 'Data JMS', 'route' => 'jms.index', 'count' => $pending['jms'] ?? 0, 'color' => '#0ea5e9'],
                        ] as $item)
                            @if($item['count'] > 0)
                            <a href="{{ route($item['route']) }}" wire:navigate class="block group">
                                <div class="flex justify-between text-[11px] text-slate-300 mb-2 group-hover:text-white transition">
                                    <span>{{ $item['label'] }}</span>
                                    <span>{{ $item['count'] }}</span>
                                </div>
                                <div class="w-full bg-[#1e2f25] rounded-full h-1.5 overflow-hidden border border-white/5">
                                    <div class="h-1.5 rounded-full transition-all duration-1000" style="width: {{ ($item['count'] / $maxPending) * 100 }}%; background-color: {{ $item['color'] }};"></div>
                                </div>
                            </a>
                            @endif
                        @endforeach
                    @else
                        <div class="flex flex-col items-center justify-center h-full text-slate-500 space-y-3 pb-8">
                            <svg class="w-10 h-10 text-emerald-500/50" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            <p class="text-[11px] font-medium">Semua data terverifikasi.</p>
                        </div>
                    @endif
                </div>
            </div>

        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 animate-fade-in-up delay-300">

            <!-- 1. Aktivitas Intelijen Terbaru -->
            <div class="bg-[#24382d] rounded-[1.25rem] p-6 shadow-lg border border-white/5 flex flex-col">
                <div class="flex justify-between items-center mb-5">
                    <div>
                        <h3 class="text-[15px] font-bold text-white flex items-center gap-2">
                            <span class="w-2 h-2 rounded-full bg-emerald-400"></span>
                            Aktivitas Terbaru
                        </h3>
                        <p class="text-[11px] text-slate-400 mt-0.5">Laporan terkini seluruh modul</p>
                    </div>
                    <a href="{{ route('logs.index') }}" wire:navigate class="text-[10px] font-medium text-slate-300 bg-white/5 hover:bg-white/10 px-2.5 py-1.5 rounded-lg transition flex items-center gap-1">
                        Log <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                    </a>
                </div>
                
                <div class="space-y-2 flex-1">
                    @if(isset($latestActivities) && count($latestActivities) > 0)
                        @foreach($latestActivities as $item)
                        <a href="{{ $item->url }}" wire:navigate class="flex items-center justify-between p-2.5 hover:bg-white/5 rounded-xl transition cursor-pointer gap-2 group border border-transparent hover:border-white/5">
                            <div class="flex items-center gap-2.5 min-w-0 flex-1">
                                <span class="text-[9px] font-black tracking-wider {{ $item->warna }} bg-white/5 px-2 py-1 rounded-md shrink-0 uppercase">
                                    {{ substr($item->modul, 0, 4) }}
                                </span>
                                <div class="min-w-0 flex-1">
                                    <p class="text-[12px] font-medium text-slate-200 truncate group-hover:text-emerald-300 transition">{{ $item->judul }}</p>
                                    <p class="text-[10px] text-slate-400 truncate">{{ \Carbon\Carbon::parse($item->tanggal)->diffForHumans() }}</p>
                                </div>
                            </div>
                            
                            <div class="shrink-0 text-right">
                                @if($item->status == 'disetujui')
                                    <span class="text-[9px] font-bold text-emerald-400 bg-emerald-500/10 px-2 py-0.5 rounded-full border border-emerald-500/20">Disetujui</span>
                                @elseif($item->status == 'ditolak')
                                    <span class="text-[9px] font-bold text-rose-400 bg-rose-500/10 px-2 py-0.5 rounded-full border border-rose-500/20">Ditolak</span>
                                @else
                                    <span class="text-[9px] font-bold text-amber-400 bg-amber-500/10 px-2 py-0.5 rounded-full border border-amber-500/20">Pending</span>
                                @endif
                            </div>
                        </a>
                        @endforeach
                    @else
                        <div class="flex flex-col items-center justify-center h-full text-slate-500 space-y-2 py-8">
                            <p class="text-[11px] text-slate-400">Belum ada aktivitas terbaru di sistem.</p>
                        </div>
                    @endif
                </div>
            </div>

            <!-- 2. Agenda Kegiatan Mendatang (Jadwal) -->
            <div class="bg-[#24382d] rounded-[1.25rem] p-6 shadow-lg border border-white/5 flex flex-col">
                <div class="flex justify-between items-center mb-5">
                    <div>
                        <h3 class="text-[15px] font-bold text-white flex items-center gap-2">
                            <span class="w-2 h-2 rounded-full bg-purple-400 animate-pulse"></span>
                            Agenda Kegiatan
                        </h3>
                        <p class="text-[11px] text-slate-400 mt-0.5">Jadwal intelijen terdekat</p>
                    </div>
                    <a href="{{ route('jadwal.index') }}" wire:navigate class="text-[10px] font-medium text-slate-300 bg-white/5 hover:bg-white/10 px-2.5 py-1.5 rounded-lg transition flex items-center gap-1">
                        Semua <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                    </a>
                </div>

                <div class="space-y-2.5 flex-1">
                    @if(isset($upcomingJadwals) && $upcomingJadwals->count() > 0)
                        @foreach($upcomingJadwals as $jadwal)
                        <a href="{{ route('jadwal.index') }}" wire:navigate class="p-2.5 bg-[#1e2f25] hover:bg-white/5 rounded-xl border border-white/5 transition flex items-center gap-3 group">
                            <div class="w-10 h-10 rounded-xl bg-purple-500/10 border border-purple-500/20 flex flex-col items-center justify-center shrink-0 text-center">
                                <span class="text-[13px] font-black text-purple-300 leading-none">{{ \Carbon\Carbon::parse($jadwal->tanggal_kegiatan)->format('d') }}</span>
                                <span class="text-[8px] font-bold text-slate-400 uppercase tracking-widest mt-0.5">{{ \Carbon\Carbon::parse($jadwal->tanggal_kegiatan)->translatedFormat('M') }}</span>
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-[12px] font-bold text-slate-200 truncate group-hover:text-purple-300 transition">{{ $jadwal->nama_kegiatan }}</p>
                                <p class="text-[10px] text-slate-400 truncate mt-0.5">{{ $jadwal->lokasi }}</p>
                            </div>
                            <div class="shrink-0 text-right">
                                <span class="text-[8px] font-black px-2 py-0.5 rounded-full uppercase tracking-wider {{ $jadwal->status === 'berlangsung' ? 'bg-emerald-500/20 text-emerald-300 border border-emerald-500/30' : 'bg-blue-500/20 text-blue-300 border border-blue-500/30' }}">
                                    {{ $jadwal->status }}
                                </span>
                                <span class="block text-[9px] text-slate-400 mt-1 font-mono">{{ \Carbon\Carbon::parse($jadwal->jam_mulai)->format('H:i') }} WITA</span>
                            </div>
                        </a>
                        @endforeach
                    @else
                        <div class="flex flex-col items-center justify-center h-full text-slate-500 space-y-2 py-8">
                            <svg class="w-8 h-8 opacity-40 text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 002-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                            </svg>
                            <p class="text-[11px] italic text-slate-400 text-center">Belum ada agenda terdekat.<br><a href="{{ route('jadwal.index') }}" wire:navigate class="text-emerald-400 hover:underline">Tambah jadwal kegiatan &rarr;</a></p>
                        </div>
                    @endif
                </div>
            </div>

            <!-- 3. Early Warning System -->
            <div class="bg-[#24382d] rounded-[1.25rem] p-6 shadow-lg border border-white/5 flex flex-col">
                <div class="mb-5 flex justify-between items-center">
                    <div>
                        <h3 class="text-[15px] font-bold text-white flex items-center gap-2">
                            <span class="w-2 h-2 rounded-full bg-rose-500 animate-pulse"></span>
                            Early Warning System
                        </h3>
                        <p class="text-[11px] text-slate-400 mt-0.5">Ambang batas waktu (H-30)</p>
                    </div>
                </div>
                
                <div class="space-y-2 flex-1">
                    @if(isset($earlyWarnings) && $earlyWarnings->count() > 0)
                        @foreach($earlyWarnings as $warning)
                        @php
                            $sisaHari = \Carbon\Carbon::now()->startOfDay()->diffInDays(\Carbon\Carbon::parse($warning->deadline)->startOfDay(), false);
                            $isExpired = $sisaHari < 0;
                        @endphp
                        <a href="{{ $warning->url }}" wire:navigate class="flex items-center justify-between p-2.5 hover:bg-white/5 rounded-xl transition group border border-transparent hover:border-white/5">
                            <div class="flex items-center gap-2.5 min-w-0">
                                <div class="w-8 h-8 rounded-lg flex items-center justify-center text-[8px] font-black border tracking-wider shrink-0 {{ $warning->badge }}">
                                    {{ substr($warning->modul, 0, 3) }}
                                </div>
                                <div class="overflow-hidden min-w-0">
                                    <p class="text-[12px] font-semibold text-slate-200 truncate group-hover:text-rose-300 transition">{{ $warning->nama }}</p>
                                    <p class="text-[10px] text-slate-400 truncate">{{ $warning->sub_text }}</p>
                                </div>
                            </div>
                            <div class="text-right shrink-0">
                                @if($isExpired)
                                    <p class="text-[11px] font-bold text-rose-400 animate-pulse">Expired</p>
                                @elseif($sisaHari == 0)
                                    <p class="text-[11px] font-bold text-amber-400">Hari Ini!</p>
                                @else
                                    <p class="text-[11px] font-bold text-emerald-400">{{ intval($sisaHari) }} Hari</p>
                                @endif
                                <span class="text-[8px] text-slate-500 font-bold uppercase tracking-wider block mt-0.5">{{ $warning->modul }}</span>
                            </div>
                        </a>
                        @endforeach
                    @else
                        <div class="flex flex-col items-center justify-center h-full text-slate-500 space-y-2 py-8">
                            <svg class="w-8 h-8 opacity-40 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            <p class="text-[11px] italic text-slate-400 text-center">Semua batas waktu aman.<br>Tidak ada deadline mendesak.</p>
                        </div>
                    @endif
                </div>

                <div class="mt-4 pt-3 border-t border-white/5 text-center sm:text-left">
                    <span class="text-[8px] text-slate-500 font-black uppercase tracking-[0.2em]">Monitoring Kejari Banjarmasin</span>
                </div>
            </div>

        </div>

    </div>

    @if(isset($showPeriodeModal) && $showPeriodeModal)
    <div class="fixed z-[100] inset-0 overflow-y-auto">
        <div class="flex items-center justify-center min-h-screen p-4">
            <div class="fixed inset-0 bg-[#0f1713]/80 backdrop-blur-sm transition-opacity" wire:click="$set('showPeriodeModal', false)"></div>
            <div class="relative bg-[#24382d] rounded-[1.25rem] shadow-2xl w-full max-w-md overflow-hidden border border-white/10 animate-fade-in-up">
                <div class="px-6 py-5 border-b border-white/5 flex justify-between items-center">
                    <h3 class="text-[15px] font-medium text-white">Atur Waktu Pelaporan</h3>
                    <button wire:click="$set('showPeriodeModal', false)" class="text-slate-400 hover:text-white transition">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </button>
                </div>
                <div class="p-6 space-y-5">
                    <p class="text-[11px] text-slate-400 leading-relaxed">Tentukan batas waktu (periode) pelaporan. Jika waktu saat ini berada di luar tanggal yang ditentukan, staf tidak akan bisa membuat dokumen laporan baru.</p>
                    
                    <div class="space-y-4">
                        <div>
                            <label class="block text-[11px] font-medium text-slate-300 mb-1.5">Tanggal Dibuka</label>
                            <div 
                                wire:ignore
                                x-data="{
                                    value: @entangle('tanggal_buka'),
                                    picker: null,
                                    init() {
                                        this.picker = flatpickr(this.$refs.inputBuka, {
                                            dateFormat: 'Y-m-d',
                                            defaultDate: this.value,
                                            locale: 'id',
                                            theme: 'dark',
                                            clickOpens: true,
                                            onChange: (selectedDates, dateStr) => {
                                                this.value = dateStr;
                                            }
                                        });
                                        this.$watch('value', val => {
                                            if (this.picker && val !== this.picker.input.value) {
                                                this.picker.setDate(val || '', false);
                                            }
                                        });
                                    }
                                }"
                                class="relative"
                            >
                                <input 
                                    x-ref="inputBuka" 
                                    type="text" 
                                    placeholder="Pilih tanggal dibuka..." 
                                    class="w-full bg-[#1e2f25] border border-white/10 rounded-lg text-sm text-slate-200 focus:ring-1 focus:ring-emerald-500 focus:border-emerald-500 px-4 py-2.5 pr-10 transition cursor-pointer"
                                >
                                <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none text-slate-400">
                                    <svg class="w-4 h-4 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 002-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                </div>
                            </div>
                            @error('tanggal_buka') <span class="text-rose-400 text-[10px] mt-1 block">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="block text-[11px] font-medium text-slate-300 mb-1.5">Tanggal Ditutup</label>
                            <div 
                                wire:ignore
                                x-data="{
                                    value: @entangle('tanggal_tutup'),
                                    picker: null,
                                    init() {
                                        this.picker = flatpickr(this.$refs.inputTutup, {
                                            dateFormat: 'Y-m-d',
                                            defaultDate: this.value,
                                            locale: 'id',
                                            theme: 'dark',
                                            clickOpens: true,
                                            onChange: (selectedDates, dateStr) => {
                                                this.value = dateStr;
                                            }
                                        });
                                        this.$watch('value', val => {
                                            if (this.picker && val !== this.picker.input.value) {
                                                this.picker.setDate(val || '', false);
                                            }
                                        });
                                    }
                                }"
                                class="relative"
                            >
                                <input 
                                    x-ref="inputTutup" 
                                    type="text" 
                                    placeholder="Pilih tanggal ditutup..." 
                                    class="w-full bg-[#1e2f25] border border-white/10 rounded-lg text-sm text-slate-200 focus:ring-1 focus:ring-emerald-500 focus:border-emerald-500 px-4 py-2.5 pr-10 transition cursor-pointer"
                                >
                                <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none text-slate-400">
                                    <svg class="w-4 h-4 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 002-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                </div>
                            </div>
                            @error('tanggal_tutup') <span class="text-rose-400 text-[10px] mt-1 block">{{ $message }}</span> @enderror
                        </div>
                    </div>
                </div>
                <div class="px-6 py-4 bg-[#1e2f25]/50 border-t border-white/5 flex justify-between items-center">
                    <button wire:click="resetPeriode" wire:confirm="Yakin ingin mereset/menghapus periode pelaporan?" class="text-[11px] text-rose-400 hover:text-rose-300 font-medium transition flex items-center gap-1">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                        Reset Waktu
                    </button>
                    <div class="flex gap-2">
                        <button wire:click="$set('showPeriodeModal', false)" class="px-4 py-2 text-[11px] font-medium text-slate-400 hover:text-white transition bg-white/5 rounded-lg">Batal</button>
                        <button wire:click="simpanPeriode" class="px-5 py-2 bg-emerald-600 hover:bg-emerald-500 text-white text-[11px] font-medium rounded-lg shadow-lg shadow-emerald-500/20 transition">Simpan Aturan</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif

<script>
    let intelChartInstance = null;
    let activeChartMode = 'overview';

    const chartDatasets = {
        overview: {
            title: 'Semua Modul',
            type: 'bar',
            labels: ['Lapinhar', 'DPO', 'Ormas', 'WNA', 'PAM SDO', 'JMS', 'Kerawanan', 'Jadwal'],
            data: [
                {{ ($chartData['lapinhar_pending'] ?? 0) + ($chartData['lapinhar_selesai'] ?? 0) }},
                {{ ($chartData['dpo_buron'] ?? 0) + ($chartData['dpo_tertangkap'] ?? 0) }},
                {{ ($chartData['ormas_waspada'] ?? 0) + ($chartData['ormas_dibekukan'] ?? 0) }},
                {{ ($chartData['wna_warning'] ?? 0) + ($chartData['wna_aman'] ?? 0) }},
                {{ ($chartData['pam_berjalan'] ?? 0) + ($chartData['pam_selesai'] ?? 0) }},
                {{ ($chartData['jms_terjadwal'] ?? 0) + ($chartData['jms_terlaksana'] ?? 0) }},
                {{ $totalKerawanan ?? 0 }},
                {{ $totalJadwal ?? 0 }}
            ],
            backgroundColor: [
                '#5e61ff', '#34d399', '#f43f5e', '#eab308', '#a855f7', '#0ea5e9', '#14b8a6', '#8b5cf6'
            ]
        },
        kerawanan: {
            title: 'Tingkat Kerawanan',
            type: 'bar',
            labels: ['Rawan Tinggi', 'Rawan Sedang', 'Rawan Rendah'],
            data: [
                {{ $chartData['kerawanan_tinggi'] ?? 0 }},
                {{ $chartData['kerawanan_sedang'] ?? 0 }},
                {{ $chartData['kerawanan_rendah'] ?? 0 }}
            ],
            backgroundColor: ['#ef4444', '#f59e0b', '#10b981']
        },
        jadwal: {
            title: 'Status Jadwal Kegiatan',
            type: 'bar',
            labels: ['Terjadwal', 'Sedang Berlangsung', 'Selesai'],
            data: [
                {{ $chartData['jadwal_terjadwal'] ?? 0 }},
                {{ $chartData['jadwal_berlangsung'] ?? 0 }},
                {{ $chartData['jadwal_selesai'] ?? 0 }}
            ],
            backgroundColor: ['#3b82f6', '#10b981', '#64748b']
        },
        jms: {
            title: 'Peserta Edukasi JMS',
            type: 'bar',
            labels: {!! json_encode($jmsList->pluck('nama_sekolah')->map(fn($s) => \Illuminate\Support\Str::limit($s, 15))->values()) !!},
            data: {!! json_encode($jmsList->pluck('jumlah_peserta')->values()) !!},
            backgroundColor: '#0ea5e9'
        },
        pam: {
            title: 'Kategori PAM SDO',
            type: 'doughnut',
            labels: {!! json_encode(array_map('strtoupper', array_keys($pamCategories))) !!},
            data: {!! json_encode(array_values($pamCategories)) !!},
            backgroundColor: ['#a855f7', '#06b6d4', '#f59e0b', '#ec4899', '#10b981']
        }
    };

    function switchIntelChart(mode) {
        if (!chartDatasets[mode]) return;
        activeChartMode = mode;

        // Update button states
        document.querySelectorAll('.chart-tab-btn').forEach(btn => {
            btn.classList.remove('active', 'text-white', 'bg-emerald-600', 'shadow-sm');
            btn.classList.add('text-slate-400');
        });

        const activeBtn = document.getElementById('btn-chart-' + mode);
        if (activeBtn) {
            activeBtn.classList.add('active', 'text-white', 'bg-emerald-600', 'shadow-sm');
            activeBtn.classList.remove('text-slate-400');
        }

        const badge = document.getElementById('activeChartBadge');
        if (badge) {
            badge.innerText = chartDatasets[mode].title;
        }

        renderIntelChart(mode);
    }

    function renderIntelChart(mode) {
        const ctx = document.getElementById('intelChart');
        if (!ctx) return;

        if (intelChartInstance) {
            intelChartInstance.destroy();
        }

        const config = chartDatasets[mode];
        const isDoughnut = config.type === 'doughnut';

        intelChartInstance = new Chart(ctx, {
            type: config.type,
            data: {
                labels: config.labels,
                datasets: [{
                    label: config.title,
                    data: config.data,
                    backgroundColor: config.backgroundColor,
                    borderRadius: isDoughnut ? 0 : 6,
                    borderWidth: isDoughnut ? 2 : 0,
                    borderColor: '#1e2f25',
                    barPercentage: 0.6
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: isDoughnut,
                        position: 'bottom',
                        labels: {
                            color: '#cbd5e1',
                            font: { size: 10, weight: 'bold' },
                            padding: 12
                        }
                    },
                    tooltip: {
                        backgroundColor: '#182a20',
                        titleColor: '#fff',
                        bodyColor: '#cbd5e1',
                        borderColor: 'rgba(255,255,255,0.1)',
                        borderWidth: 1,
                        padding: 10,
                        cornerRadius: 8
                    }
                },
                scales: isDoughnut ? {} : {
                    y: {
                        beginAtZero: true,
                        grid: {
                            color: 'rgba(255, 255, 255, 0.05)',
                            drawBorder: false,
                        },
                        ticks: {
                            precision: 0,
                            color: '#94a3b8',
                            font: { size: 11 },
                            padding: 10
                        },
                        border: { display: false }
                    },
                    x: {
                        grid: { display: false, drawBorder: false },
                        ticks: {
                            color: '#94a3b8',
                            font: { size: 10, weight: 'bold' },
                            padding: 8
                        },
                        border: { display: false }
                    }
                }
            }
        });
    }

    function submitCetakPemetaan() {
        const canvas = document.getElementById('intelChart'); 
        if (canvas) {
            const base64Image = canvas.toDataURL("image/png");
            document.getElementById('chart_image_input').value = base64Image;
            document.getElementById('formCetakPemetaan').submit();
        } else {
            alert('Grafik belum selesai dimuat atau ID canvas tidak ditemukan.');
        }
    }

    function initAllDashboardCharts() {
        renderIntelChart(activeChartMode);
    }

    document.addEventListener('livewire:initialized', initAllDashboardCharts);
    document.addEventListener('livewire:navigated', initAllDashboardCharts);
</script>
</div>