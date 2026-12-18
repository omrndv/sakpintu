@extends('layouts.admin')

@section('title', 'Moderasi & Usulan Warga - SAKPINTU')

@section('content')
    @php
        $pendingReports = $reports->where('status', 'pending')->count();
        $verifiedReports = $reports->where('status', 'verified')->count();
        $rejectedReports = $reports->where('status', 'rejected')->count();
        $pendingSuggestions = $suggestions->where('status', 'pending')->count();
    @endphp

    <section x-data="{ tab: 'reports', statusFilter: 'all', q: '' }" class="space-y-5">
        <!-- 1. KPI Summary Strip -->
        <div class="grid grid-cols-2 gap-3 lg:grid-cols-4">
            <div class="rounded-2xl border border-black/[0.06] bg-white p-4 shadow-2xs">
                <div class="flex items-center justify-between">
                    <span class="text-[0.68rem] font-bold tracking-wider text-[#6B7280] uppercase">Total Laporan</span>
                    <span class="flex h-8 w-8 items-center justify-center rounded-xl bg-[#EDF7F2] text-[#0B5338]">
                        <i data-lucide="inbox" class="h-4 w-4"></i>
                    </span>
                </div>
                <p class="font-mono-num mt-2 text-[1.5rem] leading-none font-extrabold text-[#111827]">{{ $reports->count() }}</p>
                <p class="mt-1 text-[0.7rem] text-[#6B7280]">Kiriman Radar Transparansi</p>
            </div>

            <div class="rounded-2xl border border-emerald-200/80 bg-[#F4FBF7] p-4 shadow-2xs">
                <div class="flex items-center justify-between">
                    <span class="text-[0.68rem] font-bold tracking-wider text-emerald-800 uppercase">Masuk Indeks</span>
                    <span class="flex h-8 w-8 items-center justify-center rounded-xl bg-emerald-100 text-emerald-800">
                        <i data-lucide="check-circle" class="h-4 w-4"></i>
                    </span>
                </div>
                <p class="font-mono-num mt-2 text-[1.5rem] leading-none font-extrabold text-emerald-900">{{ $verifiedReports }}</p>
                <p class="mt-1 text-[0.7rem] text-emerald-800/80">Terverifikasi tampil publik</p>
            </div>

            <div class="rounded-2xl border border-amber-200/80 bg-amber-50/40 p-4 shadow-2xs">
                <div class="flex items-center justify-between">
                    <span class="text-[0.68rem] font-bold tracking-wider text-amber-800 uppercase">Perlu Tinjauan</span>
                    <span class="flex h-8 w-8 items-center justify-center rounded-xl bg-amber-100 text-amber-800">
                        <i data-lucide="clock" class="h-4 w-4"></i>
                    </span>
                </div>
                <p class="font-mono-num mt-2 text-[1.5rem] leading-none font-extrabold text-amber-900">{{ $pendingReports + $pendingSuggestions }}</p>
                <p class="mt-1 text-[0.7rem] text-amber-800/80">{{ $pendingReports }} laporan · {{ $pendingSuggestions }} usulan</p>
            </div>

            <div class="rounded-2xl border border-black/[0.06] bg-white p-4 shadow-2xs">
                <div class="flex items-center justify-between">
                    <span class="text-[0.68rem] font-bold tracking-wider text-[#6B7280] uppercase">Usulan Aturan</span>
                    <span class="flex h-8 w-8 items-center justify-center rounded-xl bg-sky-50 text-sky-700">
                        <i data-lucide="scale" class="h-4 w-4"></i>
                    </span>
                </div>
                <p class="font-mono-num mt-2 text-[1.5rem] leading-none font-extrabold text-[#111827]">{{ $suggestions->count() }}</p>
                <p class="mt-1 text-[0.7rem] text-[#6B7280]">Koreksi tarif &amp; syarat daerah</p>
            </div>
        </div>

        <!-- 2. Toolbar: Tabs + Search + Status Filter -->
        <div class="flex flex-col gap-3 rounded-2xl border border-black/[0.06] bg-white p-3.5 shadow-2xs lg:flex-row lg:items-center lg:justify-between">
            <div class="flex flex-col gap-2.5 sm:flex-row sm:items-center">
                <div class="scrollbar-none inline-flex max-w-full overflow-x-auto rounded-xl bg-[#F4F5F7] p-1">
                    <button
                        type="button"
                        @click="tab = 'reports'; statusFilter = 'all'"
                        :class="tab === 'reports' ? 'bg-white text-[#111827] shadow-2xs font-bold' : 'text-[#6B7280] font-semibold'"
                        class="shrink-0 rounded-lg px-3 py-2 text-[0.76rem] transition-all"
                    >
                        Laporan Anonim ({{ $reports->count() }})
                    </button>
                    <button
                        type="button"
                        @click="tab = 'suggestions'; statusFilter = 'all'"
                        :class="tab === 'suggestions' ? 'bg-white text-[#111827] shadow-2xs font-bold' : 'text-[#6B7280] font-semibold'"
                        class="shrink-0 rounded-lg px-3 py-2 text-[0.76rem] transition-all"
                    >
                        Usulan Aturan ({{ $suggestions->count() }})
                    </button>
                    <button
                        type="button"
                        @click="tab = 'pulses'; statusFilter = 'all'"
                        :class="tab === 'pulses' ? 'bg-white text-[#111827] shadow-2xs font-bold' : 'text-[#6B7280] font-semibold'"
                        class="shrink-0 rounded-lg px-3 py-2 text-[0.76rem] transition-all"
                    >
                        Denyut Loket ({{ $pulses->count() }})
                    </button>
                    <button
                        type="button"
                        @click="tab = 'family'; statusFilter = 'all'"
                        :class="tab === 'family' ? 'bg-white text-[#111827] shadow-2xs font-bold' : 'text-[#6B7280] font-semibold'"
                        class="shrink-0 rounded-lg px-3 py-2 text-[0.76rem] transition-all"
                    >
                        Paket Lansia ({{ $familyPackets->count() }})
                    </button>
                </div>

                <div class="flex items-center gap-2 rounded-xl border border-black/12 bg-[#FAFAF7] px-3 py-1.5 sm:w-60">
                    <i data-lucide="search" class="h-4 w-4 shrink-0 text-[#9CA3AF]"></i>
                    <input type="search" x-model="q" placeholder="Cari instansi, kota, catatan..." class="w-full border-0 bg-transparent text-[16px] text-[#111827] focus:outline-none sm:text-[0.8rem]">
                </div>
            </div>

            <div x-show="tab === 'reports' || tab === 'suggestions'" class="scrollbar-none flex gap-1.5 overflow-x-auto pb-0.5">
                <button type="button" @click="statusFilter = 'all'" :class="statusFilter === 'all' ? 'bg-[#0B5338] text-white border-[#0B5338]' : 'bg-[#FAFAF7] text-[#4B5563] border-black/10'" class="shrink-0 rounded-full border px-3 py-1.5 text-[0.72rem] font-bold transition-colors">Semua</button>
                <button type="button" @click="statusFilter = 'pending'" :class="statusFilter === 'pending' ? 'bg-amber-700 text-white border-amber-700' : 'bg-[#FAFAF7] text-[#4B5563] border-black/10'" class="shrink-0 rounded-full border px-3 py-1.5 text-[0.72rem] font-bold transition-colors">Menunggu</button>
                <button type="button" @click="statusFilter = 'approved'" :class="statusFilter === 'approved' ? 'bg-[#146C43] text-white border-[#146C43]' : 'bg-[#FAFAF7] text-[#4B5563] border-black/10'" class="shrink-0 rounded-full border px-3 py-1.5 text-[0.72rem] font-bold transition-colors">Disetujui</button>
                <button type="button" @click="statusFilter = 'rejected'" :class="statusFilter === 'rejected' ? 'bg-red-700 text-white border-red-700' : 'bg-[#FAFAF7] text-[#4B5563] border-black/10'" class="shrink-0 rounded-full border px-3 py-1.5 text-[0.72rem] font-bold transition-colors">Ditolak</button>
            </div>
        </div>

        <!-- TAB 1: LAPORAN ANONIM RADAR TRANSPARANSI -->
        <div x-show="tab === 'reports'" class="space-y-3">
            @forelse ($reports as $rep)
                @php
                    $repFilter = $rep->status === 'verified' ? 'approved' : ($rep->status === 'rejected' ? 'rejected' : 'pending');
                    $borderColor = match ($rep->status) {
                        'verified' => 'border-l-[#146C43]',
                        'rejected' => 'border-l-[#D4351C]',
                        default => 'border-l-amber-500',
                    };
                    $haystack = mb_strtolower($rep->office_name . ' ' . $rep->city . ' ' . ($rep->service?->short_name ?? '') . ' ' . ($rep->notes ?? ''));
                @endphp
                <article
                    x-data="{ showRejectNote: false }"
                    x-show="(statusFilter === 'all' || statusFilter === '{{ $repFilter }}') && (q === '' || @js($haystack).includes(q.toLowerCase()))"
                    class="overflow-hidden rounded-2xl border border-black/[0.06] border-l-4 {{ $borderColor }} bg-white p-4 shadow-2xs transition-shadow hover:shadow-md sm:p-5"
                >
                    <div class="flex flex-col justify-between gap-4 lg:flex-row lg:items-start">
                        <div class="min-w-0 flex-1 space-y-2">
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="inline-flex items-center gap-1 rounded-full px-2.5 py-0.5 text-[0.68rem] font-bold {{ $rep->status === 'verified' ? 'bg-emerald-100 text-emerald-900' : ($rep->status === 'rejected' ? 'bg-red-100 text-red-800' : 'bg-amber-100 text-amber-900') }}">
                                    <span class="h-1.5 w-1.5 rounded-full {{ $rep->status === 'verified' ? 'bg-emerald-600' : ($rep->status === 'rejected' ? 'bg-red-600' : 'bg-amber-600') }}"></span>
                                    {{ $rep->status === 'verified' ? 'Masuk Indeks Publik' : ($rep->status === 'rejected' ? 'Ditolak' : 'Menunggu Moderasi') }}
                                </span>
                                <span class="rounded-md bg-[#F4F5F7] px-2 py-0.5 text-[0.68rem] font-semibold text-[#4B5563]">{{ $rep->city }}</span>
                                <span class="text-[0.72rem] font-semibold text-[#6B7280]">{{ $rep->service?->short_name ?? 'Layanan Publik' }}</span>
                                <span class="font-mono-num text-[0.7rem] text-[#9CA3AF]">&middot; {{ $rep->created_at?->diffForHumans() }}</span>
                            </div>

                            <h3 class="text-[1rem] font-extrabold text-[#111827]">{{ $rep->office_name }}</h3>

                            <!-- Clean Tariff Breakdown Pills -->
                            <div class="flex flex-wrap items-center gap-2 pt-0.5 text-[0.75rem]">
                                <span class="font-mono-num rounded-lg border border-black/[0.06] bg-[#FAFAF7] px-2.5 py-1 text-[#4B5563]">
                                    Resmi: <strong class="text-[#111827]">Rp {{ number_format((int) $rep->official_fee_snapshot, 0, ',', '.') }}</strong>
                                </span>
                                <span class="font-mono-num rounded-lg border border-black/[0.06] bg-[#FAFAF7] px-2.5 py-1 text-[#4B5563]">
                                    Diminta: <strong class="text-[#111827]">Rp {{ number_format((int) $rep->amount_asked, 0, ',', '.') }}</strong>
                                </span>
                                <span class="font-mono-num rounded-lg px-2.5 py-1 font-extrabold {{ $rep->pungli_delta > 0 ? 'bg-red-50 text-[#D4351C] border border-red-200/80' : 'bg-[#EDF7F2] text-[#0B5338] border border-[#C3E3D1]' }}">
                                    Selisih: {{ $rep->pungli_delta > 0 ? '+Rp ' . number_format((int) $rep->pungli_delta, 0, ',', '.') : 'Rp 0 (Sesuai)' }}
                                </span>
                            </div>

                            @if ($rep->notes)
                                <p class="rounded-xl bg-[#FAFAF7] px-3.5 py-2.5 text-[0.8rem] leading-relaxed text-[#374151]">
                                    "{{ $rep->notes }}"
                                </p>
                            @endif
                        </div>

                        <!-- Always-Functional Moderation Actions -->
                        <div class="flex shrink-0 flex-wrap items-center gap-2 border-t border-black/[0.05] pt-3 lg:border-t-0 lg:pt-0">
                            @if ($rep->status !== 'verified')
                                <form action="{{ route('admin.moderation.report', $rep) }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="status" value="verified">
                                    <button type="submit" class="btn-gov inline-flex min-h-[38px] items-center gap-1.5 px-4 py-1.5 text-[0.76rem] font-bold">
                                        <i data-lucide="check" class="h-3.5 w-3.5"></i>
                                        <span>Setujui ke Indeks</span>
                                    </button>
                                </form>
                            @endif

                            @if ($rep->status !== 'pending')
                                <form action="{{ route('admin.moderation.report', $rep) }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="status" value="pending">
                                    <button type="submit" class="inline-flex min-h-[38px] items-center gap-1.5 rounded-xl border border-amber-200 bg-amber-50 px-3.5 py-1.5 text-[0.76rem] font-bold text-amber-900 transition-colors hover:bg-amber-100">
                                        <i data-lucide="rotate-ccw" class="h-3.5 w-3.5"></i>
                                        <span>Tinjau Ulang</span>
                                    </button>
                                </form>
                            @endif

                            @if ($rep->status !== 'rejected')
                                <button
                                    type="button"
                                    @click="showRejectNote = !showRejectNote"
                                    class="inline-flex min-h-[38px] items-center gap-1.5 rounded-xl border border-red-200 bg-white px-3.5 py-1.5 text-[0.76rem] font-bold text-red-700 transition-colors hover:bg-red-50"
                                >
                                    <i data-lucide="x" class="h-3.5 w-3.5"></i>
                                    <span>Tolak</span>
                                </button>
                            @endif
                        </div>
                    </div>

                    <!-- Optional Reject Reason Form -->
                    <form
                        x-show="showRejectNote"
                        x-cloak
                        action="{{ route('admin.moderation.report', $rep) }}"
                        method="POST"
                        class="mt-3 flex flex-col gap-2 rounded-xl border border-red-200/80 bg-red-50/40 p-3 sm:flex-row sm:items-center"
                    >
                        @csrf
                        <input type="hidden" name="status" value="rejected">
                        <input
                            type="text"
                            name="reason"
                            placeholder="Alasan penolakan (opsional, tercatat di Log Audit)..."
                            class="flex-1 rounded-xl border border-red-200 bg-white px-3 py-2 text-[16px] text-[#111827] sm:text-[0.78rem]"
                        >
                        <button type="submit" class="min-h-[38px] rounded-xl bg-[#D4351C] px-4 py-1.5 text-[0.76rem] font-bold text-white hover:bg-red-700">
                            Konfirmasi Tolak
                        </button>
                    </form>
                </article>
            @empty
                <div class="rounded-2xl border border-dashed border-black/15 bg-white p-12 text-center">
                    <span class="mx-auto flex h-12 w-12 items-center justify-center rounded-2xl bg-[#EDF7F2] text-[#0B5338]">
                        <i data-lucide="inbox" class="h-6 w-6"></i>
                    </span>
                    <p class="mt-3 text-[0.92rem] font-bold text-[#111827]">Belum ada laporan anonim masuk</p>
                    <p class="mt-1 text-[0.78rem] text-[#6B7280]">Laporan warga dari halaman Radar Transparansi akan muncul di kotak masuk ini.</p>
                </div>
            @endforelse
        </div>

        <!-- TAB 2: USULAN PEMBARUAN ATURAN -->
        <div x-show="tab === 'suggestions'" x-cloak class="space-y-3">
            @forelse ($suggestions as $sug)
                @php
                    $sugFilter = $sug->status === 'approved' ? 'approved' : ($sug->status === 'rejected' ? 'rejected' : 'pending');
                @endphp
                <article
                    x-show="statusFilter === 'all' || statusFilter === '{{ $sugFilter }}'"
                    class="rounded-2xl border border-black/[0.06] bg-white p-4 shadow-2xs sm:p-5"
                >
                    <div class="flex flex-col justify-between gap-4 lg:flex-row lg:items-start">
                        <div class="min-w-0 flex-1 space-y-1.5">
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="rounded-full px-2.5 py-0.5 text-[0.68rem] font-bold {{ $sug->status === 'approved' ? 'bg-emerald-100 text-emerald-900' : ($sug->status === 'rejected' ? 'bg-red-100 text-red-800' : 'bg-amber-100 text-amber-900') }}">
                                    {{ $sug->status === 'approved' ? 'Disetujui' : ($sug->status === 'rejected' ? 'Ditolak' : 'Menunggu Tinjauan') }}
                                </span>
                                <span class="text-[0.74rem] font-semibold text-[#6B7280]">
                                    {{ $sug->service?->short_name ?? 'Aturan Umum' }}
                                    @if ($sug->city) &middot; {{ $sug->city }} @endif
                                </span>
                                <span class="font-mono-num text-[0.7rem] text-[#9CA3AF]">{{ $sug->created_at?->diffForHumans() }}</span>
                            </div>
                            <p class="text-[0.88rem] leading-relaxed font-semibold text-[#111827]">{{ $sug->description }}</p>
                            @if ($sug->source_url)
                                <a href="{{ $sug->source_url }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1 text-[0.75rem] font-bold text-[#0B5338] hover:underline">
                                    <span>Lihat Sumber Rujukan</span>
                                    <i data-lucide="external-link" class="h-3.5 w-3.5"></i>
                                </a>
                            @endif
                        </div>

                        <div class="flex shrink-0 flex-wrap items-center gap-2">
                            @if ($sug->status !== 'approved')
                                <form action="{{ route('admin.moderation.suggestion', $sug) }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="status" value="approved">
                                    <button type="submit" class="btn-gov min-h-[38px] px-4 py-1.5 text-[0.76rem] font-bold">Setujui</button>
                                </form>
                            @endif
                            @if ($sug->status !== 'pending')
                                <form action="{{ route('admin.moderation.suggestion', $sug) }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="status" value="pending">
                                    <button type="submit" class="min-h-[38px] rounded-xl border border-amber-200 bg-amber-50 px-3.5 py-1.5 text-[0.76rem] font-bold text-amber-900">Tinjau Ulang</button>
                                </form>
                            @endif
                            @if ($sug->status !== 'rejected')
                                <form action="{{ route('admin.moderation.suggestion', $sug) }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="status" value="rejected">
                                    <button type="submit" class="min-h-[38px] rounded-xl border border-red-200 bg-white px-3.5 py-1.5 text-[0.76rem] font-bold text-red-700 hover:bg-red-50">Tolak</button>
                                </form>
                            @endif
                        </div>
                    </div>
                </article>
            @empty
                <div class="rounded-2xl border border-dashed border-black/15 bg-white p-12 text-center">
                    <span class="mx-auto flex h-12 w-12 items-center justify-center rounded-2xl bg-sky-50 text-sky-700">
                        <i data-lucide="scale" class="h-6 w-6"></i>
                    </span>
                    <p class="mt-3 text-[0.92rem] font-bold text-[#111827]">Belum ada usulan pembaruan aturan</p>
                    <p class="mt-1 text-[0.78rem] text-[#6B7280]">Usulan perubahan tarif PNBP atau syarat daerah dari warga di Radar Transparansi akan tampil di sini.</p>
                </div>
            @endforelse
        </div>

        <!-- TAB 3: DENYUT LOKET LIVE (TELEMETRI REAL-TIME WARGA) -->
        <div x-show="tab === 'pulses'" x-cloak class="space-y-3">
            @forelse ($pulses as $pulse)
                @php
                    $isActive = $pulse->expires_at && $pulse->expires_at->isFuture();
                    $pulseLabels = [
                        'lancar' => ['label' => 'Antrean Lancar', 'cls' => 'bg-emerald-100 text-emerald-900', 'border' => 'border-l-[#146C43]'],
                        'padat' => ['label' => 'Antrean Padat', 'cls' => 'bg-amber-100 text-amber-900', 'border' => 'border-l-amber-500'],
                        'blanko_habis' => ['label' => 'Blanko Habis', 'cls' => 'bg-red-100 text-red-800', 'border' => 'border-l-[#D4351C]'],
                        'server_eror' => ['label' => 'Server / Sistem Eror', 'cls' => 'bg-red-100 text-red-800', 'border' => 'border-l-[#D4351C]'],
                        'ada_calo' => ['label' => 'Indikasi Calo', 'cls' => 'bg-rose-100 text-rose-900', 'border' => 'border-l-rose-600'],
                    ];
                    $meta = $pulseLabels[$pulse->pulse_type] ?? ['label' => strtoupper($pulse->pulse_type), 'cls' => 'bg-[#F3F4F6] text-[#374151]', 'border' => 'border-l-[#9CA3AF]'];
                    $pulseHaystack = mb_strtolower(($pulse->office?->name ?? '') . ' ' . ($pulse->office?->city ?? '') . ' ' . ($pulse->note ?? '') . ' ' . $meta['label']);
                @endphp
                <article
                    x-show="q === '' || @js($pulseHaystack).includes(q.toLowerCase())"
                    class="overflow-hidden rounded-2xl border border-black/[0.06] border-l-4 {{ $meta['border'] }} bg-white p-4 shadow-2xs sm:p-5"
                >
                    <div class="flex flex-col justify-between gap-4 lg:flex-row lg:items-center">
                        <div class="min-w-0 flex-1 space-y-1.5">
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="rounded-full px-2.5 py-0.5 text-[0.68rem] font-bold {{ $meta['cls'] }}">
                                    {{ $meta['label'] }}
                                </span>
                                <span class="inline-flex items-center gap-1 rounded-full px-2.5 py-0.5 text-[0.66rem] font-bold {{ $isActive ? 'bg-emerald-50 text-emerald-800 border border-emerald-200' : 'bg-[#F4F5F7] text-[#6B7280]' }}">
                                    <span class="h-1.5 w-1.5 rounded-full {{ $isActive ? 'bg-emerald-500' : 'bg-[#9CA3AF]' }}"></span>
                                    {{ $isActive ? 'Aktif · ' . $pulse->expires_at->diffForHumans() : 'Kedaluwarsa' }}
                                </span>
                                @if ($pulse->gps_verified)
                                    <span class="inline-flex items-center gap-1 rounded-full bg-sky-50 px-2 py-0.5 text-[0.66rem] font-bold text-sky-800">
                                        <i data-lucide="map-pin" class="h-3 w-3"></i>
                                        <span>GPS Terverifikasi{{ $pulse->distance_meters ? ' (' . $pulse->distance_meters . ' m)' : '' }}</span>
                                    </span>
                                @endif
                                @if ($pulse->wait_minutes)
                                    <span class="font-mono-num rounded-md bg-[#FAFAF7] px-2 py-0.5 text-[0.68rem] font-bold text-[#4B5563]">
                                        ~{{ $pulse->wait_minutes }} mnt
                                    </span>
                                @endif
                            </div>

                            <h3 class="text-[0.96rem] font-extrabold text-[#111827]">
                                {{ $pulse->office?->name ?? 'Instansi #' . $pulse->public_office_id }}
                                @if ($pulse->office?->city)
                                    <span class="ml-1 text-[0.76rem] font-semibold text-[#6B7280]">({{ $pulse->office->city }})</span>
                                @endif
                            </h3>

                            @if ($pulse->note)
                                <p class="rounded-xl bg-[#FAFAF7] px-3 py-2 text-[0.78rem] text-[#374151]">"{{ $pulse->note }}"</p>
                            @endif
                            <p class="font-mono-num text-[0.68rem] text-[#9CA3AF]">Dikirim {{ $pulse->created_at?->diffForHumans() }}</p>
                        </div>

                        <div class="flex shrink-0 flex-wrap items-center gap-2 border-t border-black/[0.05] pt-3 lg:border-t-0 lg:pt-0">
                            @if ($isActive)
                                <form action="{{ route('admin.moderation.pulse.expire', $pulse) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="inline-flex min-h-[36px] items-center gap-1.5 rounded-xl border border-amber-200 bg-amber-50 px-3.5 py-1.5 text-[0.74rem] font-bold text-amber-900 hover:bg-amber-100">
                                        <i data-lucide="check" class="h-3.5 w-3.5"></i>
                                        <span>Tandai Selesai</span>
                                    </button>
                                </form>
                            @endif
                            <form action="{{ route('admin.moderation.pulse.destroy', $pulse) }}" method="POST" onsubmit="return confirm('Hapus laporan Denyut Loket ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="inline-flex min-h-[36px] items-center gap-1.5 rounded-xl border border-red-200 bg-white px-3.5 py-1.5 text-[0.74rem] font-bold text-red-700 hover:bg-red-50">
                                    <i data-lucide="trash-2" class="h-3.5 w-3.5"></i>
                                    <span>Hapus</span>
                                </button>
                            </form>
                        </div>
                    </div>
                </article>
            @empty
                <div class="rounded-2xl border border-dashed border-black/15 bg-white p-12 text-center">
                    <span class="mx-auto flex h-12 w-12 items-center justify-center rounded-2xl bg-[#EDF7F2] text-[#0B5338]">
                        <i data-lucide="activity" class="h-6 w-6"></i>
                    </span>
                    <p class="mt-3 text-[0.92rem] font-bold text-[#111827]">Belum ada laporan Denyut Loket Live</p>
                    <p class="mt-1 text-[0.78rem] text-[#6B7280]">Telemetri kondisi antrean, blanko, dan server dari warga akan muncul di sini untuk moderasi real-time.</p>
                </div>
            @endforelse
        </div>

        <!-- TAB 4: PANTAUAN PAKET KELUARGA LANSIA -->
        <div x-show="tab === 'family'" x-cloak class="space-y-3">
            @forelse ($familyPackets as $pkt)
                @php
                    $langLabel = match ($pkt->language) {
                        'jv' => 'Jawa Krama',
                        'su' => 'Sunda Halus',
                        default => 'Indonesia',
                    };
                    $pktHaystack = mb_strtolower($pkt->recipient_name . ' ' . ($pkt->creator_name ?? '') . ' ' . $pkt->service_title . ' ' . $pkt->office_name);
                @endphp
                <article
                    x-show="q === '' || @js($pktHaystack).includes(q.toLowerCase())"
                    class="rounded-2xl border border-black/[0.06] bg-white p-4 shadow-2xs sm:p-5"
                >
                    <div class="flex flex-col justify-between gap-3 sm:flex-row sm:items-center">
                        <div class="min-w-0 space-y-1.5">
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="rounded-full bg-[#EDF7F2] px-2.5 py-0.5 text-[0.68rem] font-bold text-[#0B5338]">
                                    {{ $langLabel }}
                                </span>
                                <span class="rounded-md bg-[#F4F5F7] px-2 py-0.5 text-[0.68rem] font-semibold text-[#4B5563]">
                                    {{ $pkt->fee_label ?: 'GRATIS Rp 0' }}
                                </span>
                                @if ($pkt->last_ping_status)
                                    <span class="inline-flex items-center gap-1 rounded-full bg-sky-50 px-2.5 py-0.5 text-[0.66rem] font-bold text-sky-800">
                                        Ping: {{ $pkt->last_ping_status }}
                                        @if ($pkt->last_ping_at) &middot; {{ $pkt->last_ping_at->diffForHumans() }} @endif
                                    </span>
                                @else
                                    <span class="rounded-full bg-[#FAFAF7] px-2.5 py-0.5 text-[0.66rem] font-semibold text-[#9CA3AF]">Belum ada ping</span>
                                @endif
                            </div>
                            <h3 class="text-[0.95rem] font-extrabold text-[#111827]">
                                Untuk: {{ $pkt->recipient_name }}
                                <span class="ml-1 text-[0.76rem] font-semibold text-[#6B7280]">&middot; {{ $pkt->service_title }}</span>
                            </h3>
                            <p class="text-[0.76rem] text-[#4B5563]">
                                Tujuan: <strong class="text-[#111827]">{{ $pkt->office_name }}</strong>
                                @if ($pkt->creator_name) &middot; Dibuat oleh {{ $pkt->creator_name }} @endif
                            </p>
                        </div>
                        <div class="shrink-0 text-left sm:text-right">
                            <p class="font-mono-num text-[0.72rem] font-bold text-[#6B7280]">{{ count($pkt->checklist_items ?? []) }} berkas dicek</p>
                            <p class="font-mono-num mt-0.5 text-[0.68rem] text-[#9CA3AF]">{{ $pkt->created_at?->diffForHumans() }}</p>
                        </div>
                    </div>
                </article>
            @empty
                <div class="rounded-2xl border border-dashed border-black/15 bg-white p-12 text-center">
                    <span class="mx-auto flex h-12 w-12 items-center justify-center rounded-2xl bg-[#EDF7F2] text-[#0B5338]">
                        <i data-lucide="users" class="h-6 w-6"></i>
                    </span>
                    <p class="mt-3 text-[0.92rem] font-bold text-[#111827]">Belum ada Paket Keluarga Lansia dibuat</p>
                    <p class="mt-1 text-[0.78rem] text-[#6B7280]">Kartu pendampingan lansia (Jawa Krama, Sunda Halus, Indonesia) yang dibuat keluarga akan terpantau di sini.</p>
                </div>
            @endforelse
        </div>
    </section>
@endsection
