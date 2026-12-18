<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Eksekutif Transparansi - SAKPINTU</title>
    <link rel="icon" type="image/png" href="{{ asset('images/sakpintu/logo-sakpintu.png') }}">
    @vite(['resources/css/app.css'])
    <style>
        @page {
            size: A4 portrait;
            margin: 14mm;
        }
        @media print {
            .no-print { display: none !important; }
            body { background: #ffffff !important; -webkit-print-color-adjust: exact; print-color-adjust: exact; }
            .a4-sheet { box-shadow: none !important; border: none !important; margin: 0 !important; padding: 0 !important; max-width: 100% !important; }
            .page-break-avoid { break-inside: avoid; }
        }
    </style>
</head>
<body class="bg-[#F3F5F4] text-[#111827] antialiased">
    <!-- Floating Print Toolbar (Hidden on Print) -->
    <div class="no-print sticky top-0 z-30 border-b border-black/[0.08] bg-white/95 px-4 py-3 backdrop-blur-md">
        <div class="mx-auto flex max-w-[210mm] flex-wrap items-center justify-between gap-3">
            <div class="flex items-center gap-2.5">
                <a href="{{ route('admin.settings') }}" class="inline-flex items-center gap-1.5 rounded-xl border border-black/12 bg-white px-3 py-1.5 text-[0.78rem] font-bold text-[#374151] hover:bg-[#F4F5F7]">
                    &larr; Kembali ke Pengaturan
                </a>
                <span class="text-[0.78rem] font-semibold text-[#6B7280]">Pratinjau Dokumen A4 Siap Cetak / Simpan PDF</span>
            </div>
            <button
                type="button"
                onclick="window.print()"
                class="inline-flex items-center gap-2 rounded-xl bg-[#0B5338] px-4 py-2 text-[0.8rem] font-bold text-white shadow-sm hover:bg-[#083F2A]"
            >
                Cetak / Simpan PDF A4
            </button>
        </div>
    </div>

    <!-- A4 Report Sheet -->
    <main class="a4-sheet mx-auto my-6 max-w-[210mm] rounded-2xl border border-black/[0.08] bg-white p-8 shadow-lg sm:p-10">
        <!-- Letterhead / Kop Laporan -->
        <header class="flex flex-col justify-between gap-4 border-b-2 border-[#0B5338] pb-5 sm:flex-row sm:items-end">
            <div class="flex items-center gap-3.5">
                <img src="{{ asset('images/sakpintu/logo-sakpintu.png') }}" alt="SAKPINTU" class="h-12 w-12 shrink-0 object-contain">
                <div>
                    <p class="text-[0.68rem] font-extrabold tracking-[0.14em] text-[#0B5338] uppercase">SAKPINTU &middot; Platform Kesiapan &amp; Transparansi Layanan Publik</p>
                    <h1 class="mt-0.5 text-[1.4rem] leading-tight font-extrabold tracking-tight text-[#111827]">
                        Laporan Eksekutif Tata Kelola &amp; Indeks Anti-Pungli
                    </h1>
                </div>
            </div>
            <div class="text-left sm:text-right">
                <p class="text-[0.7rem] font-bold tracking-wider text-[#6B7280] uppercase">Dicetak Oleh</p>
                <p class="text-[0.82rem] font-extrabold text-[#111827]">{{ $user->name }} (Super Admin)</p>
                <p class="font-mono-num text-[0.72rem] text-[#6B7280]">{{ $generatedAt->translatedFormat('d F Y, H:i') }} WIB</p>
            </div>
        </header>

        <!-- 1. Ringkasan KPI Utama -->
        <section class="page-break-avoid mt-6">
            <h2 class="text-[0.76rem] font-extrabold tracking-wider text-[#0B5338] uppercase">1. Ringkasan Kinerja Ekosistem</h2>
            <div class="mt-3 grid grid-cols-2 gap-3 sm:grid-cols-4">
                <div class="rounded-xl border border-black/[0.08] bg-[#FAFAF7] p-3.5">
                    <p class="text-[0.66rem] font-bold text-[#6B7280] uppercase">Total Tiket Pungli</p>
                    <p class="font-mono-num mt-1.5 text-[1.45rem] leading-none font-extrabold text-[#111827]">{{ $stats['total_tickets'] }}</p>
                    <p class="mt-1 text-[0.68rem] text-[#6B7280]">{{ $stats['resolved_tickets'] }} tuntas ({{ $stats['resolve_rate'] }}%)</p>
                </div>
                <div class="rounded-xl border border-emerald-200 bg-[#F4FBF7] p-3.5">
                    <p class="text-[0.66rem] font-bold text-emerald-800 uppercase">Rata-Rata Skor Bersih</p>
                    <p class="font-mono-num mt-1.5 text-[1.45rem] leading-none font-extrabold text-emerald-900">{{ $stats['avg_clean_rate'] }}%</p>
                    <p class="mt-1 text-[0.68rem] text-emerald-800/80">{{ $stats['offices_count'] }} instansi terpantau</p>
                </div>
                <div class="rounded-xl border border-red-200 bg-red-50/40 p-3.5">
                    <p class="text-[0.66rem] font-bold text-red-800 uppercase">Akumulasi Selisih Pungli</p>
                    <p class="font-mono-num mt-1.5 text-[1.2rem] leading-none font-extrabold text-[#B42318]">Rp {{ number_format($stats['total_pungli'], 0, ',', '.') }}</p>
                    <p class="mt-1 text-[0.68rem] text-red-800/80">Dilaporkan warga terverifikasi</p>
                </div>
                <div class="rounded-xl border border-black/[0.08] bg-[#FAFAF7] p-3.5">
                    <p class="text-[0.66rem] font-bold text-[#6B7280] uppercase">Partisipasi &amp; Bantuan</p>
                    <p class="font-mono-num mt-1.5 text-[1.45rem] leading-none font-extrabold text-[#111827]">{{ $stats['chat_sessions'] }}</p>
                    <p class="mt-1 text-[0.68rem] text-[#6B7280]">Sesi Saka AI &amp; CS &middot; {{ $stats['users_count'] }} akun</p>
                </div>
            </div>
        </section>

        <!-- 2. Distribusi Tiket per Instansi Pengawas -->
        <section class="page-break-avoid mt-6">
            <h2 class="text-[0.76rem] font-extrabold tracking-wider text-[#0B5338] uppercase">2. Distribusi Eskalasi Tiket per Instansi</h2>
            <div class="mt-2.5 overflow-hidden rounded-xl border border-black/[0.08]">
                <table class="w-full text-left text-[0.78rem]">
                    <thead class="bg-[#FAFAF7] text-[0.66rem] font-bold tracking-wider text-[#6B7280] uppercase">
                        <tr>
                            <th class="px-4 py-2.5">Instansi Tujuan / Tahap</th>
                            <th class="px-4 py-2.5 text-right">Jumlah Tiket</th>
                            <th class="px-4 py-2.5 text-right">Proporsi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-black/[0.05]">
                        @foreach ($agencyBreakdown as $label => $count)
                            @php $pct = $stats['total_tickets'] > 0 ? round(($count / $stats['total_tickets']) * 100) : 0; @endphp
                            <tr>
                                <td class="px-4 py-2 font-semibold text-[#111827]">{{ $label }}</td>
                                <td class="font-mono-num px-4 py-2 text-right font-bold text-[#111827]">{{ $count }}</td>
                                <td class="font-mono-num px-4 py-2 text-right text-[#6B7280]">{{ $pct }}%</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>

        <!-- 3. Peringkat Transparansi Loket (Top 5 Bersih vs Top 5 Perlu Pengawasan) -->
        <section class="page-break-avoid mt-6 grid grid-cols-1 gap-4 sm:grid-cols-2">
            <div class="rounded-xl border border-emerald-200/80 bg-[#F4FBF7]/60 p-4">
                <h2 class="text-[0.74rem] font-extrabold tracking-wider text-emerald-900 uppercase">3A. Top 5 Instansi Paling Bersih</h2>
                <ul class="mt-2.5 space-y-2 text-[0.76rem]">
                    @foreach ($topCleanOffices as $idx => $off)
                        <li class="flex items-center justify-between gap-2 border-b border-emerald-900/10 pb-1.5 last:border-b-0 last:pb-0">
                            <div class="min-w-0">
                                <p class="truncate font-bold text-[#111827]">{{ $idx + 1 }}. {{ $off->name }}</p>
                                <p class="text-[0.68rem] text-[#6B7280]">{{ $off->city }} &middot; {{ $off->category_label }}</p>
                            </div>
                            <span class="font-mono-num shrink-0 rounded-full bg-emerald-100 px-2 py-0.5 text-[0.7rem] font-extrabold text-emerald-900">{{ $off->clean_rate }}%</span>
                        </li>
                    @endforeach
                </ul>
            </div>

            <div class="rounded-xl border border-red-200/80 bg-red-50/30 p-4">
                <h2 class="text-[0.74rem] font-extrabold tracking-wider text-[#B42318] uppercase">3B. Top 5 Instansi Prioritas Pengawasan</h2>
                <ul class="mt-2.5 space-y-2 text-[0.76rem]">
                    @foreach ($watchOffices as $idx => $off)
                        <li class="flex items-center justify-between gap-2 border-b border-red-900/10 pb-1.5 last:border-b-0 last:pb-0">
                            <div class="min-w-0">
                                <p class="truncate font-bold text-[#111827]">{{ $idx + 1 }}. {{ $off->name }}</p>
                                <p class="text-[0.68rem] text-[#6B7280]">{{ $off->city }} &middot; {{ $off->category_label }}</p>
                            </div>
                            <span class="font-mono-num shrink-0 rounded-full bg-red-100 px-2 py-0.5 text-[0.7rem] font-extrabold text-red-800">{{ $off->clean_rate }}%</span>
                        </li>
                    @endforeach
                </ul>
            </div>
        </section>

        <!-- 4. Jejak Audit Integritas Terbaru -->
        <section class="page-break-avoid mt-6">
            <h2 class="text-[0.76rem] font-extrabold tracking-wider text-[#0B5338] uppercase">4. Jejak Audit Integritas Terbaru (10 Aktivitas Terakhir)</h2>
            <div class="mt-2.5 overflow-hidden rounded-xl border border-black/[0.08]">
                <table class="w-full text-left text-[0.72rem]">
                    <thead class="bg-[#FAFAF7] text-[0.64rem] font-bold tracking-wider text-[#6B7280] uppercase">
                        <tr>
                            <th class="px-3 py-2">Waktu</th>
                            <th class="px-3 py-2">Aktor</th>
                            <th class="px-3 py-2">Aksi</th>
                            <th class="px-3 py-2">Ringkasan Perubahan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-black/[0.05]">
                        @forelse ($recentAudits as $log)
                            <tr>
                                <td class="font-mono-num px-3 py-2 whitespace-nowrap text-[#6B7280]">{{ $log->created_at?->format('d/m H:i') }}</td>
                                <td class="px-3 py-2 font-bold text-[#111827]">{{ $log->actor_name }}</td>
                                <td class="px-3 py-2 whitespace-nowrap text-[#0B5338] font-semibold">{{ $log->action_label }}</td>
                                <td class="px-3 py-2 text-[#374151]">{{ $log->summary }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-3 py-4 text-center text-[#6B7280]">Belum ada catatan audit tercatat.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <!-- Footer / Signature Stamp -->
        <footer class="mt-8 flex items-end justify-between border-t border-black/[0.08] pt-4 text-[0.68rem] text-[#6B7280]">
            <div>
                <p class="font-bold text-[#111827]">Dokumen Dihasilkan Otomatis oleh Sistem SAKPINTU</p>
                <p>Data diambil secara real-time dari basis data transparansi dan tidak dapat dimodifikasi tanpa catatan Log Audit.</p>
            </div>
            <p class="font-mono-num shrink-0 font-bold text-[#0B5338]">SAKPINTU-EXEC-{{ $generatedAt->format('Ymd-Hi') }}</p>
        </footer>
    </main>
</body>
</html>
