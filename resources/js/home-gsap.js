let homeLeafletPromise = null;
window.__loadHomeLeaflet = () => {
    if (!homeLeafletPromise) {
        homeLeafletPromise = import('./leaflet-bundle.js');
    }
    return homeLeafletPromise;
};
window.dispatchEvent(new CustomEvent('sakpintu:home-leaflet-loader-ready'));

function initHomeAnimations() {
    const root = document.querySelector('[data-home-gsap-root]');
    if (!root) return;

    const prefersReduced = window.matchMedia?.('(prefers-reduced-motion: reduce)').matches;
    if (prefersReduced || document.documentElement.classList.contains('mode-nyaman')) {
        return;
    }

    const animateIn = (nodes, { y = 18, x = 0, duration = 520, stagger = 55 } = {}) => {
        const list = Array.from(nodes);
        if (!list.length) return;
        list.forEach((el, idx) => {
            el.style.opacity = '0';
            el.style.transform = `translate3d(${x}px, ${y}px, 0)`;
            el.style.transition = `opacity ${duration}ms cubic-bezier(0.22, 1, 0.36, 1) ${idx * stagger}ms, transform ${duration}ms cubic-bezier(0.22, 1, 0.36, 1) ${idx * stagger}ms`;
        });
        requestAnimationFrame(() => {
            requestAnimationFrame(() => {
                list.forEach((el) => {
                    el.style.opacity = '1';
                    el.style.transform = 'translate3d(0, 0, 0)';
                });
                const totalMs = duration + list.length * stagger + 80;
                setTimeout(() => {
                    list.forEach((el) => {
                        el.style.transition = '';
                        el.style.transform = '';
                        el.style.opacity = '';
                    });
                }, totalMs);
            });
        });
    };

    const heroItems = root.querySelectorAll('[data-gsap-hero-item]');
    if (heroItems.length) {
        animateIn(heroItems, { y: 12, duration: 480, stagger: 55 });
    }

    root.querySelectorAll('[data-gsap-count]').forEach((el) => {
        const target = Number(el.getAttribute('data-gsap-count'));
        const suffix = el.getAttribute('data-gsap-suffix') || '';
        if (!Number.isFinite(target) || target <= 0) return;

        const duration = 950;
        const startDelay = 250;
        setTimeout(() => {
            const start = performance.now();
            const tick = (now) => {
                const progress = Math.min(1, (now - start) / duration);
                const eased = 1 - Math.pow(1 - progress, 3);
                el.textContent = `${Math.round(target * eased)}${suffix}`;
                if (progress < 1) requestAnimationFrame(tick);
            };
            requestAnimationFrame(tick);
        }, startDelay);
    });

    const sectionSpecs = [
        { selector: '[data-gsap-section="institutions"]', items: '[data-gsap-inst]', y: 16, stagger: 45 },
        { selector: '[data-gsap-section="features"]', items: '[data-gsap-feature-header], [data-gsap-feature-tab], [data-gsap-feature-card]', y: 20, stagger: 50 },
        { selector: '[data-gsap-section="radar"]', items: '[data-gsap-radar-map], [data-gsap-radar-copy], [data-gsap-legend]', y: 18, stagger: 55 },
        { selector: '[data-gsap-section="usecases"]', items: '[data-gsap-usecase-header], [data-gsap-usecase-card]', y: 22, stagger: 55 },
        { selector: '[data-gsap-section="faq"]', items: '[data-gsap-faq-left], [data-gsap-faq-right]', y: 20, stagger: 70 },
    ];

    if ('IntersectionObserver' in window) {
        const observer = new IntersectionObserver(
            (entries) => {
                entries.forEach((entry) => {
                    if (!entry.isIntersecting) return;
                    const spec = sectionSpecs.find((s) => entry.target.matches(s.selector));
                    if (spec) {
                        const nodes = entry.target.querySelectorAll(spec.items);
                        animateIn(nodes, { y: spec.y, duration: 540, stagger: spec.stagger });
                    }
                    observer.unobserve(entry.target);
                });
            },
            { threshold: 0.08, rootMargin: '0px 0px -40px 0px' }
        );

        sectionSpecs.forEach((spec) => {
            const section = root.querySelector(spec.selector);
            if (!section) return;
            const rect = section.getBoundingClientRect();
            if (rect.top < window.innerHeight * 0.92) {
                animateIn(section.querySelectorAll(spec.items), { y: spec.y, duration: 540, stagger: spec.stagger });
            } else {
                section.querySelectorAll(spec.items).forEach((el) => {
                    el.style.opacity = '0';
                    el.style.transform = `translate3d(0, ${spec.y}px, 0)`;
                });
                observer.observe(section);
            }
        });
    }

    const featSection = root.querySelector('[data-gsap-section="features"]');
    const panel = featSection?.querySelector('[data-gsap-feature-panel]');
    if (featSection && panel) {
        featSection.querySelectorAll('[data-gsap-feature-tab]').forEach((tabBtn) => {
            tabBtn.addEventListener('click', () => {
                if (document.documentElement.classList.contains('mode-nyaman')) return;
                animateIn(panel.querySelectorAll('[data-gsap-feature-card]'), { y: 10, duration: 280, stagger: 35 });
            });
        });
    }
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initHomeAnimations, { once: true });
} else {
    initHomeAnimations();
}
