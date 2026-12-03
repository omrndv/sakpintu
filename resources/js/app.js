import Alpine from 'alpinejs';
import {
    createIcons,
    ArrowRight,
    ArrowUpRight,
    Copy,
    ExternalLink,
    FileText,
    GitBranch,
    Image,
    Menu,
    Printer,
    ScanEye,
    Search,
    ShieldAlert,
    ShieldCheck,
    Sparkles,
    UploadCloud,
} from 'lucide';

window.Alpine = Alpine;
Alpine.start();

document.addEventListener('DOMContentLoaded', () => {
    createIcons({
        icons: {
            ArrowRight,
            ArrowUpRight,
            Copy,
            ExternalLink,
            FileText,
            GitBranch,
            Image,
            Menu,
            Printer,
            ScanEye,
            Search,
            ShieldAlert,
            ShieldCheck,
            Sparkles,
            UploadCloud,
        },
    });
});
