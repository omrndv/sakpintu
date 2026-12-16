@extends('layouts.warga')

@section('title', 'Dashboard Warga — SAKPINTU')

@section('content')
    @php
        $totalMyTickets = $tickets->count();
        $inProcessCount = $tickets->whereIn('status', ['submitted', 'verified_cs', 'assigned_agency', 'in_progress'])->count();
        $resolvedCount = $tickets->where('status', 'resolved')->count();
        $cleanAvg = (int) round($offices->avg('clean_rate') ?? 84);
        $latestActiveTicket = $tickets->first(fn ($t) => in_array($t->status, ['submitted', 'verified_cs', 'assigned_agency', 'in_progress'], true));
        $userName = auth()->check() ? auth()->user()->name : 'Warga SAKPINTU';
        $todayLabel = now()->locale('id')->translatedFormat('d M');
        $timeLabel = now()->format('H:i');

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

    <div class="mx-auto w-full max-w-6xl space-y-5 p-4 sm:p-6">
        @if (session('auth_success'))
            <div class="animate-fade-up rounded-2xl border border-black/10 bg-[#E6F4EC] px-4 py-3 text-[0.84rem] font-semibold text-[#111827]">
                {{ session('auth_success') }}
            </div>
        @endif

        <!-- BAND 1: RICH EDITORIAL HERO BANNER -->
        <section class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-[#062C1E] via-[#0B5338] to-[#15805B] text-white shadow-[0_20px_44px_-18px_rgba(11,83,56,0.55)]">
            <svg class="pointer-events-none absolute inset-0 h-full w-full" viewBox="0 0 1200 320" preserveAspectRatio="none" aria-hidden="true">
                <defs>
                    <pattern id="warga-hero-dots" width="24" height="24" patternUnits="userSpaceOnUse">
                        <circle cx="2" cy="2" r="1.1" fill="#FFFFFF" fill-opacity="0.11" />
                    </pattern>
                    <radialGradient id="warga-talent-glow" cx="82%" cy="55%" r="36%">
                        <stop offset="0%" stop-color="#34D399" stop-opacity="0.28" />
                        <stop offset="100%" stop-color="#34D399" stop-opacity="0" />
                    </radialGradient>
                </defs>
                <path d="M0,0 L460,0 C330,130 410,240 620,320 L0,320 Z" fill="#147D58" fill-opacity="0.34" />
                <path d="M520,320 C680,175 830,115 1040,0 L1200,0 L1200,320 Z" fill="#05261A" fill-opacity="0.42" />
                <path d="M680,320 C820,210 980,145 1200,75 L1200,320 Z" fill="#1BA374" fill-opacity="0.22" />
                <rect x="640" y="0" width="560" height="320" fill="url(#warga-hero-dots)" />
                <rect x="0" y="0" width="1200" height="320" fill="url(#warga-talent-glow)" />
            </svg>

            <div class="relative z-10 flex flex-col justify-between gap-6 px-6 pt-6 pb-6 sm:px-8 sm:pt-7 sm:pb-7 md:flex-row md:items-end md:pb-0">
                <div class="max-w-xl md:self-center md:py-7">
                    <h2 class="text-[1.55rem] leading-[1.14] font-bold tracking-[-0.025em] text-white sm:text-[2rem]">
                        {{ auth()->check() ? 'Halo, ' . auth()->user()->name : 'Mode Tamu SAKPINTU' }}.
                    </h2>
                    <p class="mt-2 max-w-lg text-[0.875rem] leading-relaxed text-white/90 sm:text-[0.9375rem]">
                        Semua panduan syarat, tarif resmi negara, dan pelacakan tiket laporan pungli dalam satu pintu.
                    </p>

                    <div class="mt-5 flex flex-wrap items-center gap-2.5">
                        @if ($latestActiveTicket)
                            <a
                                href="{{ route('portal.warga.tickets', ['kode' => $latestActiveTicket->ticket_code]) }}"
                                class="inline-flex min-h-[40px] items-center gap-2 rounded-xl bg-white px-4 py-2 text-[0.82rem] font-bold text-[#083D29] shadow-sm transition-colors hover:bg-[#E8F5EF]"
                            >
                                <span>Lacak {{ $latestActiveTicket->ticket_code }}</span>
                                <i data-lucide="arrow-right" class="h-4 w-4"></i>
                            </a>
                        @else
                            <a
                                href="{{ route('portal.warga.diagnose') }}"
                                class="inline-flex min-h-[40px] items-center gap-2 rounded-xl bg-white px-4 py-2 text-[0.82rem] font-bold text-[#083D29] shadow-sm transition-colors hover:bg-[#E8F5EF]"
                            >
                                <span>Cek Syarat</span>
                                <i data-lucide="arrow-right" class="h-4 w-4"></i>
                            </a>
                        @endif

                        <a
                            href="{{ route('portal.warga.inspector') }}"
                            class="inline-flex min-h-[40px] items-center gap-2 rounded-xl border border-white/30 bg-white/12 px-4 py-2 text-[0.82rem] font-semibold text-white backdrop-blur-xs transition-colors hover:bg-white/20"
                        >
                            <i data-lucide="scan-eye" class="h-4 w-4 text-[#BEF264]"></i>
                            <span>Cek Berkas</span>
                        </a>
                    </div>
                </div>

                <!-- Right Visual: WCAG AA High-Contrast Radar Card + Color-Graded Talent Cutout -->
                <div class="hidden shrink-0 items-end gap-3 self-end md:flex">
                    <div class="mb-7 hidden rounded-2xl border border-white/25 bg-[#05291C]/80 px-4 py-3 text-left shadow-lg backdrop-blur-md xl:block">
                        <p class="text-[0.68rem] font-semibold tracking-[0.04em] text-white/85 uppercase">Radar Pungli Kota</p>
                        <div class="mt-1.5 flex items-center gap-2">
                            <span class="font-mono-num text-[1.35rem] leading-none font-bold text-white">{{ $cleanAvg }}%</span>
                            <span class="rounded-full bg-[#BEF264] px-2.5 py-0.5 text-[0.68rem] font-bold text-[#062C1E]">Bebas Pungli</span>
                        </div>
                        <p class="mt-1.5 text-[0.72rem] font-medium text-white">e-KTP &amp; KK resmi Rp 0</p>
                    </div>

                    <div class="relative flex items-end">
                        <img
                            src="{{ asset('images/warga-banner-talent.webp') }}"
                            alt="Pemandu layanan publik SAKPINTU"
                            width="581"
                            height="620"
                            decoding="async"
                            class="h-52 w-auto select-none object-contain object-bottom brightness-[0.97] contrast-[1.04] saturate-[0.95] drop-shadow-[0_14px_24px_rgba(4,28,19,0.45)] lg:h-60"
                        >
                        <div class="pointer-events-none absolute inset-x-0 bottom-0 h-14 bg-gradient-to-t from-[#0C5E40]/85 via-[#0C5E40]/25 to-transparent" aria-hidden="true"></div>
                    </div>
                </div>
            </div>
        </section>

        <!-- BAND 1B: 7 QUICK SHORTCUTS (Mobile/Tablet or when Desktop Sidebar is Collapsed — zero desktop flash) -->
        <section
            aria-label="Layanan Cepat Warga"
            data-ai-guide="portal-services-grid"
            :class="sidebarCollapsed ? 'lg:block' : 'lg:hidden'"
            class="warga-collapsed-shortcuts rounded-2xl border border-black/[0.06] bg-white p-4 shadow-2xs lg:hidden"
        >
            <div class="grid grid-cols-4 gap-2 sm:grid-cols-7 sm:gap-3">
                @foreach ($quickShortcuts as $sc)
                    <a
                        href="{{ $sc['href'] }}"
                        @if ($sc['guide']) data-ai-guide="{{ $sc['guide'] }}" @endif
                        class="group flex flex-col items-center gap-2 rounded-xl px-2 py-2.5 text-center transition-colors {{ $sc['accent'] ? 'hover:bg-red-50/70' : 'hover:bg-[#EDF7F2]/70' }}"
                    >
                        <span class="flex h-11 w-11 items-center justify-center rounded-xl border transition-transform duration-150 group-hover:-translate-y-0.5 {{ $sc['accent'] ? 'border-red-200 bg-red-50 text-[#D4351C]' : 'border-[#0B5338]/12 bg-[#EDF7F2] text-[#0B5338]' }}">
                            <i data-lucide="{{ $sc['icon'] }}" class="h-[18px] w-[18px]"></i>
                        </span>
                        <span class="text-[0.72rem] leading-tight font-semibold {{ $sc['accent'] ? 'text-[#D4351C]' : 'text-[#111827]' }}">
                            {{ $sc['label'] }}
                        </span>
                    </a>
                @endforeach
            </div>
        </section>

        <!-- BAND 2: 4 ULTRA-CLEAN 3-LINE EDITORIAL CARDS -->
        <section class="grid grid-cols-2 gap-3.5 lg:grid-cols-4">
            @if ($totalMyTickets > 0)
                <a href="{{ route('portal.warga.tickets') }}" class="rounded-2xl border border-black/[0.06] bg-white px-5 py-4 shadow-2xs transition-colors hover:border-[#0B5338]/30">
                    <p class="text-[0.76rem] font-medium text-[#6B7280]">Tiket Laporan</p>
                    <p class="font-mono-num mt-1 text-[1.05rem] font-bold text-[#111827]">{{ $totalMyTickets }} Tiket Aktif</p>
                    <p class="mt-1 text-[0.76rem] font-semibold text-[#0B5338]">{{ $resolvedCount }} selesai ditangani</p>
                </a>

                <a href="{{ route('portal.warga.tickets') }}" class="rounded-2xl border border-black/[0.06] bg-white px-5 py-4 shadow-2xs transition-colors hover:border-amber-400/50">
                    <p class="text-[0.76rem] font-medium text-[#6B7280]">Proses Investigasi</p>
                    <p class="font-mono-num mt-1 text-[1.05rem] font-bold text-[#111827]">{{ $inProcessCount }} Diproses</p>
                    <p class="mt-1 text-[0.76rem] font-semibold text-[#B45309]">Pantau progres 5 tahap</p>
                </a>
            @else
                <a href="{{ route('portal.warga.maps') }}" class="rounded-2xl border border-black/[0.06] bg-white px-5 py-4 shadow-2xs transition-colors hover:border-[#0B5338]/30">
                    <p class="text-[0.76rem] font-medium text-[#6B7280]">Loket Terdekat</p>
                    <p class="mt-1 truncate text-[1.05rem] font-bold text-[#111827]">{{ $offices->first()?->name ?? 'MPP Terdekat' }}</p>
                    <p class="mt-1 text-[0.76rem] font-semibold text-[#0B5338]">~15 Menit • Lancar</p>
                </a>

                <a href="{{ route('portal.warga.studio') }}" class="rounded-2xl border border-black/[0.06] bg-white px-5 py-4 shadow-2xs transition-colors hover:border-[#0B5338]/30">
                    <p class="text-[0.76rem] font-medium text-[#6B7280]">Dokumen Siap Cetak</p>
                    <p class="font-mono-num mt-1 text-[1.05rem] font-bold text-[#111827]">4 Draf A4</p>
                    <p class="mt-1 text-[0.76rem] font-semibold text-[#0B5338]">Gratis Rp 0 • Siap Cetak</p>
                </a>
            @endif

            <a href="{{ route('portal.warga.inspector') }}" class="rounded-2xl border border-black/[0.06] bg-white px-5 py-4 shadow-2xs transition-colors hover:border-[#0B5338]/30">
                <p class="text-[0.76rem] font-medium text-[#6B7280]">Cek Foto Berkas</p>
                <p class="font-mono-num mt-1 text-[1.05rem] font-bold text-[#111827]">Kompres ≤ 200 KB</p>
                <p class="mt-1 text-[0.76rem] font-semibold text-[#B45309]">100% Lokal di Perangkat</p>
            </a>

            <a href="{{ route('portal.warga.radar') }}" class="rounded-2xl border border-black/[0.06] bg-white px-5 py-4 shadow-2xs transition-colors hover:border-[#0B5338]/30">
                <p class="text-[0.76rem] font-medium text-[#6B7280]">Status Transparansi</p>
                <p class="font-mono-num mt-1 text-[1.05rem] font-bold text-[#111827]">Skor {{ $cleanAvg }} / 100</p>
                <p class="mt-1 text-[0.76rem] font-semibold text-[#0B5338]">Zona Hijau Bersih</p>
            </a>
        </section>

        <!-- BAND 3: 2-COLUMN WORKSPACE -->
        <section class="grid grid-cols-1 gap-4 lg:grid-cols-12">
            <!-- LEFT: RIWAYAT & PELACAKAN TIKET -->
            <div class="flex flex-col justify-between rounded-2xl border border-black/[0.06] bg-white p-5 shadow-2xs lg:col-span-7">
                <div>
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <div>
                            <h3 class="text-[0.95rem] font-bold text-[#111827]">Riwayat &amp; Pelacakan Tiket</h3>
                            <p class="text-[0.74rem] text-[#6B7280]">Aktivitas laporan pungli &amp; pengaduan terbaru Anda</p>
                        </div>
                        @if ($totalMyTickets > 0)
                            <a href="{{ route('portal.warga.tickets') }}" data-ai-guide="portal-pantau-tiket" class="inline-flex items-center gap-1 rounded-xl border border-black/10 bg-white px-3 py-1.5 text-[0.74rem] font-bold text-[#111827] transition-colors hover:bg-[#F4F6F5]">
                                Pantau Semua <i data-lucide="chevron-right" class="h-3.5 w-3.5"></i>
                            </a>
                        @endif
                    </div>

                    <ul class="mt-4 space-y-2.5">
                        @forelse ($tickets->take(5) as $t)
                            @php
                                $isResolved = $t->status === 'resolved';
                                $badgeClass = $isResolved
                                    ? 'bg-[#EDF7F2] text-[#0B5338]'
                                    : 'bg-amber-50 text-amber-800';
                            @endphp
                            <li>
                                <a href="{{ route('portal.warga.tickets', ['kode' => $t->ticket_code]) }}" class="flex items-center justify-between gap-3 rounded-xl border border-black/[0.05] bg-[#FAFBFA] px-3.5 py-3 transition-colors hover:border-[#0E6245]/30 hover:bg-[#F3FAF6]">
                                    <div class="flex min-w-0 items-center gap-3">
                                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl {{ $isResolved ? 'bg-[#EDF7F2] text-[#0B5338]' : 'border border-black/[0.06] bg-white text-[#374151]' }}">
                                            <i data-lucide="ticket" class="h-4 w-4"></i>
                                        </span>
                                        <div class="min-w-0">
                                            <p class="truncate text-[0.82rem] font-bold text-[#111827]">{{ $t->office_name }}</p>
                                            <p class="font-code text-[0.7rem] text-[#6B7280]">{{ $t->ticket_code }} · {{ $t->city }}</p>
                                        </div>
                                    </div>
                                    <div class="flex shrink-0 items-center gap-2.5">
                                        <span class="hidden rounded-full px-2.5 py-0.5 text-[0.68rem] font-semibold sm:inline-flex {{ $badgeClass }}">
                                            {{ $t->status_label }}
                                        </span>
                                        <span class="font-mono-num text-[0.78rem] font-semibold {{ $t->pungli_delta > 0 ? 'text-[#D4351C]' : 'text-[#0B5338]' }}">
                                            {{ $t->pungli_delta > 0 ? '+Rp ' . number_format($t->pungli_delta, 0, ',', '.') : 'Rp 0' }}
                                        </span>
                                    </div>
                                </a>
                            </li>
                        @empty
                            <li class="rounded-2xl border border-dashed border-black/10 bg-[#FAFBFA] px-5 py-8 text-center">
                                <span class="mx-auto flex h-11 w-11 items-center justify-center rounded-2xl bg-[#EDF7F2] text-[#0B5338]">
                                    <i data-lucide="shield-check" class="h-5 w-5"></i>
                                </span>
                                <p class="mt-3 text-[0.86rem] font-bold text-[#111827]">Belum ada tiket laporan</p>
                                <p class="mt-1 text-[0.76rem] text-[#6B7280]">Jika menemukan pungli atau kendala loket, laporkan secara resmi &amp; pantau progresnya di sini.</p>
                                <a href="{{ route('portal.warga.create') }}" data-ai-guide="portal-lapor-btn" class="mt-4 inline-flex items-center gap-1.5 rounded-xl bg-[#0B5338] px-4 py-2 text-[0.78rem] font-bold text-white hover:bg-[#0E6245]">
                                    <i data-lucide="plus" class="h-3.5 w-3.5"></i> Buat Laporan Baru
                                </a>
                            </li>
                        @endforelse
                    </ul>
                </div>

                <!-- HIGHLIGHTED EMPATHIC FEATURE: TITIP URUS LANSIA BAHASA IBU -->
                <a
                    href="{{ route('family.show', ['token' => 'demo-lansia-mpp']) }}"
                    class="group mt-4 flex flex-col justify-between gap-3 rounded-2xl border border-[#0B5338]/20 bg-gradient-to-r from-[#EDF7F2] via-[#F4FAF7] to-white p-4 transition-all hover:border-[#0B5338]/40 hover:shadow-xs sm:flex-row sm:items-center"
                >
                    <div class="flex items-start gap-3">
                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-[#0B5338] text-white shadow-2xs">
                            <i data-lucide="heart-handshake" class="h-5 w-5"></i>
                        </span>
                        <div class="min-w-0">
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="text-[0.84rem] font-bold text-[#083D29]">Titip Urus Lansia</span>
                                <span class="inline-flex items-center gap-1 rounded-full bg-[#0B5338] px-2 py-0.5 text-[0.64rem] font-bold text-white">
                                    <i data-lucide="volume-2" class="h-3 w-3"></i>
                                    Jawa · Sunda · ID
                                </span>
                            </div>
                            <p class="mt-0.5 text-[0.74rem] text-[#4B5563]">
                                Kirim panduan huruf besar &amp; suara bahasa daerah ke HP orang tua tanpa perlu login.
                            </p>
                        </div>
                    </div>
                    <span class="inline-flex shrink-0 items-center gap-1 self-end text-[0.76rem] font-bold text-[#0B5338] group-hover:translate-x-0.5 transition-transform sm:self-center">
                        Buka Mode Lansia <i data-lucide="chevron-right" class="h-4 w-4"></i>
                    </span>
                </a>
            </div>

            <!-- RIGHT: INTERACTIVE DOMPET AJAIB 3D CARD STACK -->
            <div
                x-data="{
                    activeCard: 'ktp',
                    cards: {
                        ktp: {
                            title: 'e-KTP Hilang / Rusak',
                            fee: 'Rp 0 (Gratis UU Adminduk)',
                            eta: '~15–30 menit di MPP',
                            req: 'Bawa STPLK Polsek &amp; fotokopi KK. Tidak perlu pengantar RT/RW.',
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
                class="flex flex-col justify-between gap-4 rounded-2xl border border-black/[0.06] bg-white p-5 shadow-2xs lg:col-span-5"
            >
                <div>
                    <div class="flex items-center justify-between">
                        <div>
                            <h3 class="text-[0.95rem] font-bold text-[#111827]">Dompet Ajaib 3D</h3>
                            <p class="text-[0.74rem] text-[#6B7280]">Klik kartu untuk cek syarat &amp; tarif resmi</p>
                        </div>
                        <a href="{{ route('portal.warga.dompet') }}" class="rounded-xl border border-black/10 px-3 py-1.5 text-[0.72rem] font-bold text-[#111827] transition-colors hover:bg-[#EDF7F2] hover:text-[#0B5338]">
                            Buka 3D →
                        </a>
                    </div>

                    <!-- Interactive Card Selector -->
                    <div class="mt-3.5 overflow-hidden rounded-2xl bg-gradient-to-br from-[#06281E] via-[#0B5338] to-[#15805B] p-4 text-white shadow-sm">
                        <div class="flex items-center justify-between text-[0.68rem] font-bold tracking-[0.06em] text-white/85 uppercase">
                            <span>Dompet Warga</span>
                            <span>SAKPINTU</span>
                        </div>

                        <div class="mt-4 flex flex-wrap gap-1.5">
                            <button
                                type="button"
                                @click="activeCard = 'ktp'"
                                :class="activeCard === 'ktp' ? 'bg-[#BEF264] text-[#062C1E]' : 'bg-white/15 text-white hover:bg-white/25'"
                                class="rounded-lg px-2.5 py-1 text-[0.72rem] font-bold transition-colors"
                            >
                                e-KTP
                            </button>
                            <button
                                type="button"
                                @click="activeCard = 'sim'"
                                :class="activeCard === 'sim' ? 'bg-[#BEF264] text-[#062C1E]' : 'bg-white/15 text-white hover:bg-white/25'"
                                class="rounded-lg px-2.5 py-1 text-[0.72rem] font-bold transition-colors"
                            >
                                SIM C
                            </button>
                            <button
                                type="button"
                                @click="activeCard = 'stnk'"
                                :class="activeCard === 'stnk' ? 'bg-[#BEF264] text-[#062C1E]' : 'bg-white/15 text-white hover:bg-white/25'"
                                class="rounded-lg px-2.5 py-1 text-[0.72rem] font-bold transition-colors"
                            >
                                STNK
                            </button>
                        </div>

                        <div class="mt-3 flex items-center justify-between text-[0.74rem] text-white/90">
                            <span class="truncate font-medium">{{ $userName }}</span>
                            <span class="font-mono-num font-bold text-[#BEF264]" x-text="cards[activeCard].fee"></span>
                        </div>
                    </div>

                    <!-- Dynamic Card Detail Panel -->
                    <div class="mt-3.5 rounded-xl border border-black/[0.06] bg-[#FAFBFA] p-3.5">
                        <div class="flex items-center justify-between gap-2">
                            <p class="text-[0.82rem] font-bold text-[#111827]" x-text="cards[activeCard].title"></p>
                            <span class="font-mono-num shrink-0 text-[0.7rem] font-semibold text-[#0B5338]" x-text="cards[activeCard].eta"></span>
                        </div>
                        <p class="mt-1.5 text-[0.75rem] leading-relaxed text-[#4B5563]" x-html="cards[activeCard].req"></p>
                        <a :href="cards[activeCard].url" class="mt-2.5 inline-flex items-center gap-1 text-[0.74rem] font-bold text-[#0B5338] hover:underline">
                            Lihat langkah lengkap <i data-lucide="chevron-right" class="h-3.5 w-3.5"></i>
                        </a>
                    </div>
                </div>
            </div>
        </section>

        <!-- BAND 4: INTERACTIVE RADAR ZONES & EDUKASI -->
        <section class="grid grid-cols-1 gap-4 md:grid-cols-2">
            <div
                x-data="{
                    hoveredZone: null,
                    zones: {
                        green: { label: 'Zona Hijau (90–100%)', count: {{ $greenOffices->count() }}, examples: @js($greenExamples) },
                        yellow: { label: 'Zona Waspada (70–89%)', count: {{ $yellowOffices->count() }}, examples: @js($yellowExamples) },
                        red: { label: 'Zona Merah/Hitam (<70%)', count: {{ $redOffices->count() }}, examples: @js($redExamples) }
                    }
                }"
                class="relative rounded-2xl border border-black/[0.06] bg-white p-5 shadow-2xs"
            >
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="text-[0.9rem] font-bold text-[#111827]">Radar Pungli · Sebaran Zona</h3>
                        <p class="text-[0.72rem] text-[#6B7280]">{{ $offices->count() }} instansi layanan publik terpantau</p>
                    </div>
                    <a href="{{ route('portal.warga.radar') }}" class="text-[0.74rem] font-bold text-[#0B5338] hover:underline">Lihat Peta →</a>
                </div>

                <!-- Interactive Bar with Hover Tooltips -->
                <div class="mt-3.5 flex h-3 w-full gap-1 overflow-hidden rounded-full">
                    @if ($greenPct > 0)
                        <button
                            type="button"
                            @mouseenter="hoveredZone = 'green'"
                            @mouseleave="hoveredZone = null"
                            @focus="hoveredZone = 'green'"
                            @blur="hoveredZone = null"
                            aria-label="Zona Hijau {{ $greenPct }}%"
                            class="h-full rounded-l-full bg-[#0E6245] transition-opacity hover:opacity-85"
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
                            class="h-full bg-amber-400 transition-opacity hover:opacity-85"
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
                            class="h-full rounded-r-full bg-[#D4351C] transition-opacity hover:opacity-85"
                            style="width: {{ $redPct }}%"
                        ></button>
                    @endif
                </div>

                <div
                    x-show="hoveredZone"
                    x-cloak
                    class="mt-2.5 rounded-xl border border-black/[0.08] bg-[#FAFBFA] px-3 py-2 text-[0.73rem] text-[#111827]"
                >
                    <p class="font-bold" x-text="hoveredZone ? zones[hoveredZone].label + ' · ' + zones[hoveredZone].count + ' instansi' : ''"></p>
                    <p class="truncate text-[#6B7280]" x-text="hoveredZone ? 'Contoh: ' + zones[hoveredZone].examples : ''"></p>
                </div>

                <div class="mt-3 flex flex-wrap items-center gap-x-4 gap-y-1 text-[0.74rem]">
                    <span class="flex items-center gap-1.5 text-[#4B5563]"><span class="h-2 w-2 rounded-full bg-[#0E6245]"></span>Hijau Bersih <strong class="font-mono-num text-[#111827]">{{ $greenPct }}%</strong></span>
                    <span class="flex items-center gap-1.5 text-[#4B5563]"><span class="h-2 w-2 rounded-full bg-amber-400"></span>Waspada <strong class="font-mono-num text-[#111827]">{{ $yellowPct }}%</strong></span>
                    <span class="flex items-center gap-1.5 text-[#4B5563]"><span class="h-2 w-2 rounded-full bg-[#D4351C]"></span>Merah/Hitam <strong class="font-mono-num text-[#111827]">{{ $redPct }}%</strong></span>
                </div>
            </div>

            <div class="flex flex-col justify-between rounded-2xl border border-black/[0.06] bg-white p-5 shadow-2xs">
                <div>
                    <h3 class="text-[0.9rem] font-bold text-[#111827]">Pusat Edukasi · Hak Tarif Resmi</h3>
                    <p class="mt-1 text-[0.78rem] leading-relaxed text-[#4B5563]">
                        Pengurusan e-KTP &amp; KK hilang gratis Rp 0 (UU 24/2013). Pelajari 13 panduan layanan &amp; simulasi loket sebelum berangkat.
                    </p>
                </div>
                <a href="{{ route('portal.warga.edukasi') }}" class="mt-3 inline-flex items-center gap-1 text-[0.78rem] font-bold text-[#0B5338] hover:underline">
                    Buka Pusat Edukasi <i data-lucide="chevron-right" class="h-3.5 w-3.5"></i>
                </a>
            </div>
        </section>
    </div>
@endsection
