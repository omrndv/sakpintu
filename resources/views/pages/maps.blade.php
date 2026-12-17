@extends(request()->routeIs('portal.warga.*') ? 'layouts.warga' : 'layouts.app')

@section('title', 'Peta Layanan Publik & Radar Pungli - SAKPINTU')

@section('content')
    @vite(['resources/js/leaflet-bundle.js', 'resources/js/maps-3d-overlay.js'])

    @php
        $isWargaPortal = request()->routeIs('portal.warga.*');
        $toolsNav = [
            ['route' => 'diagnose', 'label' => 'Diagnosa Syarat', 'desc' => 'Urutan syarat lintas-instansi'],
            ['route' => 'inspector', 'label' => 'Cek Berkas', 'desc' => 'Deteksi blur & kompres ≤200KB'],
            ['route' => 'studio', 'label' => 'Studio Surat A4', 'desc' => 'Buat & cetak surat resmi gratis'],
            ['route' => 'radar', 'label' => 'Radar Pungli', 'desc' => 'Cek selisih tarif & lapor warga'],
        ];
        $popularServices = [
            ['label' => 'SIM', 'q' => 'ingin buat sim', 'service' => 'sim', 'icon' => 'sim'],
            ['label' => 'Paspor', 'q' => 'bikin paspor', 'service' => 'paspor', 'icon' => 'paspor'],
            ['label' => 'KTP', 'q' => 'buat KTP', 'service' => 'ktp', 'icon' => 'ktp'],
            ['label' => 'SKCK', 'q' => 'buat skck', 'service' => 'skck', 'icon' => 'skck'],
            ['label' => 'NIB UMKM', 'q' => 'nib umkm', 'service' => 'nib', 'icon' => 'nib'],
        ];
    @endphp

    <div
        x-data="sakpintuMaps({
            cities: @js($cities),
            cityCenters: @js($cityCenters),
            initialCity: @js($initialCity ?? 'Semarang'),
            initialQuery: @js($initialQuery),
            initialOffices: @js($initialOffices),
            allOffices: @js($allOfficesCatalog ?? $initialOffices),
            initialAlerts: @js($initialAlerts ?? []),
            googlePlacesConfigured: @js((bool) ($googlePlacesConfigured ?? false)),
            goalChips: @js(array_map(fn ($s) => ['label' => $s['label'], 'q' => $s['q'], 'service' => $s['service']], $popularServices)),
            searchUrl: '{{ route('maps.search') }}',
            livePlaceUrlBase: '{{ url('/api/peta/office') }}',
            pulseUrl: '{{ route('loket.pulse.store') }}',
            diagnoseUrl: '{{ route('diagnose') }}',
            officePhotos: {
                mpp: '{{ asset('images/offices/mpp.jpg') }}',
                satpas: '{{ asset('images/offices/satpas.jpg') }}',
                dukcapil: '{{ asset('images/offices/dukcapil.jpg') }}',
                polsek: '{{ asset('images/offices/polsek.jpg') }}',
                imigrasi: '{{ asset('images/offices/imigrasi.jpg') }}',
                klinik_sim: '{{ asset('images/offices/klinik.jpg') }}',
            },
        })"
        x-ref="mapViewport"
        @keydown.escape.window="detailModalOpen = false; mobileMenuOpen = false; notifOpen = false; layerMenuOpen = false; legendOpen = false"
        @keydown.window="if (($event.metaKey || $event.ctrlKey) && $event.key.toLowerCase() === 'k') { $event.preventDefault(); focusSearchBox(); }"
        class="flex h-dvh w-full flex-col overflow-hidden bg-[#F5FAF7] text-[#111827] {{ $isWargaPortal ? 'lg:h-[calc(100dvh-4rem)]' : '' }}"
    >
        @unless ($isWargaPortal)
            <!-- ===================================================================== -->
            <!-- DESKTOP TOP NAVBAR (Logo + 5 Pill Nav Items + Saka AI + Bell + Akun)  -->
            <!-- ===================================================================== -->
            <header class="no-print sticky top-0 z-[600] hidden shrink-0 border-b border-[#DCE7E1] bg-white/98 backdrop-blur-md lg:block">
                <div class="mx-auto flex h-[68px] max-w-[1680px] items-center justify-between gap-4 px-5 xl:px-6">
                    <!-- Left: Logo SAKPINTU + Tagline -->
                    <a href="{{ route('home') }}" class="group flex shrink-0 items-center gap-2.5">
                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-[#E8F5EF] text-[#0E6245]">
                            <svg class="h-6 w-6" viewBox="0 0 36 36" fill="none" aria-hidden="true">
                                <path d="M6 31V15C6 8.37258 11.3726 3 18 3C24.6274 3 30 8.37258 30 15V31" stroke="#0E6245" stroke-width="3.6" stroke-linecap="round"/>
                                <path d="M12.5 31V16.5C12.5 13.4624 14.9624 11 18 11C21.0376 11 23.5 13.4624 23.5 16.5V31" stroke="#15805B" stroke-width="3.2" stroke-linecap="round"/>
                                <path d="M18 17.5V31" stroke="#0B5338" stroke-width="3" stroke-linecap="round"/>
                            </svg>
                        </span>
                        <span class="flex flex-col leading-none">
                            <span class="text-[1.0625rem] font-extrabold tracking-[0.02em] text-[#0B5338]">SAKPINTU</span>
                            <span class="mt-0.5 text-[0.7rem] font-medium text-[#4B5563]">Satu Akses Layanan Publik Terpadu</span>
                        </span>
                    </a>

                    <!-- Center: Primary Navigation -->
                    <nav aria-label="Navigasi utama" class="flex items-center gap-1">
                        <a href="{{ route('home') }}" data-ai-guide="nav-home" class="inline-flex min-h-[40px] items-center gap-1.5 rounded-xl px-3.5 py-2 text-[0.875rem] font-semibold text-[#4B5563] transition-colors hover:bg-[#F3FBF7] hover:text-[#0B5338]">
                            <i data-lucide="home" class="h-4 w-4"></i>
                            <span>Beranda</span>
                        </a>

                        <!-- Layanan Dropdown -->
                        <div x-data="{ layananOpen: false }" @keydown.escape.window="layananOpen = false" class="relative">
                            <button
                                type="button"
                                @click="layananOpen = !layananOpen"
                                :aria-expanded="layananOpen.toString()"
                                data-ai-guide="nav-tools"
                                class="inline-flex min-h-[40px] items-center gap-1.5 rounded-xl px-3.5 py-2 text-[0.875rem] font-semibold text-[#4B5563] transition-colors hover:bg-[#F3FBF7] hover:text-[#0B5338]"
                            >
                                <i data-lucide="list-checks" class="h-4 w-4"></i>
                                <span>Layanan</span>
                                <i data-lucide="chevron-down" class="h-3.5 w-3.5 transition-transform duration-150" :class="layananOpen ? 'rotate-180' : ''"></i>
                            </button>

                            <div
                                x-show="layananOpen"
                                x-cloak
                                x-transition.opacity.duration.150ms
                                @click.outside="layananOpen = false"
                                class="absolute left-1/2 z-50 mt-2.5 w-64 -translate-x-1/2 rounded-2xl border border-[#DCE7E1] bg-white p-1.5 shadow-xl"
                            >
                                @foreach ($toolsNav as $tool)
                                    <a href="{{ route($tool['route']) }}" class="block rounded-xl px-3 py-2.5 transition-colors hover:bg-[#E8F5EF]">
                                        <p class="text-[0.84rem] font-bold text-[#0F172A]">{{ $tool['label'] }}</p>
                                        <p class="text-[0.75rem] text-[#4B5563]">{{ $tool['desc'] }}</p>
                                    </a>
                                @endforeach
                            </div>
                        </div>

                        <a href="{{ route('maps') }}" aria-current="page" data-ai-guide="nav-peta" class="relative inline-flex min-h-[40px] items-center gap-1.5 rounded-xl bg-[#0B5338] px-4 py-2 text-[0.875rem] font-bold text-white shadow-xs">
                            <i data-lucide="map-pin" class="h-4 w-4"></i>
                            <span>Peta</span>
                        </a>

                        <a href="{{ route('dompet.ajaib') }}" data-ai-guide="nav-dompet" class="inline-flex min-h-[40px] items-center gap-1.5 rounded-xl px-3.5 py-2 text-[0.875rem] font-semibold text-[#4B5563] transition-colors hover:bg-[#F3FBF7] hover:text-[#0B5338]">
                            <i data-lucide="wallet" class="h-4 w-4"></i>
                            <span>Dompet Ajaib</span>
                        </a>

                        <a href="{{ route('edukasi.index') }}" data-ai-guide="nav-edukasi" class="inline-flex min-h-[40px] items-center gap-1.5 rounded-xl px-3.5 py-2 text-[0.875rem] font-semibold text-[#4B5563] transition-colors hover:bg-[#F3FBF7] hover:text-[#0B5338]">
                            <i data-lucide="book-open" class="h-4 w-4"></i>
                            <span>Edukasi</span>
                        </a>
                    </nav>

                    <!-- Right: Saka AI + Bell Alert + Auth -->
                    <div class="flex shrink-0 items-center gap-2.5">
                        <button
                            type="button"
                            @click="$dispatch('open-sakpintu-chat')"
                            aria-label="Buka Asisten Saka AI dan Live Chat CS"
                            class="inline-flex min-h-[40px] items-center gap-2 rounded-full border border-[#BBF7D0] bg-[#E8F5EF] px-3.5 py-1.5 text-[0.8125rem] font-semibold text-[#0B5338] transition-colors hover:border-[#86EFAC] hover:bg-[#D8EFE4]"
                        >
                            <i data-lucide="bot" class="h-4 w-4"></i>
                            <span>Saka AI</span>
                        </button>

                        <!-- Notification Bell for Peringatan Lapangan Live -->
                        <div class="relative">
                            <button
                                type="button"
                                @click="notifOpen = !notifOpen"
                                title="Peringatan Lapangan Live"
                                aria-label="Peringatan Lapangan Live"
                                class="relative flex h-10 w-10 items-center justify-center rounded-full border border-[#DCE7E1] bg-white text-[#111827] shadow-2xs transition-colors hover:border-rose-200 hover:bg-rose-50 hover:text-rose-700"
                            >
                                <i data-lucide="bell" class="h-4.5 w-4.5"></i>
                                <span class="pointer-events-none absolute top-1.5 right-1.5 flex h-2.5 w-2.5">
                                    <span class="absolute inline-flex h-full w-full animate-ping motion-reduce:animate-none rounded-full bg-rose-400 opacity-75"></span>
                                    <span class="relative inline-flex h-2.5 w-2.5 rounded-full bg-rose-500 ring-2 ring-white"></span>
                                </span>
                            </button>

                            <div
                                x-show="notifOpen"
                                x-cloak
                                x-transition.opacity.duration.150ms
                                @click.outside="notifOpen = false"
                                class="absolute right-0 z-50 mt-2 w-80 rounded-2xl border border-[#DCE7E1] bg-white p-3.5 shadow-xl"
                            >
                                <div class="flex items-center justify-between border-b border-gray-100 pb-2">
                                    <p class="text-[0.84rem] font-bold text-[#0F172A]">Peringatan Lapangan Live</p>
                                    <span class="inline-flex items-center gap-1 rounded-full bg-red-50 px-2 py-0.5 text-[0.7rem] font-bold text-red-700">
                                        <span class="h-1.5 w-1.5 rounded-full bg-red-500"></span>
                                        Live
                                    </span>
                                </div>
                                <div class="mt-2.5 rounded-xl border border-red-100 bg-[#FFF5F5] p-3">
                                    <p class="text-[0.84rem] font-bold text-[#111827]" x-text="primaryAlertTitle()"></p>
                                    <p class="mt-1 text-[0.75rem] text-[#4B5563]" x-text="primaryAlertMeta()"></p>
                                    <button
                                        type="button"
                                        @click="notifOpen = false; openPrimaryAlert()"
                                        class="mt-2.5 inline-flex items-center gap-1 text-[0.78rem] font-bold text-red-700 hover:underline"
                                    >
                                        <span>Lihat detail peringatan</span>
                                        <i data-lucide="chevron-right" class="h-3.5 w-3.5"></i>
                                    </button>
                                </div>
                            </div>
                        </div>

                        @auth
                            <div x-data="{ profileOpen: false }" class="relative">
                                <button
                                    type="button"
                                    @click="profileOpen = !profileOpen"
                                    class="inline-flex min-h-[40px] items-center gap-2 rounded-full border border-[#DCE7E1] bg-white py-1 pr-3 pl-1.5 text-[0.8125rem] font-semibold text-[#111827] hover:border-[#0E6245]"
                                >
                                    <span class="flex h-7 w-7 items-center justify-center rounded-full bg-[#0B5338] text-[0.75rem] font-bold text-white">
                                        {{ strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}
                                    </span>
                                    <span class="max-w-[7rem] truncate">{{ \Illuminate\Support\Str::words(auth()->user()->name, 1, '') }}</span>
                                    <i data-lucide="chevron-down" class="h-3.5 w-3.5 text-[#6B7280]"></i>
                                </button>
                                <div
                                    x-show="profileOpen"
                                    x-cloak
                                    @click.outside="profileOpen = false"
                                    class="absolute right-0 z-50 mt-2 w-56 rounded-2xl border border-[#DCE7E1] bg-white p-1.5 shadow-xl"
                                >
                                    <div class="border-b border-gray-100 px-3 py-2">
                                        <p class="truncate text-[0.82rem] font-bold text-[#0F172A]">{{ auth()->user()->name }}</p>
                                        <p class="text-[0.72rem] text-[#4B5563]">{{ auth()->user()->role_label }}</p>
                                    </div>
                                    <div class="py-1">
                                        @if (auth()->user()->isStaff())
                                            <a href="{{ route('admin.portal') }}" class="flex items-center gap-2 rounded-xl px-3 py-2 text-[0.82rem] font-semibold text-[#111827] hover:bg-[#E8F5EF]">
                                                <i data-lucide="layout-dashboard" class="h-4 w-4 text-[#0E6245]"></i>
                                                Dashboard Admin
                                            </a>
                                        @endif
                                        <a href="{{ route('portal.warga') }}" class="flex items-center gap-2 rounded-xl px-3 py-2 text-[0.82rem] font-semibold text-[#111827] hover:bg-[#E8F5EF]">
                                            <i data-lucide="ticket" class="h-4 w-4 text-[#0E6245]"></i>
                                            Dashboard Warga
                                        </a>
                                    </div>
                                    <form action="{{ route('logout') }}" method="POST" class="border-t border-gray-100 pt-1">
                                        @csrf
                                        <button type="submit" class="flex w-full items-center gap-2 rounded-xl px-3 py-2 text-[0.82rem] font-semibold text-red-700 hover:bg-red-50">
                                            <i data-lucide="log-out" class="h-4 w-4"></i>
                                            Keluar
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @else
                            <a
                                href="{{ route('login') }}"
                                class="inline-flex min-h-[40px] items-center justify-center gap-1.5 rounded-xl bg-[#0B5338] px-4 py-2 text-[0.875rem] font-semibold text-white shadow-xs transition-colors hover:bg-[#0E6245]"
                            >
                                <i data-lucide="log-in" class="h-4 w-4"></i>
                                <span>Masuk</span>
                            </a>
                        @endauth
                    </div>
                </div>
            </header>

            <!-- ===================================================================== -->
            <!-- ===================================================================== -->
            <!-- MOBILE HEADER: COMPACT EXPLORE BAR OR GOOGLE-MAPS NAV BANNER          -->
            <!-- ===================================================================== -->
            <header x-show="mapMode !== '3d'" class="no-print sticky top-0 z-[600] shrink-0 lg:hidden">
                <!-- A. ACTIVE NAVIGATION TURN-BY-TURN BANNER (Replaces search/icons cleanly!) -->
                <div
                    x-show="navPanelOpen"
                    x-cloak
                    class="border-b border-[#073D29] bg-[#0B5338] px-3 pt-[max(0.65rem,env(safe-area-inset-top))] pb-3 text-white shadow-md"
                >
                    <div class="flex items-start justify-between gap-2.5">
                        <button
                            type="button"
                            @click="closeNavigationBoard()"
                            aria-label="Keluar dari navigasi"
                            class="mt-0.5 flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-white/15 text-white transition-colors hover:bg-white/25"
                        >
                            <i data-lucide="chevron-left" class="h-5 w-5"></i>
                        </button>
                        <div class="min-w-0 flex-1">
                            <p class="text-[0.7rem] font-semibold tracking-wide text-[#A7F3D0] uppercase" x-text="'Menuju · ' + (liveNav.targetOffice?.name || 'Instansi Tujuan')"></p>
                            <p class="mt-0.5 text-[0.9375rem] font-bold leading-snug text-white" x-text="liveNav.currentInstruction || 'Menghitung rute perjalanan...'"></p>
                        </div>
                        <div x-show="liveNav.steps.length > 1" class="flex shrink-0 items-center gap-1 pt-0.5">
                            <button type="button" @click="prevNavStep()" aria-label="Langkah sebelumnya" class="flex h-8 w-8 items-center justify-center rounded-lg bg-white/15 text-sm font-bold text-white hover:bg-white/25">‹</button>
                            <button type="button" @click="nextNavStep()" aria-label="Langkah berikutnya" class="flex h-8 w-8 items-center justify-center rounded-lg bg-white/15 text-sm font-bold text-white hover:bg-white/25">›</button>
                        </div>
                    </div>
                </div>

                <!-- B. NORMAL EXPLORE HEADER (Compact Search + 5 Popular Services) -->
                <div x-show="!navPanelOpen" class="border-b border-[#DCE7E1] bg-white px-2.5 pt-2 pb-2 sm:px-3">
                <!-- Row 1: Hamburger, SAKPINTU Logo, City/GPS + Bell -->
                <div class="flex min-w-0 items-center justify-between gap-1.5">
                    <div class="flex min-w-0 items-center gap-1.5 sm:gap-2">
                        <button
                            type="button"
                            @click="mobileMenuOpen = true"
                            aria-label="Buka menu navigasi"
                            class="flex h-8 w-8 shrink-0 items-center justify-center rounded-xl border border-[#DCE7E1] bg-[#F7FCFA] text-[#111827] sm:h-9 sm:w-9"
                        >
                            <i data-lucide="menu" class="h-4 w-4"></i>
                        </button>
                        <a href="{{ route('home') }}" class="flex shrink-0 items-center gap-1.5">
                            <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-lg bg-[#E8F5EF] text-[#0E6245]">
                                <svg class="h-4.5 w-4.5" viewBox="0 0 36 36" fill="none" aria-hidden="true">
                                    <path d="M6 31V15C6 8.37258 11.3726 3 18 3C24.6274 3 30 8.37258 30 15V31" stroke="#0E6245" stroke-width="3.6" stroke-linecap="round"/>
                                    <path d="M12.5 31V16.5C12.5 13.4624 14.9624 11 18 11C21.0376 11 23.5 13.4624 23.5 16.5V31" stroke="#15805B" stroke-width="3.2" stroke-linecap="round"/>
                                    <path d="M18 17.5V31" stroke="#0B5338" stroke-width="3" stroke-linecap="round"/>
                                </svg>
                            </span>
                            <span class="whitespace-nowrap text-[0.84rem] font-extrabold tracking-[0.01em] text-[#0B5338] sm:text-[0.9375rem]">SAKPINTU</span>
                        </a>
                    </div>

                    <div class="flex min-w-0 shrink-0 items-center gap-1.5">
                        <button
                            type="button"
                            @click="locateUser()"
                            aria-label="Gunakan lokasi saya"
                            :class="gpsActive ? 'bg-[#0B5338] text-white border-[#0B5338]' : 'bg-[#F7FCFA] text-[#0E6245] border-[#DCE7E1]'"
                            class="flex h-8 max-w-[94px] items-center gap-1 rounded-xl border px-2 text-[0.68rem] font-semibold sm:h-9 sm:max-w-[116px] sm:text-[0.72rem]"
                        >
                            <i data-lucide="map-pin" class="h-3.5 w-3.5 shrink-0"></i>
                            <span class="truncate" x-text="selectedCity === 'Semua' ? 'GPS' : selectedCity"></span>
                        </button>
                        <button
                            type="button"
                            @click="openPrimaryAlert()"
                            title="Peringatan Lapangan Live"
                            aria-label="Peringatan Lapangan Live"
                            class="relative flex h-8 w-8 shrink-0 items-center justify-center rounded-xl border border-[#DCE7E1] bg-white text-rose-600 sm:h-9 sm:w-9"
                        >
                            <i data-lucide="bell" class="h-4 w-4"></i>
                            <span class="pointer-events-none absolute top-1 right-1 flex h-2 w-2">
                                <span class="relative inline-flex h-2 w-2 rounded-full bg-rose-500 ring-2 ring-white"></span>
                            </span>
                        </button>
                    </div>
                </div>

                <!-- Row 2: Compact Full-Width Mobile Search Bar -->
                <div class="relative mt-2">
                    <form @submit.prevent="submitSearch()">
                        <div class="flex items-center overflow-hidden rounded-xl border border-[#C7D9D0] bg-[#F8FBF9] p-0.5 focus-within:border-[#0B5338] focus-within:bg-white focus-within:ring-2 focus-within:ring-[#0B5338]/15">
                            <input
                                type="search"
                                enterkeyhint="search"
                                autocomplete="off"
                                x-model="query"
                                @focus="searchFocused = true"
                                @blur="onSearchBlur()"
                                @keydown.escape="searchFocused = false"
                                aria-label="Cari layanan atau nama instansi"
                                placeholder="Cari instansi, layanan, atau lokasi..."
                                class="min-w-0 flex-1 border-0 bg-transparent px-2.5 py-1.5 text-[14px] text-[#111827] placeholder:text-[#6B7280] focus:outline-none"
                            >
                            <button
                                x-show="query"
                                x-cloak
                                type="button"
                                @click="clearJourney()"
                                aria-label="Hapus pencarian"
                                class="mr-0.5 flex h-8 w-8 shrink-0 items-center justify-center rounded-lg text-[#6B7280] hover:bg-gray-100"
                            >
                                <i data-lucide="x" class="h-4 w-4"></i>
                            </button>
                            <button
                                type="submit"
                                aria-label="Cari layanan atau instansi"
                                class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-[#0B5338] text-white"
                            >
                                <i data-lucide="search" class="h-4 w-4"></i>
                            </button>
                        </div>
                    </form>

                    <!-- Mobile Autocomplete Dropdown -->
                    <div
                        x-show="searchFocused && autocompleteItems().length > 0"
                        x-cloak
                        class="absolute inset-x-0 top-full z-[620] mt-1.5 max-h-64 overflow-y-auto rounded-2xl border border-[#DCE7E1] bg-white p-1.5 shadow-xl"
                    >
                        <p class="px-2.5 py-1 text-[0.7rem] font-bold tracking-wide text-[#4B5563] uppercase">Saran layanan &amp; lokasi</p>
                        <template x-for="item in autocompleteItems()" :key="'mob-ac-' + item.key">
                            <button
                                type="button"
                                @mousedown.prevent
                                @click="selectAutocomplete(item)"
                                class="flex min-h-[44px] w-full items-center justify-between gap-2 rounded-xl px-2.5 py-2 text-left hover:bg-[#E8F5EF]"
                            >
                                <div class="min-w-0">
                                    <p class="truncate text-[0.84rem] font-semibold text-[#111827]" x-text="item.title"></p>
                                    <p class="truncate text-[0.74rem] text-[#4B5563]" x-text="item.subtitle"></p>
                                </div>
                                <span class="shrink-0 rounded-md bg-[#E8F5EF] px-2 py-0.5 text-[0.68rem] font-bold text-[#0B5338]" x-text="item.badge"></span>
                            </button>
                        </template>
                    </div>
                </div>

                <!-- Row 3: Compact 5-Column Fit-To-Width Layanan Populer -->
                <div class="mt-2 grid grid-cols-5 gap-1">
                    @foreach ($popularServices as $svc)
                        <button
                            type="button"
                            @click="pickQuickChip('{{ $svc['q'] }}', '{{ $svc['service'] }}')"
                            :class="activeServiceKey() === '{{ $svc['service'] }}' ? 'border-[#0B5338] bg-[#E8F5EF] ring-1 ring-[#0B5338]' : 'border-[#E2ECE7] bg-white'"
                            class="flex min-h-[44px] min-w-0 flex-col items-center justify-center gap-0.5 rounded-xl border px-1 py-1 transition-colors"
                        >
                            <x-peta.service-icon :type="$svc['icon']" size="sm" />
                            <span class="max-w-full truncate text-[0.65rem] font-semibold text-[#111827]">{{ $svc['label'] === 'NIB UMKM' ? 'NIB' : $svc['label'] }}</span>
                        </button>
                    @endforeach
                </div>
                </div>
            </header>
        @endunless

        <!-- ===================================================================== -->
        <!-- MAIN WORKSPACE: DESKTOP LEFT PANEL (380px) + INTERACTIVE MAP CANVAS   -->
        <!-- ===================================================================== -->
        <div class="relative flex min-h-0 flex-1 flex-col lg:flex-row">

            <!-- ================================================================= -->
            <!-- DESKTOP LEFT SIDEBAR (Hidden in 3D for Full-Bleed Cinema Stage!)  -->
            <!-- ================================================================= -->
            <aside x-show="mapMode !== '3d'" class="hidden shrink-0 flex-col border-r border-[#DCE7E1] bg-white lg:flex lg:w-[372px] xl:w-[392px]">
                <div x-ref="desktopPanelBody" class="flex-1 space-y-4 overflow-y-auto p-4">

                    <!-- 1. Search Input (Natural Intent + Autocomplete) -->
                    <div class="relative">
                        <label for="peta-desktop-search" class="sr-only">Cari instansi, layanan, atau lokasi</label>
                        <form @submit.prevent="submitSearch()">
                            <div data-ai-guide="peta-search-input" class="flex items-center overflow-hidden rounded-xl border border-[#C7D9D0] bg-[#F8FBF9] p-1 transition-all focus-within:border-[#0B5338] focus-within:bg-white focus-within:ring-2 focus-within:ring-[#0B5338]/15">
                                <span class="pl-2.5 text-[#6B7280]" aria-hidden="true">
                                    <i data-lucide="search" class="h-4 w-4"></i>
                                </span>
                                <input
                                    id="peta-desktop-search"
                                    x-ref="searchInput"
                                    type="search"
                                    enterkeyhint="search"
                                    autocomplete="off"
                                    x-model="query"
                                    @input="onQueryInput()"
                                    @focus="searchFocused = true"
                                    @blur="onSearchBlur()"
                                    @keydown.escape="searchFocused = false"
                                    placeholder="Cari instansi, layanan, atau lokasi..."
                                    class="min-w-0 flex-1 border-0 bg-transparent px-2.5 py-2 text-[0.875rem] text-[#111827] placeholder:text-[#6B7280] focus:outline-none"
                                >
                                <kbd x-show="!query" class="mr-1.5 hidden rounded-md border border-gray-200 bg-white px-1.5 py-0.5 text-[0.68rem] font-semibold text-[#6B7280] xl:inline-block">Ctrl K</kbd>
                                <button
                                    x-show="query"
                                    x-cloak
                                    type="button"
                                    @click="clearJourney()"
                                    aria-label="Hapus pencarian"
                                    class="mr-1 flex h-8 w-8 shrink-0 items-center justify-center rounded-lg text-[#6B7280] hover:bg-gray-100 hover:text-[#111827]"
                                >
                                    <i data-lucide="x" class="h-4 w-4"></i>
                                </button>
                                <button
                                    type="submit"
                                    data-ai-guide="peta-search-submit"
                                    aria-label="Cari instansi atau layanan"
                                    class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-[#0B5338] text-white transition-colors hover:bg-[#0E6245]"
                                >
                                    <i data-lucide="search" class="h-4 w-4"></i>
                                </button>
                            </div>
                        </form>

                        <!-- Desktop Autocomplete Dropdown -->
                        <div
                            x-show="searchFocused && autocompleteItems().length > 0"
                            x-cloak
                            class="absolute inset-x-0 top-full z-[620] mt-1.5 max-h-72 overflow-y-auto rounded-2xl border border-[#DCE7E1] bg-white p-1.5 shadow-xl"
                        >
                            <p class="px-2.5 py-1 text-[0.7rem] font-bold tracking-wide text-[#4B5563] uppercase">Saran layanan &amp; instansi</p>
                            <template x-for="item in autocompleteItems()" :key="'desk-ac-' + item.key">
                                <button
                                    type="button"
                                    @mousedown.prevent
                                    @click="selectAutocomplete(item)"
                                    class="flex min-h-[44px] w-full items-center justify-between gap-2 rounded-xl px-2.5 py-2 text-left transition-colors hover:bg-[#E8F5EF]"
                                >
                                    <div class="min-w-0">
                                        <p class="truncate text-[0.84rem] font-semibold text-[#111827]" x-text="item.title"></p>
                                        <p class="truncate text-[0.74rem] text-[#4B5563]" x-text="item.subtitle"></p>
                                    </div>
                                    <span class="shrink-0 rounded-md bg-[#E8F5EF] px-2 py-0.5 text-[0.68rem] font-bold text-[#0B5338]" x-text="item.badge"></span>
                                </button>
                            </template>
                        </div>
                    </div>

                    <!-- 2. Layanan Populer (5 Colorful Category Squircles matching Reference) -->
                    <div>
                        <div class="mb-2.5 flex items-center justify-between">
                            <h2 class="text-[0.9375rem] font-bold text-[#0F172A]">Layanan Populer</h2>
                            <a href="{{ route('diagnose') }}" class="inline-flex items-center gap-1 text-[0.8125rem] font-semibold text-[#0E6245] hover:underline">
                                <span>Lihat Semua</span>
                                <i data-lucide="arrow-right" class="h-3.5 w-3.5"></i>
                            </a>
                        </div>
                        <div class="grid grid-cols-5 gap-1.5">
                            @foreach ($popularServices as $svc)
                                <button
                                    type="button"
                                    @click="pickQuickChip('{{ $svc['q'] }}', '{{ $svc['service'] }}')"
                                    :class="activeServiceKey() === '{{ $svc['service'] }}' ? 'border-[#0B5338] bg-[#E8F5EF] ring-1 ring-[#0B5338]' : 'border-transparent bg-white hover:border-[#DCE7E1] hover:bg-[#F7FCFA]'"
                                    class="flex min-h-[76px] flex-col items-center justify-start gap-1.5 rounded-2xl border px-1.5 pt-2 pb-1.5 text-center transition-all"
                                >
                                    <x-peta.service-icon :type="$svc['icon']" size="md" />
                                    <span class="text-[0.72rem] font-semibold leading-tight text-[#111827]">{{ $svc['label'] }}</span>
                                </button>
                            @endforeach
                        </div>
                    </div>

                    <!-- 3. Peringatan Lapangan Live Card (matching Reference) -->
                    <div class="rounded-2xl border border-red-200/80 bg-[#FFF5F5] p-3.5" data-ai-guide="peta-live-alerts">
                        <div class="flex items-center justify-between gap-2">
                            <span class="inline-flex items-center gap-2 text-[0.78rem] font-bold text-red-700">
                                <x-bento-icon name="bell-alert" size="xs" tone="coral" />
                                Peringatan Lapangan Live
                            </span>
                            <span class="inline-flex items-center gap-1 rounded-full bg-red-100 px-2 py-0.5 text-[0.68rem] font-bold text-red-700">
                                Live
                            </span>
                        </div>
                        <p class="mt-2 text-[0.875rem] font-bold leading-snug text-[#111827]" x-text="primaryAlertTitle()"></p>
                        <p class="mt-0.5 text-[0.75rem] text-[#4B5563]" x-text="primaryAlertMeta()"></p>
                        <button
                            type="button"
                            @click="openPrimaryAlert()"
                            class="mt-3 inline-flex min-h-[40px] w-full items-center justify-center gap-1 rounded-xl border border-red-200 bg-white px-3 py-1.5 text-[0.8125rem] font-semibold text-red-700 transition-colors hover:bg-red-50"
                        >
                            <span>Lihat Detail</span>
                            <i data-lucide="chevron-right" class="h-4 w-4"></i>
                        </button>
                    </div>

                    <!-- 4A. SERVICE CLARIFICATION + STEP-BY-STEP PREPARATION GUIDE -->
                    <template x-if="journey">
                        <div class="overflow-hidden rounded-2xl border border-[#0E6245]/25 bg-[#F7FCFA]">
                            <div class="flex items-start justify-between gap-2 border-b border-[#0E6245]/12 bg-[#E8F5EF] p-3.5">
                                <div class="min-w-0">
                                    <span class="inline-flex items-center gap-1 rounded-md bg-[#0B5338] px-2 py-0.5 text-[0.68rem] font-bold text-white" x-text="'Panduan ' + journey.steps.length + ' Langkah'"></span>
                                    <h3 class="mt-1.5 text-[0.9375rem] font-bold leading-snug text-[#0F172A]" x-text="journey.title"></h3>
                                    <p class="mt-1 text-[0.78rem] leading-relaxed text-[#374151]" x-text="journey.summary"></p>
                                </div>
                                <button type="button" @click="clearJourney()" aria-label="Tutup panduan layanan" class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-white text-[#111827] hover:bg-gray-100">
                                    <i data-lucide="x" class="h-4 w-4"></i>
                                </button>
                            </div>

                            <!-- 1-Tap Clarification Chips (e.g. KTP Baru / Hilang / Rusak / Perubahan Data / Pindah) -->
                            <template x-if="intent?.clarifications?.length > 0">
                                <div class="border-b border-[#DCE7E1] bg-white px-3.5 py-2.5">
                                    <p class="text-[0.74rem] font-semibold text-[#374151]" x-text="intent.clarification_prompt"></p>
                                    <div class="mt-2 flex flex-wrap gap-1.5">
                                        <template x-for="cl in intent.clarifications" :key="'d-cl-' + cl.key">
                                            <button
                                                type="button"
                                                @click="applyClarification(cl)"
                                                :class="intent.sub_key === cl.key ? 'border-[#0B5338] bg-[#0B5338] text-white' : 'border-[#DCE7E1] bg-[#F8FBF9] text-[#111827] hover:border-[#0B5338]/40'"
                                                class="min-h-[34px] rounded-full border px-2.5 py-1 text-[0.74rem] font-semibold transition-colors"
                                                x-text="cl.label"
                                            ></button>
                                        </template>
                                    </div>
                                </div>
                            </template>

                            <!-- Quick Summary Facts (Biaya Resmi & Estimasi) -->
                            <div class="space-y-1.5 border-b border-[#DCE7E1] bg-white/80 px-3.5 py-2.5 text-[0.76rem] text-[#374151]">
                                <p x-show="journey.official_fee_summary"><strong class="text-[#0B5338]">Biaya resmi:</strong> <span x-text="journey.official_fee_summary"></span></p>
                                <p x-show="journey.estimated_process"><strong class="text-[#111827]">Estimasi proses:</strong> <span x-text="journey.estimated_process"></span></p>
                            </div>

                            <!-- Numbered Steps with Checkable Checklist & Office Actions -->
                            <div class="divide-y divide-[#E2ECE7] bg-white">
                                <template x-for="st in journey.steps" :key="'d-step-' + st.step">
                                    <div class="p-3.5">
                                        <div class="flex items-start gap-2.5">
                                            <button
                                                type="button"
                                                @click="toggleStepChecked(st.id || ('step-' + st.step))"
                                                :aria-pressed="isStepChecked(st.id || ('step-' + st.step)).toString()"
                                                :aria-label="'Tandai langkah ' + st.step + ' selesai'"
                                                :class="isStepChecked(st.id || ('step-' + st.step)) ? 'bg-[#0B5338] text-white border-[#0B5338]' : 'bg-[#E8F5EF] text-[#0B5338] border-[#0B5338]/30'"
                                                class="font-mono-num flex h-7 w-7 shrink-0 items-center justify-center rounded-full border text-[0.75rem] font-bold transition-colors"
                                            >
                                                <span x-show="!isStepChecked(st.id || ('step-' + st.step))" x-text="st.step"></span>
                                                <i x-show="isStepChecked(st.id || ('step-' + st.step))" data-lucide="check" class="h-3.5 w-3.5"></i>
                                            </button>

                                            <div class="min-w-0 flex-1">
                                                <div class="flex flex-wrap items-center gap-1.5">
                                                    <p class="text-[0.84rem] font-bold text-[#0F172A]" :class="isStepChecked(st.id || ('step-' + st.step)) && 'line-through opacity-65'" x-text="st.title"></p>
                                                    <span x-show="st.needs_confirmation" class="rounded bg-amber-100 px-1.5 py-0.5 text-[0.65rem] font-bold text-amber-800">Perlu konfirmasi</span>
                                                </div>
                                                <p class="mt-1 text-[0.76rem] leading-relaxed text-[#4B5563]" x-text="st.desc"></p>

                                                <template x-if="st.documents && st.documents.length > 0">
                                                    <ul class="mt-1.5 space-y-1 text-[0.74rem] text-[#374151]">
                                                        <template x-for="(doc, di) in st.documents" :key="di">
                                                            <li class="flex items-start gap-1.5">
                                                                <i data-lucide="check" class="mt-0.5 h-3.5 w-3.5 shrink-0 text-[#0E6245]"></i>
                                                                <span x-text="doc"></span>
                                                            </li>
                                                        </template>
                                                    </ul>
                                                </template>

                                                <p class="mt-1.5 text-[0.74rem] font-semibold text-[#0B5338]" x-text="st.fee"></p>

                                                <template x-if="st.office">
                                                    <div class="mt-2 rounded-xl border border-[#DCE7E1] bg-[#F8FBF9] p-2.5">
                                                        <p class="text-[0.78rem] font-bold text-[#0F172A]" x-text="st.office.name"></p>
                                                        <p class="mt-0.5 text-[0.72rem] text-[#4B5563]" x-text="formatKm(st.office.distance_km) + ' · ' + (st.office.opening_hours || 'Jam layanan setempat')"></p>
                                                        <div class="mt-2 flex items-center gap-2">
                                                            <button type="button" @click="focusOffice(st.office)" class="min-h-[34px] rounded-lg border border-[#DCE7E1] bg-white px-2.5 py-1 text-[0.75rem] font-semibold text-[#111827] hover:bg-gray-50">
                                                                Lihat Detail
                                                            </button>
                                                            <button type="button" @click="openNavigationBoard(st.office)" class="min-h-[34px] rounded-lg bg-[#0B5338] px-2.5 py-1 text-[0.75rem] font-semibold text-white hover:bg-[#0E6245]">
                                                                Rute ke Lokasi
                                                            </button>
                                                        </div>
                                                    </div>
                                                </template>

                                                <p class="mt-1.5 text-[0.68rem] text-[#6B7280]">
                                                    Sumber: <a :href="st.source_url || '#'" target="_blank" rel="noopener noreferrer" class="underline hover:text-[#0B5338]" x-text="st.source_name || 'Rujukan Resmi'"></a>
                                                    <span x-show="st.verified_at" x-text="' · Diverifikasi ' + st.verified_at"></span>
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                </template>
                            </div>
                        </div>
                    </template>

                    <!-- 4B. INSTANSI TERDEKAT HEADER + STRUCTURED FILTER -->
                    <div>
                        <div class="mb-2.5 flex items-center justify-between gap-2">
                            <div>
                                <h2 class="text-[0.9375rem] font-bold text-[#0F172A]" x-text="intent ? 'Instansi Penyedia Layanan' : 'Instansi Terdekat'"></h2>
                                <p class="text-[0.74rem] text-[#4B5563]" x-text="offices.length + ' instansi ditemukan di ' + (selectedCity === 'Semua' ? 'Indonesia' : selectedCity)"></p>
                            </div>
                            <button
                                type="button"
                                @click="sidebarFilterOpen = !sidebarFilterOpen"
                                :class="sidebarFilterOpen || hasActiveFilters() ? 'border-[#0B5338] bg-[#E8F5EF] text-[#0B5338]' : 'border-[#DCE7E1] bg-white text-[#111827] hover:bg-gray-50'"
                                class="inline-flex min-h-[36px] items-center gap-1.5 rounded-xl border px-3 py-1 text-[0.8rem] font-semibold transition-colors"
                            >
                                <i data-lucide="sliders-horizontal" class="h-3.5 w-3.5"></i>
                                <span>Filter</span>
                            </button>
                        </div>

                        <!-- Structured Filter Panel (Kota, Layanan, Jarak, Status, Urutkan + Hapus Filter) -->
                        <div x-show="sidebarFilterOpen" x-cloak class="mb-3 space-y-3 rounded-2xl border border-[#DCE7E1] bg-[#F8FBF9] p-3">
                            <div class="grid grid-cols-2 gap-2">
                                <div>
                                    <label for="filter-sort" class="block text-[0.72rem] font-semibold text-[#4B5563]">Urutkan</label>
                                    <select id="filter-sort" x-model="sortBy" @change="runSearch()" class="mt-1 w-full rounded-lg border border-[#DCE7E1] bg-white px-2.5 py-1.5 text-[0.8rem] font-medium text-[#111827]">
                                        <option value="relevant">Paling relevan</option>
                                        <option value="nearest">Terdekat</option>
                                        <option value="clean_rate">Skor bersih tertinggi</option>
                                        <option value="name">Alfabetis (A–Z)</option>
                                    </select>
                                </div>
                                <div>
                                    <label for="filter-distance" class="block text-[0.72rem] font-semibold text-[#4B5563]">Radius jarak</label>
                                    <select id="filter-distance" x-model="maxDistance" @change="runSearch()" class="mt-1 w-full rounded-lg border border-[#DCE7E1] bg-white px-2.5 py-1.5 text-[0.8rem] font-medium text-[#111827]">
                                        <option value="">Semua jarak</option>
                                        <option value="5">Maks. 5 km</option>
                                        <option value="10">Maks. 10 km</option>
                                        <option value="25">Maks. 25 km</option>
                                    </select>
                                </div>
                            </div>

                            <div>
                                <p class="mb-1.5 text-[0.72rem] font-semibold text-[#4B5563]">Status Integritas</p>
                                <div class="flex flex-wrap gap-1.5">
                                    <button type="button" @click="radarFilter = 'all'; runSearch()" :class="radarFilter === 'all' ? 'bg-[#111827] text-white' : 'bg-white text-[#111827] border border-[#DCE7E1]'" class="rounded-full px-2.5 py-1 text-[0.74rem] font-semibold">Semua</button>
                                    <button type="button" @click="radarFilter = 'green'; runSearch()" :class="radarFilter === 'green' ? 'bg-[#0B5338] text-white' : 'bg-white text-[#0B5338] border border-[#DCE7E1]'" class="rounded-full px-2.5 py-1 text-[0.74rem] font-semibold">Aman</button>
                                    <button type="button" @click="radarFilter = 'yellow'; runSearch()" :class="radarFilter === 'yellow' ? 'bg-amber-500 text-white' : 'bg-white text-amber-800 border border-[#DCE7E1]'" class="rounded-full px-2.5 py-1 text-[0.74rem] font-semibold">Waspada</button>
                                    <button type="button" @click="radarFilter = 'red'; runSearch()" :class="radarFilter === 'red' ? 'bg-red-600 text-white' : 'bg-white text-red-700 border border-[#DCE7E1]'" class="rounded-full px-2.5 py-1 text-[0.74rem] font-semibold">Ada Laporan</button>
                                    <button type="button" @click="radarFilter = 'black'; runSearch()" :class="radarFilter === 'black' ? 'bg-[#111827] text-white' : 'bg-white text-[#111827] border border-[#DCE7E1]'" class="rounded-full px-2.5 py-1 text-[0.74rem] font-semibold">Berisiko Tinggi</button>
                                </div>
                            </div>

                            <div x-show="hasActiveFilters()" class="flex items-center justify-end border-t border-[#DCE7E1] pt-2">
                                <button type="button" @click="resetFilters()" class="text-[0.78rem] font-bold text-[#0B5338] hover:underline">
                                    Hapus semua filter
                                </button>
                            </div>
                        </div>

                        <!-- GPS Notice (Honest reason: Permission Denied vs Desktop/OS Location Off) -->
                        <div x-show="gpsDenied" x-cloak class="mb-3 rounded-xl border border-amber-200 bg-amber-50 p-3 text-[0.78rem] text-amber-950">
                            <p class="font-bold" x-text="gpsNoticeTitle || 'Izin lokasi tidak aktif'"></p>
                            <p class="mt-0.5 leading-snug" x-text="gpsNoticeDetail || 'Anda tetap bisa mencari instansi dengan memilih kota secara manual di atas peta.'"></p>
                        </div>

                        <!-- Loading Skeleton State -->
                        <div x-show="loading" x-cloak>
                            <x-peta.place-skeleton :count="3" />
                        </div>

                        <!-- Network Error State with Retry -->
                        <div x-show="!loading && searchError" x-cloak class="rounded-2xl border border-red-200 bg-red-50 p-4 text-center">
                            <i data-lucide="wifi-off" class="mx-auto h-6 w-6 text-red-600"></i>
                            <p class="mt-2 text-[0.875rem] font-bold text-red-900" x-text="searchError"></p>
                            <button type="button" @click="runSearch()" class="mt-3 min-h-[40px] rounded-xl bg-[#0B5338] px-4 py-2 text-[0.8125rem] font-semibold text-white">
                                Coba lagi
                            </button>
                        </div>

                        <!-- Helpful Empty State -->
                        <div x-show="!loading && !searchError && offices.length === 0" x-cloak class="rounded-2xl border border-dashed border-[#C7D9D0] bg-[#F8FBF9] p-5 text-center">
                            <p class="text-[0.875rem] font-bold text-[#111827]">Tidak ada instansi yang sesuai</p>
                            <p class="mt-1 text-[0.78rem] text-[#4B5563]">Coba hapus filter, perluas radius jarak, atau pilih kota lain seperti Purwokerto atau Semarang.</p>
                            <div class="mt-3 flex flex-wrap justify-center gap-2">
                                <button type="button" @click="resetFilters()" class="min-h-[40px] rounded-xl bg-[#0B5338] px-3.5 py-2 text-[0.8rem] font-semibold text-white">
                                    Hapus filter
                                </button>
                                <button type="button" @click="selectedCity = 'Semua'; onCityChange()" class="min-h-[40px] rounded-xl border border-[#DCE7E1] bg-white px-3.5 py-2 text-[0.8rem] font-semibold text-[#111827]">
                                    Cari di Semua Kota
                                </button>
                            </div>
                        </div>

                        <!-- Institution Photo Cards (matching Reference Screenshot!) -->
                        <div x-show="!loading && !searchError && offices.length > 0" class="space-y-2.5">
                            <template x-for="office in visibleOffices()" :key="'desk-' + office.id">
                                <button
                                    type="button"
                                    @click="focusOffice(office)"
                                    :class="selectedOffice?.id === office.id ? 'border-[#0E6245] bg-[#F2FAF6] ring-1 ring-[#0E6245]/30 shadow-xs' : 'border-[#E2ECE7] bg-white hover:border-[#0E6245]/40 hover:bg-[#FAFDFB]'"
                                    class="flex min-h-[82px] w-full items-center gap-3 rounded-2xl border p-2.5 text-left transition-all"
                                >
                                    <!-- Thumbnail Foto Lokasi (with honest fallback) -->
                                    <div class="relative h-16 w-20 shrink-0 overflow-hidden rounded-xl bg-[#EDF5F0]">
                                        <template x-if="officePhotoUrl(office) && !brokenPhotoIds[office.id]">
                                            <img
                                                :src="officePhotoUrl(office)"
                                                :alt="office.name"
                                                x-on:error="markPhotoBroken(office.id, office)"
                                                loading="lazy"
                                                class="h-full w-full object-cover"
                                            >
                                        </template>
                                        <template x-if="!officePhotoUrl(office) || brokenPhotoIds[office.id]">
                                            <div class="flex h-full w-full items-center justify-center" :class="officeIconBoxClass(office.type)">
                                                <i :data-lucide="officeIconName(office.type)" class="h-5 w-5"></i>
                                            </div>
                                        </template>
                                    </div>

                                    <!-- Office Details -->
                                    <div class="min-w-0 flex-1">
                                        <p class="truncate text-[0.875rem] font-bold text-[#0F172A]" x-text="office.name"></p>
                                        <div class="mt-1 flex flex-wrap items-center gap-1.5">
                                            <span
                                                class="inline-flex items-center gap-1 rounded-full px-2 py-0.5 text-[0.7rem] font-bold"
                                                :class="statusBadgeClass(office.radar_level, office.has_sufficient_data)"
                                            >
                                                <i :data-lucide="statusIconName(office.radar_level, office.has_sufficient_data)" class="h-3 w-3"></i>
                                                <span x-text="office.has_sufficient_data !== false ? (shortRadarLabel(office.radar_level) + ' · ' + office.clean_rate + '%') : 'Belum Cukup Data'"></span>
                                            </span>
                                        </div>
                                        <div class="mt-1.5 flex items-center gap-2 text-[0.74rem] text-[#4B5563]">
                                            <span class="font-mono-num inline-flex items-center gap-1 font-semibold text-[#111827]">
                                                <i data-lucide="map-pin" class="h-3 w-3 text-[#0E6245]"></i>
                                                <span x-text="formatKm(office.distance_km)"></span>
                                            </span>
                                            <span class="truncate text-[#0E6245]" x-text="office.opening_hours ? office.opening_hours.split(',')[1] || office.opening_hours : 'Konfirmasi jam'"></span>
                                        </div>
                                    </div>

                                    <i data-lucide="chevron-right" class="h-4 w-4 shrink-0 text-[#9CA3AF]"></i>
                                </button>
                            </template>
                        </div>

                        <button
                            x-show="!loading && offices.length > 5"
                            type="button"
                            @click="showAllOffices = !showAllOffices"
                            class="mt-3 flex min-h-[42px] w-full items-center justify-center rounded-xl border border-[#C7D9D0] bg-[#F7FCFA] px-4 py-2 text-[0.8125rem] font-semibold text-[#0B5338] transition-colors hover:bg-[#E8F5EF]"
                            x-text="showAllOffices ? 'Tampilkan lebih ringkas' : 'Lihat semua instansi (' + offices.length + ')'"
                        ></button>
                    </div>
                </div>

                <!-- 5. Sticky Bottom Help Card (matching Reference Screenshot!) -->
                <div class="shrink-0 border-t border-[#DCE7E1] bg-[#F2FAF6] px-4 py-3">
                    <div class="flex items-center justify-between gap-3">
                        <div class="flex min-w-0 items-center gap-2.5">
                            <x-bento-icon name="headphones" size="md" tone="emerald" animate="float" />
                            <div class="min-w-0">
                                <p class="text-[0.84rem] font-bold text-[#0F172A]">Butuh Bantuan?</p>
                                <p class="truncate text-[0.74rem] text-[#4B5563]">Tanya Saka AI atau Live Chat CS</p>
                            </div>
                        </div>
                        <button
                            type="button"
                            @click="$dispatch('open-sakpintu-chat')"
                            class="inline-flex min-h-[40px] shrink-0 items-center justify-center rounded-full bg-[#0B5338] px-4 py-2 text-[0.78rem] font-bold text-white shadow-xs transition-colors hover:bg-[#0E6245]"
                        >
                            Chat Sekarang
                        </button>
                    </div>
                </div>
            </aside>

            <!-- ================================================================= -->
            <!-- RIGHT AREA: INTERACTIVE MAP CANVAS + CONTROLS + DUAL DETAIL CARD  -->
            <!-- ================================================================= -->
            <div :class="(navPanelOpen || mapMode === '3d') ? 'flex-1 min-h-0' : 'shrink-0'" class="relative flex min-w-0 flex-col lg:h-full lg:flex-1">

                <!-- Interactive Map Canvas Area (Expands full-bleed in 3D or Mobile Navigation!) -->
                <div
                    :class="(navPanelOpen || mapMode === '3d') ? 'flex-1 min-h-[260px]' : (mobileSheetSnap === 'collapsed' ? 'flex-none h-[54dvh] min-h-[240px]' : (mobileSheetSnap === 'expanded' ? 'flex-none h-[16dvh] min-h-[112px]' : 'flex-none h-[35dvh] min-h-[196px]'))"
                    class="relative w-full overflow-hidden bg-[#EEF3F0] transition-[height] duration-250 ease-out lg:h-full lg:min-h-0 lg:flex-1"
                >
                    <!-- Leaflet 2D Map -->
                    <div
                        id="sakpintu-map"
                        x-show="mapMode !== '3d'"
                        class="absolute inset-0 z-0 h-full w-full"
                    ></div>

                    <!-- MapLibre 3D Map -->
                    <div
                        x-ref="map3dContainer"
                        x-show="mapMode === '3d'"
                        x-cloak
                        class="absolute inset-0 z-0 h-full w-full bg-[#E6F1EC]"
                    ></div>

                    <!-- Live Feedback Toast -->
                    @if (session('auth_success'))
                        <div class="pointer-events-none absolute inset-x-4 top-16 z-[475] flex justify-center">
                            <div class="pointer-events-auto rounded-xl border border-emerald-200 bg-emerald-50/95 px-4 py-2 text-[0.8125rem] font-semibold text-emerald-900 shadow-lg backdrop-blur-md">
                                {{ session('auth_success') }}
                            </div>
                        </div>
                    @endif

                    <div
                        x-show="pulseToast"
                        x-cloak
                        x-transition.opacity.duration.150ms
                        role="status"
                        aria-live="polite"
                        class="pointer-events-none absolute inset-x-4 top-16 z-[475] flex justify-center"
                    >
                        <div
                            class="pointer-events-auto max-w-md rounded-xl border px-4 py-2 text-[0.8125rem] font-semibold shadow-lg backdrop-blur-md"
                            :class="pulseToast?.kind === 'error' ? 'border-red-200 bg-red-50/95 text-red-900' : 'border-emerald-200 bg-emerald-50/95 text-emerald-900'"
                            x-text="pulseToast?.message"
                        ></div>
                    </div>

                    <!-- ========================================================= -->
                    <!-- FLOATING TOP MAP CONTROLS BAR (2D Mode Only!)             -->
                    <!-- ========================================================= -->
                    <div x-show="mapMode !== '3d'" class="pointer-events-none absolute inset-x-3 top-3 z-[440] flex flex-col gap-2 lg:inset-x-4 lg:top-4">
                        <!-- Desktop Top Controls Row -->
                        <div class="hidden flex-wrap items-center justify-between gap-2 lg:flex">
                            <!-- Top-Left: GPS Saya, Kota Dropdown, Lapor Pungli -->
                            <div class="pointer-events-auto flex items-center gap-2">
                                <button
                                    type="button"
                                    @click="locateUser()"
                                    data-ai-guide="peta-gps-button"
                                    title="Gunakan lokasi GPS Anda untuk menghitung jarak dan rute akurat"
                                    :class="gpsActive ? 'border-[#0B5338] bg-[#0B5338] text-white' : 'border-[#DCE7E1] bg-white/95 text-[#111827] hover:border-[#0E6245] hover:text-[#0B5338]'"
                                    class="inline-flex min-h-[42px] items-center gap-1.5 rounded-xl border px-3.5 py-2 text-[0.8125rem] font-semibold shadow-sm backdrop-blur-md transition-colors"
                                >
                                    <i data-lucide="crosshair" class="h-4 w-4" :class="gpsLoading ? 'animate-spin' : ''"></i>
                                    <span x-text="gpsLoading ? 'Mencari GPS...' : 'GPS Saya'"></span>
                                </button>

                                <!-- City Selector -->
                                <div x-data="{ mapCityOpen: false }" class="relative">
                                    <button
                                        type="button"
                                        @click="mapCityOpen = !mapCityOpen"
                                        aria-label="Pilih kota atau kabupaten"
                                        class="inline-flex min-h-[42px] items-center gap-2 rounded-xl border border-[#DCE7E1] bg-white/95 px-3.5 py-2 text-[0.8125rem] font-semibold text-[#111827] shadow-sm backdrop-blur-md hover:border-[#0E6245]"
                                    >
                                        <span x-text="selectedCity === 'Semua' ? 'Semua Kota' : selectedCity"></span>
                                        <i data-lucide="chevron-down" class="h-4 w-4 text-[#6B7280]"></i>
                                    </button>
                                    <div
                                        x-show="mapCityOpen"
                                        x-cloak
                                        @click.outside="mapCityOpen = false"
                                        class="absolute left-0 z-50 mt-1.5 max-h-72 w-48 overflow-y-auto rounded-2xl border border-[#DCE7E1] bg-white p-1.5 shadow-xl"
                                    >
                                        <button type="button" @click="selectedCity = 'Semua'; mapCityOpen = false; onCityChange()" :class="selectedCity === 'Semua' ? 'bg-[#E8F5EF] font-bold text-[#0B5338]' : 'text-[#111827] hover:bg-gray-50'" class="block w-full rounded-xl px-3 py-2 text-left text-[0.8125rem]">Semua Kota</button>
                                        <template x-for="c in cities" :key="'mapc-' + c">
                                            <button type="button" @click="selectedCity = c; mapCityOpen = false; onCityChange()" :class="selectedCity === c ? 'bg-[#E8F5EF] font-bold text-[#0B5338]' : 'text-[#111827] hover:bg-gray-50'" class="block w-full rounded-xl px-3 py-2 text-left text-[0.8125rem]" x-text="c"></button>
                                        </template>
                                    </div>
                                </div>

                                <a
                                    href="{{ route('portal.warga.create') }}"
                                    data-ai-guide="peta-lapor-button"
                                    class="inline-flex min-h-[42px] items-center gap-1.5 rounded-xl bg-[#0B5338] px-4 py-2 text-[0.8125rem] font-semibold text-white shadow-sm transition-colors hover:bg-[#0E6245]"
                                >
                                    <i data-lucide="shield-alert" class="h-4 w-4"></i>
                                    <span>Lapor Pungli</span>
                                </a>
                            </div>

                            <!-- Top-Right: Peta | Satelit | 3D Switch + Legenda + Fullscreen (Matching Reference!) -->
                            <div class="pointer-events-auto flex items-center gap-2">
                                <!-- Segmented Layer Switch -->
                                <div data-ai-guide="peta-layer-button" class="inline-flex items-center rounded-full border border-[#DCE7E1] bg-white/95 p-1 shadow-sm backdrop-blur-md">
                                    <button type="button" @click="setMapMode('default')" :class="mapMode === 'default' ? 'bg-[#0B5338] text-white shadow-xs' : 'text-[#374151] hover:text-[#111827]'" class="min-h-[32px] rounded-full px-3.5 py-1 text-[0.78rem] font-bold transition-colors">Peta</button>
                                    <button type="button" @click="setMapMode('satellite')" :class="mapMode === 'satellite' ? 'bg-[#0B5338] text-white shadow-xs' : 'text-[#374151] hover:text-[#111827]'" class="min-h-[32px] rounded-full px-3.5 py-1 text-[0.78rem] font-bold transition-colors">Satelit</button>
                                    <button type="button" @click="open3DModePicker()" :class="mapMode === '3d' ? 'bg-[#0B5338] text-white shadow-xs' : 'text-[#374151] hover:text-[#111827]'" class="min-h-[32px] rounded-full px-3 py-1 text-[0.78rem] font-bold transition-colors">3D</button>
                                </div>

                                <!-- Legend Toggle -->
                                <div class="relative">
                                    <button
                                        type="button"
                                        @click="legendOpen = !legendOpen"
                                        :aria-expanded="legendOpen.toString()"
                                        class="inline-flex min-h-[40px] items-center gap-1.5 rounded-xl border border-[#DCE7E1] bg-white/95 px-3 py-2 text-[0.78rem] font-semibold text-[#111827] shadow-sm backdrop-blur-md hover:border-[#0E6245]"
                                    >
                                        <i data-lucide="info" class="h-4 w-4 text-[#0B5338]"></i>
                                        <span>Legenda</span>
                                    </button>
                                    <div x-show="legendOpen" x-cloak @click.outside="legendOpen = false" class="absolute right-0 z-50 mt-2 w-80">
                                        <x-peta.status-legend />
                                    </div>
                                </div>

                                <!-- Fullscreen Button -->
                                <button
                                    type="button"
                                    @click="toggleFullscreen()"
                                    :aria-label="isFullscreen ? 'Keluar layar penuh' : 'Tampilkan peta layar penuh'"
                                    class="flex h-10 w-10 items-center justify-center rounded-xl border border-[#DCE7E1] bg-white/95 text-[#111827] shadow-sm backdrop-blur-md hover:border-[#0E6245]"
                                >
                                    <i :data-lucide="isFullscreen ? 'minimize-2' : 'maximize-2'" class="h-4 w-4"></i>
                                </button>
                            </div>
                        </div>

                        <!-- Desktop Floating Active Route Chip (Top-Right under Peta|Satelit, matching Reference!) -->
                        <div x-show="selectedOffice && routeOptions.length > 0" x-cloak class="hidden justify-end lg:flex">
                            <div class="pointer-events-auto flex w-72 items-start justify-between gap-2.5 rounded-2xl border border-[#DCE7E1] bg-white/98 p-3 shadow-lg backdrop-blur-md">
                                <div class="min-w-0 space-y-1.5 text-[0.78rem]">
                                    <div class="flex items-center gap-2 text-[#0B5338]">
                                        <span class="h-2.5 w-2.5 shrink-0 rounded-full bg-[#0B5338]"></span>
                                        <span class="truncate font-semibold" x-text="gpsActive ? 'Lokasi Anda (GPS)' : ('Pusat Kota ' + selectedCity)"></span>
                                    </div>
                                    <div class="flex items-center gap-2 text-[#111827]">
                                        <span class="h-2.5 w-2.5 shrink-0 rounded-full border-2 border-[#111827] bg-white"></span>
                                        <span class="truncate font-bold" x-text="selectedOffice?.name"></span>
                                    </div>
                                    <p class="font-mono-num text-[0.74rem] font-semibold text-[#0E6245]" x-text="activeRouteSummaryText()"></p>
                                </div>
                                <button type="button" @click="closeNavigationBoard()" aria-label="Hapus rute" class="flex h-7 w-7 shrink-0 items-center justify-center rounded-lg text-[#6B7280] hover:bg-gray-100 hover:text-[#111827]">
                                    <i data-lucide="x" class="h-4 w-4"></i>
                                </button>
                            </div>
                        </div>

                        <!-- Mobile Compact Filter + Legend Strip over Map (Hidden during Active Navigation!) -->
                        <div x-show="!navPanelOpen" class="scrollbar-none pointer-events-auto mr-14 flex items-center gap-1.5 overflow-x-auto pb-0.5 lg:hidden">
                            <button type="button" @click="radarFilter = 'all'; runSearch()" :class="radarFilter === 'all' ? 'bg-[#111827] text-white border-[#111827]' : 'bg-white/95 text-[#111827] border-[#DCE7E1]'" class="min-h-[34px] shrink-0 rounded-full border px-3 py-1 text-[0.74rem] font-semibold shadow-xs">Semua</button>
                            <button type="button" @click="radarFilter = 'green'; runSearch()" :class="radarFilter === 'green' ? 'bg-[#0B5338] text-white border-[#0B5338]' : 'bg-white/95 text-[#0B5338] border-[#DCE7E1]'" class="inline-flex min-h-[34px] shrink-0 items-center gap-1 rounded-full border px-3 py-1 text-[0.74rem] font-semibold shadow-xs"><span class="h-2 w-2 rounded-full bg-emerald-500"></span>Aman</button>
                            <button type="button" @click="radarFilter = 'yellow'; runSearch()" :class="radarFilter === 'yellow' ? 'bg-amber-500 text-white border-amber-500' : 'bg-white/95 text-amber-800 border-[#DCE7E1]'" class="inline-flex min-h-[34px] shrink-0 items-center gap-1 rounded-full border px-3 py-1 text-[0.74rem] font-semibold shadow-xs"><span class="h-2 w-2 rounded-full bg-amber-400"></span>Waspada</button>
                            <button type="button" @click="radarFilter = 'red'; runSearch()" :class="radarFilter === 'red' ? 'bg-red-600 text-white border-red-600' : 'bg-white/95 text-red-700 border-[#DCE7E1]'" class="inline-flex min-h-[34px] shrink-0 items-center gap-1 rounded-full border px-3 py-1 text-[0.74rem] font-semibold shadow-xs"><span class="h-2 w-2 rounded-full bg-red-500"></span>Ada Laporan</button>
                            <button type="button" @click="legendOpen = !legendOpen" class="inline-flex min-h-[34px] shrink-0 items-center gap-1 rounded-full border border-[#DCE7E1] bg-white/95 px-2.5 py-1 text-[0.74rem] font-semibold text-[#111827] shadow-xs">
                                <i data-lucide="info" class="h-3.5 w-3.5 text-[#0B5338]"></i>
                                <span>Info</span>
                            </button>
                        </div>
                    </div>

                    <!-- Mobile Legend Popover (2D Mode Only) -->
                    <div x-show="legendOpen && mapMode !== '3d'" x-cloak @click.outside="legendOpen = false" class="absolute inset-x-3 top-14 z-[460] lg:hidden">
                        <x-peta.status-legend />
                    </div>

                    <!-- ========================================================= -->
                    <!-- LUXURY MINIMAL 3D STAGE UI (Matches Screenshot 2 Exactly!)-->
                    <!-- ========================================================= -->
                    <div
                        x-show="mapMode === '3d'"
                        x-cloak
                        class="pointer-events-none absolute inset-0 z-[455]"
                    >
                        <!-- 1. TOP BAR: Minimal Back/Office Left + SINGLE Centered Liquid-Glass Pill + Minimal 2D/3D Right -->
                        <div class="absolute inset-x-3 top-3 flex items-center justify-between gap-2 lg:inset-x-5 lg:top-4">
                            <!-- Top-Left: Back to 2D List + Compact Destination Switcher -->
                            <div class="pointer-events-auto flex items-center gap-1.5">
                                <button
                                    type="button"
                                    @click="setMapMode('default')"
                                    class="sakpintu-dock-glass inline-flex h-9 items-center gap-1.5 rounded-full border border-[#DCE7E1]/90 px-3 text-[0.76rem] font-bold text-[#0F172A] transition-colors hover:border-[#0B5338] hover:text-[#0B5338]"
                                >
                                    <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"/></svg>
                                    <span>Daftar</span>
                                </button>

                                <!-- Compact 3D Global Destination Picker (Desktop Top-Left, All 95 Indonesia Locations) -->
                                <div x-data="{ destOpen: false, destFilter: '' }" class="relative hidden lg:block">
                                    <button
                                        type="button"
                                        @click="destOpen = !destOpen"
                                        class="sakpintu-dock-glass inline-flex h-9 max-w-[230px] items-center gap-1.5 rounded-full border border-[#DCE7E1]/90 px-3 text-[0.75rem] font-semibold text-[#111827] hover:border-[#0B5338]"
                                    >
                                        <span class="h-2 w-2 shrink-0 rounded-full bg-[#10B981]"></span>
                                        <span class="truncate" x-text="selectedOffice?.name || selectedCity"></span>
                                        <svg class="h-3.5 w-3.5 shrink-0 text-[#6B7280]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
                                    </button>
                                    <div
                                        x-show="destOpen"
                                        x-cloak
                                        @click.outside="destOpen = false"
                                        class="absolute left-0 z-50 mt-2 w-[300px] max-w-[calc(100vw-24px)] overflow-hidden rounded-2xl border border-[#DCE7E1] bg-white/98 shadow-xl backdrop-blur-md sm:w-80"
                                    >
                                        <div class="border-b border-[#E5EDE8] bg-[#F6FAF8] p-2">
                                            <input
                                                type="search"
                                                x-model="destFilter"
                                                placeholder="Cari kota / instansi seluruh Indonesia..."
                                                class="w-full rounded-xl border border-[#DCE7E1] bg-white px-3 py-1.5 text-[0.76rem] font-medium text-[#111827] placeholder:text-[#6B7280]"
                                            >
                                            <p class="mt-1.5 px-1 text-[0.65rem] font-bold tracking-wide text-[#0B5338] uppercase" x-text="filtered3DDestinations(destFilter).length + ' Lokasi Siap Live 3D (19 Kota Indonesia)'"></p>
                                        </div>
                                        <div class="max-h-72 overflow-y-auto p-1.5">
                                            <template x-for="o in filtered3DDestinations(destFilter)" :key="'3d-dest-' + o.id">
                                                <button
                                                    type="button"
                                                    @click="destOpen = false; destFilter = ''; select3DDestination(o)"
                                                    :class="selectedOffice?.id === o.id ? 'bg-[#E8F5EF] font-bold text-[#0B5338]' : 'text-[#111827] hover:bg-gray-50'"
                                                    class="flex w-full items-center justify-between gap-2 rounded-xl px-2.5 py-2 text-left text-[0.76rem]"
                                                >
                                                    <div class="min-w-0">
                                                        <p class="truncate font-semibold" x-text="o.name"></p>
                                                        <p class="truncate text-[0.66rem] text-[#6B7280]" x-text="o.city + ' · ' + (o.category_label || '')"></p>
                                                    </div>
                                                    <span class="shrink-0 rounded-md bg-[#F3F4F6] px-1.5 py-0.5 text-[0.65rem] font-bold text-[#374151]" x-text="o.city"></span>
                                                </button>
                                            </template>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- TOP-CENTER: SINGLE ULTRA-CLEAN SCREENSHOT-2 LIQUID-GLASS PILL! -->
                            <div class="sakpintu-dock-glass pointer-events-auto hidden items-center gap-1.5 rounded-full border border-white/80 px-2 py-1.5 text-[0.78rem] font-bold shadow-[0_14px_34px_-10px_rgba(11,83,56,0.24)] lg:flex">
                                <!-- Group 1: Vehicle Mode (Motor | Mobil | Jalan) with Crisp True Icons -->
                                <div class="flex items-center gap-0.5">
                                    <button
                                        type="button"
                                        @click="set3DVehicleAndRide('motor')"
                                        :class="travelMode === 'motor' ? 'bg-[#0B5338] text-white shadow-xs' : 'text-[#374151] hover:bg-[#EEF5F1]'"
                                        class="inline-flex h-8 items-center gap-1.5 rounded-full px-3 transition-colors"
                                    >
                                        <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="5.5" cy="17.5" r="2.8"/><circle cx="18.5" cy="17.5" r="2.8"/><path d="M5.5 14.7H12l2.6-5.2h3.1l1.8 5.2"/><path d="M13.5 6.5h3.2l1 3"/><path d="M8.5 11.5h4.2"/></svg>
                                        <span>Motor</span>
                                    </button>
                                    <button
                                        type="button"
                                        @click="set3DVehicleAndRide('mobil')"
                                        :class="travelMode === 'mobil' ? 'bg-[#0B5338] text-white shadow-xs' : 'text-[#374151] hover:bg-[#EEF5F1]'"
                                        class="inline-flex h-8 items-center gap-1.5 rounded-full px-3 transition-colors"
                                    >
                                        <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M19 17h2c.6 0 1-.4 1-1v-3c0-.9-.7-1.7-1.5-1.9L18 10l-2-4H8L6 10l-2.5 1.1C2.7 11.3 2 12.1 2 13v3c0 .6.4 1 1 1h2"/><circle cx="7" cy="17" r="2"/><circle cx="17" cy="17" r="2"/><path d="M9 17h6"/></svg>
                                        <span>Mobil</span>
                                    </button>
                                    <button
                                        type="button"
                                        @click="set3DVehicleAndRide('jalan')"
                                        :class="travelMode === 'jalan' ? 'bg-[#0B5338] text-white shadow-xs' : 'text-[#374151] hover:bg-[#EEF5F1]'"
                                        class="inline-flex h-8 items-center gap-1.5 rounded-full px-3 transition-colors"
                                    >
                                        <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="13" cy="5" r="2"/><path d="m10 22 2-6 3 2v4"/><path d="m14 14-2-4-4 2"/><path d="m15 11 3 1"/></svg>
                                        <span>Jalan</span>
                                    </button>
                                </div>

                                <span class="h-5 w-px bg-[#DCE7E1]"></span>

                                <!-- Group 2: Camera Mode (Chase-Cam | Drone | Orbit) -->
                                <div class="flex items-center gap-0.5">
                                    <button
                                        type="button"
                                        @click="set3DCameraMode('chase')"
                                        :class="map3dCameraMode === 'chase' ? 'bg-[#0B5338] text-white shadow-xs' : 'text-[#374151] hover:bg-[#EEF5F1]'"
                                        class="inline-flex h-8 items-center rounded-full px-3 transition-colors"
                                    >Chase-Cam</button>
                                    <button
                                        type="button"
                                        @click="set3DCameraMode('drone')"
                                        :class="map3dCameraMode === 'drone' ? 'bg-[#0B5338] text-white shadow-xs' : 'text-[#374151] hover:bg-[#EEF5F1]'"
                                        class="inline-flex h-8 items-center rounded-full px-3 transition-colors"
                                    >Drone</button>
                                    <button
                                        type="button"
                                        @click="set3DCameraMode('orbit')"
                                        :class="map3dCameraMode === 'orbit' ? 'bg-[#0B5338] text-white shadow-xs' : 'text-[#374151] hover:bg-[#EEF5F1]'"
                                        class="inline-flex h-8 items-center rounded-full px-3 transition-colors"
                                    >Orbit</button>
                                </div>

                                <span class="h-5 w-px bg-[#DCE7E1]"></span>

                                <!-- Group 3: Clean ETA Badge + Compact Play/Pause -->
                                <div class="flex items-center gap-1.5 pr-1 pl-1">
                                    <span class="font-mono-num text-[0.78rem] font-extrabold text-[#0B5338]" x-text="compact3DEtaText()"></span>
                                    <button
                                        type="button"
                                        @click="launch3DRideSimulation(arrivalCardOpen)"
                                        :aria-label="liveNav.simulating ? 'Jeda perjalanan 3D' : 'Putar perjalanan 3D'"
                                        :title="liveNav.simulating ? 'Jeda' : 'Putar ulang 3D'"
                                        class="flex h-7 w-7 items-center justify-center rounded-full bg-[#E8F5EF] text-[#0B5338] transition-colors hover:bg-[#0B5338] hover:text-white"
                                    >
                                        <svg x-show="!liveNav.simulating" class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="currentColor"><polygon points="6 4 20 12 6 20 6 4"/></svg>
                                        <svg x-show="liveNav.simulating" x-cloak class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="currentColor"><rect x="6" y="4" width="4" height="16" rx="1"/><rect x="14" y="4" width="4" height="16" rx="1"/></svg>
                                    </button>
                                </div>
                            </div>

                            <!-- MOBILE TOP-CENTER ETA PILL (Matches Screenshot 2 iPhone!) -->
                            <div class="sakpintu-dock-glass pointer-events-auto flex items-center gap-1.5 rounded-full border border-white/80 px-3 py-1.5 text-[0.75rem] font-extrabold text-[#0B5338] shadow-md lg:hidden">
                                <span class="font-mono-num" x-text="compact3DEtaText()"></span>
                                <button
                                    type="button"
                                    @click="launch3DRideSimulation(arrivalCardOpen)"
                                    :aria-label="liveNav.simulating ? 'Jeda perjalanan 3D' : 'Putar perjalanan 3D'"
                                    class="flex h-6 w-6 items-center justify-center rounded-full bg-[#0B5338] text-white"
                                >
                                    <svg x-show="!liveNav.simulating" class="h-3 w-3" viewBox="0 0 24 24" fill="currentColor"><polygon points="6 4 20 12 6 20 6 4"/></svg>
                                    <svg x-show="liveNav.simulating" x-cloak class="h-3 w-3" viewBox="0 0 24 24" fill="currentColor"><rect x="6" y="4" width="4" height="16" rx="1"/><rect x="14" y="4" width="4" height="16" rx="1"/></svg>
                                </button>
                            </div>

                            <!-- Top-Right: Minimal Layer Switch (Desktop) + Dual 3D Engine Switch + Discreet Atmosphere Toggle -->
                            <div class="pointer-events-auto flex items-center gap-1.5">
                                <div class="sakpintu-dock-glass hidden items-center rounded-full border border-[#DCE7E1]/90 p-1 sm:inline-flex" title="Pilih Mode Tampilan 3D">
                                    <button
                                        type="button"
                                        @click="switch3DVariant('real')"
                                        :class="map3dVariant === 'real' ? 'bg-[#0B5338] text-white shadow-xs' : 'text-[#374151] hover:text-[#0B5338]'"
                                        class="min-h-[28px] rounded-full px-2.5 py-0.5 text-[0.72rem] font-bold transition-colors"
                                    >Real GPS</button>
                                    <button
                                        type="button"
                                        @click="switch3DVariant('diorama')"
                                        :class="map3dVariant === 'diorama' ? 'bg-[#0B5338] text-white shadow-xs' : 'text-[#374151] hover:text-[#0B5338]'"
                                        class="min-h-[28px] rounded-full px-2.5 py-0.5 text-[0.72rem] font-bold transition-colors"
                                    >Ilustrasi</button>
                                </div>

                                <button
                                    type="button"
                                    @click="cycle3DTheme()"
                                    :title="'Ubah suasana: ' + (map3dTheme === 'day' ? 'Siang' : (map3dTheme === 'sunset' ? 'Senja' : 'Malam'))"
                                    aria-label="Ubah suasana siang, senja, atau malam"
                                    class="sakpintu-dock-glass flex h-9 w-9 items-center justify-center rounded-full border border-[#DCE7E1]/90 text-[#0B5338] transition-colors hover:border-[#0B5338]"
                                >
                                    <svg x-show="map3dTheme === 'day'" class="h-4 w-4 text-amber-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="4"/><path d="M12 2v2"/><path d="M12 20v2"/><path d="m4.93 4.93 1.41 1.41"/><path d="m17.66 17.66 1.41 1.41"/><path d="M2 12h2"/><path d="M20 12h2"/><path d="m6.34 17.66-1.41 1.41"/><path d="m19.07 4.93-1.41 1.41"/></svg>
                                    <svg x-show="map3dTheme === 'sunset'" x-cloak class="h-4 w-4 text-orange-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 10V2"/><path d="m4.93 10.93 1.41 1.41"/><path d="M2 18h2"/><path d="M20 18h2"/><path d="m19.07 10.93-1.41 1.41"/><path d="M22 22H2"/><path d="m8 6 4-4 4 4"/><path d="M16 18a4 4 0 0 0-8 0"/></svg>
                                    <svg x-show="map3dTheme === 'night'" x-cloak class="h-4 w-4 text-indigo-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3a6 6 0 0 0 9 9 9 9 0 1 1-9-9Z"/></svg>
                                </button>

                                <div class="sakpintu-dock-glass hidden items-center rounded-full border border-[#DCE7E1]/90 p-1 lg:inline-flex">
                                    <button type="button" @click="setMapMode('default')" class="min-h-[30px] rounded-full px-3 py-0.5 text-[0.76rem] font-bold text-[#374151] hover:text-[#111827]">Peta</button>
                                    <button type="button" @click="setMapMode('satellite')" class="min-h-[30px] rounded-full px-3 py-0.5 text-[0.76rem] font-bold text-[#374151] hover:text-[#111827]">Satelit</button>
                                    <button type="button" @click="open3DModePicker()" class="min-h-[30px] rounded-full bg-[#0B5338] px-3 py-0.5 text-[0.76rem] font-bold text-white shadow-xs">3D</button>
                                </div>
                            </div>
                        </div>

                        <!-- MOBILE 3D COMPACT VEHICLE, CAMERA & DUAL-MODE BAR -->
                        <div class="pointer-events-none absolute inset-x-3 top-14 z-[458] flex justify-center lg:hidden">
                            <div class="sakpintu-dock-glass pointer-events-auto inline-flex items-center gap-1 rounded-full border border-white/80 p-1 text-[0.68rem] font-bold shadow-sm">
                                <button type="button" @click="set3DVehicleAndRide('motor')" :class="travelMode === 'motor' ? 'bg-[#0B5338] text-white' : 'text-[#374151]'" class="rounded-full px-2 py-1 transition-colors">Motor</button>
                                <button type="button" @click="set3DVehicleAndRide('mobil')" :class="travelMode === 'mobil' ? 'bg-[#0B5338] text-white' : 'text-[#374151]'" class="rounded-full px-2 py-1 transition-colors">Mobil</button>
                                <button type="button" @click="set3DVehicleAndRide('jalan')" :class="travelMode === 'jalan' ? 'bg-[#0B5338] text-white' : 'text-[#374151]'" class="rounded-full px-2 py-1 transition-colors">Jalan</button>
                                <span class="h-3.5 w-px bg-[#DCE7E1]"></span>
                                <button
                                    type="button"
                                    @click="cycle3DCameraMode()"
                                    class="inline-flex items-center gap-1 rounded-full bg-[#E8F5EF] px-2 py-1 text-[#0B5338]"
                                    x-text="map3dCameraMode === 'chase' ? 'Chase' : (map3dCameraMode === 'drone' ? 'Drone' : 'Orbit')"
                                ></button>
                                <span class="h-3.5 w-px bg-[#DCE7E1]"></span>
                                <button
                                    type="button"
                                    @click="switch3DVariant(map3dVariant === 'real' ? 'diorama' : 'real')"
                                    class="inline-flex items-center gap-1 rounded-full border border-[#0B5338]/25 bg-white px-2 py-1 text-[#0B5338]"
                                    x-text="map3dVariant === 'real' ? 'Real GPS' : 'Ilustrasi'"
                                ></button>
                            </div>
                        </div>

                        <!-- 2. FLOATING DESTINATION / ARRIVAL CARD (Matches Screenshot 2 Right-Center Card, with Clean Close/Restore!) -->
                        <div
                            x-show="selectedOffice"
                            x-cloak
                            class="pointer-events-none absolute right-5 top-20 z-[460] hidden lg:block"
                        >
                            <!-- Compact Restore Pill when User Closed the Card -->
                            <div x-show="destCardCollapsed && !arrivalCardOpen" x-cloak class="flex justify-end">
                                <button
                                    type="button"
                                    @click="destCardCollapsed = false"
                                    class="sakpintu-dock-glass pointer-events-auto inline-flex h-9 items-center gap-2 rounded-full border border-white/85 px-3.5 text-[0.76rem] font-bold text-[#0B5338] shadow-md transition-colors hover:bg-white"
                                >
                                    <span class="h-2 w-2 rounded-full bg-[#10B981]"></span>
                                    <span>Info Tujuan</span>
                                </button>
                            </div>

                            <template x-if="selectedOffice && (!destCardCollapsed || arrivalCardOpen)">
                                <div
                                    role="dialog"
                                    aria-label="Notifikasi tiba di lokasi instansi"
                                    :class="arrivalCardOpen ? 'border-[#10B981]/60 ring-2 ring-[#10B981]/20' : 'border-white/80'"
                                    class="sakpintu-dock-glass pointer-events-auto w-[352px] rounded-3xl border p-4 shadow-[0_20px_50px_-14px_rgba(11,83,56,0.28)] transition-all duration-300"
                                >
                                    <div class="flex items-start justify-between gap-2">
                                        <p class="text-[0.82rem] font-bold" :class="arrivalCardOpen ? 'text-[#0B5338]' : 'text-[#4B5563]'" x-text="arrivalCardOpen ? 'Anda Telah Tiba di' : 'Menuju Lokasi Instansi'"></p>
                                        <div class="flex items-center gap-1.5">
                                            <button
                                                x-show="arrivalCardOpen"
                                                type="button"
                                                @click="replay3DRide()"
                                                class="rounded-full bg-[#E8F5EF] px-2.5 py-0.5 text-[0.68rem] font-bold text-[#0B5338] hover:bg-[#D5EFE2]"
                                            >Ulangi 3D</button>
                                            <button
                                                type="button"
                                                @click="arrivalCardOpen ? dismissArrivalCard() : (destCardCollapsed = true)"
                                                aria-label="Tutup kartu tujuan"
                                                class="flex h-6 w-6 items-center justify-center rounded-full bg-white/85 text-[#4B5563] transition-colors hover:bg-white hover:text-[#111827]"
                                            >
                                                <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                                            </button>
                                        </div>
                                    </div>
                                    <h3 class="mt-0.5 text-[1.02rem] font-extrabold leading-snug text-[#0F172A]">
                                        <span x-text="selectedOffice.name"></span>
                                        <span class="font-bold" :class="selectedOffice.radar_level === 'green' ? 'text-[#0E7A50]' : (selectedOffice.radar_level === 'yellow' ? 'text-amber-600' : 'text-red-600')" x-text="selectedOffice.has_sufficient_data !== false ? (' · ' + shortRadarLabel(selectedOffice.radar_level) + ' ' + selectedOffice.clean_rate + '%') : ''"></span>
                                    </h3>

                                    <div class="mt-3 flex flex-wrap items-center gap-1.5">
                                        <button
                                            type="button"
                                            @click="detailModalOpen = true; $nextTick(() => window.refreshLucideIcons?.())"
                                            class="inline-flex h-8 items-center justify-center rounded-full bg-[#0B5338] px-3.5 text-[0.74rem] font-bold text-white shadow-xs transition-colors hover:bg-[#0E6245]"
                                        >Check-in Loket</button>
                                        <button
                                            type="button"
                                            @click="detailModalOpen = true; $nextTick(() => window.refreshLucideIcons?.())"
                                            class="inline-flex h-8 items-center justify-center rounded-full border border-[#DCE7E1] bg-white/95 px-3 text-[0.74rem] font-semibold text-[#111827] hover:bg-[#F3FBF7]"
                                        >Lihat Syarat</button>
                                        <a
                                            :href="streetViewUrl(selectedOffice)"
                                            target="_blank"
                                            rel="noopener noreferrer"
                                            class="inline-flex h-8 items-center justify-center rounded-full border border-[#DCE7E1] bg-white/95 px-3 text-[0.74rem] font-semibold text-[#111827] hover:bg-[#F3FBF7]"
                                        >Street View 360°</a>
                                    </div>
                                </div>
                            </template>
                        </div>

                        <!-- Mobile Arrival Card (Replaces Turn Card Cleanly at Bottom so Hero Building Never Gets Covered!) -->
                        <div
                            x-show="arrivalCardOpen && arrivedOffice"
                            x-cloak
                            class="pointer-events-none absolute inset-x-3 bottom-16 z-[465] flex justify-center lg:hidden"
                        >
                            <template x-if="arrivedOffice">
                                <div class="sakpintu-dock-glass pointer-events-auto w-full max-w-[336px] rounded-2xl border border-[#10B981]/60 p-3 shadow-xl">
                                    <div class="flex items-center justify-between gap-2">
                                        <p class="text-[0.76rem] font-extrabold text-[#0B5338]">Anda Telah Tiba!</p>
                                        <button type="button" @click="dismissArrivalCard()" aria-label="Tutup notifikasi tiba" class="flex h-6 w-6 items-center justify-center rounded-full bg-white/85 text-[#4B5563]">
                                            <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                                        </button>
                                    </div>
                                    <p class="mt-0.5 truncate text-[0.88rem] font-extrabold text-[#0F172A]" x-text="arrivedOffice.name"></p>
                                    <div class="mt-2 flex items-center gap-1.5">
                                        <button type="button" @click="dismissArrivalCard(); detailModalOpen = true; $nextTick(() => window.refreshLucideIcons?.())" class="flex-1 rounded-full bg-[#0B5338] py-1.5 text-[0.72rem] font-bold text-white">Check-in Loket</button>
                                        <button type="button" @click="replay3DRide()" class="rounded-full border border-[#DCE7E1] bg-white px-3 py-1.5 text-[0.72rem] font-bold text-[#0B5338]">Ulangi</button>
                                    </div>
                                </div>
                            </template>
                        </div>

                        <!-- 3. BOTTOM-LEFT COMPACT TURN-BY-TURN CARD (Hidden on Mobile when Arrival Card Replaces It!) -->
                        <div
                            x-show="selectedOffice"
                            x-cloak
                            :class="arrivalCardOpen ? 'hidden lg:flex' : 'flex'"
                            class="pointer-events-none absolute bottom-16 left-3 right-3 z-[460] items-end justify-between gap-3 lg:right-20 lg:bottom-5 lg:left-5"
                        >
                            <template x-if="selectedOffice">
                                <div class="sakpintu-dock-glass pointer-events-auto relative w-full max-w-[336px] overflow-hidden rounded-2xl border border-white/85 p-2.5 shadow-[0_18px_40px_-12px_rgba(11,83,56,0.26)]">
                                    <div class="flex items-center gap-3">
                                        <div class="h-12 w-14 shrink-0 overflow-hidden rounded-xl border border-[#DCE7E1] bg-[#EDF5F0]">
                                            <template x-if="officePhotoUrl(selectedOffice) && !brokenPhotoIds[selectedOffice.id]">
                                                <img
                                                    :src="officePhotoUrl(selectedOffice)"
                                                    :alt="selectedOffice.name"
                                                    x-on:error="markPhotoBroken(selectedOffice.id, selectedOffice)"
                                                    class="h-full w-full object-cover"
                                                >
                                            </template>
                                            <template x-if="!officePhotoUrl(selectedOffice) || brokenPhotoIds[selectedOffice.id]">
                                                <div class="flex h-full w-full items-center justify-center bg-[#E8F5EF] text-[#0B5338]">
                                                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 22V4a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2v18Z"/><path d="M6 12H4a2 2 0 0 0-2 2v6a2 2 0 0 0 2 2h2"/><path d="M18 9h2a2 2 0 0 1 2 2v9a2 2 0 0 1-2 2h-2"/></svg>
                                                </div>
                                            </template>
                                        </div>
                                        <div class="flex min-w-0 flex-1 items-center gap-2">
                                            <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-xl bg-[#E8F5EF] text-[#0B5338]">
                                                <svg class="h-4.5 w-4.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="m15 14 5-5-5-5"/><path d="M4 20v-7a4 4 0 0 1 4-4h12"/></svg>
                                            </span>
                                            <p class="line-clamp-2 min-w-0 flex-1 text-[0.82rem] font-bold leading-snug text-[#0F172A]" x-text="liveNav.currentInstruction || ('Menuju ' + selectedOffice.name)"></p>
                                            <button
                                                type="button"
                                                @click="mobileDestModalOpen = true"
                                                class="shrink-0 rounded-full bg-[#E8F5EF] px-2.5 py-1 text-[0.68rem] font-extrabold text-[#0B5338] lg:hidden"
                                            >Ganti</button>
                                        </div>
                                    </div>
                                    <!-- Hairline live progress bar along bottom edge -->
                                    <div class="mt-2 h-1 w-full overflow-hidden rounded-full bg-[#DCE7E1]/70">
                                        <div class="h-full rounded-full bg-gradient-to-r from-[#0E6245] to-[#10B981] transition-[width] duration-150" :style="'width: ' + Math.round(ride3DProgress * 100) + '%'"></div>
                                    </div>
                                </div>
                            </template>

                            <span class="sakpintu-dock-glass pointer-events-none hidden shrink-0 rounded-full border border-white/75 px-3 py-1 text-[0.7rem] font-semibold text-[#374151] lg:inline-flex">
                                Pratinjau 3D Interaktif · Geser untuk putar
                            </span>
                        </div>
                    </div>

                    <!-- ========================================================= -->
                    <!-- RIGHT-SIDE MAP CONTROLS (Hidden on mobile 3D for calm UI) -->
                    <!-- ========================================================= -->
                    <div :class="mapMode === '3d' ? 'hidden lg:flex' : 'flex'" class="pointer-events-auto absolute top-2.5 right-2.5 z-[440] flex-col items-end gap-1.5 lg:top-auto lg:right-4 lg:bottom-6 lg:gap-2">
                        <!-- Mobile 3D Quick Pill Toggle (Opens 2-Option 3D Picker) -->
                        <button
                            type="button"
                            @click="mapMode === '3d' ? setMapMode('default') : open3DModePicker()"
                            aria-label="Pilih mode peta 3D atau keluar dari 3D"
                            :class="mapMode === '3d' ? 'border-[#0B5338] bg-[#0B5338] text-white' : 'border-[#DCE7E1] bg-white/95 text-[#0B5338]'"
                            class="flex h-8 min-w-[32px] items-center justify-center rounded-xl border px-1.5 text-[0.7rem] font-extrabold shadow-sm backdrop-blur-md transition-colors lg:hidden"
                        >
                            3D
                        </button>

                        <!-- Mobile Layer Toggle (Peta / Satelit) -->
                        <button
                            type="button"
                            @click="setMapMode(mapMode === 'satellite' ? 'default' : 'satellite')"
                            aria-label="Ganti tampilan peta atau satelit"
                            :class="mapMode === 'satellite' ? 'border-[#0B5338] bg-[#E8F5EF] text-[#0B5338]' : 'border-[#DCE7E1] bg-white/95 text-[#111827]'"
                            class="flex h-8 w-8 items-center justify-center rounded-xl border shadow-sm backdrop-blur-md lg:hidden"
                        >
                            <i data-lucide="layers" class="h-4 w-4"></i>
                        </button>

                        <!-- Reset Utara (Hidden on mobile expanded/short map so stack never overflows) -->
                        <button
                            type="button"
                            @click="resetNorth()"
                            title="Reset arah utara"
                            aria-label="Reset arah utara"
                            :class="mobileSheetSnap === 'expanded' ? 'hidden lg:flex' : 'flex'"
                            class="h-8 w-8 items-center justify-center rounded-xl border border-[#DCE7E1] bg-white/95 text-[#111827] shadow-sm backdrop-blur-md transition-colors hover:bg-[#E8F5EF] hover:text-[#0B5338] lg:h-10 lg:w-10"
                        >
                            <i data-lucide="compass" class="h-4 w-4 lg:h-4.5 lg:w-4.5"></i>
                        </button>

                        <!-- Recenter GPS -->
                        <button
                            type="button"
                            @click="locateUser()"
                            title="Pusatkan ke lokasi saya"
                            aria-label="Pusatkan ke lokasi saya"
                            :class="gpsActive ? 'border-[#0B5338] bg-[#0B5338] text-white' : 'border-[#DCE7E1] bg-white/95 text-[#111827] hover:bg-[#E8F5EF] hover:text-[#0B5338]'"
                            class="flex h-8 w-8 items-center justify-center rounded-xl border shadow-sm backdrop-blur-md transition-colors lg:h-10 lg:w-10"
                        >
                            <i data-lucide="crosshair" class="h-4 w-4 lg:h-4.5 lg:w-4.5" :class="gpsLoading ? 'animate-spin' : ''"></i>
                        </button>

                        <!-- Zoom + / - (Shown on desktop and on mobile collapsed/full map) -->
                        <div
                            :class="mobileSheetSnap === 'collapsed' ? 'flex' : 'hidden lg:flex'"
                            class="flex-col overflow-hidden rounded-xl border border-[#DCE7E1] bg-white/95 shadow-sm backdrop-blur-md"
                        >
                            <button
                                type="button"
                                @click="zoomIn()"
                                aria-label="Perbesar peta"
                                class="flex h-8 w-8 items-center justify-center border-b border-gray-100 text-[#111827] hover:bg-[#E8F5EF] lg:h-10 lg:w-10"
                            >
                                <i data-lucide="plus" class="h-4 w-4"></i>
                            </button>
                            <button
                                type="button"
                                @click="zoomOut()"
                                aria-label="Perkecil peta"
                                class="flex h-8 w-8 items-center justify-center text-[#111827] hover:bg-[#E8F5EF] lg:h-10 lg:w-10"
                            >
                                <i data-lucide="minus" class="h-4 w-4"></i>
                            </button>
                        </div>
                    </div>

                    <!-- ========================================================= -->
                    <!-- DESKTOP TURN-BY-TURN NAVIGATION BOARD (2D Mode Only!)     -->
                    <!-- ========================================================= -->
                    <div
                        x-show="navPanelOpen && mapMode !== '3d'"
                        x-cloak
                        class="pointer-events-none absolute top-16 left-4 z-[470] hidden w-[368px] justify-start lg:flex"
                    >
                        <div class="pointer-events-auto flex max-h-[68dvh] w-full flex-col overflow-hidden rounded-2xl border border-[#0B5338]/20 bg-white/98 shadow-2xl backdrop-blur-md">
                            <div class="flex items-start justify-between gap-2 border-b border-gray-100 bg-[#F4FAF7] px-4 py-3">
                                <div class="flex min-w-0 items-start gap-2.5">
                                    <x-bento-icon name="navigation" size="sm" tone="emerald" />
                                    <div class="min-w-0">
                                        <p class="text-[0.72rem] font-bold text-[#0E6245]">Mode Navigasi Aktif</p>
                                        <h3 class="truncate text-[0.9rem] font-bold text-[#0F172A]" x-text="liveNav.targetOffice?.name || 'Tujuan Instansi'"></h3>
                                        <p class="truncate text-[0.74rem] text-[#4B5563]" x-text="liveNav.gpsStateText"></p>
                                    </div>
                                </div>
                                <button type="button" @click="closeNavigationBoard()" aria-label="Tutup navigasi" class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg border border-gray-200 bg-white text-[#111827]">
                                    <i data-lucide="x" class="h-4 w-4"></i>
                                </button>
                            </div>

                            <div class="space-y-3 overflow-y-auto p-3.5">
                                <!-- Travel Modes with Glossy 3D Colored Icons -->
                                <div class="grid grid-cols-3 gap-1.5">
                                    <button type="button" @click="setTravelMode('motor')" :class="travelMode === 'motor' ? 'border-[#0B5338] bg-[#E8F5EF] text-[#0B5338] ring-1 ring-[#0B5338]/30' : 'border-transparent bg-[#F3F4F6] text-[#111827] hover:bg-[#EAF2EE]'" class="inline-flex min-h-[42px] items-center justify-center gap-1.5 rounded-xl border px-2 py-1.5 text-[0.76rem] font-bold transition-colors">
                                        <svg class="h-5 w-5 shrink-0" viewBox="0 0 28 28" fill="none" aria-hidden="true"><circle cx="7.5" cy="19.5" r="4" fill="#1E293B" stroke="#E2E8F0" stroke-width="1.2"/><circle cx="7.5" cy="19.5" r="1.5" fill="#94A3B8"/><circle cx="20.5" cy="19.5" r="4" fill="#1E293B" stroke="#E2E8F0" stroke-width="1.2"/><circle cx="20.5" cy="19.5" r="1.5" fill="#94A3B8"/><path d="M7.5 19.5H13.5L17 11.5H20.5L22.5 19.5" stroke="#059669" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"/><path d="M8.5 14C10.5 11.8 14 11.5 16.8 12.2L14 18H8.2C7.4 16.8 7.5 15.1 8.5 14Z" fill="#10B981"/><path d="M16.2 8.5H19.5L21 12" stroke="#047857" stroke-width="2.1" stroke-linecap="round"/><circle cx="21.5" cy="11.5" r="1.7" fill="#FDE047"/></svg>
                                        <span>Motor</span>
                                    </button>
                                    <button type="button" @click="setTravelMode('mobil')" :class="travelMode === 'mobil' ? 'border-[#1D4ED8] bg-[#EFF6FF] text-[#1D4ED8] ring-1 ring-[#1D4ED8]/30' : 'border-transparent bg-[#F3F4F6] text-[#111827] hover:bg-[#EEF4FC]'" class="inline-flex min-h-[42px] items-center justify-center gap-1.5 rounded-xl border px-2 py-1.5 text-[0.76rem] font-bold transition-colors">
                                        <svg class="h-5 w-5 shrink-0" viewBox="0 0 28 28" fill="none" aria-hidden="true"><path d="M7.5 10.2C8.1 8.8 9.4 8 11 8H17C18.6 8 19.9 8.8 20.5 10.2L22 14H6L7.5 10.2Z" fill="#3B82F6"/><path d="M9.2 10.5C9.6 9.7 10.3 9.2 11.2 9.2H16.8C17.7 9.2 18.4 9.7 18.8 10.5L19.8 13.4H8.2L9.2 10.5Z" fill="#BAE6FD"/><rect x="3.5" y="13.2" width="21" height="7.6" rx="3.2" fill="#2563EB"/><circle cx="7.4" cy="17" r="1.5" fill="#FEF08A"/><circle cx="20.6" cy="17" r="1.5" fill="#FEF08A"/><rect x="6" y="19.8" width="4" height="3.2" rx="1.6" fill="#0F172A"/><rect x="18" y="19.8" width="4" height="3.2" rx="1.6" fill="#0F172A"/></svg>
                                        <span>Mobil</span>
                                    </button>
                                    <button type="button" @click="setTravelMode('jalan')" :class="travelMode === 'jalan' ? 'border-[#B45309] bg-[#FFFBEB] text-[#B45309] ring-1 ring-[#B45309]/30' : 'border-transparent bg-[#F3F4F6] text-[#111827] hover:bg-[#FCF6E8]'" class="inline-flex min-h-[42px] items-center justify-center gap-1.5 rounded-xl border px-2 py-1.5 text-[0.76rem] font-bold transition-colors">
                                        <svg class="h-5 w-5 shrink-0" viewBox="0 0 28 28" fill="none" aria-hidden="true"><circle cx="14.5" cy="6.5" r="2.6" fill="#F59E0B"/><path d="M14 10.5L11.5 16L8.5 22.5M14 10.5L16.8 16.5L19.5 22.5" stroke="#D97706" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/><path d="M9.5 12.8L14 10.8L18.5 13.8" stroke="#EA580C" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                        <span>Jalan</span>
                                    </button>
                                </div>

                                <!-- Route Provider Error Fallback (Address + Copy + Google Maps) -->
                                <div x-show="routeFallbackActive" x-cloak class="rounded-xl border border-amber-200 bg-amber-50 p-3 text-[0.78rem] text-amber-950">
                                    <p class="font-bold">Rute jalan otomatis sedang tidak terjangkau</p>
                                    <p class="mt-1" x-text="liveNav.targetOffice?.address"></p>
                                    <button type="button" @click="copyAddress(liveNav.targetOffice)" class="mt-2 inline-flex min-h-[36px] items-center gap-1.5 rounded-lg border border-amber-300 bg-white px-3 py-1 text-[0.75rem] font-semibold text-[#111827]">
                                        <i data-lucide="copy" class="h-3.5 w-3.5"></i>
                                        <span>Salin Alamat</span>
                                    </button>
                                </div>

                                <!-- Route Options -->
                                <div x-show="routeOptions.length > 0" class="space-y-1.5">
                                    <template x-for="(opt, rIdx) in routeOptions" :key="rIdx">
                                        <button
                                            type="button"
                                            @click="selectRouteOption(rIdx)"
                                            :class="selectedRouteIdx === rIdx ? 'border-[#0E6245] bg-[#E8F5EF]/60' : 'border-gray-200 bg-white'"
                                            class="flex w-full items-center justify-between gap-2 rounded-xl border px-3 py-2 text-left"
                                        >
                                            <div class="min-w-0">
                                                <p class="font-mono-num text-[0.84rem] font-bold text-[#111827]">
                                                    <span x-text="opt.durationText"></span>
                                                    <span class="font-normal text-[#4B5563]" x-text="' (' + opt.distanceText + ')'"></span>
                                                </p>
                                                <p class="truncate text-[0.74rem] text-[#4B5563]" x-text="opt.summary"></p>
                                            </div>
                                            <span class="shrink-0 rounded-full bg-[#E8F5EF] px-2 py-0.5 text-[0.68rem] font-bold text-[#0B5338]" x-text="rIdx === 0 ? 'Tercepat' : 'Alternatif'"></span>
                                        </button>
                                    </template>
                                    <p class="text-[0.68rem] text-[#6B7280]">Estimasi waktu berasal dari layanan rute jalan OSRM (eksternal).</p>
                                </div>

                                <!-- Turn-by-turn Box (only real OSRM steps) -->
                                <div class="rounded-xl border border-[#0E6245]/20 bg-[#F4FAF7] p-3">
                                    <p class="text-[0.82rem] font-bold text-[#0F172A]" x-text="liveNav.currentInstruction || 'Menyiapkan rute perjalanan...'"></p>
                                    <div class="mt-2.5 flex flex-wrap items-center justify-between gap-2">
                                        <div class="flex items-center gap-1.5">
                                            <button type="button" @click="launch3DRideSimulation()" :class="liveNav.simulating && mapMode === '3d' ? 'bg-[#0B5338] text-white shadow-xs' : 'bg-gradient-to-r from-[#0B5338] to-[#0E7A50] text-white shadow-xs hover:brightness-110'" class="inline-flex min-h-[36px] items-center gap-1.5 rounded-lg px-3 py-1 text-[0.76rem] font-bold">
                                                <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polygon points="5 3 19 12 5 21 5 3"/></svg>
                                                <span x-text="liveNav.simulating && mapMode === '3d' ? 'Jeda 3D' : 'Simulasi 3D'"></span>
                                            </button>
                                            <button type="button" @click="toggleNavSimulation()" :class="liveNav.simulating && mapMode !== '3d' ? 'bg-[#0B5338] text-white' : 'bg-white text-[#111827] border border-gray-200'" class="min-h-[36px] rounded-lg px-2.5 py-1 text-[0.74rem] font-semibold" x-text="liveNav.simulating && mapMode !== '3d' ? 'Jeda 2D' : '2D'"></button>
                                        </div>
                                        <div x-show="liveNav.steps.length > 1" class="flex items-center gap-1">
                                            <button type="button" @click="prevNavStep()" aria-label="Langkah sebelumnya" class="flex h-8 w-8 items-center justify-center rounded-lg border border-gray-200 bg-white text-[0.8rem] font-bold">←</button>
                                            <button type="button" @click="nextNavStep()" aria-label="Langkah berikutnya" class="flex h-8 w-8 items-center justify-center rounded-lg border border-gray-200 bg-white text-[0.8rem] font-bold">→</button>
                                        </div>
                                    </div>
                                </div>

                                <div class="flex items-center gap-2">
                                    <a :href="liveNav.targetOffice ? ('https://www.google.com/maps/dir/?api=1&destination=' + liveNav.targetOffice.lat + ',' + liveNav.targetOffice.lng) : '#'" target="_blank" rel="noopener noreferrer" class="inline-flex min-h-[42px] flex-1 items-center justify-center gap-1.5 rounded-xl border border-[#DCE7E1] bg-white px-3 py-2 text-[0.8rem] font-semibold text-[#111827] hover:bg-gray-50">
                                        <i data-lucide="external-link" class="h-3.5 w-3.5"></i>
                                        <span>Buka di Google Maps</span>
                                    </a>
                                    <button type="button" @click="stopLiveNavigation()" class="min-h-[42px] rounded-xl bg-red-50 px-3.5 py-2 text-[0.8rem] font-semibold text-red-700 hover:bg-red-100">
                                        Hentikan
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- ========================================================= -->
                    <!-- DESKTOP DUAL-PANE FLOATING DETAIL + PANDUAN CARD (2D Only)-->
                    <!-- ========================================================= -->
                    <div
                        x-show="selectedOffice && !navPanelOpen && mapMode !== '3d'"
                        x-cloak
                        class="pointer-events-none absolute inset-x-3 bottom-4 z-[450] hidden lg:inset-x-4 lg:right-20 lg:bottom-5 lg:flex lg:justify-start"
                    >
                        <template x-if="selectedOffice">
                            <div class="pointer-events-auto flex w-full max-w-[820px] overflow-hidden rounded-3xl border border-[#DCE7E1] bg-white shadow-[0_24px_56px_-16px_rgba(11,83,56,0.28)]">
                                <!-- Left Pane: Photo + Core Info + 5 Tabs + Primary Actions -->
                                <div class="flex min-w-0 flex-1 flex-col sm:flex-row">
                                    <!-- Building Photo -->
                                    <div class="relative w-full shrink-0 bg-[#EDF5F0] sm:w-48">
                                        <template x-if="officePhotoUrl(selectedOffice) && !brokenPhotoIds[selectedOffice.id]">
                                            <img
                                                :src="officePhotoUrl(selectedOffice)"
                                                :alt="'Foto lokasi ' + selectedOffice.name"
                                                x-on:error="markPhotoBroken(selectedOffice.id, selectedOffice)"
                                                class="h-full w-full object-cover"
                                            >
                                        </template>
                                        <template x-if="!officePhotoUrl(selectedOffice) || brokenPhotoIds[selectedOffice.id]">
                                            <div class="flex h-full min-h-[180px] flex-col items-center justify-center gap-1.5 p-3 text-center text-[#4B5563]">
                                                <i :data-lucide="officeIconName(selectedOffice.type)" class="h-7 w-7 text-[#0B5338]"></i>
                                                <span class="text-[0.74rem] font-semibold">Foto belum tersedia</span>
                                            </div>
                                        </template>
                                        <a
                                            :href="streetViewUrl(selectedOffice)"
                                            target="_blank"
                                            rel="noopener noreferrer"
                                            title="Buka tampilan jalan 360° di Google Street View"
                                            class="absolute top-2.5 left-2.5 inline-flex items-center gap-1 rounded-lg bg-white/95 px-2 py-1 text-[0.68rem] font-bold text-[#0B5338] shadow-sm backdrop-blur-xs transition-colors hover:bg-[#E8F5EF]"
                                        >
                                            <i data-lucide="compass" class="h-3 w-3"></i>
                                            <span>Street View 360°</span>
                                        </a>
                                        <span
                                            :class="isRealBuildingPhoto(selectedOffice) ? 'bg-[#0B5338]/85' : 'bg-[#111827]/75'"
                                            class="absolute bottom-2.5 left-2.5 rounded-lg px-2 py-0.5 text-[0.65rem] font-semibold text-white backdrop-blur-xs"
                                            x-text="photoBadgeLabel(selectedOffice)"
                                        ></span>
                                    </div>

                                    <!-- Card Body -->
                                    <div class="flex min-w-0 flex-1 flex-col justify-between p-4">
                                        <div>
                                            <div class="flex items-start justify-between gap-2">
                                                <div class="min-w-0">
                                                    <div class="flex flex-wrap items-center gap-1.5">
                                                        <span
                                                            class="inline-flex items-center gap-1 rounded-full px-2.5 py-0.5 text-[0.7rem] font-bold"
                                                            :class="statusBadgeSolidClass(selectedOffice.radar_level, selectedOffice.has_sufficient_data)"
                                                        >
                                                            <i :data-lucide="statusIconName(selectedOffice.radar_level, selectedOffice.has_sufficient_data)" class="h-3 w-3"></i>
                                                            <span x-text="selectedOffice.has_sufficient_data !== false ? (shortRadarLabel(selectedOffice.radar_level) + ' · ' + selectedOffice.clean_rate + '%') : 'Belum Cukup Data'"></span>
                                                        </span>
                                                        <span class="text-[0.7rem] font-medium text-[#4B5563]" x-text="selectedOffice.reports_count + ' laporan moderasi'"></span>
                                                    </div>
                                                    <h3 class="mt-1.5 truncate text-[1.0625rem] font-extrabold text-[#0F172A]" x-text="selectedOffice.name"></h3>
                                                    <p class="mt-0.5 truncate text-[0.78rem] text-[#4B5563]" x-text="selectedOffice.address"></p>
                                                </div>
                                                <button
                                                    type="button"
                                                    @click="closeSelectedOffice()"
                                                    aria-label="Tutup kartu detail instansi"
                                                    class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg text-[#6B7280] hover:bg-gray-100 hover:text-[#111827]"
                                                >
                                                    <i data-lucide="x" class="h-4 w-4"></i>
                                                </button>
                                            </div>

                                            <!-- Verified Hours & Distance Pills -->
                                            <div class="mt-2.5 flex flex-wrap items-center gap-2 text-[0.76rem]">
                                                <span class="inline-flex items-center gap-1 rounded-lg bg-[#E8F5EF] px-2.5 py-1 font-semibold text-[#0B5338]">
                                                    <i data-lucide="clock" class="h-3.5 w-3.5"></i>
                                                    <span x-text="selectedOffice.opening_hours || 'Jam layanan setempat'"></span>
                                                </span>
                                                <span class="font-mono-num inline-flex items-center gap-1 rounded-lg bg-[#F3F4F6] px-2.5 py-1 font-semibold text-[#111827]">
                                                    <i data-lucide="map-pin" class="h-3.5 w-3.5 text-[#0E6245]"></i>
                                                    <span x-text="formatKm(selectedOffice.distance_km)"></span>
                                                </span>
                                            </div>

                                            <!-- Simple 4-Tab Bar (Detail / Layanan / Foto / Info Warga) -->
                                            <div class="mt-3 flex items-center gap-4 border-b border-gray-100 text-[0.78rem] font-semibold" role="tablist">
                                                <button type="button" role="tab" :aria-selected="(detailTab === 'detail').toString()" @click="detailTab = 'detail'" :class="detailTab === 'detail' ? 'border-b-2 border-[#0B5338] text-[#0B5338]' : 'text-[#6B7280] hover:text-[#111827]'" class="pb-1.5">Detail</button>
                                                <button type="button" role="tab" :aria-selected="(detailTab === 'layanan').toString()" @click="detailTab = 'layanan'" :class="detailTab === 'layanan' ? 'border-b-2 border-[#0B5338] text-[#0B5338]' : 'text-[#6B7280] hover:text-[#111827]'" class="pb-1.5">Layanan</button>
                                                <button type="button" role="tab" :aria-selected="(detailTab === 'foto').toString()" @click="detailTab = 'foto'" :class="detailTab === 'foto' ? 'border-b-2 border-[#0B5338] text-[#0B5338]' : 'text-[#6B7280] hover:text-[#111827]'" class="pb-1.5">Foto</button>
                                                <button type="button" role="tab" :aria-selected="(detailTab === 'warga').toString()" @click="detailTab = 'warga'" :class="detailTab === 'warga' ? 'border-b-2 border-[#0B5338] text-[#0B5338]' : 'text-[#6B7280] hover:text-[#111827]'" class="pb-1.5">Info Warga</button>
                                            </div>

                                            <!-- Tab Contents -->
                                            <div class="mt-2.5 min-h-[54px] text-[0.78rem] text-[#374151]">
                                                <div x-show="detailTab === 'detail'" class="space-y-1">
                                                    <p class="line-clamp-2" x-text="selectedOffice.pungli_note || 'Gunakan loket resmi dan minta kuitansi pembayaran PNBP.'"></p>
                                                    <p class="text-[0.7rem] text-[#6B7280]" x-text="(selectedOffice.source_label || 'Data Terkurasi') + ' · Diverifikasi ' + (selectedOffice.verified_at_label || '17 Des 2026')"></p>
                                                </div>
                                                <div x-show="detailTab === 'layanan'" x-cloak class="flex flex-wrap gap-1.5">
                                                    <template x-for="(tag, idx) in officeServiceTags(selectedOffice, 6)" :key="'dt-tag-' + idx">
                                                        <span class="rounded-md bg-[#E8F5EF] px-2 py-0.5 text-[0.72rem] font-semibold text-[#0B5338]" x-text="tag"></span>
                                                    </template>
                                                </div>
                                                <div x-show="detailTab === 'foto'" x-cloak class="space-y-1.5">
                                                    <p class="text-[0.75rem] font-semibold leading-snug text-[#111827]" x-text="selectedOffice.photo_attribution || 'Foto ilustrasi kategori instansi SAKPINTU.'"></p>
                                                    <div class="flex flex-wrap items-center gap-3 text-[0.74rem]">
                                                        <a :href="streetViewUrl(selectedOffice)" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1 font-bold text-[#0B5338] hover:underline">
                                                            <i data-lucide="compass" class="h-3.5 w-3.5"></i>
                                                            <span>Street View 360°</span>
                                                        </a>
                                                        <a :href="selectedOffice.google_maps_url" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1 font-semibold text-[#1D4ED8] hover:underline">
                                                            <span>Foto di Google Maps</span>
                                                            <i data-lucide="external-link" class="h-3 w-3"></i>
                                                        </a>
                                                        <template x-if="selectedOffice.photo_source_url && isRealBuildingPhoto(selectedOffice)">
                                                            <a :href="selectedOffice.photo_source_url" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1 font-medium text-[#4B5563] underline hover:text-[#111827]">
                                                                <span x-text="selectedOffice.photo_status === 'official_gov' ? 'Sumber Resmi Instansi' : 'Lisensi Wikimedia'"></span>
                                                            </a>
                                                        </template>
                                                    </div>
                                                </div>
                                                <div x-show="detailTab === 'warga'" x-cloak class="flex items-center justify-between gap-2">
                                                    <div>
                                                        <p class="font-bold text-[#111827]" x-text="selectedOffice.telemetry?.status_label || 'Kondisi loket normal'"></p>
                                                        <p class="text-[0.72rem] text-[#4B5563]" x-text="'Estimasi antrean ± ' + (selectedOffice.telemetry?.estimated_wait_minutes || 15) + ' mnt'"></p>
                                                    </div>
                                                    <button type="button" @click="detailModalOpen = true; $nextTick(() => window.refreshLucideIcons?.())" class="rounded-lg border border-[#0B5338]/30 bg-[#E8F5EF] px-2.5 py-1.5 text-[0.74rem] font-bold text-[#0B5338]">
                                                        Kirim Denyut
                                                    </button>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Primary Actions (Mulai Navigasi + Simpan + Perluas) -->
                                        <div class="mt-3 flex items-center gap-2">
                                            <button
                                                type="button"
                                                @click="openNavigationBoard(selectedOffice)"
                                                class="inline-flex min-h-[42px] flex-1 items-center justify-center gap-1.5 rounded-xl bg-[#0B5338] px-4 py-2 text-[0.82rem] font-semibold text-white transition-colors hover:bg-[#0E6245]"
                                            >
                                                <i data-lucide="navigation" class="h-4 w-4"></i>
                                                <span>Mulai Navigasi</span>
                                            </button>
                                            <button
                                                type="button"
                                                @click="toggleBookmark(selectedOffice)"
                                                :class="isBookmarked(selectedOffice.id) ? 'border-[#0B5338] bg-[#E8F5EF] text-[#0B5338]' : 'border-[#DCE7E1] bg-white text-[#111827] hover:bg-gray-50'"
                                                class="inline-flex min-h-[42px] items-center justify-center gap-1.5 rounded-xl border px-3.5 py-2 text-[0.82rem] font-semibold transition-colors"
                                            >
                                                <i data-lucide="bookmark" class="h-4 w-4"></i>
                                                <span x-text="isBookmarked(selectedOffice.id) ? 'Tersimpan' : 'Simpan'"></span>
                                            </button>
                                            <button
                                                type="button"
                                                @click="detailModalOpen = true; $nextTick(() => window.refreshLucideIcons?.())"
                                                aria-label="Perluas detail instansi"
                                                class="inline-flex min-h-[42px] items-center justify-center rounded-xl border border-[#DCE7E1] bg-white px-3 py-2 text-[0.8rem] font-semibold text-[#111827] hover:bg-gray-50"
                                            >
                                                Detail
                                            </button>
                                        </div>
                                    </div>
                                </div>

                                <!-- Right Pane: Panduan ke Lokasi (Matches Screenshot Right Column!) -->
                                <div x-show="guidePaneOpen" class="hidden w-[250px] shrink-0 flex-col justify-between border-l border-[#E6EFEA] bg-[#FAFDFB] p-4 xl:flex">
                                    <div>
                                        <div class="flex items-center justify-between gap-2">
                                            <h4 class="text-[0.875rem] font-bold text-[#0F172A]">Panduan ke Lokasi</h4>
                                            <button type="button" @click="guidePaneOpen = false" aria-label="Tutup panel panduan" class="flex h-7 w-7 items-center justify-center rounded-lg text-[#6B7280] hover:bg-gray-100">
                                                <i data-lucide="x" class="h-3.5 w-3.5"></i>
                                            </button>
                                        </div>
                                        <ol class="mt-3 space-y-2.5 text-[0.78rem]">
                                            <template x-for="(step, idx) in officeGuideSteps(selectedOffice)" :key="'gp-' + idx">
                                                <li class="flex items-start gap-2.5">
                                                    <span class="font-mono-num flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-[#E8F5EF] text-[0.72rem] font-bold text-[#0B5338]" x-text="idx + 1"></span>
                                                    <span class="leading-snug text-[#1F2937]" x-text="step"></span>
                                                </li>
                                            </template>
                                        </ol>
                                    </div>
                                    <div class="mt-3 border-t border-[#E6EFEA] pt-2.5">
                                        <a :href="journey?.diagnose_url || configDiagnoseUrl(selectedOffice)" class="inline-flex items-center gap-1 text-[0.76rem] font-bold text-[#0B5338] hover:underline">
                                            <span>Lihat panduan syarat lengkap</span>
                                            <i data-lucide="arrow-right" class="h-3.5 w-3.5"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </template>
                    </div>
                </div>
            </div>

            <!-- ================================================================= -->
            <!-- ================================================================= -->
            <!-- MOBILE ACTIVE NAVIGATION BOTTOM TRAY (2D Mode Only!)              -->
            <!-- ================================================================= -->
            <section
                x-show="navPanelOpen && mapMode !== '3d'"
                x-cloak
                aria-label="Kontrol navigasi aktif mobile"
                class="relative z-30 -mt-3 shrink-0 rounded-t-3xl border-t border-[#DCE7E1] bg-white px-4 pt-3 shadow-[0_-12px_32px_-10px_rgba(11,83,56,0.22)] lg:hidden"
                style="padding-bottom: max(0.9rem, env(safe-area-inset-bottom));"
            >
                <div class="mx-auto mb-2.5 h-1 w-10 rounded-full bg-gray-200"></div>

                <!-- Travel Mode Segmented Pills with 3D Colored Icons -->
                <div class="grid grid-cols-3 gap-1.5 rounded-xl bg-[#F2F7F4] p-1">
                    <button type="button" @click="setTravelMode('motor')" :class="travelMode === 'motor' ? 'bg-white text-[#0B5338] shadow-xs ring-1 ring-[#0B5338]/20' : 'text-[#374151]'" class="inline-flex min-h-[38px] items-center justify-center gap-1.5 rounded-lg px-2 py-1 text-[0.76rem] font-bold transition-colors">
                        <svg class="h-5 w-5 shrink-0" viewBox="0 0 28 28" fill="none" aria-hidden="true"><circle cx="7.5" cy="19.5" r="4" fill="#1E293B" stroke="#E2E8F0" stroke-width="1.2"/><circle cx="7.5" cy="19.5" r="1.5" fill="#94A3B8"/><circle cx="20.5" cy="19.5" r="4" fill="#1E293B" stroke="#E2E8F0" stroke-width="1.2"/><circle cx="20.5" cy="19.5" r="1.5" fill="#94A3B8"/><path d="M7.5 19.5H13.5L17 11.5H20.5L22.5 19.5" stroke="#059669" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"/><path d="M8.5 14C10.5 11.8 14 11.5 16.8 12.2L14 18H8.2C7.4 16.8 7.5 15.1 8.5 14Z" fill="#10B981"/><path d="M16.2 8.5H19.5L21 12" stroke="#047857" stroke-width="2.1" stroke-linecap="round"/><circle cx="21.5" cy="11.5" r="1.7" fill="#FDE047"/></svg>
                        <span>Motor</span>
                    </button>
                    <button type="button" @click="setTravelMode('mobil')" :class="travelMode === 'mobil' ? 'bg-white text-[#1D4ED8] shadow-xs ring-1 ring-[#1D4ED8]/20' : 'text-[#374151]'" class="inline-flex min-h-[38px] items-center justify-center gap-1.5 rounded-lg px-2 py-1 text-[0.76rem] font-bold transition-colors">
                        <svg class="h-5 w-5 shrink-0" viewBox="0 0 28 28" fill="none" aria-hidden="true"><path d="M7.5 10.2C8.1 8.8 9.4 8 11 8H17C18.6 8 19.9 8.8 20.5 10.2L22 14H6L7.5 10.2Z" fill="#3B82F6"/><path d="M9.2 10.5C9.6 9.7 10.3 9.2 11.2 9.2H16.8C17.7 9.2 18.4 9.7 18.8 10.5L19.8 13.4H8.2L9.2 10.5Z" fill="#BAE6FD"/><rect x="3.5" y="13.2" width="21" height="7.6" rx="3.2" fill="#2563EB"/><circle cx="7.4" cy="17" r="1.5" fill="#FEF08A"/><circle cx="20.6" cy="17" r="1.5" fill="#FEF08A"/><rect x="6" y="19.8" width="4" height="3.2" rx="1.6" fill="#0F172A"/><rect x="18" y="19.8" width="4" height="3.2" rx="1.6" fill="#0F172A"/></svg>
                        <span>Mobil</span>
                    </button>
                    <button type="button" @click="setTravelMode('jalan')" :class="travelMode === 'jalan' ? 'bg-white text-[#B45309] shadow-xs ring-1 ring-[#B45309]/20' : 'text-[#374151]'" class="inline-flex min-h-[38px] items-center justify-center gap-1.5 rounded-lg px-2 py-1 text-[0.76rem] font-bold transition-colors">
                        <svg class="h-5 w-5 shrink-0" viewBox="0 0 28 28" fill="none" aria-hidden="true"><circle cx="14.5" cy="6.5" r="2.6" fill="#F59E0B"/><path d="M14 10.5L11.5 16L8.5 22.5M14 10.5L16.8 16.5L19.5 22.5" stroke="#D97706" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/><path d="M9.5 12.8L14 10.8L18.5 13.8" stroke="#EA580C" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        <span>Jalan</span>
                    </button>
                </div>

                <!-- Active Route ETA Summary or Fallback Address -->
                <div x-show="routeFallbackActive" x-cloak class="mt-2.5 rounded-xl border border-amber-200 bg-amber-50 p-2.5 text-[0.76rem] text-amber-950">
                    <p class="font-bold">Rute otomatis sedang tidak terjangkau</p>
                    <p class="mt-0.5 line-clamp-1" x-text="liveNav.targetOffice?.address"></p>
                    <button type="button" @click="copyAddress(liveNav.targetOffice)" class="mt-1.5 inline-flex items-center gap-1 rounded-lg bg-white px-2.5 py-1 text-[0.72rem] font-semibold text-[#111827] shadow-2xs">
                        <i data-lucide="copy" class="h-3.5 w-3.5"></i>
                        <span>Salin Alamat</span>
                    </button>
                </div>

                <div x-show="!routeFallbackActive && routeOptions.length > 0" class="mt-2.5 flex items-center justify-between gap-2 rounded-xl border border-[#DCE7E1] bg-[#F8FBF9] px-3 py-2">
                    <div class="min-w-0">
                        <p class="font-mono-num text-[0.95rem] font-extrabold text-[#0B5338]">
                            <span x-text="routeOptions[selectedRouteIdx]?.durationText || '-'"></span>
                            <span class="text-[0.8rem] font-semibold text-[#4B5563]" x-text="' · ' + (routeOptions[selectedRouteIdx]?.distanceText || '')"></span>
                        </p>
                        <p class="truncate text-[0.74rem] text-[#4B5563]" x-text="routeOptions[selectedRouteIdx]?.summary || 'Estimasi rute OSRM'"></p>
                    </div>
                    <button
                        x-show="routeOptions.length > 1"
                        type="button"
                        @click="selectRouteOption((selectedRouteIdx + 1) % routeOptions.length)"
                        class="min-h-[34px] shrink-0 rounded-lg border border-[#0B5338]/25 bg-white px-2.5 py-1 text-[0.72rem] font-bold text-[#0B5338]"
                        x-text="selectedRouteIdx === 0 ? 'Jalur lain' : 'Tercepat'"
                    ></button>
                </div>

                <!-- 3 Clean Thumb-Friendly Actions (Simulasi 3D, Google Maps, Stop) -->
                <div class="mt-2.5 flex items-center gap-2">
                    <button
                        type="button"
                        @click="launch3DRideSimulation()"
                        :class="liveNav.simulating && mapMode === '3d' ? 'bg-[#0B5338] text-white' : 'border border-[#0B5338]/30 bg-[#E8F5EF] text-[#0B5338]'"
                        class="inline-flex min-h-[44px] flex-1 items-center justify-center gap-1.5 rounded-xl px-3 py-2 text-[0.78rem] font-bold"
                    >
                        <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polygon points="5 3 19 12 5 21 5 3"/></svg>
                        <span x-text="liveNav.simulating && mapMode === '3d' ? 'Jeda 3D' : 'Simulasi 3D'"></span>
                    </button>
                    <a
                        :href="liveNav.targetOffice ? ('https://www.google.com/maps/dir/?api=1&destination=' + liveNav.targetOffice.lat + ',' + liveNav.targetOffice.lng) : '#'"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="inline-flex min-h-[44px] flex-1 items-center justify-center gap-1.5 rounded-xl bg-[#0B5338] px-3 py-2 text-[0.78rem] font-bold text-white"
                    >
                        <i data-lucide="external-link" class="h-3.5 w-3.5"></i>
                        <span>Google Maps</span>
                    </a>
                    <button
                        type="button"
                        @click="stopLiveNavigation()"
                        class="inline-flex min-h-[44px] shrink-0 items-center justify-center rounded-xl bg-red-50 px-3.5 py-2 text-[0.78rem] font-bold text-red-700"
                    >
                        Stop
                    </button>
                </div>
            </section>

            <!-- ================================================================= -->
            <!-- MOBILE SNAP-POINT BOTTOM SHEET (Hidden in 3D & Active Navigation!)-->
            <!-- ================================================================= -->
            <section
                x-show="!navPanelOpen && mapMode !== '3d'"
                x-ref="mobileSheetScroll"
                @scroll.passive="onMobileSheetScroll($event)"
                @wheel.passive="onMobileSheetWheel($event)"
                aria-label="Daftar instansi dan panduan mobile"
                :class="mobileNavMinimized ? 'pb-16' : 'pb-28'"
                class="sakpintu-mobile-sheet-scroll relative z-20 -mt-3 min-h-0 flex-1 overflow-y-auto rounded-t-3xl border-t border-[#DCE7E1] bg-white px-3.5 pt-1 shadow-[0_-10px_28px_-10px_rgba(11,83,56,0.16)] transition-[padding] duration-200 lg:hidden"
            >
                <!-- Interactive Touch-Swipe Handle Bar (Drag up/down or Tap to Snap!) -->
                <div
                    @touchstart.passive="onSheetTouchStart($event)"
                    @touchend.passive="onSheetTouchEnd($event)"
                    class="sticky top-0 z-10 -mx-3.5 mb-1.5 flex flex-col items-center bg-white/96 pt-2 pb-1.5 backdrop-blur-xs"
                >
                    <button
                        type="button"
                        @click="cycleMobileSheetSnap()"
                        aria-label="Geser atau ketuk untuk ubah tinggi panel bawah"
                        class="flex h-5 w-28 items-center justify-center"
                    >
                        <span class="h-1.5 w-11 rounded-full bg-[#C7D9D0] transition-colors active:bg-[#0B5338]"></span>
                    </button>
                </div>

                <!-- Mobile Active Selected Office Banner (Matches Phone Screenshot Bottom ETA Bar!) -->
                <template x-if="selectedOffice">
                    <div class="mb-3.5 rounded-2xl border border-[#0E6245]/25 bg-[#F2FAF6] p-3">
                        <div class="flex items-start justify-between gap-2">
                            <div class="min-w-0">
                                <p class="truncate text-[0.875rem] font-bold text-[#0F172A]" x-text="selectedOffice.name"></p>
                                <p class="mt-0.5 text-[0.75rem] text-[#4B5563]" x-text="formatKm(selectedOffice.distance_km) + ' · ' + (selectedOffice.opening_hours || 'Konfirmasi jam')"></p>
                            </div>
                            <button type="button" @click="closeSelectedOffice()" aria-label="Tutup pilihan" class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-white text-[#111827]">
                                <i data-lucide="x" class="h-4 w-4"></i>
                            </button>
                        </div>
                        <div class="mt-2.5 grid grid-cols-2 gap-2">
                            <button type="button" @click="openNavigationBoard(selectedOffice)" class="inline-flex min-h-[44px] items-center justify-center gap-1.5 rounded-xl bg-[#0B5338] px-3 py-2 text-[0.8125rem] font-semibold text-white">
                                <i data-lucide="navigation" class="h-4 w-4"></i>
                                <span>Mulai Navigasi</span>
                            </button>
                            <button type="button" @click="detailModalOpen = true; $nextTick(() => window.refreshLucideIcons?.())" class="inline-flex min-h-[44px] items-center justify-center gap-1.5 rounded-xl border border-[#0B5338]/30 bg-white px-3 py-2 text-[0.8125rem] font-semibold text-[#0B5338]">
                                <i data-lucide="info" class="h-4 w-4"></i>
                                <span>Detail &amp; Foto</span>
                            </button>
                        </div>
                    </div>
                </template>

                <!-- Mobile GPS Denied Notice -->
                <div x-show="gpsDenied" x-cloak class="mb-3 rounded-xl border border-amber-200 bg-amber-50 p-3 text-[0.78rem] text-amber-950">
                    <p class="font-bold">Izin lokasi ditolak — pilih kota manual:</p>
                    <select x-model="selectedCity" @change="onCityChange()" aria-label="Pilih kota manual" class="mt-1.5 w-full rounded-lg border border-amber-300 bg-white px-2.5 py-2 text-[0.82rem] font-semibold text-[#111827]">
                        <option value="Semua">Semua Kota</option>
                        <template x-for="c in cities" :key="'mob-city-' + c">
                            <option :value="c" x-text="c"></option>
                        </template>
                    </select>
                </div>

                <!-- Mobile Active Journey & Clarification -->
                <template x-if="journey">
                    <div class="mb-4 overflow-hidden rounded-2xl border border-[#0E6245]/25 bg-[#F7FCFA]">
                        <div class="flex items-start justify-between gap-2 bg-[#E8F5EF] p-3">
                            <div class="min-w-0">
                                <span class="rounded-md bg-[#0B5338] px-2 py-0.5 text-[0.68rem] font-bold text-white" x-text="'Panduan ' + journey.steps.length + ' Langkah'"></span>
                                <h3 class="mt-1 text-[0.875rem] font-bold text-[#0F172A]" x-text="journey.title"></h3>
                            </div>
                            <button type="button" @click="clearJourney()" aria-label="Tutup panduan" class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-white text-[#111827]">
                                <i data-lucide="x" class="h-4 w-4"></i>
                            </button>
                        </div>

                        <template x-if="intent?.clarifications?.length > 0">
                            <div class="flex flex-wrap gap-1.5 border-b border-[#DCE7E1] bg-white p-2.5">
                                <template x-for="cl in intent.clarifications" :key="'m-cl-' + cl.key">
                                    <button
                                        type="button"
                                        @click="applyClarification(cl)"
                                        :class="intent.sub_key === cl.key ? 'border-[#0B5338] bg-[#0B5338] text-white' : 'border-[#DCE7E1] bg-[#F8FBF9] text-[#111827]'"
                                        class="min-h-[36px] rounded-full border px-3 py-1 text-[0.74rem] font-semibold"
                                        x-text="cl.label"
                                    ></button>
                                </template>
                            </div>
                        </template>

                        <div class="divide-y divide-gray-100 bg-white">
                            <template x-for="st in journey.steps" :key="'m-step-' + st.step">
                                <div class="p-3">
                                    <div class="flex items-start justify-between gap-2">
                                        <div class="flex min-w-0 items-start gap-2.5">
                                            <span class="font-mono-num flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-[#0B5338] text-[0.72rem] font-bold text-white" x-text="st.step"></span>
                                            <div class="min-w-0">
                                                <p class="text-[0.82rem] font-bold text-[#0F172A]" x-text="st.title"></p>
                                                <p class="mt-0.5 text-[0.74rem] text-[#4B5563]" x-text="st.office ? st.office.name : st.desc"></p>
                                                <p class="mt-0.5 text-[0.72rem] font-semibold text-[#0B5338]" x-text="st.fee"></p>
                                            </div>
                                        </div>
                                        <button x-show="st.office" type="button" @click="openNavigationBoard(st.office)" class="min-h-[38px] shrink-0 rounded-xl bg-[#0B5338] px-3 py-1.5 text-[0.75rem] font-semibold text-white">Rute</button>
                                    </div>
                                </div>
                            </template>
                        </div>
                    </div>
                </template>

                <!-- Mobile Instansi Terdekat Header + Compact Map/List Snap Toggle -->
                <div
                    @touchstart.passive="onSheetTouchStart($event)"
                    @touchend.passive="onSheetTouchEnd($event)"
                    class="mb-2.5 flex items-center justify-between gap-2"
                >
                    <div class="min-w-0">
                        <h2 class="text-[0.9375rem] font-bold text-[#0F172A]" x-text="intent ? 'Instansi Penyedia Layanan' : 'Instansi Terdekat'"></h2>
                        <p class="text-[0.74rem] text-[#4B5563]" x-text="offices.length + ' lokasi · ' + (selectedCity === 'Semua' ? 'Semua Kota' : selectedCity)"></p>
                    </div>
                    <div class="flex shrink-0 items-center gap-1.5">
                        <button
                            type="button"
                            @click="setMobileSheetSnap(mobileSheetSnap === 'collapsed' ? 'expanded' : 'collapsed')"
                            class="inline-flex min-h-[34px] items-center gap-1 rounded-xl border border-[#DCE7E1] bg-[#F7FCFA] px-2.5 py-1 text-[0.72rem] font-semibold text-[#0B5338]"
                        >
                            <i :data-lucide="mobileSheetSnap === 'collapsed' ? 'chevron-up' : 'map'" class="h-3.5 w-3.5"></i>
                            <span x-text="mobileSheetSnap === 'collapsed' ? 'Daftar' : 'Peta Luas'"></span>
                        </button>
                        <a href="{{ route('portal.warga.create') }}" class="inline-flex min-h-[34px] items-center gap-1 rounded-xl bg-[#FFF5F5] px-2.5 py-1 text-[0.72rem] font-bold text-red-700">
                            <i data-lucide="shield-alert" class="h-3.5 w-3.5"></i>
                            <span>Lapor</span>
                        </a>
                    </div>
                </div>

                <!-- Mobile Loading / Error / Empty -->
                <div x-show="loading" x-cloak><x-peta.place-skeleton :count="2" /></div>
                <div x-show="!loading && offices.length === 0" x-cloak class="rounded-2xl border border-dashed border-[#C7D9D0] bg-[#F8FBF9] p-4 text-center">
                    <p class="text-[0.84rem] font-bold text-[#111827]">Tidak ada instansi ditemukan</p>
                    <button type="button" @click="resetFilters()" class="mt-2.5 min-h-[40px] rounded-xl bg-[#0B5338] px-4 py-2 text-[0.8rem] font-semibold text-white">Hapus filter</button>
                </div>

                <!-- Mobile Instansi Photo Cards -->
                <div x-show="!loading && offices.length > 0" class="space-y-2.5">
                    <template x-for="office in visibleOffices()" :key="'mob-o-' + office.id">
                        <button
                            type="button"
                            @click="focusOffice(office)"
                            :class="selectedOffice?.id === office.id ? 'border-[#0E6245] bg-[#F2FAF6]' : 'border-[#E2ECE7] bg-white'"
                            class="flex min-h-[82px] w-full items-center gap-3 rounded-2xl border p-2.5 text-left"
                        >
                            <div class="h-16 w-20 shrink-0 overflow-hidden rounded-xl bg-[#EDF5F0]">
                                <template x-if="officePhotoUrl(office) && !brokenPhotoIds[office.id]">
                                    <img :src="officePhotoUrl(office)" :alt="office.name" x-on:error="markPhotoBroken(office.id, office)" loading="lazy" class="h-full w-full object-cover">
                                </template>
                                <template x-if="!officePhotoUrl(office) || brokenPhotoIds[office.id]">
                                    <div class="flex h-full w-full items-center justify-center" :class="officeIconBoxClass(office.type)">
                                        <i :data-lucide="officeIconName(office.type)" class="h-5 w-5"></i>
                                    </div>
                                </template>
                            </div>
                            <div class="min-w-0 flex-1">
                                <p class="truncate text-[0.875rem] font-bold text-[#0F172A]" x-text="office.name"></p>
                                <p class="truncate text-[0.74rem] text-[#4B5563]" x-text="office.category_label"></p>
                                <div class="mt-1.5 flex items-center gap-2">
                                    <span class="font-mono-num text-[0.74rem] font-semibold text-[#111827]" x-text="formatKm(office.distance_km)"></span>
                                    <span class="inline-flex items-center gap-1 rounded-full px-2 py-0.5 text-[0.68rem] font-bold" :class="statusBadgeClass(office.radar_level, office.has_sufficient_data)" x-text="office.has_sufficient_data !== false ? shortRadarLabel(office.radar_level) : 'Belum Cukup Data'"></span>
                                </div>
                            </div>
                            <i data-lucide="chevron-right" class="h-4 w-4 shrink-0 text-[#9CA3AF]"></i>
                        </button>
                    </template>
                </div>

                <button
                    x-show="!loading && offices.length > 5"
                    type="button"
                    @click="showAllOffices = !showAllOffices"
                    class="mt-3 flex min-h-[44px] w-full items-center justify-center rounded-xl border border-[#C7D9D0] bg-[#F7FCFA] text-[0.8125rem] font-semibold text-[#0B5338]"
                    x-text="showAllOffices ? 'Tampilkan lebih ringkas' : 'Lihat semua instansi (' + offices.length + ')'"
                ></button>

                <!-- Mobile PERINGATAN LAPANGAN LIVE Card -->
                <div class="mt-4 rounded-2xl border border-red-200 bg-[#FFF5F5] p-3.5">
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-[0.72rem] font-extrabold tracking-[0.04em] text-red-700 uppercase">Peringatan Lapangan Live</span>
                        <span class="inline-flex items-center gap-1 rounded-full bg-red-100 px-2 py-0.5 text-[0.68rem] font-bold text-red-700">Live</span>
                    </div>
                    <p class="mt-1.5 text-[0.84rem] font-bold text-[#111827]" x-text="primaryAlertTitle()"></p>
                    <p class="mt-0.5 text-[0.74rem] text-[#4B5563]" x-text="primaryAlertMeta()"></p>
                    <button
                        type="button"
                        @click="openPrimaryAlert()"
                        class="mt-2.5 flex min-h-[42px] w-full items-center justify-center rounded-xl border border-red-200 bg-white text-[0.8rem] font-semibold text-red-700"
                    >
                        Lihat detail peringatan
                    </button>
                </div>
            </section>
        </div>

        <!-- ===================================================================== -->
        <!-- POP-UP PILIH MODE 3D (Real GPS Tracking vs Kota 3D Ilustrasi Hidup)  -->
        <!-- ===================================================================== -->
        <div
            x-show="choose3DModalOpen"
            x-cloak
            x-transition.opacity.duration.160ms
            @click.self="choose3DModalOpen = false"
            @keydown.escape.window="choose3DModalOpen = false"
            role="dialog"
            aria-modal="true"
            aria-labelledby="heading-choose-3d"
            class="fixed inset-0 z-[720] flex items-end justify-center bg-black/45 p-3 backdrop-blur-xs sm:items-center sm:p-4"
        >
            <div class="w-full max-w-lg overflow-hidden rounded-3xl border border-[#DCE7E1] bg-white p-5 shadow-2xl sm:p-6">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <span class="inline-flex items-center gap-1.5 rounded-full bg-[#E8F5EF] px-2.5 py-0.5 text-[0.7rem] font-bold text-[#0B5338]">
                            Mode 3D Interaktif
                        </span>
                        <h3 id="heading-choose-3d" class="mt-2 text-[1.125rem] font-extrabold text-[#0F172A]">
                            Pilih Tampilan 3D SAKPINTU
                        </h3>
                        <p class="mt-0.5 text-[0.8125rem] text-[#4B5563]">
                            Sesuaikan dengan kebutuhan: lacak jalur GPS nyata atau jelajahi simulasi kota hidup.
                        </p>
                    </div>
                    <button
                        type="button"
                        @click="choose3DModalOpen = false"
                        aria-label="Tutup pilihan 3D"
                        class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-[#F3F4F6] text-[#111827] hover:bg-gray-200"
                    >
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                    </button>
                </div>

                <div class="mt-4 grid grid-cols-1 gap-3 sm:grid-cols-2">
                    <!-- Option 1: Real GPS Tracking 3D -->
                    <button
                        type="button"
                        @click="selectAndEnter3D('real')"
                        :class="map3dVariant === 'real' ? 'border-[#0B5338] bg-[#F2FAF6] ring-2 ring-[#0B5338]/20' : 'border-[#DCE7E1] bg-white hover:border-[#0B5338]/50 hover:bg-[#FAFDFB]'"
                        class="group flex flex-col justify-between rounded-2xl border p-4 text-left transition-all"
                    >
                        <div>
                            <div class="flex items-center justify-between gap-2">
                                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-[#0B5338] text-white shadow-xs">
                                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="3 11 22 2 13 21 11 13 3 11"/></svg>
                                </span>
                                <span class="rounded-full bg-[#E8F5EF] px-2 py-0.5 text-[0.65rem] font-extrabold text-[#0B5338]">GPS Nyata</span>
                            </div>
                            <h4 class="mt-3 text-[0.9375rem] font-extrabold text-[#0F172A]">Peta 3D Real GPS</h4>
                            <p class="mt-1 text-[0.76rem] leading-relaxed text-[#4B5563]">
                                Peta jalan &amp; gedung 3D asli sesuai koordinat lokasi Anda, lengkap tracking rute OSRM &amp; Radar Pungli.
                            </p>
                        </div>
                        <span class="mt-3 inline-flex items-center gap-1 text-[0.76rem] font-bold text-[#0B5338]">
                            <span>Buka Real GPS</span>
                            <svg class="h-3.5 w-3.5 transition-transform group-hover:translate-x-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
                        </span>
                    </button>

                    <!-- Option 2: Kota 3D Ilustrasi Hidup -->
                    <button
                        type="button"
                        @click="selectAndEnter3D('diorama')"
                        :class="map3dVariant === 'diorama' ? 'border-[#0B5338] bg-[#F2FAF6] ring-2 ring-[#0B5338]/20' : 'border-[#DCE7E1] bg-white hover:border-[#0B5338]/50 hover:bg-[#FAFDFB]'"
                        class="group flex flex-col justify-between rounded-2xl border p-4 text-left transition-all"
                    >
                        <div>
                            <div class="flex items-center justify-between gap-2">
                                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-gradient-to-br from-[#10B981] to-[#0284C7] text-white shadow-xs">
                                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 22V4a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2v18Z"/><path d="M6 12H4a2 2 0 0 0-2 2v6a2 2 0 0 0 2 2h2"/><path d="M18 9h2a2 2 0 0 1 2 2v9a2 2 0 0 1-2 2h-2"/></svg>
                                </span>
                                <span class="rounded-full bg-[#EFF6FF] px-2 py-0.5 text-[0.65rem] font-extrabold text-[#1D4ED8]">Ilustrasi 60fps</span>
                            </div>
                            <h4 class="mt-3 text-[0.9375rem] font-extrabold text-[#0F172A]">Kota 3D Ilustrasi Hidup</h4>
                            <p class="mt-1 text-[0.76rem] leading-relaxed text-[#4B5563]">
                                Pratinjau arsitektural 3D cerah &amp; bebas lag: skuter, fastback EV, air mancur, bendera &amp; landmark instansi.
                            </p>
                        </div>
                        <span class="mt-3 inline-flex items-center gap-1 text-[0.76rem] font-bold text-[#0B5338]">
                            <span>Buka Ilustrasi 3D</span>
                            <svg class="h-3.5 w-3.5 transition-transform group-hover:translate-x-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
                        </span>
                    </button>
                </div>
            </div>
        </div>

        <!-- MOBILE 95-LOKASI 3D DESTINATION PICKER SHEET -->
        <div
            x-show="mobileDestModalOpen"
            x-cloak
            x-transition.opacity.duration.160ms
            @click.self="mobileDestModalOpen = false"
            @keydown.escape.window="mobileDestModalOpen = false"
            class="fixed inset-0 z-[725] flex items-end justify-center bg-black/45 p-3 backdrop-blur-xs lg:hidden"
        >
            <div x-data="{ destFilter: '' }" class="w-full max-w-md overflow-hidden rounded-3xl border border-[#DCE7E1] bg-white shadow-2xl">
                <div class="flex items-center justify-between border-b border-[#E5EDE8] bg-[#F6FAF8] px-4 py-3">
                    <div>
                        <p class="text-[0.84rem] font-extrabold text-[#0F172A]">Pilih Tujuan 3D Nusantara</p>
                        <p class="text-[0.7rem] text-[#4B5563]" x-text="filtered3DDestinations(destFilter).length + ' lokasi di 19 kota Indonesia'"></p>
                    </div>
                    <button type="button" @click="mobileDestModalOpen = false" aria-label="Tutup daftar lokasi 3D" class="flex h-8 w-8 items-center justify-center rounded-full bg-white text-[#111827]">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                    </button>
                </div>
                <div class="border-b border-[#E5EDE8] p-3">
                    <input type="search" x-model="destFilter" placeholder="Cari kota atau nama instansi..." class="w-full rounded-xl border border-[#DCE7E1] bg-[#F8FBF9] px-3 py-2 text-[0.82rem] text-[#111827]">
                </div>
                <div class="max-h-[56dvh] overflow-y-auto p-2">
                    <template x-for="o in filtered3DDestinations(destFilter)" :key="'m3d-' + o.id">
                        <button
                            type="button"
                            @click="mobileDestModalOpen = false; destFilter = ''; select3DDestination(o)"
                            :class="selectedOffice?.id === o.id ? 'bg-[#E8F5EF] font-bold text-[#0B5338]' : 'text-[#111827] hover:bg-gray-50'"
                            class="flex w-full items-center justify-between gap-2 rounded-xl px-3 py-2.5 text-left text-[0.8rem]"
                        >
                            <div class="min-w-0">
                                <p class="truncate font-semibold" x-text="o.name"></p>
                                <p class="truncate text-[0.7rem] text-[#6B7280]" x-text="o.city + ' · ' + (o.category_label || '')"></p>
                            </div>
                            <span class="shrink-0 rounded-md bg-[#F3F4F6] px-2 py-0.5 text-[0.68rem] font-bold text-[#374151]" x-text="o.city"></span>
                        </button>
                    </template>
                </div>
            </div>
        </div>

        <!-- ===================================================================== -->
        <!-- FULL DETAIL & DENYUT LOKET LIVE MODAL (Full-screen friendly on mobile)-->
        <!-- ===================================================================== -->
        <div
            x-show="detailModalOpen && selectedOffice"
            x-cloak
            x-transition.opacity.duration.150ms
            @click.self="detailModalOpen = false"
            class="fixed inset-0 z-[700] flex items-end justify-center bg-black/45 p-0 backdrop-blur-xs sm:items-center sm:p-4"
        >
            <div class="max-h-[92dvh] w-full max-w-lg overflow-y-auto rounded-t-3xl bg-white shadow-2xl sm:rounded-3xl">
                @include('pages.partials.maps-panel-content')
            </div>
        </div>

        @unless ($isWargaPortal)
            <!-- MOBILE SLIDE-OVER MENU -->
            <div
                x-show="mobileMenuOpen"
                x-cloak
                x-transition.opacity.duration.150ms
                @click.self="mobileMenuOpen = false"
                class="fixed inset-0 z-[710] flex bg-black/45 backdrop-blur-xs lg:hidden"
            >
                <div class="flex h-full w-72 max-w-[84vw] flex-col justify-between bg-white p-5 shadow-2xl">
                    <div>
                        <div class="flex items-center justify-between border-b border-gray-100 pb-4">
                            <span class="text-[1rem] font-extrabold text-[#0B5338]">SAKPINTU</span>
                            <button type="button" @click="mobileMenuOpen = false" aria-label="Tutup menu" class="flex h-9 w-9 items-center justify-center rounded-xl bg-gray-100 text-[#111827]">
                                <i data-lucide="x" class="h-4 w-4"></i>
                            </button>
                        </div>
                        <nav class="mt-4 space-y-1">
                            <a href="{{ route('home') }}" class="flex min-h-[44px] items-center rounded-xl px-3 py-2 text-[0.9rem] font-semibold text-[#1F2937] hover:bg-[#E8F5EF]">Beranda</a>
                            <a href="{{ route('maps') }}" class="flex min-h-[44px] items-center rounded-xl bg-[#E8F5EF] px-3 py-2 text-[0.9rem] font-bold text-[#0B5338]">Peta Layanan Publik</a>
                            <a href="{{ route('diagnose') }}" class="flex min-h-[44px] items-center rounded-xl px-3 py-2 text-[0.9rem] font-semibold text-[#1F2937] hover:bg-[#E8F5EF]">Diagnosa Syarat</a>
                            <a href="{{ route('dompet.ajaib') }}" class="flex min-h-[44px] items-center rounded-xl px-3 py-2 text-[0.9rem] font-semibold text-[#1F2937] hover:bg-[#E8F5EF]">Dompet Ajaib</a>
                            <a href="{{ route('inspector') }}" class="flex min-h-[44px] items-center rounded-xl px-3 py-2 text-[0.9rem] font-semibold text-[#1F2937] hover:bg-[#E8F5EF]">Cek Berkas</a>
                            <a href="{{ route('studio') }}" class="flex min-h-[44px] items-center rounded-xl px-3 py-2 text-[0.9rem] font-semibold text-[#1F2937] hover:bg-[#E8F5EF]">Studio Surat A4</a>
                            <a href="{{ route('edukasi.index') }}" class="flex min-h-[44px] items-center rounded-xl px-3 py-2 text-[0.9rem] font-semibold text-[#1F2937] hover:bg-[#E8F5EF]">Edukasi</a>
                        </nav>
                    </div>
                    <div class="border-t border-gray-100 pt-4">
                        @auth
                            <a href="{{ route('portal.warga') }}" class="flex min-h-[44px] w-full items-center justify-center rounded-xl bg-[#0B5338] text-[0.875rem] font-semibold text-white">Dashboard Warga</a>
                        @else
                            <a href="{{ route('login') }}" class="flex min-h-[44px] w-full items-center justify-center rounded-xl bg-[#0B5338] text-[0.875rem] font-semibold text-white">Masuk ke Akun</a>
                        @endauth
                    </div>
                </div>
            </div>

            <!-- UNIFIED 3D BENTO COLLAPSIBLE LIQUID-GLASS MOBILE DOCK (Same across ALL pages!) -->
            <x-mobile-bottom-dock context="maps" />
        @endunless
    </div>
@endsection

@push('scripts')
<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('sakpintuMaps', (config) => {
            let map = null;
            let streetLayer = null;
            let satelliteLayer = null;
            let satelliteLabelsLayer = null;
            let markersLayer = null;
            let routeLayer = null;
            let userMarker = null;
            let vehicleMarker = null;
            let map3d = null;
            let animFrameId = null;
            let tweenFrameId = null;
            let moveResetTimer = null;
            let resizeTimer = null;
            let searchDebounceTimer = null;
            let activeAbortController = null;
            let routeLatLngs = [];
            let searchSeq = 0;

            const SERVICE_TAG_LABELS = {
                'ktp': 'e-KTP & Kependudukan',
                'ktp-baru': 'Perekaman KTP-el Baru',
                'ktp-hilang': 'Cetak Ulang KTP Hilang',
                'ktp-rusak': 'Ganti KTP Rusak',
                'ktp-ubah-data': 'Perubahan Data KTP',
                'kk': 'Kartu Keluarga',
                'surat-pindah': 'Pindah Datang (SKPWNI)',
                'nib-oss': 'NIB UMKM (OSS)',
                'paspor': 'Imigrasi & Paspor',
                'skck': 'SKCK Kepolisian',
                'surat-kehilangan': 'Surat Kehilangan (STPLK)',
                'sim-kesehatan': 'Tes Kesehatan SIM',
                'sim-psikologi': 'Tes Psikologi SIM',
                'sim-ujian': 'Ujian Teori & Praktik SIM',
                'sim-cetak': 'Cetak Kartu SIM',
                'buat-sim': 'Pembuatan SIM Baru',
                'perpanjang-sim': 'Perpanjangan SIM',
                'stnk': 'Samsat / STNK',
            };

            const loadJsonStorage = (key, fallback) => {
                try {
                    const raw = localStorage.getItem(key);
                    return raw ? JSON.parse(raw) : fallback;
                } catch {
                    return fallback;
                }
            };

            const initialCity = config.initialCity || 'Semarang';
            const initialCenter = config.cityCenters?.[initialCity] || { lat: -6.9932, lng: 110.4203 };

            return {
                cities: config.cities,
                cityCenters: config.cityCenters,
                goalChips: config.goalChips || [],
                query: config.initialQuery || '',
                selectedCity: initialCity,
                serviceFilter: '',
                radarFilter: 'all',
                sortBy: 'relevant',
                maxDistance: '',
                offices: config.initialOffices || [],
                allOffices: config.allOffices || config.initialOffices || [],
                alerts: config.initialAlerts || [],
                intent: null,
                journey: null,
                selectedOffice: null,
                officePhotos: config.officePhotos || {},
                failedExternalPhotoIds: {},
                brokenPhotoIds: {},
                bookmarks: loadJsonStorage('sakpintu:peta:bookmarks', []),
                checkedSteps: loadJsonStorage('sakpintu:peta:checked_steps', {}),

                loading: false,
                searchError: '',
                routeFallbackActive: false,
                pulseSending: false,
                pulseToast: null,
                pulseToastTimer: null,

                mapMode: 'default',
                map3dVariant: 'diorama',
                choose3DModalOpen: false,
                mobileDestModalOpen: false,
                mapBearing: 0,
                map3dTheme: 'day',
                map3dPitchPreset: 'cinema',
                map3dOrbiting: false,
                map3dCameraMode: 'chase',
                map3dRideSpeed: 1,
                map3dSoundEnabled: true,
                show3DRadarDomes: true,
                ride3DProgress: 0,
                arrivalCardOpen: false,
                arrivedOffice: null,
                destCardCollapsed: false,
                layerMenuOpen: false,
                legendOpen: false,
                detailTab: 'detail',
                guidePaneOpen: true,
                mobileSheetSnap: 'half',
                mobileNavMinimized: false,
                mobileNavUserPinned: false,
                lastMobileScrollTop: 0,
                sheetTouchStartY: null,
                travelMode: 'motor',
                routeOptions: [],
                selectedRouteIdx: 0,

                sidebarFilterOpen: false,
                showAllOffices: false,
                detailModalOpen: false,
                satellitePreviewOpen: false,
                mobileMenuOpen: false,
                notifOpen: false,
                navPanelOpen: false,
                searchFocused: false,
                isFullscreen: false,

                userLat: initialCenter.lat,
                userLng: initialCenter.lng,
                gpsActive: false,
                gpsLoading: false,
                gpsDenied: false,
                gpsNoticeTitle: '',
                gpsNoticeDetail: '',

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
                    gpsStateText: 'Pilih moda perjalanan atau buka Google Maps',
                },

                init() {
                    this.$nextTick(() => {
                        this.waitForLeafletAndInit();
                    });
                    window.addEventListener('keydown', (e) => {
                        if (e.key === 'Escape') {
                            this.detailModalOpen = false;
                            this.choose3DModalOpen = false;
                            this.mobileDestModalOpen = false;
                            this.legendOpen = false;
                            this.mobileMenuOpen = false;
                            this.notifOpen = false;
                            this.searchFocused = false;
                            this.sidebarFilterOpen = false;
                        }
                    });
                    window.addEventListener('resize', () => {
                        clearTimeout(resizeTimer);
                        resizeTimer = setTimeout(() => {
                            map?.invalidateSize({ animate: false });
                            map3d?.resize();
                        }, 220);
                    });
                },

                focusSearchBox() {
                    this.$refs.searchInput?.focus();
                    this.searchFocused = true;
                },

                hasActiveFilters() {
                    return this.radarFilter !== 'all' || this.sortBy !== 'relevant' || this.maxDistance !== '' || this.serviceFilter !== '' || this.query.trim() !== '';
                },

                activeServiceKey() {
                    if (this.intent?.key) return this.intent.key;
                    return this.serviceFilter;
                },

                visibleOffices() {
                    return this.showAllOffices ? this.offices : this.offices.slice(0, 5);
                },

                formatKm(km) {
                    if (km === null || km === undefined || km === '') return '-';
                    return Number(km).toFixed(2).replace('.', ',') + ' km';
                },

                shortRadarLabel(level, hasSufficient = true) {
                    if (hasSufficient === false) return 'Belum Cukup Data';
                    if (level === 'green') return 'Aman';
                    if (level === 'yellow') return 'Waspada';
                    if (level === 'red') return 'Ada Laporan';
                    return 'Berisiko Tinggi';
                },

                statusIconName(level, hasSufficient = true) {
                    if (hasSufficient === false) return 'help-circle';
                    if (level === 'green') return 'shield-check';
                    if (level === 'yellow') return 'alert-triangle';
                    if (level === 'red') return 'shield-alert';
                    return 'alert-circle';
                },

                statusBadgeClass(level, hasSufficient = true) {
                    if (hasSufficient === false) return 'bg-gray-100 text-[#374151]';
                    if (level === 'green') return 'bg-[#E8F5EF] text-[#0B5338]';
                    if (level === 'yellow') return 'bg-amber-100 text-amber-800';
                    if (level === 'red') return 'bg-red-100 text-red-700';
                    return 'bg-[#111827] text-white';
                },

                statusBadgeSolidClass(level, hasSufficient = true) {
                    if (hasSufficient === false) return 'bg-gray-600 text-white';
                    if (level === 'green') return 'bg-[#0B5338] text-white';
                    if (level === 'yellow') return 'bg-amber-500 text-white';
                    if (level === 'red') return 'bg-red-600 text-white';
                    return 'bg-[#111827] text-white';
                },

                statusTextClass(level, hasSufficient = true) {
                    if (hasSufficient === false) return 'text-[#374151]';
                    if (level === 'green') return 'text-[#0B5338]';
                    if (level === 'yellow') return 'text-amber-700';
                    if (level === 'red') return 'text-red-700';
                    return 'text-[#111827]';
                },

                officeIconName(type) {
                    const t = (type || '').toLowerCase();
                    if (t === 'mpp') return 'building-2';
                    if (t === 'dukcapil') return 'id-card';
                    if (t === 'polsek' || t === 'satpas') return 'shield';
                    if (t === 'imigrasi') return 'globe';
                    if (t === 'klinik_sim') return 'heart-pulse';
                    return 'landmark';
                },

                officeIconBoxClass(type) {
                    const t = (type || '').toLowerCase();
                    if (t === 'mpp') return 'bg-[#E8F5EF] text-[#0E6245]';
                    if (t === 'dukcapil') return 'bg-[#F3E8FF] text-[#6D28D9]';
                    if (t === 'polsek' || t === 'satpas') return 'bg-[#FFFBEB] text-[#B45309]';
                    if (t === 'imigrasi') return 'bg-[#EFF6FF] text-[#1D4ED8]';
                    return 'bg-[#ECFDF5] text-[#047857]';
                },

                officeServiceTags(office, limit = 6) {
                    const raw = Array.isArray(office?.services) ? office.services : [];
                    if (raw.length === 0) return ['Layanan Publik'];
                    const mapped = raw.map((s) => {
                        const key = String(s).toLowerCase().trim();
                        return SERVICE_TAG_LABELS[key] || (key.charAt(0).toUpperCase() + key.slice(1).replace(/[-_]/g, ' '));
                    });
                    return [...new Set(mapped)].slice(0, limit);
                },

                officeGuideSteps(office) {
                    if (this.journey?.steps?.length > 0) {
                        return this.journey.steps.slice(0, 4).map((s) => s.title);
                    }
                    const cityLabel = office?.city || this.selectedCity;
                    return [
                        'Siapkan e-KTP, KK, dan berkas asli sebelum berangkat',
                        'Cek jam layanan & ketersediaan antrean di ' + (office?.name || 'instansi tujuan'),
                        'Gunakan loket resmi di ' + cityLabel + ' dan minta kuitansi PNBP',
                        'Beri laporan denyut loket setelah kunjungan selesai',
                    ];
                },

                configDiagnoseUrl(office) {
                    const q = office?.type === 'dukcapil' ? 'Buat KTP baru' : (office?.category_label || 'Layanan publik');
                    return `${config.diagnoseUrl}?q=${encodeURIComponent(q)}`;
                },

                markPhotoBroken(id, office = null) {
                    const hasExternal = Boolean((office?.live_photo_url || office?.photo_url) && !this.failedExternalPhotoIds[id]);
                    if (hasExternal) {
                        this.failedExternalPhotoIds = { ...this.failedExternalPhotoIds, [id]: true };
                        return;
                    }
                    this.brokenPhotoIds = { ...this.brokenPhotoIds, [id]: true };
                    this.$nextTick(() => window.refreshLucideIcons?.());
                },

                toggleBookmark(office) {
                    if (!office?.id) return;
                    if (this.isBookmarked(office.id)) {
                        this.bookmarks = this.bookmarks.filter((id) => id !== office.id);
                        this.showPulseToast('Lokasi dihapus dari daftar simpan.', 'ok');
                    } else {
                        this.bookmarks = [...this.bookmarks, office.id];
                        this.showPulseToast('Lokasi disimpan di perangkat Anda.', 'ok');
                    }
                    try { localStorage.setItem('sakpintu:peta:bookmarks', JSON.stringify(this.bookmarks)); } catch {}
                },

                isBookmarked(id) {
                    return this.bookmarks.includes(id);
                },

                toggleStepChecked(stepId) {
                    this.checkedSteps = { ...this.checkedSteps, [stepId]: !this.checkedSteps[stepId] };
                    try { localStorage.setItem('sakpintu:peta:checked_steps', JSON.stringify(this.checkedSteps)); } catch {}
                    this.$nextTick(() => window.refreshLucideIcons?.());
                },

                isStepChecked(stepId) {
                    return Boolean(this.checkedSteps[stepId]);
                },

                async copyAddress(office) {
                    const text = office ? `${office.name}, ${office.address}` : '';
                    if (!text) return;
                    try {
                        await navigator.clipboard.writeText(text);
                        this.showPulseToast('Alamat berhasil disalin.', 'ok');
                    } catch {
                        this.showPulseToast('Salin alamat secara manual dari kartu detail.', 'error');
                    }
                },

                setMobileSheetSnap(snap) {
                    this.mobileSheetSnap = snap;
                    setTimeout(() => {
                        map?.invalidateSize({ animate: false });
                        map3d?.resize();
                    }, 260);
                },

                cycleMobileSheetSnap() {
                    const order = ['collapsed', 'half', 'expanded'];
                    const next = order[(order.indexOf(this.mobileSheetSnap) + 1) % order.length];
                    this.setMobileSheetSnap(next);
                },

                toggleMobileNavDock(minimized) {
                    this.mobileNavMinimized = Boolean(minimized);
                    this.mobileNavUserPinned = Boolean(minimized);
                    this.$nextTick(() => window.refreshLucideIcons?.());
                },

                onSheetTouchStart(event) {
                    this.sheetTouchStartY = event.touches?.[0]?.clientY ?? null;
                },

                onSheetTouchEnd(event) {
                    if (this.sheetTouchStartY === null) return;
                    const endY = event.changedTouches?.[0]?.clientY ?? this.sheetTouchStartY;
                    const dy = endY - this.sheetTouchStartY;
                    this.sheetTouchStartY = null;

                    if (dy < -24) {
                        if (this.mobileSheetSnap === 'collapsed') this.setMobileSheetSnap('half');
                        else if (this.mobileSheetSnap === 'half') this.setMobileSheetSnap('expanded');
                    } else if (dy > 24) {
                        if (this.mobileSheetSnap === 'expanded') this.setMobileSheetSnap('half');
                        else if (this.mobileSheetSnap === 'half') this.setMobileSheetSnap('collapsed');
                    }
                },

                onMobileSheetScroll(event) {
                    const el = event?.target;
                    if (!el) return;
                    const st = el.scrollTop || 0;
                    const scrollingDown = st > this.lastMobileScrollTop + 6;
                    const scrollingUp = st < this.lastMobileScrollTop - 8;

                    // Prevent getting trapped scrolling inside the narrow "collapsed" slit
                    if (this.mobileSheetSnap === 'collapsed' && st > 12) {
                        this.setMobileSheetSnap('half');
                    }

                    // Auto-minimize bottom dock while reading down the list, restore at top unless user explicitly minimized
                    if (scrollingDown && st > 28 && !this.mobileNavMinimized) {
                        this.mobileNavMinimized = true;
                        this.$nextTick(() => window.refreshLucideIcons?.());
                    } else if ((st <= 8 || (scrollingUp && st < 24)) && this.mobileNavMinimized && !this.mobileNavUserPinned) {
                        this.mobileNavMinimized = false;
                        this.$nextTick(() => window.refreshLucideIcons?.());
                    }

                    this.lastMobileScrollTop = st;
                },

                onMobileSheetWheel(event) {
                    if (this.mobileSheetSnap === 'collapsed' && (event?.deltaY || 0) > 10) {
                        this.setMobileSheetSnap('half');
                    }
                },

                set3DTheme(theme) {
                    this.map3dTheme = theme;
                    map3d?.setTheme(theme);
                },

                cycle3DTheme() {
                    const order = ['day', 'sunset', 'night'];
                    const next = order[(order.indexOf(this.map3dTheme) + 1) % order.length];
                    this.set3DTheme(next);
                },

                compact3DEtaText() {
                    const opt = this.routeOptions[this.selectedRouteIdx];
                    if (opt) return `${opt.durationText} · ${opt.distanceText}`;
                    if (this.selectedOffice?.distance_km) {
                        const mins = Math.max(2, Math.round(Number(this.selectedOffice.distance_km) * (this.travelMode === 'jalan' ? 12 : 2.6)));
                        return `${mins} mnt · ${this.formatKm(this.selectedOffice.distance_km)}`;
                    }
                    return 'Siap 3D';
                },

                set3DVehicleAndRide(mode) {
                    this.travelMode = mode;
                    map3d?.setVehicleMode(mode);
                    const target = this.selectedOffice || this.liveNav.targetOffice || this.offices[0];
                    if (!target) return;
                    this.selectedOffice = target;
                    this.liveNav.targetOffice = target;
                    this.liveNav.active = true;
                    if (this.arrivalCardOpen) {
                        this.arrivalCardOpen = false;
                        this.launch3DRideSimulation(true);
                    }
                    // Refresh real OSRM ETA quietly in background without resetting smooth 3D ride
                    this.loadRoutePreview(target, false);
                },

                filtered3DDestinations(keyword = '') {
                    const q = String(keyword || '').trim().toLowerCase();
                    const pool = this.allOffices && this.allOffices.length > 0 ? this.allOffices : this.offices;
                    const list = !q
                        ? pool
                        : pool.filter((o) => (`${o.name} ${o.city} ${o.category_label || ''} ${o.address || ''}`).toLowerCase().includes(q));

                    // Show current city offices first when no filter typed so local spots sit right at top, followed by all Indonesia
                    if (!q) {
                        const local = list.filter((o) => o.city === this.selectedCity);
                        const rest = list.filter((o) => o.city !== this.selectedCity);
                        return [...local, ...rest];
                    }
                    return list;
                },

                async select3DDestination(office) {
                    if (!office) return;
                    const cityChanged = office.city && office.city !== this.selectedCity;
                    if (cityChanged) {
                        this.selectedCity = office.city;
                        if (!this.gpsActive && this.cityCenters?.[office.city]) {
                            this.userLat = this.cityCenters[office.city].lat;
                            this.userLng = this.cityCenters[office.city].lng;
                            this.renderUserMarker();
                            map?.setView([this.userLat, this.userLng], 12);
                        }
                        const cityOffices = (this.allOffices || []).filter((o) => o.city === office.city);
                        if (cityOffices.length > 0) this.offices = cityOffices;
                    }

                    this.selectedOffice = office;
                    this.liveNav.targetOffice = office;
                    this.liveNav.active = true;
                    this.arrivalCardOpen = false;
                    this.routeOptions = [];
                    this.sync3DOverlays();
                    this.liveNav.currentInstruction = `Menuju ${office.name}`;

                    await this.loadRoutePreview(office, false);
                    this.launch3DRideSimulation(true);
                },

                set3DCameraMode(mode) {
                    this.map3dCameraMode = mode;
                    map3d?.setCameraMode(mode);
                },

                cycle3DCameraMode() {
                    const order = ['chase', 'drone', 'orbit'];
                    const next = order[(order.indexOf(this.map3dCameraMode) + 1) % order.length];
                    this.set3DCameraMode(next);
                },

                toggle3DRideSpeed() {
                    this.map3dRideSpeed = this.map3dRideSpeed === 1 ? 2 : 1;
                    map3d?.setRideSpeed(this.map3dRideSpeed);
                },

                toggle3DSound() {
                    this.map3dSoundEnabled = !this.map3dSoundEnabled;
                    map3d?.setSoundEnabled(this.map3dSoundEnabled);
                },

                dismissArrivalCard() {
                    this.arrivalCardOpen = false;
                },

                replay3DRide() {
                    this.arrivalCardOpen = false;
                    this.launch3DRideSimulation(true);
                },

                cycle3DPitch() {
                    const order = ['cinema', 'iso', 'flat'];
                    const next = order[(order.indexOf(this.map3dPitchPreset) + 1) % order.length];
                    this.map3dPitchPreset = next;
                    map3d?.setPitchPreset(next);
                },

                rotate3D(delta) {
                    map3d?.rotateBy(delta);
                },

                toggle3DOrbit() {
                    if (!map3d) return;
                    this.map3dOrbiting = Boolean(map3d.toggleAutoOrbit());
                    this.$nextTick(() => window.refreshLucideIcons?.());
                },

                flyToNext3DOffice() {
                    if (!map3d) return;
                    const nextOffice = map3d.flyToNextOffice();
                    if (nextOffice) {
                        this.selectedOffice = nextOffice;
                        this.detailTab = 'detail';
                        this.guidePaneOpen = true;
                        this.fetchLivePlaceForOffice(nextOffice);
                        this.$nextTick(() => window.refreshLucideIcons?.());
                    }
                },

                activeRouteSummaryText() {
                    const opt = this.routeOptions[this.selectedRouteIdx];
                    if (!opt) return '';
                    return `${opt.durationText} · ${opt.distanceText} (${this.travelModeLabel()})`;
                },

                primaryAlertTitle() {
                    if (this.alerts.length > 0) {
                        const a = this.alerts[0];
                        return `${a.office_name}: ${a.status_label}`;
                    }
                    return 'Belum ada gangguan loket aktif di ' + (this.selectedCity === 'Semua' ? 'wilayah ini' : this.selectedCity);
                },

                primaryAlertMeta() {
                    if (this.alerts.length > 0) {
                        const a = this.alerts[0];
                        return `${a.active_reports} laporan warga · ${a.last_updated}`;
                    }
                    return 'Kondisi layanan terpantau normal · Data kontribusi warga';
                },

                openPrimaryAlert() {
                    if (this.alerts.length > 0) {
                        const target = this.offices.find((o) => o.id === this.alerts[0].office_id);
                        if (target) {
                            this.focusOffice(target);
                            this.detailModalOpen = true;
                            return;
                        }
                    }
                    const dukcapil = this.offices.find((o) => (o.type || '').toLowerCase() === 'dukcapil') || this.offices[0];
                    if (dukcapil) {
                        this.focusOffice(dukcapil);
                        this.detailModalOpen = true;
                    }
                },

                fallbackOfficePhotoUrl(office) {
                    const t = (office?.type || '').toLowerCase();
                    if (this.officePhotos[t]) return this.officePhotos[t];
                    if (t === 'mpp') return this.officePhotos.mpp;
                    if (t === 'dukcapil') return this.officePhotos.dukcapil;
                    if (t === 'polsek') return this.officePhotos.polsek || this.officePhotos.satpas;
                    if (t === 'imigrasi') return this.officePhotos.imigrasi || this.officePhotos.dukcapil;
                    if (t === 'klinik_sim') return this.officePhotos.klinik_sim || this.officePhotos.satpas;
                    return this.officePhotos.mpp;
                },

                officePhotoUrl(office) {
                    if (!office) return this.officePhotos.mpp;
                    if (!this.failedExternalPhotoIds[office.id]) {
                        if (office.live_photo_url) return office.live_photo_url;
                        if (office.photo_url) return office.photo_url;
                    }
                    return this.fallbackOfficePhotoUrl(office);
                },

                isRealBuildingPhoto(office) {
                    if (!office || this.failedExternalPhotoIds[office.id]) return false;
                    return Boolean(
                        office.live_photo_url
                        || (office.photo_url && ['official_gov', 'wikimedia_commons', 'local_real', 'google_places'].includes(office.photo_status))
                    );
                },

                photoBadgeLabel(office) {
                    if (!office || this.failedExternalPhotoIds[office.id]) return 'Ilustrasi Gedung';
                    if (office.live_photo_url || office.photo_status === 'google_places') return 'Foto Asli · Google Maps';
                    if (office.photo_url && office.photo_status === 'official_gov') return 'Foto Resmi Instansi';
                    if (office.photo_url && office.photo_status === 'wikimedia_commons') return 'Foto Asli · Wikimedia';
                    if (office.photo_url && office.photo_status === 'local_real') return 'Foto Asli Lokasi';
                    return 'Ilustrasi Gedung';
                },

                streetViewUrl(office) {
                    if (!office) return '#';
                    if (office.street_view_url) return office.street_view_url;
                    return `https://www.google.com/maps/@?api=1&map_action=pano&viewpoint=${office.lat},${office.lng}&fov=90`;
                },

                async fetchLivePlaceForOffice(office) {
                    if (!config.googlePlacesConfigured || !office?.id || office._livePlaceLoaded) return;
                    try {
                        const res = await fetch(`${config.livePlaceUrlBase}/${office.id}/live-place`, {
                            headers: { 'Accept': 'application/json' },
                        });
                        if (!res.ok) return;
                        const data = await res.json();
                        if (!data?.configured || !data?.found) return;

                        const firstPhoto = Array.isArray(data.photos) && data.photos.length > 0 ? data.photos[0] : null;
                        const attrName = firstPhoto?.attributions?.[0]?.name || 'Kontributor Google Maps';
                        const enriched = {
                            ...office,
                            _livePlaceLoaded: true,
                            live_photo_url: firstPhoto?.proxy_url || office.live_photo_url || null,
                            photo_status: firstPhoto ? 'google_places' : office.photo_status,
                            photo_attribution: firstPhoto ? `Foto oleh ${attrName} (Google Maps)` : office.photo_attribution,
                            google_maps_url: data.google_maps_uri || office.google_maps_url,
                            phone: data.phone || office.phone,
                            website_uri: data.website_uri || office.website_uri,
                            google_rating: data.rating ?? null,
                            google_rating_count: data.user_rating_count ?? null,
                        };

                        this.offices = this.offices.map((o) => (o.id === office.id ? enriched : o));
                        if (this.selectedOffice?.id === office.id) {
                            this.selectedOffice = enriched;
                        }
                    } catch {}
                },

                travelModeLabel() {
                    if (this.travelMode === 'mobil') return 'Mobil';
                    if (this.travelMode === 'jalan') return 'Jalan Kaki';
                    return 'Motor';
                },

                autocompleteItems() {
                    const q = (this.query || '').trim().toLowerCase();
                    const items = [];

                    const naturalSuggestions = [
                        { key: 's-ktp-pwt', title: 'Buat KTP di Purwokerto', subtitle: 'Syarat, langkah & instansi Dindukcapil/MPP Banyumas', badge: 'Panduan', q: 'buat KTP di Purwokerto', service: 'ktp' },
                        { key: 's-ktp-hilang', title: 'KTP Hilang / Rusak', subtitle: 'Urutan Polsek (STPLK) → Disdukcapil / MPP', badge: 'Panduan', q: 'KTP hilang', service: 'ktp' },
                        { key: 's-sim-baru', title: 'Buat SIM Baru', subtitle: 'Tes Kesehatan → Ujian Satpas → Cetak Kartu', badge: 'Panduan', q: 'ingin buat SIM baru', service: 'sim' },
                        { key: 's-sim-perpanjang', title: 'Perpanjang SIM', subtitle: 'Klinik Kesehatan & MPP / Satpas (PP 76/2020)', badge: 'Panduan', q: 'perpanjang SIM', service: 'sim' },
                        { key: 's-paspor', title: 'Buat / Ganti Paspor', subtitle: 'Antrean M-Paspor & Kantor Imigrasi', badge: 'Panduan', q: 'bikin paspor', service: 'paspor' },
                        { key: 's-skck', title: 'Buat SKCK', subtitle: 'Loket SKCK Polsek / Polresta (PNBP Rp 30.000)', badge: 'Panduan', q: 'buat skck', service: 'skck' },
                        { key: 's-nib', title: 'Daftar NIB UMKM (OSS)', subtitle: 'Pendampingan gratis Rp 0 di loket MPP', badge: 'Panduan', q: 'nib umkm', service: 'nib' },
                    ];

                    naturalSuggestions.forEach((s) => {
                        if (!q || s.title.toLowerCase().includes(q) || s.q.toLowerCase().includes(q) || s.subtitle.toLowerCase().includes(q)) {
                            items.push({ ...s, kind: 'goal' });
                        }
                    });

                    if (q.length >= 1) {
                        this.offices
                            .filter((o) => (o.name + ' ' + o.city + ' ' + o.category_label + ' ' + (o.address || '')).toLowerCase().includes(q))
                            .slice(0, 4)
                            .forEach((o) => {
                                items.push({
                                    key: 'office-' + o.id,
                                    kind: 'office',
                                    title: o.name,
                                    subtitle: `${o.city} · ${o.category_label}`,
                                    badge: this.shortRadarLabel(o.radar_level, o.has_sufficient_data),
                                    office: o,
                                });
                            });
                    }

                    return items.slice(0, 7);
                },

                selectAutocomplete(item) {
                    this.searchFocused = false;
                    this.$refs.searchInput?.blur();
                    if (item.kind === 'goal') {
                        this.pickQuickChip(item.q, item.service || '');
                    } else if (item.kind === 'office' && item.office) {
                        this.query = item.office.name;
                        this.focusOffice(item.office);
                    }
                },

                onQueryInput() {
                    clearTimeout(searchDebounceTimer);
                    if (this.query.trim() === '') {
                        this.serviceFilter = '';
                        this.intent = null;
                        this.journey = null;
                        searchDebounceTimer = setTimeout(() => this.runSearch({ resetSelection: true }), 220);
                    }
                },

                applyClarification(cl) {
                    const citySuffix = this.selectedCity && this.selectedCity !== 'Semua' ? ` di ${this.selectedCity}` : '';
                    this.query = cl.query + citySuffix;
                    this.runSearch({ resetSelection: false });
                },

                vehicleSvgHtml() {
                    const isCar = this.travelMode === 'mobil';
                    const isWalk = this.travelMode === 'jalan';
                    const bgGrad = isCar
                        ? 'linear-gradient(145deg,#EFF6FF 0%,#DBEAFE 100%)'
                        : isWalk
                            ? 'linear-gradient(145deg,#FFFBEB 0%,#FEF3C7 100%)'
                            : 'linear-gradient(145deg,#ECFDF5 0%,#D1FAE5 100%)';
                    const borderCol = isCar ? '#2563EB' : (isWalk ? '#D97706' : '#059669');
                    const svg = isCar
                        ? '<svg width="24" height="24" viewBox="0 0 28 28" fill="none"><path d="M7.5 10.2C8.1 8.8 9.4 8 11 8H17C18.6 8 19.9 8.8 20.5 10.2L22 14H6L7.5 10.2Z" fill="#3B82F6"/><path d="M9.2 10.5C9.6 9.7 10.3 9.2 11.2 9.2H16.8C17.7 9.2 18.4 9.7 18.8 10.5L19.8 13.4H8.2L9.2 10.5Z" fill="#E0F2FE"/><rect x="3.5" y="13.2" width="21" height="7.6" rx="3.2" fill="#2563EB"/><circle cx="7.4" cy="17" r="1.5" fill="#FEF08A"/><circle cx="20.6" cy="17" r="1.5" fill="#FEF08A"/><rect x="6" y="19.8" width="4" height="3.2" rx="1.6" fill="#0F172A"/><rect x="18" y="19.8" width="4" height="3.2" rx="1.6" fill="#0F172A"/></svg>'
                        : isWalk
                            ? '<svg width="23" height="23" viewBox="0 0 28 28" fill="none"><circle cx="14.5" cy="6.5" r="2.8" fill="#F59E0B"/><path d="M14 10.5L11.5 16L8.5 22.5M14 10.5L16.8 16.5L19.5 22.5" stroke="#D97706" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"/><path d="M9.5 12.8L14 10.8L18.5 13.8" stroke="#EA580C" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/></svg>'
                            : '<svg width="24" height="24" viewBox="0 0 28 28" fill="none"><circle cx="7.5" cy="19.5" r="4" fill="#1E293B" stroke="#E2E8F0" stroke-width="1.2"/><circle cx="7.5" cy="19.5" r="1.5" fill="#94A3B8"/><circle cx="20.5" cy="19.5" r="4" fill="#1E293B" stroke="#E2E8F0" stroke-width="1.2"/><circle cx="20.5" cy="19.5" r="1.5" fill="#94A3B8"/><path d="M7.5 19.5H13.5L17 11.5H20.5L22.5 19.5" stroke="#059669" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"/><path d="M8.5 14C10.5 11.8 14 11.5 16.8 12.2L14 18H8.2C7.4 16.8 7.5 15.1 8.5 14Z" fill="#10B981"/><path d="M16.2 8.5H19.5L21 12" stroke="#047857" stroke-width="2.1" stroke-linecap="round"/><circle cx="21.5" cy="11.5" r="1.7" fill="#FDE047"/></svg>';

                    const ringClass = (this.liveNav.moving || this.liveNav.simulating) ? 'sakpintu-vehicle-badge' : '';
                    return `<div class="${ringClass}" style="width:44px;height:44px;border-radius:9999px;background:${bgGrad};border:3px solid ${borderCol};box-shadow:inset 0 2px 3px rgba(255,255,255,0.9), 0 8px 20px rgba(15,23,42,0.28);display:flex;align-items:center;justify-content:center;">${svg}</div>`;
                },

                onSearchBlur() {
                    setTimeout(() => { this.searchFocused = false; }, 160);
                },

                submitSearch() {
                    this.searchFocused = false;
                    this.$refs.searchInput?.blur();
                    this.selectedOffice = null;
                    this.navPanelOpen = false;
                    if (this.liveNav.active) this.stopLiveNavigation(false);
                    this.runSearch({ resetSelection: true });
                },

                pickQuickChip(chipQuery, serviceKey = '') {
                    this.query = chipQuery;
                    this.serviceFilter = serviceKey;
                    this.searchFocused = false;
                    this.$refs.searchInput?.blur();
                    this.selectedOffice = null;
                    this.navPanelOpen = false;
                    this.routeOptions = [];
                    if (this.liveNav.active) this.stopLiveNavigation(false);
                    routeLayer?.clearLayers();
                    map3d?.setRouteGeoJson(null);
                    this.runSearch({ resetSelection: true });
                },

                waitForLeafletAndInit() {
                    if (window.L) {
                        this.initMap();
                        this.runSearch();
                        return;
                    }
                    window.addEventListener('sakpintu:leaflet-ready', () => {
                        this.initMap();
                        this.runSearch();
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
                    this.renderUserMarker();

                    requestAnimationFrame(() => map?.invalidateSize({ animate: false }));
                    setTimeout(() => map?.invalidateSize({ animate: false }), 160);
                },

                open3DModePicker() {
                    this.choose3DModalOpen = true;
                },

                async selectAndEnter3D(variant = 'diorama') {
                    this.map3dVariant = variant === 'real' ? 'real' : 'diorama';
                    this.choose3DModalOpen = false;
                    if (this.mapMode === '3d') {
                        await this.switch3DVariant(this.map3dVariant);
                        return;
                    }
                    await this.setMapMode('3d');
                },

                async switch3DVariant(variant = 'diorama') {
                    const next = variant === 'real' ? 'real' : 'diorama';
                    this.map3dVariant = next;
                    if (!map3d) return;
                    const target = this.selectedOffice || this.liveNav.targetOffice || this.offices[0] || null;
                    await map3d.setEngineVariant(next, {
                        lat: target ? Number(target.lat) : this.userLat,
                        lng: target ? Number(target.lng) : this.userLng,
                        zoom: 16.0,
                        targetOffice: target,
                    });
                    map3d.setTheme(this.map3dTheme);
                    map3d.setVehicleMode(this.travelMode);
                    this.sync3DOverlays();
                    if (target) {
                        this.launch3DRideSimulation(true);
                    }
                },

                async setMapMode(mode) {
                    this.layerMenuOpen = false;
                    if (this.mapMode === mode) return;

                    const prevMode = this.mapMode;
                    this.mapMode = mode;

                    if (mode === '3d') {
                        // Cleanly close any open 2D popups/drawers so 3D entry is 100% spotless
                        this.legendOpen = false;
                        this.searchFocused = false;
                        this.sidebarFilterOpen = false;
                        this.notifOpen = false;
                        this.mobileMenuOpen = false;
                        this.detailModalOpen = false;
                        this.navPanelOpen = false;
                        this.destCardCollapsed = false;

                        const mppOffice = this.offices.find((o) => (o.type || '').toLowerCase() === 'mpp');
                        const targetOffice = this.selectedOffice || mppOffice || this.offices[0] || null;
                        if (targetOffice && !this.selectedOffice) {
                            this.selectedOffice = targetOffice;
                        }
                        this.arrivalCardOpen = false;
                        this.mobileNavMinimized = true;
                        const center = targetOffice
                            ? { lat: Number(targetOffice.lat), lng: Number(targetOffice.lng) }
                            : (map ? map.getCenter() : { lat: this.userLat, lng: this.userLng });

                        return new Promise((resolveMode) => {
                            this.$nextTick(() => {
                                requestAnimationFrame(async () => {
                                    if (!map3d && window.createSakpintu3DMap && this.$refs.map3dContainer) {
                                        map3d = window.createSakpintu3DMap(this.$refs.map3dContainer, {
                                            variant: this.map3dVariant,
                                            onOfficeClick: (office) => this.select3DDestination(office),
                                            onRotate: (bearing) => { this.mapBearing = Math.round(bearing || 0); },
                                            onOrbitChange: (active) => { this.map3dOrbiting = Boolean(active); },
                                            onRideProgress: ({ progress }) => {
                                                this.ride3DProgress = progress;
                                                const approachSteps = this.liveNav.steps.length > 4
                                                    ? this.liveNav.steps.slice(-4)
                                                    : this.liveNav.steps;
                                                if (approachSteps.length > 0) {
                                                    const idx = Math.min(approachSteps.length - 1, Math.floor(progress * approachSteps.length));
                                                    this.liveNav.currentInstruction = approachSteps[idx];
                                                }
                                            },
                                            onRideArrive: (office) => {
                                                this.liveNav.simulating = false;
                                                this.liveNav.moving = false;
                                                this.ride3DProgress = 1;
                                                this.arrivedOffice = office || this.liveNav.targetOffice || this.selectedOffice;
                                                this.arrivalCardOpen = true;
                                                this.liveNav.currentInstruction = `Anda telah tiba di ${this.arrivedOffice?.name || 'instansi tujuan'}`;
                                                this.$nextTick(() => window.refreshLucideIcons?.());
                                            },
                                        });
                                        await map3d.init({
                                            lat: center.lat,
                                            lng: center.lng,
                                            zoom: 16.4,
                                            targetOffice,
                                        });
                                        map3d.setSoundEnabled(this.map3dSoundEnabled);
                                        map3d.setTheme(this.map3dTheme);
                                    } else if (map3d) {
                                        await map3d.setEngineVariant(this.map3dVariant, {
                                            lat: center.lat,
                                            lng: center.lng,
                                            zoom: 16.2,
                                            targetOffice,
                                        });
                                        map3d.setActive(true);
                                        map3d.resize();
                                        map3d.setTheme(this.map3dTheme);
                                    }
                                    this.sync3DOverlays();

                                    // Start our instant Three.js 3D Architectural Preview Cruise on Frame 1 + fetch real OSRM ETA in parallel!
                                    if (targetOffice) {
                                        this.liveNav.active = true;
                                        this.liveNav.targetOffice = targetOffice;
                                        this.liveNav.currentInstruction = `Menuju ${targetOffice.name}`;
                                        this.launch3DRideSimulation(true);
                                        this.loadRoutePreview(targetOffice, false);
                                    }

                                    this.$nextTick(() => window.refreshLucideIcons?.());
                                    resolveMode();
                                });
                            });
                        });
                    }

                    if (prevMode === '3d' && map3d) {
                        map3d.stopRideSimulation?.(true);
                        map3d.setActive?.(false);
                        this.map3dOrbiting = false;
                        this.arrivalCardOpen = false;
                        this.destCardCollapsed = false;
                        this.detailModalOpen = false;
                        this.navPanelOpen = false;
                        this.liveNav.active = false;
                        this.liveNav.simulating = false;
                        this.liveNav.moving = false;
                        this.mobileNavMinimized = false;
                        if (map) {
                            const v = map3d.getView();
                            if (v) map.setView([v.lat, v.lng], Math.min(15, Math.max(12, v.zoom - 1)), { animate: false });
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

                toggleFullscreen() {
                    const el = this.$refs.mapViewport;
                    if (!el) return;
                    if (!document.fullscreenElement) {
                        el.requestFullscreen?.().then(() => {
                            this.isFullscreen = true;
                            setTimeout(() => map?.invalidateSize({ animate: false }), 150);
                        }).catch(() => {});
                    } else {
                        document.exitFullscreen?.().then(() => {
                            this.isFullscreen = false;
                            setTimeout(() => map?.invalidateSize({ animate: false }), 150);
                        }).catch(() => {});
                    }
                },

                resetNorth() {
                    if (this.mapMode === '3d' && map3d?.resetNorth) {
                        map3d.resetNorth();
                    }
                    this.mapBearing = 0;
                    if (map) {
                        map.setView([this.userLat, this.userLng], Math.max(12, map.getZoom()), { animate: true });
                    }
                    this.showPulseToast('Arah peta kembali ke Utara.', 'ok');
                },

                sync3DOverlays(routeGeoJson = null) {
                    if (!map3d) return;
                    const journeySteps = (this.journey?.steps || []).filter((s) => s.office);
                    const markersPool = this.map3dVariant === 'real' && this.allOffices?.length > 0 ? this.allOffices : this.offices;
                    map3d.setMarkers(markersPool, journeySteps.length ? journeySteps : null, this.selectedOffice?.id ?? null);
                    const activeOpt = this.routeOptions[this.selectedRouteIdx];
                    map3d.setRouteGeoJson(routeGeoJson || activeOpt?.geometry || null);
                },

                resetFilters() {
                    this.radarFilter = 'all';
                    this.serviceFilter = '';
                    this.sortBy = 'relevant';
                    this.maxDistance = '';
                    this.query = '';
                    this.intent = null;
                    this.journey = null;
                    this.selectedOffice = null;
                    this.runSearch({ resetSelection: true });
                },

                zoomIn() {
                    this.mapMode === '3d' ? map3d?.zoomIn() : map?.zoomIn();
                },

                zoomOut() {
                    this.mapMode === '3d' ? map3d?.zoomOut() : map?.zoomOut();
                },

                onCityChange() {
                    this.gpsActive = false;
                    this.gpsDenied = false;
                    this.selectedOffice = null;
                    this.navPanelOpen = false;
                    if (this.liveNav.active) this.stopLiveNavigation(false);
                    if (this.selectedCity !== 'Semua' && this.cityCenters[this.selectedCity]) {
                        this.userLat = this.cityCenters[this.selectedCity].lat;
                        this.userLng = this.cityCenters[this.selectedCity].lng;
                        this.renderUserMarker();
                        map?.setView([this.userLat, this.userLng], 12);
                        if (this.mapMode === '3d') map3d?.setView({ lat: this.userLat, lng: this.userLng, zoom: 15.8 });
                    } else {
                        map?.setView([-2.5, 118.0], 5);
                        if (this.mapMode === '3d') map3d?.setView({ lat: -2.5, lng: 118.0, zoom: 5, pitch: 20 });
                    }
                    this.runSearch({ resetSelection: true });
                },

                locateUser() {
                    if (!navigator.geolocation) {
                        this.gpsDenied = true;
                        this.gpsNoticeTitle = 'Browser tidak mendukung GPS';
                        this.gpsNoticeDetail = 'Pilih kota secara manual di menu atas peta untuk melihat instansi terdekat.';
                        this.showPulseToast('Browser tidak mendukung GPS · pilih kota manual.', 'error');
                        return;
                    }
                    if (!window.isSecureContext && !['localhost', '127.0.0.1'].includes(window.location.hostname)) {
                        this.gpsDenied = true;
                        this.gpsNoticeTitle = 'GPS butuh koneksi aman (HTTPS)';
                        this.gpsNoticeDetail = 'Akses via HTTPS atau localhost agar browser mengizinkan lokasi GPS. Sementara Anda bisa pilih kota manual.';
                        this.showPulseToast('GPS butuh HTTPS / localhost · gunakan pilihan kota manual.', 'error');
                        return;
                    }

                    this.gpsLoading = true;
                    this.gpsDenied = false;

                    const applyPosition = (pos) => {
                        this.gpsLoading = false;
                        this.gpsActive = true;
                        this.gpsDenied = false;
                        this.selectedCity = 'Semua';
                        this.userLat = pos.coords.latitude;
                        this.userLng = pos.coords.longitude;
                        this.renderUserMarker();
                        map?.setView([this.userLat, this.userLng], 13);
                        if (this.mapMode === '3d') map3d?.setView({ lat: this.userLat, lng: this.userLng, zoom: 14 });
                        this.showPulseToast('Lokasi GPS Anda aktif untuk jarak dan rute akurat.', 'ok');
                        this.runSearch();
                    };

                    const handleFinalError = (err) => {
                        this.gpsLoading = false;
                        this.gpsDenied = true;
                        const code = err?.code;
                        if (code === 1) {
                            this.gpsNoticeTitle = 'Izin lokasi diblokir di browser';
                            this.gpsNoticeDetail = 'Klik ikon pengaturan/lokasi di sebelah kiri alamat URL browser Anda → pilih Izinkan Lokasi, lalu tekan GPS Saya lagi.';
                            this.showPulseToast('Izin lokasi browser diblokir · klik ikon info di address bar untuk mengizinkan.', 'error');
                        } else if (code === 2) {
                            this.gpsNoticeTitle = 'Sinyal lokasi perangkat belum aktif';
                            this.gpsNoticeDetail = 'Aktifkan Location Services di Windows/HP Anda, atau langsung pilih kota manual di atas peta.';
                            this.showPulseToast('Lokasi perangkat belum aktif · nyalakan Location Windows/HP atau pilih kota manual.', 'error');
                        } else {
                            this.gpsNoticeTitle = 'Waktu pencarian GPS habis';
                            this.gpsNoticeDetail = 'Pastikan koneksi internet/GPS aktif lalu coba lagi, atau pilih kota manual di atas peta.';
                            this.showPulseToast('Waktu pencarian GPS habis · coba lagi atau pilih kota manual.', 'error');
                        }
                    };

                    // Attempt 1: Accurate GPS; if OS desktop/indoor returns POSITION_UNAVAILABLE or TIMEOUT, auto-retry via network/Wi-Fi!
                    navigator.geolocation.getCurrentPosition(
                        applyPosition,
                        (err) => {
                            if (err && err.code !== 1) {
                                navigator.geolocation.getCurrentPosition(
                                    applyPosition,
                                    handleFinalError,
                                    { enableHighAccuracy: false, timeout: 10000, maximumAge: 300000 }
                                );
                            } else {
                                handleFinalError(err);
                            }
                        },
                        { enableHighAccuracy: true, timeout: 7000, maximumAge: 60000 }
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
                        html: `<div style="width:18px;height:18px;border-radius:9999px;background:#2563EB;border:3px solid #FFFFFF;box-shadow:0 0 0 7px rgba(37,99,235,0.22);"></div>`,
                        iconSize: [18, 18],
                        iconAnchor: [9, 9],
                    });
                    userMarker = L.marker([this.userLat, this.userLng], { icon, zIndexOffset: 900 })
                        .addTo(map)
                        .bindPopup('<strong>Titik Lokasi Referensi</strong>');
                },

                async runSearch(opts = {}) {
                    const seq = ++searchSeq;
                    const resetSelection = Boolean(opts?.resetSelection);
                    if (activeAbortController) activeAbortController.abort();
                    activeAbortController = new AbortController();

                    this.loading = true;
                    this.searchError = '';

                    const params = new URLSearchParams({
                        q: this.query,
                        city: this.selectedCity,
                        service: this.serviceFilter,
                        radar: this.radarFilter,
                        sort: this.sortBy,
                    });
                    if (this.maxDistance) params.set('max_distance', this.maxDistance);
                    if (this.gpsActive) {
                        params.set('lat', String(this.userLat));
                        params.set('lng', String(this.userLng));
                    }

                    try {
                        const res = await fetch(`${config.searchUrl}?${params.toString()}`, {
                            signal: activeAbortController.signal,
                            headers: { 'Accept': 'application/json' },
                        });
                        if (!res.ok) throw new Error('HTTP ' + res.status);
                        const data = await res.json();
                        if (seq !== searchSeq) return;

                        // If user typed a city inside the query (e.g. "buat KTP di Purwokerto"), sync selectedCity & map center!
                        if (data.detected_city && data.detected_city !== this.selectedCity && this.cityCenters[data.detected_city]) {
                            this.selectedCity = data.detected_city;
                            if (!this.gpsActive) {
                                this.userLat = this.cityCenters[data.detected_city].lat;
                                this.userLng = this.cityCenters[data.detected_city].lng;
                                this.renderUserMarker();
                            }
                        }

                        this.offices = data.offices || [];
                        this.alerts = data.alerts || [];
                        this.intent = data.intent || null;
                        this.journey = data.journey || null;

                        if (resetSelection) {
                            this.selectedOffice = null;
                        } else if (this.selectedOffice) {
                            const fresh = this.offices.find((o) => o.id === this.selectedOffice.id);
                            if (fresh) {
                                this.selectedOffice = { ...fresh };
                            }
                        }

                        this.renderMapPins(true);

                        const officeSteps = (this.journey?.steps || []).filter((s) => s.office);
                        if (officeSteps.length > 0) {
                            await this.drawJourneyRoute(officeSteps, seq);
                        } else if (!this.liveNav.active && !this.selectedOffice) {
                            routeLayer?.clearLayers();
                            map3d?.setRouteGeoJson(null);
                        }

                        if (seq === searchSeq && this.mapMode === '3d') {
                            this.sync3DOverlays();
                        }

                        this.$nextTick(() => window.refreshLucideIcons?.());
                    } catch (e) {
                        if (e?.name === 'AbortError') return;
                        this.searchError = 'Gagal memuat data instansi. Periksa koneksi lalu coba lagi.';
                    } finally {
                        if (seq === searchSeq) this.loading = false;
                    }
                },

                clearJourney() {
                    this.query = '';
                    this.serviceFilter = '';
                    this.intent = null;
                    this.journey = null;
                    this.selectedOffice = null;
                    this.navPanelOpen = false;
                    this.searchFocused = false;
                    routeLayer?.clearLayers();
                    map3d?.setRouteGeoJson(null);
                    this.runSearch({ resetSelection: true });
                },

                telemetryToneClasses(tone) {
                    if (tone === 'critical') return 'border-red-200 bg-red-50 text-red-900';
                    if (tone === 'warning') return 'border-amber-200 bg-amber-50 text-amber-900';
                    return 'border-[#0E6245]/25 bg-[#E8F5EF] text-[#0B5338]';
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
                            this.showPulseToast(res.status === 429 ? 'Terlalu sering mengirim denyut. Coba lagi sebentar.' : 'Denyut belum bisa dikirim.', 'error');
                            return;
                        }

                        const data = await res.json();
                        const officeId = data.office_id;
                        this.offices = this.offices.map((o) => (o.id === officeId ? { ...o, telemetry: data.telemetry } : o));
                        if (this.selectedOffice?.id === officeId) {
                            this.selectedOffice = { ...this.selectedOffice, telemetry: data.telemetry };
                        }
                        this.alerts = data.alerts || [];
                        this.renderMapPins(false);
                        this.showPulseToast(
                            data.gps_verified
                                ? 'Terima kasih. Denyut terverifikasi GPS dan memperbarui radar.'
                                : 'Denyut tercatat. Aktifkan GPS agar terverifikasi di lokasi.',
                            'ok'
                        );
                    } catch {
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
                        clean_rate: 92,
                        opening_hours: '08.00 - 15.00',
                        type: 'mpp',
                    };
                    this.focusOffice(target);
                    this.openNavigationBoard(target);
                },

                closeSelectedOffice() {
                    this.selectedOffice = null;
                    this.detailModalOpen = false;
                    if (!this.navPanelOpen && !this.liveNav.active) {
                        this.routeOptions = [];
                        this.stopVehicleAnimation();
                        if (!this.journey) {
                            routeLayer?.clearLayers();
                            map3d?.setRouteGeoJson(null);
                        }
                    }
                },

                pinColorHex(level) {
                    if (level === 'green') return '#0E7A50';
                    if (level === 'yellow') return '#D97706';
                    if (level === 'red') return '#DC2626';
                    return '#111827';
                },

                categoryPinStyle(type) {
                    const t = (type || '').toLowerCase();
                    if (t === 'klinik_sim') {
                        return {
                            bg: 'linear-gradient(145deg,#FFF1F2 0%,#FFE4E6 100%)',
                            svg: '<svg width="21" height="21" viewBox="0 0 28 28" fill="none"><rect x="4" y="4" width="20" height="20" rx="6" fill="#EF4444"/><rect x="4" y="4" width="20" height="10" rx="6" fill="rgba(255,255,255,0.22)"/><rect x="11.5" y="7.5" width="5" height="13" rx="1.6" fill="#FFFFFF"/><rect x="7.5" y="11.5" width="13" height="5" rx="1.6" fill="#FFFFFF"/></svg>',
                        };
                    }
                    if (t === 'dukcapil') {
                        return {
                            bg: 'linear-gradient(145deg,#F5F3FF 0%,#EDE9FE 100%)',
                            svg: '<svg width="21" height="21" viewBox="0 0 28 28" fill="none"><rect x="3" y="6" width="22" height="16" rx="4" fill="#7C3AED"/><rect x="5.5" y="9" width="7" height="10" rx="2" fill="#38BDF8"/><circle cx="9" cy="12.4" r="1.8" fill="#FFFFFF"/><path d="M6.5 17.5C6.8 15.8 7.8 15 9 15C10.2 15 11.2 15.8 11.5 17.5H6.5Z" fill="#FFFFFF"/><rect x="14.5" y="9.5" width="4.5" height="3.2" rx="1" fill="#FDE047"/><rect x="14.5" y="14.5" width="7.5" height="1.8" rx="0.9" fill="#FFFFFF"/><rect x="14.5" y="17.4" width="5.2" height="1.6" rx="0.8" fill="#DDD6FE"/></svg>',
                        };
                    }
                    if (t === 'satpas') {
                        return {
                            bg: 'linear-gradient(145deg,#EFF6FF 0%,#DBEAFE 100%)',
                            svg: '<svg width="21" height="21" viewBox="0 0 28 28" fill="none"><path d="M7.5 10.2C8.1 8.8 9.4 8 11 8H17C18.6 8 19.9 8.8 20.5 10.2L22 14H6L7.5 10.2Z" fill="#3B82F6"/><path d="M9.2 10.5C9.6 9.7 10.3 9.2 11.2 9.2H16.8C17.7 9.2 18.4 9.7 18.8 10.5L19.8 13.4H8.2L9.2 10.5Z" fill="#BAE6FD"/><rect x="3.5" y="13.2" width="21" height="7.6" rx="3.2" fill="#2563EB"/><circle cx="7.4" cy="17" r="1.5" fill="#FEF08A"/><circle cx="20.6" cy="17" r="1.5" fill="#FEF08A"/><rect x="6" y="19.8" width="4" height="3.2" rx="1.6" fill="#0F172A"/><rect x="18" y="19.8" width="4" height="3.2" rx="1.6" fill="#0F172A"/></svg>',
                        };
                    }
                    if (t === 'polsek') {
                        return {
                            bg: 'linear-gradient(145deg,#FFFBEB 0%,#FEF3C7 100%)',
                            svg: '<svg width="21" height="21" viewBox="0 0 28 28" fill="none"><path d="M14 3.5L23 7V13.8C23 19.3 19.1 23.3 14 25.2C8.9 23.3 5 19.3 5 13.8V7L14 3.5Z" fill="#F59E0B"/><circle cx="14" cy="14" r="4.8" fill="#059669" stroke="#FFFFFF" stroke-width="1.2"/><path d="M11.8 14.1L13.3 15.6L16.5 12.3" stroke="#FFFFFF" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>',
                        };
                    }
                    if (t === 'imigrasi') {
                        return {
                            bg: 'linear-gradient(145deg,#ECFDF5 0%,#D1FAE5 100%)',
                            svg: '<svg width="21" height="21" viewBox="0 0 28 28" fill="none"><rect x="7" y="4" width="14" height="20" rx="3.2" fill="#059669"/><circle cx="14" cy="12.5" r="4" fill="#FDE047"/><ellipse cx="14" cy="12.5" rx="1.8" ry="3.8" stroke="#92400E" stroke-opacity="0.55" stroke-width="0.9"/><path d="M10.2 12.5H17.8" stroke="#92400E" stroke-opacity="0.55" stroke-width="0.9"/><rect x="10" y="19" width="8" height="2" rx="1" fill="#FEF08A"/></svg>',
                        };
                    }
                    return {
                        bg: 'linear-gradient(145deg,#ECFDF5 0%,#D1FAE5 100%)',
                        svg: '<svg width="21" height="21" viewBox="0 0 28 28" fill="none"><path d="M14 4L24 9.5V11.5H4V9.5L14 4Z" fill="#059669"/><rect x="6" y="11.5" width="16" height="11" rx="1.5" fill="#10B981"/><rect x="8.5" y="14" width="2.4" height="6" rx="1" fill="#ECFDF5"/><rect x="12.8" y="14" width="2.4" height="6" rx="1" fill="#FEF08A"/><rect x="17.1" y="14" width="2.4" height="6" rx="1" fill="#ECFDF5"/><rect x="4" y="21.5" width="20" height="2.8" rx="1.4" fill="#047857"/></svg>',
                    };
                },

                renderMapPins(shouldFitBounds = true) {
                    if (!markersLayer || !map) return;
                    markersLayer.clearLayers();

                    const journeyStepByOfficeId = {};
                    const officeSteps = (this.journey?.steps || []).filter((s) => s.office);
                    officeSteps.forEach((st) => {
                        journeyStepByOfficeId[st.office.id] = st.step;
                    });

                    const bounds = [];
                    const officesToPlot = this.offices.length > 0
                        ? this.offices
                        : officeSteps.map((s) => s.office);

                    officesToPlot.forEach((office) => {
                        const statusColor = this.telemetryPinColor(office) || this.pinColorHex(office.radar_level);
                        const stepNum = journeyStepByOfficeId[office.id];
                        const isSelected = this.selectedOffice?.id === office.id;
                        const size = stepNum ? 38 : (isSelected ? 44 : 36);
                        const pinStyle = this.categoryPinStyle(office.type);

                        const html = stepNum
                            ? `<div style="position:relative;width:${size}px;height:${size}px;border-radius:14px;background:${pinStyle.bg};border:3px solid ${statusColor};display:flex;align-items:center;justify-content:center;box-shadow:inset 0 2px 3px rgba(255,255,255,0.9), 0 8px 18px rgba(15,23,42,0.28);">${pinStyle.svg}<span style="position:absolute;top:-7px;right:-7px;width:20px;height:20px;border-radius:9999px;background:${statusColor};color:#FFFFFF;border:2px solid #FFFFFF;font-size:11px;font-weight:800;display:flex;align-items:center;justify-content:center;box-shadow:0 2px 6px rgba(0,0,0,0.25);">${stepNum}</span></div>`
                            : `<div style="position:relative;width:${size}px;height:${size}px;border-radius:14px;background:${pinStyle.bg};border:3px solid ${statusColor};display:flex;align-items:center;justify-content:center;box-shadow:${isSelected ? '0 0 0 6px rgba(11,83,56,0.22), inset 0 2px 4px rgba(255,255,255,0.92), 0 10px 22px rgba(11,83,56,0.36)' : 'inset 0 2px 3px rgba(255,255,255,0.92), 0 6px 14px rgba(15,23,42,0.24)'};transition:transform 150ms ease;">${pinStyle.svg}<span style="position:absolute;bottom:-4px;right:-4px;width:11px;height:11px;border-radius:9999px;background:${statusColor};border:2px solid #FFFFFF;"></span></div>`;

                        const icon = L.divIcon({
                            className: 'sakpintu-pin-icon',
                            html,
                            iconSize: [size, size],
                            iconAnchor: [size / 2, size / 2],
                        });

                        const marker = L.marker([office.lat, office.lng], { icon, zIndexOffset: isSelected ? 600 : 100 })
                            .addTo(markersLayer)
                            .on('click', () => {
                                this.focusOffice(office);
                            });

                        marker.bindTooltip(`${office.name} · ${this.shortRadarLabel(office.radar_level, office.has_sufficient_data)}`, {
                            direction: 'top',
                            offset: [0, -16],
                        });

                        bounds.push([office.lat, office.lng]);
                    });

                    if (this.gpsActive) {
                        bounds.push([this.userLat, this.userLng]);
                    }

                    if (shouldFitBounds && bounds.length > 0 && !this.liveNav.active && !this.selectedOffice) {
                        map.fitBounds(bounds, { padding: [52, 52], maxZoom: 14 });
                    }
                },

                focusOffice(office) {
                    this.selectedOffice = office;
                    this.detailTab = 'detail';
                    this.satellitePreviewOpen = false;
                    this.guidePaneOpen = true;
                    this.searchFocused = false;
                    this.renderMapPins(false);
                    map?.setView([office.lat, office.lng], Math.max(map.getZoom(), 14), { animate: true });
                    if (this.mapMode === '3d') {
                        map3d?.flyToOffice(office, { zoom: 16.5, pitch: 66, shiftBearing: true });
                    }
                    this.fetchLivePlaceForOffice(office);
                    this.$nextTick(() => window.refreshLucideIcons?.());
                },

                async drawJourneyRoute(steps, seq = searchSeq) {
                    if (!routeLayer || steps.length < 2) {
                        routeLayer?.clearLayers();
                        map3d?.setRouteGeoJson(null);
                        return;
                    }
                    routeLayer.clearLayers();
                    const coords = steps.map((s) => `${s.office.lng},${s.office.lat}`).join(';');
                    try {
                        const res = await fetch(`https://router.project-osrm.org/route/v1/driving/${coords}?overview=full&geometries=geojson`);
                        const json = await res.json();
                        if (seq !== searchSeq) return;
                        if (json.routes?.[0]?.geometry) {
                            L.geoJSON(json.routes[0].geometry, {
                                style: { color: '#2563EB', weight: 4.5, opacity: 0.9, dashArray: '8 6' },
                            }).addTo(routeLayer);
                            map3d?.setRouteGeoJson(json.routes[0].geometry);
                            return;
                        }
                    } catch {}
                    if (seq !== searchSeq) return;
                    L.polyline(steps.map((s) => [s.office.lat, s.office.lng]), { color: '#2563EB', weight: 3.5, dashArray: '6 8' }).addTo(routeLayer);
                },

                openNavigationBoard(office) {
                    if (!office) return;
                    this.navPanelOpen = true;
                    this.detailModalOpen = false;
                    this.selectedOffice = office;
                    this.routeFallbackActive = false;
                    this.liveNav.active = true;
                    this.liveNav.targetOffice = office;
                    this.liveNav.moving = false;
                    this.liveNav.simulating = false;
                    this.liveNav.gpsStateText = this.gpsActive ? 'GPS aktif · menghitung rute perjalanan...' : 'Dari titik pusat kota · aktifkan GPS untuk posisi aktual';
                    this.liveNav.currentInstruction = 'Menghitung rute dari OSRM...';
                    this.$nextTick(() => {
                        window.refreshLucideIcons?.();
                        setTimeout(() => {
                            map?.invalidateSize({ animate: false });
                            map3d?.resize();
                            this.loadRoutePreview(office, true);
                        }, 180);
                    });

                    this.renderUserMarker();
                },

                closeNavigationBoard() {
                    this.stopLiveNavigation(true);
                },

                setTravelMode(mode) {
                    this.travelMode = mode;
                    map3d?.setVehicleMode(mode);
                    const target = this.liveNav.targetOffice || this.selectedOffice;
                    if (target) this.loadRoutePreview(target, this.liveNav.active);
                },

                osrmProfileForMode() {
                    return this.travelMode === 'jalan' ? 'foot' : 'driving';
                },

                formatDurationForMode(seconds, distanceMeters) {
                    let mins = Math.max(1, Math.round(seconds / 60));
                    if (this.travelMode === 'motor') mins = Math.max(1, Math.round(mins * 0.85));
                    else if (this.travelMode === 'jalan') mins = Math.max(mins, Math.max(1, Math.round((distanceMeters / 1000) / 4.5 * 60)));
                    return `${mins} mnt`;
                },

                async loadRoutePreview(office, animateVehicleAfter = false) {
                    if (!office) return;
                    const profile = this.osrmProfileForMode();
                    const fromLat = this.userLat, fromLng = this.userLng;
                    const toLat = office.lat, toLng = office.lng;
                    this.routeFallbackActive = false;

                    let options = [];
                    try {
                        const url = `https://router.project-osrm.org/route/v1/${profile}/${fromLng},${fromLat};${toLng},${toLat}?overview=full&geometries=geojson&steps=true&alternatives=true`;
                        const res = await fetch(url);
                        const json = await res.json();
                        if (Array.isArray(json.routes) && json.routes.length > 0) {
                            options = json.routes.slice(0, 2).map((r, idx) => {
                                const km = (r.distance / 1000).toFixed(1).replace('.', ',');
                                const streetNames = (r.legs?.[0]?.steps || []).map((s) => s.name).filter((n) => n && n.trim() !== '').slice(0, 2);
                                const via = streetNames.length ? `Lewat ${[...new Set(streetNames)].join(' → ')}` : (idx === 0 ? 'Jalur utama' : 'Jalur alternatif');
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
                        // Never fabricate turn-by-turn steps if OSRM fails: show clear fallback & address copy!
                        this.routeFallbackActive = true;
                        this.routeOptions = [];
                        this.liveNav.steps = [];
                        this.liveNav.currentInstruction = 'Gunakan tombol "Buka di Google Maps" atau salin alamat di atas.';
                        return;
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

                    const geo = L.geoJSON(opt.geometry, {
                        style: { color: '#2563EB', weight: 5, opacity: 0.94 },
                    }).addTo(routeLayer);

                    const coords = opt.geometry?.coordinates || [];
                    routeLatLngs = coords.map((c) => [c[1], c[0]]);
                    map.fitBounds(geo.getBounds(), { padding: [56, 56], maxZoom: 15 });
                    map3d?.setRouteGeoJson(opt.geometry);

                    if (this.liveNav.active) this.updateLiveHudFromOption(opt);
                    if (animateVehicle && coords.length >= 2) {
                        this.placeVehicleMarker(coords);
                        if (this.mapMode === '3d' && this.liveNav.active && (this.map3dVariant === 'real' || forceRestart)) {
                            this.launch3DRideSimulation(true);
                        }
                    } else if (this.mapMode === '3d' && this.map3dVariant === 'real' && this.liveNav.active && coords.length >= 2) {
                        this.launch3DRideSimulation(true);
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
                    const vIcon = L.divIcon({
                        className: 'sakpintu-pin-icon',
                        html: this.vehicleSvgHtml(),
                        iconSize: [44, 44],
                        iconAnchor: [22, 22],
                    });
                    vehicleMarker = L.marker(startPos, { icon: vIcon, zIndexOffset: 1200 }).addTo(map);
                },

                async launch3DRideSimulation(forceRestart = false) {
                    const target = this.liveNav.targetOffice || this.selectedOffice;
                    if (!target) return;

                    // If already simulating in 3D and not force-restarting, toggle pause/stop
                    if (!forceRestart && this.liveNav.simulating && this.mapMode === '3d') {
                        this.liveNav.simulating = false;
                        this.liveNav.moving = false;
                        map3d?.pauseRideSimulation();
                        return;
                    }

                    // If paused mid-ride in 3D, resume smoothly!
                    if (!forceRestart && this.mapMode === '3d' && map3d?.rideActive && map3d?.ridePaused) {
                        this.liveNav.simulating = true;
                        this.liveNav.moving = true;
                        map3d.resumeRideSimulation();
                        return;
                    }

                    this.arrivalCardOpen = false;
                    this.ride3DProgress = 0;

                    if (this.mapMode !== '3d') {
                        await this.setMapMode('3d');
                    }

                    // Build coordinates from active OSRM route (or smooth 8-point line fallback if OSRM unreachable)
                    const activeOpt = this.routeOptions[this.selectedRouteIdx];
                    let coordsLngLat = activeOpt?.geometry?.coordinates;
                    if (!Array.isArray(coordsLngLat) || coordsLngLat.length < 2) {
                        coordsLngLat = [];
                        for (let i = 0; i <= 8; i += 1) {
                            const f = i / 8;
                            coordsLngLat.push([
                                Number(this.userLng) + (Number(target.lng) - Number(this.userLng)) * f,
                                Number(this.userLat) + (Number(target.lat) - Number(this.userLat)) * f,
                            ]);
                        }
                        map3d?.setRouteGeoJson({ type: 'LineString', coordinates: coordsLngLat }, false);
                    } else {
                        map3d?.setRouteGeoJson(activeOpt.geometry, false);
                    }

                    if (animFrameId !== null) { cancelAnimationFrame(animFrameId); animFrameId = null; }
                    this.liveNav.active = true;
                    this.liveNav.simulating = true;
                    this.liveNav.moving = true;

                    map3d?.startRideSimulation(coordsLngLat, {
                        mode: this.travelMode,
                        targetOffice: target,
                        cameraMode: this.map3dCameraMode,
                        speed: this.map3dRideSpeed,
                    });
                },

                toggleNavSimulation() {
                    if (!this.liveNav.active) return;
                    if (this.mapMode === '3d') {
                        this.setMapMode('default');
                    }
                    if (this.liveNav.simulating) {
                        this.liveNav.simulating = false;
                        if (animFrameId !== null) { cancelAnimationFrame(animFrameId); animFrameId = null; }
                        this.liveNav.moving = false;
                        return;
                    }
                    this.runRouteSimulation();
                },

                runRouteSimulation() {
                    if (animFrameId !== null) { cancelAnimationFrame(animFrameId); animFrameId = null; }
                    if (!map || routeLatLngs.length < 2) return;
                    this.liveNav.simulating = true;
                    this.liveNav.moving = true;
                    const durationMs = this.travelMode === 'jalan' ? 16000 : (this.travelMode === 'mobil' ? 11000 : 9000);
                    let startTs = null;
                    const tick = (ts) => {
                        if (!this.liveNav.active || !this.liveNav.simulating) return;
                        if (startTs === null) startTs = ts;
                        const progress = ((ts - startTs) % durationMs) / durationMs;
                        const totalSeg = routeLatLngs.length - 1;
                        const scaled = progress * totalSeg;
                        const idx = Math.min(totalSeg - 1, Math.floor(scaled));
                        const frac = scaled - idx;
                        const lat = routeLatLngs[idx][0] + (routeLatLngs[idx + 1][0] - routeLatLngs[idx][0]) * frac;
                        const lng = routeLatLngs[idx][1] + (routeLatLngs[idx + 1][1] - routeLatLngs[idx][1]) * frac;
                        vehicleMarker?.setLatLng([lat, lng]);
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
                    if (animFrameId !== null) { cancelAnimationFrame(animFrameId); animFrameId = null; }
                    if (tweenFrameId !== null) { cancelAnimationFrame(tweenFrameId); tweenFrameId = null; }
                    if (moveResetTimer !== null) { clearTimeout(moveResetTimer); moveResetTimer = null; }
                    if (vehicleMarker && map) map.removeLayer(vehicleMarker);
                    vehicleMarker = null;
                    map3d?.clearVehicle();
                    this.ride3DProgress = 0;
                    this.arrivalCardOpen = false;
                    this.liveNav.moving = false;
                    this.liveNav.simulating = false;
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

                stopLiveNavigation(reRenderPins = true) {
                    if (this.liveNav.watchId && navigator.geolocation) navigator.geolocation.clearWatch(this.liveNav.watchId);
                    this.navPanelOpen = false;
                    this.routeFallbackActive = false;
                    this.liveNav.active = false;
                    this.liveNav.watchId = null;
                    this.liveNav.steps = [];
                    this.stopVehicleAnimation();
                    routeLayer?.clearLayers();
                    map3d?.setRouteGeoJson(null);
                    if (reRenderPins) this.renderMapPins(false);
                    setTimeout(() => {
                        map?.invalidateSize({ animate: false });
                        map3d?.resize();
                    }, 220);
                },
            };
        });
    });
</script>
@endpush
