{{-- ACT 06: EDITORIAL CITIZEN MOMENTS & PAKET KELUARGA (Compact Interactive Switcher) --}}
@php
    $citizenMoments = [
        [
            'id' => 'dompet',
            'tag' => 'Dompet & KTP Hilang',
            'title' => 'Mengurus ulang dokumen tanpa panik',
            'desc' => 'Menyusun urutan Polsek → Dukcapil → Satpas dalam satu rencana harian sehingga tidak ditolak karena kurang STPLK.',
            'image' => asset('images/hero-citizen.jpg'),
            'alt' => 'Ilustrasi warga menyiapkan berkas pengganti dompet hilang',
            'steps' => ['Buat STPLK gratis Rp 0 di Polsek', 'Cetak ulang e-KTP tanpa pengantar RT/RW', 'Lanjut cetak SIM C di Satpas'],
            'ctaLabel' => 'Coba Dompet Ajaib',
            'ctaUrl' => route('dompet.ajaib'),
        ],
        [
            'id' => 'komuter',
            'tag' => 'Pekerja & Komuter',
            'title' => 'Perpanjang SIM sebelum habis izin cuti',
            'desc' => 'Mengecek tarif resmi PP 76/2020 (Rp 75.000), jam loket, dan rute klinik kesehatan ke Satpas terdekat sebelum izin kantor.',
            'image' => asset('images/offices/satpas.jpg'),
            'alt' => 'Ilustrasi kantor Satpas SIM untuk pekerja',
            'steps' => ['Cek tarif resmi PNBP Rp 75.000', 'Lihat rute Klinik → Satpas di Peta', 'Siapkan foto berkas ≤200KB'],
            'ctaLabel' => 'Lihat Alur SIM',
            'ctaUrl' => route('diagnose', ['layanan' => 'sim-perpanjang']),
        ],
        [
            'id' => 'keluarga',
            'tag' => 'Orang Tua & Keluarga',
            'title' => 'Membantu orang tua ke loket dengan tenang',
            'desc' => 'Anak menyiapkan Paket Keluarga tanpa login - orang tua cukup dengar panduan suara Bahasa Ibu & tunjukkan kartu besar ke petugas.',
            'image' => asset('images/offices/dukcapil.jpg'),
            'alt' => 'Ilustrasi kunjungan layanan Dukcapil bersama keluarga',
            'steps' => ['Siapkan tautan Paket Keluarga tanpa login', 'Aktifkan panduan suara Bahasa Ibu', 'Gunakan Mode Nyaman huruf besar'],
            'ctaLabel' => 'Lihat Paket Keluarga',
            'ctaUrl' => url('/paket-keluarga/demo-lansia-mpp'),
        ],
        [
            'id' => 'umkm',
            'tag' => 'Pelaku UMKM',
            'title' => 'Mengurus izin usaha NIB gratis Rp 0',
            'desc' => 'Memahami dokumen OSS risiko rendah dan memilih loket pendampingan resmi MPP gratis tanpa terjerat biro jasa ilegal.',
            'image' => asset('images/offices/mpp.jpg'),
            'alt' => 'Ilustrasi Mal Pelayanan Publik untuk UMKM',
            'steps' => ['Verifikasi NIK e-KTP & email aktif', 'Pilih kode KBLI risiko rendah', 'Terbitkan NIB digital Rp 0 di hari sama'],
            'ctaLabel' => 'Panduan NIB UMKM',
            'ctaUrl' => route('diagnose', ['layanan' => 'nib-umkm']),
        ],
    ];
@endphp

<section
    data-reveal
    x-data='{
        activeId: "dompet",
        moments: @json($citizenMoments),
        current() { return this.moments.find((m) => m.id === this.activeId) || this.moments[0]; }
    }'
    class="bg-[#FAF9F5] py-14 sm:py-18 lg:py-22"
>
    <div class="mx-auto max-w-7xl px-4 sm:px-8 lg:px-12">
        <div class="flex flex-col justify-between gap-4 md:flex-row md:items-end">
            <div class="max-w-2xl">
                <p class="civic-kicker">Inklusif Lintas Generasi</p>
                <h2 class="civic-headline-section mt-2.5">
                    Hadir di momen penting keseharian masyarakat Indonesia
                </h2>
            </div>
            <span class="inline-flex shrink-0 self-start rounded-full border border-[#142B24]/12 bg-white px-3.5 py-1.5 text-[0.75rem] font-semibold text-[#5E756D] md:self-auto">
                Skenario ilustratif · Bukan testimoni fiktif
            </span>
        </div>

        <div class="mt-8 grid grid-cols-1 gap-6 lg:grid-cols-12">
            {{-- Left: Interactive Scenario Selector --}}
            <div class="space-y-2.5 lg:col-span-5" role="tablist" aria-label="Pilih skenario warga">
                <template x-for="(m, idx) in moments" :key="m.id">
                    <button
                        type="button"
                        role="tab"
                        :aria-selected="(activeId === m.id).toString()"
                        @click="activeId = m.id"
                        class="flex w-full items-start justify-between gap-3 rounded-2xl border p-4 text-left transition-all"
                        :class="activeId === m.id
                            ? 'border-[#087F5B] bg-white shadow-[0_14px_32px_-16px_rgba(7,61,48,0.18)]'
                            : 'border-[#142B24]/10 bg-white/60 hover:border-[#087F5B]/40 hover:bg-white'"
                    >
                        <div class="min-w-0">
                            <span
                                class="text-[0.72rem] font-bold tracking-wide uppercase"
                                :class="activeId === m.id ? 'text-[#087F5B]' : 'text-[#5E756D]'"
                                x-text="`0${idx + 1} · ${m.tag}`"
                            ></span>
                            <h3 class="mt-1 text-[1rem] font-bold text-[#142B24]" x-text="m.title"></h3>
                        </div>
                        <span
                            class="mt-1 flex h-7 w-7 shrink-0 items-center justify-center rounded-full text-[0.75rem] font-bold transition-colors"
                            :class="activeId === m.id ? 'bg-[#073D30] text-white' : 'bg-[#F4F2EA] text-[#5E756D]'"
                        >→</span>
                    </button>
                </template>
            </div>

            {{-- Right: Active Moment Editorial Preview --}}
            <div class="lg:col-span-7">
                <div class="civic-card overflow-hidden">
                    <div class="grid grid-cols-1 md:grid-cols-12">
                        <div class="relative aspect-[16/10] bg-[#E8E5DA] md:col-span-5 md:aspect-auto">
                            <img
                                :src="current().image"
                                :alt="current().alt"
                                loading="lazy"
                                class="h-full w-full object-cover"
                            >
                            <span class="absolute top-3 left-3 rounded-lg bg-[#073D30]/90 px-2.5 py-1 text-[0.72rem] font-bold text-white backdrop-blur-xs" x-text="current().tag"></span>
                        </div>
                        <div class="flex flex-col justify-between p-6 md:col-span-7">
                            <div>
                                <h3 class="text-[1.25rem] leading-snug font-bold text-[#142B24]" x-text="current().title"></h3>
                                <p class="mt-2 text-[0.875rem] leading-relaxed text-[#4C635B]" x-text="current().desc"></p>

                                <ul class="mt-4 space-y-2 border-t border-[#142B24]/[0.08] pt-4">
                                    <template x-for="(step, sIdx) in current().steps" :key="sIdx">
                                        <li class="flex items-center gap-2.5 text-[0.82rem] font-medium text-[#142B24]">
                                            <span class="font-mono-num flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-[#E5F5ED] text-[0.68rem] font-bold text-[#073D30]" x-text="sIdx + 1"></span>
                                            <span x-text="step"></span>
                                        </li>
                                    </template>
                                </ul>
                            </div>

                            <div class="mt-6">
                                <a :href="current().ctaUrl" class="civic-btn-primary px-5 py-2.5 text-[0.875rem]">
                                    <span x-text="current().ctaLabel"></span>
                                    <i data-lucide="arrow-right" class="h-4 w-4"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
