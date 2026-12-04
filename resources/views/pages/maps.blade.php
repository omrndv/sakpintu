@extends(request()->routeIs('portal.warga.*') ? 'layouts.warga' : 'layouts.app')

@section('title', 'Peta Instansi & Radar Pungli 4 Warna — SAKPINTU')

@section('content')
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" crossorigin="" />

    <div
        x-data="sakpintuMaps({
            cities: @js($cities),
            cityCenters: @js($cityCenters),
            initialQuery: @js($initialQuery),
            initialOffices: @js($initialOffices),
            isAuthenticated: {{ auth()->check() ? 'true' : 'false' }},
            userName: @js(auth()->user()?->name ?? ''),
            searchUrl: '{{ route('maps.search') }}',
            radarUrl: '{{ route('radar') }}',
            loginUrl: '{{ route('login', ['redirect' => route('maps')]) }}',
        })"
        class="bg-paper"
    >
        <!-- Compact Top Search & Controls Bar -->
        <section class="border-b border-black/[0.06] bg-paper-band">
            <div class="mx-auto max-w-7xl px-4 py-4 sm:px-6 sm:py-5 lg:px-8">
                @if (session('auth_success'))
                    <div class="mb-3 rounded-xl border border-emerald-200 bg-emerald-50 px-3.5 py-2.5 text-[0.8rem] font-semibold text-emerald-900">
                        {{ session('auth_success') }}
                    </div>
                @endif

                <div class="flex flex-col gap-3 lg:flex-row lg:items-center lg:justify-between">
                    <!-- Goal Search Input -->
                    <form @submit.prevent="runSearch()" class="flex-1 max-w-2xl">
                        <div class="flex items-center gap-2 rounded-xl border border-black/12 bg-white p-1.5 shadow-2xs focus-within:border-[#111827]">
                            <i data-lucide="search" class="ml-2 h-4 w-4 shrink-0 text-[#94A3B8]"></i>
                            <input
                                type="text"
                                x-model="query"
                                placeholder="Cari tujuan: ingin buat SIM, dompet hilang, paspor..."
                                class="w-full border-0 bg-transparent py-1.5 text-[0.875rem] text-[#111827] placeholder:text-[#94A3B8] focus:outline-none"
                            >
                            <button
                                x-show="query"
                                x-cloak
                                type="button"
                                @click="query = ''; runSearch()"
                                aria-label="Hapus pencarian"
                                class="rounded-lg p-1 text-[#94A3B8] hover:text-[#111827]"
                            >
                                <i data-lucide="x" class="h-4 w-4"></i>
                            </button>
                            <button type="submit" class="btn-lime shrink-0 px-4 py-2 text-[0.8rem]">
                                Cari
                            </button>
                        </div>
                    </form>

                    <!-- GPS Button + City Switcher -->
                    <div class="flex items-center gap-2">
                        <button
                            type="button"
                            @click="locateUser()"
                            :class="gpsActive ? 'bg-[#111827] text-[#DDF843] border-[#111827]' : 'bg-white text-[#111827] border-black/15 hover:border-[#111827]'"
                            class="inline-flex shrink-0 items-center gap-1.5 rounded-xl border px-3.5 py-2 text-[0.8rem] font-semibold transition-colors"
                        >
                            <i data-lucide="crosshair" class="h-4 w-4" :class="gpsLoading ? 'animate-spin' : ''"></i>
                            <span x-text="gpsLoading ? 'Mencari GPS...' : (gpsActive ? 'GPS Aktif' : 'GPS Saya')"></span>
                        </button>

                        <select
                            x-model="selectedCity"
                            @change="onCityChange()"
                            class="flex-1 rounded-xl border border-black/15 bg-white px-3 py-2 text-[0.8rem] font-semibold text-[#111827] focus:border-[#111827] focus:outline-none sm:flex-none"
                        >
                            <option value="Semua">Semua Kota</option>
                            <template x-for="c in cities" :key="c">
                                <option :value="c" x-text="c"></option>
                            </template>
                        </select>
                    </div>
                </div>

                <!-- Quick Goal Chips + 4-Color Radar Filter -->
                <div class="mt-3 flex flex-wrap items-center justify-between gap-2.5">
                    <!-- Goal Chips -->
                    <div class="flex items-center gap-1.5 overflow-x-auto pb-0.5">
                        @php
                            $goalChips = [
                                ['label' => 'Ingin buat SIM', 'q' => 'ingin buat sim'],
                                ['label' => 'Dompet hilang', 'q' => 'dompet hilang'],
                                ['label' => 'Bikin Paspor', 'q' => 'bikin paspor'],
                                ['label' => 'Buat SKCK', 'q' => 'buat skck'],
                                ['label' => 'NIB UMKM', 'q' => 'nib umkm'],
                            ];
                        @endphp
                        @foreach ($goalChips as $chip)
                            <button
                                type="button"
                                @click="query = '{{ $chip['q'] }}'; runSearch()"
                                :class="query.toLowerCase() === '{{ $chip['q'] }}' ? 'bg-[#111827] text-white border-[#111827]' : 'bg-white text-[#111827] border-black/10 hover:border-[#111827]'"
                                class="shrink-0 rounded-full border px-3 py-1 text-[0.75rem] font-semibold transition-colors"
                            >
                                {{ $chip['label'] }}
                            </button>
                        @endforeach
                    </div>

                    <!-- 4-Color Radar Pungli Legend & Filter -->
                    <div class="flex items-center gap-1.5 overflow-x-auto pb-0.5">
                        <button
                            type="button"
                            @click="radarFilter = 'all'; runSearch()"
                            :class="radarFilter === 'all' ? 'bg-[#111827] text-white' : 'bg-white text-[#6B7280] border border-black/10'"
                            class="shrink-0 rounded-full px-2.5 py-1 text-[0.7rem] font-semibold"
                        >
                            Semua
                        </button>
                        <button
                            type="button"
                            @click="radarFilter = 'green'; runSearch()"
                            :class="radarFilter === 'green' ? 'ring-2 ring-emerald-600 bg-emerald-50 text-emerald-900' : 'bg-white text-[#111827] border border-black/10'"
                            class="inline-flex shrink-0 items-center gap-1.5 rounded-full px-2.5 py-1 text-[0.7rem] font-semibold"
                        >
                            <span class="h-2.5 w-2.5 rounded-full bg-emerald-600"></span>
                            Hijau
                        </button>
                        <button
                            type="button"
                            @click="radarFilter = 'yellow'; runSearch()"
                            :class="radarFilter === 'yellow' ? 'ring-2 ring-amber-500 bg-amber-50 text-amber-900' : 'bg-white text-[#111827] border border-black/10'"
                            class="inline-flex shrink-0 items-center gap-1.5 rounded-full px-2.5 py-1 text-[0.7rem] font-semibold"
                        >
                            <span class="h-2.5 w-2.5 rounded-full bg-amber-400"></span>
                            Kuning
                        </button>
                        <button
                            type="button"
                            @click="radarFilter = 'red'; runSearch()"
                            :class="radarFilter === 'red' ? 'ring-2 ring-red-600 bg-red-50 text-red-900' : 'bg-white text-[#111827] border border-black/10'"
                            class="inline-flex shrink-0 items-center gap-1.5 rounded-full px-2.5 py-1 text-[0.7rem] font-semibold"
                        >
                            <span class="h-2.5 w-2.5 rounded-full bg-red-600"></span>
                            Merah
                        </button>
                        <button
                            type="button"
                            @click="radarFilter = 'black'; runSearch()"
                            :class="radarFilter === 'black' ? 'ring-2 ring-[#111827] bg-[#111827] text-white' : 'bg-white text-[#111827] border border-black/10'"
                            class="inline-flex shrink-0 items-center gap-1.5 rounded-full px-2.5 py-1 text-[0.7rem] font-semibold"
                        >
                            <span class="h-2.5 w-2.5 rounded-full bg-[#111827] ring-1 ring-red-500"></span>
                            Hitam
                        </button>
                    </div>
                </div>
            </div>
        </section>

        <!-- Main Split Workspace: Sticky Map on Desktop (Zero Left-Column Void!) + Right Panel -->
        <div class="mx-auto max-w-7xl px-4 py-4 sm:px-6 sm:py-6 lg:px-8">
            <div class="grid grid-cols-1 items-start gap-5 lg:grid-cols-12">
                <!-- MAP CANVAS (7 cols desktop, sticky while scrolling right panel) -->
                <div class="lg:sticky lg:top-24 lg:col-span-7">
                    <div class="relative isolate z-0 overflow-hidden rounded-2xl border border-black/12 bg-[#EEF1F5] shadow-sm">
                        <!-- REAL-TIME TURN-BY-TURN NAVIGATION HUD (Visible when Live Nav is active for Logged-in Users) -->
                        <div
                            x-show="liveNav.active"
                            x-cloak
                            class="absolute inset-x-3 top-3 z-[450] rounded-2xl bg-[#111827] p-3.5 text-white shadow-xl"
                        >
                            <div class="flex items-start justify-between gap-3">
                                <div class="flex items-start gap-3">
                                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-[#DDF843] text-[#111827]">
                                        <i data-lucide="navigation" class="h-5 w-5"></i>
                                    </span>
                                    <div class="min-w-0">
                                        <div class="flex items-center gap-2">
                                            <span class="inline-flex items-center gap-1 rounded-full bg-emerald-500/20 px-2 py-0.5 text-[0.65rem] font-bold text-emerald-300">
                                                <span class="h-1.5 w-1.5 animate-pulse rounded-full bg-emerald-400"></span>
                                                NAVIGASI LIVE GPS
                                            </span>
                                            <span class="font-mono-num text-[0.72rem] text-white/75" x-text="liveNav.distanceText + ' · ' + liveNav.durationText"></span>
                                        </div>
                                        <p class="mt-1 text-[0.9rem] font-bold leading-snug text-white" x-text="liveNav.currentInstruction"></p>
                                        <p class="mt-0.5 truncate text-[0.72rem] text-white/65" x-text="'Tujuan: ' + (liveNav.targetOffice?.name || '')"></p>
                                    </div>
                                </div>
                                <button
                                    type="button"
                                    @click="stopLiveNavigation()"
                                    class="shrink-0 rounded-lg bg-red-600 px-2.5 py-1.5 text-[0.72rem] font-bold text-white hover:bg-red-700"
                                >
                                    Stop
                                </button>
                            </div>

                            <!-- Step controls for turn-by-turn preview -->
                            <div x-show="liveNav.steps.length > 1" class="mt-2.5 flex items-center justify-between border-t border-white/10 pt-2 text-[0.72rem]">
                                <span class="text-white/70" x-text="'Petunjuk ' + (liveNav.stepIdx + 1) + ' dari ' + liveNav.steps.length"></span>
                                <div class="flex items-center gap-1.5">
                                    <button type="button" @click="prevNavStep()" class="rounded-md bg-white/10 px-2 py-1 hover:bg-white/20">←</button>
                                    <button type="button" @click="nextNavStep()" class="rounded-md bg-white/10 px-2 py-1 hover:bg-white/20">Berikutnya →</button>
                                </div>
                            </div>
                        </div>

                        <!-- Leaflet Map Container -->
                        <div id="sakpintu-map" class="h-[360px] w-full sm:h-[480px] lg:h-[600px]"></div>

                        <!-- Bottom Floating Status Pill on Map -->
                        <div class="pointer-events-none absolute bottom-3 left-3 z-[400] flex flex-wrap items-center gap-1.5">
                            <span class="pointer-events-auto rounded-full bg-white/95 px-3 py-1 text-[0.7rem] font-semibold text-[#111827] shadow-md backdrop-blur-sm">
                                <span x-text="offices.length"></span> instansi tampil
                            </span>
                            <span x-show="gpsStatusText" x-cloak class="pointer-events-auto rounded-full bg-[#111827]/90 px-3 py-1 text-[0.7rem] font-medium text-white shadow-md" x-text="gpsStatusText"></span>
                        </div>
                    </div>
                </div>

                <!-- RIGHT PANEL (5 cols): Multi-Step Journey OR Nearest Offices List -->
                <div class="space-y-4 lg:col-span-5">
                    <!-- A. MULTI-STEP JOURNEY CARD (e.g. "ingin buat SIM" -> 1. Klinik Kesehatan -> 2. Satpas Uji -> 3. Cetak SIM) -->
                    <template x-if="journey">
                        <div class="overflow-hidden rounded-2xl border border-black/[0.08] bg-white shadow-2xs">
                            <div class="border-b border-black/[0.06] bg-[#DDF843]/40 p-4">
                                <div class="flex items-start justify-between gap-2">
                                    <div>
                                        <span class="inline-block rounded-md bg-[#111827] px-2 py-0.5 text-[0.65rem] font-bold text-[#DDF843] uppercase">Rute Berantai Otomatis</span>
                                        <h2 class="mt-1.5 text-[1.05rem] font-bold text-[#111827]" x-text="journey.title"></h2>
                                        <p class="mt-0.5 text-[0.78rem] text-[#111827]/80" x-text="journey.summary"></p>
                                    </div>
                                    <button
                                        type="button"
                                        @click="clearJourney()"
                                        class="rounded-lg bg-white/80 p-1.5 text-[#111827] hover:bg-white"
                                        aria-label="Tutup rute"
                                    >
                                        <i data-lucide="x" class="h-4 w-4"></i>
                                    </button>
                                </div>
                            </div>

                            <div class="divide-y divide-black/[0.06]">
                                <template x-for="st in journey.steps" :key="st.step">
                                    <div class="p-4 transition-colors hover:bg-[#F9F9FB]">
                                        <div class="flex items-start gap-3">
                                            <span class="font-mono-num flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-[#111827] text-[0.78rem] font-bold text-[#DDF843]" x-text="st.step"></span>
                                            <div class="min-w-0 flex-1">
                                                <div class="flex flex-wrap items-center justify-between gap-1.5">
                                                    <h3 class="text-[0.9rem] font-bold text-[#111827]" x-text="st.title"></h3>
                                                    <span
                                                        class="inline-flex items-center gap-1 rounded-full px-2 py-0.5 text-[0.68rem] font-bold"
                                                        :class="radarBadgeClass(st.office.radar_level)"
                                                    >
                                                        <span class="h-1.5 w-1.5 rounded-full" :class="radarDotClass(st.office.radar_level)"></span>
                                                        <span x-text="st.office.clean_rate + '%'"></span>
                                                    </span>
                                                </div>
                                                <p class="mt-0.5 text-[0.8rem] font-semibold text-[#111827]" x-text="st.office.name"></p>
                                                <p class="mt-0.5 text-[0.75rem] text-[#6B7280]" x-text="st.desc"></p>
                                                <div class="mt-2 flex flex-wrap items-center gap-2 text-[0.72rem] text-[#6B7280]">
                                                    <span class="font-mono-num font-semibold text-[#111827]" x-text="(st.office.distance_km ?? '?') + ' km'"></span>
                                                    <span>·</span>
                                                    <span x-text="st.fee"></span>
                                                </div>

                                                <div class="mt-3 flex flex-wrap items-center gap-2">
                                                    <button
                                                        type="button"
                                                        @click="focusOffice(st.office)"
                                                        class="rounded-lg border border-black/12 bg-white px-3 py-1.5 text-[0.75rem] font-semibold text-[#111827] hover:border-[#111827]"
                                                    >
                                                        Lihat Pin
                                                    </button>
                                                    <button
                                                        type="button"
                                                        @click="startNavigation(st.office)"
                                                        class="btn-lime px-3 py-1.5 text-[0.75rem]"
                                                    >
                                                        <i data-lucide="navigation" class="h-3.5 w-3.5"></i>
                                                        Navigasi Live
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </template>
                            </div>

                            <div class="flex items-center justify-between border-t border-black/[0.06] bg-[#F9F9FB] px-4 py-3">
                                <a :href="journey.diagnose_url" class="text-[0.78rem] font-semibold text-[#111827] underline decoration-[#9BB4F5] decoration-2 underline-offset-4">
                                    Lihat Checklist Syarat Berkas →
                                </a>
                            </div>
                        </div>
                    </template>

                    <!-- B. SELECTED OFFICE DETAIL CARD -->
                    <template x-if="selectedOffice">
                        <div class="rounded-2xl border-2 border-[#111827] bg-white p-4 shadow-md">
                            <div class="flex items-start justify-between gap-2">
                                <div>
                                    <span
                                        class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-0.5 text-[0.7rem] font-bold"
                                        :class="radarBadgeClass(selectedOffice.radar_level)"
                                    >
                                        <span class="h-2 w-2 rounded-full" :class="radarDotClass(selectedOffice.radar_level)"></span>
                                        <span x-text="selectedOffice.radar_label + ' (' + selectedOffice.clean_rate + '%)'"></span>
                                    </span>
                                    <h3 class="mt-2 text-[1rem] font-bold text-[#111827]" x-text="selectedOffice.name"></h3>
                                    <p class="mt-0.5 text-[0.78rem] text-[#6B7280]" x-text="selectedOffice.address"></p>
                                </div>
                                <button type="button" @click="selectedOffice = null" class="rounded-lg p-1 text-[#94A3B8] hover:text-[#111827]">
                                    <i data-lucide="x" class="h-4 w-4"></i>
                                </button>
                            </div>

                            <div class="mt-3 flex flex-wrap items-center gap-3 text-[0.75rem] text-[#6B7280]">
                                <span class="font-mono-num font-semibold text-[#111827]" x-text="(selectedOffice.distance_km ?? '-') + ' km dari lokasi'"></span>
                                <span>·</span>
                                <span x-text="selectedOffice.opening_hours"></span>
                            </div>

                            <p
                                x-show="selectedOffice.pungli_note"
                                class="mt-3 rounded-xl px-3 py-2 text-[0.78rem] leading-relaxed"
                                :class="selectedOffice.radar_level === 'black' || selectedOffice.radar_level === 'red' ? 'bg-red-50 text-red-900 border border-red-200' : 'bg-[#F9F9FB] text-[#6B7280]'"
                                x-text="selectedOffice.pungli_note"
                            ></p>

                            <div class="mt-4 grid grid-cols-2 gap-2">
                                <button
                                    type="button"
                                    @click="startNavigation(selectedOffice)"
                                    class="btn-lime py-2.5 text-[0.8rem]"
                                >
                                    <i data-lucide="navigation" class="h-3.5 w-3.5"></i>
                                    Navigasi Live
                                </button>
                                <a
                                    :href="'{{ route('portal.warga') }}?tab=lapor&office_id=' + selectedOffice.id"
                                    class="inline-flex items-center justify-center gap-1.5 rounded-xl border border-red-200 bg-red-50 py-2.5 text-[0.8rem] font-semibold text-red-700 hover:bg-red-100"
                                >
                                    <i data-lucide="shield-alert" class="h-3.5 w-3.5"></i>
                                    Lapor Pungli
                                </a>
                            </div>
                        </div>
                    </template>

                    <!-- C. NEAREST OFFICES DIRECTORY LIST (Hidden while Journey is active to avoid duplication!) -->
                    <div x-show="!journey" class="overflow-hidden rounded-2xl border border-black/[0.08] bg-white">
                        <div class="flex items-center justify-between border-b border-black/[0.06] px-4 py-3.5">
                            <div>
                                <h2 class="text-[0.95rem] font-bold text-[#111827]">Instansi Terdekat</h2>
                                <p class="text-[0.72rem] text-[#6B7280]">Diurutkan berdasarkan jarak & warna radar pungli.</p>
                            </div>
                            <span class="font-mono-num rounded-full bg-[#EEF1F5] px-2.5 py-0.5 text-[0.72rem] font-bold text-[#111827]" x-text="offices.length"></span>
                        </div>

                        <ul class="max-h-[380px] divide-y divide-black/[0.06] overflow-y-auto">
                            <template x-for="office in offices" :key="office.id">
                                <li
                                    @click="focusOffice(office)"
                                    class="cursor-pointer p-3.5 transition-colors hover:bg-[#F9F9FB]"
                                    :class="selectedOffice && selectedOffice.id === office.id ? 'bg-[#DCE4F7]/30' : ''"
                                >
                                    <div class="flex items-start justify-between gap-2.5">
                                        <div class="min-w-0">
                                            <div class="flex items-center gap-1.5 text-[0.7rem] font-medium text-[#6B7280]">
                                                <span x-text="office.city"></span>
                                                <span>·</span>
                                                <span class="truncate" x-text="office.category_label"></span>
                                            </div>
                                            <p class="mt-0.5 text-[0.85rem] font-bold text-[#111827]" x-text="office.name"></p>
                                        </div>
                                        <div class="shrink-0 text-right">
                                            <span
                                                class="inline-flex items-center gap-1 rounded-full px-2 py-0.5 text-[0.68rem] font-bold"
                                                :class="radarBadgeClass(office.radar_level)"
                                            >
                                                <span class="h-1.5 w-1.5 rounded-full" :class="radarDotClass(office.radar_level)"></span>
                                                <span x-text="office.clean_rate + '%'"></span>
                                            </span>
                                            <p class="font-mono-num mt-1 text-[0.7rem] font-semibold text-[#6B7280]" x-text="(office.distance_km ?? '-') + ' km'"></p>
                                        </div>
                                    </div>
                                </li>
                            </template>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <!-- LOGIN GATE MODAL FOR REAL-TIME TURN-BY-TURN NAVIGATION -->
        <div
            x-show="loginGateOpen"
            x-cloak
            x-transition.opacity.duration.150ms
            @keydown.escape.window="loginGateOpen = false"
            class="fixed inset-0 z-[60] flex items-end justify-center bg-black/50 p-0 backdrop-blur-xs sm:items-center sm:p-4"
        >
            <div @click.outside="loginGateOpen = false" class="w-full max-w-md rounded-t-3xl bg-white p-5 pb-7 shadow-2xl sm:rounded-2xl sm:p-6">
                <div class="flex items-start justify-between gap-3">
                    <div class="flex items-center gap-2.5">
                        <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-[#DDF843] text-[#111827]">
                            <i data-lucide="navigation" class="h-5 w-5"></i>
                        </span>
                        <div>
                            <h3 class="text-[1rem] font-bold text-[#111827]">Aktifkan Navigasi Jalur Real-Time</h3>
                            <p class="text-[0.75rem] text-[#6B7280]">Khusus warga yang sudah masuk</p>
                        </div>
                    </div>
                    <button type="button" @click="loginGateOpen = false" class="rounded-full bg-[#EEF1F5] p-1.5 text-[#111827]">
                        <i data-lucide="x" class="h-4 w-4"></i>
                    </button>
                </div>

                <p class="mt-3 text-[0.82rem] leading-relaxed text-[#6B7280]">
                    Masuk ke Portal Warga untuk mendapatkan **navigasi arah jalur real-time (turn-by-turn GPS)** langsung di peta SAKPINTU menuju <strong class="text-[#111827]" x-text="pendingNavOffice?.name"></strong>.
                </p>

                <div class="mt-5 space-y-2.5">
                    <form action="{{ route('login.demo') }}" method="POST">
                        @csrf
                        <input type="hidden" name="redirect" value="{{ route('maps') }}">
                        <button type="submit" class="btn-lime w-full py-3 text-[0.85rem]">
                            <i data-lucide="sparkles" class="h-4 w-4"></i>
                            Masuk Cepat (Akun Warga Demo)
                        </button>
                    </form>

                    <a :href="loginUrl" class="block w-full rounded-xl border border-black/15 bg-white py-2.5 text-center text-[0.82rem] font-semibold text-[#111827] hover:bg-gray-50">
                        Masuk / Daftar dengan Email
                    </a>

                    <a
                        x-show="pendingNavOffice"
                        :href="pendingNavOffice ? 'https://www.google.com/maps/dir/?api=1&destination=' + pendingNavOffice.lat + ',' + pendingNavOffice.lng : '#'"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="block w-full py-2 text-center text-[0.78rem] font-medium text-[#6B7280] underline hover:text-[#111827]"
                    >
                        Atau buka rute di Google Maps eksternal ↗
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" crossorigin=""></script>
<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('sakpintuMaps', (config) => ({
            cities: config.cities,
            cityCenters: config.cityCenters,
            query: config.initialQuery || '',
            selectedCity: 'Semarang',
            radarFilter: 'all',
            offices: config.initialOffices || [],
            journey: null,
            selectedOffice: null,
            isAuthenticated: config.isAuthenticated,
            radarUrl: config.radarUrl,
            loginUrl: config.loginUrl,

            userLat: -6.9932,
            userLng: 110.4203,
            gpsActive: false,
            gpsLoading: false,
            gpsStatusText: '',

            loginGateOpen: false,
            pendingNavOffice: null,

            liveNav: {
                active: false,
                targetOffice: null,
                watchId: null,
                distanceText: '',
                durationText: '',
                steps: [],
                stepIdx: 0,
                currentInstruction: '',
            },

            map: null,
            markersLayer: null,
            routeLayer: null,
            userMarker: null,

            init() {
                this.$nextTick(() => {
                    this.initMap();
                    this.runSearch();
                });
            },

            initMap() {
                this.map = L.map('sakpintu-map', { zoomControl: true }).setView([this.userLat, this.userLng], 12);
                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    maxZoom: 19,
                    attribution: '&copy; OpenStreetMap contributors',
                }).addTo(this.map);

                this.markersLayer = L.layerGroup().addTo(this.map);
                this.routeLayer = L.layerGroup().addTo(this.map);
            },

            onCityChange() {
                this.gpsActive = false;
                this.gpsStatusText = '';
                if (this.selectedCity !== 'Semua' && this.cityCenters[this.selectedCity]) {
                    this.userLat = this.cityCenters[this.selectedCity].lat;
                    this.userLng = this.cityCenters[this.selectedCity].lng;
                    this.map?.setView([this.userLat, this.userLng], 12);
                } else {
                    this.map?.setView([-6.95, 109.5], 7);
                }
                this.runSearch();
            },

            locateUser() {
                if (!navigator.geolocation) {
                    this.gpsStatusText = 'Browser tidak mendukung GPS';
                    return;
                }
                this.gpsLoading = true;
                this.gpsStatusText = 'Mengambil koordinat GPS...';

                navigator.geolocation.getCurrentPosition(
                    (pos) => {
                        this.gpsLoading = false;
                        this.gpsActive = true;
                        this.selectedCity = 'Semua';
                        this.userLat = pos.coords.latitude;
                        this.userLng = pos.coords.longitude;
                        const acc = Math.round(pos.coords.accuracy || 0);
                        this.gpsStatusText = `GPS Akurat (±${acc}m)`;
                        this.renderUserMarker();
                        this.map?.setView([this.userLat, this.userLng], 13);
                        this.runSearch();
                    },
                    () => {
                        this.gpsLoading = false;
                        this.gpsStatusText = 'Izin GPS ditolak · pakai pilih kota';
                    },
                    { enableHighAccuracy: true, timeout: 10000, maximumAge: 0 }
                );
            },

            renderUserMarker() {
                if (!this.map) return;
                if (this.userMarker) {
                    this.userMarker.setLatLng([this.userLat, this.userLng]);
                    return;
                }
                const icon = L.divIcon({
                    className: '',
                    html: `<div style="width:18px;height:18px;border-radius:9999px;background:#2563EB;border:3px solid #FFFFFF;box-shadow:0 0 0 6px rgba(37,99,235,0.25);"></div>`,
                    iconSize: [18, 18],
                    iconAnchor: [9, 9],
                });
                this.userMarker = L.marker([this.userLat, this.userLng], { icon, zIndexOffset: 900 })
                    .addTo(this.map)
                    .bindPopup('<strong>Lokasi Anda (GPS)</strong>');
            },

            async runSearch() {
                const params = new URLSearchParams({
                    q: this.query,
                    city: this.selectedCity,
                    radar: this.radarFilter,
                    lat: String(this.userLat),
                    lng: String(this.userLng),
                });

                try {
                    const res = await fetch(`${config.searchUrl}?${params.toString()}`);
                    const data = await res.json();
                    this.offices = data.offices || [];
                    this.journey = data.journey || null;
                    this.renderMapPins();
                    if (this.journey && this.journey.steps.length > 0) {
                        this.drawJourneyRoute(this.journey.steps);
                    } else if (!this.liveNav.active) {
                        this.routeLayer?.clearLayers();
                    }
                    this.$nextTick(() => window.refreshLucideIcons?.());
                } catch (e) {
                    console.error('Gagal memuat peta:', e);
                }
            },

            clearJourney() {
                this.query = '';
                this.journey = null;
                this.routeLayer?.clearLayers();
                this.runSearch();
            },

            pinColorHex(level) {
                if (level === 'green') return '#16A34A';
                if (level === 'yellow') return '#EAB308';
                if (level === 'red') return '#DC2626';
                return '#111827';
            },

            radarBadgeClass(level) {
                if (level === 'green') return 'bg-emerald-100 text-emerald-900';
                if (level === 'yellow') return 'bg-amber-100 text-amber-900';
                if (level === 'red') return 'bg-red-100 text-red-900';
                return 'bg-[#111827] text-white ring-1 ring-red-500';
            },

            radarDotClass(level) {
                if (level === 'green') return 'bg-emerald-600';
                if (level === 'yellow') return 'bg-amber-500';
                if (level === 'red') return 'bg-red-600';
                return 'bg-red-500';
            },

            renderMapPins() {
                if (!this.markersLayer) return;
                this.markersLayer.clearLayers();

                const journeyStepByOfficeId = {};
                if (this.journey?.steps) {
                    this.journey.steps.forEach((st) => {
                        journeyStepByOfficeId[st.office.id] = st.step;
                    });
                }

                const bounds = [];
                const officesToPlot = this.journey?.steps
                    ? this.journey.steps.map((s) => s.office)
                    : this.offices;

                officesToPlot.forEach((office) => {
                    const color = this.pinColorHex(office.radar_level);
                    const stepNum = journeyStepByOfficeId[office.id];
                    const ring = office.radar_level === 'black' ? 'box-shadow:0 0 0 4px rgba(220,38,38,0.45),0 6px 14px rgba(0,0,0,0.35);' : 'box-shadow:0 6px 14px rgba(0,0,0,0.28);';

                    const html = stepNum
                        ? `<div style="width:32px;height:32px;border-radius:9999px;background:${color};color:#FFFFFF;border:2.5px solid #FFFFFF;display:flex;align-items:center;justify-content:center;font-weight:800;font-size:13px;${ring}">${stepNum}</div>`
                        : `<div style="width:24px;height:24px;border-radius:9999px;background:${color};border:2.5px solid #FFFFFF;display:flex;align-items:center;justify-content:center;${ring}"><span style="width:7px;height:7px;border-radius:9999px;background:#FFFFFF;"></span></div>`;

                    const icon = L.divIcon({
                        className: '',
                        html,
                        iconSize: stepNum ? [32, 32] : [24, 24],
                        iconAnchor: stepNum ? [16, 16] : [12, 12],
                    });

                    const marker = L.marker([office.lat, office.lng], { icon })
                        .addTo(this.markersLayer)
                        .on('click', () => {
                            this.selectedOffice = office;
                            this.$nextTick(() => window.refreshLucideIcons?.());
                        });

                    marker.bindTooltip(`${stepNum ? 'Tahap ' + stepNum + ': ' : ''}${office.name} (${office.radar_label})`, {
                        direction: 'top',
                        offset: [0, -12],
                    });

                    bounds.push([office.lat, office.lng]);
                });

                if (this.gpsActive) {
                    bounds.push([this.userLat, this.userLng]);
                }

                if (bounds.length > 0 && !this.liveNav.active) {
                    this.map.fitBounds(bounds, { padding: [44, 44], maxZoom: 14 });
                }
            },

            focusOffice(office) {
                this.selectedOffice = office;
                this.map?.setView([office.lat, office.lng], 15, { animate: true });
                this.$nextTick(() => window.refreshLucideIcons?.());
            },

            async drawJourneyRoute(steps) {
                if (!this.routeLayer || steps.length < 2) return;
                this.routeLayer.clearLayers();

                const coords = steps.map((s) => `${s.office.lng},${s.office.lat}`).join(';');
                try {
                    const res = await fetch(`https://router.project-osrm.org/route/v1/driving/${coords}?overview=full&geometries=geojson`);
                    const json = await res.json();
                    if (json.routes?.[0]?.geometry) {
                        L.geoJSON(json.routes[0].geometry, {
                            style: { color: '#111827', weight: 4.5, opacity: 0.85, dashArray: '8 6' },
                        }).addTo(this.routeLayer);
                        return;
                    }
                } catch {}

                // Graceful fallback dashed line
                const latlngs = steps.map((s) => [s.office.lat, s.office.lng]);
                L.polyline(latlngs, { color: '#111827', weight: 3.5, dashArray: '6 8' }).addTo(this.routeLayer);
            },

            startNavigation(office) {
                if (!this.isAuthenticated) {
                    this.pendingNavOffice = office;
                    this.loginGateOpen = true;
                    this.$nextTick(() => window.refreshLucideIcons?.());
                    return;
                }

                this.liveNav.active = true;
                this.liveNav.targetOffice = office;
                this.liveNav.currentInstruction = 'Menghitung jalur jalan raya tercepat...';
                this.selectedOffice = office;
                this.$nextTick(() => window.refreshLucideIcons?.());

                this.renderUserMarker();
                this.fetchLiveOsrmRoute(this.userLat, this.userLng, office.lat, office.lng);

                if (navigator.geolocation && !this.liveNav.watchId) {
                    this.liveNav.watchId = navigator.geolocation.watchPosition(
                        (pos) => {
                            this.userLat = pos.coords.latitude;
                            this.userLng = pos.coords.longitude;
                            this.gpsActive = true;
                            this.renderUserMarker();
                            if (this.liveNav.targetOffice) {
                                this.fetchLiveOsrmRoute(this.userLat, this.userLng, this.liveNav.targetOffice.lat, this.liveNav.targetOffice.lng);
                            }
                        },
                        () => {},
                        { enableHighAccuracy: true, maximumAge: 3000 }
                    );
                }
            },

            async fetchLiveOsrmRoute(fromLat, fromLng, toLat, toLng) {
                if (!this.routeLayer) return;
                this.routeLayer.clearLayers();

                try {
                    const url = `https://router.project-osrm.org/route/v1/driving/${fromLng},${fromLat};${toLng},${toLat}?overview=full&geometries=geojson&steps=true`;
                    const res = await fetch(url);
                    const json = await res.json();
                    const route = json.routes?.[0];
                    if (route) {
                        const geo = L.geoJSON(route.geometry, {
                            style: { color: '#2563EB', weight: 6, opacity: 0.92 },
                        }).addTo(this.routeLayer);
                        this.map.fitBounds(geo.getBounds(), { padding: [60, 60] });

                        const km = (route.distance / 1000).toFixed(1);
                        const mins = Math.max(1, Math.round(route.duration / 60));
                        this.liveNav.distanceText = `${km} km`;
                        this.liveNav.durationText = `${mins} mnt`;

                        const rawSteps = route.legs?.[0]?.steps || [];
                        this.liveNav.steps = rawSteps.map((s) => {
                            const street = s.name ? ` ke ${s.name}` : '';
                            const distM = Math.round(s.distance || 0);
                            const type = s.maneuver?.type || 'continue';
                            const mod = s.maneuver?.modifier || '';
                            if (type === 'arrive') return 'Tiba di lokasi instansi tujuan';
                            if (type === 'depart') return `Mulai perjalanan${street} (${distM} m)`;
                            if (mod.includes('left')) return `Belok kiri${street} (${distM} m)`;
                            if (mod.includes('right')) return `Belok kanan${street} (${distM} m)`;
                            return `Lurus terus${street} (${distM} m)`;
                        });
                        this.liveNav.stepIdx = 0;
                        this.liveNav.currentInstruction = this.liveNav.steps[0] || 'Ikuti jalur biru menuju lokasi tujuan';
                        return;
                    }
                } catch {}

                // Fallback line if OSRM unreachable
                const line = L.polyline([[fromLat, fromLng], [toLat, toLng]], { color: '#2563EB', weight: 5 }).addTo(this.routeLayer);
                this.map.fitBounds(line.getBounds(), { padding: [60, 60] });
                this.liveNav.distanceText = `${this.liveNav.targetOffice?.distance_km ?? '?'} km`;
                this.liveNav.durationText = 'Live GPS';
                this.liveNav.currentInstruction = `Menuju ${this.liveNav.targetOffice?.name}`;
            },

            nextNavStep() {
                if (this.liveNav.stepIdx < this.liveNav.steps.length - 1) {
                    this.liveNav.stepIdx++;
                    this.liveNav.currentInstruction = this.liveNav.steps[this.liveNav.stepIdx];
                }
            },

            prevNavStep() {
                if (this.liveNav.stepIdx > 0) {
                    this.liveNav.stepIdx--;
                    this.liveNav.currentInstruction = this.liveNav.steps[this.liveNav.stepIdx];
                }
            },

            stopLiveNavigation() {
                if (this.liveNav.watchId && navigator.geolocation) {
                    navigator.geolocation.clearWatch(this.liveNav.watchId);
                }
                this.liveNav.active = false;
                this.liveNav.watchId = null;
                this.liveNav.steps = [];
                this.routeLayer?.clearLayers();
            },
        }));
    });
</script>
@endpush
