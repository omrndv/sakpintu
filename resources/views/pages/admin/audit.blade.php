@extends('layouts.admin')

@section('title', 'Log Audit & Aktivitas - SAKPINTU')

@section('content')
    <section class="space-y-5">
        <!-- 1. Consistent KPI Strip -->
        <div class="grid grid-cols-1 gap-3 sm:grid-cols-3">
            <div class="rounded-2xl border border-black/[0.06] bg-white p-4 shadow-2xs">
                <div class="flex items-center justify-between">
                    <span class="text-[0.68rem] font-bold tracking-wider text-[#6B7280] uppercase">Total Jejak Audit</span>
                    <span class="flex h-8 w-8 items-center justify-center rounded-xl bg-[#EDF7F2] text-[#0B5338]">
                        <i data-lucide="shield-check" class="h-4 w-4"></i>
                    </span>
                </div>
                <p class="font-mono-num mt-2 text-[1.5rem] leading-none font-extrabold text-[#111827]">{{ $totalLogsCount }}</p>
                <p class="mt-1 text-[0.7rem] text-[#6B7280]">Terekam permanen di database</p>
            </div>

            <div class="rounded-2xl border border-amber-200/80 bg-amber-50/40 p-4 shadow-2xs">
                <div class="flex items-center justify-between">
                    <span class="text-[0.68rem] font-bold tracking-wider text-amber-800 uppercase">Override Skor Radar</span>
                    <span class="flex h-8 w-8 items-center justify-center rounded-xl bg-amber-100 text-amber-800">
                        <i data-lucide="map-pinned" class="h-4 w-4"></i>
                    </span>
                </div>
                <p class="font-mono-num mt-2 text-[1.5rem] leading-none font-extrabold text-amber-900">{{ $radarOverridesCount }}</p>
                <p class="mt-1 text-[0.7rem] text-amber-800/80">Wajib menyertakan alasan</p>
            </div>

            <div class="rounded-2xl border border-[#DCE6DF] bg-[#F4F8F5] p-4 shadow-2xs">
                <div class="flex items-center justify-between">
                    <span class="text-[0.68rem] font-bold tracking-wider text-[#0B5338] uppercase">Aktivitas Hari Ini</span>
                    <span class="flex h-8 w-8 items-center justify-center rounded-xl bg-[#E6F4EC] text-[#0B5338]">
                        <i data-lucide="activity" class="h-4 w-4"></i>
                    </span>
                </div>
                <p class="font-mono-num mt-2 text-[1.5rem] leading-none font-extrabold text-[#0B5338]">{{ $todayLogsCount }}</p>
                <p class="mt-1 text-[0.7rem] text-[#505A5F]">Periode {{ now()->translatedFormat('d M Y') }}</p>
            </div>
        </div>

        <!-- 2. Consistent Search, Filter & CSV Export Bar -->
        <form method="GET" action="{{ route('admin.audit') }}" class="flex flex-col gap-2.5 rounded-2xl border border-black/[0.06] bg-white p-3.5 shadow-2xs lg:flex-row lg:items-center lg:justify-between">
            <div class="flex flex-1 flex-col gap-2 sm:flex-row">
                <div class="flex flex-1 items-center gap-2 rounded-xl border border-black/12 bg-[#FAFAF7] px-3 py-2 focus-within:border-[#0B5338] focus-within:bg-white">
                    <i data-lucide="search" class="h-4 w-4 shrink-0 text-[#9CA3AF]"></i>
                    <input
                        type="search"
                        name="q"
                        value="{{ $search }}"
                        placeholder="Cari nama admin, instansi target, atau alasan..."
                        class="w-full border-0 bg-transparent text-[16px] text-[#111827] focus:outline-none sm:text-[0.8rem]"
                    >
                </div>

                <select name="aksi" onchange="this.form.submit()" class="admin-select rounded-xl border border-black/12 bg-white px-3 py-2 text-[16px] font-semibold text-[#111827] sm:text-[0.8rem]">
                    <option value="all" @selected($actionFilter === 'all')>Semua Jenis Aktivitas</option>
                    <option value="radar.override" @selected($actionFilter === 'radar.override')>Override Skor Radar</option>
                    <option value="office.create" @selected($actionFilter === 'office.create')>Tambah Instansi</option>
                    <option value="office.update" @selected($actionFilter === 'office.update')>Edit Profil Instansi</option>
                    <option value="moderation.report" @selected($actionFilter === 'moderation.report')>Moderasi Laporan</option>
                    <option value="moderation.suggestion" @selected($actionFilter === 'moderation.suggestion')>Moderasi Usulan</option>
                    <option value="service.update" @selected($actionFilter === 'service.update')>Update Tarif &amp; Syarat</option>
                    <option value="role.update" @selected($actionFilter === 'role.update')>Perubahan Role Akun</option>
                    <option value="ticket.verify" @selected($actionFilter === 'ticket.verify')>Verifikasi Tiket CS</option>
                    <option value="settings.update" @selected($actionFilter === 'settings.update')>Pengaturan Sistem</option>
                </select>
            </div>

            <div class="flex items-center gap-2">
                <button type="submit" class="btn-gov min-h-[38px] px-4 py-1.5 text-[0.76rem] font-bold">Terapkan</button>
                <a href="{{ route('admin.export', 'audit') }}" class="inline-flex min-h-[38px] items-center gap-1.5 rounded-xl border border-black/12 bg-[#FAFAF7] px-3.5 py-1.5 text-[0.76rem] font-bold text-[#111827] transition-colors hover:border-[#0B5338]/30 hover:bg-[#EDF7F2] hover:text-[#0B5338]">
                    <i data-lucide="download" class="h-3.5 w-3.5"></i>
                    <span>Ekspor CSV</span>
                </a>
            </div>
        </form>

        <!-- 3. Rich Audit Timeline with Visual Diff Pills -->
        <div class="overflow-hidden rounded-2xl border border-black/[0.06] bg-white shadow-2xs">
            <div class="divide-y divide-black/[0.05]">
                @forelse ($logs as $log)
                    @php
                        $iconName = match ($log->action) {
                            'radar.override', 'office.create', 'office.update' => 'map-pin',
                            'role.update' => 'users',
                            'ticket.verify', 'ticket.respond' => 'ticket',
                            'moderation.report', 'moderation.suggestion' => 'inbox',
                            'service.update' => 'banknote',
                            'settings.update' => 'settings',
                            default => 'shield-check',
                        };
                        $iconTone = match ($log->action) {
                            'radar.override' => 'bg-amber-100 text-amber-800',
                            'role.update' => 'bg-purple-100 text-purple-800',
                            'settings.update' => 'bg-sky-100 text-sky-800',
                            default => 'bg-[#EDF7F2] text-[#0B5338]',
                        };
                    @endphp
                    <div class="flex items-start gap-3.5 p-4 transition-colors hover:bg-[#FAFAF7] sm:p-5">
                        <span class="mt-0.5 flex h-9 w-9 shrink-0 items-center justify-center rounded-xl {{ $iconTone }}">
                            <i data-lucide="{{ $iconName }}" class="h-4 w-4"></i>
                        </span>

                        <div class="min-w-0 flex-1">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="rounded-full px-2.5 py-0.5 text-[0.66rem] font-bold {{ $iconTone }}">{{ $log->action_label }}</span>
                                    <span class="text-[0.82rem] font-extrabold text-[#111827]">{{ $log->actor_name }}</span>
                                    <span class="text-[0.72rem] text-[#6B7280]">({{ $log->actor_role }})</span>
                                </div>
                                <span class="font-mono-num text-[0.7rem] text-[#9CA3AF]">
                                    {{ $log->created_at?->translatedFormat('d M Y · H:i:s') }} WIB
                                    @if ($log->ip_address) &middot; {{ $log->ip_address }} @endif
                                </span>
                            </div>

                            <p class="mt-1.5 text-[0.84rem] font-semibold text-[#111827]">{{ $log->summary }}</p>

                            <!-- Visual Old -> New Diff Pills -->
                            @if (is_array($log->old_values) && is_array($log->new_values))
                                <div class="mt-2 flex flex-wrap gap-1.5">
                                    @foreach ($log->new_values as $k => $newVal)
                                        @php
                                            $oldVal = $log->old_values[$k] ?? null;
                                            if ($oldVal === $newVal) continue;
                                            $fmt = fn ($v) => is_bool($v) ? ($v ? 'ON' : 'OFF') : (is_scalar($v) ? (string) $v : json_encode($v));
                                        @endphp
                                        <span class="font-mono-num inline-flex items-center gap-1.5 rounded-lg border border-black/[0.06] bg-[#FAFAF7] px-2.5 py-1 text-[0.7rem]">
                                            <span class="font-bold text-[#6B7280]">{{ $k }}:</span>
                                            @if ($oldVal !== null)
                                                <span class="text-red-700 line-through">{{ $fmt($oldVal) }}</span>
                                                <span class="text-[#9CA3AF]">&rarr;</span>
                                            @endif
                                            <span class="font-bold text-[#0B5338]">{{ $fmt($newVal) }}</span>
                                        </span>
                                    @endforeach
                                </div>
                            @endif

                            @if ($log->reason)
                                <div class="mt-2.5 rounded-xl border border-amber-200/80 bg-amber-50/60 px-3.5 py-2 text-[0.76rem] text-amber-950">
                                    <strong>Alasan tercatat:</strong> {{ $log->reason }}
                                </div>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="p-12 text-center">
                        <span class="mx-auto flex h-12 w-12 items-center justify-center rounded-2xl bg-[#EDF7F2] text-[#0B5338]">
                            <i data-lucide="shield-check" class="h-6 w-6"></i>
                        </span>
                        <p class="mt-3 text-[0.92rem] font-bold text-[#111827]">Belum ada jejak audit tercatat</p>
                        <p class="mt-1 text-[0.78rem] text-[#6B7280]">Setiap override skor radar, moderasi, perubahan role, tarif, dan pengaturan akan terekam otomatis di sini.</p>
                    </div>
                @endforelse
            </div>

            @if ($logs->hasPages())
                <div class="border-t border-black/[0.06] px-4 py-3">
                    {{ $logs->links() }}
                </div>
            @endif
        </div>
    </section>
@endsection
