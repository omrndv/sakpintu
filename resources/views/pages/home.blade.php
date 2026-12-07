@extends('layouts.app')

@section('title', 'SAKPINTU — Satu Pintu Kesiapan Layanan Publik')

@section('content')
    @vite(['resources/js/leaflet-bundle.js'])

    <!-- 1. WARM EDITORIAL SPLIT HERO (Spacious 12-Col Grid, Equal max-w-7xl Edges) -->
    <section class="bg-[#FAFAF7] pt-14 pb-20 sm:pt-20 sm:pb-24 lg:pt-24 lg:pb-32">
        <div class="mx-auto max-w-7xl px-6 sm:px-10 lg:px-12">
            <div class="grid grid-cols-1 items-center gap-12 lg:grid-cols-12 lg:gap-16">
                <!-- Left Column: Plain Civic Copy + Focused Search + Quiet Secondary Action -->
                <div class="lg:col-span-6">
                    <p class="text-[0.8125rem] font-medium text-[#005A30]">
                        Satu pintu kesiapan layanan publik · Gratis
                    </p>

                    <h1 class="mt-4 text-[2.25rem] leading-[1.06] font-semibold tracking-[-0.03em] text-[#17191A] sm:text-[3rem] lg:text-[3.375rem]">
                        Urus layanan publik lebih cepat dan bebas pungli
                    </h1>

                    <p class="mt-6 max-w-xl text-[1.0625rem] leading-[1.65] text-[#4F5659]">
                        Ketahui urutan syarat antar-instansi, pantau skor bebas pungli per loket, kompres foto berkas di perangkat, dan cetak surat resmi A4 sebelum berangkat.
                    </p>

                    <!-- Primary Action: Instant Command Search (Preserves Saka AI data-ai-guide hooks) -->
                    <form action="{{ route('diagnose') }}" method="GET" class="mt-8 max-w-xl">
                        <div class="flex flex-col gap-2 rounded-xl border border-[#17191A]/15 bg-white p-2 shadow-[0_2px_12px_rgba(23,25,26,0.04)] sm:flex-row sm:items-center">
                            <div class="flex flex-1 items-center gap-3 px-3" data-ai-guide="home-search-input">
                                <i data-lucide="search" class="h-4 w-4 shrink-0 text-[#6E767A]"></i>
                                <input
                                    type="text"
                                    name="q"
                                    required
                                    placeholder="Cari urusan: KTP hilang, SIM, Paspor"
                                    class="w-full appearance-none border-0 bg-transparent py-2 text-[16px] text-[#17191A] placeholder:text-[#6E767A] focus:outline-none focus:ring-0 sm:text-[0.9375rem]"
                                >
                            </div>
                            <button type="submit" data-ai-guide="home-search-submit" class="btn-gov min-h-[44px] shrink-0 px-5 py-2.5 text-[0.9375rem]">
                                Diagnosa
                                <i data-lucide="arrow-right" class="h-4 w-4"></i>
                            </button>
                        </div>
                    </form>

                    <!-- Quiet Secondary Actions -->
                    <div class="mt-5 flex flex-wrap items-center gap-x-6 gap-y-3">
                        <a
                            href="{{ route('dompet.ajaib') }}"
                            data-ai-guide="home-btn-dompet"
                            class="inline-flex min-h-[40px] items-center gap-2 rounded-lg border border-[#17191A]/15 bg-white px-4 py-2 text-[0.875rem] font-medium text-[#17191A] transition-colors hover:border-[#17191A]/30 hover:bg-[#F2F1EC]"
                        >
                            <i data-lucide="wallet" class="h-4 w-4 text-[#4F5659]"></i>
                            Coba Dompet Ajaib 3D
                        </a>
                        <a
                            href="{{ route('maps') }}"
                            data-ai-guide="home-card-peta"
                            class="inline-flex items-center gap-1.5 text-[0.875rem] font-medium text-[#4F5659] transition-colors hover:text-[#00703C]"
                        >
                            Buka Peta 4 Warna
                            <i data-lucide="arrow-up-right" class="h-4 w-4"></i>
                        </a>
                    </div>

                    <!-- Quiet Key Facts Strip -->
                    <dl class="mt-10 grid grid-cols-3 gap-6 border-t border-[#17191A]/[0.08] pt-6">
                        <div>
                            <dt class="text-[0.75rem] text-[#6E767A]">Skor bebas pungli</dt>
                            <dd class="font-mono-num mt-1 text-[1.25rem] font-medium text-[#17191A]">{{ $stats['clean_rate'] }}%</dd>
                        </div>
                        <div>
                            <dt class="text-[0.75rem] text-[#6E767A]">Cakupan peta</dt>
                            <dd class="font-mono-num mt-1 text-[1.25rem] font-medium text-[#17191A]">24 loket</dd>
                        </div>
                        <div>
                            <dt class="text-[0.75rem] text-[#6E767A]">Biaya akses</dt>
                            <dd class="font-mono-num mt-1 text-[1.25rem] font-medium text-[#17191A]">Rp 0</dd>
                        </div>
                    </dl>
                </div>

                <!-- Right Column: Real Product Workflow Preview (Clean, Architectural, Zero Tilt) -->
                <div class="lg:col-span-6">
                    <div class="rounded-2xl border border-[#17191A]/[0.08] bg-white p-6 shadow-[0_12px_36px_-16px_rgba(23,25,26,0.08)] sm:p-8">
                        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-[#17191A]/[0.08] pb-5">
                            <div>
                                <p class="text-[0.75rem] text-[#6E767A]">Contoh alur siap loket</p>
                                <p class="mt-1 text-[1.0625rem] font-semibold text-[#17191A]">Dompet &amp; KTP hilang</p>
                            </div>
                            <span class="inline-flex items-center gap-2 rounded-md bg-[#EAF4EE] px-3 py-1.5 font-mono-num text-[0.75rem] font-medium text-[#005A30]">
                                <span class="h-2 w-2 rounded-full bg-[#00703C]"></span>
                                {{ $stats['clean_rate'] }}% bersih
                            </span>
                        </div>

                        <!-- Sequential Dependency Steps -->
                        <ol class="mt-6 divide-y divide-[#17191A]/[0.06]">
                            <li class="flex items-center justify-between gap-4 py-4 first:pt-0">
                                <div class="flex items-start gap-3.5">
                                    <span class="font-mono-num mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center rounded-md bg-[#F2F1EC] text-[0.75rem] font-medium text-[#17191A]">1</span>
                                    <div>
                                        <p class="text-[0.9375rem] font-medium text-[#17191A]">STPLK kehilangan di Polsek</p>
                                        <p class="mt-0.5 text-[0.8125rem] text-[#6E767A]">Syarat wajib sebelum cetak ulang e-KTP</p>
                                    </div>
                                </div>
                                <div class="shrink-0 text-right">
                                    <p class="font-mono-num text-[0.875rem] font-medium text-[#005A30]">Rp 0</p>
                                    <p class="font-mono-num mt-0.5 text-[0.75rem] text-[#6E767A]">~15 mnt</p>
                                </div>
                            </li>

                            <li class="flex items-center justify-between gap-4 py-4">
                                <div class="flex items-start gap-3.5">
                                    <span class="font-mono-num mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center rounded-md bg-[#F2F1EC] text-[0.75rem] font-medium text-[#17191A]">2</span>
                                    <div>
                                        <p class="text-[0.9375rem] font-medium text-[#17191A]">Cetak ulang e-KTP di Disdukcapil</p>
                                        <p class="mt-0.5 text-[0.8125rem] text-[#6E767A]">Bawa STPLK asli dan fotokopi KK</p>
                                    </div>
                                </div>
                                <div class="shrink-0 text-right">
                                    <p class="font-mono-num text-[0.875rem] font-medium text-[#005A30]">Rp 0</p>
                                    <p class="font-mono-num mt-0.5 text-[0.75rem] text-[#6E767A]">~{{ $stats['avg_wait'] }} mnt</p>
                                </div>
                            </li>

                            <li class="flex items-center justify-between gap-4 py-4 last:pb-0">
                                <div class="flex items-start gap-3.5">
                                    <span class="font-mono-num mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center rounded-md bg-[#F2F1EC] text-[0.75rem] font-medium text-[#17191A]">3</span>
                                    <div>
                                        <p class="text-[0.9375rem] font-medium text-[#17191A]">Penggantian SIM C di Satpas</p>
                                        <p class="mt-0.5 text-[0.8125rem] text-[#6E767A]">Bayar PNBP resmi via BRI VA (PP 76/2020)</p>
                                    </div>
                                </div>
                                <div class="shrink-0 text-right">
                                    <p class="font-mono-num text-[0.875rem] font-medium text-[#17191A]">Rp 75.000</p>
                                    <p class="font-mono-num mt-0.5 text-[0.75rem] text-[#6E767A]">Resmi</p>
                                </div>
                            </li>
                        </ol>

                        <!-- Quiet Utility Shortcuts inside Preview -->
                        <div class="mt-6 grid grid-cols-1 gap-3 border-t border-[#17191A]/[0.08] pt-6 sm:grid-cols-3">
                            <a href="{{ route('inspector') }}" data-ai-guide="home-card-berkas" class="group rounded-xl border border-[#17191A]/[0.08] bg-[#FAFAF7] p-3.5 transition-colors hover:border-[#00703C]/40 hover:bg-[#EAF4EE]/50">
                                <p class="text-[0.8125rem] font-medium text-[#17191A] group-hover:text-[#005A30]">Cek berkas</p>
                                <p class="mt-0.5 text-[0.75rem] text-[#6E767A]">Kompres ≤200KB</p>
                            </a>
                            <a href="{{ route('studio') }}" data-ai-guide="home-card-surat" class="group rounded-xl border border-[#17191A]/[0.08] bg-[#FAFAF7] p-3.5 transition-colors hover:border-[#00703C]/40 hover:bg-[#EAF4EE]/50">
                                <p class="text-[0.8125rem] font-medium text-[#17191A] group-hover:text-[#005A30]">Studio surat A4</p>
                                <p class="mt-0.5 text-[0.75rem] text-[#6E767A]">Cetak PDF resmi</p>
                            </a>
                            <a href="{{ route('radar') }}" data-ai-guide="home-card-radar" class="group rounded-xl border border-[#17191A]/[0.08] bg-[#FAFAF7] p-3.5 transition-colors hover:border-[#00703C]/40 hover:bg-[#EAF4EE]/50">
                                <p class="text-[0.8125rem] font-medium text-[#17191A] group-hover:text-[#005A30]">Radar pungli</p>
                                <p class="mt-0.5 text-[0.75rem] text-[#6E767A]">Cek selisih tarif</p>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 2. QUIET INSTITUTIONS REFERENCE STRIP -->
    <section class="border-y border-[#17191A]/[0.08] bg-white py-10 sm:py-12">
        <div class="mx-auto max-w-7xl px-6 sm:px-10 lg:px-12">
            <div class="flex flex-wrap items-center justify-between gap-x-8 gap-y-4 text-[0.875rem] font-medium text-[#6E767A]">
                <span class="inline-flex items-center gap-2"><i data-lucide="landmark" class="h-4 w-4 stroke-[1.6]"></i> Dukcapil</span>
                <span class="inline-flex items-center gap-2"><i data-lucide="shield" class="h-4 w-4 stroke-[1.6]"></i> Polri · SKCK</span>
                <span class="inline-flex items-center gap-2"><i data-lucide="globe" class="h-4 w-4 stroke-[1.6]"></i> Imigrasi</span>
                <span class="inline-flex items-center gap-2"><i data-lucide="car" class="h-4 w-4 stroke-[1.6]"></i> Korlantas · Samsat</span>
                <span class="inline-flex items-center gap-2"><i data-lucide="briefcase" class="h-4 w-4 stroke-[1.6]"></i> OSS · BKPM</span>
                <span class="inline-flex items-center gap-2"><i data-lucide="scale" class="h-4 w-4 stroke-[1.6]"></i> Ombudsman RI</span>
            </div>
        </div>
    </section>

    <!-- 3. INTERACTIVE 4-TAB CORE FEATURES SHOWCASE -->
    <section
        data-reveal
        x-data="{
            activeTab: 'dompet',
            tabs: {
                dompet: {
                    kicker: 'Interaksi 3D tanpa mengetik',
                    title: 'Dompet Ajaib 3D — susun ulang berkas yang hilang',
                    desc: 'Ketuk kartu KTP, SIM, STNK, atau ATM yang hilang. Garis ketergantungan menyala otomatis, lanjut simulasi rute 20 detik di peta kota 3D hingga Mode Satu Jempol saat di jalan.',
                    ctaLabel: 'Buka Dompet Ajaib 3D',
                    ctaUrl: '{{ route('dompet.ajaib') }}',
                    badge: '3D + Mode 2D Lansia',
                    statLabel: 'Estimasi rute',
                    statVal: '1 hari selesai',
                    items: ['1. STPLK Polsek (Rp 0)', '2. Cetak e-KTP Dukcapil (Rp 0)', '3. Penggantian SIM C (Rp 75.000)'],
                    photo: '{{ asset('images/hero-citizen.jpg') }}'
                },
                peta: {
                    kicker: 'Navigasi dan transparansi loket',
                    title: 'Peta Instansi & Radar Pungli 4 Warna',
                    desc: 'Bandingkan kantor layanan terdekat lengkap dengan skor bebas pungli terverifikasi CS (Hijau, Kuning, Merah, Hitam), rute jalan nyata OSRM, serta mode Default, Satelit, dan 3D.',
                    ctaLabel: 'Buka Peta Instansi',
                    ctaUrl: '{{ route('maps') }}',
                    badge: '24 instansi · 5 kota',
                    statLabel: 'Skor MPP Semarang',
                    statVal: '96% bersih',
                    items: ['Rute otomatis motor, mobil, atau jalan kaki', 'Peringatan Radar Gagal Datang per loket', 'Navigasi GPS live dan replan saat tutup'],
                    photo: '{{ asset('images/offices/mpp.jpg') }}'
                },
                berkas: {
                    kicker: 'Privasi 100% di perangkat',
                    title: 'Cek Foto Berkas & Studio Surat Resmi A4',
                    desc: 'Deteksi foto buram dan kompres otomatis ke ≤200KB langsung di browser tanpa mengirim KTP ke server. Lanjutkan cetak Surat Kehilangan, Kuasa, atau Domisili format A4 gratis.',
                    ctaLabel: 'Cek Foto Berkas',
                    ctaUrl: '{{ route('inspector') }}',
                    badge: 'Nol upload ke server',
                    statLabel: 'Target ukuran',
                    statVal: '≤ 200 KB',
                    items: ['Analisis ketajaman dan pencahayaan instan', 'Kompres 1-klik siap unggah M-Paspor / IKD', 'Cetak PDF surat resmi A4 siap tanda tangan'],
                    photo: '{{ asset('images/offices/dukcapil.jpg') }}'
                },
                saka: {
                    kicker: 'Asisten suara AI dan edukasi',
                    title: 'Saka Voice AI & Pusat Edukasi Warga',
                    desc: 'Tanya langsung lewat suara Bahasa Indonesia — Saka memandu klik layar langkah demi langkah, terhubung ke Agen CS manusia, dan dilengkapi 13 modul belajar serta Civic Quest.',
                    ctaLabel: 'Buka Pusat Edukasi',
                    ctaUrl: '{{ route('edukasi.index') }}',
                    badge: '13 modul · Suara AI',
                    statLabel: 'Akses warga',
                    statVal: 'Tanpa login',
                    items: ['Pemandu sorot layar otomatis lintas halaman', 'Handover mulus ke Agen CS manusia', 'Simulasi 3 skenario loket (Civic Quest)'],
                    photo: '{{ asset('images/offices/satpas.jpg') }}'
                }
            }
        }"
        class="bg-[#FAFAF7] py-20 sm:py-24 lg:py-32"
    >
        <div class="mx-auto max-w-7xl px-6 sm:px-10 lg:px-12">
            <div class="max-w-2xl">
                <p class="text-[0.8125rem] font-medium text-[#005A30]">Fitur utama</p>
                <h2 class="mt-3 text-[1.75rem] leading-[1.14] font-semibold tracking-[-0.025em] text-[#17191A] sm:text-[2.25rem]">
                    Semua kebutuhan sebelum ke loket dalam satu tempat
                </h2>
                <p class="mt-4 text-[1rem] leading-relaxed text-[#4F5659]">
                    Dari urutan syarat dan pengecekan foto berkas hingga pengawasan tarif resmi lintas-instansi.
                </p>
            </div>

            <!-- 4 Clean Tabs (Wraps cleanly on 390px mobile — zero clipping!) -->
            <div class="mt-10 grid grid-cols-2 gap-2 border-b border-[#17191A]/10 pb-3 sm:flex sm:flex-wrap sm:items-center sm:gap-8 sm:pb-0">
                <button
                    type="button"
                    @click="activeTab = 'dompet'"
                    class="rounded-lg border px-3.5 py-2.5 text-left text-[0.875rem] font-medium transition-colors sm:rounded-none sm:border-0 sm:border-b-2 sm:px-0 sm:py-3.5"
                    :class="activeTab === 'dompet' ? 'border-[#00703C] bg-[#EAF4EE] text-[#005A30] sm:bg-transparent sm:text-[#17191A]' : 'border-[#17191A]/10 bg-white text-[#4F5659] hover:text-[#17191A] sm:border-transparent sm:bg-transparent'"
                >
                    Dompet Ajaib 3D
                </button>
                <button
                    type="button"
                    @click="activeTab = 'peta'"
                    class="rounded-lg border px-3.5 py-2.5 text-left text-[0.875rem] font-medium transition-colors sm:rounded-none sm:border-0 sm:border-b-2 sm:px-0 sm:py-3.5"
                    :class="activeTab === 'peta' ? 'border-[#00703C] bg-[#EAF4EE] text-[#005A30] sm:bg-transparent sm:text-[#17191A]' : 'border-[#17191A]/10 bg-white text-[#4F5659] hover:text-[#17191A] sm:border-transparent sm:bg-transparent'"
                >
                    Peta Radar 4 Warna
                </button>
                <button
                    type="button"
                    @click="activeTab = 'berkas'"
                    class="rounded-lg border px-3.5 py-2.5 text-left text-[0.875rem] font-medium transition-colors sm:rounded-none sm:border-0 sm:border-b-2 sm:px-0 sm:py-3.5"
                    :class="activeTab === 'berkas' ? 'border-[#00703C] bg-[#EAF4EE] text-[#005A30] sm:bg-transparent sm:text-[#17191A]' : 'border-[#17191A]/10 bg-white text-[#4F5659] hover:text-[#17191A] sm:border-transparent sm:bg-transparent'"
                >
                    Cek Berkas &amp; Surat A4
                </button>
                <button
                    type="button"
                    @click="activeTab = 'saka'"
                    class="rounded-lg border px-3.5 py-2.5 text-left text-[0.875rem] font-medium transition-colors sm:rounded-none sm:border-0 sm:border-b-2 sm:px-0 sm:py-3.5"
                    :class="activeTab === 'saka' ? 'border-[#00703C] bg-[#EAF4EE] text-[#005A30] sm:bg-transparent sm:text-[#17191A]' : 'border-[#17191A]/10 bg-white text-[#4F5659] hover:text-[#17191A] sm:border-transparent sm:bg-transparent'"
                >
                    Saka AI &amp; Edukasi
                </button>
            </div>

            <!-- Active Tab Content Panel -->
            <div class="mt-12 grid grid-cols-1 items-center gap-10 lg:grid-cols-12 lg:gap-16">
                <div class="lg:col-span-5">
                    <p class="text-[0.8125rem] font-medium text-[#005A30]" x-text="tabs[activeTab].kicker"></p>
                    <h3 class="mt-3 text-[1.5rem] leading-[1.18] font-semibold tracking-[-0.02em] text-[#17191A] sm:text-[1.875rem]" x-text="tabs[activeTab].title"></h3>
                    <p class="mt-4 text-[0.9375rem] leading-[1.65] text-[#4F5659]" x-text="tabs[activeTab].desc"></p>

                    <div class="mt-8">
                        <a :href="tabs[activeTab].ctaUrl" class="btn-gov min-h-[44px] px-5 py-2.5 text-[0.9375rem]">
                            <span x-text="tabs[activeTab].ctaLabel"></span>
                            <i data-lucide="arrow-right" class="h-4 w-4"></i>
                        </a>
                    </div>
                </div>

                <!-- Right Clean Split: Structured Checklist Card + Clean Photo (Zero Text Over Photo, Zero Duplicate Stat) -->
                <div class="grid grid-cols-1 gap-6 sm:grid-cols-12 lg:col-span-7">
                    <div class="flex flex-col justify-between rounded-2xl border border-[#17191A]/[0.08] bg-white p-6 sm:col-span-7 sm:p-8">
                        <div>
                            <div class="flex items-center justify-between gap-3 border-b border-[#17191A]/[0.08] pb-4">
                                <span class="text-[0.75rem] font-medium text-[#6E767A]" x-text="tabs[activeTab].badge"></span>
                                <span class="font-mono-num text-[0.875rem] font-medium text-[#005A30]" x-text="tabs[activeTab].statVal"></span>
                            </div>

                            <p class="mt-5 text-[0.8125rem] font-medium text-[#4F5659]" x-text="tabs[activeTab].statLabel"></p>
                            <ul class="mt-4 space-y-3">
                                <template x-for="(it, idx) in tabs[activeTab].items" :key="idx">
                                    <li class="flex items-start gap-3 text-[0.875rem] leading-snug text-[#17191A]">
                                        <span class="mt-0.5 flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-[#EAF4EE] text-[0.6875rem] font-semibold text-[#005A30]">✓</span>
                                        <span x-text="it"></span>
                                    </li>
                                </template>
                            </ul>
                        </div>
                    </div>

                    <div class="overflow-hidden rounded-2xl border border-[#17191A]/[0.08] bg-[#F2F1EC] sm:col-span-5">
                        <img :src="tabs[activeTab].photo" :alt="tabs[activeTab].title" class="h-64 w-full object-cover sm:h-full">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 4. REAL LIVE OPENSTREETMAP RADAR + CLEAN PINS + SEARCH FORM -->
    <section
        data-reveal
        x-data="homeRadarMap({
            mppImg: '{{ asset('images/offices/mpp.jpg') }}',
            dukcapilImg: '{{ asset('images/offices/dukcapil.jpg') }}',
            satpasImg: '{{ asset('images/offices/satpas.jpg') }}',
        })"
        class="border-y border-[#17191A]/[0.08] bg-[#F2F1EC] py-20 sm:py-24 lg:py-32"
    >
        <div class="mx-auto max-w-7xl px-6 sm:px-10 lg:px-12">
            <div class="grid grid-cols-1 items-center gap-12 lg:grid-cols-12 lg:gap-16">
                <!-- Left: Real OpenStreetMap Calm Map -->
                <div class="lg:col-span-6">
                    <div class="home-calm-map relative isolate z-0 overflow-hidden rounded-2xl border border-[#17191A]/10 bg-[#EAE9E4] shadow-[0_12px_32px_-16px_rgba(23,25,26,0.14)]">
                        <style>
                            .home-calm-map .leaflet-tile-pane {
                                filter: grayscale(85%) brightness(1.05) contrast(0.92) saturate(0.35);
                            }
                        </style>
                        <div x-ref="homeMapCanvas" class="h-[380px] w-full sm:h-[420px]"></div>

                        <div class="pointer-events-none absolute top-4 left-4 z-[450] inline-flex items-center gap-2 rounded-lg border border-[#17191A]/10 bg-white/95 px-3 py-1.5 text-[0.75rem] font-medium text-[#17191A] shadow-xs backdrop-blur-xs">
                            <span class="h-2 w-2 rounded-full bg-[#00703C]"></span>
                            <span x-text="`Peta Radar · ${selectedCity}`"></span>
                        </div>

                        <div class="absolute inset-x-4 bottom-4 z-[450] rounded-xl border border-[#17191A]/10 bg-white/95 p-4 shadow-md backdrop-blur-md">
                            <div class="flex items-start justify-between gap-3">
                                <div class="flex min-w-0 items-center gap-3">
                                    <img
                                        x-show="activePinData().photo"
                                        :src="activePinData().photo"
                                        :alt="activePinData().name"
                                        class="h-11 w-11 shrink-0 rounded-lg border border-[#17191A]/10 object-cover"
                                    >
                                    <div class="min-w-0">
                                        <p class="truncate text-[0.875rem] font-semibold text-[#17191A]" x-text="activePinData().name"></p>
                                        <p class="mt-0.5 line-clamp-1 text-[0.8125rem] text-[#4F5659]" x-text="activePinData().note"></p>
                                    </div>
                                </div>
                                <span
                                    class="font-mono-num shrink-0 rounded-md px-2.5 py-1 text-[0.75rem] font-medium"
                                    :class="activePinData().badgeClass"
                                    x-text="`${activePinData().rate}%`"
                                ></span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right: Headline + Structured Search Form -->
                <div class="lg:col-span-6">
                    <p class="text-[0.8125rem] font-medium text-[#005A30]">Peta radar 4 warna</p>
                    <h2 class="mt-3 text-[1.75rem] leading-[1.14] font-semibold tracking-[-0.025em] text-[#17191A] sm:text-[2.25rem]">
                        Cek zona aman dan rute loket sebelum berangkat
                    </h2>
                    <p class="mt-4 text-[1rem] leading-relaxed text-[#4F5659]">
                        Pilih kota untuk memindahkan peta langsung — klik pin instansi atau cari urusan Anda untuk melihat rute loket bebas pungli.
                    </p>

                    <form action="{{ route('maps') }}" method="GET" class="mt-8">
                        <div class="flex flex-col gap-3 rounded-xl border border-[#17191A]/12 bg-white p-3 shadow-[0_2px_12px_rgba(23,25,26,0.04)] sm:flex-row sm:items-center">
                            <div class="flex-1 px-3 py-1 sm:border-r sm:border-[#17191A]/10 sm:pr-4">
                                <label for="home-map-city" class="block text-[0.75rem] font-medium text-[#6E767A]">Lokasi kota</label>
                                <select
                                    id="home-map-city"
                                    name="city"
                                    x-model="selectedCity"
                                    @change="switchCity()"
                                    class="mt-1 w-full border-0 bg-transparent p-0 text-[0.9375rem] font-medium text-[#17191A] focus:outline-none focus:ring-0"
                                >
                                    <option value="Semarang">Semarang</option>
                                    <option value="Jakarta">Jakarta</option>
                                    <option value="Bandung">Bandung</option>
                                    <option value="Surabaya">Surabaya</option>
                                    <option value="Yogyakarta">Yogyakarta</option>
                                </select>
                            </div>

                            <div class="flex-1 px-3 py-1">
                                <label for="home-map-goal" class="block text-[0.75rem] font-medium text-[#6E767A]">Urusan layanan</label>
                                <select
                                    id="home-map-goal"
                                    name="q"
                                    x-model="selectedGoal"
                                    class="mt-1 w-full border-0 bg-transparent p-0 text-[0.9375rem] font-medium text-[#17191A] focus:outline-none focus:ring-0"
                                >
                                    <option value="dompet hilang">Dompet / KTP Hilang</option>
                                    <option value="ingin buat sim">Buat / Perpanjang SIM</option>
                                    <option value="paspor">Bikin Paspor</option>
                                    <option value="skck">Buat SKCK</option>
                                    <option value="nib umkm">Daftar NIB UMKM</option>
                                </select>
                            </div>

                            <button
                                type="submit"
                                aria-label="Cari di Peta Instansi"
                                class="btn-gov min-h-[46px] shrink-0 px-5 py-3 text-[0.875rem] sm:px-4"
                            >
                                <i data-lucide="search" class="h-4 w-4"></i>
                                <span class="sm:hidden">Buka Peta &amp; Rute</span>
                            </button>
                        </div>
                    </form>

                    <div class="mt-6 flex flex-wrap items-center gap-x-5 gap-y-2.5 text-[0.8125rem] text-[#4F5659]">
                        <span class="inline-flex items-center gap-2"><span class="h-2.5 w-2.5 rounded-full bg-[#00703C]"></span> Hijau (90–100%)</span>
                        <span class="inline-flex items-center gap-2"><span class="h-2.5 w-2.5 rounded-full bg-[#C27803]"></span> Kuning (70–89%)</span>
                        <span class="inline-flex items-center gap-2"><span class="h-2.5 w-2.5 rounded-full bg-[#C81E1E]"></span> Merah (40–69%)</span>
                        <span class="inline-flex items-center gap-2"><span class="h-2.5 w-2.5 rounded-full bg-[#17191A]"></span> Hitam (&lt;40%)</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 5. 4 REAL-WORLD USE CASE EDITORIAL CARDS (Clean Photo Top + Spacious Body, Zero Overlay Clutter) -->
    <section data-reveal class="bg-[#FAFAF7] py-20 sm:py-24 lg:py-32">
        <div class="mx-auto max-w-7xl px-6 sm:px-10 lg:px-12">
            <div class="max-w-2xl">
                <p class="text-[0.8125rem] font-medium text-[#005A30]">Situasi harian warga</p>
                <h2 class="mt-3 text-[1.75rem] leading-[1.14] font-semibold tracking-[-0.025em] text-[#17191A] sm:text-[2.25rem]">
                    Kapan warga menggunakan SAKPINTU
                </h2>
                <p class="mt-4 text-[1rem] leading-relaxed text-[#4F5659]">
                    Pilih situasi yang paling sering dialami — langsung masuk ke alur persyaratan dan tarif resminya.
                </p>
            </div>

            <div class="mt-12 grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4 lg:gap-8">
                <a href="{{ route('dompet.ajaib') }}" class="card-spring group flex flex-col overflow-hidden rounded-2xl border border-[#17191A]/[0.08] bg-white">
                    <div class="aspect-[16/10] overflow-hidden bg-[#F2F1EC]">
                        <img src="{{ asset('images/hero-citizen.jpg') }}" alt="Dompet Hilang" class="h-full w-full object-cover transition-transform duration-300 group-hover:scale-[1.03]">
                    </div>
                    <div class="flex flex-1 flex-col p-6">
                        <p class="font-mono-num text-[0.75rem] font-medium text-[#005A30]">Dompet Ajaib 3D</p>
                        <h3 class="mt-2 text-[1.0625rem] font-semibold text-[#17191A]">Dompet &amp; KTP hilang</h3>
                        <p class="mt-2 text-[0.875rem] leading-relaxed text-[#4F5659]">Urutan otomatis Polsek → Dukcapil → Satpas → Samsat.</p>
                    </div>
                </a>

                <a href="{{ route('diagnose', ['q' => 'Buat SIM C baru']) }}" class="card-spring group flex flex-col overflow-hidden rounded-2xl border border-[#17191A]/[0.08] bg-white">
                    <div class="aspect-[16/10] overflow-hidden bg-[#F2F1EC]">
                        <img src="{{ asset('images/offices/satpas.jpg') }}" alt="Bikin SIM Baru" class="h-full w-full object-cover transition-transform duration-300 group-hover:scale-[1.03]">
                    </div>
                    <div class="flex flex-1 flex-col p-6">
                        <p class="font-mono-num text-[0.75rem] font-medium text-[#005A30]">PNBP resmi</p>
                        <h3 class="mt-2 text-[1.0625rem] font-semibold text-[#17191A]">Buat &amp; perpanjang SIM</h3>
                        <p class="mt-2 text-[0.875rem] leading-relaxed text-[#4F5659]">Cek tarif PP 76/2020 dan rute klinik kesehatan ke Satpas.</p>
                    </div>
                </a>

                <a href="{{ route('diagnose', ['q' => 'Bikin Paspor baru dan SKCK untuk beasiswa']) }}" class="card-spring group flex flex-col overflow-hidden rounded-2xl border border-[#17191A]/[0.08] bg-white">
                    <div class="aspect-[16/10] overflow-hidden bg-[#F2F1EC]">
                        <img src="{{ asset('images/offices/dukcapil.jpg') }}" alt="Paspor dan SKCK" class="h-full w-full object-cover transition-transform duration-300 group-hover:scale-[1.03]">
                    </div>
                    <div class="flex flex-1 flex-col p-6">
                        <p class="font-mono-num text-[0.75rem] font-medium text-[#005A30]">Kompres ≤200KB</p>
                        <h3 class="mt-2 text-[1.0625rem] font-semibold text-[#17191A]">Paspor &amp; SKCK</h3>
                        <p class="mt-2 text-[0.875rem] leading-relaxed text-[#4F5659]">Siapkan foto berkas siap unggah untuk portal M-Paspor &amp; Presisi.</p>
                    </div>
                </a>

                <a href="{{ route('diagnose', ['q' => 'Daftar NIB UMKM gratis lewat OSS']) }}" class="card-spring group flex flex-col overflow-hidden rounded-2xl border border-[#17191A]/[0.08] bg-white">
                    <div class="aspect-[16/10] overflow-hidden bg-[#F2F1EC]">
                        <img src="{{ asset('images/offices/mpp.jpg') }}" alt="NIB UMKM OSS" class="h-full w-full object-cover transition-transform duration-300 group-hover:scale-[1.03]">
                    </div>
                    <div class="flex flex-1 flex-col p-6">
                        <p class="font-mono-num text-[0.75rem] font-medium text-[#005A30]">Gratis Rp 0</p>
                        <h3 class="mt-2 text-[1.0625rem] font-semibold text-[#17191A]">Izin usaha NIB UMKM</h3>
                        <p class="mt-2 text-[0.875rem] leading-relaxed text-[#4F5659]">Daftar mandiri OSS atau dibantu gratis di loket MPP terdekat.</p>
                    </div>
                </a>
            </div>
        </div>
    </section>

    <!-- 6. SPLIT HELP + FAQ ACCORDION -->
    <section
        data-reveal
        x-data="{ openFaq: 0 }"
        class="border-t border-[#17191A]/[0.08] bg-[#F2F1EC] py-20 sm:py-24 lg:py-32"
    >
        <div class="mx-auto max-w-7xl px-6 sm:px-10 lg:px-12">
            <div class="grid grid-cols-1 gap-12 lg:grid-cols-12 lg:gap-16">
                <div class="lg:col-span-5">
                    <p class="text-[0.8125rem] font-medium text-[#005A30]">Tanya jawab cepat</p>
                    <h2 class="mt-3 text-[1.75rem] leading-[1.15] font-semibold tracking-[-0.025em] text-[#17191A] sm:text-[2.125rem]">
                        Masih bingung mulai dari mana
                    </h2>
                    <p class="mt-4 text-[0.9375rem] leading-[1.65] text-[#4F5659]">
                        Gunakan Asisten Suara Saka AI untuk dipandu langsung di layar, atau pelajari 13 modul layanan publik di Pusat Edukasi tanpa login.
                    </p>
                    <div class="mt-8 flex flex-wrap gap-3">
                        <button
                            type="button"
                            @click="$dispatch('open-sakpintu-chat')"
                            class="btn-gov min-h-[44px] px-5 py-2.5 text-[0.875rem]"
                        >
                            <i data-lucide="message-circle" class="h-4 w-4"></i>
                            Tanya Saka AI &amp; CS
                        </button>
                        <a
                            href="{{ route('edukasi.index') }}"
                            class="inline-flex min-h-[44px] items-center justify-center gap-2 rounded-lg border border-[#17191A]/15 bg-white px-5 py-2.5 text-[0.875rem] font-medium text-[#17191A] transition-colors hover:border-[#17191A]/30 hover:bg-[#FAFAF7]"
                        >
                            Buka Pusat Edukasi
                            <i data-lucide="arrow-right" class="h-4 w-4"></i>
                        </a>
                    </div>
                </div>

                <div class="divide-y divide-[#17191A]/[0.08] rounded-2xl border border-[#17191A]/[0.08] bg-white px-6 py-2 sm:px-8 lg:col-span-7">
                    @php
                        $homeFaqs = [
                            [
                                'q' => 'Apakah SAKPINTU gratis dan harus login dulu?',
                                'a' => '100% gratis. Anda bisa langsung memakai Diagnosa, Dompet Ajaib 3D, Cek Berkas, Surat A4, Peta Radar, dan Pusat Edukasi tanpa login. Login hanya diperlukan jika ingin melacak tiket laporan atau navigasi GPS live.',
                            ],
                            [
                                'q' => 'Apakah foto KTP / KK saya aman saat memakai Cek Berkas?',
                                'a' => 'Sangat aman. Pemeriksaan ketajaman (blur) dan kompresi ≤200KB diproses 100% secara lokal di browser perangkat Anda menggunakan HTML5 Canvas — foto tidak pernah dikirim ke server.',
                            ],
                            [
                                'q' => 'Bagaimana cara kerja Peta Radar Pungli 4 Warna?',
                                'a' => 'Setiap instansi dinilai berdasarkan laporan warga yang sudah diverifikasi oleh CS/Moderator (anti-spam): Hijau (90–100% bersih), Kuning (70–89% waspada), Merah (40–69% rawan), dan Hitam (<40% zona kritis).',
                            ],
                            [
                                'q' => 'Apakah orang tua atau lansia mudah menggunakan SAKPINTU?',
                                'a' => 'Ya. Seluruh tampilan memakai tipografi Plus Jakarta Sans kontras tinggi, Dompet Ajaib memiliki Mode 2D Ringan, serta Asisten Suara Saka AI yang bisa diajak bicara langsung dalam Bahasa Indonesia.',
                            ],
                        ];
                    @endphp
                    @foreach ($homeFaqs as $idx => $faq)
                        <div class="py-5">
                            <button
                                type="button"
                                @click="openFaq = openFaq === {{ $idx }} ? null : {{ $idx }}"
                                :aria-expanded="(openFaq === {{ $idx }}).toString()"
                                class="flex w-full items-center justify-between gap-4 text-left text-[0.9375rem] font-medium text-[#17191A] transition-colors hover:text-[#00703C]"
                            >
                                <span>{{ $faq['q'] }}</span>
                                <i data-lucide="chevron-down" class="h-4 w-4 shrink-0 text-[#6E767A] transition-transform duration-200" :class="openFaq === {{ $idx }} ? 'rotate-180 text-[#00703C]' : ''"></i>
                            </button>
                            <div x-show="openFaq === {{ $idx }}" x-cloak x-transition.opacity.duration.150ms class="mt-3 pr-6 text-[0.875rem] leading-[1.65] text-[#4F5659]">
                                {{ $faq['a'] }}
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    <!-- 7. CLOSING CTA BANNER (Generous Padding on All Breakpoints, Mobile-Centered) -->
    <section data-reveal class="bg-[#FAFAF7] py-20 sm:py-24 lg:py-28">
        <div class="mx-auto max-w-7xl px-6 sm:px-10 lg:px-12">
            <div class="flex flex-col items-center justify-between gap-8 rounded-2xl border border-[#17191A]/[0.08] bg-[#F2F1EC] p-8 text-center sm:p-12 md:items-start md:text-left lg:flex-row lg:items-center lg:p-14">
                <div class="max-w-xl">
                    <div class="mb-4 flex flex-wrap items-center justify-center gap-x-5 gap-y-2 text-[0.8125rem] text-[#4F5659] md:justify-start">
                        <span class="inline-flex items-center gap-1.5">
                            <i data-lucide="check" class="h-4 w-4 text-[#00703C]"></i> 100% gratis
                        </span>
                        <span class="inline-flex items-center gap-1.5">
                            <i data-lucide="check" class="h-4 w-4 text-[#00703C]"></i> Privasi lokal
                        </span>
                        <span class="inline-flex items-center gap-1.5">
                            <i data-lucide="check" class="h-4 w-4 text-[#00703C]"></i> Peta 4 warna
                        </span>
                        <span class="inline-flex items-center gap-1.5">
                            <i data-lucide="check" class="h-4 w-4 text-[#00703C]"></i> Rujukan UU resmi
                        </span>
                    </div>
                    <h2 class="text-[1.625rem] leading-[1.15] font-semibold tracking-[-0.025em] text-[#17191A] sm:text-[2.125rem]">
                        Siap sebelum berangkat ke loket pelayanan
                    </h2>
                </div>

                <div class="flex w-full flex-col gap-3 sm:w-auto sm:flex-row">
                    <a href="{{ route('dompet.ajaib') }}" class="btn-gov min-h-[46px] px-6 py-3 text-[0.9375rem]">
                        Coba Dompet Ajaib 3D
                        <i data-lucide="arrow-right" class="h-4 w-4"></i>
                    </a>
                    <a href="{{ route('maps') }}" class="inline-flex min-h-[46px] items-center justify-center gap-2 rounded-lg border border-[#17191A]/15 bg-white px-5 py-3 text-[0.9375rem] font-medium text-[#17191A] transition-colors hover:border-[#17191A]/30 hover:bg-[#FAFAF7]">
                        Buka Peta Instansi
                    </a>
                </div>
            </div>
        </div>
    </section>

    @push('scripts')
    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('homeRadarMap', (imgs) => ({
                selectedCity: 'Semarang',
                selectedGoal: 'dompet hilang',
                activePinKey: 'mpp',
                map: null,
                markers: [],
                routeLine: null,

                cityData: {
                    Semarang: {
                        center: [-6.9935, 110.4285],
                        zoom: 12.6,
                        pins: [
                            { key: 'mpp', short: 'MPP', name: 'Mal Pelayanan Publik (MPP) Semarang', rate: 96, color: '#00703C', badgeClass: 'bg-[#EAF4EE] text-[#005A30]', lat: -6.9825, lng: 110.4126, photo: imgs.mppImg, note: 'Antrean digital tertib, layanan Adminduk & OSS gratis Rp 0.' },
                            { key: 'dukcapil', short: 'Dukcapil', name: 'Disdukcapil Kota Semarang', rate: 92, color: '#00703C', badgeClass: 'bg-[#EAF4EE] text-[#005A30]', lat: -6.9950, lng: 110.4437, photo: imgs.dukcapilImg, note: 'Cetak ulang e-KTP & KK gratis 100%, bawa STPLK jika hilang.' },
                            { key: 'satpas', short: 'Satpas', name: 'Satpas Polrestabes Semarang', rate: 76, color: '#C27803', badgeClass: 'bg-amber-100 text-amber-900', lat: -7.0160, lng: 110.4538, photo: imgs.satpasImg, note: 'Bayar PNBP resmi lewat BRI VA, waspadai calo di area luar.' },
                            { key: 'polsek', short: 'Polsek', name: 'Polsek Tembalang (SPKT & SKCK)', rate: 58, color: '#C81E1E', badgeClass: 'bg-red-100 text-red-900', lat: -7.0330, lng: 110.4280, photo: '', note: 'Waspadai pungutan tidak resmi untuk STPLK yang seharusnya Rp 0.' },
                        ],
                    },
                    Jakarta: {
                        center: [-6.2088, 106.8456],
                        zoom: 12.2,
                        pins: [
                            { key: 'mpp', short: 'MPP', name: 'Mal Pelayanan Publik DKI Jakarta', rate: 95, color: '#00703C', badgeClass: 'bg-[#EAF4EE] text-[#005A30]', lat: -6.2215, lng: 106.8325, photo: imgs.mppImg, note: 'Layanan terpadu KTP, OSS, & izin usaha gratis dan transparan.' },
                            { key: 'dukcapil', short: 'Dukcapil', name: 'Disdukcapil Provinsi DKI Jakarta', rate: 91, color: '#00703C', badgeClass: 'bg-[#EAF4EE] text-[#005A30]', lat: -6.1785, lng: 106.7985, photo: imgs.dukcapilImg, note: 'Pelayanan Adminduk cepat & tanpa pungutan.' },
                            { key: 'satpas', short: 'Satpas', name: 'Satpas SIM Daan Mogot', rate: 74, color: '#C27803', badgeClass: 'bg-amber-100 text-amber-900', lat: -6.1610, lng: 106.7590, photo: imgs.satpasImg, note: 'Gunakan loket resmi BRI, hindari calo di luar gerbang.' },
                            { key: 'polsek', short: 'Polsek', name: 'SPKT Polsek Metro Setiabudi', rate: 62, color: '#C81E1E', badgeClass: 'bg-red-100 text-red-900', lat: -6.2125, lng: 106.8275, photo: '', note: 'Surat kehilangan STPLK gratis Rp 0 sesuai aturan.' },
                        ],
                    },
                    Bandung: {
                        center: [-6.9175, 107.6191],
                        zoom: 12.6,
                        pins: [
                            { key: 'mpp', short: 'MPP', name: 'Mal Pelayanan Publik Kota Bandung', rate: 96, color: '#00703C', badgeClass: 'bg-[#EAF4EE] text-[#005A30]', lat: -6.9125, lng: 107.6305, photo: imgs.mppImg, note: 'Antrean online rapi & bebas pungli.' },
                            { key: 'dukcapil', short: 'Dukcapil', name: 'Disdukcapil Kota Bandung', rate: 90, color: '#00703C', badgeClass: 'bg-[#EAF4EE] text-[#005A30]', lat: -6.9165, lng: 107.6245, photo: imgs.dukcapilImg, note: 'Cetak e-KTP & KK gratis 100%.' },
                            { key: 'satpas', short: 'Satpas', name: 'Satpas Polrestabes Bandung', rate: 78, color: '#C27803', badgeClass: 'bg-amber-100 text-amber-900', lat: -6.9142, lng: 107.6102, photo: imgs.satpasImg, note: 'Pastikan bayar PNBP resmi di kasir bank.' },
                            { key: 'polsek', short: 'Polsek', name: 'SPKT Polsek Coblong', rate: 60, color: '#C81E1E', badgeClass: 'bg-red-100 text-red-900', lat: -6.8895, lng: 107.6145, photo: '', note: 'Penerbitan STPLK resmi Rp 0.' },
                        ],
                    },
                    Surabaya: {
                        center: [-7.2575, 112.7521],
                        zoom: 12.5,
                        pins: [
                            { key: 'mpp', short: 'MPP', name: 'MPP Siola Kota Surabaya', rate: 97, color: '#00703C', badgeClass: 'bg-[#EAF4EE] text-[#005A30]', lat: -7.2563, lng: 112.7378, photo: imgs.mppImg, note: 'Salah satu MPP tercepat & terbersih di Indonesia.' },
                            { key: 'dukcapil', short: 'Dukcapil', name: 'Disdukcapil Kota Surabaya', rate: 93, color: '#00703C', badgeClass: 'bg-[#EAF4EE] text-[#005A30]', lat: -7.2565, lng: 112.7385, photo: imgs.dukcapilImg, note: 'Layanan Adminduk digital Klampid New Generation gratis.' },
                            { key: 'satpas', short: 'Satpas', name: 'Satpas Colombo Surabaya', rate: 79, color: '#C27803', badgeClass: 'bg-amber-100 text-amber-900', lat: -7.2325, lng: 112.7275, photo: imgs.satpasImg, note: 'Ikuti antrean resmi & pembayaran BRI VA.' },
                            { key: 'polsek', short: 'Polsek', name: 'SPKT Polsek Gubeng', rate: 64, color: '#C81E1E', badgeClass: 'bg-red-100 text-red-900', lat: -7.2745, lng: 112.7545, photo: '', note: 'Surat kehilangan STPLK gratis Rp 0.' },
                        ],
                    },
                    Yogyakarta: {
                        center: [-7.7956, 110.3695],
                        zoom: 13,
                        pins: [
                            { key: 'mpp', short: 'MPP', name: 'Mal Pelayanan Publik Kota Yogyakarta', rate: 96, color: '#00703C', badgeClass: 'bg-[#EAF4EE] text-[#005A30]', lat: -7.8012, lng: 110.3910, photo: imgs.mppImg, note: 'Layanan ramah lansia, tertib, dan gratis.' },
                            { key: 'dukcapil', short: 'Dukcapil', name: 'Disdukcapil Kota Yogyakarta', rate: 94, color: '#00703C', badgeClass: 'bg-[#EAF4EE] text-[#005A30]', lat: -7.8005, lng: 110.3915, photo: imgs.dukcapilImg, note: 'Cetak e-KTP & KK cepat tanpa biaya tambahan.' },
                            { key: 'satpas', short: 'Satpas', name: 'Satpas Polresta Yogyakarta', rate: 82, color: '#C27803', badgeClass: 'bg-amber-100 text-amber-900', lat: -7.8015, lng: 110.3648, photo: imgs.satpasImg, note: 'Pembayaran PNBP SIM transparan via loket bank.' },
                            { key: 'polsek', short: 'Polsek', name: 'SPKT Polsek Gondokusuman', rate: 66, color: '#C81E1E', badgeClass: 'bg-red-100 text-red-900', lat: -7.7835, lng: 110.3820, photo: '', note: 'STPLK resmi Rp 0.' },
                        ],
                    },
                },

                activePinData() {
                    const list = this.cityData[this.selectedCity]?.pins || [];
                    return list.find((p) => p.key === this.activePinKey) || list[0];
                },

                init() {
                    const boot = () => this.mountMap();
                    if (window.L) {
                        this.$nextTick(boot);
                    } else {
                        window.addEventListener('sakpintu:leaflet-ready', boot, { once: true });
                    }
                },

                mountMap() {
                    if (this.map || !this.$refs.homeMapCanvas || !window.L) return;
                    const cfg = this.cityData[this.selectedCity];

                    this.map = window.L.map(this.$refs.homeMapCanvas, {
                        center: cfg.center,
                        zoom: cfg.zoom,
                        zoomControl: false,
                        attributionControl: false,
                        scrollWheelZoom: false,
                        doubleClickZoom: false,
                        boxZoom: false,
                        dragging: true,
                    });

                    window.L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
                        maxZoom: 18,
                    }).addTo(this.map);

                    this.renderCityPins();
                },

                renderCityPins() {
                    if (!this.map || !window.L) return;
                    this.markers.forEach((m) => m.remove());
                    this.markers = [];
                    if (this.routeLine) {
                        this.routeLine.remove();
                        this.routeLine = null;
                    }

                    const cfg = this.cityData[this.selectedCity];
                    const coords = cfg.pins.map((p) => [p.lat, p.lng]);

                    this.routeLine = window.L.polyline(coords, {
                        color: '#00703C',
                        weight: 2.5,
                        opacity: 0.45,
                        dashArray: '5 7',
                    }).addTo(this.map);

                    cfg.pins.forEach((pin) => {
                        const isActive = pin.key === this.activePinKey;
                        const innerVisual = pin.photo
                            ? `<img src="${pin.photo}" alt="${pin.short}" style="width:100%;height:100%;object-fit:cover;border-radius:9999px;" />`
                            : `<div style="width:100%;height:100%;border-radius:9999px;background:${pin.color};display:flex;align-items:center;justify-content:center;color:#fff;font-size:11px;font-weight:700;">!</div>`;

                        const html = `
                            <div style="position:relative;display:flex;flex-direction:column;align-items:center;cursor:pointer;transform:${isActive ? 'scale(1.1)' : 'scale(1)'};transition:transform 160ms ease;">
                                <div style="width:36px;height:36px;border-radius:9999px;padding:2px;background:#fff;border:2.5px solid ${pin.color};box-shadow:0 6px 16px -4px rgba(23,25,26,0.28);">
                                    ${innerVisual}
                                </div>
                                <span style="margin-top:3px;background:${isActive ? '#17191A' : 'rgba(23,25,26,0.88)'};color:#fff;font-size:10px;font-weight:500;padding:1.5px 6px;border-radius:6px;white-space:nowrap;box-shadow:0 2px 6px rgba(0,0,0,0.16);">
                                    ${pin.short} ${pin.rate}%
                                </span>
                            </div>
                        `;

                        const icon = window.L.divIcon({
                            html,
                            className: '',
                            iconSize: [68, 56],
                            iconAnchor: [34, 38],
                        });

                        const marker = window.L.marker([pin.lat, pin.lng], { icon }).addTo(this.map);
                        marker.on('click', () => {
                            this.activePinKey = pin.key;
                            this.renderCityPins();
                            this.map.panTo([pin.lat - 0.004, pin.lng], { animate: true, duration: 0.4 });
                        });
                        this.markers.push(marker);
                    });

                    const bounds = window.L.latLngBounds(coords);
                    this.map.fitBounds(bounds, {
                        paddingTopLeft: [56, 72],
                        paddingBottomRight: [56, 136],
                        maxZoom: 12.8,
                        animate: false,
                    });
                },

                switchCity() {
                    this.activePinKey = 'mpp';
                    if (!this.map) return;
                    this.renderCityPins();
                },
            }));
        });
    </script>
    @endpush
@endsection
