@props([
    'context' => 'app', // 'app' | 'maps' | 'warga'
])

@php
    $isMapsContext = $context === 'maps';
    $isWargaContext = $context === 'warga';

    $isHome = $isWargaContext ? request()->routeIs('portal.warga') : request()->routeIs('home');
    $isSimulasi = $isWargaContext ? request()->routeIs('portal.warga.dompet') : request()->routeIs('dompet.ajaib');
    $isPeta = $isWargaContext ? request()->routeIs('portal.warga.maps') : request()->routeIs('maps');
    $isLayanan = $isWargaContext
        ? request()->routeIs('portal.warga.diagnose', 'portal.warga.inspector', 'portal.warga.studio', 'portal.warga.radar', 'portal.warga.create')
        : request()->routeIs('diagnose', 'inspector', 'studio', 'radar');
    $isRightTab = $isWargaContext
        ? request()->routeIs('portal.warga.tickets')
        : request()->routeIs('edukasi.*');

    $homeHref = $isWargaContext ? route('portal.warga') : route('home');
    $simulasiHref = $isWargaContext ? route('portal.warga.dompet') : route('dompet.ajaib');
    $petaHref = $isWargaContext ? route('portal.warga.maps') : route('maps');
    $rightHref = $isWargaContext ? route('portal.warga.tickets') : route('edukasi.index');
@endphp

<div
    x-data="{
        dockHidden: false,
        lastScrollY: 0,
        onWinScroll() {
            const y = window.scrollY || 0;
            const scrollingDown = y > this.lastScrollY + 10;
            const scrollingUp = y < this.lastScrollY - 8;
            if (scrollingDown && y > 80) {
                this.dockHidden = true;
            } else if (scrollingUp || y < 40) {
                this.dockHidden = false;
            }
            this.lastScrollY = Math.max(0, y);
        }
    }"
    @scroll.window.passive="onWinScroll()"
    @if ($isMapsContext)
        x-show="!navPanelOpen"
    @endif
    class="no-print pointer-events-none fixed inset-x-0 bottom-0 {{ $isMapsContext ? 'z-[600]' : 'z-50' }} px-3 pb-[max(0.65rem,env(safe-area-inset-bottom))] lg:hidden"
>
    <nav
        aria-label="Navigasi utama mobile SAKPINTU"
        :class="dockHidden ? 'translate-y-[130%] opacity-0 pointer-events-none' : 'translate-y-0 opacity-100 pointer-events-auto'"
        class="sakpintu-dock-glass relative mx-auto max-w-md rounded-[24px] border border-[#DCE7E1]/95 px-1.5 pt-2 pb-1.5 transition-all duration-250 ease-out"
    >
        <div class="grid grid-cols-5 items-end">
            {{-- 1. BERANDA --}}
            <a
                href="{{ $homeHref }}"
                @if ($isHome) aria-current="page" @endif
                class="flex min-h-[46px] flex-col items-center justify-center gap-0.5 rounded-2xl py-1 transition-all duration-200 active:scale-95 {{ $isHome ? 'text-[#0B5338]' : 'text-[#4B5563] hover:bg-[#F3FBF7] hover:text-[#0B5338]' }}"
            >
                <span class="flex h-7 w-10 items-center justify-center rounded-full transition-colors duration-200 {{ $isHome ? 'bg-[#E8F5EF] text-[#0B5338]' : '' }}">
                    <svg class="h-[1.125rem] w-[1.125rem]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="{{ $isHome ? '2.25' : '1.9' }}" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
                </span>
                <span class="text-[0.64rem] leading-none {{ $isHome ? 'font-bold text-[#0B5338]' : 'font-semibold' }}">Beranda</span>
            </a>

            {{-- 2. SIMULASI ALUR --}}
            <a
                href="{{ $simulasiHref }}"
                @if ($isSimulasi) aria-current="page" @endif
                class="flex min-h-[46px] flex-col items-center justify-center gap-0.5 rounded-2xl py-1 transition-all duration-200 active:scale-95 {{ $isSimulasi ? 'text-[#0B5338]' : 'text-[#4B5563] hover:bg-[#F3FBF7] hover:text-[#0B5338]' }}"
            >
                <span class="flex h-7 w-10 items-center justify-center rounded-full transition-colors duration-200 {{ $isSimulasi ? 'bg-[#E8F5EF] text-[#0B5338]' : '' }}">
                    <svg class="h-[1.125rem] w-[1.125rem]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="{{ $isSimulasi ? '2.25' : '1.9' }}" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M19 7V4a1 1 0 0 0-1-1H5a2 2 0 0 0 0 4h15a1 1 0 0 1 1 1v4h-3a2 2 0 0 0 0 4h3a1 1 0 0 0 1-1v-2a1 1 0 0 0-1-1"/><path d="M3 5v14a2 2 0 0 0 2 2h15a1 1 0 0 0 1-1v-4"/></svg>
                </span>
                <span class="text-[0.64rem] leading-none {{ $isSimulasi ? 'font-bold text-[#0B5338]' : 'font-semibold' }}">Simulasi</span>
            </a>

            {{-- 3. PETA (CENTER HIGHLIGHTED FLAGSHIP FEATURE) --}}
            <a
                href="{{ $petaHref }}"
                @if ($isPeta) aria-current="page" @endif
                aria-label="Peta Loket Layanan Publik"
                class="flex min-h-[48px] flex-col items-center justify-center gap-1 rounded-2xl pb-0.5 transition-all duration-200 active:scale-95"
            >
                <span class="-mt-5 flex h-12 w-12 items-center justify-center rounded-full bg-gradient-to-br from-[#0F764F] to-[#083E2A] text-white shadow-[0_8px_20px_-4px_rgba(11,83,56,0.48)] ring-4 transition-transform duration-200 {{ $isPeta ? 'ring-[#BBF7D0] scale-105' : 'ring-white' }}">
                    <svg class="h-[1.3rem] w-[1.3rem]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>
                </span>
                <span class="text-[0.66rem] leading-none font-bold text-[#0B5338]">Peta</span>
            </a>

            {{-- 4. LAYANAN (Opens Sheet containing Cek Berkas, Diagnosa, Surat A4, Radar Pungli, etc.) --}}
            <button
                type="button"
                @click="{{ $isMapsContext ? 'mobileMenuOpen = true' : 'moreSheetOpen = true' }}"
                aria-label="Buka menu layanan lengkap"
                class="flex min-h-[46px] flex-col items-center justify-center gap-0.5 rounded-2xl py-1 transition-all duration-200 active:scale-95 {{ $isLayanan ? 'text-[#0B5338]' : 'text-[#4B5563] hover:bg-[#F3FBF7] hover:text-[#0B5338]' }}"
            >
                <span class="flex h-7 w-10 items-center justify-center rounded-full transition-colors duration-200 {{ $isLayanan ? 'bg-[#E8F5EF] text-[#0B5338]' : '' }}">
                    <svg class="h-[1.125rem] w-[1.125rem]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="{{ $isLayanan ? '2.25' : '1.9' }}" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect width="7" height="7" x="3" y="3" rx="1.5"/><rect width="7" height="7" x="14" y="3" rx="1.5"/><rect width="7" height="7" x="14" y="14" rx="1.5"/><rect width="7" height="7" x="3" y="14" rx="1.5"/></svg>
                </span>
                <span class="text-[0.64rem] leading-none {{ $isLayanan ? 'font-bold text-[#0B5338]' : 'font-semibold' }}">Layanan</span>
            </button>

            {{-- 5. EDUKASI (Public) or TIKET (Portal Warga with proper Ticket Icon) --}}
            <a
                href="{{ $rightHref }}"
                @if ($isRightTab) aria-current="page" @endif
                class="flex min-h-[46px] flex-col items-center justify-center gap-0.5 rounded-2xl py-1 transition-all duration-200 active:scale-95 {{ $isRightTab ? 'text-[#0B5338]' : 'text-[#4B5563] hover:bg-[#F3FBF7] hover:text-[#0B5338]' }}"
            >
                <span class="flex h-7 w-10 items-center justify-center rounded-full transition-colors duration-200 {{ $isRightTab ? 'bg-[#E8F5EF] text-[#0B5338]' : '' }}">
                    @if ($isWargaContext)
                        <svg class="h-[1.125rem] w-[1.125rem]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="{{ $isRightTab ? '2.25' : '1.9' }}" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 9a3 3 0 0 1 0 6v2a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-2a3 3 0 0 1 0-6V7a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2Z"/><path d="M13 5v2"/><path d="M13 17v2"/><path d="M13 11v2"/></svg>
                    @else
                        <svg class="h-[1.125rem] w-[1.125rem]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="{{ $isRightTab ? '2.25' : '1.9' }}" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/></svg>
                    @endif
                </span>
                <span class="text-[0.64rem] leading-none {{ $isRightTab ? 'font-bold text-[#0B5338]' : 'font-semibold' }}">
                    {{ $isWargaContext ? 'Tiket' : 'Edukasi' }}
                </span>
            </a>
        </div>
    </nav>
</div>
