@extends('layouts.admin')

@section('title', 'Ringkasan Admin - SAKPINTU')

@section('content')
    @php
        $resolveRate = $stats['total_tickets'] > 0
            ? (int) round(($stats['resolved'] / $stats['total_tickets']) * 100)
            : 0;
        $resolvedPct = $stats['total_tickets'] > 0 ? round(($stats['resolved'] / $stats['total_tickets']) * 100, 1) : 0;
        $agencyPct = $stats['total_tickets'] > 0 ? round(($stats['in_agency'] / $stats['total_tickets']) * 100, 1) : 0;
        $pendingPct = $stats['total_tickets'] > 0 ? max(0, 100 - $resolvedPct - $agencyPct) : 0;

        $todayIsoDay = now()->dayOfWeekIso;
        $weekStart = now()->startOfWeek(\Carbon\CarbonInterface::MONDAY);
        $weekEnd = $weekStart->copy()->addDays(6);
        $weekPeriodLabel = $weekStart->translatedFormat('d') . '–' . $weekEnd->translatedFormat('d M Y');
        $dayLabels = [1 => 'Sen', 2 => 'Sel', 3 => 'Rab', 4 => 'Kam', 5 => 'Jum', 6 => 'Sab', 7 => 'Min'];
        $rawDayCounts = [];
        for ($d = 1; $d <= 7; $d++) {
            $targetDate = $weekStart->copy()->addDays($d - 1)->toDateString();
            $rawDayCounts[$d] = $d <= $todayIsoDay
                ? $tickets->filter(fn ($tk) => $tk->created_at?->toDateString() === $targetDate)->count()
                : 0;
        }
        $maxDayCount = max(2, max($rawDayCounts));
        $weeklyTicketsCount = array_sum($rawDayCounts);
        $midYAxis = (int) ceil($maxDayCount / 2);
        $adminBars = [];
        for ($d = 1; $d <= 7; $d++) {
            $cnt = $rawDayCounts[$d];
            $isFuture = $d > $todayIsoDay;
            $adminBars[] = [
                'day' => $dayLabels[$d],
                'date' => $weekStart->copy()->addDays($d - 1)->translatedFormat('d M'),
                'count' => $cnt,
                'px' => $isFuture ? 5 : ($cnt > 0 ? max(14, (int) round(($cnt / $maxDayCount) * 108)) : 6),
                'active' => $d === $todayIsoDay,
                'future' => $isFuture,
            ];
        }

        $totalPungliPotensi = (int) $tickets->sum('pungli_delta');
        $avgPungliPotensi = $stats['total_tickets'] > 0 ? (int) round($totalPungliPotensi / $stats['total_tickets']) : 0;
        $activePungliPotensi = (int) $tickets->whereIn('status', ['submitted', 'verified_cs', 'assigned_agency', 'in_progress'])->sum('pungli_delta');
        $agencyWaitingActionCount = $tickets->whereIn('status', ['verified_cs', 'assigned_agency'])->count();
        $agencyInProgressCount = $tickets->where('status', 'in_progress')->count();

        $mobileBarsMeta = array_map(fn ($b) => [
            'day' => $b['day'],
            'date' => $b['date'],
            'count' => $b['count'],
            'future' => $b['future'],
        ], $adminBars);
        $mobileTicketFeed = $prioritizedTickets->map(function ($ticket) {
            $mOffice = ($ticket->city && ! str_contains(mb_strtolower($ticket->office_name), mb_strtolower($ticket->city)))
                ? $ticket->office_name . ' · ' . $ticket->city
                : $ticket->office_name;
            $mFilterKey = match ($ticket->status) {
                'submitted' => 'pending',
                'verified_cs', 'assigned_agency', 'in_progress' => 'forwarded',
                'resolved' => 'resolved',
                default => 'other',
            };
            $mHoursElapsed = $ticket->created_at ? (int) $ticket->created_at->diffInHours(now()) : 0;
            $mHoursLeft = max(0, 24 - $mHoursElapsed);

            return [
                'id' => $ticket->id,
                'code' => $ticket->ticket_code,
                'href' => route('admin.tickets', ['kode' => $ticket->ticket_code]),
                'status' => $ticket->status,
                'status_label' => $ticket->status_label,
                'filter_key' => $mFilterKey,
                'office' => $mOffice,
                'service' => $ticket->service?->short_name ?? 'Layanan Publik',
                'sla_text' => $ticket->status === 'submitted'
                    ? ($mHoursLeft > 0 ? 'SLA ' . $mHoursLeft . 'j' : 'Lewat SLA')
                    : ($ticket->created_at ? $ticket->created_at->diffForHumans() : ''),
                'sla_overdue' => $ticket->status === 'submitted' && $mHoursLeft <= 0,
                'pungli_delta' => (int) $ticket->pungli_delta,
                'delta_text' => $ticket->pungli_delta > 0 ? '+Rp ' . number_format((int) $ticket->pungli_delta, 0, ',', '.') : 'Rp 0',
            ];
        })->values();
    @endphp

    {{-- =====================================================================
         MOBILE NATIVE-APP ADMIN & CS EXPERIENCE (< lg / < 1024px)
    ===================================================================== --}}
    <div
        x-data="{
            mobileDashFilter: 'all',
            selectedDayIdx: {{ max(0, min(6, $todayIsoDay - 1)) }},
            barsMeta: @js($mobileBarsMeta),
            mobileTickets: @js($mobileTicketFeed),
            selectedBarText() {
                const b = this.barsMeta[this.selectedDayIdx];
                if (!b) return '{{ $weekPeriodLabel }}';
                if (b.future) return b.day + ', ' + b.date + ' · Belum lewat';
                return b.day + ', ' + b.date + ' · ' + b.count + ' tiket masuk';
            },
            visibleMobileTickets() {
                const filtered = this.mobileDashFilter === 'all'
                    ? this.mobileTickets
                    : this.mobileTickets.filter((t) => t.filter_key === this.mobileDashFilter);
                return filtered.slice(0, 6);
            }
        }"
        class="space-y-4 lg:hidden"
    >
        <!-- 1. Forest Emerald Command Hero Card (Kawung Texture + Resolve Ring) -->
        <section aria-label="Ringkasan Utama" class="civic-kawung-dark relative overflow-hidden rounded-[26px] bg-gradient-to-br from-[#063228] via-[#0B4A38] to-[#11644B] p-4.5 text-white ring-1 ring-white/15 shadow-[0_16px_34px_-12px_rgba(11,83,56,0.48)]">
            <div aria-hidden="true" class="pointer-events-none absolute -top-12 -right-10 h-40 w-40 rounded-full bg-[#35B88A]/25 blur-2xl"></div>
            <div aria-hidden="true" class="pointer-events-none absolute -bottom-14 -left-10 h-36 w-36 rounded-full bg-[#FFDD00]/12 blur-2xl"></div>

            <!-- Top Status Row -->
            <div class="relative flex items-center justify-between gap-2">
                <span class="inline-flex items-center gap-1.5 rounded-full bg-white/12 px-2.5 py-1 text-[0.66rem] font-bold tracking-wide text-[#D1FAE5] backdrop-blur-sm">
                    <span class="h-1.5 w-1.5 animate-pulse rounded-full bg-[#34D399]"></span>
                    Pantauan Live WIB
                </span>
                <span class="font-mono-num rounded-full bg-black/18 px-2.5 py-0.5 text-[0.66rem] font-semibold text-white/85">
                    {{ $stats['total_tickets'] }} Laporan
                </span>
            </div>

            <!-- Hero Metric + Resolve Rate Ring -->
            <div class="relative mt-4 flex items-center justify-between gap-3">
                <div class="min-w-0">
                    <p class="text-[0.66rem] font-semibold tracking-wider text-white/70 uppercase">Potensi Pungli Terpantau</p>
                    <p class="font-mono-num mt-1 truncate text-[1.58rem] leading-tight font-extrabold tracking-tight text-white">
                        Rp {{ number_format($totalPungliPotensi, 0, ',', '.') }}
                    </p>
                    <p class="mt-1 text-[0.72rem] font-medium text-white/80">
                        <strong class="font-mono-num font-bold text-[#A7F3D0]">{{ $stats['resolved'] }}</strong> tuntas · rata-rata <strong class="font-mono-num font-bold text-white">Rp {{ number_format($avgPungliPotensi, 0, ',', '.') }}</strong>
                    </p>
                </div>

                <!-- Circular Resolve Ring -->
                <div class="relative flex h-[74px] w-[74px] shrink-0 items-center justify-center rounded-full bg-white/[0.06] ring-1 ring-white/10">
                    <svg viewBox="0 0 64 64" class="h-full w-full -rotate-90 p-1" aria-label="Rasio penyelesaian {{ $resolveRate }} persen">
                        <circle cx="32" cy="32" r="25" fill="none" stroke="rgba(255,255,255,0.16)" stroke-width="6" />
                        <circle
                            cx="32"
                            cy="32"
                            r="25"
                            fill="none"
                            stroke="#6EE7B7"
                            stroke-width="6"
                            stroke-linecap="round"
                            pathLength="100"
                            stroke-dasharray="{{ $resolveRate }} 100"
                        />
                    </svg>
                    <div class="absolute inset-0 flex flex-col items-center justify-center text-center">
                        <span class="font-mono-num text-[0.86rem] leading-none font-extrabold text-white">{{ $resolveRate }}%</span>
                        <span class="mt-0.5 text-[0.68rem] leading-none font-bold tracking-wide text-white/85 uppercase">Tuntas</span>
                    </div>
                </div>
            </div>

            <!-- Bottom Glassmorphic 3-Stat Strip -->
            <div class="relative mt-4 grid grid-cols-3 gap-1.5 rounded-2xl bg-white/10 p-1.5 ring-1 ring-white/10 backdrop-blur-sm">
                @if ($user->isAgency())
                    <a href="{{ route('admin.tickets', ['status' => 'forwarded']) }}" class="rounded-xl px-2 py-2 text-center transition-colors active:bg-white/15">
                        <p class="font-mono-num text-[1.15rem] leading-none font-extrabold text-white">{{ $stats['in_agency'] }}</p>
                        <p class="mt-1 flex items-center justify-center gap-1 text-[0.63rem] font-semibold text-sky-200">
                            <span class="h-1.5 w-1.5 rounded-full bg-sky-300"></span>
                            Perlu Aksi
                        </p>
                    </a>

                    <a href="{{ route('admin.tickets', ['status' => 'resolved']) }}" class="rounded-xl border-x border-white/10 px-2 py-2 text-center transition-colors active:bg-white/15">
                        <p class="font-mono-num text-[1.15rem] leading-none font-extrabold text-white">{{ $stats['resolved'] }}</p>
                        <p class="mt-1 flex items-center justify-center gap-1 text-[0.63rem] font-semibold text-emerald-200">
                            <span class="h-1.5 w-1.5 rounded-full bg-emerald-300"></span>
                            Selesai
                        </p>
                    </a>

                    <a href="{{ route('admin.tickets') }}" class="rounded-xl px-2 py-2 text-center transition-colors active:bg-white/15">
                        <p class="font-mono-num text-[1.15rem] leading-none font-extrabold text-white">{{ $stats['total_tickets'] }}</p>
                        <p class="mt-1 flex items-center justify-center gap-1 text-[0.63rem] font-semibold text-white/80">
                            <span class="h-1.5 w-1.5 rounded-full bg-white/60"></span>
                            Total
                        </p>
                    </a>
                @else
                    <a href="{{ route('admin.tickets', ['status' => 'pending']) }}" class="rounded-xl px-2 py-2 text-center transition-colors active:bg-white/15">
                        <p class="font-mono-num text-[1.15rem] leading-none font-extrabold text-white">{{ $stats['pending_cs'] }}</p>
                        <p class="mt-1 flex items-center justify-center gap-1 text-[0.63rem] font-semibold text-amber-200">
                            <span class="h-1.5 w-1.5 rounded-full bg-amber-300"></span>
                            Menunggu
                        </p>
                    </a>

                    <a href="{{ route('admin.tickets', ['status' => 'forwarded']) }}" class="rounded-xl border-x border-white/10 px-2 py-2 text-center transition-colors active:bg-white/15">
                        <p class="font-mono-num text-[1.15rem] leading-none font-extrabold text-white">{{ $stats['in_agency'] }}</p>
                        <p class="mt-1 flex items-center justify-center gap-1 text-[0.63rem] font-semibold text-sky-200">
                            <span class="h-1.5 w-1.5 rounded-full bg-sky-300"></span>
                            Instansi
                        </p>
                    </a>

                    <a href="{{ route('admin.chat') }}" class="rounded-xl px-2 py-2 text-center transition-colors active:bg-white/15">
                        <p class="font-mono-num text-[1.15rem] leading-none font-extrabold text-white" x-text="waitingCount">{{ $waitingChatCount ?? 0 }}</p>
                        <p class="mt-1 flex items-center justify-center gap-1 text-[0.63rem] font-semibold text-red-200">
                            <span class="h-1.5 w-1.5 rounded-full" :class="waitingCount > 0 ? 'bg-red-400 animate-pulse' : 'bg-white/40'"></span>
                            Chat Live
                        </p>
                    </a>
                @endif
            </div>
        </section>

        <!-- 3. Urgent Action Pill Banner -->
        @if (($user->isCs() || $user->isSuperAdmin()) && ($waitingChatCount ?? 0) > 0)
            <a href="{{ route('admin.chat') }}" class="flex items-center justify-between gap-3 rounded-[22px] border border-red-200/80 bg-gradient-to-r from-[#FEF2F2] via-white to-white p-3.5 shadow-[0_6px_20px_-8px_rgba(212,53,28,0.2)] transition-transform active:scale-[0.985]">
                <div class="flex min-w-0 items-center gap-3">
                    <span class="relative flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-[#D4351C] text-white shadow-sm shadow-red-600/25">
                        <i data-lucide="headphones" class="h-5 w-5"></i>
                        <span class="absolute -top-0.5 -right-0.5 h-2.5 w-2.5 animate-ping rounded-full bg-red-400"></span>
                        <span class="absolute -top-0.5 -right-0.5 h-2.5 w-2.5 rounded-full bg-red-500 ring-2 ring-white"></span>
                    </span>
                    <div class="min-w-0">
                        <p class="truncate text-[0.84rem] font-extrabold text-[#111827]">{{ $waitingChatCount }} Warga Menunggu CS</p>
                        <p class="truncate text-[0.72rem] text-[#6B7280]">Ketuk untuk ambil alih percakapan live</p>
                    </div>
                </div>
                <span class="shrink-0 rounded-xl bg-[#D4351C] px-3.5 py-2 text-[0.72rem] font-bold text-white shadow-xs">Ambil</span>
            </a>
        @elseif ($user->isAgency() && $stats['in_agency'] > 0)
            <a href="{{ route('admin.tickets', ['status' => 'forwarded']) }}" class="flex items-center justify-between gap-3 rounded-[22px] border border-sky-200/80 bg-gradient-to-r from-[#F0F9FF] via-white to-white p-3.5 shadow-[0_6px_20px_-8px_rgba(3,105,161,0.18)] transition-transform active:scale-[0.985]">
                <div class="flex min-w-0 items-center gap-3">
                    <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-sky-700 text-white shadow-sm shadow-sky-700/25">
                        <i data-lucide="shield-alert" class="h-5 w-5"></i>
                    </span>
                    <div class="min-w-0">
                        <p class="truncate text-[0.84rem] font-extrabold text-[#111827]">{{ $stats['in_agency'] }} Tiket Perlu Tindak Lanjut</p>
                        <p class="truncate text-[0.72rem] text-[#6B7280]">Diteruskan CS · Segera beri tanggapan</p>
                    </div>
                </div>
                <span class="shrink-0 rounded-xl bg-sky-700 px-3.5 py-2 text-[0.72rem] font-bold text-white shadow-xs">Tangani</span>
            </a>
        @elseif (! $user->isAgency() && $stats['pending_cs'] > 0)
            <a href="{{ route('admin.tickets', ['status' => 'pending']) }}" class="flex items-center justify-between gap-3 rounded-[22px] border border-amber-200/80 bg-gradient-to-r from-[#FFFBEB] via-white to-white p-3.5 shadow-[0_6px_20px_-8px_rgba(180,83,9,0.18)] transition-transform active:scale-[0.985]">
                <div class="flex min-w-0 items-center gap-3">
                    <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-amber-600 text-white shadow-sm shadow-amber-600/25">
                        <i data-lucide="clock" class="h-5 w-5"></i>
                    </span>
                    <div class="min-w-0">
                        <p class="truncate text-[0.84rem] font-extrabold text-[#111827]">{{ $stats['pending_cs'] }} Tiket Perlu Verifikasi</p>
                        <p class="truncate text-[0.72rem] text-[#6B7280]">Batas SLA 24 jam · Cek bukti laporan</p>
                    </div>
                </div>
                <span class="shrink-0 rounded-xl bg-amber-700 px-3.5 py-2 text-[0.72rem] font-bold text-white shadow-xs">Proses</span>
            </a>
        @endif

        <!-- 4. Menu Cepat with 3D Liquid Glass Bento Icons -->
        <section aria-label="Menu Cepat" class="rounded-[24px] border border-black/[0.05] bg-white p-4 shadow-[0_6px_24px_-12px_rgba(11,83,56,0.12)]">
            <div class="mb-3.5 flex items-center justify-between">
                <h3 class="text-[0.82rem] font-extrabold text-[#111827]">Menu Cepat</h3>
                <span class="text-[0.66rem] font-semibold text-[#6B7280]">Akses 1 ketuk</span>
            </div>

            <div class="grid {{ $user->isSuperAdmin() ? 'grid-cols-4' : ($user->isCs() ? 'grid-cols-3' : 'grid-cols-2') }} gap-2.5">
                @if ($user->isAgency())
                    <a href="{{ route('admin.tickets', ['status' => 'forwarded']) }}" class="group flex flex-col items-center gap-2 rounded-2xl py-1 text-center transition-transform active:scale-95">
                        <span class="relative inline-flex">
                            <x-bento-icon name="shield-alert" size="lg" tone="blue" class="!h-13 !w-13 !rounded-[18px]" />
                            @if ($stats['in_agency'] > 0)
                                <span class="font-mono-num absolute -top-1 -right-1 z-20 flex h-5 min-w-5 items-center justify-center rounded-full bg-sky-700 px-1 text-[0.62rem] font-extrabold text-white ring-2 ring-white">{{ $stats['in_agency'] }}</span>
                            @endif
                        </span>
                        <span class="text-[0.7rem] leading-tight font-bold text-[#161B18]">Tindak Lanjut</span>
                    </a>
                @else
                    <a href="{{ route('admin.tickets', ['status' => 'pending']) }}" class="group flex flex-col items-center gap-2 rounded-2xl py-1 text-center transition-transform active:scale-95">
                        <span class="relative inline-flex">
                            <x-bento-icon name="clock" size="lg" tone="amber" class="!h-13 !w-13 !rounded-[18px]" />
                            @if ($stats['pending_cs'] > 0)
                                <span class="font-mono-num absolute -top-1 -right-1 z-20 flex h-5 min-w-5 items-center justify-center rounded-full bg-amber-600 px-1 text-[0.62rem] font-extrabold text-white ring-2 ring-white">{{ $stats['pending_cs'] }}</span>
                            @endif
                        </span>
                        <span class="text-[0.7rem] leading-tight font-bold text-[#161B18]">Verifikasi</span>
                    </a>
                @endif

                <a href="{{ route('admin.tickets') }}" class="group flex flex-col items-center gap-2 rounded-2xl py-1 text-center transition-transform active:scale-95">
                    <x-bento-icon name="ticket" size="lg" tone="emerald" class="!h-13 !w-13 !rounded-[18px]" />
                    <span class="text-[0.7rem] leading-tight font-bold text-[#161B18]">Semua Tiket</span>
                </a>

                @if ($user->isCs() || $user->isSuperAdmin())
                    <a href="{{ route('admin.chat') }}" class="group flex flex-col items-center gap-2 rounded-2xl py-1 text-center transition-transform active:scale-95">
                        <span class="relative inline-flex">
                            <x-bento-icon name="headphones" size="lg" tone="coral" class="!h-13 !w-13 !rounded-[18px]" />
                            <span
                                x-show="waitingCount > 0"
                                x-cloak
                                x-text="waitingCount"
                                class="font-mono-num absolute -top-1 -right-1 z-20 flex h-5 min-w-5 items-center justify-center rounded-full bg-[#D4351C] px-1 text-[0.62rem] font-extrabold text-white ring-2 ring-white"
                            ></span>
                        </span>
                        <span class="text-[0.7rem] leading-tight font-bold text-[#161B18]">Live Chat</span>
                    </a>
                @endif

                @if ($user->isSuperAdmin())
                    <a href="{{ route('admin.radar') }}" class="group flex flex-col items-center gap-2 rounded-2xl py-1 text-center transition-transform active:scale-95">
                        <x-bento-icon name="map-pin" size="lg" tone="blue" class="!h-13 !w-13 !rounded-[18px]" />
                        <span class="text-[0.7rem] leading-tight font-bold text-[#161B18]">Radar Peta</span>
                    </a>
                @endif
            </div>

            @if (\App\Services\DemoDataResetService::isDemoStaffMode())
                <div class="mt-3.5 border-t border-black/[0.06] pt-3">
                    <button
                        type="button"
                        @click="roleSheetOpen = true"
                        class="flex min-h-[44px] w-full items-center justify-between rounded-2xl border border-[#DCE5E1] bg-[#F2F7F4] px-3.5 py-2 text-[0.76rem] font-bold text-[#0F4C3A] transition-colors active:scale-[0.99]"
                    >
                        <span>Mode Demo Penjurian &middot; Ganti Role</span>
                        <span aria-hidden="true">&#9662;</span>
                    </button>
                </div>
            @endif
        </section>

        <!-- 5. Swipeable Denyut Loket Live Cards (if any) -->
        @if (! empty($loketAlerts))
            <section aria-label="Denyut Loket Live" class="space-y-2">
                <div class="flex items-center justify-between px-1">
                    <p class="flex items-center gap-1.5 text-[0.78rem] font-extrabold text-red-900">
                        <span class="h-2 w-2 animate-pulse rounded-full bg-[#D4351C]"></span>
                        Denyut Loket Live
                    </p>
                    <span class="text-[0.68rem] font-semibold text-[#6B7280]">Geser &rarr;</span>
                </div>
                <div class="scrollbar-none -mx-3.5 flex snap-x snap-mandatory gap-2.5 overflow-x-auto px-3.5 pb-1">
                    @foreach (array_slice($loketAlerts, 0, 5) as $loketAlert)
                        <div class="w-[264px] shrink-0 snap-start rounded-[22px] border border-red-200/80 bg-white p-3.5 shadow-[0_6px_18px_-8px_rgba(212,53,28,0.14)]">
                            <div class="flex items-start justify-between gap-2">
                                <p class="line-clamp-1 text-[0.82rem] font-bold text-[#111827]">{{ $loketAlert['office_name'] }}</p>
                                <span class="shrink-0 whitespace-nowrap rounded-md bg-red-100 px-1.5 py-0.5 text-[0.62rem] font-bold text-red-900">{{ $loketAlert['blanko_status'] }}</span>
                            </div>
                            <p class="mt-1 line-clamp-1 text-[0.72rem] text-[#6B7280]">{{ $loketAlert['city'] }} · {{ $loketAlert['status_label'] }}</p>
                            <p class="font-mono-num mt-2 text-[0.68rem] font-semibold text-red-700">{{ $loketAlert['active_reports'] }} laporan · {{ $loketAlert['last_updated'] }}</p>
                        </div>
                    @endforeach
                </div>
            </section>
        @endif

        <!-- 6. Interactive Tap-to-Inspect Weekly Activity Card -->
        <section aria-label="Aktivitas Mingguan" class="rounded-[24px] border border-black/[0.05] bg-white p-4 shadow-[0_6px_24px_-12px_rgba(11,83,56,0.12)]">
            <div class="flex items-center justify-between gap-2">
                <div class="min-w-0">
                    <h3 class="text-[0.86rem] font-extrabold text-[#111827]">Aktivitas Minggu Ini</h3>
                    <p class="font-mono-num mt-0.5 truncate text-[0.7rem] font-semibold text-[#0B5338]" x-text="selectedBarText()">
                        {{ $weekPeriodLabel }}
                    </p>
                </div>
                <span class="font-mono-num shrink-0 whitespace-nowrap rounded-full bg-[#E8F5EF] px-2.5 py-1 text-[0.7rem] font-bold text-[#0B5338]">
                    {{ $weeklyTicketsCount }} minggu ini
                </span>
            </div>

            <!-- Interactive 7-Day Bar Chart (Tap any day to inspect) -->
            <div class="mt-3.5 grid grid-cols-7 items-end gap-1.5 border-b border-black/[0.06] pb-2">
                @foreach ($adminBars as $barIdx => $bar)
                    @php
                        $mobilePx = $bar['future'] ? 5 : ($bar['count'] > 0 ? max(16, (int) round(($bar['count'] / $maxDayCount) * 62)) : 6);
                    @endphp
                    <button
                        type="button"
                        @click="selectedDayIdx = {{ $barIdx }}"
                        aria-label="{{ $bar['day'] }} {{ $bar['date'] }}: {{ $bar['future'] ? 'belum lewat' : $bar['count'] . ' tiket' }}"
                        class="group flex h-[84px] flex-col items-center justify-end rounded-xl py-0.5 transition-colors focus:outline-none"
                    >
                        @if ($bar['future'])
                            <div
                                class="w-full max-w-[26px] rounded-full border border-dashed transition-all"
                                :class="selectedDayIdx === {{ $barIdx }} ? 'border-[#0B5338] bg-[#E8F5EF]' : 'border-[#CED7D0] bg-transparent'"
                                style="height: {{ $mobilePx }}px;"
                            ></div>
                        @elseif ($bar['count'] > 0)
                            <span
                                class="font-mono-num mb-1 text-[0.72rem] font-extrabold transition-colors"
                                :class="selectedDayIdx === {{ $barIdx }} ? 'text-[#0B5338]' : 'text-[#4B5563]'"
                            >{{ $bar['count'] }}</span>
                            <div
                                class="w-full max-w-[28px] rounded-t-lg transition-all duration-200"
                                :class="selectedDayIdx === {{ $barIdx }} ? 'bg-gradient-to-t from-[#0B5338] to-[#1D8A6B] shadow-xs' : 'bg-[#CFE0D6]'"
                                style="height: {{ $mobilePx }}px;"
                            ></div>
                        @else
                            <div
                                class="h-[6px] w-full max-w-[26px] rounded-full transition-colors"
                                :class="selectedDayIdx === {{ $barIdx }} ? 'bg-[#0B5338]' : 'bg-[#E6ECE7]'"
                            ></div>
                        @endif
                    </button>
                @endforeach
            </div>
            <div class="mt-1.5 grid grid-cols-7 gap-1 text-center text-[0.72rem]">
                @foreach ($adminBars as $barIdx => $bar)
                    <button
                        type="button"
                        @click="selectedDayIdx = {{ $barIdx }}"
                        class="relative inline-flex min-h-[32px] flex-col items-center justify-center rounded-lg px-0.5 py-1 transition-colors before:absolute before:-inset-y-1.5 before:inset-x-0"
                        :class="selectedDayIdx === {{ $barIdx }} ? 'bg-[#EDF7F2] font-extrabold text-[#0B5338] ring-1 ring-[#0B5338]/20' : '{{ $bar['future'] ? 'font-medium text-[#9CA3AF]' : 'font-semibold text-[#6B7280]' }}'"
                    >
                        <span>{{ $bar['day'] }}</span>
                        <span
                            x-show="selectedDayIdx === {{ $barIdx }}"
                            class="mt-0.5 h-1 w-1 rounded-full bg-[#0B5338]"
                        ></span>
                    </button>
                @endforeach
            </div>

            <!-- Pipeline Progress Bar -->
            <div class="mt-3.5 space-y-2 border-t border-black/[0.06] pt-3">
                <div class="flex h-2 w-full gap-0.5 overflow-hidden rounded-full bg-[#EDF1EE]" role="img" aria-label="Proporsi status tiket">
                    @if ($resolvedPct > 0)
                        <div class="h-full bg-[#0F4C3A]" style="width: {{ $resolvedPct }}%"></div>
                    @endif
                    @if ($agencyPct > 0)
                        <div class="h-full bg-sky-700" style="width: {{ $agencyPct }}%"></div>
                    @endif
                    @if (! $user->isAgency() && $pendingPct > 0)
                        <div class="h-full bg-amber-500" style="width: {{ $pendingPct }}%"></div>
                    @endif
                </div>
                <div class="font-mono-num flex flex-wrap items-center justify-between gap-2 text-[0.72rem] font-semibold text-[#6B7280]">
                    <span class="inline-flex items-center gap-1"><span class="h-1.5 w-1.5 rounded-full bg-[#0F4C3A]"></span>Selesai <strong class="text-[#111827]">{{ $stats['resolved'] }}</strong></span>
                    <span class="inline-flex items-center gap-1"><span class="h-1.5 w-1.5 rounded-full bg-sky-700"></span>{{ $user->isAgency() ? 'Perlu Aksi' : 'Instansi' }} <strong class="text-[#111827]">{{ $stats['in_agency'] }}</strong></span>
                    @if (! $user->isAgency())
                        <span class="inline-flex items-center gap-1"><span class="h-1.5 w-1.5 rounded-full bg-amber-500"></span>Menunggu <strong class="text-[#111827]">{{ $stats['pending_cs'] }}</strong></span>
                    @endif
                </div>
            </div>
        </section>

        <!-- 7. Structured Priority Ticket Feed + Empty State -->
        <section aria-label="Antrean Prioritas" class="overflow-hidden rounded-[24px] border border-black/[0.05] bg-white shadow-[0_6px_24px_-12px_rgba(11,83,56,0.12)]">
            <div class="border-b border-black/[0.06] px-4 pt-4 pb-3">
                <div class="flex items-center justify-between gap-2">
                    <h3 class="text-[0.9rem] font-extrabold text-[#111827]">Antrean Prioritas</h3>
                    <a href="{{ route('admin.tickets') }}" class="relative inline-flex items-center gap-1 p-2 -m-2 text-[0.76rem] font-bold text-[#0B5338]">
                        <span>Lihat Semua</span>
                        <span aria-hidden="true">&rarr;</span>
                    </a>
                </div>

                <!-- Horizontal Filter Pills (min-h-[44px] touch target) -->
                <div class="scrollbar-none mt-2.5 flex gap-1.5 overflow-x-auto pb-0.5">
                    <button
                        type="button"
                        @click="mobileDashFilter = 'all'"
                        :class="mobileDashFilter === 'all' ? 'bg-[#0B5338] text-white border-[#0B5338] shadow-2xs' : 'bg-[#FAFAF7] text-[#4B5563] border-black/[0.08]'"
                        class="min-h-[44px] shrink-0 whitespace-nowrap rounded-full border px-3.5 py-2 text-[0.75rem] font-bold transition-colors"
                    >
                        Semua ({{ $stats['total_tickets'] }})
                    </button>
                    @if (! $user->isAgency())
                        <button
                            type="button"
                            @click="mobileDashFilter = 'pending'"
                            :class="mobileDashFilter === 'pending' ? 'bg-amber-700 text-white border-amber-700 shadow-2xs' : 'bg-[#FAFAF7] text-[#4B5563] border-black/[0.08]'"
                            class="min-h-[44px] shrink-0 whitespace-nowrap rounded-full border px-3.5 py-2 text-[0.75rem] font-bold transition-colors"
                        >
                            Menunggu ({{ $stats['pending_cs'] }})
                        </button>
                    @endif
                    <button
                        type="button"
                        @click="mobileDashFilter = 'forwarded'"
                        :class="mobileDashFilter === 'forwarded' ? 'bg-sky-700 text-white border-sky-700 shadow-2xs' : 'bg-[#FAFAF7] text-[#4B5563] border-black/[0.08]'"
                        class="min-h-[44px] shrink-0 whitespace-nowrap rounded-full border px-3.5 py-2 text-[0.75rem] font-bold transition-colors"
                    >
                        {{ $user->isAgency() ? 'Perlu Aksi' : 'Instansi' }} ({{ $stats['in_agency'] }})
                    </button>
                    <button
                        type="button"
                        @click="mobileDashFilter = 'resolved'"
                        :class="mobileDashFilter === 'resolved' ? 'bg-[#146C43] text-white border-[#146C43] shadow-2xs' : 'bg-[#FAFAF7] text-[#4B5563] border-black/[0.08]'"
                        class="min-h-[44px] shrink-0 whitespace-nowrap rounded-full border px-3.5 py-2 text-[0.75rem] font-bold transition-colors"
                    >
                        Selesai ({{ $stats['resolved'] }})
                    </button>
                </div>
            </div>

            <div class="divide-y divide-black/[0.05]">
                <template x-for="ticket in visibleMobileTickets()" :key="ticket.id">
                    <a
                        :href="ticket.href"
                        :class="ticket.filter_key === 'pending' ? 'border-l-amber-500' : (ticket.filter_key === 'forwarded' ? 'border-l-sky-600' : (ticket.filter_key === 'resolved' ? 'border-l-[#146C43]' : 'border-l-[#9CA3AF]'))"
                        class="flex items-center justify-between gap-2.5 border-l-[3.5px] px-3.5 py-3.5 transition-colors active:bg-[#F3FBF7]"
                    >
                        <div class="min-w-0 flex-1">
                            <div class="flex flex-wrap items-center gap-1.5">
                                <span class="font-mono-num shrink-0 rounded-md border border-[#DCE5E1] bg-[#F1F5F3] px-1.5 py-0.5 text-[0.72rem] font-bold text-[#1E3A32]" x-text="'#' + ticket.code"></span>
                                <span
                                    class="rounded-full px-2 py-0.5 text-[0.7rem] font-bold"
                                    :class="ticket.status === 'resolved' ? 'bg-emerald-100 text-emerald-900' : (ticket.status === 'submitted' ? 'bg-amber-100 text-amber-900' : 'bg-sky-100 text-sky-900')"
                                    x-text="ticket.status_label"
                                ></span>
                            </div>
                            <p class="mt-1.5 line-clamp-1 text-[0.84rem] font-bold text-[#111827]" x-text="ticket.office"></p>
                            <div class="mt-0.5 flex items-center gap-1.5 text-[0.74rem] text-[#6B7280]">
                                <span class="min-w-0 truncate" x-text="ticket.service"></span>
                                <span aria-hidden="true" class="shrink-0">&middot;</span>
                                <span
                                    class="font-mono-num shrink-0 whitespace-nowrap"
                                    :class="ticket.status === 'submitted' ? (ticket.sla_overdue ? 'font-semibold text-red-700' : 'font-semibold text-amber-700') : ''"
                                    x-text="ticket.sla_text"
                                ></span>
                            </div>
                        </div>

                        <div class="flex shrink-0 items-center gap-1.5">
                            <span
                                class="font-mono-num whitespace-nowrap rounded-lg px-2 py-1 text-[0.78rem] font-extrabold"
                                :class="(ticket.status === 'resolved' || ticket.pungli_delta === 0) ? 'bg-[#EDF7F2] text-[#146C43]' : 'bg-red-50 text-[#D4351C]'"
                                x-text="ticket.delta_text"
                            ></span>
                            <i data-lucide="chevron-right" class="h-4 w-4 text-[#9CA3AF]"></i>
                        </div>
                    </a>
                </template>

                <!-- Dynamic Filter Empty State -->
                <div x-show="visibleMobileTickets().length === 0" x-cloak class="px-4 py-8 text-center">
                    <span class="mx-auto flex h-10 w-10 items-center justify-center rounded-2xl bg-[#E8F5EF] text-[#0B5338]">
                        <i data-lucide="check-circle-2" class="h-5 w-5"></i>
                    </span>
                    <p class="mt-2.5 text-[0.84rem] font-bold text-[#111827]">Tidak ada tiket di kategori ini</p>
                    <p class="mt-0.5 text-[0.75rem] text-[#6B7280]">Semua antrean pada filter terpilih sudah bersih.</p>
                    <button
                        type="button"
                        @click="mobileDashFilter = 'all'"
                        class="mt-3 min-h-[44px] rounded-full bg-[#EDF7F2] px-4 py-2 text-[0.76rem] font-bold text-[#0B5338]"
                    >
                        Tampilkan Semua
                    </button>
                </div>
            </div>
        </section>
    </div>

    {{-- =====================================================================
         DESKTOP ADMIN OVERVIEW (>= lg / >= 1024px)
    ===================================================================== --}}
    <div x-data="{ dashFilter: 'all' }" class="hidden space-y-5 lg:block">
        @if (! empty($loketAlerts))
            <div class="rounded-2xl border border-red-200 bg-red-50 p-4 sm:p-5" data-ai-guide="admin-loket-alerts">
                <p class="text-[0.72rem] font-bold tracking-[0.04em] text-red-800 uppercase">Denyut loket live: butuh perhatian instansi</p>
                <ul class="mt-2 space-y-2">
                    @foreach (array_slice($loketAlerts, 0, 6) as $loketAlert)
                        <li class="flex flex-wrap items-center justify-between gap-2 rounded-xl border border-red-100 bg-white px-3.5 py-2.5">
                            <div class="min-w-0">
                                <p class="text-[0.85rem] font-bold text-[#17191A]">{{ $loketAlert['office_name'] }} ({{ $loketAlert['city'] }})</p>
                                <p class="text-[0.75rem] text-[#4F5659]">{{ $loketAlert['status_label'] }} · {{ $loketAlert['active_reports'] }} laporan warga, {{ $loketAlert['gps_verified_reports'] }} terverifikasi GPS · {{ $loketAlert['last_updated'] }}</p>
                            </div>
                            <span class="shrink-0 rounded-lg bg-red-100 px-2.5 py-1 text-[0.72rem] font-bold text-red-900">Stok blanko: {{ $loketAlert['blanko_status'] }}</span>
                        </li>
                    @endforeach
                </ul>
                <p class="mt-2 text-[0.72rem] text-[#6E767A]">Laporan warga berlaku 3 jam dan bersifat indikatif. Verifikasi langsung di lokasi sebelum mengambil tindakan.</p>
            </div>
        @endif

        <!-- TOP ROW: 8 cols / 4 cols -->
        <div class="grid grid-cols-1 gap-5 xl:grid-cols-12">
            <!-- TOP LEFT (8 cols): Konsol Pengawasan · Tiket Masuk Mingguan -->
            <div class="flex flex-col rounded-2xl border border-black/[0.07] bg-white p-5 shadow-2xs sm:p-6 xl:col-span-8">
                <div class="flex flex-wrap items-start justify-between gap-2 border-b border-black/[0.06] pb-4">
                    <div>
                        <h2 class="text-[0.98rem] font-extrabold text-[#111827]">
                            Konsol Pengawasan &middot; {{ $user->role_label }}
                        </h2>
                        <p class="font-mono-num mt-0.5 text-[0.75rem] font-medium text-[#6B7280]">
                            Periode minggu berjalan: {{ $weekPeriodLabel }}
                        </p>
                    </div>
                    <span class="inline-flex items-center gap-1.5 rounded-full border border-[#D4E4DA] bg-[#EDF7F2] px-2.5 py-1 text-[0.68rem] font-bold text-[#0F4C3A]">
                        <span class="h-1.5 w-1.5 rounded-full bg-[#18755A]"></span>
                        Live WIB
                    </span>
                </div>

                <!-- Inner 2-col split -->
                <div class="grid flex-1 grid-cols-1 gap-5 pt-5 md:grid-cols-12">
                    <!-- Left (~64% = 8/12): Hero Metric + Daily Bar Chart (Sen–Min) -->
                    <div class="flex flex-col justify-between md:col-span-8 md:border-r md:border-black/[0.06] md:pr-5">
                        <div class="flex items-baseline gap-2.5">
                            <span class="font-mono-num text-[2.25rem] leading-none font-extrabold tracking-tight text-[#111827]">{{ $weeklyTicketsCount }}</span>
                            <div>
                                <p class="text-[0.84rem] leading-tight font-bold text-[#0F4C3A]">Tiket Masuk</p>
                                <p class="text-[0.68rem] text-[#6B7280]">Tercatat minggu ini ({{ $stats['total_tickets'] }} total)</p>
                            </div>
                        </div>

                        <!-- Bar Chart with Y-Axis Hints & Baseline (108px exact calibrated plot area) -->
                        <div class="mt-7 flex items-end gap-3">
                            <div class="font-mono-num flex h-[108px] select-none flex-col justify-between text-[0.72rem] leading-none font-semibold text-[#9CA3AF]">
                                <span>{{ $maxDayCount }}</span>
                                <span>{{ $midYAxis }}</span>
                                <span>0</span>
                            </div>

                            <div class="relative grid h-[108px] flex-1 grid-cols-7 items-end gap-2 border-b border-black/[0.08] sm:gap-3">
                                <div aria-hidden="true" class="pointer-events-none absolute inset-x-0 top-0 border-t border-dashed border-black/[0.07]"></div>
                                <div aria-hidden="true" class="pointer-events-none absolute inset-x-0 top-1/2 border-t border-dashed border-black/[0.07]"></div>

                                @foreach ($adminBars as $bar)
                                    <div
                                        title="{{ $bar['future'] ? $bar['day'] . ': Belum lewat' : $bar['day'] . ' (' . $bar['date'] . '): ' . $bar['count'] . ' tiket' }}"
                                        class="relative flex h-full flex-col items-center justify-end"
                                    >
                                        @if ($bar['future'])
                                            <div class="w-full max-w-[34px] rounded-full border border-dashed border-[#CED7D0] bg-transparent" style="height: {{ $bar['px'] }}px;"></div>
                                        @elseif ($bar['count'] > 0)
                                            <div class="relative flex w-full max-w-[36px] flex-col items-center">
                                                <span class="font-mono-num absolute -top-5 text-[0.72rem] font-extrabold {{ $bar['active'] ? 'text-[#0F4C3A]' : 'text-[#4B5563]' }}">{{ $bar['count'] }}</span>
                                                <div class="w-full rounded-t-lg rounded-b-xs {{ $bar['active'] ? 'bg-gradient-to-t from-[#0F4C3A] via-[#136049] to-[#1D8A6B] shadow-xs' : 'bg-[#D6E3DC]' }}" style="height: {{ $bar['px'] }}px;"></div>
                                            </div>
                                        @else
                                            <div class="h-[6px] w-full max-w-[34px] rounded-full bg-[#E6ECE7]"></div>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <!-- X-Axis Day Labels -->
                        <div class="mt-2 flex gap-3">
                            <div class="w-[10px]"></div>
                            <div class="grid flex-1 grid-cols-7 gap-2 text-center text-[0.68rem] font-semibold sm:gap-3">
                                @foreach ($adminBars as $bar)
                                    @if ($bar['active'])
                                        <span class="flex flex-col items-center font-extrabold text-[#0F4C3A]">
                                            {{ $bar['day'] }}
                                            <span class="mt-0.5 h-1.5 w-1.5 rounded-full bg-[#18755A]"></span>
                                        </span>
                                    @else
                                        <span class="{{ $bar['future'] ? 'font-medium text-[#9CA3AF]' : 'text-[#6B7280]' }}">{{ $bar['day'] }}</span>
                                    @endif
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <!-- Right (~36% = 4/12): Cleanly Separated KPI Breakdown -->
                    <div class="flex flex-col justify-between space-y-3 md:col-span-4">
                        <div class="space-y-1">
                            <p class="mb-1 px-2 text-[0.7rem] font-bold tracking-wider text-[#9CA3AF] uppercase">
                                {{ $user->isAgency() ? 'Status Penanganan Instansi' : 'Rincian Status Tiket' }}
                            </p>

                            @if ($user->isAgency())
                                <button
                                    type="button"
                                    @click="dashFilter = 'forwarded'"
                                    class="flex w-full items-center justify-between rounded-xl px-2.5 py-2 text-left transition-colors hover:bg-amber-50/70"
                                >
                                    <span class="flex items-center gap-2 text-[0.78rem] font-semibold text-[#111827]">
                                        <span class="h-2 w-2 rounded-full bg-amber-600"></span>
                                        Perlu Tindak Lanjut
                                    </span>
                                    <span class="font-mono-num text-[1.05rem] font-extrabold text-amber-700">{{ $agencyWaitingActionCount }}</span>
                                </button>

                                <button
                                    type="button"
                                    @click="dashFilter = 'forwarded'"
                                    class="flex w-full items-center justify-between rounded-xl px-2.5 py-2 text-left transition-colors hover:bg-sky-50/70"
                                >
                                    <span class="flex items-center gap-2 text-[0.78rem] font-semibold text-[#111827]">
                                        <span class="h-2 w-2 rounded-full bg-sky-700"></span>
                                        Sedang Diproses
                                    </span>
                                    <span class="font-mono-num text-[1.05rem] font-extrabold text-sky-800">{{ $agencyInProgressCount }}</span>
                                </button>

                                <button
                                    type="button"
                                    @click="dashFilter = 'resolved'"
                                    class="flex w-full items-center justify-between rounded-xl px-2.5 py-2 text-left transition-colors hover:bg-[#EDF7F2]"
                                >
                                    <span class="flex items-center gap-2 text-[0.78rem] font-semibold text-[#111827]">
                                        <span class="h-2 w-2 rounded-full bg-[#0F4C3A]"></span>
                                        Selesai &amp; Pulih
                                    </span>
                                    <span class="font-mono-num text-[1.05rem] font-extrabold text-[#0F4C3A]">{{ $stats['resolved'] }}</span>
                                </button>
                            @else
                                <button
                                    type="button"
                                    @click="dashFilter = 'pending'"
                                    class="flex w-full items-center justify-between rounded-xl px-2.5 py-2 text-left transition-colors hover:bg-amber-50/70"
                                >
                                    <span class="flex items-center gap-2 text-[0.78rem] font-semibold text-[#111827]">
                                        <span class="h-2 w-2 rounded-full bg-amber-600"></span>
                                        Menunggu CS
                                    </span>
                                    <span class="font-mono-num text-[1.05rem] font-extrabold text-amber-700">{{ $stats['pending_cs'] }}</span>
                                </button>

                                <button
                                    type="button"
                                    @click="dashFilter = 'forwarded'"
                                    class="flex w-full items-center justify-between rounded-xl px-2.5 py-2 text-left transition-colors hover:bg-sky-50/70"
                                >
                                    <span class="flex items-center gap-2 text-[0.78rem] font-semibold text-[#111827]">
                                        <span class="h-2 w-2 rounded-full bg-sky-700"></span>
                                        Di Instansi
                                    </span>
                                    <span class="font-mono-num text-[1.05rem] font-extrabold text-sky-800">{{ $stats['in_agency'] }}</span>
                                </button>

                                <button
                                    type="button"
                                    @click="dashFilter = 'resolved'"
                                    class="flex w-full items-center justify-between rounded-xl px-2.5 py-2 text-left transition-colors hover:bg-[#EDF7F2]"
                                >
                                    <span class="flex items-center gap-2 text-[0.78rem] font-semibold text-[#111827]">
                                        <span class="h-2 w-2 rounded-full bg-[#0F4C3A]"></span>
                                        Selesai Tuntas
                                    </span>
                                    <span class="font-mono-num text-[1.05rem] font-extrabold text-[#0F4C3A]">{{ $stats['resolved'] }}</span>
                                </button>
                            @endif
                        </div>

                        @if ($user->isCs() || $user->isSuperAdmin())
                            <div class="border-t border-black/[0.06] pt-3">
                                <a
                                    href="{{ route('admin.chat') }}"
                                    class="flex w-full items-center justify-between gap-2 rounded-xl border border-[#F5D3D3] bg-[#FEF2F2]/70 px-2.5 py-2 text-left transition-colors hover:bg-red-50"
                                >
                                    <div class="min-w-0">
                                        <p class="flex items-center gap-1.5 text-[0.78rem] font-bold text-[#111827]">
                                            <span class="h-2 w-2 shrink-0 rounded-full" :class="waitingCount > 0 ? 'bg-[#D4351C]' : 'bg-[#9CA3AF]'"></span>
                                            Antrean Chat Live
                                        </p>
                                        <p class="mt-0.5 truncate text-[0.66rem] text-[#6B7280]">Menunggu balasan CS</p>
                                    </div>
                                    <span class="font-mono-num text-[1.1rem] font-extrabold text-[#D4351C]" x-text="waitingCount"></span>
                                </a>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- TOP RIGHT (4 cols): Tingkat Tindak Lanjut (EXACT pathLength=100 SVG SEMICIRCLE GAUGE) -->
            <div class="flex flex-col justify-between rounded-2xl border border-black/[0.07] bg-white p-5 shadow-2xs sm:p-6 xl:col-span-4">
                <div>
                    <h2 class="text-[0.98rem] font-extrabold text-[#111827]">Tingkat Tindak Lanjut</h2>
                    <p class="mt-0.5 text-[0.75rem] font-medium text-[#6B7280]">Rasio penyelesaian minggu ini</p>
                </div>

                <div class="relative my-3 flex flex-col items-center justify-center">
                    <svg viewBox="0 0 200 124" class="w-full max-w-[232px] overflow-visible" aria-label="Grafik setengah lingkaran rasio tindak lanjut tiket">
                        <path
                            d="M 24 112 A 76 76 0 0 1 176 112"
                            fill="none"
                            stroke="#E9EFEA"
                            stroke-width="16"
                            stroke-linecap="round"
                            pathLength="100"
                        />
                        @if ($resolveRate > 0)
                            <path
                                d="M 24 112 A 76 76 0 0 1 176 112"
                                fill="none"
                                stroke="#0F4C3A"
                                stroke-width="16"
                                stroke-linecap="round"
                                pathLength="100"
                                stroke-dasharray="{{ $resolveRate }} 100"
                            />
                        @endif
                    </svg>
                    <div class="-mt-12 text-center">
                        <p class="font-mono-num text-[1.85rem] leading-none font-extrabold tracking-tight text-[#111827]">{{ $resolveRate }}%</p>
                        <p class="font-mono-num mt-1 text-[0.75rem] font-bold text-[#0F4C3A]">{{ $stats['resolved'] }} / {{ $stats['total_tickets'] }} Tuntas</p>
                    </div>
                </div>

                <!-- Horizontal Stacked Pipeline Bar + Legend -->
                <div class="space-y-2.5 border-t border-black/[0.06] pt-3">
                    <div class="flex h-2.5 w-full gap-0.5 overflow-hidden rounded-full bg-[#EDF1EE]" role="img" aria-label="Proporsi status tiket">
                        @if ($resolvedPct > 0)
                            <div class="h-full bg-[#0F4C3A] transition-all duration-500" style="width: {{ $resolvedPct }}%"></div>
                        @endif
                        @if ($agencyPct > 0)
                            <div class="h-full bg-sky-700 transition-all duration-500" style="width: {{ $agencyPct }}%"></div>
                        @endif
                        @if ($pendingPct > 0)
                            <div class="h-full bg-amber-600 transition-all duration-500" style="width: {{ $pendingPct }}%"></div>
                        @endif
                    </div>
                    <div class="font-mono-num flex flex-wrap items-center justify-between gap-2 text-[0.72rem] font-semibold text-[#6B7280]">
                        <span class="inline-flex items-center gap-1.5">
                            <span class="h-2 w-2 rounded-full bg-[#0F4C3A]"></span>
                            Selesai <strong class="text-[#111827]">{{ $stats['resolved'] }}</strong>
                        </span>
                        <span class="inline-flex items-center gap-1.5">
                            <span class="h-2 w-2 rounded-full bg-sky-700"></span>
                            {{ $user->isAgency() ? 'Perlu Aksi' : 'Instansi' }} <strong class="text-[#111827]">{{ $stats['in_agency'] }}</strong>
                        </span>
                        @if (! $user->isAgency())
                            <span class="inline-flex items-center gap-1.5">
                                <span class="h-2 w-2 rounded-full bg-amber-600"></span>
                                Menunggu <strong class="text-[#111827]">{{ $stats['pending_cs'] }}</strong>
                            </span>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- BOTTOM ROW: 8 cols / 4 cols -->
        <div class="grid grid-cols-1 items-stretch gap-5 xl:grid-cols-12">
            <!-- BOTTOM LEFT (8 cols): Tiket Terbaru (Urgency-First Sorting + Inline Filter Pills) -->
            <div class="flex flex-col rounded-2xl border border-black/[0.07] bg-white p-5 shadow-2xs sm:p-6 xl:col-span-8">
                <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <h2 class="text-[0.98rem] font-extrabold text-[#111827]">Tiket Terbaru</h2>
                        <p class="mt-0.5 text-[0.76rem] text-[#6B7280]">
                            {{ $user->isAgency() ? 'Diurutkan berdasarkan prioritas tindak lanjut instansi' : 'Diurutkan berdasarkan prioritas aksi verifikasi CS' }}
                        </p>
                    </div>
                    <a
                        href="{{ route('admin.tickets') }}"
                        class="inline-flex items-center gap-1 text-[0.78rem] font-bold text-[#0F4C3A] transition-colors hover:text-[#18755A]"
                    >
                        <span>Lihat semua</span>
                        <span aria-hidden="true">&rarr;</span>
                    </a>
                </div>

                <!-- Inline Filter Pills -->
                <div class="mb-4 flex flex-wrap items-center gap-1.5">
                    <button
                        type="button"
                        @click="dashFilter = 'all'"
                        :class="dashFilter === 'all' ? 'bg-[#0F4C3A] text-white border-[#0F4C3A]' : 'bg-[#FAFAF7] text-[#4B5563] border-black/[0.08] hover:text-[#111827]'"
                        class="rounded-full border px-3 py-1.5 text-[0.74rem] font-bold transition-colors"
                    >
                        Semua ({{ $stats['total_tickets'] }})
                    </button>
                    @if (! $user->isAgency())
                        <button
                            type="button"
                            @click="dashFilter = 'pending'"
                            :class="dashFilter === 'pending' ? 'bg-amber-700 text-white border-amber-700' : 'bg-[#FAFAF7] text-[#4B5563] border-black/[0.08] hover:text-[#111827]'"
                            class="rounded-full border px-3 py-1.5 text-[0.74rem] font-bold transition-colors"
                        >
                            Menunggu CS ({{ $stats['pending_cs'] }})
                        </button>
                    @endif
                    <button
                        type="button"
                        @click="dashFilter = 'forwarded'"
                        :class="dashFilter === 'forwarded' ? 'bg-sky-700 text-white border-sky-700' : 'bg-[#FAFAF7] text-[#4B5563] border-black/[0.08] hover:text-[#111827]'"
                        class="rounded-full border px-3 py-1.5 text-[0.74rem] font-bold transition-colors"
                    >
                        {{ $user->isAgency() ? 'Perlu Tindak Lanjut' : 'Di Instansi' }} ({{ $stats['in_agency'] }})
                    </button>
                    <button
                        type="button"
                        @click="dashFilter = 'resolved'"
                        :class="dashFilter === 'resolved' ? 'bg-[#0F4C3A] text-white border-[#0F4C3A]' : 'bg-[#FAFAF7] text-[#4B5563] border-black/[0.08] hover:text-[#111827]'"
                        class="rounded-full border px-3 py-1.5 text-[0.74rem] font-bold transition-colors"
                    >
                        Selesai ({{ $stats['resolved'] }})
                    </button>
                </div>

                <!-- Ticket Rows -->
                <div class="flex-1 space-y-2.5">
                    @forelse ($prioritizedTickets->take(6) as $t)
                        @php
                            $officeLabel = ($t->city && ! str_contains(mb_strtolower($t->office_name), mb_strtolower($t->city)))
                                ? $t->office_name . ' · ' . $t->city
                                : $t->office_name;
                            $hoursElapsed = $t->created_at ? (int) $t->created_at->diffInHours(now()) : 0;
                            $hoursLeft = max(0, 24 - $hoursElapsed);
                            $filterKey = match ($t->status) {
                                'submitted' => 'pending',
                                'verified_cs', 'assigned_agency', 'in_progress' => 'forwarded',
                                'resolved' => 'resolved',
                                default => 'other',
                            };
                        @endphp
                        <a
                            href="{{ route('admin.tickets', ['kode' => $t->ticket_code]) }}"
                            x-show="dashFilter === 'all' || dashFilter === '{{ $filterKey }}'"
                            class="flex w-full items-center justify-between gap-3 rounded-xl border border-black/[0.06] bg-[#FAFBFA] px-4 py-3 text-left transition-all hover:border-[#0F4C3A]/30 hover:bg-[#EDF7F2]/40"
                        >
                            <div class="min-w-0">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="font-mono-num text-[0.74rem] font-bold text-[#111827]">#{{ $t->ticket_code }}</span>
                                    <span class="rounded-full px-2.5 py-0.5 text-[0.66rem] font-bold {{ $t->status === 'resolved' ? 'bg-emerald-100 text-emerald-900' : ($t->status === 'submitted' ? 'bg-amber-100 text-amber-900' : 'bg-sky-100 text-sky-900') }}">
                                        {{ $t->status_label }}
                                    </span>
                                    @if ($t->status === 'submitted')
                                        <span class="font-mono-num rounded-md border px-1.5 py-0.5 text-[0.64rem] font-semibold {{ $hoursLeft > 0 ? 'border-amber-200 bg-amber-50 text-amber-800' : 'border-red-200 bg-red-50 text-red-700' }}">
                                            {{ $hoursLeft > 0 ? 'SLA ' . $hoursLeft . 'j tersisa' : 'Lewat SLA 24j' }}
                                        </span>
                                    @elseif ($t->created_at)
                                        <span class="text-[0.68rem] text-[#6B7280]">{{ $t->created_at->diffForHumans() }}</span>
                                    @endif
                                </div>
                                <p class="mt-1 truncate text-[0.8rem] font-medium text-[#4B5563]">{{ $officeLabel }}</p>
                            </div>
                            <div class="flex shrink-0 items-center gap-2.5">
                                <span class="font-mono-num text-[0.82rem] font-extrabold {{ ($t->status === 'resolved' || $t->pungli_delta === 0) ? 'text-[#146C43]' : 'text-[#D4351C]' }}">
                                    {{ $t->pungli_delta > 0 ? '+Rp ' . number_format($t->pungli_delta, 0, ',', '.') : 'Rp 0' }}
                                </span>
                                <i data-lucide="chevron-right" class="h-4 w-4 text-[#9CA3AF]"></i>
                            </div>
                        </a>
                    @empty
                        <div class="rounded-xl border border-dashed border-black/15 py-8 text-center text-[0.82rem] text-[#6B7280]">
                            Belum ada tiket masuk.
                        </div>
                    @endforelse
                </div>
            </div>

            <!-- BOTTOM RIGHT (4 cols): Balanced Vertical Stack -->
            <div class="flex flex-col justify-between gap-5 xl:col-span-4">
                <!-- Card 1: Aksi Cepat -->
                <div class="space-y-3 rounded-2xl border border-black/[0.07] bg-white p-5 shadow-2xs">
                    <h2 class="text-[0.95rem] font-extrabold text-[#111827]">Aksi Cepat</h2>

                    @if ($user->isAgency())
                        <a
                            href="{{ route('admin.tickets', ['status' => 'forwarded']) }}"
                            class="flex w-full items-center justify-between gap-3 rounded-xl border border-black/[0.07] bg-[#F6F7F5] p-3.5 text-left transition-colors hover:border-sky-200 hover:bg-sky-50/70"
                        >
                            <div class="flex min-w-0 items-center gap-3">
                                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-sky-100 text-sky-800">
                                    <i data-lucide="shield-alert" class="h-4 w-4"></i>
                                </span>
                                <div class="min-w-0">
                                    <p class="truncate text-[0.82rem] font-bold text-[#111827]">Tindak Lanjut Tiket</p>
                                    <p class="truncate text-[0.7rem] text-[#6B7280]">Filter perlu tanggapan instansi</p>
                                </div>
                            </div>
                            <div class="flex shrink-0 items-center gap-2">
                                <span class="font-mono-num flex h-5 min-w-[22px] items-center justify-center rounded-full border border-sky-200 bg-sky-100 px-1.5 text-[0.7rem] font-extrabold text-sky-900">{{ $stats['in_agency'] }}</span>
                                <i data-lucide="chevron-right" class="h-4 w-4 text-[#9CA3AF]"></i>
                            </div>
                        </a>
                    @else
                        <a
                            href="{{ route('admin.tickets', ['status' => 'pending']) }}"
                            class="flex w-full items-center justify-between gap-3 rounded-xl border border-black/[0.07] bg-[#F6F7F5] p-3.5 text-left transition-colors hover:border-[#CFE0D6] hover:bg-[#EDF7F2]/70"
                        >
                            <div class="flex min-w-0 items-center gap-3">
                                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-amber-100 text-amber-800">
                                    <i data-lucide="check-circle-2" class="h-4 w-4"></i>
                                </span>
                                <div class="min-w-0">
                                    <p class="truncate text-[0.82rem] font-bold text-[#111827]">Proses Tiket Laporan</p>
                                    <p class="truncate text-[0.7rem] text-[#6B7280]">Filter menunggu verifikasi</p>
                                </div>
                            </div>
                            <div class="flex shrink-0 items-center gap-2">
                                <span class="font-mono-num flex h-5 min-w-[22px] items-center justify-center rounded-full border border-amber-200 bg-amber-100 px-1.5 text-[0.7rem] font-extrabold text-amber-900">{{ $stats['pending_cs'] }}</span>
                                <i data-lucide="chevron-right" class="h-4 w-4 text-[#9CA3AF]"></i>
                            </div>
                        </a>
                    @endif

                    @if ($user->isCs() || $user->isSuperAdmin())
                        <a
                            href="{{ route('admin.chat') }}"
                            class="flex w-full items-center justify-between gap-3 rounded-xl border border-black/[0.07] bg-[#F6F7F5] p-3.5 text-left transition-colors hover:border-[#F2CECE] hover:bg-red-50/60"
                        >
                            <div class="flex min-w-0 items-center gap-3">
                                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-red-100 text-[#D4351C]">
                                    <i data-lucide="headphones" class="h-4 w-4"></i>
                                </span>
                                <div class="min-w-0">
                                    <p class="truncate text-[0.82rem] font-bold text-[#111827]">Buka Antrean Live Chat</p>
                                    <p class="truncate text-[0.7rem] text-[#6B7280]">Warga perlu respons CS</p>
                                </div>
                            </div>
                            <div class="flex shrink-0 items-center gap-2">
                                <span
                                    class="font-mono-num flex h-5 min-w-[22px] items-center justify-center rounded-full px-1.5 text-[0.7rem] font-extrabold text-white"
                                    :class="waitingCount > 0 ? 'bg-[#D4351C]' : 'bg-[#6B7280]'"
                                    x-text="waitingCount"
                                ></span>
                                <i data-lucide="chevron-right" class="h-4 w-4 text-[#9CA3AF]"></i>
                            </div>
                        </a>
                    @endif

                    @if ($user->isSuperAdmin())
                        <a
                            href="{{ route('admin.radar') }}"
                            class="flex w-full items-center justify-between gap-3 rounded-xl border border-black/[0.07] bg-[#F6F7F5] p-3.5 text-left transition-colors hover:border-[#CFE0D6] hover:bg-[#EDF7F2]/70"
                        >
                            <div class="flex min-w-0 items-center gap-3">
                                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-[#EDF7F2] text-[#0F4C3A]">
                                    <i data-lucide="map-pin" class="h-4 w-4"></i>
                                </span>
                                <div class="min-w-0">
                                    <p class="truncate text-[0.82rem] font-bold text-[#111827]">Kelola Skor Radar Peta</p>
                                    <p class="truncate text-[0.7rem] text-[#6B7280]">{{ $officesCount }} instansi terpantau</p>
                                </div>
                            </div>
                            <i data-lucide="chevron-right" class="h-4 w-4 shrink-0 text-[#9CA3AF]"></i>
                        </a>

                        <a
                            href="{{ route('admin.users') }}"
                            class="flex w-full items-center justify-between gap-3 rounded-xl border border-black/[0.07] bg-[#F6F7F5] p-3.5 text-left transition-colors hover:border-[#CFE0D6] hover:bg-[#EDF7F2]/70"
                        >
                            <div class="flex min-w-0 items-center gap-3">
                                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-[#EDF7F2] text-[#0F4C3A]">
                                    <i data-lucide="users" class="h-4 w-4"></i>
                                </span>
                                <div class="min-w-0">
                                    <p class="truncate text-[0.82rem] font-bold text-[#111827]">Kelola Role &amp; Akun</p>
                                    <p class="truncate text-[0.7rem] text-[#6B7280]">{{ $usersCount }} akun terdaftar</p>
                                </div>
                            </div>
                            <i data-lucide="chevron-right" class="h-4 w-4 shrink-0 text-[#9CA3AF]"></i>
                        </a>
                    @endif
                </div>

                <!-- Card 2: Total Potensi Pungli Terlapor -->
                <div class="flex flex-1 flex-col justify-between rounded-2xl border border-[#DCE6DF] bg-gradient-to-br from-white to-[#F4F8F5] p-5 shadow-2xs">
                    <div>
                        <div class="flex items-center justify-between gap-2">
                            <h2 class="text-[0.86rem] font-extrabold text-[#111827]">Total Potensi Pungli Terlapor</h2>
                            <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-[#E6F4EC] text-[#0F4C3A]">
                                <i data-lucide="shield-alert" class="h-4 w-4"></i>
                            </span>
                        </div>
                        <p class="font-mono-num mt-3 text-[1.75rem] leading-none font-extrabold tracking-tight text-[#0F4C3A]">
                            Rp {{ number_format($totalPungliPotensi, 0, ',', '.') }}
                        </p>
                        <p class="mt-1.5 text-[0.72rem] font-medium text-[#6B7280]">
                            dari {{ $stats['total_tickets'] }} laporan tercatat
                        </p>
                    </div>

                    <div class="mt-4 space-y-2 border-t border-[#DCE6DF] pt-3.5 text-[0.76rem]">
                        <div class="flex items-center justify-between">
                            <span class="font-medium text-[#6B7280]">Rata-rata selisih / tiket</span>
                            <span class="font-mono-num font-bold text-[#111827]">Rp {{ number_format($avgPungliPotensi, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="font-medium text-[#6B7280]">Dalam verifikasi / proses</span>
                            <span class="font-mono-num font-bold text-amber-700">Rp {{ number_format($activePungliPotensi, 0, ',', '.') }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
