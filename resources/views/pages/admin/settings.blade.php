@extends('layouts.admin')

@section('title', 'Pengaturan & Kesehatan Sistem - SAKPINTU')

@section('content')
    <div class="grid grid-cols-1 gap-5 xl:grid-cols-12">
        <!-- LEFT (7 cols): Full Categorized Settings with iOS/SaaS On-Off Toggle Switches -->
        <div class="space-y-5 xl:col-span-7">
            <form action="{{ route('admin.settings.update') }}" method="POST" class="space-y-5">
                @csrf

                <!-- Card 1: Operasional & Layanan Publik -->
                <section class="overflow-hidden rounded-2xl border border-black/[0.06] bg-white shadow-2xs">
                    <div class="flex items-center gap-3 border-b border-black/[0.06] bg-[#FAFAF7] px-5 py-3.5">
                        <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-[#EDF7F2] text-[#0B5338]">
                            <i data-lucide="settings" class="h-4.5 w-4.5"></i>
                        </span>
                        <div>
                            <h2 class="text-[0.95rem] font-extrabold text-[#111827]">Operasional &amp; Layanan Publik</h2>
                            <p class="text-[0.72rem] text-[#6B7280]">Kendalikan SLA verifikasi, sakelar Mode Maintenance, dan kanal partisipasi warga.</p>
                        </div>
                    </div>

                    <div class="divide-y divide-black/[0.05] px-5">
                        <!-- SLA Hours -->
                        <div class="flex flex-col justify-between gap-2 py-4 sm:flex-row sm:items-center">
                            <div>
                                <p class="text-[0.84rem] font-bold text-[#111827]">Batas SLA Verifikasi CS</p>
                                <p class="text-[0.72rem] text-[#6B7280]">Target maksimal waktu pemeriksaan tiket pungli (jam).</p>
                            </div>
                            <div class="flex items-center gap-2">
                                <input
                                    type="number"
                                    name="sla_verification_hours"
                                    min="1"
                                    max="168"
                                    value="{{ $settings['sla_verification_hours'] }}"
                                    required
                                    class="font-mono-num w-24 rounded-xl border border-black/15 px-3 py-1.5 text-center text-[16px] font-extrabold text-[#111827] sm:text-[0.86rem]"
                                >
                                <span class="text-[0.76rem] font-semibold text-[#6B7280]">Jam</span>
                            </div>
                        </div>

                        @php
                            $opsToggles = [
                                [
                                    'key' => 'maintenance_mode',
                                    'title' => 'Mode Maintenance Publik (Halaman 503)',
                                    'desc' => 'Pengunjung publik melihat halaman 503 SAKPINTU; Super Admin tetap dapat mengakses panel /admin.',
                                    'danger' => true,
                                ],
                                [
                                    'key' => 'allow_public_reports',
                                    'title' => 'Penerimaan Laporan Anonim Publik',
                                    'desc' => 'Izinkan warga mengirim laporan pungli & pengalaman loket tanpa login.',
                                    'danger' => false,
                                ],
                                [
                                    'key' => 'allow_rule_suggestions',
                                    'title' => 'Usulan Pembaruan Aturan Warga',
                                    'desc' => 'Aktifkan formulir koreksi tarif PNBP / syarat daerah di Radar Transparansi.',
                                    'danger' => false,
                                ],
                                [
                                    'key' => 'enable_loket_pulse',
                                    'title' => 'Denyut Loket Live (Telemetri Warga)',
                                    'desc' => 'Aktifkan laporan kondisi antrean & stok blanko real-time (berlaku 3 jam).',
                                    'danger' => false,
                                ],
                            ];
                        @endphp

                        @php
                            $demoStaffLocked = \App\Services\DemoDataResetService::isDemoStaffMode();
                        @endphp

                        @foreach ($opsToggles as $tg)
                            @php
                                $isLockedMaintenance = $tg['key'] === 'maintenance_mode' && $demoStaffLocked;
                                $checked = $isLockedMaintenance ? false : (bool) ($settings[$tg['key']] ?? false);
                            @endphp
                            <div x-data="{ on: {{ $checked ? 'true' : 'false' }} }" class="flex items-center justify-between gap-4 py-4">
                                <div class="min-w-0">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <p class="text-[0.84rem] font-bold {{ $tg['danger'] ? 'text-[#B42318]' : 'text-[#111827]' }}">{{ $tg['title'] }}</p>
                                        @if ($isLockedMaintenance)
                                            <span class="rounded-full border border-amber-200 bg-amber-50 px-2 py-0.5 text-[0.7rem] font-bold text-amber-900">Terkunci di Mode Demo Penjurian</span>
                                        @endif
                                    </div>
                                    <p class="mt-0.5 text-[0.74rem] leading-relaxed text-[#6B7280]">
                                        {{ $isLockedMaintenance ? 'Mode Maintenance dinonaktifkan otomatis selama Mode Demo Penjurian agar tidak menutup akses juri lain.' : $tg['desc'] }}
                                    </p>
                                </div>
                                <label class="relative inline-flex shrink-0 items-center {{ $isLockedMaintenance ? 'cursor-not-allowed opacity-50' : 'cursor-pointer' }}">
                                    <input type="checkbox" name="{{ $tg['key'] }}" value="1" x-model="on" @disabled($isLockedMaintenance) class="sr-only">
                                    <span
                                        class="h-6.5 w-11.5 rounded-full transition-colors duration-200"
                                        :class="on ? '{{ $tg['danger'] ? 'bg-[#D4351C]' : 'bg-[#0B5338]' }}' : 'bg-[#D1D5DB]'"
                                    ></span>
                                    <span
                                        class="pointer-events-none absolute top-0.5 left-0.5 h-5.5 w-5.5 rounded-full bg-white shadow-sm transition-transform duration-200"
                                        :class="on ? 'translate-x-5' : 'translate-x-0'"
                                    ></span>
                                </label>
                            </div>
                        @endforeach
                    </div>
                </section>

                <!-- Card 2: Saka AI, Live Chat & Keamanan Privasi -->
                <section class="overflow-hidden rounded-2xl border border-black/[0.06] bg-white shadow-2xs">
                    <div class="flex items-center gap-3 border-b border-black/[0.06] bg-[#FAFAF7] px-5 py-3.5">
                        <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-sky-50 text-sky-700">
                            <i data-lucide="sparkles" class="h-4.5 w-4.5"></i>
                        </span>
                        <div>
                            <h2 class="text-[0.95rem] font-extrabold text-[#111827]">Saka AI, Live Chat &amp; Privasi</h2>
                            <p class="text-[0.72rem] text-[#6B7280]">Sakelar modul asisten AI, handover CS, dan perlindungan identitas pelapor.</p>
                        </div>
                    </div>

                    <div class="divide-y divide-black/[0.05] px-5">
                        @php
                            $aiSecToggles = [
                                [
                                    'key' => 'enable_live_chat_widget',
                                    'title' => 'Widget Live Chat Warga',
                                    'desc' => 'Tampilkan tombol chat mengambang pada halaman publik & Portal Warga.',
                                ],
                                [
                                    'key' => 'enable_saka_ai_auto_reply',
                                    'title' => 'Auto-Respon Saka AI sebelum Eskalasi CS',
                                    'desc' => 'Saka AI menjawab pertanyaan tarif & syarat terlebih dahulu sebelum diteruskan ke agen manusia.',
                                ],
                                [
                                    'key' => 'enable_saka_voice_tts',
                                    'title' => 'Voice Co-Pilot & Neural TTS Saka',
                                    'desc' => 'Aktifkan panduan suara Bahasa Indonesia & Bahasa Ibu untuk aksesibilitas lansia.',
                                ],
                                [
                                    'key' => 'mask_reporter_identity',
                                    'title' => 'Penyamaran Otomatis Identitas Pelapor',
                                    'desc' => 'Samarkan nama warga (mis. B*** S******) di ruang kerja tiket untuk mencegah intimidasi.',
                                ],
                                [
                                    'key' => 'require_radar_override_reason',
                                    'title' => 'Wajib Alasan pada Override Manual Skor Radar',
                                    'desc' => 'Setiap penyesuaian skor manual wajib mencantumkan alasan dan direkam ke Log Audit.',
                                ],
                            ];
                        @endphp

                        @foreach ($aiSecToggles as $tg)
                            @php $checked = (bool) ($settings[$tg['key']] ?? true); @endphp
                            <div x-data="{ on: {{ $checked ? 'true' : 'false' }} }" class="flex items-center justify-between gap-4 py-4">
                                <div class="min-w-0">
                                    <p class="text-[0.84rem] font-bold text-[#111827]">{{ $tg['title'] }}</p>
                                    <p class="mt-0.5 text-[0.72rem] leading-relaxed text-[#6B7280]">{{ $tg['desc'] }}</p>
                                </div>
                                <label class="relative inline-flex shrink-0 cursor-pointer items-center">
                                    <input type="checkbox" name="{{ $tg['key'] }}" value="1" x-model="on" class="sr-only">
                                    <span
                                        class="h-6.5 w-11.5 rounded-full transition-colors duration-200"
                                        :class="on ? 'bg-[#0B5338]' : 'bg-[#D1D5DB]'"
                                    ></span>
                                    <span
                                        class="pointer-events-none absolute top-0.5 left-0.5 h-5.5 w-5.5 rounded-full bg-white shadow-sm transition-transform duration-200"
                                        :class="on ? 'translate-x-5' : 'translate-x-0'"
                                    ></span>
                                </label>
                            </div>
                        @endforeach
                    </div>
                </section>

                <!-- Card 3: Broadcast Pengumuman Resmi Publik -->
                @php
                    $announcementOn = (bool) ($settings['announcement_enabled'] ?? false);
                    $announcementLevel = (string) ($settings['announcement_level'] ?? 'info');
                    $announcementText = (string) ($settings['announcement_text'] ?? '');
                @endphp
                <section x-data="{ on: {{ $announcementOn ? 'true' : 'false' }} }" class="overflow-hidden rounded-2xl border border-black/[0.06] bg-white shadow-2xs">
                    <div class="flex items-center justify-between gap-3 border-b border-black/[0.06] bg-[#FAFAF7] px-5 py-3.5">
                        <div class="flex items-center gap-3">
                            <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-amber-50 text-amber-800">
                                <i data-lucide="bell" class="h-4.5 w-4.5"></i>
                            </span>
                            <div>
                                <h2 class="text-[0.95rem] font-extrabold text-[#111827]">Broadcast Pengumuman Resmi</h2>
                                <p class="text-[0.72rem] text-[#6B7280]">Banner pengumuman langsung tampil di atas halaman publik &amp; Portal Warga.</p>
                            </div>
                        </div>
                        <label class="relative inline-flex shrink-0 cursor-pointer items-center">
                            <input type="checkbox" name="announcement_enabled" value="1" x-model="on" class="sr-only">
                            <span class="h-6.5 w-11.5 rounded-full transition-colors duration-200" :class="on ? 'bg-[#0B5338]' : 'bg-[#D1D5DB]'"></span>
                            <span class="pointer-events-none absolute top-0.5 left-0.5 h-5.5 w-5.5 rounded-full bg-white shadow-sm transition-transform duration-200" :class="on ? 'translate-x-5' : 'translate-x-0'"></span>
                        </label>
                    </div>

                    <div class="space-y-3 p-5">
                        <div class="grid grid-cols-1 gap-3 sm:grid-cols-3">
                            <div>
                                <label class="block text-[0.72rem] font-bold text-[#374151]">Tingkat Prioritas</label>
                                <select name="announcement_level" class="admin-select mt-1 w-full rounded-xl border border-black/15 bg-white px-3 py-2 text-[16px] font-semibold sm:text-[0.82rem]">
                                    <option value="info" @selected($announcementLevel === 'info')>Info Resmi (Hijau)</option>
                                    <option value="warning" @selected($announcementLevel === 'warning')>Peringatan (Kuning)</option>
                                    <option value="urgent" @selected($announcementLevel === 'urgent')>Darurat / Gangguan (Merah)</option>
                                </select>
                            </div>
                            <div class="sm:col-span-2">
                                <label class="block text-[0.72rem] font-bold text-[#374151]">Teks Pengumuman (Maks. 220 karakter)</label>
                                <input
                                    type="text"
                                    name="announcement_text"
                                    maxlength="220"
                                    value="{{ $announcementText }}"
                                    placeholder="Mis. Jadwal layanan Disdukcapil libur cuti bersama tanggal 18–19 Des..."
                                    class="mt-1 w-full rounded-xl border border-black/15 px-3 py-2 text-[16px] sm:text-[0.82rem]"
                                >
                            </div>
                        </div>
                    </div>

                    <div class="flex items-center justify-between gap-3 border-t border-black/[0.06] bg-[#FAFAF7] px-5 py-3.5">
                        <p class="text-[0.72rem] text-[#6B7280]">Perubahan otomatis tercatat di Log Audit.</p>
                        <button type="submit" class="btn-gov min-h-[42px] px-5 py-2 text-[0.82rem] font-bold">
                            Simpan Semua Pengaturan
                        </button>
                    </div>
                </section>
            </form>
        </div>

        <!-- RIGHT (5 cols): Service Health + Saka AI Analytics + CSV Export Center -->
        <div class="space-y-5 xl:col-span-5">
            <!-- Service Health Indicators -->
            <section class="overflow-hidden rounded-2xl border border-black/[0.06] bg-white shadow-2xs">
                <div class="flex items-center justify-between border-b border-black/[0.06] bg-[#FAFAF7] px-5 py-3.5">
                    <div class="flex items-center gap-2.5">
                        <span class="flex h-8 w-8 items-center justify-center rounded-xl bg-emerald-100 text-emerald-800">
                            <i data-lucide="activity" class="h-4 w-4"></i>
                        </span>
                        <h2 class="text-[0.94rem] font-extrabold text-[#111827]">Kesehatan Layanan</h2>
                    </div>
                    <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-100 px-2.5 py-0.5 text-[0.66rem] font-bold text-emerald-900">
                        <span class="h-1.5 w-1.5 rounded-full bg-emerald-600"></span>
                        Operasional
                    </span>
                </div>
                <div class="divide-y divide-black/[0.05] px-5 text-[0.8rem]">
                    @foreach ([
                        ['label' => 'Database Utama', 'icon' => 'database', 'item' => $health['database']],
                        ['label' => 'Saka AI (Gemini API)', 'icon' => 'cpu', 'item' => $health['gemini_ai']],
                        ['label' => 'Peta & Google Places', 'icon' => 'map-pin', 'item' => $health['google_places']],
                        ['label' => 'Storage Bukti Terenkripsi', 'icon' => 'hard-drive', 'item' => $health['storage']],
                    ] as $row)
                        <div class="flex items-center justify-between gap-2 py-3">
                            <div class="flex items-center gap-2.5">
                                <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-[#F4F5F7] text-[#4B5563]">
                                    <i data-lucide="{{ $row['icon'] }}" class="h-4 w-4"></i>
                                </span>
                                <div>
                                    <p class="font-bold text-[#111827]">{{ $row['label'] }}</p>
                                    <p class="text-[0.7rem] text-[#6B7280]">{{ $row['item']['detail'] }}</p>
                                </div>
                            </div>
                            <span class="shrink-0 rounded-full px-2.5 py-0.5 text-[0.66rem] font-bold {{ $row['item']['ok'] ? 'bg-emerald-100 text-emerald-900' : 'bg-amber-100 text-amber-900' }}">
                                {{ $row['item']['ok'] ? 'Aktif' : 'Fallback' }}
                            </span>
                        </div>
                    @endforeach
                </div>
            </section>

            <!-- Monitoring Saka AI & Analitik -->
            <section class="space-y-3.5 rounded-2xl border border-black/[0.06] bg-white p-5 shadow-2xs">
                <div class="flex items-center justify-between gap-2">
                    <div class="flex items-center gap-2">
                        <span class="flex h-8 w-8 items-center justify-center rounded-xl bg-[#EDF7F2] text-[#0B5338]">
                            <i data-lucide="bot" class="h-4 w-4"></i>
                        </span>
                        <h2 class="text-[0.94rem] font-extrabold text-[#111827]">Monitoring Saka AI</h2>
                    </div>
                    <span class="rounded-full bg-[#EDF7F2] px-2.5 py-0.5 text-[0.66rem] font-bold text-[#0B5338]">
                        KB: {{ $aiAnalytics['kb_services'] }} Tarif · {{ $aiAnalytics['kb_modules'] }} Modul
                    </span>
                </div>

                <div class="grid grid-cols-2 gap-2.5">
                    <div class="rounded-xl border border-black/[0.05] bg-[#FAFAF7] p-3">
                        <p class="text-[0.66rem] font-bold text-[#6B7280] uppercase">Total Sesi Chat</p>
                        <p class="font-mono-num mt-1 text-[1.35rem] leading-none font-extrabold text-[#111827]">{{ $aiAnalytics['total_sessions'] }}</p>
                    </div>
                    <div class="rounded-xl border border-black/[0.05] bg-[#FAFAF7] p-3">
                        <p class="text-[0.66rem] font-bold text-[#6B7280] uppercase">Eskalasi ke CS</p>
                        <p class="font-mono-num mt-1 text-[1.35rem] leading-none font-extrabold text-[#0B5338]">{{ $aiAnalytics['escalation_rate'] }}%</p>
                    </div>
                </div>

                <div>
                    <p class="mb-2 text-[0.7rem] font-bold tracking-wider text-[#6B7280] uppercase">Pertanyaan Terbaru Warga</p>
                    <ul class="space-y-1.5 text-[0.76rem]">
                        @forelse ($aiAnalytics['recent_questions'] as $msg)
                            <li class="rounded-xl border border-black/[0.05] bg-[#FAFAF7] px-3 py-2 text-[#374151]">
                                <p class="line-clamp-2">"{{ $msg->body }}"</p>
                                <p class="mt-0.5 text-[0.66rem] text-[#9CA3AF]">{{ $msg->sender_name }} &middot; {{ $msg->created_at?->diffForHumans() }}</p>
                            </li>
                        @empty
                            <li class="text-[#6B7280]">Belum ada pertanyaan masuk ke Saka AI.</li>
                        @endforelse
                    </ul>
                </div>
            </section>

            <!-- CSV Aggregate Export Center -->
            <section class="space-y-3 rounded-2xl border border-black/[0.06] bg-white p-5 shadow-2xs">
                <div class="flex items-center gap-2.5">
                    <span class="flex h-8 w-8 items-center justify-center rounded-xl bg-amber-50 text-amber-800">
                        <i data-lucide="file-spreadsheet" class="h-4 w-4"></i>
                    </span>
                    <div>
                        <h2 class="text-[0.94rem] font-extrabold text-[#111827]">Ekspor Data Agregat (CSV)</h2>
                        <p class="text-[0.72rem] text-[#6B7280]">Siap buka di Excel untuk evaluasi instansi atau demo.</p>
                    </div>
                </div>
                <div class="space-y-2">
                    <a href="{{ route('admin.executive_report') }}" target="_blank" class="flex items-center justify-between gap-2 rounded-xl border border-[#0B5338] bg-[#0B5338] px-3.5 py-2.5 text-[0.78rem] font-bold text-white shadow-2xs transition-colors hover:bg-[#083F2A]">
                        <span>Cetak Laporan Eksekutif Transparansi</span>
                        <span class="inline-flex items-center gap-1 rounded-md bg-white/15 px-2 py-0.5 text-[0.68rem] font-bold"><i data-lucide="file-text" class="h-3.5 w-3.5"></i> PDF A4</span>
                    </a>
                    <a href="{{ route('admin.export', 'tickets') }}" class="flex items-center justify-between gap-2 rounded-xl border border-black/[0.08] bg-[#FAFAF7] px-3.5 py-2.5 text-[0.78rem] font-bold text-[#111827] transition-colors hover:border-[#0B5338] hover:bg-[#EDF7F2] hover:text-[#0B5338]">
                        <span>Laporan Agregat Tiket Pungli</span>
                        <span class="inline-flex items-center gap-1 text-[0.72rem] text-[#0B5338]"><i data-lucide="download" class="h-3.5 w-3.5"></i> CSV</span>
                    </a>
                    <a href="{{ route('admin.export', 'offices') }}" class="flex items-center justify-between gap-2 rounded-xl border border-black/[0.08] bg-[#FAFAF7] px-3.5 py-2.5 text-[0.78rem] font-bold text-[#111827] transition-colors hover:border-[#0B5338] hover:bg-[#EDF7F2] hover:text-[#0B5338]">
                        <span>Indeks Skor Radar 57+ Instansi</span>
                        <span class="inline-flex items-center gap-1 text-[0.72rem] text-[#0B5338]"><i data-lucide="download" class="h-3.5 w-3.5"></i> CSV</span>
                    </a>
                    <a href="{{ route('admin.export', 'audit') }}" class="flex items-center justify-between gap-2 rounded-xl border border-black/[0.08] bg-[#FAFAF7] px-3.5 py-2.5 text-[0.78rem] font-bold text-[#111827] transition-colors hover:border-[#0B5338] hover:bg-[#EDF7F2] hover:text-[#0B5338]">
                        <span>Rekam Jejak Log Audit</span>
                        <span class="inline-flex items-center gap-1 text-[0.72rem] text-[#0B5338]"><i data-lucide="download" class="h-3.5 w-3.5"></i> CSV</span>
                    </a>
                </div>
            </section>
        </div>
    </div>
@endsection
