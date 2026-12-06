@extends('layouts.app')

@section('title', 'Masuk Portal Warga & Admin — SAKPINTU')

@section('content')
    @php
        $initialMode = old('auth_mode', request()->query('mode', 'login'));
        if (! in_array($initialMode, ['login', 'register'], true)) {
            $initialMode = 'login';
        }
        $openGoogleModalInitially = request()->boolean('google_modal') || $errors->has('google_name') || $errors->has('google_email');
        $googleOAuthReady = (bool) ($googleOAuthConfigured ?? false);
        $demoAllowed = app()->isLocal() || config('app.debug') || filter_var(env('SAKPINTU_DEMO_LOGIN', false), FILTER_VALIDATE_BOOLEAN);
    @endphp

    <div class="mx-auto max-w-lg px-4 py-4 sm:py-12">
        <div
            x-data="{
                mode: '{{ $initialMode }}',
                googleModalOpen: {{ $openGoogleModalInitially ? 'true' : 'false' }},
                customGoogleName: @js(old('google_name', '')),
                customGoogleEmail: @js(old('google_email', '')),
            }"
            @keydown.escape.window="googleModalOpen = false"
            class="rounded-2xl border border-black/[0.08] bg-white p-4.5 shadow-sm sm:rounded-3xl sm:p-8"
        >
            <div class="text-center">
                <x-bento-icon name="user" size="lg" animate="float" class="mx-auto" />
                <h1 class="mt-2.5 text-[1.25rem] font-bold tracking-[-0.02em] text-[#111827] sm:mt-3 sm:text-[1.35rem]">Masuk ke SAKPINTU</h1>
                <p class="mt-1 text-[0.78rem] text-[#6B7280] sm:text-[0.82rem]">
                    Masuk atau daftar akun warga menggunakan Google maupun email &amp; kata sandi.
                </p>
            </div>

            <!-- Primary Google Sign-In / Sign-Up CTA -->
            <div class="mt-4 sm:mt-5">
                @if ($googleOAuthReady)
                    <a
                        href="{{ route('auth.google.redirect') }}"
                        class="flex w-full items-center justify-center gap-2.5 rounded-xl border border-black/15 bg-white px-4 py-2.5 text-[0.84rem] font-semibold text-[#111827] shadow-2xs transition-colors hover:border-[#111827] hover:bg-[#F8FAFC]"
                    >
                        <svg class="h-4.5 w-4.5 shrink-0" viewBox="0 0 24 24" aria-hidden="true">
                            <path fill="#4285F4" d="M23.49 12.27c0-.79-.07-1.54-.19-2.27H12v4.51h6.47a5.53 5.53 0 0 1-2.4 3.63v3.02h3.88c2.27-2.09 3.54-5.17 3.54-8.89Z"/>
                            <path fill="#34A853" d="M12 24c3.24 0 5.95-1.08 7.93-2.91l-3.88-3.02c-1.08.72-2.45 1.16-4.05 1.16-3.12 0-5.77-2.11-6.72-4.96H1.29v3.11A12 12 0 0 0 12 24Z"/>
                            <path fill="#FBBC05" d="M5.28 14.27A7.12 7.12 0 0 1 4.91 12c0-.79.14-1.56.37-2.27V6.62H1.29A12 12 0 0 0 0 12c0 1.94.46 3.77 1.29 5.38l3.99-3.11Z"/>
                            <path fill="#EA4335" d="M12 4.77c1.76 0 3.34.61 4.58 1.8l3.44-3.44C17.95 1.19 15.24 0 12 0A12 12 0 0 0 1.29 6.62l3.99 3.11c.95-2.85 3.6-4.96 6.72-4.96Z"/>
                        </svg>
                        <span>Masuk / Daftar dengan Google</span>
                    </a>
                @else
                    <button
                        type="button"
                        @click="googleModalOpen = true"
                        class="flex w-full items-center justify-center gap-2.5 rounded-xl border border-black/15 bg-white px-4 py-2.5 text-[0.84rem] font-semibold text-[#111827] shadow-2xs transition-colors hover:border-[#111827] hover:bg-[#F8FAFC]"
                    >
                        <svg class="h-4.5 w-4.5 shrink-0" viewBox="0 0 24 24" aria-hidden="true">
                            <path fill="#4285F4" d="M23.49 12.27c0-.79-.07-1.54-.19-2.27H12v4.51h6.47a5.53 5.53 0 0 1-2.4 3.63v3.02h3.88c2.27-2.09 3.54-5.17 3.54-8.89Z"/>
                            <path fill="#34A853" d="M12 24c3.24 0 5.95-1.08 7.93-2.91l-3.88-3.02c-1.08.72-2.45 1.16-4.05 1.16-3.12 0-5.77-2.11-6.72-4.96H1.29v3.11A12 12 0 0 0 12 24Z"/>
                            <path fill="#FBBC05" d="M5.28 14.27A7.12 7.12 0 0 1 4.91 12c0-.79.14-1.56.37-2.27V6.62H1.29A12 12 0 0 0 0 12c0 1.94.46 3.77 1.29 5.38l3.99-3.11Z"/>
                            <path fill="#EA4335" d="M12 4.77c1.76 0 3.34.61 4.58 1.8l3.44-3.44C17.95 1.19 15.24 0 12 0A12 12 0 0 0 1.29 6.62l3.99 3.11c.95-2.85 3.6-4.96 6.72-4.96Z"/>
                        </svg>
                        <span>Masuk / Daftar dengan Google</span>
                    </button>
                @endif
            </div>

            <div class="my-4 flex items-center gap-3 text-[0.72rem] text-[#94A3B8]">
                <span class="h-px flex-1 bg-black/10"></span>
                <span>atau dengan email &amp; kata sandi</span>
                <span class="h-px flex-1 bg-black/10"></span>
            </div>

            <!-- Login / Register Tab Switcher -->
            <div class="mb-3 grid grid-cols-2 gap-1 rounded-xl bg-[#F3F2F1] p-1 sm:mb-4">
                <button type="button" @click="mode = 'login'" :class="mode === 'login' ? 'bg-white text-[#111827] font-bold shadow-2xs' : 'text-[#6B7280]'" class="rounded-lg py-1.5 text-[0.8rem]">Masuk</button>
                <button type="button" @click="mode = 'register'" :class="mode === 'register' ? 'bg-white text-[#111827] font-bold shadow-2xs' : 'text-[#6B7280]'" class="rounded-lg py-1.5 text-[0.8rem]">Daftar Warga</button>
            </div>

            @if ($errors->any())
                <div class="mb-3 rounded-xl border border-red-200 bg-red-50 px-3.5 py-2 text-[0.78rem] text-red-800">
                    {{ $errors->first() }}
                </div>
            @endif

            <!-- Standard Email & Password Login Form -->
            <form x-show="mode === 'login'" data-ai-guide="auth-email-form" action="{{ route('login.submit') }}" method="POST" class="space-y-2.5 sm:space-y-3.5">
                @csrf
                <input type="hidden" name="auth_mode" value="login">
                <div>
                    <label class="block text-[0.76rem] font-semibold text-[#111827]">Email</label>
                    <input type="email" name="email" value="{{ old('auth_mode', 'login') === 'login' ? old('email') : '' }}" required autocomplete="email" placeholder="nama@email.com" class="mt-1 w-full rounded-xl border border-black/15 px-3.5 py-2 text-[16px] focus:border-[#00703C] focus:outline-none sm:py-2.5 sm:text-[0.875rem]">
                </div>
                <div>
                    <label class="block text-[0.76rem] font-semibold text-[#111827]">Kata Sandi</label>
                    <input type="password" name="password" required autocomplete="current-password" placeholder="••••••••" class="mt-1 w-full rounded-xl border border-black/15 px-3.5 py-2 text-[16px] focus:border-[#00703C] focus:outline-none sm:py-2.5 sm:text-[0.875rem]">
                </div>
                <button type="submit" class="w-full rounded-xl bg-[#111827] py-2.5 text-[0.875rem] font-semibold text-white transition-colors hover:bg-black/85">
                    Masuk Sekarang
                </button>
            </form>

            <!-- New Citizen Registration Form -->
            <form x-show="mode === 'register'" x-cloak action="{{ route('register.submit') }}" method="POST" class="space-y-2.5 sm:space-y-3.5">
                @csrf
                <input type="hidden" name="auth_mode" value="register">
                <div>
                    <label class="block text-[0.76rem] font-semibold text-[#111827]">Nama Lengkap</label>
                    <input type="text" name="name" value="{{ old('name') }}" required minlength="2" maxlength="80" autocomplete="name" placeholder="Nama lengkap Anda" class="mt-1 w-full rounded-xl border border-black/15 px-3.5 py-2 text-[16px] focus:border-[#00703C] focus:outline-none sm:py-2.5 sm:text-[0.875rem]">
                </div>
                <div>
                    <label class="block text-[0.76rem] font-semibold text-[#111827]">Email</label>
                    <input type="email" name="email" value="{{ old('auth_mode') === 'register' ? old('email') : '' }}" required maxlength="120" autocomplete="email" placeholder="nama@email.com" class="mt-1 w-full rounded-xl border border-black/15 px-3.5 py-2 text-[16px] focus:border-[#00703C] focus:outline-none sm:py-2.5 sm:text-[0.875rem]">
                </div>
                <div>
                    <label class="block text-[0.76rem] font-semibold text-[#111827]">Kata Sandi (min. 6 karakter)</label>
                    <input type="password" name="password" required minlength="6" autocomplete="new-password" placeholder="••••••••" class="mt-1 w-full rounded-xl border border-black/15 px-3.5 py-2 text-[16px] focus:border-[#00703C] focus:outline-none sm:py-2.5 sm:text-[0.875rem]">
                </div>
                <button type="submit" class="w-full rounded-xl bg-[#00703C] py-2.5 text-[0.875rem] font-semibold text-white transition-colors hover:bg-[#005A30]">
                    Buat Akun Warga
                </button>
            </form>

            @if ($demoAllowed)
                <!-- Compact Agency Quick Demo Box (Bottom of Card — Clearly Separated from Citizen Auth) -->
                <div class="mt-6 rounded-2xl border border-dashed border-black/15 bg-[#F8FAFC] p-3.5">
                    <p class="text-center text-[0.7rem] font-bold tracking-[0.03em] text-[#6B7280] uppercase">
                        Mode Demo Cepat Instansi (Khusus Pengujian / Juri)
                    </p>
                    <div class="mt-2.5 grid grid-cols-2 gap-1.5">
                        <form action="{{ route('login.demo') }}" method="POST">
                            @csrf
                            <input type="hidden" name="role" value="cs">
                            <button type="submit" class="w-full rounded-lg border border-black/10 bg-white px-2.5 py-1.5 text-[0.72rem] font-semibold text-[#111827] transition-colors hover:border-[#00703C] hover:bg-[#E6F4EC] hover:text-[#005A30]">
                                CS / Moderator
                            </button>
                        </form>
                        <form action="{{ route('login.demo') }}" method="POST">
                            @csrf
                            <input type="hidden" name="role" value="polisi">
                            <button type="submit" class="w-full rounded-lg border border-black/10 bg-white px-2.5 py-1.5 text-[0.72rem] font-semibold text-[#111827] transition-colors hover:border-[#00703C] hover:bg-[#E6F4EC] hover:text-[#005A30]">
                                Polisi / Propam
                            </button>
                        </form>
                        <form action="{{ route('login.demo') }}" method="POST">
                            @csrf
                            <input type="hidden" name="role" value="pemda">
                            <button type="submit" class="w-full rounded-lg border border-black/10 bg-white px-2.5 py-1.5 text-[0.72rem] font-semibold text-[#111827] transition-colors hover:border-[#00703C] hover:bg-[#E6F4EC] hover:text-[#005A30]">
                                Pemda / Dukcapil
                            </button>
                        </form>
                        <form action="{{ route('login.demo') }}" method="POST">
                            @csrf
                            <input type="hidden" name="role" value="super_admin">
                            <button type="submit" class="w-full rounded-lg bg-[#111827] px-2.5 py-1.5 text-[0.72rem] font-semibold text-white transition-colors hover:bg-black/85">
                                Super Admin
                            </button>
                        </form>
                    </div>
                </div>
            @endif

            <!-- Clean Local Google OAuth Simulation Modal (No Hardcoded Dummy Accounts) -->
            <div
                x-show="googleModalOpen"
                x-cloak
                x-transition.opacity.duration.150ms
                @click.self="googleModalOpen = false"
                class="fixed inset-0 z-[70] flex items-center justify-center bg-black/50 p-4 backdrop-blur-xs"
            >
                <div class="w-full max-w-md overflow-hidden rounded-3xl border border-black/10 bg-white p-5 shadow-2xl sm:p-6">
                    <div class="flex items-start justify-between gap-3">
                        <div class="flex items-center gap-2.5">
                            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full border border-black/10 bg-white shadow-2xs">
                                <svg class="h-5 w-5" viewBox="0 0 24 24" aria-hidden="true">
                                    <path fill="#4285F4" d="M23.49 12.27c0-.79-.07-1.54-.19-2.27H12v4.51h6.47a5.53 5.53 0 0 1-2.4 3.63v3.02h3.88c2.27-2.09 3.54-5.17 3.54-8.89Z"/>
                                    <path fill="#34A853" d="M12 24c3.24 0 5.95-1.08 7.93-2.91l-3.88-3.02c-1.08.72-2.45 1.16-4.05 1.16-3.12 0-5.77-2.11-6.72-4.96H1.29v3.11A12 12 0 0 0 12 24Z"/>
                                    <path fill="#FBBC05" d="M5.28 14.27A7.12 7.12 0 0 1 4.91 12c0-.79.14-1.56.37-2.27V6.62H1.29A12 12 0 0 0 0 12c0 1.94.46 3.77 1.29 5.38l3.99-3.11Z"/>
                                    <path fill="#EA4335" d="M12 4.77c1.76 0 3.34.61 4.58 1.8l3.44-3.44C17.95 1.19 15.24 0 12 0A12 12 0 0 0 1.29 6.62l3.99 3.11c.95-2.85 3.6-4.96 6.72-4.96Z"/>
                                </svg>
                            </span>
                            <div>
                                <h2 class="text-[0.98rem] font-bold text-[#111827]">Masuk dengan Google</h2>
                                <p class="text-[0.72rem] text-[#6B7280]">Simulasi Google OAuth Lokal — tersimpan ke SQLite</p>
                            </div>
                        </div>
                        <button
                            type="button"
                            @click="googleModalOpen = false"
                            aria-label="Tutup modal Google"
                            class="inline-flex h-8 w-8 items-center justify-center rounded-full bg-[#F3F2F1] text-[#111827] hover:bg-black/10"
                        >
                            <i data-lucide="x" class="h-4 w-4"></i>
                        </button>
                    </div>

                    <form action="{{ route('auth.google.demo') }}" method="POST" class="mt-4 space-y-3">
                        @csrf
                        <input type="hidden" name="redirect" value="{{ request()->query('redirect', route('portal.warga')) }}">
                        <div>
                            <label class="block text-[0.76rem] font-semibold text-[#111827]">Nama Lengkap</label>
                            <input
                                type="text"
                                name="google_name"
                                x-model="customGoogleName"
                                required
                                minlength="2"
                                maxlength="80"
                                autocomplete="name"
                                placeholder="Masukkan nama lengkap Anda"
                                class="mt-1 w-full rounded-xl border border-black/15 px-3.5 py-2 text-[16px] focus:border-[#00703C] focus:outline-none sm:text-[0.85rem]"
                            >
                        </div>
                        <div>
                            <label class="block text-[0.76rem] font-semibold text-[#111827]">Email Google</label>
                            <input
                                type="email"
                                name="google_email"
                                x-model="customGoogleEmail"
                                required
                                maxlength="120"
                                autocomplete="email"
                                placeholder="nama@gmail.com"
                                class="mt-1 w-full rounded-xl border border-black/15 px-3.5 py-2 text-[16px] focus:border-[#00703C] focus:outline-none sm:text-[0.85rem]"
                            >
                        </div>
                        <button type="submit" class="w-full rounded-xl bg-[#00703C] py-2.5 text-[0.85rem] font-semibold text-white transition-colors hover:bg-[#005A30]">
                            Lanjutkan dengan Google
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
