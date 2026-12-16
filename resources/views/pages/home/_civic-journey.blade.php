{{-- SECTION 04: INTERACTIVE CIVIC JOURNEY - Connected Administrative Pathway --}}
@php
    $svcBySlug = $services->keyBy('slug');
    $getSvc = fn (string $slug, array $fallback) => [
        'title' => $svcBySlug[$slug]->short_name ?? $fallback['title'],
        'agency' => $svcBySlug[$slug]->agency ?? $fallback['agency'],
        'fee' => $svcBySlug[$slug]->formatted_fee ?? $fallback['fee'],
        'sla' => $svcBySlug[$slug]->sla_estimate ?? $fallback['sla'],
        'legal' => $svcBySlug[$slug]->legal_basis ?? $fallback['legal'],
        'tip' => $svcBySlug[$slug]->anti_pungli_tip ?? $fallback['tip'],
        'reqs' => collect($svcBySlug[$slug]->requirements ?? $fallback['reqs'])->take(3)->map(fn ($r) => is_array($r) ? ($r['label'] ?? '') : $r)->filter()->values()->all(),
    ];

    $journeyScenarios = [
        'dompet' => [
            'id' => 'dompet',
            'label' => 'Dompet & KTP Hilang',
            'tagline' => 'Urutan lintas-instansi agar tidak ditolak di loket',
            'totalFee' => 'STPLK Rp 0 · KTP Rp 0 · SIM C Rp 75.000',
            'primaryUrl' => route('dompet.ajaib'),
            'primaryLabel' => 'Simulasi di Dompet Ajaib 3D',
            'secondaryUrl' => route('diagnose', ['dokumen' => 'ktp-hilang,sim-perpanjang']),
            'secondaryLabel' => 'Cetak Lembar Siap Loket',
            'steps' => [
                $getSvc('surat-kehilangan-polisi', ['title' => 'STPLK Kepolisian', 'agency' => 'SPKT Polsek / Polres', 'fee' => 'Rp 0 (Gratis)', 'sla' => '15–30 Menit', 'legal' => 'Perpol No. 7/2022', 'tip' => 'Pembuatan surat kehilangan gratis Rp 0.', 'reqs' => ['Fotokopi KK / identitas pendukung', 'Kronologi lokasi & waktu hilang']]),
                $getSvc('ktp-hilang', ['title' => 'Penggantian KTP-el', 'agency' => 'Disdukcapil / MPP', 'fee' => 'Rp 0 (Gratis)', 'sla' => '1 Hari Kerja', 'legal' => 'UU No. 24/2013 Pasal 79A', 'tip' => 'Tidak perlu pengantar RT/RW (Perpres 96/2018).', 'reqs' => ['STPLK asli dari Polsek', 'Fotokopi Kartu Keluarga']]),
                $getSvc('sim-perpanjang', ['title' => 'Penggantian SIM C', 'agency' => 'Satpas Polrestabes', 'fee' => 'Rp 75.000', 'sla' => '30–60 Menit', 'legal' => 'PP No. 76 Tahun 2020', 'tip' => 'Bayar PNBP resmi lewat loket BRI / VA.', 'reqs' => ['e-KTP baru & STPLK', 'Surat sehat & psikologi']]),
            ],
        ],
        'paspor' => [
            'id' => 'paspor',
            'label' => 'Paspor & SKCK',
            'tagline' => 'Siapkan dokumen kependudukan & foto ≤200KB sebelum daftar online',
            'totalFee' => 'SKCK Rp 30.000 · Paspor Biasa Rp 350.000',
            'primaryUrl' => route('diagnose', ['q' => 'Paspor baru dan SKCK']),
            'primaryLabel' => 'Buka Panduan Lengkap',
            'secondaryUrl' => route('inspector'),
            'secondaryLabel' => 'Kompres Foto Berkas ≤200KB',
            'steps' => [
                $getSvc('kk-pecah', ['title' => 'Pastikan Data KK & KTP Sinkron', 'agency' => 'Disdukcapil', 'fee' => 'Rp 0 (Gratis)', 'sla' => '1 Hari Kerja', 'legal' => 'UU No. 24 Tahun 2013', 'tip' => 'Nama & tanggal lahir di KTP, KK, dan Akta harus sama persis.', 'reqs' => ['e-KTP asli & KK terbaru', 'Akta Kelahiran / Ijazah']]),
                $getSvc('skck-baru', ['title' => 'Penerbitan SKCK (Bila Perlu)', 'agency' => 'Polsek / Polres (Presisi)', 'fee' => 'Rp 30.000', 'sla' => '30 Menit', 'legal' => 'PP No. 76 Tahun 2020', 'tip' => 'Tarif PNBP SKCK resmi Rp 30.000 di seluruh Indonesia.', 'reqs' => ['Pasfoto latar merah 4x6', 'Daftar online Polri Super App']]),
                $getSvc('paspor-baru', ['title' => 'Permohonan Paspor Baru', 'agency' => 'Kantor Imigrasi (M-Paspor)', 'fee' => 'Rp 350.000', 'sla' => '3–4 Hari Kerja', 'legal' => 'PP No. 28 Tahun 2019', 'tip' => 'Antrean wajib via aplikasi resmi M-Paspor, hindari calo.', 'reqs' => ['Berkas hasil scan tajam ≤200KB', 'Bukti kode billing PNBP resmi']]),
            ],
        ],
        'umkm' => [
            'id' => 'umkm',
            'label' => 'Izin Usaha NIB UMKM',
            'tagline' => 'Legalitas usaha resmi tanpa biaya calo lewat OSS atau MPP',
            'totalFee' => 'Rp 0 (100% Gratis Negara)',
            'primaryUrl' => route('diagnose', ['layanan' => 'nib-umkm']),
            'primaryLabel' => 'Buka Checklist NIB UMKM',
            'secondaryUrl' => route('maps', ['q' => 'nib umkm']),
            'secondaryLabel' => 'Cari Loket MPP Terdekat',
            'steps' => [
                $getSvc('ktp-hilang', ['title' => 'Verifikasi NIK & Email Aktif', 'agency' => 'Mandiri / Disdukcapil', 'fee' => 'Rp 0 (Gratis)', 'sla' => '5 Menit', 'legal' => 'UU No. 24 Tahun 2013', 'tip' => 'Pastikan NIK sudah online di sistem Dukcapil.', 'reqs' => ['e-KTP aktif & nomor HP', 'Alamat email & NPWP (jika ada)']]),
                $getSvc('nib-umkm', ['title' => 'Penerbitan NIB Risiko Rendah', 'agency' => 'OSS BKPM / Gerai MPP', 'fee' => 'Rp 0 (Gratis)', 'sla' => '15–30 Menit', 'legal' => 'PP No. 5 Tahun 2021', 'tip' => 'Penerbitan NIB OSS 100% gratis dan terbit digital di hari yang sama.', 'reqs' => ['Kode KBLI bidang usaha', 'Data lokasi & perkiraan modal']]),
            ],
        ],
    ];
@endphp

<section
    data-reveal
    x-data='{
        activeId: "dompet",
        scenarios: @json($journeyScenarios),
        current() { return this.scenarios[this.activeId] || this.scenarios.dompet; }
    }'
    class="civic-band border-b border-[#142B24]/[0.08] py-14 sm:py-20 lg:py-24"
>
    <div class="mx-auto max-w-7xl px-5 sm:px-8 lg:px-12">
        <div class="flex flex-col justify-between gap-6 lg:flex-row lg:items-end">
            <div class="max-w-2xl">
                <p class="civic-kicker">Perjalanan Warga Lintas-Instansi</p>
                <h2 class="civic-headline-section mt-3">
                    Satu alur jelas, tanpa bolak-balik antar loket
                </h2>
                <p class="mt-3 text-[1rem] leading-relaxed text-[#4C635B]">
                    SAKPINTU merangkai ketergantungan antar-instansi dari data aturan resmi - sehingga Anda tahu persis kantor mana yang harus didatangi lebih dulu.
                </p>
            </div>

            {{-- Scenario Tabs --}}
            <div class="flex flex-wrap gap-2" role="tablist" aria-label="Pilih skenario perjalanan layanan">
                <template x-for="sc in Object.values(scenarios)" :key="sc.id">
                    <button
                        type="button"
                        role="tab"
                        :aria-selected="(activeId === sc.id).toString()"
                        @click="activeId = sc.id"
                        class="min-h-[44px] rounded-xl border px-4 py-2 text-[0.875rem] font-bold transition-all"
                        :class="activeId === sc.id
                            ? 'border-[#073D30] bg-[#073D30] text-white shadow-sm'
                            : 'border-[#142B24]/14 bg-white text-[#3B524A] hover:border-[#087F5B] hover:text-[#073D30]'"
                        x-text="sc.label"
                    ></button>
                </template>
            </div>
        </div>

        {{-- Summary Banner for Active Journey --}}
        <div class="mt-8 flex flex-col justify-between gap-4 rounded-2xl border border-[#087F5B]/20 bg-white px-5 py-4 shadow-xs sm:flex-row sm:items-center sm:px-6">
            <div>
                <p class="text-[0.8125rem] font-semibold text-[#087F5B]" x-text="current().tagline"></p>
                <p class="font-mono-num mt-1 text-[0.9375rem] font-bold text-[#142B24]">
                    Estimasi biaya resmi: <span class="text-[#073D30]" x-text="current().totalFee"></span>
                </p>
            </div>
            <div class="flex flex-wrap gap-2.5">
                <a :href="current().primaryUrl" class="civic-btn-primary px-4 py-2 text-[0.875rem]">
                    <span x-text="current().primaryLabel"></span>
                    <i data-lucide="arrow-right" class="h-4 w-4"></i>
                </a>
                <a :href="current().secondaryUrl" class="civic-btn-secondary px-4 py-2 text-[0.875rem]">
                    <span x-text="current().secondaryLabel"></span>
                </a>
            </div>
        </div>

        {{-- Connected Checkpoint Cards --}}
        <div class="relative mt-6">
            {{-- Horizontal architectural connector rail on desktop --}}
            <div class="pointer-events-none absolute top-11 right-16 left-16 hidden h-[2px] border-t-2 border-dashed border-[#087F5B]/35 lg:block" aria-hidden="true"></div>

            <div
                class="grid grid-cols-1 gap-5"
                :class="current().steps.length === 2 ? 'lg:grid-cols-2' : 'lg:grid-cols-3'"
            >
                <template x-for="(step, idx) in current().steps" :key="idx">
                    <article class="civic-card relative flex flex-col justify-between p-6">
                        <div>
                            <div class="flex items-center justify-between gap-3">
                                <div class="flex items-center gap-3">
                                    <span class="font-mono-num flex h-10 w-10 shrink-0 items-center justify-center rounded-2xl bg-[#073D30] text-[0.9375rem] font-extrabold text-white shadow-xs">
                                        <span x-text="idx + 1"></span>
                                    </span>
                                    <div>
                                        <p class="text-[0.72rem] font-bold tracking-[0.04em] text-[#087F5B] uppercase" x-text="`Tahap ${idx + 1}`"></p>
                                        <p class="text-[0.8125rem] font-semibold text-[#4C635B]" x-text="step.agency"></p>
                                    </div>
                                </div>
                                <span
                                    class="font-mono-num rounded-lg px-2.5 py-1 text-[0.75rem] font-bold"
                                    :class="step.fee.includes('Rp 0') ? 'bg-[#E5F5ED] text-[#073D30]' : 'bg-[#FBF3E1] text-[#8A5A10]'"
                                    x-text="step.fee"
                                ></span>
                            </div>

                            <h3 class="mt-4 text-[1.15rem] font-bold text-[#142B24]" x-text="step.title"></h3>
                            <p class="mt-1 text-[0.78rem] font-medium text-[#5E756D]">
                                Dasar hukum: <span x-text="step.legal"></span> · <span x-text="step.sla"></span>
                            </p>

                            <ul class="mt-4 space-y-2 border-t border-[#142B24]/[0.08] pt-4">
                                <template x-for="(req, rIdx) in step.reqs" :key="rIdx">
                                    <li class="flex items-start gap-2.5 text-[0.875rem] leading-snug text-[#142B24]">
                                        <span class="mt-0.5 flex h-4.5 w-4.5 shrink-0 items-center justify-center rounded-full bg-[#E5F5ED] text-[0.7rem] font-bold text-[#073D30]">✓</span>
                                        <span x-text="req"></span>
                                    </li>
                                </template>
                            </ul>
                        </div>

                        <div class="mt-5 rounded-xl border border-[#D6A44A]/35 bg-[#FBF3E1]/55 px-3.5 py-2.5 text-[0.8rem] leading-relaxed text-[#5C4112]">
                            <strong class="font-bold">Info Anti-Pungli:</strong>
                            <span x-text="step.tip"></span>
                        </div>
                    </article>
                </template>
            </div>
        </div>
    </div>
</section>
