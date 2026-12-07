<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Daftar Akun Warga — SAKPINTU</title>
    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 32 32'%3E%3Ccircle cx='16' cy='16' r='15' fill='%230B0C0C'/%3E%3Cpath d='M10 22V13a6 6 0 0 1 12 0v9' fill='none' stroke='%23FFFFFF' stroke-width='2.4' stroke-linecap='round'/%3E%3Ccircle cx='16' cy='15' r='2.5' fill='%2300703C'/%3E%3C/svg%3E">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500;600&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-dvh bg-[#FAFAF7] text-[#17191A] antialiased selection:bg-[#FFDD00] selection:text-[#17191A]">
    @php
        $openGoogleModalInitially = request()->boolean('google_modal') || $errors->has('google_name') || $errors->has('google_email');
        $googleOAuthReady = (bool) ($googleOAuthConfigured ?? false);
    @endphp

    <div
        x-data="{
            showPassword: false,
            googleModalOpen: {{ $openGoogleModalInitially ? 'true' : 'false' }},
            customGoogleName: @js(old('google_name', '')),
            customGoogleEmail: @js(old('google_email', '')),
        }"
        @keydown.escape.window="googleModalOpen = false"
        class="flex min-h-dvh w-full"
    >
        <!-- Left Column: Sellora-Style Product Showcase Panel -->
        @include('pages.partials.auth-showcase-panel', ['authVariant' => 'register'])

        <!-- Right Column: Clean Sellora-Style Registration Form -->
        <div class="flex w-full flex-col justify-between px-6 py-8 sm:px-10 lg:w-1/2 lg:px-14 xl:px-20">
            <!-- Top Brand Bar -->
            <div class="flex items-center justify-between">
                <a href="{{ route('home') }}" class="flex items-center gap-2.5">
                    <span class="flex h-8 w-8 items-center justify-center rounded-full border-[1.5px] border-[#17191A] bg-white text-[#17191A]">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M6 20V11a6 6 0 0 1 12 0v9" />
                            <circle cx="12" cy="13.5" r="2.2" fill="#17191A" stroke="none" />
                        </svg>
                    </span>
                    <span class="text-[0.9375rem] font-semibold tracking-[0.02em] text-[#17191A]">SAKPINTU</span>
                </a>

                <a href="{{ route('home') }}" class="inline-flex items-center gap-1.5 text-[0.8125rem] font-medium text-[#4F5659] transition-colors hover:text-[#17191A]">
                    <i data-lucide="arrow-left" class="h-3.5 w-3.5"></i>
                    Beranda
                </a>
            </div>

            <!-- Centered Form Area -->
            <main class="mx-auto my-10 w-full max-w-[420px]">
                <div>
                    <h1 class="text-[1.75rem] leading-[1.15] font-semibold tracking-[-0.025em] text-[#17191A] sm:text-[2rem]">
                        Buat akun warga
                    </h1>
                    <p class="mt-2 text-[0.9375rem] leading-relaxed text-[#4F5659]">
                        Daftar gratis untuk melacak tiket laporan pungli, menyimpan persiapan berkas, dan menggunakan navigasi GPS live.
                    </p>
                </div>

                @if ($errors->any())
                    <div class="mt-6 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-[0.8125rem] text-red-800">
                        {{ $errors->first() }}
                    </div>
                @endif

                <!-- Registration Form -->
                <form action="{{ route('register.submit') }}" method="POST" class="mt-7 space-y-4">
                    @csrf
                    <input type="hidden" name="auth_mode" value="register">

                    <div>
                        <label for="register-name" class="block text-[0.8125rem] font-medium text-[#17191A]">Nama lengkap</label>
                        <input
                            id="register-name"
                            type="text"
                            name="name"
                            value="{{ old('name') }}"
                            required
                            minlength="2"
                            maxlength="80"
                            autocomplete="name"
                            placeholder="Nama lengkap Anda"
                            class="mt-1.5 min-h-[46px] w-full rounded-xl border border-[#17191A]/15 bg-white px-4 py-2.5 text-[16px] text-[#17191A] placeholder:text-[#6E767A] transition-colors focus:border-[#00703C] focus:outline-none sm:text-[0.9375rem]"
                        >
                    </div>

                    <div>
                        <label for="register-email" class="block text-[0.8125rem] font-medium text-[#17191A]">Email</label>
                        <input
                            id="register-email"
                            type="email"
                            name="email"
                            value="{{ old('email') }}"
                            required
                            maxlength="120"
                            autocomplete="email"
                            placeholder="nama@email.com"
                            class="mt-1.5 min-h-[46px] w-full rounded-xl border border-[#17191A]/15 bg-white px-4 py-2.5 text-[16px] text-[#17191A] placeholder:text-[#6E767A] transition-colors focus:border-[#00703C] focus:outline-none sm:text-[0.9375rem]"
                        >
                    </div>

                    <div>
                        <label for="register-password" class="block text-[0.8125rem] font-medium text-[#17191A]">Kata sandi</label>
                        <div class="relative mt-1.5">
                            <input
                                id="register-password"
                                :type="showPassword ? 'text' : 'password'"
                                name="password"
                                required
                                minlength="6"
                                autocomplete="new-password"
                                placeholder="Minimal 6 karakter"
                                class="min-h-[46px] w-full rounded-xl border border-[#17191A]/15 bg-white py-2.5 pr-11 pl-4 text-[16px] text-[#17191A] placeholder:text-[#6E767A] transition-colors focus:border-[#00703C] focus:outline-none sm:text-[0.9375rem]"
                            >
                            <button
                                type="button"
                                @click="showPassword = !showPassword"
                                :aria-label="showPassword ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi'"
                                class="absolute top-1/2 right-3 -translate-y-1/2 rounded-lg p-1.5 text-[#6E767A] transition-colors hover:text-[#17191A]"
                            >
                                <i x-show="!showPassword" data-lucide="eye" class="h-4 w-4"></i>
                                <i x-show="showPassword" x-cloak data-lucide="eye-off" class="h-4 w-4"></i>
                            </button>
                        </div>
                    </div>

                    <button type="submit" class="btn-gov mt-2 min-h-[48px] w-full py-3 text-[0.9375rem]">
                        Buat Akun Warga
                    </button>
                </form>

                <!-- Divider -->
                <div class="my-6 flex items-center gap-3 text-[0.75rem] text-[#6E767A]">
                    <span class="h-px flex-1 bg-[#17191A]/10"></span>
                    <span>atau daftar cepat dengan</span>
                    <span class="h-px flex-1 bg-[#17191A]/10"></span>
                </div>

                <!-- Google OAuth CTA -->
                @if ($googleOAuthReady)
                    <a
                        href="{{ route('auth.google.redirect') }}"
                        class="flex min-h-[46px] w-full items-center justify-center gap-2.5 rounded-xl border border-[#17191A]/15 bg-white px-4 py-2.5 text-[0.875rem] font-medium text-[#17191A] transition-colors hover:border-[#17191A]/30 hover:bg-[#F2F1EC]"
                    >
                        <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" aria-hidden="true">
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
                        class="flex min-h-[46px] w-full items-center justify-center gap-2.5 rounded-xl border border-[#17191A]/15 bg-white px-4 py-2.5 text-[0.875rem] font-medium text-[#17191A] transition-colors hover:border-[#17191A]/30 hover:bg-[#F2F1EC]"
                    >
                        <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" aria-hidden="true">
                            <path fill="#4285F4" d="M23.49 12.27c0-.79-.07-1.54-.19-2.27H12v4.51h6.47a5.53 5.53 0 0 1-2.4 3.63v3.02h3.88c2.27-2.09 3.54-5.17 3.54-8.89Z"/>
                            <path fill="#34A853" d="M12 24c3.24 0 5.95-1.08 7.93-2.91l-3.88-3.02c-1.08.72-2.45 1.16-4.05 1.16-3.12 0-5.77-2.11-6.72-4.96H1.29v3.11A12 12 0 0 0 12 24Z"/>
                            <path fill="#FBBC05" d="M5.28 14.27A7.12 7.12 0 0 1 4.91 12c0-.79.14-1.56.37-2.27V6.62H1.29A12 12 0 0 0 0 12c0 1.94.46 3.77 1.29 5.38l3.99-3.11Z"/>
                            <path fill="#EA4335" d="M12 4.77c1.76 0 3.34.61 4.58 1.8l3.44-3.44C17.95 1.19 15.24 0 12 0A12 12 0 0 0 1.29 6.62l3.99 3.11c.95-2.85 3.6-4.96 6.72-4.96Z"/>
                        </svg>
                        <span>Masuk / Daftar dengan Google</span>
                    </button>
                @endif

                <!-- Link to Dedicated Login Page -->
                <p class="mt-6 text-center text-[0.875rem] text-[#4F5659]">
                    Sudah punya akun?
                    <a href="{{ route('login') }}" class="font-medium text-[#00703C] transition-colors hover:text-[#005A30] hover:underline underline-offset-4">
                        Masuk di sini
                    </a>
                </p>
            </main>

            <!-- Bottom Quiet Legal Line -->
            <div class="flex flex-wrap items-center justify-between gap-2 text-[0.75rem] text-[#6E767A]">
                <span>SAKPINTU · Kesiapan Layanan Publik</span>
                <span>Gratis · Tanpa Iklan</span>
            </div>
        </div>

        <!-- Local Google OAuth Simulation Modal -->
        @include('pages.partials.auth-google-modal')
    </div>
</body>
</html>
