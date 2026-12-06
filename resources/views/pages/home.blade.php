@extends('layouts.app')

@section('title', 'SAKPINTU — Satu Pintu Kesiapan Layanan Publik')

@section('content')
    <!-- 1. HERO SECTION (Zero Text Bloat, Animated Brush & Floating Cards) -->
    <section class="relative overflow-x-clip bg-paper pt-6 pb-10 sm:pt-12 sm:pb-16 lg:pt-16 lg:pb-20">
        <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 items-center gap-10 lg:grid-cols-12 lg:gap-10">
                <!-- Left Column -->
                <div class="relative lg:col-span-6 animate-fade-up">
                    <div class="inline-flex items-center gap-2 text-[0.7rem] font-semibold tracking-[0.08em] text-[#111827] uppercase sm:text-[0.74rem]">
                        <span>SIAPKAN URUSAN</span>
                        <span class="inline-flex items-center gap-1.5 rounded-md bg-[#E6F4EC] px-2.5 py-1 text-[0.68rem] font-bold tracking-[0.06em] text-[#005A30]">
                            <i data-lucide="shield-check" class="h-3.5 w-3.5"></i>
                            BEBAS PUNGLI
                        </span>
                    </div>

                    <h1 class="mt-4 text-[clamp(1.9rem,1.25rem+2.9vw,3.35rem)] leading-[1.08] font-semibold tracking-[-0.03em] text-[#111827]">
                        Urus layanan publik lebih cepat dan
                        <span class="relative inline-block">
                            <span class="relative z-10">bebas pungli</span>
                            <svg class="pointer-events-none absolute -bottom-1 left-0 -z-0 h-3 w-full sm:-bottom-1.5 sm:h-3.5" viewBox="0 0 280 18" fill="none" preserveAspectRatio="none" aria-hidden="true">
                                <path class="animate-draw-stroke" d="M3 12.5C68 5.5 194 4 277 10.5" stroke="#1D70B8" stroke-width="8" stroke-linecap="round" />
                            </svg>
                        </span>
                    </h1>

                    <!-- Search Form -->
                    <form action="{{ route('diagnose') }}" method="GET" class="mt-6 max-w-xl animate-fade-up delay-75">
                        <div class="flex flex-col gap-2 rounded-2xl border border-black/12 bg-white p-1.5 shadow-[0_10px_28px_-14px_rgba(17,24,39,0.14)] transition-all focus-within:border-[#00703C] focus-within:ring-2 focus-within:ring-[#00703C]/15 sm:flex-row sm:items-center">
                            <div class="flex flex-1 items-center gap-2.5 px-3" data-ai-guide="home-search-input">
                                <i data-lucide="search" class="h-4 w-4 shrink-0 text-[#94A3B8]"></i>
                                <input
                                    type="text"
                                    name="q"
                                    required
                                    placeholder="Cari urusan: KTP, SIM, Paspor..."
                                    class="w-full appearance-none border-0 bg-transparent py-2 text-[16px] text-[#111827] placeholder:text-[#94A3B8] focus:outline-none focus:ring-0 sm:text-[0.9rem]"
                                >
                            </div>
                            <button type="submit" data-ai-guide="home-search-submit" class="btn-lime shrink-0 px-5 py-2.5 text-[0.875rem]">
                                Diagnosa
                                <i data-lucide="chevron-right" class="h-4 w-4"></i>
                            </button>
                        </div>
                    </form>

                    <!-- Quick Scenarios Chips -->
                    <div class="mt-3.5 flex flex-wrap items-center gap-1.5 text-[0.75rem] animate-fade-up delay-150">
                        @auth
                            <a
                                href="{{ auth()->user()->isStaff() ? route('admin.portal') : route('portal.warga') }}"
                                class="inline-flex items-center gap-1.5 rounded-full border border-[#111827] bg-[#111827] px-3 py-1 font-bold text-white transition-all hover:-translate-y-0.5 hover:bg-[#00703C] hover:border-[#00703C]"
                            >
                                <i data-lucide="layout-dashboard" class="h-3.5 w-3.5"></i>
                                Dashboard {{ \Illuminate\Support\Str::words(auth()->user()->name, 1, '') }}
                            </a>
                        @endauth
                        <a
                            href="{{ route('dompet.ajaib') }}"
                            data-ai-guide="home-btn-dompet"
                            class="inline-flex items-center gap-1.5 rounded-full border border-[#00703C] bg-[#00703C] px-3 py-1 font-bold text-white transition-all hover:-translate-y-0.5 hover:bg-[#005A30]"
                        >
                            <i data-lucide="wallet" class="h-3.5 w-3.5"></i>
                            Coba Dompet Ajaib 3D
                        </a>
                        @php
                            $scenarios = [
                                ['label' => 'Bikin SIM', 'q' => 'Buat SIM C baru'],
                                ['label' => 'Paspor & SKCK', 'q' => 'Bikin Paspor baru dan SKCK untuk beasiswa'],
                                ['label' => 'NIB UMKM', 'q' => 'Daftar NIB UMKM gratis lewat OSS'],
                            ];
                        @endphp
                        @foreach ($scenarios as $sc)
                            <a
                                href="{{ route('diagnose', ['q' => $sc['q']]) }}"
                                class="rounded-full border border-black/10 bg-white px-3 py-1 font-medium text-[#111827] transition-all hover:-translate-y-0.5 hover:border-[#111827] hover:bg-[#E6F4EC] hover:text-[#005A30]"
                            >
                                {{ $sc['label'] }}
                            </a>
                        @endforeach
                    </div>

                    <!-- Instant 4-Tile Bento Quick Launch (Visible on BOTH Mobile & Desktop so user sees all tools in 2 seconds!) -->
                    <div class="mt-6 grid grid-cols-2 gap-2.5 sm:grid-cols-4 lg:grid-cols-2 animate-fade-up delay-225">
                        <a href="{{ route('maps') }}" data-ai-guide="home-card-peta" class="card-spring group flex items-center gap-2.5 rounded-2xl border border-black/[0.08] bg-white p-3">
                            <x-bento-icon name="map-pin" size="sm" />
                            <div class="min-w-0">
                                <p class="truncate text-[0.82rem] font-bold text-[#111827]">Peta Instansi</p>
                                <p class="truncate text-[0.68rem] text-[#6B7280]">GPS &amp; 4 warna</p>
                            </div>
                        </a>

                        <a href="{{ route('inspector') }}" data-ai-guide="home-card-berkas" class="card-spring group flex items-center gap-2.5 rounded-2xl border border-black/[0.08] bg-white p-3">
                            <x-bento-icon name="scan-eye" size="sm" />
                            <div class="min-w-0">
                                <p class="truncate text-[0.82rem] font-bold text-[#111827]">Cek Berkas</p>
                                <p class="truncate text-[0.68rem] text-[#6B7280]">Kompres ≤200KB</p>
                            </div>
                        </a>

                        <a href="{{ route('studio') }}" data-ai-guide="home-card-surat" class="card-spring group flex items-center gap-2.5 rounded-2xl border border-black/[0.08] bg-white p-3">
                            <x-bento-icon name="file-text" size="sm" />
                            <div class="min-w-0">
                                <p class="truncate text-[0.82rem] font-bold text-[#111827]">Surat A4</p>
                                <p class="truncate text-[0.68rem] text-[#6B7280]">Cetak PDF gratis</p>
                            </div>
                        </a>

                        <a href="{{ route('radar') }}" data-ai-guide="home-card-radar" class="card-spring group flex items-center gap-2.5 rounded-2xl border border-black/[0.08] bg-white p-3">
                            <x-bento-icon name="shield-alert" size="sm" />
                            <div class="min-w-0">
                                <p class="truncate text-[0.82rem] font-bold text-[#111827]">Radar Pungli</p>
                                <p class="truncate text-[0.68rem] text-[#6B7280]">Cek &amp; lapor tarif</p>
                            </div>
                        </a>
                    </div>
                </div>

                <!-- Right Column: Editorial Photo + Animated Squiggle + Floating KPI Cards -->
                <div class="relative hidden sm:block lg:col-span-6 lg:pl-6 animate-fade-up delay-150">
                    <svg class="pointer-events-none absolute -top-5 -right-2 z-20 h-16 w-20 text-[#00703C]" viewBox="0 0 104 88" fill="none" aria-hidden="true">
                        <path class="animate-draw-stroke" d="M12 18L36 6L28 38L62 18L48 56L84 36L72 74L98 62" stroke="currentColor" stroke-width="5.5" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>

                    <div class="relative mx-auto max-w-[29rem] lg:ml-auto lg:mr-0">
                        <div class="overflow-hidden rounded-3xl bg-[#F3F2F1] shadow-[0_24px_56px_-22px_rgba(17,24,39,0.24)]">
                            <img
                                src="{{ asset('images/hero-citizen.jpg') }}"
                                alt="Warga menyiapkan dokumen layanan publik melalui SAKPINTU"
                                class="block aspect-[1/1] w-full object-cover object-center transition-transform duration-700 hover:scale-[1.03]"
                            >
                        </div>

                        <!-- Gently Floating Stat Card 1 -->
                        <div class="card-float animate-float-slow absolute right-4 bottom-24 z-20 flex items-center gap-3 px-4 py-3">
                            <x-bento-icon name="shield-check" size="sm" />
                            <div class="min-w-0 pr-1">
                                <p class="text-[0.7rem] leading-tight font-medium text-[#6B7280]">Bebas<br>pungli</p>
                            </div>
                            <p class="font-mono-num text-[1.35rem] font-semibold tracking-[-0.03em] text-[#111827]">
                                {{ $stats['clean_rate'] }}%
                            </p>
                        </div>

                        <!-- Gently Floating Stat Card 2 -->
                        <div class="card-float animate-float-delayed absolute right-4 bottom-4 z-20 flex items-center gap-3 px-4 py-3">
                            <x-bento-icon name="clock" size="sm" />
                            <div class="min-w-0 pr-1">
                                <p class="text-[0.7rem] leading-tight font-medium text-[#6B7280]">Rata<br>loket</p>
                            </div>
                            <p class="font-mono-num text-[1.35rem] font-semibold tracking-[-0.03em] text-[#111827]">
                                ~{{ $stats['avg_wait'] }}<span class="ml-0.5 text-[0.8rem] font-medium text-[#6B7280]">m</span>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 2. COMPACT TRUST & AGENCY STRIP -->
    <section data-reveal class="hidden border-y border-black/[0.05] bg-paper py-6 sm:block">
        <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
            <div class="flex flex-wrap items-center justify-between gap-6 text-[#6B7280]/80">
                @php
                    $agencies = [
                        ['icon' => 'landmark', 'name' => 'dukcapil'],
                        ['icon' => 'shield', 'name' => 'polri · skck'],
                        ['icon' => 'globe', 'name' => 'imigrasi'],
                        ['icon' => 'car', 'name' => 'korlantas'],
                        ['icon' => 'briefcase', 'name' => 'oss · bkpm'],
                        ['icon' => 'scale', 'name' => 'ombudsman'],
                    ];
                @endphp
                @foreach ($agencies as $ag)
                    <div class="flex items-center gap-2 select-none transition-colors hover:text-[#111827]">
                        <i data-lucide="{{ $ag['icon'] }}" class="h-4 w-4 stroke-[1.8]"></i>
                        <span class="text-[0.9rem] font-bold tracking-[-0.02em]">{{ $ag['name'] }}</span>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- 3. INTERACTIVE FEATURE PREVIEW (Desktop & Tablet, Ultra-Short Copy) -->
    <section
        data-reveal
        x-data="{
            activeTab: 'peta',
            tabs: {
                peta: {
                    label: 'Peta & Radar',
                    heading: 'Cari lokasi terdekat + warna radar pungli',
                    desc: 'Ketik tujuan seperti buat SIM — rute 3 tahap & pin Hijau–Hitam langsung tampil.',
                    cta: 'Buka Peta',
                    href: '{{ route('maps') }}',
                    badge: 'GPS Live',
                    kpi1Label: 'Bebas Pungli',
                    kpi1Val: '{{ $stats['clean_rate'] }}%',
                    kpi2Label: 'Kota Aktif',
                    kpi2Val: '5 Kota',
                    kpi3Label: 'Level Pin',
                    kpi3Val: '4 Warna',
                    kpi4Label: 'Rute',
                    kpi4Val: 'OSRM',
                    tooltip: 'Hijau–Hitam'
                },
                diagnosa: {
                    label: 'Diagnosa',
                    heading: 'Urutan instansi & contoh berkas visual',
                    desc: 'Checklist syarat, contoh foto dokumen, dan tarif resmi UU dalam 1 layar.',
                    cta: 'Mulai Diagnosa',
                    href: '{{ route('diagnose') }}',
                    badge: '{{ $stats['services_count'] }} Layanan',
                    kpi1Label: 'Layanan Rp 0',
                    kpi1Val: '{{ $stats['free_count'] }}',
                    kpi2Label: 'Rata Loket',
                    kpi2Val: '~{{ $stats['avg_wait'] }}m',
                    kpi3Label: 'Contoh Foto',
                    kpi3Val: 'Ada',
                    kpi4Label: 'Rujukan',
                    kpi4Val: 'UU & PP',
                    tooltip: 'Rp 0 Resmi'
                },
                inspektor: {
                    label: 'Cek Berkas',
                    heading: 'Kompres foto ≤ 200 KB langsung di perangkat',
                    desc: 'Deteksi buram/gelap untuk M-Paspor & OSS tanpa unggah ke server.',
                    cta: 'Cek Foto',
                    href: '{{ route('inspector') }}',
                    badge: '100% Lokal',
                    kpi1Label: 'Privasi NIK',
                    kpi1Val: '100%',
                    kpi2Label: 'Target File',
                    kpi2Val: '≤200KB',
                    kpi3Label: 'Preset',
                    kpi3Val: '3 Portal',
                    kpi4Label: 'Upload',
                    kpi4Val: '0 Byte',
                    tooltip: 'Lolos Portal'
                },
                portal: {
                    label: 'Lapor & CS',
                    heading: 'Lacak tiket laporan & live chat CS',
                    desc: 'Kirim laporan resmi, pantau tindak lanjut instansi, atau chat CS manusia.',
                    cta: 'Buka Portal',
                    href: '{{ route('portal.warga') }}',
                    badge: '5 Tahap',
                    kpi1Label: 'Laporan Bersih',
                    kpi1Val: '{{ $stats['clean_rate'] }}%',
                    kpi2Label: 'Live Chat',
                    kpi2Val: 'AI → CS',
                    kpi3Label: 'Identitas',
                    kpi3Val: 'Disamar',
                    kpi4Label: 'Tracking',
                    kpi4Val: 'Real-Time',
                    tooltip: 'Tiket Resmi'
                }
            }
        }"
        class="hidden bg-paper py-16 sm:block sm:py-20"
    >
        <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
            <div class="mx-auto max-w-xl text-center">
                <h2 class="text-[clamp(1.65rem,1.2rem+1.8vw,2.35rem)] leading-[1.14] font-semibold tracking-[-0.025em] text-[#111827]">
                    Satu aplikasi untuk semua urusan loket
                </h2>
            </div>

            <div class="mt-7 border-b border-black/10">
                <div class="flex flex-wrap items-center justify-center gap-x-10 gap-y-2">
                    <template x-for="(tab, key) in tabs" :key="key">
                        <button
                            type="button"
                            @click="activeTab = key"
                            :class="activeTab === key ? 'border-[#111827] text-[#111827] font-semibold' : 'border-transparent text-[#9CA3AF] hover:text-[#111827] font-medium'"
                            class="-mb-px border-b-2 pb-3 text-[0.9rem] transition-colors"
                            x-text="tab.label"
                        ></button>
                    </template>
                </div>
            </div>

            <div class="mt-12 grid grid-cols-1 items-center gap-10 lg:grid-cols-12">
                <div class="lg:col-span-4 space-y-4">
                    <h3 class="text-[1.75rem] leading-[1.16] font-semibold tracking-[-0.025em] text-[#111827]" x-text="tabs[activeTab].heading"></h3>
                    <p class="text-[0.9rem] leading-relaxed text-[#6B7280]" x-text="tabs[activeTab].desc"></p>
                    <div class="pt-1">
                        <a :href="tabs[activeTab].href" class="btn-lime px-5 py-2.5 text-[0.875rem]">
                            <span x-text="tabs[activeTab].cta"></span>
                            <i data-lucide="chevron-right" class="h-4 w-4"></i>
                        </a>
                    </div>
                </div>

                <div class="relative lg:col-span-8">
                    <div class="pointer-events-none absolute -top-4 -right-4 bottom-4 left-8 rounded-2xl bg-[#E8F1FA]"></div>
                    <div class="relative z-10 overflow-hidden rounded-2xl border-[1.5px] border-[#111827] bg-[#F8F9FB] shadow-[0_24px_56px_-24px_rgba(17,24,39,0.22)]">
                        <div class="p-5">
                            <div class="flex items-center justify-between gap-2">
                                <div class="flex items-center gap-2.5">
                                    <h4 class="text-[0.95rem] font-bold text-[#111827]" x-text="tabs[activeTab].label"></h4>
                                    <span class="rounded-full bg-[#111827] px-2.5 py-0.5 text-[0.65rem] font-bold text-white" x-text="tabs[activeTab].badge"></span>
                                </div>
                                <span class="rounded-full bg-white px-2.5 py-1 text-[0.65rem] font-medium text-[#6B7280] shadow-2xs">SAKPINTU Live</span>
                            </div>

                            <div class="mt-4 grid grid-cols-4 gap-2.5">
                                <div class="card-spring rounded-xl bg-[#00703C] p-3 text-white">
                                    <p class="font-mono-num text-[1.1rem] font-bold text-white" x-text="tabs[activeTab].kpi1Val"></p>
                                    <p class="mt-0.5 text-[0.65rem] font-medium text-white/80" x-text="tabs[activeTab].kpi1Label"></p>
                                </div>
                                <div class="card-spring rounded-xl bg-white p-3 shadow-2xs">
                                    <p class="font-mono-num text-[1.1rem] font-bold text-[#111827]" x-text="tabs[activeTab].kpi2Val"></p>
                                    <p class="mt-0.5 text-[0.65rem] text-[#6B7280]" x-text="tabs[activeTab].kpi2Label"></p>
                                </div>
                                <div class="card-spring rounded-xl bg-white p-3 shadow-2xs">
                                    <p class="font-mono-num text-[1.1rem] font-bold text-[#111827]" x-text="tabs[activeTab].kpi3Val"></p>
                                    <p class="mt-0.5 text-[0.65rem] text-[#6B7280]" x-text="tabs[activeTab].kpi3Label"></p>
                                </div>
                                <div class="card-spring rounded-xl bg-white p-3 shadow-2xs">
                                    <p class="font-mono-num text-[1.1rem] font-bold text-[#111827]" x-text="tabs[activeTab].kpi4Val"></p>
                                    <p class="mt-0.5 text-[0.65rem] text-[#6B7280]" x-text="tabs[activeTab].kpi4Label"></p>
                                </div>
                            </div>

                            <div class="mt-3 grid grid-cols-12 gap-3">
                                <div class="col-span-7 rounded-xl bg-white p-3.5 shadow-2xs">
                                    <div class="flex items-center justify-between">
                                        <span class="text-[0.72rem] font-semibold text-[#111827]">Indeks Kesiapan</span>
                                        <span class="rounded-md bg-[#111827] px-2 py-0.5 text-[0.6rem] font-semibold text-white" x-text="tabs[activeTab].tooltip"></span>
                                    </div>
                                    <div class="mt-4 flex items-end justify-between gap-2">
                                        @php
                                            $bars = [
                                                ['label' => 'KTP', 'h1' => 44, 'h2' => 78],
                                                ['label' => 'SIM', 'h1' => 58, 'h2' => 90],
                                                ['label' => 'SKCK', 'h1' => 38, 'h2' => 56],
                                                ['label' => 'Paspor', 'h1' => 64, 'h2' => 74],
                                                ['label' => 'NIB', 'h1' => 70, 'h2' => 94],
                                            ];
                                        @endphp
                                        @foreach ($bars as $b)
                                            <div class="flex flex-1 flex-col items-center gap-1.5">
                                                <div class="flex h-20 w-full items-end justify-center gap-1">
                                                    <span class="w-2.5 rounded-t-full bg-[#1D70B8] transition-all duration-500 hover:opacity-80" style="height: {{ $b['h1'] }}%"></span>
                                                    <span class="w-2.5 rounded-t-full bg-[#00703C] transition-all duration-500 hover:opacity-80" style="height: {{ $b['h2'] }}%"></span>
                                                </div>
                                                <span class="text-[0.6rem] text-[#94A3B8]">{{ $b['label'] }}</span>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>

                                <div class="col-span-5 flex flex-col justify-center rounded-xl bg-white p-3.5 shadow-2xs space-y-3">
                                    <div>
                                        <div class="flex justify-between text-[0.65rem] text-[#6B7280]">
                                            <span>Tarif Resmi</span>
                                            <span class="font-mono-num font-bold text-[#111827]">{{ $stats['clean_rate'] }}%</span>
                                        </div>
                                        <div class="mt-1 h-2 w-full rounded-full bg-[#F3F2F1]">
                                            <div class="h-2 rounded-full bg-[#00703C]" style="width: {{ $stats['clean_rate'] }}%"></div>
                                        </div>
                                    </div>
                                    <div>
                                        <div class="flex justify-between text-[0.65rem] text-[#6B7280]">
                                            <span>Kesiapan Berkas</span>
                                            <span class="font-mono-num font-bold text-[#111827]">94%</span>
                                        </div>
                                        <div class="mt-1 h-2 w-full rounded-full bg-[#F3F2F1]">
                                            <div class="h-2 w-[94%] rounded-full bg-[#111827]"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 4. ULTRA-CLEAN 2-LINE SERVICE DIRECTORY (Zero Text Clutter!) -->
    <section data-reveal x-data="{ activeCategory: 'Semua' }" class="bg-paper-band py-10 sm:bg-paper sm:py-16">
        <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col justify-between gap-3.5 lg:flex-row lg:items-end">
                <h2 class="text-[1.35rem] leading-[1.15] font-semibold tracking-[-0.025em] text-[#111827] sm:text-[clamp(1.6rem,1.2rem+1.4vw,2.1rem)]">
                    Pilih layanan
                </h2>

                <div class="scrollbar-none flex flex-wrap items-center gap-1.5 pb-1 lg:flex-nowrap lg:pb-0">
                    <button
                        type="button"
                        @click="activeCategory = 'Semua'"
                        :class="activeCategory === 'Semua' ? 'bg-[#111827] text-white border-[#111827]' : 'bg-white text-[#6B7280] border-black/10 hover:text-[#111827]'"
                        class="shrink-0 whitespace-nowrap rounded-full border px-3 py-1.5 text-[0.75rem] font-semibold transition-colors sm:rounded-lg"
                    >
                        Semua
                    </button>
                    @foreach ($categories as $cat)
                        <button
                            type="button"
                            @click="activeCategory = '{{ $cat }}'"
                            :class="activeCategory === '{{ $cat }}' ? 'bg-[#111827] text-white border-[#111827]' : 'bg-white text-[#6B7280] border-black/10 hover:text-[#111827]'"
                            class="shrink-0 whitespace-nowrap rounded-full border px-3 py-1.5 text-[0.75rem] font-semibold transition-colors sm:rounded-lg"
                        >
                            {{ $cat }}
                        </button>
                    @endforeach
                </div>
            </div>

            <!-- Ultra-Clean 2-Line Cards: Name + Agency + Price Pill (Legal basis lives inside Diagnosa!) -->
            <div class="mt-5 grid grid-cols-1 gap-2.5 sm:mt-7 sm:grid-cols-2 sm:gap-3.5">
                @foreach ($services as $idx => $service)
                    <a
                        href="{{ route('diagnose', ['layanan' => $service->slug]) }}"
                        x-show="activeCategory === 'Semua' || activeCategory === '{{ $service->category }}'"
                        x-transition.opacity.duration.150ms
                        data-reveal
                        data-reveal-delay="{{ ($idx % 4) * 55 }}"
                        class="card-spring group flex items-center justify-between gap-3 rounded-2xl border border-black/[0.08] bg-white px-4 py-3.5 sm:px-5 sm:py-4"
                    >
                        <div class="min-w-0">
                            <h3 class="truncate text-[0.94rem] font-semibold text-[#111827] sm:text-[1rem]">
                                {{ $service->short_name }}
                            </h3>
                            <p class="mt-0.5 truncate text-[0.74rem] text-[#6B7280]">
                                {{ $service->agency }} · {{ \Illuminate\Support\Str::limit($service->sla_estimate, 24) }}
                            </p>
                        </div>

                        <div class="flex shrink-0 items-center gap-2">
                            <span class="font-mono-num rounded-full px-2.5 py-1 text-[0.72rem] font-bold {{ $service->official_fee === 0 ? 'bg-[#E6F4EC] text-[#005A30]' : 'bg-[#F3F2F1] text-[#111827]' }}">
                                {{ $service->official_fee === 0 ? 'Rp 0' : 'Rp ' . number_format($service->official_fee, 0, ',', '.') }}
                            </span>
                            <i data-lucide="chevron-right" class="h-4 w-4 text-[#94A3B8] transition-transform group-hover:translate-x-0.5 group-hover:text-[#111827]"></i>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    <!-- 5. ULTRA-LIGHT BENEFIT PILLS + COMPACT CTA BANNER (Replaces 6-paragraph essay!) -->
    <section data-reveal class="bg-paper py-12 sm:bg-paper-band sm:py-16">
        <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col items-center justify-between gap-6 rounded-3xl bg-paper-band p-6 text-center sm:bg-transparent sm:p-0 md:items-start md:text-left lg:flex-row lg:items-center">
                <div class="flex flex-col items-center md:items-start">
                    <div class="mb-4 flex flex-wrap justify-center gap-2 md:justify-start">
                        <span class="inline-flex items-center gap-1.5 rounded-full bg-white px-3 py-1 text-[0.74rem] font-semibold text-[#111827] shadow-2xs">
                            <i data-lucide="check" class="h-3.5 w-3.5 text-emerald-600"></i> 100% Gratis
                        </span>
                        <span class="inline-flex items-center gap-1.5 rounded-full bg-white px-3 py-1 text-[0.74rem] font-semibold text-[#111827] shadow-2xs">
                            <i data-lucide="check" class="h-3.5 w-3.5 text-emerald-600"></i> Privasi Lokal
                        </span>
                        <span class="inline-flex items-center gap-1.5 rounded-full bg-white px-3 py-1 text-[0.74rem] font-semibold text-[#111827] shadow-2xs">
                            <i data-lucide="check" class="h-3.5 w-3.5 text-emerald-600"></i> Peta 4 Warna
                        </span>
                        <span class="inline-flex items-center gap-1.5 rounded-full bg-white px-3 py-1 text-[0.74rem] font-semibold text-[#111827] shadow-2xs">
                            <i data-lucide="check" class="h-3.5 w-3.5 text-emerald-600"></i> Rujukan UU Resmi
                        </span>
                    </div>
                    <h2 class="text-[1.5rem] leading-[1.15] font-semibold tracking-[-0.03em] text-[#111827] sm:text-[2.25rem]">
                        Siap sebelum berangkat ke
                        <span class="relative inline-block">
                            <span class="relative z-10">loket pelayanan.</span>
                            <svg class="pointer-events-none absolute -bottom-1 left-0 -z-0 h-3 w-full" viewBox="0 0 280 18" fill="none" preserveAspectRatio="none" aria-hidden="true">
                                <path class="animate-draw-stroke" d="M3 12C76 6 196 5 277 11" stroke="#00703C" stroke-width="9" stroke-linecap="round" />
                            </svg>
                        </span>
                    </h2>
                </div>

                <div class="flex w-full flex-col items-center justify-center gap-2.5 sm:w-auto sm:flex-row md:justify-start">
                    <a href="{{ route('diagnose') }}" class="btn-lime w-full px-5 py-3 text-[0.875rem] sm:w-auto">
                        Mulai Diagnosa
                        <i data-lucide="chevron-right" class="h-4 w-4"></i>
                    </a>
                    <a href="{{ route('maps') }}" class="inline-flex w-full items-center justify-center gap-1.5 rounded-xl border border-black/15 bg-white px-5 py-3 text-[0.875rem] font-semibold text-[#111827] transition-all hover:-translate-y-0.5 hover:border-[#111827] sm:w-auto">
                        <i data-lucide="map-pin" class="h-4 w-4"></i>
                        Buka Peta
                    </a>
                </div>
            </div>
        </div>
    </section>
@endsection
