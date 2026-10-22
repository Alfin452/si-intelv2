<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'SI-INTELIZZ') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,800&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Flatpickr CSS & JS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/themes/dark.css">
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script src="https://npmcdn.com/flatpickr/dist/l10n/id.js"></script>
    <style>
        .flatpickr-calendar.dark {
            background: #1e2f25 !important;
            border: 1px solid rgba(255, 255, 255, 0.1) !important;
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.5), 0 8px 10px -6px rgba(0, 0, 0, 0.5) !important;
            border-radius: 0.75rem !important;
            z-index: 99999 !important;
        }
        .flatpickr-calendar.dark .flatpickr-day.selected {
            background: #059669 !important;
            border-color: #059669 !important;
            font-weight: bold;
        }
        .flatpickr-calendar.dark .flatpickr-day:hover {
            background: rgba(255, 255, 255, 0.1) !important;
        }
        .flatpickr-calendar.dark .flatpickr-months .flatpickr-month {
            background: #182a20 !important;
            color: #f1f5f9 !important;
            border-top-left-radius: 0.75rem;
            border-top-right-radius: 0.75rem;
        }
        .flatpickr-calendar.dark .flatpickr-current-month .flatpickr-monthDropdown-months {
            background: #182a20 !important;
        }
        .flatpickr-calendar.dark span.flatpickr-weekday {
            background: #182a20 !important;
            color: #94a3b8 !important;
        }

        /* Leaflet Pins & Popups */
        .custom-pin {
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            color: white;
            font-weight: bold;
            box-shadow: 0 0 15px rgba(0,0,0,0.5);
            border: 2px solid white;
        }
        .pin-tinggi {
            background-color: #ef4444;
            animation: pulse-red 1.8s infinite;
        }
        .pin-sedang {
            background-color: #f59e0b;
        }
        .pin-rendah {
            background-color: #10b981;
        }
        @keyframes pulse-red {
            0% { box-shadow: 0 0 0 0 rgba(239, 68, 68, 0.7); }
            70% { box-shadow: 0 0 0 12px rgba(239, 68, 68, 0); }
            100% { box-shadow: 0 0 0 0 rgba(239, 68, 68, 0); }
        }
        .leaflet-popup-content-wrapper {
            background: #182a20 !important;
            color: #f1f5f9 !important;
            border-radius: 0.75rem !important;
            border: 1px solid rgba(255, 255, 255, 0.1) !important;
            box-shadow: 0 20px 25px -5px rgba(0,0,0,0.5) !important;
        }
        .leaflet-popup-tip {
            background: #182a20 !important;
        }
    </style>

    <!-- Leaflet CSS & JS (Local Assets) -->
    <link rel="stylesheet" href="{{ asset('vendor/leaflet/leaflet.css') }}" />
    <script src="{{ asset('vendor/leaflet/leaflet.js') }}"></script>

    <!-- Chart.js (Local Asset) -->
    <script src="{{ asset('vendor/chartjs/chart.umd.js') }}"></script>
    <script>
        // Global Map Initializers - Defined early in head so always available for Alpine
        window.initKerawananMainMap = function(target, points) {
            const getEl = () => {
                if (typeof target === 'string') return document.getElementById(target);
                if (target instanceof HTMLElement) return target;
                return document.getElementById('kerawanan-main-map');
            };

            const run = (attempt = 0) => {
                const container = getEl();
                if (!container) {
                    if (attempt < 50) setTimeout(() => run(attempt + 1), 60);
                    return;
                }

                if (typeof L === 'undefined') {
                    if (attempt < 50) setTimeout(() => run(attempt + 1), 60);
                    return;
                }

                // Bersihkan peta lama jika ada untuk mencegah error 'Map container is already initialized'
                if (container._leaflet_map) {
                    try { container._leaflet_map.remove(); } catch(e) {}
                    container._leaflet_map = null;
                }
                if (container._leaflet_id) {
                    delete container._leaflet_id;
                }

                const banjarmasinCenter = [-3.3194, 114.5908];
                const map = L.map(container, {
                    center: banjarmasinCenter,
                    zoom: 13,
                    zoomControl: true,
                    scrollWheelZoom: true
                });

                container._leaflet_map = map;

                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    maxZoom: 19,
                    attribution: '© OpenStreetMap contributors | Kejari Banjarmasin'
                }).addTo(map);

                if (Array.isArray(points)) {
                    points.forEach(point => {
                        if (!point.latitude || !point.longitude) return;

                        const pinClass = point.tingkat_rawan === 'tinggi' 
                            ? 'pin-tinggi' 
                            : (point.tingkat_rawan === 'sedang' ? 'pin-sedang' : 'pin-rendah');

                        const customIcon = L.divIcon({
                            className: 'custom-div-icon',
                            html: '<div class="custom-pin ' + pinClass + '" style="width: 28px; height: 28px; font-size: 11px;">' +
                                  (point.tingkat_rawan === 'tinggi' ? '!' : (point.tingkat_rawan === 'sedang' ? '⚠' : '✓')) +
                                  '</div>',
                            iconSize: [28, 28],
                            iconAnchor: [14, 14],
                            popupAnchor: [0, -14]
                        });

                        const rawancolor = point.tingkat_rawan === 'tinggi' ? '#f87171' : (point.tingkat_rawan === 'sedang' ? '#fbbf24' : '#34d399');
                        const upayaHtml = point.upaya_pencegahan ? '<p style="font-size: 10px; color: #6ee7b7; margin: 0;"><b>Upaya:</b> ' + point.upaya_pencegahan + '</p>' : '';

                        const popupHtml = '<div style="min-width: 220px; font-family: inherit;">' +
                            '<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 6px;">' +
                                '<span style="font-size: 9px; font-weight: 900; text-transform: uppercase; padding: 2px 6px; border-radius: 4px; background: rgba(255,255,255,0.1); color: #34d399;">' + (point.bidang || '') + '</span>' +
                                '<span style="font-size: 9px; font-weight: 800; text-transform: uppercase; color: ' + rawancolor + ';">Rawan ' + (point.tingkat_rawan || '') + '</span>' +
                            '</div>' +
                            '<h4 style="font-size: 13px; font-weight: 800; color: #fff; margin: 0 0 4px 0;">' + (point.alamat_spesifik || point.kecamatan || '') + '</h4>' +
                            '<p style="font-size: 10px; color: #94a3b8; margin: 0 0 6px 0;">Kecamatan: <b>' + (point.kecamatan || '') + '</b></p>' +
                            '<p style="font-size: 11px; color: #cbd5e1; line-height: 1.4; margin: 0 0 6px 0; background: rgba(0,0,0,0.2); padding: 6px; border-radius: 6px;">' + (point.potensi_ancaman || '') + '</p>' +
                            upayaHtml +
                        '</div>';

                        L.marker([parseFloat(point.latitude), parseFloat(point.longitude)], { icon: customIcon })
                            .addTo(map)
                            .bindPopup(popupHtml);
                    });
                }

                // Invalidate size setelah DOM stabil dan transisi selesai
                setTimeout(() => { if (map) map.invalidateSize(); }, 100);
                setTimeout(() => { if (map) map.invalidateSize(); }, 350);
                setTimeout(() => { if (map) map.invalidateSize(); }, 700);

                if (window.ResizeObserver) {
                    const ro = new ResizeObserver(() => {
                        if (map) map.invalidateSize();
                    });
                    ro.observe(container);
                }
            };

            setTimeout(() => run(), 40);
        };

        window.initKerawananPickerMap = function(target, wire) {
            const getEl = () => {
                if (typeof target === 'string') return document.getElementById(target);
                if (target instanceof HTMLElement) return target;
                return document.getElementById('kerawanan-picker-map');
            };

            const run = (attempt = 0) => {
                const container = getEl();
                if (!container) {
                    if (attempt < 50) setTimeout(() => run(attempt + 1), 60);
                    return;
                }

                if (typeof L === 'undefined') {
                    if (attempt < 50) setTimeout(() => run(attempt + 1), 60);
                    return;
                }

                if (container._leaflet_map) {
                    try { container._leaflet_map.remove(); } catch(e) {}
                    container._leaflet_map = null;
                }
                if (container._leaflet_id) {
                    delete container._leaflet_id;
                }

                let rawLat = wire ? (wire.get ? wire.get('latitude') : wire.latitude) : null;
                let rawLng = wire ? (wire.get ? wire.get('longitude') : wire.longitude) : null;

                let lat = parseFloat(rawLat) || -3.3194;
                let lng = parseFloat(rawLng) || 114.5908;

                const map = L.map(container, {
                    center: [lat, lng],
                    zoom: 14,
                    zoomControl: true
                });

                container._leaflet_map = map;

                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    maxZoom: 19,
                    attribution: '© OpenStreetMap'
                }).addTo(map);

                const marker = L.marker([lat, lng], { draggable: true }).addTo(map);

                const updateCoords = (newLat, newLng) => {
                    if (wire && wire.set) {
                        wire.set('latitude', newLat.toFixed(6));
                        wire.set('longitude', newLng.toFixed(6));
                    }
                };

                marker.on('dragend', (e) => {
                    const pos = e.target.getLatLng();
                    updateCoords(pos.lat, pos.lng);
                });

                map.on('click', (e) => {
                    const pos = e.latlng;
                    marker.setLatLng(pos);
                    updateCoords(pos.lat, pos.lng);
                });

                if (wire && wire.$watch) {
                    wire.$watch('latitude', (val) => {
                        if (map && marker && val) {
                            let l = parseFloat(val);
                            let curLng = parseFloat((wire.get ? wire.get('longitude') : wire.longitude) ?? 114.5908) || 114.5908;
                            if (!isNaN(l)) {
                                marker.setLatLng([l, curLng]);
                                map.panTo([l, curLng]);
                            }
                        }
                    });

                    wire.$watch('longitude', (val) => {
                        if (map && marker && val) {
                            let l = parseFloat(val);
                            let curLat = parseFloat((wire.get ? wire.get('latitude') : wire.latitude) ?? -3.3194) || -3.3194;
                            if (!isNaN(l)) {
                                marker.setLatLng([curLat, l]);
                                map.panTo([curLat, l]);
                            }
                        }
                    });
                }

                setTimeout(() => { if (map) map.invalidateSize(); }, 150);
                setTimeout(() => { if (map) map.invalidateSize(); }, 400);

                if (window.ResizeObserver) {
                    const ro = new ResizeObserver(() => {
                        if (map) map.invalidateSize();
                    });
                    ro.observe(container);
                }
            };

            setTimeout(() => run(), 60);
        };
    </script>
</head>

<body class="font-sans antialiased bg-[#182a20] text-slate-200"
    x-data="{ 
        sidebarOpen: window.innerWidth > 1024 ? (localStorage.getItem('sidebarState') === 'false' ? false : true) : false,
        isMobile: window.innerWidth < 1024
    }"
    x-init="
        $watch('sidebarOpen', value => { if(!isMobile) localStorage.setItem('sidebarState', value) });
        window.addEventListener('resize', () => { isMobile = window.innerWidth < 1024; if(isMobile) sidebarOpen = false });
    ">

    <div class="h-screen w-full flex overflow-hidden bg-[#182a20]">

        <div x-show="isMobile && sidebarOpen"
            x-transition:enter="transition opacity-ease-out duration-300"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100"
            x-transition:leave="transition opacity-ease-in duration-300"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            @click="sidebarOpen = false"
            class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-[60] lg:hidden">
        </div>

        <aside
            :class="{
                'w-72': sidebarOpen && !isMobile,
                'w-20': !sidebarOpen && !isMobile,
                'translate-x-0 w-72': sidebarOpen && isMobile,
                '-translate-x-full': !sidebarOpen && isMobile
            }"
            class="bg-slate-900 border-r border-slate-800 flex-shrink-0 h-full transition-all duration-300 ease-in-out z-[70] shadow-2xl overflow-hidden fixed lg:relative">
            <livewire:layout.navigation />
        </aside>

        <div class="flex-1 flex flex-col h-full min-w-0 overflow-y-auto overflow-x-hidden relative">

            <header class="sticky top-0 bg-[#182a20]/80 backdrop-blur-xl border-b border-white/5 h-16 shrink-0 flex items-center justify-between px-4 sm:px-6 lg:px-8 z-40">
                <div class="flex items-center gap-4">
                    <button @click="sidebarOpen = !sidebarOpen" class="p-2 rounded-xl text-slate-400 hover:bg-white/5 hover:text-emerald-400 transition-all focus:outline-none border border-transparent hover:border-white/5">
                        <svg class="w-6 h-6" :class="sidebarOpen ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                        </svg>
                    </button>

                    @if (isset($header))
                    <div class="font-bold text-slate-200 tracking-tight leading-none uppercase text-xs sm:text-sm md:text-lg border-l-2 border-white/10 pl-4">
                        {{ $header }}
                    </div>
                    @endif
                </div>

                <div class="flex items-center gap-4">
                    <div class="hidden md:block relative">
                        <input type="text" placeholder="Ketik untuk mencari..." class="bg-[#24382d] border border-white/5 text-slate-300 text-xs rounded-lg pl-4 pr-10 py-2 focus:outline-none focus:border-emerald-500/50 focus:ring-1 focus:ring-emerald-500/50 w-48 lg:w-64 placeholder-slate-500">
                        <svg class="w-4 h-4 absolute right-3 top-2.5 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    </div>

                    <div class="hidden sm:flex items-center mr-2">
                        
                        <div x-data="{ openNotif: false }" class="relative border-r border-white/10 pr-4 mr-2">
    <button @click="openNotif = !openNotif" class="text-slate-400 hover:text-emerald-400 relative p-2 transition-colors">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path></svg>
        
        @if(auth()->check() && auth()->user()->unreadNotifications->count() > 0)
            <span class="absolute top-1.5 right-1.5 w-2 h-2 bg-rose-500 rounded-full border border-[#182a20] animate-ping"></span>
            <span class="absolute top-1.5 right-1.5 w-2 h-2 bg-rose-500 rounded-full border border-[#182a20]"></span>
        @endif
    </button>

    <div x-show="openNotif" style="display: none;" @click.away="openNotif = false" 
        x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100"
        class="absolute right-0 mt-3 w-88 sm:w-96 bg-[#1a2621] border border-white/10 rounded-xl shadow-2xl py-2 z-50">
        
        <div class="px-4 py-3 border-b border-white/10 flex justify-between items-center">
            <div class="flex items-center gap-2">
                <span class="text-white font-bold text-sm">Pusat Notifikasi</span>
                @if(auth()->check() && auth()->user()->unreadNotifications->count() > 0)
                    <span class="bg-rose-500 text-white text-[10px] font-black px-2 py-0.5 rounded-full">{{ auth()->user()->unreadNotifications->count() }} Baru</span>
                @endif
            </div>
            @if(auth()->check() && auth()->user()->unreadNotifications->count() > 0)
                <form action="{{ route('notifications.mark-all-read') }}" method="POST" class="m-0">
                    @csrf
                    <button type="submit" class="text-[10px] text-emerald-400 hover:text-emerald-300 font-semibold transition">
                        Tandai Semua Dibaca
                    </button>
                </form>
            @endif
        </div>

        <div class="max-h-80 overflow-y-auto custom-scrollbar">
            @if(auth()->check() && auth()->user()->unreadNotifications->count() > 0)
                @foreach(auth()->user()->unreadNotifications as $notif)
                    @php
                        $kategori = $notif->data['kategori'] ?? 'deadline';
                        $badgeColor = match($kategori) {
                            'laporan_baru' => 'text-cyan-300 bg-cyan-500/10 border-cyan-500/20',
                            'jadwal' => 'text-purple-300 bg-purple-500/10 border-purple-500/20',
                            default => 'text-amber-300 bg-amber-500/10 border-amber-500/20'
                        };
                        $badgeText = match($kategori) {
                            'laporan_baru' => 'Laporan Petugas',
                            'jadwal' => 'Agenda Jadwal',
                            default => 'Peringatan Deadline'
                        };
                    @endphp
                    <a href="{{ url($notif->data['url'] ?? '#') }}" class="block px-4 py-3 hover:bg-white/5 border-b border-white/5 last:border-0 transition-colors group">
                        <div class="flex justify-between items-start mb-1.5">
                            <span class="text-[9px] font-black uppercase tracking-wider px-2 py-0.5 rounded border {{ $badgeColor }}">
                                {{ $badgeText }}
                            </span>
                            <span class="text-[10px] text-slate-400 font-medium">{{ $notif->created_at->diffForHumans() }}</span>
                        </div>
                        <p class="text-xs text-slate-200 font-medium group-hover:text-emerald-400 transition-colors leading-relaxed">
                            {{ $notif->data['pesan'] ?? 'Notifikasi sistem' }}
                        </p>
                    </a>
                @endforeach
            @else
                <div class="px-4 py-8 text-center">
                    <svg class="w-8 h-8 text-emerald-500/50 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    <p class="text-xs text-slate-300 font-medium">Semua notifikasi telah dibaca.</p>
                    <p class="text-[10px] text-slate-500 mt-0.5">Tidak ada laporan atau deadline mendesak.</p>
                </div>
            @endif
        </div>
    </div>
</div>

                    </div>

                    <div class="h-9 w-9 rounded-full bg-gradient-to-br from-emerald-500 to-emerald-700 flex items-center justify-center text-white text-sm font-black shadow-lg border border-emerald-400/30 cursor-pointer group relative">
                        @if(Auth::check())
                        {{ substr(Auth::user()->name, 0, 1) }}
                        <div class="absolute top-12 right-0 bg-[#13241b] border border-white/10 shadow-xl text-slate-200 text-xs px-3 py-2 rounded-lg opacity-0 group-hover:opacity-100 transition-opacity whitespace-nowrap z-50 pointer-events-none">
                            {{ Auth::user()->name }}
                        </div>
                        @else
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                        </svg>
                        @endif
                    </div>
                </div>
            </header>

            <main class="flex-1 p-4 sm:p-6 lg:p-8 bg-[#182a20] overflow-y-auto">
                <div class="max-w-full mx-auto">
                    <div x-data="{ show: false }" x-init="setTimeout(() => show = true, 50)"
                        x-show="show"
                        x-transition:enter="transition ease-out duration-300"
                        x-transition:enter-start="opacity-0 translate-y-4"
                        x-transition:enter-end="opacity-100 translate-y-0">
                        {{ $slot }}
                    </div>
                </div>
            </main>
        </div>
    </div>

    <script>
        document.addEventListener('livewire:navigated', () => {
            if (window.innerWidth < 1024) {
                window.dispatchEvent(new CustomEvent('close-sidebar'));
            }
            // Trigger redraw peta jika sedang berada di halaman peta
            const mainMap = document.getElementById('kerawanan-main-map');
            if (mainMap && mainMap._leaflet_map) {
                setTimeout(() => mainMap._leaflet_map.invalidateSize(), 150);
            }
        });
    </script>
</body>

</html>