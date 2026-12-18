import gsap from 'gsap';

function supportsWebGL() {
    try {
        const canvas = document.createElement('canvas');
        return Boolean(window.WebGLRenderingContext && (canvas.getContext('webgl2') || canvas.getContext('webgl')));
    } catch {
        return false;
    }
}

window.dompetAjaibApp = function (config) {
    const reducedMotion = window.matchMedia?.('(prefers-reduced-motion: reduce)')?.matches ?? false;
    const hasWebGL = supportsWebGL();

    return {
        // Core state
        stage: 'wallet', // 'wallet' | 'map' | 'one_thumb' | 'complete'
        simpleMode2D: reducedMotion || !hasWebGL,
        webglSupported: hasWebGL,
        city: config.defaultCity || 'Semarang',
        currentHour: 9,
        selectedCards: ['ktp', 'sim', 'stnk'],
        plan: config.initialPlan,
        loadingPlan: false,

        // Progress & mission state
        activeStepIndex: 0,
        completedStepIds: [],
        recoveredCards: [],
        replannedStepIds: [],
        replanNotice: '',
        flyingCardNotice: '',

        // Putar Masa Depan (20s flythrough)
        isPlayingFuture: false,
        futureCaption: null,

        // Bantu Saya & Checklist modals
        helpModalOpen: false,
        checklistModalOpen: false,
        cardPositions: {},

        // Controllers
        wallet3d: null,
        map3d: null,
        planTimer: null,

        cardCatalog: [
            { key: 'ktp', label: 'KTP-el', desc: 'Identitas utama (Gratis Rp 0)', color: '#0369A1', badge: 'bg-sky-50 text-sky-900 border-sky-200' },
            { key: 'sim', label: 'SIM C', desc: 'Surat Izin Mengemudi (PNBP Rp 75 rb)', color: '#B91C1C', badge: 'bg-red-50 text-red-900 border-red-200' },
            { key: 'stnk', label: 'STNK', desc: 'Pajak & surat kendaraan (PNBP Rp 100 rb)', color: '#0F766E', badge: 'bg-teal-50 text-teal-900 border-teal-200' },
            { key: 'atm', label: 'ATM / JKN', desc: 'Blokir bank & Mobile JKN', color: '#0B0C0C', badge: 'bg-neutral-100 text-neutral-900 border-neutral-300' },
        ],

        init() {
            this.$nextTick(() => {
                window.refreshLucideIcons?.();
                if (!this.simpleMode2D) {
                    this.mountWallet3D();
                }
            });
        },

        async mountWallet3D() {
            const el = this.$refs.walletCanvas;
            if (!el || this.simpleMode2D || this.wallet3d) return;
            try {
                const { Wallet3DController } = await import('./dompet/wallet3d');
                if (this.simpleMode2D || this.wallet3d) return;
                this.wallet3d = new Wallet3DController(el, {
                    initialSelected: this.selectedCards,
                    onToggleCard: (key) => this.toggleCard(key),
                    onCardPositions: (positions) => {
                        this.cardPositions = positions;
                    },
                });
            } catch {
                this.simpleMode2D = true;
            }
        },

        async mountMap3D() {
            const el = this.$refs.map3dCanvas;
            if (!el || this.simpleMode2D) return;
            if (!this.map3d) {
                const { Map3DController } = await import('./dompet/map3d');
                if (this.simpleMode2D || this.map3d) return;
                this.map3d = new Map3DController(el, {
                    onStepClick: (idx) => {
                        this.activeStepIndex = idx;
                    },
                });
                await this.map3d.init(this.plan.home);
            }
            await this.map3d.renderPlan(this.plan, {
                activeIndex: this.activeStepIndex,
                completedIds: this.completedStepIds,
                hour: this.currentHour,
            });
            this.map3d.resize();
        },

        toggleSimpleMode() {
            this.simpleMode2D = !this.simpleMode2D;
            if (this.simpleMode2D) {
                this.wallet3d?.destroy();
                this.wallet3d = null;
                this.map3d?.destroy();
                this.map3d = null;
                this.isPlayingFuture = false;
            } else {
                this.$nextTick(() => {
                    if (this.stage === 'wallet' || this.stage === 'complete') {
                        this.mountWallet3D();
                    }
                    if (this.stage === 'map' || this.stage === 'one_thumb') {
                        this.mountMap3D();
                    }
                });
            }
        },

        toggleCard(key) {
            if (this.selectedCards.includes(key)) {
                this.selectedCards = this.selectedCards.filter((k) => k !== key);
            } else {
                this.selectedCards = [...this.selectedCards, key];
            }
            this.wallet3d?.setSelectedCards(this.selectedCards, true);
            this.fetchPlan();
        },

        onCityChange() {
            this.resetProgressOnly();
            this.fetchPlan(true);
        },

        onHourChange() {
            clearTimeout(this.planTimer);
            this.planTimer = setTimeout(() => {
                this.fetchPlan(true);
            }, 140);
        },

        async fetchPlan(refreshMap = false) {
            if (this.selectedCards.length === 0) {
                this.plan = { ...this.plan, steps: [], dependencies: [], total_fee: 0, total_days: 1 };
                return;
            }
            this.loadingPlan = true;
            try {
                const params = new URLSearchParams({
                    cards: this.selectedCards.join(','),
                    city: this.city,
                    hour: String(this.currentHour),
                });
                const res = await fetch(`${config.planUrl}?${params.toString()}`, {
                    headers: { Accept: 'application/json' },
                });
                const data = await res.json();
                this.plan = data;
                if (refreshMap && this.map3d && !this.simpleMode2D) {
                    await this.map3d.renderPlan(this.plan, {
                        activeIndex: this.activeStepIndex,
                        completedIds: this.completedStepIds,
                        hour: this.currentHour,
                    });
                }
            } finally {
                this.loadingPlan = false;
                this.$nextTick(() => window.refreshLucideIcons?.());
            }
        },

        transitionStage(nextStage, afterSwap) {
            const run = () => {
                this.stage = nextStage;
                this.$nextTick(async () => {
                    window.refreshLucideIcons?.();
                    await afterSwap?.();
                });
            };

            if (!this.simpleMode2D && typeof document.startViewTransition === 'function') {
                document.startViewTransition(run);
            } else {
                run();
            }
        },

        async enterMapStage(autoPlayFuture = false) {
            if (!this.plan?.steps?.length) return;
            this.transitionStage('map', async () => {
                if (!this.simpleMode2D) {
                    await this.mountMap3D();
                    if (autoPlayFuture) {
                        this.startPutarMasaDepan();
                    }
                } else if (autoPlayFuture) {
                    this.startPutarMasaDepan2D();
                }
            });
        },

        startPutarMasaDepan() {
            if (!this.plan?.steps?.length) return;
            if (this.simpleMode2D) {
                this.startPutarMasaDepan2D();
                return;
            }
            this.isPlayingFuture = true;
            this.map3d?.playFutureFlythrough(this.plan, {
                onCaption: (cap) => {
                    this.futureCaption = cap;
                },
                onFinish: () => {
                    this.isPlayingFuture = false;
                },
            });
        },

        startPutarMasaDepan2D() {
            this.isPlayingFuture = true;
            const steps = this.plan.steps;
            let idx = 0;
            const showNext = () => {
                if (!this.isPlayingFuture) return;
                if (idx >= steps.length) {
                    this.futureCaption = {
                        badge: 'PRATINJAU SELESAI',
                        title: 'Rute siap dijalankan - Penuhkan lagi dompetmu!',
                        body: 'Klik Mulai Jalan untuk masuk Mode Satu Jempol.',
                        warning: null,
                        progress: 100,
                    };
                    this.isPlayingFuture = false;
                    return;
                }
                const s = steps[idx];
                this.activeStepIndex = idx;
                this.futureCaption = {
                    badge: `TAHAP ${s.order} · ${s.eta_start} WIB`,
                    title: `${s.title} - ${s.office.name}`,
                    body: `${s.fee} • Estimasi ~${s.duration_min} menit`,
                    warning: s.radar_warning,
                    progress: Math.round(((idx + 1) / steps.length) * 100),
                };
                idx++;
                setTimeout(showNext, 2600);
            };
            showNext();
        },

        stopPutarMasaDepan() {
            this.isPlayingFuture = false;
            this.map3d?.stopFlythrough();
            this.futureCaption = null;
        },

        enterOneThumbMode() {
            this.stopPutarMasaDepan();
            this.transitionStage('one_thumb', async () => {
                if (!this.simpleMode2D) {
                    await this.mountMap3D();
                    const step = this.activeStep();
                    if (step) {
                        this.map3d?.flyToOffice(step.office, 15.6);
                    }
                }
            });
        },

        backToWallet() {
            this.stopPutarMasaDepan();
            this.transitionStage('wallet', () => {
                if (!this.simpleMode2D) {
                    this.wallet3d?.destroy();
                    this.wallet3d = null;
                    this.mountWallet3D();
                }
            });
        },

        activeStep() {
            return this.plan?.steps?.[this.activeStepIndex] || null;
        },

        isStepDone(stepId) {
            return this.completedStepIds.includes(stepId);
        },

        async markActiveStepDone() {
            const step = this.activeStep();
            if (!step) return;

            if (!this.completedStepIds.includes(step.id)) {
                this.completedStepIds = [...this.completedStepIds, step.id];
            }

            // If this step corresponds to a physical card, fly it back into the wallet!
            if (['ktp', 'sim', 'stnk', 'atm'].includes(step.card_key)) {
                if (!this.recoveredCards.includes(step.card_key)) {
                    this.recoveredCards = [...this.recoveredCards, step.card_key];
                }
                this.flyingCardNotice = `Kartu ${step.card_label} terbang kembali ke dompet!`;
                this.animateMiniSlot(step.card_key);
            } else {
                this.flyingCardNotice = `${step.card_label} beres - tahap berikutnya terbuka!`;
            }

            this.replanNotice = '';
            setTimeout(() => {
                this.flyingCardNotice = '';
            }, 3200);

            // Check if all steps are complete
            const nextIdx = this.plan.steps.findIndex((s) => !this.completedStepIds.includes(s.id));
            if (nextIdx === -1) {
                this.transitionStage('complete', () => {
                    if (!this.simpleMode2D) {
                        this.wallet3d?.destroy();
                        this.wallet3d = null;
                        this.mountWallet3D();
                        // Animate all cards cleanly seated inside the full wallet
                        setTimeout(() => {
                            this.wallet3d?.setSelectedCards([], true);
                        }, 180);
                    }
                });
                return;
            }

            this.activeStepIndex = nextIdx;
            if (!this.simpleMode2D && this.map3d) {
                await this.map3d.renderPlan(this.plan, {
                    activeIndex: this.activeStepIndex,
                    completedIds: this.completedStepIds,
                    hour: this.currentHour,
                });
                this.map3d.flyToOffice(this.plan.steps[nextIdx].office, 15.6);
            }
        },

        async triggerStepRejected() {
            const step = this.activeStep();
            if (!step || !step.alternative?.office) return;

            const oldOffice = step.office;
            const altOffice = step.alternative.office;
            const prevOffice = this.activeStepIndex > 0 ? this.plan.steps[this.activeStepIndex - 1].office : null;
            const fromCoord = prevOffice
                ? [Number(prevOffice.lng ?? prevOffice.longitude), Number(prevOffice.lat ?? prevOffice.latitude)]
                : [this.plan.home.lng, this.plan.home.lat];

            // Swap office in plan state
            this.plan.steps[this.activeStepIndex].office = altOffice;
            if (!this.replannedStepIds.includes(step.id)) {
                this.replannedStepIds = [...this.replannedStepIds, step.id];
            }
            this.replanNotice = `Replan Hidup aktif! Dialihkan dari ${oldOffice.name} → ${altOffice.name}. ${step.alternative.reason}`;

            if (!this.simpleMode2D && this.map3d) {
                await this.map3d.triggerReplan(fromCoord, oldOffice, altOffice);
            }
        },

        animateMiniSlot(cardKey) {
            const slot = document.querySelector(`[data-mini-slot="${cardKey}"]`);
            if (slot && !this.simpleMode2D) {
                gsap.fromTo(
                    slot,
                    { scale: 1.32, y: -10 },
                    { scale: 1, y: 0, duration: 0.6, ease: 'back.out(1.8)' }
                );
            }
        },

        resetAll() {
            this.resetProgressOnly();
            this.selectedCards = ['ktp', 'sim', 'stnk'];
            this.backToWallet();
            this.fetchPlan();
        },

        resetProgressOnly() {
            this.activeStepIndex = 0;
            this.completedStepIds = [];
            this.recoveredCards = [];
            this.replannedStepIds = [];
            this.replanNotice = '';
            this.flyingCardNotice = '';
        },

        skyMoodClass() {
            if (this.currentHour <= 10) return 'from-sky-500/10 via-transparent to-transparent';
            if (this.currentHour <= 14) return 'from-emerald-500/5 via-transparent to-transparent';
            return 'from-amber-500/20 via-orange-400/10 to-transparent';
        },

        skyMoodLabel() {
            if (this.currentHour <= 10) return 'Pagi Cerah · Loket Baru Buka';
            if (this.currentHour <= 12) return 'Siang · Jam Ramai Loket';
            if (this.currentHour === 12) return 'Istirahat Siang (12:00–13:00)';
            if (this.currentHour <= 14) return 'Siang Akhir · Beberapa Loket Segera Tutup';
            return 'Sore · Mayoritas Loket Tutup (Auto Lanjut Besok)';
        },

        shortOfficeName(name) {
            return String(name || '').replace(/\s*\([^)]*\)/g, '').trim();
        },

        shortFeeLabel(step) {
            const amount = Number(step?.fee_amount ?? 0);
            if (!amount || amount === 0) return 'Gratis';
            return 'Rp ' + amount.toLocaleString('id-ID');
        },

        formatRupiah(val) {
            if (!val || val === 0) return 'Rp 0 (Gratis)';
            return 'Rp ' + Number(val).toLocaleString('id-ID');
        },

        applyScenario(type) {
            const map = {
                all: ['ktp', 'sim', 'stnk', 'atm'],
                ktp_sim: ['ktp', 'sim'],
                ktp_rusak: ['ktp'],
            };
            const next = map[type];
            if (!next) return;
            this.resetProgressOnly();
            this.selectedCards = [...next];
            this.wallet3d?.setSelectedCards(this.selectedCards, true);
            this.fetchPlan(true);
        },

        isScenarioActive(type) {
            const map = {
                all: ['ktp', 'sim', 'stnk', 'atm'],
                ktp_sim: ['ktp', 'sim'],
                ktp_rusak: ['ktp'],
            };
            const target = map[type] || [];
            return target.length === this.selectedCards.length && target.every((k) => this.selectedCards.includes(k));
        },

        rotateWallet360() {
            this.wallet3d?.rotate360();
        },

        resetWalletView() {
            this.wallet3d?.resetView();
        },

        isCardMissing(key) {
            return this.selectedCards.includes(key) && !this.recoveredCards.includes(key);
        },

        missingCardCount() {
            return this.cardCatalog.filter((c) => this.isCardMissing(c.key)).length;
        },

        identityStatusText() {
            const missing = this.missingCardCount();
            const pct = this.walletFillPercent();
            if (missing === 0) {
                return `${pct}% Terlindungi - Semua Dokumen Lengkap di Dompet`;
            }
            return `${pct}% Terlindungi - ${missing} Dokumen Kritis Belum Lengkap`;
        },

        stepDependencyHint(step) {
            if (!step) return '';
            if (step.id === 'step-stplk') {
                const hasKtp = this.selectedCards.includes('ktp');
                const hasSim = this.selectedCards.includes('sim');
                const hasStnk = this.selectedCards.includes('stnk');
                if (hasKtp && hasSim) return '→ Syarat wajib untuk cetak ulang e-KTP & SIM';
                if (hasKtp) return '→ Syarat wajib untuk cetak ulang e-KTP';
                if (hasSim) return '→ Syarat wajib untuk urus SIM C';
                if (hasStnk) return '→ Syarat wajib untuk duplikat STNK';
            }
            if (step.id === 'step-ktp') {
                const hasSim = this.selectedCards.includes('sim');
                const hasStnk = this.selectedCards.includes('stnk');
                if (hasSim && hasStnk) return '→ Syarat wajib untuk urus SIM C & STNK';
                if (hasSim) return '→ Syarat wajib untuk urus SIM C';
                if (hasStnk) return '→ Syarat wajib untuk duplikat STNK';
            }
            return '';
        },

        openChecklistModal() {
            if (!this.plan?.steps?.length) return;
            this.checklistModalOpen = true;
            this.$nextTick(() => window.refreshLucideIcons?.());
        },

        printChecklist() {
            window.print();
        },

        missingCardLabels() {
            return this.cardCatalog
                .filter((c) => this.isCardMissing(c.key))
                .map((c) => c.label);
        },

        whatsappShareUrl() {
            const steps = this.plan?.steps || [];
            const missing = this.missingCardLabels();
            const estText = (this.plan?.total_days || 1) > 1 ? `${this.plan.total_days} Hari Kerja` : '1 Hari Beres';
            const lines = [
                `*CHECKLIST SAKU LAYANAN - SAKPINTU*`,
                `Kota Layanan: *${this.city}*`,
                `Dokumen Hilang/Rusak: ${missing.length ? missing.join(', ') : '-'}`,
                '',
                `*Urutan Urus Dokumen:*`,
                ...steps.map((s) => {
                    const hint = this.stepDependencyHint(s);
                    return `• *${s.order}. ${s.title}*\n  ${s.office.name} (${s.eta_start}–${s.eta_end} WIB) • ${s.fee}${hint ? `\n  _${hint}_` : ''}`;
                }),
                '',
                `*Total Tarif Resmi:* ${this.formatRupiah(this.plan?.total_fee || 0)}`,
                `*Estimasi Selesai:* ${estText}`,
            ];
            return `https://wa.me/?text=${encodeURIComponent(lines.join('\n'))}`;
        },

        walletFillPercent() {
            if (this.selectedCards.length === 0) return 100;
            const total = this.selectedCards.length;
            const back = this.recoveredCards.filter((k) => this.selectedCards.includes(k)).length;
            return Math.round(((4 - total + back) / 4) * 100);
        },
    };
};
