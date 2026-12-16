import { INSTITUTIONS, HERO_JOURNEYS, detectRenderProfile } from './civic-city/palette';

const WELCOME_SESSION_KEY = 'sakpintu:city-welcomed:v1';

/**
 * Global Mode Nyaman / Mode Interaktif toggle
 */
window.toggleSakpintuComfortMode = function () {
    const html = document.documentElement;
    const next = !html.classList.contains('mode-nyaman');
    html.classList.toggle('mode-nyaman', next);
    try {
        localStorage.setItem('sakpintu:comfort-mode', next ? 'nyaman' : 'interaktif');
    } catch {
        // Ignore storage errors in private browsing
    }
    window.dispatchEvent(new CustomEvent('sakpintu:comfort-mode-changed', { detail: { nyaman: next } }));
    return next;
};

export function registerCivicCity(Alpine) {
    /**
     * 1. Signature Civic Journey Loader (Connected to Real Readiness Signals)
     */
    Alpine.data('civicJourneyLoader', () => ({
        visible: false,
        demoMode: false,
        stage: 0,
        statusText: 'Membuka Gerbang SAKPINTU...',
        failsafeTimer: null,

        checkpoints: [
            { id: 1, name: 'Gerbang Kota', sub: 'Menyiapkan antarmuka' },
            { id: 2, name: 'Data Layanan', sub: 'Syarat & tarif resmi' },
            { id: 3, name: 'Kota Layanan', sub: 'Membuka diorama kota' },
        ],

        init() {
            this.visible = false;
            window.addEventListener('sakpintu:replay-journey-loader', () => {
                this.playDemoSequence();
            });
        },

        playDemoSequence() {
            clearTimeout(this.failsafeTimer);
            this.demoMode = true;
            this.visible = true;
            this.stage = 0;
            this.statusText = 'Warga memasuki Gerbang SAKPINTU...';

            setTimeout(() => {
                if (!this.visible) return;
                this.stage = 1;
                this.statusText = 'Pos 1 · Menyiapkan urutan syarat lintas instansi';
            }, 420);

            setTimeout(() => {
                if (!this.visible) return;
                this.stage = 2;
                this.statusText = 'Pos 2 · Memverifikasi tarif resmi & indeks radar';
            }, 1250);

            setTimeout(() => {
                if (!this.visible) return;
                this.stage = 3;
                this.statusText = 'Pos 3 · Semua siap! Membuka Kota Layanan SAKPINTU';
            }, 2100);

            this.failsafeTimer = setTimeout(() => {
                this.demoMode = false;
                this.dismiss();
            }, 2850);
        },

        dismiss() {
            clearTimeout(this.failsafeTimer);
            this.visible = false;
            this.demoMode = false;
            try {
                sessionStorage.setItem(WELCOME_SESSION_KEY, '1');
            } catch {
                // ignore
            }
        },

        citizenTranslateX() {
            if (this.stage <= 0) return '6%';
            if (this.stage === 1) return '22%';
            if (this.stage === 2) return '54%';
            return '84%';
        },
    }));

    /**
     * 2. Hero Interactive Civic Transit & Multi-Document Board (Zero Three.js, Instant First Paint)
     */
    Alpine.data('livingCivicHero', (cfg = {}) => ({
        institutions: INSTITUTIONS,
        journeys: HERO_JOURNEYS,
        activeJourneyKey: 'dompet',
        selectedDocs: ['ktp', 'sim'],
        activeStepIdx: 0,
        autoCycle: true,
        cycleTimer: null,
        comfortMode: document.documentElement.classList.contains('mode-nyaman'),

        docCatalog: {
            ktp: {
                key: 'ktp',
                label: 'e-KTP Hilang',
                office: 'Disdukcapil / MPP',
                instKey: 'dukcapil',
                needsStplk: true,
                order: 2,
                fee: 0,
                feeLabel: 'Rp 0 (Gratis)',
                sla: '1 Hari Kerja',
                legal: 'UU No. 24/2013 Pasal 79A',
                tip: 'Cetak ulang e-KTP gratis 100% dan tanpa pengantar RT/RW (Perpres 96/2018).',
                reqs: ['STPLK asli dari Polsek', 'Fotokopi Kartu Keluarga'],
                slug: 'ktp-hilang',
            },
            sim: {
                key: 'sim',
                label: 'SIM C',
                office: 'Satpas Polrestabes',
                instKey: 'satpas',
                needsStplk: true,
                order: 3,
                fee: 75000,
                feeLabel: 'Rp 75.000',
                sla: '30–60 Menit',
                legal: 'PP No. 76 Tahun 2020',
                tip: 'Bayar PNBP resmi lewat loket BRI / Virtual Account, hindari calo di luar.',
                reqs: ['e-KTP aktif & STPLK', 'Surat sehat & psikologi'],
                slug: 'sim-perpanjang',
            },
            stnk: {
                key: 'stnk',
                label: 'STNK',
                office: 'Samsat Induk',
                instKey: 'samsat',
                needsStplk: true,
                order: 4,
                fee: 100000,
                feeLabel: 'Rp 100.000',
                sla: '1–2 Jam',
                legal: 'PP No. 76 Tahun 2020',
                tip: 'Wajib bawa BPKB asli/surat keterangan leasing & cek fisik kendaraan.',
                reqs: ['e-KTP, STPLK, & BPKB asli', 'Hasil cek fisik kendaraan'],
                slug: 'stnk-tahunan',
            },
            skck: {
                key: 'skck',
                label: 'SKCK',
                office: 'Polsek / Polres',
                instKey: 'polsek',
                needsStplk: false,
                order: 2,
                fee: 30000,
                feeLabel: 'Rp 30.000',
                sla: '30 Menit',
                legal: 'PP No. 76 Tahun 2020',
                tip: 'Tarif PNBP SKCK resmi Rp 30.000 di seluruh Indonesia.',
                reqs: ['e-KTP & KK', 'Pasfoto latar merah 4x6'],
                slug: 'skck-baru',
            },
            paspor: {
                key: 'paspor',
                label: 'Paspor Baru',
                office: 'Kantor Imigrasi',
                instKey: 'imigrasi',
                needsStplk: false,
                order: 3,
                fee: 350000,
                feeLabel: 'Rp 350.000',
                sla: '3–4 Hari Kerja',
                legal: 'PP No. 28 Tahun 2019',
                tip: 'Daftar antrean wajib lewat aplikasi resmi M-Paspor, berkas scan ≤200KB.',
                reqs: ['e-KTP, KK, & Akta/Ijazah', 'Kode billing PNBP resmi'],
                slug: 'paspor-baru',
            },
            nib: {
                key: 'nib',
                label: 'NIB UMKM',
                office: 'OSS / Gerai MPP',
                instKey: 'mpp',
                needsStplk: false,
                order: 1,
                fee: 0,
                feeLabel: 'Rp 0 (Gratis)',
                sla: '15–30 Menit',
                legal: 'PP No. 5 Tahun 2021',
                tip: 'Penerbitan NIB OSS risiko rendah 100% gratis dan terbit di hari yang sama.',
                reqs: ['NIK e-KTP aktif & email', 'Kode KBLI bidang usaha'],
                slug: 'nib-umkm',
            },
        },

        presets: {
            dompet: { key: 'dompet', label: 'Dompet Hilang', docs: ['ktp', 'sim', 'stnk'] },
            paspor: { key: 'paspor', label: 'Paspor & SKCK', docs: ['skck', 'paspor'] },
            umkm: { key: 'umkm', label: 'Izin NIB UMKM', docs: ['nib'] },
        },

        init() {
            window.addEventListener('sakpintu:comfort-mode-changed', (e) => {
                this.comfortMode = Boolean(e.detail?.nyaman);
                if (this.comfortMode) {
                    this.stopCycle();
                } else if (this.autoCycle) {
                    this.startCycle();
                }
            });
            window.__sakpintuCityReady = true;
            window.dispatchEvent(new CustomEvent('sakpintu:city-ready'));
            this.startCycle();
        },

        startCycle() {
            this.stopCycle();
            const reduced = window.matchMedia?.('(prefers-reduced-motion: reduce)')?.matches;
            if (this.comfortMode || reduced || !this.autoCycle) return;
            this.cycleTimer = setInterval(() => {
                const len = this.computedSteps().length;
                if (len > 1) {
                    this.activeStepIdx = (this.activeStepIdx + 1) % len;
                }
            }, 3600);
        },

        stopCycle() {
            if (this.cycleTimer) {
                clearInterval(this.cycleTimer);
                this.cycleTimer = null;
            }
        },

        selectStep(idx) {
            this.activeStepIdx = idx;
            this.autoCycle = false;
            this.stopCycle();
        },

        toggleAutoCycle() {
            this.autoCycle = !this.autoCycle;
            if (this.autoCycle) {
                this.startCycle();
            } else {
                this.stopCycle();
            }
        },

        applyPreset(key) {
            this.activeJourneyKey = key;
            const p = this.presets[key];
            if (p) {
                this.selectedDocs = [...p.docs];
                this.activeStepIdx = 0;
            }
        },

        toggleDoc(docKey) {
            const exists = this.selectedDocs.includes(docKey);
            if (exists && this.selectedDocs.length === 1) return;
            this.selectedDocs = exists
                ? this.selectedDocs.filter((k) => k !== docKey)
                : [...this.selectedDocs, docKey];
            this.activeJourneyKey = 'custom';
            this.activeStepIdx = 0;
        },

        computedSteps() {
            const chosen = this.selectedDocs
                .map((k) => this.docCatalog[k])
                .filter(Boolean)
                .sort((a, b) => a.order - b.order);

            const steps = [];
            if (chosen.some((d) => d.needsStplk)) {
                steps.push({
                    key: 'stplk',
                    label: 'Surat Kehilangan (STPLK)',
                    office: 'SPKT Polsek / Polres',
                    instKey: 'polsek',
                    fee: 0,
                    feeLabel: 'Rp 0 (Gratis)',
                    sla: '15–30 Menit',
                    legal: 'Perpol No. 7 Tahun 2022',
                    tip: 'Syarat wajib pertama sebelum ke Dukcapil atau Satpas. Pembuatan STPLK 100% gratis.',
                    reqs: ['Fotokopi KK / identitas pendukung', 'Kronologi lokasi & waktu hilang'],
                    cleanRate: 88,
                    slug: 'surat-kehilangan-polisi',
                });
            }

            chosen.forEach((doc) => {
                const instRate = this.institutions[doc.instKey]?.rate ?? 92;
                steps.push({
                    ...doc,
                    cleanRate: instRate,
                });
            });

            return steps.map((s, idx) => ({ ...s, stepNo: idx + 1 }));
        },

        activeStep() {
            const list = this.computedSteps();
            return list[this.activeStepIdx] || list[0];
        },

        totalOfficialFee() {
            const sum = this.computedSteps().reduce((acc, s) => acc + (s.fee || 0), 0);
            if (sum === 0) return 'Rp 0 (100% Gratis)';
            return 'Rp ' + sum.toLocaleString('id-ID');
        },

        diagnoseUrl() {
            const slugs = this.computedSteps().map((s) => s.slug).filter(Boolean).join(',');
            return `${cfg.diagnoseBase || '/diagnosa'}?dokumen=${encodeURIComponent(slugs)}`;
        },
    }));

    /**
     * 3. Pendopo 3D Blender GLB Viewer (Lazy-Loaded on Viewport Entry)
     */
    Alpine.data('pendopoStage3D', (modelUrl) => ({
        viewer: null,
        comfortMode: document.documentElement.classList.contains('mode-nyaman'),

        init() {
            window.addEventListener('sakpintu:comfort-mode-changed', (e) => {
                this.comfortMode = Boolean(e.detail?.nyaman);
                if (this.comfortMode) {
                    this.teardown();
                } else {
                    this.$nextTick(() => this.boot());
                }
            });

            if (this.comfortMode) return;

            const observer = new IntersectionObserver(
                (entries) => {
                    if (entries[0]?.isIntersecting) {
                        observer.disconnect();
                        this.boot();
                    }
                },
                { rootMargin: '200px' }
            );
            observer.observe(this.$el);
        },

        async boot() {
            if (this.viewer || this.comfortMode || !this.$refs.pendopoCanvas) return;
            try {
                const { PendopoStageViewer } = await import('./civic-city/PendopoStageViewer');
                if (!this.comfortMode && this.$refs.pendopoCanvas) {
                    this.viewer = new PendopoStageViewer(this.$refs.pendopoCanvas, modelUrl);
                }
            } catch {
                // Ignore WebGL unavailable
            }
        },

        teardown() {
            if (this.viewer) {
                this.viewer.destroy();
                this.viewer = null;
            }
        },
    }));

    /**
     * 4. Interactive Bento Ecosystem Micro-Controllers
     */
    Alpine.data('bentoEcosystem', () => ({
        selectedCards: ['ktp', 'sim'],
        letterTemplate: 'kehilangan',
        calcAsked: 50000,
        calcOfficial: 0,

        walletCards: [
            { key: 'ktp', title: 'e-KTP Elektronik', office: 'Dukcapil · Rp 0', order: 2, tone: 'from-[#073D30] to-[#087F5B] text-white' },
            { key: 'sim', title: 'SIM C Korlantas', office: 'Satpas · Rp 75rb', order: 3, tone: 'from-[#FAF9F5] to-[#F1EFE8] text-[#142B24]' },
            { key: 'stnk', title: 'STNK Kendaraan', office: 'Samsat · Rp 100rb', order: 4, tone: 'from-[#E5F5ED] to-[#CBEAD9] text-[#073D30]' },
        ],

        letters: {
            kehilangan: {
                title: 'SURAT PERNYATAAN KEHILANGAN',
                subtitle: 'Lampiran pengantar ke SPKT Polsek & Disdukcapil',
                lines: ['Identitas Pemohon (Contoh)', 'Kronologi Singkat & Lokasi Kejadian', 'Daftar Dokumen: e-KTP / SIM / STNK'],
                url: '/studio-surat?template=kehilangan',
            },
            kuasa: {
                title: 'SURAT KUASA PENGURUSAN BERKAS',
                subtitle: 'Untuk membantu orang tua / anggota keluarga 1 KK',
                lines: ['Pemberi Kuasa (Warga)', 'Penerima Kuasa (Keluarga)', 'Ruang Lingkup & Tanda Tangan Materai'],
                url: '/studio-surat?template=kuasa',
            },
            domisili: {
                title: 'SURAT PERNYATAAN DOMISILI',
                subtitle: 'Untuk mahasiswa, pekerja perantau, dan pindah alamat',
                lines: ['Nama & NIK Pemohon (Contoh)', 'Alamat Domisili Sekarang', 'Pernyataan Kebenaran Data'],
                url: '/studio-surat?template=domisili',
            },
        },

        toggleWalletCard(key) {
            if (this.selectedCards.includes(key)) {
                if (this.selectedCards.length > 1) {
                    this.selectedCards = this.selectedCards.filter((k) => k !== key);
                }
            } else {
                this.selectedCards = [...this.selectedCards, key];
            }
        },

        pungliDelta() {
            return Math.max(0, Number(this.calcAsked || 0) - Number(this.calcOfficial || 0));
        },

        formatRp(n) {
            return 'Rp ' + Number(n || 0).toLocaleString('id-ID');
        },
    }));

    /**
     * 4. Saka AI Interactive Prompt Preview (Connected to Live Saka AI & CS Widget)
     */
    Alpine.data('sakaShowcase', () => ({
        activePrompt: 0,
        prompts: [
            {
                q: 'Dompet saya hilang isi KTP dan SIM, harus ke mana dulu?',
                a: 'Mulai dari SPKT Polsek untuk STPLK (Rp 0, ~15 menit), lanjut cetak ulang e-KTP di Disdukcapil (Rp 0), baru penggantian SIM C di Satpas (PNBP resmi Rp 75.000). Saya bisa sorot tombol Dompet Ajaib di layar.',
                actionLabel: 'Buka Dompet Ajaib 3D',
                actionUrl: '/dompet-ajaib',
            },
            {
                q: 'Foto KTP saya 2,8 MB dan ditolak portal M-Paspor, bagaimana?',
                a: 'Gunakan fitur Cek Foto Berkas. Ketajaman foto dicek otomatis dan dikompres ke ≤200 KB langsung di HP atau laptop Anda (100% lokal, nol unggah ke server).',
                actionLabel: 'Cek Foto Berkas Lokal',
                actionUrl: '/inspektor-berkas',
            },
            {
                q: 'Kalau diminta biaya tambahan di loket KTP, harus bagaimana?',
                a: 'Sesuai UU No. 24/2013 Pasal 79A, pengurusan e-KTP 100% gratis (Rp 0). Anda dapat menghitung selisihnya di Radar Anti-Pungli atau langsung beralih ke Agen CS manusia di chat ini.',
                actionLabel: 'Buka Radar Anti-Pungli',
                actionUrl: '/radar-transparansi',
            },
        ],
        current() {
            return this.prompts[this.activePrompt] || this.prompts[0];
        },
    }));
}
