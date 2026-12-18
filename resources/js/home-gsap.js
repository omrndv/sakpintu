import { gsap } from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';

gsap.registerPlugin(ScrollTrigger);

let homeLeafletPromise = null;
window.__loadHomeLeaflet = () => {
    if (!homeLeafletPromise) {
        homeLeafletPromise = import('./leaflet-bundle.js');
    }
    return homeLeafletPromise;
};
window.dispatchEvent(new CustomEvent('sakpintu:home-leaflet-loader-ready'));

function initHomeGsap() {
    const root = document.querySelector('[data-home-gsap-root]');
    if (!root) return;

    // Respect SAKPINTU Mode Nyaman (explicit accessibility toggle)
    if (document.documentElement.classList.contains('mode-nyaman')) {
        return;
    }

    const ctx = gsap.context(() => {
        const heroItems = gsap.utils.toArray('[data-gsap-hero-item]');
        if (heroItems.length) {
            gsap.from(heroItems, {
                y: 14,
                duration: 0.55,
                stagger: 0.065,
                ease: 'power3.out',
                clearProps: 'transform',
            });
        }

        // Animated stat counters in Hero strip
        document.querySelectorAll('[data-gsap-count]').forEach((el) => {
            const target = Number(el.getAttribute('data-gsap-count'));
            const suffix = el.getAttribute('data-gsap-suffix') || '';
            if (!Number.isFinite(target) || target <= 0) return;

            const counter = { val: 0 };
            gsap.to(counter, {
                val: target,
                duration: 1.25,
                delay: 0.35,
                ease: 'power2.out',
                onUpdate: () => {
                    el.textContent = `${Math.round(counter.val)}${suffix}`;
                },
            });
        });

        // Subtle magnetic micro-interaction on primary CTA buttons (desktop pointer only)
        if (window.matchMedia?.('(pointer: fine)').matches) {
            document.querySelectorAll('[data-gsap-magnetic]').forEach((btn) => {
                const xTo = gsap.quickTo(btn, 'x', { duration: 0.35, ease: 'power3.out' });
                const yTo = gsap.quickTo(btn, 'y', { duration: 0.35, ease: 'power3.out' });

                btn.addEventListener('pointermove', (e) => {
                    if (document.documentElement.classList.contains('mode-nyaman')) return;
                    const r = btn.getBoundingClientRect();
                    const dx = ((e.clientX - r.left) / r.width - 0.5) * 7;
                    const dy = ((e.clientY - r.top) / r.height - 0.5) * 5;
                    xTo(dx);
                    yTo(dy);
                });

                btn.addEventListener('pointerleave', () => {
                    xTo(0);
                    yTo(0);
                });
            });
        }

        // 2. INSTITUTIONS REFERENCE STRIP
        const instSection = document.querySelector('[data-gsap-section="institutions"]');
        if (instSection) {
            const items = instSection.querySelectorAll('[data-gsap-inst]');
            gsap.from(items, {
                y: 18,
                opacity: 0,
                duration: 0.55,
                stagger: 0.06,
                ease: 'power2.out',
                clearProps: 'transform,opacity',
                scrollTrigger: {
                    trigger: instSection,
                    start: 'top 86%',
                    once: true,
                },
            });
        }

        // 3. INTERACTIVE 4-TAB CORE FEATURES SHOWCASE
        const featSection = document.querySelector('[data-gsap-section="features"]');
        if (featSection) {
            const headerEls = featSection.querySelectorAll('[data-gsap-feature-header]');
            const tabEls = featSection.querySelectorAll('[data-gsap-feature-tab]');
            const cardEls = featSection.querySelectorAll('[data-gsap-feature-card]');

            const tl = gsap.timeline({
                scrollTrigger: {
                    trigger: featSection,
                    start: 'top 82%',
                    once: true,
                },
            });

            if (headerEls.length) {
                tl.from(headerEls, {
                    y: 22,
                    opacity: 0,
                    duration: 0.6,
                    stagger: 0.07,
                    ease: 'power3.out',
                    clearProps: 'transform,opacity',
                });
            }

            if (tabEls.length) {
                tl.from(tabEls, {
                    y: 14,
                    opacity: 0,
                    duration: 0.45,
                    stagger: 0.05,
                    ease: 'power2.out',
                    clearProps: 'transform,opacity',
                }, '-=0.3');
            }

            if (cardEls.length) {
                tl.from(cardEls, {
                    y: 26,
                    opacity: 0,
                    scale: 0.98,
                    duration: 0.65,
                    stagger: 0.09,
                    ease: 'power3.out',
                    clearProps: 'transform,opacity',
                }, '-=0.25');
            }

            // Smooth panel animation whenever user switches feature tab
            const panel = featSection.querySelector('[data-gsap-feature-panel]');
            if (panel) {
                tabEls.forEach((tabBtn) => {
                    tabBtn.addEventListener('click', () => {
                        if (document.documentElement.classList.contains('mode-nyaman')) return;
                        gsap.fromTo(
                            panel.querySelectorAll('[data-gsap-feature-card]'),
                            { y: 12, opacity: 0.35 },
                            {
                                y: 0,
                                opacity: 1,
                                duration: 0.36,
                                stagger: 0.04,
                                ease: 'power2.out',
                                overwrite: 'auto',
                                clearProps: 'transform,opacity',
                            }
                        );
                    });
                });
            }
        }

        // 4. LIVE OPENSTREETMAP RADAR SECTION
        const radarSection = document.querySelector('[data-gsap-section="radar"]');
        if (radarSection) {
            const mapCol = radarSection.querySelector('[data-gsap-radar-map]');
            const copyCol = radarSection.querySelector('[data-gsap-radar-copy]');
            const legends = radarSection.querySelectorAll('[data-gsap-legend]');

            const tl = gsap.timeline({
                scrollTrigger: {
                    trigger: radarSection,
                    start: 'top 80%',
                    once: true,
                },
            });

            if (mapCol) {
                tl.from(mapCol, {
                    x: -26,
                    scale: 0.98,
                    opacity: 0,
                    duration: 0.75,
                    ease: 'power3.out',
                    clearProps: 'transform,opacity',
                });
            }

            if (copyCol) {
                tl.from(copyCol, {
                    x: 26,
                    opacity: 0,
                    duration: 0.72,
                    ease: 'power3.out',
                    clearProps: 'transform,opacity',
                }, '-=0.55');
            }

            if (legends.length) {
                tl.from(legends, {
                    y: 12,
                    opacity: 0,
                    duration: 0.42,
                    stagger: 0.05,
                    ease: 'power2.out',
                    clearProps: 'transform,opacity',
                }, '-=0.35');
            }
        }

        // 5. 4 REAL-WORLD USE CASE EDITORIAL CARDS
        const usecaseSection = document.querySelector('[data-gsap-section="usecases"]');
        if (usecaseSection) {
            const headerEls = usecaseSection.querySelectorAll('[data-gsap-usecase-header]');
            const cards = usecaseSection.querySelectorAll('[data-gsap-usecase-card]');

            const tl = gsap.timeline({
                scrollTrigger: {
                    trigger: usecaseSection,
                    start: 'top 82%',
                    once: true,
                },
            });

            if (headerEls.length) {
                tl.from(headerEls, {
                    y: 20,
                    opacity: 0,
                    duration: 0.58,
                    stagger: 0.07,
                    ease: 'power3.out',
                    clearProps: 'transform,opacity',
                });
            }

            if (cards.length) {
                tl.from(cards, {
                    y: 32,
                    scale: 0.97,
                    opacity: 0,
                    duration: 0.65,
                    stagger: 0.09,
                    ease: 'power3.out',
                    clearProps: 'transform,opacity',
                }, '-=0.3');
            }
        }

        // 6. SPLIT HELP + FAQ ACCORDION
        const faqSection = document.querySelector('[data-gsap-section="faq"]');
        if (faqSection) {
            const leftCol = faqSection.querySelector('[data-gsap-faq-left]');
            const rightCol = faqSection.querySelector('[data-gsap-faq-right]');

            const tl = gsap.timeline({
                scrollTrigger: {
                    trigger: faqSection,
                    start: 'top 82%',
                    once: true,
                },
            });

            if (leftCol) {
                tl.from(leftCol, {
                    y: 24,
                    opacity: 0,
                    duration: 0.65,
                    ease: 'power3.out',
                    clearProps: 'transform,opacity',
                });
            }

            if (rightCol) {
                tl.from(rightCol, {
                    y: 28,
                    opacity: 0,
                    duration: 0.68,
                    ease: 'power3.out',
                    clearProps: 'transform,opacity',
                }, '-=0.45');
            }
        }
    }, root);

    // Refresh ScrollTrigger positions once lazy images & Leaflet finish sizing
    window.addEventListener('load', () => {
        ScrollTrigger.refresh();
    }, { once: true });

    // Clean up if navigated away
    window.addEventListener('pagehide', () => {
        ctx.revert();
    }, { once: true });
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initHomeGsap, { once: true });
} else {
    initHomeGsap();
}
