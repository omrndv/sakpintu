@extends('layouts.app')

@section('title', 'Radar Transparansi & Kalkulator Anti-Pungli — SAKPINTU')

@section('content')
    <section class="border-b border-slate-200 bg-white">
        <div class="mx-auto max-w-6xl px-4 py-8 sm:px-6 lg:px-8">
            <p class="text-[12px] font-semibold tracking-[0.05em] text-red-700 uppercase">Pilar 04 · Akuntabilitas Publik & SDG 16</p>
            <h1 class="mt-1 text-[28px] font-extrabold tracking-[-0.025em] text-[#0F172A] sm:text-[34px]">
                Radar Transparansi & Kalkulator Cek Pungli
            </h1>
            <p class="mt-1.5 max-w-2xl text-[14.5px] text-slate-600">
                Bandingkan biaya yang diminta di loket dengan tarif resmi negara (UU/PP PNBP), susun draft pengaduan resmi ke SP4N-LAPOR!, dan pantau indeks transparansi layanan lintas daerah.
            </p>
        </div>
    </section>

    <div class="mx-auto max-w-6xl px-4 py-8 sm:px-6 lg:px-8 space-y-10">
        <!-- Flash Messages -->
        @if (session('report_success'))
            <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3.5 text-[13.5px] font-medium text-emerald-900">
                {{ session('report_success') }}
            </div>
        @endif
        @if (session('suggestion_success'))
            <div class="rounded-xl border border-blue-200 bg-blue-50 px-4 py-3.5 text-[13.5px] font-medium text-blue-900">
                {{ session('suggestion_success') }}
            </div>
        @endif

        <!-- SECTION 1: Interactive Pungli Calculator + SP4N-LAPOR! Draft Generator -->
        <section
            id="kalkulator-pungli"
            x-data="pungliCalculator(@js($services->map(fn ($s) => [
                'id' => $s->id,
                'slug' => $s->slug,
                'name' => $s->name,
                'short_name' => $s->short_name,
                'agency' => $s->agency,
                'official_fee' => $s->official_fee,
                'legal_basis' => $s->legal_basis,
                'fee_note' => $s->fee_note,
            ])->values()), '{{ $selectedSlug }}')"
            class="rounded-xl border border-slate-200 bg-white overflow-hidden"
        >
            <div class="border-b border-slate-200 bg-slate-50/70 px-6 py-4 flex flex-wrap items-center justify-between gap-2">
                <div>
                    <h2 class="text-[17px] font-bold text-[#0F172A]">Kalkulator Cek Pungli & Draft SP4N-LAPOR!</h2>
                    <p class="text-[12.5px] text-slate-500">Masukkan nominal yang diminta di lapangan untuk mengecek selisih terhadap tarif resmi.</p>
                </div>
                <button
                    type="button"
                    @click="simulatePungli()"
                    class="rounded-lg border border-red-200 bg-red-50 px-3 py-1.5 text-[12px] font-semibold text-red-700 hover:bg-red-100"
                >
                    Simulasi Kasus: KTP Diminta Rp 150.000
                </button>
            </div>

            <div class="grid grid-cols-1 divide-y divide-slate-200 lg:grid-cols-12 lg:divide-x lg:divide-y-0">
                <!-- Left (5 cols): Inputs -->
                <div class="p-6 lg:col-span-5 space-y-4">
                    <div>
                        <label class="block text-[12.5px] font-semibold text-slate-700">Jenis Layanan Publik</label>
                        <select x-model="selectedSlug" class="mt-1 w-full rounded-lg border border-slate-300 bg-white px-3 py-2.5 text-[13.5px] focus:border-[#1D4ED8] focus:outline-none">
                            <template x-for="srv in services" :key="srv.slug">
                                <option :value="srv.slug" x-text="srv.short_name + ' — ' + srv.agency"></option>
                            </template>
                        </select>
                    </div>

                    <div>
                        <label class="block text-[12.5px] font-semibold text-slate-700">Nominal yang Diminta di Loket / Oknum (Rp)</label>
                        <input
                            type="number"
                            min="0"
                            step="5000"
                            x-model.number="amountAsked"
                            placeholder="Contoh: 150000"
                            class="font-mono-num mt-1 w-full rounded-lg border border-slate-300 px-3 py-2.5 text-[15px] font-semibold focus:border-[#1D4ED8] focus:outline-none"
                        >
                    </div>

                    <div>
                        <label class="block text-[12.5px] font-semibold text-slate-700">Lokasi Kantor / Kota (opsional untuk draft laporan)</label>
                        <input
                            type="text"
                            x-model="location"
                            placeholder="Contoh: Loket Kecamatan / Kota Semarang"
                            class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-[13.5px] focus:border-[#1D4ED8] focus:outline-none"
                        >
                    </div>

                    <div class="rounded-lg bg-slate-50 p-3.5 text-[12.5px] text-slate-600">
                        <p class="font-semibold text-[#0F172A]" x-text="currentService()?.name"></p>
                        <p class="mt-1" x-text="currentService()?.fee_note"></p>
                        <p class="font-mono-num mt-1.5 text-[11.5px] text-slate-500" x-text="'Dasar: ' + currentService()?.legal_basis"></p>
                    </div>
                </div>

                <!-- Right (7 cols): Instant Legal Verdict & SP4N-LAPOR! Draft -->
                <div class="p-6 lg:col-span-7 flex flex-col justify-between space-y-5">
                    <div class="grid grid-cols-1 gap-3 sm:grid-cols-3">
                        <div class="rounded-lg border border-slate-200 bg-slate-50/70 p-3.5">
                            <p class="text-[11px] font-semibold tracking-[0.04em] text-slate-500 uppercase">Tarif Resmi</p>
                            <p class="font-mono-num mt-1 text-[20px] font-bold text-emerald-700" x-text="formatRp(currentService()?.official_fee || 0)"></p>
                        </div>
                        <div class="rounded-lg border border-slate-200 bg-slate-50/70 p-3.5">
                            <p class="text-[11px] font-semibold tracking-[0.04em] text-slate-500 uppercase">Diminta di Loket</p>
                            <p class="font-mono-num mt-1 text-[20px] font-bold text-[#0F172A]" x-text="formatRp(amountAsked || 0)"></p>
                        </div>
                        <div
                            :class="delta() > 0 ? 'border-red-200 bg-red-50' : 'border-emerald-200 bg-emerald-50'"
                            class="rounded-lg border p-3.5"
                        >
                            <p class="text-[11px] font-semibold tracking-[0.04em] uppercase" :class="delta() > 0 ? 'text-red-700' : 'text-emerald-700'">
                                <span x-text="delta() > 0 ? 'Indikasi Pungli' : 'Status Tarif'"></span>
                            </p>
                            <p class="font-mono-num mt-1 text-[20px] font-bold" :class="delta() > 0 ? 'text-red-700' : 'text-emerald-700'" x-text="delta() > 0 ? '+' + formatRp(delta()) : 'Sesuai Resmi'"></p>
                        </div>
                    </div>

                    <!-- Verdict Message -->
                    <div
                        x-show="delta() === 0"
                        class="rounded-xl border border-emerald-200 bg-emerald-50/70 p-4 text-[13.5px] text-emerald-950"
                    >
                        <p class="font-bold">Tidak terindikasi pungutan liar.</p>
                        <p class="mt-1 text-emerald-900/90">Nominal yang diminta sesuai dengan tarif resmi negara. Pastikan selalu meminta bukti bayar / resi resmi bank atau Virtual Account.</p>
                    </div>

                    <div
                        x-show="delta() > 0"
                        x-cloak
                        class="space-y-3 rounded-xl border border-red-200 bg-red-50/50 p-4"
                    >
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <p class="text-[13.5px] font-bold text-red-900">
                                Terdeteksi Selisih Tidak Resmi sebesar <span class="font-mono-num" x-text="formatRp(delta())"></span>
                            </p>
                            <span class="rounded-full bg-red-100 px-2.5 py-0.5 text-[11px] font-bold text-red-800">Siap Lapor SP4N-LAPOR!</span>
                        </div>

                        <div>
                            <label class="block text-[11.5px] font-semibold text-red-900/80 uppercase tracking-[0.03em]">Draft Pengaduan Resmi (Siap Salin)</label>
                            <textarea
                                readonly
                                rows="4"
                                :value="complaintDraft()"
                                class="mt-1.5 w-full rounded-lg border border-red-200 bg-white p-3 text-[12.5px] leading-relaxed text-slate-800 focus:outline-none"
                            ></textarea>
                        </div>

                        <div class="flex flex-wrap items-center gap-2.5">
                            <button
                                type="button"
                                @click="copyDraft()"
                                class="inline-flex items-center gap-1.5 rounded-lg bg-red-700 px-4 py-2 text-[13px] font-semibold text-white transition-colors hover:bg-red-800"
                            >
                                <i data-lucide="copy" class="h-3.5 w-3.5"></i>
                                <span x-text="copied ? 'Draft Tersalin!' : 'Salin Draft Pengaduan'"></span>
                            </button>
                            <a
                                href="https://www.lapor.go.id/"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="inline-flex items-center gap-1.5 rounded-lg border border-red-200 bg-white px-4 py-2 text-[13px] font-semibold text-red-800 hover:bg-red-50"
                            >
                                Buka SP4N-LAPOR!
                                <i data-lucide="external-link" class="h-3.5 w-3.5"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- SECTION 2: Transparency Index Table + Live Citizen Reports -->
        <div class="grid grid-cols-1 items-start gap-6 lg:grid-cols-12">
            <!-- Left (7 cols): Index Table & Recent Feed -->
            <div class="space-y-6 lg:col-span-7">
                <!-- Service Transparency Comparison Table -->
                <div class="rounded-xl border border-slate-200 bg-white overflow-hidden">
                    <div class="border-b border-slate-200 px-5 py-4">
                        <h2 class="text-[16px] font-bold text-[#0F172A]">Indeks Transparansi per Layanan</h2>
                        <p class="text-[12.5px] text-slate-500">Perbandingan tarif resmi negara terhadap rata-rata laporan warga.</p>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-[13px]">
                            <thead class="border-b border-slate-200 bg-slate-50 text-[11.5px] font-semibold tracking-[0.03em] text-slate-500 uppercase">
                                <tr>
                                    <th class="px-5 py-3">Layanan</th>
                                    <th class="px-4 py-3">Tarif Resmi</th>
                                    <th class="px-4 py-3">Rata-rata Lapangan</th>
                                    <th class="px-5 py-3 text-right">Bebas Pungli</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @foreach ($serviceStats as $row)
                                    <tr class="hover:bg-slate-50/70">
                                        <td class="px-5 py-3">
                                            <p class="font-semibold text-[#0F172A]">{{ $row['service']->short_name }}</p>
                                            <p class="text-[11.5px] text-slate-500">{{ $row['count'] }} laporan @if($row['avg_wait']) · ~{{ $row['avg_wait'] }} mnt @endif</p>
                                        </td>
                                        <td class="font-mono-num px-4 py-3 font-medium text-emerald-700">
                                            Rp {{ number_format($row['service']->official_fee, 0, ',', '.') }}
                                        </td>
                                        <td class="font-mono-num px-4 py-3 font-semibold {{ $row['avg_asked'] > $row['service']->official_fee ? 'text-red-700' : 'text-[#0F172A]' }}">
                                            Rp {{ number_format($row['avg_asked'], 0, ',', '.') }}
                                        </td>
                                        <td class="px-5 py-3 text-right">
                                            <span class="font-mono-num inline-flex items-center gap-1.5 font-semibold {{ $row['clean_percent'] >= 80 ? 'text-emerald-700' : 'text-amber-700' }}">
                                                <span class="h-1.5 w-1.5 rounded-full {{ $row['clean_percent'] >= 80 ? 'bg-emerald-600' : 'bg-amber-500' }}"></span>
                                                {{ $row['clean_percent'] }}%
                                            </span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Live Feed of Citizen Reports -->
                <div class="rounded-xl border border-slate-200 bg-white overflow-hidden">
                    <div class="flex items-center justify-between border-b border-slate-200 px-5 py-4">
                        <div>
                            <h2 class="text-[16px] font-bold text-[#0F172A]">Laporan Pengalaman Warga Terbaru</h2>
                            <p class="text-[12.5px] text-slate-500">Data sampel studi kasus ditandai terpisah dari kiriman warga live.</p>
                        </div>
                        <span class="font-mono-num text-[12px] font-semibold text-slate-500">{{ $reports->count() }} entri</span>
                    </div>

                    <ul class="divide-y divide-slate-100">
                        @foreach ($reports->take(8) as $rep)
                            <li class="p-5">
                                <div class="flex flex-wrap items-start justify-between gap-2">
                                    <div>
                                        <div class="flex flex-wrap items-center gap-2">
                                            <span class="text-[13.5px] font-bold text-[#0F172A]">{{ $rep->service?->short_name }}</span>
                                            <span class="text-slate-300">·</span>
                                            <span class="text-[12.5px] text-slate-600">{{ $rep->office_name }} ({{ $rep->city }})</span>
                                        </div>
                                        @if ($rep->notes)
                                            <p class="mt-1.5 text-[13px] leading-relaxed text-slate-600">{{ $rep->notes }}</p>
                                        @endif
                                    </div>
                                    <span class="font-mono-num shrink-0 rounded-md px-2.5 py-1 text-[11.5px] font-bold {{ $rep->pungli_delta > 0 ? 'bg-red-50 text-red-700 border border-red-200' : 'bg-emerald-50 text-emerald-700 border border-emerald-200' }}">
                                        {{ $rep->pungli_delta > 0 ? 'Indikasi +Rp ' . number_format($rep->pungli_delta, 0, ',', '.') : 'Sesuai Tarif Resmi' }}
                                    </span>
                                </div>
                                <div class="mt-2.5 flex flex-wrap items-center gap-3 text-[11.5px] text-slate-400">
                                    <span class="font-mono-num">Waktu tunggu: {{ $rep->wait_minutes }} mnt</span>
                                    <span>·</span>
                                    <span>Rating: {{ $rep->rating }}/5</span>
                                    <span>·</span>
                                    <span class="{{ $rep->is_sample ? 'text-slate-400' : 'font-semibold text-[#1D4ED8]' }}">
                                        {{ $rep->is_sample ? 'Data Sampel Terkurasi' : 'Laporan Warga Live' }}
                                    </span>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>

            <!-- Right (5 cols): Submit Anonymous Report + Suggest Rule Update -->
            <aside class="space-y-6 lg:col-span-5">
                <!-- Submit Live Transparency Report -->
                <div class="rounded-xl border border-slate-200 bg-white p-5">
                    <h2 class="text-[16px] font-bold text-[#0F172A]">Kirim Laporan Anonim ke Radar</h2>
                    <p class="mt-1 text-[12.5px] text-slate-500">
                        Bagikan pengalaman biaya & waktu tunggu Anda di loket agar warga lain mendapat gambaran nyata.
                    </p>

                    <form action="{{ route('radar.report') }}" method="POST" class="mt-4 space-y-3.5">
                        @csrf
                        <div>
                            <label class="block text-[12px] font-semibold text-slate-700">Layanan</label>
                            <select name="civic_service_id" required class="mt-1 w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-[13px]">
                                @foreach ($services as $srv)
                                    <option value="{{ $srv->id }}" @selected($srv->slug === $selectedSlug)>{{ $srv->short_name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="block text-[12px] font-semibold text-slate-700">Kota / Kab</label>
                                <input type="text" name="city" required placeholder="Semarang" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-[13px]">
                            </div>
                            <div>
                                <label class="block text-[12px] font-semibold text-slate-700">Waktu Tunggu (mnt)</label>
                                <input type="number" name="wait_minutes" required min="1" value="30" class="font-mono-num mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-[13px]">
                            </div>
                        </div>

                        <div>
                            <label class="block text-[12px] font-semibold text-slate-700">Nama Kantor / Loket</label>
                            <input type="text" name="office_name" required placeholder="Contoh: MPP Kota Semarang" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-[13px]">
                        </div>

                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="block text-[12px] font-semibold text-slate-700">Biaya Diminta (Rp)</label>
                                <input type="number" name="amount_asked" required min="0" value="0" class="font-mono-num mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-[13px]">
                            </div>
                            <div>
                                <label class="block text-[12px] font-semibold text-slate-700">Rating Layanan (1–5)</label>
                                <select name="rating" class="mt-1 w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-[13px]">
                                    <option value="5">5 — Sangat Baik</option>
                                    <option value="4" selected>4 — Baik</option>
                                    <option value="3">3 — Cukup</option>
                                    <option value="2">2 — Kurang</option>
                                    <option value="1">1 — Buruk / Pungli</option>
                                </select>
                            </div>
                        </div>

                        <div>
                            <label class="block text-[12px] font-semibold text-slate-700">Catatan Pengalaman</label>
                            <textarea name="notes" rows="2" placeholder="Ceritakan singkat alur, ketepatan tarif, atau kendala di loket..." class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-[13px]"></textarea>
                        </div>

                        <button type="submit" class="w-full rounded-lg bg-[#0F172A] px-4 py-2.5 text-[13.5px] font-semibold text-white transition-colors hover:bg-[#1D4ED8]">
                            Simpan Laporan Anonim
                        </button>
                    </form>
                </div>

                <!-- Suggest Rule Update (Data Accuracy Governance) -->
                <div id="usulan-aturan" class="rounded-xl border border-slate-200 bg-white p-5">
                    <div class="flex items-center justify-between">
                        <h2 class="text-[15px] font-bold text-[#0F172A]">Usulkan Pembaruan Aturan</h2>
                        <span class="font-mono-num text-[11.5px] text-slate-400">{{ $suggestionsCount }} usulan</span>
                    </div>
                    <p class="mt-1 text-[12.5px] text-slate-500">
                        Menemukan perubahan PP PNBP atau aturan syarat daerah terbaru? Kirim ke antrean verifikasi agar informasi publik selalu akurat.
                    </p>

                    <form action="{{ route('radar.suggestion') }}" method="POST" class="mt-4 space-y-3">
                        @csrf
                        <select name="civic_service_id" class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-[13px]">
                            <option value="">Umum / Layanan Baru</option>
                            @foreach ($services as $srv)
                                <option value="{{ $srv->id }}">{{ $srv->short_name }}</option>
                            @endforeach
                        </select>
                        <input type="text" name="city" placeholder="Wilayah / Nasional (opsional)" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-[13px]">
                        <textarea name="description" required rows="2" placeholder="Jelaskan perubahan syarat atau tarif resmi terbaru..." class="w-full rounded-lg border border-slate-300 px-3 py-2 text-[13px]"></textarea>
                        <input type="url" name="source_url" placeholder="Tautan sumber resmi (opsional, misal https://...)" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-[13px]">
                        <button type="submit" class="w-full rounded-lg border border-slate-300 bg-white px-4 py-2 text-[13px] font-semibold text-[#0F172A] hover:bg-slate-50">
                            Kirim Usulan Pembaruan
                        </button>
                    </form>
                </div>
            </aside>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('pungliCalculator', (services, initialSlug) => ({
            services,
            selectedSlug: initialSlug || services[0]?.slug || '',
            amountAsked: 0,
            location: '',
            copied: false,

            currentService() {
                return this.services.find(s => s.slug === this.selectedSlug) || this.services[0];
            },
            delta() {
                const official = this.currentService()?.official_fee || 0;
                const asked = Number(this.amountAsked) || 0;
                return Math.max(0, asked - official);
            },
            formatRp(val) {
                return 'Rp ' + Number(val || 0).toLocaleString('id-ID');
            },
            simulatePungli() {
                this.selectedSlug = 'ktp-hilang';
                this.amountAsked = 150000;
                this.location = 'Loket Pengurusan KTP Kecamatan Setempat';
            },
            complaintDraft() {
                const srv = this.currentService();
                if (!srv) return '';
                const loc = this.location || '[Sebutkan Nama Kantor/Loket & Kota]';
                return `Yth. Tim SP4N-LAPOR! / Saber Pungli,\n\nSaya melaporkan dugaan pungutan di luar tarif resmi saat mengurus layanan "${srv.name}" di ${loc}. Berdasarkan ${srv.legal_basis}, tarif resmi negara adalah ${this.formatRp(srv.official_fee)}, namun saya diminta membayar ${this.formatRp(this.amountAsked)} (selisih tidak resmi ${this.formatRp(this.delta())}). Mohon ditindaklanjuti demi transparansi pelayanan publik.`;
            },
            async copyDraft() {
                try {
                    await navigator.clipboard.writeText(this.complaintDraft());
                    this.copied = true;
                    setTimeout(() => { this.copied = false; }, 2200);
                } catch {
                    this.copied = false;
                }
            }
        }));
    });
</script>
@endpush
