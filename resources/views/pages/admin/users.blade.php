@extends('layouts.admin')

@section('title', 'Role & Akun Admin - SAKPINTU')

@section('content')
    @php
        $demoStaffMode = \App\Services\DemoDataResetService::isDemoStaffMode();
        $demoEmails = \App\Services\DemoDataResetService::demoAccountEmails();
        $usersPayload = $users->map(function ($u) use ($user, $demoStaffMode, $demoEmails) {
            $normalizedRole = \App\Enums\UserRole::tryFrom((string) $u->role)?->value ?? \App\Enums\UserRole::Citizen->value;
            $isDemoLocked = $demoStaffMode && in_array(strtolower(trim((string) $u->email)), $demoEmails, true);
            return [
                'id' => $u->id,
                'name' => $u->name,
                'initial' => strtoupper(mb_substr($u->name, 0, 1)),
                'email' => $u->email,
                'role' => $normalizedRole,
                'role_label' => $u->role_label,
                'agency_type' => $u->agency_type ?: 'ombudsman',
                'agency_name' => $u->agency_name ?: '-',
                'is_self' => $u->is($user),
                'is_demo_locked' => $isDemoLocked,
                'joined' => $u->created_at?->translatedFormat('d M Y') ?? '-',
                'role_url' => route('admin.user.role', $u),
                'reset_url' => route('admin.user.reset_password', $u),
                'destroy_url' => route('admin.user.destroy', $u),
                'search' => mb_strtolower($u->name . ' ' . $u->email . ' ' . $u->role_label . ' ' . ($u->agency_name ?? '')),
            ];
        })->values();

        $totalUsers = $users->count();
        $superAdminCount = $users->filter(fn ($u) => $u->isSuperAdmin())->count();
        $csCount = $users->filter(fn ($u) => $u->isCs())->count();
        $agencyCount = $users->filter(fn ($u) => $u->isAgency())->count();
        $citizenCount = $totalUsers - $superAdminCount - $csCount - $agencyCount;
    @endphp

    <section
        x-data="{
            users: @js($usersPayload),
            q: '',
            roleFilter: 'all',
            addModalOpen: false,
            addRole: 'cs',
            roleModalOpen: false,
            resetModalOpen: false,
            activeUser: null,
            editRole: 'citizen',
            editAgency: 'ombudsman',

            filtered() {
                const s = this.q.trim().toLowerCase();
                return this.users.filter((u) => {
                    const matchRole = this.roleFilter === 'all' || u.role === this.roleFilter;
                    const matchQ = !s || u.search.includes(s);
                    return matchRole && matchQ;
                });
            },

            openRoleModal(u) {
                this.activeUser = u;
                this.editRole = u.role;
                this.editAgency = u.agency_type || 'ombudsman';
                this.roleModalOpen = true;
            },

            avatarClass(role) {
                if (role === 'super_admin') return 'bg-[#0B5338] text-white';
                if (role === 'cs') return 'bg-sky-100 text-sky-800';
                if (role === 'agency') return 'bg-amber-100 text-amber-900';
                return 'bg-[#F3F4F6] text-[#374151]';
            },

            roleBadgeClass(role) {
                if (role === 'super_admin') return 'bg-[#0B5338] text-white';
                if (role === 'cs') return 'bg-sky-100 text-sky-900';
                if (role === 'agency') return 'bg-amber-100 text-amber-900';
                return 'bg-[#F3F4F6] text-[#4B5563]';
            }
        }"
        class="space-y-5"
    >
        <!-- 1. 4 Role KPI Cards -->
        <div class="grid grid-cols-2 gap-3 lg:grid-cols-4">
            <div class="rounded-2xl border border-black/[0.06] bg-white p-4 shadow-2xs">
                <div class="flex items-center justify-between">
                    <span class="text-[0.68rem] font-bold tracking-wider text-[#6B7280] uppercase">Total Akun</span>
                    <span class="flex h-8 w-8 items-center justify-center rounded-xl bg-[#EDF7F2] text-[#0B5338]">
                        <i data-lucide="users" class="h-4 w-4"></i>
                    </span>
                </div>
                <p class="font-mono-num mt-2 text-[1.5rem] leading-none font-extrabold text-[#111827]">{{ $totalUsers }}</p>
                <p class="mt-1 text-[0.7rem] text-[#6B7280]">{{ $citizenCount }} akun warga terdaftar</p>
            </div>

            <div class="rounded-2xl border border-[#DCE6DF] bg-[#F4F8F5] p-4 shadow-2xs">
                <div class="flex items-center justify-between">
                    <span class="text-[0.68rem] font-bold tracking-wider text-[#0B5338] uppercase">Super Admin</span>
                    <span class="flex h-8 w-8 items-center justify-center rounded-xl bg-[#0B5338] text-white">
                        <i data-lucide="shield-check" class="h-4 w-4"></i>
                    </span>
                </div>
                <p class="font-mono-num mt-2 text-[1.5rem] leading-none font-extrabold text-[#0B5338]">{{ $superAdminCount }}</p>
                <p class="mt-1 text-[0.7rem] text-[#505A5F]">Akses penuh governance</p>
            </div>

            <div class="rounded-2xl border border-black/[0.06] bg-white p-4 shadow-2xs">
                <div class="flex items-center justify-between">
                    <span class="text-[0.68rem] font-bold tracking-wider text-sky-800 uppercase">Tim CS / Mod</span>
                    <span class="flex h-8 w-8 items-center justify-center rounded-xl bg-sky-50 text-sky-700">
                        <i data-lucide="headphones" class="h-4 w-4"></i>
                    </span>
                </div>
                <p class="font-mono-num mt-2 text-[1.5rem] leading-none font-extrabold text-[#111827]">{{ $csCount }}</p>
                <p class="mt-1 text-[0.7rem] text-[#6B7280]">Verifikasi &amp; live chat</p>
            </div>

            <div class="rounded-2xl border border-black/[0.06] bg-white p-4 shadow-2xs">
                <div class="flex items-center justify-between">
                    <span class="text-[0.68rem] font-bold tracking-wider text-amber-800 uppercase">Admin Instansi</span>
                    <span class="flex h-8 w-8 items-center justify-center rounded-xl bg-amber-50 text-amber-700">
                        <i data-lucide="landmark" class="h-4 w-4"></i>
                    </span>
                </div>
                <p class="font-mono-num mt-2 text-[1.5rem] leading-none font-extrabold text-[#111827]">{{ $agencyCount }}</p>
                <p class="mt-1 text-[0.7rem] text-[#6B7280]">Polisi, Pemda, Imigrasi, dll.</p>
            </div>
        </div>

        <!-- 2. Modern Toolbar: Search, Role Filter Pills & + Tambah Akun Staff -->
        <div class="flex flex-col gap-3 rounded-2xl border border-black/[0.06] bg-white p-3.5 shadow-2xs xl:flex-row xl:items-center xl:justify-between">
            <div class="flex flex-1 flex-col gap-2.5 sm:flex-row sm:items-center">
                <div class="flex flex-1 items-center gap-2 rounded-xl border border-black/12 bg-[#FAFAF7] px-3 py-2 focus-within:border-[#0B5338] focus-within:bg-white sm:max-w-xs">
                    <i data-lucide="search" class="h-4 w-4 shrink-0 text-[#9CA3AF]"></i>
                    <input type="search" x-model="q" placeholder="Cari nama, email, instansi..." class="w-full border-0 bg-transparent text-[16px] text-[#111827] focus:outline-none sm:text-[0.8rem]">
                </div>

                <div class="scrollbar-none flex gap-1.5 overflow-x-auto pb-0.5">
                    <button type="button" @click="roleFilter = 'all'" :class="roleFilter === 'all' ? 'bg-[#111827] text-white border-[#111827]' : 'bg-[#FAFAF7] text-[#4B5563] border-black/10'" class="shrink-0 rounded-full border px-3 py-1.5 text-[0.72rem] font-bold">Semua ({{ $totalUsers }})</button>
                    <button type="button" @click="roleFilter = 'super_admin'" :class="roleFilter === 'super_admin' ? 'bg-[#0B5338] text-white border-[#0B5338]' : 'bg-[#FAFAF7] text-[#4B5563] border-black/10'" class="shrink-0 rounded-full border px-3 py-1.5 text-[0.72rem] font-bold">Super Admin</button>
                    <button type="button" @click="roleFilter = 'cs'" :class="roleFilter === 'cs' ? 'bg-sky-700 text-white border-sky-700' : 'bg-[#FAFAF7] text-[#4B5563] border-black/10'" class="shrink-0 rounded-full border px-3 py-1.5 text-[0.72rem] font-bold">CS</button>
                    <button type="button" @click="roleFilter = 'agency'" :class="roleFilter === 'agency' ? 'bg-amber-700 text-white border-amber-700' : 'bg-[#FAFAF7] text-[#4B5563] border-black/10'" class="shrink-0 rounded-full border px-3 py-1.5 text-[0.72rem] font-bold">Instansi</button>
                    <button type="button" @click="roleFilter = 'citizen'" :class="roleFilter === 'citizen' ? 'bg-[#374151] text-white border-[#374151]' : 'bg-[#FAFAF7] text-[#4B5563] border-black/10'" class="shrink-0 rounded-full border px-3 py-1.5 text-[0.72rem] font-bold">Warga</button>
                </div>
            </div>

            <button
                type="button"
                @click="addModalOpen = true"
                class="btn-gov min-h-[40px] px-4 py-2 text-[0.78rem] font-bold"
            >
                <i data-lucide="user-plus" class="h-4 w-4"></i>
                <span>Tambah Akun Staff</span>
            </button>
        </div>

        <!-- 3. Dribbble-Style Enterprise User Table (Desktop) + Clean Cards (Mobile) -->
        <div class="overflow-hidden rounded-2xl border border-black/[0.06] bg-white shadow-2xs">
            <div class="hidden overflow-x-auto md:block">
                <table class="w-full min-w-[740px] text-left text-[0.82rem]">
                    <thead class="border-b border-black/[0.06] bg-[#FAFAF7] text-[0.68rem] font-bold tracking-wider text-[#6B7280] uppercase">
                        <tr>
                            <th class="px-5 py-3.5">Pengguna</th>
                            <th class="px-4 py-3.5">Role Akses</th>
                            <th class="px-4 py-3.5">Unit / Instansi</th>
                            <th class="px-4 py-3.5">Terdaftar</th>
                            <th class="px-4 py-3.5">Status</th>
                            <th class="px-5 py-3.5 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-black/[0.05]">
                        <template x-for="u in filtered()" :key="u.id">
                            <tr class="transition-colors hover:bg-[#FAFAF7]">
                                <td class="px-5 py-3.5">
                                    <div class="flex items-center gap-3">
                                        <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full text-[0.8rem] font-extrabold" :class="avatarClass(u.role)" x-text="u.initial"></span>
                                        <div class="min-w-0">
                                            <p class="flex items-center gap-1.5 font-extrabold text-[#111827]">
                                                <span class="truncate" x-text="u.name"></span>
                                                <span x-show="u.is_self" class="rounded-full bg-[#EDF7F2] px-2 py-0.5 text-[0.68rem] font-bold text-[#0B5338]">Anda</span>
                                                <span x-show="u.is_demo_locked" class="rounded-full border border-amber-200 bg-amber-50 px-2 py-0.5 text-[0.68rem] font-bold text-amber-900">Terkunci Demo</span>
                                            </p>
                                            <p class="font-mono-num truncate text-[0.72rem] text-[#6B7280]" x-text="u.email"></p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-4 py-3.5">
                                    <span class="inline-flex rounded-full px-2.5 py-0.5 text-[0.7rem] font-bold" :class="roleBadgeClass(u.role)" x-text="u.role_label"></span>
                                </td>
                                <td class="px-4 py-3.5 text-[0.76rem] font-medium text-[#4B5563]" x-text="u.agency_name"></td>
                                <td class="font-mono-num px-4 py-3.5 text-[0.74rem] text-[#6B7280]" x-text="u.joined"></td>
                                <td class="px-4 py-3.5">
                                    <span class="inline-flex items-center gap-1.5 text-[0.74rem] font-semibold text-emerald-700">
                                        <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                                        Aktif
                                    </span>
                                </td>
                                <td class="px-5 py-3.5 text-right">
                                    <div class="inline-flex items-center gap-1.5">
                                        <button
                                            type="button"
                                            :disabled="u.is_self || u.is_demo_locked"
                                            :title="u.is_demo_locked ? 'Akun demo resmi dikunci selama Mode Demo Penjurian' : 'Ubah Role'"
                                            @click="if (!u.is_demo_locked) openRoleModal(u)"
                                            class="inline-flex items-center gap-1 rounded-xl border border-black/10 bg-white px-2.5 py-1.5 text-[0.72rem] font-bold text-[#111827] transition-colors hover:border-[#0B5338] hover:bg-[#EDF7F2] hover:text-[#0B5338] disabled:cursor-not-allowed disabled:opacity-40"
                                        >
                                            <i data-lucide="sliders-horizontal" class="h-3.5 w-3.5"></i>
                                            <span>Role</span>
                                        </button>
                                        <button
                                            type="button"
                                            :disabled="u.is_demo_locked"
                                            :title="u.is_demo_locked ? 'Kata sandi akun demo dikunci selama Mode Demo Penjurian' : 'Reset Kata Sandi'"
                                            @click="if (!u.is_demo_locked) { activeUser = u; resetModalOpen = true; }"
                                            class="inline-flex items-center gap-1 rounded-xl border border-black/10 bg-white px-2.5 py-1.5 text-[0.72rem] font-bold text-[#4B5563] transition-colors hover:border-amber-300 hover:bg-amber-50 hover:text-amber-900 disabled:cursor-not-allowed disabled:opacity-40"
                                        >
                                            <i data-lucide="lock" class="h-3.5 w-3.5"></i>
                                            <span>Sandi</span>
                                        </button>
                                        <form :action="u.destroy_url" method="POST" x-show="!u.is_self && !u.is_demo_locked" onsubmit="return confirm('Hapus akun pengguna ini secara permanen?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" title="Hapus Akun" class="inline-flex h-8 w-8 items-center justify-center rounded-xl border border-red-200 bg-white text-red-600 transition-colors hover:bg-red-50">
                                                <i data-lucide="trash-2" class="h-3.5 w-3.5"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        </template>
                    </tbody>
                </table>
            </div>

            <!-- Mobile Clean User Cards -->
            <div class="divide-y divide-black/[0.05] md:hidden">
                <template x-for="u in filtered()" :key="u.id">
                    <div class="flex items-center justify-between gap-3 p-4">
                        <div class="flex min-w-0 items-center gap-3">
                            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full text-[0.84rem] font-extrabold" :class="avatarClass(u.role)" x-text="u.initial"></span>
                            <div class="min-w-0">
                                <p class="truncate text-[0.86rem] font-extrabold text-[#111827]" x-text="u.name"></p>
                                <p class="font-mono-num truncate text-[0.72rem] text-[#6B7280]" x-text="u.email"></p>
                                <span class="mt-1 inline-flex rounded-full px-2 py-0.5 text-[0.64rem] font-bold" :class="roleBadgeClass(u.role)" x-text="u.role_label"></span>
                            </div>
                        </div>
                        <button
                            type="button"
                            :disabled="u.is_self || u.is_demo_locked"
                            @click="if (!u.is_demo_locked) openRoleModal(u)"
                            class="min-h-[44px] shrink-0 rounded-xl border border-black/10 bg-[#FAFAF7] px-3 py-2 text-[0.75rem] font-bold text-[#0B5338] disabled:cursor-not-allowed disabled:opacity-40"
                            x-text="u.is_demo_locked ? 'Terkunci' : 'Ubah Role'"
                        ></button>
                    </div>
                </template>
            </div>
        </div>

        <!-- MODAL: UBAH ROLE PENGGUNA -->
        <div x-show="roleModalOpen" x-cloak role="dialog" aria-modal="true" class="fixed inset-0 z-[95] flex items-center justify-center bg-[#111827]/50 p-3 backdrop-blur-xs">
            <div @click.outside="roleModalOpen = false" class="w-full max-w-md rounded-2xl bg-white p-5 shadow-2xl">
                <template x-if="activeUser">
                    <form :action="activeUser.role_url" method="POST" class="space-y-4">
                        @csrf
                        <div class="flex items-center justify-between border-b border-black/[0.06] pb-3">
                            <div>
                                <h2 class="text-[0.98rem] font-extrabold text-[#111827]">Kelola Role Akses</h2>
                                <p class="text-[0.74rem] text-[#6B7280]" x-text="activeUser.name + ' (' + activeUser.email + ')'"></p>
                            </div>
                            <button type="button" @click="roleModalOpen = false" class="flex h-8 w-8 items-center justify-center rounded-full bg-[#F3F4F6] text-[#4B5563]">&times;</button>
                        </div>

                        <div>
                            <label class="block text-[0.74rem] font-bold text-[#374151]">Pilih Role</label>
                            <select name="role" x-model="editRole" class="admin-select mt-1.5 w-full rounded-xl border border-black/15 bg-white px-3.5 py-2.5 text-[16px] font-semibold text-[#111827] sm:text-[0.84rem]">
                                @foreach (\App\Enums\UserRole::cases() as $roleCase)
                                    <option value="{{ $roleCase->value }}">{{ $roleCase->label() }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div x-show="editRole === 'agency'" x-cloak>
                            <label class="block text-[0.74rem] font-bold text-[#374151]">Instansi Terkait</label>
                            <select name="agency_type" x-model="editAgency" class="admin-select mt-1.5 w-full rounded-xl border border-black/15 bg-white px-3.5 py-2.5 text-[16px] font-semibold text-[#111827] sm:text-[0.84rem]">
                                <option value="polisi">Kepolisian / Propam</option>
                                <option value="pemda">Pemda / Disdukcapil</option>
                                <option value="imigrasi">Ditjen Imigrasi</option>
                                <option value="ombudsman">Ombudsman RI</option>
                            </select>
                        </div>

                        <div class="flex justify-end gap-2 pt-2">
                            <button type="button" @click="roleModalOpen = false" class="rounded-xl border border-black/12 px-4 py-2 text-[0.8rem] font-bold text-[#4B5563]">Batal</button>
                            <button type="submit" class="btn-gov px-5 py-2 text-[0.8rem] font-bold">Simpan Role</button>
                        </div>
                    </form>
                </template>
            </div>
        </div>

        <!-- MODAL: RESET KATA SANDI -->
        <div x-show="resetModalOpen" x-cloak role="dialog" aria-modal="true" class="fixed inset-0 z-[95] flex items-center justify-center bg-[#111827]/50 p-3 backdrop-blur-xs">
            <div @click.outside="resetModalOpen = false" class="w-full max-w-md rounded-2xl bg-white p-5 shadow-2xl">
                <template x-if="activeUser">
                    <form :action="activeUser.reset_url" method="POST" class="space-y-4">
                        @csrf
                        <div class="flex items-center justify-between border-b border-black/[0.06] pb-3">
                            <div>
                                <h2 class="text-[0.98rem] font-extrabold text-[#111827]">Reset Kata Sandi</h2>
                                <p class="text-[0.74rem] text-[#6B7280]" x-text="activeUser.name + ' (' + activeUser.email + ')'"></p>
                            </div>
                            <button type="button" @click="resetModalOpen = false" class="flex h-8 w-8 items-center justify-center rounded-full bg-[#F3F4F6] text-[#4B5563]">&times;</button>
                        </div>
                        <div>
                            <label class="block text-[0.74rem] font-bold text-[#374151]">Kata Sandi Baru (Min. 8 karakter)</label>
                            <input type="password" name="new_password" required minlength="8" placeholder="Masukkan sandi baru..." class="mt-1.5 w-full rounded-xl border border-black/15 px-3.5 py-2 text-[16px] sm:text-[0.84rem]">
                        </div>
                        <div class="flex justify-end gap-2 pt-1">
                            <button type="button" @click="resetModalOpen = false" class="rounded-xl border border-black/12 px-4 py-2 text-[0.8rem] font-bold text-[#4B5563]">Batal</button>
                            <button type="submit" class="btn-gov px-5 py-2 text-[0.8rem] font-bold">Simpan Sandi Baru</button>
                        </div>
                    </form>
                </template>
            </div>
        </div>

        <!-- MODAL: + TAMBAH AKUN STAFF -->
        <div x-show="addModalOpen" x-cloak role="dialog" aria-modal="true" class="fixed inset-0 z-[95] flex items-center justify-center bg-[#111827]/50 p-3 backdrop-blur-xs">
            <div @click.outside="addModalOpen = false" class="w-full max-w-md rounded-2xl bg-white p-5 shadow-2xl">
                <div class="mb-4 flex items-center justify-between border-b border-black/[0.06] pb-3">
                    <div>
                        <h2 class="text-[0.98rem] font-extrabold text-[#111827]">Tambah Akun Staff Baru</h2>
                        <p class="text-[0.72rem] text-[#6B7280]">Buat akun CS, Instansi (Polisi/Pemda/Imigrasi/Ombudsman), atau Admin.</p>
                    </div>
                    <button type="button" @click="addModalOpen = false" class="flex h-8 w-8 items-center justify-center rounded-full bg-[#F3F4F6] text-[#4B5563]">&times;</button>
                </div>

                <form action="{{ route('admin.user.store') }}" method="POST" class="space-y-3.5">
                    @csrf
                    <div>
                        <label class="block text-[0.74rem] font-bold text-[#374151]">Nama Lengkap</label>
                        <input type="text" name="name" required placeholder="Mis. Ahmad Fauzi (Imigrasi)" class="mt-1 w-full rounded-xl border border-black/15 px-3.5 py-2 text-[16px] sm:text-[0.84rem]">
                    </div>
                    <div>
                        <label class="block text-[0.74rem] font-bold text-[#374151]">Email</label>
                        <input type="email" name="email" required placeholder="imigrasi@sakpintu.id" class="mt-1 w-full rounded-xl border border-black/15 px-3.5 py-2 text-[16px] sm:text-[0.84rem]">
                    </div>
                    <div>
                        <label class="block text-[0.74rem] font-bold text-[#374151]">Kata Sandi (Min. 8 karakter)</label>
                        <input type="password" name="password" required minlength="8" placeholder="••••••••" class="mt-1 w-full rounded-xl border border-black/15 px-3.5 py-2 text-[16px] sm:text-[0.84rem]">
                    </div>
                    <div>
                        <label class="block text-[0.74rem] font-bold text-[#374151]">Role Akses</label>
                        <select name="role" x-model="addRole" class="admin-select mt-1 w-full rounded-xl border border-black/15 bg-white px-3.5 py-2.5 text-[16px] font-semibold sm:text-[0.84rem]">
                            @foreach (\App\Enums\UserRole::cases() as $roleCase)
                                <option value="{{ $roleCase->value }}">{{ $roleCase->label() }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div x-show="addRole === 'agency'" x-cloak>
                        <label class="block text-[0.74rem] font-bold text-[#374151]">Instansi Terkait</label>
                        <select name="agency_type" class="admin-select mt-1 w-full rounded-xl border border-black/15 bg-white px-3.5 py-2.5 text-[16px] font-semibold sm:text-[0.84rem]">
                            <option value="polisi">Kepolisian / Propam</option>
                            <option value="pemda">Pemda / Disdukcapil</option>
                            <option value="imigrasi">Ditjen Imigrasi</option>
                            <option value="ombudsman">Ombudsman RI</option>
                        </select>
                    </div>
                    <div class="flex justify-end gap-2 pt-2">
                        <button type="button" @click="addModalOpen = false" class="rounded-xl border border-black/12 px-4 py-2 text-[0.8rem] font-bold text-[#4B5563]">Batal</button>
                        <button type="submit" class="btn-gov px-5 py-2 text-[0.8rem] font-bold">Buat Akun</button>
                    </div>
                </form>
            </div>
        </div>
    </section>
@endsection
