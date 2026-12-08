@extends(request()->routeIs('portal.warga.*') ? 'layouts.warga' : 'layouts.app')

@section('title', 'Peta Layanan Publik & Radar Pungli — SAKPINTU')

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
            ['label' => 'SIM', 'q' => 'ingin buat sim', 'bg' => 'bg-[#EFF6FF]', 'border' => 'border-[#BFDBFE]', 'text' => 'text-[#1D4ED8]', 'icon' => 'sim'],
            ['label' => 'Paspor', 'q' => 'bikin paspor', 'bg' => 'bg-[#E8F5EF]', 'border' => 'border-[#A7F3D0]', 'text' => 'text-[#0E6245]', 'icon' => 'paspor'],
            ['label' => 'KTP', 'q' => 'dompet hilang', 'bg' => 'bg-[#EEF2FF]', 'border' => 'border-[#C7D2FE]', 'text' => 'text-[#4338CA]', 'icon' => 'ktp'],
            ['label' => 'SKCK', 'q' => 'buat skck', 'bg' => 'bg-[#FFFBEB]', 'border' => 'border-[#FDE68A]', 'text' => 'text-[#B45309]', 'icon' => 'skck'],
            ['label' => 'NIB UMKM', 'q' => 'nib umkm', 'bg' => 'bg-[#F0FDFA]', 'border' => 'border-[#99F6E4]', 'text' => 'text-[#0F766E]', 'icon' => 'nib'],
        ];
    @endphp

    <div
        x-data="sakpintuMaps({
            cities: @js($cities),
            cityCenters: @js($cityCenters),
            initialQuery: @js($initialQuery),
            initialOffices: @js($initialOffices),
            initialAlerts: @js($initialAlerts ?? []),
            goalChips: @js(array_map(fn ($s) => ['label' => $s['label'], 'q' => $s['q']], $popularServices)),
            searchUrl: '{{ route('maps.search') }}',
            pulseUrl: '{{ route('loket.pulse.store') }}',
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
        @keydown.escape.window="detailModalOpen = false; mobileMenuOpen = false; notifOpen = false; layerMenuOpen = false"
        class="flex min-h-dvh w-full flex-col bg-[#F5FAF7] text-[#111827] {{ $isWargaPortal ? 'lg:h-[calc(100dvh-4rem)]' : 'lg:h-dvh lg:overflow-hidden' }}"
    >
        @unless ($isWargaPortal)
            <!-- ===================================================================== -->
            <!-- DESKTOP TOP NAVBAR (Logo + 5 Nav Items + City + Bell + Masuk/Profil)  -->
            <!-- ===================================================================== -->
            <header class="no-print sticky top-0 z-40 hidden shrink-0 border-b border-[#E2ECE7] bg-white/98 backdrop-blur-md lg:block">
                <div class="mx-auto flex h-[70px] max-w-[1600px] items-center justify-between gap-4 px-5 xl:px-7">
                    <!-- Left: Logo SAKPINTU + Subtext -->
                    <a href="{{ route('home') }}" class="flex shrink-0 items-center gap-2.5 group">
                        <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-[#E8F5EF] text-[#0E6245]">
                            <svg class="h-6 w-6" viewBox="0 0 36 36" fill="none" aria-hidden="true">
                                <path d="M6 31V15C6 8.37258 11.3726 3 18 3C24.6274 3 30 8.37258 30 15V31" stroke="#0E6245" stroke-width="3.6" stroke-linecap="round"/>
                                <path d="M12.5 31V16.5C12.5 13.4624 14.9624 11 18 11C21.0376 11 23.5 13.4624 23.5 16.5V31" stroke="#15805B" stroke-width="3.2" stroke-linecap="round"/>
                                <path d="M18 17.5V31" stroke="#0B5338" stroke-width="3" stroke-linecap="round"/>
                            </svg>
                        </span>
                        <span class="flex flex-col leading-none">
                            <span class="text-[1.0625rem] font-extrabold tracking-[0.02em] text-[#0B5338]">SAKPINTU</span>
                            <span class="mt-0.5 text-[0.65rem] font-medium text-[#4B5563]">Satu Akses Layanan Publik Terpadu</span>
                        </span>
                    </a>

                    <!-- Center: Navigation Links -->
                    <nav aria-label="Navigasi utama" class="flex items-center gap-1">
                        <a href="{{ route('home') }}" class="rounded-lg px-3.5 py-2 text-[0.875rem] font-medium text-[#4B5563] transition-colors hover:bg-[#F3FBF7] hover:text-[#0B5338]">
                            Beranda
                        </a>
                        <a href="{{ route('dompet.ajaib') }}" class="rounded-lg px-3.5 py-2 text-[0.875rem] font-medium text-[#4B5563] transition-colors hover:bg-[#F3FBF7] hover:text-[#0B5338]">
                            Dompet Ajaib
                        </a>
                        <a href="{{ route('maps') }}" aria-current="page" class="relative rounded-lg px-3.5 py-2 text-[0.875rem] font-bold text-[#0E6245]">
                            Peta
                            <span class="absolute inset-x-3 -bottom-[1.12rem] h-[3px] rounded-full bg-[#0E6245]"></span>
                        </a>

                        <!-- Layanan Dropdown -->
                        <div x-data="{ layananOpen: false }" @keydown.escape.window="layananOpen = false" class="relative">
                            <button
                                type="button"
                                @click="layananOpen = !layananOpen"
                                :aria-expanded="layananOpen.toString()"
                                class="inline-flex items-center gap-1 rounded-lg px-3.5 py-2 text-[0.875rem] font-medium text-[#4B5563] transition-colors hover:bg-[#F3FBF7] hover:text-[#0B5338]"
                            >
                                <span>Layanan</span>
                                <i data-lucide="chevron-down" class="h-3.5 w-3.5 transition-transform duration-150" :class="layananOpen ? 'rotate-180' : ''"></i>
                            </button>

                            <div
                                x-show="layananOpen"
                                x-cloak
                                x-transition.opacity.duration.150ms
                                @click.outside="layananOpen = false"
                                class="absolute left-1/2 z-50 mt-2.5 w-64 -translate-x-1/2 rounded-2xl border border-[#E2ECE7] bg-white p-1.5 shadow-xl"
                            >
                                @foreach ($toolsNav as $tool)
                                    <a href="{{ route($tool['route']) }}" class="block rounded-xl px-3 py-2.5 transition-colors hover:bg-[#E8F5EF]">
                                        <p class="text-[0.82rem] font-bold text-[#0F172A]">{{ $tool['label'] }}</p>
                                        <p class="text-[0.7rem] text-[#6B7280]">{{ $tool['desc'] }}</p>
                                    </a>
                                @endforeach
                            </div>
                        </div>

                        <a href="{{ route('edukasi.index') }}" class="rounded-lg px-3.5 py-2 text-[0.875rem] font-medium text-[#4B5563] transition-colors hover:bg-[#F3FBF7] hover:text-[#0B5338]">
                            Edukasi
                        </a>
                    </nav>

                    <!-- Right: Saka AI Pill + City Selector + Bell Notification + Masuk/Profile -->
                    <div class="flex shrink-0 items-center gap-2.5">
                        <!-- Saka AI Navbar Pill (Replaces floating button on /peta) -->
                        <button
                            type="button"
                            @click="$dispatch('open-sakpintu-chat')"
                            aria-label="Buka Asisten Saka AI & Live Chat CS"
                            class="inline-flex min-h-[38px] items-center gap-2 rounded-full border border-[#BBF7D0] bg-[#E8F5EF] px-3.5 py-1.5 text-sm font-semibold text-[#0B5338] transition-colors hover:border-[#86EFAC] hover:bg-[#D8EFE4]"
                        >
                            <span class="relative flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-[#10B981] p-0.5">
                                <svg class="h-full w-full" viewBox="0 0 36 36" fill="none" aria-hidden="true">
                                    <path d="M18 3.5V7" stroke="#FFFFFF" stroke-width="2.6" stroke-linecap="round"/>
                                    <rect x="4" y="8" width="28" height="21" rx="9.5" fill="#10B981" stroke="#FFFFFF" stroke-width="2"/>
                                    <rect x="9.5" y="14" width="17" height="9.5" rx="4.5" fill="#064E3B"/>
                                    <circle cx="14.8" cy="18.6" r="1.8" fill="#6EE7B7"/>
                                    <circle cx="21.2" cy="18.6" r="1.8" fill="#6EE7B7"/>
                                </svg>
                            </span>
                            <span>Saka AI</span>
                        </button>

                        <!-- City Dropdown -->
                        <div x-data="{ navCityOpen: false }" class="relative">
                            <button
                                type="button"
                                @click="navCityOpen = !navCityOpen"
                                aria-label="Pilih kota"
                                class="inline-flex min-h-[38px] items-center gap-1.5 rounded-xl border border-[#D8E5DF] bg-[#F7FCFA] px-3 py-1.5 text-[0.8125rem] font-semibold text-[#111827] transition-colors hover:border-[#0E6245]/40 hover:bg-[#E8F5EF]"
                            >
                                <i data-lucide="map-pin" class="h-3.5 w-3.5 text-[#0E6245]"></i>
                                <span x-text="selectedCity === 'Semua' ? 'Semua Kota' : selectedCity"></span>
                                <i data-lucide="chevron-down" class="h-3.5 w-3.5 text-[#6B7280] transition-transform" :class="navCityOpen ? 'rotate-180' : ''"></i>
                            </button>

                            <div
                                x-show="navCityOpen"
                                x-cloak
                                x-transition.opacity.duration.150ms
                                @click.outside="navCityOpen = false"
                                class="absolute right-0 z-50 mt-2 max-h-72 w-48 overflow-y-auto rounded-xl border border-[#E2ECE7] bg-white p-1.5 shadow-xl"
                            >
                                <button
                                    type="button"
                                    @click="selectedCity = 'Semua'; navCityOpen = false; onCityChange()"
                                    :class="selectedCity === 'Semua' ? 'bg-[#E8F5EF] font-bold text-[#0B5338]' : 'text-[#111827] hover:bg-gray-50'"
                                    class="flex w-full items-center justify-between rounded-lg px-3 py-1.5 text-left text-[0.8rem]"
                                >
                                    <span>Semua Kota (ID)</span>
                                    <i x-show="selectedCity === 'Semua'" data-lucide="check" class="h-3.5 w-3.5 text-[#0E6245]"></i>
                                </button>
                                <template x-for="c in cities" :key="'nav-' + c">
                                    <button
                                        type="button"
                                        @click="selectedCity = c; navCityOpen = false; onCityChange()"
                                        :class="selectedCity === c ? 'bg-[#E8F5EF] font-bold text-[#0B5338]' : 'text-[#111827] hover:bg-gray-50'"
                                        class="flex w-full items-center justify-between rounded-lg px-3 py-1.5 text-left text-[0.8rem]"
                                    >
                                        <span x-text="c"></span>
                                        <i x-show="selectedCity === c" data-lucide="check" class="h-3.5 w-3.5 text-[#0E6245]"></i>
                                    </button>
                                </template>
                            </div>
                        </div>

                        <!-- Live Field Alert Radar Button -->
                        <div class="relative">
                            <button
                                type="button"
                                @click="notifOpen = !notifOpen"
                                title="Peringatan Lapangan Live"
                                aria-label="Peringatan Lapangan Live"
                                class="relative flex h-9 w-9 items-center justify-center rounded-full border border-[#E2ECE7] bg-white text-rose-600 shadow-2xs transition-colors hover:border-rose-200 hover:bg-rose-50"
                            >
                                <!-- Broadcast / Live Radar Signal SVG Icon -->
                                <svg class="h-[18px] w-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M4.9 19.1C1 15.2 1 8.8 4.9 4.9"/>
                                    <path d="M7.8 16.2c-2.3-2.3-2.3-6.1 0-8.5"/>
                                    <circle cx="12" cy="12" r="2" fill="currentColor" stroke="none"/>
                                    <path d="M16.2 7.8c2.3 2.3 2.3 6.1 0 8.5"/>
                                    <path d="M19.1 4.9C23 8.8 23 15.1 19.1 19"/>
                                </svg>
                                <!-- Pulsing Live Red Dot -->
                                <span class="pointer-events-none absolute -top-0.5 -right-0.5 flex h-2.5 w-2.5">
                                    <span class="absolute inline-flex h-full w-full animate-ping motion-reduce:animate-none rounded-full bg-rose-400 opacity-75"></span>
                                    <span class="relative inline-flex h-2.5 w-2.5 rounded-full bg-rose-500 ring-2 ring-white"></span>
                                </span>
                            </button>

                            <div
                                x-show="notifOpen"
                                x-cloak
                                x-transition.opacity.duration.150ms
                                @click.outside="notifOpen = false"
                                class="absolute right-0 z-50 mt-2 w-80 rounded-2xl border border-[#E2ECE7] bg-white p-3.5 shadow-xl"
                            >
                                <div class="flex items-center justify-between border-b border-gray-100 pb-2">
                                    <p class="text-[0.8rem] font-bold text-[#0F172A]">Peringatan Lapangan Live</p>
                                    <span class="inline-flex items-center gap-1 rounded-full bg-red-50 px-2 py-0.5 text-[0.68rem] font-bold text-red-600">
                                        <span class="h-1.5 w-1.5 rounded-full bg-red-500"></span>
                                        Live
                                    </span>
                                </div>
                                <div class="mt-2.5 space-y-2">
                                    <div class="rounded-xl border border-red-100 bg-[#FFF5F5] p-2.5">
                                        <p class="text-[0.78rem] font-bold text-[#111827]" x-text="primaryAlertTitle()"></p>
                                        <p class="mt-0.5 text-[0.7rem] text-[#6B7280]" x-text="primaryAlertMeta()"></p>
                                        <button
                                            type="button"
                                            @click="notifOpen = false; openPrimaryAlert()"
                                            class="mt-2 text-[0.72rem] font-bold text-red-700 hover:underline"
                                        >
                                            Lihat detail peringatan →
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Auth CTA / User Profile -->
                        @auth
                            <div x-data="{ profileOpen: false }" class="relative">
                                <button
                                    type="button"
                                    @click="profileOpen = !profileOpen"
                                    class="inline-flex items-center gap-2 rounded-xl border border-[#D8E5DF] bg-white py-1 pr-2.5 pl-1.5 text-[0.8rem] font-semibold text-[#111827] hover:border-[#0E6245]"
                                >
                                    <span class="flex h-7 w-7 items-center justify-center rounded-lg bg-[#0B5338] text-[0.72rem] font-bold text-white">
                                        {{ strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}
                                    </span>
                                    <span class="max-w-[7rem] truncate">{{ \Illuminate\Support\Str::words(auth()->user()->name, 1, '') }}</span>
                                    <i data-lucide="chevron-down" class="h-3.5 w-3.5 text-[#6B7280]"></i>
                                </button>
                                <div
                                    x-show="profileOpen"
                                    x-cloak
                                    @click.outside="profileOpen = false"
                                    class="absolute right-0 z-50 mt-2 w-56 rounded-2xl border border-[#E2ECE7] bg-white p-1.5 shadow-xl"
                                >
                                    <div class="border-b border-gray-100 px-3 py-2">
                                        <p class="truncate text-[0.8rem] font-bold text-[#0F172A]">{{ auth()->user()->name }}</p>
                                        <p class="text-[0.68rem] text-[#6B7280]">{{ auth()->user()->role_label }}</p>
                                    </div>
                                    <div class="py-1">
                                        @if (auth()->user()->isStaff())
                                            <a href="{{ route('admin.portal') }}" class="flex items-center gap-2 rounded-xl px-3 py-2 text-[0.78rem] font-semibold text-[#111827] hover:bg-[#E8F5EF]">
                                                <i data-lucide="layout-dashboard" class="h-4 w-4 text-[#0E6245]"></i>
                                                Dashboard Admin
                                            </a>
                                        @endif
                                        <a href="{{ route('portal.warga') }}" class="flex items-center gap-2 rounded-xl px-3 py-2 text-[0.78rem] font-semibold text-[#111827] hover:bg-[#E8F5EF]">
                                            <i data-lucide="ticket" class="h-4 w-4 text-[#0E6245]"></i>
                                            Dashboard Warga
                                        </a>
                                    </div>
                                    <form action="{{ route('logout') }}" method="POST" class="border-t border-gray-100 pt-1">
                                        @csrf
                                        <button type="submit" class="flex w-full items-center gap-2 rounded-xl px-3 py-2 text-[0.78rem] font-semibold text-red-700 hover:bg-red-50">
                                            <i data-lucide="log-out" class="h-4 w-4"></i>
                                            Keluar
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @else
                            <a
                                href="{{ route('login') }}"
                                class="inline-flex min-h-[38px] items-center justify-center rounded-xl bg-[#0B5338] px-4 py-2 text-[0.8125rem] font-semibold text-white shadow-xs transition-colors hover:bg-[#0E6245]"
                            >
                                Masuk
                            </a>
                        @endauth
                    </div>
                </div>
            </header>

            <!-- ===================================================================== -->
            <!-- MOBILE COMPACT HEADER (Hamburger + Logo + Bell + Search + Populer)    -->
            <!-- ===================================================================== -->
            <header class="no-print sticky top-0 z-40 shrink-0 border-b border-[#E2ECE7] bg-white px-3.5 pt-2.5 pb-3 lg:hidden">
                <!-- Row 1: Hamburger, Logo, Bell -->
                <div class="flex items-center justify-between gap-2">
                    <div class="flex items-center gap-2.5">
                        <button
                            type="button"
                            @click="mobileMenuOpen = true"
                            aria-label="Buka menu navigasi"
                            class="flex h-9 w-9 items-center justify-center rounded-xl border border-[#E2ECE7] bg-[#F7FCFA] text-[#111827]"
                        >
                            <i data-lucide="menu" class="h-4.5 w-4.5"></i>
                        </button>
                        <a href="{{ route('home') }}" class="flex items-center gap-2">
                            <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-[#E8F5EF] text-[#0E6245]">
                                <svg class="h-5 w-5" viewBox="0 0 36 36" fill="none" aria-hidden="true">
                                    <path d="M6 31V15C6 8.37258 11.3726 3 18 3C24.6274 3 30 8.37258 30 15V31" stroke="#0E6245" stroke-width="3.6" stroke-linecap="round"/>
                                    <path d="M12.5 31V16.5C12.5 13.4624 14.9624 11 18 11C21.0376 11 23.5 13.4624 23.5 16.5V31" stroke="#15805B" stroke-width="3.2" stroke-linecap="round"/>
                                    <path d="M18 17.5V31" stroke="#0B5338" stroke-width="3" stroke-linecap="round"/>
                                </svg>
                            </span>
                            <span class="text-[0.95rem] font-extrabold tracking-[0.02em] text-[#0B5338]">SAKPINTU</span>
                        </a>
                    </div>

                    <div class="flex items-center gap-1.5">
                        <button
                            type="button"
                            @click="locateUser()"
                            aria-label="Lokasi GPS saya"
                            :class="gpsActive ? 'bg-[#0B5338] text-white border-[#0B5338]' : 'bg-[#F7FCFA] text-[#0E6245] border-[#E2ECE7]'"
                            class="flex h-9 items-center gap-1 rounded-xl border px-2.5 text-[0.72rem] font-semibold"
                        >
                            <i data-lucide="map-pin" class="h-3.5 w-3.5"></i>
                            <span x-text="selectedCity === 'Semua' ? 'GPS' : selectedCity"></span>
                        </button>
                        <!-- Compact Mobile Saka AI Trigger (Header, never blocks map or bottom nav) -->
                        <button
                            type="button"
                            @click="$dispatch('open-sakpintu-chat')"
                            aria-label="Buka Asisten Saka AI"
                            class="flex h-9 w-9 items-center justify-center rounded-xl border border-[#BBF7D0] bg-[#E8F5EF] text-[#0B5338] transition-colors hover:bg-[#D8EFE4]"
                        >
                            <span class="flex h-5 w-5 items-center justify-center rounded-full bg-[#10B981] p-0.5">
                                <svg class="h-full w-full" viewBox="0 0 36 36" fill="none" aria-hidden="true">
                                    <path d="M18 3.5V7" stroke="#FFFFFF" stroke-width="2.6" stroke-linecap="round"/>
                                    <rect x="4" y="8" width="28" height="21" rx="9.5" fill="#10B981" stroke="#FFFFFF" stroke-width="2"/>
                                    <rect x="9.5" y="14" width="17" height="9.5" rx="4.5" fill="#064E3B"/>
                                    <circle cx="14.8" cy="18.6" r="1.8" fill="#6EE7B7"/>
                                    <circle cx="21.2" cy="18.6" r="1.8" fill="#6EE7B7"/>
                                </svg>
                            </span>
                        </button>
                        <button
                            type="button"
                            @click="openPrimaryAlert()"
                            title="Peringatan Lapangan Live"
                            aria-label="Peringatan Lapangan Live"
                            class="relative flex h-9 w-9 items-center justify-center rounded-xl border border-[#E2ECE7] bg-white text-rose-600"
                        >
                            <svg class="h-[18px] w-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M4.9 19.1C1 15.2 1 8.8 4.9 4.9"/>
                                <path d="M7.8 16.2c-2.3-2.3-2.3-6.1 0-8.5"/>
                                <circle cx="12" cy="12" r="2" fill="currentColor" stroke="none"/>
                                <path d="M16.2 7.8c2.3 2.3 2.3 6.1 0 8.5"/>
                                <path d="M19.1 4.9C23 8.8 23 15.1 19.1 19"/>
                            </svg>
                            <span class="pointer-events-none absolute -top-0.5 -right-0.5 flex h-2.5 w-2.5">
                                <span class="absolute inline-flex h-full w-full animate-ping motion-reduce:animate-none rounded-full bg-rose-400 opacity-75"></span>
                                <span class="relative inline-flex h-2.5 w-2.5 rounded-full bg-rose-500 ring-2 ring-white"></span>
                            </span>
                        </button>
                    </div>
                </div>

                <!-- Row 2: Search Bar -->
                <div class="relative mt-2.5">
                    <form @submit.prevent="submitSearch()">
                        <div class="flex items-center overflow-hidden rounded-xl border border-[#D4E2DB] bg-[#F9FCFA] p-1 focus-within:border-[#0E6245] focus-within:bg-white focus-within:ring-2 focus-within:ring-[#0E6245]/15">
                            <input
                                type="search"
                                enterkeyhint="search"
                                autocomplete="off"
                                x-model="query"
                                @focus="searchFocused = true"
                                @blur="onSearchBlur()"
                                placeholder="Cari instansi, layanan, atau lokasi..."
                                class="min-w-0 flex-1 border-0 bg-transparent px-2.5 py-1.5 text-[15px] text-[#111827] placeholder:text-[#6B7280] focus:outline-none"
                            >
                            <button
                                x-show="query"
                                x-cloak
                                type="button"
                                @click="clearJourney()"
                                aria-label="Hapus pencarian"
                                class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg text-[#6B7280]"
                            >
                                <i data-lucide="x" class="h-4 w-4"></i>
                            </button>
                            <button
                                type="submit"
                                aria-label="Cari"
                                class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-[#0B5338] text-white"
                            >
                                <i data-lucide="search" class="h-4 w-4"></i>
                            </button>
                        </div>
                    </form>

                    <!-- Mobile Autocomplete -->
                    <div
                        x-show="searchFocused && autocompleteItems().length > 0"
                        x-cloak
                        class="absolute inset-x-0 top-full z-50 mt-1.5 max-h-60 overflow-y-auto rounded-xl border border-[#E2ECE7] bg-white p-1.5 shadow-xl"
                    >
                        <template x-for="item in autocompleteItems()" :key="'mob-' + item.key">
                            <button
                                type="button"
                                @mousedown.prevent
                                @click="selectAutocomplete(item)"
                                class="flex w-full items-center justify-between gap-2 rounded-lg px-2.5 py-2 text-left hover:bg-[#E8F5EF]"
                            >
                                <div class="min-w-0">
                                    <p class="truncate text-[0.8rem] font-semibold text-[#111827]" x-text="item.title"></p>
                                    <p class="truncate text-[0.68rem] text-[#6B7280]" x-text="item.subtitle"></p>
                                </div>
                                <span class="shrink-0 rounded-md bg-[#E8F5EF] px-2 py-0.5 text-[0.65rem] font-bold text-[#0B5338]" x-text="item.badge"></span>
                            </button>
                        </template>
                    </div>
                </div>

                <!-- Row 3: Mobile Horizontal Layanan Populer Icons -->
                <div class="scrollbar-none mt-2.5 flex items-center gap-2 overflow-x-auto pb-0.5">
                    @foreach ($popularServices as $svc)
                        <button
                            type="button"
                            @click="pickQuickChip('{{ $svc['q'] }}')"
                            :class="query.trim().toLowerCase() === '{{ $svc['q'] }}' ? 'border-[#0B5338] bg-[#E8F5EF] ring-1 ring-[#0B5338]' : 'border-[#E5ECE8] bg-white'"
                            class="flex min-w-[68px] shrink-0 flex-col items-center gap-1 rounded-xl border px-2 py-1.5 transition-colors"
                        >
                            <span class="flex h-8 w-8 items-center justify-center rounded-lg border {{ $svc['bg'] }} {{ $svc['border'] }} {{ $svc['text'] }}">
                                @if ($svc['icon'] === 'sim')
                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="20" height="14" x="2" y="5" rx="2"/><path d="M2 10h20"/><path d="M7 15h4"/></svg>
                                @elseif ($svc['icon'] === 'paspor')
                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="16" height="20" x="4" y="2" rx="2"/><circle cx="12" cy="10" r="3"/><path d="M9 17h6"/></svg>
                                @elseif ($svc['icon'] === 'ktp')
                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="20" height="14" x="2" y="5" rx="2"/><circle cx="8" cy="12" r="2"/><path d="M13 10h5"/><path d="M13 14h4"/></svg>
                                @elseif ($svc['icon'] === 'skck')
                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path d="m9 12 2 2 4-4"/></svg>
                                @else
                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><path d="M9 22V12h6v10"/></svg>
                                @endif
                            </span>
                            <span class="whitespace-nowrap text-[0.68rem] font-semibold text-[#1F2937]">{{ $svc['label'] }}</span>
                        </button>
                    @endforeach
                </div>
            </header>
        @endunless

        <!-- ===================================================================== -->
        <!-- MAIN WORKSPACE: LEFT SIDEBAR (Desktop) + RIGHT MAP AREA               -->
        <!-- ===================================================================== -->
        <div class="relative flex min-h-0 flex-1 flex-col lg:flex-row">

            <!-- ================================================================= -->
            <!-- DESKTOP LEFT SIDEBAR (Search + Layanan Populer + Alert + List)    -->
            <!-- ================================================================= -->
            <aside class="hidden shrink-0 flex-col border-r border-[#E2ECE7] bg-white lg:flex lg:w-[392px] xl:w-[412px]">
                <div x-ref="desktopPanelBody" class="flex-1 space-y-4 overflow-y-auto p-4">

                    <!-- 1. Search Bar -->
                    <div class="relative">
                        <form @submit.prevent="submitSearch()">
                            <div data-ai-guide="peta-search-input" class="flex items-center overflow-hidden rounded-xl border border-[#D4E2DB] bg-[#F9FCFA] p-1 transition-all focus-within:border-[#0E6245] focus-within:bg-white focus-within:ring-2 focus-within:ring-[#0E6245]/15">
                                <input
                                    x-ref="searchInput"
                                    type="search"
                                    enterkeyhint="search"
                                    autocomplete="off"
                                    x-model="query"
                                    @focus="searchFocused = true"
                                    @blur="onSearchBlur()"
                                    @keydown.escape="searchFocused = false"
                                    placeholder="Cari instansi, layanan, atau lokasi..."
                                    class="min-w-0 flex-1 border-0 bg-transparent px-3 py-2 text-[0.85rem] text-[#111827] placeholder:text-[#6B7280] focus:outline-none"
                                >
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
                            x-transition.opacity.duration.120ms
                            class="absolute inset-x-0 top-full z-50 mt-1.5 max-h-64 overflow-y-auto rounded-xl border border-[#E2ECE7] bg-white p-1.5 shadow-xl"
                        >
                            <p class="px-2.5 py-1 text-[0.68rem] font-bold tracking-wide text-[#6B7280] uppercase">Saran cepat &amp; lokasi</p>
                            <template x-for="item in autocompleteItems()" :key="item.key">
                                <button
                                    type="button"
                                    @mousedown.prevent
                                    @click="selectAutocomplete(item)"
                                    class="flex w-full items-center justify-between gap-2 rounded-lg px-2.5 py-2 text-left transition-colors hover:bg-[#E8F5EF]"
                                >
                                    <div class="min-w-0">
                                        <p class="truncate text-[0.8rem] font-semibold text-[#111827]" x-text="item.title"></p>
                                        <p class="truncate text-[0.7rem] text-[#6B7280]" x-text="item.subtitle"></p>
                                    </div>
                                    <span class="shrink-0 rounded-md bg-[#E8F5EF] px-2 py-0.5 text-[0.65rem] font-bold text-[#0B5338]" x-text="item.badge"></span>
                                </button>
                            </template>
                        </div>
                    </div>

                    <!-- 2. Layanan Populer (5 Category Cards) -->
                    <div>
                        <div class="mb-2.5 flex items-center justify-between">
                            <h2 class="text-[0.875rem] font-bold text-[#0F172A]">Layanan Populer</h2>
                            <a href="{{ route('diagnose') }}" class="text-[0.75rem] font-semibold text-[#0E6245] hover:underline">
                                Lihat semua
                            </a>
                        </div>
                        <div class="grid grid-cols-5 gap-2">
                            @foreach ($popularServices as $svc)
                                <button
                                    type="button"
                                    @click="pickQuickChip('{{ $svc['q'] }}')"
                                    :class="query.trim().toLowerCase() === '{{ $svc['q'] }}' ? 'border-[#0B5338] bg-[#E8F5EF] ring-1 ring-[#0B5338]' : 'border-[#E6EFEA] bg-white hover:border-[#0E6245]/40 hover:bg-[#F7FCFA]'"
                                    class="flex flex-col items-center gap-1.5 rounded-xl border px-1.5 py-2.5 text-center transition-all"
                                >
                                    <span class="flex h-9 w-9 items-center justify-center rounded-xl border {{ $svc['bg'] }} {{ $svc['border'] }} {{ $svc['text'] }}">
                                        @if ($svc['icon'] === 'sim')
                                            <svg class="h-4.5 w-4.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="20" height="14" x="2" y="5" rx="2"/><path d="M2 10h20"/><path d="M7 15h4"/></svg>
                                        @elseif ($svc['icon'] === 'paspor')
                                            <svg class="h-4.5 w-4.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="16" height="20" x="4" y="2" rx="2"/><circle cx="12" cy="10" r="3"/><path d="M9 17h6"/></svg>
                                        @elseif ($svc['icon'] === 'ktp')
                                            <svg class="h-4.5 w-4.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="20" height="14" x="2" y="5" rx="2"/><circle cx="8" cy="12" r="2"/><path d="M13 10h5"/><path d="M13 14h4"/></svg>
                                        @elseif ($svc['icon'] === 'skck')
                                            <svg class="h-4.5 w-4.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path d="m9 12 2 2 4-4"/></svg>
                                        @else
                                            <svg class="h-4.5 w-4.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><path d="M9 22V12h6v10"/></svg>
                                        @endif
                                    </span>
                                    <span class="text-[0.68rem] font-semibold leading-tight text-[#1F2937]">{{ $svc['label'] }}</span>
                                </button>
                            @endforeach
                        </div>
                    </div>

                    <!-- 3. PERINGATAN LAPANGAN LIVE Card -->
                    <div class="rounded-2xl border border-red-200/90 bg-[#FFF5F5] p-3.5" data-ai-guide="peta-live-alerts">
                        <div class="flex items-center justify-between gap-2">
                            <span class="text-[0.68rem] font-extrabold tracking-[0.06em] text-red-700 uppercase">
                                PERINGATAN LAPANGAN LIVE
                            </span>
                            <span class="inline-flex items-center gap-1 rounded-full bg-red-100 px-2 py-0.5 text-[0.65rem] font-bold text-red-700">
                                <span class="h-1.5 w-1.5 rounded-full bg-red-600"></span>
                                Live
                            </span>
                        </div>
                        <p class="mt-2 text-[0.84rem] font-bold leading-snug text-[#111827]" x-text="primaryAlertTitle()"></p>
                        <p class="mt-1 text-[0.72rem] text-[#6B7280]" x-text="primaryAlertMeta()"></p>
                        <button
                            type="button"
                            @click="openPrimaryAlert()"
                            class="mt-3 inline-flex min-h-[36px] w-full items-center justify-center rounded-xl border border-red-200 bg-white px-3 py-1.5 text-[0.76rem] font-semibold text-red-700 transition-colors hover:bg-red-50"
                        >
                            Lihat detail peringatan
                        </button>
                    </div>

                    <!-- 4A. MULTI-STEP JOURNEY PANEL (When a service flow is active) -->
                    <template x-if="journey">
                        <div class="overflow-hidden rounded-2xl border border-[#0E6245]/20 bg-[#F7FCFA]">
                            <div class="flex items-start justify-between gap-2 border-b border-[#0E6245]/12 bg-[#E8F5EF] p-3.5">
                                <div class="min-w-0">
                                    <span class="inline-flex items-center rounded-md bg-[#0B5338] px-2 py-0.5 text-[0.65rem] font-bold text-white" x-text="'Alur ' + journey.steps.length + ' Tahap'"></span>
                                    <h3 class="mt-1.5 text-[0.88rem] font-bold leading-snug text-[#0F172A]" x-text="journey.title"></h3>
                                    <p class="mt-0.5 text-[0.72rem] text-[#374151]" x-text="journey.summary"></p>
                                </div>
                                <button type="button" @click="clearJourney()" aria-label="Tutup alur layanan" class="flex h-7 w-7 shrink-0 items-center justify-center rounded-lg bg-white text-[#111827] hover:bg-gray-100">
                                    <i data-lucide="x" class="h-3.5 w-3.5"></i>
                                </button>
                            </div>
                            <div class="divide-y divide-[#E2ECE7] bg-white">
                                <template x-for="st in journey.steps" :key="'d-step-' + st.step">
                                    <div class="p-3.5">
                                        <div class="flex items-start gap-2.5">
                                            <span class="font-mono-num flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-[#0B5338] text-[0.72rem] font-bold text-white" x-text="st.step"></span>
                                            <div class="min-w-0 flex-1">
                                                <p class="text-[0.8rem] font-bold text-[#0F172A]" x-text="st.title"></p>
                                                <p class="mt-0.5 text-[0.75rem] font-semibold text-[#0E6245]" x-text="st.office.name"></p>
                                                <p class="mt-0.5 text-[0.7rem] text-[#6B7280]" x-text="formatKm(st.office.distance_km) + ' · ' + st.fee"></p>
                                                <div class="mt-2 flex items-center gap-2">
                                                    <button type="button" @click="focusOffice(st.office)" class="rounded-lg border border-gray-200 bg-white px-2.5 py-1 text-[0.72rem] font-semibold text-[#111827] hover:bg-gray-50">
                                                        Lihat Detail
                                                    </button>
                                                    <button type="button" @click="openNavigationBoard(st.office)" class="rounded-lg bg-[#0B5338] px-2.5 py-1 text-[0.72rem] font-semibold text-white hover:bg-[#0E6245]">
                                                        Rute ke Lokasi
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </template>
                            </div>
                        </div>
                    </template>

                    <!-- 4B. INSTANSI TERDEKAT LIST -->
                    <div>
                        <div class="mb-2.5 flex items-center justify-between gap-2">
                            <h2 class="text-[0.875rem] font-bold text-[#0F172A]">Instansi Terdekat</h2>
                            <button
                                type="button"
                                @click="sidebarFilterOpen = !sidebarFilterOpen"
                                :class="sidebarFilterOpen || radarFilter !== 'all' ? 'border-[#0E6245] bg-[#E8F5EF] text-[#0B5338]' : 'border-[#D8E5DF] bg-white text-[#374151] hover:bg-gray-50'"
                                class="inline-flex items-center gap-1.5 rounded-lg border px-2.5 py-1 text-[0.74rem] font-semibold transition-colors"
                            >
                                <i data-lucide="sliders-horizontal" class="h-3.5 w-3.5"></i>
                                <span>Filter</span>
                            </button>
                        </div>

                        <!-- Collapsible Quick Filter inside Sidebar -->
                        <div x-show="sidebarFilterOpen" x-cloak class="mb-3 flex flex-wrap gap-1.5 rounded-xl border border-[#E2ECE7] bg-[#F7FCFA] p-2">
                            <button type="button" @click="radarFilter = 'all'; runSearch()" :class="radarFilter === 'all' ? 'bg-[#111827] text-white' : 'bg-white text-[#374151]'" class="rounded-full px-2.5 py-1 text-[0.7rem] font-semibold">Semua</button>
                            <button type="button" @click="radarFilter = 'green'; runSearch()" :class="radarFilter === 'green' ? 'bg-[#0B5338] text-white' : 'bg-white text-[#0B5338]'" class="rounded-full px-2.5 py-1 text-[0.7rem] font-semibold">Aman</button>
                            <button type="button" @click="radarFilter = 'yellow'; runSearch()" :class="radarFilter === 'yellow' ? 'bg-amber-500 text-white' : 'bg-white text-amber-800'" class="rounded-full px-2.5 py-1 text-[0.7rem] font-semibold">Waspada</button>
                            <button type="button" @click="radarFilter = 'red'; runSearch()" :class="radarFilter === 'red' ? 'bg-red-600 text-white' : 'bg-white text-red-700'" class="rounded-full px-2.5 py-1 text-[0.7rem] font-semibold">Ada Laporan</button>
                            <button type="button" @click="radarFilter = 'black'; runSearch()" :class="radarFilter === 'black' ? 'bg-[#111827] text-white' : 'bg-white text-[#111827]'" class="rounded-full px-2.5 py-1 text-[0.7rem] font-semibold">Berisiko Tinggi</button>
                        </div>

                        <!-- Empty State -->
                        <div x-show="offices.length === 0" x-cloak class="rounded-2xl border border-dashed border-[#D4E2DB] bg-[#F9FCFA] p-5 text-center">
                            <p class="text-[0.82rem] font-bold text-[#111827]">Tidak ada instansi yang cocok</p>
                            <p class="mt-1 text-[0.72rem] text-[#6B7280]">Coba reset filter status atau pilih kota lain.</p>
                            <button type="button" @click="resetFilters()" class="mt-3 rounded-lg bg-[#0B5338] px-3 py-1.5 text-[0.74rem] font-semibold text-white">
                                Reset filter
                            </button>
                        </div>

                        <!-- Institution Cards -->
                        <div class="space-y-2">
                            <template x-for="office in visibleOffices()" :key="'desk-' + office.id">
                                <button
                                    type="button"
                                    @click="focusOffice(office)"
                                    :class="selectedOffice?.id === office.id ? 'border-[#0E6245] bg-[#F2FAF6] ring-1 ring-[#0E6245]/25' : 'border-[#E6EFEA] bg-white hover:border-[#0E6245]/35 hover:bg-[#FAFDFB]'"
                                    class="flex w-full items-center gap-3 rounded-2xl border p-3 text-left transition-all"
                                >
                                    <!-- Category Icon -->
                                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl" :class="officeIconBoxClass(office.type)">
                                        <i :data-lucide="officeIconName(office.type)" class="h-4.5 w-4.5"></i>
                                    </span>

                                    <!-- Name & Category -->
                                    <div class="min-w-0 flex-1">
                                        <p class="truncate text-[0.82rem] font-bold text-[#0F172A]" x-text="office.name"></p>
                                        <p class="mt-0.5 truncate text-[0.71rem] text-[#6B7280]" x-text="office.category_label"></p>
                                        <div class="mt-1.5 flex items-center gap-2">
                                            <span class="font-mono-num text-[0.72rem] font-semibold text-[#374151]" x-text="formatKm(office.distance_km)"></span>
                                            <span
                                                class="inline-flex items-center gap-1 rounded-full px-2 py-0.5 text-[0.66rem] font-bold"
                                                :class="statusBadgeClass(office.radar_level)"
                                                x-text="shortRadarLabel(office.radar_level)"
                                            ></span>
                                        </div>
                                    </div>

                                    <!-- Right Chevron -->
                                    <i data-lucide="chevron-right" class="h-4 w-4 shrink-0 text-[#9CA3AF]"></i>
                                </button>
                            </template>
                        </div>

                        <!-- Bottom Button: Lihat semua instansi -->
                        <button
                            x-show="offices.length > 4"
                            type="button"
                            @click="showAllOffices = !showAllOffices"
                            class="mt-3 flex min-h-[40px] w-full items-center justify-center rounded-xl border border-[#D4E2DB] bg-[#F7FCFA] px-4 py-2 text-[0.78rem] font-semibold text-[#0B5338] transition-colors hover:border-[#0E6245]/40 hover:bg-[#E8F5EF]"
                            x-text="showAllOffices ? 'Tampilkan lebih ringkas' : 'Lihat semua instansi (' + offices.length + ')'"
                        ></button>
                    </div>
                </div>
            </aside>

            <!-- ================================================================= -->
            <!-- RIGHT AREA: FULL-HEIGHT INTERACTIVE MAP + FLOATING CONTROLS       -->
            <!-- ================================================================= -->
            <div class="relative flex min-w-0 flex-1 flex-col lg:h-full">

                <!-- Interactive Map Canvas Area (Full Viewport Height on Desktop) -->
                <div class="relative h-[40dvh] min-h-[260px] w-full flex-none overflow-hidden bg-[#E6F1EC] lg:h-full lg:min-h-0 lg:flex-1">
                    <!-- Leaflet Map -->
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

                    <!-- Flash / Live Feedback Toast -->
                    @if (session('auth_success'))
                        <div class="pointer-events-none absolute inset-x-4 top-16 z-[475] flex justify-center">
                            <div class="pointer-events-auto rounded-xl border border-emerald-200 bg-emerald-50/95 px-4 py-2 text-[0.78rem] font-semibold text-emerald-900 shadow-lg backdrop-blur-md">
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
                            class="pointer-events-auto max-w-md rounded-xl border px-4 py-2 text-[0.78rem] font-semibold shadow-lg backdrop-blur-md"
                            :class="pulseToast?.kind === 'error' ? 'border-red-200 bg-red-50/95 text-red-900' : 'border-emerald-200 bg-emerald-50/95 text-emerald-900'"
                            x-text="pulseToast?.message"
                        ></div>
                    </div>

                    <!-- ========================================================= -->
                    <!-- FLOATING TOP MAP CONTROLS BAR (Desktop & Mobile)          -->
                    <!-- ========================================================= -->
                    <div class="pointer-events-none absolute inset-x-3 top-3 z-[440] flex flex-col gap-2 lg:inset-x-4 lg:top-4">
                        <!-- Desktop Top Controls Row -->
                        <div class="hidden flex-wrap items-center justify-between gap-2 lg:flex">
                            <!-- Left Controls: GPS Saya, Semarang, Lapor Pungli -->
                            <div class="pointer-events-auto flex items-center gap-2">
                                <button
                                    type="button"
                                    @click="locateUser()"
                                    data-ai-guide="peta-gps-button"
                                    :class="gpsActive ? 'border-[#0B5338] bg-[#0B5338] text-white' : 'border-[#D8E5DF] bg-white/95 text-[#111827] hover:border-[#0E6245] hover:text-[#0B5338]'"
                                    class="inline-flex min-h-[38px] items-center gap-1.5 rounded-xl border px-3 py-1.5 text-[0.78rem] font-semibold shadow-sm backdrop-blur-md transition-colors"
                                >
                                    <i data-lucide="map-pin" class="h-3.5 w-3.5" :class="gpsLoading ? 'animate-spin' : ''"></i>
                                    <span x-text="gpsLoading ? 'Mencari GPS...' : 'GPS Saya'"></span>
                                </button>

                                <!-- City Selector on Map -->
                                <div x-data="{ mapCityOpen: false }" class="relative">
                                    <button
                                        type="button"
                                        @click="mapCityOpen = !mapCityOpen"
                                        class="inline-flex min-h-[38px] items-center gap-2 rounded-xl border border-[#D8E5DF] bg-white/95 px-3 py-1.5 text-[0.78rem] font-semibold text-[#111827] shadow-sm backdrop-blur-md hover:border-[#0E6245]"
                                    >
                                        <span x-text="selectedCity === 'Semua' ? 'Semua Kota' : selectedCity"></span>
                                        <i data-lucide="chevron-down" class="h-3.5 w-3.5 text-[#6B7280]"></i>
                                    </button>
                                    <div
                                        x-show="mapCityOpen"
                                        x-cloak
                                        @click.outside="mapCityOpen = false"
                                        class="absolute left-0 z-50 mt-1.5 max-h-64 w-44 overflow-y-auto rounded-xl border border-[#E2ECE7] bg-white p-1.5 shadow-xl"
                                    >
                                        <button type="button" @click="selectedCity = 'Semua'; mapCityOpen = false; onCityChange()" :class="selectedCity === 'Semua' ? 'bg-[#E8F5EF] font-bold text-[#0B5338]' : 'text-[#111827] hover:bg-gray-50'" class="block w-full rounded-lg px-2.5 py-1.5 text-left text-[0.78rem]">Semua Kota</button>
                                        <template x-for="c in cities" :key="'mapc-' + c">
                                            <button type="button" @click="selectedCity = c; mapCityOpen = false; onCityChange()" :class="selectedCity === c ? 'bg-[#E8F5EF] font-bold text-[#0B5338]' : 'text-[#111827] hover:bg-gray-50'" class="block w-full rounded-lg px-2.5 py-1.5 text-left text-[0.78rem]" x-text="c"></button>
                                        </template>
                                    </div>
                                </div>

                                <a
                                    href="{{ route('portal.warga', ['tab' => 'lapor']) }}"
                                    data-ai-guide="peta-lapor-button"
                                    class="inline-flex min-h-[38px] items-center gap-1.5 rounded-xl bg-[#0B5338] px-3.5 py-1.5 text-[0.78rem] font-semibold text-white shadow-sm transition-colors hover:bg-[#0E6245]"
                                >
                                    <i data-lucide="shield-alert" class="h-3.5 w-3.5"></i>
                                    <span>Lapor Pungli</span>
                                </a>
                            </div>

                            <!-- Right Controls: 5-Status Filter Bar -->
                            <div class="pointer-events-auto flex items-center gap-1 rounded-full border border-[#D8E5DF] bg-white/95 p-1 shadow-sm backdrop-blur-md">
                                <button type="button" @click="radarFilter = 'all'; runSearch()" :class="radarFilter === 'all' ? 'bg-[#111827] text-white' : 'text-[#4B5563] hover:text-[#111827]'" class="rounded-full px-3 py-1 text-[0.72rem] font-semibold transition-colors">Semua</button>
                                <button type="button" @click="radarFilter = 'green'; runSearch()" :class="radarFilter === 'green' ? 'bg-[#0B5338] text-white' : 'text-[#111827] hover:bg-[#E8F5EF]'" class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-[0.72rem] font-semibold transition-colors"><span class="h-2 w-2 rounded-full bg-emerald-500"></span>Aman</button>
                                <button type="button" @click="radarFilter = 'yellow'; runSearch()" :class="radarFilter === 'yellow' ? 'bg-amber-500 text-white' : 'text-[#111827] hover:bg-amber-50'" class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-[0.72rem] font-semibold transition-colors"><span class="h-2 w-2 rounded-full bg-amber-400"></span>Waspada</button>
                                <button type="button" @click="radarFilter = 'red'; runSearch()" :class="radarFilter === 'red' ? 'bg-red-600 text-white' : 'text-[#111827] hover:bg-red-50'" class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-[0.72rem] font-semibold transition-colors"><span class="h-2 w-2 rounded-full bg-red-500"></span>Ada Laporan</button>
                                <button type="button" @click="radarFilter = 'black'; runSearch()" :class="radarFilter === 'black' ? 'bg-[#111827] text-white' : 'text-[#111827] hover:bg-gray-100'" class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-[0.72rem] font-semibold transition-colors"><span class="h-2 w-2 rounded-full bg-[#111827]"></span>Berisiko Tinggi</button>
                            </div>
                        </div>

                        <!-- Mobile Compact Filter Strip over Map -->
                        <div class="scrollbar-none pointer-events-auto flex items-center gap-1.5 overflow-x-auto pb-0.5 lg:hidden">
                            <button type="button" @click="radarFilter = 'all'; runSearch()" :class="radarFilter === 'all' ? 'bg-[#111827] text-white border-[#111827]' : 'bg-white/95 text-[#374151] border-[#D8E5DF]'" class="shrink-0 rounded-full border px-2.5 py-1 text-[0.7rem] font-semibold shadow-xs">Semua</button>
                            <button type="button" @click="radarFilter = 'green'; runSearch()" :class="radarFilter === 'green' ? 'bg-[#0B5338] text-white border-[#0B5338]' : 'bg-white/95 text-[#111827] border-[#D8E5DF]'" class="inline-flex shrink-0 items-center gap-1 rounded-full border px-2.5 py-1 text-[0.7rem] font-semibold shadow-xs"><span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>Aman</button>
                            <button type="button" @click="radarFilter = 'yellow'; runSearch()" :class="radarFilter === 'yellow' ? 'bg-amber-500 text-white border-amber-500' : 'bg-white/95 text-[#111827] border-[#D8E5DF]'" class="inline-flex shrink-0 items-center gap-1 rounded-full border px-2.5 py-1 text-[0.7rem] font-semibold shadow-xs"><span class="h-1.5 w-1.5 rounded-full bg-amber-400"></span>Waspada</button>
                            <button type="button" @click="radarFilter = 'red'; runSearch()" :class="radarFilter === 'red' ? 'bg-red-600 text-white border-red-600' : 'bg-white/95 text-[#111827] border-[#D8E5DF]'" class="inline-flex shrink-0 items-center gap-1 rounded-full border px-2.5 py-1 text-[0.7rem] font-semibold shadow-xs"><span class="h-1.5 w-1.5 rounded-full bg-red-500"></span>Ada Laporan</button>
                            <button type="button" @click="radarFilter = 'black'; runSearch()" :class="radarFilter === 'black' ? 'bg-[#111827] text-white border-[#111827]' : 'bg-white/95 text-[#111827] border-[#D8E5DF]'" class="inline-flex shrink-0 items-center gap-1 rounded-full border px-2.5 py-1 text-[0.7rem] font-semibold shadow-xs"><span class="h-1.5 w-1.5 rounded-full bg-[#111827]"></span>Berisiko Tinggi</button>
                        </div>
                    </div>

                    <!-- ========================================================= -->
                    <!-- RIGHT-SIDE MAP CONTROLS (Layer, GPS, Zoom +/-)            -->
                    <!-- ========================================================= -->
                    <div class="pointer-events-auto absolute right-3 bottom-6 z-[440] flex flex-col items-end gap-1.5 lg:right-4 lg:bottom-8">
                        <!-- Layer Switcher -->
                        <div class="relative flex items-center gap-1.5">
                            <div
                                x-show="layerMenuOpen"
                                x-cloak
                                x-transition.opacity.duration.150ms
                                @click.outside="layerMenuOpen = false"
                                class="flex items-center gap-1 rounded-xl border border-[#D8E5DF] bg-white/98 p-1 shadow-lg backdrop-blur-md"
                            >
                                <button type="button" @click="setMapMode('default')" :class="mapMode === 'default' ? 'bg-[#0B5338] text-white' : 'text-[#111827] hover:bg-gray-100'" class="rounded-lg px-2.5 py-1 text-[0.72rem] font-semibold">Default</button>
                                <button type="button" @click="setMapMode('satellite')" :class="mapMode === 'satellite' ? 'bg-[#0B5338] text-white' : 'text-[#111827] hover:bg-gray-100'" class="rounded-lg px-2.5 py-1 text-[0.72rem] font-semibold">Satelit</button>
                                <button type="button" @click="setMapMode('3d')" :class="mapMode === '3d' ? 'bg-[#0B5338] text-white' : 'text-[#111827] hover:bg-gray-100'" class="rounded-lg px-2.5 py-1 text-[0.72rem] font-semibold">3D</button>
                            </div>

                            <button
                                type="button"
                                @click="layerMenuOpen = !layerMenuOpen"
                                data-ai-guide="peta-layer-button"
                                title="Ganti tampilan layer peta"
                                aria-label="Layer peta"
                                :class="mapMode !== 'default' ? 'border-[#0B5338] bg-[#E8F5EF] text-[#0B5338]' : 'border-[#D8E5DF] bg-white/95 text-[#111827]'"
                                class="flex h-9 items-center gap-1.5 rounded-xl border px-2.5 shadow-sm backdrop-blur-md transition-colors hover:bg-[#E8F5EF] lg:h-10 lg:px-3"
                            >
                                <i data-lucide="layers" class="h-4 w-4"></i>
                                <span class="text-[0.72rem] font-semibold" x-text="mapMode === 'default' ? 'Layer' : (mapMode === 'satellite' ? 'Satelit' : '3D')"></span>
                            </button>
                        </div>

                        <!-- Current Location GPS Button -->
                        <button
                            type="button"
                            @click="locateUser()"
                            title="Lokasi saat ini"
                            aria-label="Pusatkan ke lokasi saat ini"
                            :class="gpsActive ? 'border-[#0B5338] bg-[#0B5338] text-white' : 'border-[#D8E5DF] bg-white/95 text-[#111827] hover:bg-[#E8F5EF] hover:text-[#0B5338]'"
                            class="flex h-9 w-9 items-center justify-center rounded-xl border shadow-sm backdrop-blur-md transition-colors lg:h-10 lg:w-10"
                        >
                            <i data-lucide="crosshair" class="h-4 w-4" :class="gpsLoading ? 'animate-spin' : ''"></i>
                        </button>

                        <!-- Zoom + / - -->
                        <div class="flex flex-col overflow-hidden rounded-xl border border-[#D8E5DF] bg-white/95 shadow-sm backdrop-blur-md">
                            <button
                                type="button"
                                @click="zoomIn()"
                                aria-label="Perbesar peta"
                                class="flex h-9 w-9 items-center justify-center border-b border-gray-100 text-[1.05rem] font-bold text-[#111827] hover:bg-[#E8F5EF] lg:h-10 lg:w-10"
                            >
                                +
                            </button>
                            <button
                                type="button"
                                @click="zoomOut()"
                                aria-label="Perkecil peta"
                                class="flex h-9 w-9 items-center justify-center text-[1.05rem] font-bold text-[#111827] hover:bg-[#E8F5EF] lg:h-10 lg:w-10"
                            >
                                −
                            </button>
                        </div>
                    </div>

                    <!-- ========================================================= -->
                    <!-- DEDICATED TURN-BY-TURN NAVIGATION BOARD (Preserved!)      -->
                    <!-- ========================================================= -->
                    <div
                        x-show="navPanelOpen"
                        x-cloak
                        x-transition.opacity.duration.150ms
                        class="pointer-events-none absolute inset-x-3 top-14 z-[470] flex justify-start lg:top-16 lg:left-4 lg:w-[360px]"
                    >
                        <div class="pointer-events-auto flex max-h-[65dvh] w-full flex-col overflow-hidden rounded-2xl border border-[#0B5338]/15 bg-white/98 shadow-2xl backdrop-blur-md">
                            <div class="flex items-start justify-between gap-2 border-b border-gray-100 bg-[#F4FAF7] px-4 py-3">
                                <div class="flex min-w-0 items-start gap-2.5">
                                    <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-xl bg-[#0B5338] text-white">
                                        <i data-lucide="navigation" class="h-4 w-4"></i>
                                    </span>
                                    <div class="min-w-0">
                                        <p class="text-[0.68rem] font-bold text-[#0E6245]">Mode Navigasi Aktif</p>
                                        <h3 class="truncate text-[0.86rem] font-bold text-[#0F172A]" x-text="liveNav.targetOffice?.name || 'Tujuan Instansi'"></h3>
                                        <p class="truncate text-[0.7rem] text-[#6B7280]" x-text="liveNav.gpsStateText"></p>
                                    </div>
                                </div>
                                <button type="button" @click="closeNavigationBoard()" aria-label="Tutup navigasi" class="flex h-7 w-7 shrink-0 items-center justify-center rounded-lg border border-gray-200 bg-white text-[#111827]">
                                    <i data-lucide="x" class="h-3.5 w-3.5"></i>
                                </button>
                            </div>

                            <div class="space-y-3 overflow-y-auto p-3.5">
                                <!-- Travel Modes -->
                                <div class="grid grid-cols-3 gap-1.5">
                                    <button type="button" @click="setTravelMode('motor')" :class="travelMode === 'motor' ? 'bg-[#0B5338] text-white' : 'bg-[#F3F4F6] text-[#111827]'" class="min-h-[38px] rounded-xl px-2 py-1.5 text-[0.74rem] font-semibold">Motor</button>
                                    <button type="button" @click="setTravelMode('mobil')" :class="travelMode === 'mobil' ? 'bg-[#0B5338] text-white' : 'bg-[#F3F4F6] text-[#111827]'" class="min-h-[38px] rounded-xl px-2 py-1.5 text-[0.74rem] font-semibold">Mobil</button>
                                    <button type="button" @click="setTravelMode('jalan')" :class="travelMode === 'jalan' ? 'bg-[#0B5338] text-white' : 'bg-[#F3F4F6] text-[#111827]'" class="min-h-[38px] rounded-xl px-2 py-1.5 text-[0.74rem] font-semibold">Jalan Kaki</button>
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
                                                <p class="font-mono-num text-[0.8rem] font-bold text-[#111827]">
                                                    <span x-text="opt.durationText"></span>
                                                    <span class="font-normal text-[#6B7280]" x-text="' (' + opt.distanceText + ')'"></span>
                                                </p>
                                                <p class="truncate text-[0.7rem] text-[#4B5563]" x-text="opt.summary"></p>
                                            </div>
                                            <span class="shrink-0 rounded-full bg-[#E8F5EF] px-2 py-0.5 text-[0.65rem] font-bold text-[#0B5338]" x-text="rIdx === 0 ? 'Tercepat' : 'Alternatif'"></span>
                                        </button>
                                    </template>
                                </div>

                                <!-- Turn-by-turn Box -->
                                <div class="rounded-xl border border-[#0E6245]/20 bg-[#F4FAF7] p-3">
                                    <p class="text-[0.8rem] font-bold text-[#0F172A]" x-text="liveNav.currentInstruction || 'Menyiapkan rute perjalanan...'"></p>
                                    <div class="mt-2 flex items-center justify-between gap-2">
                                        <button type="button" @click="toggleNavSimulation()" :class="liveNav.simulating ? 'bg-[#0B5338] text-white' : 'bg-white text-[#111827] border border-gray-200'" class="rounded-lg px-2.5 py-1 text-[0.72rem] font-semibold" x-text="liveNav.simulating ? 'Pause Gerak' : 'Simulasi Gerak'"></button>
                                        <div x-show="liveNav.steps.length > 1" class="flex items-center gap-1">
                                            <button type="button" @click="prevNavStep()" class="rounded-lg border border-gray-200 bg-white px-2 py-1 text-[0.72rem] font-bold">←</button>
                                            <button type="button" @click="nextNavStep()" class="rounded-lg border border-gray-200 bg-white px-2 py-1 text-[0.72rem] font-bold">→</button>
                                        </div>
                                    </div>
                                </div>

                                <div class="flex items-center gap-2">
                                    <a :href="liveNav.targetOffice ? ('https://www.google.com/maps/dir/?api=1&destination=' + liveNav.targetOffice.lat + ',' + liveNav.targetOffice.lng) : '#'" target="_blank" rel="noopener noreferrer" class="flex-1 rounded-xl border border-gray-200 bg-white py-2 text-center text-[0.75rem] font-semibold text-[#111827] hover:bg-gray-50">
                                        Buka Google Maps
                                    </a>
                                    <button type="button" @click="stopLiveNavigation()" class="rounded-xl bg-red-50 px-3.5 py-2 text-[0.75rem] font-semibold text-red-700 hover:bg-red-100">
                                        Hentikan
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- ========================================================= -->
                    <!-- FLOATING DETAIL CARD AT BOTTOM OF MAP (When clicked!)     -->
                    <!-- ========================================================= -->
                    <div
                        x-show="selectedOffice && !navPanelOpen"
                        x-cloak
                        x-transition:enter="transition ease-out duration-200"
                        x-transition:enter-start="opacity-0 translate-y-3"
                        x-transition:enter-end="opacity-100 translate-y-0"
                        class="pointer-events-none absolute inset-x-3 bottom-4 z-[450] flex justify-center lg:inset-x-4 lg:right-20 lg:bottom-5 lg:justify-start"
                    >
                        <template x-if="selectedOffice">
                            <div class="pointer-events-auto w-full max-w-[600px] overflow-hidden rounded-2xl border border-[#D8E5DF] bg-white shadow-[0_20px_48px_-14px_rgba(11,83,56,0.28)]">
                                <div class="flex flex-col sm:flex-row">
                                    <!-- Building Photo + Status Badge -->
                                    <div class="relative h-32 w-full shrink-0 bg-[#E8F5EF] sm:h-auto sm:w-44">
                                        <img
                                            :src="officePhotoUrl(selectedOffice)"
                                            :alt="selectedOffice.name"
                                            class="h-full w-full object-cover"
                                        >
                                        <span
                                            class="absolute top-2.5 left-2.5 inline-flex items-center gap-1.5 rounded-full px-2.5 py-0.5 text-[0.68rem] font-bold shadow-xs"
                                            :class="statusBadgeSolidClass(selectedOffice.radar_level)"
                                        >
                                            <span class="h-1.5 w-1.5 rounded-full bg-current"></span>
                                            <span x-text="shortRadarLabel(selectedOffice.radar_level)"></span>
                                        </span>
                                        <button
                                            type="button"
                                            @click="closeSelectedOffice()"
                                            aria-label="Tutup kartu detail"
                                            class="absolute top-2 right-2 flex h-7 w-7 items-center justify-center rounded-full bg-white/90 text-[#111827] shadow-xs sm:hidden"
                                        >
                                            <i data-lucide="x" class="h-3.5 w-3.5"></i>
                                        </button>
                                    </div>

                                    <!-- Card Body -->
                                    <div class="flex min-w-0 flex-1 flex-col justify-between p-3.5 sm:p-4">
                                        <div>
                                            <div class="flex items-start justify-between gap-2">
                                                <div class="min-w-0">
                                                    <h3 class="truncate text-[0.95rem] font-extrabold text-[#0F172A]" x-text="selectedOffice.name"></h3>
                                                    <p class="mt-0.5 text-[0.74rem] font-medium text-[#0E6245]" x-text="selectedOffice.category_label"></p>
                                                </div>
                                                <button
                                                    type="button"
                                                    @click="closeSelectedOffice()"
                                                    aria-label="Tutup kartu detail"
                                                    class="hidden h-7 w-7 shrink-0 items-center justify-center rounded-lg text-[#6B7280] hover:bg-gray-100 hover:text-[#111827] sm:flex"
                                                >
                                                    <i data-lucide="x" class="h-4 w-4"></i>
                                                </button>
                                            </div>

                                            <!-- 3 Compact Info Columns: Jarak, Jam Operasional, Rating -->
                                            <div class="mt-2.5 grid grid-cols-3 gap-2 rounded-xl bg-[#F7FCFA] p-2 text-left">
                                                <div>
                                                    <p class="font-mono-num text-[0.76rem] font-bold text-[#0F172A]" x-text="formatKm(selectedOffice.distance_km)"></p>
                                                    <p class="text-[0.64rem] text-[#6B7280]">Jarak</p>
                                                </div>
                                                <div>
                                                    <p class="truncate text-[0.74rem] font-bold text-[#0F172A]" x-text="selectedOffice.opening_hours || '08.00 - 15.00'"></p>
                                                    <p class="text-[0.64rem] text-[#6B7280]">Jam Operasional</p>
                                                </div>
                                                <div>
                                                    <p class="flex items-center gap-1 text-[0.76rem] font-bold text-[#0F172A]">
                                                        <svg class="h-3.5 w-3.5 text-amber-400" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                                                        <span x-text="officeRating(selectedOffice)"></span>
                                                    </p>
                                                    <p class="text-[0.64rem] text-[#6B7280]" x-text="'(' + officeReviewCount(selectedOffice) + ' ulasan)'"></p>
                                                </div>
                                            </div>

                                            <!-- Layanan Tersedia Tags -->
                                            <div class="mt-2.5">
                                                <p class="mb-1 text-[0.66rem] font-bold tracking-wide text-[#6B7280] uppercase">Layanan Tersedia</p>
                                                <div class="flex flex-wrap items-center gap-1">
                                                    <template x-for="(tag, idx) in officeServiceTags(selectedOffice, 4)" :key="'ftag-' + idx">
                                                        <span class="rounded-md bg-[#E8F5EF] px-2 py-0.5 text-[0.68rem] font-semibold text-[#0B5338]" x-text="tag"></span>
                                                    </template>
                                                    <span
                                                        x-show="officeExtraTagCount(selectedOffice, 4) > 0"
                                                        class="rounded-md bg-gray-100 px-2 py-0.5 text-[0.68rem] font-semibold text-[#4B5563]"
                                                        x-text="'+' + officeExtraTagCount(selectedOffice, 4) + ' lainnya'"
                                                    ></span>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- 2 Action Buttons -->
                                        <div class="mt-3 flex items-center gap-2">
                                            <button
                                                type="button"
                                                @click="detailModalOpen = true; $nextTick(() => window.refreshLucideIcons?.())"
                                                class="inline-flex min-h-[38px] flex-1 items-center justify-center rounded-xl bg-[#0B5338] px-3.5 py-2 text-[0.78rem] font-semibold text-white transition-colors hover:bg-[#0E6245]"
                                            >
                                                Lihat Detail
                                            </button>
                                            <button
                                                type="button"
                                                @click="openNavigationBoard(selectedOffice)"
                                                class="inline-flex min-h-[38px] flex-1 items-center justify-center gap-1.5 rounded-xl border border-[#D1D5DB] bg-white px-3.5 py-2 text-[0.78rem] font-semibold text-[#111827] transition-colors hover:border-[#0E6245] hover:bg-[#F4FAF7] hover:text-[#0B5338]"
                                            >
                                                <i data-lucide="navigation" class="h-3.5 w-3.5"></i>
                                                <span>Rute ke Lokasi</span>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </template>
                    </div>
                </div>
            </div>

            <!-- ================================================================= -->
            <!-- MOBILE WHITE BOTTOM SHEET (Instansi Terdekat + Live Alert)        -->
            <!-- ================================================================= -->
            <section class="relative z-20 -mt-4 flex-1 rounded-t-3xl border-t border-[#E2ECE7] bg-white px-4 pt-3 pb-24 shadow-[0_-10px_28px_-10px_rgba(11,83,56,0.14)] lg:hidden">
                <div class="mx-auto mb-3 h-1 w-10 rounded-full bg-gray-200"></div>

                <!-- Mobile Active Journey -->
                <template x-if="journey">
                    <div class="mb-4 overflow-hidden rounded-2xl border border-[#0E6245]/20 bg-[#F7FCFA]">
                        <div class="flex items-start justify-between gap-2 bg-[#E8F5EF] p-3">
                            <div class="min-w-0">
                                <span class="rounded-md bg-[#0B5338] px-2 py-0.5 text-[0.64rem] font-bold text-white" x-text="'Alur ' + journey.steps.length + ' Tahap'"></span>
                                <h3 class="mt-1 text-[0.84rem] font-bold text-[#0F172A]" x-text="journey.title"></h3>
                            </div>
                            <button type="button" @click="clearJourney()" class="flex h-7 w-7 items-center justify-center rounded-lg bg-white text-[#111827]">
                                <i data-lucide="x" class="h-3.5 w-3.5"></i>
                            </button>
                        </div>
                        <div class="divide-y divide-gray-100 bg-white">
                            <template x-for="st in journey.steps" :key="'m-step-' + st.step">
                                <div class="flex items-center justify-between gap-2 p-3">
                                    <div class="flex min-w-0 items-center gap-2.5">
                                        <span class="font-mono-num flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-[#0B5338] text-[0.7rem] font-bold text-white" x-text="st.step"></span>
                                        <div class="min-w-0">
                                            <p class="truncate text-[0.78rem] font-bold text-[#0F172A]" x-text="st.office.name"></p>
                                            <p class="truncate text-[0.68rem] text-[#6B7280]" x-text="st.title"></p>
                                        </div>
                                    </div>
                                    <button type="button" @click="openNavigationBoard(st.office)" class="shrink-0 rounded-lg bg-[#0B5338] px-2.5 py-1.5 text-[0.7rem] font-semibold text-white">Rute</button>
                                </div>
                            </template>
                        </div>
                    </div>
                </template>

                <!-- Mobile Instansi Terdekat Header -->
                <div class="mb-2.5 flex items-center justify-between">
                    <h2 class="text-[0.9rem] font-bold text-[#0F172A]">Instansi Terdekat</h2>
                    <a href="{{ route('portal.warga', ['tab' => 'lapor']) }}" class="inline-flex items-center gap-1 rounded-lg bg-[#FFF5F5] px-2.5 py-1 text-[0.7rem] font-bold text-red-700">
                        <i data-lucide="shield-alert" class="h-3 w-3"></i>
                        Lapor Pungli
                    </a>
                </div>

                <!-- Mobile Instansi List -->
                <div class="space-y-2">
                    <template x-for="office in visibleOffices()" :key="'mob-o-' + office.id">
                        <button
                            type="button"
                            @click="focusOffice(office)"
                            :class="selectedOffice?.id === office.id ? 'border-[#0E6245] bg-[#F2FAF6]' : 'border-[#E6EFEA] bg-white'"
                            class="flex w-full items-center gap-3 rounded-2xl border p-3 text-left"
                        >
                            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl" :class="officeIconBoxClass(office.type)">
                                <i :data-lucide="officeIconName(office.type)" class="h-4.5 w-4.5"></i>
                            </span>
                            <div class="min-w-0 flex-1">
                                <p class="truncate text-[0.82rem] font-bold text-[#0F172A]" x-text="office.name"></p>
                                <p class="truncate text-[0.7rem] text-[#6B7280]" x-text="office.category_label"></p>
                                <div class="mt-1 flex items-center gap-2">
                                    <span class="font-mono-num text-[0.7rem] font-semibold text-[#374151]" x-text="formatKm(office.distance_km)"></span>
                                    <span class="rounded-full px-2 py-0.5 text-[0.64rem] font-bold" :class="statusBadgeClass(office.radar_level)" x-text="shortRadarLabel(office.radar_level)"></span>
                                </div>
                            </div>
                            <i data-lucide="chevron-right" class="h-4 w-4 shrink-0 text-[#9CA3AF]"></i>
                        </button>
                    </template>
                </div>

                <button
                    x-show="offices.length > 4"
                    type="button"
                    @click="showAllOffices = !showAllOffices"
                    class="mt-3 flex min-h-[38px] w-full items-center justify-center rounded-xl border border-[#D4E2DB] bg-[#F7FCFA] text-[0.76rem] font-semibold text-[#0B5338]"
                    x-text="showAllOffices ? 'Tampilkan lebih ringkas' : 'Lihat semua instansi (' + offices.length + ')'"
                ></button>

                <!-- Mobile PERINGATAN LAPANGAN LIVE Card -->
                <div class="mt-4 rounded-2xl border border-red-200 bg-[#FFF5F5] p-3.5">
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-[0.68rem] font-extrabold tracking-[0.06em] text-red-700 uppercase">PERINGATAN LAPANGAN LIVE</span>
                        <span class="inline-flex items-center gap-1 rounded-full bg-red-100 px-2 py-0.5 text-[0.65rem] font-bold text-red-700">
                            <span class="h-1.5 w-1.5 rounded-full bg-red-600"></span>
                            Live
                        </span>
                    </div>
                    <p class="mt-1.5 text-[0.82rem] font-bold text-[#111827]" x-text="primaryAlertTitle()"></p>
                    <p class="mt-0.5 text-[0.7rem] text-[#6B7280]" x-text="primaryAlertMeta()"></p>
                    <button
                        type="button"
                        @click="openPrimaryAlert()"
                        class="mt-2.5 flex min-h-[36px] w-full items-center justify-center rounded-xl border border-red-200 bg-white text-[0.75rem] font-semibold text-red-700"
                    >
                        Lihat detail peringatan
                    </button>
                </div>
            </section>
        </div>

        <!-- ===================================================================== -->
        <!-- FULL DETAIL & DENYUT LOKET LIVE MODAL (When "Lihat Detail" clicked)   -->
        <!-- ===================================================================== -->
        <div
            x-show="detailModalOpen && selectedOffice"
            x-cloak
            x-transition.opacity.duration.150ms
            @click.self="detailModalOpen = false"
            class="fixed inset-0 z-[520] flex items-end justify-center bg-black/45 p-0 backdrop-blur-xs sm:items-center sm:p-4"
        >
            <div class="max-h-[88dvh] w-full max-w-lg overflow-y-auto rounded-t-3xl bg-white shadow-2xl sm:rounded-3xl">
                @include('pages.partials.maps-panel-content')
            </div>
        </div>

        @unless ($isWargaPortal)
            <!-- ===================================================================== -->
            <!-- MOBILE SLIDE-OVER HAMBURGER MENU                                      -->
            <!-- ===================================================================== -->
            <div
                x-show="mobileMenuOpen"
                x-cloak
                x-transition.opacity.duration.150ms
                @click.self="mobileMenuOpen = false"
                class="fixed inset-0 z-[530] flex bg-black/45 backdrop-blur-xs lg:hidden"
            >
                <div class="flex h-full w-72 max-w-[82vw] flex-col justify-between bg-white p-5 shadow-2xl">
                    <div>
                        <div class="flex items-center justify-between border-b border-gray-100 pb-4">
                            <span class="text-[1rem] font-extrabold text-[#0B5338]">SAKPINTU</span>
                            <button type="button" @click="mobileMenuOpen = false" aria-label="Tutup menu" class="flex h-8 w-8 items-center justify-center rounded-lg bg-gray-100 text-[#111827]">
                                <i data-lucide="x" class="h-4 w-4"></i>
                            </button>
                        </div>
                        <nav class="mt-4 space-y-1">
                            <a href="{{ route('home') }}" class="block rounded-xl px-3 py-2.5 text-[0.875rem] font-semibold text-[#1F2937] hover:bg-[#E8F5EF]">Beranda</a>
                            <a href="{{ route('dompet.ajaib') }}" class="block rounded-xl px-3 py-2.5 text-[0.875rem] font-semibold text-[#1F2937] hover:bg-[#E8F5EF]">Dompet Ajaib</a>
                            <a href="{{ route('maps') }}" class="block rounded-xl bg-[#E8F5EF] px-3 py-2.5 text-[0.875rem] font-bold text-[#0B5338]">Peta Layanan Publik</a>
                            <a href="{{ route('diagnose') }}" class="block rounded-xl px-3 py-2.5 text-[0.875rem] font-semibold text-[#1F2937] hover:bg-[#E8F5EF]">Diagnosa Syarat</a>
                            <a href="{{ route('inspector') }}" class="block rounded-xl px-3 py-2.5 text-[0.875rem] font-semibold text-[#1F2937] hover:bg-[#E8F5EF]">Cek Berkas</a>
                            <a href="{{ route('studio') }}" class="block rounded-xl px-3 py-2.5 text-[0.875rem] font-semibold text-[#1F2937] hover:bg-[#E8F5EF]">Studio Surat A4</a>
                            <a href="{{ route('edukasi.index') }}" class="block rounded-xl px-3 py-2.5 text-[0.875rem] font-semibold text-[#1F2937] hover:bg-[#E8F5EF]">Edukasi</a>
                        </nav>
                    </div>
                    <div class="border-t border-gray-100 pt-4">
                        @auth
                            <a href="{{ route('portal.warga') }}" class="block w-full rounded-xl bg-[#0B5338] py-2.5 text-center text-[0.84rem] font-semibold text-white">Dashboard Warga</a>
                        @else
                            <a href="{{ route('login') }}" class="block w-full rounded-xl bg-[#0B5338] py-2.5 text-center text-[0.84rem] font-semibold text-white">Masuk ke Akun</a>
                        @endauth
                    </div>
                </div>
            </div>

            <!-- ===================================================================== -->
            <!-- MOBILE FIXED 5-TAB BOTTOM NAVIGATION BAR                              -->
            <!-- (Beranda, Peta [active], Layanan, Dompet, Akun)                       -->
            <!-- ===================================================================== -->
            <nav
                aria-label="Navigasi bawah mobile"
                class="no-print fixed inset-x-0 bottom-0 z-50 border-t border-[#E2ECE7] bg-white/98 backdrop-blur-md lg:hidden"
                style="padding-bottom: env(safe-area-inset-bottom);"
            >
                <div class="mx-auto grid max-w-lg grid-cols-5 px-1 py-1.5">
                    <a href="{{ route('home') }}" class="flex flex-col items-center justify-center gap-1 rounded-xl py-1 text-[#6B7280] hover:text-[#0B5338]">
                        <i data-lucide="home" class="h-5 w-5"></i>
                        <span class="text-[0.65rem] font-medium">Beranda</span>
                    </a>
                    <a href="{{ route('maps') }}" aria-current="page" class="flex flex-col items-center justify-center gap-1 rounded-xl py-1 text-[#0E6245]">
                        <span class="flex h-7 w-11 items-center justify-center rounded-full bg-[#E8F5EF] text-[#0B5338]">
                            <i data-lucide="map-pin" class="h-4.5 w-4.5"></i>
                        </span>
                        <span class="text-[0.65rem] font-bold text-[#0B5338]">Peta</span>
                    </a>
                    <a href="{{ route('diagnose') }}" class="flex flex-col items-center justify-center gap-1 rounded-xl py-1 text-[#6B7280] hover:text-[#0B5338]">
                        <i data-lucide="grid" class="h-5 w-5"></i>
                        <span class="text-[0.65rem] font-medium">Layanan</span>
                    </a>
                    <a href="{{ route('dompet.ajaib') }}" class="flex flex-col items-center justify-center gap-1 rounded-xl py-1 text-[#6B7280] hover:text-[#0B5338]">
                        <i data-lucide="wallet" class="h-5 w-5"></i>
                        <span class="text-[0.65rem] font-medium">Dompet</span>
                    </a>
                    <a href="{{ auth()->check() ? route('portal.warga') : route('login') }}" class="flex flex-col items-center justify-center gap-1 rounded-xl py-1 text-[#6B7280] hover:text-[#0B5338]">
                        <i data-lucide="user" class="h-5 w-5"></i>
                        <span class="text-[0.65rem] font-medium">Akun</span>
                    </a>
                </div>
            </nav>
        @endunless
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
            let searchSeq = 0;

            const haversineMeters = (lat1, lng1, lat2, lng2) => {
                const R = 6371000;
                const dLat = (lat2 - lat1) * Math.PI / 180;
                const dLng = (lng2 - lng1) * Math.PI / 180;
                const a = Math.sin(dLat / 2) ** 2 + Math.cos(lat1 * Math.PI / 180) * Math.cos(lat2 * Math.PI / 180) * Math.sin(dLng / 2) ** 2;
                return 2 * R * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));
            };

            const SERVICE_TAG_LABELS = {
                'ktp': 'Kependudukan',
                'kk': 'Kartu Keluarga',
                'akta': 'Akta Catatan Sipil',
                'perizinan': 'Perizinan',
                'nib': 'NIB UMKM',
                'oss': 'Perizinan OSS',
                'kesehatan': 'Kesehatan',
                'bpjs': 'Kesehatan',
                'sosial': 'Sosial',
                'paspor': 'Imigrasi & Paspor',
                'skck': 'SKCK',
                'stplk': 'Surat Kehilangan',
                'sim-ujian': 'Ujian SIM',
                'sim-cetak': 'Cetak SIM',
                'sim': 'Layanan SIM',
                'stnk': 'Samsat / STNK',
            };

            return {
                cities: config.cities,
                cityCenters: config.cityCenters,
                goalChips: config.goalChips || [],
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

                mapMode: 'default',
                mapBearing: 0,
                layerMenuOpen: false,
                travelMode: 'motor',
                routeOptions: [],
                selectedRouteIdx: 0,

                sidebarFilterOpen: false,
                showAllOffices: false,
                detailModalOpen: false,
                mobileMenuOpen: false,
                notifOpen: false,
                navPanelOpen: false,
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
                    gpsStateText: 'Siap navigasi · pilih moda atau mulai simulasi',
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
                        }, 220);
                    });
                },

                visibleOffices() {
                    return this.showAllOffices ? this.offices : this.offices.slice(0, 5);
                },

                formatKm(km) {
                    if (km === null || km === undefined || km === '') return '-';
                    return Number(km).toFixed(2).replace('.', ',') + ' km';
                },

                shortRadarLabel(level) {
                    if (level === 'green') return 'Aman';
                    if (level === 'yellow') return 'Waspada';
                    if (level === 'red') return 'Ada Laporan';
                    return 'Berisiko Tinggi';
                },

                statusBadgeClass(level) {
                    if (level === 'green') return 'bg-[#E8F5EF] text-[#0B5338]';
                    if (level === 'yellow') return 'bg-amber-100 text-amber-800';
                    if (level === 'red') return 'bg-red-100 text-red-700';
                    return 'bg-[#111827] text-white';
                },

                statusBadgeSolidClass(level) {
                    if (level === 'green') return 'bg-[#0B5338] text-white';
                    if (level === 'yellow') return 'bg-amber-500 text-white';
                    if (level === 'red') return 'bg-red-600 text-white';
                    return 'bg-[#111827] text-white';
                },

                statusTextClass(level) {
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
                    if (t === 'dukcapil') return 'bg-[#EEF2FF] text-[#4338CA]';
                    if (t === 'polsek' || t === 'satpas') return 'bg-[#FFFBEB] text-[#B45309]';
                    if (t === 'imigrasi') return 'bg-[#EFF6FF] text-[#1D4ED8]';
                    return 'bg-[#F0FDFA] text-[#0F766E]';
                },

                officeRating(office) {
                    const rate = Number(office?.clean_rate ?? 92);
                    return (4.0 + (Math.min(100, Math.max(40, rate)) / 100) * 0.85).toFixed(1);
                },

                officeReviewCount(office) {
                    const base = Number(office?.reports_count ?? 0);
                    return Math.max(24, base > 0 ? base * 16 : 128);
                },

                officeServiceTags(office, limit = 4) {
                    const raw = Array.isArray(office?.services) ? office.services : [];
                    if (raw.length === 0) {
                        const fallback = ['Perizinan', 'Kependudukan', 'Kesehatan', 'Sosial'];
                        return fallback.slice(0, limit);
                    }
                    const mapped = raw.map((s) => {
                        const key = String(s).toLowerCase().trim();
                        return SERVICE_TAG_LABELS[key] || (key.charAt(0).toUpperCase() + key.slice(1).replace(/[-_]/g, ' '));
                    });
                    return [...new Set(mapped)].slice(0, limit);
                },

                officeExtraTagCount(office, limit = 4) {
                    const raw = Array.isArray(office?.services) ? office.services : [];
                    if (raw.length === 0 && (office?.type || '').toLowerCase() === 'mpp') return 6;
                    return Math.max(0, raw.length - limit);
                },

                primaryAlertTitle() {
                    if (this.alerts.length > 0) {
                        const a = this.alerts[0];
                        return `${a.office_name}: ${a.status_label}`;
                    }
                    return 'Disdukcapil Kota Semarang: Blanko Habis';
                },

                primaryAlertMeta() {
                    if (this.alerts.length > 0) {
                        const a = this.alerts[0];
                        return `${a.active_reports} laporan warga • ${a.last_updated}`;
                    }
                    return '3 laporan warga • 3 menit yang lalu';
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

                officePhotoUrl(office) {
                    const t = (office?.type || '').toLowerCase();
                    if (this.officePhotos[t]) return this.officePhotos[t];
                    if (t === 'mpp') return this.officePhotos.mpp;
                    if (t === 'dukcapil') return this.officePhotos.dukcapil;
                    if (t === 'polsek') return this.officePhotos.polsek || this.officePhotos.satpas;
                    if (t === 'imigrasi') return this.officePhotos.imigrasi || this.officePhotos.dukcapil;
                    if (t === 'klinik_sim') return this.officePhotos.klinik_sim || this.officePhotos.satpas;
                    return this.officePhotos.mpp;
                },

                travelModeLabel() {
                    if (this.travelMode === 'mobil') return 'Mobil';
                    if (this.travelMode === 'jalan') return 'Jalan Kaki';
                    return 'Motor';
                },

                autocompleteItems() {
                    const q = (this.query || '').trim().toLowerCase();
                    const items = [];

                    this.goalChips.forEach((chip) => {
                        if (!q || chip.label.toLowerCase().includes(q) || chip.q.includes(q)) {
                            items.push({
                                key: 'goal-' + chip.q,
                                kind: 'goal',
                                title: 'Layanan ' + chip.label,
                                subtitle: 'Tampilkan alur & lokasi terdekat',
                                badge: 'Populer',
                                q: chip.q,
                            });
                        }
                    });

                    if (q.length >= 1) {
                        this.offices
                            .filter((o) => (o.name + ' ' + o.city + ' ' + o.category_label).toLowerCase().includes(q))
                            .slice(0, 5)
                            .forEach((o) => {
                                items.push({
                                    key: 'office-' + o.id,
                                    kind: 'office',
                                    title: o.name,
                                    subtitle: `${o.city} · ${o.category_label}`,
                                    badge: this.shortRadarLabel(o.radar_level),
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
                        this.pickQuickChip(item.q);
                    } else if (item.kind === 'office' && item.office) {
                        this.query = item.office.name;
                        this.focusOffice(item.office);
                    }
                },

                vehicleSvgHtml() {
                    const svg = this.travelMode === 'mobil'
                        ? '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#FFFFFF" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round"><path d="M19 17h2c.6 0 1-.4 1-1v-3c0-.9-.7-1.7-1.5-1.9C18.7 10.6 16 10 16 10s-1.3-1.4-2.2-2.3c-.5-.4-1.1-.7-1.8-.7H5c-.6 0-1.1.4-1.4.9l-1.4 2.9A3.7 3.7 0 0 0 2 12v4c0 .6.4 1 1 1h2"/><circle cx="7" cy="17" r="2"/><path d="M9 17h6"/><circle cx="17" cy="17" r="2"/></svg>'
                        : this.travelMode === 'jalan'
                            ? '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#FFFFFF" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="5" r="2"/><path d="m9 20 3-6 3 6"/><path d="m6 8 6 2 6-2"/><path d="M12 10v4"/></svg>'
                            : '<svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="#FFFFFF" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round"><circle cx="5.5" cy="17" r="3"/><circle cx="18.5" cy="17" r="3"/><path d="M5.5 14h5.8l2-4.5H16"/><path d="M14.2 6h2.2l2.1 11"/><path d="M3.5 13c1.5-2 4.5-2.5 7-2"/></svg>';

                    const ringClass = (this.liveNav.moving || this.liveNav.simulating) ? 'sakpintu-vehicle-badge' : '';
                    return `<div class="${ringClass}" style="width:38px;height:38px;border-radius:9999px;background:#0B5338;border:3px solid #FFFFFF;box-shadow:0 6px 16px rgba(11,83,56,0.34);display:flex;align-items:center;justify-content:center;">${svg}</div>`;
                },

                onSearchBlur() {
                    setTimeout(() => {
                        this.searchFocused = false;
                    }, 160);
                },

                submitSearch() {
                    this.searchFocused = false;
                    this.$refs.searchInput?.blur();
                    this.selectedOffice = null;
                    this.navPanelOpen = false;
                    if (this.liveNav.active) this.stopLiveNavigation(false);
                    this.runSearch({ resetSelection: true });
                },

                pickQuickChip(chipQuery) {
                    this.query = chipQuery;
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
                                    onRotate: (bearing) => { this.mapBearing = Math.round(bearing || 0); },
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
                        if (v) map.setView([v.lat, v.lng], v.zoom, { animate: false });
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

                sync3DOverlays(routeGeoJson = null) {
                    if (!map3d) return;
                    map3d.setMarkers(this.offices, this.journey?.steps || null);
                    const activeOpt = this.routeOptions[this.selectedRouteIdx];
                    map3d.setRouteGeoJson(routeGeoJson || activeOpt?.geometry || null);
                },

                resetFilters() {
                    this.radarFilter = 'all';
                    this.query = '';
                    this.journey = null;
                    this.selectedOffice = null;
                    this.runSearch();
                },

                zoomIn() {
                    this.mapMode === '3d' ? map3d?.zoomIn() : map?.zoomIn();
                },

                zoomOut() {
                    this.mapMode === '3d' ? map3d?.zoomOut() : map?.zoomOut();
                },

                onCityChange() {
                    this.gpsActive = false;
                    this.gpsStatusText = '';
                    this.selectedOffice = null;
                    this.navPanelOpen = false;
                    if (this.liveNav.active) this.stopLiveNavigation(false);
                    if (this.selectedCity !== 'Semua' && this.cityCenters[this.selectedCity]) {
                        this.userLat = this.cityCenters[this.selectedCity].lat;
                        this.userLng = this.cityCenters[this.selectedCity].lng;
                        this.renderUserMarker();
                        map?.setView([this.userLat, this.userLng], 12);
                        if (this.mapMode === '3d') map3d?.setView({ lat: this.userLat, lng: this.userLng, zoom: 13 });
                    } else {
                        map?.setView([-2.5, 118.0], 5);
                        if (this.mapMode === '3d') map3d?.setView({ lat: -2.5, lng: 118.0, zoom: 5 });
                    }
                    this.runSearch({ resetSelection: true });
                },

                locateUser() {
                    if (!navigator.geolocation) {
                        this.showPulseToast('Browser tidak mendukung GPS.', 'error');
                        return;
                    }
                    this.gpsLoading = true;
                    navigator.geolocation.getCurrentPosition(
                        (pos) => {
                            this.gpsLoading = false;
                            this.gpsActive = true;
                            this.selectedCity = 'Semua';
                            this.userLat = pos.coords.latitude;
                            this.userLng = pos.coords.longitude;
                            this.renderUserMarker();
                            map?.setView([this.userLat, this.userLng], 13);
                            if (this.mapMode === '3d') map3d?.setView({ lat: this.userLat, lng: this.userLng, zoom: 14 });
                            this.showPulseToast('Lokasi GPS Anda aktif.', 'ok');
                            this.runSearch();
                        },
                        () => {
                            this.gpsLoading = false;
                            this.showPulseToast('Izin GPS ditolak · gunakan pemilih kota.', 'error');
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
                        html: `<div style="width:18px;height:18px;border-radius:9999px;background:#2563EB;border:3px solid #FFFFFF;box-shadow:0 0 0 7px rgba(37,99,235,0.22);"></div>`,
                        iconSize: [18, 18],
                        iconAnchor: [9, 9],
                    });
                    userMarker = L.marker([this.userLat, this.userLng], { icon, zIndexOffset: 900 })
                        .addTo(map)
                        .bindPopup('<strong>Lokasi Anda</strong>');
                },

                async runSearch(opts = {}) {
                    const seq = ++searchSeq;
                    const resetSelection = Boolean(opts?.resetSelection);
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
                        if (seq !== searchSeq) return;

                        this.offices = data.offices || [];
                        this.alerts = data.alerts || [];
                        this.journey = data.journey || null;

                        if (resetSelection || this.journey) {
                            this.selectedOffice = null;
                        } else if (this.selectedOffice) {
                            const fresh = this.offices.find((o) => o.id === this.selectedOffice.id);
                            if (fresh?.telemetry) {
                                this.selectedOffice = { ...this.selectedOffice, telemetry: fresh.telemetry };
                            }
                        }

                        this.renderMapPins(true);

                        if (this.journey && this.journey.steps.length > 0) {
                            await this.drawJourneyRoute(this.journey.steps, seq);
                        } else if (!this.liveNav.active && !this.selectedOffice) {
                            routeLayer?.clearLayers();
                            map3d?.setRouteGeoJson(null);
                        }

                        if (seq === searchSeq && this.mapMode === '3d') {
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
                        radar_label: 'Aman',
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
                    if (level === 'green') return '#0E6245';
                    if (level === 'yellow') return '#D97706';
                    if (level === 'red') return '#DC2626';
                    return '#111827';
                },

                radarDotClass(level) {
                    if (level === 'green') return 'bg-emerald-600';
                    if (level === 'yellow') return 'bg-amber-500';
                    if (level === 'red') return 'bg-red-600';
                    return 'bg-[#111827]';
                },

                renderMapPins(shouldFitBounds = true) {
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
                        const stepNum = journeyStepByOfficeId[office.id];
                        const isSelected = this.selectedOffice?.id === office.id;

                        const html = stepNum
                            ? `<div style="width:32px;height:32px;border-radius:9999px;background:${color};color:#FFFFFF;border:2.5px solid #FFFFFF;display:flex;align-items:center;justify-content:center;font-weight:800;font-size:13px;box-shadow:0 6px 14px rgba(0,0,0,0.28);">${stepNum}</div>`
                            : `<div style="position:relative;width:${isSelected ? 34 : 28}px;height:${isSelected ? 34 : 28}px;border-radius:9999px;background:${color};border:3px solid #FFFFFF;display:flex;align-items:center;justify-content:center;box-shadow:0 6px 16px rgba(11,83,56,0.32);"><svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="#FFFFFF" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M3 21h18"/><path d="M6 21V9l6-5 6 5v12"/></svg></div>`;

                        const size = stepNum ? 32 : (isSelected ? 34 : 28);
                        const icon = L.divIcon({
                            className: 'sakpintu-pin-icon',
                            html,
                            iconSize: [size, size],
                            iconAnchor: [size / 2, size / 2],
                        });

                        const marker = L.marker([office.lat, office.lng], { icon })
                            .addTo(markersLayer)
                            .on('click', () => {
                                this.focusOffice(office);
                            });

                        marker.bindTooltip(`${office.name} (${this.shortRadarLabel(office.radar_level)})`, {
                            direction: 'top',
                            offset: [0, -14],
                        });

                        office._leafletMarker = marker;
                        bounds.push([office.lat, office.lng]);
                    });

                    if (this.gpsActive) {
                        bounds.push([this.userLat, this.userLng]);
                    }

                    if (shouldFitBounds && bounds.length > 0 && !this.liveNav.active && !this.selectedOffice) {
                        map.fitBounds(bounds, { padding: [48, 48], maxZoom: 14 });
                    }
                },

                focusOffice(office) {
                    this.selectedOffice = office;
                    this.searchFocused = false;
                    this.renderMapPins(false);
                    map?.setView([office.lat, office.lng], Math.max(map.getZoom(), 14), { animate: true });
                    if (this.mapMode === '3d') {
                        map3d?.setView({ lat: office.lat, lng: office.lng, zoom: 15.2 });
                    }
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
                                style: { color: '#0B5338', weight: 4.5, opacity: 0.9, dashArray: '8 6' },
                            }).addTo(routeLayer);
                            map3d?.setRouteGeoJson(json.routes[0].geometry);
                            return;
                        }
                    } catch {}
                    if (seq !== searchSeq) return;
                    L.polyline(steps.map((s) => [s.office.lat, s.office.lng]), { color: '#0B5338', weight: 3.5, dashArray: '6 8' }).addTo(routeLayer);
                },

                openNavigationBoard(office) {
                    if (!office) return;
                    this.navPanelOpen = true;
                    this.detailModalOpen = false;
                    this.selectedOffice = office;
                    this.liveNav.active = true;
                    this.liveNav.targetOffice = office;
                    this.liveNav.moving = false;
                    this.liveNav.simulating = false;
                    this.liveNav.gpsStateText = this.gpsActive ? 'GPS aktif · menghitung rute terbaik...' : 'Menggunakan titik kota · aktifkan GPS untuk real-time';
                    this.liveNav.currentInstruction = 'Menyiapkan rute perjalanan...';
                    this.$nextTick(() => window.refreshLucideIcons?.());

                    this.renderUserMarker();
                    this.loadRoutePreview(office, true);
                },

                closeNavigationBoard() {
                    this.stopLiveNavigation(true);
                },

                setTravelMode(mode) {
                    this.travelMode = mode;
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

                    let options = [];
                    try {
                        const url = `https://router.project-osrm.org/route/v1/${profile}/${fromLng},${fromLat};${toLng},${toLat}?overview=full&geometries=geojson&steps=true&alternatives=true`;
                        const res = await fetch(url);
                        const json = await res.json();
                        if (Array.isArray(json.routes) && json.routes.length > 0) {
                            options = json.routes.slice(0, 2).map((r, idx) => {
                                const km = (r.distance / 1000).toFixed(1).replace('.', ',');
                                const streetNames = (r.legs?.[0]?.steps || []).map((s) => s.name).filter((n) => n && n.trim() !== '').slice(0, 2);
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
                            distanceText: this.formatKm(distKm),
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

                    const geo = L.geoJSON(opt.geometry, {
                        style: { color: '#0B5338', weight: 5, opacity: 0.94 },
                    }).addTo(routeLayer);

                    const coords = opt.geometry?.coordinates || [];
                    routeLatLngs = coords.map((c) => [c[1], c[0]]);
                    map.fitBounds(geo.getBounds(), { padding: [56, 56], maxZoom: 15 });
                    map3d?.setRouteGeoJson(opt.geometry);

                    if (this.liveNav.active) this.updateLiveHudFromOption(opt);
                    if (animateVehicle && coords.length >= 2) this.placeVehicleMarker(coords);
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
                    const vIcon = L.divIcon({
                        className: 'sakpintu-pin-icon',
                        html: this.vehicleSvgHtml(),
                        iconSize: [38, 38],
                        iconAnchor: [19, 19],
                    });
                    vehicleMarker = L.marker(startPos, { icon: vIcon, zIndexOffset: 1200 }).addTo(map);
                },

                toggleNavSimulation() {
                    if (!this.liveNav.active) return;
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
                    lastVehicleLatLng = null;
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
                    this.liveNav.active = false;
                    this.liveNav.watchId = null;
                    this.liveNav.steps = [];
                    this.stopVehicleAnimation();
                    routeLayer?.clearLayers();
                    map3d?.setRouteGeoJson(null);
                    if (reRenderPins) this.renderMapPins(false);
                },
            };
        });
    });
</script>
@endpush
