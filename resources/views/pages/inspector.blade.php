@extends(request()->routeIs('portal.warga.*') ? 'layouts.warga' : 'layouts.app')

@section('title', 'Inspektor & Kompresor Berkas On-Device - SAKPINTU')

@section('content')
    @if (request()->routeIs('portal.warga.*'))
        <div
            x-data="documentInspector({
                itemId: @js($itemId),
                returnTo: @js($returnTo),
            })"
            class="mx-auto w-full max-w-[1280px] space-y-5 px-4 pt-6 pb-20 sm:px-6 lg:px-8"
        >
            <header class="flex flex-wrap items-end justify-between gap-4">
                <div class="space-y-1">
                    <h1 class="text-[1.45rem] leading-tight font-bold tracking-[-0.025em] text-[#111827] sm:text-[1.65rem]">
                        Cek &amp; Kompres Foto Berkas
                    </h1>
                    <p class="text-[0.86rem] text-[#6B7280]">
                        Pemeriksa kualitas berkas on-device - cek ketajaman, pencahayaan, dan kompres ukuran langsung di perangkat.
                    </p>
                </div>
                <span class="inline-flex items-center gap-2 rounded-xl border border-[#007E44]/20 bg-[#EDF7F2] px-3.5 py-2 text-[0.8rem] font-semibold text-[#006636]">
                    <i data-lucide="shield-check" class="h-4 w-4 text-[#007E44]"></i>
                    100% lokal di perangkat
                </span>
            </header>
    @else
        <section class="border-b border-[#17191A]/[0.08] bg-[#F2F1EC]">
            <div class="mx-auto max-w-7xl px-6 py-8 sm:px-10 sm:py-10 lg:px-12 lg:py-12">
                <div class="flex flex-wrap items-end justify-between gap-4">
                    <div>
                        <h1 class="text-[1.75rem] leading-[1.12] font-semibold tracking-[-0.025em] text-[#17191A] sm:text-[2.25rem]">
                            Cek &amp; Kompres Foto Berkas
                        </h1>
                    </div>
                    <span class="inline-flex items-center gap-2 rounded-lg border border-[#17191A]/10 bg-white px-3.5 py-2 text-[0.8125rem] font-medium text-[#17191A]">
                        <i data-lucide="shield-check" class="h-4 w-4 text-[#00703C]"></i>
                        100% lokal di perangkat
                    </span>
                </div>
            </div>
        </section>

        <div
            x-data="documentInspector({
                itemId: @js($itemId),
                returnTo: @js($returnTo),
            })"
            class="mx-auto max-w-7xl px-6 py-8 sm:px-10 sm:py-10 lg:px-12 lg:py-12"
        >
    @endif
        @if ($contextService || $returnTo)
            <div class="mb-4 flex flex-wrap items-center justify-between gap-3 rounded-xl border border-[#1D70B8] bg-[#E8F1FA]/50 px-4 py-2.5 text-[0.8rem] text-[#111827]">
                <span>
                    @if ($contextService)
                        Berkas untuk: <strong>{{ $contextService->name }}</strong>
                    @else
                        Pemeriksaan berkas lokal untuk <strong>Lembar Siap ke Loket</strong>
                    @endif
                    <span x-show="itemId && savedToSheet" x-cloak class="ml-1.5 inline-flex items-center rounded-md bg-[#E6F4EC] px-2 py-0.5 text-[0.7rem] font-bold text-[#005A30]">
                        ✓ Hasil teknis tersimpan ke checklist
                    </span>
                </span>
                <a href="{{ $returnTo ?: route('diagnose', ['layanan' => $contextService?->slug]) }}" class="shrink-0 font-bold text-[#005A30] hover:underline">
                    ← Kembali ke Lembar Siap ke Loket
                </a>
            </div>
        @endif

        <div class="grid grid-cols-1 gap-8 lg:grid-cols-12 lg:gap-10">
            <!-- Left (7 cols): Upload FIRST on mobile (iLovePDF style), Preset right below -->
            <div class="flex flex-col gap-6 lg:col-span-7">
                <!-- Portal Preset Selector (2nd on mobile, 1st on desktop) -->
                <div data-ai-guide="inspector-presets" class="order-2 rounded-2xl border border-[#17191A]/[0.08] bg-white p-6 sm:order-1">
                    <p class="text-[0.8125rem] font-medium text-[#4F5659]">Target standar portal</p>
                    <div class="mt-3.5 grid grid-cols-3 gap-3">
                        <template x-for="preset in presets" :key="preset.id">
                            <button
                                type="button"
                                @click="selectPreset(preset.id)"
                                :class="activePreset === preset.id ? 'border-[#00703C] bg-[#EAF4EE] text-[#005A30]' : 'border-[#17191A]/10 bg-[#FAFAF7] text-[#4F5659] hover:text-[#17191A]'"
                                class="rounded-xl border px-3 py-3 text-center transition-colors sm:px-4 sm:text-left"
                            >
                                <span class="block text-[0.8125rem] font-semibold leading-tight sm:text-[0.875rem]" x-text="preset.name"></span>
                                <span class="font-mono-num mt-1 block text-[0.75rem] opacity-80" x-text="'≤' + preset.maxKb + ' KB'"></span>
                            </button>
                        </template>
                    </div>
                </div>

                <!-- Upload / Preview Box (1st on mobile - instant iLovePDF feel!) -->
                <div class="order-1 rounded-2xl border border-[#17191A]/[0.08] bg-white p-6 sm:order-2 sm:p-8">
                    <div
                        x-show="!previewUrl"
                        @dragover.prevent="dragging = true"
                        @dragleave.prevent="dragging = false"
                        @drop.prevent="handleDrop($event)"
                        :class="dragging ? 'border-[#111827] bg-[#E8F1FA]/35' : 'border-black/15 bg-[#F3F2F1]'"
                        class="flex flex-col items-center justify-center rounded-2xl border-2 border-dashed px-5 py-9 text-center transition-colors sm:px-6 sm:py-12"
                    >
                        <span class="flex h-14 w-14 items-center justify-center rounded-2xl border border-[#007E44]/15 bg-[#EDF7F2] text-[#0F4C3A] shadow-2xs">
                            <i data-lucide="upload-cloud" class="h-7 w-7 stroke-[1.75]"></i>
                        </span>
                        <p class="mt-3.5 text-[1rem] font-bold text-[#111827]">Pilih atau Foto Berkas Anda</p>
                        <p class="mt-1 max-w-sm text-[0.8rem] text-[#6B7280]">
                            KTP, KK, Pasfoto, atau Surat (JPG/PNG/WEBP). Langsung dicek & dikompres lokal di perangkat Anda.
                        </p>
                        <div class="mt-5 flex w-full flex-col gap-2 sm:w-auto sm:flex-row sm:flex-wrap sm:items-center sm:justify-center">
                            <label data-ai-guide="inspector-upload-btn" class="btn-gov w-full cursor-pointer px-6 py-3 text-[0.875rem] sm:w-auto">
                                <i data-lucide="image" class="h-4 w-4"></i>
                                Pilih Foto Berkas
                                <input type="file" accept="image/*" @change="handleFileInput($event)" class="hidden">
                            </label>
                            <div class="grid grid-cols-2 gap-2 sm:flex">
                                <button
                                    type="button"
                                    data-ai-guide="inspector-sample-good"
                                    @click="loadSyntheticSample('good')"
                                    class="rounded-lg border border-black/12 bg-white px-3 py-2 text-[0.78rem] font-semibold text-[#111827] hover:bg-gray-50"
                                >
                                    Sampel Tajam
                                </button>
                                <button
                                    type="button"
                                    @click="loadSyntheticSample('bad')"
                                    class="rounded-lg border border-amber-300 bg-amber-50 px-3 py-2 text-[0.78rem] font-semibold text-amber-900 hover:bg-amber-100/70"
                                >
                                    Sampel Buram
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Preview Active -->
                    <div x-show="previewUrl" x-cloak class="space-y-4">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <div class="min-w-0">
                                <p class="truncate text-[14px] font-bold text-[#0F172A]" x-text="fileName"></p>
                                <p class="font-mono-num text-[12px] text-slate-500">
                                    <span x-text="dimensions"></span> · <span x-text="formatBytes(originalSize)"></span>
                                </p>
                            </div>
                            <div class="flex items-center gap-2">
                                <label class="cursor-pointer rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-[12.5px] font-semibold text-slate-700 hover:bg-slate-50">
                                    Ganti Foto
                                    <input type="file" accept="image/*" @change="handleFileInput($event)" class="hidden">
                                </label>
                                <button
                                    type="button"
                                    @click="reset()"
                                    class="rounded-lg px-2.5 py-1.5 text-[12.5px] font-medium text-slate-500 hover:bg-slate-100 hover:text-red-700"
                                >
                                    Hapus
                                </button>
                            </div>
                        </div>

                        <div class="overflow-hidden rounded-lg border border-slate-200 bg-slate-100">
                            <img :src="previewUrl" alt="Pratinjau dokumen" class="mx-auto max-h-[380px] w-auto object-contain">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right (5 cols): Unified Quality Panel + Auto-Compressor -->
            <aside class="space-y-6 lg:col-span-5">
                <div class="rounded-2xl border border-[#17191A]/[0.08] bg-white p-6 sm:p-7">
                    <div class="flex items-center justify-between border-b border-[#17191A]/[0.08] pb-4">
                        <h2 class="text-[1.0625rem] font-semibold text-[#17191A]">Hasil inspeksi kualitas</h2>
                        <span
                            x-show="analysis"
                            x-cloak
                            :class="analysis?.ready ? 'bg-[#EAF4EE] text-[#005A30]' : 'bg-amber-100 text-amber-900'"
                            class="rounded-md px-2.5 py-1 text-[0.75rem] font-medium"
                            x-text="analysis?.ready ? 'Siap unggah' : 'Perlu perbaikan'"
                        ></span>
                    </div>

                    <div x-show="!analysis" class="space-y-5 pt-6 pb-2">
                        <div class="text-center">
                            <p class="text-[0.9rem] font-semibold text-[#111827]">Menunggu foto berkas</p>
                            <p class="mt-1 text-[0.8rem] leading-relaxed text-[#6B7280]">
                                Pilih foto atau klik <strong>Sampel Tajam</strong> / <strong>Sampel Buram</strong> untuk mengecek ketajaman, pencahayaan, dan kompresi otomatis.
                            </p>
                        </div>

                        <dl class="divide-y divide-black/[0.06] rounded-xl border border-black/[0.06] bg-[#FAFBFA] px-4 text-[0.8rem]">
                            <div class="flex items-center justify-between py-3">
                                <dt class="flex items-center gap-2 font-medium text-[#6B7280]">
                                    <span class="h-2 w-2 rounded-full bg-[#D1D5DB]"></span>
                                    Ketajaman (Anti-Blur)
                                </dt>
                                <dd class="font-mono-num text-[0.74rem] font-medium text-[#9CA3AF]">Menunggu</dd>
                            </div>
                            <div class="flex items-center justify-between py-3">
                                <dt class="flex items-center gap-2 font-medium text-[#6B7280]">
                                    <span class="h-2 w-2 rounded-full bg-[#D1D5DB]"></span>
                                    Pencahayaan &amp; Kontras
                                </dt>
                                <dd class="font-mono-num text-[0.74rem] font-medium text-[#9CA3AF]">Menunggu</dd>
                            </div>
                            <div class="flex items-center justify-between py-3">
                                <dt class="flex items-center gap-2 font-medium text-[#6B7280]">
                                    <span class="h-2 w-2 rounded-full bg-[#D1D5DB]"></span>
                                    <span>Ukuran File (<span x-text="'≤' + currentPreset().maxKb + ' KB'"></span>)</span>
                                </dt>
                                <dd class="font-mono-num text-[0.74rem] font-medium text-[#9CA3AF]">Menunggu</dd>
                            </div>
                        </dl>
                    </div>

                    <div x-show="analysis" x-cloak class="mt-4 space-y-5">
                        <!-- Overall Score -->
                        <div class="flex items-baseline justify-between">
                            <div>
                                <p class="text-[0.75rem] font-medium text-[#6B7280]">Skor Kesiapan Berkas</p>
                                <p class="font-mono-num mt-0.5 text-[2.25rem] leading-none font-bold text-[#111827]">
                                    <span x-text="analysis?.overallScore"></span><span class="text-[0.9rem] font-normal text-[#94A3B8]"> / 100</span>
                                </p>
                            </div>
                        </div>

                        <!-- 3-Axis Metrics -->
                        <dl class="divide-y divide-black/[0.06] border-y border-black/[0.08] text-[0.82rem]">
                            <div class="py-3">
                                <div class="flex items-center justify-between">
                                    <dt class="font-medium text-[#6B7280]">Ketajaman (Anti-Blur)</dt>
                                    <dd class="font-mono-num font-bold" :class="analysis?.sharpnessOk ? 'text-emerald-700' : 'text-red-700'" x-text="analysis?.sharpnessLabel"></dd>
                                </div>
                                <div class="mt-1.5 h-1.5 w-full overflow-hidden rounded-full bg-[#F3F2F1]">
                                    <div class="h-full rounded-full transition-all duration-300" :class="analysis?.sharpnessOk ? 'bg-emerald-600' : 'bg-red-600'" :style="'width: ' + (analysis?.sharpnessScore || 0) + '%'"></div>
                                </div>
                            </div>

                            <div class="py-3">
                                <div class="flex items-center justify-between">
                                    <dt class="font-medium text-[#6B7280]">Pencahayaan & Kontras</dt>
                                    <dd class="font-mono-num font-bold" :class="analysis?.lightingOk ? 'text-emerald-700' : 'text-amber-700'" x-text="analysis?.lightingLabel"></dd>
                                </div>
                                <div class="mt-1.5 h-1.5 w-full overflow-hidden rounded-full bg-[#F3F2F1]">
                                    <div class="h-full rounded-full transition-all duration-300" :class="analysis?.lightingOk ? 'bg-emerald-600' : 'bg-amber-500'" :style="'width: ' + (analysis?.lightingScore || 0) + '%'"></div>
                                </div>
                            </div>

                            <div class="py-3">
                                <div class="flex items-center justify-between">
                                    <dt class="font-medium text-[#6B7280]">Batas Ukuran Portal</dt>
                                    <dd class="font-mono-num font-bold" :class="analysis?.sizeOk ? 'text-emerald-700' : 'text-amber-700'" x-text="analysis?.sizeLabel"></dd>
                                </div>
                                <p class="mt-1 text-[0.75rem] text-[#6B7280]" x-text="analysis?.sizeNote"></p>
                            </div>
                        </dl>

                        <!-- Actionable Recommendations -->
                        <div class="rounded-xl bg-[#F3F2F1] p-3.5">
                            <p class="text-[0.7rem] font-bold tracking-[0.04em] text-[#6B7280] uppercase">Saran Perbaikan</p>
                            <ul class="mt-1.5 space-y-1.5 text-[0.8rem] text-[#111827]">
                                <template x-for="(tip, idx) in analysis?.tips || []" :key="idx">
                                    <li class="flex items-start gap-2">
                                        <i data-lucide="check" class="mt-0.5 h-3.5 w-3.5 shrink-0 text-[#00703C]"></i>
                                        <span x-text="tip"></span>
                                    </li>
                                </template>
                            </ul>
                        </div>

                        <!-- 1-Click Auto-Optimizer (Unified Ink/Lime Design!) -->
                        <div class="rounded-2xl border border-black/[0.08] bg-[#F3F2F1] p-4 space-y-3">
                            <div>
                                <p class="text-[0.85rem] font-bold text-[#111827]">Optimasi Siap Unggah (Lokal)</p>
                                <p class="mt-0.5 text-[0.76rem] text-[#6B7280]">
                                    Kompres otomatis agar memenuhi batas <strong class="text-[#111827]" x-text="currentPreset().maxKb + ' KB'"></strong> dengan teks tetap terbaca jelas.
                                </p>
                            </div>

                            <button
                                type="button"
                                @click="compressForPortal()"
                                :disabled="compressing"
                                class="btn-gov w-full py-2.5 text-[0.85rem] disabled:opacity-50"
                            >
                                <i data-lucide="file-check" class="h-4 w-4"></i>
                                <span x-text="compressing ? 'Mengoptimalkan...' : 'Kompres Siap Unggah (≤ ' + currentPreset().maxKb + ' KB)'"></span>
                            </button>

                            <div x-show="compressedUrl" x-cloak class="space-y-2">
                                <div
                                    class="flex items-center justify-between gap-2 rounded-xl border px-3.5 py-2.5 text-[0.78rem]"
                                    :class="compressedFitsTarget ? 'border-emerald-200 bg-emerald-50' : 'border-amber-200 bg-amber-50'"
                                >
                                    <div>
                                        <p class="font-bold" :class="compressedFitsTarget ? 'text-emerald-900' : 'text-amber-900'" x-text="compressedFitsTarget ? 'Berhasil dioptimalkan!' : 'Belum mencapai batas ukuran'"></p>
                                        <p class="font-mono-num text-[0.72rem]" :class="compressedFitsTarget ? 'text-emerald-700' : 'text-amber-800'">
                                            <span x-text="formatBytes(originalSize)"></span> → <strong x-text="formatBytes(compressedSize)"></strong>
                                            <span x-show="!compressedFitsTarget" x-text="'(Target ≤ ' + currentPreset().maxKb + ' KB)'"></span>
                                        </p>
                                    </div>
                                    <a
                                        :href="compressedUrl"
                                        :download="'sakpintu_siap_unggah_' + activePreset + '.jpg'"
                                        class="rounded-lg bg-[#111827] px-3 py-1.5 text-[0.75rem] font-semibold text-white hover:bg-black/85"
                                    >
                                        Unduh JPG
                                    </a>
                                </div>
                                <p x-show="!compressedFitsTarget" x-cloak class="text-[0.74rem] font-medium text-amber-900">
                                    Langkah pemulihan: potong (crop) lebih rapat ke tepi dokumen dan foto ulang dengan pencahayaan merata.
                                </p>
                            </div>

                            <template x-if="returnTo">
                                <a
                                    :href="returnTo"
                                    class="flex w-full items-center justify-center gap-1.5 rounded-xl border border-[#00703C] bg-white py-2.5 text-[0.82rem] font-bold text-[#005A30] hover:bg-[#E6F4EC]"
                                >
                                    ← Kembali ke Lembar Siap ke Loket
                                </a>
                            </template>
                        </div>
                    </div>
                </div>
            </aside>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('documentInspector', (cfg = {}) => ({
            itemId: cfg.itemId || null,
            returnTo: cfg.returnTo || null,
            savedToSheet: false,
            presets: [
                { id: 'mpaspor', name: 'M-Paspor', maxKb: 200, minWidth: 800 },
                { id: 'oss', name: 'OSS / SKCK', maxKb: 500, minWidth: 900 },
                { id: 'cetak', name: 'Arsip A4', maxKb: 1500, minWidth: 1200 },
            ],
            activePreset: 'mpaspor',
            dragging: false,
            previewUrl: null,
            fileName: '',
            originalSize: 0,
            dimensions: '',
            imgElement: null,
            analysis: null,
            compressing: false,
            compressedUrl: null,
            compressedSize: 0,
            compressedFitsTarget: false,

            currentPreset() {
                return this.presets.find(p => p.id === this.activePreset) || this.presets[0];
            },
            selectPreset(id) {
                this.activePreset = id;
                this.compressedUrl = null;
                if (this.imgElement) {
                    this.runAnalysis(this.imgElement, this.originalSize);
                }
            },
            formatBytes(bytes) {
                if (!bytes) return '0 KB';
                if (bytes >= 1024 * 1024) return (bytes / (1024 * 1024)).toFixed(2) + ' MB';
                return Math.round(bytes / 1024) + ' KB';
            },
            handleFileInput(e) {
                const file = e.target.files?.[0];
                if (file) this.loadFile(file);
            },
            handleDrop(e) {
                this.dragging = false;
                const file = e.dataTransfer.files?.[0];
                if (file && file.type.startsWith('image/')) this.loadFile(file);
            },
            loadFile(file) {
                this.fileName = file.name;
                this.originalSize = file.size;
                this.compressedUrl = null;
                const reader = new FileReader();
                reader.onload = (ev) => {
                    this.previewUrl = ev.target.result;
                    const img = new Image();
                    img.onload = () => {
                        this.imgElement = img;
                        this.dimensions = `${img.width} × ${img.height} px`;
                        this.runAnalysis(img, file.size);
                    };
                    img.src = ev.target.result;
                };
                reader.readAsDataURL(file);
            },
            loadSyntheticSample(mode) {
                const canvas = document.createElement('canvas');
                canvas.width = mode === 'good' ? 1200 : 1600;
                canvas.height = mode === 'good' ? 760 : 1000;
                const ctx = canvas.getContext('2d');

                if (mode === 'good') {
                    ctx.fillStyle = '#F8FAFC';
                    ctx.fillRect(0, 0, canvas.width, canvas.height);
                    ctx.strokeStyle = '#0F172A';
                    ctx.lineWidth = 4;
                    ctx.strokeRect(40, 40, canvas.width - 80, canvas.height - 80);
                    ctx.fillStyle = '#0F172A';
                    ctx.font = 'bold 34px sans-serif';
                    ctx.fillText('CONTOH DOKUMEN KEPENDUDUKAN (SAMPEL UJI)', 90, 120);
                    ctx.font = '24px monospace';
                    ctx.fillText('NIK       : 3374010101010001', 90, 210);
                    ctx.fillText('NAMA      : BUDI SANTOSO (SAMPEL)', 90, 265);
                    ctx.fillText('ALAMAT    : JL. PROF. SOEDARTO, TEMBALANG, SEMARANG', 90, 320);
                    ctx.fillText('STATUS    : DOKUMEN TAJAM & KONTRAS IDEAL', 90, 375);
                    ctx.fillStyle = '#1D4ED8';
                    ctx.fillRect(90, 440, 260, 160);
                    ctx.fillStyle = '#FFFFFF';
                    ctx.font = 'bold 22px sans-serif';
                    ctx.fillText('PASFOTO SAMPEL', 120, 528);
                } else {
                    ctx.fillStyle = '#2A2F35';
                    ctx.fillRect(0, 0, canvas.width, canvas.height);
                    ctx.filter = 'blur(5px)';
                    ctx.fillStyle = '#555E68';
                    ctx.font = 'bold 34px sans-serif';
                    ctx.fillText('CONTOH DOKUMEN KURANG CAHAYA & BURAM', 90, 180);
                    ctx.font = '26px monospace';
                    ctx.fillText('NIK : 3374010101010001 (SAMPEL UJI)', 90, 260);
                    ctx.fillText('FILE TERLALU BESAR UNTUK PORTAL', 90, 340);
                    ctx.filter = 'none';
                }

                const dataUrl = canvas.toDataURL('image/png');
                this.fileName = mode === 'good' ? 'sampel_dokumen_tajam.png' : 'sampel_dokumen_buram_besar.png';
                this.originalSize = mode === 'good' ? 165 * 1024 : 1850 * 1024;
                this.previewUrl = dataUrl;
                this.compressedUrl = null;
                const img = new Image();
                img.onload = () => {
                    this.imgElement = img;
                    this.dimensions = `${img.width} × ${img.height} px`;
                    this.runAnalysis(img, this.originalSize);
                };
                img.src = dataUrl;
            },
            runAnalysis(img, fileSize) {
                // Analyze at higher resolution (up to 640px) so out-of-focus blur is not masked by downscaling
                const w = Math.min(640, Math.max(360, img.width));
                const h = Math.max(180, Math.round((img.height / img.width) * w));
                const canvas = document.createElement('canvas');
                canvas.width = w;
                canvas.height = h;
                const ctx = canvas.getContext('2d');
                ctx.drawImage(img, 0, 0, w, h);

                const { data } = ctx.getImageData(0, 0, w, h);
                const gray = new Float32Array(w * h);

                for (let i = 0; i < w * h; i++) {
                    gray[i] = 0.299 * data[i * 4] + 0.587 * data[i * 4 + 1] + 0.114 * data[i * 4 + 2];
                }

                // Focus on central 56% document core to ignore outer white borders, letterboxing, and hand edges
                const xStart = Math.max(2, Math.floor(w * 0.22));
                const xEnd = Math.min(w - 2, Math.floor(w * 0.78));
                const yStart = Math.max(2, Math.floor(h * 0.24));
                const yEnd = Math.min(h - 2, Math.floor(h * 0.76));

                let lumSum = 0;
                let lumCount = 0;
                for (let y = yStart; y < yEnd; y++) {
                    for (let x = xStart; x < xEnd; x++) {
                        lumSum += gray[y * w + x];
                        lumCount++;
                    }
                }
                const meanLum = lumCount > 0 ? (lumSum / lumCount) : 140;

                // 4x4 tile-based median Laplacian variance + crisp text-stroke edge density
                const gridCols = 4;
                const gridRows = 4;
                const tileW = Math.max(8, Math.floor((xEnd - xStart) / gridCols));
                const tileH = Math.max(8, Math.floor((yEnd - yStart) / gridRows));
                const tileVars = [];
                let strongEdges = 0;
                let totalInterior = 0;

                for (let gr = 0; gr < gridRows; gr++) {
                    for (let gc = 0; gc < gridCols; gc++) {
                        const tx0 = xStart + gc * tileW;
                        const tx1 = Math.min(xEnd, tx0 + tileW);
                        const ty0 = yStart + gr * tileH;
                        const ty1 = Math.min(yEnd, ty0 + tileH);

                        let tSum = 0;
                        let tSq = 0;
                        let tCnt = 0;

                        for (let y = ty0; y < ty1; y++) {
                            for (let x = tx0; x < tx1; x++) {
                                const idx = y * w + x;
                                const lap = -4 * gray[idx] + gray[idx - 1] + gray[idx + 1] + gray[idx - w] + gray[idx + w];
                                tSum += lap;
                                tSq += lap * lap;
                                tCnt++;
                                if (Math.abs(lap) >= 24) strongEdges++;
                                totalInterior++;
                            }
                        }

                        if (tCnt > 0) {
                            const tMean = tSum / tCnt;
                            tileVars.push(Math.max(0, (tSq / tCnt) - (tMean * tMean)));
                        }
                    }
                }

                tileVars.sort((a, b) => a - b);
                const mid = Math.floor(tileVars.length / 2);
                const medianLapVar = tileVars.length
                    ? (tileVars.length % 2 === 0 ? (tileVars[mid - 1] + tileVars[mid]) / 2 : tileVars[mid])
                    : 0;
                const edgeDensity = totalInterior > 0 ? (strongEdges / totalInterior) : 0;

                const varPart = Math.min(1, medianLapVar / 260) * 65;
                const edgePart = Math.min(1, edgeDensity / 0.065) * 35;
                const sharpnessScore = Math.min(100, Math.round(varPart + edgePart));
                const sharpnessOk = sharpnessScore >= 58 && medianLapVar >= 80 && edgeDensity >= 0.025;
                const sharpnessLabel = sharpnessOk
                    ? `Tajam (${sharpnessScore}/100)`
                    : (sharpnessScore >= 40 ? `Kurang Tajam (${sharpnessScore}/100)` : `Buram (${sharpnessScore}/100)`);

                const lightingOk = meanLum >= 75 && meanLum <= 240;
                const lightingScore = lightingOk ? Math.min(100, Math.round(82 + (1 - Math.abs(meanLum - 165) / 165) * 18)) : Math.max(25, Math.round((meanLum / 90) * 60));
                const lightingLabel = meanLum < 75 ? 'Terlalu Gelap' : meanLum > 240 ? 'Terlalu Silau' : 'Ideal & Terbaca';

                const preset = this.currentPreset();
                const sizeKb = Math.round(fileSize / 1024);
                const sizeOk = sizeKb <= preset.maxKb;
                const sizeLabel = sizeOk ? `Lolos (${sizeKb} KB)` : `Terlalu Besar (${sizeKb} KB)`;
                const sizeNote = sizeOk
                    ? `Ukuran file sudah di bawah batas ${preset.maxKb} KB untuk ${preset.name}.`
                    : `Melebihi batas ${preset.maxKb} KB untuk ${preset.name}. Klik tombol Kompres di bawah.`;

                let overallScore = Math.round(sharpnessScore * 0.50 + lightingScore * 0.25 + (sizeOk ? 100 : 40) * 0.25);
                if (!sharpnessOk) {
                    overallScore = Math.min(overallScore, 54);
                }

                const tips = [];
                if (!sharpnessOk) tips.push('Foto terdeteksi kurang tajam/goyang. Ambil ulang di permukaan datar agar NIK & nama tidak ditolak.');
                if (meanLum < 75) tips.push('Pencahayaan terlalu gelap. Foto di dekat jendela atau nyalakan lampu tanpa pantulan flash.');
                if (meanLum > 242) tips.push('Cahaya terlalu silau/overexposed. Hindari pantulan langsung pada laminasi kartu.');
                if (!sizeOk) tips.push(`Gunakan tombol Kompres Siap Unggah di bawah untuk mengecilkan file ke ≤ ${preset.maxKb} KB.`);
                if (tips.length === 0) tips.push('Kualitas ketajaman, pencahayaan, dan ukuran berkas sudah memenuhi standar portal pemerintah.');

                this.analysis = {
                    ready: sharpnessOk && lightingOk && sizeOk,
                    overallScore,
                    sharpnessScore,
                    sharpnessOk,
                    sharpnessLabel,
                    lightingScore,
                    lightingOk,
                    lightingLabel,
                    sizeOk,
                    sizeLabel,
                    sizeNote,
                    sizeKb,
                    tips,
                };
                this.persistTechnicalResult(sizeKb, sizeOk);
            },
            persistTechnicalResult(actualKb, sizeOk) {
                if (!this.itemId || !this.analysis) return;
                const sheetKey = 'sakpintu.loket_sheet.v1';
                try {
                    const saved = JSON.parse(localStorage.getItem(sheetKey) || '{}');
                    const inspectorResults = (saved && typeof saved.inspectorResults === 'object' && saved.inspectorResults) ? saved.inspectorResults : {};
                    const ready = Boolean(this.analysis.sharpnessOk && this.analysis.lightingOk && sizeOk);
                    inspectorResults[this.itemId] = {
                        ready,
                        sharpnessOk: this.analysis.sharpnessOk,
                        lightingOk: this.analysis.lightingOk,
                        sizeOk,
                        actualKb,
                        targetKb: this.currentPreset().maxKb,
                        presetName: this.currentPreset().name,
                        statusLabel: ready
                            ? `Lolos (${actualKb} KB · ${this.currentPreset().name})`
                            : (!this.analysis.sharpnessOk
                                ? 'Foto buram - perlu ambil ulang'
                                : (!this.analysis.lightingOk
                                    ? `${this.analysis.lightingLabel} - perbaiki cahaya`
                                    : `Ukuran ${actualKb} KB > ${this.currentPreset().maxKb} KB`)),
                        checkedAt: new Date().toISOString(),
                    };
                    localStorage.setItem(sheetKey, JSON.stringify({ ...saved, inspectorResults }));
                    this.savedToSheet = true;
                } catch {}
            },
            async compressForPortal() {
                if (!this.imgElement) return;
                this.compressing = true;
                const preset = this.currentPreset();
                const maxBytes = preset.maxKb * 1024;

                const attemptCompress = async (maxWidth) => {
                    const canvas = document.createElement('canvas');
                    const targetW = Math.min(this.imgElement.width, maxWidth);
                    const targetH = Math.round((this.imgElement.height / this.imgElement.width) * targetW);
                    canvas.width = targetW;
                    canvas.height = targetH;
                    const ctx = canvas.getContext('2d');
                    ctx.fillStyle = '#FFFFFF';
                    ctx.fillRect(0, 0, targetW, targetH);
                    ctx.drawImage(this.imgElement, 0, 0, targetW, targetH);

                    let quality = 0.88;
                    let blob = await new Promise(res => canvas.toBlob(res, 'image/jpeg', quality));
                    while (blob && blob.size > maxBytes && quality > 0.35) {
                        quality -= 0.1;
                        blob = await new Promise(res => canvas.toBlob(res, 'image/jpeg', quality));
                    }
                    return blob;
                };

                let blob = await attemptCompress(1400);
                if (blob && blob.size > maxBytes) {
                    blob = await attemptCompress(900);
                }

                if (blob) {
                    if (this.compressedUrl) URL.revokeObjectURL(this.compressedUrl);
                    this.compressedUrl = URL.createObjectURL(blob);
                    this.compressedSize = blob.size;
                    this.compressedFitsTarget = blob.size <= maxBytes;
                    const compressedKb = Math.round(blob.size / 1024);
                    this.persistTechnicalResult(compressedKb, this.compressedFitsTarget);
                }
                this.compressing = false;
            },
            reset() {
                if (this.compressedUrl) URL.revokeObjectURL(this.compressedUrl);
                this.previewUrl = null;
                this.compressedUrl = null;
                this.analysis = null;
                this.imgElement = null;
                this.fileName = '';
                this.originalSize = 0;
            }
        }));
    });
</script>
@endpush
