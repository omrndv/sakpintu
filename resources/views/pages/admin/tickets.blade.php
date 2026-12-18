@extends('layouts.admin')

@section('title', 'Tiket Laporan Admin - SAKPINTU')

@section('content')
    @php
        $slaHoursLimit = max(1, (int) ($slaHours ?? 24));
        $maskIdentity = (bool) ($maskReporterIdentity ?? true);
        $ticketItems = $prioritizedTickets->map(function ($ticket) use ($slaHoursLimit, $maskIdentity) {
            $officeLabel = ($ticket->city && ! str_contains(mb_strtolower($ticket->office_name), mb_strtolower($ticket->city)))
                ? $ticket->office_name . ' · ' . $ticket->city
                : $ticket->office_name;

            $filterKey = match ($ticket->status) {
                'submitted' => 'pending',
                'verified_cs', 'assigned_agency', 'in_progress' => 'forwarded',
                'resolved' => 'resolved',
                default => 'other',
            };

            $urgencyRank = match ($ticket->status) {
                'submitted' => 0,
                'verified_cs' => 1,
                'assigned_agency', 'in_progress' => 2,
                'resolved' => 3,
                default => 4,
            };

            $hoursElapsed = $ticket->created_at ? (int) $ticket->created_at->diffInHours(now()) : 0;
            $hoursLeft = max(0, $slaHoursLimit - $hoursElapsed);

            return [
                'id' => $ticket->id,
                'ticket_code' => $ticket->ticket_code,
                'status' => $ticket->status,
                'status_label' => $ticket->status_label,
                'filter_key' => $filterKey,
                'urgency_rank' => $urgencyRank,
                'hours_left' => $hoursLeft,
                'sla_critical' => $ticket->status === 'submitted' && $hoursLeft <= 6,
                'sla_text' => $ticket->status === 'submitted'
                    ? ($hoursLeft > 0 ? 'SLA ' . $hoursLeft . 'j tersisa' : 'Lewat SLA ' . $slaHoursLimit . 'j')
                    : '',
                'target_agency_type' => $ticket->target_agency_type ?: 'ombudsman',
                'agency_label' => $ticket->agency_label,
                'office_label' => $officeLabel,
                'service_name' => $ticket->service?->short_name ?? 'Layanan Publik',
                'masked_reporter_name' => $maskIdentity ? $ticket->masked_reporter_name : ($ticket->reporter_name ?: $ticket->masked_reporter_name),
                'official_fee' => (int) $ticket->official_fee,
                'amount_asked' => (int) $ticket->amount_asked,
                'pungli_delta' => (int) $ticket->pungli_delta,
                'chronology' => $ticket->chronology,
                'evidence_url' => $ticket->evidence_path ? route('ticket.evidence', $ticket) : null,
                'evidence_name' => $ticket->evidence_path ? basename($ticket->evidence_path) : null,
                'cs_note' => $ticket->cs_note,
                'agency_response' => $ticket->agency_response,
                'cs_handler_name' => $ticket->csHandler?->name ?? 'Tim CS SAKPINTU',
                'agency_handler_name' => $ticket->agencyHandler?->name ?? $ticket->agency_label,
                'created_at_full' => $ticket->created_at ? $ticket->created_at->translatedFormat('d M Y · H:i') . ' WIB' : '-',
                'created_at_short' => $ticket->created_at ? $ticket->created_at->translatedFormat('d M Y') : '-',
                'created_ts' => $ticket->created_at?->timestamp ?? 0,
                'verify_url' => route('admin.ticket.verify', $ticket),
                'respond_url' => route('admin.ticket.respond', $ticket),
                'search_haystack' => mb_strtolower(implode(' ', [
                    $ticket->ticket_code,
                    $officeLabel,
                    $ticket->masked_reporter_name,
                    $ticket->service?->short_name ?? '',
                ])),
            ];
        })->values();

        $requestedCode = request('kode', '');
        $initialSelected = $ticketItems->first();
        if ($requestedCode !== '') {
            $matched = $ticketItems->first(fn ($t) => strcasecmp($t['ticket_code'], $requestedCode) === 0);
            if ($matched) {
                $initialSelected = $matched;
            }
        }
    @endphp

    <div
        x-data="{
            tickets: @js($ticketItems),
            ticketFilter: @js(request('status', 'all')),
            ticketQuery: @js($requestedCode),
            sortMode: 'urgent',
            selectedId: @js($initialSelected['id'] ?? null),
            mobileDetailOpen: @js($requestedCode !== ''),
            copiedToast: false,
            lightboxOpen: false,
            lightboxZoom: 1,
            csAction: 'assign',
            csTargetAgency: 'ombudsman',
            csNote: '',
            csSubmitting: false,
            agencyStatus: 'in_progress',
            agencyResponse: '',
            editingResolved: false,
            agencySubmitting: false,
            canVerify: {{ ($user->isCs() || $user->isSuperAdmin()) ? 'true' : 'false' }},
            canRespond: {{ ($user->isAgency() || $user->isSuperAdmin()) ? 'true' : 'false' }},
            quickChips: [
                'Selisih tarif tervalidasi',
                'Teruskan sesuai kewenangan',
                'Minta klarifikasi bukti',
                'Hak warga telah dipulihkan'
            ],

            init() {
                const list = this.filteredTickets();
                if (!this.ticketQuery && list.length > 0) {
                    this.selectedId = list[0].id;
                }
                this.syncFormFromActive();
            },

            filteredTickets() {
                const q = this.ticketQuery.trim().toLowerCase();
                let list = this.tickets.filter((t) => {
                    const matchFilter = this.ticketFilter === 'all' || t.filter_key === this.ticketFilter;
                    const matchQuery = !q || t.search_haystack.includes(q);
                    return matchFilter && matchQuery;
                });

                list = [...list];
                if (this.sortMode === 'urgent') {
                    list.sort((a, b) => (a.urgency_rank - b.urgency_rank) || (a.hours_left - b.hours_left) || (b.created_ts - a.created_ts));
                } else if (this.sortMode === 'newest') {
                    list.sort((a, b) => b.created_ts - a.created_ts);
                } else if (this.sortMode === 'diff') {
                    list.sort((a, b) => b.pungli_delta - a.pungli_delta);
                }

                return list;
            },

            activeIndex() {
                const list = this.filteredTickets();
                const idx = list.findIndex((t) => t.id === this.selectedId);
                return idx !== -1 ? idx : (list.length > 0 ? 0 : -1);
            },

            activeTicket() {
                const list = this.filteredTickets();
                if (list.length === 0) return null;
                const found = list.find((t) => t.id === this.selectedId);
                return found || list[0];
            },

            selectTicket(id, openMobile = false) {
                this.selectedId = id;
                this.syncFormFromActive();
                if (openMobile && window.innerWidth < 1024) {
                    this.mobileDetailOpen = true;
                }
                this.$nextTick(() => {
                    if (this.$refs.detailScroll) {
                        this.$refs.detailScroll.scrollTo({ top: 0, behavior: 'smooth' });
                    }
                });
            },

            stepTicket(delta) {
                const list = this.filteredTickets();
                if (list.length === 0) return;
                const idx = this.activeIndex();
                const nextIdx = idx + delta;
                if (nextIdx >= 0 && nextIdx < list.length) {
                    this.selectTicket(list[nextIdx].id, false);
                }
            },

            syncFormFromActive() {
                const t = this.activeTicket();
                if (!t) return;
                this.csAction = t.status === 'rejected' ? 'reject' : 'assign';
                this.csTargetAgency = t.target_agency_type || 'ombudsman';
                this.csNote = t.cs_note || '';
                this.csSubmitting = false;
                this.agencyStatus = t.status === 'resolved' ? 'resolved' : 'in_progress';
                this.agencyResponse = t.agency_response || '';
                this.editingResolved = false;
                this.agencySubmitting = false;
            },

            agencyFormUnchanged() {
                const t = this.activeTicket();
                if (!t) return true;
                return t.status === this.agencyStatus
                    && (t.agency_response || '').trim() === (this.agencyResponse || '').trim();
            },

            totalDiff() {
                return this.filteredTickets().reduce((sum, t) => sum + (t.pungli_delta || 0), 0);
            },

            formatRp(val) {
                return 'Rp ' + Number(val || 0).toLocaleString('id-ID');
            },

            sortLabel() {
                if (this.sortMode === 'newest') return 'Urut: Terbaru · ↑↓';
                if (this.sortMode === 'diff') return 'Urut: Selisih Terbesar · ↑↓';
                return 'Urut: Paling Mendesak · ↑↓';
            },

            statusBadgeClass(status) {
                if (status === 'resolved') return 'bg-[#E6F4EC] text-[#146C43] border border-[#C3E3D1]';
                if (status === 'submitted') return 'bg-[#FEF3C7] text-[#B45309] border border-[#FDE68A]';
                if (status === 'rejected') return 'bg-[#F3F4F6] text-[#374151] border border-[#E5E7EB]';
                return 'bg-[#E6F3F6] text-[#0F5164] border border-[#C2E0E7]';
            },

            appendQuickChip(chip) {
                const cur = (this.csNote || '').trim();
                if (!cur) {
                    this.csNote = chip + '.';
                } else if (!cur.includes(chip)) {
                    this.csNote = cur + ' ' + chip + '.';
                }
            },

            copyCode(code) {
                if (navigator.clipboard && navigator.clipboard.writeText) {
                    navigator.clipboard.writeText(code);
                }
                this.copiedToast = true;
                setTimeout(() => { this.copiedToast = false; }, 2200);
            },

            resetFilters() {
                this.ticketFilter = 'all';
                this.ticketQuery = '';
                this.sortMode = 'urgent';
                const list = this.filteredTickets();
                if (list.length > 0) this.selectTicket(list[0].id, false);
            },

            handleKeydown(e) {
                if (e.key === 'Escape' && this.lightboxOpen) {
                    this.lightboxOpen = false;
                    return;
                }
                const tag = (document.activeElement && document.activeElement.tagName || '').toLowerCase();
                if (['input', 'textarea', 'select'].includes(tag)) return;
                if (e.key === 'ArrowDown') {
                    e.preventDefault();
                    this.stepTicket(1);
                } else if (e.key === 'ArrowUp') {
                    e.preventDefault();
                    this.stepTicket(-1);
                }
            }
        }"
        @keydown.window="handleKeydown($event)"
        class="flex min-h-0 flex-1 flex-col gap-3"
    >
        <!-- Top Filter, Search & Sort Toolbar (Auto-hidden on mobile when inspecting ticket detail) -->
        <div :class="mobileDetailOpen ? 'hidden lg:block' : 'block'" class="shrink-0 space-y-2">
            <div class="flex flex-col gap-2.5 rounded-2xl border border-[#E5E7E3] bg-white p-3 shadow-2xs xl:flex-row xl:items-center xl:justify-between">
                <!-- Filter Pills (Single-row swipe on mobile with subtle right-edge fade hint) -->
                <div class="relative min-w-0">
                    <div class="scrollbar-none flex flex-nowrap items-center gap-1.5 overflow-x-auto pr-7 pb-0.5 lg:flex-wrap lg:overflow-visible lg:pr-0 lg:pb-0">
                        <button
                            type="button"
                            @click="ticketFilter = 'all'"
                            :class="ticketFilter === 'all' ? 'bg-[#0F4C3A] text-white border-[#0F4C3A] shadow-2xs' : 'bg-[#FAFAF7] text-[#4B5563] border-[#E5E7E3] hover:text-[#111827] hover:border-[#0F4C3A]/30'"
                            class="min-h-[44px] shrink-0 whitespace-nowrap rounded-full border px-3.5 py-2 text-[0.76rem] font-bold transition-colors tabular-nums lg:min-h-[36px] lg:py-1.5"
                        >
                            Semua ({{ $stats['total_tickets'] }})
                        </button>
                        @if (! $user->isAgency())
                            <button
                                type="button"
                                @click="ticketFilter = 'pending'"
                                :class="ticketFilter === 'pending' ? 'bg-[#B45309] text-white border-[#B45309] shadow-2xs' : 'bg-[#FAFAF7] text-[#4B5563] border-[#E5E7E3] hover:text-[#111827] hover:border-amber-300'"
                                class="min-h-[44px] shrink-0 whitespace-nowrap rounded-full border px-3.5 py-2 text-[0.76rem] font-bold transition-colors tabular-nums lg:min-h-[36px] lg:py-1.5"
                            >
                                Menunggu Verifikasi ({{ $stats['pending_cs'] }})
                            </button>
                        @endif
                        <button
                            type="button"
                            @click="ticketFilter = 'forwarded'"
                            :class="ticketFilter === 'forwarded' ? 'bg-[#0F5164] text-white border-[#0F5164] shadow-2xs' : 'bg-[#FAFAF7] text-[#4B5563] border-[#E5E7E3] hover:text-[#111827] hover:border-sky-300'"
                            class="min-h-[44px] shrink-0 whitespace-nowrap rounded-full border px-3.5 py-2 text-[0.76rem] font-bold transition-colors tabular-nums lg:min-h-[36px] lg:py-1.5"
                        >
                            {{ $user->isAgency() ? 'Perlu Tindak Lanjut' : 'Diteruskan' }} ({{ $stats['in_agency'] }})
                        </button>
                        <button
                            type="button"
                            @click="ticketFilter = 'resolved'"
                            :class="ticketFilter === 'resolved' ? 'bg-[#146C43] text-white border-[#146C43] shadow-2xs' : 'bg-[#FAFAF7] text-[#4B5563] border-[#E5E7E3] hover:text-[#111827] hover:border-emerald-300'"
                            class="min-h-[44px] shrink-0 whitespace-nowrap rounded-full border px-3.5 py-2 text-[0.76rem] font-bold transition-colors tabular-nums lg:min-h-[36px] lg:py-1.5"
                        >
                            Selesai ({{ $stats['resolved'] }})
                        </button>
                    </div>
                    <div aria-hidden="true" class="pointer-events-none absolute inset-y-0 right-0 w-8 bg-gradient-to-l from-white via-white/80 to-transparent lg:hidden"></div>
                </div>

                <!-- Search & Sort Controls -->
                <div class="flex flex-col gap-2 sm:flex-row sm:items-center">
                    <div class="relative flex min-h-[44px] items-center rounded-xl border border-[#E5E7E3] bg-[#FAFAF7] px-3 focus-within:border-[#0F4C3A] focus-within:bg-white sm:w-72 lg:min-h-[38px]">
                        <i data-lucide="search" class="mr-2 h-4 w-4 shrink-0 text-[#9CA3AF]"></i>
                        <input
                            type="search"
                            x-model="ticketQuery"
                            placeholder="Cari kode tiket, instansi, pelapor..."
                            class="min-h-[44px] w-full border-0 bg-transparent text-[16px] text-[#111827] placeholder:text-[#9CA3AF] focus:outline-none sm:text-[0.8rem] lg:min-h-[36px]"
                        >
                        <button
                            type="button"
                            x-show="ticketQuery.length > 0"
                            x-cloak
                            @click="ticketQuery = ''"
                            aria-label="Hapus pencarian"
                            class="ml-1 flex h-9 w-9 shrink-0 items-center justify-center rounded-full text-[#6B7280] hover:bg-black/5 hover:text-[#111827]"
                        >
                            <i data-lucide="x" class="h-4 w-4"></i>
                        </button>
                    </div>

                    <div class="relative shrink-0">
                        <select
                            x-model="sortMode"
                            aria-label="Urutkan tiket"
                            class="admin-select min-h-[44px] w-full cursor-pointer rounded-xl border border-[#E5E7E3] bg-[#FAFAF7] py-2 pl-3 text-[16px] font-semibold text-[#111827] focus:border-[#0F4C3A] focus:bg-white focus:outline-none sm:w-auto sm:text-[0.8rem] lg:min-h-[38px] lg:py-1.5"
                        >
                            <option value="urgent">Urut: Paling Mendesak</option>
                            <option value="newest">Urut: Terbaru</option>
                            <option value="diff">Urut: Selisih Terbesar</option>
                        </select>
                    </div>
                </div>
            </div>

            <!-- Micro Summary Line -->
            <div class="flex flex-wrap items-center justify-between gap-2 px-1 text-[0.74rem] text-[#6B7280]">
                <p class="tabular-nums">
                    Menampilkan <strong class="font-bold text-[#111827]" x-text="filteredTickets().length + ' tiket'"></strong>
                    &middot; Total selisih
                    <strong class="font-mono-num font-bold text-[#B42318]" x-text="formatRp(totalDiff())"></strong>
                </p>
                <p class="hidden items-center gap-1.5 text-[0.7rem] font-medium text-[#9CA3AF] lg:inline-flex">
                    Pintasan keyboard:
                    <kbd class="rounded border border-[#E5E7E3] bg-white px-1.5 py-0.5 font-mono text-[0.65rem] text-[#374151]">&uarr;</kbd>
                    <kbd class="rounded border border-[#E5E7E3] bg-white px-1.5 py-0.5 font-mono text-[0.65rem] text-[#374151]">&darr;</kbd>
                    ganti tiket
                </p>
            </div>
        </div>

        <!-- Master-Detail Split-Pane Workspace -->
        <div class="grid min-h-0 flex-1 grid-cols-1 gap-3 lg:gap-4 lg:grid-cols-[minmax(330px,38%)_1fr]">
            <!-- LEFT PANE: TICKET QUEUE (MASTER) -->
            <section
                aria-label="Antrean Tiket"
                :class="mobileDetailOpen ? 'hidden lg:flex' : 'flex'"
                class="min-h-0 flex-col overflow-hidden rounded-2xl border border-[#E5E7E3] bg-white shadow-2xs"
            >
                <!-- Sticky Mini-Header -->
                <div class="flex shrink-0 items-center justify-between gap-2 border-b border-[#E5E7E3] bg-[#FAFAF7]/80 px-4 py-2.5">
                    <p class="flex items-center gap-1.5 text-[0.72rem] font-bold tracking-wider text-[#374151] uppercase">
                        <i data-lucide="list-filter" class="h-3.5 w-3.5 text-[#0F4C3A]"></i>
                        Antrean Tiket
                    </p>
                    <span
                        class="hidden items-center gap-1 rounded-full border border-[#DCE5E1] bg-[#F2F7F4] px-2.5 py-0.5 text-[0.7rem] font-bold text-[#0F4C3A] lg:inline-flex"
                        x-text="sortLabel()"
                    ></span>
                </div>

                <!-- Scrollable Ticket Queue -->
                <div class="min-h-0 flex-1 space-y-2.5 overflow-y-auto p-3">
                    <template x-for="t in filteredTickets()" :key="t.id">
                        <button
                            type="button"
                            @click="selectTicket(t.id, true)"
                            :class="(activeTicket() && activeTicket().id === t.id)
                                ? 'border-l-4 border-l-[#0F4C3A] bg-[#F2F7F4] border-[#DCE5E1]'
                                : 'border-l-4 border-l-transparent bg-white hover:bg-[#FAFAF7] border-[#E5E7E3]'"
                            class="w-full space-y-2 rounded-xl border p-3.5 text-left transition-all"
                        >
                            <div class="flex items-start justify-between gap-2">
                                <div class="flex flex-wrap items-center gap-1.5">
                                    <span class="font-mono-num rounded-md border border-[#DCE5E1] bg-[#F1F5F3] px-1.5 py-0.5 text-[0.66rem] font-bold text-[#1E3A32]" x-text="'#' + t.ticket_code"></span>
                                    <span class="rounded-full px-2 py-0.5 text-[0.63rem] font-bold" :class="statusBadgeClass(t.status)" x-text="t.status_label"></span>
                                </div>
                                <span
                                    class="font-mono-num shrink-0 text-[0.78rem] font-bold tabular-nums"
                                    :class="t.status === 'resolved' || t.pungli_delta === 0 ? 'text-[#146C43]' : 'text-[#B42318]'"
                                    x-text="t.pungli_delta > 0 ? '+' + formatRp(t.pungli_delta) : 'Rp 0'"
                                ></span>
                            </div>

                            <div>
                                <p class="line-clamp-2 text-[0.82rem] leading-snug font-bold text-[#111827]" x-text="t.office_label"></p>
                                <p class="mt-0.5 truncate text-[0.72rem] text-[#6B7280]" x-text="t.service_name"></p>
                            </div>

                            <div class="flex items-center justify-between gap-2 border-t border-[#E5E7E3]/70 pt-1.5">
                                <template x-if="t.status === 'submitted'">
                                    <span
                                        class="font-mono-num inline-flex items-center gap-1.5 rounded-full border px-2 py-0.5 text-[0.63rem] font-bold tabular-nums"
                                        :class="t.sla_critical ? 'bg-[#FEF2F2] border-[#FECDCA] text-[#B42318]' : 'bg-[#FEF3C7] border-[#FDE68A] text-[#B45309]'"
                                    >
                                        <span x-show="t.sla_critical" class="h-1.5 w-1.5 rounded-full bg-[#C92A2A]"></span>
                                        <span x-text="t.sla_text"></span>
                                    </span>
                                </template>
                                <template x-if="t.status !== 'submitted'">
                                    <span class="inline-flex items-center gap-1 truncate text-[0.68rem] font-semibold text-[#6B7280]" x-text="'→ ' + (t.agency_label || 'Dalam Proses')"></span>
                                </template>

                                <div class="font-mono-num flex shrink-0 items-center gap-1.5 text-[0.66rem] text-[#9CA3AF] tabular-nums">
                                    <svg x-show="t.evidence_url" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-3.5 w-3.5 text-[#0F4C3A]" title="Ada lampiran bukti">
                                        <path d="m21.44 11.05-9.19 9.19a6 6 0 0 1-8.49-8.49l8.57-8.57A4 4 0 1 1 18 8.84l-8.59 8.57a2 2 0 0 1-2.83-2.83l8.49-8.48"/>
                                    </svg>
                                    <span x-text="t.created_at_short"></span>
                                </div>
                            </div>
                        </button>
                    </template>

                    <div x-show="filteredTickets().length === 0" x-cloak class="rounded-xl border border-dashed border-[#E5E7E3] bg-[#FAFAF7]/70 p-8 text-center">
                        <p class="text-[0.84rem] font-bold text-[#111827]">Tidak ada tiket ditemukan</p>
                        <p class="mt-1 text-[0.74rem] text-[#6B7280]">Ubah filter status atau kata kunci pencarian.</p>
                        <button
                            type="button"
                            @click="resetFilters()"
                            class="mt-3 rounded-xl bg-[#0F4C3A] px-3.5 py-1.5 text-[0.75rem] font-bold text-white hover:bg-[#0A382A]"
                        >
                            Reset Filter
                        </button>
                    </div>
                </div>
            </section>

            <!-- RIGHT PANE: VERIFICATION WORKSPACE (DETAIL) -->
            <section
                aria-label="Ruang Kerja Verifikasi Tiket"
                :class="mobileDetailOpen ? 'flex' : 'hidden lg:flex'"
                class="min-h-0 flex-col overflow-hidden rounded-2xl border border-[#E5E7E3] bg-white shadow-2xs"
            >
                <!-- Mobile Drill-Down Back Button -->
                <div class="flex shrink-0 items-center justify-between border-b border-[#E5E7E3] bg-[#FAFAF7]/90 px-3 py-2 lg:hidden">
                    <button
                        type="button"
                        @click="mobileDetailOpen = false"
                        class="inline-flex min-h-[44px] items-center gap-1.5 rounded-xl bg-white px-3.5 py-2 text-[0.82rem] font-bold text-[#0F4C3A] ring-1 ring-black/[0.08] active:scale-95"
                    >
                        <span>&larr; Antrean</span>
                    </button>
                    <span class="font-mono-num text-[0.75rem] font-semibold text-[#6B7280]" x-text="activeTicket() ? ('#' + activeTicket().ticket_code) : ''"></span>
                </div>

                <!-- Scrollable Detail Body -->
                <div x-ref="detailScroll" class="min-h-0 flex-1 overflow-y-auto p-4 sm:p-6">
                    <template x-if="!activeTicket()">
                        <div class="flex h-full flex-col items-center justify-center p-10 text-center text-[#6B7280]">
                            <p class="text-[0.9rem] font-semibold">Tidak ada tiket untuk ditampilkan.</p>
                        </div>
                    </template>

                    <template x-if="activeTicket()">
                        <div class="space-y-5">
                            <!-- Detail Header -->
                            <div class="space-y-2 border-b border-[#E5E7E3] pb-4">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="font-mono-num inline-flex items-center rounded-lg border border-[#DCE5E1] bg-[#F1F5F3] px-2 py-0.5 text-[0.75rem] font-bold text-[#1E3A32]" x-text="'#' + activeTicket().ticket_code"></span>
                                    <button
                                        type="button"
                                        @click="copyCode('#' + activeTicket().ticket_code)"
                                        class="relative inline-flex items-center gap-1 rounded-lg border border-[#E5E7E3] bg-[#FAFAF7] px-2.5 py-1 text-[0.72rem] font-semibold text-[#6B7280] transition-colors before:absolute before:-inset-2 hover:bg-[#F2F7F4] hover:text-[#0F4C3A]"
                                    >
                                        <span x-text="copiedToast ? 'Tersalin!' : 'Salin'"></span>
                                    </button>
                                    <span class="rounded-full px-2.5 py-0.5 text-[0.68rem] font-bold" :class="statusBadgeClass(activeTicket().status)" x-text="activeTicket().status_label"></span>
                                    <template x-if="activeTicket().status === 'submitted'">
                                        <span
                                            class="font-mono-num inline-flex items-center gap-1.5 rounded-full border px-2.5 py-0.5 text-[0.68rem] font-bold tabular-nums"
                                            :class="activeTicket().sla_critical ? 'bg-[#FEF2F2] border-[#FECDCA] text-[#B42318]' : 'bg-[#FEF3C7] border-[#FDE68A] text-[#B45309]'"
                                            x-text="activeTicket().sla_text"
                                        ></span>
                                    </template>
                                </div>

                                <div>
                                    <h2 class="text-[1.15rem] leading-snug font-extrabold tracking-tight text-[#111827]" x-text="activeTicket().office_label"></h2>
                                    <p class="mt-0.5 text-[0.8rem] font-medium text-[#6B7280] tabular-nums" x-text="activeTicket().service_name + ' · Masuk: ' + activeTicket().created_at_full"></p>
                                </div>

                                <!-- Reporter Privacy Strip -->
                                <div class="pt-1 text-[0.76rem]">
                                    <span class="text-[#374151]">
                                        Pelapor: <strong class="font-mono-num text-[#111827]" x-text="activeTicket().masked_reporter_name"></strong>
                                    </span>
                                </div>
                            </div>

                            <!-- 3-Column Bento Tariff Comparison -->
                            <div class="grid grid-cols-1 gap-2.5 sm:grid-cols-3">
                                <div class="rounded-xl border border-[#E5E7E3] bg-[#FAFAF7] p-3.5">
                                    <p class="text-[0.66rem] font-bold tracking-wider text-[#6B7280] uppercase">Tarif Resmi</p>
                                    <p class="font-mono-num mt-1 text-[1.1rem] font-bold text-[#0F4C3A] tabular-nums" x-text="formatRp(activeTicket().official_fee)"></p>
                                    <p class="mt-0.5 text-[0.68rem] font-medium text-[#6B7280]">Ketentuan layanan</p>
                                </div>
                                <div class="rounded-xl border border-[#E5E7E3] bg-[#FAFAF7] p-3.5">
                                    <p class="text-[0.66rem] font-bold tracking-wider text-[#6B7280] uppercase">Diminta di Loket</p>
                                    <p class="font-mono-num mt-1 text-[1.1rem] font-bold text-[#111827] tabular-nums" x-text="formatRp(activeTicket().amount_asked)"></p>
                                    <p class="mt-0.5 text-[0.68rem] font-medium text-[#6B7280]">Klaim laporan warga</p>
                                </div>
                                <div class="rounded-xl border border-[#FECDCA] bg-[#FEF2F2] p-3.5">
                                    <p class="text-[0.66rem] font-bold tracking-wider text-[#B42318] uppercase">Selisih Pungli</p>
                                    <p class="font-mono-num mt-1 text-[1.1rem] font-extrabold text-[#B42318] tabular-nums" x-text="activeTicket().pungli_delta > 0 ? '+' + formatRp(activeTicket().pungli_delta) : 'Rp 0'"></p>
                                    <p class="mt-0.5 text-[0.68rem] font-semibold text-[#B42318]/80">Di atas tarif resmi</p>
                                </div>
                            </div>

                            <!-- Chronology & Attachment Evidence -->
                            <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                                <div class="rounded-xl border border-[#E5E7E3] bg-[#FAFAF7] p-4">
                                    <p class="mb-2 text-[0.68rem] font-bold tracking-wider text-[#6B7280] uppercase">Kronologi Warga</p>
                                    <p class="text-[0.82rem] leading-relaxed text-[#374151]" x-text="activeTicket().chronology"></p>
                                </div>

                                <div class="flex flex-col">
                                    <p class="mb-2 text-[0.68rem] font-bold tracking-wider text-[#6B7280] uppercase">Lampiran Bukti</p>
                                    <template x-if="activeTicket().evidence_url">
                                        <button
                                            type="button"
                                            @click="lightboxZoom = 1; lightboxOpen = true"
                                            class="group flex flex-1 flex-col justify-between rounded-xl border border-[#E5E7E3] bg-white p-2 text-left transition-colors hover:border-[#0F4C3A]"
                                        >
                                            <div class="relative flex h-32 w-full items-center justify-center overflow-hidden rounded-lg bg-[#FAFAF7]">
                                                <img :src="activeTicket().evidence_url" alt="Bukti lampiran" class="h-full w-full object-cover">
                                                <div class="absolute inset-0 flex items-center justify-center bg-black/0 transition-colors group-hover:bg-black/35">
                                                    <span class="rounded-full bg-white px-3 py-1 text-[0.72rem] font-bold text-[#111827] opacity-0 shadow transition-opacity group-hover:opacity-100">
                                                        Perbesar
                                                    </span>
                                                </div>
                                            </div>
                                            <div class="mt-2 flex items-center justify-between px-1 text-[0.7rem]">
                                                <span class="font-mono-num truncate font-semibold text-[#111827]" x-text="activeTicket().evidence_name || 'lampiran_bukti'"></span>
                                                <span class="shrink-0 font-bold text-[#0F4C3A]">Perbesar</span>
                                            </div>
                                        </button>
                                    </template>
                                    <template x-if="!activeTicket().evidence_url">
                                        <div class="flex min-h-[118px] flex-1 flex-col items-center justify-center rounded-xl border border-dashed border-[#CFD5D0] bg-[#FAFAF7]/70 px-4 py-5 text-center">
                                            <p class="text-[0.76rem] font-medium text-[#6B7280]">Tidak ada lampiran bukti diunggah oleh pelapor.</p>
                                        </div>
                                    </template>
                                </div>
                            </div>

                            <!-- Progress & History Timeline -->
                            <div class="rounded-xl border border-[#E5E7E3] bg-[#FAFAF7] p-4">
                                <p class="mb-3 text-[0.68rem] font-bold tracking-wider text-[#6B7280] uppercase">Progres &amp; Riwayat Tiket</p>
                                <div class="space-y-2.5 pl-1 text-[0.76rem]">
                                    <div class="flex items-start gap-3">
                                        <span class="mt-1.5 h-2.5 w-2.5 shrink-0 rounded-full bg-[#146C43]"></span>
                                        <div>
                                            <p class="font-bold text-[#111827]">1. Tiket Terbit &amp; Terenkripsi</p>
                                            <p class="font-mono-num text-[0.68rem] text-[#6B7280] tabular-nums" x-text="activeTicket().created_at_full"></p>
                                        </div>
                                    </div>
                                    <div class="flex items-start gap-3">
                                        <span
                                            class="mt-1.5 h-2.5 w-2.5 shrink-0 rounded-full"
                                            :class="activeTicket().status === 'submitted' ? 'bg-[#B45309]' : 'bg-[#146C43]'"
                                        ></span>
                                        <div>
                                            <p class="font-bold text-[#111827]">2. Verifikasi CS (Maks. 1&times;24 Jam)</p>
                                            <p class="text-[0.7rem] text-[#6B7280]" x-text="activeTicket().status === 'submitted' ? 'Sedang menunggu verifikasi dan pengecekan bukti.' : ('Diperiksa oleh ' + activeTicket().cs_handler_name)"></p>
                                        </div>
                                    </div>
                                    <div class="flex items-start gap-3">
                                        <span
                                            class="mt-1.5 h-2.5 w-2.5 shrink-0 rounded-full"
                                            :class="activeTicket().status === 'resolved' ? 'bg-[#146C43]' : (['verified_cs', 'assigned_agency', 'in_progress'].includes(activeTicket().status) ? 'bg-[#0F5164]' : 'bg-[#CBD5CE]')"
                                        ></span>
                                        <div>
                                            <p class="font-bold" :class="activeTicket().status === 'submitted' ? 'text-[#9CA3AF]' : 'text-[#111827]'">3. Tindak Lanjut Instansi</p>
                                            <p class="text-[0.7rem] text-[#6B7280]" x-text="activeTicket().status !== 'submitted' && activeTicket().agency_label ? ('Tujuan: ' + activeTicket().agency_label) : 'Menunggu penerusan dari CS.'"></p>
                                        </div>
                                    </div>
                                    <div class="flex items-start gap-3">
                                        <span class="mt-1.5 h-2.5 w-2.5 shrink-0 rounded-full" :class="activeTicket().status === 'resolved' ? 'bg-[#146C43]' : 'bg-[#CBD5CE]'"></span>
                                        <div>
                                            <p class="font-bold" :class="activeTicket().status === 'resolved' ? 'text-[#111827]' : 'text-[#9CA3AF]'">4. Selesai &amp; Pemulihan Hak</p>
                                        </div>
                                    </div>
                                </div>

                                <template x-if="activeTicket().cs_note || activeTicket().agency_response">
                                    <div class="mt-3.5 space-y-2 border-t border-[#E5E7E3] pt-3">
                                        <template x-if="activeTicket().cs_note">
                                            <div class="rounded-lg border border-[#E5E7E3] bg-white p-2.5 text-[0.76rem]">
                                                <p class="text-[0.68rem] font-bold text-[#0F4C3A]">Catatan Verifikasi CS &middot; <span x-text="activeTicket().cs_handler_name"></span></p>
                                                <p class="mt-1 text-[#374151]" x-text="activeTicket().cs_note"></p>
                                            </div>
                                        </template>
                                        <template x-if="activeTicket().agency_response">
                                            <div class="rounded-lg border border-[#C3E3D1] bg-[#E6F4EC]/70 p-2.5 text-[0.76rem]">
                                                <p class="text-[0.68rem] font-bold text-[#146C43]">Tanggapan Resmi Instansi &middot; <span x-text="activeTicket().agency_handler_name"></span></p>
                                                <p class="mt-1 text-[#0A382A]" x-text="activeTicket().agency_response"></p>
                                            </div>
                                        </template>
                                    </div>
                                </template>
                            </div>

                            <!-- CS Verification Action Panel -->
                            <template x-if="canVerify && ['submitted', 'verified_cs', 'assigned_agency'].includes(activeTicket().status)">
                                <form
                                    :action="activeTicket().verify_url"
                                    method="POST"
                                    @submit="csSubmitting = true"
                                    class="overflow-hidden rounded-xl border border-[#DCE5E1] bg-white"
                                >
                                    @csrf
                                    <div class="border-b border-[#DCE5E1] bg-[#F2F7F4] px-4 py-2.5">
                                        <p class="text-[0.74rem] font-bold tracking-wider text-[#0F4C3A] uppercase">Aksi CS: Verifikasi &amp; Teruskan</p>
                                    </div>

                                    <div class="space-y-3.5 p-4">
                                        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                                            <div>
                                                <label class="mb-1 block text-[0.75rem] font-bold text-[#111827]">Tindakan / Status</label>
                                                <select
                                                    name="action"
                                                    x-model="csAction"
                                                    class="admin-select min-h-[44px] w-full rounded-xl border border-[#E5E7E3] bg-[#FAFAF7] py-2 pl-3 text-[16px] font-semibold text-[#111827] focus:border-[#0F4C3A] focus:bg-white focus:outline-none sm:text-[0.8rem]"
                                                >
                                                    <option value="assign">Verifikasi &amp; Teruskan</option>
                                                    <option value="reject">Tolak / Data Kurang</option>
                                                </select>
                                            </div>

                                            <div x-show="csAction === 'assign'">
                                                <label class="mb-1 block text-[0.75rem] font-bold text-[#111827]">Instansi Tujuan</label>
                                                <select
                                                    name="target_agency_type"
                                                    x-model="csTargetAgency"
                                                    :disabled="csAction !== 'assign'"
                                                    class="admin-select min-h-[44px] w-full rounded-xl border border-[#E5E7E3] bg-[#FAFAF7] py-2 pl-3 text-[16px] font-semibold text-[#111827] focus:border-[#0F4C3A] focus:bg-white focus:outline-none disabled:opacity-50 sm:text-[0.8rem]"
                                                >
                                                    <option value="polisi">Kepolisian / Propam</option>
                                                    <option value="pemda">Pemda / Disdukcapil</option>
                                                    <option value="imigrasi">Ditjen Imigrasi</option>
                                                    <option value="ombudsman">Ombudsman RI</option>
                                                </select>
                                            </div>
                                        </div>

                                        <div>
                                            <label class="mb-1 block text-[0.75rem] font-bold text-[#111827]">Catatan Verifikasi CS</label>
                                            <textarea
                                                name="cs_note"
                                                x-model="csNote"
                                                required
                                                rows="3"
                                                placeholder="Tulis catatan verifikasi atau instruksi tindak lanjut..."
                                                class="w-full resize-none rounded-xl border border-[#E5E7E3] bg-[#FAFAF7] px-3 py-2.5 text-[16px] text-[#111827] placeholder:text-[#9CA3AF] focus:border-[#0F4C3A] focus:bg-white focus:outline-none sm:text-[0.8rem]"
                                            ></textarea>

                                            <!-- Quick Note Chips -->
                                            <div class="mt-2 flex flex-wrap gap-1.5">
                                                <template x-for="chip in quickChips" :key="chip">
                                                    <button
                                                        type="button"
                                                        @click="appendQuickChip(chip)"
                                                        class="min-h-[44px] rounded-full border border-[#DCE5E1] bg-[#F2F7F4] px-3.5 py-2 text-[0.75rem] font-semibold text-[#0F4C3A] transition-colors hover:bg-[#E6F0EA] lg:min-h-[34px] lg:py-1"
                                                        x-text="'+ ' + chip"
                                                    ></button>
                                                </template>
                                            </div>
                                        </div>

                                        <div class="flex justify-end pt-1">
                                            <button
                                                type="submit"
                                                :disabled="csSubmitting || !csNote.trim()"
                                                class="min-h-[44px] w-full rounded-xl bg-[#0F4C3A] px-5 py-2.5 text-[0.82rem] font-bold text-white shadow-2xs transition-colors hover:bg-[#0A382A] disabled:cursor-not-allowed disabled:opacity-45 sm:w-auto"
                                                x-text="csSubmitting ? 'Menyimpan...' : (csAction === 'assign' ? 'Simpan Verifikasi & Teruskan' : 'Simpan Penolakan')"
                                            ></button>
                                        </div>
                                    </div>
                                </form>
                            </template>

                            <!-- Agency Official Response Panel (Read-Only Guard for Resolved Tickets) -->
                            <template x-if="canRespond && activeTicket().status !== 'rejected'">
                                <div>
                                    <!-- Read-Only Summary Card when ticket is already resolved -->
                                    <div
                                        x-show="activeTicket().status === 'resolved' && !editingResolved"
                                        class="flex flex-col justify-between gap-3 rounded-xl border border-[#C3E3D1] bg-[#E6F4EC]/75 p-4 sm:flex-row sm:items-center"
                                    >
                                        <div class="min-w-0">
                                            <p class="text-[0.82rem] font-extrabold text-[#146C43]">Tiket ini sudah ditandai Selesai</p>
                                            <p class="mt-0.5 text-[0.75rem] text-[#0A382A]/85">Tanggapan resmi instansi telah tayang ke pelapor. Klik tombol di samping jika perlu memperbarui catatan.</p>
                                        </div>
                                        <button
                                            type="button"
                                            @click="editingResolved = true"
                                            class="min-h-[44px] shrink-0 rounded-xl border border-[#0F4C3A]/25 bg-white px-4 py-2 text-[0.78rem] font-bold text-[#0F4C3A] transition-colors hover:bg-[#F2F7F4]"
                                        >
                                            Perbarui Tanggapan
                                        </button>
                                    </div>

                                    <!-- Editable Agency Form -->
                                    <form
                                        x-show="activeTicket().status !== 'resolved' || editingResolved"
                                        :action="activeTicket().respond_url"
                                        method="POST"
                                        @submit="agencySubmitting = true"
                                        class="overflow-hidden rounded-xl border border-[#C3E3D1] bg-white"
                                    >
                                        @csrf
                                        <div class="flex items-center justify-between gap-2 border-b border-[#C3E3D1] bg-[#E6F4EC] px-4 py-2.5">
                                            <p class="text-[0.74rem] font-bold tracking-wider text-[#146C43] uppercase">Aksi Instansi: Tindak Lanjut Resmi</p>
                                            <button
                                                type="button"
                                                x-show="activeTicket().status === 'resolved' && editingResolved"
                                                @click="syncFormFromActive()"
                                                class="text-[0.74rem] font-bold text-[#146C43] hover:underline"
                                            >
                                                Batal
                                            </button>
                                        </div>

                                        <div class="space-y-3.5 p-4">
                                            <div>
                                                <label class="mb-1 block text-[0.75rem] font-bold text-[#111827]">Status Penanganan</label>
                                                <select
                                                    name="status"
                                                    x-model="agencyStatus"
                                                    class="admin-select min-h-[44px] w-full rounded-xl border border-[#E5E7E3] bg-[#FAFAF7] py-2 pl-3 text-[16px] font-semibold text-[#111827] focus:border-[#0F4C3A] focus:bg-white focus:outline-none sm:text-[0.8rem]"
                                                >
                                                    <option value="in_progress">Sedang Ditindaklanjuti</option>
                                                    <option value="resolved">Selesai Ditangani</option>
                                                </select>
                                            </div>

                                            <div>
                                                <label class="mb-1 block text-[0.75rem] font-bold text-[#111827]">Tanggapan Resmi</label>
                                                <textarea
                                                    name="agency_response"
                                                    x-model="agencyResponse"
                                                    required
                                                    rows="3"
                                                    placeholder="Tulis hasil tindak lanjut resmi..."
                                                    class="w-full resize-none rounded-xl border border-[#E5E7E3] bg-[#FAFAF7] px-3 py-2.5 text-[16px] text-[#111827] placeholder:text-[#9CA3AF] focus:border-[#0F4C3A] focus:bg-white focus:outline-none sm:text-[0.8rem]"
                                                ></textarea>
                                            </div>

                                            <div class="flex justify-end">
                                                <button
                                                    type="submit"
                                                    :disabled="agencySubmitting || !agencyResponse.trim() || agencyFormUnchanged()"
                                                    class="min-h-[44px] w-full rounded-xl bg-[#0F4C3A] px-5 py-2.5 text-[0.82rem] font-bold text-white shadow-2xs transition-colors hover:bg-[#0A382A] disabled:cursor-not-allowed disabled:opacity-45 sm:w-auto"
                                                    x-text="agencySubmitting ? 'Menyimpan...' : 'Kirim Tanggapan Resmi'"
                                                ></button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </template>
                        </div>
                    </template>
                </div>

                <!-- Sticky Bottom Prev / Next Batch Triage Footer -->
                <div class="flex shrink-0 items-center justify-between gap-2 border-t border-[#E5E7E3] bg-[#FAFAF7]/90 px-3 py-2 sm:px-5 sm:py-2.5">
                    <button
                        type="button"
                        @click="stepTicket(-1)"
                        :disabled="activeIndex() <= 0"
                        class="inline-flex min-h-[44px] items-center gap-1.5 whitespace-nowrap rounded-xl border border-[#E5E7E3] bg-white px-3.5 py-2 text-[0.76rem] font-bold text-[#374151] transition-colors hover:bg-[#F2F7F4] hover:text-[#0F4C3A] disabled:pointer-events-none disabled:opacity-40 lg:min-h-[36px] lg:py-1.5"
                    >
                        <span class="sm:hidden">&larr; Sblm</span>
                        <span class="hidden sm:inline">&larr; Tiket Sebelumnya</span>
                    </button>
                    <span
                        class="font-mono-num whitespace-nowrap text-[0.76rem] font-semibold text-[#6B7280] tabular-nums"
                        x-text="filteredTickets().length > 0 ? ((activeIndex() + 1) + ' / ' + filteredTickets().length) : '0 / 0'"
                    ></span>
                    <button
                        type="button"
                        @click="stepTicket(1)"
                        :disabled="activeIndex() < 0 || activeIndex() >= filteredTickets().length - 1"
                        class="inline-flex min-h-[44px] items-center gap-1.5 whitespace-nowrap rounded-xl border border-[#E5E7E3] bg-white px-3.5 py-2 text-[0.76rem] font-bold text-[#374151] transition-colors hover:bg-[#F2F7F4] hover:text-[#0F4C3A] disabled:pointer-events-none disabled:opacity-40 lg:min-h-[36px] lg:py-1.5"
                    >
                        <span class="sm:hidden">Lanjut &rarr;</span>
                        <span class="hidden sm:inline">Tiket Berikutnya &rarr;</span>
                    </button>
                </div>
            </section>
        </div>

        <!-- Evidence Lightbox Zoom Modal (1x / 1.5x / 2x) -->
        <div
            x-show="lightboxOpen"
            x-cloak
            role="dialog"
            aria-modal="true"
            @click.self="lightboxOpen = false"
            class="fixed inset-0 z-[100] flex items-center justify-center bg-[#111827]/75 p-3 backdrop-blur-sm sm:p-4"
        >
            <div class="flex max-h-[90dvh] w-full max-w-2xl flex-col overflow-hidden rounded-2xl border border-[#E5E7E3] bg-white shadow-2xl">
                <div class="flex flex-wrap items-center justify-between gap-2 border-b border-[#E5E7E3] px-4 py-3 sm:px-5 sm:py-3.5">
                    <div class="min-w-0 flex-1">
                        <p class="font-mono-num truncate text-[0.84rem] font-bold text-[#111827]" x-text="activeTicket() ? (activeTicket().evidence_name || 'lampiran_bukti') : ''"></p>
                        <p class="text-[0.7rem] text-[#6B7280]" x-text="activeTicket() ? ('Bukti terenkripsi · Tiket #' + activeTicket().ticket_code) : ''"></p>
                    </div>
                    <div class="flex shrink-0 items-center gap-2">
                        <div class="font-mono-num inline-flex items-center rounded-lg border border-[#E5E7E3] bg-[#FAFAF7] p-0.5 text-[0.74rem] font-bold">
                            <button type="button" @click="lightboxZoom = 1" :class="lightboxZoom === 1 ? 'bg-white text-[#111827] shadow-2xs' : 'text-[#6B7280] hover:text-[#111827]'" class="min-h-[40px] rounded-md px-3 py-1">1x</button>
                            <button type="button" @click="lightboxZoom = 1.5" :class="lightboxZoom === 1.5 ? 'bg-white text-[#111827] shadow-2xs' : 'text-[#6B7280] hover:text-[#111827]'" class="min-h-[40px] rounded-md px-3 py-1">1.5x</button>
                            <button type="button" @click="lightboxZoom = 2" :class="lightboxZoom === 2 ? 'bg-white text-[#111827] shadow-2xs' : 'text-[#6B7280] hover:text-[#111827]'" class="min-h-[40px] rounded-md px-3 py-1">2x</button>
                        </div>
                        <button
                            type="button"
                            @click="lightboxOpen = false"
                            aria-label="Tutup pratinjau bukti"
                            class="flex h-11 w-11 items-center justify-center rounded-lg text-[1.25rem] text-[#6B7280] hover:bg-[#FAFAF7] hover:text-[#111827]"
                        >
                            &times;
                        </button>
                    </div>
                </div>
                <div class="flex min-h-[280px] flex-1 overflow-auto bg-[#ECEEE9] p-4 sm:p-6">
                    <template x-if="activeTicket() && activeTicket().evidence_url">
                        <img
                            :src="activeTicket().evidence_url"
                            alt="Pratinjau bukti"
                            :style="lightboxZoom === 1 ? 'max-height: 65dvh; width: auto; max-width: 100%;' : `width: ${lightboxZoom * 100}%; max-width: none; height: auto;`"
                            class="m-auto rounded-lg shadow-lg transition-all duration-200"
                        >
                    </template>
                </div>
            </div>
        </div>
    </div>
@endsection
