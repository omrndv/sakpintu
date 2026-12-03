<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'SAKPINTU — Sistem Asistensi Kesiapan Pelayanan Publik Terpadu')</title>
    <meta name="description" content="Satu pintu untuk urusan layanan publik lintas-instansi: diagnosa syarat, inspeksi & kompres berkas on-device, studio surat resmi A4, dan radar tarif resmi anti-pungli.">
    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 32 32'%3E%3Crect width='32' height='32' rx='8' fill='%230F172A'/%3E%3Cpath d='M9 24V12a7 7 0 0 1 14 0v12' fill='none' stroke='%23FFFFFF' stroke-width='2.5'/%3E%3Ccircle cx='16' cy='16' r='2.5' fill='%233B82F6'/%3E%3C/svg%3E">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Serif:ital@0;1&family=JetBrains+Mono:wght@400;500;600&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen flex flex-col bg-[#F8F9FA] text-[#0F172A] selection:bg-[#EFF6FF] selection:text-[#1D4ED8]">
    <!-- Top Sovereign Navigation Bar -->
    <header x-data="{ mobileOpen: false }" class="no-print sticky top-0 z-40 border-b border-slate-200/90 bg-white/95 backdrop-blur-sm">
        <div class="mx-auto flex h-16 max-w-6xl items-center justify-between gap-4 px-4 sm:px-6 lg:px-8">
            <!-- Brand Wordmark -->
            <a href="{{ route('home') }}" class="flex shrink-0 items-center gap-2.5 group">
                <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-[#0F172A] text-white transition-transform duration-200 group-hover:scale-[1.03]">
                    <svg class="h-4.5 w-4.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M5 21V11a7 7 0 0 1 14 0v10" />
                        <circle cx="12" cy="14" r="2" fill="#60A5FA" stroke="none" />
                    </svg>
                </span>
                <div class="leading-none">
                    <span class="block text-[16px] font-extrabold tracking-[-0.03em] text-[#0F172A]">SAKPINTU</span>
                    <span class="hidden text-[10px] font-medium tracking-[0.06em] text-slate-500 uppercase sm:block">Pelayanan Publik Terpadu</span>
                </div>
            </a>

            <!-- Desktop Navigation -->
            <nav aria-label="Navigasi utama" class="hidden items-center gap-1 md:flex">
                @php
                    $navItems = [
                        ['route' => 'home', 'label' => 'Beranda'],
                        ['route' => 'diagnose', 'label' => 'Diagnosa Kasus'],
                        ['route' => 'inspector', 'label' => 'Inspektor Berkas'],
                        ['route' => 'studio', 'label' => 'Studio Surat'],
                        ['route' => 'radar', 'label' => 'Radar Anti-Pungli'],
                    ];
                @endphp
                @foreach ($navItems as $item)
                    @php $active = request()->routeIs($item['route']); @endphp
                    <a
                        href="{{ route($item['route']) }}"
                        class="rounded-lg px-3 py-2 text-[13.5px] font-medium transition-colors duration-150 {{ $active ? 'bg-slate-100 text-[#0F172A] font-semibold' : 'text-slate-600 hover:bg-slate-50 hover:text-[#0F172A]' }}"
                    >
                        {{ $item['label'] }}
                    </a>
                @endforeach
            </nav>

            <!-- Right CTA + Mobile Menu Button -->
            <div class="flex items-center gap-2">
                <a
                    href="{{ route('radar') }}#kalkulator-pungli"
                    class="hidden items-center gap-1.5 rounded-lg bg-[#0F172A] px-3.5 py-2 text-[13px] font-semibold text-white transition-colors duration-150 hover:bg-[#1D4ED8] sm:inline-flex"
                >
                    <i data-lucide="shield-alert" class="h-3.5 w-3.5"></i>
                    Cek Pungli
                </a>
                <button
                    type="button"
                    @click="mobileOpen = !mobileOpen"
                    aria-label="Buka menu navigasi"
                    class="inline-flex h-9 w-9 items-center justify-center rounded-lg border border-slate-200 text-slate-700 hover:bg-slate-50 md:hidden"
                >
                    <i data-lucide="menu" class="h-4.5 w-4.5"></i>
                </button>
            </div>
        </div>

        <!-- Mobile Drawer -->
        <div
            x-show="mobileOpen"
            x-transition.opacity.duration.150ms
            x-cloak
            class="border-t border-slate-200 bg-white px-4 py-3 md:hidden"
        >
            <nav class="flex flex-col gap-1">
                @foreach ($navItems as $item)
                    @php $active = request()->routeIs($item['route']); @endphp
                    <a
                        href="{{ route($item['route']) }}"
                        class="rounded-lg px-3 py-2.5 text-[14px] font-medium {{ $active ? 'bg-slate-100 font-semibold text-[#0F172A]' : 'text-slate-600 hover:bg-slate-50' }}"
                    >
                        {{ $item['label'] }}
                    </a>
                @endforeach
            </nav>
        </div>
    </header>

    <!-- Main Workspace -->
    <main class="flex-1">
        @yield('content')
    </main>

    <!-- Authoritative Civic Footer -->
    <footer class="no-print mt-16 border-t border-slate-200 bg-white">
        <div class="mx-auto flex max-w-6xl flex-col justify-between gap-6 px-4 py-8 sm:px-6 md:flex-row md:items-center lg:px-8">
            <div class="space-y-1">
                <div class="flex items-center gap-2">
                    <span class="text-[14px] font-extrabold tracking-[-0.02em] text-[#0F172A]">SAKPINTU</span>
                    <span class="text-slate-300">·</span>
                    <span class="text-[12px] font-medium text-slate-500">SDG 16: Peace, Justice, and Strong Institutions</span>
                </div>
                <p class="max-w-xl text-[12.5px] leading-relaxed text-slate-500">
                    Sistem Asistensi Kesiapan Pelayanan Publik Terpadu. Analisis kualitas foto berkas berjalan 100% di browser perangkat Anda (tidak pernah diunggah ke server).
                </p>
            </div>
            <div class="flex flex-wrap items-center gap-4 text-[12.5px] font-medium text-slate-600">
                <a href="https://www.lapor.go.id/" target="_blank" rel="noopener noreferrer" class="hover:text-[#1D4ED8] hover:underline">SP4N-LAPOR!</a>
                <a href="https://ombudsman.go.id/" target="_blank" rel="noopener noreferrer" class="hover:text-[#1D4ED8] hover:underline">Ombudsman RI</a>
                <a href="{{ route('radar') }}#usulan-aturan" class="hover:text-[#1D4ED8] hover:underline">Usulkan Pembaruan Aturan</a>
            </div>
        </div>
    </footer>

    @stack('scripts')
</body>
</html>
