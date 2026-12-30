@extends('layouts.app')

@section('title', $isKiosk ? 'Anjungan Denah Interaktif — Janti Park Klaten' : 'Janti Park Interactive Facility Directory')

@section('content')
<div data-janti-map-root class="flex h-screen flex-col overflow-hidden bg-slate-100 {{ $isKiosk ? 'select-none' : '' }}">
    <!-- Top Header -->
    <header class="z-30 flex shrink-0 items-center justify-between border-b border-slate-200 bg-white px-4 py-3 shadow-sm lg:px-6">
        <div class="flex items-center gap-3">
            <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-sky-600 text-white shadow-sm">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 21s-6-5.686-6-10a6 6 0 1112 0c0 4.314-6 10-6 10z"/>
                    <circle cx="12" cy="11" r="2.2"/>
                </svg>
            </div>
            <div>
                <h1 class="text-base font-bold leading-tight text-slate-900 sm:text-lg">
                    {{ $isKiosk ? 'Peta & Informasi Fasilitas Janti Park' : 'Janti Park Directory' }}
                </h1>
                <p class="text-xs text-slate-500">Desa Janti, Polanharjo, Klaten &middot; Sentuh lokasi atau pilih fasilitas</p>
            </div>
        </div>

        <div class="flex items-center gap-2">
            <span class="hidden rounded-full bg-emerald-50 px-3 py-1 text-xs font-medium text-emerald-700 sm:inline-flex">
                Buka 08.00 – 16.00 WIB
            </span>
            <button type="button" onclick="document.getElementById('infoModal').classList.remove('hidden')"
                class="rounded-lg border border-slate-200 bg-white font-semibold text-slate-700 hover:bg-slate-50 {{ $isKiosk ? 'px-4 py-2 text-sm' : 'px-3 py-1.5 text-xs' }}">
                Info Wisata
            </button>

            @if(!$isKiosk)
                <a href="{{ route('directory.kiosk') }}"
                   class="rounded-lg border border-sky-200 bg-sky-50 px-3 py-1.5 text-xs font-semibold text-sky-700 hover:bg-sky-100">
                    Mode Kiosk
                </a>
                @auth
                    <a href="{{ route('admin.facilities.index') }}"
                       class="rounded-lg bg-slate-900 px-3 py-1.5 text-xs font-semibold text-white hover:bg-slate-800">
                        Panel Admin
                    </a>
                @else
                    <a href="{{ route('login') }}"
                       class="rounded-lg bg-slate-900 px-3 py-1.5 text-xs font-semibold text-white hover:bg-slate-800">
                        Login Pengelola
                    </a>
                @endauth
            @endif
        </div>
    </header>

    <!-- Quick Tap Bar (Khusus Layar Sentuh / Pencarian Instan) -->
    @if($quickFacilities->isNotEmpty())
        <div class="z-20 flex shrink-0 items-center gap-2 overflow-x-auto border-b border-slate-200 bg-white/95 px-4 py-2.5 lg:px-6">
            <span class="shrink-0 text-[11px] font-bold uppercase tracking-wider text-slate-400">Akses Cepat:</span>
            @foreach($quickFacilities as $quick)
                <button type="button" data-quick-slug="{{ $quick['slug'] }}"
                    class="inline-flex shrink-0 items-center gap-2 rounded-xl border border-slate-200 bg-white font-semibold text-slate-800 shadow-sm transition hover:bg-slate-50 active:scale-95 {{ $isKiosk ? 'px-4 py-2 text-sm' : 'px-3 py-1.5 text-xs' }}">
                    <span class="flex h-6 w-6 items-center justify-center rounded-lg text-white" style="background-color: {{ $quick['color'] }}">
                        <span data-facility-icon="{{ $quick['icon'] }}" data-icon-class="h-3.5 w-3.5 text-white"></span>
                    </span>
                    {{ $quick['label'] }}
                </button>
            @endforeach
            <button type="button" data-reset-all
                class="ml-auto inline-flex shrink-0 items-center gap-1.5 rounded-xl border border-slate-200 bg-slate-100 font-semibold text-slate-700 hover:bg-slate-200 active:scale-95 {{ $isKiosk ? 'px-4 py-2 text-sm' : 'px-3 py-1.5 text-xs' }}">
                Reset Denah
            </button>
        </div>
    @endif

    <!-- Mobile Tab Switcher -->
    <div class="flex gap-2 border-b border-slate-200 bg-white px-4 py-2 lg:hidden">
        <button type="button" data-tab-map class="flex-1 rounded-lg bg-sky-600 px-3 py-2 text-xs font-semibold text-white shadow-sm">
            Peta Denah
        </button>
        <button type="button" data-tab-list class="flex-1 rounded-lg bg-slate-100 px-3 py-2 text-xs font-semibold text-slate-700">
            Daftar Fasilitas ({{ $facilities->count() }})
        </button>
    </div>

    <!-- Main Content Split Layout -->
    <div class="relative flex min-h-0 flex-1 flex-col lg:flex-row">
        <!-- Left Sidebar: Search, Filter & Directory List -->
        <aside data-sidebar-pane class="hidden w-full shrink-0 flex-col border-r border-slate-200 bg-white lg:flex {{ $isKiosk ? 'lg:w-[400px]' : 'lg:w-96' }}">
            <div class="space-y-3 border-b border-slate-200 p-4">
                <div class="relative">
                    <svg class="pointer-events-none absolute left-3 top-3 h-4 w-4 text-slate-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35m0 0A7.5 7.5 0 105.64 5.64a7.5 7.5 0 0011.01 11.01z"/>
                    </svg>
                    <input type="text" data-search-input
                        placeholder="Cari fasilitas (kolam busa, musholla, toilet...)"
                        class="w-full rounded-xl border border-slate-200 bg-slate-50 pl-9 pr-3 text-sm text-slate-800 placeholder-slate-400 focus:border-sky-500 focus:bg-white focus:outline-none focus:ring-2 focus:ring-sky-500/20 {{ $isKiosk ? 'py-2.5' : 'py-2' }}">
                </div>

                <div>
                    <select data-zone-select
                        class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3 text-xs font-medium text-slate-700 focus:border-sky-500 focus:bg-white focus:outline-none {{ $isKiosk ? 'py-2.5' : 'py-2' }}">
                        <option value="all">Semua Zona Kawasan</option>
                        @foreach($zones as $zone)
                            <option value="{{ $zone->slug }}">{{ $zone->name }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Category Chips -->
                <div class="flex flex-wrap gap-1.5">
                    <button type="button" data-category-btn="all" data-active="true"
                        class="rounded-full bg-slate-900 font-semibold text-white ring-2 ring-slate-900 transition {{ $isKiosk ? 'px-3.5 py-1.5 text-xs' : 'px-3 py-1 text-xs' }}">
                        Semua
                    </button>
                    @foreach($categories as $category)
                        <button type="button" data-category-btn="{{ $category->slug }}" data-active="false"
                            class="inline-flex items-center gap-1.5 rounded-full border border-slate-200 bg-white font-medium text-slate-700 hover:bg-slate-50 transition {{ $isKiosk ? 'px-3 py-1.5 text-xs' : 'px-2.5 py-1 text-xs' }}">
                            <span class="h-2.5 w-2.5 rounded-full" style="background-color: {{ $category->color_hex }}"></span>
                            {{ $category->name }}
                        </button>
                    @endforeach
                </div>
            </div>

            <div class="flex items-center justify-between bg-slate-50 px-4 py-2 text-xs font-semibold text-slate-500">
                <span>DIREKTORI FASILITAS</span>
                <span data-facility-count>{{ $facilities->count() }} fasilitas</span>
            </div>

            <div data-facility-list class="scrollbar-thin flex-1 space-y-2.5 overflow-y-auto p-4"></div>
        </aside>

        <!-- Right Pane: Interactive Map Canvas -->
        <main data-map-pane class="relative flex-1 overflow-hidden bg-slate-100">
            <!-- Map Viewport -->
            <div data-map-viewport class="relative flex h-full w-full touch-none cursor-grab items-center justify-center overflow-hidden p-3 sm:p-6 select-none">
                <div data-map-stage class="relative w-full max-w-4xl origin-top-left rounded-2xl border border-slate-200 bg-white shadow-lg overflow-hidden">
                    <img src="{{ asset('images/denah-janti-park-realistis.jpg') }}"
                         alt="Denah Realistis Kawasan Wisata Janti Park Klaten"
                         draggable="false"
                         class="block h-auto w-full rounded-2xl pointer-events-none select-none">
                    <!-- Compass Badge Overlay -->
                    <div class="pointer-events-none absolute right-6 top-6 flex h-16 w-16 flex-col items-center justify-center rounded-full border border-slate-200/90 bg-white/85 shadow-sm backdrop-blur">
                        <span class="text-[10px] font-extrabold text-rose-600">U</span>
                        <div class="flex w-full items-center justify-between px-1.5 text-[9px] font-bold text-slate-600">
                            <span>B</span>
                            <svg class="h-5 w-5" viewBox="0 0 24 24">
                                <polygon points="12,2 15,12 12,10 9,12" fill="#e11d48"/>
                                <polygon points="12,22 15,12 12,14 9,12" fill="#334155"/>
                            </svg>
                            <span>T</span>
                        </div>
                        <span class="text-[10px] font-bold text-slate-600">S</span>
                    </div>
                    <div data-pin-layer class="absolute inset-0"></div>
                </div>
            </div>

            <!-- Floating Legend (Top Left) -->
            <div class="pointer-events-none absolute left-4 top-4 hidden rounded-xl border border-slate-200/80 bg-white/90 px-3 py-2 shadow-sm backdrop-blur sm:block">
                <p class="mb-1 text-[10px] font-bold uppercase tracking-wider text-slate-400">Petunjuk Layar</p>
                <p class="text-xs text-slate-600">
                    {{ $isKiosk ? 'Geser peta, tekan + / - untuk zoom, & sentuh pin untuk info.' : 'Geser peta, scroll untuk zoom, & klik pin untuk detail.' }}
                </p>
            </div>

            <!-- Zoom Controls (Top Right) -->
            <div class="absolute right-4 top-4 z-20 flex flex-col gap-1.5 rounded-xl border border-slate-200 bg-white/95 p-1.5 shadow-md backdrop-blur">
                <button type="button" data-zoom-in title="Perbesar"
                    class="flex items-center justify-center rounded-lg font-bold text-slate-700 hover:bg-slate-100 active:bg-slate-200 {{ $isKiosk ? 'h-11 w-11 text-xl' : 'h-8 w-8 text-base' }}">+</button>
                <button type="button" data-zoom-out title="Perkecil"
                    class="flex items-center justify-center rounded-lg font-bold text-slate-700 hover:bg-slate-100 active:bg-slate-200 {{ $isKiosk ? 'h-11 w-11 text-xl' : 'h-8 w-8 text-base' }}">&minus;</button>
                <button type="button" data-zoom-reset title="Reset Posisi"
                    class="flex items-center justify-center rounded-lg font-semibold text-slate-600 hover:bg-slate-100 active:bg-slate-200 {{ $isKiosk ? 'h-11 w-11 text-xs' : 'h-8 w-8 text-xs' }}">1:1</button>
            </div>

            <!-- Idle Auto-Reset Countdown Toast (Kiosk Mode) -->
            <div data-idle-notice class="hidden absolute bottom-4 left-4 z-30 rounded-xl border border-amber-200 bg-amber-50/95 px-4 py-2.5 text-xs font-semibold text-amber-800 shadow-lg backdrop-blur">
                Layar akan kembali ke tampilan awal dalam <span data-idle-seconds>10</span> detik. Sentuh layar untuk melanjutkan.
            </div>

            <!-- Floating Facility Detail Card -->
            <div data-detail-card class="hidden absolute bottom-4 left-4 right-4 z-30 rounded-2xl border border-slate-200 bg-white p-4 shadow-xl sm:left-auto sm:w-96">
                <div class="flex items-start justify-between gap-3">
                    <div class="flex items-start gap-3">
                        <div data-detail-icon class="mt-0.5 flex h-10 w-10 shrink-0 items-center justify-center rounded-xl shadow-sm"></div>
                        <div>
                            <span data-detail-category class="inline-block rounded-full px-2.5 py-0.5 text-[11px] font-semibold"></span>
                            <h2 data-detail-name class="mt-1 text-base font-bold text-slate-900"></h2>
                            <p data-detail-zone class="text-xs font-medium text-slate-500"></p>
                        </div>
                    </div>
                    <button type="button" data-detail-close aria-label="Tutup detail"
                        class="rounded-lg p-1.5 text-slate-400 hover:bg-slate-100 hover:text-slate-600">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>

                <p data-detail-desc class="mt-3 text-sm leading-relaxed text-slate-600"></p>

                <div class="mt-4 flex flex-wrap items-center justify-between gap-2 border-t border-slate-100 pt-3">
                    <div class="text-xs text-slate-500">
                        Jam: <span data-detail-hours class="font-semibold text-slate-700"></span>
                    </div>
                    <span data-detail-access></span>
                </div>
            </div>
        </main>
    </div>
</div>

<!-- Info Wisata Modal -->
<div id="infoModal" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 p-4 backdrop-blur-sm">
    <div class="w-full max-w-md rounded-2xl bg-white p-6 shadow-2xl">
        <div class="flex items-center justify-between">
            <h3 class="text-lg font-bold text-slate-900">Informasi Wisata Janti Park</h3>
            <button type="button" onclick="document.getElementById('infoModal').classList.add('hidden')"
                class="rounded-lg p-1.5 text-slate-400 hover:bg-slate-100">&times;</button>
        </div>
        <div class="mt-4 space-y-3 text-sm text-slate-600">
            <div>
                <p class="font-semibold text-slate-800">Alamat</p>
                <p>Dusun Ngendo, Desa Janti, Kec. Polanharjo, Kab. Klaten, Jawa Tengah</p>
            </div>
            <div class="grid grid-cols-2 gap-3 rounded-xl bg-slate-50 p-3">
                <div>
                    <p class="text-xs font-semibold text-slate-500">JAM BUKA</p>
                    <p class="font-bold text-slate-800">08.00 – 16.00 WIB</p>
                </div>
                <div>
                    <p class="text-xs font-semibold text-slate-500">ESTIMASI HTM</p>
                    <p class="font-bold text-slate-800">Rp5.000 – Rp8.000</p>
                </div>
            </div>
            <div>
                <p class="font-semibold text-slate-800">Aksesibilitas</p>
                <p>Jalur kawasan relatif rata dan ramah pengunjung lansia maupun pengguna kursi roda.</p>
            </div>
            <div class="text-xs text-slate-500 pt-2 border-t border-slate-100">
                Media Sosial Resmi: <span class="font-medium text-slate-700">@jantipark.klaten</span> &middot; <span class="font-medium text-slate-700">jantipark.com</span>
            </div>
        </div>
        <button type="button" onclick="document.getElementById('infoModal').classList.add('hidden')"
            class="mt-5 w-full rounded-xl bg-sky-600 py-3 text-sm font-semibold text-white hover:bg-sky-700">
            Tutup
        </button>
    </div>
</div>
@endsection

@push('scripts')
<script>
    window.__JANTI_FACILITIES__ = @json($facilities);
    window.__JANTI_INITIAL_SLUG__ = @json($selectedSlug);
    window.__JANTI_IS_KIOSK__ = @json($isKiosk);
</script>
@endpush
