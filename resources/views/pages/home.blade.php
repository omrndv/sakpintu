@extends('layouts.app')

@section('title', 'SAKPINTU - Satu Pintu Kesiapan Layanan Publik')

@section('content')
    @vite(['resources/js/home-gsap.js'])

    <div data-home-gsap-root class="overflow-x-clip">

    <section class="home-hero-grain flex min-h-[calc(100svh-4.5rem)] items-center bg-[#FAFAF7] py-12 sm:py-16 lg:py-20">
        <div class="mx-auto max-w-7xl px-6 sm:px-10 lg:px-12">
            <div class="grid grid-cols-1 items-center gap-12 lg:grid-cols-12 lg:gap-16">

                <div class="lg:col-span-6">
                    <h1 data-gsap-hero-item class="text-[2.25rem] leading-[1.06] font-semibold tracking-[-0.03em] text-[#17191A] sm:text-[3rem] lg:text-[3.375rem]">
                        Urus layanan publik lebih cepat dan bebas pungli
                    </h1>

                    <p data-gsap-hero-item class="mt-6 max-w-xl text-[1.0625rem] leading-[1.65] text-[#4F5659]">
                        Cek syarat berkas, tarif resmi, dan urutan loket sebelum berangkat agar tidak bolak-balik.
                    </p>

                    <form data-gsap-hero-item action="{{ route('diagnose') }}" method="GET" class="mt-8 max-w-xl">
                        <div class="flex flex-col gap-2 rounded-xl border border-[#17191A]/15 bg-white p-2 shadow-[0_2px_12px_rgba(23,25,26,0.04)] sm:flex-row sm:items-center">
                            <div class="flex flex-1 items-center gap-3 px-3" data-ai-guide="home-search-input">
                                <i data-lucide="search" class="h-4 w-4 shrink-0 text-[#6E767A]"></i>
                                <input
                                    type="text"
                                    name="q"
                                    required
                                    placeholder="Mau urus apa? Contoh: KTP hilang, SIM, Paspor"
                                    class="w-full appearance-none border-0 bg-transparent py-2 text-[16px] text-[#17191A] placeholder:text-[#6E767A] focus:outline-none focus:ring-0 sm:text-[0.9375rem]"
                                >
                            </div>
                            <button type="submit" data-gsap-magnetic data-ai-guide="home-search-submit" class="btn-gov min-h-[44px] shrink-0 px-5 py-2.5 text-[0.9375rem]">
                                Cek Syarat
                                <i data-lucide="arrow-right" class="h-4 w-4"></i>
                            </button>
                        </div>
                    </form>

                    <div data-gsap-hero-item class="mt-5 flex flex-wrap items-center gap-x-6 gap-y-3">
                        <a
                            href="{{ route('dompet.ajaib') }}"
                            data-gsap-magnetic
                            data-ai-guide="home-btn-dompet"
                            class="inline-flex min-h-[40px] items-center gap-2 rounded-lg border border-[#17191A]/15 bg-white px-4 py-2 text-[0.875rem] font-medium text-[#17191A] transition-colors hover:border-[#17191A]/30 hover:bg-[#F2F1EC]"
                        >
                            <i data-lucide="wallet" class="h-4 w-4 text-[#4F5659]"></i>
                            Simulasi Urutan Dokumen
                        </a>
                        <a
                            href="{{ route('maps') }}"
                            data-ai-guide="home-card-peta"
                            class="inline-flex items-center gap-1.5 text-[0.875rem] font-medium text-[#4F5659] transition-colors hover:text-[#00703C]"
                        >
                            Lihat Peta Loket
                            <i data-lucide="arrow-up-right" class="h-4 w-4"></i>
                        </a>
                    </div>

                    <dl data-gsap-hero-item class="mt-10 grid grid-cols-3 gap-6 border-t border-[#17191A]/[0.08] pt-6">
                        <div>
                            <dt class="text-[0.75rem] text-[#6E767A]">Skor bebas pungli</dt>
                            <dd data-gsap-count="{{ $stats['clean_rate'] }}" data-gsap-suffix="%" class="font-mono-num mt-1 text-[1.25rem] font-medium text-[#17191A]">{{ $stats['clean_rate'] }}%</dd>
                        </div>
                        <div>
                            <dt class="text-[0.75rem] text-[#6E767A]">Loket terpantau</dt>
                            <dd data-gsap-count="24" data-gsap-suffix=" loket" class="font-mono-num mt-1 text-[1.25rem] font-medium text-[#17191A]">24 loket</dd>
                        </div>
                        <div>
                            <dt class="text-[0.75rem] text-[#6E767A]">Biaya layanan web</dt>
                            <dd class="font-mono-num mt-1 text-[1.25rem] font-medium text-[#17191A]">Rp 0</dd>
                        </div>
                    </dl>
                </div>

                <div class="flex items-end justify-center lg:col-span-6 lg:justify-end">
                    <div
                        x-data="heroOfficerParallax()"
                        class="relative flex w-full max-w-[360px] items-end justify-center pt-6 sm:max-w-[440px] lg:max-w-[480px]"
                        style="perspective: 1100px; mask-image: linear-gradient(to bottom, #000000 78%, transparent 100%); -webkit-mask-image: linear-gradient(to bottom, #000000 78%, transparent 100%);"
                    >

                        <div aria-hidden="true" class="home-hero-arch-enter pointer-events-none absolute inset-0">

                            <div class="absolute bottom-0 left-1/2 h-[88%] w-[82%] -translate-x-[47%]">
                                <div
                                    class="h-full w-full rounded-t-full border border-[#D6E2DC] will-change-transform"
                                    :style="outerArchStyle"
                                ></div>
                            </div>

                            <div class="absolute bottom-0 left-1/2 h-[85%] w-[82%] -translate-x-1/2">
                                <div
                                    class="home-arch-kawung h-full w-full rounded-t-full bg-[#E3EFE8] will-change-transform"
                                    :style="innerArchStyle"
                                ></div>
                            </div>
                        </div>

                        <div class="home-hero-officer-enter relative z-10 w-full">
                            <div class="home-hero-officer-float">
                                <div class="will-change-transform" :style="officerStyle">
                                    <img
                                        src="{{ asset('images/sakpintu/hero-officer.webp') }}"
                                        alt="Petugas layanan publik SAKPINTU berbaju batik memandu warga menyiapkan berkas"
                                        width="651"
                                        height="686"
                                        fetchpriority="high"
                                        decoding="async"
                                        class="block h-auto w-full select-none object-contain object-bottom"
                                    >
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section data-gsap-section="institutions" class="border-y border-[#17191A]/[0.08] bg-white pt-12 pb-14 sm:pt-14 sm:pb-16">
        <div class="mx-auto max-w-7xl px-6 sm:px-10 lg:px-12">
            @php
                $institutionLogos = [
                    ['name' => 'Dukcapil', 'scope' => 'e-KTP & KK', 'logo' => 'images/institutions/kemendagri.webp', 'alt' => 'Logo Kemendagri Dukcapil', 'wide' => false, 'w' => 28, 'h' => 28],
                    ['name' => 'Polri', 'scope' => 'STPLK & SKCK', 'logo' => 'images/institutions/polri.webp', 'alt' => 'Logo Kepolisian Negara RI', 'wide' => false, 'w' => 28, 'h' => 28],
                    ['name' => 'Imigrasi', 'scope' => 'Paspor RI', 'logo' => 'images/institutions/imigrasi.webp', 'alt' => 'Logo Direktorat Jenderal Imigrasi', 'wide' => false, 'w' => 28, 'h' => 28],
                    ['name' => 'Korlantas', 'scope' => 'SIM & Samsat', 'logo' => 'images/institutions/korlantas.webp', 'alt' => 'Logo Korlantas Polri', 'wide' => false, 'w' => 28, 'h' => 28],
                    ['name' => 'OSS · BKPM', 'scope' => 'NIB UMKM', 'logo' => 'images/institutions/bkpm.png', 'alt' => 'Logo Kementerian Investasi / BKPM', 'wide' => true, 'w' => 68, 'h' => 20],
                    ['name' => 'Ombudsman RI', 'scope' => 'Pengawasan', 'logo' => 'images/institutions/ombudsman.svg', 'alt' => 'Logo Ombudsman Republik Indonesia', 'wide' => true, 'w' => 68, 'h' => 20],
                ];
            @endphp

            <p class="mb-8 text-center text-[0.75rem] font-medium text-[#6E767A]">
                Rujukan resmi lintas instansi &amp; pengawasan publik
            </p>

            <div class="grid grid-cols-2 gap-2.5 sm:grid-cols-3 sm:gap-4 lg:grid-cols-6 lg:gap-0 lg:divide-x lg:divide-[#17191A]/[0.08]">
                @foreach ($institutionLogos as $inst)
                    <div data-gsap-inst class="flex items-center gap-2.5 rounded-xl border border-[#17191A]/[0.06] bg-[#FAFAF7]/70 px-3 py-2.5 lg:rounded-none lg:border-0 lg:bg-transparent lg:py-0 {{ $loop->first ? 'lg:pl-0 lg:pr-5' : ($loop->last ? 'lg:pl-5 lg:pr-0' : 'lg:px-5') }}">
                        <span class="flex h-8 w-9 shrink-0 items-center justify-center lg:w-auto">
                            <img
                                src="{{ asset($inst['logo']) }}"
                                alt="{{ $inst['alt'] }}"
                                width="{{ $inst['w'] }}"
                                height="{{ $inst['h'] }}"
                                class="{{ $inst['wide'] ? 'max-h-5 max-w-[2.25rem] sm:max-w-[3.25rem] lg:h-5 lg:max-w-[4.25rem]' : 'h-7 w-7' }} object-contain"
                                loading="lazy"
                                decoding="async"
                            >
                        </span>
                        <div class="min-w-0">
                            <p class="truncate text-[0.78rem] font-semibold leading-tight text-[#17191A] sm:text-[0.8125rem]">
                                {{ $inst['name'] }}
                            </p>
                            <p class="mt-0.5 truncate text-[0.7rem] leading-tight text-[#6E767A] sm:text-[0.75rem]">
                                {{ $inst['scope'] }}
                            </p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section
        data-gsap-section="features"
        x-data="{
            activeTab: 'dompet',
            tabs: {
                dompet: {
                    kicker: 'Susun syarat tanpa mengetik',
                    title: 'Simulasi Alur - susun urutan loket saat berkas hilang',
                    desc: 'Tinggal pilih kartu yang hilang (KTP, SIM, STNK, atau ATM). Urutan kantor yang harus didatangi lebih dulu langsung tersusun beserta estimasi biaya resminya.',
                    ctaLabel: 'Buka Simulasi Alur',
                    ctaUrl: '{{ route('dompet.ajaib') }}',
                    badge: 'Tampilan simpel & 3D',
                    statLabel: 'Yang Anda dapatkan',
                    statVal: '1 hari selesai',
                    items: ['Pilih berkas yang hilang hanya lewat ketukan layar', 'Urutan kantor otomatis tersusun agar tidak ditolak loket', 'Mode ringkas untuk cek checklist saat sudah di jalan']
                },
                peta: {
                    kicker: 'Pilih kantor terdekat & bersih',
                    title: 'Peta Instansi & Skor Bebas Pungli',
                    desc: 'Bandingkan kantor layanan terdekat lengkap dengan skor kebersihan dari laporan warga (Aman, Waspada, Rawan, Kritis) beserta rute tercepatnya.',
                    ctaLabel: 'Buka Peta Instansi',
                    ctaUrl: '{{ route('maps') }}',
                    badge: '24 instansi · 5 kota',
                    statLabel: 'Skor MPP Semarang',
                    statVal: '96% bersih',
                    items: ['Rute otomatis untuk motor, mobil, atau jalan kaki', 'Info kendala loket terbaru (misal blanko habis atau antre)', 'Rute alternatif otomatis jika kantor yang dituju tutup']
                },
                berkas: {
                    kicker: 'Privasi aman di HP Anda',
                    title: 'Cek Foto Berkas & Buat Surat Resmi A4',
                    desc: 'Periksa apakah foto KTP buram atau terlalu besar, lalu perkecil ke ≤200KB langsung di browser tanpa dikirim ke server. Lanjut cetak surat kehilangan, kuasa, atau domisili gratis.',
                    ctaLabel: 'Cek Foto Berkas',
                    ctaUrl: '{{ route('inspector') }}',
                    badge: 'Tidak diunggah ke server',
                    statLabel: 'Target ukuran',
                    statVal: '≤ 200 KB',
                    items: ['Deteksi otomatis foto buram dan kurang cahaya', 'Kompres 1-klik siap unggah ke M-Paspor atau IKD', 'Buat & cetak PDF surat resmi ukuran A4 siap tanda tangan']
                },
                saka: {
                    kicker: 'Pemandu suara & tanya jawab',
                    title: 'Asisten Suara Saka & Panduan Warga',
                    desc: 'Tanya langsung pakai suara Bahasa Indonesia. Saka memandu langkah di layar satu per satu, bisa disambungkan ke petugas CS manusia, dan dilengkapi 13 panduan praktis.',
                    ctaLabel: 'Buka Pusat Edukasi',
                    ctaUrl: '{{ route('edukasi.index') }}',
                    badge: '13 panduan · Suara AI',
                    statLabel: 'Akses warga',
                    statVal: 'Tanpa login',
                    items: ['Panduan suara & sorot layar otomatis lintas halaman', 'Bisa langsung disambungkan ke petugas CS manusia', 'Latihan 3 simulasi kasus sebelum datang ke loket']
                }
            }
        }"
        class="bg-[#FAFAF7] py-20 sm:py-24 lg:py-32"
    >
        <div class="mx-auto max-w-7xl px-6 sm:px-10 lg:px-12">
            <div class="max-w-2xl">
                <h2 data-gsap-feature-header class="text-[1.75rem] leading-[1.14] font-semibold tracking-[-0.025em] text-[#17191A] sm:text-[2.25rem]">
                    Semua kebutuhan sebelum ke loket dalam satu tempat
                </h2>
                <p data-gsap-feature-header class="mt-4 text-[1rem] leading-relaxed text-[#4F5659]">
                    Dari urutan syarat dan pengecekan foto berkas hingga pengawasan tarif resmi lintas-instansi.
                </p>
            </div>

            <div class="mt-10 grid grid-cols-2 gap-2 border-b border-[#17191A]/10 pb-3 sm:flex sm:flex-wrap sm:items-center sm:gap-8 sm:pb-0">
                <button
                    type="button"
                    data-gsap-feature-tab
                    @click="activeTab = 'dompet'"
                    class="rounded-lg border px-3.5 py-2.5 text-left text-[0.875rem] font-medium transition-colors sm:rounded-none sm:border-0 sm:border-b-2 sm:px-0 sm:py-3.5"
                    :class="activeTab === 'dompet' ? 'border-[#00703C] bg-[#EAF4EE] text-[#005A30] sm:bg-transparent sm:text-[#17191A]' : 'border-[#17191A]/10 bg-white text-[#4F5659] hover:text-[#17191A] sm:border-transparent sm:bg-transparent'"
                >
                    Simulasi Alur
                </button>
                <button
                    type="button"
                    data-gsap-feature-tab
                    @click="activeTab = 'peta'"
                    class="rounded-lg border px-3.5 py-2.5 text-left text-[0.875rem] font-medium transition-colors sm:rounded-none sm:border-0 sm:border-b-2 sm:px-0 sm:py-3.5"
                    :class="activeTab === 'peta' ? 'border-[#00703C] bg-[#EAF4EE] text-[#005A30] sm:bg-transparent sm:text-[#17191A]' : 'border-[#17191A]/10 bg-white text-[#4F5659] hover:text-[#17191A] sm:border-transparent sm:bg-transparent'"
                >
                    Peta Radar 4 Warna
                </button>
                <button
                    type="button"
                    data-gsap-feature-tab
                    @click="activeTab = 'berkas'"
                    class="rounded-lg border px-3.5 py-2.5 text-left text-[0.875rem] font-medium transition-colors sm:rounded-none sm:border-0 sm:border-b-2 sm:px-0 sm:py-3.5"
                    :class="activeTab === 'berkas' ? 'border-[#00703C] bg-[#EAF4EE] text-[#005A30] sm:bg-transparent sm:text-[#17191A]' : 'border-[#17191A]/10 bg-white text-[#4F5659] hover:text-[#17191A] sm:border-transparent sm:bg-transparent'"
                >
                    Cek Berkas &amp; Surat A4
                </button>
                <button
                    type="button"
                    data-gsap-feature-tab
                    @click="activeTab = 'saka'"
                    class="rounded-lg border px-3.5 py-2.5 text-left text-[0.875rem] font-medium transition-colors sm:rounded-none sm:border-0 sm:border-b-2 sm:px-0 sm:py-3.5"
                    :class="activeTab === 'saka' ? 'border-[#00703C] bg-[#EAF4EE] text-[#005A30] sm:bg-transparent sm:text-[#17191A]' : 'border-[#17191A]/10 bg-white text-[#4F5659] hover:text-[#17191A] sm:border-transparent sm:bg-transparent'"
                >
                    Saka AI &amp; Edukasi
                </button>
            </div>

            <div data-gsap-feature-panel class="mt-12 grid grid-cols-1 items-center gap-10 lg:grid-cols-12 lg:gap-16">
                <div data-gsap-feature-card class="lg:col-span-5">
                    <h3 class="text-[1.5rem] leading-[1.18] font-semibold tracking-[-0.02em] text-[#17191A] sm:text-[1.875rem]" x-text="tabs[activeTab].title"></h3>
                    <p class="mt-4 text-[0.9375rem] leading-[1.65] text-[#4F5659]" x-text="tabs[activeTab].desc"></p>

                    <div class="mt-8">
                        <a :href="tabs[activeTab].ctaUrl" class="btn-gov min-h-[44px] px-5 py-2.5 text-[0.9375rem]">
                            <span x-text="tabs[activeTab].ctaLabel"></span>
                            <i data-lucide="arrow-right" class="h-4 w-4"></i>
                        </a>
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-6 sm:grid-cols-12 lg:col-span-7">
                    <div data-gsap-feature-card class="flex flex-col justify-between rounded-2xl border border-[#17191A]/[0.08] bg-white p-6 sm:col-span-7 sm:p-8">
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

                    <div data-gsap-feature-card class="flex flex-col justify-between rounded-2xl border border-[#17191A]/[0.08] bg-white p-6 sm:col-span-5 sm:p-7">

                        <div x-show="activeTab === 'dompet'" class="flex h-full flex-col justify-between gap-5">
                            <div>
                                <div class="flex items-center justify-between border-b border-[#17191A]/[0.08] pb-3.5">
                                    <span class="text-[0.75rem] font-medium text-[#6E767A]">Pratinjau alat</span>
                                    <span class="font-mono-num rounded bg-[#EAF4EE] px-2 py-0.5 text-[0.6875rem] font-medium text-[#005A30]">2 berkas dipilih</span>
                                </div>
                                <p class="mt-4 text-[0.8125rem] font-medium text-[#17191A]">Pilih yang hilang:</p>
                                <div class="mt-2.5 flex flex-wrap gap-2">
                                    <span class="inline-flex items-center gap-1.5 rounded-lg border border-[#00703C]/30 bg-[#EAF4EE] px-3 py-1.5 text-[0.75rem] font-medium text-[#005A30]">✓ e-KTP</span>
                                    <span class="inline-flex items-center gap-1.5 rounded-lg border border-[#00703C]/30 bg-[#EAF4EE] px-3 py-1.5 text-[0.75rem] font-medium text-[#005A30]">✓ SIM C</span>
                                    <span class="inline-flex items-center gap-1.5 rounded-lg border border-[#17191A]/10 bg-[#FAFAF7] px-3 py-1.5 text-[0.75rem] text-[#6E767A]">+ STNK</span>
                                    <span class="inline-flex items-center gap-1.5 rounded-lg border border-[#17191A]/10 bg-[#FAFAF7] px-3 py-1.5 text-[0.75rem] text-[#6E767A]">+ Kartu ATM</span>
                                </div>
                            </div>
                            <div class="rounded-xl border border-[#17191A]/[0.08] bg-[#FAFAF7] p-3.5">
                                <p class="text-[0.6875rem] font-medium text-[#6E767A]">Urutan otomatis:</p>
                                <p class="mt-1 text-[0.8125rem] font-semibold text-[#17191A]">1. Polsek → 2. Dukcapil → 3. Satpas</p>
                            </div>
                        </div>

                        <div x-show="activeTab === 'peta'" x-cloak class="flex h-full flex-col justify-between gap-4">
                            <div class="flex items-center justify-between border-b border-[#17191A]/[0.08] pb-3.5">
                                <span class="text-[0.75rem] font-medium text-[#6E767A]">Indikator warna loket</span>
                                <span class="font-mono-num text-[0.75rem] font-medium text-[#005A30]">4 zona</span>
                            </div>
                            <div class="space-y-2.5">
                                <div class="flex items-center justify-between rounded-lg bg-[#FAFAF7] px-3 py-2">
                                    <span class="inline-flex items-center gap-2 text-[0.8125rem] font-medium text-[#17191A]"><span class="h-2.5 w-2.5 rounded-full bg-[#00703C]"></span>Aman</span>
                                    <span class="font-mono-num text-[0.75rem] font-medium text-[#005A30]">90-100%</span>
                                </div>
                                <div class="flex items-center justify-between rounded-lg bg-[#FAFAF7] px-3 py-2">
                                    <span class="inline-flex items-center gap-2 text-[0.8125rem] font-medium text-[#17191A]"><span class="h-2.5 w-2.5 rounded-full bg-[#B4690E]"></span>Waspada</span>
                                    <span class="font-mono-num text-[0.75rem] font-medium text-[#8A5A10]">70-89%</span>
                                </div>
                                <div class="flex items-center justify-between rounded-lg bg-[#FAFAF7] px-3 py-2">
                                    <span class="inline-flex items-center gap-2 text-[0.8125rem] font-medium text-[#17191A]"><span class="h-2.5 w-2.5 rounded-full bg-[#D4351C]"></span>Rawan</span>
                                    <span class="font-mono-num text-[0.75rem] font-medium text-[#B42318]">40-69%</span>
                                </div>
                                <div class="flex items-center justify-between rounded-lg bg-[#FAFAF7] px-3 py-2">
                                    <span class="inline-flex items-center gap-2 text-[0.8125rem] font-medium text-[#17191A]"><span class="h-2.5 w-2.5 rounded-full bg-[#17191A]"></span>Kritis</span>
                                    <span class="font-mono-num text-[0.75rem] font-medium text-[#17191A]">&lt; 40%</span>
                                </div>
                            </div>
                        </div>

                        <div x-show="activeTab === 'berkas'" x-cloak class="flex h-full flex-col justify-between gap-4">
                            <div class="flex items-center justify-between border-b border-[#17191A]/[0.08] pb-3.5">
                                <span class="text-[0.75rem] font-medium text-[#6E767A]">Contoh hasil cek</span>
                                <span class="font-mono-num rounded bg-[#EAF4EE] px-2 py-0.5 text-[0.6875rem] font-medium text-[#005A30]">Siap unggah</span>
                            </div>
                            <div class="rounded-xl border border-[#17191A]/[0.08] bg-[#FAFAF7] p-4">
                                <p class="text-[0.75rem] text-[#6E767A]">foto-ktp.jpg</p>
                                <div class="mt-2 flex items-center gap-2.5">
                                    <span class="font-mono-num text-[0.875rem] text-[#6E767A] line-through">1.8 MB</span>
                                    <span class="text-[#6E767A]">→</span>
                                    <span class="font-mono-num text-[1rem] font-semibold text-[#005A30]">142 KB</span>
                                </div>
                                <p class="mt-1.5 text-[0.75rem] text-[#4F5659]">Ketajaman &amp; cahaya jelas</p>
                            </div>
                            <div class="flex items-center justify-between rounded-xl border border-[#17191A]/[0.08] bg-[#FAFAF7] px-4 py-3">
                                <span class="text-[0.8125rem] font-medium text-[#17191A]">Template Surat A4</span>
                                <span class="font-mono-num text-[0.75rem] font-medium text-[#005A30]">PDF Gratis</span>
                            </div>
                        </div>

                        <div x-show="activeTab === 'saka'" x-cloak class="flex h-full flex-col justify-between gap-4">
                            <div class="flex items-center justify-between border-b border-[#17191A]/[0.08] pb-3.5">
                                <span class="text-[0.75rem] font-medium text-[#6E767A]">Contoh tanya Saka</span>
                                <span class="font-mono-num text-[0.75rem] font-medium text-[#005A30]">Suara &amp; Teks</span>
                            </div>
                            <div class="space-y-3">
                                <div class="ml-6 rounded-xl rounded-br-sm bg-[#17191A] px-3.5 py-2.5 text-[0.8125rem] text-white">
                                    "KTP saya hilang, harus ke mana dulu?"
                                </div>
                                <div class="mr-4 rounded-xl rounded-bl-sm border border-[#00703C]/20 bg-[#EAF4EE]/60 px-3.5 py-2.5 text-[0.8125rem] leading-relaxed text-[#17191A]">
                                    1. Buat surat kehilangan di Polsek (Rp 0), lalu 2. Cetak e-KTP di Dukcapil (Rp 0).
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section
        data-gsap-section="radar"
        x-data="homeRadarMap({
            mppImg: '{{ asset('images/offices/mpp-thumb.webp') }}',
            dukcapilImg: '{{ asset('images/offices/dukcapil-thumb.webp') }}',
            satpasImg: '{{ asset('images/offices/satpas-thumb.webp') }}',
            mapSemarang: '{{ asset('images/maps/home-semarang.webp') }}',
            mapJakarta: '{{ asset('images/maps/home-jakarta.webp') }}',
            mapBandung: '{{ asset('images/maps/home-bandung.webp') }}',
            mapSurabaya: '{{ asset('images/maps/home-surabaya.webp') }}',
            mapYogyakarta: '{{ asset('images/maps/home-yogyakarta.webp') }}',
        })"
        class="border-y border-[#17191A]/[0.08] bg-[#F2F1EC] py-20 sm:py-24 lg:py-32"
    >
        <div class="mx-auto max-w-7xl px-6 sm:px-10 lg:px-12">
            <div class="grid grid-cols-1 items-center gap-12 lg:grid-cols-12 lg:gap-16">

                <div data-gsap-radar-map class="lg:col-span-6">
                    <div class="relative isolate z-0 overflow-hidden rounded-2xl border border-[#17191A]/10 bg-[#EAE9E4] shadow-[0_12px_32px_-16px_rgba(23,25,26,0.14)]">
                        <div class="relative h-[380px] w-full overflow-hidden sm:h-[420px]">
                            <template x-if="!interactiveMode">
                                <div class="absolute top-1/2 left-1/2 aspect-[3/2] min-h-full min-w-full -translate-x-1/2 -translate-y-1/2">
                                    <img
                                        :src="cityData[selectedCity].staticImg"
                                        :alt="`Peta Radar ${selectedCity}`"
                                        width="720"
                                        height="480"
                                        loading="lazy"
                                        decoding="async"
                                        class="h-full w-full select-none object-cover"
                                    >
                                    <svg
                                        class="pointer-events-none absolute inset-0 h-full w-full"
                                        viewBox="0 0 100 100"
                                        preserveAspectRatio="none"
                                        aria-hidden="true"
                                    >
                                        <polyline
                                            :points="routePolylinePoints()"
                                            fill="none"
                                            stroke="#00703C"
                                            stroke-width="0.85"
                                            stroke-opacity="0.7"
                                            stroke-dasharray="1.8 2.1"
                                            vector-effect="non-scaling-stroke"
                                            style="stroke-width: 3px; stroke-dasharray: 6 8;"
                                        />
                                    </svg>
                                    <template x-for="pin in cityData[selectedCity].pins" :key="`${selectedCity}-${pin.key}`">
                                        <button
                                            type="button"
                                            @click="selectStaticPin(pin.key)"
                                            :style="`left:${pin.x}%; top:${pin.y}%;`"
                                            :class="pin.key === activePinKey ? 'z-20 scale-110' : 'z-10 hover:scale-105'"
                                            class="absolute -translate-x-1/2 -translate-y-[68%] flex flex-col items-center transition-transform duration-150 focus:outline-none"
                                            :aria-label="`${pin.name} ${pin.rate}%`"
                                        >
                                            <span
                                                class="flex h-9 w-9 items-center justify-center overflow-hidden rounded-full bg-white p-0.5 shadow-[0_6px_16px_-4px_rgba(23,25,26,0.28)]"
                                                :style="`border: 2.5px solid ${pin.color};`"
                                            >
                                                <template x-if="pin.photo">
                                                    <img :src="pin.photo" :alt="pin.short" width="32" height="32" loading="lazy" decoding="async" class="h-full w-full rounded-full object-cover">
                                                </template>
                                                <template x-if="!pin.photo">
                                                    <span class="flex h-full w-full items-center justify-center rounded-full text-[11px] font-bold text-white" :style="`background:${pin.color};`">!</span>
                                                </template>
                                            </span>
                                            <span
                                                class="mt-1 whitespace-nowrap rounded-md px-1.5 py-0.5 text-[10px] font-medium text-white shadow-[0_2px_6px_rgba(0,0,0,0.16)]"
                                                :style="`background:${pin.key === activePinKey ? '#17191A' : 'rgba(23,25,26,0.88)'};`"
                                                x-text="`${pin.short} ${pin.rate}%`"
                                            ></span>
                                        </button>
                                    </template>
                                </div>
                            </template>
                            <div x-show="interactiveMode" x-ref="homeMapCanvas" class="h-full w-full"></div>
                        </div>

                        <div class="pointer-events-none absolute top-4 left-4 z-[450] inline-flex items-center gap-2 rounded-lg border border-[#17191A]/10 bg-white/95 px-3 py-1.5 text-[0.75rem] font-medium text-[#17191A] shadow-xs backdrop-blur-xs">
                            <span class="h-2 w-2 rounded-full bg-[#00703C]"></span>
                            <span x-text="`Peta Radar · ${selectedCity}`"></span>
                        </div>

                        <button
                            type="button"
                            x-show="!interactiveMode"
                            @click="enableInteractiveMap()"
                            :disabled="loadingMap"
                            class="absolute top-4 right-4 z-[450] inline-flex items-center gap-1.5 rounded-lg border border-[#17191A]/10 bg-white/95 px-2.5 py-1.5 text-[0.72rem] font-medium text-[#17191A] shadow-xs backdrop-blur-xs transition-colors hover:bg-white"
                        >
                            <i data-lucide="maximize-2" class="h-3.5 w-3.5 text-[#00703C]"></i>
                            <span x-text="loadingMap ? 'Memuat...' : 'Geser peta'"></span>
                        </button>

                        <div class="absolute inset-x-4 bottom-4 z-[450] rounded-xl border border-[#17191A]/10 bg-white/95 p-4 shadow-md backdrop-blur-md">
                            <div class="flex items-start justify-between gap-3">
                                <div class="flex min-w-0 items-center gap-3">
                                    <img
                                        x-show="activePinData().photo"
                                        :src="activePinData().photo"
                                        :alt="activePinData().name"
                                        width="44"
                                        height="44"
                                        loading="lazy"
                                        decoding="async"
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

                <div data-gsap-radar-copy class="lg:col-span-6">
                    <h2 class="text-[1.75rem] leading-[1.14] font-semibold tracking-[-0.025em] text-[#17191A] sm:text-[2.25rem]">
                        Cek zona aman dan rute loket sebelum berangkat
                    </h2>
                    <p class="mt-4 text-[1rem] leading-relaxed text-[#4F5659]">
                        Pilih kota untuk memindahkan peta langsung - klik pin instansi atau cari urusan Anda untuk melihat rute loket bebas pungli.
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
                                aria-label="Lihat Peta & Rute Instansi"
                                class="btn-gov min-h-[46px] shrink-0 whitespace-nowrap px-4 py-3 text-[0.875rem]"
                            >
                                <i data-lucide="search" class="h-4 w-4"></i>
                                <span>Lihat Peta</span>
                            </button>
                        </div>
                    </form>

                    <div class="mt-6 flex flex-wrap items-center gap-x-5 gap-y-2.5 text-[0.8125rem] text-[#4F5659]">
                        <span data-gsap-legend class="inline-flex items-center gap-2"><span class="h-2.5 w-2.5 rounded-full bg-[#00703C]"></span> Aman (90-100%)</span>
                        <span data-gsap-legend class="inline-flex items-center gap-2"><span class="h-2.5 w-2.5 rounded-full bg-[#C27803]"></span> Waspada (70-89%)</span>
                        <span data-gsap-legend class="inline-flex items-center gap-2"><span class="h-2.5 w-2.5 rounded-full bg-[#C81E1E]"></span> Rawan (40-69%)</span>
                        <span data-gsap-legend class="inline-flex items-center gap-2"><span class="h-2.5 w-2.5 rounded-full bg-[#17191A]"></span> Kritis (&lt;40%)</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section data-gsap-section="usecases" class="bg-[#FAFAF7] py-20 sm:py-24 lg:py-32">
        <div class="mx-auto max-w-7xl px-6 sm:px-10 lg:px-12">
            <div class="max-w-2xl">
                <h2 data-gsap-usecase-header class="text-[1.75rem] leading-[1.14] font-semibold tracking-[-0.025em] text-[#17191A] sm:text-[2.25rem]">
                    Pilih keperluan yang sering diurus
                </h2>
                <p data-gsap-usecase-header class="mt-4 text-[1rem] leading-relaxed text-[#4F5659]">
                    Klik salah satu situasi di bawah untuk langsung melihat syarat dan tarif resminya.
                </p>
            </div>

            <div class="mt-12 grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4 lg:gap-8">
                <a data-gsap-usecase-card href="{{ route('dompet.ajaib') }}" class="card-spring group flex flex-col overflow-hidden rounded-2xl border border-[#17191A]/[0.08] bg-white">
                    <div class="aspect-[16/10] overflow-hidden bg-[#F2F1EC]">
                        <img src="{{ asset('images/sakpintu/usecase-ktp.webp') }}" alt="Dompet & KTP hilang" width="900" height="675" loading="lazy" decoding="async" class="h-full w-full object-cover transition-transform duration-300 group-hover:scale-[1.03]">
                    </div>
                    <div class="flex flex-1 flex-col p-6">
                        <h3 class="text-[1.0625rem] font-semibold text-[#17191A]">Dompet &amp; KTP hilang</h3>
                        <p class="mt-2 text-[0.875rem] leading-relaxed text-[#4F5659]">Urutan otomatis Polsek → Dukcapil → Satpas → Samsat.</p>
                    </div>
                </a>

                <a data-gsap-usecase-card href="{{ route('diagnose', ['q' => 'Buat SIM C baru']) }}" class="card-spring group flex flex-col overflow-hidden rounded-2xl border border-[#17191A]/[0.08] bg-white">
                    <div class="aspect-[16/10] overflow-hidden bg-[#F2F1EC]">
                        <img src="{{ asset('images/sakpintu/usecase-sim.webp') }}" alt="Buat & perpanjang SIM" width="900" height="675" loading="lazy" decoding="async" class="h-full w-full object-cover transition-transform duration-300 group-hover:scale-[1.03]">
                    </div>
                    <div class="flex flex-1 flex-col p-6">
                        <h3 class="text-[1.0625rem] font-semibold text-[#17191A]">Buat &amp; perpanjang SIM</h3>
                        <p class="mt-2 text-[0.875rem] leading-relaxed text-[#4F5659]">Cek tarif PP 76/2020 dan rute klinik kesehatan ke Satpas.</p>
                    </div>
                </a>

                <a data-gsap-usecase-card href="{{ route('diagnose', ['q' => 'Bikin Paspor baru dan SKCK untuk beasiswa']) }}" class="card-spring group flex flex-col overflow-hidden rounded-2xl border border-[#17191A]/[0.08] bg-white">
                    <div class="aspect-[16/10] overflow-hidden bg-[#F2F1EC]">
                        <img src="{{ asset('images/sakpintu/usecase-paspor.webp') }}" alt="Paspor & SKCK" width="900" height="675" loading="lazy" decoding="async" class="h-full w-full object-cover transition-transform duration-300 group-hover:scale-[1.03]">
                    </div>
                    <div class="flex flex-1 flex-col p-6">
                        <h3 class="text-[1.0625rem] font-semibold text-[#17191A]">Paspor &amp; SKCK</h3>
                        <p class="mt-2 text-[0.875rem] leading-relaxed text-[#4F5659]">Siapkan foto berkas siap unggah untuk portal M-Paspor &amp; Presisi.</p>
                    </div>
                </a>

                <a data-gsap-usecase-card href="{{ route('diagnose', ['q' => 'Daftar NIB UMKM gratis lewat OSS']) }}" class="card-spring group flex flex-col overflow-hidden rounded-2xl border border-[#17191A]/[0.08] bg-white">
                    <div class="aspect-[16/10] overflow-hidden bg-[#F2F1EC]">
                        <img src="{{ asset('images/sakpintu/usecase-nib.webp') }}" alt="Izin usaha NIB UMKM" width="900" height="675" loading="lazy" decoding="async" class="h-full w-full object-cover transition-transform duration-300 group-hover:scale-[1.03]">
                    </div>
                    <div class="flex flex-1 flex-col p-6">
                        <h3 class="text-[1.0625rem] font-semibold text-[#17191A]">Izin usaha NIB UMKM</h3>
                        <p class="mt-2 text-[0.875rem] leading-relaxed text-[#4F5659]">Daftar mandiri OSS atau dibantu gratis di loket MPP terdekat.</p>
                    </div>
                </a>
            </div>
        </div>
    </section>

    <section
        data-gsap-section="faq"
        x-data="{ openFaq: 0 }"
        class="border-t border-[#17191A]/[0.08] bg-[#F2F1EC] py-20 sm:py-24 lg:py-32"
    >
        <div class="mx-auto max-w-7xl px-6 sm:px-10 lg:px-12">
            <div class="grid grid-cols-1 gap-12 lg:grid-cols-12 lg:gap-16">
                <div data-gsap-faq-left class="lg:col-span-5">
                    <h2 class="text-[1.75rem] leading-[1.15] font-semibold tracking-[-0.025em] text-[#17191A] sm:text-[2.125rem]">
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

                <div data-gsap-faq-right class="divide-y divide-[#17191A]/[0.08] rounded-2xl border border-[#17191A]/[0.08] bg-white px-6 py-2 sm:px-8 lg:col-span-7">
                    @php
                        $homeFaqs = [
                            [
                                'q' => 'Apakah SAKPINTU gratis dan harus login dulu?',
                                'a' => '100% gratis. Anda bisa langsung memakai Cek Syarat, Simulasi Alur, Cek Berkas, Surat A4, Peta Loket, dan Pusat Edukasi tanpa login. Login hanya diperlukan jika ingin melacak tiket laporan atau navigasi ke lokasi.',
                            ],
                            [
                                'q' => 'Apakah foto KTP / KK saya aman saat memakai Cek Berkas?',
                                'a' => 'Sangat aman. Pemeriksaan ketajaman dan pengecilan ukuran ≤200KB diproses 100% langsung di perangkat Anda - foto tidak pernah dikirim ke server.',
                            ],
                            [
                                'q' => 'Bagaimana cara kerja Peta Radar 4 Warna?',
                                'a' => 'Setiap instansi dinilai berdasarkan laporan warga yang sudah diverifikasi petugas untuk mencegah laporan palsu: Hijau (90-100% aman), Kuning (70-89% waspada), Merah (40-69% rawan), dan Hitam (<40% kritis).',
                            ],
                            [
                                'q' => 'Apakah orang tua atau lansia mudah menggunakan SAKPINTU?',
                                'a' => 'Ya. Tulisannya besar dan jelas, tersedia mode tampilan ringkas, serta pemandu suara Saka yang bisa diajak bicara langsung dalam Bahasa Indonesia.',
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
    </div>

    @push('scripts')
    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('homeRadarMap', (imgs) => ({
                selectedCity: 'Semarang',
                selectedGoal: 'dompet hilang',
                activePinKey: 'mpp',
                interactiveMode: false,
                loadingMap: false,
                map: null,
                markers: [],
                routeLine: null,

                cityData: {
                    Semarang: {
                        staticImg: imgs.mapSemarang,
                        center: [-6.9935, 110.4285],
                        zoom: 12.6,
                        pins: [
                            { key: 'mpp', short: 'MPP', name: 'Mal Pelayanan Publik (MPP) Semarang', rate: 96, color: '#00703C', badgeClass: 'bg-[#EAF4EE] text-[#005A30]', lat: -6.9825, lng: 110.4126, x: 41.67, y: 27.48, photo: imgs.mppImg, note: 'Antrean digital tertib, layanan Adminduk & OSS gratis Rp 0.' },
                            { key: 'dukcapil', short: 'Dukcapil', name: 'Disdukcapil Kota Semarang', rate: 92, color: '#00703C', badgeClass: 'bg-[#EAF4EE] text-[#005A30]', lat: -6.9950, lng: 110.4437, x: 54.25, y: 35.12, photo: imgs.dukcapilImg, note: 'Cetak ulang e-KTP & KK gratis 100%, bawa STPLK jika hilang.' },
                            { key: 'satpas', short: 'Satpas', name: 'Satpas Polrestabes Semarang', rate: 76, color: '#C27803', badgeClass: 'bg-amber-100 text-amber-900', lat: -7.0160, lng: 110.4538, x: 58.33, y: 47.96, photo: imgs.satpasImg, note: 'Bayar PNBP resmi lewat BRI VA, waspadai calo di area luar.' },
                            { key: 'polsek', short: 'Polsek', name: 'Polsek Tembalang (SPKT & SKCK)', rate: 58, color: '#C81E1E', badgeClass: 'bg-red-100 text-red-900', lat: -7.0330, lng: 110.4280, x: 47.90, y: 58.35, photo: '', note: 'Waspadai pungutan tidak resmi untuk STPLK yang seharusnya Rp 0.' },
                        ],
                    },
                    Jakarta: {
                        staticImg: imgs.mapJakarta,
                        center: [-6.2088, 106.8456],
                        zoom: 12.2,
                        pins: [
                            { key: 'mpp', short: 'MPP', name: 'Mal Pelayanan Publik DKI Jakarta', rate: 95, color: '#00703C', badgeClass: 'bg-[#EAF4EE] text-[#005A30]', lat: -6.2215, lng: 106.8325, x: 64.87, y: 61.38, photo: imgs.mppImg, note: 'Layanan terpadu KTP, OSS, & izin usaha gratis dan transparan.' },
                            { key: 'dukcapil', short: 'Dukcapil', name: 'Disdukcapil Provinsi DKI Jakarta', rate: 91, color: '#00703C', badgeClass: 'bg-[#EAF4EE] text-[#005A30]', lat: -6.1785, lng: 106.7985, x: 51.11, y: 35.13, photo: imgs.dukcapilImg, note: 'Pelayanan Adminduk cepat & tanpa pungutan.' },
                            { key: 'satpas', short: 'Satpas', name: 'Satpas SIM Daan Mogot', rate: 74, color: '#C27803', badgeClass: 'bg-amber-100 text-amber-900', lat: -6.1610, lng: 106.7590, x: 35.13, y: 24.45, photo: imgs.satpasImg, note: 'Gunakan loket resmi BRI, hindari calo di luar gerbang.' },
                            { key: 'polsek', short: 'Polsek', name: 'SPKT Polsek Metro Setiabudi', rate: 62, color: '#C81E1E', badgeClass: 'bg-red-100 text-red-900', lat: -6.2125, lng: 106.8275, x: 62.84, y: 55.89, photo: '', note: 'Surat kehilangan STPLK gratis Rp 0 sesuai aturan.' },
                        ],
                    },
                    Bandung: {
                        staticImg: imgs.mapBandung,
                        center: [-6.9175, 107.6191],
                        zoom: 12.6,
                        pins: [
                            { key: 'mpp', short: 'MPP', name: 'Mal Pelayanan Publik Kota Bandung', rate: 96, color: '#00703C', badgeClass: 'bg-[#EAF4EE] text-[#005A30]', lat: -6.9125, lng: 107.6305, x: 58.21, y: 54.53, photo: imgs.mppImg, note: 'Antrean online rapi & bebas pungli.' },
                            { key: 'dukcapil', short: 'Dukcapil', name: 'Disdukcapil Kota Bandung', rate: 90, color: '#00703C', badgeClass: 'bg-[#EAF4EE] text-[#005A30]', lat: -6.9165, lng: 107.6245, x: 53.36, y: 59.42, photo: imgs.dukcapilImg, note: 'Cetak e-KTP & KK gratis 100%.' },
                            { key: 'satpas', short: 'Satpas', name: 'Satpas Polrestabes Bandung', rate: 78, color: '#C27803', badgeClass: 'bg-amber-100 text-amber-900', lat: -6.9142, lng: 107.6102, x: 41.79, y: 56.61, photo: imgs.satpasImg, note: 'Pastikan bayar PNBP resmi di kasir bank.' },
                            { key: 'polsek', short: 'Polsek', name: 'SPKT Polsek Coblong', rate: 60, color: '#C81E1E', badgeClass: 'bg-red-100 text-red-900', lat: -6.8895, lng: 107.6145, x: 45.27, y: 26.41, photo: '', note: 'Penerbitan STPLK resmi Rp 0.' },
                        ],
                    },
                    Surabaya: {
                        staticImg: imgs.mapSurabaya,
                        center: [-7.2575, 112.7521],
                        zoom: 12.5,
                        pins: [
                            { key: 'mpp', short: 'MPP', name: 'MPP Siola Kota Surabaya', rate: 97, color: '#00703C', badgeClass: 'bg-[#EAF4EE] text-[#005A30]', lat: -7.2563, lng: 112.7378, x: 47.41, y: 46.34, photo: imgs.mppImg, note: 'Salah satu MPP tercepat & terbersih di Indonesia.' },
                            { key: 'dukcapil', short: 'Dukcapil', name: 'Disdukcapil Kota Surabaya', rate: 93, color: '#00703C', badgeClass: 'bg-[#EAF4EE] text-[#005A30]', lat: -7.2565, lng: 112.7385, x: 47.98, y: 46.59, photo: imgs.dukcapilImg, note: 'Layanan Adminduk digital Klampid New Generation gratis.' },
                            { key: 'satpas', short: 'Satpas', name: 'Satpas Colombo Surabaya', rate: 79, color: '#C27803', badgeClass: 'bg-amber-100 text-amber-900', lat: -7.2325, lng: 112.7275, x: 39.08, y: 17.22, photo: imgs.satpasImg, note: 'Ikuti antrean resmi & pembayaran BRI VA.' },
                            { key: 'polsek', short: 'Polsek', name: 'SPKT Polsek Gubeng', rate: 64, color: '#C81E1E', badgeClass: 'bg-red-100 text-red-900', lat: -7.2745, lng: 112.7545, x: 60.92, y: 68.61, photo: '', note: 'Surat kehilangan STPLK gratis Rp 0.' },
                        ],
                    },
                    Yogyakarta: {
                        staticImg: imgs.mapYogyakarta,
                        center: [-7.7956, 110.3695],
                        zoom: 13,
                        pins: [
                            { key: 'mpp', short: 'MPP', name: 'Mal Pelayanan Publik Kota Yogyakarta', rate: 96, color: '#00703C', badgeClass: 'bg-[#EAF4EE] text-[#005A30]', lat: -7.8012, lng: 110.3910, x: 60.40, y: 53.57, photo: imgs.mppImg, note: 'Layanan ramah lansia, tertib, dan gratis.' },
                            { key: 'dukcapil', short: 'Dukcapil', name: 'Disdukcapil Kota Yogyakarta', rate: 94, color: '#00703C', badgeClass: 'bg-[#EAF4EE] text-[#005A30]', lat: -7.8005, lng: 110.3915, x: 60.80, y: 52.72, photo: imgs.dukcapilImg, note: 'Cetak e-KTP & KK cepat tanpa biaya tambahan.' },
                            { key: 'satpas', short: 'Satpas', name: 'Satpas Polresta Yogyakarta', rate: 82, color: '#C27803', badgeClass: 'bg-amber-100 text-amber-900', lat: -7.8015, lng: 110.3648, x: 39.20, y: 53.94, photo: imgs.satpasImg, note: 'Pembayaran PNBP SIM transparan via loket bank.' },
                            { key: 'polsek', short: 'Polsek', name: 'SPKT Polsek Gondokusuman', rate: 66, color: '#C81E1E', badgeClass: 'bg-red-100 text-red-900', lat: -7.7835, lng: 110.3820, x: 53.11, y: 31.89, photo: '', note: 'STPLK resmi Rp 0.' },
                        ],
                    },
                },

                activePinData() {
                    const list = this.cityData[this.selectedCity]?.pins || [];
                    return list.find((p) => p.key === this.activePinKey) || list[0];
                },

                routePolylinePoints() {
                    const list = this.cityData[this.selectedCity]?.pins || [];
                    return list.map((p) => `${p.x},${p.y}`).join(' ');
                },

                selectStaticPin(key) {
                    this.activePinKey = key;
                },

                async enableInteractiveMap() {
                    if (this.interactiveMode || this.loadingMap) return;
                    this.loadingMap = true;
                    try {
                        if (!window.L) {
                            if (typeof window.__loadHomeLeaflet === 'function') {
                                await window.__loadHomeLeaflet();
                            } else {
                                await new Promise((resolve) => {
                                    window.addEventListener('sakpintu:home-leaflet-loader-ready', async () => {
                                        if (typeof window.__loadHomeLeaflet === 'function') {
                                            await window.__loadHomeLeaflet();
                                        }
                                        resolve();
                                    }, { once: true });
                                });
                            }
                        }
                        this.interactiveMode = true;
                        this.$nextTick(() => {
                            this.mountMap();
                        });
                    } finally {
                        this.loadingMap = false;
                    }
                },

                init() {},

                mountMap() {
                    if (this.map || !this.$refs.homeMapCanvas || !window.L) return;
                    const cfg = this.cityData[this.selectedCity];

                    this.map = window.L.map(this.$refs.homeMapCanvas, {
                        center: cfg.center,
                        zoom: cfg.zoom,
                        preferCanvas: true,
                        zoomControl: false,
                        attributionControl: false,
                        scrollWheelZoom: false,
                        doubleClickZoom: false,
                        boxZoom: false,
                        dragging: true,
                    });

                    window.L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Street_Map/MapServer/tile/{z}/{y}/{x}', {
                        maxZoom: 18,
                    }).addTo(this.map);

                    this.renderCityPins();
                    requestAnimationFrame(() => this.map?.invalidateSize());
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
                        weight: 3,
                        opacity: 0.65,
                        dashArray: '6 8',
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
                    requestAnimationFrame(() => this.map?.invalidateSize());
                },
            }));
        });
    </script>
    @endpush
@endsection
