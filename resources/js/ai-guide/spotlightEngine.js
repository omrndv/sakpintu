/**
 * Interactive SVG Cutout Spotlight Overlay Engine for Saka Co-Pilot.
 * - Waits for `[data-ai-guide="<targetId>"]` via MutationObserver + polling
 * - Smooth-scrolls target into view
 * - Draws full-screen SVG backdrop dimming with dynamic rounded cutout hole (100% click-through!)
 * - Renders pulsing glowing ring + animated pointer arrow + floating interactive guide card
 * - Auto-advances when the user clicks the real highlighted DOM element
 */

export class SakaSpotlightEngine {
    constructor(callbacks = {}) {
        this.onNext = callbacks.onNext || (() => {});
        this.onRepeatVoice = callbacks.onRepeatVoice || (() => {});
        this.onClose = callbacks.onClose || (() => {});
        this.onTargetRectChange = callbacks.onTargetRectChange || (() => {});

        this.root = null;
        this.activeTargetEl = null;
        this.activeOptions = null;
        this.resizeObserver = null;
        this.mutationObserver = null;
        this.pollTimer = null;
        this.clickHandler = null;
        this.boundReposition = () => this.updateGeometry();
    }

    ensureRoot() {
        if (this.root && document.body.contains(this.root)) return this.root;

        const el = document.createElement('div');
        el.id = 'saka-spotlight-root';
        el.className = 'no-print fixed inset-0 z-[9990] pointer-events-none';
        el.style.display = 'none';
        el.innerHTML = `
            <svg class="saka-spotlight-svg fixed inset-0 h-full w-full pointer-events-none" aria-hidden="true">
                <defs>
                    <mask id="saka-cutout-mask">
                        <rect x="0" y="0" width="100%" height="100%" fill="white" />
                        <rect id="saka-cutout-hole" x="0" y="0" width="0" height="0" rx="14" ry="14" fill="black" />
                    </mask>
                </defs>
                <rect x="0" y="0" width="100%" height="100%" fill="rgba(11, 12, 12, 0.56)" mask="url(#saka-cutout-mask)" />
            </svg>

            <div id="saka-spotlight-ring" class="saka-spotlight-ring fixed pointer-events-none rounded-2xl"></div>

            <div id="saka-spotlight-arrow" class="saka-spotlight-arrow fixed pointer-events-none flex items-center justify-center">
                <svg width="26" height="26" viewBox="0 0 24 24" fill="none">
                    <circle cx="12" cy="12" r="11" fill="#00703C" stroke="#FFFFFF" stroke-width="2"/>
                    <path d="M12 7v9M8 12.5L12 16.5L16 12.5" stroke="#FFFFFF" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </div>

            <div id="saka-guide-card" class="pointer-events-auto fixed z-[9995] w-[min(320px,calc(100vw-24px))] rounded-2xl border border-white/80 bg-white/98 p-4 shadow-[0_22px_50px_-14px_rgba(11,12,12,0.38)] backdrop-blur-md transition-[top,left,opacity] duration-200">
                <div class="flex items-center justify-between gap-2">
                    <span id="saka-card-badge" class="inline-flex items-center rounded-full bg-[#E6F4EC] px-2.5 py-0.5 text-[0.68rem] font-bold tracking-[0.03em] text-[#005A30]">Panduan Saka</span>
                    <span id="saka-card-progress" class="font-mono-num text-[0.68rem] font-semibold text-[#6B7280]"></span>
                </div>
                <h4 id="saka-card-title" class="mt-2 text-[0.94rem] font-bold leading-snug text-[#111827]"></h4>
                <p id="saka-card-desc" class="mt-1 text-[0.78rem] leading-relaxed text-[#505A5F]"></p>
                <div class="mt-3.5 flex flex-wrap items-center gap-1.5">
                    <button type="button" id="saka-btn-next" class="btn-lime px-3.5 py-1.5 text-[0.75rem]">Lanjut</button>
                    <button type="button" id="saka-btn-repeat" class="rounded-lg border border-black/12 bg-[#F3F2F1] px-2.5 py-1.5 text-[0.74rem] font-semibold text-[#111827] hover:bg-[#E6F4EC] hover:text-[#005A30]">Ulangi Suara</button>
                    <button type="button" id="saka-btn-close" class="ml-auto rounded-lg px-2 py-1.5 text-[0.74rem] font-semibold text-[#6B7280] hover:bg-black/5 hover:text-[#111827]">Tutup</button>
                </div>
            </div>
        `;

        document.body.appendChild(el);
        this.root = el;

        el.querySelector('#saka-btn-next').addEventListener('click', () => this.onNext());
        el.querySelector('#saka-btn-repeat').addEventListener('click', () => this.onRepeatVoice());
        el.querySelector('#saka-btn-close').addEventListener('click', () => this.onClose());

        return el;
    }

    findTarget(targetId) {
        if (!targetId) return null;
        const candidates = document.querySelectorAll(`[data-ai-guide="${CSS.escape(targetId)}"]`);
        for (const el of candidates) {
            const rect = el.getBoundingClientRect();
            if (rect.width > 0 && rect.height > 0) {
                return el;
            }
        }
        return candidates[0] || null;
    }

    waitForTarget(targetId, timeoutMs = 5500) {
        return new Promise((resolve) => {
            const immediate = this.findTarget(targetId);
            if (immediate) {
                resolve(immediate);
                return;
            }

            const start = Date.now();
            const cleanup = () => {
                if (this.mutationObserver) {
                    this.mutationObserver.disconnect();
                    this.mutationObserver = null;
                }
                if (this.pollTimer) {
                    clearInterval(this.pollTimer);
                    this.pollTimer = null;
                }
            };

            const check = () => {
                const found = this.findTarget(targetId);
                if (found) {
                    cleanup();
                    resolve(found);
                } else if (Date.now() - start >= timeoutMs) {
                    cleanup();
                    resolve(null);
                }
            };

            this.mutationObserver = new MutationObserver(check);
            this.mutationObserver.observe(document.body, { childList: true, subtree: true, attributes: true });
            this.pollTimer = setInterval(check, 180);
        });
    }

    async highlight(options) {
        this.clear(false);
        const target = await this.waitForTarget(options.targetId);
        if (!target) {
            return false;
        }

        this.activeTargetEl = target;
        this.activeOptions = options;
        const root = this.ensureRoot();

        target.scrollIntoView({ behavior: 'smooth', block: 'center', inline: 'nearest' });

        // Populate Floating Guide Card
        root.querySelector('#saka-card-badge').textContent = options.badgeText || 'Panduan Saka';
        root.querySelector('#saka-card-title').textContent = options.title || 'Langkah Panduan';
        root.querySelector('#saka-card-desc').textContent = options.instruction || '';
        const progressEl = root.querySelector('#saka-card-progress');
        const nextBtn = root.querySelector('#saka-btn-next');

        if (options.totalSteps && options.totalSteps > 1) {
            progressEl.textContent = `Langkah ${options.stepNumber || 1} dari ${options.totalSteps}`;
            nextBtn.textContent = (options.stepNumber || 1) >= options.totalSteps ? 'Selesai' : 'Lanjut';
        } else {
            progressEl.textContent = '';
            nextBtn.textContent = 'Mengerti';
        }

        root.style.display = 'block';

        // Track scroll, resize & layout shifts
        window.addEventListener('scroll', this.boundReposition, { passive: true, capture: true });
        window.addEventListener('resize', this.boundReposition, { passive: true });
        if ('ResizeObserver' in window) {
            this.resizeObserver = new ResizeObserver(this.boundReposition);
            this.resizeObserver.observe(target);
        }

        // Auto-Advance when the user clicks the real target element!
        this.clickHandler = () => {
            if (typeof options.onUserClickTarget === 'function') {
                options.onUserClickTarget();
            }
        };
        target.addEventListener('click', this.clickHandler, { capture: true, once: true });

        // Reposition immediately and after smooth scroll settles
        this.updateGeometry();
        setTimeout(() => this.updateGeometry(), 260);
        setTimeout(() => this.updateGeometry(), 560);

        return true;
    }

    updateGeometry() {
        if (!this.root || !this.activeTargetEl) return;

        const rect = this.activeTargetEl.getBoundingClientRect();
        const pad = 7;
        const x = Math.max(4, rect.left - pad);
        const y = Math.max(4, rect.top - pad);
        const w = Math.min(window.innerWidth - 8, rect.width + pad * 2);
        const h = rect.height + pad * 2;

        const hole = this.root.querySelector('#saka-cutout-hole');
        if (hole) {
            hole.setAttribute('x', String(x));
            hole.setAttribute('y', String(y));
            hole.setAttribute('width', String(Math.max(0, w)));
            hole.setAttribute('height', String(Math.max(0, h)));
        }

        const ring = this.root.querySelector('#saka-spotlight-ring');
        if (ring) {
            ring.style.left = `${x}px`;
            ring.style.top = `${y}px`;
            ring.style.width = `${Math.max(0, w)}px`;
            ring.style.height = `${Math.max(0, h)}px`;
        }

        const arrow = this.root.querySelector('#saka-spotlight-arrow');
        const card = this.root.querySelector('#saka-guide-card');
        if (!card) return;

        const cardRect = card.getBoundingClientRect();
        const cardW = cardRect.width || Math.min(320, window.innerWidth - 24);
        const cardH = cardRect.height || 170;
        const vw = window.innerWidth;
        const vh = window.innerHeight;
        const margin = 12;

        const spaceBelow = vh - (y + h) - margin;
        const spaceAbove = y - margin;

        let cardTop;
        let cardLeft = Math.min(vw - cardW - margin, Math.max(margin, x + w / 2 - cardW / 2));
        let arrowTop;
        let arrowRotation = 0;

        if (spaceBelow >= cardH + 22 || spaceBelow >= spaceAbove) {
            // Place card cleanly BELOW target
            cardTop = Math.min(vh - cardH - 76, y + h + 22);
            arrowTop = y + h - 4;
            arrowRotation = 180; // points UP toward target
        } else {
            // Place card cleanly ABOVE target
            cardTop = Math.max(margin, y - cardH - 22);
            arrowTop = y - 22;
            arrowRotation = 0; // points DOWN toward target
        }

        card.style.left = `${Math.round(cardLeft)}px`;
        card.style.top = `${Math.round(Math.max(margin, cardTop))}px`;

        if (arrow) {
            const arrowLeft = Math.min(vw - 38, Math.max(12, x + w / 2 - 13));
            arrow.style.left = `${Math.round(arrowLeft)}px`;
            arrow.style.top = `${Math.round(Math.max(6, Math.min(vh - 34, arrowTop)))}px`;
            arrow.style.transform = `rotate(${arrowRotation}deg)`;
        }

        this.onTargetRectChange({ x, y, w, h, right: x + w, bottom: y + h });
    }

    clear(notifyRect = true) {
        if (this.activeTargetEl && this.clickHandler) {
            this.activeTargetEl.removeEventListener('click', this.clickHandler, { capture: true });
        }
        if (this.resizeObserver) {
            this.resizeObserver.disconnect();
            this.resizeObserver = null;
        }
        if (this.mutationObserver) {
            this.mutationObserver.disconnect();
            this.mutationObserver = null;
        }
        if (this.pollTimer) {
            clearInterval(this.pollTimer);
            this.pollTimer = null;
        }
        window.removeEventListener('scroll', this.boundReposition, { capture: true });
        window.removeEventListener('resize', this.boundReposition);

        this.activeTargetEl = null;
        this.activeOptions = null;
        this.clickHandler = null;

        if (this.root) {
            this.root.style.display = 'none';
        }
        if (notifyRect) {
            this.onTargetRectChange(null);
        }
    }
}
