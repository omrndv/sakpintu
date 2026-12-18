import { gsap } from 'gsap';

/**
 * SAKPINTU Portal Warga Interactive Spotlight Onboarding Tour (7 Steps)
 *
 * Uses a 4-panel blurred backdrop around the exact bounding rect of the
 * highlighted element so the active feature stays 100% razor-sharp while the
 * rest of the page is softly dimmed and blurred, animated smoothly with GSAP.
 */
export function registerWargaOnboardingTour(Alpine) {
    Alpine.data('wargaOnboardingTour', (config = {}) => ({
        isOpen: false,
        stepIndex: 0,
        activeSteps: [],
        userId: config.userId || 'guest',
        justAuthenticated: Boolean(config.justAuthenticated),
        isOverviewPage: Boolean(config.isOverviewPage),
        spot: { top: 0, left: 0, width: 0, height: 0, visible: false },
        cardStyle: '',
        _resizeHandler: null,
        _keyHandler: null,

        allSteps: [
            {
                id: 'welcome',
                selector: null,
                badge: 'Selamat Datang',
                title: 'Selamat Datang di Portal Warga SAKPINTU',
                desc: 'Portal pribadi Anda untuk menyiapkan berkas layanan publik, mengecek kantor bebas pungli, dan memantau tiket pengaduan secara transparan.',
                tip: 'Tur singkat ini mengenalkan 6 fitur utama agar Anda bisa langsung urus layanan tanpa bolak-balik.',
                cta: 'Mulai Tur',
            },
            {
                id: 'search',
                selector: '[data-tour-step="search"]',
                badge: 'Pencarian & Layanan',
                title: 'Cari Syarat & Tarif Resmi Seketika',
                desc: 'Ketik urusan Anda (KTP hilang, SIM, Paspor, SKCK, atau NIB UMKM) atau ketuk ikon layanan cepat untuk langsung melihat daftar berkas wajib dan tarif resmi negara.',
                tip: 'Tahu syarat lengkap dari rumah bikin Anda tidak ditolak di loket dan terhindar dari calo.',
                cta: 'Lanjut',
            },
            {
                id: 'banner',
                selector: '[data-tour-step="banner"]',
                badge: 'Sorotan & Info Cepat',
                title: 'Ringkasan Status & Akses Cepat',
                desc: 'Geser banner ini untuk berpindah cepat antara Cek Syarat, Radar Pungli, dan Buat Laporan, lengkap dengan ringkasan kebersihan instansi terbaru.',
                tip: 'Semua akses layanan publik di SAKPINTU gratis Rp 0.',
                cta: 'Lanjut',
            },
            {
                id: 'map',
                selector: '[data-tour-step="map"]',
                badge: 'Peta & Radar 4 Warna',
                title: 'Peta Instansi & Skor Bebas Pungli',
                desc: 'Bandingkan kantor layanan terdekat berdasarkan laporan warga terverifikasi: Hijau (Aman 90-100%), Kuning (Waspada), Merah (Rawan), hingga rute tercepatnya.',
                tip: 'Klik salah satu instansi untuk melihat jam buka, foto asli loket, dan navigasi langsung.',
                cta: 'Lanjut',
            },
            {
                id: 'tools',
                selector: '[data-tour-step="tools"]',
                badge: 'Cek Berkas & Alat',
                title: 'Cek Berkas Anti-Blur & Surat Resmi A4',
                desc: 'Periksa ketajaman foto KTP/KK dan kompres otomatis ke ≤200KB langsung di HP Anda (tidak pernah diunggah ke server), lalu cetak surat kehilangan atau kuasa A4 gratis.',
                tip: 'Bisa juga diakses kapan saja lewat menu Layanan di navigasi.',
                cta: 'Lanjut',
            },
            {
                id: 'lansia',
                selector: '[data-tour-step="lansia"]',
                badge: 'Aksesibilitas',
                title: 'Mode Lansia & Pengatur Ukuran Huruf',
                desc: 'Klik tombol Lansia untuk membuka pengatur ukuran huruf (90% - 140%) dan mode kontras tegas agar nyaman dibaca orang tua tanpa merusak tampilan gambar.',
                tip: 'Pengaturan ukuran huruf otomatis tersimpan di perangkat Anda.',
                cta: 'Lanjut',
            },
            {
                id: 'report',
                selector: '[data-tour-step="report"]',
                badge: 'Pelaporan Aman',
                title: 'Laporkan Pungli & Pantau Tiket Live',
                desc: 'Menemui permintaan biaya di luar tarif resmi? Kirim laporan dengan identitas yang disamarkan otomatis, diverifikasi CS maks. 1×24 jam, dan dipantau real-time di menu Tiket.',
                tip: 'Anda bisa mengulang panduan ini kapan saja lewat ikon tanda tanya (?) di kanan atas.',
                cta: 'Selesai & Mulai!',
            },
        ],

        get currentStep() {
            return this.activeSteps[this.stepIndex] || this.allSteps[0];
        },

        get stepCounterLabel() {
            if (this.stepIndex === 0) return 'Pengenalan';
            return `Langkah ${this.stepIndex} dari ${Math.max(1, this.activeSteps.length - 1)}`;
        },

        init() {
            const storageKey = `sakpintu_warga_tour_done_${this.userId}`;
            const hasSeen = localStorage.getItem(storageKey) === '1';

            if (this.isOverviewPage && (!hasSeen || this.justAuthenticated)) {
                setTimeout(() => {
                    this.startTour();
                }, 650);
            }

            window.addEventListener('sakpintu:start-warga-tour', () => {
                this.startTour(true);
            });
        },

        startTour(force = false) {
            const storageKey = `sakpintu_warga_tour_done_${this.userId}`;
            if (!force && localStorage.getItem(storageKey) === '1' && !this.justAuthenticated) {
                return;
            }

            // Build active step list: always keep Welcome + only steps that have a visible target on current viewport
            this.activeSteps = this.allSteps.filter((step) => {
                if (!step.selector) return true;
                return Boolean(this._findVisibleTarget(step.selector));
            });

            if (this.activeSteps.length === 0) return;

            this.stepIndex = 0;
            this.isOpen = true;
            this._bindListeners();
            this.$nextTick(() => {
                this._focusCurrentStep();
            });
        },

        nextStep() {
            if (this.stepIndex < this.activeSteps.length - 1) {
                this.stepIndex += 1;
                this.$nextTick(() => this._focusCurrentStep());
            } else {
                this.closeTour(true);
            }
        },

        prevStep() {
            if (this.stepIndex > 0) {
                this.stepIndex -= 1;
                this.$nextTick(() => this._focusCurrentStep());
            }
        },

        closeTour(markDone = true) {
            if (markDone) {
                localStorage.setItem(`sakpintu_warga_tour_done_${this.userId}`, '1');
            }
            this.isOpen = false;
            this.spot.visible = false;
            this._unbindListeners();
        },

        _findVisibleTarget(selector) {
            if (!selector) return null;
            const candidates = Array.from(document.querySelectorAll(selector));
            for (const el of candidates) {
                const rect = el.getBoundingClientRect();
                const style = window.getComputedStyle(el);
                if (rect.width > 0 && rect.height > 0 && style.display !== 'none' && style.visibility !== 'hidden') {
                    return el;
                }
            }
            return null;
        },

        _focusCurrentStep() {
            const step = this.currentStep;
            const target = this._findVisibleTarget(step.selector);

            if (!target) {
                this.spot = { top: 0, left: 0, width: 0, height: 0, visible: false };
                this.cardStyle = '';
                this._animateCard();
                return;
            }

            const preRect = target.getBoundingClientRect();
            const needsScroll = preRect.top < 72 || preRect.bottom > window.innerHeight - 160;
            if (needsScroll) {
                target.scrollIntoView({ behavior: 'smooth', block: 'center' });
            }

            setTimeout(() => {
                this._updateGeometry(target);
                this._animateCard();
            }, needsScroll ? 360 : 40);
        },

        _updateGeometry(target) {
            if (!target) return;
            const r = target.getBoundingClientRect();
            const pad = 8;
            const vw = window.innerWidth;
            const vh = window.innerHeight;

            const top = Math.max(4, r.top - pad);
            const left = Math.max(4, r.left - pad);
            const width = Math.min(vw - left - 4, r.width + pad * 2);
            const height = Math.min(vh - top - 4, r.height + pad * 2);

            this.spot = { top, left, width, height, visible: true };

            if (this.$refs.spotRing) {
                gsap.to(this.$refs.spotRing, {
                    top,
                    left,
                    width,
                    height,
                    duration: 0.38,
                    ease: 'power3.out',
                });
            }

            const isMobile = vw < 768;
            const estimatedCardHeight = 275;

            if (isMobile) {
                const spotCenterY = top + height / 2;
                const placeAtTop = spotCenterY > vh * 0.5;
                const cardTop = placeAtTop
                    ? 14
                    : Math.min(vh - estimatedCardHeight - 14, Math.max(top + height + 14, vh - estimatedCardHeight - 18));
                this.cardStyle = `top: ${Math.round(Math.max(12, cardTop))}px; left: 12px; right: 12px; width: auto;`;
            } else {
                const cardWidth = Math.min(390, vw - 32);
                const isLeftSidebarTarget = left < 280 && width < 300;

                if (isLeftSidebarTarget && left + width + cardWidth + 28 < vw) {
                    const cardLeft = left + width + 18;
                    const cardTop = Math.max(16, Math.min(vh - estimatedCardHeight - 16, top - 16));
                    this.cardStyle = `top: ${Math.round(cardTop)}px; left: ${Math.round(cardLeft)}px; width: ${Math.round(cardWidth)}px;`;
                } else {
                    const spaceBelow = vh - (top + height);
                    const placeBelow = spaceBelow >= estimatedCardHeight + 18 || top < estimatedCardHeight + 18;
                    const cardTop = placeBelow
                        ? Math.min(vh - estimatedCardHeight - 16, top + height + 16)
                        : Math.max(16, top - estimatedCardHeight - 16);
                    const cardLeft = Math.max(16, Math.min(vw - cardWidth - 16, left + width / 2 - cardWidth / 2));
                    this.cardStyle = `top: ${Math.round(cardTop)}px; left: ${Math.round(cardLeft)}px; width: ${Math.round(cardWidth)}px;`;
                }
            }
        },

        _animateCard() {
            if (!this.$refs.tourCard) return;
            gsap.killTweensOf(this.$refs.tourCard);
            gsap.fromTo(
                this.$refs.tourCard,
                { y: 10, opacity: 0, scale: 0.97 },
                { y: 0, opacity: 1, scale: 1, duration: 0.3, ease: 'power3.out', clearProps: 'transform' }
            );
        },

        _bindListeners() {
            this._unbindListeners();
            this._resizeHandler = () => {
                if (!this.isOpen) return;
                const target = this._findVisibleTarget(this.currentStep.selector);
                if (target) this._updateGeometry(target);
            };
            this._keyHandler = (e) => {
                if (!this.isOpen) return;
                if (e.key === 'Escape') this.closeTour(true);
                else if (e.key === 'ArrowRight' || e.key === 'Enter') {
                    e.preventDefault();
                    this.nextStep();
                } else if (e.key === 'ArrowLeft') {
                    e.preventDefault();
                    this.prevStep();
                }
            };
            window.addEventListener('resize', this._resizeHandler, { passive: true });
            window.addEventListener('scroll', this._resizeHandler, { passive: true });
            window.addEventListener('keydown', this._keyHandler);
        },

        _unbindListeners() {
            if (this._resizeHandler) {
                window.removeEventListener('resize', this._resizeHandler);
                window.removeEventListener('scroll', this._resizeHandler);
                this._resizeHandler = null;
            }
            if (this._keyHandler) {
                window.removeEventListener('keydown', this._keyHandler);
                this._keyHandler = null;
            }
        },
    }));
}
