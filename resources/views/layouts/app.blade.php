<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'SAKPINTU — Satu Pintu Kesiapan Layanan Publik')</title>
    <meta name="description" content="Satu pintu untuk urusan layanan publik lintas-instansi: diagnosa syarat, peta instansi & radar pungli 4 warna, cek foto berkas, buat surat resmi A4, portal pelaporan, dan live chat CS.">
    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 32 32'%3E%3Ccircle cx='16' cy='16' r='15' fill='%23073D30'/%3E%3Cpath d='M10 22V13a6 6 0 0 1 12 0v9' fill='none' stroke='%23FAF9F5' stroke-width='2.4' stroke-linecap='round'/%3E%3Ccircle cx='16' cy='15' r='2.5' fill='%23D6A44A'/%3E%3C/svg%3E">
    <script>
        (function () {
            try {
                if (localStorage.getItem('sakpintu:comfort-mode') === 'nyaman') {
                    document.documentElement.classList.add('mode-nyaman');
                }
            } catch (e) {}
        })();
    </script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body
    x-data="{
        moreSheetOpen: false,
        comfortMode: document.documentElement.classList.contains('mode-nyaman'),
        toggleComfort() {
            this.comfortMode = window.toggleSakpintuComfortMode ? window.toggleSakpintuComfortMode() : !this.comfortMode;
        }
    }"
    @sakpintu:comfort-mode-changed.window="comfortMode = Boolean($event.detail?.nyaman)"
    class="min-h-dvh flex flex-col overflow-x-clip bg-[#FAF9F5] text-[#142B24] selection:bg-[#D6A44A]/30 selection:text-[#142B24]"
>
    <div id="scroll-progress-bar" class="no-print scroll-progress-bar" aria-hidden="true"></div>
    @php
        $toolsNav = [
            ['route' => 'diagnose', 'label' => 'Cek Syarat', 'desc' => 'Urutan syarat & tarif resmi lintas instansi', 'icon' => 'compass', 'guide' => 'nav-diagnosa'],
            ['route' => 'inspector', 'label' => 'Cek Berkas', 'desc' => 'Deteksi blur & kompres foto ≤200KB', 'icon' => 'scan-eye', 'guide' => 'nav-berkas'],
            ['route' => 'studio', 'label' => 'Buat Surat', 'desc' => 'Buat & cetak surat resmi A4 gratis', 'icon' => 'file-text', 'guide' => 'nav-surat'],
            ['route' => 'radar', 'label' => 'Radar Pungli', 'desc' => 'Cek selisih tarif & zona transparansi', 'icon' => 'shield-alert', 'guide' => 'nav-radar'],
        ];
        $toolsActive = request()->routeIs('diagnose', 'inspector', 'studio', 'radar');
        $mobilePrimaryNav = [
            ['route' => 'home', 'short' => 'Beranda', 'icon' => 'home'],
            ['route' => 'diagnose', 'short' => 'Syarat', 'icon' => 'compass'],
            ['route' => 'maps', 'short' => 'Peta', 'icon' => 'map-pin'],
            ['route' => 'inspector', 'short' => 'Berkas', 'icon' => 'scan-eye'],
        ];
        $moreActive = request()->routeIs('edukasi.*', 'dompet.ajaib', 'studio', 'radar', 'portal.warga', 'admin.*', 'login');
        $isFullBleedMap = request()->routeIs('maps');
    @endphp

    @unless ($isFullBleedMap)
    @php $isLightHomeNav = request()->routeIs('home'); @endphp
    <!-- Top Navigation Bar (Floats cleanly over Light Hero on Home, adds glass border on scroll) -->
    <header
        x-data="{ scrolled: false }"
        x-init="scrolled = window.scrollY > 24; window.addEventListener('scroll', () => { scrolled = window.scrollY > 24 }, { passive: true })"
        class="no-print z-40 transition-all duration-300 {{ $isLightHomeNav ? 'fixed inset-x-0 top-0' : 'sticky top-0 border-b border-[#142B24]/[0.08] bg-[#FAF9F5]/95 backdrop-blur-md' }}"
        @if ($isLightHomeNav)
            :class="scrolled ? 'border-b border-[#142B24]/[0.08] bg-[#FAF9F5]/95 text-[#142B24] backdrop-blur-md shadow-xs' : 'border-b border-transparent bg-transparent text-[#142B24]'"
        @endif
    >
        <div class="relative mx-auto flex h-16 max-w-7xl items-center justify-between gap-2 px-3.5 sm:gap-4 sm:px-8 lg:h-[72px] lg:px-12">
            <!-- Brand -->
            <a href="{{ route('home') }}" class="flex min-h-[44px] min-w-0 shrink-0 items-center gap-2 group">
                <img
                    src="{{ asset('images/sakpintu/logo-sakpintu.png') }}"
                    alt="Logo SAKPINTU"
                    class="h-7 w-7 shrink-0 object-contain transition-transform duration-200 group-hover:scale-[1.04] sm:h-8 sm:w-8"
                >
                <span class="text-[0.875rem] font-bold tracking-[0.02em] text-[#142B24] sm:text-[0.9375rem]">SAKPINTU</span>
            </a>

            <!-- Centered 5-Item Desktop Navigation -->
            <nav aria-label="Navigasi utama" class="hidden items-center gap-1 lg:absolute lg:left-1/2 lg:flex lg:-translate-x-1/2">
                @php
                    $isHome = request()->routeIs('home');
                    $isDompet = request()->routeIs('dompet.ajaib');
                    $isMaps = request()->routeIs('maps');
                    $isEdukasi = request()->routeIs('edukasi.*');
                @endphp

                <a
                    href="{{ route('home') }}"
                    data-ai-guide="nav-home"
                    class="relative whitespace-nowrap rounded-lg px-3.5 py-2 text-[0.875rem] transition-colors duration-150 {{ $isHome ? 'font-semibold text-[#142B24]' : 'font-medium text-[#4C635B] hover:text-[#142B24]' }}"
                >
                    Beranda
                    @if ($isHome)
                        <span class="absolute inset-x-3 -bottom-[1.15rem] h-[2px] rounded-full bg-[#087F5B]"></span>
                    @endif
                </a>

                <a
                    href="{{ route('dompet.ajaib') }}"
                    data-ai-guide="nav-dompet"
                    class="relative whitespace-nowrap rounded-lg px-3.5 py-2 text-[0.875rem] transition-colors duration-150 {{ $isDompet ? 'font-semibold text-[#142B24]' : 'font-medium text-[#4C635B] hover:text-[#142B24]' }}"
                >
                    Dompet Ajaib
                    @if ($isDompet)
                        <span class="absolute inset-x-3 -bottom-[1.15rem] h-[2px] rounded-full bg-[#087F5B]"></span>
                    @endif
                </a>

                <a
                    href="{{ route('maps') }}"
                    data-ai-guide="nav-peta"
                    class="relative whitespace-nowrap rounded-lg px-3.5 py-2 text-[0.875rem] transition-colors duration-150 {{ $isMaps ? 'font-semibold text-[#142B24]' : 'font-medium text-[#4C635B] hover:text-[#142B24]' }}"
                >
                    Peta Radar
                    @if ($isMaps)
                        <span class="absolute inset-x-3 -bottom-[1.15rem] h-[2px] rounded-full bg-[#087F5B]"></span>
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
                        class="relative inline-flex items-center gap-1 whitespace-nowrap rounded-lg px-3.5 py-2 text-[0.875rem] transition-colors duration-150 {{ $toolsActive ? 'font-semibold text-[#142B24]' : 'font-medium text-[#4C635B] hover:text-[#142B24]' }}"
                    >
                        <span>Layanan</span>
                        <i data-lucide="chevron-down" class="h-3.5 w-3.5 transition-transform duration-150" :class="toolsOpen ? 'rotate-180' : ''"></i>
                        @if ($toolsActive)
                            <span class="absolute inset-x-3 -bottom-[1.15rem] h-[2px] rounded-full bg-[#087F5B]"></span>
                        @endif
                    </button>

                    <div
                        x-show="toolsOpen"
                        x-cloak
                        x-transition.opacity.duration.150ms
                        @click.outside="toolsOpen = false"
                        class="absolute left-1/2 mt-3 w-72 -translate-x-1/2 overflow-hidden rounded-2xl border border-[#142B24]/10 bg-white p-2 shadow-xl"
                    >
                        @foreach ($toolsNav as $tool)
                            @php $tActive = request()->routeIs($tool['route']); @endphp
                            <a
                                href="{{ route($tool['route']) }}"
                                data-ai-guide="{{ $tool['guide'] }}"
                                @click="toolsOpen = false"
                                class="flex items-center gap-3 rounded-xl px-2.5 py-2.5 transition-colors {{ $tActive ? 'bg-[#E5F5ED] text-[#073D30]' : 'text-[#142B24] hover:bg-[#F4F2EA]' }}"
                            >
                                <x-bento-icon :name="$tool['icon']" size="sm" />
                                <div class="min-w-0">
                                    <p class="truncate text-[0.84rem] font-bold leading-tight">{{ $tool['label'] }}</p>
                                    <p class="truncate text-[0.7rem] {{ $tActive ? 'text-[#073D30]/80' : 'text-[#4C635B]' }}">{{ $tool['desc'] }}</p>
                                </div>
                            </a>
                        @endforeach
                    </div>
                </div>

                <a
                    href="{{ route('edukasi.index') }}"
                    data-ai-guide="nav-edukasi"
                    class="relative whitespace-nowrap rounded-lg px-3.5 py-2 text-[0.875rem] transition-colors duration-150 {{ $isEdukasi ? 'font-semibold text-[#142B24]' : 'font-medium text-[#4C635B] hover:text-[#142B24]' }}"
                >
                    Edukasi
                    @if ($isEdukasi)
                        <span class="absolute inset-x-3 -bottom-[1.15rem] h-[2px] rounded-full bg-[#087F5B]"></span>
                    @endif
                </a>
            </nav>

            <!-- Right Auth / Mode Nyaman / Portal Actions -->
            <div class="flex shrink-0 items-center gap-1.5 sm:gap-2.5">
                <!-- Mode Interaktif / Mode Nyaman Adaptive Toggle -->
                <button
                    type="button"
                    @click="toggleComfort()"
                    :aria-pressed="comfortMode.toString()"
                    title="Ubah tampilan antara Mode Interaktif dan Mode Nyaman (huruf lebih besar, gerak tenang)"
                    class="inline-flex min-h-[40px] shrink-0 items-center gap-1 rounded-xl border px-2 py-1.5 text-[0.75rem] font-semibold transition-all sm:min-h-[44px] sm:gap-1.5 sm:px-3 sm:py-2 sm:text-[0.8125rem]"
                    :class="comfortMode
                        ? 'border-[#087F5B] bg-[#E5F5ED] text-[#073D30] shadow-2xs'
                        : 'border-[#142B24]/14 bg-white text-[#3B524A] hover:border-[#087F5B]/45 hover:bg-[#F3FBF7] hover:text-[#073D30]'"
                >
                    <i
                        data-lucide="eye"
                        class="h-3.5 w-3.5 shrink-0 text-[#087F5B] sm:h-4 sm:w-4"
                    ></i>
                    <span class="hidden sm:inline" x-text="comfortMode ? 'Mode Nyaman' : 'Mode Interaktif'">Mode Interaktif</span>
                    <span class="sm:hidden" x-text="comfortMode ? 'Nyaman' : 'Mode'">Mode</span>
                </button>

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
                        class="inline-flex min-h-[40px] shrink-0 items-center justify-center gap-1.5 rounded-xl bg-[#073D30] px-3 py-1.5 text-[0.8125rem] font-semibold text-white shadow-xs shadow-[#073D30]/20 transition-colors duration-150 hover:bg-[#087F5B] sm:min-h-[44px] sm:px-4 sm:py-2 sm:text-[0.875rem]"
                    >
                        <i data-lucide="log-in" class="h-3.5 w-3.5 shrink-0 sm:h-4 sm:w-4"></i>
                        <span>Masuk</span>
                    </a>
                @endauth
            </div>
        </div>
    </header>
    @endunless

    <!-- Main Workspace -->
    <main class="flex-1 {{ $isFullBleedMap ? 'pb-0' : 'pb-24 lg:pb-0' }}">
        @yield('content')
    </main>

    @unless ($isFullBleedMap)
    <!-- Editorial Footer -->
    <footer class="no-print border-t border-[#142B24]/[0.08] bg-[#FAF9F5] pb-36 lg:pb-24">
        <div class="mx-auto max-w-7xl px-6 py-14 sm:px-10 md:py-20 lg:px-12">
            <div class="grid grid-cols-1 gap-12 md:grid-cols-12 lg:gap-16">
                <div class="space-y-4 md:col-span-4">
                    <h3 class="text-[1.0625rem] font-semibold tracking-[-0.015em] text-[#17191A]">Tetap terhubung</h3>
                    <p class="max-w-xs text-[0.875rem] leading-relaxed text-[#4F5659]">
                        Panduan kesiapan layanan publik lintas-instansi, peta radar pungli 4 warna, portal pelaporan transparan, dan live chat AI/CS.
                    </p>
                    <div class="flex items-center gap-2.5 pt-2 text-[#17191A]">
                        <a href="https://www.lapor.go.id/" target="_blank" rel="noopener noreferrer" aria-label="SP4N-LAPOR" class="inline-flex h-11 w-11 items-center justify-center rounded-lg border border-[#17191A]/10 bg-white transition-colors hover:border-[#00703C] hover:bg-[#EAF4EE] hover:text-[#005A30]">
                            <i data-lucide="shield-check" class="h-4 w-4"></i>
                        </a>
                        <a href="https://ombudsman.go.id/" target="_blank" rel="noopener noreferrer" aria-label="Ombudsman RI" class="inline-flex h-11 w-11 items-center justify-center rounded-lg border border-[#17191A]/10 bg-white transition-colors hover:border-[#00703C] hover:bg-[#EAF4EE] hover:text-[#005A30]">
                            <i data-lucide="scale" class="h-4 w-4"></i>
                        </a>
                        <a href="{{ route('portal.warga') }}" aria-label="Portal Laporan" class="inline-flex h-11 w-11 items-center justify-center rounded-lg border border-[#17191A]/10 bg-white transition-colors hover:border-[#00703C] hover:bg-[#EAF4EE] hover:text-[#005A30]">
                            <i data-lucide="ticket" class="h-4 w-4"></i>
                        </a>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-8 sm:grid-cols-4 md:col-span-8">
                    <div>
                        <p class="text-[0.875rem] font-semibold text-[#17191A]">Fitur</p>
                        <ul class="mt-3 space-y-0.5 text-[0.875rem] text-[#4F5659] sm:mt-4 sm:space-y-2.5">
                            <li><a href="{{ route('diagnose') }}" class="inline-flex min-h-[44px] items-center transition-colors hover:text-[#17191A] sm:min-h-0 sm:py-0.5">Cek Syarat</a></li>
                            <li><a href="{{ route('dompet.ajaib') }}" class="inline-flex min-h-[44px] items-center transition-colors hover:text-[#17191A] sm:min-h-0 sm:py-0.5">Dompet Ajaib 3D</a></li>
                            <li><a href="{{ route('maps') }}" class="inline-flex min-h-[44px] items-center transition-colors hover:text-[#17191A] sm:min-h-0 sm:py-0.5">Peta Radar 4 Warna</a></li>
                            <li><a href="{{ route('inspector') }}" class="inline-flex min-h-[44px] items-center transition-colors hover:text-[#17191A] sm:min-h-0 sm:py-0.5">Cek Foto Berkas</a></li>
                            <li><a href="{{ route('studio') }}" class="inline-flex min-h-[44px] items-center transition-colors hover:text-[#17191A] sm:min-h-0 sm:py-0.5">Studio Surat A4</a></li>
                            <li><a href="{{ route('radar') }}" class="inline-flex min-h-[44px] items-center transition-colors hover:text-[#17191A] sm:min-h-0 sm:py-0.5">Radar Pungli</a></li>
                            <li><a href="{{ route('edukasi.index') }}" class="inline-flex min-h-[44px] items-center transition-colors hover:text-[#17191A] sm:min-h-0 sm:py-0.5">Pusat Edukasi</a></li>
                        </ul>
                    </div>

                    <div>
                        <p class="text-[0.875rem] font-semibold text-[#17191A]">Portal</p>
                        <ul class="mt-3 space-y-0.5 text-[0.875rem] text-[#4F5659] sm:mt-4 sm:space-y-2.5">
                            <li><a href="{{ route('portal.warga') }}" class="inline-flex min-h-[44px] items-center transition-colors hover:text-[#17191A] sm:min-h-0 sm:py-0.5">Portal Warga &amp; Tiket</a></li>
                            <li><a href="{{ route('admin.portal') }}" class="inline-flex min-h-[44px] items-center transition-colors hover:text-[#17191A] sm:min-h-0 sm:py-0.5">Portal Admin &amp; CS</a></li>
                            <li><a href="{{ route('login') }}" class="inline-flex min-h-[44px] items-center transition-colors hover:text-[#17191A] sm:min-h-0 sm:py-0.5">Masuk / Ganti Role</a></li>
                        </ul>
                    </div>

                    <div>
                        <p class="text-[0.875rem] font-semibold text-[#17191A]">Pengawasan</p>
                        <ul class="mt-3 space-y-0.5 text-[0.875rem] text-[#4F5659] sm:mt-4 sm:space-y-2.5">
                            <li><a href="{{ route('radar') }}#kalkulator-pungli" class="inline-flex min-h-[44px] items-center transition-colors hover:text-[#17191A] sm:min-h-0 sm:py-0.5">Kalkulator Pungli</a></li>
                            <li><a href="https://www.lapor.go.id/" target="_blank" rel="noopener noreferrer" class="inline-flex min-h-[44px] items-center transition-colors hover:text-[#17191A] sm:min-h-0 sm:py-0.5">SP4N-LAPOR</a></li>
                            <li><a href="https://ombudsman.go.id/" target="_blank" rel="noopener noreferrer" class="inline-flex min-h-[44px] items-center transition-colors hover:text-[#17191A] sm:min-h-0 sm:py-0.5">Ombudsman RI</a></li>
                        </ul>
                    </div>

                    <div>
                        <p class="text-[0.875rem] font-semibold text-[#17191A]">Template surat</p>
                        <ul class="mt-3 space-y-0.5 text-[0.875rem] text-[#4F5659] sm:mt-4 sm:space-y-2.5">
                            <li><a href="{{ route('studio', ['template' => 'kehilangan']) }}" class="inline-flex min-h-[44px] items-center transition-colors hover:text-[#17191A] sm:min-h-0 sm:py-0.5">Surat Kehilangan</a></li>
                            <li><a href="{{ route('studio', ['template' => 'kuasa']) }}" class="inline-flex min-h-[44px] items-center transition-colors hover:text-[#17191A] sm:min-h-0 sm:py-0.5">Surat Kuasa</a></li>
                            <li><a href="{{ route('studio', ['template' => 'domisili']) }}" class="inline-flex min-h-[44px] items-center transition-colors hover:text-[#17191A] sm:min-h-0 sm:py-0.5">Surat Domisili</a></li>
                            <li><a href="{{ route('studio', ['template' => 'perubahan']) }}" class="inline-flex min-h-[44px] items-center transition-colors hover:text-[#17191A] sm:min-h-0 sm:py-0.5">Perubahan Data</a></li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="mt-12 flex flex-col items-start justify-between gap-4 border-t border-[#142B24]/[0.1] pt-6 md:flex-row md:items-center">
                <div class="flex flex-wrap items-center gap-3">
                    <a href="{{ route('home') }}" class="inline-flex min-h-[44px] items-center gap-2.5">
                        <img
                            src="{{ asset('images/sakpintu/logo-sakpintu.png') }}"
                            alt="Logo SAKPINTU"
                            class="h-6 w-6 shrink-0 object-contain"
                        >
                        <span class="text-[0.875rem] font-bold tracking-[0.02em] text-[#142B24]">SAKPINTU</span>
                    </a>
                    <span class="text-[0.78rem] text-[#5E756D]">Platform kesiapan warga independen · Bukan situs resmi instansi pemerintah</span>
                </div>
                <div class="flex flex-wrap items-center gap-x-5 gap-y-2 text-[0.8125rem] text-[#4C635B]">
                    <button type="button" @click="toggleComfort()" class="inline-flex min-h-[38px] items-center gap-1.5 font-semibold text-[#073D30] underline decoration-[#087F5B]/40 underline-offset-4 hover:text-[#087F5B]">
                        <i data-lucide="eye" class="h-3.5 w-3.5"></i>
                        <span x-text="comfortMode ? 'Aktif: Mode Nyaman' : 'Coba Mode Nyaman'">Coba Mode Nyaman</span>
                    </button>
                    <span>Privasi 100% di perangkat</span>
                    <span>Rujukan UU &amp; PP resmi</span>
                </div>
            </div>
        </div>
    </footer>
    @endunless

    @unless ($isFullBleedMap)
    <!-- App-Like Mobile/Tablet Fixed Bottom Navigation Bar -->
    <nav
        aria-label="Navigasi aplikasi mobile"
        class="no-print fixed inset-x-0 bottom-0 z-50 border-t border-black/10 bg-white/95 backdrop-blur-lg lg:hidden"
        style="padding-bottom: env(safe-area-inset-bottom);"
    >
        <div class="mx-auto grid max-w-lg grid-cols-5 px-1 py-1.5">
            @foreach ($mobilePrimaryNav as $item)
                @php $active = request()->routeIs($item['route']); @endphp
                <a
                    href="{{ route($item['route']) }}"
                    class="flex min-h-[48px] flex-col items-center justify-center gap-1 rounded-xl py-1 transition-colors {{ $active ? 'text-[#111827]' : 'text-[#4F5659] hover:text-[#111827]' }}"
                >
                    <span class="flex h-7 w-12 items-center justify-center rounded-full transition-colors {{ $active ? 'bg-[#E6F4EC] text-[#005A30]' : 'bg-transparent' }}">
                        <i data-lucide="{{ $item['icon'] }}" class="h-[1.125rem] w-[1.125rem] {{ $active ? 'stroke-[2.3]' : 'stroke-[1.9]' }}"></i>
                    </span>
                    <span class="text-[0.75rem] leading-none {{ $active ? 'font-bold text-[#111827]' : 'font-medium text-[#4F5659]' }}">
                        {{ $item['short'] }}
                    </span>
                </a>
            @endforeach

            <button
                type="button"
                @click="moreSheetOpen = !moreSheetOpen"
                class="flex min-h-[48px] flex-col items-center justify-center gap-1 rounded-xl py-1 transition-colors {{ $moreActive ? 'text-[#111827]' : 'text-[#4F5659]' }}"
            >
                <span class="flex h-7 w-12 items-center justify-center rounded-full transition-colors {{ $moreActive ? 'bg-[#E6F4EC] text-[#005A30]' : 'bg-transparent' }}">
                    <i data-lucide="more-horizontal" class="h-[1.125rem] w-[1.125rem]"></i>
                </span>
                <span class="text-[0.75rem] leading-none {{ $moreActive ? 'font-bold text-[#111827]' : 'font-medium text-[#4F5659]' }}">
                    Lainnya
                </span>
            </button>
        </div>
    </nav>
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
                <p class="text-[0.72rem] font-bold tracking-[0.06em] text-[#6B7280] uppercase">Menu Lainnya</p>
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
                <button
                    type="button"
                    @click="toggleComfort(); moreSheetOpen = false"
                    class="flex w-full items-center justify-between gap-3 rounded-2xl border p-3.5 text-left transition-colors"
                    :class="comfortMode ? 'border-[#087F5B] bg-[#E5F5ED]' : 'border-[#142B24]/12 bg-[#FAF9F5]'"
                >
                    <div class="flex items-center gap-3">
                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-white text-[#087F5B] shadow-2xs">
                            <i data-lucide="eye" class="h-5 w-5"></i>
                        </span>
                        <div>
                            <p class="text-[0.875rem] font-bold text-[#142B24]" x-text="comfortMode ? 'Mode Nyaman Aktif' : 'Aktifkan Mode Nyaman'"></p>
                            <p class="text-[0.72rem] text-[#4C635B]">Teks &amp; tombol lebih besar, gerak tenang</p>
                        </div>
                    </div>
                    <span class="rounded-full px-2.5 py-1 text-[0.7rem] font-bold" :class="comfortMode ? 'bg-[#087F5B] text-white' : 'bg-white text-[#3B524A]'" x-text="comfortMode ? 'Aktif' : 'Ubah'"></span>
                </button>
                <a href="{{ route('edukasi.index') }}" class="group flex items-center gap-3 rounded-2xl border {{ request()->routeIs('edukasi.*') ? 'border-[#00703C] bg-[#E6F4EC]' : 'border-black/[0.08] bg-[#F3F2F1]' }} p-3.5">
                    <x-bento-icon name="compass" size="md" />
                    <div>
                        <p class="text-[0.875rem] font-bold text-[#0B0C0C]">Pusat Edukasi Warga</p>
                        <p class="text-[0.72rem] text-[#505A5F]">Pelajari prosedur, hak warga &amp; simulasi loket</p>
                    </div>
                </a>
                <a href="{{ route('portal.warga') }}" class="group flex items-center gap-3 rounded-2xl border border-black/[0.08] bg-[#F3F2F1] p-3.5">
                    <x-bento-icon name="ticket" size="md" />
                    <div>
                        <p class="text-[0.875rem] font-bold text-[#0B0C0C]">Portal Warga &amp; Lacak Laporan</p>
                        <p class="text-[0.72rem] text-[#505A5F]">Kirim laporan resmi &amp; pantau tindak lanjut</p>
                    </div>
                </a>
                <a href="{{ route('studio') }}" class="group flex items-center gap-3 rounded-2xl border border-black/[0.08] bg-[#F3F2F1] p-3.5">
                    <x-bento-icon name="file-text" size="md" />
                    <div>
                        <p class="text-[0.875rem] font-bold text-[#0B0C0C]">Buat Surat</p>
                        <p class="text-[0.72rem] text-[#505A5F]">Buat &amp; cetak surat pernyataan resmi gratis</p>
                    </div>
                </a>
                <a href="{{ route('radar') }}" class="group flex items-center gap-3 rounded-2xl border border-black/[0.08] bg-[#F3F2F1] p-3.5">
                    <x-bento-icon name="shield-alert" size="md" />
                    <div>
                        <p class="text-[0.875rem] font-bold text-[#0B0C0C]">Radar Pungli</p>
                        <p class="text-[0.72rem] text-[#505A5F]">Kalkulator selisih pungli &amp; laporan warga</p>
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
                            <p class="text-[0.72rem] text-white/75">Pilih role demo (Warga, CS, Polisi, Pemda, Admin)</p>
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
