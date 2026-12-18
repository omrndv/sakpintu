import Alpine from 'alpinejs';
import { registerSakaAssistant } from './ai-guide/sakaController';
import {
    createIcons,
    Activity,
    AlertCircle,
    AlertTriangle,
    ArrowLeft,
    ArrowRight,
    ArrowUpRight,
    Banknote,
    Bell,
    BookOpen,
    Bookmark,
    Bot,
    Building2,
    Calendar,
    Car,
    Check,
    CheckCircle,
    CheckCircle2,
    ChevronDown,
    ChevronLeft,
    ChevronRight,
    ChevronUp,
    CircleCheck,
    Clock,
    Compass,
    Copy,
    Cpu,
    Crop,
    Crosshair,
    Database,
    Download,
    ExternalLink,
    Eye,
    FileCheck,
    FileSearch,
    FileSliders,
    FileSpreadsheet,
    FileText,
    FileWarning,
    Filter,
    Globe,
    GraduationCap,
    Grid,
    Grid2x2,
    HardDrive,
    Headphones,
    HeartHandshake,
    HeartPulse,
    HelpCircle,
    Home,
    IdCard,
    Image,
    Inbox,
    Info,
    Keyboard,
    Landmark,
    Layers,
    LayoutDashboard,
    LayoutGrid,
    ListChecks,
    ListFilter,
    Lock,
    LogIn,
    LogOut,
    Map,
    MapPin,
    MapPinned,
    Maximize2,
    Menu,
    MessageCircle,
    Minimize2,
    Minus,
    Navigation,
    Pause,
    Pencil,
    Phone,
    Play,
    Plus,
    Printer,
    Receipt,
    RotateCcw,
    Route,
    Scale,
    ScanEye,
    ScanLine,
    Search,
    Send,
    Settings,
    Shield,
    ShieldAlert,
    ShieldCheck,
    SlidersHorizontal,
    Sparkles,
    Star,
    Store,
    Table2,
    Ticket,
    Trash2,
    UploadCloud,
    User,
    UserPlus,
    Users,
    Volume2,
    Wallet,
    WifiOff,
    X,
} from 'lucide';

window.Alpine = Alpine;

const iconSet = {
    Activity,
    AlertCircle,
    AlertTriangle,
    ArrowLeft,
    ArrowRight,
    ArrowUpRight,
    Banknote,
    Bell,
    BookOpen,
    Bookmark,
    Bot,
    Building2,
    Calendar,
    Car,
    Check,
    CheckCircle,
    CheckCircle2,
    ChevronDown,
    ChevronLeft,
    ChevronRight,
    ChevronUp,
    CircleCheck,
    Clock,
    Compass,
    Copy,
    Cpu,
    Crop,
    Crosshair,
    Database,
    Download,
    ExternalLink,
    Eye,
    FileCheck,
    FileSearch,
    FileSliders,
    FileSpreadsheet,
    FileText,
    FileWarning,
    Filter,
    Globe,
    GraduationCap,
    Grid,
    Grid2x2,
    HardDrive,
    Headphones,
    HeartHandshake,
    HeartPulse,
    HelpCircle,
    Home,
    IdCard,
    Image,
    Inbox,
    Info,
    Keyboard,
    Landmark,
    Layers,
    LayoutDashboard,
    LayoutGrid,
    ListChecks,
    ListFilter,
    Lock,
    LogIn,
    LogOut,
    Map,
    MapPin,
    MapPinned,
    Maximize2,
    Menu,
    MessageCircle,
    Minimize2,
    Minus,
    Navigation,
    Pause,
    Pencil,
    Phone,
    Play,
    Plus,
    Printer,
    Receipt,
    RotateCcw,
    Route,
    Scale,
    ScanEye,
    ScanLine,
    Search,
    Send,
    Settings,
    Shield,
    ShieldAlert,
    ShieldCheck,
    SlidersHorizontal,
    Sparkles,
    Star,
    Store,
    Table2,
    Ticket,
    Trash2,
    UploadCloud,
    User,
    UserPlus,
    Users,
    Volume2,
    Wallet,
    WifiOff,
    X,
};

let lucideRaf = null;
let isRenderingLucide = false;
window.refreshLucideIcons = () => {
    if (lucideRaf) cancelAnimationFrame(lucideRaf);
    lucideRaf = requestAnimationFrame(() => {
        lucideRaf = null;
        if (!document.querySelector('[data-lucide]')) return;
        isRenderingLucide = true;
        try {
            createIcons({ icons: iconSet });
        } finally {
            isRenderingLucide = false;
        }
    });
};

if (typeof window !== 'undefined' && typeof MutationObserver !== 'undefined') {
    document.addEventListener('DOMContentLoaded', () => {
        const observer = new MutationObserver((mutations) => {
            if (isRenderingLucide) return;
            for (const m of mutations) {
                if (m.addedNodes && m.addedNodes.length > 0) {
                    for (const node of m.addedNodes) {
                        if (node.nodeType === 1 && (node.hasAttribute?.('data-lucide') || node.querySelector?.('[data-lucide]'))) {
                            window.refreshLucideIcons();
                            return;
                        }
                    }
                }
            }
        });
        observer.observe(document.body, { childList: true, subtree: true });
    });
}

window.sakpintuGo = (url) => {
    if (!url) return;
    document.body.style.transition = 'opacity 160ms ease-out, transform 160ms ease-out';
    document.body.style.opacity = '0.88';
    document.body.style.transform = 'scale(0.992)';
    setTimeout(() => {
        window.location.href = url;
    }, 130);
};

document.addEventListener('DOMContentLoaded', async () => {
    Alpine.directive('sheet-dismiss', (el, { expression }, { evaluate }) => {
        if (!expression) return;

        let closing = false;
        let startY = 0;
        let startX = 0;
        let startTime = 0;
        let dragging = false;
        let pointerDragging = false;
        let startedOnHandle = false;
        let currentDy = 0;
        let wheelAccum = 0;
        let wheelTimer = null;
        let suppressNextClick = false;

        el.addEventListener('click', (e) => {
            if (suppressNextClick) {
                e.preventDefault();
                e.stopPropagation();
                e.stopImmediatePropagation();
                suppressNextClick = false;
            }
        }, true);

        const getScroller = () => el.querySelector('[data-sheet-scroll]') || el;

        const resetStyles = () => {
            el.style.transform = '';
            el.style.transition = '';
            el.style.opacity = '';
        };

        const triggerClose = () => {
            if (closing) return;
            closing = true;
            el.style.transition = 'transform 170ms cubic-bezier(0.22, 1, 0.36, 1), opacity 150ms ease';
            el.style.transform = 'translateY(88px)';
            el.style.opacity = '0.25';
            setTimeout(() => {
                evaluate(expression);
                setTimeout(() => {
                    resetStyles();
                    closing = false;
                }, 80);
            }, 140);
        };

        const snapBack = () => {
            el.style.transition = 'transform 180ms cubic-bezier(0.22, 1, 0.36, 1)';
            el.style.transform = 'translateY(0px)';
            setTimeout(() => {
                if (!closing) resetStyles();
            }, 190);
        };

        el.addEventListener('touchstart', (e) => {
            if (closing || e.touches.length !== 1) return;
            startY = e.touches[0].clientY;
            startX = e.touches[0].clientX;
            startTime = Date.now();
            currentDy = 0;
            dragging = false;
            startedOnHandle = Boolean(e.target.closest('[data-sheet-handle]'));
        }, { passive: true });

        el.addEventListener('touchmove', (e) => {
            if (closing || e.touches.length !== 1) return;
            const dy = e.touches[0].clientY - startY;
            const dx = e.touches[0].clientX - startX;
            const scroller = getScroller();
            const atTop = scroller.scrollTop <= 2;

            if ((dragging || (dy > 6 && Math.abs(dy) > Math.abs(dx))) && (startedOnHandle || atTop)) {
                dragging = true;
                currentDy = Math.max(0, dy);
                if (e.cancelable) e.preventDefault();
                el.style.transition = 'none';
                el.style.transform = `translateY(${Math.min(currentDy * 0.85, 220)}px)`;
            }
        }, { passive: false });

        const onTouchEnd = () => {
            if (!dragging) return;
            const elapsed = Date.now() - startTime;
            dragging = false;
            if (currentDy > 10) {
                suppressNextClick = true;
                setTimeout(() => { suppressNextClick = false; }, 200);
            }
            if (currentDy > 58 || (currentDy > 24 && elapsed < 240)) {
                triggerClose();
            } else {
                snapBack();
            }
        };

        el.addEventListener('touchend', onTouchEnd, { passive: true });
        el.addEventListener('touchcancel', onTouchEnd, { passive: true });

        el.addEventListener('pointerdown', (e) => {
            if (closing || e.pointerType !== 'mouse' || e.button !== 0) return;
            if (!e.target.closest('[data-sheet-handle]')) return;
            pointerDragging = true;
            startY = e.clientY;
            startTime = Date.now();
            currentDy = 0;
        });

        window.addEventListener('pointermove', (e) => {
            if (!pointerDragging || closing) return;
            const dy = e.clientY - startY;
            if (dy > 6) {
                currentDy = dy;
                el.style.transition = 'none';
                el.style.transform = `translateY(${Math.min(currentDy * 0.85, 220)}px)`;
            }
        });

        window.addEventListener('pointerup', () => {
            if (!pointerDragging) return;
            const elapsed = Date.now() - startTime;
            const dy = currentDy;
            pointerDragging = false;
            currentDy = 0;
            if (dy > 8) {
                suppressNextClick = true;
                setTimeout(() => { suppressNextClick = false; }, 200);
            }
            if (dy > 52 || (dy > 20 && elapsed < 240)) {
                triggerClose();
            } else if (dy > 6) {
                snapBack();
            }
        });

        el.addEventListener('wheel', (e) => {
            if (closing) return;
            const scroller = getScroller();
            const nonScrollable = scroller.scrollHeight <= scroller.clientHeight + 6;
            const pullingDownAtTop = scroller.scrollTop <= 2 && e.deltaY < 0;
            const pushingPastBottom = Math.ceil(scroller.scrollTop + scroller.clientHeight) >= scroller.scrollHeight - 2 && e.deltaY > 0;

            if (nonScrollable || pullingDownAtTop || pushingPastBottom) {
                wheelAccum += Math.abs(e.deltaY);
                clearTimeout(wheelTimer);
                wheelTimer = setTimeout(() => { wheelAccum = 0; }, 220);
                if (wheelAccum >= 60) {
                    wheelAccum = 0;
                    triggerClose();
                }
            } else {
                wheelAccum = 0;
            }
        }, { passive: true });
    });

    registerSakaAssistant(Alpine);

    const lazyRegistrations = [];
    if (document.querySelector('[x-data*="sakpintuEducation"]')) {
        lazyRegistrations.push(import('./edukasi').then((m) => m.registerEducationCenter(Alpine)));
    }
    if (document.querySelector('[x-data*="heroOfficerParallax"]')) {
        lazyRegistrations.push(import('./hero-officer-parallax').then((m) => m.registerHeroOfficerParallax(Alpine)));
    }
    if (document.querySelector('[x-data*="wargaOnboardingTour"]')) {
        lazyRegistrations.push(import('./warga-onboarding-tour').then((m) => m.registerWargaOnboardingTour(Alpine)));
    }
    if (lazyRegistrations.length > 0) {
        await Promise.all(lazyRegistrations);
    }

    Alpine.start();
    window.refreshLucideIcons();

    if (!document.documentElement.classList.contains('mode-nyaman') && !document.querySelector('[data-home-gsap-root]')) {
        const loadGsap = () => import('./global-gsap').then((m) => m.initGlobalGsap());
        if ('requestIdleCallback' in window) {
            window.requestIdleCallback(loadGsap, { timeout: 1200 });
        } else {
            setTimeout(loadGsap, 60);
        }
    }

    // Scroll-triggered blur-to-sharp reveal observer
    const revealNodes = document.querySelectorAll('[data-reveal]');
    if (revealNodes.length > 0 && 'IntersectionObserver' in window) {
        const io = new IntersectionObserver(
            (entries) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        const delay = Number(entry.target.getAttribute('data-reveal-delay') || 0);
                        setTimeout(() => entry.target.classList.add('is-visible'), delay);
                        io.unobserve(entry.target);
                    }
                });
            },
            { threshold: 0.12, rootMargin: '0px 0px -24px 0px' }
        );
        revealNodes.forEach((el) => io.observe(el));
    } else {
        revealNodes.forEach((el) => el.classList.add('is-visible'));
    }

    // Subtle top scroll progress bar
    const progressEl = document.getElementById('scroll-progress-bar');
    if (progressEl) {
        const updateProgress = () => {
            const scrollTop = window.scrollY || document.documentElement.scrollTop;
            const docHeight = document.documentElement.scrollHeight - window.innerHeight;
            const ratio = docHeight > 0 ? Math.min(1, Math.max(0, scrollTop / docHeight)) : 0;
            progressEl.style.transform = `scaleX(${ratio})`;
        };
        window.addEventListener('scroll', updateProgress, { passive: true });
        updateProgress();
    }
});
