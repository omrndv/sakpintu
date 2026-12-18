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
        (function () {
            const savedScale = Number(localStorage.getItem('sakpintu_warga_font_scale') || 100);
            if (savedScale >= 90 && savedScale <= 140 && savedScale !== 100) {
                document.documentElement.style.fontSize = savedScale + '%';
            }
        })();
    </script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body
    class="min-h-dvh bg-[#F6F7F5] text-[#161B18] selection:bg-[#FFDD00] selection:text-[#161B18]"
    x-data="{
        modeLansia: localStorage.getItem('sakpintu_warga_lansia') === '1',
        lansiaModalOpen: false,
        fontScale: Math.min(140, Math.max(90, Number(localStorage.getItem('sakpintu_warga_font_scale') || 100))),
        applyFontScale(val) {
            const clamped = Math.min(140, Math.max(90, Math.round(val / 10) * 10));
            this.fontScale = clamped;
            document.documentElement.style.fontSize = clamped + '%';
            localStorage.setItem('sakpintu_warga_font_scale', String(clamped));
            if (clamped > 100 && !this.modeLansia) {
                this.toggleLansia(true);
            } else if (clamped === 100 && this.modeLansia && localStorage.getItem('sakpintu_warga_lansia_manual') !== '1') {
                this.toggleLansia(false);
            }
        },
        stepFontScale(delta) {
            this.applyFontScale(this.fontScale + delta);
        },
        resetFontScale() {
            localStorage.removeItem('sakpintu_warga_lansia_manual');
            this.applyFontScale(100);
            this.toggleLansia(false);
        },
        toggleLansia(val, isManual = false) {
            this.modeLansia = typeof val === 'boolean' ? val : !this.modeLansia;
            document.body.classList.toggle('mode-lansia', this.modeLansia);
            localStorage.setItem('sakpintu_warga_lansia', this.modeLansia ? '1' : '0');
            if (isManual) {
                localStorage.setItem('sakpintu_warga_lansia_manual', this.modeLansia ? '1' : '0');
                if (this.modeLansia && this.fontScale === 100) {
                    this.applyFontScale(110);
                } else if (!this.modeLansia && this.fontScale > 100) {
                    this.applyFontScale(100);
                }
            }
        }
    }"
    x-init="document.body.classList.toggle('mode-lansia', modeLansia); document.documentElement.style.fontSize = fontScale + '%';"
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
                        data-tour-step="map"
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
                    <button
                        type="button"
                        @click="$dispatch('sakpintu:start-warga-tour')"
                        aria-label="Mulai panduan fitur Portal Warga"
                        title="Panduan Singkat Portal Warga"
                        class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-xl border border-black/[0.08] bg-white text-[#4B5563] shadow-2xs transition-colors hover:border-[#007E44]/30 hover:bg-[#F2FBF6] hover:text-[#006636]"
                    >
                        <i data-lucide="help-circle" class="h-4 w-4"></i>
                    </button>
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
                        data-tour-step="lansia"
                        @click="lansiaModalOpen = true"
                        :aria-expanded="lansiaModalOpen ? 'true' : 'false'"
                        title="Atur Ukuran Teks & Mode Lansia"
                        :class="(modeLansia || fontScale !== 100) ? 'btn-gov !text-[#D9F99D] border-transparent' : 'bg-gradient-to-b from-[#F2FBF6] to-[#E2F5EB] text-[#006636] border-[#007E44]/20 hover:from-[#E5F7ED] hover:to-[#D0EEDF]'"
                        class="lansia-btn inline-flex min-h-[36px] shrink-0 items-center gap-1.5 rounded-[0.625rem] border px-2.5 py-1.5 text-xs font-semibold transition-all md:px-3.5 md:text-[0.8125rem]"
                    >
                        <i data-lucide="heart-handshake" class="h-3.5 w-3.5 shrink-0"></i>
                        <span class="hidden sm:inline" x-text="fontScale !== 100 ? `Lansia · ${fontScale}%` : (modeLansia ? 'Mode Lansia: Aktif' : 'Mode Lansia')">Mode Lansia</span>
                        <span class="sm:hidden" x-text="fontScale !== 100 ? `${fontScale}%` : 'Lansia'">Lansia</span>
                    </button>
                    @if (! $isLapor)
                        <a
                            href="{{ route('portal.warga.create') }}"
                            data-tour-step="report"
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
        </div>

        <!-- UNIFIED MOBILE BOTTOM DOCK (Consistent with Landing Page: Peta Center Highlighted + Auto-Hide on Scroll) -->
        <x-mobile-bottom-dock context="warga" />

        <!-- MODE LANSIA & PENGATURAN UKURAN TEKS POP-UP -->
        <div
            x-show="lansiaModalOpen"
            x-cloak
            x-transition.opacity.duration.150ms
            @click.self="lansiaModalOpen = false"
            @keydown.escape.window="lansiaModalOpen = false"
            role="dialog"
            aria-modal="true"
            aria-label="Pengaturan Mode Lansia dan Ukuran Teks"
            class="no-print fixed inset-0 z-[70] flex items-center justify-center bg-black/45 p-4 backdrop-blur-xs"
        >
            <div
                @click.outside="lansiaModalOpen = false"
                class="w-full max-w-[360px] rounded-3xl border border-[#DCE7E1] bg-white p-5 shadow-2xl"
                style="font-size: 16px;"
            >
                <div class="flex items-start justify-between gap-3">
                    <div class="flex items-center gap-2.5">
                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-2xl bg-[#E8F5EF] text-[#006636]">
                            <i data-lucide="heart-handshake" class="h-5 w-5"></i>
                        </span>
                        <div>
                            <h3 class="text-[16px] font-bold text-[#111827]">Mode Lansia &amp; Teks</h3>
                            <p class="text-[12px] text-[#59635E]">Perbesar teks tanpa merusak gambar</p>
                        </div>
                    </div>
                    <button
                        type="button"
                        @click="lansiaModalOpen = false"
                        aria-label="Tutup pengaturan lansia"
                        class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-[#F3F4F6] text-[#111827] hover:bg-black/10"
                    >
                        <i data-lucide="x" class="h-4 w-4"></i>
                    </button>
                </div>

                {{-- Font Size Stepper (- / 100% / +) --}}
                <div class="mt-4 rounded-2xl border border-[#E5EAE7] bg-[#F7FAF8] p-4">
                    <div class="flex items-center justify-between">
                        <span class="text-[13px] font-semibold text-[#161B18]">Ukuran Huruf</span>
                        <span class="font-mono-num rounded-full bg-[#E8F5EF] px-2.5 py-0.5 text-[12px] font-bold text-[#006636]" x-text="fontScale + '%'">100%</span>
                    </div>

                    <div class="mt-3 flex items-center justify-between gap-2.5">
                        <button
                            type="button"
                            @click="stepFontScale(-10)"
                            :disabled="fontScale <= 90"
                            aria-label="Perkecil ukuran huruf"
                            class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl border border-[#D1DDD6] bg-white text-[18px] font-bold text-[#111827] shadow-2xs transition-colors hover:border-[#006636] hover:text-[#006636] disabled:opacity-40"
                        >
                            −
                        </button>

                        <div class="flex-1 text-center">
                            <div class="h-2 w-full overflow-hidden rounded-full bg-[#DCE7E1]">
                                <div
                                    class="h-full rounded-full bg-[#006636] transition-all duration-200"
                                    :style="`width: ${((fontScale - 90) / 50) * 100}%`"
                                ></div>
                            </div>
                            <p class="mt-1.5 text-[11px] font-medium text-[#59635E]" x-text="fontScale === 100 ? 'Ukuran Standar (Default)' : (fontScale > 100 ? 'Lebih Besar & Mudah Dibaca' : 'Lebih Ringkas')"></p>
                        </div>

                        <button
                            type="button"
                            @click="stepFontScale(10)"
                            :disabled="fontScale >= 140"
                            aria-label="Perbesar ukuran huruf"
                            class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl border border-[#D1DDD6] bg-white text-[18px] font-bold text-[#111827] shadow-2xs transition-colors hover:border-[#006636] hover:text-[#006636] disabled:opacity-40"
                        >
                            +
                        </button>
                    </div>
                </div>

                {{-- High Contrast Toggle --}}
                <div class="mt-3 flex items-center justify-between gap-3 rounded-2xl border border-[#E5EAE7] bg-white px-4 py-3">
                    <div>
                        <p class="text-[13px] font-bold text-[#111827]">Kontras &amp; Garis Tegas</p>
                        <p class="text-[11.5px] text-[#59635E]">Batas kartu lebih jelas untuk dibaca</p>
                    </div>
                    <button
                        type="button"
                        role="switch"
                        :aria-checked="modeLansia ? 'true' : 'false'"
                        @click="toggleLansia(!modeLansia, true)"
                        :class="modeLansia ? 'bg-[#006636]' : 'bg-[#D1D5DB]'"
                        class="relative inline-flex h-6 w-11 shrink-0 items-center rounded-full transition-colors"
                    >
                        <span
                            :class="modeLansia ? 'translate-x-5.5' : 'translate-x-0.5'"
                            class="inline-block h-5 w-5 rounded-full bg-white shadow-xs transition-transform"
                        ></span>
                    </button>
                </div>

                <div class="mt-4 flex items-center gap-2">
                    <button
                        type="button"
                        @click="resetFontScale()"
                        class="flex-1 rounded-xl border border-[#D1DDD6] bg-white py-2.5 text-[13px] font-semibold text-[#4B5563] transition-colors hover:bg-[#F3F4F6]"
                    >
                        Reset 100%
                    </button>
                    <button
                        type="button"
                        @click="lansiaModalOpen = false"
                        class="btn-gov flex-1 py-2.5 text-[13px] font-semibold"
                    >
                        Selesai
                    </button>
                </div>
            </div>
        </div>

        <!-- MOBILE "LAYANAN & AKUN WARGA" BOTTOM SHEET (Clean Editorial Style, Consistent with SAKPINTU) -->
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
                class="max-h-[85dvh] w-full overscroll-contain overflow-y-auto rounded-t-3xl bg-[#FAFAF7] p-5 pb-8 shadow-2xl"
            >
                <button
                    type="button"
                    data-sheet-handle
                    @click="moreSheetOpen = false"
                    aria-label="Tutup menu layanan"
                    class="mx-auto mb-3 flex w-full cursor-grab items-center justify-center py-1 active:cursor-grabbing"
                >
                    <span class="h-1.5 w-11 rounded-full bg-black/15"></span>
                </button>
                <div class="flex items-center justify-between gap-2">
                    <p class="text-[0.875rem] font-bold text-[#161B18]">Layanan Portal Warga</p>
                    <button
                        type="button"
                        @click="moreSheetOpen = false"
                        aria-label="Tutup menu"
                        class="inline-flex h-8 w-8 items-center justify-center rounded-full border border-black/[0.08] bg-white text-[#111827] hover:bg-[#F2F1EC]"
                    >
                        <i data-lucide="x" class="h-4 w-4"></i>
                    </button>
                </div>

                <div class="mt-3.5 grid grid-cols-2 gap-2.5">
                    <a href="{{ route('portal.warga.diagnose') }}" class="flex items-center gap-2.5 rounded-2xl border border-black/[0.07] bg-white p-3 text-[#161B18] shadow-[0_2px_8px_rgba(0,0,0,0.03)] transition-colors hover:border-[#00703C]/30">
                        <x-bento-icon name="compass" size="sm" />
                        <span class="text-[0.8rem] font-semibold">Cek Syarat</span>
                    </a>
                    <a href="{{ route('portal.warga.inspector') }}" class="flex items-center gap-2.5 rounded-2xl border border-black/[0.07] bg-white p-3 text-[#161B18] shadow-[0_2px_8px_rgba(0,0,0,0.03)] transition-colors hover:border-[#00703C]/30">
                        <x-bento-icon name="scan-eye" size="sm" />
                        <span class="text-[0.8rem] font-semibold">Cek Berkas</span>
                    </a>
                    <a href="{{ route('portal.warga.studio') }}" class="flex items-center gap-2.5 rounded-2xl border border-black/[0.07] bg-white p-3 text-[#161B18] shadow-[0_2px_8px_rgba(0,0,0,0.03)] transition-colors hover:border-[#00703C]/30">
                        <x-bento-icon name="file-text" size="sm" />
                        <span class="text-[0.8rem] font-semibold">Buat Surat A4</span>
                    </a>
                    <a href="{{ route('portal.warga.radar') }}" class="flex items-center gap-2.5 rounded-2xl border border-black/[0.07] bg-white p-3 text-[#161B18] shadow-[0_2px_8px_rgba(0,0,0,0.03)] transition-colors hover:border-[#00703C]/30">
                        <x-bento-icon name="shield-check" size="sm" />
                        <span class="text-[0.8rem] font-semibold">Radar Pungli</span>
                    </a>
                    <a href="{{ route('portal.warga.create') }}" class="flex items-center gap-2.5 rounded-2xl border border-rose-200/80 bg-rose-50/40 p-3 text-[#161B18] shadow-[0_2px_8px_rgba(0,0,0,0.02)] transition-colors hover:border-rose-300">
                        <x-bento-icon name="shield-alert" size="sm" />
                        <span class="text-[0.8rem] font-semibold">Buat Laporan</span>
                    </a>
                    <a href="{{ route('portal.warga.edukasi') }}" class="flex items-center gap-2.5 rounded-2xl border border-black/[0.07] bg-white p-3 text-[#161B18] shadow-[0_2px_8px_rgba(0,0,0,0.03)] transition-colors hover:border-[#00703C]/30">
                        <x-bento-icon name="book-open" size="sm" />
                        <span class="text-[0.8rem] font-semibold">Pusat Edukasi</span>
                    </a>
                </div>

                <div class="mt-3.5 space-y-2.5 border-t border-black/[0.07] pt-3.5">
                    <a href="{{ route('home') }}" class="flex items-center justify-between rounded-2xl border border-black/[0.07] bg-white px-4 py-3 text-[0.82rem] font-semibold text-[#161B18] shadow-[0_1px_4px_rgba(0,0,0,0.02)]">
                        <span class="inline-flex items-center gap-2">
                            <i data-lucide="home" class="h-4 w-4 text-[#006636]"></i>
                            Beranda Publik
                        </span>
                        <i data-lucide="arrow-up-right" class="h-4 w-4 text-[#59635E]"></i>
                    </a>
                    @auth
                        <div class="flex items-center justify-between gap-3 rounded-2xl border border-[#00703C]/18 bg-[#EDF7F2] px-4 py-3">
                            <div class="flex min-w-0 items-center gap-3">
                                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-[#006636] text-[0.875rem] font-bold text-white shadow-xs">
                                    {{ strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}
                                </span>
                                <div class="min-w-0">
                                    <p class="truncate text-[0.85rem] font-bold text-[#161B18]">{{ auth()->user()->name }}</p>
                                    <p class="text-[0.72rem] font-medium text-[#006636]">{{ auth()->user()->role_label }}</p>
                                </div>
                            </div>
                            <form action="{{ route('logout') }}" method="POST" class="shrink-0">
                                @csrf
                                <button type="submit" class="inline-flex items-center gap-1.5 rounded-xl border border-black/10 bg-white px-3.5 py-2 text-[0.78rem] font-semibold text-[#B42318] shadow-2xs transition-colors hover:border-red-200 hover:bg-red-50">
                                    <i data-lucide="log-out" class="h-3.5 w-3.5"></i>
                                    Keluar
                                </button>
                            </form>
                        </div>
                    @else
                        <a href="{{ route('login', ['redirect' => route('portal.warga')]) }}" class="btn-gov w-full py-2.5 text-[0.82rem]">Masuk Portal Warga</a>
                    @endauth
                </div>
            </div>
        </div>
    </div>

    <x-warga-onboarding-tour />
    @include('components.live-chat-widget')
    @stack('scripts')
</body>
</html>
