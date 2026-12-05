import Alpine from 'alpinejs';
import {
    createIcons,
    AlertTriangle,
    ArrowRight,
    ArrowUpRight,
    Bot,
    Briefcase,
    Building2,
    Car,
    Check,
    ChevronDown,
    ChevronRight,
    ChevronUp,
    CircleCheck,
    Clock,
    Compass,
    Copy,
    Crosshair,
    Download,
    ExternalLink,
    Eye,
    FileCheck,
    FileText,
    GitBranch,
    Globe,
    Headphones,
    Home,
    Image,
    Info,
    Landmark,
    LayoutDashboard,
    ListChecks,
    Lock,
    LogIn,
    LogOut,
    MapPin,
    Menu,
    MessageCircle,
    MessageSquarePlus,
    MoreHorizontal,
    Navigation,
    PanelLeftClose,
    PanelLeftOpen,
    Play,
    Printer,
    RotateCcw,
    Route,
    Scale,
    ScanEye,
    Search,
    Send,
    Shield,
    ShieldAlert,
    ShieldCheck,
    Sparkles,
    Ticket,
    UploadCloud,
    User,
    Users,
    Wallet,
    X,
} from 'lucide';

window.Alpine = Alpine;

const iconSet = {
    AlertTriangle,
    ArrowRight,
    ArrowUpRight,
    Bot,
    Briefcase,
    Building2,
    Car,
    Check,
    ChevronDown,
    ChevronRight,
    ChevronUp,
    CircleCheck,
    Clock,
    Compass,
    Copy,
    Crosshair,
    Download,
    ExternalLink,
    Eye,
    FileCheck,
    FileText,
    GitBranch,
    Globe,
    Headphones,
    Home,
    Image,
    Info,
    Landmark,
    LayoutDashboard,
    ListChecks,
    Lock,
    LogIn,
    LogOut,
    MapPin,
    Menu,
    MessageCircle,
    MessageSquarePlus,
    MoreHorizontal,
    Navigation,
    PanelLeftClose,
    PanelLeftOpen,
    Play,
    Printer,
    RotateCcw,
    Route,
    Scale,
    ScanEye,
    Search,
    Send,
    Shield,
    ShieldAlert,
    ShieldCheck,
    Sparkles,
    Ticket,
    UploadCloud,
    User,
    Users,
    Wallet,
    X,
};

window.refreshLucideIcons = () => createIcons({ icons: iconSet });

document.addEventListener('DOMContentLoaded', () => {
    Alpine.start();
    window.refreshLucideIcons();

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
