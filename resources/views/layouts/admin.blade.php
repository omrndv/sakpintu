<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Panel - SAKPINTU')</title>
    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 32 32'%3E%3Ccircle cx='16' cy='16' r='15' fill='%230B0C0C'/%3E%3Cpath d='M10 22V13a6 6 0 0 1 12 0v9' fill='none' stroke='%23FFFFFF' stroke-width='2.4' stroke-linecap='round'/%3E%3Ccircle cx='16' cy='15' r='2.5' fill='%2300703C'/%3E%3C/svg%3E">
    <script>
        if (localStorage.getItem('sakpintu_admin_sidebar_collapsed') === '1') {
            document.documentElement.classList.add('sidebar-is-collapsed');
        }
    </script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-dvh bg-[#F4F5F7] text-[#111827] selection:bg-[#FFDD00] selection:text-[#111827]">
    @php
        $adminUser = $user ?? auth()->user();
        $isAdminOverview = request()->routeIs('admin.portal');
        $isAdminTickets = request()->routeIs('admin.tickets');
        $isAdminChat = request()->routeIs('admin.chat');
        $isAdminRadar = request()->routeIs('admin.radar');
        $isAdminUsers = request()->routeIs('admin.users');

        $resolvedHeading = $pageHeading ?? match (true) {
            $isAdminTickets => 'Tiket Laporan',
            $isAdminChat => 'Live Chat CS',
            $isAdminRadar => 'Skor Radar Peta',
            $isAdminUsers => 'Role & Akun',
            default => 'Ringkasan',
        };
    @endphp

    <div
        x-data="adminShell({
            canChat: {{ $adminUser && ($adminUser->isCs() || $adminUser->isSuperAdmin()) ? 'true' : 'false' }},
            sessionsUrl: '{{ route('admin.chat.sessions') }}',
            initialWaitingCount: {{ (int) ($waitingChatCount ?? 0) }},
        })"
        class="flex min-h-dvh w-full bg-[#F4F5F7]"
    >
        <!-- DESKTOP COLLAPSIBLE ADMIN SIDEBAR -->
        <aside
            :class="[sidebarCollapsed ? 'w-[4.5rem]' : 'w-64', sidebarAnimating ? 'transition-[width] duration-200 ease-out' : '']"
            class="sakpintu-sidebar-aside sticky top-0 hidden h-dvh w-64 shrink-0 flex-col justify-between border-r border-black/[0.06] bg-white text-[#111827] lg:flex"
        >
            <div class="flex min-h-0 flex-1 flex-col overflow-hidden">
                <div class="flex h-16 shrink-0 items-center justify-between gap-2 border-b border-black/[0.06] px-3.5">
                    <a href="{{ route('admin.portal') }}" class="group flex min-w-0 items-center gap-2.5 overflow-hidden" :class="sidebarCollapsed ? 'mx-auto' : ''">
                        <img
                            src="{{ asset('images/sakpintu/logo-sakpintu.png') }}"
                            alt="Logo SAKPINTU"
                            class="h-8 w-8 shrink-0 rounded-lg object-contain transition-transform duration-150 group-hover:scale-105"
                        >
                        <div x-show="!sidebarCollapsed" class="min-w-0 leading-tight">
                            <span class="block truncate text-[0.9rem] font-bold tracking-[0.03em] text-[#111827]">SAKPINTU</span>
                            <span class="block truncate text-[0.68rem] font-medium text-[#6B7280]">Admin Panel</span>
                        </div>
                    </a>
                </div>

                <!-- Navigation Menu -->
                <nav aria-label="Menu Admin" class="flex-1 space-y-0.5 overflow-y-auto px-3 py-4">
                    <p x-show="!sidebarCollapsed" class="px-3 pb-1.5 text-[0.68rem] font-semibold tracking-wider text-[#9CA3AF] uppercase">Konsol</p>

                    <a
                        href="{{ route('admin.portal') }}"
                        title="Ringkasan"
                        :class="sidebarCollapsed ? 'justify-center px-2' : 'px-3'"
                        class="flex w-full items-center gap-3 rounded-xl py-2 text-[0.8125rem] transition-colors {{ $isAdminOverview ? 'acru-nav-active' : 'font-medium text-[#4B5563] hover:bg-[#F6F8F7] hover:text-[#111827]' }}"
                    >
                        <i data-lucide="layout-dashboard" class="h-[17px] w-[17px] shrink-0 stroke-[1.75]"></i>
                        <span x-show="!sidebarCollapsed" class="truncate">Ringkasan</span>
                    </a>

                    <a
                        href="{{ route('admin.tickets') }}"
                        title="Tiket Laporan"
                        :class="sidebarCollapsed ? 'justify-center px-2' : 'justify-between px-3'"
                        class="flex w-full items-center gap-2 rounded-xl py-2 text-[0.8125rem] transition-colors {{ $isAdminTickets ? 'acru-nav-active' : 'font-medium text-[#4B5563] hover:bg-[#F6F8F7] hover:text-[#111827]' }}"
                    >
                        <span class="flex min-w-0 items-center gap-3">
                            <i data-lucide="ticket" class="h-[17px] w-[17px] shrink-0 stroke-[1.75]"></i>
                            <span x-show="!sidebarCollapsed" class="truncate">Tiket Laporan</span>
                        </span>
                        <span
                            x-show="!sidebarCollapsed"
                            class="font-mono-num shrink-0 rounded-full bg-[#F3F4F6] px-2 py-0.5 text-[0.68rem] font-semibold text-[#374151]"
                        >
                            {{ $ticketsCount ?? 0 }}
                        </span>
                    </a>

                    @if ($adminUser && ($adminUser->isCs() || $adminUser->isSuperAdmin()))
                        <a
                            href="{{ route('admin.chat') }}"
                            title="Live Chat CS"
                            :class="sidebarCollapsed ? 'justify-center px-2' : 'justify-between px-3'"
                            class="flex w-full items-center gap-2 rounded-xl py-2 text-[0.8125rem] transition-colors {{ $isAdminChat ? 'acru-nav-active' : 'font-medium text-[#4B5563] hover:bg-[#F6F8F7] hover:text-[#111827]' }}"
                        >
                            <span class="flex min-w-0 items-center gap-3">
                                <i data-lucide="headphones" class="h-[17px] w-[17px] shrink-0 stroke-[1.75]"></i>
                                <span x-show="!sidebarCollapsed" class="truncate">Live Chat CS</span>
                            </span>
                            <span
                                x-show="waitingCount > 0 && !sidebarCollapsed"
                                class="shrink-0 rounded-full bg-[#D4351C] px-2 py-0.5 text-[0.65rem] font-bold text-white"
                                x-text="waitingCount"
                            ></span>
                        </a>
                    @endif

                    @if ($adminUser && $adminUser->isSuperAdmin())
                        <div class="my-3 border-t border-black/[0.05]"></div>
                        <p x-show="!sidebarCollapsed" class="px-3 pb-1.5 text-[0.68rem] font-semibold tracking-wider text-[#9CA3AF] uppercase">Manajemen</p>

                        <a
                            href="{{ route('admin.radar') }}"
                            title="Radar Peta"
                            :class="sidebarCollapsed ? 'justify-center px-2' : 'justify-between px-3'"
                            class="flex w-full items-center gap-2 rounded-xl py-2 text-[0.8125rem] transition-colors {{ $isAdminRadar ? 'acru-nav-active' : 'font-medium text-[#4B5563] hover:bg-[#F6F8F7] hover:text-[#111827]' }}"
                        >
                            <span class="flex min-w-0 items-center gap-3">
                                <i data-lucide="map-pin" class="h-[17px] w-[17px] shrink-0 stroke-[1.75]"></i>
                                <span x-show="!sidebarCollapsed" class="truncate">Radar Peta</span>
                            </span>
                            <span x-show="!sidebarCollapsed" class="font-mono-num text-[0.68rem] text-[#6B7280]">{{ $officesCount ?? 0 }}</span>
                        </a>

                        <a
                            href="{{ route('admin.users') }}"
                            title="Role & Akun"
                            :class="sidebarCollapsed ? 'justify-center px-2' : 'justify-between px-3'"
                            class="flex w-full items-center gap-2 rounded-xl py-2 text-[0.8125rem] transition-colors {{ $isAdminUsers ? 'acru-nav-active' : 'font-medium text-[#4B5563] hover:bg-[#F6F8F7] hover:text-[#111827]' }}"
                        >
                            <span class="flex min-w-0 items-center gap-3">
                                <i data-lucide="users" class="h-[17px] w-[17px] shrink-0 stroke-[1.75]"></i>
                                <span x-show="!sidebarCollapsed" class="truncate">Role &amp; Akun</span>
                            </span>
                            <span x-show="!sidebarCollapsed" class="font-mono-num text-[0.68rem] text-[#6B7280]">{{ $usersCount ?? 0 }}</span>
                        </a>
                    @endif

                    <div class="my-3 border-t border-black/[0.05]"></div>

                    <a
                        href="{{ route('home') }}"
                        title="Web Publik Warga"
                        :class="sidebarCollapsed ? 'justify-center px-2' : 'px-3'"
                        class="flex w-full items-center gap-3 rounded-xl px-3 py-2 text-[0.8125rem] font-medium text-[#6B7280] transition-colors hover:bg-[#F6F8F7] hover:text-[#111827]"
                    >
                        <i data-lucide="external-link" class="h-[17px] w-[17px] shrink-0 stroke-[1.75]"></i>
                        <span x-show="!sidebarCollapsed" class="truncate">Web Publik Warga</span>
                    </a>
                </nav>
            </div>

            <!-- Floating Middle-Edge Toggle -->
            <button
                type="button"
                @click="toggleSidebar()"
                :title="sidebarCollapsed ? 'Perluas sidebar' : 'Ciutkan sidebar'"
                :aria-label="sidebarCollapsed ? 'Perluas sidebar' : 'Ciutkan sidebar'"
                class="absolute top-1/2 -right-3.5 z-40 flex h-7 w-7 -translate-y-1/2 items-center justify-center rounded-full border border-black/12 bg-white text-[#4B5563] shadow-sm transition-all hover:border-[#0B5338]/35 hover:bg-[#EDF7F2] hover:text-[#0B5338]"
            >
                <span class="inline-flex transition-transform duration-200" :class="sidebarCollapsed ? 'rotate-180' : ''">
                    <i data-lucide="chevron-left" class="h-3.5 w-3.5"></i>
                </span>
            </button>

            <!-- Compact 1-Row User Footer -->
            @if ($adminUser)
                <div class="shrink-0 border-t border-black/[0.06] p-3">
                    <div class="flex items-center justify-between gap-2 rounded-xl px-1.5 py-1" :class="sidebarCollapsed ? 'flex-col gap-2 px-0' : ''">
                        <div class="flex min-w-0 items-center gap-2.5">
                            <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-[#0B5338] text-[0.75rem] font-bold text-white">
                                {{ strtoupper(mb_substr($adminUser->name, 0, 1)) }}
                            </span>
                            <div x-show="!sidebarCollapsed" class="min-w-0">
                                <p class="truncate text-[0.78rem] font-semibold text-[#111827]">{{ $adminUser->name }}</p>
                                <p class="truncate text-[0.66rem] text-[#6B7280]">{{ $adminUser->role_label }}</p>
                            </div>
                        </div>

                        <form action="{{ route('logout') }}" method="POST" class="shrink-0">
                            @csrf
                            <button
                                type="submit"
                                title="Keluar"
                                aria-label="Keluar"
                                class="inline-flex h-8 w-8 items-center justify-center rounded-lg text-[#6B7280] transition-colors hover:bg-red-50 hover:text-red-700"
                            >
                                <i data-lucide="log-out" class="h-4 w-4 stroke-[1.75]"></i>
                            </button>
                        </form>
                    </div>
                </div>
            @endif
        </aside>

        <!-- MAIN WORKSPACE AREA -->
        <div class="flex min-w-0 flex-1 flex-col">
            <!-- Clean Admin Topbar -->
            <header class="sticky top-0 z-30 flex h-16 items-center justify-between gap-3 border-b border-black/[0.06] bg-white/95 px-4 backdrop-blur-md sm:px-6">
                <div class="flex min-w-0 items-center gap-3">
                    <img
                        src="{{ asset('images/sakpintu/logo-sakpintu.png') }}"
                        alt="Logo SAKPINTU"
                        class="h-7 w-7 shrink-0 rounded-lg object-contain lg:hidden"
                    >
                    <div class="min-w-0">
                        <h1 class="truncate text-[1.05rem] font-bold tracking-[-0.02em] text-[#111827] sm:text-[1.15rem]">{{ $resolvedHeading }}</h1>
                    </div>
                </div>

                <!-- Right: Date Pill, Role Badge & Local Demo Switcher -->
                <div class="flex items-center gap-2.5">
                    @if ($adminUser && config('sakpintu.demo_login', false))
                        <div class="hidden items-center gap-1 rounded-xl border border-black/[0.08] bg-[#F4F5F7] p-1 md:flex">
                            @php
                                $demoRoles = [
                                    ['key' => 'cs', 'label' => 'CS'],
                                    ['key' => 'polisi', 'label' => 'Polisi'],
                                    ['key' => 'pemda', 'label' => 'Pemda'],
                                    ['key' => 'super_admin', 'label' => 'Admin'],
                                    ['key' => 'citizen', 'label' => 'Warga'],
                                ];
                            @endphp
                            @foreach ($demoRoles as $dr)
                                <form action="{{ route('login.demo') }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="role" value="{{ $dr['key'] }}">
                                    <button
                                        type="submit"
                                        class="rounded-lg px-2.5 py-1 text-[0.72rem] font-semibold transition-colors {{ ($dr['key'] === 'super_admin' && $adminUser->isSuperAdmin()) || ($dr['key'] === 'cs' && $adminUser->isCs()) || ($dr['key'] === $adminUser->agency_type) ? 'bg-[#111827] text-white' : 'text-[#6B7280] hover:bg-white hover:text-[#111827]' }}"
                                    >
                                        {{ $dr['label'] }}
                                    </button>
                                </form>
                            @endforeach
                        </div>
                    @endif

                    <span class="hidden items-center gap-1.5 rounded-full border border-black/[0.08] bg-[#F6F7F5] px-3 py-1.5 text-[0.72rem] font-semibold text-[#505A5F] sm:inline-flex">
                        <i data-lucide="calendar" class="h-3.5 w-3.5 text-[#6B7280]"></i>
                        <span>{{ now()->translatedFormat('D, d M Y') }}</span>
                    </span>

                    @if ($adminUser)
                        <span class="rounded-full bg-[#0F4C3A] px-3 py-1.5 text-[0.7rem] font-bold text-white">
                            {{ $adminUser->role_label }}
                        </span>
                    @endif
                </div>
            </header>

            <!-- Content Container -->
            <main class="mx-auto w-full max-w-[1280px] flex-1 space-y-5 px-4 pt-6 pb-24 sm:px-6 lg:px-8 lg:pb-8">
                @if (session('admin_success'))
                    <div class="animate-fade-up rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-[0.84rem] font-semibold text-emerald-900">
                        {{ session('admin_success') }}
                    </div>
                @endif
                @if (session('auth_success'))
                    @php
                        $cleanAuthSuccess = preg_replace('/\s*\([^)]+\)\s*(\([^)]+\))!$/', ' $1!', (string) session('auth_success')) ?? session('auth_success');
                    @endphp
                    <div
                        x-data="{ show: true }"
                        x-init="setTimeout(() => show = false, 6000)"
                        x-show="show"
                        x-transition:leave="transition ease-in duration-200"
                        x-transition:leave-start="opacity-100 translate-y-0"
                        x-transition:leave-end="opacity-0 -translate-y-2"
                        role="status"
                        aria-live="polite"
                        class="fixed top-20 right-4 z-50 flex max-w-sm items-center gap-3 rounded-2xl border border-[#007E44]/20 bg-white px-4 py-3 text-[0.82rem] font-semibold text-[#111827] shadow-[0_12px_32px_rgba(15,76,58,0.14)] sm:right-6"
                    >
                        <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-[#EDF7F2] text-[#0B5338]">
                            <i data-lucide="check" class="h-4 w-4"></i>
                        </span>
                        <span class="flex-1">{{ $cleanAuthSuccess }}</span>
                        <button
                            type="button"
                            @click="show = false"
                            aria-label="Tutup notifikasi"
                            class="flex h-6 w-6 shrink-0 items-center justify-center rounded-lg text-[#6B7280] hover:bg-[#F3F4F6] hover:text-[#111827]"
                        >
                            <i data-lucide="x" class="h-3.5 w-3.5"></i>
                        </button>
                    </div>
                @endif
                @if ($errors->any())
                    <div role="alert" class="animate-fade-up rounded-2xl border border-red-200 bg-red-50 px-4 py-3 text-[0.84rem] font-semibold text-red-800">
                        {{ $errors->first() }}
                    </div>
                @endif

                @yield('content')
            </main>
        </div>

        <!-- MOBILE FIXED BOTTOM BAR FOR ADMIN PANEL -->
        <nav
            aria-label="Navigasi Admin Mobile"
            class="fixed inset-x-0 bottom-0 z-50 border-t border-white/10 bg-[#111827]/95 text-white backdrop-blur-lg lg:hidden"
            style="padding-bottom: env(safe-area-inset-bottom);"
        >
            @php
                $adminCols = $adminUser && $adminUser->isSuperAdmin() ? 'grid-cols-5' : ($adminUser && $adminUser->isCs() ? 'grid-cols-4' : 'grid-cols-3');
            @endphp
            <div class="mx-auto grid max-w-lg {{ $adminCols }} px-1 py-1.5">
                <a href="{{ route('admin.portal') }}" class="flex flex-col items-center justify-center gap-1 rounded-xl py-1.5 {{ $isAdminOverview ? 'text-white' : 'text-white/65' }}">
                    <span class="flex h-7 w-11 items-center justify-center rounded-full {{ $isAdminOverview ? 'bg-[#E6F4EC] text-[#005A30]' : '' }}">
                        <i data-lucide="layout-dashboard" class="h-[1.1rem] w-[1.1rem]"></i>
                    </span>
                    <span class="text-[0.64rem] leading-none font-semibold">Ringkas</span>
                </a>

                <a href="{{ route('admin.tickets') }}" class="flex flex-col items-center justify-center gap-1 rounded-xl py-1.5 {{ $isAdminTickets ? 'text-white' : 'text-white/65' }}">
                    <span class="flex h-7 w-11 items-center justify-center rounded-full {{ $isAdminTickets ? 'bg-[#E6F4EC] text-[#005A30]' : '' }}">
                        <i data-lucide="ticket" class="h-[1.1rem] w-[1.1rem]"></i>
                    </span>
                    <span class="text-[0.64rem] leading-none font-semibold">Tiket</span>
                </a>

                @if ($adminUser && ($adminUser->isCs() || $adminUser->isSuperAdmin()))
                    <a href="{{ route('admin.chat') }}" class="relative flex flex-col items-center justify-center gap-1 rounded-xl py-1.5 {{ $isAdminChat ? 'text-white' : 'text-white/65' }}">
                        <span class="relative flex h-7 w-11 items-center justify-center rounded-full {{ $isAdminChat ? 'bg-[#E6F4EC] text-[#005A30]' : '' }}">
                            <i data-lucide="headphones" class="h-[1.1rem] w-[1.1rem]"></i>
                            <span x-show="waitingCount > 0" class="absolute -top-0.5 right-1 h-2.5 w-2.5 rounded-full bg-red-500 ring-2 ring-[#111827]"></span>
                        </span>
                        <span class="text-[0.64rem] leading-none font-semibold">Chat</span>
                    </a>
                @endif

                @if ($adminUser && $adminUser->isSuperAdmin())
                    <a href="{{ route('admin.radar') }}" class="flex flex-col items-center justify-center gap-1 rounded-xl py-1.5 {{ $isAdminRadar ? 'text-white' : 'text-white/65' }}">
                        <span class="flex h-7 w-11 items-center justify-center rounded-full {{ $isAdminRadar ? 'bg-[#E6F4EC] text-[#005A30]' : '' }}">
                            <i data-lucide="map-pin" class="h-[1.1rem] w-[1.1rem]"></i>
                        </span>
                        <span class="text-[0.64rem] leading-none font-semibold">Radar</span>
                    </a>

                    <a href="{{ route('admin.users') }}" class="flex flex-col items-center justify-center gap-1 rounded-xl py-1.5 {{ $isAdminUsers ? 'text-white' : 'text-white/65' }}">
                        <span class="flex h-7 w-11 items-center justify-center rounded-full {{ $isAdminUsers ? 'bg-[#E6F4EC] text-[#005A30]' : '' }}">
                            <i data-lucide="users" class="h-[1.1rem] w-[1.1rem]"></i>
                        </span>
                        <span class="text-[0.64rem] leading-none font-semibold">Role</span>
                    </a>
                @else
                    <a href="{{ route('home') }}" class="flex flex-col items-center justify-center gap-1 rounded-xl py-1.5 text-white/65">
                        <span class="flex h-7 w-11 items-center justify-center rounded-full">
                            <i data-lucide="external-link" class="h-[1.1rem] w-[1.1rem]"></i>
                        </span>
                        <span class="text-[0.64rem] leading-none font-semibold">Publik</span>
                    </a>
                @endif
            </div>
        </nav>
    </div>

    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('adminShell', (cfg) => ({
                sidebarCollapsed: localStorage.getItem('sakpintu_admin_sidebar_collapsed') === '1',
                sidebarAnimating: false,
                waitingCount: cfg.initialWaitingCount || 0,
                pollTimer: null,

                init() {
                    if (cfg.canChat) {
                        this.pollTimer = setInterval(() => this.refreshQueueCount(), 5000);
                    }
                },

                toggleSidebar() {
                    this.sidebarAnimating = true;
                    this.sidebarCollapsed = !this.sidebarCollapsed;
                    document.documentElement.classList.toggle('sidebar-is-collapsed', this.sidebarCollapsed);
                    localStorage.setItem('sakpintu_admin_sidebar_collapsed', this.sidebarCollapsed ? '1' : '0');
                    this.$nextTick(() => window.refreshLucideIcons?.());
                    setTimeout(() => { this.sidebarAnimating = false; }, 220);
                },

                async refreshQueueCount() {
                    try {
                        const res = await fetch(cfg.sessionsUrl, { headers: { 'Accept': 'application/json' } });
                        if (!res.ok) return;
                        const data = await res.json();
                        const sessions = data.sessions || [];
                        this.waitingCount = sessions.filter(s => s.status === 'waiting_cs').length;
                    } catch {}
                },
            }));
        });
    </script>
    @stack('scripts')
</body>
</html>
