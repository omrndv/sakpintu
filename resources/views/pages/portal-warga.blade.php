@extends('layouts.warga')

@section('title', 'Dashboard Warga — SAKPINTU')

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
        $currentTab = request()->query('tab', '');
        $activeSection = $currentTab === 'lapor' || $selectedOfficeId
            ? 'lapor'
            : ($currentTab === 'tiket' || $lookupCode !== '' || session('ticket_success') ? 'tiket' : 'overview');
    @endphp

    <div
        x-data="{
            offices: @js($offices->map(fn ($o) => ['id' => $o->id, 'name' => $o->name, 'city' => $o->city])->values()),
            selectedOfficeId: '{{ $selectedOfficeId ?? '' }}',
            officeName: '',
            city: 'Semarang',
            init() {
                if (this.selectedOfficeId) this.onOfficeSelect();
            },
            onOfficeSelect() {
                const found = this.offices.find(o => String(o.id) === String(this.selectedOfficeId));
                if (found) {
                    this.officeName = found.name;
                    this.city = found.city;
                }
            }
        }"
        class="mx-auto w-full max-w-6xl p-4 sm:p-6 space-y-5"
    >
        @if (session('ticket_success'))
            <div class="animate-fade-up rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-[0.84rem] font-semibold text-emerald-900">
                {{ session('ticket_success') }}
            </div>
        @endif
        @if (session('auth_success'))
            <div class="animate-fade-up rounded-2xl border border-black/10 bg-[#E6F4EC] px-4 py-3 text-[0.84rem] font-semibold text-[#111827]">
                {{ session('auth_success') }}
            </div>
        @endif

        @if ($activeSection === 'overview')
            @php
                $totalMyTickets = $displayTickets->count();
                $inProcessCount = $displayTickets->whereIn('status', ['submitted', 'verified_cs', 'assigned_agency', 'in_progress'])->count();
                $resolvedCount = $displayTickets->where('status', 'resolved')->count();
                $cleanAvg = (int) round($offices->avg('clean_rate') ?? 84);
                $weeklyBars = [
                    ['day' => 'Sen', 'h' => 42, 'active' => false],
                    ['day' => 'Sel', 'h' => 54, 'active' => false],
                    ['day' => 'Rab', 'h' => 48, 'active' => false],
                    ['day' => 'Kam', 'h' => 86, 'active' => true],
                    ['day' => 'Jum', 'h' => 62, 'active' => false],
                    ['day' => 'Sab', 'h' => 38, 'active' => false],
                    ['day' => 'Min', 'h' => 28, 'active' => false],
                ];
            @endphp

            <!-- ACRU-STYLE 8 + 4 ASYMMETRIC BENTO DASHBOARD -->
            <section class="grid grid-cols-1 gap-4 xl:grid-cols-12">
                <!-- LEFT MAIN COLUMN (8 cols) -->
                <div class="space-y-4 xl:col-span-8">

                    <!-- 1. TOP HERO METRIC + WEEKLY CHART + 3 VERTICAL KPI STACK -->
                    <div class="acru-card p-5">
                        <div class="grid grid-cols-1 gap-6 md:grid-cols-12">
                            <div class="md:col-span-8">
                                <div class="flex flex-wrap items-start justify-between gap-2">
                                    <div>
                                        <p class="text-[0.72rem] font-semibold text-[#505A5F]">
                                            {{ auth()->check() ? 'Halo, ' . auth()->user()->name : 'Mode Tamu SAKPINTU' }} · Semarang
                                        </p>
                                        <h2 class="font-mono-num mt-0.5 text-[1.7rem] leading-tight font-extrabold tracking-[-0.03em] text-[#0B0C0C]">
                                            {{ $cleanAvg }}% <span class="text-[0.95rem] font-bold text-[#00703C]">Bebas Pungli</span>
                                        </h2>
                                        <p class="text-[0.74rem] text-[#6F777B]">Indeks rata-rata 24 instansi terpantau minggu ini</p>
                                    </div>
                                    <span class="rounded-full bg-[#E6F4EC] px-2.5 py-1 text-[0.68rem] font-bold text-[#005A30]">7 Hari Terakhir</span>
                                </div>

                                <div class="mt-5 flex h-36 items-end justify-between gap-2.5 pt-2">
                                    @foreach ($weeklyBars as $bar)
                                        <div class="flex flex-1 flex-col items-center gap-2">
                                            <div class="relative flex h-28 w-full items-end justify-center">
                                                <div
                                                    class="w-full max-w-[38px] rounded-xl transition-all {{ $bar['active'] ? 'bg-gradient-to-t from-[#00703C] to-[#84CC16] shadow-sm' : 'bg-[#F0F2F4] hover:bg-[#E6F4EC]' }}"
                                                    style="height: {{ $bar['h'] }}%;"
                                                ></div>
                                            </div>
                                            <span class="text-[0.68rem] font-semibold {{ $bar['active'] ? 'text-[#0B0C0C]' : 'text-[#6F777B]' }}">{{ $bar['day'] }}</span>
                                        </div>
                                    @endforeach
                                </div>
                            </div>

                            <!-- Right 3 Vertical KPI Stack -->
                            <div class="flex flex-row justify-between gap-3 border-t border-black/[0.06] pt-4 md:col-span-4 md:flex-col md:border-t-0 md:border-l md:pt-0 md:pl-5">
                                <div>
                                    <p class="text-[0.7rem] font-semibold text-[#6F777B]">Tiket Saya</p>
                                    <p class="font-mono-num mt-0.5 text-[1.45rem] leading-none font-extrabold text-[#0B0C0C]">{{ $totalMyTickets }}</p>
                                    <p class="mt-1 text-[0.66rem] font-semibold text-[#00703C]">Terdaftar resmi</p>
                                </div>
                                <div class="md:border-t md:border-black/[0.05] md:pt-3">
                                    <p class="text-[0.7rem] font-semibold text-[#6F777B]">Diproses</p>
                                    <p class="font-mono-num mt-0.5 text-[1.45rem] leading-none font-extrabold text-amber-700">{{ $inProcessCount }}</p>
                                    <p class="mt-1 text-[0.66rem] font-semibold text-amber-700">Verifikasi CS / Instansi</p>
                                </div>
                                <div class="md:border-t md:border-black/[0.05] md:pt-3">
                                    <p class="text-[0.7rem] font-semibold text-[#6F777B]">Selesai</p>
                                    <p class="font-mono-num mt-0.5 text-[1.45rem] leading-none font-extrabold text-[#005A30]">{{ $resolvedCount }}</p>
                                    <p class="mt-1 text-[0.66rem] font-semibold text-[#00703C]">Ditindaklanjuti</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- 2. MIDDLE 2-CARD STRIP -->
                    <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                        <div class="acru-card p-5">
                            <div class="flex items-center justify-between gap-2">
                                <div>
                                    <h3 class="text-[0.9rem] font-bold text-[#0B0C0C]">Kesiapan Berkas Loket</h3>
                                    <p class="text-[0.72rem] text-[#6F777B]">Target dokumen bebas tolak</p>
                                </div>
                                <a href="{{ route('portal.warga.inspector') }}" class="rounded-lg bg-[#F4F5F7] px-2.5 py-1 text-[0.7rem] font-bold text-[#0B0C0C] hover:bg-[#E6F4EC] hover:text-[#005A30]">Cek →</a>
                            </div>
                            <div class="mt-4 h-3 w-full overflow-hidden rounded-full bg-[#F0F2F4]">
                                <div class="h-full w-[78%] rounded-full bg-gradient-to-r from-[#00703C] to-[#84CC16]"></div>
                            </div>
                            <div class="mt-2 flex items-center justify-between font-mono-num text-[0.72rem] font-semibold">
                                <span class="text-[#0B0C0C]">78% Siap</span>
                                <span class="text-[#6F777B]">Target 100%</span>
                            </div>
                        </div>

                        <div class="acru-card flex flex-col justify-between p-5">
                            <div>
                                <h3 class="text-[0.9rem] font-bold text-[#0B0C0C]">Pelajari hak tarif resmi Anda</h3>
                                <p class="mt-1 text-[0.76rem] leading-relaxed text-[#505A5F]">
                                    e-KTP &amp; KK hilang gratis Rp 0 (UU 24/2013). Cek 13 modul edukasi &amp; simulasi loket sebelum berangkat.
                                </p>
                            </div>
                            <a href="{{ route('edukasi.index') }}" class="mt-3 inline-flex items-center gap-1 text-[0.78rem] font-bold text-[#005A30] hover:underline">
                                Baca panduan edukasi <i data-lucide="chevron-right" class="h-3.5 w-3.5"></i>
                            </a>
                        </div>
                    </div>

                    <!-- 3. BOTTOM 3-CARD BENTO ROW -->
                    <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
                        <div class="acru-card p-5">
                            <h3 class="text-[0.86rem] font-bold text-[#0B0C0C]">Sebaran Zona Radar</h3>
                            <p class="font-mono-num mt-1 text-[1.35rem] font-extrabold text-[#0B0C0C]">24 Kantor</p>
                            <div class="mt-3 flex h-2.5 w-full gap-1 overflow-hidden rounded-full">
                                <span class="w-[54%] rounded-l-full bg-[#00703C]"></span>
                                <span class="w-[26%] bg-amber-400"></span>
                                <span class="w-[14%] bg-[#D4351C]"></span>
                                <span class="w-[6%] rounded-r-full bg-[#0B0C0C]"></span>
                            </div>
                            <ul class="mt-3.5 space-y-1.5 text-[0.74rem]">
                                <li class="flex items-center justify-between"><span class="flex items-center gap-1.5 text-[#505A5F]"><span class="h-2 w-2 rounded-full bg-[#00703C]"></span>Hijau Bersih</span><strong class="font-mono-num text-[#0B0C0C]">54%</strong></li>
                                <li class="flex items-center justify-between"><span class="flex items-center gap-1.5 text-[#505A5F]"><span class="h-2 w-2 rounded-full bg-amber-400"></span>Kuning Waspada</span><strong class="font-mono-num text-[#0B0C0C]">26%</strong></li>
                                <li class="flex items-center justify-between"><span class="flex items-center gap-1.5 text-[#505A5F]"><span class="h-2 w-2 rounded-full bg-[#D4351C]"></span>Merah / Hitam</span><strong class="font-mono-num text-[#0B0C0C]">20%</strong></li>
                            </ul>
                        </div>

                        <div class="acru-card flex flex-col items-center justify-between p-5 text-center">
                            <div class="w-full text-left">
                                <h3 class="text-[0.86rem] font-bold text-[#0B0C0C]">Kesehatan Layanan</h3>
                                <p class="text-[0.7rem] text-[#6F777B]">Skor transparansi kota</p>
                            </div>
                            <div class="relative mt-2 flex flex-col items-center">
                                <svg class="h-24 w-40" viewBox="0 0 180 100" fill="none" aria-hidden="true">
                                    <path d="M 18 88 A 72 72 0 0 1 162 88" stroke="#F0F2F4" stroke-width="16" stroke-linecap="round"/>
                                    <path d="M 18 88 A 72 72 0 0 1 146 42" stroke="#00703C" stroke-width="16" stroke-linecap="round"/>
                                </svg>
                                <div class="-mt-10 text-center">
                                    <p class="font-mono-num text-[1.45rem] font-extrabold text-[#0B0C0C]">{{ $cleanAvg }}%</p>
                                    <p class="text-[0.66rem] font-semibold text-[#005A30]">Tertib &amp; Aman</p>
                                </div>
                            </div>
                            <p class="mt-2 text-[0.68rem] text-[#6F777B]">Berdasarkan laporan terverifikasi CS.</p>
                        </div>

                        <div class="acru-card p-5">
                            <div class="flex items-center justify-between">
                                <h3 class="text-[0.86rem] font-bold text-[#0B0C0C]">Target Urusan</h3>
                                <a href="{{ route('portal.warga.dompet') }}" class="text-[0.7rem] font-bold text-[#005A30] hover:underline">3D →</a>
                            </div>
                            <div class="mt-3.5 space-y-3">
                                <div>
                                    <div class="flex justify-between text-[0.74rem] font-bold text-[#0B0C0C]"><span>e-KTP Hilang</span><span class="font-mono-num text-[#005A30]">Rp 0</span></div>
                                    <div class="mt-1 h-2 w-full rounded-full bg-[#F0F2F4]"><div class="h-2 w-[85%] rounded-full bg-[#00703C]"></div></div>
                                </div>
                                <div>
                                    <div class="flex justify-between text-[0.74rem] font-bold text-[#0B0C0C]"><span>SIM C Baru</span><span class="font-mono-num text-[#505A5F]">Rp 100rb</span></div>
                                    <div class="mt-1 h-2 w-full rounded-full bg-[#F0F2F4]"><div class="h-2 w-[55%] rounded-full bg-amber-400"></div></div>
                                </div>
                                <div>
                                    <div class="flex justify-between text-[0.74rem] font-bold text-[#0B0C0C]"><span>Surat A4</span><span class="font-mono-num text-[#005A30]">Siap</span></div>
                                    <div class="mt-1 h-2 w-full rounded-full bg-[#F0F2F4]"><div class="h-2 w-[100%] rounded-full bg-[#1D70B8]"></div></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- RIGHT RAIL COLUMN (4 cols) -->
                <div class="space-y-4 xl:col-span-4">
                    <!-- 1. DOMPET AJAIB SAYA -->
                    <div class="acru-card p-5">
                        <div class="flex items-center justify-between">
                            <div>
                                <h3 class="text-[0.9rem] font-bold text-[#0B0C0C]">Dompet Ajaib Saya</h3>
                                <p class="text-[0.7rem] text-[#6F777B]">Aksi cepat siap loket</p>
                            </div>
                            <a href="{{ route('portal.warga.dompet') }}" class="rounded-lg border border-black/10 px-2.5 py-1 text-[0.7rem] font-bold text-[#0B0C0C] hover:bg-[#E6F4EC] hover:text-[#005A30]">
                                + Buka 3D
                            </a>
                        </div>

                        <a href="{{ route('portal.warga.dompet') }}" class="mt-3.5 block overflow-hidden rounded-2xl bg-gradient-to-br from-[#06281E] via-[#00703C] to-[#84CC16] p-4 text-white shadow-sm transition-transform hover:-translate-y-0.5">
                            <div class="flex items-center justify-between text-[0.68rem] font-bold tracking-[0.06em] uppercase opacity-90">
                                <span>Dompet Warga</span>
                                <span>SAKPINTU</span>
                            </div>
                            <p class="font-mono-num mt-6 text-[0.88rem] font-bold tracking-[0.12em]">KTP · SIM · STNK</p>
                            <div class="mt-2 flex items-center justify-between text-[0.72rem] text-white/85">
                                <span class="truncate">{{ auth()->check() ? auth()->user()->name : 'Warga Indonesia' }}</span>
                                <span class="font-mono-num font-bold">4 Kartu</span>
                            </div>
                        </a>

                        <!-- 5 Compact Square Quick-Action Buttons -->
                        <div data-ai-guide="portal-services-grid" class="mt-4 grid grid-cols-5 gap-1.5 text-center">
                            <a href="{{ route('portal.warga.maps') }}" class="group flex flex-col items-center gap-1.5">
                                <span class="flex h-10 w-10 items-center justify-center rounded-xl border border-black/[0.08] bg-[#F8F9FA] text-[#0B0C0C] transition-colors group-hover:border-[#00703C] group-hover:bg-[#E6F4EC] group-hover:text-[#005A30]">
                                    <i data-lucide="map-pin" class="h-4 w-4"></i>
                                </span>
                                <span class="text-[0.64rem] font-semibold text-[#505A5F]">Peta</span>
                            </a>
                            <a href="{{ route('portal.warga.diagnose') }}" class="group flex flex-col items-center gap-1.5">
                                <span class="flex h-10 w-10 items-center justify-center rounded-xl border border-black/[0.08] bg-[#F8F9FA] text-[#0B0C0C] transition-colors group-hover:border-[#00703C] group-hover:bg-[#E6F4EC] group-hover:text-[#005A30]">
                                    <i data-lucide="compass" class="h-4 w-4"></i>
                                </span>
                                <span class="text-[0.64rem] font-semibold text-[#505A5F]">Diagnosa</span>
                            </a>
                            <a href="{{ route('portal.warga.inspector') }}" class="group flex flex-col items-center gap-1.5">
                                <span class="flex h-10 w-10 items-center justify-center rounded-xl border border-black/[0.08] bg-[#F8F9FA] text-[#0B0C0C] transition-colors group-hover:border-[#00703C] group-hover:bg-[#E6F4EC] group-hover:text-[#005A30]">
                                    <i data-lucide="scan-eye" class="h-4 w-4"></i>
                                </span>
                                <span class="text-[0.64rem] font-semibold text-[#505A5F]">Berkas</span>
                            </a>
                            <a href="{{ route('portal.warga.studio') }}" class="group flex flex-col items-center gap-1.5">
                                <span class="flex h-10 w-10 items-center justify-center rounded-xl border border-black/[0.08] bg-[#F8F9FA] text-[#0B0C0C] transition-colors group-hover:border-[#00703C] group-hover:bg-[#E6F4EC] group-hover:text-[#005A30]">
                                    <i data-lucide="file-text" class="h-4 w-4"></i>
                                </span>
                                <span class="text-[0.64rem] font-semibold text-[#505A5F]">Surat</span>
                            </a>
                            <a href="{{ route('portal.warga.radar') }}" class="group flex flex-col items-center gap-1.5">
                                <span class="flex h-10 w-10 items-center justify-center rounded-xl border border-black/[0.08] bg-[#F8F9FA] text-[#D4351C] transition-colors group-hover:border-[#D4351C] group-hover:bg-red-50">
                                    <i data-lucide="shield-alert" class="h-4 w-4"></i>
                                </span>
                                <span class="text-[0.64rem] font-semibold text-[#505A5F]">Radar</span>
                            </a>
                        </div>

                        <div class="mt-4 grid grid-cols-2 gap-2">
                            <a href="{{ route('portal.warga', ['tab' => 'lapor']) }}" data-ai-guide="portal-lapor-btn" class="inline-flex min-h-[40px] items-center justify-center gap-1.5 rounded-xl bg-[#00703C] px-3 py-2 text-[0.76rem] font-bold text-white hover:bg-[#005A30]">
                                <i data-lucide="shield-alert" class="h-3.5 w-3.5"></i>
                                Laporkan Pungli
                            </a>
                            <a href="{{ route('portal.warga', ['tab' => 'tiket']) }}" data-ai-guide="portal-pantau-tiket" class="inline-flex min-h-[40px] items-center justify-center gap-1.5 rounded-xl border border-black/12 bg-white px-3 py-2 text-[0.76rem] font-bold text-[#0B0C0C] hover:bg-[#F4F5F7]">
                                Pantau Tiket
                            </a>
                        </div>
                        <a href="{{ route('family.show', ['token' => 'demo-lansia-mpp']) }}" class="mt-2.5 flex min-h-[38px] items-center justify-between rounded-xl border border-[#00703C]/20 bg-[#EAF4EE]/60 px-3 py-2 text-[0.74rem] font-semibold text-[#005A30] hover:bg-[#EAF4EE]">
                            <span>Titip Urus · Mode Lansia Bahasa Ibu</span>
                            <i data-lucide="chevron-right" class="h-3.5 w-3.5 shrink-0"></i>
                        </a>
                    </div>

                    <!-- 2. RIWAYAT TIKET TERBARU -->
                    <div class="acru-card p-5">
                        <div class="flex items-center justify-between gap-2">
                            <h3 class="text-[0.9rem] font-bold text-[#0B0C0C]">Riwayat Tiket</h3>
                            <a href="{{ route('portal.warga', ['tab' => 'tiket']) }}" class="text-[0.74rem] font-bold text-[#005A30] hover:underline">
                                Semua →
                            </a>
                        </div>
                        <ul class="mt-3.5 divide-y divide-black/[0.05]">
                            @forelse ($displayTickets->take(5) as $t)
                                <li class="flex items-center justify-between gap-2.5 py-2.5 first:pt-0 last:pb-0">
                                    <div class="flex min-w-0 items-center gap-2.5">
                                        <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl {{ $t->status === 'resolved' ? 'bg-[#E6F4EC] text-[#005A30]' : 'bg-[#F4F5F7] text-[#0B0C0C]' }}">
                                            <i data-lucide="ticket" class="h-4 w-4"></i>
                                        </span>
                                        <div class="min-w-0">
                                            <p class="truncate text-[0.78rem] font-bold text-[#0B0C0C]">{{ $t->office_name }}</p>
                                            <p class="font-mono-num text-[0.66rem] text-[#6F777B]">{{ $t->ticket_code }} · {{ $t->status_label }}</p>
                                        </div>
                                    </div>
                                    <span class="font-mono-num shrink-0 text-[0.78rem] font-extrabold {{ $t->pungli_delta > 0 ? 'text-[#D4351C]' : 'text-[#005A30]' }}">
                                        {{ $t->pungli_delta > 0 ? '+Rp ' . number_format($t->pungli_delta, 0, ',', '.') : 'Rp 0' }}
                                    </span>
                                </li>
                            @empty
                                <li class="py-6 text-center text-[0.8rem] text-[#6F777B]">
                                    Belum ada tiket laporan. <a href="{{ route('portal.warga', ['tab' => 'lapor']) }}" class="font-bold text-[#005A30] underline">Buat laporan baru</a>.
                                </li>
                            @endforelse
                        </ul>
                    </div>
                </div>
            </section>
        @elseif ($activeSection === 'tiket')
            <!-- TRACK TICKETS (Collapsible Inbox Cards) -->
            <section class="space-y-4">
                <form action="{{ route('portal.warga') }}" method="GET" class="max-w-xl">
                    <div class="flex items-center gap-2 rounded-xl border border-black/12 bg-white p-1.5 shadow-2xs focus-within:border-[#111827]">
                        <i data-lucide="search" class="ml-2 h-4 w-4 text-[#94A3B8]"></i>
                        <input
                            type="text"
                            name="kode"
                            value="{{ $lookupCode }}"
                            placeholder="Lacak kode tiket (misal: SKP-2026-0101)..."
                            class="font-mono-num w-full border-0 bg-transparent py-1.5 text-[0.85rem] text-[#111827] placeholder:text-[#94A3B8] focus:outline-none"
                        >
                        <button type="submit" class="btn-lime shrink-0 px-4 py-2 text-[0.8rem]">Lacak</button>
                    </div>
                </form>

                @if ($lookupCode !== '' && ! $lookedUpTicket)
                    <div class="rounded-2xl border border-amber-200 bg-amber-50 p-4 text-[0.85rem] text-amber-900">
                        Tiket <strong class="font-mono-num">{{ $lookupCode }}</strong> tidak ditemukan.
                    </div>
                @endif

                @if ($displayTickets->isEmpty())
                    <div class="rounded-2xl border border-black/[0.06] bg-white p-8 text-center">
                        <p class="text-[0.95rem] font-bold text-[#111827]">Belum ada tiket laporan tampil</p>
                        <div class="mt-4 flex flex-wrap items-center justify-center gap-2">
                            <a href="{{ route('portal.warga', ['kode' => 'SKP-2026-0101']) }}" class="rounded-lg border border-black/15 bg-white px-4 py-2 text-[0.8rem] font-semibold text-[#111827] hover:bg-gray-50">
                                Contoh: SKP-2026-0101
                            </a>
                            <a href="{{ route('portal.warga', ['tab' => 'lapor']) }}" class="btn-lime px-4 py-2 text-[0.8rem]">
                                Buat Laporan Baru
                            </a>
                        </div>
                    </div>
                @else
                    <div class="space-y-3">
                        @foreach ($displayTickets as $tIdx => $ticket)
                            @php
                                $isOwnerOrStaff = auth()->check() && (auth()->id() === $ticket->user_id || auth()->user()->isStaff());
                                $autoOpen = $lookupCode !== '' && $tIdx === 0;
                                $steps = [1 => 'Terkirim', 2 => 'Cek CS', 3 => 'Instansi', 4 => 'Proses', 5 => 'Selesai'];
                                $currStep = $ticket->status_step;
                            @endphp
                            <article x-data="{ open: {{ $autoOpen ? 'true' : 'false' }} }" class="card-spring overflow-hidden rounded-2xl border border-black/[0.06] bg-white shadow-2xs">
                                <button type="button" @click="open = !open" class="flex w-full flex-col justify-between gap-2.5 px-4 py-3.5 text-left hover:bg-[#F3F2F1] sm:flex-row sm:items-center sm:px-5">
                                    <div class="min-w-0">
                                        <div class="flex flex-wrap items-center gap-2">
                                            <span class="font-mono-num rounded-md bg-[#111827] px-2 py-0.5 text-[0.7rem] font-bold text-white">{{ $ticket->ticket_code }}</span>
                                            <span class="rounded-full px-2.5 py-0.5 text-[0.7rem] font-bold {{ $ticket->status === 'resolved' ? 'bg-emerald-100 text-emerald-900' : ($ticket->status === 'rejected' ? 'bg-red-100 text-red-900' : 'bg-[#E6F4EC] text-[#005A30]') }}">
                                                {{ $ticket->status_label }}
                                            </span>
                                        </div>
                                        <h2 class="mt-1.5 truncate text-[0.95rem] font-bold text-[#111827]">{{ $ticket->office_name }} · {{ $ticket->city }}</h2>
                                        <p class="text-[0.74rem] text-[#6B7280]">{{ $isOwnerOrStaff ? $ticket->reporter_name : $ticket->masked_reporter_name }} · {{ $ticket->created_at->translatedFormat('d M Y, H:i') }} WIB</p>
                                    </div>

                                    <div class="flex items-center justify-between gap-3 sm:justify-end">
                                        <span class="font-mono-num text-[0.82rem] font-bold text-red-700">+Rp {{ number_format($ticket->pungli_delta, 0, ',', '.') }}</span>
                                        <span class="inline-flex items-center gap-1 rounded-lg border border-black/10 bg-[#F3F2F1] px-2.5 py-1 text-[0.72rem] font-semibold text-[#111827]">
                                            <span x-text="open ? 'Tutup' : 'Detail'"></span>
                                            <i data-lucide="chevron-down" class="h-3.5 w-3.5 transition-transform duration-200" :class="open ? 'rotate-180' : ''"></i>
                                        </span>
                                    </div>
                                </button>

                                <div class="grid grid-cols-5 gap-1 px-4 pb-3 sm:px-5">
                                    @foreach ($steps as $num => $lbl)
                                        <div class="h-1 rounded-full {{ $ticket->status === 'rejected' ? 'bg-red-200' : ($num <= $currStep ? 'bg-[#111827]' : 'bg-[#F3F2F1]') }}" title="{{ $lbl }}"></div>
                                    @endforeach
                                </div>

                                <div x-show="open" x-cloak x-transition.opacity.duration.200ms class="border-t border-black/[0.06] bg-[#F3F2F1]/70 p-4 sm:p-5 space-y-3.5">
                                    <div class="grid grid-cols-5 gap-1 text-center text-[0.65rem] font-semibold">
                                        @foreach ($steps as $num => $lbl)
                                            <span class="truncate {{ $num <= $currStep ? 'text-[#111827]' : 'text-[#94A3B8]' }}">{{ $lbl }}</span>
                                        @endforeach
                                    </div>

                                    <div class="rounded-xl border border-black/[0.06] bg-white p-3.5 text-[0.8rem] text-[#111827]">
                                        <p class="text-[0.65rem] font-bold text-[#6B7280] uppercase">Kronologi</p>
                                        @if ($isOwnerOrStaff)
                                            <p class="mt-1">{{ $ticket->chronology }}</p>
                                            @if ($ticket->evidence_path)
                                                <a href="{{ route('ticket.evidence', $ticket) }}" target="_blank" rel="noopener noreferrer" class="mt-2 inline-flex items-center gap-1.5 rounded-lg border border-black/15 bg-[#F3F2F1] px-2.5 py-1 text-[0.72rem] font-semibold text-[#111827] hover:bg-[#E6F4EC] hover:text-[#005A30]">
                                                    <i data-lucide="image" class="h-3.5 w-3.5"></i>
                                                    Lihat Lampiran Bukti
                                                </a>
                                            @endif
                                        @else
                                            <p class="mt-1 text-[#6B7280] italic">Kronologi dan lampiran bukti disembunyikan demi privasi pelapor. Masuk sebagai pemilik tiket atau petugas untuk melihat rinciannya.</p>
                                        @endif
                                    </div>

                                    <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                                        <div class="rounded-xl border border-black/[0.06] bg-white p-3">
                                            <p class="text-[0.65rem] font-bold text-[#6B7280] uppercase">Catatan CS</p>
                                            <p class="mt-1 text-[0.78rem] text-[#111827]">{{ $ticket->cs_note ?: 'Menunggu verifikasi CS.' }}</p>
                                            @if ($ticket->target_agency_type)
                                                <span class="mt-1.5 inline-block rounded-md bg-[#F3F2F1] px-2 py-0.5 text-[0.68rem] font-bold text-[#111827]">→ {{ $ticket->agency_label }}</span>
                                            @endif
                                        </div>
                                        <div class="rounded-xl border border-black/[0.06] bg-white p-3">
                                            <p class="text-[0.65rem] font-bold text-emerald-700 uppercase">Tanggapan Instansi</p>
                                            <p class="mt-1 text-[0.78rem] text-[#111827]">{{ $ticket->agency_response ?: 'Menunggu tindak lanjut instansi.' }}</p>
                                        </div>
                                    </div>
                                </div>
                            </article>
                        @endforeach
                    </div>
                @endif
            </section>
        @else
            <!-- SUBMIT OFFICIAL PUNGLI REPORT TICKET -->
            <section class="grid grid-cols-1 items-start gap-6 lg:grid-cols-12">
                <div class="rounded-2xl border border-black/[0.06] bg-white p-5 shadow-2xs sm:p-6 lg:col-span-7">
                    <h2 class="text-[1.05rem] font-bold text-[#111827]">Buat Tiket Laporan Pungli Resmi</h2>
                    <form action="{{ route('portal.warga.ticket') }}" method="POST" enctype="multipart/form-data" class="mt-4 space-y-4">
                        @csrf
                        <div class="grid grid-cols-1 gap-3.5 sm:grid-cols-2">
                            <div>
                                <label class="block text-[0.78rem] font-semibold text-[#111827]">Nama Pelapor</label>
                                <input type="text" name="reporter_name" required value="{{ old('reporter_name', auth()->user()?->name) }}" placeholder="Nama Anda (atau Anonim)" class="mt-1 w-full rounded-xl border border-black/15 px-3 py-2 text-[0.85rem] focus:border-[#111827] focus:outline-none">
                            </div>
                            <div>
                                <label class="block text-[0.78rem] font-semibold text-[#111827]">Kontak / WhatsApp (opsional)</label>
                                <input type="text" name="reporter_contact" value="{{ old('reporter_contact') }}" placeholder="0812-xxxx-xxxx" class="mt-1 w-full rounded-xl border border-black/15 px-3 py-2 text-[0.85rem] focus:border-[#111827] focus:outline-none">
                            </div>
                        </div>

                        <div>
                            <label class="block text-[0.78rem] font-semibold text-[#111827]">Jenis Layanan Publik</label>
                            <select name="civic_service_id" required class="mt-1 w-full rounded-xl border border-black/15 bg-white px-3 py-2.5 text-[0.85rem] focus:border-[#111827] focus:outline-none">
                                @foreach ($services as $srv)
                                    <option value="{{ $srv->id }}">{{ $srv->short_name }} — Resmi {{ $srv->official_fee === 0 ? 'Rp 0' : 'Rp ' . number_format($srv->official_fee, 0, ',', '.') }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-[0.78rem] font-semibold text-[#111827]">Lokasi Instansi di Peta (opsional)</label>
                            <select name="public_office_id" x-model="selectedOfficeId" @change="onOfficeSelect()" class="mt-1 w-full rounded-xl border border-black/15 bg-white px-3 py-2.5 text-[0.85rem] focus:border-[#111827] focus:outline-none">
                                <option value="">-- Ketik nama kantor manual di bawah --</option>
                                @foreach ($offices as $off)
                                    <option value="{{ $off->id }}">{{ $off->city }} · {{ $off->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="grid grid-cols-1 gap-3.5 sm:grid-cols-2">
                            <div>
                                <label class="block text-[0.78rem] font-semibold text-[#111827]">Nama Kantor / Loket</label>
                                <input type="text" name="office_name" x-model="officeName" placeholder="Contoh: Polsek / Samsat" class="mt-1 w-full rounded-xl border border-black/15 px-3 py-2 text-[0.85rem] focus:border-[#111827] focus:outline-none">
                            </div>
                            <div>
                                <label class="block text-[0.78rem] font-semibold text-[#111827]">Kota / Kabupaten</label>
                                <input type="text" name="city" required x-model="city" placeholder="Semarang" class="mt-1 w-full rounded-xl border border-black/15 px-3 py-2 text-[0.85rem] focus:border-[#111827] focus:outline-none">
                            </div>
                        </div>

                        <div>
                            <label class="block text-[0.78rem] font-semibold text-[#111827]">Nominal yang Diminta di Loket (Rp)</label>
                            <input type="number" name="amount_asked" required min="0" value="{{ old('amount_asked') }}" placeholder="Contoh: 150000" class="font-mono-num mt-1 w-full rounded-xl border border-black/15 px-3 py-2.5 text-[0.95rem] font-bold focus:border-[#111827] focus:outline-none">
                        </div>

                        <div>
                            <label class="block text-[0.78rem] font-semibold text-[#111827]">Kronologi Kejadian</label>
                            <textarea name="chronology" required rows="3" minlength="10" placeholder="Jelaskan waktu kejadian, loket, dan biaya tidak resmi yang diminta..." class="mt-1 w-full rounded-xl border border-black/15 px-3 py-2 text-[0.85rem] focus:border-[#111827] focus:outline-none">{{ old('chronology') }}</textarea>
                        </div>

                        <div>
                            <label class="block text-[0.78rem] font-semibold text-[#111827]">Lampiran Bukti (Foto / PDF — opsional, maks 5 MB)</label>
                            <input type="file" name="evidence" accept=".jpg,.jpeg,.png,.webp,.pdf" class="mt-1 block w-full rounded-xl border border-black/15 bg-[#F3F2F1] px-3 py-2 text-[0.8rem] text-[#6B7280] file:mr-3 file:rounded-lg file:border-0 file:bg-[#111827] file:px-3 file:py-1.5 file:text-[0.75rem] file:font-semibold file:text-white">
                        </div>

                        <button type="submit" class="btn-lime w-full py-3 text-[0.875rem]">
                            Kirim Tiket Laporan Resmi
                            <i data-lucide="chevron-right" class="h-4 w-4"></i>
                        </button>
                    </form>
                </div>

                <aside class="space-y-4 lg:col-span-5">
                    <div class="rounded-2xl border border-black/[0.06] bg-white p-5 space-y-3">
                        <h3 class="text-[0.92rem] font-bold text-[#111827]">Alur Penanganan</h3>
                        <ol class="space-y-2.5 text-[0.78rem] text-[#6B7280]">
                            <li class="flex gap-2.5"><span class="font-mono-num flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-[#111827] text-[0.68rem] font-bold text-white">1</span><span><strong class="text-[#111827]">Tiket Terbit:</strong> Dapat kode unik pelacakan.</span></li>
                            <li class="flex gap-2.5"><span class="font-mono-num flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-[#111827] text-[0.68rem] font-bold text-white">2</span><span><strong class="text-[#111827]">Verifikasi CS:</strong> Cek bukti sebelum diteruskan & memperbarui Radar Peta.</span></li>
                            <li class="flex gap-2.5"><span class="font-mono-num flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-[#111827] text-[0.68rem] font-bold text-white">3</span><span><strong class="text-[#111827]">Tindak Lanjut:</strong> Tanggapan resmi Propam/Pemda/Ombudsman tampil di tiket.</span></li>
                        </ol>
                    </div>

                    <div class="rounded-2xl border border-black/[0.06] bg-white p-5">
                        <div class="flex items-center gap-2 text-[0.82rem] font-bold text-[#111827]">
                            <i data-lucide="shield-check" class="h-4 w-4 text-emerald-700"></i>
                            Identitas Pelapor Disamarkan
                        </div>
                        <p class="mt-1.5 text-[0.76rem] leading-relaxed text-[#6B7280]">
                            Pada pencarian kode publik, nama pelapor otomatis tampil sebagai <strong>B*** S*****</strong>.
                        </p>
                    </div>
                </aside>
            </section>
        @endif
    </div>
@endsection
