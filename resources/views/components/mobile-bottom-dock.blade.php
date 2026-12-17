@props([
    'context' => 'app', // 'app' | 'maps' | 'warga'
])

@php
    $isMapsContext = $context === 'maps';
    $isWargaContext = $context === 'warga';

    $isHome = $isWargaContext ? request()->routeIs('portal.warga') : request()->routeIs('home');
    $isPeta = $isWargaContext ? request()->routeIs('portal.warga.maps') : request()->routeIs('maps');
    $isBerkas = $isWargaContext ? request()->routeIs('portal.warga.inspector') : request()->routeIs('inspector');
    $isLayanan = $isWargaContext
        ? request()->routeIs('portal.warga.diagnose', 'portal.warga.studio', 'portal.warga.radar', 'portal.warga.dompet')
        : request()->routeIs('diagnose', 'dompet.ajaib', 'studio', 'radar', 'edukasi.*');
    $isAkun = $isWargaContext
        ? request()->routeIs('portal.warga.tickets', 'portal.warga.create')
        : request()->routeIs('portal.warga*', 'admin.*', 'login', 'register');

    $homeHref = $isWargaContext ? route('portal.warga') : route('home');
    $petaHref = $isWargaContext ? route('portal.warga.maps') : route('maps');
    $berkasHref = $isWargaContext ? route('portal.warga.inspector') : route('inspector');
    $layananHref = $isWargaContext ? route('portal.warga.diagnose') : route('diagnose');

    $activeLabel = match (true) {
        $isPeta => 'Peta',
        $isBerkas => 'Berkas',
        $isLayanan => 'Layanan',
        $isAkun => 'Akun',
        default => $isWargaContext ? 'Ringkas' : 'Beranda',
    };
@endphp

@if ($isMapsContext)
    <div
        x-show="!navPanelOpen"
        class="no-print pointer-events-none fixed inset-x-0 bottom-0 z-[600] px-3 pb-[max(0.6rem,env(safe-area-inset-bottom))] lg:hidden"
    >
@else
    <div
        x-data="{
            mobileNavMinimized: false,
            mobileNavUserPinned: false,
            lastScrollY: 0,
            toggleMobileNavDock(min) {
                this.mobileNavMinimized = Boolean(min);
                this.mobileNavUserPinned = Boolean(min);
            },
            onWinScroll() {
                const y = window.scrollY || 0;
                const down = y > this.lastScrollY + 14;
                const up = y < this.lastScrollY - 12;
                if (down && y > 140 && !this.mobileNavMinimized) {
                    this.mobileNavMinimized = true;
                } else if ((y < 40 || up) && this.mobileNavMinimized && !this.mobileNavUserPinned) {
                    this.mobileNavMinimized = false;
                }
                this.lastScrollY = y;
            }
        }"
        @scroll.window.passive="onWinScroll()"
        class="no-print pointer-events-none fixed inset-x-0 bottom-0 z-50 px-3 pb-[max(0.6rem,env(safe-area-inset-bottom))] lg:hidden"
    >
@endif

    <!-- A. EXPANDED FLOATING LIQUID-GLASS 5-TAB DOCK (Clean Minimal Original Icons + Smooth Tab Motion, Zero Overlap!) -->
    <nav
        x-show="!mobileNavMinimized"
        x-transition:enter="transition ease-out duration-220"
        x-transition:enter-start="opacity-0 translate-y-4 scale-95"
        x-transition:enter-end="opacity-100 translate-y-0 scale-100"
        x-transition:leave="transition ease-in duration-160"
        x-transition:leave-start="opacity-100 translate-y-0 scale-100"
        x-transition:leave-end="opacity-0 translate-y-4 scale-95"
        aria-label="Navigasi utama mobile SAKPINTU"
        class="sakpintu-dock-glass pointer-events-auto relative mx-auto max-w-md rounded-[24px] border border-[#DCE7E1]/95 px-1.5 pt-2.5 pb-1.5"
    >
        <!-- Interactive Minimize Pill Tab (Cleanly seated above top border without colliding with center icon!) -->
        <button
            type="button"
            @click="toggleMobileNavDock(true)"
            aria-label="Perkecil tab navigasi bawah"
            title="Perkecil tab navigasi"
            class="absolute -top-4 left-1/2 flex h-5.5 -translate-x-1/2 items-center gap-1 rounded-full border border-[#DCE7E1] bg-white/95 px-3 text-[0.64rem] font-bold text-[#4B5563] shadow-xs transition-all duration-150 hover:border-[#0B5338] hover:text-[#0B5338] active:scale-95"
        >
            <svg class="h-3 w-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="6 9 12 15 18 9"/></svg>
            <span>Perkecil</span>
        </button>

        <div class="grid grid-cols-5 items-end">
            <!-- 1. BERANDA -->
            <a
                href="{{ $homeHref }}"
                @if ($isHome) aria-current="page" @endif
                class="flex min-h-[46px] flex-col items-center justify-center gap-0.5 rounded-2xl py-1 transition-all duration-200 active:scale-95 {{ $isHome ? 'text-[#0B5338]' : 'text-[#4B5563] hover:bg-[#F3FBF7] hover:text-[#0B5338]' }}"
            >
                <span class="flex h-7 w-10 items-center justify-center rounded-full transition-colors duration-200 {{ $isHome ? 'bg-[#E8F5EF] text-[#0B5338]' : '' }}">
                    <svg class="h-[1.125rem] w-[1.125rem]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="{{ $isHome ? '2.25' : '1.9' }}" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
                </span>
                <span class="text-[0.64rem] leading-none {{ $isHome ? 'font-bold text-[#0B5338]' : 'font-semibold' }}">
                    {{ $isWargaContext ? 'Ringkas' : 'Beranda' }}
                </span>
            </a>

            <!-- 2. PETA -->
            <a
                href="{{ $petaHref }}"
                @if ($isPeta) aria-current="page" @endif
                class="flex min-h-[46px] flex-col items-center justify-center gap-0.5 rounded-2xl py-1 transition-all duration-200 active:scale-95 {{ $isPeta ? 'text-[#0B5338]' : 'text-[#4B5563] hover:bg-[#F3FBF7] hover:text-[#0B5338]' }}"
            >
                <span class="flex h-7 w-10 items-center justify-center rounded-full transition-colors duration-200 {{ $isPeta ? 'bg-[#E8F5EF] text-[#0B5338]' : '' }}">
                    <svg class="h-[1.125rem] w-[1.125rem]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="{{ $isPeta ? '2.25' : '1.9' }}" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>
                </span>
                <span class="text-[0.64rem] leading-none {{ $isPeta ? 'font-bold text-[#0B5338]' : 'font-semibold' }}">Peta</span>
            </a>

            <!-- 3. BERKAS (Flush Clean Emerald Center Action Button — Zero Overlap with Perkecil!) -->
            <a
                href="{{ $berkasHref }}"
                @if ($isBerkas) aria-current="page" @endif
                aria-label="Cek Foto Berkas"
                class="flex min-h-[46px] flex-col items-center justify-center gap-0.5 rounded-2xl py-0.5 transition-all duration-200 active:scale-95"
            >
                <span class="flex h-9 w-10 items-center justify-center rounded-2xl bg-gradient-to-br from-[#0E6245] to-[#083E2A] text-white shadow-md shadow-[#0B5338]/28 ring-2 transition-transform duration-200 {{ $isBerkas ? 'ring-[#A7F3D0] scale-105' : 'ring-[#E8F5EF]' }}">
                    <svg class="h-[1.15rem] w-[1.15rem]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 7V5a2 2 0 0 1 2-2h2"/><path d="M17 3h2a2 2 0 0 1 2 2v2"/><path d="M21 17v2a2 2 0 0 1-2 2h-2"/><path d="M7 21H5a2 2 0 0 1-2-2v-2"/><circle cx="12" cy="12" r="2.2"/><path d="M7 12c1.2-2.4 3-3.6 5-3.6s3.8 1.2 5 3.6c-1.2 2.4-3 3.6-5 3.6s-3.8-1.2-5-3.6Z"/></svg>
                </span>
                <span class="text-[0.64rem] leading-none font-bold text-[#0B5338]">Berkas</span>
            </a>

            <!-- 4. LAYANAN (Clean Minimal Public-Service Desk / Concierge Outline Icon) -->
            <a
                href="{{ $layananHref }}"
                @if ($isLayanan) aria-current="page" @endif
                class="flex min-h-[46px] flex-col items-center justify-center gap-0.5 rounded-2xl py-1 transition-all duration-200 active:scale-95 {{ $isLayanan ? 'text-[#0B5338]' : 'text-[#4B5563] hover:bg-[#F3FBF7] hover:text-[#0B5338]' }}"
            >
                <span class="flex h-7 w-10 items-center justify-center rounded-full transition-colors duration-200 {{ $isLayanan ? 'bg-[#E8F5EF] text-[#0B5338]' : '' }}">
                    <svg class="h-[1.125rem] w-[1.125rem]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="{{ $isLayanan ? '2.25' : '1.9' }}" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="7.5" r="3"/><path d="M6.5 18.5c0-3 2.4-4.8 5.5-4.8s5.5 1.8 5.5 4.8"/><path d="M3.5 19.5h17"/><path d="M7.5 7.5a4.5 4.5 0 0 1 9 0v1.5"/></svg>
                </span>
                <span class="text-[0.64rem] leading-none {{ $isLayanan ? 'font-bold text-[#0B5338]' : 'font-semibold' }}">Layanan</span>
            </a>

            <!-- 5. AKUN / MENU -->
            <button
                type="button"
                @click="{{ $isMapsContext ? 'mobileMenuOpen = true' : 'moreSheetOpen = true' }}"
                aria-label="Buka akun dan menu lengkap"
                class="flex min-h-[46px] flex-col items-center justify-center gap-0.5 rounded-2xl py-1 transition-all duration-200 active:scale-95 {{ $isAkun ? 'text-[#0B5338]' : 'text-[#4B5563] hover:bg-[#F3FBF7] hover:text-[#0B5338]' }}"
            >
                <span class="flex h-7 w-10 items-center justify-center rounded-full transition-colors duration-200 {{ $isAkun ? 'bg-[#E8F5EF] text-[#0B5338]' : '' }}">
                    <svg class="h-[1.125rem] w-[1.125rem]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="{{ $isAkun ? '2.25' : '1.9' }}" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                </span>
                <span class="text-[0.64rem] leading-none {{ $isAkun ? 'font-bold text-[#0B5338]' : 'font-semibold' }}">Akun</span>
            </button>
        </div>
    </nav>

    <!-- B. MINIMIZED COMPACT FLOATING LIQUID-GLASS CAPSULE -->
    <div
        x-show="mobileNavMinimized"
        x-cloak
        x-transition:enter="transition ease-out duration-220"
        x-transition:enter-start="opacity-0 translate-y-3 scale-90"
        x-transition:enter-end="opacity-100 translate-y-0 scale-100"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100 translate-y-0 scale-100"
        x-transition:leave-end="opacity-0 translate-y-3 scale-90"
        class="flex justify-center"
    >
        <div class="sakpintu-dock-glass pointer-events-auto inline-flex items-center gap-1 rounded-full border border-[#DCE7E1]/95 p-1">
            <a
                href="{{ $isPeta ? $homeHref : $petaHref }}"
                class="inline-flex h-8 items-center gap-1.5 rounded-full bg-[#E8F5EF] px-3 text-[0.72rem] font-bold text-[#0B5338] transition-colors"
            >
                <span>{{ $activeLabel }}</span>
            </a>
            <a
                href="{{ $berkasHref }}"
                aria-label="Cek Berkas"
                class="inline-flex h-8 items-center gap-1 rounded-full bg-[#0B5338] px-3 text-[0.72rem] font-bold text-white shadow-xs transition-colors hover:bg-[#0E6245]"
            >
                <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 7V5a2 2 0 0 1 2-2h2"/><path d="M17 3h2a2 2 0 0 1 2 2v2"/><path d="M21 17v2a2 2 0 0 1-2 2h-2"/><path d="M7 21H5a2 2 0 0 1-2-2v-2"/><circle cx="12" cy="12" r="2"/></svg>
                <span>Berkas</span>
            </a>
            <button
                type="button"
                @click="toggleMobileNavDock(false)"
                aria-label="Tampilkan semua menu navigasi bawah"
                class="inline-flex h-8 items-center gap-1 rounded-full bg-white px-3 text-[0.72rem] font-bold text-[#111827] transition-colors hover:bg-[#F3FBF7] hover:text-[#0B5338]"
            >
                <span>Menu</span>
                <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="18 15 12 9 6 15"/></svg>
            </button>
        </div>
    </div>
</div>
