{{-- SECTION 04: NUSANTARA HERITAGE FEATURE STAGE (Sogan & Jati Palette, 1 Spacious Interactive Stage) --}}
<section
    data-reveal
    x-data="{
        ...bentoEcosystem(),
        activeTool: 'dompet',
        tools: [
            { key: 'dompet', no: '01', name: 'Dompet Ajaib 3D', tag: 'Susun urutan dokumen hilang otomatis' },
            { key: 'berkas', no: '02', name: 'Cek & Kompres Foto Berkas', tag: 'Deteksi buram & kompres ≤200KB di perangkat' },
            { key: 'surat', no: '03', name: 'Studio Surat Resmi A4', tag: 'Template surat pernyataan siap cetak gratis' },
            { key: 'radar', no: '04', name: 'Radar Anti-Pungli', tag: 'Hitung selisih tarif resmi & buat laporan' },
            { key: 'edukasi', no: '05', name: 'Edukasi & Titip Urus', tag: 'Panduan hak warga & Paket Keluarga tanpa login' },
        ]
    }"
    class="relative overflow-hidden border-y border-[#1F1812]/10 bg-[#F4EFE6] py-24 sm:py-32 lg:py-36"
>
    <div class="mx-auto max-w-7xl px-6 sm:px-10 lg:px-12">
        {{-- Editorial Header --}}
        <div class="flex flex-col justify-between gap-6 border-b border-[#1F1812]/12 pb-10 lg:flex-row lg:items-end">
            <div class="max-w-2xl">
                <p class="text-[0.8125rem] font-semibold tracking-[0.08em] text-[#8C5E1A] uppercase">
                    Ekosistem Alat Warga · Ruang Pendopo
                </p>
                <h2 class="mt-3 font-sans text-[2rem] leading-[1.12] font-semibold tracking-[-0.025em] text-[#1F1812] sm:text-[2.65rem]">
                    Dirancang khusus agar warga datang ke loket dengan tenang.
                </h2>
            </div>
            <p class="max-w-md text-[0.95rem] leading-relaxed text-[#57493A]">
                Lima alat bantu interaktif untuk mencegah penolakan berkas, kebingungan urutan loket, hingga praktik pungutan liar.
            </p>
        </div>

        {{-- 4-Col Clean Selector + 8-Col Spacious Sogan/Jati Interactive Stage --}}
        <div class="mt-12 grid grid-cols-1 items-start gap-10 lg:grid-cols-12 lg:gap-14">

            {{-- LEFT (4 Cols): Hairline Feature Selector --}}
            <div class="divide-y divide-[#1F1812]/12 lg:col-span-4" role="tablist" aria-label="Pilih alat warga SAKPINTU">
                <template x-for="t in tools" :key="t.key">
                    <button
                        type="button"
                        role="tab"
                        :aria-selected="(activeTool === t.key).toString()"
                        @click="activeTool = t.key"
                        class="group flex w-full items-start justify-between gap-4 py-5 text-left transition-colors"
                    >
                        <div class="flex min-w-0 items-baseline gap-4">
                            <span
                                class="font-mono-num text-[0.84rem] font-bold transition-colors"
                                :class="activeTool === t.key ? 'text-[#9A6B21]' : 'text-[#8C7B6B] group-hover:text-[#1F1812]'"
                                x-text="t.no"
                            ></span>
                            <div class="min-w-0">
                                <p
                                    class="text-[1.0625rem] font-semibold tracking-tight transition-colors"
                                    :class="activeTool === t.key ? 'text-[#1F1812]' : 'text-[#4A3D31] group-hover:text-[#1F1812]'"
                                    x-text="t.name"
                                ></p>
                                <p class="mt-1 text-[0.82rem] leading-snug text-[#6E5E4F]" x-text="t.tag"></p>
                            </div>
                        </div>
                        <i
                            data-lucide="arrow-right"
                            class="mt-1 h-4 w-4 shrink-0 transition-transform"
                            :class="activeTool === t.key ? 'translate-x-1 text-[#9A6B21]' : 'text-[#8C7B6B]/40 group-hover:text-[#1F1812]'"
                        ></i>
                    </button>
                </template>
            </div>

            {{-- RIGHT (8 Cols): 1 Spacious Sogan / Deep Jati Interactive Stage --}}
            <div class="lg:col-span-8">
                <div class="civic-kawung-dark relative overflow-hidden rounded-3xl border border-[#C89B3C]/25 bg-[#1F1812] p-8 text-[#FAF7F0] shadow-[0_30px_70px_-25px_rgba(31,24,18,0.45)] sm:p-12">
                    <div class="bento-orb-drift pointer-events-none absolute -top-24 -right-24 h-72 w-72 rounded-full bg-[#C89B3C]/12 blur-3xl" aria-hidden="true"></div>

                    {{-- STAGE 1: DOMPET AJAIB 3D (Real Blender GLB 3D Model + Interactive Cards) --}}
                    <div x-show="activeTool === 'dompet'" class="relative grid grid-cols-1 items-center gap-8 md:grid-cols-12">
                        <div class="md:col-span-6">
                            <p class="font-mono-num text-[0.75rem] font-bold tracking-[0.08em] text-[#D6A44A] uppercase">01 · Model 3D Blender · Interaktif</p>
                            <h3 class="mt-3 text-[1.65rem] leading-[1.15] font-semibold tracking-tight text-white">
                                Dompet Ajaib 3D
                            </h3>
                            <p class="mt-4 text-[0.95rem] leading-[1.75] text-[#E6DFD3]">
                                Ketuk kartu identitas yang hilang tanpa mengetik panjang. Urutan instansi tersusun otomatis, lengkap dengan simulasi rute kota 20 detik.
                            </p>

                            <div class="mt-5 space-y-2">
                                <template x-for="card in walletCards" :key="card.key">
                                    <button
                                        type="button"
                                        @click="toggleWalletCard(card.key)"
                                        :aria-pressed="selectedCards.includes(card.key).toString()"
                                        class="flex w-full items-center justify-between rounded-xl border px-3.5 py-2.5 text-left transition-all"
                                        :class="selectedCards.includes(card.key)
                                            ? 'border-[#D6A44A] bg-white/10 text-white'
                                            : 'border-white/12 bg-white/[0.03] text-[#C8B9A6] hover:border-white/25'"
                                    >
                                        <span class="text-[0.875rem] font-semibold" x-text="card.title"></span>
                                        <span
                                            class="font-mono-num rounded-md px-2 py-0.5 text-[0.7rem] font-bold"
                                            :class="selectedCards.includes(card.key) ? 'bg-[#D6A44A] text-[#1F1812]' : 'bg-white/10 text-white/70'"
                                            x-text="selectedCards.includes(card.key) ? `Tahap ${card.order}` : 'Pilih'"
                                        ></span>
                                    </button>
                                </template>
                            </div>

                            <div class="mt-6 flex flex-wrap items-center gap-4">
                                <a
                                    href="{{ route('dompet.ajaib') }}"
                                    class="inline-flex min-h-[46px] items-center gap-2 rounded-xl bg-[#D6A44A] px-5 py-2.5 text-[0.875rem] font-bold text-[#1F1812] transition-colors hover:bg-[#E5B860]"
                                >
                                    <span>Buka Dompet Ajaib 3D</span>
                                    <i data-lucide="arrow-right" class="h-4 w-4"></i>
                                </a>
                                <span class="font-mono-num text-[0.8rem] text-[#C8B9A6]">
                                    <span x-text="selectedCards.length"></span> kartu dipilih
                                </span>
                            </div>
                        </div>

                        {{-- Real Blender 5.2.2 GLB 3D Viewer (Drag to Orbit 360°) --}}
                        <div class="md:col-span-6" x-data="pendopoStage3D('{{ asset('models/sakpintu-pendopo.glb') }}')">
                            <div class="relative h-[300px] w-full overflow-hidden rounded-2xl border border-[#D6A44A]/20 bg-black/25 sm:h-[340px]">
                                <div x-ref="pendopoCanvas" class="h-full w-full cursor-grab active:cursor-grabbing" aria-label="Model 3D Gerbang Pendopo & Kartu Layanan SAKPINTU"></div>
                                <span class="pointer-events-none absolute right-3 bottom-3 rounded-full border border-white/15 bg-black/45 px-3 py-1 text-[0.7rem] font-medium text-[#E6DFD3] backdrop-blur-xs">
                                    Seret untuk putar 3D
                                </span>
                            </div>
                        </div>
                    </div>

                    {{-- STAGE 2: CEK & KOMPRES FOTO BERKAS --}}
                    <div x-show="activeTool === 'berkas'" x-cloak class="relative grid grid-cols-1 items-center gap-10 md:grid-cols-12">
                        <div class="md:col-span-6">
                            <p class="font-mono-num text-[0.75rem] font-bold tracking-[0.08em] text-[#D6A44A] uppercase">02 · Privasi 100% Lokal</p>
                            <h3 class="mt-3 text-[1.65rem] leading-[1.15] font-semibold tracking-tight text-white">
                                Cek &amp; Kompres Foto Berkas
                            </h3>
                            <p class="mt-4 text-[0.95rem] leading-[1.75] text-[#E6DFD3]">
                                Deteksi foto buram (Laplacian blur) dan kompres otomatis ≤200KB langsung di browser via HTML5 Canvas - foto KTP Anda tidak pernah diunggah ke server.
                            </p>
                            <div class="mt-8">
                                <a
                                    href="{{ route('inspector') }}"
                                    data-ai-guide="home-card-berkas"
                                    class="inline-flex min-h-[46px] items-center gap-2 rounded-xl bg-[#D6A44A] px-5 py-2.5 text-[0.875rem] font-bold text-[#1F1812] transition-colors hover:bg-[#E5B860]"
                                >
                                    <span>Periksa Foto Berkas Sekarang</span>
                                    <i data-lucide="arrow-right" class="h-4 w-4"></i>
                                </a>
                            </div>
                        </div>

                        <div class="md:col-span-6">
                            <div class="relative overflow-hidden rounded-2xl border border-white/15 bg-black/30 p-6">
                                <div class="civic-scan-beam pointer-events-none absolute inset-x-4 top-4 z-10 h-0.5 bg-gradient-to-r from-transparent via-[#D6A44A] to-transparent shadow-[0_0_14px_2px_rgba(214,164,74,0.65)]" aria-hidden="true"></div>
                                <div class="flex items-center justify-between text-[0.84rem]">
                                    <span class="font-semibold text-white">contoh-berkas-ktp.jpg</span>
                                    <span class="font-mono-num text-[#C8B9A6] line-through">2.4 MB</span>
                                </div>
                                <div class="mt-5 space-y-3">
                                    <div class="flex justify-between text-[0.8rem]">
                                        <span class="text-[#C8B9A6]">Ketajaman Laplacian</span>
                                        <span class="font-bold text-[#D6A44A]">Tajam · Lolos</span>
                                    </div>
                                    <div class="h-2 overflow-hidden rounded-full bg-white/10">
                                        <div class="h-full w-[92%] rounded-full bg-[#D6A44A]"></div>
                                    </div>
                                    <div class="font-mono-num flex justify-between pt-2 text-[0.8rem] text-[#E6DFD3]">
                                        <span>Upload server: 0 KB</span>
                                        <span class="font-bold text-white">Hasil: 148 KB</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- STAGE 3: STUDIO SURAT RESMI A4 --}}
                    <div x-show="activeTool === 'surat'" x-cloak class="relative grid grid-cols-1 items-center gap-10 md:grid-cols-12">
                        <div class="md:col-span-6">
                            <p class="font-mono-num text-[0.75rem] font-bold tracking-[0.08em] text-[#D6A44A] uppercase">03 · Siap Cetak A4 Gratis</p>
                            <h3 class="mt-3 text-[1.65rem] leading-[1.15] font-semibold tracking-tight text-white">
                                Studio Surat Resmi A4
                            </h3>
                            <p class="mt-4 text-[0.95rem] leading-[1.75] text-[#E6DFD3]">
                                Susun surat pernyataan rapi standar A4 siap cetak atau simpan PDF gratis - tanpa perlu membayar jasa pengetikan di sekitar kantor layanan.
                            </p>
                            <div class="mt-5 flex flex-wrap gap-2">
                                <button type="button" @click="letterTemplate = 'kehilangan'" class="rounded-lg px-3 py-1.5 text-[0.78rem] font-semibold transition-colors" :class="letterTemplate === 'kehilangan' ? 'bg-white text-[#1F1812]' : 'bg-white/10 text-[#E6DFD3] hover:bg-white/20'">Kehilangan</button>
                                <button type="button" @click="letterTemplate = 'kuasa'" class="rounded-lg px-3 py-1.5 text-[0.78rem] font-semibold transition-colors" :class="letterTemplate === 'kuasa' ? 'bg-white text-[#1F1812]' : 'bg-white/10 text-[#E6DFD3] hover:bg-white/20'">Kuasa</button>
                                <button type="button" @click="letterTemplate = 'domisili'" class="rounded-lg px-3 py-1.5 text-[0.78rem] font-semibold transition-colors" :class="letterTemplate === 'domisili' ? 'bg-white text-[#1F1812]' : 'bg-white/10 text-[#E6DFD3] hover:bg-white/20'">Domisili</button>
                            </div>
                            <div class="mt-7">
                                <a
                                    :href="letters[letterTemplate].url"
                                    data-ai-guide="home-card-surat"
                                    class="inline-flex min-h-[46px] items-center gap-2 rounded-xl bg-[#D6A44A] px-5 py-2.5 text-[0.875rem] font-bold text-[#1F1812] transition-colors hover:bg-[#E5B860]"
                                >
                                    <span>Buat &amp; Cetak Surat A4 Gratis</span>
                                    <i data-lucide="arrow-right" class="h-4 w-4"></i>
                                </a>
                            </div>
                        </div>

                        <div class="md:col-span-6">
                            <div class="bento-paper-stack rounded-2xl bg-[#FAF7F0] p-6 text-[#1F1812] shadow-2xl">
                                <p class="font-mono-num text-[0.75rem] font-bold tracking-[0.04em] text-[#8C5E1A]" x-text="letters[letterTemplate].title"></p>
                                <p class="mt-1 text-[0.78rem] text-[#57493A]" x-text="letters[letterTemplate].subtitle"></p>
                                <ul class="mt-4 space-y-2 border-t border-dashed border-[#1F1812]/15 pt-4">
                                    <template x-for="(ln, i) in letters[letterTemplate].lines" :key="i">
                                        <li class="flex items-center gap-2.5 text-[0.84rem] text-[#3B3025]">
                                            <span class="h-1.5 w-1.5 rounded-full bg-[#9A6B21]"></span>
                                            <span x-text="ln"></span>
                                        </li>
                                    </template>
                                </ul>
                            </div>
                        </div>
                    </div>

                    {{-- STAGE 4: RADAR ANTI-PUNGLI --}}
                    <div x-show="activeTool === 'radar'" x-cloak class="relative grid grid-cols-1 items-center gap-10 md:grid-cols-12">
                        <div class="md:col-span-6">
                            <p class="font-mono-num text-[0.75rem] font-bold tracking-[0.08em] text-[#D6A44A] uppercase">04 · Transparansi Tarif</p>
                            <h3 class="mt-3 text-[1.65rem] leading-[1.15] font-semibold tracking-tight text-white">
                                Radar Anti-Pungli
                            </h3>
                            <p class="mt-4 text-[0.95rem] leading-[1.75] text-[#E6DFD3]">
                                Bandingkan biaya yang diminta di loket dengan tarif resmi UU/PP dan siapkan laporan resmi ke SP4N-LAPOR! atau Portal Warga.
                            </p>
                            <div class="mt-8">
                                <a
                                    href="{{ route('radar') }}"
                                    data-ai-guide="home-card-radar"
                                    class="inline-flex min-h-[46px] items-center gap-2 rounded-xl bg-[#D6A44A] px-5 py-2.5 text-[0.875rem] font-bold text-[#1F1812] transition-colors hover:bg-[#E5B860]"
                                >
                                    <span>Buka Kalkulator Pungli</span>
                                    <i data-lucide="arrow-right" class="h-4 w-4"></i>
                                </a>
                            </div>
                        </div>

                        <div class="md:col-span-6">
                            <div class="rounded-2xl border border-white/15 bg-black/30 p-6">
                                <label for="bento-asked-input" class="block text-[0.8125rem] font-medium text-[#E6DFD3]">
                                    Simulasi: diminta di loket e-KTP (Tarif resmi Rp 0)
                                </label>
                                <div class="mt-3 flex items-center gap-3">
                                    <span class="font-mono-num text-[0.95rem] font-bold text-[#C8B9A6]">Rp</span>
                                    <input
                                        id="bento-asked-input"
                                        type="number"
                                        min="0"
                                        step="10000"
                                        x-model.number="calcAsked"
                                        class="font-mono-num min-h-[46px] w-full rounded-xl border border-white/20 bg-white/10 px-4 py-2 text-[1rem] font-bold text-white focus:border-[#D6A44A] focus:outline-none"
                                    >
                                </div>
                                <div class="mt-4 flex items-center justify-between rounded-xl px-4 py-3 text-[0.875rem]" :class="pungliDelta() > 0 ? 'bg-[#9B1C1C]/35 text-[#FECACA]' : 'bg-[#087F5B]/35 text-[#C3EBDA]'">
                                    <span class="font-semibold" x-text="pungliDelta() > 0 ? 'Indikasi selisih pungli:' : 'Sesuai tarif resmi:'"></span>
                                    <span class="font-mono-num font-extrabold" x-text="formatRp(pungliDelta())"></span>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- STAGE 5: EDUKASI & TITIP URUS --}}
                    <div x-show="activeTool === 'edukasi'" x-cloak class="relative grid grid-cols-1 items-center gap-10 md:grid-cols-12">
                        <div class="md:col-span-7">
                            <p class="font-mono-num text-[0.75rem] font-bold tracking-[0.08em] text-[#D6A44A] uppercase">05 · Ramah Semua Usia</p>
                            <h3 class="mt-3 text-[1.65rem] leading-[1.15] font-semibold tracking-tight text-white">
                                Edukasi &amp; Titip Urus Keluarga
                            </h3>
                            <p class="mt-4 text-[0.95rem] leading-[1.75] text-[#E6DFD3]">
                                {{ $stats['education_modules'] ?? 13 }} modul hak warga, simulasi Civic Quest, dan paket tautan huruf besar ramah orang tua tanpa login - dilengkapi suara Bahasa Indonesia, Jawa, &amp; Sunda.
                            </p>
                        </div>

                        <div class="space-y-3 md:col-span-5">
                            <a href="{{ route('edukasi.index') }}" class="flex items-center justify-between rounded-xl border border-white/15 bg-white/10 px-5 py-4 text-[0.9rem] font-semibold text-white transition-colors hover:bg-white/15">
                                <span>Pusat Edukasi ({{ $stats['education_modules'] ?? 13 }} modul)</span>
                                <i data-lucide="arrow-right" class="h-4 w-4 text-[#D6A44A]"></i>
                            </a>
                            <a href="{{ url('/paket-keluarga/demo-lansia-mpp') }}" class="flex items-center justify-between rounded-xl border border-[#D6A44A]/40 bg-[#D6A44A]/15 px-5 py-4 text-[0.9rem] font-semibold text-[#FBF3E1] transition-colors hover:bg-[#D6A44A]/25">
                                <span>Contoh Paket Keluarga</span>
                                <i data-lucide="arrow-right" class="h-4 w-4 text-[#D6A44A]"></i>
                            </a>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</section>
