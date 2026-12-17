@extends('layouts.admin')

@section('title', 'Tiket Laporan Admin - SAKPINTU')

@section('content')
    <div
        x-data="{
            ticketFilter: @js(request('status', 'all')),
            ticketQuery: @js(request('kode', ''))
        }"
        class="space-y-4"
    >
        <!-- Filter & Search Bar -->
        <div class="flex flex-col gap-3 rounded-2xl border border-black/[0.06] bg-white p-3.5 shadow-2xs sm:flex-row sm:items-center sm:justify-between">
            <div class="flex flex-wrap items-center gap-1.5">
                <button
                    type="button"
                    @click="ticketFilter = 'all'"
                    :class="ticketFilter === 'all' ? 'bg-[#0F4C3A] text-white border-[#0F4C3A]' : 'bg-[#F6F7F5] text-[#4B5563] border-black/[0.08] hover:text-[#111827]'"
                    class="rounded-full border px-3 py-1.5 text-[0.74rem] font-bold transition-colors"
                >
                    Semua ({{ $stats['total_tickets'] }})
                </button>
                <button
                    type="button"
                    @click="ticketFilter = 'pending'"
                    :class="ticketFilter === 'pending' ? 'bg-amber-700 text-white border-amber-700' : 'bg-[#F6F7F5] text-[#4B5563] border-black/[0.08] hover:text-[#111827]'"
                    class="rounded-full border px-3 py-1.5 text-[0.74rem] font-bold transition-colors"
                >
                    Menunggu Verifikasi ({{ $stats['pending_cs'] }})
                </button>
                <button
                    type="button"
                    @click="ticketFilter = 'forwarded'"
                    :class="ticketFilter === 'forwarded' ? 'bg-sky-700 text-white border-sky-700' : 'bg-[#F6F7F5] text-[#4B5563] border-black/[0.08] hover:text-[#111827]'"
                    class="rounded-full border px-3 py-1.5 text-[0.74rem] font-bold transition-colors"
                >
                    Diteruskan ({{ $stats['in_agency'] }})
                </button>
                <button
                    type="button"
                    @click="ticketFilter = 'resolved'"
                    :class="ticketFilter === 'resolved' ? 'bg-[#0F4C3A] text-white border-[#0F4C3A]' : 'bg-[#F6F7F5] text-[#4B5563] border-black/[0.08] hover:text-[#111827]'"
                    class="rounded-full border px-3 py-1.5 text-[0.74rem] font-bold transition-colors"
                >
                    Selesai ({{ $stats['resolved'] }})
                </button>
            </div>

            <div class="flex items-center gap-2 rounded-xl border border-black/12 bg-[#F6F7F5] px-3 py-1.5 sm:w-72">
                <i data-lucide="search" class="h-4 w-4 shrink-0 text-[#9CA3AF]"></i>
                <input
                    type="search"
                    x-model="ticketQuery"
                    placeholder="Cari kode tiket, instansi, pelapor..."
                    class="w-full border-0 bg-transparent text-[0.8rem] text-[#111827] placeholder:text-[#9CA3AF] focus:outline-none"
                >
            </div>
        </div>

        @forelse ($prioritizedTickets as $tIdx => $ticket)
            @php
                $ticketOfficeLabel = ($ticket->city && ! str_contains(mb_strtolower($ticket->office_name), mb_strtolower($ticket->city)))
                    ? $ticket->office_name . ' · ' . $ticket->city
                    : $ticket->office_name;
                $ticketFilterKey = match ($ticket->status) {
                    'submitted' => 'pending',
                    'verified_cs', 'assigned_agency', 'in_progress' => 'forwarded',
                    'resolved' => 'resolved',
                    default => 'other',
                };
                $tHoursElapsed = $ticket->created_at ? (int) $ticket->created_at->diffInHours(now()) : 0;
                $tHoursLeft = max(0, 24 - $tHoursElapsed);
                $searchHaystack = mb_strtolower(implode(' ', [
                    $ticket->ticket_code,
                    $ticketOfficeLabel,
                    $ticket->reporter_name,
                    $ticket->service?->short_name ?? '',
                ]));
                $shouldAutoOpen = request('kode') ? strcasecmp(request('kode'), $ticket->ticket_code) === 0 : $tIdx === 0;
            @endphp
            <article
                x-data="{ open: {{ $shouldAutoOpen ? 'true' : 'false' }} }"
                x-show="(ticketFilter === 'all' || ticketFilter === '{{ $ticketFilterKey }}') && (ticketQuery.trim() === '' || @js($searchHaystack).includes(ticketQuery.trim().toLowerCase()))"
                class="card-spring overflow-hidden rounded-2xl border border-black/[0.06] bg-white shadow-2xs"
            >
                <button
                    type="button"
                    @click="open = !open"
                    class="flex w-full flex-col justify-between gap-2.5 px-4 py-3.5 text-left transition-colors hover:bg-[#F3F2F1] sm:flex-row sm:items-center sm:px-5"
                >
                    <div class="min-w-0">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="font-mono-num rounded-md bg-[#111827] px-2 py-0.5 text-[0.7rem] font-bold text-white">#{{ $ticket->ticket_code }}</span>
                            <span class="rounded-full px-2.5 py-0.5 text-[0.7rem] font-bold {{ $ticket->status === 'resolved' ? 'bg-emerald-100 text-emerald-900' : ($ticket->status === 'submitted' ? 'bg-amber-100 text-amber-900' : 'bg-sky-100 text-sky-900') }}">
                                {{ $ticket->status_label }}
                            </span>
                            @if ($ticket->status === 'submitted')
                                <span class="font-mono-num rounded-md border px-1.5 py-0.5 text-[0.65rem] font-semibold {{ $tHoursLeft > 0 ? 'border-amber-200 bg-amber-50 text-amber-800' : 'border-red-200 bg-red-50 text-red-700' }}">
                                    {{ $tHoursLeft > 0 ? 'SLA ' . $tHoursLeft . 'j tersisa' : 'Lewat SLA 24j' }}
                                </span>
                            @endif
                            @if ($ticket->target_agency_type)
                                <span class="text-[0.72rem] font-semibold text-[#6B7280]">→ {{ $ticket->agency_label }}</span>
                            @endif
                        </div>
                        <h2 class="mt-1 truncate text-[0.95rem] font-bold text-[#111827]">{{ $ticketOfficeLabel }}</h2>
                        <p class="text-[0.74rem] text-[#6B7280]">
                            Pelapor (Internal): <strong class="text-[#374151]">{{ $ticket->reporter_name }}</strong>
                            <span class="text-[#9CA3AF]">({{ $ticket->masked_reporter_name }} di publik)</span>
                            · {{ $ticket->service?->short_name ?? 'Layanan Publik' }}
                        </p>
                    </div>

                    <div class="flex items-center justify-between gap-3 sm:justify-end">
                        <span class="font-mono-num text-[0.88rem] font-bold {{ $ticket->pungli_delta > 0 ? 'text-red-700' : 'text-[#0F4C3A]' }}">
                            {{ $ticket->pungli_delta > 0 ? '+Rp ' . number_format($ticket->pungli_delta, 0, ',', '.') : 'Rp 0' }}
                        </span>
                        <span class="inline-flex items-center gap-1 rounded-lg border border-black/10 bg-[#F3F2F1] px-2.5 py-1 text-[0.72rem] font-semibold text-[#111827]">
                            <span x-text="open ? 'Tutup' : '{{ $ticket->status === 'submitted' ? 'Proses' : 'Detail' }}'"></span>
                            <i data-lucide="chevron-down" class="h-3.5 w-3.5 transition-transform duration-200" :class="open ? 'rotate-180' : ''"></i>
                        </span>
                    </div>
                </button>

                <div x-show="open" x-cloak x-transition.opacity.duration.200ms class="grid grid-cols-1 items-start gap-5 border-t border-black/[0.06] bg-[#F3F2F1]/60 p-4 sm:p-5 lg:grid-cols-12">
                    <div class="space-y-3 lg:col-span-6">
                        <!-- Tariff Comparison Strip -->
                        <div class="grid grid-cols-3 gap-2.5 rounded-xl border border-black/[0.06] bg-white p-3.5">
                            <div>
                                <p class="text-[0.65rem] font-bold tracking-wider text-[#6B7280] uppercase">Tarif Resmi</p>
                                <p class="font-mono-num mt-0.5 text-[0.9rem] font-bold text-[#0F4C3A]">Rp {{ number_format($ticket->official_fee, 0, ',', '.') }}</p>
                            </div>
                            <div>
                                <p class="text-[0.65rem] font-bold tracking-wider text-[#6B7280] uppercase">Diminta</p>
                                <p class="font-mono-num mt-0.5 text-[0.9rem] font-bold text-[#111827]">Rp {{ number_format($ticket->amount_asked, 0, ',', '.') }}</p>
                            </div>
                            <div>
                                <p class="text-[0.65rem] font-bold tracking-wider text-[#6B7280] uppercase">Selisih Pungli</p>
                                <p class="font-mono-num mt-0.5 text-[0.9rem] font-extrabold {{ $ticket->pungli_delta > 0 ? 'text-[#D4351C]' : 'text-[#0F4C3A]' }}">
                                    {{ $ticket->pungli_delta > 0 ? '+Rp ' . number_format($ticket->pungli_delta, 0, ',', '.') : 'Rp 0' }}
                                </p>
                            </div>
                        </div>

                        <div class="rounded-xl border border-black/[0.06] bg-white p-3.5 text-[0.82rem] text-[#111827]">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <p class="text-[0.68rem] font-bold text-[#6B7280] uppercase">Kronologi Warga</p>
                                @if ($ticket->created_at)
                                    <span class="font-mono-num text-[0.68rem] text-[#6B7280]">
                                        Masuk: {{ $ticket->created_at->translatedFormat('d M Y · H:i') }} WIB
                                    </span>
                                @endif
                            </div>
                            <p class="mt-1.5 leading-relaxed">{{ $ticket->chronology }}</p>

                            <div class="mt-3 border-t border-black/[0.05] pt-2.5">
                                @if ($ticket->evidence_path)
                                    <a href="{{ route('ticket.evidence', $ticket) }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1.5 rounded-lg border border-[#007E44]/20 bg-[#EDF7F2] px-3 py-1.5 text-[0.74rem] font-semibold text-[#006636] hover:bg-[#D9ECE3]">
                                        <i data-lucide="image" class="h-3.5 w-3.5"></i>
                                        Lihat Bukti Lampiran
                                    </a>
                                @else
                                    <p class="inline-flex items-center gap-1.5 text-[0.74rem] text-[#6B7280] italic">
                                        <i data-lucide="file-text" class="h-3.5 w-3.5 text-[#9CA3AF]"></i>
                                        Tidak ada lampiran bukti diunggah oleh pelapor.
                                    </p>
                                @endif
                            </div>
                        </div>

                        @if ($ticket->cs_note)
                            <div class="rounded-xl border border-black/[0.06] bg-white p-3 text-[0.8rem]">
                                <p class="text-[0.68rem] font-bold text-[#6B7280] uppercase">Catatan Verifikasi CS</p>
                                <p class="mt-0.5 text-[#111827]">{{ $ticket->cs_note }}</p>
                            </div>
                        @endif

                        @if ($ticket->agency_response)
                            <div class="rounded-xl border border-emerald-200 bg-emerald-50/70 p-3 text-[0.8rem]">
                                <p class="text-[0.68rem] font-bold text-emerald-800 uppercase">Tanggapan Resmi Instansi</p>
                                <p class="mt-0.5 text-emerald-950">{{ $ticket->agency_response }}</p>
                            </div>
                        @endif
                    </div>

                    <div class="space-y-3.5 lg:col-span-6">
                        @if (($user->isCs() || $user->isSuperAdmin()) && in_array($ticket->status, ['submitted', 'verified_cs', 'assigned_agency'], true))
                            <form
                                action="{{ route('admin.ticket.verify', $ticket) }}"
                                method="POST"
                                x-data="{ csAction: 'assign' }"
                                class="space-y-3 rounded-xl border border-black/[0.08] bg-white p-4"
                            >
                                @csrf
                                <p class="text-[0.72rem] font-bold text-[#111827] uppercase">Aksi CS: Verifikasi &amp; Teruskan</p>
                                <div class="grid grid-cols-1 gap-2.5 sm:grid-cols-2">
                                    <div>
                                        <label class="mb-1 block text-[0.7rem] font-semibold text-[#6B7280]">Tindakan / Status</label>
                                        <select name="action" x-model="csAction" class="w-full rounded-xl border border-black/15 bg-[#F3F2F1] px-3 py-2 text-[0.8rem] font-semibold">
                                            <option value="assign">Verifikasi &amp; Teruskan</option>
                                            <option value="reject">Tolak / Data Kurang</option>
                                        </select>
                                    </div>
                                    <div x-show="csAction === 'assign'">
                                        <label class="mb-1 block text-[0.7rem] font-semibold text-[#6B7280]">Instansi Tujuan</label>
                                        <select name="target_agency_type" :disabled="csAction !== 'assign'" class="w-full rounded-xl border border-black/15 bg-[#F3F2F1] px-3 py-2 text-[0.8rem] font-semibold disabled:opacity-50">
                                            <option value="polisi" @selected($ticket->target_agency_type === 'polisi')>Kepolisian / Propam</option>
                                            <option value="pemda" @selected($ticket->target_agency_type === 'pemda')>Pemda / Disdukcapil</option>
                                            <option value="imigrasi" @selected($ticket->target_agency_type === 'imigrasi')>Ditjen Imigrasi</option>
                                            <option value="ombudsman" @selected($ticket->target_agency_type === 'ombudsman')>Ombudsman RI</option>
                                        </select>
                                    </div>
                                </div>
                                <div>
                                    <label class="mb-1 block text-[0.7rem] font-semibold text-[#6B7280]">Catatan Verifikasi CS</label>
                                    <textarea name="cs_note" required rows="2" placeholder="Catatan verifikasi CS..." class="w-full rounded-xl border border-black/15 bg-[#F3F2F1] px-3 py-2 text-[0.8rem]">{{ $ticket->cs_note }}</textarea>
                                </div>
                                <button type="submit" class="btn-gov px-4 py-2 text-[0.8rem]">Simpan Verifikasi &amp; Teruskan</button>
                            </form>
                        @endif

                        @if (($user->isAgency() || $user->isSuperAdmin()) && $ticket->status !== 'rejected')
                            <form action="{{ route('admin.ticket.respond', $ticket) }}" method="POST" class="space-y-3 rounded-xl border border-black/[0.08] bg-white p-4">
                                @csrf
                                <p class="text-[0.72rem] font-bold text-emerald-800 uppercase">Aksi Instansi: Tindak Lanjut Resmi</p>
                                <div>
                                    <label class="mb-1 block text-[0.7rem] font-semibold text-[#6B7280]">Status Penanganan</label>
                                    <select name="status" class="w-full rounded-xl border border-black/15 bg-[#F3F2F1] px-3 py-2 text-[0.8rem] font-semibold">
                                        <option value="in_progress" @selected($ticket->status === 'in_progress')>Sedang Ditindaklanjuti</option>
                                        <option value="resolved" @selected($ticket->status === 'resolved')>Selesai Ditangani</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="mb-1 block text-[0.7rem] font-semibold text-[#6B7280]">Tanggapan Resmi</label>
                                    <textarea name="agency_response" required rows="2" placeholder="Tulis hasil tindak lanjut resmi..." class="w-full rounded-xl border border-black/15 bg-[#F3F2F1] px-3 py-2 text-[0.8rem]">{{ $ticket->agency_response }}</textarea>
                                </div>
                                <button type="submit" class="btn-gov w-full py-2 text-[0.8rem] font-semibold">Kirim Tanggapan Resmi</button>
                            </form>
                        @endif
                    </div>
                </div>
            </article>
        @empty
            <div class="rounded-2xl border border-black/[0.06] bg-white p-8 text-center text-[0.85rem] text-[#6B7280]">
                Belum ada tiket laporan untuk role Anda saat ini.
            </div>
        @endforelse
    </div>
@endsection
