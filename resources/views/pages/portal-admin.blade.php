@extends('layouts.admin')

@section('title', 'Admin Panel — SAKPINTU')

@section('content')
    <div
        x-data="adminWorkspace({
            defaultTab: '{{ session('admin_success') ? 'tiket' : ($user->isCs() && $waitingChatCount > 0 ? 'chat' : 'overview') }}',
            canChat: {{ $user->isCs() || $user->isSuperAdmin() ? 'true' : 'false' }},
            sessionsUrl: '{{ route('admin.chat.sessions') }}',
            chatBaseUrl: '{{ url('/admin/api/chat/sessions') }}',
            csrf: '{{ csrf_token() }}',
        })"
        class="flex min-h-dvh w-full bg-[#F4F5F7]"
    >
        <!-- DESKTOP-ONLY COLLAPSIBLE ADMIN SIDEBAR (Editorial & Clean, Zero FOUC) -->
        <aside
            :class="[sidebarCollapsed ? 'w-[4.5rem]' : 'w-64', sidebarAnimating ? 'transition-[width] duration-200 ease-out' : '']"
            class="sakpintu-sidebar-aside sticky top-0 hidden h-dvh w-64 shrink-0 flex-col justify-between border-r border-black/[0.06] bg-white text-[#111827] lg:flex"
        >
            <!-- Top: Brand + Collapse Toggle -->
            <div class="flex min-h-0 flex-1 flex-col overflow-hidden">
                <div class="flex h-16 shrink-0 items-center justify-between gap-2 border-b border-black/[0.06] px-3.5">
                    <a href="{{ route('admin.portal') }}" class="group flex min-w-0 items-center gap-2.5 overflow-hidden" :class="sidebarCollapsed ? 'mx-auto' : ''">
                        <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-xl border border-black/10 bg-[#FAFAF7] text-[#111827] transition-colors group-hover:border-[#0B5338]/30 group-hover:bg-[#EDF7F2]">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M6 20V11a6 6 0 0 1 12 0v9" />
                                <circle cx="12" cy="13.5" r="2.2" fill="#0B5338" stroke="none" />
                            </svg>
                        </span>
                        <div x-show="!sidebarCollapsed" class="min-w-0 leading-tight">
                            <span class="block truncate text-[0.9rem] font-bold tracking-[0.03em] text-[#111827]">SAKPINTU</span>
                            <span class="block truncate text-[0.68rem] font-medium text-[#6B7280]">Admin Panel</span>
                        </div>
                    </a>
                </div>

                <!-- Navigation Menu -->
                <nav aria-label="Menu Admin" class="flex-1 space-y-0.5 overflow-y-auto px-3 py-4">
                    <p x-show="!sidebarCollapsed" class="px-3 pb-1.5 text-[0.68rem] font-semibold tracking-wider text-[#9CA3AF] uppercase">Konsol</p>

                    <button
                        type="button"
                        @click="switchTab('overview')"
                        title="Dashboard"
                        :class="[tab === 'overview' ? 'acru-nav-active' : 'font-medium text-[#4B5563] hover:bg-[#F6F8F7] hover:text-[#111827]', sidebarCollapsed ? 'justify-center px-2' : 'px-3']"
                        class="flex w-full items-center gap-3 rounded-xl px-3 py-2 text-[0.8125rem] transition-colors"
                    >
                        <i data-lucide="layout-dashboard" class="h-[17px] w-[17px] shrink-0 stroke-[1.75]"></i>
                        <span x-show="!sidebarCollapsed" class="truncate">Ringkasan</span>
                    </button>

                    <button
                        type="button"
                        @click="switchTab('tiket')"
                        title="Tiket Pelaporan"
                        :class="[tab === 'tiket' ? 'acru-nav-active' : 'font-medium text-[#4B5563] hover:bg-[#F6F8F7] hover:text-[#111827]', sidebarCollapsed ? 'justify-center px-2' : 'justify-between px-3']"
                        class="flex w-full items-center gap-2 rounded-xl px-3 py-2 text-[0.8125rem] transition-colors"
                    >
                        <span class="flex min-w-0 items-center gap-3">
                            <i data-lucide="ticket" class="h-[17px] w-[17px] shrink-0 stroke-[1.75]"></i>
                            <span x-show="!sidebarCollapsed" class="truncate">Tiket Laporan</span>
                        </span>
                        <span
                            x-show="!sidebarCollapsed"
                            class="font-mono-num shrink-0 rounded-full bg-[#F3F4F6] px-2 py-0.5 text-[0.68rem] font-semibold text-[#374151]"
                        >
                            {{ $tickets->count() }}
                        </span>
                    </button>

                    @if ($user->isCs() || $user->isSuperAdmin())
                        <button
                            type="button"
                            @click="openChatTab()"
                            title="Live Chat CS"
                            :class="[tab === 'chat' ? 'acru-nav-active' : 'font-medium text-[#4B5563] hover:bg-[#F6F8F7] hover:text-[#111827]', sidebarCollapsed ? 'justify-center px-2' : 'justify-between px-3']"
                            class="flex w-full items-center gap-2 rounded-xl py-2 text-[0.8125rem] transition-colors"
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
                        </button>
                    @endif

                    @if ($user->isSuperAdmin())
                        <div class="my-3 border-t border-black/[0.05]"></div>
                        <p x-show="!sidebarCollapsed" class="px-3 pb-1.5 text-[0.68rem] font-semibold tracking-wider text-[#9CA3AF] uppercase">Manajemen</p>

                        <button
                            type="button"
                            @click="switchTab('instansi')"
                            title="Radar Peta"
                            :class="[tab === 'instansi' ? 'acru-nav-active' : 'font-medium text-[#4B5563] hover:bg-[#F6F8F7] hover:text-[#111827]', sidebarCollapsed ? 'justify-center px-2' : 'justify-between px-3']"
                            class="flex w-full items-center gap-2 rounded-xl py-2 text-[0.8125rem] transition-colors"
                        >
                            <span class="flex min-w-0 items-center gap-3">
                                <i data-lucide="map-pin" class="h-[17px] w-[17px] shrink-0 stroke-[1.75]"></i>
                                <span x-show="!sidebarCollapsed" class="truncate">Radar Peta</span>
                            </span>
                            <span x-show="!sidebarCollapsed" class="font-mono-num text-[0.68rem] text-[#6B7280]">{{ $offices->count() }}</span>
                        </button>

                        <button
                            type="button"
                            @click="switchTab('users')"
                            title="Role & Akun"
                            :class="[tab === 'users' ? 'acru-nav-active' : 'font-medium text-[#4B5563] hover:bg-[#F6F8F7] hover:text-[#111827]', sidebarCollapsed ? 'justify-center px-2' : 'justify-between px-3']"
                            class="flex w-full items-center gap-2 rounded-xl py-2 text-[0.8125rem] transition-colors"
                        >
                            <span class="flex min-w-0 items-center gap-3">
                                <i data-lucide="users" class="h-[17px] w-[17px] shrink-0 stroke-[1.75]"></i>
                                <span x-show="!sidebarCollapsed" class="truncate">Role &amp; Akun</span>
                            </span>
                            <span x-show="!sidebarCollapsed" class="font-mono-num text-[0.68rem] text-[#6B7280]">{{ $users->count() }}</span>
                        </button>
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

            <!-- Floating Middle-Edge Toggle (Always centered on right sidebar seam) -->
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
            <div class="shrink-0 border-t border-black/[0.06] p-3">
                <div class="flex items-center justify-between gap-2 rounded-xl px-1.5 py-1" :class="sidebarCollapsed ? 'flex-col gap-2 px-0' : ''">
                    <div class="flex min-w-0 items-center gap-2.5">
                        <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-[#0B5338] text-[0.75rem] font-bold text-white">
                            {{ strtoupper(mb_substr($user->name, 0, 1)) }}
                        </span>
                        <div x-show="!sidebarCollapsed" class="min-w-0">
                            <p class="truncate text-[0.78rem] font-semibold text-[#111827]">{{ $user->name }}</p>
                            <p class="truncate text-[0.66rem] text-[#6B7280]">{{ $user->role_label }}</p>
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
        </aside>

        <!-- MAIN WORKSPACE AREA -->
        <div class="flex min-w-0 flex-1 flex-col">
            <!-- Clean Admin Topbar -->
            <header class="sticky top-0 z-30 flex h-16 items-center justify-between gap-3 border-b border-black/[0.06] bg-white/95 px-4 backdrop-blur-md sm:px-6">
                <div class="flex items-center gap-3 min-w-0">
                    <!-- Mobile Brand Badge (No Hamburger — Mobile uses Bottom Bar!) -->
                    <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-lg bg-[#111827] text-[0.75rem] font-extrabold text-white lg:hidden">S</span>

                    <div class="min-w-0">
                        <h1 class="truncate text-[1.05rem] font-bold tracking-[-0.02em] text-[#111827] sm:text-[1.15rem]" x-text="pageTitle()"></h1>
                    </div>
                </div>

                <!-- Right: Compact Role Badge & Local Demo Switcher -->
                <div class="flex items-center gap-2">
                    @if (config('sakpintu.demo_login', false))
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
                                        class="rounded-lg px-2.5 py-1 text-[0.72rem] font-semibold transition-colors {{ ($dr['key'] === 'super_admin' && $user->isSuperAdmin()) || ($dr['key'] === 'cs' && $user->isCs()) || ($dr['key'] === $user->agency_type) ? 'bg-[#111827] text-white' : 'text-[#6B7280] hover:bg-white hover:text-[#111827]' }}"
                                    >
                                        {{ $dr['label'] }}
                                    </button>
                                </form>
                            @endforeach
                        </div>
                    @endif

                    <span class="rounded-full bg-[#111827] px-3 py-1 text-[0.7rem] font-bold text-white">
                        {{ $user->role_label }}
                    </span>
                </div>
            </header>

            <!-- Content Container (bottom padding on mobile for Admin Bottom Bar) -->
            <main class="mx-auto w-full max-w-6xl flex-1 p-4 pb-24 sm:p-6 lg:pb-6 space-y-5">
                @if (session('admin_success'))
                    <div class="animate-fade-up rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-[0.84rem] font-semibold text-emerald-900">
                        {{ session('admin_success') }}
                    </div>
                @endif
                @if (session('auth_success'))
                    <div class="animate-fade-up rounded-2xl border border-black/10 bg-[#E6F4EC] px-4 py-3 text-[0.84rem] font-semibold text-[#111827]">
                        {{ session('auth_success') }}
                    </div>
                @endif
                @if ($errors->any())
                    <div role="alert" class="animate-fade-up rounded-2xl border border-red-200 bg-red-50 px-4 py-3 text-[0.84rem] font-semibold text-red-800">
                        {{ $errors->first() }}
                    </div>
                @endif

                <!-- SECTION 0: ACRU BENTO OVERVIEW / RINGKASAN -->
                <section x-show="tab === 'overview'" x-transition.opacity.duration.150ms class="space-y-4">
                    @php
                        $resolveRate = $stats['total_tickets'] > 0
                            ? (int) round(($stats['resolved'] / $stats['total_tickets']) * 100)
                            : 100;
                        $adminBars = [
                            ['day' => 'Sen', 'h' => 38, 'active' => false],
                            ['day' => 'Sel', 'h' => 52, 'active' => false],
                            ['day' => 'Rab', 'h' => 64, 'active' => false],
                            ['day' => 'Kam', 'h' => 88, 'active' => true],
                            ['day' => 'Jum', 'h' => 58, 'active' => false],
                            ['day' => 'Sab', 'h' => 34, 'active' => false],
                            ['day' => 'Min', 'h' => 26, 'active' => false],
                        ];
                    @endphp
                    @if (! empty($loketAlerts))
                        <div class="rounded-2xl border border-red-200 bg-red-50 p-4 sm:p-5" data-ai-guide="admin-loket-alerts">
                            <p class="text-[0.72rem] font-bold tracking-[0.04em] text-red-800 uppercase">Denyut loket live: butuh perhatian instansi</p>
                            <ul class="mt-2 space-y-2">
                                @foreach (array_slice($loketAlerts, 0, 6) as $loketAlert)
                                    <li class="flex flex-wrap items-center justify-between gap-2 rounded-xl border border-red-100 bg-white px-3.5 py-2.5">
                                        <div class="min-w-0">
                                            <p class="text-[0.85rem] font-bold text-[#17191A]">{{ $loketAlert['office_name'] }} ({{ $loketAlert['city'] }})</p>
                                            <p class="text-[0.75rem] text-[#4F5659]">{{ $loketAlert['status_label'] }} · {{ $loketAlert['active_reports'] }} laporan warga, {{ $loketAlert['gps_verified_reports'] }} terverifikasi GPS · {{ $loketAlert['last_updated'] }}</p>
                                        </div>
                                        <span class="shrink-0 rounded-lg bg-red-100 px-2.5 py-1 text-[0.72rem] font-bold text-red-900">Stok blanko: {{ $loketAlert['blanko_status'] }}</span>
                                    </li>
                                @endforeach
                            </ul>
                            <p class="mt-2 text-[0.72rem] text-[#6E767A]">Laporan warga berlaku 3 jam dan bersifat indikatif. Verifikasi langsung di lokasi sebelum mengambil tindakan.</p>
                        </div>
                    @endif
                    <div class="grid grid-cols-1 gap-4 xl:grid-cols-12">
                        <!-- Left 8 cols: Main Chart + 3 Vertical KPIs + Semicircle Gauge -->
                        <div class="space-y-4 xl:col-span-8">
                            <div class="acru-card p-5">
                                <div class="grid grid-cols-1 gap-6 md:grid-cols-12">
                                    <div class="md:col-span-8">
                                        <div class="flex items-start justify-between gap-2">
                                            <div>
                                                <p class="text-[0.72rem] font-semibold text-[#505A5F]">Konsol Pengawasan · {{ $user->role_label }}</p>
                                                <h2 class="font-mono-num mt-0.5 text-[1.7rem] leading-tight font-extrabold tracking-[-0.03em] text-[#0B0C0C]">
                                                    {{ $stats['total_tickets'] }} <span class="text-[0.95rem] font-bold text-[#00703C]">Tiket Masuk</span>
                                                </h2>
                                            </div>
                                            <span class="rounded-full bg-[#E6F4EC] px-2.5 py-1 text-[0.68rem] font-bold text-[#005A30]">Live WIB</span>
                                        </div>

                                        <div class="mt-5 flex h-32 items-end justify-between gap-2.5">
                                            @foreach ($adminBars as $bar)
                                                <div class="flex flex-1 flex-col items-center gap-1.5">
                                                    <div class="flex h-24 w-full items-end justify-center">
                                                        <div class="w-full max-w-[36px] rounded-xl {{ $bar['active'] ? 'bg-gradient-to-t from-[#00703C] to-[#84CC16]' : 'bg-[#F0F2F4]' }}" style="height: {{ $bar['h'] }}%;"></div>
                                                    </div>
                                                    <span class="text-[0.66rem] font-semibold text-[#6F777B]">{{ $bar['day'] }}</span>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>

                                    <div class="flex flex-row justify-between gap-3 border-t border-black/[0.06] pt-4 md:col-span-4 md:flex-col md:border-t-0 md:border-l md:pt-0 md:pl-5">
                                        <div>
                                            <p class="text-[0.7rem] font-semibold text-[#6F777B]">Menunggu CS</p>
                                            <p class="font-mono-num mt-0.5 text-[1.45rem] font-extrabold text-amber-700">{{ $stats['pending_cs'] }}</p>
                                        </div>
                                        <div class="md:border-t md:border-black/[0.05] md:pt-3">
                                            <p class="text-[0.7rem] font-semibold text-[#6F777B]">Di Instansi</p>
                                            <p class="font-mono-num mt-0.5 text-[1.45rem] font-extrabold text-[#0B0C0C]">{{ $stats['in_agency'] }}</p>
                                        </div>
                                        <div class="md:border-t md:border-black/[0.05] md:pt-3">
                                            <p class="text-[0.7rem] font-semibold text-[#6F777B]">{{ $user->isCs() || $user->isSuperAdmin() ? 'Antrean Chat' : 'Tiket Selesai' }}</p>
                                            <p class="font-mono-num mt-0.5 text-[1.45rem] font-extrabold text-[#005A30]">{{ $user->isCs() || $user->isSuperAdmin() ? $waitingChatCount : $stats['resolved'] }}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="acru-card p-5">
                                <div class="flex items-center justify-between">
                                    <h2 class="text-[0.95rem] font-bold text-[#0B0C0C]">Tiket Terbaru</h2>
                                    <button type="button" @click="switchTab('tiket')" class="text-[0.78rem] font-bold text-[#005A30] hover:underline">
                                        Lihat semua →
                                    </button>
                                </div>
                                <ul class="mt-3.5 divide-y divide-black/[0.06]">
                                    @forelse ($tickets->take(4) as $t)
                                        <li class="flex items-center justify-between gap-3 py-3 first:pt-0 last:pb-0">
                                            <div class="min-w-0">
                                                <div class="flex items-center gap-2">
                                                    <span class="font-mono-num text-[0.72rem] font-bold text-[#0B0C0C]">{{ $t->ticket_code }}</span>
                                                    <span class="rounded-full px-2 py-0.5 text-[0.65rem] font-bold {{ $t->status === 'resolved' ? 'bg-emerald-100 text-emerald-900' : ($t->status === 'submitted' ? 'bg-amber-100 text-amber-900' : 'bg-[#F3F2F1] text-[#0B0C0C]') }}">{{ $t->status_label }}</span>
                                                </div>
                                                <p class="mt-0.5 truncate text-[0.8rem] text-[#505A5F]">{{ $t->office_name }} · {{ $t->city }}</p>
                                            </div>
                                            <span class="font-mono-num shrink-0 text-[0.8rem] font-extrabold text-[#D4351C]">+Rp {{ number_format($t->pungli_delta, 0, ',', '.') }}</span>
                                        </li>
                                    @empty
                                        <li class="py-6 text-center text-[0.82rem] text-[#6F777B]">Belum ada tiket masuk.</li>
                                    @endforelse
                                </ul>
                            </div>
                        </div>

                        <!-- Right 4 cols: Semicircle Resolution Gauge + Quick Shortcuts -->
                        <div class="space-y-4 xl:col-span-4">
                            <div class="acru-card flex flex-col items-center p-5 text-center">
                                <div class="w-full text-left">
                                    <h3 class="text-[0.88rem] font-bold text-[#0B0C0C]">Tingkat Tindak Lanjut</h3>
                                    <p class="text-[0.7rem] text-[#6F777B]">Rasio tiket selesai</p>
                                </div>
                                <svg class="mt-2 h-24 w-40" viewBox="0 0 180 100" fill="none" aria-hidden="true">
                                    <path d="M 18 88 A 72 72 0 0 1 162 88" stroke="#F0F2F4" stroke-width="16" stroke-linecap="round"/>
                                    <path d="M 18 88 A 72 72 0 0 1 132 30" stroke="#00703C" stroke-width="16" stroke-linecap="round"/>
                                </svg>
                                <div class="-mt-10">
                                    <p class="font-mono-num text-[1.45rem] font-extrabold text-[#0B0C0C]">{{ $resolveRate }}%</p>
                                    <p class="text-[0.68rem] font-semibold text-[#005A30]">{{ $stats['resolved'] }}/{{ $stats['total_tickets'] }} Tuntas</p>
                                </div>
                            </div>

                            <div class="acru-card p-5 space-y-3">
                            <h2 class="text-[0.95rem] font-bold text-[#111827]">Aksi Cepat</h2>
                            <button type="button" @click="switchTab('tiket')" class="flex w-full items-center justify-between rounded-xl border border-black/[0.08] bg-[#F3F2F1] px-4 py-3 text-[0.84rem] font-semibold text-[#111827] hover:bg-[#E6F4EC] hover:text-[#005A30]">
                                <span class="flex items-center gap-2.5"><i data-lucide="ticket" class="h-4 w-4"></i> Proses Tiket Pelaporan</span>
                                <i data-lucide="chevron-right" class="h-4 w-4"></i>
                            </button>
                            @if ($user->isCs() || $user->isSuperAdmin())
                                <button type="button" @click="openChatTab()" class="flex w-full items-center justify-between rounded-xl border border-black/[0.08] bg-[#F3F2F1] px-4 py-3 text-[0.84rem] font-semibold text-[#111827] hover:bg-[#E6F4EC] hover:text-[#005A30]">
                                    <span class="flex items-center gap-2.5"><i data-lucide="headphones" class="h-4 w-4"></i> Buka Antrean Live Chat</span>
                                    <span class="font-mono-num rounded-full bg-[#111827] px-2 py-0.5 text-[0.7rem] font-bold text-white" x-text="waitingCount"></span>
                                </button>
                            @endif
                            @if ($user->isSuperAdmin())
                                <button type="button" @click="switchTab('instansi')" class="flex w-full items-center justify-between rounded-xl border border-black/[0.08] bg-[#F3F2F1] px-4 py-3 text-[0.84rem] font-semibold text-[#111827] hover:bg-[#E6F4EC] hover:text-[#005A30]">
                                    <span class="flex items-center gap-2.5"><i data-lucide="map-pin" class="h-4 w-4"></i> Kelola Skor Radar Peta</span>
                                    <i data-lucide="chevron-right" class="h-4 w-4"></i>
                                </button>
                                <button type="button" @click="switchTab('users')" class="flex w-full items-center justify-between rounded-xl border border-black/[0.08] bg-[#F3F2F1] px-4 py-3 text-[0.84rem] font-semibold text-[#111827] hover:bg-[#E6F4EC] hover:text-[#005A30]">
                                    <span class="flex items-center gap-2.5"><i data-lucide="users" class="h-4 w-4"></i> Kelola Role & Akun</span>
                                    <i data-lucide="chevron-right" class="h-4 w-4"></i>
                                </button>
                            @endif
                            </div>
                        </div>
                    </div>
                </section>

                <!-- SECTION 1: TIKET PELAPORAN (Collapsible Inbox List) -->
                <section x-show="tab === 'tiket'" x-cloak x-transition.opacity.duration.150ms class="space-y-3">
                    @forelse ($tickets as $tIdx => $ticket)
                        <article
                            x-data="{ open: {{ $tIdx === 0 ? 'true' : 'false' }} }"
                            class="card-spring overflow-hidden rounded-2xl border border-black/[0.06] bg-white shadow-2xs"
                        >
                            <button
                                type="button"
                                @click="open = !open"
                                class="flex w-full flex-col justify-between gap-2.5 px-4 py-3.5 text-left transition-colors hover:bg-[#F3F2F1] sm:flex-row sm:items-center sm:px-5"
                            >
                                <div class="min-w-0">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <span class="font-mono-num rounded-md bg-[#111827] px-2 py-0.5 text-[0.7rem] font-bold text-white">{{ $ticket->ticket_code }}</span>
                                        <span class="rounded-full px-2.5 py-0.5 text-[0.7rem] font-bold {{ $ticket->status === 'resolved' ? 'bg-emerald-100 text-emerald-900' : ($ticket->status === 'submitted' ? 'bg-amber-100 text-amber-900' : 'bg-[#F3F2F1] text-[#111827]') }}">
                                            {{ $ticket->status_label }}
                                        </span>
                                        @if ($ticket->target_agency_type)
                                            <span class="text-[0.72rem] font-semibold text-[#6B7280]">→ {{ $ticket->agency_label }}</span>
                                        @endif
                                    </div>
                                    <h2 class="mt-1 truncate text-[0.95rem] font-bold text-[#111827]">{{ $ticket->office_name }} · {{ $ticket->city }}</h2>
                                    <p class="text-[0.74rem] text-[#6B7280]">{{ $ticket->reporter_name }} · {{ $ticket->service?->short_name ?? 'Layanan Publik' }}</p>
                                </div>

                                <div class="flex items-center justify-between gap-3 sm:justify-end">
                                    <span class="font-mono-num text-[0.88rem] font-bold text-red-700">+Rp {{ number_format($ticket->pungli_delta, 0, ',', '.') }}</span>
                                    <span class="inline-flex items-center gap-1 rounded-lg border border-black/10 bg-[#F3F2F1] px-2.5 py-1 text-[0.72rem] font-semibold text-[#111827]">
                                        <span x-text="open ? 'Tutup' : 'Proses'"></span>
                                        <i data-lucide="chevron-down" class="h-3.5 w-3.5 transition-transform duration-200" :class="open ? 'rotate-180' : ''"></i>
                                    </span>
                                </div>
                            </button>

                            <div x-show="open" x-cloak x-transition.opacity.duration.200ms class="grid grid-cols-1 items-start gap-5 border-t border-black/[0.06] bg-[#F3F2F1]/60 p-4 sm:p-5 lg:grid-cols-12">
                                <div class="space-y-3 lg:col-span-6">
                                    <div class="rounded-xl border border-black/[0.06] bg-white p-3.5 text-[0.82rem] text-[#111827]">
                                        <p class="text-[0.68rem] font-bold text-[#6B7280] uppercase">Kronologi Warga</p>
                                        <p class="mt-1 leading-relaxed">{{ $ticket->chronology }}</p>
                                        @if ($ticket->evidence_path)
                                            <a href="{{ route('ticket.evidence', $ticket) }}" target="_blank" rel="noopener noreferrer" class="mt-2 inline-flex items-center gap-1.5 rounded-lg border border-black/15 bg-[#F3F2F1] px-2.5 py-1 text-[0.72rem] font-semibold text-[#111827] hover:bg-[#E6F4EC] hover:text-[#005A30]">
                                                <i data-lucide="image" class="h-3.5 w-3.5"></i>
                                                Lihat Bukti Lampiran
                                            </a>
                                        @endif
                                    </div>

                                    @if ($ticket->cs_note)
                                        <div class="rounded-xl border border-black/[0.06] bg-white p-3 text-[0.8rem]">
                                            <p class="text-[0.68rem] font-bold text-[#6B7280] uppercase">Catatan Verifikasi CS</p>
                                            <p class="mt-0.5 text-[#111827]">{{ $ticket->cs_note }}</p>
                                        </div>
                                    @endif

                                    @if ($ticket->agency_response)
                                        <div class="rounded-xl border border-emerald-200 bg-emerald-50/70 p-3 text-[0.8rem]">
                                            <p class="text-[0.68rem] font-bold text-emerald-800 uppercase">Tanggapan Resmi Instansi</p>
                                            <p class="mt-0.5 text-emerald-950">{{ $ticket->agency_response }}</p>
                                        </div>
                                    @endif
                                </div>

                                <div class="space-y-3.5 lg:col-span-6">
                                    @if (($user->isCs() || $user->isSuperAdmin()) && in_array($ticket->status, ['submitted', 'verified_cs', 'assigned_agency'], true))
                                        <form action="{{ route('admin.ticket.verify', $ticket) }}" method="POST" class="rounded-xl border border-black/[0.08] bg-white p-4 space-y-3">
                                            @csrf
                                            <p class="text-[0.72rem] font-bold text-[#111827] uppercase">Aksi CS: Verifikasi & Teruskan</p>
                                            <div class="grid grid-cols-1 gap-2.5 sm:grid-cols-2">
                                                <select name="action" class="rounded-xl border border-black/15 bg-[#F3F2F1] px-3 py-2 text-[0.8rem] font-semibold">
                                                    <option value="assign">Verifikasi & Teruskan</option>
                                                    <option value="reject">Tolak / Data Kurang</option>
                                                </select>
                                                <select name="target_agency_type" class="rounded-xl border border-black/15 bg-[#F3F2F1] px-3 py-2 text-[0.8rem] font-semibold">
                                                    <option value="polisi" @selected($ticket->target_agency_type === 'polisi')>Kepolisian / Propam</option>
                                                    <option value="pemda" @selected($ticket->target_agency_type === 'pemda')>Pemda / Disdukcapil</option>
                                                    <option value="imigrasi" @selected($ticket->target_agency_type === 'imigrasi')>Ditjen Imigrasi</option>
                                                    <option value="ombudsman" @selected($ticket->target_agency_type === 'ombudsman')>Ombudsman RI</option>
                                                </select>
                                            </div>
                                            <textarea name="cs_note" required rows="2" placeholder="Catatan verifikasi CS..." class="w-full rounded-xl border border-black/15 bg-[#F3F2F1] px-3 py-2 text-[0.8rem]">{{ $ticket->cs_note }}</textarea>
                                            <button type="submit" class="btn-gov px-4 py-2 text-[0.8rem]">Simpan Verifikasi & Teruskan</button>
                                        </form>
                                    @endif

                                    @if (($user->isAgency() || $user->isSuperAdmin()) && $ticket->status !== 'rejected')
                                        <form action="{{ route('admin.ticket.respond', $ticket) }}" method="POST" class="rounded-xl border border-black/[0.08] bg-white p-4 space-y-3">
                                            @csrf
                                            <p class="text-[0.72rem] font-bold text-emerald-800 uppercase">Aksi Instansi: Tindak Lanjut Resmi</p>
                                            <select name="status" class="w-full rounded-xl border border-black/15 bg-[#F3F2F1] px-3 py-2 text-[0.8rem] font-semibold">
                                                <option value="in_progress" @selected($ticket->status === 'in_progress')>Sedang Ditindaklanjuti</option>
                                                <option value="resolved" @selected($ticket->status === 'resolved')>Selesai Ditangani</option>
                                            </select>
                                            <textarea name="agency_response" required rows="2" placeholder="Tulis hasil tindak lanjut resmi..." class="w-full rounded-xl border border-black/15 bg-[#F3F2F1] px-3 py-2 text-[0.8rem]">{{ $ticket->agency_response }}</textarea>
                                            <button type="submit" class="w-full rounded-xl bg-[#111827] py-2 text-[0.8rem] font-semibold text-white hover:bg-black/85">Kirim Tanggapan Resmi</button>
                                        </form>
                                    @endif
                                </div>
                            </div>
                        </article>
                    @empty
                        <div class="rounded-2xl border border-black/[0.06] bg-white p-8 text-center text-[0.85rem] text-[#6B7280]">
                            Belum ada tiket laporan untuk role Anda saat ini.
                        </div>
                    @endforelse
                </section>

                <!-- SECTION 2: LIVE CHAT CS CONSOLE -->
                @if ($user->isCs() || $user->isSuperAdmin())
                    <section x-show="tab === 'chat'" x-cloak x-transition.opacity.duration.150ms class="grid grid-cols-1 gap-5 lg:grid-cols-12">
                        <div
                            :class="mobileChatOpen ? 'hidden lg:block' : 'block'"
                            class="overflow-hidden rounded-2xl border border-black/[0.06] bg-white lg:col-span-4"
                        >
                            <div class="border-b border-black/[0.06] bg-[#F3F2F1] px-4 py-3.5">
                                <h2 class="text-[0.92rem] font-bold text-[#111827]">Antrean Live Chat</h2>
                                <p class="text-[0.7rem] text-[#6B7280]">Diperbarui otomatis secara langsung</p>
                            </div>

                            <ul class="max-h-[500px] divide-y divide-black/[0.06] overflow-y-auto">
                                <template x-for="s in sessions" :key="s.id">
                                    <li
                                        @click="selectSession(s.id)"
                                        class="cursor-pointer p-3.5 transition-colors hover:bg-[#F3F2F1]"
                                        :class="activeSessionId === s.id ? 'bg-[#F3F2F1]' : ''"
                                    >
                                        <div class="flex items-center justify-between gap-2">
                                            <p class="truncate text-[0.84rem] font-bold text-[#111827]" x-text="s.visitor_name"></p>
                                            <span
                                                class="shrink-0 rounded-full px-2 py-0.5 text-[0.65rem] font-bold"
                                                :class="s.status === 'waiting_cs' ? 'bg-red-100 text-red-800' : (s.status === 'assigned_cs' ? 'bg-[#E6F4EC] text-[#005A30]' : 'bg-[#F3F2F1] text-[#6B7280]')"
                                                x-text="s.status_label"
                                            ></span>
                                        </div>
                                        <p class="mt-1 truncate text-[0.74rem] text-[#6B7280]" x-text="s.last_message"></p>
                                        <p class="mt-1 text-[0.64rem] text-[#94A3B8]" x-text="s.last_time"></p>
                                    </li>
                                </template>
                                <li x-show="sessions.length === 0" class="p-6 text-center text-[0.8rem] text-[#6B7280]">
                                    Belum ada sesi chat masuk.
                                </li>
                            </ul>
                        </div>

                        <div
                            :class="mobileChatOpen ? 'flex' : 'hidden lg:flex'"
                            class="h-[560px] flex-col overflow-hidden rounded-2xl border border-black/[0.06] bg-white lg:col-span-8"
                        >
                            <template x-if="!activeSession">
                                <div class="flex flex-1 flex-col items-center justify-center p-8 text-center">
                                    <span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-[#F3F2F1] text-[#111827]">
                                        <i data-lucide="headphones" class="h-6 w-6"></i>
                                    </span>
                                    <p class="mt-3 text-[0.95rem] font-bold text-[#111827]">Pilih Percakapan di Antrean</p>
                                    <p class="mt-1 max-w-sm text-[0.8rem] text-[#6B7280]">Klik sesi <strong>Menunggu Agen CS</strong> untuk mengambil alih chat dari AI.</p>
                                </div>
                            </template>

                            <template x-if="activeSession">
                                <div class="flex h-full flex-col">
                                    <div class="flex flex-wrap items-center justify-between gap-2 border-b border-black/[0.06] bg-[#111827] px-4 py-3 text-white">
                                        <div class="flex items-center gap-2.5 min-w-0">
                                            <button type="button" @click="mobileChatOpen = false" class="rounded-lg bg-white/15 px-2.5 py-1 text-[0.75rem] font-semibold text-white lg:hidden">
                                                ← Antrean
                                            </button>
                                            <div class="min-w-0">
                                                <p class="truncate text-[0.9rem] font-bold" x-text="activeSession.visitor_name"></p>
                                                <p class="truncate text-[0.72rem] text-white/70" x-text="activeSession.status_label + (activeSession.assigned_cs_name ? ' · ' + activeSession.assigned_cs_name : '')"></p>
                                            </div>
                                        </div>
                                        <div class="flex items-center gap-2">
                                            <button x-show="activeSession.status === 'waiting_cs' || activeSession.status === 'bot'" type="button" @click="claimActive()" class="btn-gov px-3 py-1.5 text-[0.75rem]">Ambil Chat</button>
                                            <button x-show="activeSession.status !== 'closed'" type="button" @click="closeActive()" class="rounded-lg bg-white/15 px-3 py-1.5 text-[0.75rem] font-semibold text-white hover:bg-red-600">Tutup</button>
                                        </div>
                                    </div>

                                    <div x-ref="adminFeed" class="flex-1 space-y-3 overflow-y-auto bg-[#F3F2F1] p-4">
                                        <template x-for="m in activeMessages" :key="m.id">
                                            <div>
                                                <template x-if="m.sender_type === 'system'">
                                                    <div class="mx-auto max-w-md rounded-xl bg-[#F3F2F1] px-3 py-1.5 text-center text-[0.72rem] text-[#6B7280]" x-text="m.body"></div>
                                                </template>
                                                <template x-if="m.sender_type === 'user'">
                                                    <div class="flex justify-start">
                                                        <div class="max-w-[80%] rounded-2xl rounded-bl-sm border border-black/[0.08] bg-white px-3.5 py-2.5 text-[0.82rem] text-[#111827]">
                                                            <p class="mb-0.5 text-[0.65rem] font-bold text-[#6B7280] uppercase" x-text="m.sender_name"></p>
                                                            <p class="whitespace-pre-line" x-text="m.body"></p>
                                                            <p class="mt-1 text-[0.62rem] text-[#94A3B8]" x-text="m.time"></p>
                                                        </div>
                                                    </div>
                                                </template>
                                                <template x-if="m.sender_type === 'bot' || m.sender_type === 'cs'">
                                                    <div class="flex justify-end">
                                                        <div class="max-w-[80%] rounded-2xl rounded-br-sm px-3.5 py-2.5 text-[0.82rem]" :class="m.sender_type === 'cs' ? 'bg-[#111827] text-white' : 'bg-[#F3F2F1] text-[#111827]'">
                                                            <p class="mb-0.5 text-[0.65rem] font-bold uppercase opacity-75" x-text="m.sender_name"></p>
                                                            <p class="whitespace-pre-line" x-text="m.body"></p>
                                                            <p class="mt-1 text-right text-[0.62rem] opacity-60" x-text="m.time"></p>
                                                        </div>
                                                    </div>
                                                </template>
                                            </div>
                                        </template>
                                    </div>

                                    <form @submit.prevent="sendReply()" class="flex items-center gap-2 border-t border-black/[0.08] bg-white p-3">
                                        <input type="text" x-model="replyDraft" :disabled="activeSession.status === 'closed'" placeholder="Ketik balasan CS ke warga..." class="w-full rounded-xl border border-black/15 bg-[#F3F2F1] px-3.5 py-2.5 text-[0.85rem] focus:border-[#111827] focus:bg-white focus:outline-none">
                                        <button type="submit" :disabled="!replyDraft.trim() || activeSession.status === 'closed'" class="btn-gov shrink-0 px-5 py-2.5 text-[0.82rem] disabled:opacity-40">Kirim</button>
                                    </form>
                                </div>
                            </template>
                        </div>
                    </section>
                @endif

                <!-- SECTION 3: SUPER ADMIN — RADAR PETA -->
                @if ($user->isSuperAdmin())
                    <section
                        x-show="tab === 'instansi'"
                        x-cloak
                        x-transition.opacity.duration.150ms
                        x-data="{ officeQuery: '', officeCity: 'Semua', officeRadar: 'all' }"
                        class="space-y-4"
                    >
                        <div class="flex flex-col gap-2.5 rounded-2xl border border-black/[0.06] bg-white p-3.5 sm:flex-row sm:items-center">
                            <div class="flex flex-1 items-center gap-2 rounded-xl border border-black/12 bg-[#F3F2F1] px-3 py-2">
                                <i data-lucide="search" class="h-4 w-4 text-[#94A3B8]"></i>
                                <input type="text" x-model="officeQuery" placeholder="Cari nama kantor atau alamat..." class="w-full border-0 bg-transparent text-[0.82rem] text-[#111827] focus:outline-none">
                            </div>
                            <div class="grid grid-cols-2 gap-2 sm:flex">
                                <select x-model="officeCity" class="rounded-xl border border-black/12 bg-white px-3 py-2 text-[0.8rem] font-semibold text-[#111827]">
                                    <option value="Semua">Semua Kota</option>
                                    @foreach ($offices->pluck('city')->unique() as $cityName)
                                        <option value="{{ $cityName }}">{{ $cityName }}</option>
                                    @endforeach
                                </select>
                                <select x-model="officeRadar" class="rounded-xl border border-black/12 bg-white px-3 py-2 text-[0.8rem] font-semibold text-[#111827]">
                                    <option value="all">Semua Warna</option>
                                    <option value="green">Hijau</option>
                                    <option value="yellow">Kuning</option>
                                    <option value="red">Merah</option>
                                    <option value="black">Hitam</option>
                                </select>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                            @foreach ($offices as $office)
                                <form
                                    action="{{ route('admin.office.radar', $office) }}"
                                    method="POST"
                                    x-show="(officeCity === 'Semua' || officeCity === @js($office->city)) && (officeRadar === 'all' || officeRadar === @js($office->radar_level)) && (officeQuery === '' || @js(mb_strtolower($office->name.' '.$office->city.' '.$office->category_label)).includes(officeQuery.toLowerCase()))"
                                    class="rounded-2xl border border-black/[0.06] bg-white p-4 space-y-3"
                                >
                                    @csrf
                                    <div class="flex items-start justify-between gap-2">
                                        <div class="min-w-0">
                                            <p class="text-[0.7rem] font-semibold text-[#6B7280]">{{ $office->city }} · {{ $office->category_label }}</p>
                                            <h3 class="text-[0.9rem] font-bold text-[#111827]">{{ $office->name }}</h3>
                                        </div>
                                        <span class="shrink-0 rounded-full px-2.5 py-0.5 text-[0.7rem] font-bold {{ $office->radar_level === 'green' ? 'bg-emerald-100 text-emerald-900' : ($office->radar_level === 'yellow' ? 'bg-amber-100 text-amber-900' : ($office->radar_level === 'red' ? 'bg-red-100 text-red-900' : 'bg-[#111827] text-white')) }}">
                                            {{ $office->clean_rate }}%
                                        </span>
                                    </div>
                                    <div class="grid grid-cols-12 gap-2.5">
                                        <div class="col-span-4">
                                            <label class="block text-[0.68rem] font-semibold text-[#6B7280]">Skor (%)</label>
                                            <input type="number" name="clean_rate" min="0" max="100" value="{{ $office->clean_rate }}" class="font-mono-num mt-1 w-full rounded-lg border border-black/15 px-2.5 py-1.5 text-[0.82rem] font-bold">
                                        </div>
                                        <div class="col-span-8">
                                            <label class="block text-[0.68rem] font-semibold text-[#6B7280]">Catatan Peta</label>
                                            <textarea name="pungli_note" rows="2" class="mt-1 w-full rounded-lg border border-black/15 px-2.5 py-1.5 text-[0.78rem] leading-snug">{{ $office->pungli_note }}</textarea>
                                        </div>
                                    </div>
                                    <button type="submit" class="rounded-lg border border-black/15 bg-[#F3F2F1] px-3.5 py-1.5 text-[0.75rem] font-bold text-[#111827] hover:bg-[#E6F4EC] hover:text-[#005A30]">
                                        Simpan Perubahan
                                    </button>
                                </form>
                            @endforeach
                        </div>
                    </section>

                    <!-- SECTION 4: SUPER ADMIN — ROLE & AKUN -->
                    <section x-show="tab === 'users'" x-cloak x-transition.opacity.duration.150ms class="space-y-3">
                        @foreach ($users as $u)
                            @php
                                $isSelf = $u->is($user);
                                $normalizedRole = \App\Enums\UserRole::tryFrom((string) $u->role)?->value ?? \App\Enums\UserRole::Citizen->value;
                            @endphp
                            <form
                                action="{{ route('admin.user.role', $u) }}"
                                method="POST"
                                x-data="{ role: '{{ $normalizedRole }}' }"
                                class="flex flex-col justify-between gap-3 rounded-2xl border border-black/[0.06] bg-white p-4 sm:flex-row sm:items-center"
                            >
                                @csrf
                                <div class="min-w-0">
                                    <p class="text-[0.9rem] font-bold text-[#111827]">{{ $u->name }} @if ($isSelf) <span class="ml-1 rounded-full bg-[#E6F4EC] px-2 py-0.5 text-[0.65rem] font-semibold text-[#005A30]">Anda</span> @endif</p>
                                    <p class="font-mono-num truncate text-[0.75rem] text-[#6B7280]">{{ $u->email }}</p>
                                    <p class="mt-1 text-[0.72rem] font-semibold text-[#6B7280]">Role: <span class="text-[#111827]">{{ $u->role_label }}</span></p>
                                </div>
                                <div class="flex flex-wrap items-center gap-2">
                                    <select name="role" x-model="role" @disabled($isSelf) class="rounded-xl border border-black/15 bg-[#F3F2F1] px-3 py-2 text-[0.78rem] font-semibold text-[#111827] disabled:opacity-50">
                                        @foreach (\App\Enums\UserRole::cases() as $roleCase)
                                            <option value="{{ $roleCase->value }}">{{ $roleCase->label() }}</option>
                                        @endforeach
                                    </select>
                                    <select x-show="role === 'agency'" x-cloak name="agency_type" @disabled($isSelf) class="rounded-xl border border-black/15 bg-[#F3F2F1] px-3 py-2 text-[0.78rem] font-semibold text-[#111827] disabled:opacity-50">
                                        <option value="polisi" @selected($u->agency_type === 'polisi')>Kepolisian / Propam</option>
                                        <option value="pemda" @selected($u->agency_type === 'pemda')>Pemda / Disdukcapil</option>
                                        <option value="imigrasi" @selected($u->agency_type === 'imigrasi')>Ditjen Imigrasi</option>
                                        <option value="ombudsman" @selected($u->agency_type === 'ombudsman')>Ombudsman RI</option>
                                    </select>
                                    <button type="submit" @disabled($isSelf) class="rounded-xl bg-[#111827] px-3.5 py-2 text-[0.78rem] font-semibold text-white hover:bg-black/85 disabled:cursor-not-allowed disabled:opacity-40">
                                        Simpan Role
                                    </button>
                                </div>
                            </form>
                        @endforeach
                    </section>
                @endif
            </main>
        </div>

        <!-- MOBILE FIXED BOTTOM BAR FOR ADMIN PANEL (Replaces Hamburger on HP!) -->
        <nav
            aria-label="Navigasi Admin Mobile"
            class="fixed inset-x-0 bottom-0 z-50 border-t border-white/10 bg-[#111827]/95 text-white backdrop-blur-lg lg:hidden"
            style="padding-bottom: env(safe-area-inset-bottom);"
        >
            @php
                $adminCols = $user->isSuperAdmin() ? 'grid-cols-5' : ($user->isCs() ? 'grid-cols-4' : 'grid-cols-3');
            @endphp
            <div class="mx-auto grid max-w-lg {{ $adminCols }} px-1 py-1.5">
                <button type="button" @click="switchTab('overview')" class="flex flex-col items-center justify-center gap-1 rounded-xl py-1.5" :class="tab === 'overview' ? 'text-white' : 'text-white/65'">
                    <span class="flex h-7 w-11 items-center justify-center rounded-full" :class="tab === 'overview' ? 'bg-[#E6F4EC] text-[#005A30]' : ''">
                        <i data-lucide="layout-dashboard" class="h-[1.1rem] w-[1.1rem]"></i>
                    </span>
                    <span class="text-[0.64rem] leading-none font-semibold">Ringkas</span>
                </button>

                <button type="button" @click="switchTab('tiket')" class="flex flex-col items-center justify-center gap-1 rounded-xl py-1.5" :class="tab === 'tiket' ? 'text-white' : 'text-white/65'">
                    <span class="flex h-7 w-11 items-center justify-center rounded-full" :class="tab === 'tiket' ? 'bg-[#E6F4EC] text-[#005A30]' : ''">
                        <i data-lucide="ticket" class="h-[1.1rem] w-[1.1rem]"></i>
                    </span>
                    <span class="text-[0.64rem] leading-none font-semibold">Tiket</span>
                </button>

                @if ($user->isCs() || $user->isSuperAdmin())
                    <button type="button" @click="openChatTab()" class="relative flex flex-col items-center justify-center gap-1 rounded-xl py-1.5" :class="tab === 'chat' ? 'text-white' : 'text-white/65'">
                        <span class="relative flex h-7 w-11 items-center justify-center rounded-full" :class="tab === 'chat' ? 'bg-[#E6F4EC] text-[#005A30]' : ''">
                            <i data-lucide="headphones" class="h-[1.1rem] w-[1.1rem]"></i>
                            <span x-show="waitingCount > 0" class="absolute -top-0.5 right-1 h-2.5 w-2.5 rounded-full bg-red-500 ring-2 ring-[#111827]"></span>
                        </span>
                        <span class="text-[0.64rem] leading-none font-semibold">Chat</span>
                    </button>
                @endif

                @if ($user->isSuperAdmin())
                    <button type="button" @click="switchTab('instansi')" class="flex flex-col items-center justify-center gap-1 rounded-xl py-1.5" :class="tab === 'instansi' ? 'text-white' : 'text-white/65'">
                        <span class="flex h-7 w-11 items-center justify-center rounded-full" :class="tab === 'instansi' ? 'bg-[#E6F4EC] text-[#005A30]' : ''">
                            <i data-lucide="map-pin" class="h-[1.1rem] w-[1.1rem]"></i>
                        </span>
                        <span class="text-[0.64rem] leading-none font-semibold">Radar</span>
                    </button>

                    <button type="button" @click="switchTab('users')" class="flex flex-col items-center justify-center gap-1 rounded-xl py-1.5" :class="tab === 'users' ? 'text-white' : 'text-white/65'">
                        <span class="flex h-7 w-11 items-center justify-center rounded-full" :class="tab === 'users' ? 'bg-[#E6F4EC] text-[#005A30]' : ''">
                            <i data-lucide="users" class="h-[1.1rem] w-[1.1rem]"></i>
                        </span>
                        <span class="text-[0.64rem] leading-none font-semibold">Role</span>
                    </button>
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
@endsection

@push('scripts')
<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('adminWorkspace', (cfg) => ({
            tab: cfg.defaultTab || 'overview',
            sidebarCollapsed: localStorage.getItem('sakpintu_admin_sidebar_collapsed') === '1',
            sidebarAnimating: false,
            mobileSidebarOpen: false,
            mobileChatOpen: false,
            sessions: [],
            activeSessionId: null,
            activeSession: null,
            activeMessages: [],
            replyDraft: '',
            waitingCount: 0,
            pollTimer: null,

            init() {
                if (cfg.canChat) {
                    this.fetchSessions();
                    this.pollTimer = setInterval(() => {
                        this.fetchSessions();
                        if (this.tab === 'chat' && this.activeSessionId) {
                            this.fetchMessages(this.activeSessionId);
                        }
                    }, 2500);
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

            switchTab(nextTab) {
                this.tab = nextTab;
                this.mobileSidebarOpen = false;
            },

            pageTitle() {
                return {
                    overview: 'Ringkasan',
                    tiket: 'Tiket Pelaporan',
                    chat: 'Live Chat CS',
                    instansi: 'Skor Radar Peta',
                    users: 'Role & Akun',
                }[this.tab] || 'Admin Panel';
            },

            openChatTab() {
                this.tab = 'chat';
                this.mobileSidebarOpen = false;
                this.fetchSessions();
            },

            async fetchSessions() {
                try {
                    const res = await fetch(cfg.sessionsUrl, { headers: { 'Accept': 'application/json' } });
                    if (!res.ok) return;
                    const data = await res.json();
                    this.sessions = data.sessions || [];
                    this.waitingCount = this.sessions.filter(s => s.status === 'waiting_cs').length;
                    if (!this.activeSessionId && this.sessions.length > 0 && this.tab === 'chat' && window.innerWidth >= 1024) {
                        this.selectSession(this.sessions[0].id, false);
                    }
                } catch {}
            },

            async selectSession(id, openMobile = true) {
                this.activeSessionId = id;
                if (openMobile) this.mobileChatOpen = true;
                await this.fetchMessages(id);
                this.$nextTick(() => this.scrollBottom());
            },

            async fetchMessages(id) {
                try {
                    const res = await fetch(`${cfg.chatBaseUrl}/${id}`, { headers: { 'Accept': 'application/json' } });
                    if (!res.ok) return;
                    const data = await res.json();
                    const prevLen = this.activeMessages.length;
                    this.activeSession = data.session;
                    this.activeMessages = data.messages || [];
                    if (this.activeMessages.length !== prevLen) {
                        this.$nextTick(() => this.scrollBottom());
                    }
                } catch {}
            },

            async claimActive() {
                if (!this.activeSessionId) return;
                const res = await fetch(`${cfg.chatBaseUrl}/${this.activeSessionId}/claim`, {
                    method: 'POST',
                    headers: { 'X-CSRF-TOKEN': cfg.csrf, 'Accept': 'application/json' },
                });
                const data = await res.json();
                this.activeSession = data.session;
                this.activeMessages = data.messages || [];
                this.fetchSessions();
                this.$nextTick(() => this.scrollBottom());
            },

            async sendReply() {
                const body = this.replyDraft.trim();
                if (!body || !this.activeSessionId) return;
                this.replyDraft = '';
                const res = await fetch(`${cfg.chatBaseUrl}/${this.activeSessionId}/reply`, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': cfg.csrf, 'Accept': 'application/json' },
                    body: JSON.stringify({ body }),
                });
                const data = await res.json();
                this.activeSession = data.session;
                this.activeMessages = data.messages || [];
                this.fetchSessions();
                this.$nextTick(() => this.scrollBottom());
            },

            async closeActive() {
                if (!this.activeSessionId) return;
                const res = await fetch(`${cfg.chatBaseUrl}/${this.activeSessionId}/close`, {
                    method: 'POST',
                    headers: { 'X-CSRF-TOKEN': cfg.csrf, 'Accept': 'application/json' },
                });
                const data = await res.json();
                this.activeSession = data.session;
                this.activeMessages = data.messages || [];
                this.fetchSessions();
            },

            scrollBottom() {
                const el = this.$refs.adminFeed;
                if (el) el.scrollTop = el.scrollHeight;
            },
        }));
    });
</script>
@endpush
