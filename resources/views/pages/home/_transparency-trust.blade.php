{{-- SECTION 05: SAKA AI, TRANSPARANSI HUKUM & AKSES INKLUSIF --}}
@php
    $legalRefs = [
        ['code' => 'UU No. 24 Tahun 2013 (Pasal 79A)', 'desc' => 'Pengurusan dan penerbitan dokumen kependudukan (e-KTP, KK, Akta) tidak dipungut biaya (Rp 0).'],
        ['code' => 'Perpres No. 96 Tahun 2018', 'desc' => 'Cetak ulang e-KTP hilang/rusak tanpa pengantar RT/RW.'],
        ['code' => 'PP No. 76 Tahun 2020', 'desc' => 'Tarif resmi PNBP di lingkungan Polri (SIM, STNK, dan SKCK).'],
        ['code' => 'PP No. 28 Tahun 2019 & PP No. 5/2021', 'desc' => 'Tarif resmi keimigrasian (Paspor) serta penerbitan NIB UMKM gratis via OSS.'],
    ];
@endphp

<section data-reveal class="bg-white py-24 sm:py-32 lg:py-36">
    <div class="mx-auto max-w-7xl px-6 sm:px-10 lg:px-12">
        <div class="grid grid-cols-1 gap-14 lg:grid-cols-12 lg:gap-16">
            {{-- Left: Saka AI + Inclusive Access + Privacy --}}
            <div class="lg:col-span-5">
                <p class="text-[0.8rem] font-bold tracking-[0.08em] text-[#087F5B] uppercase">Transparansi &amp; Pendampingan</p>
                <h2 class="civic-headline-section mt-3">
                    Berbasis aturan resmi, ramah semua usia
                </h2>
                <p class="mt-4 text-[1rem] leading-[1.75] text-[#4C635B]">
                    SAKPINTU tidak menggantikan loket instansi pemerintah. Kami hadir sebagai alat bantu kesiapan warga - lengkap dengan pemandu <strong class="text-[#142B24]">Saka AI &amp; Agen CS</strong>, <strong class="text-[#142B24]">Paket Keluarga</strong> tanpa login untuk orang tua, dan <strong class="text-[#142B24]">Mode Nyaman</strong>.
                </p>

                <div class="mt-8 flex flex-wrap gap-3">
                    <button
                        type="button"
                        @click="$dispatch('open-sakpintu-chat')"
                        class="civic-btn-primary px-6 py-3 text-[0.9rem]"
                    >
                        <i data-lucide="message-circle" class="h-4 w-4"></i>
                        <span>Tanya Saka AI &amp; CS</span>
                    </button>
                    <a
                        href="{{ url('/paket-keluarga/demo-lansia-mpp') }}"
                        class="civic-btn-secondary px-5 py-3 text-[0.9rem]"
                    >
                        <span>Lihat Paket Keluarga</span>
                    </a>
                </div>

                <ul class="mt-10 space-y-3 border-t border-[#142B24]/10 pt-8 text-[0.875rem] leading-relaxed text-[#4C635B]">
                    <li class="flex items-start gap-2.5">
                        <i data-lucide="check" class="mt-1 h-4 w-4 shrink-0 text-[#087F5B]"></i>
                        <span>Foto KTP/KK pada Cek Berkas diproses 100% di browser (0 KB diunggah).</span>
                    </li>
                    <li class="flex items-start gap-2.5">
                        <i data-lucide="check" class="mt-1 h-4 w-4 shrink-0 text-[#087F5B]"></i>
                        <span>Pengaduan resmi diteruskan ke SP4N-LAPOR! &amp; Ombudsman RI.</span>
                    </li>
                </ul>
            </div>

            {{-- Right: Clean Legal Ledger (Hairline Dividers Instead of Heavy Cards) --}}
            <div class="lg:col-span-7">
                <div class="divide-y divide-[#142B24]/10 rounded-3xl border border-[#142B24]/12 bg-[#FAF9F5] px-7 py-3 sm:px-9">
                    @foreach ($legalRefs as $ref)
                        <div class="py-6">
                            <p class="font-mono-num text-[0.84rem] font-bold text-[#087F5B]">{{ $ref['code'] }}</p>
                            <p class="mt-1.5 text-[0.9375rem] leading-relaxed text-[#3B524A]">{{ $ref['desc'] }}</p>
                        </div>
                    @endforeach
                </div>

                <div class="mt-6 flex flex-wrap items-center justify-between gap-4 px-2">
                    <p class="text-[0.84rem] font-medium text-[#5E756D]">Kanal pengawasan resmi Republik Indonesia:</p>
                    <div class="flex flex-wrap items-center gap-5 text-[0.84rem] font-bold text-[#073D30]">
                        <a href="https://www.lapor.go.id/" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1.5 underline decoration-[#073D30]/30 underline-offset-4 hover:text-[#087F5B]">
                            SP4N-LAPOR! <i data-lucide="external-link" class="h-3.5 w-3.5"></i>
                        </a>
                        <a href="https://ombudsman.go.id/" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1.5 underline decoration-[#073D30]/30 underline-offset-4 hover:text-[#087F5B]">
                            Ombudsman RI <i data-lucide="external-link" class="h-3.5 w-3.5"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
