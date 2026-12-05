<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'SAKPINTU — Satu Pintu Kesiapan Layanan Publik')</title>
    <meta name="description" content="Satu pintu untuk urusan layanan publik lintas-instansi: diagnosa syarat, peta instansi & radar pungli 4 warna, cek foto berkas, buat surat resmi A4, portal pelaporan, dan live chat CS.">
    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 32 32'%3E%3Ccircle cx='16' cy='16' r='15' fill='%230B0C0C'/%3E%3Cpath d='M10 22V13a6 6 0 0 1 12 0v9' fill='none' stroke='%23FFFFFF' stroke-width='2.4' stroke-linecap='round'/%3E%3Ccircle cx='16' cy='15' r='2.5' fill='%2300703C'/%3E%3C/svg%3E">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500;600&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body x-data="{ moreSheetOpen: false }" class="min-h-dvh flex flex-col bg-white text-[#0B0C0C] selection:bg-[#FFDD00] selection:text-[#0B0C0C]">
    <div id="scroll-progress-bar" class="no-print scroll-progress-bar" aria-hidden="true"></div>
    @php
        $desktopNav = [
            ['route' => 'home', 'label' => 'Beranda'],
            ['route' => 'dompet.ajaib', 'label' => 'Dompet Ajaib'],
            ['route' => 'diagnose', 'label' => 'Diagnosa'],
            ['route' => 'maps', 'label' => 'Peta'],
            ['route' => 'inspector', 'label' => 'Cek Berkas'],
            ['route' => 'studio', 'label' => 'Surat A4'],
            ['route' => 'radar', 'label' => 'Radar Pungli'],
        ];
        $mobilePrimaryNav = [
            ['route' => 'home', 'short' => 'Beranda', 'icon' => 'home'],
            ['route' => 'diagnose', 'short' => 'Diagnosa', 'icon' => 'compass'],
            ['route' => 'maps', 'short' => 'Peta', 'icon' => 'map-pin'],
            ['route' => 'inspector', 'short' => 'Berkas', 'icon' => 'scan-eye'],
        ];
        $moreActive = request()->routeIs('studio', 'radar', 'portal.warga', 'admin.*', 'login');
    @endphp

    <!-- Top Navigation Bar -->
    <header class="no-print sticky top-0 z-40 border-b border-black/[0.08] bg-white/95 backdrop-blur-md">
        <div class="mx-auto flex min-h-[3.5rem] max-w-7xl items-center justify-between gap-4 px-4 sm:px-6 md:min-h-[4.5rem] lg:px-8">
            <!-- Brand -->
            <a href="{{ route('home') }}" class="flex shrink-0 items-center gap-2.5 group">
                <span class="flex h-8 w-8 items-center justify-center rounded-full border-[1.75px] border-[#111827] bg-white text-[#111827] transition-transform duration-200 group-hover:scale-[1.04]">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M6 20V11a6 6 0 0 1 12 0v9" />
                        <circle cx="12" cy="13.5" r="2.2" fill="#111827" stroke="none" />
                    </svg>
                </span>
                <span class="text-[0.95rem] font-extrabold tracking-[0.04em] text-[#111827] sm:text-[1rem]">SAKPINTU</span>
            </a>

            <!-- Centered Desktop Navigation -->
            <nav aria-label="Navigasi utama" class="hidden items-center gap-0.5 md:flex">
                @foreach ($desktopNav as $item)
                    @php $active = request()->routeIs($item['route']); @endphp
                    <a
                        href="{{ route($item['route']) }}"
                        class="relative rounded-lg px-2.5 py-2 text-[0.85rem] transition-colors duration-150 lg:px-3 {{ $active ? 'font-semibold text-[#111827]' : 'font-medium text-[#6B7280] hover:text-[#111827]' }}"
                    >
                        {{ $item['label'] }}
                        @if ($active)
                            <span class="absolute inset-x-2.5 -bottom-[1.15rem] h-[2.5px] rounded-full bg-[#00703C]"></span>
                        @endif
                    </a>
                @endforeach
            </nav>

            <!-- Right Auth / Mobile Chat / Portal Actions -->
            <div class="flex items-center gap-2">
                @if (! request()->routeIs('admin.*'))
                    <button
                        type="button"
                        @click="$dispatch('open-sakpintu-chat')"
                        aria-label="Buka Live Chat CS & AI"
                        class="inline-flex items-center gap-1.5 rounded-lg border border-black/15 bg-white px-2.5 py-1.5 text-[0.76rem] font-semibold text-[#0B0C0C] hover:bg-[#E6F4EC] hover:text-[#005A30] md:hidden"
                    >
                        <span class="h-2 w-2 rounded-full bg-emerald-500"></span>
                        Chat
                    </button>
                @endif
                @auth
                    <!-- Sleek Profile Avatar Dropdown (No exposed Logout or competing lime CTA!) -->
                    <div x-data="{ profileOpen: false }" class="relative">
                        <button
                            type="button"
                            @click="profileOpen = !profileOpen"
                            aria-label="Menu akun"
                            class="inline-flex items-center gap-2 rounded-full border border-black/12 bg-white py-1 pr-2.5 pl-1 text-[0.8rem] font-semibold text-[#111827] shadow-2xs transition-colors hover:border-[#111827]"
                        >
                            <span class="relative flex h-7 w-7 items-center justify-center rounded-full bg-[#00703C] text-[0.72rem] font-extrabold text-white">
                                {{ strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}
                                <span class="absolute -right-0.5 -bottom-0.5 h-2.5 w-2.5 rounded-full bg-emerald-400 ring-2 ring-white"></span>
                            </span>
                            <span class="hidden max-w-[8rem] truncate sm:inline">{{ \Illuminate\Support\Str::words(auth()->user()->name, 2, '') }}</span>
                            <i data-lucide="chevron-down" class="h-3.5 w-3.5 text-[#6B7280] transition-transform" :class="profileOpen ? 'rotate-180' : ''"></i>
                        </button>

                        <div
                            x-show="profileOpen"
                            x-cloak
                            x-transition.opacity.duration.150ms
                            @click.outside="profileOpen = false"
                            class="absolute right-0 mt-2 w-60 overflow-hidden rounded-2xl border border-black/10 bg-white p-1.5 shadow-xl"
                        >
                            <div class="border-b border-black/[0.06] px-3 py-2.5">
                                <p class="truncate text-[0.82rem] font-bold text-[#111827]">{{ auth()->user()->name }}</p>
                                <p class="text-[0.7rem] font-medium text-[#6B7280]">{{ auth()->user()->role_label }}</p>
                            </div>

                            <div class="py-1">
                                @if (auth()->user()->isStaff())
                                    <a href="{{ route('admin.portal') }}" class="flex items-center gap-2.5 rounded-xl px-3 py-2 text-[0.8rem] font-semibold text-[#0B0C0C] hover:bg-[#E6F4EC] hover:text-[#005A30]">
                                        <i data-lucide="layout-dashboard" class="h-4 w-4"></i>
                                        Dashboard Admin
                                    </a>
                                @endif
                                <a href="{{ route('portal.warga') }}" class="flex items-center gap-2.5 rounded-xl px-3 py-2 text-[0.8rem] font-semibold text-[#111827] hover:bg-[#F4F5F7]">
                                    <i data-lucide="ticket" class="h-4 w-4"></i>
                                    Dashboard Warga
                                </a>
                            </div>

                            <div class="border-t border-black/[0.06] pt-1">
                                <form action="{{ route('logout') }}" method="POST">
                                    @csrf
                                    <button type="submit" class="flex w-full items-center gap-2.5 rounded-xl px-3 py-2 text-[0.8rem] font-semibold text-red-700 hover:bg-red-50">
                                        <i data-lucide="log-out" class="h-4 w-4"></i>
                                        Keluar
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @else
                    <a
                        href="{{ route('login') }}"
                        class="inline-flex items-center justify-center gap-1.5 rounded-lg bg-[#111827] px-3.5 py-1.5 text-[0.78rem] font-semibold text-white transition-colors duration-150 hover:bg-black/85 sm:px-4 sm:py-2 sm:text-[0.8125rem]"
                    >
                        <i data-lucide="log-in" class="h-3.5 w-3.5"></i>
                        Masuk
                    </a>
                @endauth
            </div>
        </div>
    </header>

    <!-- Main Workspace -->
    <main class="flex-1 pb-24 md:pb-0">
        @yield('content')
    </main>

    <!-- Editorial Footer -->
    <footer class="no-print border-t border-black/[0.06] bg-paper pb-24 md:pb-16">
        <div class="mx-auto max-w-6xl px-4 py-8 sm:px-6 md:py-14 lg:px-8">
            <div class="hidden grid-cols-1 gap-10 md:grid md:grid-cols-12">
                <div class="md:col-span-4 space-y-4">
                    <h3 class="text-[1.125rem] font-semibold tracking-[-0.015em] text-[#111827]">Tetap Terhubung</h3>
                    <p class="max-w-xs text-[0.8125rem] leading-relaxed text-[#6B7280]">
                        Panduan kesiapan layanan publik lintas-instansi, peta instansi + radar pungli 4 warna, portal pelaporan transparan, dan live chat AI/CS.
                    </p>
                    <div class="flex items-center gap-3 pt-1 text-[#0B0C0C]">
                        <a href="https://www.lapor.go.id/" target="_blank" rel="noopener noreferrer" aria-label="SP4N-LAPOR" class="inline-flex h-8 w-8 items-center justify-center rounded-lg border border-black/10 bg-white transition-colors hover:border-[#00703C] hover:bg-[#E6F4EC] hover:text-[#005A30]">
                            <i data-lucide="shield-check" class="h-4 w-4"></i>
                        </a>
                        <a href="https://ombudsman.go.id/" target="_blank" rel="noopener noreferrer" aria-label="Ombudsman RI" class="inline-flex h-8 w-8 items-center justify-center rounded-lg border border-black/10 bg-white transition-colors hover:border-[#00703C] hover:bg-[#E6F4EC] hover:text-[#005A30]">
                            <i data-lucide="scale" class="h-4 w-4"></i>
                        </a>
                        <a href="{{ route('portal.warga') }}" aria-label="Portal Laporan" class="inline-flex h-8 w-8 items-center justify-center rounded-lg border border-black/10 bg-white transition-colors hover:border-[#00703C] hover:bg-[#E6F4EC] hover:text-[#005A30]">
                            <i data-lucide="ticket" class="h-4 w-4"></i>
                        </a>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-8 sm:grid-cols-4 md:col-span-8">
                    <div>
                        <p class="text-[0.6875rem] font-semibold tracking-[0.08em] text-[#94A3B8] uppercase">Fitur</p>
                        <ul class="mt-4 space-y-2.5 text-[0.8125rem] text-[#6B7280]">
                            <li><a href="{{ route('diagnose') }}" class="transition-colors hover:text-[#111827]">Diagnosa Kasus</a></li>
                            <li><a href="{{ route('maps') }}" class="transition-colors hover:text-[#111827]">Peta Instansi</a></li>
                            <li><a href="{{ route('inspector') }}" class="transition-colors hover:text-[#111827]">Cek Foto Berkas</a></li>
                            <li><a href="{{ route('studio') }}" class="transition-colors hover:text-[#111827]">Studio Surat A4</a></li>
                            <li><a href="{{ route('radar') }}" class="transition-colors hover:text-[#111827]">Radar Anti-Pungli</a></li>
                        </ul>
                    </div>

                    <div>
                        <p class="text-[0.6875rem] font-semibold tracking-[0.08em] text-[#94A3B8] uppercase">Portal</p>
                        <ul class="mt-4 space-y-2.5 text-[0.8125rem] text-[#6B7280]">
                            <li><a href="{{ route('portal.warga') }}" class="transition-colors hover:text-[#111827]">Portal Warga & Tiket</a></li>
                            <li><a href="{{ route('admin.portal') }}" class="transition-colors hover:text-[#111827]">Portal Admin & CS</a></li>
                            <li><a href="{{ route('login') }}" class="transition-colors hover:text-[#111827]">Masuk / Ganti Role</a></li>
                        </ul>
                    </div>

                    <div>
                        <p class="text-[0.6875rem] font-semibold tracking-[0.08em] text-[#94A3B8] uppercase">Pengawasan</p>
                        <ul class="mt-4 space-y-2.5 text-[0.8125rem] text-[#6B7280]">
                            <li><a href="{{ route('radar') }}#kalkulator-pungli" class="transition-colors hover:text-[#111827]">Kalkulator Pungli</a></li>
                            <li><a href="https://www.lapor.go.id/" target="_blank" rel="noopener noreferrer" class="transition-colors hover:text-[#111827]">SP4N-LAPOR!</a></li>
                            <li><a href="https://ombudsman.go.id/" target="_blank" rel="noopener noreferrer" class="transition-colors hover:text-[#111827]">Ombudsman RI</a></li>
                        </ul>
                    </div>

                    <div>
                        <p class="text-[0.6875rem] font-semibold tracking-[0.08em] text-[#94A3B8] uppercase">Template Surat</p>
                        <ul class="mt-4 space-y-2.5 text-[0.8125rem] text-[#6B7280]">
                            <li><a href="{{ route('studio', ['template' => 'kehilangan']) }}" class="transition-colors hover:text-[#111827]">Surat Kehilangan</a></li>
                            <li><a href="{{ route('studio', ['template' => 'kuasa']) }}" class="transition-colors hover:text-[#111827]">Surat Kuasa</a></li>
                            <li><a href="{{ route('studio', ['template' => 'domisili']) }}" class="transition-colors hover:text-[#111827]">Surat Domisili</a></li>
                            <li><a href="{{ route('studio', ['template' => 'perubahan']) }}" class="transition-colors hover:text-[#111827]">Perubahan Data</a></li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="flex flex-col items-start justify-between gap-3 md:mt-12 md:flex-row md:items-center md:border-t md:border-black/[0.06] md:pt-6">
                <a href="{{ route('home') }}" class="flex items-center gap-2">
                    <span class="flex h-6 w-6 items-center justify-center rounded-full border-[1.5px] border-[#111827] bg-white text-[#111827]">
                        <svg class="h-3 w-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M6 20V11a6 6 0 0 1 12 0v9" />
                            <circle cx="12" cy="13.5" r="2.2" fill="#111827" stroke="none" />
                        </svg>
                    </span>
                    <span class="text-[0.8125rem] font-extrabold tracking-[0.04em] text-[#111827]">SAKPINTU</span>
                </a>
                <div class="flex flex-wrap items-center gap-x-5 gap-y-1 text-[0.75rem] text-[#94A3B8]">
                    <span>Privasi 100% di Perangkat</span>
                    <span>Rujukan UU & PP Resmi</span>
                </div>
            </div>
        </div>
    </footer>

    <!-- App-Like Mobile Fixed Bottom Navigation Bar -->
    <nav
        aria-label="Navigasi aplikasi mobile"
        class="no-print fixed inset-x-0 bottom-0 z-50 border-t border-black/10 bg-white/95 backdrop-blur-lg md:hidden"
        style="padding-bottom: env(safe-area-inset-bottom);"
    >
        <div class="mx-auto grid max-w-lg grid-cols-5 px-1 py-1.5">
            @foreach ($mobilePrimaryNav as $item)
                @php $active = request()->routeIs($item['route']); @endphp
                <a
                    href="{{ route($item['route']) }}"
                    class="flex flex-col items-center justify-center gap-1 rounded-xl py-1.5 transition-colors {{ $active ? 'text-[#111827]' : 'text-[#6B7280] hover:text-[#111827]' }}"
                >
                    <span class="flex h-7 w-12 items-center justify-center rounded-full transition-colors {{ $active ? 'bg-[#E6F4EC] text-[#005A30]' : 'bg-transparent' }}">
                        <i data-lucide="{{ $item['icon'] }}" class="h-[1.125rem] w-[1.125rem] {{ $active ? 'stroke-[2.3]' : 'stroke-[1.9]' }}"></i>
                    </span>
                    <span class="text-[0.65rem] leading-none {{ $active ? 'font-bold text-[#111827]' : 'font-medium text-[#6B7280]' }}">
                        {{ $item['short'] }}
                    </span>
                </a>
            @endforeach

            <button
                type="button"
                @click="moreSheetOpen = !moreSheetOpen"
                class="flex flex-col items-center justify-center gap-1 rounded-xl py-1.5 transition-colors {{ $moreActive ? 'text-[#111827]' : 'text-[#6B7280]' }}"
            >
                <span class="flex h-7 w-12 items-center justify-center rounded-full transition-colors {{ $moreActive ? 'bg-[#E6F4EC] text-[#005A30]' : 'bg-transparent' }}">
                    <i data-lucide="more-horizontal" class="h-[1.125rem] w-[1.125rem]"></i>
                </span>
                <span class="text-[0.65rem] leading-none {{ $moreActive ? 'font-bold text-[#111827]' : 'font-medium text-[#6B7280]' }}">
                    Lainnya
                </span>
            </button>
        </div>
    </nav>

    <!-- Mobile "Lainnya" Bottom Sheet -->
    <div
        x-show="moreSheetOpen"
        x-cloak
        x-transition.opacity.duration.150ms
        @keydown.escape.window="moreSheetOpen = false"
        class="no-print fixed inset-0 z-[60] flex items-end justify-center bg-black/45 backdrop-blur-xs md:hidden"
    >
        <div @click.outside="moreSheetOpen = false" class="max-h-[85dvh] w-full overflow-y-auto rounded-t-3xl bg-white p-5 pb-8 shadow-2xl">
            <div class="mx-auto mb-4 h-1 w-10 rounded-full bg-black/15"></div>
            <p class="text-[0.72rem] font-bold tracking-[0.06em] text-[#6B7280] uppercase">Menu Lainnya</p>
            <div class="mt-3 grid grid-cols-1 gap-2">
                <a href="{{ route('portal.warga') }}" class="flex items-center gap-3 rounded-2xl border border-black/[0.08] bg-[#F3F2F1] p-3.5">
                    <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-[#00703C] text-white">
                        <i data-lucide="ticket" class="h-5 w-5"></i>
                    </span>
                    <div>
                        <p class="text-[0.875rem] font-bold text-[#0B0C0C]">Portal Warga & Lacak Laporan</p>
                        <p class="text-[0.72rem] text-[#505A5F]">Kirim laporan resmi & pantau tindak lanjut</p>
                    </div>
                </a>
                <a href="{{ route('studio') }}" class="flex items-center gap-3 rounded-2xl border border-black/[0.08] bg-[#F3F2F1] p-3.5">
                    <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-white text-[#0B0C0C] shadow-2xs">
                        <i data-lucide="file-text" class="h-5 w-5"></i>
                    </span>
                    <div>
                        <p class="text-[0.875rem] font-bold text-[#0B0C0C]">Studio Surat A4</p>
                        <p class="text-[0.72rem] text-[#505A5F]">Buat & cetak surat pernyataan resmi gratis</p>
                    </div>
                </a>
                <a href="{{ route('radar') }}" class="flex items-center gap-3 rounded-2xl border border-black/[0.08] bg-[#F3F2F1] p-3.5">
                    <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-red-50 text-[#D4351C] shadow-2xs">
                        <i data-lucide="shield-alert" class="h-5 w-5"></i>
                    </span>
                    <div>
                        <p class="text-[0.875rem] font-bold text-[#0B0C0C]">Radar Anti-Pungli</p>
                        <p class="text-[0.72rem] text-[#505A5F]">Kalkulator selisih pungli & laporan warga</p>
                    </div>
                </a>
                @auth
                    @if (auth()->user()->isStaff())
                        <a href="{{ route('admin.portal') }}" class="flex items-center gap-3 rounded-2xl bg-[#0B0C0C] p-3.5 text-white">
                            <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-[#00703C] text-white">
                                <i data-lucide="layout-dashboard" class="h-5 w-5"></i>
                            </span>
                            <div>
                                <p class="text-[0.875rem] font-bold">Portal Admin ({{ auth()->user()->role_label }})</p>
                                <p class="text-[0.72rem] text-white/75">Kelola tiket laporan & live chat CS</p>
                            </div>
                        </a>
                    @endif
                    <div class="flex items-center justify-between rounded-2xl border border-[#00703C]/20 bg-[#E6F4EC] p-3.5">
                        <div class="flex items-center gap-3">
                            <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-white text-[#0B0C0C]">
                                <i data-lucide="user" class="h-5 w-5"></i>
                            </span>
                            <div>
                                <p class="text-[0.85rem] font-bold text-[#0B0C0C]">{{ auth()->user()->name }}</p>
                                <p class="text-[0.7rem] text-[#005A30]">{{ auth()->user()->role_label }}</p>
                            </div>
                        </div>
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="rounded-lg bg-white px-3 py-1.5 text-[0.75rem] font-bold text-[#0B0C0C] shadow-2xs">Keluar</button>
                        </form>
                    </div>
                @else
                    <a href="{{ route('login') }}" class="flex items-center gap-3 rounded-2xl bg-[#0B0C0C] p-3.5 text-white">
                        <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-[#00703C] text-white">
                            <i data-lucide="log-in" class="h-5 w-5"></i>
                        </span>
                        <div>
                            <p class="text-[0.875rem] font-bold">Masuk Portal Warga / Admin</p>
                            <p class="text-[0.72rem] text-white/75">Pilih role demo (Warga, CS, Polisi, Pemda, Admin)</p>
                        </div>
                    </a>
                @endauth
            </div>
        </div>
    </div>

    <!-- Floating Live Chat Widget (Visible on all citizen pages, hidden inside Admin Console) -->
    @if (! request()->routeIs('admin.*'))
        @include('components.live-chat-widget')
    @endif

    @stack('scripts')
</body>
</html>
