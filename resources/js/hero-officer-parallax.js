/**
 * SAKPINTU Hero Multi-Layer Depth Parallax (Alpine.js Component)
 *
 * Smoothly interpolates (lerps) cursor & scroll parallax across three depth layers
 * (outer doorway arch, inner sage kawung arch, and foreground officer portrait)
 * with automatic idle RAF sleep and Mode Nyaman opt-out.
 */
export function registerHeroOfficerParallax(Alpine) {
    Alpine.data('heroOfficerParallax', () => ({
        // Current smoothed values
        cx: 0,
        cy: 0,
        cs: 0,
        // Target values
        tx: 0,
        ty: 0,
        ts: 0,
        // Computed layer styles
        outerArchStyle: 'transform: translate3d(0px, 0px, 0)',
        innerArchStyle: 'transform: translate3d(0px, 0px, 0)',
        officerStyle: 'transform: translate3d(0px, 0px, 0)',
        _rafId: null,
        _cleanupFns: [],

        init() {
            const heroSection = this.$el.closest('section') || document.body;

            const isDisabled = () =>
                document.documentElement.classList.contains('mode-nyaman');

            const onPointerMove = (e) => {
                if (isDisabled() || e.pointerType === 'touch') return;
                const rect = heroSection.getBoundingClientRect();
                if (rect.width <= 0 || rect.height <= 0) return;

                const nx = Math.max(-0.5, Math.min(0.5, (e.clientX - rect.left) / rect.width - 0.5));
                const ny = Math.max(-0.5, Math.min(0.5, (e.clientY - rect.top) / rect.height - 0.5));
                this.tx = nx;
                this.ty = ny;
                this._scheduleTick();
            };

            const onPointerLeave = () => {
                this.tx = 0;
                this.ty = 0;
                this._scheduleTick();
            };

            const onScroll = () => {
                if (isDisabled()) {
                    this.ts = 0;
                } else {
                    this.ts = Math.max(0, Math.min(1, window.scrollY / 520));
                }
                this._scheduleTick();
            };

            heroSection.addEventListener('pointermove', onPointerMove, { passive: true });
            heroSection.addEventListener('pointerleave', onPointerLeave, { passive: true });
            window.addEventListener('scroll', onScroll, { passive: true });

            // Sync initial scroll position
            onScroll();

            this._cleanupFns.push(() => {
                heroSection.removeEventListener('pointermove', onPointerMove);
                heroSection.removeEventListener('pointerleave', onPointerLeave);
                window.removeEventListener('scroll', onScroll);
            });
        },

        destroy() {
            if (this._rafId) {
                cancelAnimationFrame(this._rafId);
                this._rafId = null;
            }
            this._cleanupFns.forEach((fn) => fn());
            this._cleanupFns = [];
        },

        _scheduleTick() {
            if (this._rafId) return;
            this._rafId = requestAnimationFrame(() => this._tick());
        },

        _tick() {
            this._rafId = null;

            if (document.documentElement.classList.contains('mode-nyaman')) {
                this.cx = 0;
                this.cy = 0;
                this.cs = 0;
                this.tx = 0;
                this.ty = 0;
                this.ts = 0;
                this._applyStyles();
                return;
            }

            const ease = 0.085;
            this.cx += (this.tx - this.cx) * ease;
            this.cy += (this.ty - this.cy) * ease;
            this.cs += (this.ts - this.cs) * 0.12;

            this._applyStyles();

            const stillMoving =
                Math.abs(this.tx - this.cx) > 0.0008 ||
                Math.abs(this.ty - this.cy) > 0.0008 ||
                Math.abs(this.ts - this.cs) > 0.0008;

            if (stillMoving) {
                this._scheduleTick();
            }
        },

        _applyStyles() {
            const x = this.cx;
            const y = this.cy;
            const s = this.cs;

            // Back layer: Outer arch (moves with cursor & drifts subtly downward on scroll)
            const ox = (x * 20).toFixed(2);
            const oy = (y * 12 + s * 22).toFixed(2);
            this.outerArchStyle = `transform: translate3d(${ox}px, ${oy}px, 0)`;

            // Mid layer: Inner sage kawung arch
            const ix = (x * 11).toFixed(2);
            const iy = (y * 7 + s * 12).toFixed(2);
            this.innerArchStyle = `transform: translate3d(${ix}px, ${iy}px, 0)`;

            // Foreground layer: Officer portrait (counter-parallax + subtle 3D tilt, bounded so head never clips)
            const fx = (x * -12).toFixed(2);
            const fy = (y * -6 + s * -10).toFixed(2);
            const ry = (x * 3.6).toFixed(2);
            const rx = (y * -2.2).toFixed(2);
            this.officerStyle = `transform: translate3d(${fx}px, ${fy}px, 0) rotateY(${ry}deg) rotateX(${rx}deg)`;
        },
    }));
}
