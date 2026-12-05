<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard Warga — SAKPINTU')</title>
    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 32 32'%3E%3Ccircle cx='16' cy='16' r='15' fill='%230B0C0C'/%3E%3Cpath d='M10 22V13a6 6 0 0 1 12 0v9' fill='none' stroke='%23FFFFFF' stroke-width='2.4' stroke-linecap='round'/%3E%3Ccircle cx='16' cy='15' r='2.5' fill='%2300703C'/%3E%3C/svg%3E">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500;600&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-dvh bg-[#F3F2F1] text-[#0B0C0C] selection:bg-[#FFDD00] selection:text-[#0B0C0C]">
    @php
        $currentTab = request()->query('tab', '');
        $isHomeOverview = request()->routeIs('portal.warga') && $currentTab === '' && ! request()->query('kode') && ! request()->query('office_id');
        $isTiket = request()->routeIs('portal.warga') && ($currentTab === 'tiket' || request()->query('kode'));
        $isLapor = request()->routeIs('portal.warga') && ($currentTab === 'lapor' || request()->query('office_id'));
        $isDompet = request()->routeIs('portal.warga.dompet');
        $isMaps = request()->routeIs('portal.warga.maps');
        $isDiagnose = request()->routeIs('portal.warga.diagnose');
        $isInspector = request()->routeIs('portal.warga.inspector');
        $isStudio = request()->routeIs('portal.warga.studio');
        $isRadar = request()->routeIs('portal.warga.radar');
        $moreActive = $isLapor || $isDompet || $isInspector || $isStudio || $isRadar;

        $pageHeading = match (true) {
            $isDompet => 'Dompet Ajaib 3D',
            $isMaps => 'Peta & Navigasi Live',
            $isDiagnose => 'Diagnosa Syarat',
            $isInspector => 'Cek & Kompres Berkas',
            $isStudio => 'Studio Surat A4',
            $isRadar => 'Radar Anti-Pungli',
            $isLapor => 'Buat Laporan Resmi',
            $isTiket => 'Tiket & Pelacakan',
            default => 'Ringkasan Warga',
        };
    @endphp

    <div
        x-data="{
            sidebarCollapsed: localStorage.getItem('sakpintu_warga_sidebar_collapsed') === '1',
            moreSheetOpen: false,
            toggleSidebar() {
                this.sidebarCollapsed = !this.sidebarCollapsed;
                localStorage.setItem('sakpintu_warga_sidebar_collapsed', this.sidebarCollapsed ? '1' : '0');
                this.$nextTick(() => window.refreshLucideIcons?.());
            }
        }"
        class="flex min-h-dvh w-full bg-[#F4F5F7]"
    >
        <!-- DESKTOP-ONLY COLLAPSIBLE CITIZEN SIDEBAR (Hidden on Mobile — Mobile uses Bottom Bar!) -->
        <aside
            :class="sidebarCollapsed ? 'w-[4.75rem]' : 'w-64'"
            class="no-print sticky top-0 hidden h-dvh shrink-0 flex-col justify-between border-r border-black/[0.08] bg-white text-[#111827] transition-all duration-300 ease-out lg:flex"
        >
            <div class="flex flex-col overflow-hidden">
                <div class="flex h-16 items-center px-4 border-b border-black/[0.06]">
                    <a
                        href="{{ route('home') }}"
                        @click.prevent="window.sakpintuGo('{{ route('home') }}')"
                        title="Kembali ke Beranda SAKPINTU"
                        class="group flex items-center gap-2.5 overflow-hidden transition-transform duration-150 active:scale-95"
                    >
                        <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full border-2 border-[#111827] bg-white text-[#111827] transition-transform duration-200 group-hover:scale-105">
                            <svg class="h-4.5 w-4.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M6 20V11a6 6 0 0 1 12 0v9" />
                                <circle cx="12" cy="13.5" r="2.2" fill="#00703C" stroke="none" />
                            </svg>
                        </span>
                        <div x-show="!sidebarCollapsed" x-transition.opacity.duration.150ms class="min-w-0 leading-tight">
                            <span class="block truncate text-[0.94rem] font-extrabold tracking-[0.04em] text-[#111827]">SAKPINTU</span>
                            <span class="block truncate text-[0.65rem] font-semibold tracking-[0.05em] text-[#005A30]">← ke Beranda</span>
                        </div>
                    </a>
                </div>

                <nav aria-label="Menu Dashboard Warga" class="mt-4 flex-1 space-y-1 px-2.5 overflow-y-auto">
                    <a
                        href="{{ route('portal.warga') }}"
                        title="Ringkasan"
                        class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-[0.84rem] transition-all {{ $isHomeOverview ? 'bg-[#0B0C0C] text-white font-bold shadow-xs' : 'text-[#505A5F] hover:bg-[#F3F2F1] hover:text-[#0B0C0C] font-medium' }}"
                    >
                        <i data-lucide="layout-dashboard" class="h-4.5 w-4.5 shrink-0"></i>
                        <span x-show="!sidebarCollapsed" class="truncate">Ringkasan</span>
                    </a>

                    <a
                        href="{{ route('portal.warga', ['tab' => 'tiket']) }}"
                        title="Tiket Laporan"
                        class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-[0.84rem] transition-all {{ $isTiket ? 'bg-[#0B0C0C] text-white font-bold shadow-xs' : 'text-[#505A5F] hover:bg-[#F3F2F1] hover:text-[#0B0C0C] font-medium' }}"
                    >
                        <i data-lucide="ticket" class="h-4.5 w-4.5 shrink-0"></i>
                        <span x-show="!sidebarCollapsed" class="truncate">Tiket Laporan</span>
                    </a>

                    <a
                        href="{{ route('portal.warga', ['tab' => 'lapor']) }}"
                        title="Buat Laporan"
                        class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-[0.84rem] transition-all {{ $isLapor ? 'bg-[#00703C] text-white font-bold shadow-xs' : 'text-[#505A5F] hover:bg-[#E6F4EC] hover:text-[#005A30] font-medium' }}"
                    >
                        <i data-lucide="shield-alert" class="h-4.5 w-4.5 shrink-0"></i>
                        <span x-show="!sidebarCollapsed" class="truncate">Buat Laporan</span>
                    </a>

                    <div class="my-3 border-t border-black/[0.06]"></div>
                    <p x-show="!sidebarCollapsed" class="px-3 pb-1 text-[0.65rem] font-bold tracking-[0.06em] text-[#6F777B] uppercase">Layanan di Dashboard</p>

                    <a
                        href="{{ route('portal.warga.dompet') }}"
                        title="Dompet Ajaib 3D"
                        class="flex items-center gap-3 rounded-xl px-3 py-2 text-[0.82rem] transition-all {{ $isDompet ? 'bg-[#00703C] text-white font-bold' : 'text-[#505A5F] hover:bg-[#E6F4EC] hover:text-[#005A30] font-medium' }}"
                    >
                        <i data-lucide="wallet" class="h-4 w-4 shrink-0"></i>
                        <span x-show="!sidebarCollapsed" class="truncate">Dompet Ajaib 3D</span>
                    </a>

                    <a
                        href="{{ route('portal.warga.maps') }}"
                        title="Peta & Navigasi"
                        class="flex items-center gap-3 rounded-xl px-3 py-2 text-[0.82rem] transition-all {{ $isMaps ? 'bg-[#0B0C0C] text-white font-bold' : 'text-[#505A5F] hover:bg-[#F3F2F1] hover:text-[#0B0C0C] font-medium' }}"
                    >
                        <i data-lucide="map-pin" class="h-4 w-4 shrink-0"></i>
                        <span x-show="!sidebarCollapsed" class="truncate">Peta & Navigasi</span>
                    </a>

                    <a
                        href="{{ route('portal.warga.diagnose') }}"
                        title="Diagnosa Syarat"
                        class="flex items-center gap-3 rounded-xl px-3 py-2 text-[0.82rem] transition-all {{ $isDiagnose ? 'bg-[#0B0C0C] text-white font-bold' : 'text-[#505A5F] hover:bg-[#F3F2F1] hover:text-[#0B0C0C] font-medium' }}"
                    >
                        <i data-lucide="compass" class="h-4 w-4 shrink-0"></i>
                        <span x-show="!sidebarCollapsed" class="truncate">Diagnosa Syarat</span>
                    </a>

                    <a
                        href="{{ route('portal.warga.inspector') }}"
                        title="Cek Berkas"
                        class="flex items-center gap-3 rounded-xl px-3 py-2 text-[0.82rem] transition-all {{ $isInspector ? 'bg-[#0B0C0C] text-white font-bold' : 'text-[#505A5F] hover:bg-[#F3F2F1] hover:text-[#0B0C0C] font-medium' }}"
                    >
                        <i data-lucide="scan-eye" class="h-4 w-4 shrink-0"></i>
                        <span x-show="!sidebarCollapsed" class="truncate">Cek Berkas</span>
                    </a>

                    <a
                        href="{{ route('portal.warga.studio') }}"
                        title="Surat A4"
                        class="flex items-center gap-3 rounded-xl px-3 py-2 text-[0.82rem] transition-all {{ $isStudio ? 'bg-[#0B0C0C] text-white font-bold' : 'text-[#505A5F] hover:bg-[#F3F2F1] hover:text-[#0B0C0C] font-medium' }}"
                    >
                        <i data-lucide="file-text" class="h-4 w-4 shrink-0"></i>
                        <span x-show="!sidebarCollapsed" class="truncate">Surat A4</span>
                    </a>

                    <a
                        href="{{ route('portal.warga.radar') }}"
                        title="Radar Pungli"
                        class="flex items-center gap-3 rounded-xl px-3 py-2 text-[0.82rem] transition-all {{ $isRadar ? 'bg-[#0B0C0C] text-white font-bold' : 'text-[#505A5F] hover:bg-[#F3F2F1] hover:text-[#0B0C0C] font-medium' }}"
                    >
                        <i data-lucide="shield-check" class="h-4 w-4 shrink-0"></i>
                        <span x-show="!sidebarCollapsed" class="truncate">Radar Pungli</span>
                    </a>

                    <a
                        href="{{ route('edukasi.index') }}"
                        title="Pusat Edukasi Warga"
                        class="flex items-center gap-3 rounded-xl px-3 py-2 text-[0.82rem] font-medium text-[#505A5F] transition-all hover:bg-[#E6F4EC] hover:text-[#005A30]"
                    >
                        <i data-lucide="file-check" class="h-4 w-4 shrink-0"></i>
                        <span x-show="!sidebarCollapsed" class="truncate">Pusat Edukasi</span>
                    </a>

                    <div class="my-3 border-t border-black/[0.06]"></div>

                    <a href="{{ route('home') }}" title="Beranda Publik" class="flex items-center gap-3 rounded-xl px-3 py-2 text-[0.8rem] font-medium text-[#94A3B8] hover:bg-[#F4F5F7] hover:text-[#111827]">
                        <i data-lucide="external-link" class="h-4 w-4 shrink-0"></i>
                        <span x-show="!sidebarCollapsed" class="truncate">Beranda Publik</span>
                    </a>
                </nav>
            </div>

            <!-- Bottom User Card -->
            <div class="border-t border-black/[0.06] p-3">
                @auth
                    <div class="flex items-center gap-2.5 rounded-xl bg-[#F4F5F7] p-2.5">
                        <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-[#00703C] text-[0.78rem] font-extrabold text-white">
                            {{ strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}
                        </span>
                        <div x-show="!sidebarCollapsed" class="min-w-0 flex-1">
                            <p class="truncate text-[0.78rem] font-bold text-[#111827]">{{ auth()->user()->name }}</p>
                            <p class="truncate text-[0.66rem] text-[#6B7280]">{{ auth()->user()->role_label }}</p>
                        </div>
                    </div>
                    <form action="{{ route('logout') }}" method="POST" class="mt-2">
                        @csrf
                        <button type="submit" title="Keluar" class="flex w-full items-center justify-center gap-2 rounded-xl border border-black/12 py-2 text-[0.78rem] font-semibold text-[#6B7280] transition-colors hover:border-red-200 hover:bg-red-50 hover:text-red-700">
                            <i data-lucide="log-out" class="h-3.5 w-3.5 shrink-0"></i>
                            <span x-show="!sidebarCollapsed">Keluar</span>
                        </button>
                    </form>
                @else
                    <a href="{{ route('login', ['redirect' => request()->fullUrl()]) }}" title="Masuk Warga" class="btn-lime w-full py-2.5 text-[0.8rem]">
                        <i data-lucide="log-in" class="h-4 w-4 shrink-0"></i>
                        <span x-show="!sidebarCollapsed">Masuk Warga</span>
                    </a>
                @endauth
            </div>
        </aside>

        <!-- MAIN WORKSPACE -->
        <div class="flex min-w-0 flex-1 flex-col">
            <!-- Slim Topbar (No Mobile Hamburger — Mobile uses Bottom Bar!) -->
            <header class="no-print sticky top-0 z-30 flex h-14 items-center justify-between gap-3 border-b border-black/[0.06] bg-white/95 px-4 backdrop-blur-md sm:px-6 lg:h-16">
                <div class="flex items-center gap-3 min-w-0">
                    <!-- Desktop Collapsible Sidebar Toggle -->
                    <button
                        type="button"
                        @click="toggleSidebar()"
                        :title="sidebarCollapsed ? 'Perluas Sidebar' : 'Ciutkan Sidebar'"
                        aria-label="Buka atau tutup sidebar"
                        class="hidden h-9 w-9 shrink-0 items-center justify-center rounded-xl border border-black/12 bg-white text-[#0B0C0C] transition-colors hover:bg-[#E6F4EC] hover:text-[#005A30] lg:inline-flex"
                    >
                        <i x-show="!sidebarCollapsed" data-lucide="panel-left-close" class="h-4.5 w-4.5"></i>
                        <i x-show="sidebarCollapsed" x-cloak data-lucide="panel-left-open" class="h-4.5 w-4.5"></i>
                    </button>

                    <!-- Mobile Brand Logo (Tap to return smoothly to Landing Page with persistent session!) -->
                    <a
                        href="{{ route('home') }}"
                        @click.prevent="window.sakpintuGo('{{ route('home') }}')"
                        aria-label="Kembali ke Beranda SAKPINTU"
                        class="flex shrink-0 items-center gap-2 rounded-full transition-transform duration-150 active:scale-95 lg:hidden"
                    >
                        <span class="flex h-8 w-8 items-center justify-center rounded-full border-2 border-[#111827] bg-white text-[#111827]">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M6 20V11a6 6 0 0 1 12 0v9" />
                                <circle cx="12" cy="13.5" r="2.2" fill="#00703C" stroke="none" />
                            </svg>
                        </span>
                    </a>

                    <h1 class="truncate text-[1rem] font-bold tracking-[-0.02em] text-[#0B0C0C] sm:text-[1.15rem]">
                        {{ $pageHeading }}
                    </h1>
                </div>

                <div class="flex items-center gap-1.5 sm:gap-2">
                    <button
                        type="button"
                        @click="$dispatch('open-saka-assistant')"
                        aria-label="Buka Saka Pemandu Suara AI"
                        class="inline-flex items-center gap-1.5 rounded-xl border border-[#00703C]/30 bg-[#E6F4EC] px-2.5 py-1.5 text-[0.74rem] font-bold text-[#005A30] hover:bg-[#00703C] hover:text-white lg:hidden"
                    >
                        <svg class="h-3.5 w-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M12 2a3 3 0 0 0-3 3v7a3 3 0 0 0 6 0V5a3 3 0 0 0-3-3Z"/>
                            <path d="M19 10v2a7 7 0 0 1-14 0v-2"/>
                            <line x1="12" x2="12" y1="19" y2="22"/>
                        </svg>
                        <span>Saka</span>
                    </button>
                    <button
                        type="button"
                        @click="$dispatch('open-sakpintu-chat')"
                        class="inline-flex items-center gap-1.5 rounded-xl border border-black/12 bg-white px-2.5 py-1.5 text-[0.76rem] font-semibold text-[#0B0C0C] hover:bg-[#E6F4EC] hover:text-[#005A30] sm:px-3"
                    >
                        <i data-lucide="message-circle" class="h-3.5 w-3.5 text-[#00703C]"></i>
                        <span class="hidden sm:inline">Chat CS / AI</span>
                        <span class="sm:hidden">Chat</span>
                    </button>
                    @auth
                        @if (auth()->user()->isStaff())
                            <a href="{{ route('admin.portal') }}" class="hidden rounded-xl bg-[#0B0C0C] px-3 py-1.5 text-[0.76rem] font-bold text-white hover:bg-[#00703C] sm:inline-flex">
                                Admin Panel
                            </a>
                        @endif
                    @endauth
                </div>
            </header>

            <!-- Content Slot (with bottom padding on mobile for Fixed Bottom Bar) -->
            <main class="flex-1 {{ $isMaps ? 'pb-0' : 'pb-24 lg:pb-6' }}">
                @yield('content')
            </main>
        </div>

        <!-- MOBILE FIXED BOTTOM BAR (App-Like, Replaces Hamburger Drawer on Mobile!) -->
        <nav
            aria-label="Navigasi Dashboard Warga"
            class="no-print fixed inset-x-0 bottom-0 z-50 border-t border-black/10 bg-white/95 backdrop-blur-lg lg:hidden"
            style="padding-bottom: env(safe-area-inset-bottom);"
        >
            <div class="mx-auto grid max-w-lg grid-cols-5 px-1 py-1.5">
                <a href="{{ route('portal.warga') }}" class="flex flex-col items-center justify-center gap-1 rounded-xl py-1.5 {{ $isHomeOverview ? 'text-[#005A30]' : 'text-[#505A5F]' }}">
                    <span class="flex h-7 w-12 items-center justify-center rounded-full {{ $isHomeOverview ? 'bg-[#E6F4EC] text-[#005A30]' : '' }}">
                        <i data-lucide="layout-dashboard" class="h-[1.1rem] w-[1.1rem]"></i>
                    </span>
                    <span class="text-[0.64rem] leading-none {{ $isHomeOverview ? 'font-bold' : 'font-medium' }}">Ringkas</span>
                </a>

                <a href="{{ route('portal.warga', ['tab' => 'tiket']) }}" class="flex flex-col items-center justify-center gap-1 rounded-xl py-1.5 {{ $isTiket ? 'text-[#005A30]' : 'text-[#505A5F]' }}">
                    <span class="flex h-7 w-12 items-center justify-center rounded-full {{ $isTiket ? 'bg-[#E6F4EC] text-[#005A30]' : '' }}">
                        <i data-lucide="ticket" class="h-[1.1rem] w-[1.1rem]"></i>
                    </span>
                    <span class="text-[0.64rem] leading-none {{ $isTiket ? 'font-bold' : 'font-medium' }}">Tiket</span>
                </a>

                <a href="{{ route('portal.warga.maps') }}" class="flex flex-col items-center justify-center gap-1 rounded-xl py-1.5 {{ $isMaps ? 'text-[#005A30]' : 'text-[#505A5F]' }}">
                    <span class="flex h-7 w-12 items-center justify-center rounded-full {{ $isMaps ? 'bg-[#E6F4EC] text-[#005A30]' : '' }}">
                        <i data-lucide="map-pin" class="h-[1.1rem] w-[1.1rem]"></i>
                    </span>
                    <span class="text-[0.64rem] leading-none {{ $isMaps ? 'font-bold' : 'font-medium' }}">Peta</span>
                </a>

                <a href="{{ route('portal.warga.diagnose') }}" class="flex flex-col items-center justify-center gap-1 rounded-xl py-1.5 {{ $isDiagnose ? 'text-[#005A30]' : 'text-[#505A5F]' }}">
                    <span class="flex h-7 w-12 items-center justify-center rounded-full {{ $isDiagnose ? 'bg-[#E6F4EC] text-[#005A30]' : '' }}">
                        <i data-lucide="compass" class="h-[1.1rem] w-[1.1rem]"></i>
                    </span>
                    <span class="text-[0.64rem] leading-none {{ $isDiagnose ? 'font-bold' : 'font-medium' }}">Diagnosa</span>
                </a>

                <button type="button" @click="moreSheetOpen = !moreSheetOpen" class="flex flex-col items-center justify-center gap-1 rounded-xl py-1.5 {{ $moreActive ? 'text-[#005A30]' : 'text-[#505A5F]' }}">
                    <span class="flex h-7 w-12 items-center justify-center rounded-full {{ $moreActive ? 'bg-[#E6F4EC] text-[#005A30]' : '' }}">
                        <i data-lucide="more-horizontal" class="h-[1.1rem] w-[1.1rem]"></i>
                    </span>
                    <span class="text-[0.64rem] leading-none {{ $moreActive ? 'font-bold' : 'font-medium' }}">Lainnya</span>
                </button>
            </div>
        </nav>

        <!-- MOBILE "LAINNYA" BOTTOM SHEET (Swipe down, wheel-overscroll, click handle/×/backdrop to close) -->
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
                    aria-label="Tutup menu layanan"
                    class="mx-auto mb-3 flex w-full cursor-grab items-center justify-center py-1 active:cursor-grabbing"
                >
                    <span class="h-1.5 w-11 rounded-full bg-black/20"></span>
                </button>
                <div class="flex items-center justify-between gap-2">
                    <p class="text-[0.7rem] font-bold tracking-[0.06em] text-[#6B7280] uppercase">Layanan & Akun Warga</p>
                    <button
                        type="button"
                        @click="moreSheetOpen = false"
                        aria-label="Tutup menu"
                        class="inline-flex h-7 w-7 items-center justify-center rounded-full bg-[#F3F2F1] text-[#111827] hover:bg-black/10"
                    >
                        <i data-lucide="x" class="h-4 w-4"></i>
                    </button>
                </div>
                <div class="mt-3 grid grid-cols-2 gap-2">
                    <a href="{{ route('portal.warga', ['tab' => 'lapor']) }}" class="group flex items-center gap-2.5 rounded-2xl border border-red-100 bg-white p-2.5 text-[#0B0C0C] shadow-2xs">
                        <x-bento-icon name="shield-alert" size="sm" />
                        <span class="text-[0.8rem] font-bold">Buat Laporan</span>
                    </a>
                    <a href="{{ route('portal.warga.inspector') }}" class="group flex items-center gap-2.5 rounded-2xl border border-black/[0.08] bg-white p-2.5 text-[#0B0C0C] shadow-2xs">
                        <x-bento-icon name="scan-eye" size="sm" />
                        <span class="text-[0.8rem] font-bold">Cek Berkas</span>
                    </a>
                    <a href="{{ route('portal.warga.studio') }}" class="group flex items-center gap-2.5 rounded-2xl border border-black/[0.08] bg-white p-2.5 text-[#0B0C0C] shadow-2xs">
                        <x-bento-icon name="file-text" size="sm" />
                        <span class="text-[0.8rem] font-bold">Surat A4</span>
                    </a>
                    <a href="{{ route('portal.warga.radar') }}" class="group flex items-center gap-2.5 rounded-2xl border border-black/[0.08] bg-white p-2.5 text-[#0B0C0C] shadow-2xs">
                        <x-bento-icon name="shield-check" size="sm" />
                        <span class="text-[0.8rem] font-bold">Radar Pungli</span>
                    </a>
                </div>

                <div class="mt-3 space-y-2 border-t border-black/[0.06] pt-3">
                    <a href="{{ route('home') }}" class="flex items-center justify-between rounded-xl border border-black/[0.08] bg-[#F3F2F1] px-3.5 py-2.5 text-[0.8rem] font-semibold text-[#0B0C0C]">
                        <span>Beranda Publik</span>
                        <i data-lucide="external-link" class="h-4 w-4 text-[#505A5F]"></i>
                    </a>
                    @auth
                        <div class="flex items-center justify-between rounded-xl bg-[#0B0C0C] px-3.5 py-2.5 text-white">
                            <div class="min-w-0">
                                <p class="truncate text-[0.82rem] font-bold">{{ auth()->user()->name }}</p>
                                <p class="text-[0.68rem] text-emerald-300">{{ auth()->user()->role_label }}</p>
                            </div>
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="rounded-lg bg-white/15 px-3 py-1.5 text-[0.75rem] font-bold text-white hover:bg-red-600">Keluar</button>
                            </form>
                        </div>
                    @else
                        <a href="{{ route('login', ['redirect' => route('portal.warga')]) }}" class="btn-lime w-full py-2.5 text-[0.82rem]">Masuk Portal Warga</a>
                    @endauth
                </div>
            </div>
        </div>
    </div>

    @include('components.live-chat-widget')
    @include('components.saka-live-assistant')
    @stack('scripts')
</body>
</html>
