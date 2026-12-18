@extends('layouts.warga')

@section('title', 'Dashboard Warga - SAKPINTU')

@section('content')
    @php
        $totalMyTickets = $tickets->count();
        $inProcessCount = $tickets->whereIn('status', ['submitted', 'verified_cs', 'assigned_agency', 'in_progress'])->count();
        $resolvedCount = $tickets->where('status', 'resolved')->count();
        $cleanAvg = (int) round($offices->avg('clean_rate') ?? 86);
        $latestActiveTicket = $tickets->first(fn ($t) => in_array($t->status, ['submitted', 'verified_cs', 'assigned_agency', 'in_progress'], true));
        $userName = auth()->check() ? auth()->user()->name : 'Warga SAKPINTU';

        $totalOffices = max(1, $offices->count());
        $greenOffices = $offices->where('clean_rate', '>=', 90);
        $yellowOffices = $offices->whereBetween('clean_rate', [70, 89]);
        $redOffices = $offices->where('clean_rate', '<', 70);

        $greenPct = (int) round(($greenOffices->count() / $totalOffices) * 100);
        $yellowPct = (int) round(($yellowOffices->count() / $totalOffices) * 100);
        $redPct = max(0, 100 - $greenPct - $yellowPct);

        $greenExamples = $greenOffices->take(2)->pluck('name')->implode(', ') ?: 'MPP & Disdukcapil';
        $yellowExamples = $yellowOffices->take(2)->pluck('name')->implode(', ') ?: 'Polsek & Satpas';
        $redExamples = $redOffices->take(2)->pluck('name')->implode(', ') ?: 'Loket rawan pungli';
        $featuredOffice = $initialFeaturedOffice ?? (
            $offices->first(fn ($o) => $o->type === 'mpp' && str_contains(mb_strtolower($o->city), 'semarang'))
                ?? $offices->firstWhere('type', 'mpp')
                ?? $offices->first()
        );
        $resolvedUserCity = $userCity ?? 'Semarang';

        $mobileServices = [
            ['label' => 'SIM', 'service' => 'sim', 'href' => route('portal.warga.diagnose', ['q' => 'SIM'])],
            ['label' => 'Paspor', 'service' => 'paspor', 'href' => route('portal.warga.diagnose', ['q' => 'Paspor'])],
            ['label' => 'KTP', 'service' => 'ktp', 'href' => route('portal.warga.diagnose', ['q' => 'KTP'])],
            ['label' => 'SKCK', 'service' => 'skck', 'href' => route('portal.warga.diagnose', ['q' => 'SKCK'])],
            ['label' => 'NIB UMKM', 'service' => 'nib', 'href' => route('portal.warga.diagnose', ['q' => 'NIB UMKM'])],
        ];

        $quickShortcuts = [
            ['label' => 'Cek Syarat', 'icon' => 'compass', 'href' => route('portal.warga.diagnose'), 'accent' => false, 'guide' => null],
            ['label' => 'Cek Berkas', 'icon' => 'scan-eye', 'href' => route('portal.warga.inspector'), 'accent' => false, 'guide' => null],
            ['label' => 'Buat Surat', 'icon' => 'file-text', 'href' => route('portal.warga.studio'), 'accent' => false, 'guide' => null],
            ['label' => 'Peta Loket', 'icon' => 'map-pin', 'href' => route('portal.warga.maps'), 'accent' => false, 'guide' => null],
            ['label' => 'Dompet 3D', 'icon' => 'wallet', 'href' => route('portal.warga.dompet'), 'accent' => false, 'guide' => null],
            ['label' => 'Radar Pungli', 'icon' => 'shield-check', 'href' => route('portal.warga.radar'), 'accent' => false, 'guide' => null],
            ['label' => 'Lapor', 'icon' => 'shield-alert', 'href' => route('portal.warga.create'), 'accent' => true, 'guide' => 'portal-lapor-btn'],
        ];
    @endphp

    {{-- Floating Dismissible Toast for Auth Success (Zero Layout Shift) --}}
    @if (session('auth_success'))
        <div
            x-data="{ show: true }"
            x-init="setTimeout(() => show = false, 6000)"
            x-show="show"
            x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="opacity-100 translate-y-0"
            x-transition:leave-end="opacity-0 -translate-y-2"
            role="status"
            aria-live="polite"
            class="fixed top-4 right-4 z-50 flex max-w-md items-center gap-3 rounded-2xl border border-[#18755A]/25 bg-white px-4 py-3 shadow-[0_10px_25px_-5px_rgba(22,27,24,0.14)]"
        >
            <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-[#E8F3EE] text-[#0F4C3A]">
                <i data-lucide="check" class="h-4 w-4"></i>
            </span>
            <p class="text-[13px] font-medium leading-snug text-[#161B18]">
                {{ session('auth_success') }}
            </p>
            <button
                type="button"
                @click="show = false"
                aria-label="Tutup notifikasi"
                class="ml-1 flex h-7 w-7 shrink-0 items-center justify-center rounded-lg text-[#59635E] transition-colors hover:bg-[#F6F7F5] hover:text-[#161B18]"
            >
                <i data-lucide="x" class="h-3.5 w-3.5"></i>
            </button>
        </div>
    @endif

    {{-- =====================================================================
         MOBILE ANDROID-APP EXPERIENCE (< lg / < 1024px)
    ===================================================================== --}}
    <div
        x-data="{
            slide: 0,
            touchStartX: 0,
            touchDeltaX: 0,
            autoTimer: null,
            slides: [
                {
                    title: 'Layanan Publik Kini Lebih Dekat!',
                    subtitle: 'Akses syarat, tarif resmi, dan peta loket bebas pungli.',
                    cta: 'Cek Syarat',
                    href: '{{ route('portal.warga.diagnose') }}',
                    image: '{{ asset('images/sakpintu/portal-warga-citizen.webp') }}',
                    alt: 'Warga SAKPINTU menyapa',
                    isCutout: true
                },
                {
                    title: 'Cek Tarif Resmi & Radar Pungli',
                    subtitle: 'Pantau skor kebersihan {{ $offices->count() }} instansi di sekitarmu.',
                    cta: 'Buka Radar',
                    href: '{{ route('portal.warga.radar') }}',
                    image: '{{ asset('images/sakpintu/portal-warga-woman.jpg') }}',
                    alt: 'Warga perempuan SAKPINTU mengecek layanan di ponsel',
                    isCutout: false
                },
                {
                    title: 'Laporkan Pungli Secara Aman',
                    subtitle: 'Identitas pelapor disamarkan & progres tiket terpantau live.',
                    cta: 'Buat Laporan',
                    href: '{{ route('portal.warga.create') }}',
                    image: '{{ asset('images/sakpintu/portal-warga-couple.jpg') }}',
                    alt: 'Warga SAKPINTU bersama mendukung layanan bebas pungli',
                    isCutout: false
                }
            ],
            init() {
                this.startAuto();
            },
            startAuto() {
                clearInterval(this.autoTimer);
                this.autoTimer = setInterval(() => {
                    this.nextSlide();
                }, 5500);
            },
            nextSlide() {
                this.slide = (this.slide + 1) % this.slides.length;
            },
            prevSlide() {
                this.slide = (this.slide - 1 + this.slides.length) % this.slides.length;
            },
            goTo(idx) {
                this.slide = idx;
                this.startAuto();
            },
            onTouchStart(e) {
                this.touchStartX = e.touches[0].clientX;
                this.touchDeltaX = 0;
                clearInterval(this.autoTimer);
            },
            onTouchMove(e) {
                this.touchDeltaX = e.touches[0].clientX - this.touchStartX;
            },
            onTouchEnd() {
                if (this.touchDeltaX < -42) {
                    this.nextSlide();
                } else if (this.touchDeltaX > 42) {
                    this.prevSlide();
                }
                this.touchDeltaX = 0;
                this.startAuto();
            }
        }"
        class="mx-auto w-full max-w-2xl space-y-4 px-4 pt-3 pb-28 sm:px-6 lg:hidden"
    >
        {{-- Mode Lansia Active Banner (Mobile) --}}
        <div
            x-show="modeLansia || fontScale !== 100"
            x-cloak
            class="flex items-center justify-between gap-2 rounded-2xl bg-[#0F4C3A] px-4 py-3 text-white"
        >
            <p class="text-xs font-medium">
                <strong>Mode Lansia</strong> · Teks <span x-text="fontScale + '%'"></span>
            </p>
            <button type="button" @click="lansiaModalOpen = true" class="shrink-0 rounded-lg bg-white/15 px-2.5 py-1 text-[11px] font-semibold">
                Atur
            </button>
        </div>

        {{-- 1. Native App Search Bar --}}
        <form data-tour-step="search" action="{{ route('portal.warga.diagnose') }}" method="GET">
            <div class="flex items-center gap-2 rounded-2xl border border-black/[0.08] bg-white p-1.5 shadow-[0_2px_10px_rgba(0,0,0,0.03)]">
                <input
                    type="text"
                    name="q"
                    placeholder="Cari instansi, layanan, atau lokasi..."
                    class="w-full border-0 bg-transparent pl-3 text-[0.86rem] text-[#111827] placeholder:text-[#9CA3AF] focus:outline-none"
                >
                <button
                    type="submit"
                    aria-label="Cari layanan"
                    class="btn-gov flex h-[40px] w-[40px] shrink-0 items-center justify-center !rounded-xl !p-0"
                >
                    <i data-lucide="search" class="h-[16px] w-[16px] text-white"></i>
                </button>
            </div>
        </form>

        {{-- 2. 5 Vibrant 3D Bento Squircle Shortcuts (SIM, Paspor, KTP, SKCK, NIB UMKM) --}}
        <section data-tour-step="tools" aria-label="Layanan Populer">
            <div class="grid grid-cols-5 gap-1.5">
                @foreach ($mobileServices as $ms)
                    <a href="{{ $ms['href'] }}" class="group flex flex-col items-center gap-1.5 text-center transition-transform active:scale-95">
                        <x-peta.service-icon :type="$ms['service']" size="md" class="!h-[48px] !w-[48px] !rounded-[16px] shadow-[0_4px_12px_rgba(11,83,56,0.10)]" />
                        <span class="text-[11px] leading-tight font-semibold text-[#161B18]">{{ $ms['label'] }}</span>
                    </a>
                @endforeach
            </div>
        </section>

        {{-- 3. Swipeable Interactive Green App Banner Carousel (Fixed-Pixel Visuals so Font Scaling Never Distorts Images) --}}
        <section data-tour-step="banner" aria-label="Sorotan Layanan">
            <div
                @touchstart.passive="onTouchStart($event)"
                @touchmove.passive="onTouchMove($event)"
                @touchend.passive="onTouchEnd()"
                class="warga-hero-banner-bg relative overflow-hidden rounded-2xl text-white shadow-[0_10px_26px_-8px_rgba(15,76,58,0.36)] touch-pan-y select-none"
            >
                <div
                    class="flex transform-gpu will-change-transform transition-transform duration-300 ease-[cubic-bezier(0.22,1,0.36,1)]"
                    :style="`transform: translate3d(-${slide * 100}%, 0, 0)`"
                >
                    <template x-for="(s, idx) in slides" :key="idx">
                        <div class="w-full shrink-0 px-4 pt-4">
                            <div class="grid grid-cols-12 items-end gap-2">
                                <div class="z-10 col-span-7 space-y-1.5 pb-4">
                                    <h2 class="text-[1.05rem] leading-snug font-bold tracking-tight text-white" x-text="s.title"></h2>
                                    <p class="text-[0.76rem] leading-relaxed text-white/85" x-text="s.subtitle"></p>
                                    <div class="pt-1.5">
                                        <a
                                            :href="s.href"
                                            class="inline-flex items-center gap-1.5 rounded-full bg-white px-3.5 py-1.5 text-[0.75rem] font-bold text-[#0F4C3A] shadow-sm transition-transform active:scale-95"
                                        >
                                            <span x-text="s.cta"></span>
                                            <i data-lucide="chevron-right" class="h-[14px] w-[14px]"></i>
                                        </a>
                                    </div>
                                </div>

                                {{-- Fixed Pixel Visual Stage (Immune to Mode Lansia Font Scaling) --}}
                                <div class="relative col-span-5 flex h-[142px] items-end justify-center self-end">
                                    <template x-if="s.isCutout">
                                        <div class="relative flex h-[142px] w-full items-end justify-center">
                                            <div aria-hidden="true" class="absolute inset-x-[2px] bottom-0 h-[120px] rounded-t-full border-x border-t border-white/50 bg-[#E7F0EA]"></div>
                                            <img
                                                :src="s.image"
                                                :alt="s.alt"
                                                width="636"
                                                height="766"
                                                class="relative z-10 h-[138px] w-auto select-none object-contain object-bottom drop-shadow-md"
                                            >
                                        </div>
                                    </template>
                                    <template x-if="!s.isCutout">
                                        <div class="relative h-[128px] w-full overflow-hidden rounded-t-full border-x border-t border-white/55 bg-[#E7F0EA] shadow-inner">
                                            <img
                                                :src="s.image"
                                                :alt="s.alt"
                                                loading="lazy"
                                                decoding="async"
                                                class="h-full w-full select-none object-cover object-top"
                                            >
                                        </div>
                                    </template>
                                </div>
                            </div>
                        </div>
                    </template>
                </div>
            </div>

            {{-- Interactive Carousel Controls (Dots + Prev/Next) --}}
            <div class="mt-2.5 flex items-center justify-center gap-2">
                <button
                    type="button"
                    @click="prevSlide(); startAuto()"
                    aria-label="Slide sebelumnya"
                    class="flex h-[24px] w-[24px] items-center justify-center rounded-full bg-white text-[#4B5563] shadow-2xs ring-1 ring-black/[0.06] active:scale-95"
                >
                    <svg class="h-[12px] w-[12px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"/></svg>
                </button>
                <div class="flex items-center gap-1.5">
                    <template x-for="(s, idx) in slides" :key="idx">
                        <button
                            type="button"
                            @click="goTo(idx)"
                            :aria-label="'Slide ' + (idx + 1)"
                            :class="slide === idx ? 'w-5 bg-[#006636]' : 'w-1.5 bg-[#D1D5DB]'"
                            class="h-1.5 rounded-full transition-all duration-200"
                        ></button>
                    </template>
                </div>
                <button
                    type="button"
                    @click="nextSlide(); startAuto()"
                    aria-label="Slide berikutnya"
                    class="flex h-[24px] w-[24px] items-center justify-center rounded-full bg-white text-[#4B5563] shadow-2xs ring-1 ring-black/[0.06] active:scale-95"
                >
                    <svg class="h-[12px] w-[12px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"/></svg>
                </button>
            </div>
        </section>

        {{-- 4. Instansi Terpantau / Terdekat (Foto Asli + Adaptif Kota/GPS Akun) --}}
        @if ($featuredOffice)
            <section
                data-tour-step="map"
                aria-label="Instansi Terpantau"
                x-data="wargaNearestOffice(@js($featuredOffice), @js($resolvedUserCity))"
                class="space-y-2.5"
            >
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <div class="flex min-w-0 items-center gap-2">
                        <h3 class="text-[0.95rem] font-bold text-[#111827] sm:text-base">Instansi Terdekat</h3>
                        <button
                            type="button"
                            @click="detectGps(false)"
                            :title="gpsStatus === 'loading' ? 'Mendeteksi lokasi terdekat...' : 'Perbarui lokasi GPS'"
                            class="inline-flex max-w-[165px] items-center gap-1 rounded-full border border-[#007E44]/20 bg-[#EDF7F2] px-2.5 py-0.5 text-[11px] font-semibold text-[#006636] transition-transform duration-150 active:scale-95"
                        >
                            <i data-lucide="map-pin" class="h-3 w-3 shrink-0" :class="gpsStatus === 'loading' ? 'animate-pulse' : ''"></i>
                            <span class="truncate" x-text="locationBadge"></span>
                        </button>
                    </div>
                    <a href="{{ route('portal.warga.maps') }}" class="inline-flex shrink-0 items-center gap-1 text-[0.78rem] font-semibold text-[#006636] transition-opacity hover:opacity-80">
                        <span>Lihat Semua</span>
                        <span aria-hidden="true">&rarr;</span>
                    </a>
                </div>

                {{-- Office Card with Real Photo --}}
                <a
                    :href="office.maps_url || '{{ route('portal.warga.maps') }}'"
                    class="group flex items-center gap-3.5 rounded-2xl border border-black/[0.06] bg-white p-3 shadow-[0_2px_10px_rgba(0,0,0,0.03)] transition-all duration-200 ease-out hover:border-[#007E44]/25 hover:shadow-[0_6px_18px_rgba(15,76,58,0.08)] active:scale-[0.985] sm:p-3.5"
                >
                    <div class="relative h-20 w-20 shrink-0 overflow-hidden rounded-xl border border-black/[0.06] bg-[#E8F3EE] sm:h-24 sm:w-24">
                        <img
                            :src="office.photo_url"
                            :alt="office.name"
                            width="96"
                            height="96"
                            loading="eager"
                            decoding="async"
                            class="h-full w-full transform-gpu object-cover transition-transform duration-300 ease-out group-hover:scale-105"
                        >
                        <span
                            class="absolute bottom-1 left-1 rounded-md bg-black/65 px-1.5 py-0.5 text-[9px] font-bold uppercase tracking-wider text-white backdrop-blur-[2px]"
                            x-text="office.type_label || 'MPP'"
                        ></span>
                    </div>
                    <div class="min-w-0 flex-1 space-y-1">
                        <p class="line-clamp-2 text-[0.86rem] leading-snug font-bold text-[#111827] sm:text-[0.94rem]" x-text="office.name">
                            {{ $featuredOffice['name'] ?? $featuredOffice->name ?? '' }}
                        </p>
                        <p class="truncate text-[0.72rem] text-[#6B7280] sm:text-[0.78rem]" x-text="office.address || office.city">
                            {{ ($featuredOffice['address'] ?? $featuredOffice->address ?? '') ?: ($featuredOffice['city'] ?? $featuredOffice->city ?? '') }}
                        </p>
                        <div class="flex flex-wrap items-center gap-1.5 pt-0.5">
                            <span class="font-mono-num rounded-full bg-[#EDF7F2] px-2 py-0.5 text-[10.5px] font-bold text-[#006636]">
                                <span x-text="office.clean_rate"></span>% Bersih
                            </span>
                            <span class="rounded-full bg-[#E8F3EE] px-2 py-0.5 text-[10.5px] font-semibold text-[#0F4C3A]">
                                Buka
                            </span>
                            <template x-if="distanceLabel">
                                <span class="font-mono-num rounded-full bg-[#F3F4F6] px-2 py-0.5 text-[10.5px] font-semibold text-[#374151]" x-text="distanceLabel"></span>
                            </template>
                        </div>
                    </div>
                    <i data-lucide="chevron-right" class="h-4 w-4 shrink-0 text-[#9CA3AF] transition-transform duration-200 group-hover:translate-x-0.5"></i>
                </a>

                {{-- Route Action Strip --}}
                <a
                    :href="office.maps_url || '{{ route('portal.warga.maps') }}'"
                    class="flex items-center justify-between gap-3 rounded-2xl border border-black/[0.06] bg-white px-3.5 py-3 shadow-[0_2px_10px_rgba(0,0,0,0.03)] transition-all duration-200 ease-out hover:border-[#007E44]/25 active:scale-[0.985]"
                >
                    <div class="flex min-w-0 items-center gap-3">
                        <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-[#EDF7F2] text-[#006636]">
                            <i data-lucide="map-pin" class="h-4 w-4"></i>
                        </span>
                        <div class="min-w-0">
                            <p class="text-[0.82rem] font-bold text-[#111827] sm:text-[0.86rem]">Ikuti rute menuju lokasi</p>
                            <p class="truncate text-[0.72rem] text-[#6B7280]">
                                <span x-text="office.city"></span> &middot; {{ $offices->count() }} instansi terpantau di Peta Loket
                            </p>
                        </div>
                    </div>
                    <span class="btn-gov flex h-8 w-8 shrink-0 items-center justify-center !rounded-full !p-0">
                        <i data-lucide="arrow-right" class="h-4 w-4 text-white"></i>
                    </span>
                </a>
            </section>
        @endif

        {{-- 5. Quick Actions Grid (Buat Laporan & Tiket + Titip Urus Lansia) --}}
        <section data-tour-step="report" aria-label="Aksi Cepat Warga" class="grid grid-cols-2 gap-2.5">
            <a
                href="{{ route('portal.warga.create') }}"
                class="flex items-center gap-2.5 rounded-2xl border border-black/[0.06] bg-white p-3.5 shadow-[0_2px_10px_rgba(0,0,0,0.03)]"
            >
                <span class="btn-gov flex h-9 w-9 shrink-0 items-center justify-center !rounded-xl !p-0">
                    <i data-lucide="plus" class="h-4 w-4 text-white"></i>
                </span>
                <div class="min-w-0">
                    <p class="text-[0.8rem] font-bold text-[#111827]">Buat Laporan</p>
                    <p class="truncate text-[0.68rem] text-[#6B7280]">{{ $totalMyTickets }} tiket Anda</p>
                </div>
            </a>

            <a
                href="{{ route('family.show', ['token' => 'demo-lansia-mpp']) }}"
                class="flex items-center gap-2.5 rounded-2xl border border-black/[0.06] bg-white p-3.5 shadow-[0_2px_10px_rgba(0,0,0,0.03)]"
            >
                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-[#EDF7F2] text-[#006636]">
                    <i data-lucide="heart-handshake" class="h-4 w-4"></i>
                </span>
                <div class="min-w-0">
                    <p class="text-[0.8rem] font-bold text-[#111827]">Titip Lansia</p>
                    <p class="truncate text-[0.68rem] text-[#6B7280]">Jawa · Sunda · ID</p>
                </div>
            </a>
        </section>
    </div>

    {{-- =====================================================================
         DESKTOP PORTAL OVERVIEW (>= lg / >= 1024px)
    ===================================================================== --}}
    <div class="mx-auto hidden w-full max-w-[1280px] space-y-6 px-4 py-6 sm:px-6 lg:block lg:px-8">
        {{-- Mode Lansia Active Banner --}}
        <div
            x-show="modeLansia"
            x-cloak
            class="flex flex-wrap items-center justify-between gap-3 rounded-2xl bg-[#0F4C3A] px-5 py-3.5 text-white"
        >
            <div class="flex items-center gap-3">
                <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-[#D9F99D] text-sm font-bold text-[#1A2E05]">Aa</span>
                <p class="text-sm font-medium sm:text-base">
                    <strong>Mode Lansia Aktif:</strong> Ukuran teks diperbesar &amp; garis batas kartu diperjelas agar lebih mudah dibaca.
                </p>
            </div>
            <button
                type="button"
                @click="toggleLansia(false)"
                class="rounded-lg bg-white/15 px-3.5 py-1.5 text-xs font-semibold transition-colors hover:bg-white/25"
            >
                Matikan Mode Lansia
            </button>
        </div>

        {{-- BAND 1: HERO BANNER (DEEP FOREST GREEN + SAGE ARCH OFFICER) --}}
        <section class="warga-hero-banner-bg relative overflow-hidden rounded-2xl text-white shadow-[0_10px_30px_-10px_rgba(15,76,58,0.28)]">
            <div class="grid grid-cols-1 items-center gap-6 px-6 pt-7 pb-0 sm:px-8 lg:min-h-[238px] lg:grid-cols-12 lg:py-0">
                {{-- Left Content --}}
                <div class="z-10 lg:col-span-6 lg:py-8">
                    <h2 class="text-2xl font-bold leading-tight tracking-[-0.02em] text-white sm:text-[32px]">
                        Halo, {{ $userName }}.
                    </h2>
                    <p class="lansia-scale-text mt-2.5 max-w-[46ch] text-[14.5px] leading-relaxed text-white/85">
                        Semua panduan syarat, tarif resmi negara, dan pelacakan tiket laporan pungli dalam satu pintu.
                    </p>

                    <div class="mt-5 flex flex-wrap items-center gap-3">
                        @if ($latestActiveTicket)
                            <a
                                href="{{ route('portal.warga.tickets', ['kode' => $latestActiveTicket->ticket_code]) }}"
                                class="lansia-btn inline-flex items-center gap-2 rounded-xl bg-gradient-to-r from-white to-[#E6F4EE] px-4 py-2.5 text-[13.5px] font-semibold text-[#0A3629] shadow-sm transition-all hover:from-[#F2F8F5] hover:to-[#D5ECE1]"
                            >
                                <span>Lacak {{ $latestActiveTicket->ticket_code }}</span>
                                <span aria-hidden="true">&rarr;</span>
                            </a>
                        @else
                            <a
                                href="{{ route('portal.warga.diagnose') }}"
                                class="lansia-btn inline-flex items-center gap-2 rounded-xl bg-gradient-to-r from-white to-[#E6F4EE] px-4 py-2.5 text-[13.5px] font-semibold text-[#0A3629] shadow-sm transition-all hover:from-[#F2F8F5] hover:to-[#D5ECE1]"
                            >
                                <span>Cek Syarat</span>
                                <span aria-hidden="true">&rarr;</span>
                            </a>
                        @endif

                        <a
                            href="{{ route('portal.warga.inspector') }}"
                            class="lansia-btn inline-flex items-center gap-2 rounded-xl border border-white/25 bg-gradient-to-r from-white/15 to-[#D9F99D]/15 px-4 py-2.5 text-[13.5px] font-medium text-white backdrop-blur-sm transition-all hover:from-white/25 hover:to-[#D9F99D]/25"
                        >
                            <i data-lucide="scan-eye" class="h-4 w-4"></i>
                            <span>Cek Berkas</span>
                        </a>
                    </div>
                </div>

                {{-- Right Content: Radar Pungli Badge + Light-Sage Arch Officer --}}
                <div class="relative flex flex-col items-center justify-end gap-4 self-end sm:flex-row sm:items-end lg:col-span-6 lg:gap-5">
                    {{-- Dark Glass Badge: RADAR PUNGLI KOTA --}}
                    <div class="z-10 min-w-[205px] rounded-2xl border border-white/15 bg-[#07261C]/75 px-4 py-3.5 backdrop-blur-md sm:mb-6">
                        <p class="text-[10.5px] font-semibold uppercase tracking-wider text-white/65">
                            Radar Pungli Kota
                        </p>
                        <div class="mt-1 flex items-center gap-2">
                            <span class="tabular-nums text-2xl font-bold text-white">{{ $cleanAvg }}%</span>
                            <span class="rounded-full bg-[#D9F99D] px-2 py-0.5 text-[11px] font-bold text-[#1A2E05]">
                                Bebas Pungli
                            </span>
                        </div>
                        <p class="mt-1 text-[11.5px] text-white/80">
                            e-KTP &amp; KK resmi Rp 0
                        </p>
                    </div>

                    {{-- Warm Light-Sage Arch Backdrop + Compressed WebP Citizen --}}
                    <div class="relative flex h-[248px] w-[224px] shrink-0 items-end justify-center sm:w-[248px]">
                        <div
                            aria-hidden="true"
                            class="absolute inset-x-3 bottom-0 h-[212px] rounded-t-full border-x border-t border-white/60 bg-[#E7F0EA] shadow-inner"
                        ></div>
                        <img
                            src="{{ asset('images/sakpintu/portal-warga-citizen.webp') }}"
                            alt="Warga tersenyum menyapa menggunakan layanan SAKPINTU"
                            width="636"
                            height="766"
                            decoding="async"
                            class="relative z-10 h-[246px] w-auto select-none object-contain object-bottom drop-shadow-md"
                        >
                    </div>
                </div>
            </div>
        </section>

        {{-- BAND 1B: 7 QUICK SHORTCUTS (Mobile/Tablet or when Desktop Sidebar is Collapsed) --}}
        <section
            aria-label="Layanan Cepat Warga"
            data-ai-guide="portal-services-grid"
            :class="sidebarCollapsed ? 'lg:block' : 'lg:hidden'"
            class="warga-collapsed-shortcuts rounded-2xl border border-[#E6EAE7] bg-white p-4 shadow-[0_1px_2px_rgba(15,76,58,0.04)] lg:hidden"
        >
            <div data-tour-step="search" class="grid grid-cols-4 gap-2 sm:grid-cols-7 sm:gap-3">
                @foreach ($quickShortcuts as $sc)
                    <a
                        href="{{ $sc['href'] }}"
                        @if ($sc['guide']) data-ai-guide="{{ $sc['guide'] }}" @endif
                        class="group flex flex-col items-center gap-2 rounded-xl px-2 py-2.5 text-center transition-colors {{ $sc['accent'] ? 'hover:bg-red-50/70' : 'hover:bg-[#E8F3EE]/70' }}"
                    >
                        <span class="flex h-11 w-11 items-center justify-center rounded-xl border transition-transform duration-150 group-hover:-translate-y-0.5 {{ $sc['accent'] ? 'border-red-200 bg-red-50 text-[#DC2626]' : 'border-[#0F4C3A]/12 bg-[#F2F8F5] text-[#0F4C3A]' }}">
                            <i data-lucide="{{ $sc['icon'] }}" class="h-[18px] w-[18px]"></i>
                        </span>
                        <span class="text-[0.72rem] leading-tight font-semibold {{ $sc['accent'] ? 'text-[#DC2626]' : 'text-[#161B18]' }}">
                            {{ $sc['label'] }}
                        </span>
                    </a>
                @endforeach
            </div>
        </section>

        {{-- BAND 2: 4-COLUMN METRIC STRIP (NO DUPLICATE 86% METRIC) --}}
        <section aria-label="Ringkasan Metrik Layanan" class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
            @if ($totalMyTickets > 0)
                <a href="{{ route('portal.warga.tickets') }}" class="lansia-card rounded-2xl border border-[#E6EAE7] bg-white p-4 shadow-[0_1px_2px_rgba(15,76,58,0.04),0_4px_14px_rgba(15,76,58,0.03)] transition-colors hover:border-[#18755A]/40">
                    <p class="text-xs font-medium text-[#59635E]">Tiket Laporan</p>
                    <p class="lansia-scale-title tabular-nums mt-1 text-[17px] font-bold leading-snug text-[#161B18]">
                        {{ $totalMyTickets }} Tiket Aktif
                    </p>
                    <p class="mt-1.5 text-xs font-semibold text-[#135D47]">
                        {{ $resolvedCount }} selesai ditangani
                    </p>
                </a>

                <a href="{{ route('portal.warga.tickets') }}" class="lansia-card rounded-2xl border border-[#E6EAE7] bg-white p-4 shadow-[0_1px_2px_rgba(15,76,58,0.04),0_4px_14px_rgba(15,76,58,0.03)] transition-colors hover:border-amber-400/50">
                    <p class="text-xs font-medium text-[#59635E]">Proses Investigasi</p>
                    <p class="lansia-scale-title tabular-nums mt-1 text-[17px] font-bold leading-snug text-[#161B18]">
                        {{ $inProcessCount }} Diproses
                    </p>
                    <p class="mt-1.5 text-xs font-semibold text-[#C25E00]">
                        Pantau progres 5 tahap
                    </p>
                </a>
            @else
                <a href="{{ route('portal.warga.maps') }}" class="lansia-card rounded-2xl border border-[#E6EAE7] bg-white p-4 shadow-[0_1px_2px_rgba(15,76,58,0.04),0_4px_14px_rgba(15,76,58,0.03)] transition-colors hover:border-[#18755A]/40">
                    <p class="text-xs font-medium text-[#59635E]">Loket Terdekat</p>
                    <p class="lansia-scale-title mt-1 text-[17px] font-bold leading-snug text-[#161B18]">
                        {{ $offices->first()?->name ?? 'Disdukcapil Terdekat' }}
                    </p>
                    <p class="tabular-nums mt-1.5 text-xs font-semibold text-[#135D47]">
                        ~15 Menit &middot; Lancar
                    </p>
                </a>

                <a href="{{ route('portal.warga.studio') }}" class="lansia-card rounded-2xl border border-[#E6EAE7] bg-white p-4 shadow-[0_1px_2px_rgba(15,76,58,0.04),0_4px_14px_rgba(15,76,58,0.03)] transition-colors hover:border-[#18755A]/40">
                    <p class="text-xs font-medium text-[#59635E]">Dokumen Siap Cetak</p>
                    <p class="lansia-scale-title tabular-nums mt-1 text-[17px] font-bold leading-snug text-[#161B18]">
                        4 Draf A4
                    </p>
                    <p class="mt-1.5 text-xs font-semibold text-[#135D47]">
                        Gratis Rp 0 &middot; Siap Cetak
                    </p>
                </a>
            @endif

            <a href="{{ route('portal.warga.inspector') }}" class="lansia-card rounded-2xl border border-[#E6EAE7] bg-white p-4 shadow-[0_1px_2px_rgba(15,76,58,0.04),0_4px_14px_rgba(15,76,58,0.03)] transition-colors hover:border-[#18755A]/40">
                <p class="text-xs font-medium text-[#59635E]">Cek Foto Berkas</p>
                <p class="lansia-scale-title tabular-nums mt-1 text-[17px] font-bold leading-snug text-[#161B18]">
                    Kompres &le; 200 KB
                </p>
                <p class="mt-1.5 text-xs font-semibold text-[#C25E00]">
                    100% Lokal di Perangkat
                </p>
            </a>

            <a href="{{ route('portal.warga.radar') }}" class="lansia-card rounded-2xl border border-[#E6EAE7] bg-white p-4 shadow-[0_1px_2px_rgba(15,76,58,0.04),0_4px_14px_rgba(15,76,58,0.03)] transition-colors hover:border-[#18755A]/40">
                <p class="text-xs font-medium text-[#59635E]">Estimasi Biaya Resmi</p>
                <p class="lansia-scale-title tabular-nums mt-1 text-[17px] font-bold leading-snug text-[#0F4C3A]">
                    Rp 0 (Gratis)
                </p>
                <p class="mt-1.5 text-xs font-semibold text-[#135D47]">
                    e-KTP, KK &amp; Akta &middot; Bebas Pungli
                </p>
            </a>
        </section>

        {{-- BAND 3: MAIN 2-COLUMN CONTENT GRID (60% LEFT / 40% RIGHT) --}}
        <section class="grid grid-cols-1 items-stretch gap-5 lg:grid-cols-12">
            {{-- LEFT CARD (7 COLS ~60%): Riwayat & Pelacakan Tiket (Clean Empty State Only) --}}
            <div class="lansia-card flex flex-col rounded-2xl border border-[#E6EAE7] bg-white p-5 shadow-[0_1px_2px_rgba(15,76,58,0.04),0_4px_14px_rgba(15,76,58,0.03)] sm:p-6 lg:col-span-7">
                <div class="mb-4 flex items-start justify-between gap-3">
                    <div>
                        <h3 class="lansia-scale-title text-[17px] font-bold text-[#161B18]">
                            Riwayat &amp; Pelacakan Tiket
                        </h3>
                        <p class="lansia-scale-text mt-0.5 text-xs text-[#59635E]">
                            Aktivitas laporan pungli &amp; pengaduan terbaru Anda
                        </p>
                    </div>
                    @if ($totalMyTickets > 0)
                        <a
                            href="{{ route('portal.warga.tickets') }}"
                            data-ai-guide="portal-pantau-tiket"
                            class="inline-flex items-center gap-1 rounded-[0.625rem] border border-[#007E44]/20 bg-gradient-to-b from-[#F2FBF6] to-[#E2F5EB] px-3 py-1.5 text-xs font-semibold text-[#006636] transition-all hover:from-[#E5F7ED] hover:to-[#D0EEDF]"
                        >
                            <span>Pantau Semua</span>
                            <i data-lucide="chevron-right" class="h-3.5 w-3.5"></i>
                        </a>
                    @endif
                </div>

                @if ($totalMyTickets > 0)
                    <ul class="flex-1 space-y-2.5">
                        @foreach ($tickets->take(5) as $t)
                            @php
                                $isResolved = $t->status === 'resolved';
                                $badgeClass = $isResolved
                                    ? 'bg-[#E8F3EE] text-[#0F4C3A]'
                                    : 'bg-amber-50 text-amber-800';
                            @endphp
                            <li>
                                <a
                                    href="{{ route('portal.warga.tickets', ['kode' => $t->ticket_code]) }}"
                                    class="flex items-center justify-between gap-3 rounded-xl border border-[#E6EAE7] bg-[#F6F7F5]/60 px-4 py-3 transition-colors hover:border-[#18755A]/40 hover:bg-[#F2F8F5]"
                                >
                                    <div class="flex min-w-0 items-center gap-3">
                                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl {{ $isResolved ? 'bg-[#E8F3EE] text-[#0F4C3A]' : 'border border-[#E6EAE7] bg-white text-[#59635E]' }}">
                                            <i data-lucide="ticket" class="h-4 w-4"></i>
                                        </span>
                                        <div class="min-w-0">
                                            <p class="truncate text-[13px] font-bold text-[#161B18]">{{ $t->office_name }}</p>
                                            <p class="tabular-nums text-[11px] text-[#59635E]">{{ $t->ticket_code }} &middot; {{ $t->city }}</p>
                                        </div>
                                    </div>
                                    <div class="flex shrink-0 items-center gap-2.5">
                                        <span class="hidden rounded-full px-2.5 py-0.5 text-[11px] font-semibold sm:inline-flex {{ $badgeClass }}">
                                            {{ $t->status_label }}
                                        </span>
                                        <span class="tabular-nums text-xs font-semibold {{ $t->pungli_delta > 0 ? 'text-[#DC2626]' : 'text-[#0F4C3A]' }}">
                                            {{ $t->pungli_delta > 0 ? '+Rp ' . number_format($t->pungli_delta, 0, ',', '.') : 'Rp 0' }}
                                        </span>
                                    </div>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                @else
                    {{-- Clean, Spacious Empty State (Titip Urus Lansia moved OUT!) --}}
                    <div class="flex min-h-[250px] flex-1 flex-col items-center justify-center rounded-2xl border border-dashed border-[#D3DBD6] bg-[#F6F7F5]/55 px-6 py-10 text-center">
                        <div class="mb-3.5 flex h-12 w-12 items-center justify-center rounded-2xl bg-[#E8F3EE] text-[#0F4C3A]">
                            <i data-lucide="shield-check" class="h-5 w-5"></i>
                        </div>
                        <h4 class="text-[15.5px] font-bold text-[#161B18]">
                            Belum ada tiket laporan
                        </h4>
                        <p class="lansia-scale-text mt-1.5 max-w-[38ch] text-[13px] leading-relaxed text-[#59635E]">
                            Jika menemukan pungli atau kendala loket, laporkan secara resmi &amp; pantau progresnya di sini.
                        </p>
                        <a
                            href="{{ route('portal.warga.create') }}"
                            data-ai-guide="portal-lapor-btn"
                            class="btn-gov lansia-btn mt-5 px-4 py-2.5 text-[13px] font-semibold"
                        >
                            <span>Buat Laporan Baru</span>
                        </a>
                    </div>
                @endif
            </div>

            {{-- RIGHT CARD (5 COLS ~40%): Dompet Ajaib 3D --}}
            <div
                x-data="{
                    activeCard: 'ktp',
                    cards: {
                        ktp: {
                            title: 'e-KTP Hilang / Rusak',
                            fee: 'Rp 0 (Gratis UU Adminduk)',
                            eta: '~15–30 menit di MPP',
                            req: 'Bawa STPLK Polsek &amp; fotokopi KK. Tidak perlu surat pengantar RT/RW.',
                            url: '{{ route('portal.warga.diagnose', ['q' => 'KTP hilang']) }}'
                        },
                        sim: {
                            title: 'Penggantian SIM C Hilang',
                            fee: 'Rp 75.000 (PNBP Resmi)',
                            eta: '~45 menit di Satpas',
                            req: 'Bawa e-KTP, STPLK asli, surat sehat &amp; tes psikologi (tanpa ujian ulang).',
                            url: '{{ route('portal.warga.diagnose', ['q' => 'SIM C hilang']) }}'
                        },
                        stnk: {
                            title: 'Duplikat STNK Hilang',
                            fee: 'Rp 100.000 (PNBP Motor)',
                            eta: '~50 menit di Samsat',
                            req: 'Bawa kendaraan untuk cek fisik gratis, BPKB asli, STPLK, &amp; e-KTP.',
                            url: '{{ route('portal.warga.diagnose', ['q' => 'STNK hilang']) }}'
                        }
                    }
                }"
                class="lansia-card flex flex-col justify-between rounded-2xl border border-[#E6EAE7] bg-white p-5 shadow-[0_1px_2px_rgba(15,76,58,0.04),0_4px_14px_rgba(15,76,58,0.03)] sm:p-6 lg:col-span-5"
            >
                <div>
                    <div class="mb-4 flex items-start justify-between gap-3">
                        <div>
                            <h3 class="lansia-scale-title text-[17px] font-bold text-[#161B18]">
                                Dompet Ajaib 3D
                            </h3>
                            <p class="lansia-scale-text mt-0.5 text-xs text-[#59635E]">
                                Klik kartu untuk cek syarat &amp; tarif resmi
                            </p>
                        </div>
                        <a
                            href="{{ route('portal.warga.dompet') }}"
                            class="btn-gov shrink-0 px-3 py-1.5 text-xs font-semibold"
                        >
                            <span>Buka 3D</span>
                            <span aria-hidden="true">&rarr;</span>
                        </a>
                    </div>

                    {{-- Interactive Dark Green Wallet Card --}}
                    <div class="warga-wallet-card-bg rounded-2xl p-4 text-white shadow-sm sm:p-5">
                        <div class="flex items-center justify-between text-[10.5px] font-semibold uppercase tracking-wider text-white/75">
                            <span>Dompet Warga</span>
                            <span class="tracking-widest">SAKPINTU</span>
                        </div>

                        <div class="mt-4 flex items-center gap-2" role="tablist" aria-label="Pilih dokumen dompet">
                            <button
                                type="button"
                                role="tab"
                                :aria-selected="activeCard === 'ktp' ? 'true' : 'false'"
                                @click="activeCard = 'ktp'"
                                :class="activeCard === 'ktp' ? 'bg-gradient-to-r from-[#D9F99D] to-[#BEF264] text-[#1A2E05] font-bold shadow-xs' : 'bg-white/15 text-white hover:bg-white/25 font-semibold'"
                                class="rounded-lg px-3 py-1.5 text-xs transition-all"
                            >
                                e-KTP
                            </button>
                            <button
                                type="button"
                                role="tab"
                                :aria-selected="activeCard === 'sim' ? 'true' : 'false'"
                                @click="activeCard = 'sim'"
                                :class="activeCard === 'sim' ? 'bg-gradient-to-r from-[#D9F99D] to-[#BEF264] text-[#1A2E05] font-bold shadow-xs' : 'bg-white/15 text-white hover:bg-white/25 font-semibold'"
                                class="rounded-lg px-3 py-1.5 text-xs transition-all"
                            >
                                SIM C
                            </button>
                            <button
                                type="button"
                                role="tab"
                                :aria-selected="activeCard === 'stnk' ? 'true' : 'false'"
                                @click="activeCard = 'stnk'"
                                :class="activeCard === 'stnk' ? 'bg-gradient-to-r from-[#D9F99D] to-[#BEF264] text-[#1A2E05] font-bold shadow-xs' : 'bg-white/15 text-white hover:bg-white/25 font-semibold'"
                                class="rounded-lg px-3 py-1.5 text-xs transition-all"
                            >
                                STNK
                            </button>
                        </div>

                        <div class="mt-5 flex items-center justify-between gap-2 border-t border-white/15 pt-3 text-xs">
                            <span class="truncate font-medium text-white/80">{{ $userName }}</span>
                            <span class="tabular-nums text-right font-semibold text-[#D9F99D]" x-text="cards[activeCard].fee"></span>
                        </div>
                    </div>

                    {{-- Dynamic Requirement Box Underneath --}}
                    <div class="mt-4 rounded-xl border border-[#E6EAE7] bg-[#F6F7F5] p-4">
                        <div class="flex items-start justify-between gap-2">
                            <h4 class="text-sm font-bold text-[#161B18]" x-text="cards[activeCard].title"></h4>
                            <span class="tabular-nums shrink-0 text-[11.5px] font-semibold text-[#135D47]" x-text="cards[activeCard].eta"></span>
                        </div>
                        <p class="lansia-scale-text mt-1.5 text-xs leading-relaxed text-[#59635E]" x-html="cards[activeCard].req"></p>
                        <a
                            :href="cards[activeCard].url"
                            class="mt-3 inline-flex items-center gap-1 text-xs font-semibold text-[#0F4C3A] transition-colors hover:text-[#18755A]"
                        >
                            <span>Lihat langkah lengkap</span>
                            <span aria-hidden="true">&rsaquo;</span>
                        </a>
                    </div>
                </div>
            </div>
        </section>

        {{-- BAND 4: BOTTOM 3-COLUMN FEATURE ROW (EQUAL-HEIGHT CARDS) --}}
        <section aria-label="Fitur Tambahan & Edukasi" class="grid grid-cols-1 gap-5 md:grid-cols-3">
            {{-- Card 1: Titip Urus Lansia (Dedicated Standalone Card!) --}}
            <div class="lansia-card flex flex-col justify-between rounded-2xl border border-[#E6EAE7] bg-white p-5 shadow-[0_1px_2px_rgba(15,76,58,0.04),0_4px_14px_rgba(15,76,58,0.03)]">
                <div>
                    <div class="flex items-start justify-between gap-3">
                        <span class="btn-gov !h-10 !w-10 shrink-0 !rounded-xl !p-0 !text-[#D9F99D]">
                            <i data-lucide="heart-handshake" class="h-5 w-5"></i>
                        </span>
                        <span class="btn-gov !rounded-full px-2.5 py-1 text-[10.5px] font-semibold tracking-wide">
                            Jawa &middot; Sunda &middot; ID
                        </span>
                    </div>

                    <h3 class="lansia-scale-title mt-3.5 text-[15.5px] font-bold text-[#161B18]">
                        Titip Urus Lansia
                    </h3>
                    <p class="lansia-scale-text mt-1.5 text-xs leading-relaxed text-[#59635E]">
                        Kirim panduan huruf besar &amp; suara bahasa daerah ke HP orang tua tanpa perlu login.
                    </p>
                </div>

                <a
                    href="{{ route('family.show', ['token' => 'demo-lansia-mpp']) }}"
                    class="btn-gov lansia-btn mt-4 w-fit px-3.5 py-2 text-xs font-semibold"
                >
                    <span>Buka Mode Lansia</span>
                    <span aria-hidden="true">&rarr;</span>
                </a>
            </div>

            {{-- Card 2: Radar Pungli · Sebaran Zona --}}
            <div
                x-data="{
                    hoveredZone: null,
                    zones: {
                        green: { label: 'Zona Hijau (90–100%)', count: {{ $greenOffices->count() }}, examples: @js($greenExamples) },
                        yellow: { label: 'Zona Waspada (70–89%)', count: {{ $yellowOffices->count() }}, examples: @js($yellowExamples) },
                        red: { label: 'Zona Merah/Hitam (<70%)', count: {{ $redOffices->count() }}, examples: @js($redExamples) }
                    }
                }"
                class="lansia-card flex flex-col justify-between rounded-2xl border border-[#E6EAE7] bg-white p-5 shadow-[0_1px_2px_rgba(15,76,58,0.04),0_4px_14px_rgba(15,76,58,0.03)]"
            >
                <div>
                    <div class="flex items-start justify-between gap-2">
                        <div>
                            <h3 class="lansia-scale-title text-[15.5px] font-bold text-[#161B18]">
                                Radar Pungli &middot; Sebaran Zona
                            </h3>
                            <p class="mt-0.5 text-xs text-[#59635E]">
                                {{ $offices->count() }} instansi layanan publik terpantau
                            </p>
                        </div>
                        <a
                            href="{{ route('portal.warga.radar') }}"
                            class="btn-gov shrink-0 px-3 py-1.5 text-xs font-semibold"
                        >
                            Lihat Peta &rarr;
                        </a>
                    </div>

                    <div class="mt-5 flex h-3 w-full gap-0.5 overflow-hidden rounded-full bg-[#F6F7F5]">
                        @if ($greenPct > 0)
                            <button
                                type="button"
                                @mouseenter="hoveredZone = 'green'"
                                @mouseleave="hoveredZone = null"
                                @focus="hoveredZone = 'green'"
                                @blur="hoveredZone = null"
                                aria-label="Zona Hijau {{ $greenPct }}%"
                                class="h-full rounded-l-full bg-gradient-to-b from-[#007E44] to-[#006636] transition-opacity hover:opacity-85"
                                style="width: {{ $greenPct }}%"
                            ></button>
                        @endif
                        @if ($yellowPct > 0)
                            <button
                                type="button"
                                @mouseenter="hoveredZone = 'yellow'"
                                @mouseleave="hoveredZone = null"
                                @focus="hoveredZone = 'yellow'"
                                @blur="hoveredZone = null"
                                aria-label="Zona Waspada {{ $yellowPct }}%"
                                class="h-full bg-[#F59E0B] transition-opacity hover:opacity-85"
                                style="width: {{ $yellowPct }}%"
                            ></button>
                        @endif
                        @if ($redPct > 0)
                            <button
                                type="button"
                                @mouseenter="hoveredZone = 'red'"
                                @mouseleave="hoveredZone = null"
                                @focus="hoveredZone = 'red'"
                                @blur="hoveredZone = null"
                                aria-label="Zona Merah/Hitam {{ $redPct }}%"
                                class="h-full rounded-r-full bg-[#DC2626] transition-opacity hover:opacity-85"
                                style="width: {{ $redPct }}%"
                            ></button>
                        @endif
                    </div>

                    <div
                        x-show="hoveredZone"
                        x-cloak
                        class="mt-2.5 rounded-xl border border-[#E6EAE7] bg-[#F6F7F5] px-3 py-2 text-[11.5px] text-[#161B18]"
                    >
                        <p class="font-bold" x-text="hoveredZone ? zones[hoveredZone].label + ' · ' + zones[hoveredZone].count + ' instansi' : ''"></p>
                        <p class="truncate text-[#59635E]" x-text="hoveredZone ? 'Contoh: ' + zones[hoveredZone].examples : ''"></p>
                    </div>
                </div>

                <div class="tabular-nums mt-4 flex flex-wrap items-center gap-x-4 gap-y-1.5 text-[11.5px] text-[#59635E]">
                    <span class="inline-flex items-center gap-1.5">
                        <span class="h-2 w-2 rounded-full bg-gradient-to-b from-[#007E44] to-[#006636]"></span>
                        Hijau Bersih <strong class="text-[#161B18]">{{ $greenPct }}%</strong>
                    </span>
                    <span class="inline-flex items-center gap-1.5">
                        <span class="h-2 w-2 rounded-full bg-[#F59E0B]"></span>
                        Waspada <strong class="text-[#161B18]">{{ $yellowPct }}%</strong>
                    </span>
                    <span class="inline-flex items-center gap-1.5">
                        <span class="h-2 w-2 rounded-full bg-[#DC2626]"></span>
                        Merah/Hitam <strong class="text-[#161B18]">{{ $redPct }}%</strong>
                    </span>
                </div>
            </div>

            {{-- Card 3: Pusat Edukasi · Hak Tarif Resmi --}}
            <div class="lansia-card flex flex-col justify-between rounded-2xl border border-[#E6EAE7] bg-white p-5 shadow-[0_1px_2px_rgba(15,76,58,0.04),0_4px_14px_rgba(15,76,58,0.03)]">
                <div>
                    <h3 class="lansia-scale-title text-[15.5px] font-bold text-[#161B18]">
                        Pusat Edukasi &middot; Hak Tarif Resmi
                    </h3>
                    <p class="lansia-scale-text mt-2 text-xs leading-relaxed text-[#59635E]">
                        Pengurusan e-KTP &amp; KK hilang gratis Rp 0 (UU 24/2013). Pelajari 13 panduan layanan &amp; simulasi loket sebelum berangkat.
                    </p>
                </div>

                <a
                    href="{{ route('portal.warga.edukasi') }}"
                    class="btn-gov lansia-btn mt-4 w-fit px-3.5 py-2 text-xs font-semibold"
                >
                    <span>Buka Pusat Edukasi</span>
                    <span aria-hidden="true">&rarr;</span>
                </a>
            </div>
        </section>
    </div>
@endsection

@push('scripts')
    <script type="application/json" id="warga-offices-json">@json($officeCards ?? [])</script>
    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('wargaNearestOffice', (initialOffice, fallbackCity) => ({
                offices: [],
                office: initialOffice || {},
                city: fallbackCity || 'Semarang',
                distanceKm: null,
                gpsStatus: 'idle',

                get locationBadge() {
                    if (this.gpsStatus === 'loading') return 'Mendeteksi...';
                    if (this.distanceKm !== null) {
                        return `${this.office.city || this.city} · ${this.distanceLabel}`;
                    }
                    return this.office.city || this.city;
                },

                get distanceLabel() {
                    if (this.distanceKm === null || Number.isNaN(this.distanceKm)) return '';
                    return this.distanceKm < 1
                        ? `${Math.max(100, Math.round(this.distanceKm * 1000))} m`
                        : `${this.distanceKm.toFixed(1).replace('.', ',')} km`;
                },

                init() {
                    try {
                        const raw = document.getElementById('warga-offices-json')?.textContent;
                        if (raw) this.offices = JSON.parse(raw);
                    } catch (_) {
                        this.offices = [];
                    }

                    // 1. Instant match from cached GPS coords or saved city
                    try {
                        localStorage.removeItem('sakpintu_manual_city');
                        const savedCoords = JSON.parse(localStorage.getItem('sakpintu_user_coords') || 'null');
                        if (savedCoords && typeof savedCoords.lat === 'number' && typeof savedCoords.lng === 'number') {
                            this.pickByCoords(savedCoords.lat, savedCoords.lng);
                        } else {
                            const savedCity = localStorage.getItem('sakpintu_user_city');
                            if (savedCity) this.pickByCity(savedCity);
                        }
                    } catch (_) {}

                    // 2. Always auto-detect fresh location automatically
                    this.detectGps(true);
                },

                haversineKm(lat1, lng1, lat2, lng2) {
                    const toRad = (d) => (d * Math.PI) / 180;
                    const R = 6371;
                    const dLat = toRad(lat2 - lat1);
                    const dLng = toRad(lng2 - lng1);
                    const a = Math.sin(dLat / 2) ** 2 +
                        Math.cos(toRad(lat1)) * Math.cos(toRad(lat2)) * Math.sin(dLng / 2) ** 2;
                    return R * 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));
                },

                pickByCoords(lat, lng) {
                    if (!this.offices.length) return;
                    let best = null;
                    let bestDist = Infinity;
                    for (const item of this.offices) {
                        if (!item.lat || !item.lng) continue;
                        const d = this.haversineKm(lat, lng, item.lat, item.lng);
                        // Slight preference for active offices
                        const score = item.is_active === false ? d + 50 : d;
                        if (score < bestDist) {
                            bestDist = score;
                            best = { item, dist: d };
                        }
                    }
                    if (best) {
                        this.office = best.item;
                        this.city = best.item.city;
                        this.distanceKm = best.dist;
                        this.persistCity(best.item.city);
                    }
                },

                pickByCity(cityName) {
                    if (!this.offices.length || !cityName) return;
                    const needle = cityName.toLowerCase();
                    const match =
                        this.offices.find((o) => o.is_active && o.type === 'mpp' && (o.city || '').toLowerCase().includes(needle)) ||
                        this.offices.find((o) => o.is_active && (o.city || '').toLowerCase().includes(needle)) ||
                        this.offices.find((o) => (o.city || '').toLowerCase().includes(needle));
                    if (match) {
                        this.office = match;
                        this.city = match.city;
                        this.distanceKm = null;
                        this.persistCity(match.city);
                    }
                },

                persistCity(cityName) {
                    try {
                        localStorage.setItem('sakpintu_user_city', cityName);
                        document.cookie = `sakpintu_user_city=${encodeURIComponent(cityName)}; path=/; max-age=2592000; SameSite=Lax`;
                    } catch (_) {}
                },

                detectGps(silent = false) {
                    if (!navigator.geolocation) return;
                    if (!silent) this.gpsStatus = 'loading';
                    navigator.geolocation.getCurrentPosition(
                        (pos) => {
                            const lat = pos.coords.latitude;
                            const lng = pos.coords.longitude;
                            try {
                                localStorage.setItem('sakpintu_user_coords', JSON.stringify({ lat, lng, ts: Date.now() }));
                            } catch (_) {}
                            this.pickByCoords(lat, lng);
                            this.gpsStatus = 'ready';
                        },
                        () => {
                            this.gpsStatus = 'idle';
                        },
                        { enableHighAccuracy: true, timeout: 6000, maximumAge: 60000 }
                    );
                },
            }));
        });
    </script>
@endpush
