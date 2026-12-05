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
            @endphp

            <!-- OVERVIEW / RINGKASAN WARGA (DERMAYU-inspired Emerald Hero + Status Card + 6 Bento Tiles) -->
            <section class="space-y-4 sm:space-y-5">
                <!-- 1. EMERALD CITIZEN HERO CARD -->
                <div class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-[#005A30] via-[#00703C] to-[#065F46] p-5 text-white shadow-[0_18px_40px_-18px_rgba(0,90,48,0.55)] sm:p-7">
                    <!-- Subtle decorative vector watermark (pure SVG, crisp & ultra-light) -->
                    <svg class="pointer-events-none absolute -right-6 -bottom-6 h-44 w-44 text-white/[0.08] sm:h-52 sm:w-52" viewBox="0 0 120 120" fill="none" aria-hidden="true">
                        <path d="M60 12L102 28V62C102 86.5 83.8 103.8 60 110C36.2 103.8 18 86.5 18 62V28L60 12Z" stroke="currentColor" stroke-width="6"/>
                        <path d="M44 61L55 72L78 49" stroke="currentColor" stroke-width="6" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>

                    <div class="relative z-10 flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
                        <div class="max-w-xl">
                            <div class="inline-flex items-center gap-1.5 rounded-full bg-white/15 px-3 py-1 text-[0.72rem] font-semibold text-white/95 backdrop-blur-xs">
                                <i data-lucide="map-pin" class="h-3.5 w-3.5"></i>
                                <span>Semarang &amp; Sekitarnya · {{ auth()->check() ? 'Halo, ' . \Illuminate\Support\Str::words(auth()->user()->name, 1, '') : 'Mode Tamu' }}</span>
                            </div>

                            <h2 class="mt-3 text-[1.35rem] leading-[1.15] font-extrabold tracking-[-0.02em] sm:text-[1.75rem]">
                                SIAP KE LOKET, BEBAS PUNGLI!
                            </h2>
                            <p class="mt-1.5 text-[0.82rem] leading-relaxed text-white/85 sm:text-[0.88rem]">
                                Cek syarat resmi, pantau zona aman instansi, dan laporkan tarif tidak resmi dalam satu ketukan.
                            </p>

                            <div class="mt-4 flex flex-wrap items-center gap-2.5">
                                <a
                                    href="{{ route('portal.warga.maps') }}"
                                    class="inline-flex h-10 w-10 items-center justify-center rounded-full bg-white/15 text-white border border-white/25 transition-colors hover:bg-white/25"
                                    title="Buka Peta & Rute"
                                    aria-label="Buka Peta & Rute"
                                >
                                    <i data-lucide="navigation" class="h-4.5 w-4.5"></i>
                                </a>
                                <a
                                    href="{{ route('portal.warga', ['tab' => 'lapor']) }}"
                                    data-ai-guide="portal-lapor-btn"
                                    class="inline-flex items-center gap-2 rounded-full bg-white px-4 py-2 text-[0.82rem] font-bold text-[#005A30] shadow-sm transition-transform hover:-translate-y-0.5 active:scale-[0.98]"
                                >
                                    <i data-lucide="shield-alert" class="h-4 w-4"></i>
                                    Laporkan Pungli
                                </a>
                            </div>
                        </div>

                        <!-- Right Quick Summary Badge (Desktop) -->
                        <div class="hidden shrink-0 rounded-2xl border border-white/15 bg-white/10 px-5 py-4 backdrop-blur-xs lg:block">
                            <p class="text-[0.68rem] font-bold tracking-[0.06em] text-white/75 uppercase">Ringkasan Akun</p>
                            <p class="font-mono-num mt-1 text-[1.6rem] font-extrabold leading-none text-white">{{ $totalMyTickets }} Tiket</p>
                            <p class="mt-1 text-[0.74rem] text-white/85">{{ $inProcessCount }} diproses · {{ $resolvedCount }} selesai</p>
                        </div>
                    </div>
                </div>

                <!-- 2. STATUS LAYANAN & TRANSPARANSI CARD -->
                <div class="rounded-3xl border border-black/[0.08] bg-white p-4 shadow-2xs sm:p-5">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <h3 class="text-[0.95rem] font-bold text-[#111827] sm:text-[1.02rem]">Status Layanan &amp; Laporan</h3>
                        <span class="rounded-full bg-[#E6F4EC] px-3 py-1 text-[0.68rem] font-bold tracking-[0.03em] text-[#005A30] uppercase">
                            TERTIB · AMAN
                        </span>
                    </div>

                    <div class="mt-3.5 grid grid-cols-3 gap-2.5 sm:gap-3">
                        <div class="rounded-2xl bg-[#F4F5F7] px-3 py-3 text-center sm:text-left">
                            <p class="text-[0.66rem] font-semibold text-[#6B7280] uppercase">Tiket Saya</p>
                            <p class="font-mono-num mt-0.5 text-[1.35rem] font-extrabold text-[#111827]">{{ $totalMyTickets }}</p>
                        </div>
                        <div class="rounded-2xl bg-amber-50/80 px-3 py-3 text-center sm:text-left">
                            <p class="text-[0.66rem] font-semibold text-amber-800 uppercase">Diproses</p>
                            <p class="font-mono-num mt-0.5 text-[1.35rem] font-extrabold text-amber-700">{{ $inProcessCount }}</p>
                        </div>
                        <div class="rounded-2xl bg-[#E6F4EC] px-3 py-3 text-center sm:text-left">
                            <p class="text-[0.66rem] font-semibold text-[#005A30] uppercase">Selesai</p>
                            <p class="font-mono-num mt-0.5 text-[1.35rem] font-extrabold text-[#005A30]">{{ $resolvedCount }}</p>
                        </div>
                    </div>

                    <a
                        href="{{ route('portal.warga', ['tab' => 'tiket']) }}"
                        data-ai-guide="portal-pantau-tiket"
                        class="mt-3.5 flex w-full items-center justify-center gap-2 rounded-2xl bg-[#00703C] py-2.5 text-[0.84rem] font-bold text-white transition-colors hover:bg-[#005A30]"
                    >
                        <i data-lucide="ticket" class="h-4 w-4"></i>
                        Pantau Tiket Laporan
                    </a>
                </div>

                <!-- 3. LAYANAN SIAP PAKAI (6 Balanced Tiles: 3x2 Mobile, 6x1 Desktop!) -->
                <div>
                    <div class="mb-3 flex items-center justify-between">
                        <h3 class="text-[0.95rem] font-bold text-[#111827]">Layanan Siap Pakai</h3>
                        <a href="{{ route('portal.warga.diagnose') }}" class="text-[0.76rem] font-bold text-[#005A30] hover:underline">
                            Cek Syarat →
                        </a>
                    </div>
                    <div data-ai-guide="portal-services-grid" class="grid grid-cols-3 gap-2.5 sm:grid-cols-6 sm:gap-3">
                        <a href="{{ route('portal.warga.dompet') }}" class="card-spring group flex flex-col items-start justify-between gap-3 rounded-2xl border border-black/[0.07] bg-white p-3.5 shadow-2xs">
                            <x-bento-icon name="wallet" size="md" />
                            <span class="text-[0.76rem] font-bold leading-tight text-[#111827]">Dompet Ajaib</span>
                        </a>
                        <a href="{{ route('portal.warga.maps') }}" class="card-spring group flex flex-col items-start justify-between gap-3 rounded-2xl border border-black/[0.07] bg-white p-3.5 shadow-2xs">
                            <x-bento-icon name="map-pin" size="md" />
                            <span class="text-[0.76rem] font-bold leading-tight text-[#111827]">Peta &amp; Rute</span>
                        </a>
                        <a href="{{ route('portal.warga.diagnose') }}" class="card-spring group flex flex-col items-start justify-between gap-3 rounded-2xl border border-black/[0.07] bg-white p-3.5 shadow-2xs">
                            <x-bento-icon name="compass" size="md" />
                            <span class="text-[0.76rem] font-bold leading-tight text-[#111827]">Diagnosa</span>
                        </a>
                        <a href="{{ route('portal.warga.inspector') }}" class="card-spring group flex flex-col items-start justify-between gap-3 rounded-2xl border border-black/[0.07] bg-white p-3.5 shadow-2xs">
                            <x-bento-icon name="scan-eye" size="md" />
                            <span class="text-[0.76rem] font-bold leading-tight text-[#111827]">Cek Berkas</span>
                        </a>
                        <a href="{{ route('portal.warga.studio') }}" class="card-spring group flex flex-col items-start justify-between gap-3 rounded-2xl border border-black/[0.07] bg-white p-3.5 shadow-2xs">
                            <x-bento-icon name="file-text" size="md" />
                            <span class="text-[0.76rem] font-bold leading-tight text-[#111827]">Surat A4</span>
                        </a>
                        <a href="{{ route('portal.warga.radar') }}" class="card-spring group flex flex-col items-start justify-between gap-3 rounded-2xl border border-red-100 bg-white p-3.5 shadow-2xs">
                            <x-bento-icon name="shield-alert" size="md" />
                            <span class="text-[0.76rem] font-bold leading-tight text-[#111827]">Radar Pungli</span>
                        </a>
                    </div>
                </div>

                <!-- 4. LATEST TICKET SNAPSHOT -->
                <div class="rounded-3xl border border-black/[0.07] bg-white p-4 shadow-2xs sm:p-5">
                    <div class="flex items-center justify-between gap-2">
                        <h3 class="text-[0.95rem] font-bold text-[#111827]">Tiket Terbaru Anda</h3>
                        <a href="{{ route('portal.warga', ['tab' => 'tiket']) }}" class="text-[0.78rem] font-semibold text-[#005A30] hover:underline">
                            Lacak semua →
                        </a>
                    </div>
                    <ul class="mt-3.5 divide-y divide-black/[0.06]">
                        @forelse ($displayTickets->take(3) as $t)
                            <li class="flex items-center justify-between gap-3 py-3 first:pt-0 last:pb-0">
                                <div class="min-w-0">
                                    <div class="flex flex-wrap items-center gap-1.5">
                                        <span class="font-mono-num text-[0.72rem] font-bold text-[#111827]">{{ $t->ticket_code }}</span>
                                        <span class="rounded-full px-2 py-0.5 text-[0.64rem] font-bold {{ $t->status === 'resolved' ? 'bg-emerald-100 text-emerald-900' : 'bg-[#E6F4EC] text-[#005A30]' }}">{{ $t->status_label }}</span>
                                    </div>
                                    <p class="mt-0.5 truncate text-[0.78rem] text-[#6B7280]">{{ $t->office_name }} · {{ $t->city }}</p>
                                </div>
                                <span class="font-mono-num shrink-0 text-[0.8rem] font-bold text-red-700">+Rp {{ number_format($t->pungli_delta, 0, ',', '.') }}</span>
                            </li>
                        @empty
                            <li class="py-5 text-center text-[0.82rem] text-[#6B7280]">
                                Belum ada tiket laporan. <a href="{{ route('portal.warga', ['tab' => 'lapor']) }}" class="font-bold text-[#005A30] underline">Buat laporan baru</a>.
                            </li>
                        @endforelse
                    </ul>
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
