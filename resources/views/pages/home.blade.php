@extends('layouts.app')

@section('title', 'SAKPINTU — Satu Pintu Kesiapan Layanan Publik & Transparansi Tarif')

@section('content')
    <!-- Architectural Civic Hero -->
    <section class="relative border-b border-slate-200 bg-white bg-civic-grid">
        <div class="mx-auto max-w-6xl px-4 py-12 sm:px-6 sm:py-16 lg:px-8 lg:py-20">
            <div class="max-w-3xl animate-fade-up">
                <div class="inline-flex items-center gap-2 rounded-full border border-slate-200 bg-white px-3 py-1 text-[12px] font-medium text-slate-600 shadow-2xs">
                    <span class="h-1.5 w-1.5 rounded-full bg-emerald-600"></span>
                    Sistem Asistensi Kesiapan Pelayanan Publik Terpadu · SDG 16
                </div>

                <h1 class="mt-5 text-[36px] leading-[1.08] font-extrabold tracking-[-0.03em] text-[#0F172A] sm:text-[48px] lg:text-[54px]">
                    Satu pintu sebelum ke loket —
                    <span class="font-editorial font-normal italic text-[#1D4ED8]">anti bolak-balik, anti pungli.</span>
                </h1>

                <p class="mt-4 max-w-2xl text-[16px] leading-[1.65] text-slate-600">
                    Ceritakan urusan administrasi Anda dalam bahasa sehari-hari. SAKPINTU menyusun urutan lintas-instansi, memeriksa kesiapan foto berkas secara lokal, mencetak surat resmi A4, dan membandingkan tarif negara terhadap pungutan liar.
                </p>

                <!-- Command Search Form -->
                <form action="{{ route('diagnose') }}" method="GET" class="mt-8 animate-fade-up delay-75">
                    <div class="flex flex-col gap-2 rounded-xl border border-slate-300 bg-white p-2 shadow-sm transition-all duration-150 focus-within:border-[#1D4ED8] focus-within:ring-4 focus-within:ring-blue-50 sm:flex-row sm:items-center">
                        <div class="flex flex-1 items-center gap-2.5 px-2.5">
                            <i data-lucide="search" class="h-4.5 w-4.5 shrink-0 text-slate-400"></i>
                            <input
                                type="text"
                                name="q"
                                required
                                placeholder="Contoh: Dompet hilang isinya KTP, SIM C, dan STNK..."
                                class="w-full border-0 bg-transparent py-2 text-[15px] text-[#0F172A] placeholder:text-slate-400 focus:outline-none"
                            >
                        </div>
                        <button
                            type="submit"
                            class="inline-flex shrink-0 items-center justify-center gap-2 rounded-lg bg-[#0F172A] px-5 py-2.5 text-[14px] font-semibold text-white transition-colors duration-150 hover:bg-[#1D4ED8]"
                        >
                            Diagnosa Urusan
                            <i data-lucide="arrow-right" class="h-4 w-4"></i>
                        </button>
                    </div>
                </form>

                <!-- Quick Real-World Multi-Case Scenarios -->
                <div class="mt-4 flex flex-wrap items-center gap-2 animate-fade-up delay-150">
                    <span class="text-[12px] font-medium text-slate-500">Coba skenario nyata:</span>
                    @php
                        $scenarios = [
                            'Dompet hilang isinya KTP, SIM C, dan STNK',
                            'KTP hilang pas pindah kos, SIM C mati 2 bulan',
                            'Bikin Paspor baru dan SKCK untuk beasiswa',
                            'Daftar NIB UMKM gratis lewat OSS',
                        ];
                    @endphp
                    @foreach ($scenarios as $sc)
                        <a
                            href="{{ route('diagnose', ['q' => $sc]) }}"
                            class="rounded-lg border border-slate-200 bg-slate-50 px-2.5 py-1 text-[12px] font-medium text-slate-700 transition-colors hover:border-slate-300 hover:bg-white hover:text-[#1D4ED8]"
                        >
                            {{ $sc }}
                        </a>
                    @endforeach
                </div>
            </div>

            <!-- Live Civic Ledger Strip -->
            <div class="mt-12 grid grid-cols-2 divide-slate-200 rounded-xl border border-slate-200 bg-white sm:grid-cols-4 sm:divide-x animate-fade-up delay-225">
                <div class="p-4 sm:p-5">
                    <p class="text-[11.5px] font-semibold tracking-[0.04em] text-slate-500 uppercase">Layanan Terverifikasi</p>
                    <p class="font-mono-num mt-1.5 text-[26px] font-semibold text-[#0F172A]">{{ $stats['services_count'] }}</p>
                    <p class="mt-0.5 text-[12px] text-slate-500">Rujukan UU & PP resmi</p>
                </div>
                <div class="border-l border-slate-200 p-4 sm:border-l-0 sm:p-5">
                    <p class="text-[11.5px] font-semibold tracking-[0.04em] text-slate-500 uppercase">Layanan Gratis (Rp 0)</p>
                    <p class="font-mono-num mt-1.5 text-[26px] font-semibold text-emerald-700">{{ $stats['free_count'] }}</p>
                    <p class="mt-0.5 text-[12px] text-slate-500">Dilindungi UU Adminduk</p>
                </div>
                <div class="border-t border-slate-200 p-4 sm:border-t-0 sm:p-5">
                    <p class="text-[11.5px] font-semibold tracking-[0.04em] text-slate-500 uppercase">Indeks Bebas Pungli</p>
                    <p class="font-mono-num mt-1.5 text-[26px] font-semibold text-[#0F172A]">{{ $stats['clean_rate'] }}%</p>
                    <p class="mt-0.5 text-[12px] text-slate-500">Dari {{ $stats['total_reports'] }} laporan radar</p>
                </div>
                <div class="border-t border-l border-slate-200 p-4 sm:border-t-0 sm:border-l-0 sm:p-5">
                    <p class="text-[11.5px] font-semibold tracking-[0.04em] text-slate-500 uppercase">Rata-rata Waktu Loket</p>
                    <p class="font-mono-num mt-1.5 text-[26px] font-semibold text-[#0F172A]">~{{ $stats['avg_wait'] }} <span class="text-[14px] font-normal text-slate-500">mnt</span></p>
                    <p class="mt-0.5 text-[12px] text-slate-500">Bila berkas siap lengkap</p>
                </div>
            </div>
        </div>
    </section>

    <!-- 4-Pillar Civic Toolkit -->
    <section class="mx-auto max-w-6xl px-4 py-12 sm:px-6 lg:px-8">
        <div class="flex flex-col justify-between gap-2 sm:flex-row sm:items-end">
            <div>
                <p class="text-[12px] font-semibold tracking-[0.05em] text-[#1D4ED8] uppercase">Ekosistem 4 Pilar</p>
                <h2 class="mt-1 text-[24px] font-bold tracking-[-0.02em] text-[#0F172A]">
                    Satu alur terhubung dari persiapan sampai pengawasan
                </h2>
            </div>
            <p class="text-[13.5px] text-slate-500">Seluruh alat saling membawa konteks kasus Anda.</p>
        </div>

        <div class="mt-6 grid grid-cols-1 gap-4 md:grid-cols-2 lg:grid-cols-4">
            <a href="{{ route('diagnose') }}" class="group flex flex-col justify-between rounded-xl border border-slate-200 bg-white p-5 transition-all duration-150 hover:border-slate-300 hover:shadow-sm">
                <div>
                    <div class="flex items-center justify-between">
                        <span class="font-mono-num text-[11px] font-semibold text-slate-400">01</span>
                        <i data-lucide="git-branch" class="h-4.5 w-4.5 text-[#1D4ED8]"></i>
                    </div>
                    <h3 class="mt-4 text-[16px] font-bold text-[#0F172A] group-hover:text-[#1D4ED8]">Diagnosa Lintas-Instansi</h3>
                    <p class="mt-1.5 text-[13.5px] leading-relaxed text-slate-600">
                        Menyusun urutan pengerjaan antar-instansi (Polsek → Dukcapil → Satpas) lengkap dengan checklist & dasar hukum.
                    </p>
                </div>
                <span class="mt-5 inline-flex items-center gap-1 text-[13px] font-semibold text-[#0F172A] group-hover:text-[#1D4ED8]">
                    Mulai diagnosa <i data-lucide="arrow-up-right" class="h-3.5 w-3.5"></i>
                </span>
            </a>

            <a href="{{ route('inspector') }}" class="group flex flex-col justify-between rounded-xl border border-slate-200 bg-white p-5 transition-all duration-150 hover:border-slate-300 hover:shadow-sm">
                <div>
                    <div class="flex items-center justify-between">
                        <span class="font-mono-num text-[11px] font-semibold text-slate-400">02</span>
                        <i data-lucide="scan-eye" class="h-4.5 w-4.5 text-emerald-700"></i>
                    </div>
                    <h3 class="mt-4 text-[16px] font-bold text-[#0F172A] group-hover:text-[#1D4ED8]">Inspektor & Kompres Berkas</h3>
                    <p class="mt-1.5 text-[13.5px] leading-relaxed text-slate-600">
                        Deteksi foto buram/gelap & kompres otomatis ≤ 200 KB agar lolos portal M-Paspor/OSS. 100% lokal di browser.
                    </p>
                </div>
                <span class="mt-5 inline-flex items-center gap-1 text-[13px] font-semibold text-[#0F172A] group-hover:text-[#1D4ED8]">
                    Periksa berkas <i data-lucide="arrow-up-right" class="h-3.5 w-3.5"></i>
                </span>
            </a>

            <a href="{{ route('studio') }}" class="group flex flex-col justify-between rounded-xl border border-slate-200 bg-white p-5 transition-all duration-150 hover:border-slate-300 hover:shadow-sm">
                <div>
                    <div class="flex items-center justify-between">
                        <span class="font-mono-num text-[11px] font-semibold text-slate-400">03</span>
                        <i data-lucide="file-text" class="h-4.5 w-4.5 text-slate-700"></i>
                    </div>
                    <h3 class="mt-4 text-[16px] font-bold text-[#0F172A] group-hover:text-[#1D4ED8]">Studio Surat Resmi A4</h3>
                    <p class="mt-1.5 text-[13.5px] leading-relaxed text-slate-600">
                        Buat Surat Kehilangan, Kuasa, Domisili, & Perubahan Data dengan pratinjau A4 live siap cetak PDF gratis.
                    </p>
                </div>
                <span class="mt-5 inline-flex items-center gap-1 text-[13px] font-semibold text-[#0F172A] group-hover:text-[#1D4ED8]">
                    Buka studio surat <i data-lucide="arrow-up-right" class="h-3.5 w-3.5"></i>
                </span>
            </a>

            <a href="{{ route('radar') }}" class="group flex flex-col justify-between rounded-xl border border-slate-200 bg-white p-5 transition-all duration-150 hover:border-slate-300 hover:shadow-sm">
                <div>
                    <div class="flex items-center justify-between">
                        <span class="font-mono-num text-[11px] font-semibold text-slate-400">04</span>
                        <i data-lucide="shield-alert" class="h-4.5 w-4.5 text-red-700"></i>
                    </div>
                    <h3 class="mt-4 text-[16px] font-bold text-[#0F172A] group-hover:text-[#1D4ED8]">Radar & Kalkulator Pungli</h3>
                    <p class="mt-1.5 text-[13.5px] leading-relaxed text-slate-600">
                        Hitung selisih dugaan pungli terhadap tarif resmi negara dan susun draft pengaduan SP4N-LAPOR! dalam 1 klik.
                    </p>
                </div>
                <span class="mt-5 inline-flex items-center gap-1 text-[13px] font-semibold text-[#0F172A] group-hover:text-[#1D4ED8]">
                    Buka radar <i data-lucide="arrow-up-right" class="h-3.5 w-3.5"></i>
                </span>
            </a>
        </div>
    </section>

    <!-- Verified Public Services Directory (Interactive Filter) -->
    <section x-data="{ activeCategory: 'Semua' }" class="mx-auto max-w-6xl px-4 pb-8 sm:px-6 lg:px-8">
        <div class="border-t border-slate-200 pt-10">
            <div class="flex flex-col justify-between gap-4 md:flex-row md:items-end">
                <div>
                    <p class="text-[12px] font-semibold tracking-[0.05em] text-slate-500 uppercase">Direktori Tarif & Syarat Resmi</p>
                    <h2 class="mt-1 text-[24px] font-bold tracking-[-0.02em] text-[#0F172A]">
                        Pilih layanan publik yang ingin Anda siapkan
                    </h2>
                </div>

                <!-- Category Filter Tabs -->
                <div class="flex flex-wrap items-center gap-1.5 lg:flex-nowrap">
                    <button
                        type="button"
                        @click="activeCategory = 'Semua'"
                        :class="activeCategory === 'Semua' ? 'bg-[#0F172A] text-white border-[#0F172A]' : 'bg-white text-slate-600 border-slate-200 hover:bg-slate-50'"
                        class="whitespace-nowrap rounded-lg border px-3 py-1.5 text-[12.5px] font-medium transition-colors"
                    >
                        Semua
                    </button>
                    @foreach ($categories as $cat)
                        <button
                            type="button"
                            @click="activeCategory = '{{ $cat }}'"
                            :class="activeCategory === '{{ $cat }}' ? 'bg-[#0F172A] text-white border-[#0F172A]' : 'bg-white text-slate-600 border-slate-200 hover:bg-slate-50'"
                            class="whitespace-nowrap rounded-lg border px-3 py-1.5 text-[12.5px] font-medium transition-colors"
                        >
                            {{ $cat }}
                        </button>
                    @endforeach
                </div>
            </div>

            <div class="mt-6 grid grid-cols-1 gap-4 md:grid-cols-2">
                @foreach ($services as $service)
                    <a
                        href="{{ route('diagnose', ['layanan' => $service->slug]) }}"
                        x-show="activeCategory === 'Semua' || activeCategory === '{{ $service->category }}'"
                        x-transition.opacity.duration.150ms
                        class="group flex flex-col justify-between rounded-xl border border-slate-200 bg-white p-5 transition-all duration-150 hover:border-[#1D4ED8]/50 hover:shadow-sm"
                    >
                        <div class="flex items-start justify-between gap-4">
                            <div class="min-w-0">
                                <div class="flex items-center gap-2 text-[11.5px] font-semibold text-slate-500">
                                    <span>{{ $service->category }}</span>
                                    <span class="text-slate-300">·</span>
                                    <span class="truncate">{{ $service->agency }}</span>
                                </div>
                                <h3 class="mt-1.5 text-[16px] font-bold text-[#0F172A] group-hover:text-[#1D4ED8]">
                                    {{ $service->name }}
                                </h3>
                            </div>
                            <span class="font-mono-num shrink-0 rounded-md px-2.5 py-1 text-[12px] font-semibold {{ $service->official_fee === 0 ? 'bg-emerald-50 text-emerald-700 border border-emerald-200/80' : 'bg-slate-100 text-[#0F172A] border border-slate-200' }}">
                                {{ $service->formatted_fee }}
                            </span>
                        </div>

                        <div class="mt-4 flex flex-wrap items-center justify-between gap-2 border-t border-slate-100 pt-3 text-[12px] text-slate-500">
                            <span class="truncate">{{ $service->legal_basis }}</span>
                            <span class="font-mono-num shrink-0 text-slate-600">SLA: {{ $service->sla_estimate }}</span>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </section>
@endsection
