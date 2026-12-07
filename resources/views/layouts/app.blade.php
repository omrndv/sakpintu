<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'SAKPINTU — Satu Pintu Kesiapan Layanan Publik')</title>
    <meta name="description" content="Satu pintu untuk urusan layanan publik lintas-instansi: diagnosa syarat, peta instansi & radar pungli 4 warna, cek foto berkas, buat surat resmi A4, portal pelaporan, dan live chat CS.">
    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 32 32'%3E%3Ccircle cx='16' cy='16' r='15' fill='%230B0C0C'/%3E%3Cpath d='M10 22V13a6 6 0 0 1 12 0v9' fill='none' stroke='%23FFFFFF' stroke-width='2.4' stroke-linecap='round'/%3E%3Ccircle cx='16' cy='15' r='2.5' fill='%2300703C'/%3E%3C/svg%3E">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500;600&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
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
            ['route' => 'diagnose', 'short' => 'Diagnosa', 'icon' => 'compass'],
            ['route' => 'maps', 'short' => 'Peta', 'icon' => 'map-pin'],
            ['route' => 'inspector', 'short' => 'Berkas', 'icon' => 'scan-eye'],
        ];
        $moreActive = request()->routeIs('edukasi.*', 'dompet.ajaib', 'studio', 'radar', 'portal.warga', 'admin.*', 'login');
    @endphp

    <!-- Top Navigation Bar -->
    <header class="no-print sticky top-0 z-40 border-b border-[#17191A]/[0.08] bg-[#FAFAF7]/95 backdrop-blur-md">
        <div class="mx-auto flex h-16 max-w-7xl items-center justify-between gap-4 px-6 sm:px-10 lg:h-[72px] lg:px-12">
            <!-- Brand -->
            <a href="{{ route('home') }}" class="flex min-w-0 shrink-0 items-center gap-2.5 group">
                <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full border-[1.5px] border-[#17191A] bg-white text-[#17191A]">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M6 20V11a6 6 0 0 1 12 0v9" />
                        <circle cx="12" cy="13.5" r="2.2" fill="#17191A" stroke="none" />
                    </svg>
                </span>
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
                    Dompet Ajaib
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

            <!-- Right Auth / Unified Saka & Chat / Portal Actions -->
            <div class="flex shrink-0 items-center gap-1.5 sm:gap-2">
                @if (! request()->routeIs('admin.*'))
                    <button
                        type="button"
                        @click="$dispatch('open-sakpintu-chat')"
                        aria-label="Buka Asisten Saka AI & Live Chat CS"
                        class="inline-flex min-h-[38px] shrink-0 items-center gap-1.5 rounded-lg border border-black/15 bg-white px-2.5 py-1.5 text-xs font-semibold text-[#0B0C0C] hover:bg-[#E6F4EC] hover:text-[#005A30] md:px-3 md:text-[0.78rem] lg:hidden"
                    >
                        <i data-lucide="message-circle" class="h-3.5 w-3.5 shrink-0 text-[#00703C]"></i>
                        <span>Saka AI</span>
                    </button>
                @endif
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

    @php $isFullBleedMap = request()->routeIs('maps'); @endphp
    <!-- Main Workspace -->
    <main class="flex-1 {{ $isFullBleedMap ? 'pb-0' : 'pb-24 lg:pb-0' }}">
        @yield('content')
    </main>

    @unless ($isFullBleedMap)
    <!-- Editorial Footer -->
    <footer class="no-print border-t border-[#17191A]/[0.08] bg-[#FAFAF7] pb-28 md:pb-16">
        <div class="mx-auto max-w-7xl px-6 py-14 sm:px-10 md:py-20 lg:px-12">
            <div class="grid grid-cols-1 gap-12 md:grid-cols-12 lg:gap-16">
                <div class="space-y-4 md:col-span-4">
                    <h3 class="text-[1.0625rem] font-semibold tracking-[-0.015em] text-[#17191A]">Tetap terhubung</h3>
                    <p class="max-w-xs text-[0.875rem] leading-relaxed text-[#4F5659]">
                        Panduan kesiapan layanan publik lintas-instansi, peta radar pungli 4 warna, portal pelaporan transparan, dan live chat AI/CS.
                    </p>
                    <div class="flex items-center gap-2.5 pt-2 text-[#17191A]">
                        <a href="https://www.lapor.go.id/" target="_blank" rel="noopener noreferrer" aria-label="SP4N-LAPOR" class="inline-flex h-9 w-9 items-center justify-center rounded-lg border border-[#17191A]/10 bg-white transition-colors hover:border-[#00703C] hover:bg-[#EAF4EE] hover:text-[#005A30]">
                            <i data-lucide="shield-check" class="h-4 w-4"></i>
                        </a>
                        <a href="https://ombudsman.go.id/" target="_blank" rel="noopener noreferrer" aria-label="Ombudsman RI" class="inline-flex h-9 w-9 items-center justify-center rounded-lg border border-[#17191A]/10 bg-white transition-colors hover:border-[#00703C] hover:bg-[#EAF4EE] hover:text-[#005A30]">
                            <i data-lucide="scale" class="h-4 w-4"></i>
                        </a>
                        <a href="{{ route('portal.warga') }}" aria-label="Portal Laporan" class="inline-flex h-9 w-9 items-center justify-center rounded-lg border border-[#17191A]/10 bg-white transition-colors hover:border-[#00703C] hover:bg-[#EAF4EE] hover:text-[#005A30]">
                            <i data-lucide="ticket" class="h-4 w-4"></i>
                        </a>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-8 sm:grid-cols-4 md:col-span-8">
                    <div>
                        <p class="text-[0.8125rem] font-medium text-[#17191A]">Fitur</p>
                        <ul class="mt-4 space-y-3 text-[0.875rem] text-[#4F5659]">
                            <li><a href="{{ route('diagnose') }}" class="transition-colors hover:text-[#17191A]">Diagnosa Kasus</a></li>
                            <li><a href="{{ route('maps') }}" class="transition-colors hover:text-[#17191A]">Peta Instansi</a></li>
                            <li><a href="{{ route('inspector') }}" class="transition-colors hover:text-[#17191A]">Cek Foto Berkas</a></li>
                            <li><a href="{{ route('studio') }}" class="transition-colors hover:text-[#17191A]">Studio Surat A4</a></li>
                            <li><a href="{{ route('radar') }}" class="transition-colors hover:text-[#17191A]">Radar Anti-Pungli</a></li>
                            <li><a href="{{ route('edukasi.index') }}" class="transition-colors hover:text-[#17191A]">Pusat Edukasi</a></li>
                        </ul>
                    </div>

                    <div>
                        <p class="text-[0.8125rem] font-medium text-[#17191A]">Portal</p>
                        <ul class="mt-4 space-y-3 text-[0.875rem] text-[#4F5659]">
                            <li><a href="{{ route('portal.warga') }}" class="transition-colors hover:text-[#17191A]">Portal Warga &amp; Tiket</a></li>
                            <li><a href="{{ route('admin.portal') }}" class="transition-colors hover:text-[#17191A]">Portal Admin &amp; CS</a></li>
                            <li><a href="{{ route('login') }}" class="transition-colors hover:text-[#17191A]">Masuk / Ganti Role</a></li>
                        </ul>
                    </div>

                    <div>
                        <p class="text-[0.8125rem] font-medium text-[#17191A]">Pengawasan</p>
                        <ul class="mt-4 space-y-3 text-[0.875rem] text-[#4F5659]">
                            <li><a href="{{ route('radar') }}#kalkulator-pungli" class="transition-colors hover:text-[#17191A]">Kalkulator Pungli</a></li>
                            <li><a href="https://www.lapor.go.id/" target="_blank" rel="noopener noreferrer" class="transition-colors hover:text-[#17191A]">SP4N-LAPOR</a></li>
                            <li><a href="https://ombudsman.go.id/" target="_blank" rel="noopener noreferrer" class="transition-colors hover:text-[#17191A]">Ombudsman RI</a></li>
                        </ul>
                    </div>

                    <div>
                        <p class="text-[0.8125rem] font-medium text-[#17191A]">Template surat</p>
                        <ul class="mt-4 space-y-3 text-[0.875rem] text-[#4F5659]">
                            <li><a href="{{ route('studio', ['template' => 'kehilangan']) }}" class="transition-colors hover:text-[#17191A]">Surat Kehilangan</a></li>
                            <li><a href="{{ route('studio', ['template' => 'kuasa']) }}" class="transition-colors hover:text-[#17191A]">Surat Kuasa</a></li>
                            <li><a href="{{ route('studio', ['template' => 'domisili']) }}" class="transition-colors hover:text-[#17191A]">Surat Domisili</a></li>
                            <li><a href="{{ route('studio', ['template' => 'perubahan']) }}" class="transition-colors hover:text-[#17191A]">Perubahan Data</a></li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="mt-14 flex flex-col items-start justify-between gap-4 border-t border-[#17191A]/[0.08] pt-8 md:flex-row md:items-center">
                <a href="{{ route('home') }}" class="flex items-center gap-2.5">
                    <span class="flex h-6 w-6 items-center justify-center rounded-full border-[1.5px] border-[#17191A] bg-white text-[#17191A]">
                        <svg class="h-3 w-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M6 20V11a6 6 0 0 1 12 0v9" />
                            <circle cx="12" cy="13.5" r="2.2" fill="#17191A" stroke="none" />
                        </svg>
                    </span>
                    <span class="text-[0.875rem] font-semibold tracking-[0.02em] text-[#17191A]">SAKPINTU</span>
                </a>
                <div class="flex flex-wrap items-center gap-x-6 gap-y-2 text-[0.8125rem] text-[#6E767A]">
                    <span>Privasi 100% di perangkat</span>
                    <span>Rujukan UU &amp; PP resmi</span>
                </div>
            </div>
        </div>
    </footer>
    @endunless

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
