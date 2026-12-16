<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'SAKPINTU - Satu Pintu Kesiapan Layanan Publik')</title>
    <meta name="description" content="Satu pintu untuk urusan layanan publik lintas-instansi: diagnosa syarat, peta instansi & radar pungli 4 warna, cek foto berkas, buat surat resmi A4, portal pelaporan, dan live chat CS.">
    <link rel="icon" type="image/png" href="{{ asset('images/sakpintu/logo-sakpintu.png') }}">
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
    <!-- Top Navigation Bar -->
    <header
        x-data="{ scrolled: false }"
        x-init="scrolled = window.scrollY > 12"
        @scroll.window.passive="scrolled = window.scrollY > 12"
        :class="scrolled && '!border-[#17191A]/[0.08] !bg-[#FAFAF7]/85 backdrop-blur-md shadow-[0_1px_12px_rgba(23,25,26,0.04)]'"
        class="no-print sticky top-0 z-40 border-b border-transparent bg-transparent transition-all duration-200"
    >
        <div class="mx-auto flex h-16 max-w-7xl items-center justify-between gap-4 px-6 sm:px-10 lg:h-[72px] lg:px-12">
            <!-- Brand -->
            <a href="{{ route('home') }}" class="flex min-w-0 shrink-0 items-center gap-2.5 group">
                <img
                    src="{{ asset('images/sakpintu/logo-sakpintu.png') }}"
                    alt="Logo SAKPINTU"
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
    @endunless

    <!-- Main Workspace -->
    <main class="flex-1 {{ $isFullBleedMap ? 'pb-0' : 'pb-24 lg:pb-0' }}">
        @yield('content')
    </main>

    @unless ($isFullBleedMap)
    <!-- Editorial Green Gradient Footer -->
    <footer class="no-print relative overflow-hidden bg-gradient-to-br from-[#0B5338] via-[#006B3B] to-[#005A30] pb-28 text-white md:pb-14">
        {{-- Subtle Nusantara Archipelago Silhouette Watermark --}}
        <img
            src="{{ asset('images/sakpintu/nusantara-map.png') }}"
            alt=""
            aria-hidden="true"
            loading="lazy"
            decoding="async"
            class="pointer-events-none absolute inset-x-0 top-1/2 mx-auto w-[94%] max-w-5xl -translate-y-1/2 opacity-[0.12] mix-blend-soft-light select-none"
        >

        <div class="relative z-10 mx-auto max-w-7xl px-6 pt-16 pb-12 sm:px-10 md:pt-20 lg:px-12">
            <!-- Integrated Closing CTA -->
            <div class="flex flex-col items-start justify-between gap-8 border-b border-white/15 pb-12 lg:flex-row lg:items-end lg:pb-14">
                <div class="max-w-xl">
                    <p class="text-[0.8125rem] font-medium text-[#B7E4C7]">Sebelum berangkat ke loket</p>
                    <h2 class="mt-2.5 text-[1.75rem] leading-[1.15] font-semibold tracking-[-0.025em] text-white sm:text-[2.125rem]">
                        Pastikan berkas lengkap dan tarif sesuai aturan
                    </h2>
                    <p class="mt-2.5 text-[0.9375rem] leading-relaxed text-white/80">
                        Gratis tanpa login. Semua pengecekan diproses langsung di perangkat Anda.
                    </p>
                </div>

                <div class="flex w-full flex-col gap-3 sm:w-auto sm:flex-row sm:items-center">
                    <a href="{{ route('diagnose') }}" class="inline-flex min-h-[46px] items-center justify-center gap-2 rounded-[0.625rem] bg-white px-6 py-3 text-[0.9375rem] font-semibold text-[#005A30] shadow-sm transition-colors hover:bg-[#FAFAF7]">
                        Cek Syarat Sekarang
                        <i data-lucide="arrow-right" class="h-4 w-4"></i>
                    </a>
                    <a href="{{ route('maps') }}" class="inline-flex min-h-[46px] items-center justify-center gap-2 rounded-[0.625rem] border border-white/25 bg-white/10 px-5 py-3 text-[0.9375rem] font-medium text-white backdrop-blur-xs transition-colors hover:bg-white/15">
                        Lihat Peta Loket
                    </a>
                </div>
            </div>

            <!-- Clean Navigation Links -->
            <div class="mt-12 grid grid-cols-1 gap-10 md:grid-cols-12 lg:gap-14">
                <div class="space-y-4 md:col-span-4">
                    <a href="{{ route('home') }}" class="inline-flex items-center gap-2.5">
                        <img
                            src="{{ asset('images/sakpintu/logo-sakpintu.png') }}"
                            alt="Logo SAKPINTU"
                            class="h-7 w-7 shrink-0 rounded-md bg-white p-0.5 object-contain"
                        >
                        <span class="text-[1rem] font-semibold tracking-[0.02em] text-white">SAKPINTU</span>
                    </a>
                    <p class="max-w-xs text-[0.875rem] leading-relaxed text-white/75">
                        Satu pintu kesiapan layanan publik Indonesia.
                    </p>
                    <div class="flex flex-wrap items-center gap-2.5 pt-1">
                        <a href="https://www.lapor.go.id/" target="_blank" rel="noopener noreferrer" aria-label="SP4N-LAPOR" title="SP4N-LAPOR!" class="inline-flex h-9 items-center justify-center rounded-lg bg-white/95 px-2.5 shadow-2xs transition-colors hover:bg-white">
                            <img src="{{ asset('images/institutions/span-lapor.png') }}" alt="Logo SP4N-LAPOR!" loading="lazy" decoding="async" class="h-5 w-auto object-contain">
                        </a>
                        <a href="https://ombudsman.go.id/" target="_blank" rel="noopener noreferrer" aria-label="Ombudsman RI" title="Ombudsman RI" class="inline-flex h-9 items-center justify-center rounded-lg bg-white/95 px-2.5 shadow-2xs transition-colors hover:bg-white">
                            <img src="{{ asset('images/institutions/ombudsman.svg') }}" alt="Logo Ombudsman RI" loading="lazy" decoding="async" class="h-5 w-auto object-contain">
                        </a>
                        <a href="{{ route('portal.warga') }}" aria-label="Portal Laporan SAKPINTU" title="Portal Warga" class="inline-flex h-9 items-center justify-center gap-1.5 rounded-lg bg-white/95 px-2.5 text-[0.75rem] font-semibold text-[#17191A] shadow-2xs transition-colors hover:bg-white">
                            <img src="{{ asset('images/sakpintu/logo-sakpintu.png') }}" alt="Logo SAKPINTU" loading="lazy" decoding="async" class="h-4.5 w-4.5 object-contain">
                            <span>Portal</span>
                        </a>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-8 sm:grid-cols-4 md:col-span-8">
                    <div>
                        <p class="text-[0.8125rem] font-semibold text-white">Layanan</p>
                        <ul class="mt-4 space-y-2.5 text-[0.875rem] text-white/75">
                            <li><a href="{{ route('diagnose') }}" class="transition-colors hover:text-white">Cek Syarat</a></li>
                            <li><a href="{{ route('dompet.ajaib') }}" class="transition-colors hover:text-white">Simulasi Alur</a></li>
                            <li><a href="{{ route('maps') }}" class="transition-colors hover:text-white">Peta Loket</a></li>
                            <li><a href="{{ route('inspector') }}" class="transition-colors hover:text-white">Cek Foto Berkas</a></li>
                            <li><a href="{{ route('studio') }}" class="transition-colors hover:text-white">Buat Surat A4</a></li>
                            <li><a href="{{ route('edukasi.index') }}" class="transition-colors hover:text-white">Pusat Edukasi</a></li>
                        </ul>
                    </div>

                    <div>
                        <p class="text-[0.8125rem] font-semibold text-white">Portal</p>
                        <ul class="mt-4 space-y-2.5 text-[0.875rem] text-white/75">
                            <li><a href="{{ route('portal.warga') }}" class="transition-colors hover:text-white">Portal Warga</a></li>
                            <li><a href="{{ route('admin.portal') }}" class="transition-colors hover:text-white">Portal Admin &amp; CS</a></li>
                            <li><a href="{{ route('login') }}" class="transition-colors hover:text-white">Masuk Akun</a></li>
                        </ul>
                    </div>

                    <div>
                        <p class="text-[0.8125rem] font-semibold text-white">Pengawasan</p>
                        <ul class="mt-4 space-y-2.5 text-[0.875rem] text-white/75">
                            <li><a href="{{ route('radar') }}" class="transition-colors hover:text-white">Radar Pungli</a></li>
                            <li><a href="https://www.lapor.go.id/" target="_blank" rel="noopener noreferrer" class="transition-colors hover:text-white">SP4N-LAPOR</a></li>
                            <li><a href="https://ombudsman.go.id/" target="_blank" rel="noopener noreferrer" class="transition-colors hover:text-white">Ombudsman RI</a></li>
                        </ul>
                    </div>

                    <div>
                        <p class="text-[0.8125rem] font-semibold text-white">Template surat</p>
                        <ul class="mt-4 space-y-2.5 text-[0.875rem] text-white/75">
                            <li><a href="{{ route('studio', ['template' => 'kehilangan']) }}" class="transition-colors hover:text-white">Surat Kehilangan</a></li>
                            <li><a href="{{ route('studio', ['template' => 'kuasa']) }}" class="transition-colors hover:text-white">Surat Kuasa</a></li>
                            <li><a href="{{ route('studio', ['template' => 'domisili']) }}" class="transition-colors hover:text-white">Surat Domisili</a></li>
                            <li><a href="{{ route('studio', ['template' => 'perubahan']) }}" class="transition-colors hover:text-white">Perubahan Data</a></li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="mt-12 flex flex-col items-start justify-between gap-3 border-t border-white/15 pt-7 text-[0.8125rem] text-white/70 md:flex-row md:items-center">
                <span>&copy; {{ date('Y') }} SAKPINTU</span>
                <span>Rujukan UU &amp; PP resmi</span>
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
                    class="flex flex-col items-center justify-center gap-1 rounded-xl py-1.5 transition-colors {{ $active ? 'text-[#111827]' : 'text-[#6B7280] hover:text-[#111827]' }}"
                >
                    <span class="flex h-7 w-12 items-center justify-center rounded-full transition-colors {{ $active ? 'bg-[#E6F4EC] text-[#005A30]' : 'bg-transparent' }}">
                        <i data-lucide="{{ $item['icon'] }}" class="h-[1.125rem] w-[1.125rem] {{ $active ? 'stroke-[2.3]' : 'stroke-[1.9]' }}"></i>
                    </span>
                    <span class="text-[0.65rem] leading-none {{ $active ? 'font-bold text-[#111827]' : 'font-medium text-[#6B7280]' }}">
                        {{ $item['short'] }}
                    </span>
                </a>
            @endforeach

            <button
                type="button"
                @click="moreSheetOpen = !moreSheetOpen"
                class="flex flex-col items-center justify-center gap-1 rounded-xl py-1.5 transition-colors {{ $moreActive ? 'text-[#111827]' : 'text-[#6B7280]' }}"
            >
                <span class="flex h-7 w-12 items-center justify-center rounded-full transition-colors {{ $moreActive ? 'bg-[#E6F4EC] text-[#005A30]' : 'bg-transparent' }}">
                    <i data-lucide="more-horizontal" class="h-[1.125rem] w-[1.125rem]"></i>
                </span>
                <span class="text-[0.65rem] leading-none {{ $moreActive ? 'font-bold text-[#111827]' : 'font-medium text-[#6B7280]' }}">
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
                        <p class="text-[0.875rem] font-bold text-[#0B0C0C]">Studio Surat A4</p>
                        <p class="text-[0.72rem] text-[#505A5F]">Buat &amp; cetak surat pernyataan resmi gratis</p>
                    </div>
                </a>
                <a href="{{ route('radar') }}" class="group flex items-center gap-3 rounded-2xl border border-black/[0.08] bg-[#F3F2F1] p-3.5">
                    <x-bento-icon name="shield-alert" size="md" />
                    <div>
                        <p class="text-[0.875rem] font-bold text-[#0B0C0C]">Radar Anti-Pungli</p>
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
