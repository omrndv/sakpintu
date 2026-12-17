<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard Warga - SAKPINTU')</title>
    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 32 32'%3E%3Ccircle cx='16' cy='16' r='15' fill='%230B0C0C'/%3E%3Cpath d='M10 22V13a6 6 0 0 1 12 0v9' fill='none' stroke='%23FFFFFF' stroke-width='2.4' stroke-linecap='round'/%3E%3Ccircle cx='16' cy='15' r='2.5' fill='%2300703C'/%3E%3C/svg%3E">
    <script>
        if (localStorage.getItem('sakpintu_warga_sidebar_collapsed') === '1') {
            document.documentElement.classList.add('sidebar-is-collapsed');
        }
    </script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body
    class="min-h-dvh bg-[#F6F7F5] text-[#161B18] selection:bg-[#FFDD00] selection:text-[#161B18]"
    x-data="{
        modeLansia: localStorage.getItem('sakpintu_warga_lansia') === '1',
        toggleLansia(val) {
            this.modeLansia = typeof val === 'boolean' ? val : !this.modeLansia;
            document.body.classList.toggle('mode-lansia', this.modeLansia);
            localStorage.setItem('sakpintu_warga_lansia', this.modeLansia ? '1' : '0');
        }
    }"
    x-init="document.body.classList.toggle('mode-lansia', modeLansia)"
>
    @php
        $isHomeOverview = request()->routeIs('portal.warga');
        $isTiket = request()->routeIs('portal.warga.tickets');
        $isLapor = request()->routeIs('portal.warga.create');
        $isDompet = request()->routeIs('portal.warga.dompet');
        $isMaps = request()->routeIs('portal.warga.maps');
        $isDiagnose = request()->routeIs('portal.warga.diagnose');
        $isInspector = request()->routeIs('portal.warga.inspector');
        $isStudio = request()->routeIs('portal.warga.studio');
        $isRadar = request()->routeIs('portal.warga.radar');
        $moreActive = $isLapor || $isDompet || $isInspector || $isStudio || $isRadar;

        $pageHeading = match (true) {
            $isDompet => 'Dompet Ajaib 3D',
            $isMaps => 'Peta Loket',
            $isDiagnose => 'Cek Syarat',
            $isInspector => 'Cek Berkas',
            $isStudio => 'Buat Surat',
            $isRadar => 'Radar Pungli',
            $isLapor => 'Buat Laporan Resmi',
            $isTiket => 'Tiket Laporan',
            default => 'Ringkasan Warga',
        };
    @endphp

    <div
        x-data="{
            sidebarCollapsed: localStorage.getItem('sakpintu_warga_sidebar_collapsed') === '1',
            sidebarAnimating: false,
            moreSheetOpen: false,
            toggleSidebar() {
                this.sidebarAnimating = true;
                this.sidebarCollapsed = !this.sidebarCollapsed;
                document.documentElement.classList.toggle('sidebar-is-collapsed', this.sidebarCollapsed);
                localStorage.setItem('sakpintu_warga_sidebar_collapsed', this.sidebarCollapsed ? '1' : '0');
                this.$nextTick(() => window.refreshLucideIcons?.());
                setTimeout(() => { this.sidebarAnimating = false; }, 220);
            }
        }"
        class="flex min-h-dvh w-full bg-[#F4F6F5] print:block print:bg-white"
    >
        <!-- DESKTOP-ONLY COLLAPSIBLE CITIZEN SIDEBAR (Editorial & Clean, Zero FOUC) -->
        <aside
            :class="[sidebarCollapsed ? 'w-[4.5rem]' : 'w-64', sidebarAnimating ? 'transition-[width] duration-200 ease-out' : '']"
            class="sakpintu-sidebar-aside no-print sticky top-0 hidden h-dvh w-64 shrink-0 flex-col justify-between border-r border-black/[0.06] bg-white text-[#111827] lg:flex"
        >
            <div class="flex min-h-0 flex-1 flex-col overflow-hidden">
                <!-- Sidebar Brand Header + Collapse Toggle -->
                <div class="flex h-16 shrink-0 items-center justify-between gap-2 border-b border-black/[0.06] px-3.5">
                    <a
                        href="{{ route('home') }}"
                        @click.prevent="window.sakpintuGo('{{ route('home') }}')"
                        title="SAKPINTU - Beranda Publik"
                        class="group flex min-w-0 items-center gap-2.5 overflow-hidden transition-transform duration-150 active:scale-95"
                        :class="sidebarCollapsed ? 'mx-auto' : ''"
                    >
                        <img
                            src="{{ asset('images/sakpintu/logo-sakpintu.png') }}"
                            alt="Logo SAKPINTU"
                            class="h-8 w-8 shrink-0 rounded-lg object-contain transition-transform duration-150 group-hover:scale-105"
                        >
                        <div x-show="!sidebarCollapsed" class="min-w-0 leading-tight">
                            <span class="block truncate text-[0.9rem] font-bold tracking-[0.03em] text-[#111827]">SAKPINTU</span>
                            <span class="block truncate text-[0.68rem] font-medium text-[#6B7280]">Portal Warga</span>
                        </div>
                    </a>
                </div>

                <!-- Navigation Menu -->
                <nav aria-label="Menu Dashboard Warga" class="flex-1 space-y-0.5 overflow-y-auto px-3 py-3">
                    <p x-show="!sidebarCollapsed" class="px-3 pb-1 text-[0.68rem] font-semibold tracking-wider text-[#9CA3AF] uppercase">Utama</p>

                    <a
                        href="{{ route('portal.warga') }}"
                        title="Ringkasan"
                        :class="sidebarCollapsed ? 'justify-center px-2' : 'px-3'"
                        class="flex items-center gap-3 rounded-xl px-3 py-1.5 text-[0.8125rem] transition-colors {{ $isHomeOverview ? 'acru-nav-active' : 'font-medium text-[#4B5563] hover:bg-[#F6F8F7] hover:text-[#111827]' }}"
                    >
                        <i data-lucide="layout-dashboard" class="h-[17px] w-[17px] shrink-0 stroke-[1.75]"></i>
                        <span x-show="!sidebarCollapsed" class="truncate">Ringkasan</span>
                    </a>

                    <a
                        href="{{ route('portal.warga.tickets') }}"
                        title="Tiket Laporan"
                        :class="sidebarCollapsed ? 'justify-center px-2' : 'px-3'"
                        class="flex items-center gap-3 rounded-xl px-3 py-1.5 text-[0.8125rem] transition-colors {{ ($isTiket || $isLapor) ? 'acru-nav-active' : 'font-medium text-[#4B5563] hover:bg-[#F6F8F7] hover:text-[#111827]' }}"
                    >
                        <i data-lucide="ticket" class="h-[17px] w-[17px] shrink-0 stroke-[1.75]"></i>
                        <span x-show="!sidebarCollapsed" class="truncate">Tiket Laporan</span>
                    </a>

                    <div class="my-2 border-t border-black/[0.05]"></div>
                    <p x-show="!sidebarCollapsed" class="px-3 pb-1 text-[0.68rem] font-semibold tracking-wider text-[#9CA3AF] uppercase">Layanan Loket</p>

                    <a
                        href="{{ route('portal.warga.dompet') }}"
                        title="Dompet Ajaib 3D"
                        :class="sidebarCollapsed ? 'justify-center px-2' : 'px-3'"
                        class="flex items-center gap-3 rounded-xl px-3 py-1.5 text-[0.8125rem] transition-colors {{ $isDompet ? 'acru-nav-active' : 'font-medium text-[#4B5563] hover:bg-[#F6F8F7] hover:text-[#111827]' }}"
                    >
                        <i data-lucide="wallet" class="h-[17px] w-[17px] shrink-0 stroke-[1.75]"></i>
                        <span x-show="!sidebarCollapsed" class="truncate">Dompet Ajaib 3D</span>
                    </a>

                    <a
                        href="{{ route('portal.warga.maps') }}"
                        title="Peta Loket"
                        :class="sidebarCollapsed ? 'justify-center px-2' : 'px-3'"
                        class="flex items-center gap-3 rounded-xl px-3 py-1.5 text-[0.8125rem] transition-colors {{ $isMaps ? 'acru-nav-active' : 'font-medium text-[#4B5563] hover:bg-[#F6F8F7] hover:text-[#111827]' }}"
                    >
                        <i data-lucide="map-pin" class="h-[17px] w-[17px] shrink-0 stroke-[1.75]"></i>
                        <span x-show="!sidebarCollapsed" class="truncate">Peta Loket</span>
                    </a>

                    <a
                        href="{{ route('portal.warga.diagnose') }}"
                        title="Cek Syarat"
                        :class="sidebarCollapsed ? 'justify-center px-2' : 'px-3'"
                        class="flex items-center gap-3 rounded-xl px-3 py-1.5 text-[0.8125rem] transition-colors {{ $isDiagnose ? 'acru-nav-active' : 'font-medium text-[#4B5563] hover:bg-[#F6F8F7] hover:text-[#111827]' }}"
                    >
                        <i data-lucide="compass" class="h-[17px] w-[17px] shrink-0 stroke-[1.75]"></i>
                        <span x-show="!sidebarCollapsed" class="truncate">Cek Syarat</span>
                    </a>

                    <a
                        href="{{ route('portal.warga.inspector') }}"
                        title="Cek Berkas"
                        :class="sidebarCollapsed ? 'justify-center px-2' : 'px-3'"
                        class="flex items-center gap-3 rounded-xl px-3 py-1.5 text-[0.8125rem] transition-colors {{ $isInspector ? 'acru-nav-active' : 'font-medium text-[#4B5563] hover:bg-[#F6F8F7] hover:text-[#111827]' }}"
                    >
                        <i data-lucide="scan-eye" class="h-[17px] w-[17px] shrink-0 stroke-[1.75]"></i>
                        <span x-show="!sidebarCollapsed" class="truncate">Cek Berkas</span>
                    </a>

                    <a
                        href="{{ route('portal.warga.studio') }}"
                        title="Buat Surat"
                        :class="sidebarCollapsed ? 'justify-center px-2' : 'px-3'"
                        class="flex items-center gap-3 rounded-xl px-3 py-1.5 text-[0.8125rem] transition-colors {{ $isStudio ? 'acru-nav-active' : 'font-medium text-[#4B5563] hover:bg-[#F6F8F7] hover:text-[#111827]' }}"
                    >
                        <i data-lucide="file-text" class="h-[17px] w-[17px] shrink-0 stroke-[1.75]"></i>
                        <span x-show="!sidebarCollapsed" class="truncate">Buat Surat</span>
                    </a>

                    <a
                        href="{{ route('portal.warga.radar') }}"
                        title="Radar Pungli"
                        :class="sidebarCollapsed ? 'justify-center px-2' : 'px-3'"
                        class="flex items-center gap-3 rounded-xl px-3 py-1.5 text-[0.8125rem] transition-colors {{ $isRadar ? 'acru-nav-active' : 'font-medium text-[#4B5563] hover:bg-[#F6F8F7] hover:text-[#111827]' }}"
                    >
                        <i data-lucide="shield-check" class="h-[17px] w-[17px] shrink-0 stroke-[1.75]"></i>
                        <span x-show="!sidebarCollapsed" class="truncate">Radar Pungli</span>
                    </a>

                    <a
                        href="{{ route('portal.warga.edukasi') }}"
                        title="Pusat Edukasi"
                        :class="sidebarCollapsed ? 'justify-center px-2' : 'px-3'"
                        class="flex items-center gap-3 rounded-xl px-3 py-1.5 text-[0.8125rem] transition-colors {{ request()->routeIs('portal.warga.edukasi*') ? 'acru-nav-active' : 'font-medium text-[#4B5563] hover:bg-[#F6F8F7] hover:text-[#111827]' }}"
                    >
                        <i data-lucide="book-open" class="h-[17px] w-[17px] shrink-0 stroke-[1.75]"></i>
                        <span x-show="!sidebarCollapsed" class="truncate">Pusat Edukasi</span>
                    </a>

                    <div class="my-2 border-t border-black/[0.05]"></div>

                    <a
                        href="{{ route('home') }}"
                        title="Beranda Publik"
                        :class="sidebarCollapsed ? 'justify-center px-2' : 'px-3'"
                        class="flex items-center gap-3 rounded-xl px-3 py-1.5 text-[0.8125rem] font-medium text-[#6B7280] transition-colors hover:bg-[#F6F8F7] hover:text-[#111827]"
                    >
                        <i data-lucide="external-link" class="h-[17px] w-[17px] shrink-0 stroke-[1.75]"></i>
                        <span x-show="!sidebarCollapsed" class="truncate">Beranda Publik</span>
                    </a>
                </nav>
            </div>

            <!-- Floating Middle-Edge Toggle (Always centered on right sidebar seam) -->
            <button
                type="button"
                @click="toggleSidebar()"
                :title="sidebarCollapsed ? 'Perluas sidebar' : 'Ciutkan sidebar'"
                :aria-label="sidebarCollapsed ? 'Perluas sidebar' : 'Ciutkan sidebar'"
                class="absolute top-1/2 -right-3.5 z-40 flex h-7 w-7 -translate-y-1/2 items-center justify-center rounded-full border border-black/12 bg-white text-[#4B5563] shadow-sm transition-all hover:border-[#0B5338]/35 hover:bg-[#EDF7F2] hover:text-[#0B5338]"
            >
                <span class="inline-flex transition-transform duration-200" :class="sidebarCollapsed ? 'rotate-180' : ''">
                    <i data-lucide="chevron-left" class="h-3.5 w-3.5"></i>
                </span>
            </button>

            <!-- Compact 1-Row User Footer -->
            <div class="shrink-0 border-t border-black/[0.06] p-3">
                @auth
                    <div class="flex items-center justify-between gap-2 rounded-xl px-1.5 py-1" :class="sidebarCollapsed ? 'flex-col gap-2 px-0' : ''">
                        <div class="flex min-w-0 items-center gap-2.5">
                            <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-[#0B5338] text-[0.75rem] font-bold text-white">
                                {{ strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}
                            </span>
                            <div x-show="!sidebarCollapsed" class="min-w-0">
                                <p class="truncate text-[0.78rem] font-semibold text-[#111827]">{{ auth()->user()->name }}</p>
                                <p class="truncate text-[0.66rem] text-[#6B7280]">{{ auth()->user()->role_label }}</p>
                            </div>
                        </div>

                        <form action="{{ route('logout') }}" method="POST" class="shrink-0">
                            @csrf
                            <button
                                type="submit"
                                title="Keluar"
                                aria-label="Keluar"
                                class="inline-flex h-8 w-8 items-center justify-center rounded-lg text-[#6B7280] transition-colors hover:bg-red-50 hover:text-red-700"
                            >
                                <i data-lucide="log-out" class="h-4 w-4 stroke-[1.75]"></i>
                            </button>
                        </form>
                    </div>
                @else
                    <a href="{{ route('login', ['redirect' => request()->fullUrl()]) }}" title="Masuk Warga" class="btn-gov w-full py-2 text-[0.8rem]">
                        <i data-lucide="log-in" class="h-4 w-4 shrink-0"></i>
                        <span x-show="!sidebarCollapsed">Masuk Warga</span>
                    </a>
                @endauth
            </div>
        </aside>

        <!-- MAIN WORKSPACE -->
        <div class="flex min-w-0 flex-1 flex-col">
            <!-- Clean Topbar (Always visible so Search, Saka AI & Buat Laporan stay accessible) -->
            <header class="no-print sticky top-0 z-30 flex h-14 items-center justify-between gap-3 border-b border-black/[0.06] bg-white/95 px-4 backdrop-blur-md sm:px-6 lg:h-16">
                <div class="flex items-center gap-3 min-w-0 flex-1">
                    <!-- Mobile Brand Logo (Android App Header) -->
                    <a
                        href="{{ route('home') }}"
                        @click.prevent="window.sakpintuGo('{{ route('home') }}')"
                        aria-label="Kembali ke Beranda SAKPINTU"
                        class="flex shrink-0 items-center gap-2 transition-transform duration-150 active:scale-95 lg:hidden"
                    >
                        <img
                            src="{{ asset('images/sakpintu/logo-sakpintu.png') }}"
                            alt="Logo SAKPINTU"
                            class="h-8 w-8 shrink-0 rounded-lg object-contain"
                        >
                        <span class="text-[1.05rem] font-extrabold tracking-[-0.02em] text-[#0F4C3A]">SAKPINTU</span>
                    </a>

                    <span class="hidden text-[0.75rem] font-medium text-[#6B7280] sm:inline lg:hidden">· {{ $pageHeading }}</span>

                    <!-- ACRU Desktop Quick Search -->
                    <form action="{{ route('portal.warga.diagnose') }}" method="GET" class="hidden w-full max-w-sm lg:block">
                        <div class="flex items-center gap-2 rounded-xl border border-black/[0.08] bg-[#F4F5F7] px-3 py-1.5 transition-colors focus-within:border-[#00703C] focus-within:bg-white">
                            <i data-lucide="search" class="h-4 w-4 shrink-0 text-[#6F777B]"></i>
                            <input
                                type="text"
                                name="q"
                                placeholder="Cari cepat: KTP hilang, bikin SIM, Paspor..."
                                class="w-full border-0 bg-transparent text-[0.82rem] text-[#0B0C0C] placeholder:text-[#6F777B] focus:outline-none focus:ring-0"
                            >
                        </div>
                    </form>
                </div>

                <div class="flex shrink-0 items-center gap-2 sm:gap-2.5">
                    <a
                        href="{{ route('portal.warga.tickets') }}"
                        aria-label="Notifikasi & Status Tiket"
                        title="Notifikasi & Status Tiket"
                        class="relative inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-xl border border-black/[0.08] bg-white text-[#111827] shadow-2xs transition-colors hover:bg-[#F3F4F6] lg:hidden"
                    >
                        <i data-lucide="bell" class="h-4 w-4"></i>
                        <span class="absolute top-1.5 right-1.5 h-2 w-2 rounded-full bg-[#DC2626] ring-2 ring-white"></span>
                    </a>
                    <button
                        type="button"
                        @click="toggleLansia()"
                        :aria-pressed="modeLansia ? 'true' : 'false'"
                        title="Aktifkan Mode Lansia (Teks Besar & Kontras Tinggi)"
                        :class="modeLansia ? 'btn-gov !text-[#D9F99D] border-transparent' : 'bg-gradient-to-b from-[#F2FBF6] to-[#E2F5EB] text-[#006636] border-[#007E44]/20 hover:from-[#E5F7ED] hover:to-[#D0EEDF]'"
                        class="lansia-btn inline-flex min-h-[36px] shrink-0 items-center gap-1.5 rounded-[0.625rem] border px-2.5 py-1.5 text-xs font-semibold transition-all md:px-3.5 md:text-[0.8125rem]"
                    >
                        <i data-lucide="heart-handshake" class="h-3.5 w-3.5 shrink-0"></i>
                        <span class="hidden sm:inline" x-text="modeLansia ? 'Mode Lansia: Aktif' : 'Mode Lansia'">Mode Lansia</span>
                        <span class="sm:hidden">Lansia</span>
                    </button>
                    @if (! $isLapor)
                        <a
                            href="{{ route('portal.warga.create') }}"
                            class="btn-gov lansia-btn hidden px-4 py-2 text-[0.8125rem] font-semibold sm:inline-flex"
                        >
                            <i data-lucide="plus" class="h-4 w-4" stroke-width="2.5"></i>
                            Buat Laporan
                        </a>
                    @endif
                    @auth
                        @if (auth()->user()->isStaff())
                            <a href="{{ route('admin.portal') }}" class="btn-gov hidden px-3 py-2 text-[0.76rem] font-bold md:inline-flex">
                                Admin Panel
                            </a>
                        @endif
                    @endauth
                </div>
            </header>

            <!-- Content Slot (with bottom padding on mobile for Unified Floating Dock) -->
            <main class="flex-1 {{ $isMaps ? 'pb-0' : 'pb-6 lg:pb-6' }}">
                @yield('content')
            </main>

            @unless ($isMaps)
                <x-site-footer compact />
            @endunless
        </div>

        @if ($isMaps)
            <!-- UNIFIED 3D BENTO COLLAPSIBLE LIQUID-GLASS MOBILE DOCK (Consistent with Landing Page & Peta!) -->
            <x-mobile-bottom-dock context="warga" />
        @else
            <!-- MOBILE FIXED BOTTOM BAR (Android Super-App Style with Raised Center FAB) -->
            <nav
                aria-label="Navigasi Dashboard Warga"
                class="no-print fixed inset-x-0 bottom-0 z-50 border-t border-black/10 bg-white/95 shadow-[0_-4px_20px_rgba(0,0,0,0.06)] backdrop-blur-lg lg:hidden"
                style="padding-bottom: env(safe-area-inset-bottom);"
            >
                <div class="mx-auto grid max-w-lg grid-cols-5 items-end px-1 pt-1 pb-1.5">
                    <a href="{{ route('portal.warga') }}" class="flex flex-col items-center justify-center gap-1 rounded-xl py-1 {{ $isHomeOverview ? 'text-[#006636]' : 'text-[#59635E]' }}">
                        <i data-lucide="home" class="h-[1.2rem] w-[1.2rem] {{ $isHomeOverview ? 'stroke-[2.25]' : 'stroke-[1.75]' }}"></i>
                        <span class="text-[0.65rem] leading-none {{ $isHomeOverview ? 'font-bold' : 'font-medium' }}">Beranda</span>
                    </a>

                    <a href="{{ route('portal.warga.maps') }}" class="flex flex-col items-center justify-center gap-1 rounded-xl py-1 {{ $isMaps ? 'text-[#006636]' : 'text-[#59635E]' }}">
                        <i data-lucide="map-pin" class="h-[1.2rem] w-[1.2rem] {{ $isMaps ? 'stroke-[2.25]' : 'stroke-[1.75]' }}"></i>
                        <span class="text-[0.65rem] leading-none {{ $isMaps ? 'font-bold' : 'font-medium' }}">Peta</span>
                    </a>

                    <!-- Center Raised Action Button (Cek Berkas / Scan) -->
                    <a href="{{ route('portal.warga.inspector') }}" aria-label="Cek & Scan Berkas" class="flex flex-col items-center justify-center gap-1 pb-0.5">
                        <span class="btn-gov -mt-5 flex h-13 w-13 items-center justify-center !rounded-full shadow-lg ring-4 ring-white">
                            <i data-lucide="scan-line" class="h-5 w-5 text-white"></i>
                        </span>
                        <span class="text-[0.63rem] leading-none font-semibold {{ $isInspector ? 'text-[#006636]' : 'text-[#59635E]' }}">Scan</span>
                    </a>

                    <button type="button" @click="moreSheetOpen = !moreSheetOpen" class="flex flex-col items-center justify-center gap-1 rounded-xl py-1 {{ $moreActive && !$isInspector ? 'text-[#006636]' : 'text-[#59635E]' }}">
                        <i data-lucide="grid-2x2" class="h-[1.2rem] w-[1.2rem] stroke-[1.75]"></i>
                        <span class="text-[0.65rem] leading-none {{ $moreActive && !$isInspector ? 'font-bold' : 'font-medium' }}">Layanan</span>
                    </button>

                    <a href="{{ route('portal.warga.tickets') }}" class="flex flex-col items-center justify-center gap-1 rounded-xl py-1 {{ $isTiket ? 'text-[#006636]' : 'text-[#59635E]' }}">
                        <i data-lucide="user" class="h-[1.2rem] w-[1.2rem] {{ $isTiket ? 'stroke-[2.25]' : 'stroke-[1.75]' }}"></i>
                        <span class="text-[0.65rem] leading-none {{ $isTiket ? 'font-bold' : 'font-medium' }}">Tiket</span>
                    </a>
                </div>
            </nav>
        @endif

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
                    <a href="{{ route('portal.warga.create') }}" class="group flex items-center gap-2.5 rounded-2xl border border-red-100 bg-white p-2.5 text-[#0B0C0C] shadow-2xs">
                        <x-bento-icon name="shield-alert" size="sm" />
                        <span class="text-[0.8rem] font-bold">Buat Laporan</span>
                    </a>
                    <a href="{{ route('portal.warga.inspector') }}" class="group flex items-center gap-2.5 rounded-2xl border border-black/[0.08] bg-white p-2.5 text-[#0B0C0C] shadow-2xs">
                        <x-bento-icon name="scan-eye" size="sm" />
                        <span class="text-[0.8rem] font-bold">Cek Berkas</span>
                    </a>
                    <a href="{{ route('portal.warga.studio') }}" class="group flex items-center gap-2.5 rounded-2xl border border-black/[0.08] bg-white p-2.5 text-[#0B0C0C] shadow-2xs">
                        <x-bento-icon name="file-text" size="sm" />
                        <span class="text-[0.8rem] font-bold">Buat Surat</span>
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
                        <a href="{{ route('login', ['redirect' => route('portal.warga')]) }}" class="btn-gov w-full py-2.5 text-[0.82rem]">Masuk Portal Warga</a>
                    @endauth
                </div>
            </div>
        </div>
    </div>

    @include('components.live-chat-widget')
    @stack('scripts')
</body>
</html>
