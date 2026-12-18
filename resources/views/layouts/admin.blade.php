<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="noindex, nofollow">
    <title>@yield('title', 'Admin Panel - SAKPINTU')</title>
    <link rel="icon" type="image/png" href="{{ asset('images/sakpintu/logo-sakpintu.png') }}">
    <script>
        if (localStorage.getItem('sakpintu_admin_sidebar_collapsed') === '1') {
            document.documentElement.classList.add('sidebar-is-collapsed');
        }
    </script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-dvh bg-[#FAFAF7] text-[#111827] selection:bg-[#FFDD00] selection:text-[#111827]">
    @php
        $adminUser = $user ?? auth()->user();
        $isAdminOverview = request()->routeIs('admin.portal');
        $isAdminTickets = request()->routeIs('admin.tickets');
        $isAdminChat = request()->routeIs('admin.chat');
        $isAdminRadar = request()->routeIs('admin.radar');
        $isAdminModeration = request()->routeIs('admin.moderation');
        $isAdminContent = request()->routeIs('admin.content');
        $isAdminUsers = request()->routeIs('admin.users');
        $isAdminAudit = request()->routeIs('admin.audit');
        $isAdminSettings = request()->routeIs('admin.settings');
        $isAdminMoreActive = $isAdminModeration || $isAdminContent || $isAdminUsers || $isAdminAudit || $isAdminSettings;
        $isFullHeightWorkspace = $isAdminChat || $isAdminTickets;

        $resolvedHeading = $pageHeading ?? match (true) {
            $isAdminTickets => 'Tiket Laporan',
            $isAdminChat => 'Live Chat CS',
            $isAdminRadar => 'Radar Peta & Instansi',
            $isAdminModeration => 'Moderasi & Usulan',
            $isAdminContent => 'Konten & Tarif',
            $isAdminUsers => 'Role & Akun',
            $isAdminAudit => 'Log Audit & Aktivitas',
            $isAdminSettings => 'Pengaturan & Kesehatan',
            default => 'Ringkasan',
        };
    @endphp

    @php
        $adminNotifIds = collect($adminNotifications ?? [])
            ->reject(fn ($n) => ($n['type'] ?? '') === 'chat')
            ->pluck('id')
            ->values()
            ->all();
        $canAdminChat = (bool) ($adminUser && ($adminUser->isCs() || $adminUser->isSuperAdmin()));
        $demoStaffMode = \App\Services\DemoDataResetService::isDemoStaffMode();
    @endphp

    <div
        x-data="adminShell({
            userId: {{ (int) ($adminUser?->id ?? 0) }},
            canChat: {{ $canAdminChat ? 'true' : 'false' }},
            sessionsUrl: '{{ route('admin.chat.sessions') }}',
            initialWaitingCount: {{ $canAdminChat ? (int) ($waitingChatCount ?? 0) : 0 }},
            notifIds: @js($adminNotifIds),
        })"
        x-effect="document.documentElement.classList.toggle('overflow-hidden', notifOpen || moreMenuOpen || roleSheetOpen); document.body.classList.toggle('overflow-hidden', notifOpen || moreMenuOpen || roleSheetOpen)"
        @resize.window="if (window.innerWidth >= 1024) { moreMenuOpen = false; roleSheetOpen = false; }"
        class="flex min-h-dvh w-full bg-[#FAFAF7]"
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
                        @if (($pendingTicketsCount ?? 0) > 0)
                            <span
                                x-show="!sidebarCollapsed"
                                class="font-mono-num shrink-0 rounded-full bg-amber-100 px-2 py-0.5 text-[0.68rem] font-bold text-amber-900"
                            >
                                {{ $pendingTicketsCount }}
                            </span>
                        @endif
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
                            title="Radar Peta & Instansi"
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
                            href="{{ route('admin.moderation') }}"
                            title="Moderasi & Usulan"
                            :class="sidebarCollapsed ? 'justify-center px-2' : 'justify-between px-3'"
                            class="flex w-full items-center gap-2 rounded-xl py-2 text-[0.8125rem] transition-colors {{ $isAdminModeration ? 'acru-nav-active' : 'font-medium text-[#4B5563] hover:bg-[#F6F8F7] hover:text-[#111827]' }}"
                        >
                            <span class="flex min-w-0 items-center gap-3">
                                <i data-lucide="inbox" class="h-[17px] w-[17px] shrink-0 stroke-[1.75]"></i>
                                <span x-show="!sidebarCollapsed" class="truncate">Moderasi &amp; Usulan</span>
                            </span>
                            @if (($pendingModerationCount ?? 0) > 0)
                                <span x-show="!sidebarCollapsed" class="font-mono-num shrink-0 rounded-full bg-amber-100 px-2 py-0.5 text-[0.66rem] font-bold text-amber-900">{{ $pendingModerationCount }}</span>
                            @endif
                        </a>

                        <a
                            href="{{ route('admin.content') }}"
                            title="Konten & Tarif"
                            :class="sidebarCollapsed ? 'justify-center px-2' : 'px-3'"
                            class="flex w-full items-center gap-3 rounded-xl py-2 text-[0.8125rem] transition-colors {{ $isAdminContent ? 'acru-nav-active' : 'font-medium text-[#4B5563] hover:bg-[#F6F8F7] hover:text-[#111827]' }}"
                        >
                            <i data-lucide="file-sliders" class="h-[17px] w-[17px] shrink-0 stroke-[1.75]"></i>
                            <span x-show="!sidebarCollapsed" class="truncate">Konten &amp; Tarif</span>
                        </a>

                        <div class="my-3 border-t border-black/[0.05]"></div>
                        <p x-show="!sidebarCollapsed" class="px-3 pb-1.5 text-[0.68rem] font-semibold tracking-wider text-[#9CA3AF] uppercase">Sistem</p>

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

                        <a
                            href="{{ route('admin.audit') }}"
                            title="Log Audit"
                            :class="sidebarCollapsed ? 'justify-center px-2' : 'justify-between px-3'"
                            class="flex w-full items-center gap-2 rounded-xl py-2 text-[0.8125rem] transition-colors {{ $isAdminAudit ? 'acru-nav-active' : 'font-medium text-[#4B5563] hover:bg-[#F6F8F7] hover:text-[#111827]' }}"
                        >
                            <span class="flex min-w-0 items-center gap-3">
                                <i data-lucide="shield-check" class="h-[17px] w-[17px] shrink-0 stroke-[1.75]"></i>
                                <span x-show="!sidebarCollapsed" class="truncate">Log Audit</span>
                            </span>
                            @if (($auditLogsCount ?? 0) > 0)
                                <span x-show="!sidebarCollapsed" class="font-mono-num text-[0.68rem] text-[#6B7280]">{{ $auditLogsCount }}</span>
                            @endif
                        </a>

                        <a
                            href="{{ route('admin.settings') }}"
                            title="Pengaturan"
                            :class="sidebarCollapsed ? 'justify-center px-2' : 'px-3'"
                            class="flex w-full items-center gap-3 rounded-xl py-2 text-[0.8125rem] transition-colors {{ $isAdminSettings ? 'acru-nav-active' : 'font-medium text-[#4B5563] hover:bg-[#F6F8F7] hover:text-[#111827]' }}"
                        >
                            <i data-lucide="settings" class="h-[17px] w-[17px] shrink-0 stroke-[1.75]"></i>
                            <span x-show="!sidebarCollapsed" class="truncate">Pengaturan</span>
                        </a>
                    @endif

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
                                <p class="truncate text-[0.76rem] font-bold text-[#111827]">
                                    {{ str_replace(' SAKPINTU', '', $adminUser->name) }}
                                </p>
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
            <header class="sticky top-0 z-30 flex h-16 items-center justify-between gap-2 border-b border-[#E5E7E3] bg-white/95 px-3 backdrop-blur-md sm:px-6">
                <div class="flex min-w-0 items-center gap-2">
                    <a href="{{ route('admin.portal') }}" aria-label="Beranda Admin SAKPINTU" class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-[#EDF7F2] ring-1 ring-[#0B5338]/10 lg:hidden">
                        <img
                            src="{{ asset('images/sakpintu/logo-sakpintu.png') }}"
                            alt="Logo SAKPINTU"
                            class="h-6 w-6 object-contain"
                        >
                    </a>
                    <div class="min-w-0">
                        <h1 class="truncate text-[1rem] font-extrabold tracking-[-0.02em] text-[#111827] sm:text-[1.15rem]">{{ $resolvedHeading }}</h1>
                        @if ($adminUser)
                            @if ($demoStaffMode)
                                <button
                                    type="button"
                                    @click="roleSheetOpen = true"
                                    class="inline-flex max-w-full items-center gap-1 rounded-md py-0.5 text-left text-[0.72rem] font-semibold text-[#0F4C3A] lg:hidden"
                                >
                                    <span class="truncate">{{ $adminUser->name }}</span>
                                    <span class="shrink-0 text-[0.68rem] font-bold text-[#0F4C3A]/80">&middot; Ganti &#9662;</span>
                                </button>
                            @else
                                <p class="truncate text-[0.72rem] font-medium text-[#6B7280] lg:hidden">{{ $adminUser->name }}</p>
                            @endif
                        @endif
                    </div>
                </div>

                <!-- Right: Demo Role Dropdown, Date Pill, Role Badge & Actions -->
                <div class="flex shrink-0 items-center gap-2">
                    @php
                        $demoRoles = [
                            ['key' => 'cs', 'label' => 'CS / Moderator', 'short' => 'CS'],
                            ['key' => 'polisi', 'label' => 'Polisi (Propam)', 'short' => 'Polisi'],
                            ['key' => 'pemda', 'label' => 'Admin Pemda', 'short' => 'Pemda'],
                            ['key' => 'super_admin', 'label' => 'Super Admin', 'short' => 'Admin'],
                            ['key' => 'citizen', 'label' => 'Portal Warga', 'short' => 'Warga'],
                        ];
                    @endphp

                    @if ($adminUser && $demoStaffMode)
                        <div class="relative hidden lg:block" @click.outside="roleMenuOpen = false">
                            <button
                                type="button"
                                @click="roleMenuOpen = !roleMenuOpen"
                                :aria-expanded="roleMenuOpen.toString()"
                                class="inline-flex min-h-[36px] items-center gap-1.5 rounded-full border border-[#DCE5E1] bg-[#F2F7F4] px-3 py-1.5 text-[0.74rem] font-bold text-[#0F4C3A] transition-colors hover:border-[#0F4C3A]/35 hover:bg-[#E6F0EA]"
                            >
                                <span>Ganti Role</span>
                                <span aria-hidden="true" class="text-[0.65rem]">&#9662;</span>
                            </button>

                            <div
                                x-show="roleMenuOpen"
                                x-cloak
                                x-transition.opacity.duration.150ms
                                class="absolute right-0 z-50 mt-2 w-56 overflow-hidden rounded-2xl border border-[#DCE5E1] bg-white p-2 shadow-[0_18px_40px_-14px_rgba(15,76,58,0.22)]"
                            >
                                <div class="border-b border-black/[0.06] px-2.5 pt-1 pb-2">
                                    <p class="text-[0.72rem] font-extrabold text-[#0F4C3A]">Mode Demo Penjurian</p>
                                    <p class="text-[0.68rem] text-[#6B7280]">Pindah peran evaluasi cepat</p>
                                </div>
                                <div class="mt-1.5 space-y-1">
                                    @foreach ($demoRoles as $dr)
                                        @php
                                            $isCurrentRole = ($dr['key'] === 'super_admin' && $adminUser->isSuperAdmin())
                                                || ($dr['key'] === 'cs' && $adminUser->isCs())
                                                || ($dr['key'] === $adminUser->agency_type);
                                        @endphp
                                        <form action="{{ route('login.demo') }}" method="POST">
                                            @csrf
                                            <input type="hidden" name="role" value="{{ $dr['key'] }}">
                                            <button
                                                type="submit"
                                                class="flex min-h-[40px] w-full items-center justify-between rounded-xl px-2.5 py-2 text-left text-[0.78rem] font-semibold transition-colors {{ $isCurrentRole ? 'bg-[#EDF7F2] font-bold text-[#0F4C3A]' : 'text-[#374151] hover:bg-[#FAFAF7] hover:text-[#111827]' }}"
                                            >
                                                <span>{{ $dr['label'] }}</span>
                                                @if ($isCurrentRole)
                                                    <span class="rounded-full bg-[#0F4C3A] px-2 py-0.5 text-[0.66rem] font-bold text-white">Aktif</span>
                                                @endif
                                            </button>
                                        </form>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    @endif

                    <span class="hidden items-center gap-1.5 rounded-full border border-black/[0.08] bg-[#FAFAF7] px-3 py-1.5 text-[0.74rem] font-semibold text-[#505A5F] sm:inline-flex">
                        <i data-lucide="calendar" class="h-3.5 w-3.5 text-[#6B7280]"></i>
                        <span>{{ now()->translatedFormat('D, d M Y') }}</span>
                    </span>

                    @if ($adminUser)
                        <span class="hidden items-center rounded-full bg-[#0F4C3A] px-3 py-1.5 text-[0.74rem] font-bold whitespace-nowrap text-white sm:inline-flex">
                            {{ $adminUser->role_label }}
                        </span>

                        <!-- Live Notification Bell Button (44x44 touch target) -->
                        <button
                            type="button"
                            @click="toggleNotif()"
                            :aria-expanded="notifOpen.toString()"
                            aria-label="Buka notifikasi"
                            title="Notifikasi"
                            class="relative inline-flex h-11 w-11 items-center justify-center rounded-full border transition-colors active:scale-95"
                            :class="notifOpen ? 'border-[#0B5338] bg-[#EDF7F2] text-[#0B5338]' : 'border-black/[0.08] bg-[#FAFAF7] text-[#374151] hover:border-[#0B5338]/25 hover:bg-[#EDF7F2] hover:text-[#0B5338]'"
                        >
                            <i data-lucide="bell" class="h-[1.05rem] w-[1.05rem] stroke-[2]"></i>
                            <span
                                x-show="unreadBadgeCount() > 0"
                                x-cloak
                                x-text="unreadBadgeCount() > 9 ? '9+' : unreadBadgeCount()"
                                class="font-mono-num absolute -top-0.5 -right-0.5 flex h-5 min-w-5 items-center justify-center rounded-full bg-[#D4351C] px-1 text-[0.68rem] font-extrabold text-white ring-2 ring-white"
                            ></span>
                        </button>

                        <form action="{{ route('logout') }}" method="POST" class="lg:hidden">
                            @csrf
                            <button
                                type="submit"
                                title="Keluar"
                                aria-label="Keluar"
                                class="inline-flex h-11 w-11 items-center justify-center rounded-full border border-black/[0.08] bg-[#FAFAF7] text-[#4B5563] transition-colors active:scale-95 hover:bg-red-50 hover:text-red-700"
                            >
                                <i data-lucide="log-out" class="h-4 w-4"></i>
                            </button>
                        </form>
                    @endif
                </div>
            </header>

            <!-- Content Container -->
            <main class="{{ $isFullHeightWorkspace ? 'flex h-[calc(100dvh-4rem)] w-full flex-col overflow-hidden px-3 pt-2.5 pb-[calc(5.35rem+env(safe-area-inset-bottom))] sm:px-4 sm:pt-3.5 lg:px-5 lg:py-4' : 'mx-auto w-full max-w-[1280px] flex-1 space-y-5 px-3.5 pt-3.5 pb-[calc(6.5rem+env(safe-area-inset-bottom))] sm:px-6 sm:pt-6 lg:px-8 lg:pb-8' }}">
                @if (session('admin_success'))
                    <div class="animate-fade-up shrink-0 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-[0.84rem] font-semibold text-emerald-900">
                        {{ session('admin_success') }}
                    </div>
                @endif
                @if (session('auth_success'))
                    @php
                        $cleanAuthSuccess = preg_replace('/\s*\([^)]+\)\s*(\([^)]+\))!$/', ' $1!', (string) session('auth_success')) ?? session('auth_success');
                    @endphp
                    <div
                        x-data="{ show: true }"
                        x-init="setTimeout(() => show = false, 3500)"
                        x-show="show"
                        x-transition:leave="transition ease-in duration-200"
                        x-transition:leave-start="opacity-100 translate-y-0"
                        x-transition:leave-end="opacity-0 translate-y-2"
                        role="status"
                        aria-live="polite"
                        class="fixed inset-x-3.5 bottom-[calc(5.5rem+env(safe-area-inset-bottom))] z-50 flex items-center gap-3 rounded-2xl border border-[#007E44]/20 bg-white px-4 py-3 text-[0.82rem] font-semibold text-[#111827] shadow-[0_12px_32px_rgba(15,76,58,0.16)] sm:inset-x-auto sm:top-20 sm:right-6 sm:bottom-auto sm:max-w-sm"
                    >
                        <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-[#EDF7F2] text-[#0B5338]">
                            <i data-lucide="check" class="h-4 w-4"></i>
                        </span>
                        <span class="min-w-0 flex-1">{{ $cleanAuthSuccess }}</span>
                        <button
                            type="button"
                            @click="show = false"
                            aria-label="Tutup notifikasi"
                            class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg text-[#6B7280] hover:bg-[#F3F4F6] hover:text-[#111827]"
                        >
                            <i data-lucide="x" class="h-4 w-4"></i>
                        </button>
                    </div>
                @endif
                @if ($errors->any())
                    <div role="alert" class="animate-fade-up shrink-0 rounded-2xl border border-red-200 bg-red-50 px-4 py-3 text-[0.84rem] font-semibold text-red-800">
                        {{ $errors->first() }}
                    </div>
                @endif

                @yield('content')
            </main>
        </div>

        <!-- NATIVE FLOATING LIQUID-GLASS BOTTOM DOCK FOR ADMIN & CS MOBILE -->
        <div class="no-print pointer-events-none fixed inset-x-0 bottom-0 z-50 px-3 pb-[max(0.65rem,env(safe-area-inset-bottom))] lg:hidden">
            @php
                $isSuperAdmin = $adminUser && $adminUser->isSuperAdmin();
                $isCsOnly = $adminUser && $adminUser->isCs() && ! $isSuperAdmin;
                $adminCols = $isSuperAdmin ? 'grid-cols-5 max-w-md' : ($isCsOnly ? 'grid-cols-3 max-w-sm' : 'grid-cols-2 max-w-xs');
            @endphp
            <nav
                aria-label="Navigasi Admin Mobile"
                class="sakpintu-dock-glass pointer-events-auto mx-auto grid {{ $adminCols }} items-center rounded-[24px] border border-[#DCE7E1]/95 px-1.5 py-1.5 shadow-[0_14px_34px_-10px_rgba(11,83,56,0.22),0_2px_10px_-2px_rgba(17,24,39,0.08)]"
            >
                <!-- 1. RINGKAS -->
                <a
                    href="{{ route('admin.portal') }}"
                    @if ($isAdminOverview) aria-current="page" @endif
                    class="flex min-h-[50px] flex-col items-center justify-center gap-1 rounded-2xl py-1 transition-all duration-200 active:scale-95 {{ $isAdminOverview ? 'text-[#0B5338]' : 'text-[#52605A] hover:bg-[#F3FBF7] hover:text-[#0B5338]' }}"
                >
                    <span class="flex h-8 w-12 items-center justify-center rounded-full transition-all duration-200 {{ $isAdminOverview ? 'bg-[#0B5338] text-white shadow-[0_4px_12px_-2px_rgba(11,83,56,0.38)]' : '' }}">
                        <i data-lucide="layout-dashboard" class="h-[1.15rem] w-[1.15rem] {{ $isAdminOverview ? 'stroke-[2.4]' : 'stroke-[1.85]' }}"></i>
                    </span>
                    <span class="text-[0.7rem] leading-none {{ $isAdminOverview ? 'font-extrabold text-[#0B5338]' : 'font-medium' }}">Ringkas</span>
                </a>

                <!-- 2. TIKET -->
                <a
                    href="{{ route('admin.tickets') }}"
                    @if ($isAdminTickets) aria-current="page" @endif
                    class="flex min-h-[50px] flex-col items-center justify-center gap-1 rounded-2xl py-1 transition-all duration-200 active:scale-95 {{ $isAdminTickets ? 'text-[#0B5338]' : 'text-[#52605A] hover:bg-[#F3FBF7] hover:text-[#0B5338]' }}"
                >
                    <span class="relative flex h-8 w-12 items-center justify-center rounded-full transition-all duration-200 {{ $isAdminTickets ? 'bg-[#0B5338] text-white shadow-[0_4px_12px_-2px_rgba(11,83,56,0.38)]' : '' }}">
                        <i data-lucide="ticket" class="h-[1.15rem] w-[1.15rem] {{ $isAdminTickets ? 'stroke-[2.4]' : 'stroke-[1.85]' }}"></i>
                        @if (($pendingTicketsCount ?? 0) > 0)
                            <span class="font-mono-num absolute -top-1 right-0.5 flex h-4 min-w-4 items-center justify-center rounded-full bg-amber-400 px-1 text-[0.58rem] font-extrabold text-[#111827] ring-2 ring-white">{{ $pendingTicketsCount }}</span>
                        @endif
                    </span>
                    <span class="text-[0.7rem] leading-none {{ $isAdminTickets ? 'font-extrabold text-[#0B5338]' : 'font-medium' }}">Tiket</span>
                </a>

                <!-- 3. LIVE CHAT CS -->
                @if ($adminUser && ($adminUser->isCs() || $isSuperAdmin))
                    <a
                        href="{{ route('admin.chat') }}"
                        @if ($isAdminChat) aria-current="page" @endif
                        class="flex min-h-[50px] flex-col items-center justify-center gap-1 rounded-2xl py-1 transition-all duration-200 active:scale-95 {{ $isAdminChat ? 'text-[#0B5338]' : 'text-[#52605A] hover:bg-[#F3FBF7] hover:text-[#0B5338]' }}"
                    >
                        <span class="relative flex h-8 w-12 items-center justify-center rounded-full transition-all duration-200 {{ $isAdminChat ? 'bg-[#0B5338] text-white shadow-[0_4px_12px_-2px_rgba(11,83,56,0.38)]' : '' }}">
                            <i data-lucide="headphones" class="h-[1.15rem] w-[1.15rem] {{ $isAdminChat ? 'stroke-[2.4]' : 'stroke-[1.85]' }}"></i>
                            <span
                                x-show="waitingCount > 0"
                                x-cloak
                                x-text="waitingCount"
                                class="font-mono-num absolute -top-1 right-0.5 flex h-4 min-w-4 items-center justify-center rounded-full bg-[#D4351C] px-1 text-[0.58rem] font-extrabold text-white ring-2 ring-white"
                            ></span>
                        </span>
                        <span class="text-[0.7rem] leading-none {{ $isAdminChat ? 'font-extrabold text-[#0B5338]' : 'font-medium' }}">Chat</span>
                    </a>
                @endif

                <!-- 4 & 5. RADAR & ROLE (Super Admin Only) -->
                @if ($isSuperAdmin)
                    <a
                        href="{{ route('admin.radar') }}"
                        @if ($isAdminRadar) aria-current="page" @endif
                        class="flex min-h-[50px] flex-col items-center justify-center gap-1 rounded-2xl py-1 transition-all duration-200 active:scale-95 {{ $isAdminRadar ? 'text-[#0B5338]' : 'text-[#52605A] hover:bg-[#F3FBF7] hover:text-[#0B5338]' }}"
                    >
                        <span class="flex h-8 w-12 items-center justify-center rounded-full transition-all duration-200 {{ $isAdminRadar ? 'bg-[#0B5338] text-white shadow-[0_4px_12px_-2px_rgba(11,83,56,0.38)]' : '' }}">
                            <i data-lucide="map-pin" class="h-[1.15rem] w-[1.15rem] {{ $isAdminRadar ? 'stroke-[2.4]' : 'stroke-[1.85]' }}"></i>
                        </span>
                        <span class="text-[0.65rem] leading-none {{ $isAdminRadar ? 'font-extrabold text-[#0B5338]' : 'font-medium' }}">Radar</span>
                    </a>

                    <button
                        type="button"
                        @click="moreMenuOpen = !moreMenuOpen"
                        aria-label="Menu Super Admin lainnya"
                        class="flex min-h-[50px] flex-col items-center justify-center gap-1 rounded-2xl py-1 transition-all duration-200 active:scale-95 {{ $isAdminMoreActive ? 'text-[#0B5338]' : 'text-[#52605A] hover:bg-[#F3FBF7] hover:text-[#0B5338]' }}"
                    >
                        <span class="relative flex h-8 w-12 items-center justify-center rounded-full transition-all duration-200 {{ $isAdminMoreActive ? 'bg-[#0B5338] text-white shadow-[0_4px_12px_-2px_rgba(11,83,56,0.38)]' : '' }}">
                            <i data-lucide="grid-2x2" class="h-[1.15rem] w-[1.15rem] {{ $isAdminMoreActive ? 'stroke-[2.4]' : 'stroke-[1.85]' }}"></i>
                            @if (($pendingModerationCount ?? 0) > 0)
                                <span class="absolute -top-0.5 right-1 h-2.5 w-2.5 rounded-full bg-amber-400 ring-2 ring-white"></span>
                            @endif
                        </span>
                        <span class="text-[0.65rem] leading-none {{ $isAdminMoreActive ? 'font-extrabold text-[#0B5338]' : 'font-medium' }}">Lainnya</span>
                    </button>
                @endif
            </nav>
        </div>

        @if ($adminUser && $adminUser->isSuperAdmin())
            <!-- Super Admin Mobile "Lainnya" Bottom Sheet -->
            <div x-show="moreMenuOpen" x-cloak class="fixed inset-0 z-[65] lg:hidden">
                <div @click="moreMenuOpen = false" class="fixed inset-0 bg-[#111827]/35 backdrop-blur-[2px]"></div>
                <div class="fixed inset-x-3 bottom-[calc(5.2rem+env(safe-area-inset-bottom))] z-[70] overflow-hidden rounded-[24px] border border-black/[0.08] bg-white p-4 shadow-2xl">
                    <div class="mb-3 flex items-center justify-between">
                        <p class="text-[0.84rem] font-extrabold text-[#111827]">Menu Super Admin</p>
                        <button type="button" @click="moreMenuOpen = false" class="flex h-8 w-8 items-center justify-center rounded-full bg-[#F3F4F6] text-[#4B5563]">
                            <i data-lucide="x" class="h-4 w-4"></i>
                        </button>
                    </div>
                    <div class="grid grid-cols-2 gap-2">
                        <a href="{{ route('admin.moderation') }}" class="flex items-center gap-2.5 rounded-2xl border border-black/[0.06] bg-[#FAFAF7] p-3 text-[0.78rem] font-bold text-[#111827] {{ $isAdminModeration ? 'border-[#0B5338] bg-[#EDF7F2] text-[#0B5338]' : '' }}">
                            <i data-lucide="inbox" class="h-4 w-4 shrink-0"></i>
                            <span class="truncate">Moderasi</span>
                        </a>
                        <a href="{{ route('admin.content') }}" class="flex items-center gap-2.5 rounded-2xl border border-black/[0.06] bg-[#FAFAF7] p-3 text-[0.78rem] font-bold text-[#111827] {{ $isAdminContent ? 'border-[#0B5338] bg-[#EDF7F2] text-[#0B5338]' : '' }}">
                            <i data-lucide="file-sliders" class="h-4 w-4 shrink-0"></i>
                            <span class="truncate">Konten &amp; Tarif</span>
                        </a>
                        <a href="{{ route('admin.users') }}" class="flex items-center gap-2.5 rounded-2xl border border-black/[0.06] bg-[#FAFAF7] p-3 text-[0.78rem] font-bold text-[#111827] {{ $isAdminUsers ? 'border-[#0B5338] bg-[#EDF7F2] text-[#0B5338]' : '' }}">
                            <i data-lucide="users" class="h-4 w-4 shrink-0"></i>
                            <span class="truncate">Role &amp; Akun</span>
                        </a>
                        <a href="{{ route('admin.audit') }}" class="flex items-center gap-2.5 rounded-2xl border border-black/[0.06] bg-[#FAFAF7] p-3 text-[0.78rem] font-bold text-[#111827] {{ $isAdminAudit ? 'border-[#0B5338] bg-[#EDF7F2] text-[#0B5338]' : '' }}">
                            <i data-lucide="shield-check" class="h-4 w-4 shrink-0"></i>
                            <span class="truncate">Log Audit</span>
                        </a>
                        <a href="{{ route('admin.settings') }}" class="col-span-2 flex items-center justify-center gap-2 rounded-2xl border border-black/[0.06] bg-[#FAFAF7] p-3 text-[0.78rem] font-bold text-[#111827] {{ $isAdminSettings ? 'border-[#0B5338] bg-[#EDF7F2] text-[#0B5338]' : '' }}">
                            <i data-lucide="settings" class="h-4 w-4 shrink-0"></i>
                            <span>Pengaturan &amp; Kesehatan Sistem</span>
                        </a>
                    </div>
                </div>
            </div>
        @endif

        @if ($adminUser && $demoStaffMode)
            <!-- Mobile Demo Jury Role Switcher Bottom Sheet -->
            <div x-show="roleSheetOpen" x-cloak @keydown.escape.window="roleSheetOpen = false" class="fixed inset-0 z-[65] lg:hidden">
                <div @click="roleSheetOpen = false" class="fixed inset-0 bg-[#111827]/35 backdrop-blur-[2px]"></div>
                <div
                    role="dialog"
                    aria-modal="true"
                    aria-label="Ganti Role Demo Penjurian"
                    class="fixed inset-x-3 bottom-[calc(5.2rem+env(safe-area-inset-bottom))] z-[70] overflow-hidden rounded-[24px] border border-[#DCE5E1] bg-white p-4 shadow-2xl"
                >
                    <div class="mb-3 flex items-center justify-between border-b border-black/[0.06] pb-2.5">
                        <div>
                            <p class="text-[0.86rem] font-extrabold text-[#0F4C3A]">Mode Demo Penjurian</p>
                            <p class="text-[0.72rem] text-[#6B7280]">Pindah peran evaluasi dengan satu ketuk</p>
                        </div>
                        <button type="button" @click="roleSheetOpen = false" aria-label="Tutup panel ganti role" class="flex h-11 w-11 items-center justify-center rounded-full bg-[#F3F4F6] text-[#4B5563]">
                            <i data-lucide="x" class="h-4 w-4"></i>
                        </button>
                    </div>
                    <div class="grid grid-cols-2 gap-2">
                        @foreach ($demoRoles as $idx => $dr)
                            @php
                                $isCurrentRole = ($dr['key'] === 'super_admin' && $adminUser->isSuperAdmin())
                                    || ($dr['key'] === 'cs' && $adminUser->isCs())
                                    || ($dr['key'] === $adminUser->agency_type);
                            @endphp
                            <form action="{{ route('login.demo') }}" method="POST" class="{{ $idx === 4 ? 'col-span-2' : '' }}">
                                @csrf
                                <input type="hidden" name="role" value="{{ $dr['key'] }}">
                                <button
                                    type="submit"
                                    class="flex min-h-[44px] w-full items-center justify-between rounded-2xl border px-3.5 py-2.5 text-left text-[0.78rem] font-bold transition-colors {{ $isCurrentRole ? 'border-[#0F4C3A] bg-[#EDF7F2] text-[#0F4C3A]' : 'border-[#E5E7E3] bg-[#FAFAF7] text-[#111827] active:bg-[#EDF7F2]' }}"
                                >
                                    <span class="truncate">{{ $dr['label'] }}</span>
                                    @if ($isCurrentRole)
                                        <span class="shrink-0 rounded-full bg-[#0F4C3A] px-2 py-0.5 text-[0.68rem] text-white">Aktif</span>
                                    @endif
                                </button>
                            </form>
                        @endforeach
                    </div>
                </div>
            </div>
        @endif

        <!-- GLOBAL NOTIFICATION CENTER OVERLAY (Outside header so fixed backdrop covers full viewport cleanly) -->
        @if ($adminUser)
            <div @keydown.escape.window="notifOpen = false">
                <!-- Full-Viewport Backdrop -->
                <div
                    x-show="notifOpen"
                    x-cloak
                    @click="notifOpen = false"
                    x-transition.opacity.duration.150ms
                    class="fixed inset-0 z-[60] bg-[#111827]/35 backdrop-blur-[2px] sm:bg-transparent sm:backdrop-blur-none"
                ></div>

                <!-- Notification Panel (Mobile Floating Sheet / Desktop Anchored Popover) -->
                <div
                    x-show="notifOpen"
                    x-cloak
                    x-transition:enter="transition ease-out duration-180"
                    x-transition:enter-start="opacity-0 -translate-y-2 scale-[0.98]"
                    x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                    x-transition:leave="transition ease-in duration-120"
                    x-transition:leave-start="opacity-100 translate-y-0 scale-100"
                    x-transition:leave-end="opacity-0 -translate-y-2 scale-[0.98]"
                    role="dialog"
                    aria-modal="true"
                    aria-label="Daftar Notifikasi"
                    class="fixed inset-x-3 top-16 z-[70] overflow-hidden rounded-[22px] border border-black/[0.08] bg-white shadow-[0_22px_48px_-12px_rgba(15,76,58,0.28),0_6px_16px_-4px_rgba(17,24,39,0.12)] sm:inset-x-auto sm:top-[4.5rem] sm:right-6 sm:w-[384px]"
                >
                    <div class="flex items-center justify-between gap-2 border-b border-black/[0.06] bg-[#FAFAF7] px-4 py-3">
                        <div class="flex items-center gap-2">
                            <p class="text-[0.88rem] font-extrabold text-[#111827]">Notifikasi</p>
                            <span
                                x-show="totalAlertCount() > 0"
                                x-text="totalAlertCount()"
                                class="font-mono-num rounded-full bg-[#E8F5EF] px-2 py-0.5 text-[0.68rem] font-bold text-[#0B5338]"
                            ></span>
                        </div>
                        <div class="flex items-center gap-2">
                            <button
                                type="button"
                                x-show="unreadBadgeCount() > 0"
                                @click="markAllRead()"
                                class="rounded-lg px-2 py-1 text-[0.72rem] font-bold text-[#0B5338] hover:bg-[#E8F5EF]"
                            >
                                Tandai dibaca
                            </button>
                            <button
                                type="button"
                                @click="notifOpen = false"
                                aria-label="Tutup notifikasi"
                                class="inline-flex h-8 w-8 items-center justify-center rounded-full bg-black/[0.04] text-[#4B5563] transition-colors active:scale-95 hover:bg-black/[0.08] hover:text-[#111827]"
                            >
                                <i data-lucide="x" class="h-4 w-4"></i>
                            </button>
                        </div>
                    </div>

                    <div class="max-h-[60dvh] divide-y divide-black/[0.05] overflow-y-auto sm:max-h-[380px]">
                        @if ($adminUser->isCs() || $adminUser->isSuperAdmin())
                            <a
                                x-show="waitingCount > 0"
                                x-cloak
                                href="{{ route('admin.chat') }}"
                                @click="markChatRead(); notifOpen = false"
                                :class="isChatUnread() ? 'border-l-[3px] border-l-[#D4351C] bg-[#FEF2F2] hover:bg-red-100/70' : 'border-l-[3px] border-l-transparent bg-white opacity-70 hover:bg-[#F9FAFB]'"
                                class="flex items-start gap-3 px-4 py-3.5 transition-colors"
                            >
                                <span
                                    class="mt-0.5 flex h-9 w-9 shrink-0 items-center justify-center rounded-xl transition-colors"
                                    :class="isChatUnread() ? 'bg-[#D4351C] text-white' : 'bg-[#F3F4F6] text-[#6B7280]'"
                                >
                                    <i data-lucide="headphones" class="h-4 w-4"></i>
                                </span>
                                <div class="min-w-0 flex-1">
                                    <p class="flex items-center gap-1.5 text-[0.82rem]" :class="isChatUnread() ? 'font-extrabold text-[#111827]' : 'font-semibold text-[#4B5563]'">
                                        <span x-show="isChatUnread()" class="h-2 w-2 shrink-0 rounded-full bg-[#D4351C]"></span>
                                        <span class="truncate"><span x-text="waitingCount"></span> Warga Menunggu Live Chat</span>
                                    </p>
                                    <p class="mt-0.5 text-[0.72rem] text-[#6B7280]">Ketuk untuk langsung ambil alih percakapan CS.</p>
                                </div>
                                <span
                                    class="shrink-0 rounded-full px-2 py-0.5 text-[0.62rem] font-bold"
                                    :class="isChatUnread() ? 'bg-red-100 text-red-800' : 'bg-[#F3F4F6] text-[#6B7280]'"
                                >Live</span>
                            </a>
                        @endif

                        @forelse (($adminNotifications ?? []) as $notif)
                            @continue($notif['type'] === 'chat')
                            @php $nid = $notif['id']; @endphp
                            <a
                                href="{{ $notif['href'] }}"
                                @click="markNotifRead('{{ $nid }}'); notifOpen = false"
                                :class="isNotifUnread('{{ $nid }}') ? 'border-l-[3px] border-l-[#0B5338] bg-[#EFF8F3] hover:bg-[#E4F3EB]' : 'border-l-[3px] border-l-transparent bg-white opacity-65 hover:bg-[#F9FAFB] hover:opacity-85'"
                                class="flex items-start gap-3 px-4 py-3.5 transition-all"
                            >
                                <span
                                    class="mt-0.5 flex h-9 w-9 shrink-0 items-center justify-center rounded-xl transition-colors"
                                    :class="isNotifUnread('{{ $nid }}') ? '{{ $notif['type'] === 'agency' ? 'bg-sky-100 text-sky-700' : 'bg-amber-100 text-amber-700' }}' : 'bg-[#F3F4F6] text-[#6B7280]'"
                                >
                                    <i data-lucide="{{ $notif['type'] === 'agency' ? 'shield-alert' : 'clock' }}" class="h-4 w-4"></i>
                                </span>
                                <div class="min-w-0 flex-1">
                                    <div class="flex items-center justify-between gap-2">
                                        <p class="flex min-w-0 items-center gap-1.5 text-[0.82rem]" :class="isNotifUnread('{{ $nid }}') ? 'font-extrabold text-[#111827]' : 'font-semibold text-[#4B5563]'">
                                            <span x-show="isNotifUnread('{{ $nid }}')" class="h-2 w-2 shrink-0 rounded-full bg-[#0B5338]"></span>
                                            <span class="truncate">{{ $notif['title'] }}</span>
                                        </p>
                                        <span
                                            class="shrink-0 rounded-full px-2 py-0.5 text-[0.62rem] font-bold transition-colors"
                                            :class="isNotifUnread('{{ $nid }}') ? '{{ $notif['type'] === 'agency' ? 'bg-sky-100 text-sky-900' : 'bg-amber-100 text-amber-900' }}' : 'bg-[#F3F4F6] text-[#6B7280]'"
                                        >{{ $notif['badge'] }}</span>
                                    </div>
                                    <p class="mt-0.5 truncate text-[0.72rem]" :class="isNotifUnread('{{ $nid }}') ? 'font-medium text-[#374151]' : 'text-[#6B7280]'">{{ $notif['body'] }}</p>
                                    <p class="mt-1 text-[0.65rem] font-medium text-[#9CA3AF]">{{ $notif['time'] }}</p>
                                </div>
                            </a>
                        @empty
                            <div x-show="!canChat || waitingCount === 0" class="px-4 py-8 text-center">
                                <span class="mx-auto flex h-10 w-10 items-center justify-center rounded-2xl bg-[#E8F5EF] text-[#0B5338]">
                                    <i data-lucide="check-circle-2" class="h-5 w-5"></i>
                                </span>
                                <p class="mt-2.5 text-[0.84rem] font-bold text-[#111827]">Semua beres!</p>
                                <p class="mt-0.5 text-[0.75rem] text-[#6B7280]">
                                    {{ $canAdminChat ? 'Belum ada antrean tiket atau chat baru.' : 'Belum ada tiket baru yang perlu ditindaklanjuti.' }}
                                </p>
                            </div>
                        @endforelse
                    </div>

                    <div class="flex items-center justify-between gap-2 border-t border-black/[0.06] bg-[#FAFAF7] px-4 py-3">
                        <a href="{{ route('admin.tickets') }}" @click="notifOpen = false" class="text-[0.75rem] font-bold text-[#0B5338] hover:underline">
                            Lihat Semua Tiket &rarr;
                        </a>
                        @if ($adminUser->isCs() || $adminUser->isSuperAdmin())
                            <a href="{{ route('admin.chat') }}" @click="notifOpen = false" class="text-[0.75rem] font-semibold text-[#4B5563] hover:text-[#111827]">
                                Buka Live Chat
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        @endif
    </div>

    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('adminShell', (cfg) => ({
                sidebarCollapsed: localStorage.getItem('sakpintu_admin_sidebar_collapsed') === '1',
                sidebarAnimating: false,
                canChat: Boolean(cfg.canChat),
                waitingCount: cfg.canChat ? (cfg.initialWaitingCount || 0) : 0,
                notifIds: Array.isArray(cfg.notifIds) ? cfg.notifIds : [],
                readNotifIds: [],
                chatSeenCount: 0,
                notifOpen: false,
                moreMenuOpen: false,
                roleMenuOpen: false,
                roleSheetOpen: false,
                pollTimer: null,

                storageKey() {
                    return `sakpintu_admin_read_notifs_${cfg.userId || 0}`;
                },

                chatSeenKey() {
                    return `sakpintu_admin_chat_seen_${cfg.userId || 0}`;
                },

                init() {
                    window.addEventListener('beforeunload', () => {
                        document.documentElement.classList.remove('overflow-hidden');
                        document.body.classList.remove('overflow-hidden');
                    });

                    try {
                        const saved = JSON.parse(localStorage.getItem(this.storageKey()) || '[]');
                        if (Array.isArray(saved)) {
                            this.readNotifIds = saved;
                        }
                    } catch {}

                    if (this.canChat) {
                        this.chatSeenCount = Number(localStorage.getItem(this.chatSeenKey()) || 0);
                        if (this.chatSeenCount > this.waitingCount) {
                            this.chatSeenCount = this.waitingCount;
                            localStorage.setItem(this.chatSeenKey(), String(this.chatSeenCount));
                        }
                        this.pollTimer = setInterval(() => this.refreshQueueCount(), 5000);
                    }
                },

                isNotifUnread(id) {
                    return !this.readNotifIds.includes(id);
                },

                isChatUnread() {
                    return this.canChat && this.waitingCount > this.chatSeenCount;
                },

                totalAlertCount() {
                    return (this.canChat && this.waitingCount > 0 ? 1 : 0) + this.notifIds.length;
                },

                unreadBadgeCount() {
                    const unreadItems = this.notifIds.filter(id => !this.readNotifIds.includes(id)).length;
                    const unreadChats = this.canChat && this.waitingCount > this.chatSeenCount
                        ? (this.waitingCount - this.chatSeenCount)
                        : 0;
                    return unreadItems + unreadChats;
                },

                toggleNotif() {
                    this.notifOpen = !this.notifOpen;
                    if (this.notifOpen) {
                        this.$nextTick(() => window.refreshLucideIcons?.());
                    }
                },

                markNotifRead(id) {
                    if (!this.readNotifIds.includes(id)) {
                        this.readNotifIds = [...this.readNotifIds, id];
                        localStorage.setItem(this.storageKey(), JSON.stringify(this.readNotifIds));
                    }
                },

                markChatRead() {
                    this.chatSeenCount = this.waitingCount;
                    localStorage.setItem(this.chatSeenKey(), String(this.chatSeenCount));
                },

                markAllRead() {
                    const merged = Array.from(new Set([...this.readNotifIds, ...this.notifIds]));
                    this.readNotifIds = merged;
                    localStorage.setItem(this.storageKey(), JSON.stringify(merged));
                    this.markChatRead();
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
