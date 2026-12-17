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
        $midYAxis = (int) ceil($maxDayCount / 2);
        $adminBars = [];
        for ($d = 1; $d <= 7; $d++) {
            $cnt = $rawDayCounts[$d];
            $isFuture = $d > $todayIsoDay;
            $adminBars[] = [
                'day' => $dayLabels[$d],
                'date' => $weekStart->copy()->addDays($d - 1)->translatedFormat('d M'),
                'count' => $cnt,
                'px' => $isFuture ? 44 : ($cnt > 0 ? max(16, (int) round(($cnt / $maxDayCount) * 88)) : 6),
                'active' => $d === $todayIsoDay,
                'future' => $isFuture,
            ];
        }

        $totalPungliPotensi = (int) $tickets->sum('pungli_delta');
        $avgPungliPotensi = $stats['total_tickets'] > 0 ? (int) round($totalPungliPotensi / $stats['total_tickets']) : 0;
        $activePungliPotensi = (int) $tickets->whereIn('status', ['submitted', 'verified_cs', 'assigned_agency', 'in_progress'])->sum('pungli_delta');
    @endphp

    <div x-data="{ dashFilter: 'all' }" class="space-y-5">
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
                            <span class="font-mono-num text-[2.25rem] leading-none font-extrabold tracking-tight text-[#111827]">{{ $stats['total_tickets'] }}</span>
                            <div>
                                <p class="text-[0.84rem] leading-tight font-bold text-[#0F4C3A]">Tiket Masuk</p>
                                <p class="text-[0.68rem] text-[#6B7280]">Tercatat minggu ini</p>
                            </div>
                        </div>

                        <!-- Bar Chart with Y-Axis Hints & Baseline -->
                        <div class="mt-6 flex items-end gap-3">
                            <div class="font-mono-num flex h-[132px] select-none flex-col justify-between pb-6 text-[0.66rem] font-semibold text-[#9CA3AF]">
                                <span>{{ $maxDayCount }}</span>
                                <span>{{ $midYAxis }}</span>
                                <span>0</span>
                            </div>

                            <div class="relative grid flex-1 grid-cols-7 items-end gap-2 border-b border-black/[0.08] pb-1 sm:gap-3">
                                <div aria-hidden="true" class="pointer-events-none absolute inset-x-0 top-0 border-t border-dashed border-black/[0.07]"></div>
                                <div aria-hidden="true" class="pointer-events-none absolute inset-x-0 top-[53px] border-t border-dashed border-black/[0.07]"></div>

                                @foreach ($adminBars as $bar)
                                    <div
                                        title="{{ $bar['future'] ? $bar['day'] . ': Belum lewat' : $bar['day'] . ' (' . $bar['date'] . '): ' . $bar['count'] . ' tiket' }}"
                                        class="relative flex h-[112px] flex-col items-center justify-end {{ $bar['active'] ? '' : 'pt-6' }}"
                                    >
                                        @if ($bar['future'])
                                            <div class="w-full max-w-[34px] rounded-t-lg border border-dashed border-[#CED7D0] bg-[#F6F7F5]/70" style="height: {{ $bar['px'] }}px;"></div>
                                        @elseif ($bar['count'] > 0)
                                            <span class="font-mono-num mb-1 text-[0.7rem] font-extrabold {{ $bar['active'] ? 'text-[#0F4C3A]' : 'text-[#4B5563]' }}">{{ $bar['count'] }}</span>
                                            <div class="w-full max-w-[36px] rounded-t-lg rounded-b-xs {{ $bar['active'] ? 'bg-gradient-to-t from-[#0F4C3A] via-[#136049] to-[#1D8A6B] shadow-xs' : 'bg-[#D6E3DC]' }}" style="height: {{ $bar['px'] }}px;"></div>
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
                            <p class="mb-1 px-2 text-[0.64rem] font-bold tracking-wider text-[#9CA3AF] uppercase">
                                Rincian Status Tiket
                            </p>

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
                    <div class="font-mono-num flex flex-wrap items-center justify-between gap-2 text-[0.68rem] font-semibold text-[#6B7280]">
                        <span class="inline-flex items-center gap-1.5">
                            <span class="h-2 w-2 rounded-full bg-[#0F4C3A]"></span>
                            Selesai <strong class="text-[#111827]">{{ $stats['resolved'] }}</strong>
                        </span>
                        <span class="inline-flex items-center gap-1.5">
                            <span class="h-2 w-2 rounded-full bg-sky-700"></span>
                            Instansi <strong class="text-[#111827]">{{ $stats['in_agency'] }}</strong>
                        </span>
                        <span class="inline-flex items-center gap-1.5">
                            <span class="h-2 w-2 rounded-full bg-amber-600"></span>
                            Menunggu <strong class="text-[#111827]">{{ $stats['pending_cs'] }}</strong>
                        </span>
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
                        <p class="mt-0.5 text-[0.75rem] text-[#6B7280]">Diurutkan berdasarkan prioritas aksi verifikasi CS</p>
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
                        :class="dashFilter === 'all' ? 'bg-[#0F4C3A] text-white border-[#0F4C3A]' : 'bg-[#F6F7F5] text-[#4B5563] border-black/[0.08] hover:text-[#111827]'"
                        class="rounded-full border px-3 py-1 text-[0.72rem] font-bold transition-colors"
                    >
                        Semua ({{ $stats['total_tickets'] }})
                    </button>
                    <button
                        type="button"
                        @click="dashFilter = 'pending'"
                        :class="dashFilter === 'pending' ? 'bg-amber-700 text-white border-amber-700' : 'bg-[#F6F7F5] text-[#4B5563] border-black/[0.08] hover:text-[#111827]'"
                        class="rounded-full border px-3 py-1 text-[0.72rem] font-bold transition-colors"
                    >
                        Menunggu CS ({{ $stats['pending_cs'] }})
                    </button>
                    <button
                        type="button"
                        @click="dashFilter = 'forwarded'"
                        :class="dashFilter === 'forwarded' ? 'bg-sky-700 text-white border-sky-700' : 'bg-[#F6F7F5] text-[#4B5563] border-black/[0.08] hover:text-[#111827]'"
                        class="rounded-full border px-3 py-1 text-[0.72rem] font-bold transition-colors"
                    >
                        Di Instansi ({{ $stats['in_agency'] }})
                    </button>
                    <button
                        type="button"
                        @click="dashFilter = 'resolved'"
                        :class="dashFilter === 'resolved' ? 'bg-[#0F4C3A] text-white border-[#0F4C3A]' : 'bg-[#F6F7F5] text-[#4B5563] border-black/[0.08] hover:text-[#111827]'"
                        class="rounded-full border px-3 py-1 text-[0.72rem] font-bold transition-colors"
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
                                <span class="font-mono-num text-[0.82rem] font-extrabold {{ $t->pungli_delta > 0 ? 'text-[#D4351C]' : 'text-[#0F4C3A]' }}">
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
