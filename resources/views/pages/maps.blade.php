@extends(request()->routeIs('portal.warga.*') ? 'layouts.warga' : 'layouts.app')

@section('title', 'Peta Instansi & Radar Pungli 4 Warna — SAKPINTU')

@section('content')
    @vite(['resources/js/leaflet-bundle.js', 'resources/js/maps-3d-overlay.js'])

    @php
        $isWargaPortal = request()->routeIs('portal.warga.*');
        $goalChips = [
            ['label' => 'Ingin buat SIM', 'q' => 'ingin buat sim'],
            ['label' => 'Dompet hilang', 'q' => 'dompet hilang'],
            ['label' => 'Bikin Paspor', 'q' => 'bikin paspor'],
            ['label' => 'Buat SKCK', 'q' => 'buat skck'],
            ['label' => 'NIB UMKM', 'q' => 'nib umkm'],
        ];
    @endphp

    <div
        x-data="sakpintuMaps({
            cities: @js($cities),
            cityCenters: @js($cityCenters),
            initialQuery: @js($initialQuery),
            initialOffices: @js($initialOffices),
            initialAlerts: @js($initialAlerts ?? []),
            searchUrl: '{{ route('maps.search') }}',
            pulseUrl: '{{ route('loket.pulse.store') }}',
            officePhotos: {
                mpp: '{{ asset('images/offices/mpp.jpg') }}',
                satpas: '{{ asset('images/offices/satpas.jpg') }}',
                dukcapil: '{{ asset('images/offices/dukcapil.jpg') }}',
            },
        })"
        x-ref="mapViewport"
        class="relative isolate w-full overflow-hidden bg-[#EAECEF] {{ $isWargaPortal ? 'h-[calc(100dvh-3.5rem-4.25rem)] lg:h-[calc(100dvh-4rem)]' : 'h-[calc(100dvh-3.5rem-4.25rem)] lg:h-[calc(100dvh-4.5rem)]' }}"
        style="min-height: 460px;"
    >
        <!-- ===================================================================== -->
        <!-- FULL-BLEED MAP CANVASES: LEAFLET (Default / Satelit) & MAPLIBRE (3D)  -->
        <!-- ===================================================================== -->
        <div
            id="sakpintu-map"
            x-show="mapMode !== '3d'"
            class="absolute inset-0 z-0 h-full w-full"
        ></div>
        <div
            x-ref="map3dContainer"
            x-show="mapMode === '3d'"
            x-cloak
            class="absolute inset-0 z-0 h-full w-full bg-[#EAECEF]"
        ></div>

        <!-- ===================================================================== -->
        <!-- AUTH FLASH TOAST (Top Center Floating)                                -->
        <!-- ===================================================================== -->
        @if (session('auth_success'))
            <div class="pointer-events-none fixed inset-x-4 top-16 z-[460] flex justify-center lg:top-20">
                <div class="pointer-events-auto rounded-xl border border-emerald-200 bg-emerald-50/95 px-4 py-2.5 text-[0.8rem] font-semibold text-emerald-900 shadow-lg backdrop-blur-md">
                    {{ session('auth_success') }}
                </div>
            </div>
        @endif

        <!-- Denyut Loket Live toast -->
        <div
            x-show="pulseToast"
            x-cloak
            x-transition.opacity.duration.150ms
            role="status"
            aria-live="polite"
            class="pointer-events-none absolute inset-x-4 top-20 z-[470] flex justify-center md:top-24"
        >
            <div
                class="pointer-events-auto max-w-md rounded-xl border px-4 py-2.5 text-[0.8rem] font-semibold shadow-lg backdrop-blur-md"
                :class="pulseToast?.kind === 'error' ? 'border-red-200 bg-red-50/95 text-red-900' : 'border-emerald-200 bg-emerald-50/95 text-emerald-900'"
                x-text="pulseToast?.message"
            ></div>
        </div>

        <!-- ===================================================================== -->
        <!-- CLEAN WHITE LIVE NAVIGATION HUD (Top-Center Floating, Zero Black Box) -->
        <!-- ===================================================================== -->
        <div
            x-show="liveNav.active"
            x-cloak
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0 -translate-y-2"
            x-transition:enter-end="opacity-100 translate-y-0"
            class="pointer-events-none absolute inset-x-3 top-2.5 z-[470] flex justify-center md:inset-x-auto md:left-1/2 md:-translate-x-1/2 md:top-4 md:w-[440px]"
        >
            <div class="pointer-events-auto w-full rounded-2xl border border-black/10 bg-white/96 p-3 text-[#0B0C0C] shadow-[0_14px_34px_-12px_rgba(11,12,12,0.22)] backdrop-blur-md sm:p-3.5">
                <div class="flex items-start justify-between gap-2.5">
                    <div class="flex items-start gap-2.5 min-w-0">
                        <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-[#E6F4EC] text-[#005A30]">
                            <template x-if="travelMode === 'motor'">
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <circle cx="5.5" cy="17" r="3" />
                                    <circle cx="18.5" cy="17" r="3" />
                                    <path d="M5.5 14h5.8l2-4.5H16" />
                                    <path d="M14.2 6h2.2l2.1 11" />
                                    <path d="M3.5 13c1.5-2 4.5-2.5 7-2" />
                                </svg>
                            </template>
                            <template x-if="travelMode === 'mobil'">
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M19 17h2c.6 0 1-.4 1-1v-3c0-.9-.7-1.7-1.5-1.9C18.7 10.6 16 10 16 10s-1.3-1.4-2.2-2.3c-.5-.4-1.1-.7-1.8-.7H5c-.6 0-1.1.4-1.4.9l-1.4 2.9A3.7 3.7 0 0 0 2 12v4c0 .6.4 1 1 1h2"/>
                                    <circle cx="7" cy="17" r="2"/>
                                    <path d="M9 17h6"/>
                                    <circle cx="17" cy="17" r="2"/>
                                </svg>
                            </template>
                            <template x-if="travelMode === 'jalan'">
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <circle cx="12" cy="5" r="2"/>
                                    <path d="m9 20 3-6 3 6"/>
                                    <path d="m6 8 6 2 6-2"/>
                                    <path d="M12 10v4"/>
                                </svg>
                            </template>
                        </span>
                        <div class="min-w-0">
                            <div class="flex flex-wrap items-center gap-1.5">
                                <span class="inline-flex items-center rounded-full bg-[#E6F4EC] px-2.5 py-0.5 text-[0.65rem] font-bold text-[#005A30]" x-text="travelModeLabel()"></span>
                                <span class="font-mono-num text-[0.72rem] font-semibold text-[#505A5F]" x-text="liveNav.distanceText + ' · ' + liveNav.durationText"></span>
                            </div>
                            <p class="mt-1 text-[0.85rem] font-bold leading-snug text-[#0B0C0C] sm:text-[0.88rem]" x-text="liveNav.currentInstruction"></p>
                            <p class="mt-0.5 truncate text-[0.7rem] text-[#6B7280]" x-text="liveNav.gpsStateText + ' · ' + (liveNav.targetOffice?.name || '')"></p>
                        </div>
                    </div>
                    <button
                        type="button"
                        @click="stopLiveNavigation()"
                        class="touch-manipulation shrink-0 rounded-xl border border-red-200 bg-red-50 px-3 py-1.5 text-[0.74rem] font-bold text-red-700 hover:bg-red-100"
                    >
                        Stop
                    </button>
                </div>

                <div class="mt-2.5 flex flex-wrap items-center justify-between gap-2 border-t border-black/[0.06] pt-2 text-[0.72rem]">
                    <div class="flex items-center gap-1.5">
                        <button
                            type="button"
                            @click="toggleNavSimulation()"
                            :class="liveNav.simulating ? 'bg-[#00703C] text-white border-[#00703C]' : 'bg-[#F3F2F1] text-[#111827] border-black/10 hover:bg-black/5'"
                            class="touch-manipulation inline-flex items-center gap-1 rounded-lg border px-2.5 py-1 font-semibold transition-colors"
                        >
                            <span x-text="liveNav.simulating ? 'Pause Gerak' : 'Simulasi Gerak'"></span>
                        </button>
                        <span x-show="liveNav.steps.length > 1" class="text-[#6B7280]" x-text="(liveNav.stepIdx + 1) + '/' + liveNav.steps.length"></span>
                    </div>
                    <div x-show="liveNav.steps.length > 1" class="flex items-center gap-1.5">
                        <button type="button" @click="prevNavStep()" class="touch-manipulation rounded-lg border border-black/10 bg-[#F3F2F1] px-2.5 py-1 font-semibold text-[#111827] hover:bg-black/5">←</button>
                        <button type="button" @click="nextNavStep()" class="touch-manipulation rounded-lg border border-black/10 bg-[#F3F2F1] px-2.5 py-1 font-semibold text-[#111827] hover:bg-black/5">Berikutnya →</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- ===================================================================== -->
        <!-- TOP-LEFT FLOATING SEARCH, CHIPS & COLLAPSIBLE DIRECTORY/DETAIL PANEL  -->
        <!-- ===================================================================== -->
        <div
            class="pointer-events-none absolute inset-x-3 top-2.5 z-[440] flex flex-col gap-1.5 md:inset-x-auto md:top-4 md:left-4 md:w-[335px] md:gap-2 lg:w-[395px]"
            :class="liveNav.active ? 'hidden md:flex md:top-4' : ''"
        >
            <!-- Floating Search Box (16px font on mobile prevents iOS Safari zoom; zero black outline on focus) -->
            <form @submit.prevent="submitSearch()" class="pointer-events-auto" x-show="!liveNav.active">
                <div data-ai-guide="peta-search-input" class="flex items-center gap-1.5 rounded-full border border-black/10 bg-white/96 p-1.5 shadow-[0_10px_28px_-10px_rgba(11,12,12,0.2)] backdrop-blur-md transition-all focus-within:border-[#00703C] focus-within:ring-2 focus-within:ring-[#00703C]/15 md:rounded-2xl">
                    <i data-lucide="search" class="ml-2.5 h-4 w-4 shrink-0 text-[#6B7280]"></i>
                    <input
                        x-ref="searchInput"
                        type="search"
                        enterkeyhint="search"
                        x-model="query"
                        @focus="onSearchFocus()"
                        @blur="onSearchBlur()"
                        placeholder="Cari SIM, KTP, paspor..."
                        class="min-w-0 flex-1 appearance-none border-0 bg-transparent py-1 text-[16px] text-[#111827] placeholder:text-[#94A3B8] focus:outline-none focus:ring-0 md:py-1.5 md:text-[0.85rem]"
                    >
                    <button
                        x-show="query"
                        x-cloak
                        type="button"
                        @click="clearJourney()"
                        aria-label="Hapus pencarian"
                        class="touch-manipulation flex h-8 w-8 shrink-0 items-center justify-center rounded-full text-[#94A3B8] hover:bg-black/5 hover:text-[#111827]"
                    >
                        <i data-lucide="x" class="h-4 w-4"></i>
                    </button>
                    <button type="submit" data-ai-guide="peta-search-submit" class="btn-lime touch-manipulation shrink-0 rounded-full px-4 py-1.5 text-[0.78rem] md:rounded-xl md:py-2">
                        Cari
                    </button>
                </div>
            </form>

            <!-- Mobile Single-Row Clean Filter Strip (GPS + Kota + Radar, zero clutter) -->
            <div x-show="!liveNav.active && !searchFocused" class="pointer-events-auto scrollbar-none flex touch-pan-x items-center gap-1.5 overflow-x-auto pb-0.5 md:hidden">
                <button
                    type="button"
                    @click="locateUser()"
                    :class="gpsActive ? 'bg-[#00703C] text-white border-[#00703C]' : 'bg-white/95 text-[#111827] border-black/10'"
                    class="touch-manipulation inline-flex shrink-0 items-center gap-1.5 rounded-full border px-2.5 py-1 text-[0.7rem] font-bold shadow-xs backdrop-blur-md"
                >
                    <i data-lucide="crosshair" class="h-3 w-3" :class="gpsLoading ? 'animate-spin' : ''"></i>
                    <span x-text="gpsLoading ? 'GPS...' : (gpsActive ? 'GPS Aktif' : 'GPS')"></span>
                </button>

                <select
                    x-model="selectedCity"
                    @change="onCityChange()"
                    aria-label="Pilih kota"
                    class="shrink-0 rounded-full border border-[#17191A]/12 bg-white/95 px-3 py-1.5 text-[0.75rem] font-medium text-[#17191A] shadow-xs backdrop-blur-md focus:outline-none"
                >
                    <option value="Semua">Semua Kota</option>
                    <template x-for="c in cities" :key="c">
                        <option :value="c" x-text="c"></option>
                    </template>
                </select>

                <button type="button" @click="radarFilter = 'all'; runSearch()" :class="radarFilter === 'all' ? 'bg-[#111827] text-white border-[#111827]' : 'bg-white/95 text-[#505A5F] border-black/10'" class="touch-manipulation shrink-0 rounded-full border px-2.5 py-1 text-[0.7rem] font-semibold shadow-xs backdrop-blur-md">Semua</button>
                <button type="button" @click="radarFilter = 'green'; runSearch()" :class="radarFilter === 'green' ? 'bg-emerald-600 text-white border-emerald-600' : 'bg-emerald-50/95 text-emerald-900 border-emerald-200'" class="touch-manipulation shrink-0 rounded-full border px-2.5 py-1 text-[0.7rem] font-semibold shadow-xs backdrop-blur-md">Hijau</button>
                <button type="button" @click="radarFilter = 'yellow'; runSearch()" :class="radarFilter === 'yellow' ? 'bg-amber-500 text-white border-amber-500' : 'bg-amber-50/95 text-amber-900 border-amber-200'" class="touch-manipulation shrink-0 rounded-full border px-2.5 py-1 text-[0.7rem] font-semibold shadow-xs backdrop-blur-md">Kuning</button>
                <button type="button" @click="radarFilter = 'red'; runSearch()" :class="radarFilter === 'red' ? 'bg-red-600 text-white border-red-600' : 'bg-red-50/95 text-red-900 border-red-200'" class="touch-manipulation shrink-0 rounded-full border px-2.5 py-1 text-[0.7rem] font-semibold shadow-xs backdrop-blur-md">Merah</button>
                <button type="button" @click="radarFilter = 'black'; runSearch()" :class="radarFilter === 'black' ? 'bg-[#111827] text-white border-[#111827]' : 'bg-slate-100/95 text-[#111827] border-black/15'" class="touch-manipulation shrink-0 rounded-full border px-2.5 py-1 text-[0.7rem] font-semibold shadow-xs backdrop-blur-md">Hitam</button>
            </div>

            <!-- Mobile Clean Suggestion Card (Only visible while typing/focused on mobile so results never sit cut-off behind keyboard) -->
            <div
                x-show="searchFocused && !liveNav.active"
                x-cloak
                x-transition:enter="transition ease-out duration-150"
                x-transition:enter-start="opacity-0 -translate-y-1"
                x-transition:enter-end="opacity-100 translate-y-0"
                class="pointer-events-auto rounded-2xl border border-black/10 bg-white/98 p-2.5 shadow-xl backdrop-blur-md md:hidden"
            >
                <p class="mb-2 px-1 text-[0.75rem] font-medium text-[#6E767A]">Saran urusan cepat</p>
                <div class="flex flex-wrap gap-1.5">
                    @foreach ($goalChips as $chip)
                        <button
                            type="button"
                            @mousedown.prevent="pickQuickChip('{{ $chip['q'] }}')"
                            @click="pickQuickChip('{{ $chip['q'] }}')"
                            class="touch-manipulation rounded-full border border-black/10 bg-[#F3F2F1] px-3 py-1.5 text-[0.75rem] font-semibold text-[#111827] hover:bg-[#E6F4EC] hover:text-[#005A30]"
                        >
                            {{ $chip['label'] }}
                        </button>
                    @endforeach
                </div>
            </div>

            <!-- Desktop Quick Goal Chips -->
            <div x-show="!liveNav.active" class="pointer-events-auto hidden flex-wrap items-center gap-1.5 md:flex">
                @foreach ($goalChips as $chip)
                    <button
                        type="button"
                        @click="pickQuickChip('{{ $chip['q'] }}')"
                        :class="query.toLowerCase() === '{{ $chip['q'] }}' ? 'bg-[#111827] text-white border-[#111827] shadow-md' : 'bg-white/95 text-[#111827] border-black/10 hover:border-[#111827] shadow-sm'"
                        class="touch-manipulation shrink-0 rounded-full border px-2.5 py-1 text-[0.72rem] font-semibold backdrop-blur-md transition-colors"
                    >
                        {{ $chip['label'] }}
                    </button>
                @endforeach
            </div>

            <!-- DESKTOP & TABLET FLOATING LEFT CARD (Collapsible — DERMAYU-style!) -->
            <div class="pointer-events-auto hidden md:block">
                <div class="overflow-hidden rounded-2xl border border-black/10 bg-white/95 shadow-[0_18px_42px_-16px_rgba(11,12,12,0.28)] backdrop-blur-md">
                    <!-- Collapsible Card Header -->
                    <button
                        type="button"
                        @click="desktopPanelOpen = !desktopPanelOpen"
                        class="flex w-full items-center justify-between gap-2 border-b border-black/[0.06] px-4 py-3 text-left transition-colors hover:bg-[#F3F2F1]/70"
                    >
                        <div class="flex items-center gap-2 min-w-0">
                            <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-lg bg-[#E6F4EC] text-[#005A30]">
                                <i :data-lucide="journey ? 'route' : (selectedOffice ? 'map-pin' : 'building-2')" class="h-4 w-4"></i>
                            </span>
                            <div class="min-w-0">
                                <p class="truncate text-[0.86rem] font-bold text-[#111827]" x-text="journey ? journey.title : (selectedOffice ? selectedOffice.name : 'Instansi Terdekat')"></p>
                                <p class="text-[0.68rem] text-[#6B7280]" x-text="journey ? (journey.steps.length + ' tahap berurutan') : (selectedOffice ? selectedOffice.radar_label : (offices.length + ' titik layanan · radar pungli'))"></p>
                            </div>
                        </div>
                        <i data-lucide="chevron-up" class="h-4 w-4 shrink-0 text-[#6B7280] transition-transform duration-200" :class="desktopPanelOpen ? '' : 'rotate-180'"></i>
                    </button>

                    <!-- Card Body -->
                    <div
                        x-ref="desktopPanelBody"
                        x-show="desktopPanelOpen"
                        x-transition.opacity.duration.150ms
                        class="overscroll-contain overflow-y-auto"
                        style="max-height: calc(100dvh - 16.5rem);"
                    >
                        @include('pages.partials.maps-panel-content')
                    </div>
                </div>
            </div>
        </div>

        <!-- ===================================================================== -->
        <!-- TOP-RIGHT FLOATING ACTION BAR & RADAR LEGEND (Desktop / iPad md+)     -->
        <!-- ===================================================================== -->
        <div class="pointer-events-none absolute top-5 right-6 z-[440] hidden flex-col items-end gap-2.5 md:flex">
            <div class="pointer-events-auto flex items-center gap-2.5">
                <button
                    type="button"
                    @click="locateUser()"
                    :class="gpsActive ? 'bg-[#17191A] text-white border-[#17191A]' : 'bg-white/95 text-[#17191A] border-[#17191A]/12 hover:border-[#17191A]/30'"
                    class="inline-flex min-h-[40px] items-center gap-1.5 rounded-xl border px-3.5 py-2 text-[0.8125rem] font-medium shadow-md backdrop-blur-md transition-colors"
                >
                    <i data-lucide="crosshair" class="h-3.5 w-3.5" :class="gpsLoading ? 'animate-spin' : ''"></i>
                    <span x-text="gpsLoading ? 'Mencari GPS...' : (gpsActive ? 'GPS Aktif' : 'GPS Saya')"></span>
                </button>

                <div x-data="{ cityOpen: false }" @keydown.escape.window="cityOpen = false" class="relative">
                    <button
                        type="button"
                        @click="cityOpen = !cityOpen"
                        :aria-expanded="cityOpen.toString()"
                        aria-haspopup="listbox"
                        aria-label="Pilih kota"
                        class="inline-flex min-h-[40px] items-center justify-between gap-2.5 rounded-xl border border-[#17191A]/12 bg-white/95 px-3.5 py-2 text-[0.8125rem] font-medium text-[#17191A] shadow-md backdrop-blur-md transition-colors hover:border-[#17191A]/30 focus:outline-none"
                    >
                        <span x-text="selectedCity === 'Semua' ? 'Semua Kota' : selectedCity"></span>
                        <i data-lucide="chevron-down" class="h-3.5 w-3.5 shrink-0 text-[#6E767A] transition-transform duration-150" :class="cityOpen ? 'rotate-180' : ''"></i>
                    </button>

                    <div
                        x-show="cityOpen"
                        x-cloak
                        x-transition.opacity.duration.150ms
                        @click.outside="cityOpen = false"
                        role="listbox"
                        class="absolute right-0 z-50 mt-2 w-44 overflow-hidden rounded-xl border border-[#17191A]/12 bg-white p-1.5 shadow-xl"
                    >
                        <button
                            type="button"
                            role="option"
                            @click="selectedCity = 'Semua'; cityOpen = false; onCityChange()"
                            :class="selectedCity === 'Semua' ? 'bg-[#EAF4EE] text-[#005A30] font-medium' : 'text-[#17191A] hover:bg-[#F2F1EC]'"
                            class="flex w-full items-center justify-between rounded-lg px-3 py-1.5 text-left text-[0.8125rem] transition-colors"
                        >
                            <span>Semua Kota</span>
                            <i x-show="selectedCity === 'Semua'" data-lucide="check" class="h-3.5 w-3.5 text-[#00703C]"></i>
                        </button>
                        <template x-for="c in cities" :key="c">
                            <button
                                type="button"
                                role="option"
                                @click="selectedCity = c; cityOpen = false; onCityChange()"
                                :class="selectedCity === c ? 'bg-[#EAF4EE] text-[#005A30] font-medium' : 'text-[#17191A] hover:bg-[#F2F1EC]'"
                                class="flex w-full items-center justify-between rounded-lg px-3 py-1.5 text-left text-[0.8125rem] transition-colors"
                            >
                                <span x-text="c"></span>
                                <i x-show="selectedCity === c" data-lucide="check" class="h-3.5 w-3.5 text-[#00703C]"></i>
                            </button>
                        </template>
                    </div>
                </div>

                <a
                    href="{{ route('portal.warga', ['tab' => 'lapor']) }}"
                    data-ai-guide="peta-lapor-button"
                    class="btn-gov min-h-[40px] rounded-xl px-4 py-2 text-[0.8125rem] shadow-md"
                >
                    <i data-lucide="shield-alert" class="h-3.5 w-3.5"></i>
                    Lapor Pungli
                </a>
            </div>

            <!-- 4-Color Radar Pungli Filter Pills -->
            <div class="pointer-events-auto flex items-center gap-1 rounded-xl border border-black/10 bg-white/95 p-1 shadow-md backdrop-blur-md">
                <button type="button" @click="radarFilter = 'all'; runSearch()" :class="radarFilter === 'all' ? 'bg-[#111827] text-white' : 'text-[#505A5F] hover:text-[#111827]'" class="rounded-lg px-2.5 py-1 text-[0.7rem] font-bold transition-colors">Semua</button>
                <button type="button" @click="radarFilter = 'green'; runSearch()" :class="radarFilter === 'green' ? 'bg-emerald-600 text-white' : 'text-emerald-900 hover:bg-emerald-50'" class="rounded-lg px-2.5 py-1 text-[0.7rem] font-semibold transition-colors">Hijau</button>
                <button type="button" @click="radarFilter = 'yellow'; runSearch()" :class="radarFilter === 'yellow' ? 'bg-amber-500 text-white' : 'text-amber-900 hover:bg-amber-50'" class="rounded-lg px-2.5 py-1 text-[0.7rem] font-semibold transition-colors">Kuning</button>
                <button type="button" @click="radarFilter = 'red'; runSearch()" :class="radarFilter === 'red' ? 'bg-red-600 text-white' : 'text-red-900 hover:bg-red-50'" class="rounded-lg px-2.5 py-1 text-[0.7rem] font-semibold transition-colors">Merah</button>
                <button type="button" @click="radarFilter = 'black'; runSearch()" :class="radarFilter === 'black' ? 'bg-[#111827] text-white' : 'text-[#111827] hover:bg-[#F3F2F1]'" class="rounded-lg px-2.5 py-1 text-[0.7rem] font-semibold transition-colors">Hitam</button>
            </div>
        </div>

        <!-- ===================================================================== -->
        <!-- BOTTOM-RIGHT CUSTOM FLOATING MAP CONTROLS + 3 MAP MODES (Default/Sat/3D) -->
        <!-- ===================================================================== -->
        <div
            :class="mobileSheetOpen ? 'max-md:opacity-0 max-md:pointer-events-none' : 'max-md:opacity-100'"
            class="pointer-events-auto absolute right-3 bottom-20 z-[440] flex flex-col items-end gap-1.5 transition-opacity duration-150 md:right-6 md:bottom-20"
        >
            <!-- 3-Mode Layer Switcher (Default / Satelit / 3D) -->
            <div class="relative flex items-center gap-1.5">
                <div
                    x-show="layerMenuOpen"
                    x-cloak
                    x-transition.opacity.duration.150ms
                    @click.outside="layerMenuOpen = false"
                    class="flex items-center gap-1 rounded-xl border border-black/10 bg-white/95 p-1 shadow-lg backdrop-blur-md"
                >
                    <button
                        type="button"
                        @click="setMapMode('default')"
                        :class="mapMode === 'default' ? 'bg-[#00703C] text-white' : 'text-[#111827] hover:bg-[#F3F2F1]'"
                        class="touch-manipulation rounded-lg px-2.5 py-1.5 text-[0.72rem] font-bold transition-colors"
                    >
                        Default
                    </button>
                    <button
                        type="button"
                        @click="setMapMode('satellite')"
                        :class="mapMode === 'satellite' ? 'bg-[#00703C] text-white' : 'text-[#111827] hover:bg-[#F3F2F1]'"
                        class="touch-manipulation rounded-lg px-2.5 py-1.5 text-[0.72rem] font-bold transition-colors"
                    >
                        Satelit
                    </button>
                    <button
                        type="button"
                        @click="setMapMode('3d')"
                        :class="mapMode === '3d' ? 'bg-[#00703C] text-white' : 'text-[#111827] hover:bg-[#F3F2F1]'"
                        class="touch-manipulation rounded-lg px-2.5 py-1.5 text-[0.72rem] font-bold transition-colors"
                    >
                        3D
                    </button>
                </div>

                <button
                    type="button"
                    @click="layerMenuOpen = !layerMenuOpen"
                    data-ai-guide="peta-layer-button"
                    title="Mode Peta (Default, Satelit, 3D)"
                    aria-label="Pilih mode peta"
                    :class="mapMode !== 'default' ? 'border-[#00703C] bg-[#E6F4EC] text-[#005A30]' : 'border-black/10 bg-white/95 text-[#111827]'"
                    class="touch-manipulation flex h-9 items-center gap-1.5 rounded-xl border px-2.5 shadow-md backdrop-blur-md transition-colors hover:bg-[#E6F4EC] hover:text-[#005A30] md:h-10"
                >
                    <i data-lucide="layers" class="h-3.5 w-3.5 md:h-4 md:w-4"></i>
                    <span class="text-[0.68rem] font-bold uppercase md:text-[0.7rem]" x-text="mapMode === 'default' ? 'Peta' : (mapMode === 'satellite' ? 'Satelit' : '3D')"></span>
                </button>
            </div>

            <button
                type="button"
                @click="locateUser()"
                data-ai-guide="peta-gps-button"
                title="Pusatkan ke GPS saya"
                aria-label="Pusatkan ke GPS saya"
                class="touch-manipulation flex h-9 w-9 items-center justify-center rounded-xl border border-black/10 bg-white/95 text-[#111827] shadow-md backdrop-blur-md transition-colors hover:bg-[#E6F4EC] hover:text-[#005A30] md:h-10 md:w-10"
            >
                <i data-lucide="crosshair" class="h-4 w-4 md:h-4.5 md:w-4.5" :class="gpsLoading ? 'animate-spin' : ''"></i>
            </button>
            <button
                type="button"
                @click="toggleFullscreen()"
                :title="isFullscreen ? 'Keluar layar penuh' : 'Layar penuh peta'"
                aria-label="Layar penuh peta"
                class="touch-manipulation hidden h-10 w-10 items-center justify-center rounded-xl border border-black/10 bg-white/95 text-[#111827] shadow-md backdrop-blur-md transition-colors hover:bg-[#F3F2F1] md:flex"
            >
                <i data-lucide="maximize-2" class="h-4 w-4"></i>
            </button>
            <div class="flex flex-col overflow-hidden rounded-xl border border-black/10 bg-white/95 shadow-md backdrop-blur-md">
                <button
                    type="button"
                    @click="zoomIn()"
                    aria-label="Perbesar peta"
                    class="touch-manipulation flex h-9 w-9 items-center justify-center border-b border-black/[0.06] text-[1.05rem] font-bold text-[#111827] hover:bg-[#F3F2F1] md:h-10 md:w-10"
                >
                    +
                </button>
                <button
                    type="button"
                    @click="zoomOut()"
                    aria-label="Perkecil peta"
                    class="touch-manipulation flex h-9 w-9 items-center justify-center text-[1.05rem] font-bold text-[#111827] hover:bg-[#F3F2F1] md:h-10 md:w-10"
                >
                    −
                </button>
            </div>
        </div>

        <!-- ===================================================================== -->
        <!-- MOBILE BOTTOM SHEET (Android / iPhone — Swipe/Scroll/Tap to Dismiss)  -->
        <!-- ===================================================================== -->
        <div
            x-show="!searchFocused"
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0 translate-y-4"
            x-transition:enter-end="opacity-100 translate-y-0"
            class="pointer-events-none absolute inset-x-3 bottom-2.5 z-[450] md:hidden"
        >
            <div
                x-sheet-dismiss="if (mobileSheetOpen) { mobileSheetOpen = false }"
                class="pointer-events-auto overflow-hidden rounded-2xl border border-black/12 bg-white/96 shadow-[0_-8px_30px_-8px_rgba(11,12,12,0.2)] backdrop-blur-md"
            >
                <button
                    type="button"
                    data-sheet-handle
                    @click="mobileSheetOpen = !mobileSheetOpen"
                    class="touch-manipulation flex w-full flex-col gap-1.5 px-3.5 pt-2 pb-2.5 text-left"
                >
                    <span class="mx-auto block h-1 w-10 rounded-full bg-black/20"></span>
                    <div class="flex w-full items-center justify-between gap-2">
                        <div class="flex items-center gap-2.5 min-w-0">
                            <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-lg bg-[#E6F4EC] text-[#005A30]">
                                <i :data-lucide="journey ? 'route' : (selectedOffice ? 'map-pin' : 'list-checks')" class="h-3.5 w-3.5"></i>
                            </span>
                            <div class="min-w-0">
                                <p class="truncate text-[0.82rem] font-bold text-[#111827]" x-text="journey ? journey.title : (selectedOffice ? selectedOffice.name : (offices.length + ' Instansi Terdekat'))"></p>
                                <p class="truncate text-[0.66rem] text-[#6B7280]" x-text="gpsStatusText || (mobileSheetOpen ? 'Geser ke bawah atau ketuk Peta' : 'Ketuk untuk daftar & detail')"></p>
                            </div>
                        </div>
                        <span class="inline-flex shrink-0 items-center gap-1 rounded-lg bg-[#F3F2F1] px-2.5 py-1 text-[0.68rem] font-bold text-[#111827]">
                            <span x-text="mobileSheetOpen ? 'Peta' : 'Daftar'"></span>
                            <i data-lucide="chevron-up" class="h-3.5 w-3.5 transition-transform duration-200" :class="mobileSheetOpen ? 'rotate-180' : ''"></i>
                        </span>
                    </div>
                </button>

                <div
                    x-ref="mobileSheetBody"
                    data-sheet-scroll
                    x-show="mobileSheetOpen"
                    x-cloak
                    x-transition:enter="transition ease-out duration-200"
                    x-transition:enter-start="opacity-0 translate-y-2"
                    x-transition:enter-end="opacity-100 translate-y-0"
                    class="overscroll-contain overflow-y-auto border-t border-black/[0.06]"
                    style="max-height: 42dvh;"
                >
                    @include('pages.partials.maps-panel-content')
                </div>
            </div>
        </div>

        <!-- ===================================================================== -->
        <!-- DESKTOP BOTTOM-LEFT STATUS PILL                                       -->
        <!-- ===================================================================== -->
        <div
            x-show="!desktopPanelOpen || gpsStatusText"
            x-cloak
            class="pointer-events-none absolute bottom-4 left-4 z-[430] hidden items-center gap-1.5 md:flex"
        >
            <span class="pointer-events-auto rounded-full border border-black/10 bg-white/95 px-3 py-1 text-[0.72rem] font-semibold text-[#111827] shadow-md backdrop-blur-md">
                <span x-text="offices.length"></span> instansi tampil
            </span>
            <span x-show="gpsStatusText" x-cloak class="pointer-events-auto rounded-full bg-white/95 border border-black/10 px-3 py-1 text-[0.72rem] font-semibold text-[#005A30] shadow-md" x-text="gpsStatusText"></span>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('sakpintuMaps', (config) => {
            // Plain non-reactive instances OUTSIDE Alpine's ES6 Proxy so Leaflet/MapLibre never drift on zoom!
            let map = null;
            let streetLayer = null;
            let satelliteLayer = null;
            let satelliteLabelsLayer = null;
            let markersLayer = null;
            let routeLayer = null;
            let userMarker = null;
            let vehicleMarker = null;
            let routeLabelMarker = null;
            let map3d = null;
            let animFrameId = null;
            let tweenFrameId = null;
            let moveResetTimer = null;
            let resizeTimer = null;
            let routeLatLngs = [];
            let lastVehicleLatLng = null;

            const haversineMeters = (lat1, lng1, lat2, lng2) => {
                const R = 6371000;
                const dLat = (lat2 - lat1) * Math.PI / 180;
                const dLng = (lng2 - lng1) * Math.PI / 180;
                const a = Math.sin(dLat / 2) ** 2 + Math.cos(lat1 * Math.PI / 180) * Math.cos(lat2 * Math.PI / 180) * Math.sin(dLng / 2) ** 2;
                return 2 * R * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));
            };

            return {
                cities: config.cities,
                cityCenters: config.cityCenters,
                query: config.initialQuery || '',
                selectedCity: 'Semarang',
                radarFilter: 'all',
                offices: config.initialOffices || [],
                alerts: config.initialAlerts || [],
                pulseSending: false,
                pulseToast: null,
                pulseToastTimer: null,
                journey: null,
                selectedOffice: null,
                officePhotos: config.officePhotos || {},

                mapMode: 'default', // 'default' | 'satellite' | '3d'
                layerMenuOpen: false,
                travelMode: 'motor', // 'motor' | 'mobil' | 'jalan'
                routeOptions: [],
                selectedRouteIdx: 0,

                desktopPanelOpen: true,
                mobileSheetOpen: false,
                searchFocused: false,
                isFullscreen: false,

                userLat: -6.9932,
                userLng: 110.4203,
                gpsActive: false,
                gpsLoading: false,
                gpsStatusText: '',

                liveNav: {
                    active: false,
                    targetOffice: null,
                    watchId: null,
                    distanceText: '',
                    durationText: '',
                    steps: [],
                    stepIdx: 0,
                    currentInstruction: '',
                    moving: false,
                    simulating: false,
                    gpsStateText: 'Menunggu pergerakan GPS...',
                },

                init() {
                    this.$nextTick(() => {
                        this.waitForLeafletAndInit();
                    });
                    window.addEventListener('resize', () => {
                        clearTimeout(resizeTimer);
                        resizeTimer = setTimeout(() => {
                            map?.invalidateSize({ animate: false });
                            map3d?.resize();
                            if (!this.liveNav.active && (this.journey || this.offices.length > 0)) {
                                this.renderMapPins();
                            }
                        }, 220);
                    });
                    document.addEventListener('fullscreenchange', () => {
                        this.isFullscreen = Boolean(document.fullscreenElement);
                        setTimeout(() => {
                            map?.invalidateSize({ animate: false });
                            map3d?.resize();
                        }, 140);
                    });
                },

                officePhotoUrl(office) {
                    const t = (office?.type || '').toLowerCase();
                    if (t === 'mpp') return this.officePhotos.mpp;
                    if (t === 'dukcapil' || t === 'imigrasi') return this.officePhotos.dukcapil;
                    return this.officePhotos.satpas;
                },

                travelModeIcon() {
                    if (this.travelMode === 'mobil') return 'car';
                    if (this.travelMode === 'jalan') return 'footprints';
                    return 'bike';
                },

                travelModeLabel() {
                    if (this.travelMode === 'mobil') return 'Mobil';
                    if (this.travelMode === 'jalan') return 'Jalan Kaki';
                    return 'Motor';
                },

                vehicleSvgHtml() {
                    const svg = this.travelMode === 'mobil'
                        ? '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#FFFFFF" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round"><path d="M19 17h2c.6 0 1-.4 1-1v-3c0-.9-.7-1.7-1.5-1.9C18.7 10.6 16 10 16 10s-1.3-1.4-2.2-2.3c-.5-.4-1.1-.7-1.8-.7H5c-.6 0-1.1.4-1.4.9l-1.4 2.9A3.7 3.7 0 0 0 2 12v4c0 .6.4 1 1 1h2"/><circle cx="7" cy="17" r="2"/><path d="M9 17h6"/><circle cx="17" cy="17" r="2"/></svg>'
                        : this.travelMode === 'jalan'
                            ? '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#FFFFFF" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="5" r="2"/><path d="m9 20 3-6 3 6"/><path d="m6 8 6 2 6-2"/><path d="M12 10v4"/></svg>'
                            : '<svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="#FFFFFF" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round"><circle cx="5.5" cy="17" r="3"/><circle cx="18.5" cy="17" r="3"/><path d="M5.5 14h5.8l2-4.5H16"/><path d="M14.2 6h2.2l2.1 11"/><path d="M3.5 13c1.5-2 4.5-2.5 7-2"/></svg>';

                    const ringClass = (this.liveNav.moving || this.liveNav.simulating) ? 'sakpintu-vehicle-badge' : '';
                    return `<div class="${ringClass}" style="width:38px;height:38px;border-radius:9999px;background:#00703C;border:3px solid #FFFFFF;box-shadow:0 6px 16px rgba(11,12,12,0.28);display:flex;align-items:center;justify-content:center;">${svg}</div>`;
                },

                onSearchFocus() {
                    if (window.innerWidth < 768) {
                        this.searchFocused = true;
                        this.mobileSheetOpen = false;
                    }
                },

                onSearchBlur() {
                    setTimeout(() => {
                        this.searchFocused = false;
                    }, 160);
                },

                submitSearch() {
                    this.searchFocused = false;
                    this.$refs.searchInput?.blur();
                    this.runSearch({ openMobileResult: true });
                },

                pickQuickChip(chipQuery) {
                    this.query = chipQuery;
                    this.searchFocused = false;
                    this.$refs.searchInput?.blur();
                    this.runSearch({ openMobileResult: true });
                },

                waitForLeafletAndInit() {
                    if (window.L) {
                        this.initMap();
                        this.runSearch({ openMobileResult: false });
                        return;
                    }
                    window.addEventListener('sakpintu:leaflet-ready', () => {
                        this.initMap();
                        this.runSearch({ openMobileResult: false });
                    }, { once: true });
                },

                initMap() {
                    if (!window.L || map) return;
                    map = L.map('sakpintu-map', {
                        zoomControl: false,
                        zoomSnap: 1,
                        zoomDelta: 1,
                        wheelDebounceTime: 40,
                    }).setView([this.userLat, this.userLng], 12);

                    map.on('click', () => {
                        if (window.innerWidth < 768 && this.mobileSheetOpen) {
                            this.mobileSheetOpen = false;
                        }
                    });

                    streetLayer = L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                        maxZoom: 19,
                        attribution: '&copy; OpenStreetMap contributors',
                    }).addTo(map);

                    satelliteLayer = L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', {
                        maxZoom: 19,
                        attribution: '&copy; Esri World Imagery',
                    });

                    satelliteLabelsLayer = L.tileLayer('https://{s}.basemaps.cartocdn.com/light_only_labels/{z}/{x}/{y}{r}.png', {
                        maxZoom: 19,
                        subdomains: 'abcd',
                    });

                    markersLayer = L.layerGroup().addTo(map);
                    routeLayer = L.layerGroup().addTo(map);
                },

                async setMapMode(mode) {
                    this.layerMenuOpen = false;
                    if (this.mapMode === mode) return;

                    const prevMode = this.mapMode;
                    this.mapMode = mode;

                    if (mode === '3d') {
                        const center = map ? map.getCenter() : { lat: this.userLat, lng: this.userLng };
                        const zoom = map ? map.getZoom() : 13;

                        this.$nextTick(async () => {
                            if (!map3d && window.createSakpintu3DMap && this.$refs.map3dContainer) {
                                map3d = window.createSakpintu3DMap(this.$refs.map3dContainer, {
                                    onOfficeClick: (office) => this.focusOffice(office),
                                });
                                await map3d.init({ lat: center.lat, lng: center.lng, zoom: Math.max(13, zoom) });
                            } else if (map3d) {
                                map3d.resize();
                                map3d.setView({ lat: center.lat, lng: center.lng, zoom: Math.max(13, zoom) });
                            }
                            this.sync3DOverlays();
                        });
                        return;
                    }

                    if (prevMode === '3d' && map3d && map) {
                        const v = map3d.getView();
                        if (v) {
                            map.setView([v.lat, v.lng], v.zoom, { animate: false });
                        }
                    }

                    this.$nextTick(() => {
                        map?.invalidateSize({ animate: false });
                        if (!map) return;
                        if (mode === 'satellite') {
                            if (map.hasLayer(streetLayer)) map.removeLayer(streetLayer);
                            if (!map.hasLayer(satelliteLayer)) satelliteLayer.addTo(map);
                            if (!map.hasLayer(satelliteLabelsLayer)) satelliteLabelsLayer.addTo(map);
                        } else {
                            if (map.hasLayer(satelliteLayer)) map.removeLayer(satelliteLayer);
                            if (map.hasLayer(satelliteLabelsLayer)) map.removeLayer(satelliteLabelsLayer);
                            if (!map.hasLayer(streetLayer)) streetLayer.addTo(map);
                        }
                    });
                },

                sync3DOverlays() {
                    if (!map3d) return;
                    map3d.setMarkers(this.offices, this.journey?.steps || null);
                    const activeOpt = this.routeOptions[this.selectedRouteIdx];
                    map3d.setRouteGeoJson(activeOpt?.geometry || null);
                },

                zoomIn() {
                    if (this.mapMode === '3d') {
                        map3d?.zoomIn();
                    } else {
                        map?.zoomIn();
                    }
                },

                zoomOut() {
                    if (this.mapMode === '3d') {
                        map3d?.zoomOut();
                    } else {
                        map?.zoomOut();
                    }
                },

                async toggleFullscreen() {
                    const el = this.$refs.mapViewport;
                    if (!el) return;
                    try {
                        if (!document.fullscreenElement) {
                            await el.requestFullscreen?.();
                        } else {
                            await document.exitFullscreen?.();
                        }
                    } catch {}
                },

                onCityChange() {
                    this.gpsActive = false;
                    this.gpsStatusText = '';
                    if (this.selectedCity !== 'Semua' && this.cityCenters[this.selectedCity]) {
                        this.userLat = this.cityCenters[this.selectedCity].lat;
                        this.userLng = this.cityCenters[this.selectedCity].lng;
                        map?.setView([this.userLat, this.userLng], 12);
                    } else {
                        map?.setView([-6.95, 109.5], 7);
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
                            map?.setView([this.userLat, this.userLng], 13);
                            if (this.mapMode === '3d') {
                                map3d?.setView({ lat: this.userLat, lng: this.userLng, zoom: 14 });
                            }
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
                    if (!map) return;
                    if (userMarker) {
                        userMarker.setLatLng([this.userLat, this.userLng]);
                        return;
                    }
                    const icon = L.divIcon({
                        className: 'sakpintu-pin-icon',
                        html: `<div style="width:18px;height:18px;border-radius:9999px;background:#1D70B8;border:3px solid #FFFFFF;box-shadow:0 0 0 6px rgba(29,112,184,0.24);"></div>`,
                        iconSize: [18, 18],
                        iconAnchor: [9, 9],
                    });
                    userMarker = L.marker([this.userLat, this.userLng], { icon, zIndexOffset: 900 })
                        .addTo(map)
                        .bindPopup('<strong>Lokasi Anda</strong>');
                },

                async runSearch(opts = {}) {
                    const openMobileResult = Boolean(opts?.openMobileResult);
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
                        this.alerts = data.alerts || [];
                        if (this.selectedOffice) {
                            const fresh = this.offices.find((o) => o.id === this.selectedOffice.id);
                            if (fresh?.telemetry) {
                                this.selectedOffice = { ...this.selectedOffice, telemetry: fresh.telemetry };
                            }
                        }
                        this.journey = data.journey || null;
                        if (this.journey) {
                            this.desktopPanelOpen = true;
                        }
                        if (openMobileResult && window.innerWidth < 768) {
                            this.mobileSheetOpen = true;
                            this.$nextTick(() => this.$refs.mobileSheetBody?.scrollTo({ top: 0, behavior: 'smooth' }));
                        }
                        this.renderMapPins();
                        if (this.journey && this.journey.steps.length > 0) {
                            this.drawJourneyRoute(this.journey.steps);
                        } else if (!this.liveNav.active && !this.selectedOffice) {
                            routeLayer?.clearLayers();
                        }
                        if (this.mapMode === '3d') {
                            this.sync3DOverlays();
                        }
                        this.$nextTick(() => window.refreshLucideIcons?.());
                    } catch (e) {
                        console.error('Gagal memuat peta:', e);
                    }
                },

                clearJourney() {
                    this.query = '';
                    this.journey = null;
                    this.searchFocused = false;
                    routeLayer?.clearLayers();
                    this.runSearch({ openMobileResult: false });
                },

                telemetryToneClasses(tone) {
                    if (tone === 'critical') return 'border-red-200 bg-red-50 text-red-900';
                    if (tone === 'warning') return 'border-amber-200 bg-amber-50 text-amber-900';
                    return 'border-[#00703C]/25 bg-[#EAF4EE] text-[#005A30]';
                },

                telemetryPinColor(office) {
                    const tone = office?.telemetry?.tone;
                    if (tone === 'critical') return '#DC2626';
                    if (tone === 'warning') return '#D97706';
                    return null;
                },

                showPulseToast(message, kind = 'ok') {
                    clearTimeout(this.pulseToastTimer);
                    this.pulseToast = { message, kind };
                    this.pulseToastTimer = setTimeout(() => { this.pulseToast = null; }, 4200);
                },

                async sendPulse(pulseType) {
                    if (!this.selectedOffice || this.pulseSending) return;
                    this.pulseSending = true;

                    const payload = {
                        public_office_id: this.selectedOffice.id,
                        pulse_type: pulseType,
                    };
                    if (this.gpsActive) {
                        payload.lat = this.userLat;
                        payload.lng = this.userLng;
                    }

                    try {
                        const res = await fetch(config.pulseUrl, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '',
                            },
                            body: JSON.stringify(payload),
                        });

                        if (!res.ok) {
                            this.showPulseToast(res.status === 429 ? 'Terlalu sering mengirim denyut. Coba lagi sebentar.' : 'Denyut belum bisa dikirim. Coba lagi.', 'error');
                            return;
                        }

                        const data = await res.json();
                        const officeId = data.office_id;
                        this.offices = this.offices.map((o) => (o.id === officeId ? { ...o, telemetry: data.telemetry } : o));
                        if (this.selectedOffice?.id === officeId) {
                            this.selectedOffice = { ...this.selectedOffice, telemetry: data.telemetry };
                        }
                        this.alerts = data.alerts || [];
                        this.renderMapPins();
                        this.showPulseToast(
                            data.gps_verified
                                ? 'Terima kasih. Denyut terverifikasi GPS dan langsung memperbarui radar.'
                                : (this.gpsActive ? 'Denyut tercatat, tetapi posisi Anda lebih dari 500 m dari lokasi.' : 'Denyut tercatat. Aktifkan GPS Saya agar terhitung terverifikasi.'),
                            'ok'
                        );
                    } catch (e) {
                        this.showPulseToast('Koneksi bermasalah. Denyut belum terkirim.', 'error');
                    } finally {
                        this.pulseSending = false;
                        this.$nextTick(() => window.refreshLucideIcons?.());
                    }
                },

                rerouteToAlternative(alt) {
                    if (!alt) return;
                    const target = this.offices.find((o) => o.id === alt.id) || {
                        id: alt.id,
                        name: alt.name,
                        address: alt.address,
                        lat: alt.lat,
                        lng: alt.lng,
                        radar_level: 'green',
                        radar_label: 'Hijau · Bersih',
                        clean_rate: 90,
                        opening_hours: '',
                        type: 'mpp',
                    };
                    this.focusOffice(target);
                    this.loadRoutePreview(target, false);
                },

                openAlertOffice(alert) {
                    const target = this.offices.find((o) => o.id === alert.office_id);
                    if (target) this.focusOffice(target);
                },

                closeSelectedOffice() {
                    this.selectedOffice = null;
                    this.routeOptions = [];
                    if (!this.liveNav.active) {
                        this.stopVehicleAnimation();
                        routeLayer?.clearLayers();
                        map3d?.setRouteGeoJson(null);
                    }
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

                fitBoundsPadding() {
                    const w = window.innerWidth;
                    if (w >= 1024) {
                        return {
                            paddingTopLeft: this.desktopPanelOpen ? [425, 130] : [60, 130],
                            paddingBottomRight: [80, 90],
                            maxZoom: 14,
                        };
                    }
                    if (w >= 768) {
                        return {
                            paddingTopLeft: this.desktopPanelOpen ? [360, 145] : [48, 145],
                            paddingBottomRight: [64, 96],
                            maxZoom: 14,
                        };
                    }
                    return {
                        paddingTopLeft: [28, this.liveNav.active ? 155 : 112],
                        paddingBottomRight: [48, this.mobileSheetOpen ? Math.round(window.innerHeight * 0.42) : 92],
                        maxZoom: 14,
                    };
                },

                renderMapPins() {
                    if (!markersLayer || !map) return;
                    markersLayer.clearLayers();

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
                        const color = this.telemetryPinColor(office) || this.pinColorHex(office.radar_level);
                        const livePulse = Boolean(this.telemetryPinColor(office));
                        const stepNum = journeyStepByOfficeId[office.id];
                        const ring = office.radar_level === 'black'
                            ? 'box-shadow:0 0 0 4px rgba(220,38,38,0.45),0 6px 14px rgba(0,0,0,0.35);'
                            : 'box-shadow:0 6px 14px rgba(0,0,0,0.28);';

                        const html = stepNum
                            ? `<div style="width:32px;height:32px;border-radius:9999px;background:${color};color:#FFFFFF;border:2.5px solid #FFFFFF;display:flex;align-items:center;justify-content:center;font-weight:800;font-size:13px;${ring}">${stepNum}</div>`
                            : `<div style="width:24px;height:24px;border-radius:9999px;background:${color};border:2.5px solid #FFFFFF;display:flex;align-items:center;justify-content:center;${ring}"><span style="width:7px;height:7px;border-radius:9999px;background:#FFFFFF;"></span></div>`;

                        const size = stepNum ? 32 : 24;
                        const pulseRing = livePulse
                            ? `<span class="loket-pulse-ring" style="background:${color};"></span>`
                            : '';
                        const icon = L.divIcon({
                            className: 'sakpintu-pin-icon',
                            html: `<div style="position:relative;width:${size}px;height:${size}px;">${pulseRing}${html}</div>`,
                            iconSize: [size, size],
                            iconAnchor: [size / 2, size / 2],
                        });

                        const marker = L.marker([office.lat, office.lng], { icon })
                            .addTo(markersLayer)
                            .on('click', () => {
                                this.focusOffice(office);
                            });

                        marker.bindPopup(`
                            <div style="width:210px;font-family:'Plus Jakarta Sans',sans-serif;">
                                <img src="${this.officePhotoUrl(office)}" alt="${office.name}" style="width:100%;height:84px;object-fit:cover;border-radius:8px;margin-bottom:6px;display:block;">
                                <div style="font-size:11px;font-weight:700;color:#005A30;margin-bottom:2px;">${office.radar_label} · ${office.clean_rate}%</div>
                                <div style="font-size:13px;font-weight:700;color:#111827;line-height:1.25;">${office.name}</div>
                                <div style="font-size:11px;color:#6B7280;margin-top:2px;">${office.address}</div>
                            </div>
                        `, { maxWidth: 230, offset: [0, -10] });

                        marker.bindTooltip(`${stepNum ? 'Tahap ' + stepNum + ': ' : ''}${office.name} (${office.radar_label})`, {
                            direction: 'top',
                            offset: [0, -14],
                        });

                        office._leafletMarker = marker;
                        bounds.push([office.lat, office.lng]);
                    });

                    if (this.gpsActive) {
                        bounds.push([this.userLat, this.userLng]);
                    }

                    if (bounds.length > 0 && !this.liveNav.active && !this.selectedOffice) {
                        map.fitBounds(bounds, this.fitBoundsPadding());
                    }
                },

                focusOffice(office) {
                    this.selectedOffice = office;
                    this.desktopPanelOpen = true;
                    this.searchFocused = false;
                    if (!this.liveNav.active) {
                        this.routeOptions = [];
                        this.selectedRouteIdx = 0;
                        routeLayer?.clearLayers();
                        map3d?.setRouteGeoJson(null);
                    }
                    if (window.innerWidth < 768) {
                        this.mobileSheetOpen = true;
                    }
                    map?.setView([office.lat, office.lng], Math.max(map.getZoom(), 14), { animate: true });
                    office._leafletMarker?.openPopup();
                    if (this.mapMode === '3d') {
                        map3d?.setView({ lat: office.lat, lng: office.lng, zoom: 15.2 });
                    }
                    this.$nextTick(() => {
                        if (this.$refs.desktopPanelBody) this.$refs.desktopPanelBody.scrollTop = 0;
                        if (this.$refs.mobileSheetBody) this.$refs.mobileSheetBody.scrollTop = 0;
                        window.refreshLucideIcons?.();
                    });
                },

                async drawJourneyRoute(steps) {
                    if (!routeLayer || steps.length < 2) return;
                    routeLayer.clearLayers();

                    const coords = steps.map((s) => `${s.office.lng},${s.office.lat}`).join(';');
                    try {
                        const res = await fetch(`https://router.project-osrm.org/route/v1/driving/${coords}?overview=full&geometries=geojson`);
                        const json = await res.json();
                        if (json.routes?.[0]?.geometry) {
                            L.geoJSON(json.routes[0].geometry, {
                                style: { color: '#1D70B8', weight: 4.5, opacity: 0.9, dashArray: '8 6' },
                            }).addTo(routeLayer);
                            map3d?.setRouteGeoJson(json.routes[0].geometry);
                            return;
                        }
                    } catch {}

                    const latlngs = steps.map((s) => [s.office.lat, s.office.lng]);
                    L.polyline(latlngs, { color: '#1D70B8', weight: 3.5, dashArray: '6 8' }).addTo(routeLayer);
                },

                setTravelMode(mode) {
                    this.travelMode = mode;
                    this.$nextTick(() => window.refreshLucideIcons?.());
                    if (this.selectedOffice) {
                        this.loadRoutePreview(this.selectedOffice, this.liveNav.active);
                    }
                },

                osrmProfileForMode() {
                    return this.travelMode === 'jalan' ? 'foot' : 'driving';
                },

                formatDurationForMode(seconds, distanceMeters) {
                    let mins = Math.max(1, Math.round(seconds / 60));
                    if (this.travelMode === 'motor') {
                        mins = Math.max(1, Math.round(mins * 0.85));
                    } else if (this.travelMode === 'jalan') {
                        // OSRM public demo car server sometimes ignores foot speed; clamp realistic 4.5 km/h walk speed
                        const walkMins = Math.max(1, Math.round((distanceMeters / 1000) / 4.5 * 60));
                        mins = Math.max(mins, walkMins);
                    }
                    return `${mins} mnt`;
                },

                async loadRoutePreview(office, animateVehicleAfter = false) {
                    if (!office) return;
                    const profile = this.osrmProfileForMode();
                    const fromLat = this.userLat;
                    const fromLng = this.userLng;
                    const toLat = office.lat;
                    const toLng = office.lng;

                    let options = [];
                    try {
                        const url = `https://router.project-osrm.org/route/v1/${profile}/${fromLng},${fromLat};${toLng},${toLat}?overview=full&geometries=geojson&steps=true&alternatives=true`;
                        const res = await fetch(url);
                        const json = await res.json();
                        if (Array.isArray(json.routes) && json.routes.length > 0) {
                            options = json.routes.slice(0, 2).map((r, idx) => {
                                const km = (r.distance / 1000).toFixed(1);
                                const streetNames = (r.legs?.[0]?.steps || [])
                                    .map((s) => s.name)
                                    .filter((n) => n && n.trim() !== '')
                                    .slice(0, 2);
                                const via = streetNames.length ? `Lewat ${[...new Set(streetNames)].join(' → ')}` : (idx === 0 ? 'Jalur utama tercepat' : 'Jalur alternatif');
                                return {
                                    geometry: r.geometry,
                                    distanceText: `${km} km`,
                                    durationText: this.formatDurationForMode(r.duration, r.distance),
                                    summary: via,
                                    steps: r.legs?.[0]?.steps || [],
                                };
                            });
                        }
                    } catch {}

                    if (options.length === 0) {
                        const distKm = office.distance_km ?? 2.0;
                        const estMins = this.travelMode === 'jalan' ? Math.max(5, Math.round(distKm / 4.5 * 60)) : Math.max(3, Math.round(distKm / 28 * 60));
                        options = [{
                            geometry: { type: 'LineString', coordinates: [[fromLng, fromLat], [toLng, toLat]] },
                            distanceText: `${distKm} km`,
                            durationText: `${estMins} mnt`,
                            summary: 'Rute langsung menuju lokasi',
                            steps: [],
                        }];
                    }

                    this.routeOptions = options;
                    this.selectedRouteIdx = 0;
                    this.renderSelectedRoute(animateVehicleAfter);
                },

                selectRouteOption(idx) {
                    this.selectedRouteIdx = idx;
                    this.renderSelectedRoute(this.liveNav.active);
                },

                renderSelectedRoute(animateVehicle = false) {
                    const opt = this.routeOptions[this.selectedRouteIdx];
                    if (!opt || !routeLayer || !map) return;

                    routeLayer.clearLayers();
                    this.renderUserMarker();

                    // Draw inactive alternative faintly
                    this.routeOptions.forEach((other, idx) => {
                        if (idx !== this.selectedRouteIdx && other.geometry) {
                            L.geoJSON(other.geometry, {
                                style: { color: '#94A3B8', weight: 4, opacity: 0.65, dashArray: '6 6' },
                            }).addTo(routeLayer);
                        }
                    });

                    // Draw active route
                    const geo = L.geoJSON(opt.geometry, {
                        style: { color: '#1D70B8', weight: 6, opacity: 0.94 },
                    }).addTo(routeLayer);

                    // Clean white floating ETA pill on route midpoint ONLY during preview (never clutter live nav marker!)
                    const coords = opt.geometry?.coordinates || [];
                    routeLatLngs = coords.map((c) => [c[1], c[0]]);
                    if (coords.length > 0 && !this.liveNav.active) {
                        const mid = coords[Math.floor(coords.length / 2)];
                        const labelIcon = L.divIcon({
                            className: 'sakpintu-pin-icon',
                            html: `<div style="background:#FFFFFF;color:#0B0C0C;border:1px solid rgba(11,12,12,0.12);border-radius:9999px;padding:4px 10px;font-size:11px;font-weight:700;white-space:nowrap;box-shadow:0 6px 16px rgba(11,12,12,0.16);transform:translate(-50%,-50%);">${this.travelModeLabel()} · ${opt.durationText} (${opt.distanceText})</div>`,
                            iconSize: [0, 0],
                            iconAnchor: [0, 0],
                        });
                        routeLabelMarker = L.marker([mid[1], mid[0]], { icon: labelIcon, interactive: false }).addTo(routeLayer);
                    }

                    map.fitBounds(geo.getBounds(), this.fitBoundsPadding());
                    map3d?.setRouteGeoJson(opt.geometry);

                    if (this.liveNav.active) {
                        this.updateLiveHudFromOption(opt);
                    }

                    if (animateVehicle && coords.length >= 2) {
                        this.placeVehicleMarker(coords);
                    }
                },

                updateLiveHudFromOption(opt) {
                    this.liveNav.distanceText = opt.distanceText;
                    this.liveNav.durationText = opt.durationText;
                    const rawSteps = opt.steps || [];
                    if (rawSteps.length > 0) {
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
                    } else {
                        this.liveNav.steps = [`Menuju ${this.liveNav.targetOffice?.name}`];
                    }
                    this.liveNav.stepIdx = 0;
                    this.liveNav.currentInstruction = this.liveNav.steps[0];
                },

                placeVehicleMarker(coordsLngLat) {
                    this.stopVehicleAnimation();
                    if (!map || coordsLngLat.length < 2) return;

                    routeLatLngs = coordsLngLat.map((c) => [c[1], c[0]]);
                    const startPos = [this.userLat, this.userLng];
                    lastVehicleLatLng = startPos;

                    const iconHtml = this.vehicleSvgHtml();
                    const vIcon = L.divIcon({
                        className: 'sakpintu-pin-icon',
                        html: iconHtml,
                        iconSize: [38, 38],
                        iconAnchor: [19, 19],
                    });
                    vehicleMarker = L.marker(startPos, { icon: vIcon, zIndexOffset: 1200 }).addTo(map);
                    map3d?.setVehiclePosition(startPos[0], startPos[1], iconHtml);

                    if (this.liveNav.simulating) {
                        this.runRouteSimulation();
                    }
                },

                refreshVehicleBadgeIcon() {
                    if (!vehicleMarker || !window.L) return;
                    const iconHtml = this.vehicleSvgHtml();
                    vehicleMarker.setIcon(L.divIcon({
                        className: 'sakpintu-pin-icon',
                        html: iconHtml,
                        iconSize: [38, 38],
                        iconAnchor: [19, 19],
                    }));
                    if (lastVehicleLatLng && this.mapMode === '3d') {
                        map3d?.setVehiclePosition(lastVehicleLatLng[0], lastVehicleLatLng[1], iconHtml);
                    }
                },

                animateVehicleTo(targetLat, targetLng) {
                    if (!vehicleMarker || !this.liveNav.active) return;
                    if (tweenFrameId !== null) {
                        cancelAnimationFrame(tweenFrameId);
                        tweenFrameId = null;
                    }

                    const fromLat = lastVehicleLatLng ? lastVehicleLatLng[0] : targetLat;
                    const fromLng = lastVehicleLatLng ? lastVehicleLatLng[1] : targetLng;
                    const iconHtml = this.vehicleSvgHtml();
                    const start = performance.now();
                    const duration = 680;

                    const step = (now) => {
                        if (!this.liveNav.active || !vehicleMarker) return;
                        const t = Math.min(1, (now - start) / duration);
                        const eased = 1 - Math.pow(1 - t, 3);
                        const lat = fromLat + (targetLat - fromLat) * eased;
                        const lng = fromLng + (targetLng - fromLng) * eased;
                        vehicleMarker.setLatLng([lat, lng]);
                        if (this.mapMode === '3d') {
                            map3d?.setVehiclePosition(lat, lng, iconHtml);
                        }
                        if (t < 1) {
                            tweenFrameId = requestAnimationFrame(step);
                        } else {
                            lastVehicleLatLng = [targetLat, targetLng];
                            tweenFrameId = null;
                        }
                    };
                    tweenFrameId = requestAnimationFrame(step);
                },

                toggleNavSimulation() {
                    if (!this.liveNav.active) return;
                    if (this.liveNav.simulating) {
                        this.liveNav.simulating = false;
                        if (animFrameId !== null) {
                            cancelAnimationFrame(animFrameId);
                            animFrameId = null;
                        }
                        this.liveNav.moving = false;
                        this.liveNav.gpsStateText = 'Menunggu pergerakan GPS...';
                        this.refreshVehicleBadgeIcon();
                        return;
                    }
                    this.runRouteSimulation();
                },

                runRouteSimulation() {
                    if (animFrameId !== null) {
                        cancelAnimationFrame(animFrameId);
                        animFrameId = null;
                    }
                    if (!map || routeLatLngs.length < 2) return;

                    this.liveNav.simulating = true;
                    this.liveNav.moving = true;
                    this.liveNav.gpsStateText = 'Simulasi perjalanan aktif';
                    this.refreshVehicleBadgeIcon();

                    const durationMs = this.travelMode === 'jalan' ? 16000 : (this.travelMode === 'mobil' ? 11000 : 9000);
                    let startTs = null;
                    const iconHtml = this.vehicleSvgHtml();

                    const tick = (ts) => {
                        if (!this.liveNav.active || !this.liveNav.simulating) return;
                        if (startTs === null) startTs = ts;
                        const elapsed = (ts - startTs) % durationMs;
                        const progress = elapsed / durationMs;

                        const totalSeg = routeLatLngs.length - 1;
                        const scaled = progress * totalSeg;
                        const idx = Math.min(totalSeg - 1, Math.floor(scaled));
                        const frac = scaled - idx;

                        const p1 = routeLatLngs[idx];
                        const p2 = routeLatLngs[idx + 1];
                        const lat = p1[0] + (p2[0] - p1[0]) * frac;
                        const lng = p1[1] + (p2[1] - p1[1]) * frac;

                        lastVehicleLatLng = [lat, lng];
                        vehicleMarker?.setLatLng([lat, lng]);
                        if (this.mapMode === '3d') {
                            map3d?.setVehiclePosition(lat, lng, iconHtml);
                        }

                        if (this.liveNav.steps.length > 1) {
                            const nextStep = Math.min(this.liveNav.steps.length - 1, Math.floor(progress * this.liveNav.steps.length));
                            if (nextStep !== this.liveNav.stepIdx) {
                                this.liveNav.stepIdx = nextStep;
                                this.liveNav.currentInstruction = this.liveNav.steps[nextStep];
                            }
                        }

                        animFrameId = requestAnimationFrame(tick);
                    };

                    animFrameId = requestAnimationFrame(tick);
                },

                stopVehicleAnimation() {
                    if (animFrameId !== null) {
                        cancelAnimationFrame(animFrameId);
                        animFrameId = null;
                    }
                    if (tweenFrameId !== null) {
                        cancelAnimationFrame(tweenFrameId);
                        tweenFrameId = null;
                    }
                    if (moveResetTimer !== null) {
                        clearTimeout(moveResetTimer);
                        moveResetTimer = null;
                    }
                    if (vehicleMarker && map) {
                        map.removeLayer(vehicleMarker);
                    }
                    vehicleMarker = null;
                    lastVehicleLatLng = null;
                    this.liveNav.moving = false;
                    this.liveNav.simulating = false;
                    map3d?.clearVehicle();
                },

                startNavigation(office) {
                    this.liveNav.active = true;
                    this.liveNav.targetOffice = office;
                    this.liveNav.moving = false;
                    this.liveNav.simulating = false;
                    this.liveNav.gpsStateText = 'Menunggu pergerakan GPS...';
                    this.liveNav.currentInstruction = 'Menyiapkan rute perjalanan...';
                    this.selectedOffice = office;
                    if (window.innerWidth < 768) {
                        this.mobileSheetOpen = false;
                    }
                    this.$nextTick(() => window.refreshLucideIcons?.());

                    this.renderUserMarker();
                    this.loadRoutePreview(office, true);

                    if (navigator.geolocation && !this.liveNav.watchId) {
                        this.liveNav.watchId = navigator.geolocation.watchPosition(
                            (pos) => {
                                const newLat = pos.coords.latitude;
                                const newLng = pos.coords.longitude;
                                const movedMeters = lastVehicleLatLng
                                    ? haversineMeters(lastVehicleLatLng[0], lastVehicleLatLng[1], newLat, newLng)
                                    : 0;

                                this.userLat = newLat;
                                this.userLng = newLng;
                                this.gpsActive = true;
                                this.renderUserMarker();

                                if (movedMeters >= 3 && !this.liveNav.simulating) {
                                    this.liveNav.moving = true;
                                    this.liveNav.gpsStateText = `Bergerak · +${Math.round(movedMeters)} m`;
                                    this.refreshVehicleBadgeIcon();
                                    this.animateVehicleTo(newLat, newLng);

                                    clearTimeout(moveResetTimer);
                                    moveResetTimer = setTimeout(() => {
                                        if (this.liveNav.active && !this.liveNav.simulating) {
                                            this.liveNav.moving = false;
                                            this.liveNav.gpsStateText = 'Berhenti · menunggu bergerak';
                                            this.refreshVehicleBadgeIcon();
                                        }
                                    }, 4500);
                                }
                            },
                            () => {},
                            { enableHighAccuracy: true, maximumAge: 1500, timeout: 10000 }
                        );
                    }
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
                    this.liveNav.moving = false;
                    this.liveNav.simulating = false;
                    this.liveNav.gpsStateText = 'Menunggu pergerakan GPS...';
                    this.stopVehicleAnimation();
                    routeLayer?.clearLayers();
                    map3d?.setRouteGeoJson(null);
                    this.renderMapPins();
                },
            };
        });
    });
</script>
@endpush
