@extends('layouts.app')

@section('title', 'Inspektor & Kompresor Berkas On-Device — SAKPINTU')

@section('content')
    <section class="border-b border-slate-200 bg-white">
        <div class="mx-auto max-w-6xl px-4 py-8 sm:px-6 lg:px-8">
            <div class="flex flex-wrap items-center justify-between gap-4">
                <div>
                    <p class="text-[12px] font-semibold tracking-[0.05em] text-emerald-700 uppercase">Pilar 02 · 100% On-Device Computer Vision</p>
                    <h1 class="mt-1 text-[28px] font-extrabold tracking-[-0.025em] text-[#0F172A] sm:text-[34px]">
                        Inspektor & Kompresor Berkas Siap Unggah
                    </h1>
                    <p class="mt-1.5 max-w-2xl text-[14.5px] text-slate-600">
                        Periksa ketajaman, pencahayaan, dan batas ukuran file sebelum mengunggah ke portal pemerintah (M-Paspor, IKD, SINAR, OSS). Foto tidak pernah meninggalkan perangkat Anda.
                    </p>
                </div>
                <span class="inline-flex items-center gap-2 rounded-full border border-emerald-200 bg-emerald-50 px-3 py-1.5 text-[12px] font-semibold text-emerald-800">
                    <span class="h-2 w-2 rounded-full bg-emerald-600"></span>
                    Zero Server Upload · Privasi NIK Terjaga
                </span>
            </div>
        </div>
    </section>

    <div
        x-data="documentInspector()"
        class="mx-auto max-w-6xl px-4 py-8 sm:px-6 lg:px-8"
    >
        @if ($contextService)
            <div class="mb-6 flex items-center justify-between gap-3 rounded-xl border border-blue-200 bg-blue-50/70 px-4 py-3 text-[13px] text-slate-800">
                <span>Menyiapkan berkas untuk layanan: <strong>{{ $contextService->name }}</strong></span>
                <a href="{{ route('diagnose', ['layanan' => $contextService->slug]) }}" class="font-semibold text-[#1D4ED8] hover:underline">← Kembali ke Diagnosa</a>
            </div>
        @endif

        <div class="grid grid-cols-1 gap-6 lg:grid-cols-12">
            <!-- Left (7 cols): Upload Dropzone + Live Canvas Preview -->
            <div class="space-y-4 lg:col-span-7">
                <!-- Portal Preset Selector -->
                <div class="rounded-xl border border-slate-200 bg-white p-4">
                    <p class="text-[12px] font-bold tracking-[0.03em] text-slate-500 uppercase">Target Standar Portal Pemerintah</p>
                    <div class="mt-2.5 grid grid-cols-1 gap-2 sm:grid-cols-3">
                        <template x-for="preset in presets" :key="preset.id">
                            <button
                                type="button"
                                @click="selectPreset(preset.id)"
                                :class="activePreset === preset.id ? 'border-[#1D4ED8] bg-blue-50/70 text-[#1D4ED8]' : 'border-slate-200 bg-white text-slate-700 hover:bg-slate-50'"
                                class="rounded-lg border px-3 py-2 text-left transition-colors"
                            >
                                <span class="block text-[13px] font-bold" x-text="preset.name"></span>
                                <span class="font-mono-num text-[11.5px] opacity-80" x-text="'Maks ' + preset.maxKb + ' KB · ' + preset.minWidth + 'px'"></span>
                            </button>
                        </template>
                    </div>
                </div>

                <!-- Upload / Preview Box -->
                <div class="rounded-xl border border-slate-200 bg-white p-5">
                    <div
                        x-show="!previewUrl"
                        @dragover.prevent="dragging = true"
                        @dragleave.prevent="dragging = false"
                        @drop.prevent="handleDrop($event)"
                        :class="dragging ? 'border-[#1D4ED8] bg-blue-50/40' : 'border-slate-300 bg-slate-50/50'"
                        class="flex flex-col items-center justify-center rounded-xl border-2 border-dashed px-6 py-12 text-center transition-colors"
                    >
                        <i data-lucide="upload-cloud" class="h-9 w-9 text-slate-400"></i>
                        <p class="mt-3 text-[15px] font-bold text-[#0F172A]">Unggah foto KTP, KK, Pasfoto, atau Surat</p>
                        <p class="mt-1 max-w-md text-[13px] text-slate-500">
                            Format JPG, PNG, atau WEBP. Diproses langsung menggunakan Canvas di browser tanpa dikirim ke internet.
                        </p>
                        <div class="mt-5 flex flex-wrap items-center justify-center gap-2.5">
                            <label class="inline-flex cursor-pointer items-center gap-2 rounded-lg bg-[#0F172A] px-4 py-2.5 text-[13.5px] font-semibold text-white transition-colors hover:bg-[#1D4ED8]">
                                <i data-lucide="image" class="h-4 w-4"></i>
                                Pilih Foto Berkas
                                <input type="file" accept="image/*" @change="handleFileInput($event)" class="hidden">
                            </label>
                            <button
                                type="button"
                                @click="loadSyntheticSample('good')"
                                class="rounded-lg border border-slate-200 bg-white px-3.5 py-2.5 text-[13px] font-semibold text-slate-700 hover:bg-slate-50"
                            >
                                Uji Sampel Tajam
                            </button>
                            <button
                                type="button"
                                @click="loadSyntheticSample('bad')"
                                class="rounded-lg border border-amber-200 bg-amber-50/70 px-3.5 py-2.5 text-[13px] font-semibold text-amber-800 hover:bg-amber-50"
                            >
                                Uji Sampel Buram/Besar
                            </button>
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

            <!-- Right (5 cols): 3-Axis Quality Gauge + 1-Click Auto-Compressor -->
            <aside class="space-y-4 lg:col-span-5">
                <div class="rounded-xl border border-slate-200 bg-white p-5">
                    <div class="flex items-center justify-between border-b border-slate-100 pb-4">
                        <h2 class="text-[15px] font-bold text-[#0F172A]">Hasil Inspeksi Kualitas</h2>
                        <span
                            x-show="analysis"
                            x-cloak
                            :class="analysis?.ready ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : 'bg-amber-50 text-amber-800 border-amber-200'"
                            class="rounded-full border px-2.5 py-0.5 text-[11.5px] font-bold"
                            x-text="analysis?.ready ? 'Siap Unggah / Cetak' : 'Perlu Perbaikan'"
                        ></span>
                    </div>

                    <div x-show="!analysis" class="py-10 text-center">
                        <p class="text-[14px] font-semibold text-slate-700">Menunggu foto berkas</p>
                        <p class="mt-1 text-[12.5px] text-slate-500">
                            Unggah foto atau klik tombol <strong>Uji Sampel</strong> di sebelah kiri untuk melihat analisis Laplacian blur, pencahayaan, dan kompresor otomatis.
                        </p>
                    </div>

                    <div x-show="analysis" x-cloak class="mt-4 space-y-5">
                        <!-- Overall Score -->
                        <div class="flex items-baseline justify-between">
                            <div>
                                <p class="text-[12px] font-medium text-slate-500">Skor Kesiapan Berkas</p>
                                <p class="font-mono-num mt-0.5 text-[36px] leading-none font-bold text-[#0F172A]">
                                    <span x-text="analysis?.overallScore"></span><span class="text-[15px] font-normal text-slate-400"> / 100</span>
                                </p>
                            </div>
                        </div>

                        <!-- 3-Axis Metrics -->
                        <dl class="divide-y divide-slate-100 border-y border-slate-200 text-[13px]">
                            <div class="py-3">
                                <div class="flex items-center justify-between">
                                    <dt class="font-medium text-slate-600">Ketajaman (Anti-Blur)</dt>
                                    <dd class="font-mono-num font-bold" :class="analysis?.sharpnessOk ? 'text-emerald-700' : 'text-red-700'" x-text="analysis?.sharpnessLabel"></dd>
                                </div>
                                <div class="mt-1.5 h-1.5 w-full overflow-hidden rounded-full bg-slate-100">
                                    <div class="h-full transition-all duration-300" :class="analysis?.sharpnessOk ? 'bg-emerald-600' : 'bg-red-600'" :style="'width: ' + (analysis?.sharpnessScore || 0) + '%'"></div>
                                </div>
                            </div>

                            <div class="py-3">
                                <div class="flex items-center justify-between">
                                    <dt class="font-medium text-slate-600">Pencahayaan & Kontras</dt>
                                    <dd class="font-mono-num font-bold" :class="analysis?.lightingOk ? 'text-emerald-700' : 'text-amber-700'" x-text="analysis?.lightingLabel"></dd>
                                </div>
                                <div class="mt-1.5 h-1.5 w-full overflow-hidden rounded-full bg-slate-100">
                                    <div class="h-full transition-all duration-300" :class="analysis?.lightingOk ? 'bg-emerald-600' : 'bg-amber-500'" :style="'width: ' + (analysis?.lightingScore || 0) + '%'"></div>
                                </div>
                            </div>

                            <div class="py-3">
                                <div class="flex items-center justify-between">
                                    <dt class="font-medium text-slate-600">Batas Ukuran Portal</dt>
                                    <dd class="font-mono-num font-bold" :class="analysis?.sizeOk ? 'text-emerald-700' : 'text-amber-700'" x-text="analysis?.sizeLabel"></dd>
                                </div>
                                <p class="mt-1 text-[12px] text-slate-500" x-text="analysis?.sizeNote"></p>
                            </div>
                        </dl>

                        <!-- Actionable Recommendations -->
                        <div class="rounded-lg bg-slate-50 p-3.5">
                            <p class="text-[11.5px] font-bold tracking-[0.04em] text-slate-500 uppercase">Saran Perbaikan</p>
                            <ul class="mt-1.5 space-y-1 text-[12.5px] text-slate-700">
                                <template x-for="(tip, idx) in analysis?.tips || []" :key="idx">
                                    <li class="flex items-start gap-2">
                                        <span class="mt-1.5 h-1.5 w-1.5 shrink-0 rounded-full bg-[#1D4ED8]"></span>
                                        <span x-text="tip"></span>
                                    </li>
                                </template>
                            </ul>
                        </div>

                        <!-- 1-Click On-Device Auto-Optimizer -->
                        <div class="rounded-xl border border-blue-200 bg-blue-50/50 p-4 space-y-3">
                            <div>
                                <p class="text-[13px] font-bold text-[#0F172A]">Optimasi Siap Unggah (On-Device)</p>
                                <p class="mt-0.5 text-[12px] text-slate-600">
                                    Kompres & sesuaikan dimensi otomatis agar memenuhi batas <strong x-text="currentPreset().maxKb + ' KB'"></strong> tanpa mengurangi keterbacaan teks.
                                </p>
                            </div>

                            <button
                                type="button"
                                @click="compressForPortal()"
                                :disabled="compressing"
                                class="inline-flex w-full items-center justify-center gap-2 rounded-lg bg-[#1D4ED8] px-4 py-2.5 text-[13.5px] font-semibold text-white transition-colors hover:bg-[#1E40AF] disabled:opacity-50"
                            >
                                <i data-lucide="sparkles" class="h-4 w-4"></i>
                                <span x-text="compressing ? 'Mengoptimalkan...' : 'Kompres Siap Unggah (≤ ' + currentPreset().maxKb + ' KB)'"></span>
                            </button>

                            <div x-show="compressedUrl" x-cloak class="flex items-center justify-between gap-2 rounded-lg border border-emerald-200 bg-emerald-50 px-3 py-2.5 text-[12.5px]">
                                <div>
                                    <p class="font-bold text-emerald-900">Berhasil dioptimalkan!</p>
                                    <p class="font-mono-num text-[11.5px] text-emerald-700">
                                        <span x-text="formatBytes(originalSize)"></span> → <strong x-text="formatBytes(compressedSize)"></strong>
                                    </p>
                                </div>
                                <a
                                    :href="compressedUrl"
                                    :download="'sakpintu_siap_unggah_' + activePreset + '.jpg'"
                                    class="rounded-lg bg-emerald-700 px-3 py-1.5 text-[12px] font-semibold text-white hover:bg-emerald-800"
                                >
                                    Unduh JPG
                                </a>
                            </div>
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
        Alpine.data('documentInspector', () => ({
            presets: [
                { id: 'mpaspor', name: 'M-Paspor / IKD', maxKb: 200, minWidth: 800 },
                { id: 'oss', name: 'OSS / SKCK / CPNS', maxKb: 500, minWidth: 900 },
                { id: 'cetak', name: 'Arsip Cetak A4', maxKb: 1500, minWidth: 1200 },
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
                const w = 320;
                const h = Math.max(120, Math.round((img.height / img.width) * w));
                const canvas = document.createElement('canvas');
                canvas.width = w;
                canvas.height = h;
                const ctx = canvas.getContext('2d');
                ctx.drawImage(img, 0, 0, w, h);

                const { data } = ctx.getImageData(0, 0, w, h);
                const gray = new Float32Array(w * h);
                let sum = 0;

                for (let i = 0; i < w * h; i++) {
                    const lum = 0.299 * data[i * 4] + 0.587 * data[i * 4 + 1] + 0.114 * data[i * 4 + 2];
                    gray[i] = lum;
                    sum += lum;
                }

                const meanLum = sum / (w * h);

                // Laplacian variance for blur / sharpness detection
                let lapSum = 0;
                let lapSqSum = 0;
                let count = 0;
                for (let y = 1; y < h - 1; y++) {
                    for (let x = 1; x < w - 1; x++) {
                        const idx = y * w + x;
                        const lap = -4 * gray[idx] + gray[idx - 1] + gray[idx + 1] + gray[idx - w] + gray[idx + w];
                        lapSum += lap;
                        lapSqSum += lap * lap;
                        count++;
                    }
                }
                const lapMean = lapSum / count;
                const lapVar = (lapSqSum / count) - (lapMean * lapMean);

                const sharpnessScore = Math.min(100, Math.round((lapVar / 180) * 100));
                const sharpnessOk = lapVar >= 75;
                const sharpnessLabel = sharpnessOk ? `Tajam (${sharpnessScore}/100)` : `Buram (${sharpnessScore}/100)`;

                const lightingOk = meanLum >= 75 && meanLum <= 242;
                const lightingScore = lightingOk ? Math.min(100, Math.round(82 + (1 - Math.abs(meanLum - 165) / 165) * 18)) : Math.max(25, Math.round((meanLum / 90) * 60));
                const lightingLabel = meanLum < 75 ? 'Terlalu Gelap' : meanLum > 242 ? 'Terlalu Silau' : 'Ideal & Terbaca';

                const preset = this.currentPreset();
                const sizeKb = Math.round(fileSize / 1024);
                const sizeOk = sizeKb <= preset.maxKb;
                const sizeLabel = sizeOk ? `Lolos (${sizeKb} KB)` : `Terlalu Besar (${sizeKb} KB)`;
                const sizeNote = sizeOk
                    ? `Ukuran file sudah di bawah batas ${preset.maxKb} KB untuk ${preset.name}.`
                    : `Melebihi batas ${preset.maxKb} KB untuk ${preset.name}. Klik tombol Kompres di bawah.`;

                const overallScore = Math.round(sharpnessScore * 0.45 + lightingScore * 0.30 + (sizeOk ? 100 : 40) * 0.25);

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
                    tips,
                };
            },
            async compressForPortal() {
                if (!this.imgElement) return;
                this.compressing = true;
                const preset = this.currentPreset();
                const maxBytes = preset.maxKb * 1024;

                const canvas = document.createElement('canvas');
                let targetW = Math.min(this.imgElement.width, 1400);
                let targetH = Math.round((this.imgElement.height / this.imgElement.width) * targetW);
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

                if (blob) {
                    if (this.compressedUrl) URL.revokeObjectURL(this.compressedUrl);
                    this.compressedUrl = URL.createObjectURL(blob);
                    this.compressedSize = blob.size;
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
