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

    <div class="mx-auto w-full max-w-[1280px] space-y-6 px-4 py-6 sm:px-6 lg:px-8">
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
            <div class="grid grid-cols-4 gap-2 sm:grid-cols-7 sm:gap-3">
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
