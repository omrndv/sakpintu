<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'SAKPINTU - Satu Pintu Kesiapan Layanan Publik')</title>
    <meta name="description" content="Satu pintu untuk urusan layanan publik lintas-instansi: diagnosa syarat, peta instansi & radar pungli 4 warna, cek foto berkas, buat surat resmi A4, portal pelaporan, dan live chat CS.">
    <link rel="icon" type="image/png" href="{{ asset('images/sakpintu/logo-sakpintu.png') }}">
    @if (request()->routeIs('home'))
        <link rel="preload" as="image" href="{{ asset('images/sakpintu/hero-officer.webp') }}" fetchpriority="high">
    @endif
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body x-data="{ moreSheetOpen: false }" class="min-h-dvh flex flex-col bg-[#FAFAF7] text-[#17191A] selection:bg-[#FFDD00] selection:text-[#17191A]">
    <div id="scroll-progress-bar" class="no-print scroll-progress-bar" aria-hidden="true"></div>
    @php
        $toolsNav = [
            ['route' => 'diagnose', 'label' => 'Diagnosa Syarat', 'desc' => 'Urutan syarat lintas-instansi', 'icon' => 'compass', 'guide' => 'nav-diagnosa'],
            ['route' => 'inspector', 'label' => 'Cek Berkas', 'desc' => 'Deteksi blur & kompres ≤200KB', 'icon' => 'scan-eye', 'guide' => 'nav-berkas'],
            ['route' => 'studio', 'label' => 'Studio Surat A4', 'desc' => 'Buat & cetak surat resmi gratis', 'icon' => 'file-text', 'guide' => 'nav-surat'],
            ['route' => 'radar', 'label' => 'Radar Pungli', 'desc' => 'Cek selisih tarif & lapor warga', 'icon' => 'shield-alert', 'guide' => 'nav-radar'],
        ];
        $toolsActive = request()->routeIs('diagnose', 'inspector', 'studio', 'radar');
        $mobilePrimaryNav = [
            ['route' => 'home', 'short' => 'Beranda', 'icon' => 'home'],
            ['route' => 'diagnose', 'short' => 'Cek Syarat', 'icon' => 'compass'],
            ['route' => 'maps', 'short' => 'Peta', 'icon' => 'map-pin'],
            ['route' => 'inspector', 'short' => 'Berkas', 'icon' => 'scan-eye'],
        ];
        $moreActive = request()->routeIs('edukasi.*', 'dompet.ajaib', 'studio', 'radar', 'portal.warga', 'admin.*', 'login');
        $isFullBleedMap = request()->routeIs('maps');
    @endphp

    @unless ($isFullBleedMap)
        <x-system-announcement-banner />
    @endunless
    <!-- Top Navigation Bar (Consistent across all pages including /peta) -->
    <header
        x-data="{ scrolled: false }"
        x-init="scrolled = window.scrollY > 12"
        @scroll.window.passive="scrolled = window.scrollY > 12"
        :class="scrolled && '!border-[#17191A]/[0.08] !bg-[#FAFAF7]/85 backdrop-blur-md shadow-[0_1px_12px_rgba(23,25,26,0.04)]'"
        class="no-print sticky top-0 z-[600] border-b {{ $isFullBleedMap ? 'hidden lg:block border-[#17191A]/[0.08] bg-[#FAFAF7]/95 backdrop-blur-md' : 'border-transparent bg-transparent' }} transition-all duration-200"
    >
        <div class="mx-auto flex h-16 max-w-7xl items-center justify-between gap-4 px-6 sm:px-10 lg:h-[72px] lg:px-12">
            <!-- Brand -->
            <a href="{{ route('home') }}" class="flex min-w-0 shrink-0 items-center gap-2.5 group">
                <img
                    src="{{ asset('images/sakpintu/logo-sakpintu.png') }}"
                    alt="Logo SAKPINTU"
                    width="32"
                    height="32"
                    decoding="async"
                    class="h-8 w-8 shrink-0 rounded-lg object-contain"
                >
                <span class="text-[0.9375rem] font-semibold tracking-[0.02em] text-[#17191A]">SAKPINTU</span>
            </a>

            <!-- Centered 5-Item Desktop Navigation (Clean IA: Beranda · Dompet Ajaib · Peta · Layanan ▾ · Edukasi) -->
            <nav aria-label="Navigasi utama" class="hidden items-center gap-1 lg:flex">
                @php
                    $isHome = request()->routeIs('home');
                    $isDompet = request()->routeIs('dompet.ajaib');
                    $isMaps = request()->routeIs('maps');
                    $isEdukasi = request()->routeIs('edukasi.*');
                @endphp

                <a
                    href="{{ route('home') }}"
                    data-ai-guide="nav-home"
                    class="relative whitespace-nowrap rounded-lg px-3.5 py-2 text-[0.875rem] transition-colors duration-150 {{ $isHome ? 'font-semibold text-[#0B0C0C]' : 'font-medium text-[#505A5F] hover:text-[#0B0C0C]' }}"
                >
                    Beranda
                    @if ($isHome)
                        <span class="absolute inset-x-3 -bottom-[1.15rem] h-[2.5px] rounded-full bg-[#00703C]"></span>
                    @endif
                </a>

                <a
                    href="{{ route('dompet.ajaib') }}"
                    data-ai-guide="nav-dompet"
                    class="relative whitespace-nowrap rounded-lg px-3.5 py-2 text-[0.875rem] transition-colors duration-150 {{ $isDompet ? 'font-semibold text-[#0B0C0C]' : 'font-medium text-[#505A5F] hover:text-[#0B0C0C]' }}"
                >
                    Simulasi Alur
                    @if ($isDompet)
                        <span class="absolute inset-x-3 -bottom-[1.15rem] h-[2.5px] rounded-full bg-[#00703C]"></span>
                    @endif
                </a>

                <a
                    href="{{ route('maps') }}"
                    data-ai-guide="nav-peta"
                    class="relative whitespace-nowrap rounded-lg px-3.5 py-2 text-[0.875rem] transition-colors duration-150 {{ $isMaps ? 'font-semibold text-[#0B0C0C]' : 'font-medium text-[#505A5F] hover:text-[#0B0C0C]' }}"
                >
                    Peta
                    @if ($isMaps)
                        <span class="absolute inset-x-3 -bottom-[1.15rem] h-[2.5px] rounded-full bg-[#00703C]"></span>
                    @endif
                </a>

                <!-- Clean Dropdown: Layanan (Diagnosa, Cek Berkas, Surat A4, Radar Pungli) -->
                <div
                    x-data="{ toolsOpen: false }"
                    @keydown.escape.window="toolsOpen = false"
                    class="relative"
                >
                    <button
                        type="button"
                        @click="toolsOpen = !toolsOpen"
                        :aria-expanded="toolsOpen.toString()"
                        aria-haspopup="true"
                        data-ai-guide="nav-tools"
                        class="relative inline-flex items-center gap-1 whitespace-nowrap rounded-lg px-3.5 py-2 text-[0.875rem] transition-colors duration-150 {{ $toolsActive ? 'font-semibold text-[#0B0C0C]' : 'font-medium text-[#505A5F] hover:text-[#0B0C0C]' }}"
                    >
                        <span>Layanan</span>
                        <i data-lucide="chevron-down" class="h-3.5 w-3.5 transition-transform duration-150" :class="toolsOpen ? 'rotate-180' : ''"></i>
                        @if ($toolsActive)
                            <span class="absolute inset-x-3 -bottom-[1.15rem] h-[2.5px] rounded-full bg-[#00703C]"></span>
                        @endif
                    </button>

                    <div
                        x-show="toolsOpen"
                        x-cloak
                        x-transition.opacity.duration.150ms
                        @click.outside="toolsOpen = false"
                        class="absolute left-1/2 mt-3 w-72 -translate-x-1/2 overflow-hidden rounded-2xl border border-black/10 bg-white p-2 shadow-xl"
                    >
                        @foreach ($toolsNav as $tool)
                            @php $tActive = request()->routeIs($tool['route']); @endphp
                            <a
                                href="{{ route($tool['route']) }}"
                                data-ai-guide="{{ $tool['guide'] }}"
                                @click="toolsOpen = false"
                                class="flex items-center gap-3 rounded-xl px-2.5 py-2.5 transition-colors {{ $tActive ? 'bg-[#E6F4EC] text-[#005A30]' : 'text-[#0B0C0C] hover:bg-[#F3F2F1]' }}"
                            >
                                <x-bento-icon :name="$tool['icon']" size="sm" />
                                <div class="min-w-0">
                                    <p class="truncate text-[0.84rem] font-bold leading-tight">{{ $tool['label'] }}</p>
                                    <p class="truncate text-[0.7rem] {{ $tActive ? 'text-[#005A30]/80' : 'text-[#505A5F]' }}">{{ $tool['desc'] }}</p>
                                </div>
                            </a>
                        @endforeach
                    </div>
                </div>

                <a
                    href="{{ route('edukasi.index') }}"
                    data-ai-guide="nav-edukasi"
                    class="relative whitespace-nowrap rounded-lg px-3.5 py-2 text-[0.875rem] transition-colors duration-150 {{ $isEdukasi ? 'font-semibold text-[#0B0C0C]' : 'font-medium text-[#505A5F] hover:text-[#0B0C0C]' }}"
                >
                    Edukasi
                    @if ($isEdukasi)
                        <span class="absolute inset-x-3 -bottom-[1.15rem] h-[2.5px] rounded-full bg-[#00703C]"></span>
                    @endif
                </a>
            </nav>

            <!-- Right Auth / Portal Actions -->
            <div class="flex shrink-0 items-center gap-1.5 sm:gap-2">
                @auth
                    <!-- Sleek Profile Avatar Dropdown (No exposed Logout or competing lime CTA!) -->
                    <div x-data="{ profileOpen: false }" class="relative">
                        <button
                            type="button"
                            @click="profileOpen = !profileOpen"
                            aria-label="Menu akun"
                            class="inline-flex items-center gap-1.5 rounded-full border border-black/12 bg-white py-1 pr-2 pl-1 text-xs font-semibold text-[#111827] shadow-2xs transition-colors hover:border-[#111827] md:gap-2 md:pr-2.5 md:text-[0.8rem]"
                        >
                            <span class="relative flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-[#00703C] text-[0.68rem] font-extrabold text-white md:h-7 md:w-7 md:text-[0.72rem]">
                                {{ strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}
                            </span>
                            <span class="max-w-[4.75rem] truncate sm:max-w-[8rem]">{{ \Illuminate\Support\Str::words(auth()->user()->name, 1, '') }}</span>
                            <i data-lucide="chevron-down" class="h-3.5 w-3.5 shrink-0 text-[#6B7280] transition-transform" :class="profileOpen ? 'rotate-180' : ''"></i>
                        </button>

                        <div
                            x-show="profileOpen"
                            x-cloak
                            x-transition.opacity.duration.150ms
                            @click.outside="profileOpen = false"
                            class="absolute right-0 mt-2 w-60 overflow-hidden rounded-2xl border border-black/10 bg-white p-1.5 shadow-xl"
                        >
                            <div class="border-b border-black/[0.06] px-3 py-2.5">
                                <p class="truncate text-[0.82rem] font-bold text-[#111827]">{{ auth()->user()->name }}</p>
                                <p class="text-[0.7rem] font-medium text-[#6B7280]">{{ auth()->user()->role_label }}</p>
                            </div>

                            <div class="py-1">
                                @if (auth()->user()->isStaff())
                                    <a href="{{ route('admin.portal') }}" class="flex items-center gap-2.5 rounded-xl px-3 py-2 text-[0.8rem] font-semibold text-[#0B0C0C] hover:bg-[#E6F4EC] hover:text-[#005A30]">
                                        <i data-lucide="layout-dashboard" class="h-4 w-4"></i>
                                        Dashboard Admin
                                    </a>
                                @endif
                                <a href="{{ route('portal.warga') }}" class="flex items-center gap-2.5 rounded-xl px-3 py-2 text-[0.8rem] font-semibold text-[#111827] hover:bg-[#F4F5F7]">
                                    <i data-lucide="ticket" class="h-4 w-4"></i>
                                    Dashboard Warga
                                </a>
                            </div>

                            <div class="border-t border-black/[0.06] pt-1">
                                <form action="{{ route('logout') }}" method="POST">
                                    @csrf
                                    <button type="submit" class="flex w-full items-center gap-2.5 rounded-xl px-3 py-2 text-[0.8rem] font-semibold text-red-700 hover:bg-red-50">
                                        <i data-lucide="log-out" class="h-4 w-4"></i>
                                        Keluar
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @else
                    <a
                        href="{{ route('login') }}"
                        data-ai-guide="nav-auth"
                        class="inline-flex shrink-0 items-center justify-center gap-1 rounded-lg bg-[#111827] px-2.5 py-1.5 text-xs font-semibold text-white transition-colors duration-150 hover:bg-black/85 md:gap-1.5 md:px-4 md:py-2 md:text-[0.8125rem]"
                    >
                        <i data-lucide="log-in" class="h-3.5 w-3.5 shrink-0"></i>
                        <span>Masuk</span>
                    </a>
                @endauth
            </div>
        </div>
    </header>

    <!-- Main Workspace -->
    <main class="flex-1 {{ $isFullBleedMap ? 'pb-0' : 'pb-24 lg:pb-0' }}">
        @yield('content')
    </main>

    @unless ($isFullBleedMap)
        <x-site-footer />
        <x-mobile-bottom-dock context="app" />
    @endunless

    <!-- Mobile "Lainnya" Bottom Sheet (Swipe down, wheel-overscroll, click handle/×/backdrop to close) -->
    <div
        x-show="moreSheetOpen"
        x-cloak
        x-transition.opacity.duration.150ms
        @click.self="moreSheetOpen = false"
        @wheel.self.prevent="moreSheetOpen = false"
        @touchmove.self.prevent="moreSheetOpen = false"
        @keydown.escape.window="moreSheetOpen = false"
        class="no-print fixed inset-0 z-[60] flex items-end justify-center bg-black/45 backdrop-blur-xs lg:hidden"
    >
        <div
            @click.outside="moreSheetOpen = false"
            x-sheet-dismiss="moreSheetOpen = false"
            data-sheet-scroll
            class="max-h-[85dvh] w-full overscroll-contain overflow-y-auto rounded-t-3xl bg-white p-5 pb-8 shadow-2xl"
        >
            <button
                type="button"
                data-sheet-handle
                @click="moreSheetOpen = false"
                aria-label="Tutup menu lainnya"
                class="mx-auto mb-3 flex w-full cursor-grab items-center justify-center py-1 active:cursor-grabbing"
            >
                <span class="h-1.5 w-11 rounded-full bg-black/20"></span>
            </button>
            <div class="flex items-center justify-between gap-2">
                <p class="text-[0.72rem] font-bold tracking-[0.06em] text-[#6B7280] uppercase">Layanan SAKPINTU</p>
                <button
                    type="button"
                    @click="moreSheetOpen = false"
                    aria-label="Tutup menu"
                    class="inline-flex h-7 w-7 items-center justify-center rounded-full bg-[#F3F2F1] text-[#111827] hover:bg-black/10"
                >
                    <i data-lucide="x" class="h-4 w-4"></i>
                </button>
            </div>
            <div class="mt-3 grid grid-cols-1 gap-2">
                <a href="{{ route('diagnose') }}" class="group flex items-center gap-3 rounded-2xl border {{ request()->routeIs('diagnose') ? 'border-[#00703C] bg-[#E6F4EC]' : 'border-black/[0.08] bg-[#F3F2F1]' }} p-3.5">
                    <x-bento-icon name="compass" size="md" />
                    <div>
                        <p class="text-[0.875rem] font-bold text-[#0B0C0C]">Diagnosa Syarat</p>
                        <p class="text-[0.72rem] text-[#505A5F]">Urutan syarat &amp; tarif resmi lintas-instansi</p>
                    </div>
                </a>
                <a href="{{ route('inspector') }}" class="group flex items-center gap-3 rounded-2xl border {{ request()->routeIs('inspector') ? 'border-[#00703C] bg-[#E6F4EC]' : 'border-black/[0.08] bg-[#F3F2F1]' }} p-3.5">
                    <x-bento-icon name="scan-eye" size="md" />
                    <div>
                        <p class="text-[0.875rem] font-bold text-[#0B0C0C]">Cek Berkas</p>
                        <p class="text-[0.72rem] text-[#505A5F]">Deteksi blur &amp; kompres foto berkas ≤200KB</p>
                    </div>
                </a>
                <a href="{{ route('studio') }}" class="group flex items-center gap-3 rounded-2xl border {{ request()->routeIs('studio') ? 'border-[#00703C] bg-[#E6F4EC]' : 'border-black/[0.08] bg-[#F3F2F1]' }} p-3.5">
                    <x-bento-icon name="file-text" size="md" />
                    <div>
                        <p class="text-[0.875rem] font-bold text-[#0B0C0C]">Studio Surat A4</p>
                        <p class="text-[0.72rem] text-[#505A5F]">Buat &amp; cetak surat pernyataan resmi gratis</p>
                    </div>
                </a>
                <a href="{{ route('radar') }}" class="group flex items-center gap-3 rounded-2xl border {{ request()->routeIs('radar') ? 'border-[#00703C] bg-[#E6F4EC]' : 'border-black/[0.08] bg-[#F3F2F1]' }} p-3.5">
                    <x-bento-icon name="shield-alert" size="md" />
                    <div>
                        <p class="text-[0.875rem] font-bold text-[#0B0C0C]">Radar Anti-Pungli</p>
                        <p class="text-[0.72rem] text-[#505A5F]">Kalkulator selisih pungli &amp; laporan warga</p>
                    </div>
                </a>
                <a href="{{ route('portal.warga') }}" class="group flex items-center gap-3 rounded-2xl border border-black/[0.08] bg-[#F3F2F1] p-3.5">
                    <x-bento-icon name="ticket" size="md" />
                    <div>
                        <p class="text-[0.875rem] font-bold text-[#0B0C0C]">Portal Warga &amp; Lacak Laporan</p>
                        <p class="text-[0.72rem] text-[#505A5F]">Kirim laporan resmi &amp; pantau tindak lanjut</p>
                    </div>
                </a>
                @auth
                    @if (auth()->user()->isStaff())
                        <a href="{{ route('admin.portal') }}" class="group flex items-center gap-3 rounded-2xl bg-[#0B0C0C] p-3.5 text-white">
                            <x-bento-icon name="dashboard" size="md" />
                            <div>
                                <p class="text-[0.875rem] font-bold">Portal Admin ({{ auth()->user()->role_label }})</p>
                                <p class="text-[0.72rem] text-white/75">Kelola tiket laporan &amp; live chat CS</p>
                            </div>
                        </a>
                    @endif
                    <div class="flex items-center justify-between rounded-2xl border border-[#00703C]/20 bg-[#E6F4EC] p-3.5">
                        <div class="flex items-center gap-3">
                            <x-bento-icon name="user" size="md" />
                            <div>
                                <p class="text-[0.85rem] font-bold text-[#0B0C0C]">{{ auth()->user()->name }}</p>
                                <p class="text-[0.7rem] text-[#005A30]">{{ auth()->user()->role_label }}</p>
                            </div>
                        </div>
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="rounded-lg bg-white px-3 py-1.5 text-[0.75rem] font-bold text-[#0B0C0C] shadow-2xs">Keluar</button>
                        </form>
                    </div>
                @else
                    <a href="{{ route('login') }}" class="group flex items-center gap-3 rounded-2xl bg-[#0B0C0C] p-3.5 text-white">
                        <x-bento-icon name="login" size="md" />
                        <div>
                            <p class="text-[0.875rem] font-bold">Masuk Portal Warga / Admin</p>
                            <p class="text-[0.72rem] text-white/75">
                                {{ \App\Services\DemoDataResetService::isDemoStaffMode() ? 'Akses cepat demo juri (Warga, CS, Polisi, Pemda, Admin)' : 'Masuk ke akun warga, CS, atau instansi pengawas' }}
                            </p>
                        </div>
                    </a>
                @endauth
            </div>
        </div>
    </div>

    <!-- Unified Floating Saka AI & Live CS Widget (Bottom-Right across all citizen routes) -->
    @if (! request()->routeIs('admin.*'))
        @include('components.live-chat-widget')
    @endif

    @stack('scripts')
</body>
</html>
