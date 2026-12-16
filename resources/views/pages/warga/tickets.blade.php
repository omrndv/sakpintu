@extends('layouts.warga')

@section('title', 'Tiket Laporan & Pengaduan — SAKPINTU')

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
            }
        }"
        class="mx-auto w-full max-w-6xl space-y-6 p-4 sm:p-6"
    >
        @if (session('ticket_success'))
            <div class="animate-fade-up rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-[0.875rem] font-semibold text-emerald-900">
                {{ session('ticket_success') }}
            </div>
        @endif

        <!-- Page Header -->
        <header class="flex flex-wrap items-start justify-between gap-4">
            <div class="space-y-1">
                <h1 class="text-[1.45rem] leading-tight font-bold tracking-[-0.025em] text-[#111827] sm:text-[1.75rem]">
                    Tiket Laporan &amp; Pengaduan
                </h1>
                <p class="text-[0.875rem] text-[#6B7280]">
                    Klik tiket untuk melihat detail pelacakan dan status tindak lanjut.
                </p>
            </div>
        </header>

        <!-- Search + Filter Row -->
        <div class="space-y-3">
            <form action="{{ route('portal.warga.tickets') }}" method="GET">
                <div class="flex items-center gap-2 rounded-2xl border border-black/[0.08] bg-white p-2 shadow-2xs transition-colors focus-within:border-[#0B5338]">
                    <i data-lucide="search" class="ml-2.5 h-4 w-4 shrink-0 text-[#9CA3AF]"></i>
                    <input
                        type="text"
                        name="kode"
                        value="{{ $lookupCode }}"
                        placeholder="Lacak kode tiket (misal: SKP-2026-0101)..."
                        class="font-code w-full border-0 bg-transparent py-1.5 text-[0.9rem] text-[#111827] placeholder:text-[#9CA3AF] focus:outline-none"
                    >
                    <button type="submit" class="btn-gov shrink-0 px-5 py-2 text-[0.84rem] font-semibold">
                        Lacak
                    </button>
                </div>
            </form>

            <div class="flex flex-wrap items-center gap-2" role="tablist" aria-label="Filter status tiket">
                <button
                    type="button"
                    @click="statusFilter = 'all'"
                    :class="statusFilter === 'all' ? 'bg-[#0B5338] text-white border-[#0B5338]' : 'bg-white text-[#4B5563] border-black/[0.08] hover:border-[#0B5338]/30 hover:text-[#111827]'"
                    class="inline-flex items-center gap-2 rounded-full border px-3.5 py-1.5 text-[0.8rem] font-semibold transition-colors"
                >
                    <span>Semua</span>
                    <span class="font-mono-num rounded-full px-1.5 py-0.5 text-[0.7rem]" :class="statusFilter === 'all' ? 'bg-white/20 text-white' : 'bg-[#F3F4F6] text-[#4B5563]'">{{ $countAll }}</span>
                </button>

                <button
                    type="button"
                    @click="statusFilter = 'pending'"
                    :class="statusFilter === 'pending' ? 'bg-[#0B5338] text-white border-[#0B5338]' : 'bg-white text-[#4B5563] border-black/[0.08] hover:border-[#0B5338]/30 hover:text-[#111827]'"
                    class="inline-flex items-center gap-2 rounded-full border px-3.5 py-1.5 text-[0.8rem] font-semibold transition-colors"
                >
                    <span>Menunggu Verifikasi</span>
                    <span class="font-mono-num rounded-full px-1.5 py-0.5 text-[0.7rem]" :class="statusFilter === 'pending' ? 'bg-white/20 text-white' : 'bg-[#F3F4F6] text-[#4B5563]'">{{ $countPending }}</span>
                </button>

                <button
                    type="button"
                    @click="statusFilter = 'progress'"
                    :class="statusFilter === 'progress' ? 'bg-[#0B5338] text-white border-[#0B5338]' : 'bg-white text-[#4B5563] border-black/[0.08] hover:border-[#0B5338]/30 hover:text-[#111827]'"
                    class="inline-flex items-center gap-2 rounded-full border px-3.5 py-1.5 text-[0.8rem] font-semibold transition-colors"
                >
                    <span>Diproses</span>
                    <span class="font-mono-num rounded-full px-1.5 py-0.5 text-[0.7rem]" :class="statusFilter === 'progress' ? 'bg-white/20 text-white' : 'bg-[#F3F4F6] text-[#4B5563]'">{{ $countProgress }}</span>
                </button>

                <button
                    type="button"
                    @click="statusFilter = 'done'"
                    :class="statusFilter === 'done' ? 'bg-[#0B5338] text-white border-[#0B5338]' : 'bg-white text-[#4B5563] border-black/[0.08] hover:border-[#0B5338]/30 hover:text-[#111827]'"
                    class="inline-flex items-center gap-2 rounded-full border px-3.5 py-1.5 text-[0.8rem] font-semibold transition-colors"
                >
                    <span>Selesai</span>
                    <span class="font-mono-num rounded-full px-1.5 py-0.5 text-[0.7rem]" :class="statusFilter === 'done' ? 'bg-white/20 text-white' : 'bg-[#F3F4F6] text-[#4B5563]'">{{ $countDone }}</span>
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
            <div class="grid grid-cols-1 items-start gap-5 lg:grid-cols-12">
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
                            :class="selectedId === {{ $ticket->id }} ? 'border-[#0B5338] ring-1 ring-[#0B5338]/20 shadow-sm' : 'border-black/[0.08] hover:border-black/20'"
                            class="w-full rounded-2xl border bg-white p-5 text-left transition-all"
                        >
                            <div class="flex items-start justify-between gap-3">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="font-code rounded-md bg-[#EDF7F2] px-2.5 py-1 text-[0.74rem] font-semibold text-[#0B5338]">
                                        #{{ $ticket->ticket_code }}
                                    </span>
                                    <span class="rounded-full px-2.5 py-0.5 text-[0.74rem] font-semibold {{ $ticket->status === 'resolved' ? 'bg-emerald-100 text-emerald-900' : ($ticket->status === 'rejected' ? 'bg-red-100 text-red-900' : 'bg-amber-100 text-amber-900') }}">
                                        {{ $ticket->status_label }}
                                    </span>
                                </div>
                                <span class="font-mono-num shrink-0 text-[0.9rem] font-bold {{ $ticket->pungli_delta > 0 ? 'text-[#D4351C]' : 'text-[#0B5338]' }}">
                                    {{ $ticket->pungli_delta > 0 ? '+Rp ' . number_format($ticket->pungli_delta, 0, ',', '.') : 'Rp 0' }}
                                </span>
                            </div>

                            <h2 class="mt-3 text-[1rem] leading-snug font-bold text-[#111827]">
                                {{ $ticket->office_name }} — {{ $ticket->city }}
                            </h2>
                            <p class="mt-1 text-[0.82rem] text-[#6B7280]">
                                {{ $ticket->service?->short_name ?? 'Layanan Publik' }} • {{ $ticket->created_at->translatedFormat('d M Y') }}
                            </p>
                        </button>
                    @endforeach
                </div>

                <!-- Right Column: Sticky Detail Pelacakan Panel -->
                <aside class="lg:sticky lg:top-20 lg:col-span-5">
                    <template x-if="selectedTicket">
                        <div class="rounded-2xl border border-black/[0.08] bg-white p-5 shadow-2xs sm:p-6 space-y-5">
                            <!-- Top Code & Masked Name -->
                            <div class="flex items-start justify-between gap-3">
                                <div>
                                    <p class="text-[0.7rem] font-bold tracking-[0.06em] text-[#6B7280] uppercase">Detail Pelacakan</p>
                                    <p class="font-code mt-1 text-[1.15rem] font-bold text-[#111827]" x-text="'#' + selectedTicket.ticket_code"></p>
                                </div>
                                <span class="font-code rounded-lg border border-[#0B5338]/15 bg-[#EDF7F2] px-2.5 py-1 text-[0.74rem] font-semibold text-[#0B5338]" x-text="selectedTicket.reporter_display"></span>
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
                                    <template x-if="selectedTicket.status_step >= 5">
                                        <li class="flex items-start justify-between gap-2">
                                            <div class="flex items-start gap-2.5">
                                                <span class="mt-1.5 h-2 w-2 shrink-0 rounded-full bg-[#10B981]"></span>
                                                <div>
                                                    <p class="font-semibold text-[#111827]" x-text="selectedTicket.status === 'rejected' ? 'Ditolak / Data Kurang' : 'Selesai Ditindaklanjuti'"></p>
                                                    <p x-show="selectedTicket.agency_response" class="mt-0.5 text-[0.78rem] text-[#4B5563]" x-text="selectedTicket.agency_response"></p>
                                                </div>
                                            </div>
                                            <span class="font-mono-num shrink-0 text-[0.74rem] text-[#6B7280]" x-text="selectedTicket.updated_label"></span>
                                        </li>
                                    </template>

                                    <template x-if="selectedTicket.status_step >= 3">
                                        <li class="flex items-start justify-between gap-2">
                                            <div class="flex items-start gap-2.5">
                                                <span class="mt-1.5 h-2 w-2 shrink-0 rounded-full bg-[#10B981]"></span>
                                                <div>
                                                    <p class="font-semibold text-[#111827]" x-text="selectedTicket.agency_label ? 'Diteruskan ke ' + selectedTicket.agency_label : 'Proses Investigasi Instansi'"></p>
                                                    <p x-show="selectedTicket.agency_response && selectedTicket.status_step < 5" class="mt-0.5 text-[0.78rem] text-[#4B5563]" x-text="selectedTicket.agency_response"></p>
                                                </div>
                                            </div>
                                            <span class="font-mono-num shrink-0 text-[0.74rem] text-[#6B7280]" x-text="selectedTicket.updated_label"></span>
                                        </li>
                                    </template>

                                    <template x-if="selectedTicket.status_step >= 2">
                                        <li class="flex items-start justify-between gap-2">
                                            <div class="flex items-start gap-2.5">
                                                <span class="mt-1.5 h-2 w-2 shrink-0 rounded-full bg-[#10B981]"></span>
                                                <div>
                                                    <p class="font-semibold text-[#111827]">Bukti Terverifikasi CS</p>
                                                    <p x-show="selectedTicket.cs_note" class="mt-0.5 text-[0.78rem] text-[#4B5563]" x-text="selectedTicket.cs_note"></p>
                                                </div>
                                            </div>
                                            <span class="font-mono-num shrink-0 text-[0.74rem] text-[#6B7280]">Terverifikasi</span>
                                        </li>
                                    </template>

                                    <li class="flex items-start justify-between gap-2">
                                        <div class="flex items-start gap-2.5">
                                            <span class="mt-1.5 h-2 w-2 shrink-0 rounded-full bg-[#10B981]"></span>
                                            <p class="font-semibold text-[#111827]">Tiket Terbit &amp; Terenkripsi</p>
                                        </div>
                                        <span class="font-mono-num shrink-0 text-[0.74rem] text-[#6B7280]" x-text="selectedTicket.created_label + ' · ' + selectedTicket.created_time"></span>
                                    </li>
                                </ol>
                            </div>
                        </div>
                    </template>
                </aside>
            </div>
        @endif
    </div>
@endsection
