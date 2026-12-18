import { gsap } from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';

gsap.registerPlugin(ScrollTrigger);

const EXCLUDED_ANCESTORS = [
    '[data-home-gsap-root]',
    '[x-cloak]',
    '.leaflet-container',
    '.maplibregl-map',
    '[role="dialog"]',
    '.no-print-skip-gsap',
].join(', ');

function isAnimatable(el) {
    if (!el || el.closest(EXCLUDED_ANCESTORS)) return false;
    const style = window.getComputedStyle(el);
    if (style.display === 'none' || style.visibility === 'hidden') return false;
    if (style.position === 'fixed') return false;
    return true;
}

export function initGlobalGsap() {
    // Respect SAKPINTU Mode Nyaman
    if (document.documentElement.classList.contains('mode-nyaman')) {
        return;
    }

    // Landing page uses its dedicated choreography in home-gsap.js
    const isHomePage = Boolean(document.querySelector('[data-home-gsap-root]'));

    const ctx = gsap.context(() => {
        // Subtle magnetic micro-interaction on primary .btn-gov buttons across all pages
        if (window.matchMedia?.('(pointer: fine)').matches) {
            document.querySelectorAll('.btn-gov:not([data-gsap-magnetic])').forEach((btn) => {
                if (!isAnimatable(btn) || btn.offsetWidth > 340) return;
                const xTo = gsap.quickTo(btn, 'x', { duration: 0.32, ease: 'power3.out' });
                const yTo = gsap.quickTo(btn, 'y', { duration: 0.32, ease: 'power3.out' });

                btn.addEventListener('pointermove', (e) => {
                    if (document.documentElement.classList.contains('mode-nyaman')) return;
                    const r = btn.getBoundingClientRect();
                    if (r.width <= 0 || r.height <= 0) return;
                    xTo(((e.clientX - r.left) / r.width - 0.5) * 6);
                    yTo(((e.clientY - r.top) / r.height - 0.5) * 4);
                });

                btn.addEventListener('pointerleave', () => {
                    xTo(0);
                    yTo(0);
                });
            });
        }

        if (isHomePage) return;

        // 1. Above-the-fold page header / hero entrance (h1 + immediate lead copy & primary controls)
        const h1 = document.querySelector('h1');
        if (h1 && isAnimatable(h1)) {
            const heroContainer = h1.closest('section, header, main > div') || h1.parentElement;
            const targets = [];

            targets.push(h1);
            const siblingP = h1.nextElementSibling;
            if (siblingP && siblingP.tagName === 'P' && isAnimatable(siblingP)) {
                targets.push(siblingP);
            }

            if (heroContainer) {
                heroContainer.querySelectorAll(':scope > form, :scope > .mt-4, :scope > .mt-5, :scope > .mt-6').forEach((el) => {
                    if (!targets.includes(el) && isAnimatable(el)) {
                        targets.push(el);
                    }
                });
            }

            gsap.from(targets, {
                y: 20,
                opacity: 0,
                duration: 0.6,
                stagger: 0.075,
                ease: 'power3.out',
                clearProps: 'transform,opacity',
            });
        }

        // 2. Scroll-triggered section reveals (skipping first section & full-bleed map containers)
        const sections = Array.from(document.querySelectorAll('main section, body > section')).filter(
            (sec, idx) => idx > 0 && isAnimatable(sec) && !sec.querySelector('#map, canvas')
        );

        if (sections.length > 0) {
            ScrollTrigger.batch(sections, {
                start: 'top 88%',
                once: true,
                onEnter: (batch) => {
                    gsap.from(batch, {
                        y: 22,
                        opacity: 0,
                        duration: 0.6,
                        stagger: 0.08,
                        ease: 'power3.out',
                        clearProps: 'transform,opacity',
                    });
                },
            });
        }

        // 3. Scroll-triggered batch reveal for cards across Diagnosa, Edukasi, Warga, Admin, Radar, Studio, Inspector
        const cardSelectors = [
            '.card-spring',
            '.editorial-card',
            '.module-card',
            'main .rounded-2xl.border',
        ].join(', ');

        const cards = Array.from(document.querySelectorAll(cardSelectors)).filter((card) => {
            if (!isAnimatable(card)) return false;
            // Avoid double-animating a card nested inside an already-animated card
            if (card.parentElement?.closest(cardSelectors)) return false;
            return true;
        });

        if (cards.length > 0) {
            ScrollTrigger.batch(cards, {
                start: 'top 90%',
                once: true,
                onEnter: (batch) => {
                    gsap.from(batch, {
                        y: 22,
                        scale: 0.985,
                        opacity: 0,
                        duration: 0.55,
                        stagger: 0.06,
                        ease: 'power3.out',
                        clearProps: 'transform,opacity',
                    });
                },
            });
        }
    });

    window.addEventListener('load', () => {
        ScrollTrigger.refresh();
    }, { once: true });

    window.addEventListener('pagehide', () => {
        ctx.revert();
    }, { once: true });
}
