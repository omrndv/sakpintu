@extends('layouts.warga')

@section('title', 'Tiket Laporan & Pengaduan - SAKPINTU')

@section('content')
    @php
        $displayTickets = collect();
        if ($lookedUpTicket) {
            $displayTickets->push($lookedUpTicket);
        }
        foreach ($tickets as $t) {
            if (! $displayTickets->contains('id', $t->id)) {
                $displayTickets->push($t);
            }
        }

        $countAll = $displayTickets->count();
        $countPending = $displayTickets->where('status', 'submitted')->count();
        $countProgress = $displayTickets->whereIn('status', ['verified_cs', 'assigned_agency', 'in_progress'])->count();
        $countDone = $displayTickets->whereIn('status', ['resolved', 'rejected'])->count();

        $ticketsJson = $displayTickets->map(function ($t) {
            $isOwnerOrStaff = auth()->check() && (auth()->id() === $t->user_id || auth()->user()->isStaff());
            $filterGroup = match ($t->status) {
                'submitted' => 'pending',
                'verified_cs', 'assigned_agency', 'in_progress' => 'progress',
                default => 'done',
            };

            return [
                'id' => $t->id,
                'ticket_code' => $t->ticket_code,
                'status' => $t->status,
                'status_label' => $t->status_label,
                'status_step' => $t->status_step,
                'filter_group' => $filterGroup,
                'office_name' => $t->office_name,
                'city' => $t->city,
                'office_display' => ($t->city && ! str_contains(mb_strtolower($t->office_name), mb_strtolower($t->city)))
                    ? $t->office_name . ' - ' . $t->city
                    : $t->office_name,
                'service_name' => $t->service?->short_name ?? 'Layanan Publik',
                'created_label' => $t->created_at->translatedFormat('d M Y'),
                'created_time' => $t->created_at->format('H:i'),
                'updated_label' => $t->updated_at->translatedFormat('d M') . ' · ' . $t->updated_at->format('H:i'),
                'reporter_display' => $isOwnerOrStaff ? $t->reporter_name : $t->masked_reporter_name,
                'masked_name' => $t->masked_reporter_name,
                'official_fee_fmt' => 'Rp ' . number_format($t->official_fee, 0, ',', '.'),
                'pungli_delta' => (int) $t->pungli_delta,
                'pungli_delta_fmt' => $t->pungli_delta > 0 ? '+Rp ' . number_format($t->pungli_delta, 0, ',', '.') : 'Rp 0',
                'can_view_private' => $isOwnerOrStaff,
                'chronology' => $isOwnerOrStaff ? $t->chronology : null,
                'evidence_url' => ($isOwnerOrStaff && $t->evidence_path) ? route('ticket.evidence', $t) : null,
                'cs_note' => $t->cs_note,
                'agency_label' => $t->target_agency_type ? $t->agency_label : null,
                'agency_response' => $t->agency_response,
            ];
        })->values();
    @endphp

    <div
        x-data="{
            statusFilter: 'all',
            tickets: @js($ticketsJson),
            selectedId: {{ $displayTickets->first()?->id ?? 'null' }},
            get selectedTicket() {
                return this.tickets.find(t => t.id === this.selectedId) || this.tickets[0] || null;
            },
            selectTicket(id) {
                this.selectedId = id;
                if (window.innerWidth < 1024) {
                    this.$nextTick(() => {
                        document.getElementById('ticket-detail-panel')?.scrollIntoView({ behavior: 'smooth', block: 'start' });
                    });
                }
            }
        }"
        class="mx-auto w-full max-w-[1280px] space-y-4 px-4 pt-4 pb-28 sm:space-y-6 sm:px-6 sm:py-6 lg:px-8 lg:pb-10"
    >
        @if (session('ticket_success'))
            <div class="animate-fade-up rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-[0.875rem] font-semibold text-emerald-900">
                {{ session('ticket_success') }}
            </div>
        @endif

        <!-- Page Header -->
        <header class="no-print flex items-start justify-between gap-3">
            <div class="min-w-0 space-y-0.5">
                <h1 class="text-[1.35rem] leading-tight font-bold tracking-[-0.025em] text-[#111827] sm:text-[1.75rem]">
                    Tiket Laporan
                </h1>
                <p class="text-[0.82rem] leading-snug text-[#6B7280] sm:text-[0.875rem]">
                    Pantau status verifikasi dan tindak lanjut laporan Anda.
                </p>
            </div>
            <a
                href="{{ route('portal.warga.create') }}"
                class="btn-gov shrink-0 !rounded-xl px-3.5 py-2 text-[0.78rem] font-semibold sm:hidden"
            >
                <i data-lucide="plus" class="h-3.5 w-3.5"></i>
                Lapor
            </a>
        </header>

        <!-- Search + Single-Row Scrollable Filter Pills -->
        <div class="no-print space-y-3">
            <form action="{{ route('portal.warga.tickets') }}" method="GET">
                <div class="flex items-center gap-1.5 rounded-2xl border border-black/[0.08] bg-white p-1.5 shadow-[0_2px_10px_rgba(0,0,0,0.03)] transition-colors focus-within:border-[#0B5338]">
                    <i data-lucide="search" class="ml-2.5 h-4 w-4 shrink-0 text-[#9CA3AF]"></i>
                    <input
                        type="text"
                        name="kode"
                        value="{{ $lookupCode }}"
                        placeholder="Cari kode tiket (SKP-2026-...)"
                        class="font-code w-full min-w-0 border-0 bg-transparent py-1.5 text-[0.85rem] text-[#111827] placeholder:text-[#9CA3AF] focus:outline-none sm:text-[0.9rem]"
                    >
                    <button type="submit" class="btn-gov shrink-0 !rounded-xl px-4 py-2 text-[0.8rem] font-semibold sm:px-5">
                        Lacak
                    </button>
                </div>
            </form>

            <div class="scrollbar-none -mx-4 flex items-center gap-1.5 overflow-x-auto px-4 pb-0.5 sm:mx-0 sm:px-0" role="tablist" aria-label="Filter status tiket">
                <button
                    type="button"
                    @click="statusFilter = 'all'"
                    :class="statusFilter === 'all' ? 'bg-[#0B5338] text-white border-[#0B5338] shadow-xs' : 'bg-white text-[#4B5563] border-black/[0.08] hover:border-[#0B5338]/30 hover:text-[#111827]'"
                    class="inline-flex shrink-0 items-center gap-1.5 rounded-full border px-3 py-1.5 text-[0.76rem] font-semibold transition-colors sm:px-3.5 sm:text-[0.8rem]"
                >
                    <span>Semua</span>
                    <span class="font-mono-num rounded-full px-1.5 py-0.5 text-[0.68rem] leading-none" :class="statusFilter === 'all' ? 'bg-white/20 text-white' : 'bg-[#F3F4F6] text-[#4B5563]'">{{ $countAll }}</span>
                </button>

                <button
                    type="button"
                    @click="statusFilter = 'pending'"
                    :class="statusFilter === 'pending' ? 'bg-[#0B5338] text-white border-[#0B5338] shadow-xs' : 'bg-white text-[#4B5563] border-black/[0.08] hover:border-[#0B5338]/30 hover:text-[#111827]'"
                    class="inline-flex shrink-0 items-center gap-1.5 rounded-full border px-3 py-1.5 text-[0.76rem] font-semibold transition-colors sm:px-3.5 sm:text-[0.8rem]"
                >
                    <span>Menunggu</span>
                    <span class="font-mono-num rounded-full px-1.5 py-0.5 text-[0.68rem] leading-none" :class="statusFilter === 'pending' ? 'bg-white/20 text-white' : 'bg-[#F3F4F6] text-[#4B5563]'">{{ $countPending }}</span>
                </button>

                <button
                    type="button"
                    @click="statusFilter = 'progress'"
                    :class="statusFilter === 'progress' ? 'bg-[#0B5338] text-white border-[#0B5338] shadow-xs' : 'bg-white text-[#4B5563] border-black/[0.08] hover:border-[#0B5338]/30 hover:text-[#111827]'"
                    class="inline-flex shrink-0 items-center gap-1.5 rounded-full border px-3 py-1.5 text-[0.76rem] font-semibold transition-colors sm:px-3.5 sm:text-[0.8rem]"
                >
                    <span>Diproses</span>
                    <span class="font-mono-num rounded-full px-1.5 py-0.5 text-[0.68rem] leading-none" :class="statusFilter === 'progress' ? 'bg-white/20 text-white' : 'bg-[#F3F4F6] text-[#4B5563]'">{{ $countProgress }}</span>
                </button>

                <button
                    type="button"
                    @click="statusFilter = 'done'"
                    :class="statusFilter === 'done' ? 'bg-[#0B5338] text-white border-[#0B5338] shadow-xs' : 'bg-white text-[#4B5563] border-black/[0.08] hover:border-[#0B5338]/30 hover:text-[#111827]'"
                    class="inline-flex shrink-0 items-center gap-1.5 rounded-full border px-3 py-1.5 text-[0.76rem] font-semibold transition-colors sm:px-3.5 sm:text-[0.8rem]"
                >
                    <span>Selesai</span>
                    <span class="font-mono-num rounded-full px-1.5 py-0.5 text-[0.68rem] leading-none" :class="statusFilter === 'done' ? 'bg-white/20 text-white' : 'bg-[#F3F4F6] text-[#4B5563]'">{{ $countDone }}</span>
                </button>
            </div>
        </div>

        @if ($lookupCode !== '' && ! $lookedUpTicket)
            <div class="rounded-2xl border border-amber-200 bg-amber-50 p-4 text-[0.875rem] text-amber-900">
                Tiket <strong class="font-code">{{ $lookupCode }}</strong> tidak ditemukan.
            </div>
        @endif

        @if ($displayTickets->isEmpty())
            <!-- Clean Empty State -->
            <div class="rounded-2xl border border-black/[0.06] bg-white px-6 py-12 text-center shadow-2xs">
                <span class="mx-auto flex h-12 w-12 items-center justify-center rounded-2xl bg-[#EDF7F2] text-[#0B5338]">
                    <i data-lucide="shield-check" class="h-6 w-6"></i>
                </span>
                <h2 class="mt-4 text-[1.05rem] font-bold text-[#111827]">Belum ada tiket laporan tampil</h2>
                <p class="mx-auto mt-1.5 max-w-md text-[0.85rem] leading-relaxed text-[#6B7280]">
                    Gunakan kolom pelacakan di atas untuk memantau tiket publik, coba simulasi contoh tiket, atau buat laporan baru jika menemukan indikasi pungli.
                </p>
                <div class="mt-5 flex flex-wrap items-center justify-center gap-2.5">
                    <a href="{{ route('portal.warga.tickets', ['kode' => 'SKP-2026-0101']) }}" class="inline-flex min-h-[42px] items-center rounded-xl border border-black/12 bg-white px-4 py-2 text-[0.84rem] font-semibold text-[#111827] transition-colors hover:bg-[#F4F6F5]">
                        Contoh: SKP-2026-0101
                    </a>
                    <a href="{{ route('portal.warga.create') }}" class="btn-gov min-h-[42px] px-4 py-2 text-[0.84rem] font-semibold">
                        + Buat Laporan Baru
                    </a>
                </div>
            </div>

            <!-- 3-Step SLA & Privacy Guarantee Strip (Shown only on Empty State) -->
            <section aria-label="Jaminan Perlindungan dan Alur Penanganan" class="space-y-3 pt-2">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <p class="text-[0.72rem] font-bold tracking-[0.06em] text-[#6B7280] uppercase">
                        Jaminan Perlindungan &amp; Alur Penanganan
                    </p>
                    <span class="text-[0.74rem] font-medium text-[#9CA3AF]">Standar Layanan Pengaduan SAKPINTU</span>
                </div>

                <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
                    <article class="overflow-hidden rounded-2xl border border-black/[0.06] bg-white shadow-2xs">
                        <div class="flex items-center justify-between border-b border-emerald-100 bg-[#EDF7F2] px-4 py-2.5 text-[0.76rem] font-semibold text-[#0B5338]">
                            <span>01 • Identitas Disamarkan</span>
                            <i data-lucide="lock" class="h-3.5 w-3.5"></i>
                        </div>
                        <div class="p-4">
                            <h3 class="text-[0.92rem] font-bold text-[#111827]">Perlindungan Data Pelapor</h3>
                            <p class="mt-1.5 text-[0.8rem] leading-relaxed text-[#4B5563]">
                                Identitas pelapor disamarkan otomatis pada pencarian publik dan akses bukti dibatasi hanya untuk petugas berwenang guna mencegah intimidasi di loket.
                            </p>
                        </div>
                    </article>

                    <article class="overflow-hidden rounded-2xl border border-black/[0.06] bg-white shadow-2xs">
                        <div class="flex items-center justify-between border-b border-amber-100 bg-amber-50/80 px-4 py-2.5 text-[0.76rem] font-semibold text-amber-800">
                            <span>02 • Verifikasi Maks. 1×24 Jam</span>
                            <i data-lucide="clock" class="h-3.5 w-3.5"></i>
                        </div>
                        <div class="p-4">
                            <h3 class="text-[0.92rem] font-bold text-[#111827]">Audit Bukti &amp; Selisih Tarif</h3>
                            <p class="mt-1.5 text-[0.8rem] leading-relaxed text-[#4B5563]">
                                Tim CS meninjau bukti lampiran serta selisih nominal pungutan terhadap tarif resmi PNBP negara dalam 1×24 jam sebelum diteruskan ke instansi.
                            </p>
                        </div>
                    </article>

                    <article class="overflow-hidden rounded-2xl border border-black/[0.06] bg-white shadow-2xs">
                        <div class="flex items-center justify-between border-b border-sky-100 bg-sky-50/80 px-4 py-2.5 text-[0.76rem] font-semibold text-sky-800">
                            <span>03 • Transparansi &amp; Tindak Lanjut</span>
                            <i data-lucide="circle-check" class="h-3.5 w-3.5"></i>
                        </div>
                        <div class="p-4">
                            <h3 class="text-[0.92rem] font-bold text-[#111827]">Pemulihan Hak Warga</h3>
                            <p class="mt-1.5 text-[0.8rem] leading-relaxed text-[#4B5563]">
                                Pemantauan terbuka atas tindak lanjut Propam, Inspektorat Pemda, dan Ombudsman RI hingga hak layanan warga diproses sesuai tarif resmi.
                            </p>
                        </div>
                    </article>
                </div>
            </section>
        @else
            <!-- MASTER-DETAIL SPLIT VIEW (Readable & Calm for All Ages) -->
            <div class="no-print grid grid-cols-1 items-start gap-5 lg:grid-cols-12">
                <!-- Left Column: Ticket List -->
                <div class="space-y-3 lg:col-span-7">
                    @foreach ($displayTickets as $ticket)
                        @php
                            $isOwnerOrStaff = auth()->check() && (auth()->id() === $ticket->user_id || auth()->user()->isStaff());
                            $filterGroup = match ($ticket->status) {
                                'submitted' => 'pending',
                                'verified_cs', 'assigned_agency', 'in_progress' => 'progress',
                                default => 'done',
                            };
                        @endphp
                        <button
                            type="button"
                            @click="selectTicket({{ $ticket->id }})"
                            x-show="statusFilter === 'all' || statusFilter === '{{ $filterGroup }}'"
                            :class="selectedId === {{ $ticket->id }} ? 'border-[#0B5338]/60 bg-[#FAFDFB] ring-2 ring-[#0B5338]/12 shadow-sm' : 'border-black/[0.07] bg-white hover:border-black/20 shadow-[0_2px_8px_rgba(0,0,0,0.025)]'"
                            class="w-full rounded-2xl border p-4 text-left transition-all active:scale-[0.99] sm:p-5"
                        >
                            <div class="flex items-center justify-between gap-2">
                                <span class="font-code inline-flex items-center gap-1.5 rounded-lg bg-[#EDF7F2] px-2.5 py-1 text-[0.72rem] font-semibold text-[#0B5338]">
                                    #{{ $ticket->ticket_code }}
                                </span>
                                <span class="shrink-0 rounded-full px-2.5 py-0.5 text-[0.7rem] font-semibold {{ $ticket->status === 'resolved' ? 'bg-emerald-100 text-emerald-900' : ($ticket->status === 'rejected' ? 'bg-red-100 text-red-900' : 'bg-amber-100 text-amber-900') }}">
                                    {{ $ticket->status_label }}
                                </span>
                            </div>

                            <h2 class="mt-2.5 line-clamp-2 text-[0.95rem] leading-snug font-bold text-[#111827] sm:text-[1rem]">
                                @if ($ticket->city && ! str_contains(mb_strtolower($ticket->office_name), mb_strtolower($ticket->city)))
                                    {{ $ticket->office_name }} - {{ $ticket->city }}
                                @else
                                    {{ $ticket->office_name }}
                                @endif
                            </h2>
                            <p class="mt-1 text-[0.78rem] text-[#6B7280]">
                                {{ $ticket->service?->short_name ?? 'Layanan Publik' }} &middot; {{ $ticket->created_at->translatedFormat('d M Y') }}
                            </p>

                            <div class="mt-3 flex items-center justify-between border-t border-black/[0.05] pt-2.5">
                                <div class="flex items-center gap-1.5">
                                    <span class="text-[0.72rem] font-medium text-[#6B7280]">Selisih:</span>
                                    <span class="font-mono-num rounded-md px-2 py-0.5 text-[0.78rem] font-bold {{ $ticket->pungli_delta > 0 ? 'bg-red-50 text-[#D4351C]' : 'bg-emerald-50 text-[#0B5338]' }}">
                                        {{ $ticket->pungli_delta > 0 ? '+Rp ' . number_format($ticket->pungli_delta, 0, ',', '.') : 'Rp 0' }}
                                    </span>
                                </div>
                                <span class="inline-flex items-center gap-1 text-[0.75rem] font-semibold text-[#0B5338]">
                                    <span>Detail</span>
                                    <i data-lucide="chevron-right" class="h-3.5 w-3.5"></i>
                                </span>
                            </div>
                        </button>
                    @endforeach
                </div>

                <!-- Right Column: Sticky Detail Pelacakan Panel -->
                <aside id="ticket-detail-panel" class="scroll-mt-20 lg:sticky lg:top-20 lg:col-span-5">
                    <template x-if="selectedTicket">
                        <div class="rounded-2xl border border-black/[0.08] bg-white p-5 shadow-2xs sm:p-6 space-y-5">
                            <!-- Top Code & Masked Name -->
                            <div class="flex flex-wrap items-start justify-between gap-3">
                                <div>
                                    <p class="text-[0.7rem] font-bold tracking-[0.06em] text-[#6B7280] uppercase">Detail Pelacakan</p>
                                    <p class="font-code mt-1 text-[1.15rem] font-bold text-[#111827]" x-text="'#' + selectedTicket.ticket_code"></p>
                                </div>
                                <div class="inline-flex items-center gap-1.5 rounded-lg border border-[#007E44]/20 bg-[#EDF7F2] px-2.5 py-1 text-[0.72rem] font-semibold text-[#006636]">
                                    <svg class="h-3.5 w-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <rect width="18" height="11" x="3" y="11" rx="2" ry="2" />
                                        <path d="M7 11V7a5 5 0 0 1 10 0v4" />
                                    </svg>
                                    <span class="font-code" x-text="selectedTicket.reporter_display"></span>
                                    <span class="text-[#006636]/75">&middot; Disamarkan di publik</span>
                                </div>
                            </div>

                            <!-- Fee Comparison Box -->
                            <div class="grid grid-cols-2 gap-3 rounded-xl border border-black/[0.06] bg-[#FAFBFA] p-4">
                                <div>
                                    <p class="text-[0.75rem] text-[#6B7280]">Tarif Resmi</p>
                                    <p class="font-mono-num mt-0.5 text-[1rem] font-bold text-[#0B5338]" x-text="selectedTicket.official_fee_fmt"></p>
                                </div>
                                <div>
                                    <p class="text-[0.75rem] text-[#6B7280]">Selisih Pungli</p>
                                    <p class="font-mono-num mt-0.5 text-[1rem] font-bold" :class="selectedTicket.pungli_delta > 0 ? 'text-[#D4351C]' : 'text-[#0B5338]'" x-text="selectedTicket.pungli_delta_fmt"></p>
                                </div>
                            </div>

                            <!-- Chronology -->
                            <div>
                                <p class="text-[0.7rem] font-bold tracking-[0.06em] text-[#6B7280] uppercase">Kronologi</p>
                                <template x-if="selectedTicket.can_view_private">
                                    <div class="mt-1.5 space-y-2.5">
                                        <p class="text-[0.875rem] leading-relaxed text-[#111827]" x-text="selectedTicket.chronology"></p>
                                        <template x-if="selectedTicket.evidence_url">
                                            <a :href="selectedTicket.evidence_url" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1.5 rounded-lg border border-black/15 bg-[#F4F6F5] px-3 py-1.5 text-[0.76rem] font-semibold text-[#111827] hover:bg-[#EDF7F2] hover:text-[#0B5338]">
                                                <i data-lucide="image" class="h-3.5 w-3.5"></i>
                                                Lihat Lampiran Bukti
                                            </a>
                                        </template>
                                    </div>
                                </template>
                                <template x-if="!selectedTicket.can_view_private">
                                    <p class="mt-1.5 text-[0.82rem] leading-relaxed text-[#6B7280] italic">
                                        Kronologi dan lampiran bukti disembunyikan demi privasi pelapor. Masuk sebagai pemilik tiket atau petugas untuk melihat rinciannya.
                                    </p>
                                </template>
                            </div>

                            <!-- Progres Penanganan Timeline -->
                            <div class="border-t border-black/[0.06] pt-4">
                                <p class="text-[0.7rem] font-bold tracking-[0.06em] text-[#6B7280] uppercase">Progres Penanganan</p>

                                <ol class="mt-3 space-y-3 text-[0.84rem]">
                                    <!-- Step 4: Selesai & Pemulihan Hak -->
                                    <li class="flex items-start justify-between gap-2">
                                        <div class="flex items-start gap-2.5">
                                            <span
                                                class="mt-1.5 h-2 w-2 shrink-0 rounded-full"
                                                :class="selectedTicket.status_step >= 5 ? (selectedTicket.status === 'rejected' ? 'bg-[#DC2626]' : 'bg-[#10B981]') : 'bg-[#D1D5DB]'"
                                            ></span>
                                            <div>
                                                <p
                                                    class="font-semibold"
                                                    :class="selectedTicket.status_step >= 5 ? 'text-[#111827]' : 'text-[#9CA3AF]'"
                                                    x-text="selectedTicket.status_step >= 5 ? (selectedTicket.status === 'rejected' ? 'Ditolak / Data Kurang' : 'Selesai & Pemulihan Hak') : 'Selesai & Pemulihan Hak'"
                                                ></p>
                                                <p x-show="selectedTicket.status_step >= 5 && selectedTicket.agency_response" class="mt-0.5 text-[0.78rem] text-[#4B5563]" x-text="selectedTicket.agency_response"></p>
                                            </div>
                                        </div>
                                        <span
                                            class="font-mono-num shrink-0 text-[0.74rem]"
                                            :class="selectedTicket.status_step >= 5 ? 'text-[#6B7280]' : 'text-[#9CA3AF]'"
                                            x-text="selectedTicket.status_step >= 5 ? selectedTicket.updated_label : 'Menunggu'"
                                        ></span>
                                    </li>

                                    <!-- Step 3: Tindak Lanjut Instansi -->
                                    <li class="flex items-start justify-between gap-2">
                                        <div class="flex items-start gap-2.5">
                                            <span
                                                class="mt-1.5 h-2 w-2 shrink-0 rounded-full"
                                                :class="selectedTicket.status_step >= 3 ? 'bg-[#10B981]' : 'bg-[#D1D5DB]'"
                                            ></span>
                                            <div>
                                                <p
                                                    class="font-semibold"
                                                    :class="selectedTicket.status_step >= 3 ? 'text-[#111827]' : 'text-[#9CA3AF]'"
                                                    x-text="selectedTicket.status_step >= 3 ? (selectedTicket.agency_label ? 'Diteruskan ke ' + selectedTicket.agency_label : 'Tindak Lanjut Instansi') : 'Tindak Lanjut Instansi'"
                                                ></p>
                                                <p x-show="selectedTicket.status_step >= 3 && selectedTicket.status_step < 5 && selectedTicket.agency_response" class="mt-0.5 text-[0.78rem] text-[#4B5563]" x-text="selectedTicket.agency_response"></p>
                                            </div>
                                        </div>
                                        <span
                                            class="font-mono-num shrink-0 text-[0.74rem]"
                                            :class="selectedTicket.status_step >= 3 ? 'text-[#6B7280]' : 'text-[#9CA3AF]'"
                                            x-text="selectedTicket.status_step >= 3 ? selectedTicket.updated_label : 'Berikutnya'"
                                        ></span>
                                    </li>

                                    <!-- Step 2: Verifikasi CS -->
                                    <li class="flex items-start justify-between gap-2">
                                        <div class="flex items-start gap-2.5">
                                            <span
                                                class="mt-1.5 h-2 w-2 shrink-0 rounded-full"
                                                :class="selectedTicket.status_step >= 2 ? 'bg-[#10B981]' : 'bg-amber-400 ring-2 ring-amber-400/25'"
                                            ></span>
                                            <div>
                                                <p
                                                    class="font-semibold"
                                                    :class="selectedTicket.status_step >= 2 ? 'text-[#111827]' : 'text-[#4B5563]'"
                                                    x-text="selectedTicket.status_step >= 2 ? 'Bukti Terverifikasi CS' : 'Verifikasi CS (Maks. 1×24 Jam)'"
                                                ></p>
                                                <p x-show="selectedTicket.status_step >= 2 && selectedTicket.cs_note" class="mt-0.5 text-[0.78rem] text-[#4B5563]" x-text="selectedTicket.cs_note"></p>
                                            </div>
                                        </div>
                                        <span
                                            class="font-mono-num shrink-0 text-[0.74rem]"
                                            :class="selectedTicket.status_step >= 2 ? 'text-[#6B7280]' : 'text-amber-700 font-medium'"
                                            x-text="selectedTicket.status_step >= 2 ? 'Terverifikasi' : 'Sedang Antre'"
                                        ></span>
                                    </li>

                                    <!-- Step 1: Tiket Terbit & Terenkripsi -->
                                    <li class="flex items-start justify-between gap-2">
                                        <div class="flex items-start gap-2.5">
                                            <span class="mt-1.5 h-2 w-2 shrink-0 rounded-full bg-[#10B981]"></span>
                                            <p class="font-semibold text-[#111827]">Tiket Terbit &amp; Terenkripsi</p>
                                        </div>
                                        <span class="font-mono-num shrink-0 text-[0.74rem] text-[#6B7280]" x-text="selectedTicket.created_label + ' · ' + selectedTicket.created_time"></span>
                                    </li>
                                </ol>
                            </div>

                            <!-- Official Ticket Proof Print/Download Action -->
                            <div class="no-print flex flex-wrap items-center justify-between gap-2 border-t border-black/[0.06] pt-4">
                                <span class="text-[0.74rem] text-[#6B7280]">Arsip resmi pelapor terenkripsi</span>
                                <button
                                    type="button"
                                    onclick="window.print()"
                                    class="inline-flex items-center gap-1.5 rounded-[0.625rem] border border-[#007E44]/20 bg-gradient-to-b from-[#F2FBF6] to-[#E2F5EB] px-3 py-1.5 text-[0.76rem] font-semibold text-[#006636] transition-all hover:from-[#E5F7ED] hover:to-[#D0EEDF]"
                                >
                                    <svg class="h-3.5 w-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2" />
                                        <path d="M6 9V3a1 1 0 0 1 1-1h10a1 1 0 0 1 1 1v6" />
                                        <rect x="6" y="14" width="12" height="8" rx="1" />
                                    </svg>
                                    <span>Unduh Bukti Tiket (PDF)</span>
                                </button>
                            </div>
                        </div>
                    </template>
                </aside>
            </div>
        @endif

        <!-- OFFICIAL A4 PRINTABLE TICKET RECEIPT (Hidden on screen, clean official document on Print / Save as PDF) -->
        <template x-if="selectedTicket">
            <section aria-label="Tanda Bukti Resmi Pengaduan" class="hidden print:block print-sheet text-[#111827]">
                <!-- Official Letterhead / Kop -->
                <div class="flex items-center justify-between border-b-2 border-[#0F4C3A] pb-3">
                    <div class="flex items-center gap-3">
                        <img
                            src="{{ asset('images/sakpintu/logo-sakpintu.png') }}"
                            alt="Logo SAKPINTU"
                            class="h-10 w-10 shrink-0 rounded-lg object-contain"
                        >
                        <div>
                            <p class="text-[1.1rem] font-extrabold tracking-tight text-[#0F4C3A]">SAKPINTU</p>
                            <p class="text-[0.72rem] font-medium text-[#4B5563]">Sistem Asistensi Pelayanan Publik Terpadu</p>
                        </div>
                    </div>
                    <div class="text-right">
                        <p class="text-[0.66rem] font-bold tracking-[0.08em] text-[#6B7280] uppercase">Tanda Bukti Pengaduan Resmi</p>
                        <p class="font-code mt-0.5 text-[1.1rem] font-bold text-[#111827]" x-text="'#' + selectedTicket.ticket_code"></p>
                    </div>
                </div>

                <!-- Status & Privacy Banner -->
                <div class="mt-3 flex items-center justify-between gap-4 rounded-lg border border-[#007E44]/25 bg-[#EDF7F2] px-3.5 py-2">
                    <div class="text-[0.78rem]">
                        <span class="text-[#4B5563]">Status: </span>
                        <strong class="text-[#0F4C3A]" x-text="selectedTicket.status_label"></strong>
                    </div>
                    <span class="font-code shrink-0 text-[0.72rem] font-semibold text-[#006636]">
                        Identitas Terenkripsi &middot; Disamarkan di Publik
                    </span>
                </div>

                <!-- Structured Metadata Table -->
                <div class="mt-3.5 overflow-hidden rounded-lg border border-black/15">
                    <table class="w-full border-collapse text-left text-[0.8rem]">
                        <tbody>
                            <tr class="border-b border-black/10">
                                <th class="w-48 bg-[#F9FAFB] px-3.5 py-2 font-semibold text-[#4B5563]">Kode Tiket</th>
                                <td class="font-code px-3.5 py-2 font-bold text-[#111827]" x-text="selectedTicket.ticket_code"></td>
                            </tr>
                            <tr class="border-b border-black/10">
                                <th class="bg-[#F9FAFB] px-3.5 py-2 font-semibold text-[#4B5563]">Tanggal &amp; Waktu Lapor</th>
                                <td class="px-3.5 py-2 text-[#111827]" x-text="selectedTicket.created_label + ' · ' + selectedTicket.created_time + ' WIB'"></td>
                            </tr>
                            <tr class="border-b border-black/10">
                                <th class="bg-[#F9FAFB] px-3.5 py-2 font-semibold text-[#4B5563]">Pelapor</th>
                                <td class="px-3.5 py-2 font-medium text-[#111827]" x-text="selectedTicket.reporter_display"></td>
                            </tr>
                            <tr class="border-b border-black/10">
                                <th class="bg-[#F9FAFB] px-3.5 py-2 font-semibold text-[#4B5563]">Instansi / Loket Terlapor</th>
                                <td class="px-3.5 py-2 font-semibold text-[#111827]" x-text="selectedTicket.office_display"></td>
                            </tr>
                            <tr>
                                <th class="bg-[#F9FAFB] px-3.5 py-2 font-semibold text-[#4B5563]">Jenis Layanan</th>
                                <td class="px-3.5 py-2 text-[#111827]" x-text="selectedTicket.service_name"></td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- Fee Audit Summary -->
                <div class="mt-3 grid grid-cols-2 gap-3.5">
                    <div class="rounded-lg border border-black/15 bg-[#F9FAFB] p-3">
                        <p class="text-[0.68rem] font-semibold tracking-wider text-[#6B7280] uppercase">Tarif Resmi Negara</p>
                        <p class="font-mono-num mt-0.5 text-[1.05rem] font-bold text-[#0B5338]" x-text="selectedTicket.official_fee_fmt"></p>
                    </div>
                    <div class="rounded-lg border border-black/15 bg-[#F9FAFB] p-3">
                        <p class="text-[0.68rem] font-semibold tracking-wider text-[#6B7280] uppercase">Selisih Indikasi Pungli</p>
                        <p class="font-mono-num mt-0.5 text-[1.05rem] font-bold" :class="selectedTicket.pungli_delta > 0 ? 'text-[#D4351C]' : 'text-[#0B5338]'" x-text="selectedTicket.pungli_delta_fmt"></p>
                    </div>
                </div>

                <!-- Chronology -->
                <div class="mt-3.5">
                    <p class="text-[0.68rem] font-bold tracking-[0.06em] text-[#4B5563] uppercase">Kronologi Laporan</p>
                    <div class="mt-1 rounded-lg border border-black/15 p-3 text-[0.8rem] leading-relaxed text-[#111827]">
                        <p x-show="selectedTicket.can_view_private && selectedTicket.chronology" x-text="selectedTicket.chronology"></p>
                        <p x-show="!selectedTicket.can_view_private" class="italic text-[#6B7280]">
                            Kronologi terperinci disembunyikan pada salinan publik demi perlindungan privasi pelapor.
                        </p>
                    </div>
                </div>

                <!-- Official Timeline -->
                <div class="mt-3.5">
                    <p class="text-[0.68rem] font-bold tracking-[0.06em] text-[#4B5563] uppercase">Riwayat Progres Penanganan</p>
                    <ol class="mt-1.5 space-y-1.5 rounded-lg border border-black/15 p-3 text-[0.78rem]">
                        <li class="flex items-center justify-between border-b border-black/5 pb-1.5">
                            <span class="font-semibold text-[#111827]">1. Tiket Terbit &amp; Terenkripsi</span>
                            <span class="font-mono-num text-[#4B5563]" x-text="selectedTicket.created_label + ' · ' + selectedTicket.created_time"></span>
                        </li>
                        <li class="flex items-center justify-between border-b border-black/5 pb-1.5">
                            <span :class="selectedTicket.status_step >= 2 ? 'font-semibold text-[#111827]' : 'text-[#6B7280]'">2. Verifikasi CS (Maks. 1×24 Jam)</span>
                            <span class="font-mono-num text-[#4B5563]" x-text="selectedTicket.status_step >= 2 ? 'Terverifikasi' : 'Menunggu'"></span>
                        </li>
                        <li class="flex items-center justify-between border-b border-black/5 pb-1.5">
                            <span :class="selectedTicket.status_step >= 3 ? 'font-semibold text-[#111827]' : 'text-[#6B7280]'" x-text="selectedTicket.agency_label ? '3. Tindak Lanjut (' + selectedTicket.agency_label + ')' : '3. Tindak Lanjut Instansi'"></span>
                            <span class="font-mono-num text-[#4B5563]" x-text="selectedTicket.status_step >= 3 ? selectedTicket.updated_label : 'Menunggu'"></span>
                        </li>
                        <li class="flex items-center justify-between">
                            <span :class="selectedTicket.status_step >= 5 ? 'font-semibold text-[#111827]' : 'text-[#6B7280]'">4. Selesai &amp; Pemulihan Hak</span>
                            <span class="font-mono-num text-[#4B5563]" x-text="selectedTicket.status_step >= 5 ? selectedTicket.updated_label : 'Menunggu'"></span>
                        </li>
                    </ol>
                </div>

                <!-- Official Verification Footer -->
                <div class="mt-4 flex items-end justify-between border-t border-black/15 pt-3 text-[0.7rem] text-[#6B7280]">
                    <div>
                        <p class="font-semibold text-[#111827]">Dokumen Sah Dihasilkan Secara Elektronik oleh SAKPINTU</p>
                        <p class="mt-0.5">Verifikasi keaslian tiket di portal resmi <span class="font-code">/portal-warga/tiket</span> menggunakan kode <strong x-text="selectedTicket.ticket_code"></strong>.</p>
                    </div>
                    <p class="font-code shrink-0 text-right">SAKPINTU-ARCHIVE</p>
                </div>
            </section>
        </template>
    </div>
@endsection
