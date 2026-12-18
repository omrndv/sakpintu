<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="noindex, nofollow">
    <title>Masuk - SAKPINTU</title>
    <link rel="icon" type="image/png" href="{{ asset('images/sakpintu/logo-sakpintu.png') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-dvh overflow-x-hidden bg-[#EDF7F2] text-[#111827] antialiased selection:bg-[#0E6245] selection:text-white">
    @php
        $openGoogleModalInitially = request()->boolean('google_modal') || $errors->has('google_name') || $errors->has('google_email');
        $googleOAuthReady = (bool) ($googleOAuthConfigured ?? false);
        $demoAllowed = (bool) config('sakpintu.demo_login', false);
        $demoStaffAllowed = \App\Services\DemoDataResetService::isDemoStaffMode();
    @endphp

    <div
        x-data="{
            showPassword: false,
            demoMenuOpen: false,
            isMobile: window.innerWidth < 1024,
            googleModalOpen: {{ $openGoogleModalInitially ? 'true' : 'false' }},
            customGoogleName: @js(old('google_name', '')),
            customGoogleEmail: @js(old('google_email', '')),
        }"
        @resize.window="isMobile = window.innerWidth < 1024"
        @keydown.escape.window="googleModalOpen = false; demoMenuOpen = false"
        x-effect="document.documentElement.classList.toggle('overflow-hidden', demoMenuOpen || googleModalOpen); document.body.classList.toggle('overflow-hidden', demoMenuOpen || googleModalOpen)"
        class="relative flex min-h-dvh w-full flex-col justify-between lg:flex-row lg:items-center lg:justify-center lg:p-6 xl:p-10"
        style="background: radial-gradient(circle at 12% 14%, #F6FCF9 0%, #EDF7F2 50%, #E1F2EA 100%);"
    >
        <!-- Main Split-Screen Card (Desktop) / Hero + White Sheet (Mobile) -->
        <div class="relative flex min-h-dvh w-full flex-col justify-between bg-white lg:grid lg:min-h-0 lg:max-w-[1160px] lg:grid-cols-[1.16fr_1fr] lg:overflow-hidden lg:rounded-3xl lg:border lg:border-[#0B5338]/10 lg:shadow-[0_28px_70px_-24px_rgba(11,83,56,0.18)]">

            <!-- ================================================================= -->
            <!-- LEFT COLUMN (Desktop) / COMPACT ~22% HEADER (Mobile)              -->
            <!-- ================================================================= -->
            <section
                aria-label="Informasi SAKPINTU"
                class="relative flex h-[23dvh] min-h-[148px] max-h-[196px] shrink-0 flex-col justify-between overflow-hidden bg-gradient-to-b from-[#E8F5EF] to-[#D8EFE4] px-5 pt-[max(1rem,env(safe-area-inset-top))] pb-8 sm:px-8 sm:pt-5 lg:h-auto lg:min-h-[670px] lg:max-h-none lg:bg-gradient-to-br lg:from-[#F7FCFA] lg:via-[#EBF7F1] lg:to-[#D9EFE4] lg:px-11 lg:pt-10 lg:pb-44"
            >
                <!-- Soft Decorative Mint Blobs & Curved Arc SVG -->
                <div class="pointer-events-none absolute inset-0 overflow-hidden" aria-hidden="true">
                    <div class="absolute -top-20 -right-20 h-72 w-72 rounded-full bg-[#BFE7D4]/45 blur-3xl"></div>
                    <div class="absolute bottom-24 -left-16 h-60 w-60 rounded-full bg-[#CBEAD9]/50 blur-2xl"></div>

                    <!-- Curved Architectural Arc Lines (Desktop & Mobile) -->
                    <svg class="absolute inset-0 h-full w-full" viewBox="0 0 600 680" fill="none" preserveAspectRatio="xMaxYMid slice">
                        <path
                            d="M 80 -30 C 310 35, 470 215, 490 480 C 495 545, 488 615, 470 690"
                            stroke="#0E6245"
                            stroke-opacity="0.14"
                            stroke-width="1.5"
                        />
                        <path
                            d="M 190 -40 C 385 65, 515 245, 535 510"
                            stroke="#0E6245"
                            stroke-opacity="0.09"
                            stroke-width="1.2"
                            stroke-dasharray="4 6"
                        />
                        <!-- Subtle connection dots -->
                        <circle cx="468" cy="145" r="3" fill="#0E6245" fill-opacity="0.22" />
                        <circle cx="515" cy="310" r="2.5" fill="#0E6245" fill-opacity="0.2" />
                    </svg>

                    <!-- 3 Floating Circular Icon Badges along the Arc (Desktop) -->
                    <div class="hidden lg:block">
                        <!-- Badge 1: Gedung Instansi -->
                        <div class="animate-float-slow absolute top-[14%] right-[17%] flex h-12 w-12 items-center justify-center rounded-full border border-[#0E6245]/10 bg-white/95 text-[#0E6245] shadow-[0_10px_24px_-8px_rgba(11,83,56,0.22)]">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <line x1="3" x2="21" y1="22" y2="22" />
                                <line x1="6" x2="6" y1="18" y2="11" />
                                <line x1="10" x2="10" y1="18" y2="11" />
                                <line x1="14" x2="14" y1="18" y2="11" />
                                <line x1="18" x2="18" y1="18" y2="11" />
                                <polygon points="12 2 20 7 4 7" />
                            </svg>
                        </div>

                        <!-- Badge 2: Komunitas / Warga -->
                        <div class="animate-float-delayed absolute top-[35%] right-[8%] flex h-12 w-12 items-center justify-center rounded-full border border-[#0E6245]/10 bg-white/95 text-[#0E6245] shadow-[0_10px_24px_-8px_rgba(11,83,56,0.22)]">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2" />
                                <circle cx="9" cy="7" r="3" />
                                <path d="M22 21v-2a4 4 0 0 0-3-3.87" />
                                <path d="M16 3.13a3 3 0 0 1 0 5.74" />
                            </svg>
                        </div>

                        <!-- Badge 3: Pengaturan / Layanan -->
                        <div class="animate-float-slow absolute top-[55%] right-[10%] flex h-11 w-11 items-center justify-center rounded-full border border-[#0E6245]/10 bg-white/95 text-[#0E6245] shadow-[0_10px_24px_-8px_rgba(11,83,56,0.22)]">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="12" r="3" />
                                <path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 1 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 1 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 1 1-2.83-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 1 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 1 1 2.83-2.83l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 1 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 1 1 2.83 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9c.26.604.852.997 1.51 1H21a2 2 0 1 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1Z" />
                            </svg>
                        </div>
                    </div>

                    <!-- Subtle Floating Badges (Mobile: Building + Citizens) -->
                    <div class="lg:hidden">
                        <div class="absolute top-4 right-14 flex h-8 w-8 items-center justify-center rounded-full border border-[#0E6245]/12 bg-white/75 text-[#0E6245]/80 shadow-2xs backdrop-blur-[2px]">
                            <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <line x1="3" x2="21" y1="22" y2="22" />
                                <line x1="6" x2="6" y1="18" y2="11" />
                                <line x1="10" x2="10" y1="18" y2="11" />
                                <line x1="14" x2="14" y1="18" y2="11" />
                                <line x1="18" x2="18" y1="18" y2="11" />
                                <polygon points="12 2 20 7 4 7" />
                            </svg>
                        </div>
                        <div class="absolute top-14 right-4 flex h-8 w-8 items-center justify-center rounded-full border border-[#0E6245]/12 bg-white/75 text-[#0E6245]/80 shadow-2xs backdrop-blur-[2px]">
                            <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2" />
                                <circle cx="9" cy="7" r="3" />
                                <path d="M22 21v-2a4 4 0 0 0-3-3.87" />
                            </svg>
                        </div>
                    </div>
                </div>

                <!-- Foreground Content -->
                <div class="relative z-10 max-w-[420px]">
                    <!-- Logo SAKPINTU Resmi -->
                    <a href="{{ route('home') }}" class="inline-flex items-center gap-2.5 lg:gap-3 group">
                        <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-white/90 p-1 shadow-xs ring-1 ring-[#0E6245]/10 lg:h-11 lg:w-11 lg:p-1.5">
                            <img
                                src="{{ asset('images/sakpintu/logo-sakpintu.png') }}"
                                alt="Logo SAKPINTU"
                                class="h-full w-full object-contain transition-transform duration-150 group-hover:scale-105"
                            >
                        </span>
                        <span class="flex flex-col leading-none">
                            <span class="text-[1.125rem] font-extrabold tracking-[0.03em] text-[#0F172A] lg:text-[1.25rem]">SAKPINTU</span>
                            <span class="mt-0.5 text-[0.58rem] font-bold tracking-[0.08em] text-[#374151] uppercase lg:mt-1 lg:text-[0.62rem] lg:tracking-[0.09em]">SATU PINTU KESIAPAN LAYANAN PUBLIK</span>
                        </span>
                    </a>

                    <!-- Mobile Compact Tagline -->
                    <p class="mt-3 max-w-[270px] text-[0.9rem] leading-[1.35] font-bold tracking-[-0.01em] text-[#0B5338] sm:max-w-[320px] sm:text-[0.95rem] lg:hidden">
                        Urus Layanan Publik, Lebih Mudah, Lebih Pasti!
                    </p>

                    <!-- Desktop Main Layered Headline (Tagline Resmi SAKPINTU) -->
                    <h1 class="mt-10 hidden text-[2.35rem] leading-[1.16] font-extrabold tracking-[-0.025em] text-[#0F172A] lg:block">
                        Urus Layanan Publik,<br>
                        Lebih Mudah,
                        <span class="mt-1 block text-[#0E6245]">
                            Lebih Pasti!
                        </span>
                    </h1>

                    <!-- Short Emerald Accent Divider (Desktop) -->
                    <div class="mt-5 hidden h-[3px] w-11 rounded-full bg-[#0E6245]/75 lg:block"></div>

                    <!-- Sub-description (Desktop) -->
                    <p class="mt-4 hidden max-w-[370px] text-[0.9375rem] leading-[1.6] text-[#374151] lg:block">
                        Satu pintu kesiapan layanan publik Indonesia — cek urutan syarat antar-instansi, tarif resmi negara, indeks bebas pungli per loket, dan laporan resmi.
                    </p>

                    <!-- 3 Horizontal Feature Highlights (Desktop) -->
                    <div class="mt-7 hidden grid-cols-3 gap-4 lg:grid">
                        <div class="flex flex-col items-center gap-2 text-center lg:flex-row lg:items-start lg:text-left">
                            <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full border border-[#0E6245]/25 bg-white/80 text-[#0E6245]">
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <circle cx="12" cy="12" r="10"/>
                                    <path d="M12 16v-4"/>
                                    <path d="M12 8h.01"/>
                                </svg>
                            </span>
                            <span class="text-[0.72rem] leading-[1.3] font-semibold text-[#1F2937] sm:text-[0.76rem]">
                                Informasi dalam satu pintu
                            </span>
                        </div>

                        <div class="flex flex-col items-center gap-2 text-center lg:flex-row lg:items-start lg:text-left">
                            <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full border border-[#0E6245]/25 bg-white/80 text-[#0E6245]">
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                                    <polyline points="14 2 14 8 20 8"/>
                                    <line x1="16" y1="13" x2="8" y2="13"/>
                                    <line x1="16" y1="17" x2="8" y2="17"/>
                                </svg>
                            </span>
                            <span class="text-[0.72rem] leading-[1.3] font-semibold text-[#1F2937] sm:text-[0.76rem]">
                                Panduan prosedur yang jelas
                            </span>
                        </div>

                        <div class="flex flex-col items-center gap-2 text-center lg:flex-row lg:items-start lg:text-left">
                            <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full border border-[#0E6245]/25 bg-white/80 text-[#0E6245]">
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
                                    <path d="m9 12 2 2 4-4"/>
                                </svg>
                            </span>
                            <span class="text-[0.72rem] leading-[1.3] font-semibold text-[#1F2937] sm:text-[0.76rem]">
                                Transparansi layanan publik
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Government Building Photo at Bottom with Soft Emerald Mint Duotone & Fade -->
                <div class="pointer-events-none absolute inset-x-0 bottom-0 h-24 overflow-hidden lg:h-48" aria-hidden="true">
                    <img
                        src="{{ asset('images/offices/mpp.jpg') }}"
                        alt=""
                        class="h-full w-full object-cover object-center opacity-35 mix-blend-multiply grayscale contrast-110 lg:opacity-55"
                    >
                    <!-- Soft emerald atmospheric tint -->
                    <div class="absolute inset-0 bg-[#0E6245]/20 mix-blend-color"></div>
                    <!-- Smooth top-to-bottom fade into panel background -->
                    <div class="absolute inset-0 bg-gradient-to-b from-[#DFF1E8] via-[#DFF1E8]/85 to-[#0B5338]/20 lg:from-[#E5F4EC] lg:via-[#E5F4EC]/55 lg:to-[#0B5338]/25"></div>
                </div>
            </section>

            <!-- ================================================================= -->
            <!-- RIGHT COLUMN (Desktop) / ~78% WHITE SHEET (Mobile, No-Scroll)     -->
            <!-- ================================================================= -->
            <main
                class="relative z-20 -mt-5 flex min-h-0 flex-1 flex-col justify-between rounded-t-[28px] bg-white px-5 pt-3.5 pb-[max(0.85rem,env(safe-area-inset-bottom))] shadow-[0_-12px_32px_-10px_rgba(11,83,56,0.12)] sm:px-8 sm:pt-5 sm:pb-5 lg:mt-0 lg:flex-none lg:rounded-none lg:px-10 lg:py-8 lg:shadow-none xl:px-12"
            >

                <!-- Top-Right Pill Trigger: Akses Cepat Demo Juri / Warga (opens Modal Pop-up) -->
                <div class="relative mx-auto flex w-full max-w-[360px] justify-end">
                    @if ($demoAllowed)
                        <button
                            type="button"
                            @click="demoMenuOpen = true"
                            :aria-expanded="demoMenuOpen.toString()"
                            class="inline-flex min-h-[36px] items-center gap-1.5 rounded-full border border-[#DCE5E1] bg-[#F2F7F4] px-3 py-1.5 text-[0.74rem] font-bold text-[#0F4C3A] shadow-2xs transition-colors hover:border-[#0F4C3A]/35 hover:bg-[#E6F0EA] active:scale-[0.98]"
                        >
                            <span class="h-1.5 w-1.5 rounded-full bg-[#18755A]"></span>
                            <span>{{ $demoStaffAllowed ? 'Akses Cepat Demo Juri' : 'Akses Demo Warga' }}</span>
                            <svg class="h-3.5 w-3.5 text-[#0F4C3A]/70" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="m6 9 6 6 6-6"/>
                            </svg>
                        </button>
                    @endif
                </div>

                <!-- Centered Login Form Container -->
                <div class="mx-auto mt-5 mb-auto w-full max-w-[360px] sm:mt-6 lg:my-auto">
                    <!-- Mobile Left-Aligned Heading (No Redundant SAKPINTU) -->
                    <div class="text-left lg:hidden">
                        <h1 class="text-[1.4rem] leading-tight font-extrabold tracking-[-0.02em] text-[#111827] sm:text-[1.55rem]">
                            Selamat Datang
                        </h1>
                        <p class="mt-1 text-[0.8rem] text-[#4B5563]">
                            Silakan masuk untuk mengakses layanan publik
                        </p>
                    </div>

                    <!-- Desktop Heading (Unchanged) -->
                    <div class="hidden text-left lg:block">
                        <p class="text-[1.25rem] font-semibold tracking-[-0.01em] text-[#1F2937]">
                            Selamat Datang di
                        </p>
                        <h2 class="mt-0.5 text-[2.25rem] leading-none font-extrabold tracking-[-0.02em] text-[#083D29]">
                            SAKPINTU
                        </h2>
                        <p class="mt-2.5 text-[0.875rem] text-[#4B5563]">
                            Masuk untuk mengakses layanan publik
                        </p>
                    </div>

                    @if ($errors->any())
                        <div role="alert" class="mt-2.5 rounded-xl border border-red-200 bg-red-50 px-3 py-2 text-[0.76rem] font-medium text-red-800 lg:mt-5 lg:px-3.5 lg:py-2.5 lg:text-[0.8125rem]">
                            {{ $errors->first() }}
                        </div>
                    @endif

                    <!-- Email & Password Form -->
                    <form data-ai-guide="auth-email-form" action="{{ route('login.submit') }}" method="POST" class="mt-3.5 space-y-2.5 sm:mt-4 sm:space-y-3 lg:mt-6 lg:space-y-3.5">
                        @csrf
                        <input type="hidden" name="auth_mode" value="login">

                        <!-- Email Input -->
                        <div>
                            <label for="login-email" class="sr-only">Email</label>
                            <div class="relative">
                                <span class="pointer-events-none absolute top-1/2 left-3.5 -translate-y-1/2 text-[#6B7280]">
                                    <svg class="h-[17px] w-[17px] lg:h-[18px] lg:w-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <rect width="20" height="16" x="2" y="4" rx="2"/>
                                        <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/>
                                    </svg>
                                </span>
                                <input
                                    id="login-email"
                                    type="email"
                                    name="email"
                                    value="{{ old('email') }}"
                                    required
                                    autocomplete="email"
                                    placeholder="Email"
                                    class="h-[44px] w-full rounded-xl border border-[#D1E7DD] bg-white py-2 pr-4 pl-10 text-[15px] text-[#111827] placeholder:text-[#9CA3AF] transition-colors focus:border-[#0E6245] focus:ring-2 focus:ring-[#0E6245]/15 focus:outline-none sm:h-[46px] lg:h-auto lg:min-h-[48px] lg:border-[#D1D5DB] lg:py-2.5 lg:pl-11 lg:text-[0.9rem]"
                                >
                            </div>
                        </div>

                        <!-- Password Input -->
                        <div>
                            <label for="login-password" class="sr-only">Password</label>
                            <div class="relative">
                                <span class="pointer-events-none absolute top-1/2 left-3.5 -translate-y-1/2 text-[#6B7280]">
                                    <svg class="h-[17px] w-[17px] lg:h-[18px] lg:w-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <rect width="18" height="11" x="3" y="11" rx="2" ry="2"/>
                                        <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                                    </svg>
                                </span>
                                <input
                                    id="login-password"
                                    :type="showPassword ? 'text' : 'password'"
                                    name="password"
                                    required
                                    autocomplete="current-password"
                                    placeholder="Password"
                                    class="h-[44px] w-full rounded-xl border border-[#D1E7DD] bg-white py-2 pr-11 pl-10 text-[15px] text-[#111827] placeholder:text-[#9CA3AF] transition-colors focus:border-[#0E6245] focus:ring-2 focus:ring-[#0E6245]/15 focus:outline-none sm:h-[46px] lg:h-auto lg:min-h-[48px] lg:border-[#D1D5DB] lg:py-2.5 lg:pl-11 lg:text-[0.9rem]"
                                >
                                <button
                                    type="button"
                                    @click="showPassword = !showPassword"
                                    :aria-label="showPassword ? 'Sembunyikan password' : 'Lihat password'"
                                    class="absolute top-1/2 right-2 flex h-9 w-9 -translate-y-1/2 items-center justify-center rounded-lg text-[#6B7280] transition-colors hover:bg-gray-100 hover:text-[#111827] lg:right-2.5"
                                >
                                    <svg x-show="!showPassword" class="h-[17px] w-[17px] lg:h-[18px] lg:w-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M9.88 9.88a3 3 0 1 0 4.24 4.24"/>
                                        <path d="M10.73 5.08A10.43 10.43 0 0 1 12 5c7 0 10 7 10 7a13.16 13.16 0 0 1-1.67 2.68"/>
                                        <path d="M6.61 6.61A13.526 13.526 0 0 0 2 12s3 7 10 7a9.74 9.74 0 0 0 5.39-1.61"/>
                                        <line x1="2" x2="22" y1="2" y2="22"/>
                                    </svg>
                                    <svg x-show="showPassword" x-cloak class="h-[17px] w-[17px] lg:h-[18px] lg:w-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"/>
                                        <circle cx="12" cy="12" r="3"/>
                                    </svg>
                                </button>
                            </div>
                        </div>

                        <!-- Remember Me -->
                        <div class="flex items-center justify-between pt-0.5">
                            <label for="login-remember" class="inline-flex cursor-pointer items-center gap-2 text-[0.8rem] font-medium text-[#4B5563]">
                                <input
                                    id="login-remember"
                                    type="checkbox"
                                    name="remember"
                                    value="1"
                                    @checked(old('remember'))
                                    class="h-4 w-4 rounded border-[#D1D5DB] text-[#0B5338] accent-[#0B5338]"
                                >
                                <span>Ingat saya</span>
                            </label>
                        </div>

                        <!-- Primary Submit CTA -->
                        <button
                            type="submit"
                            class="mt-1 inline-flex h-[45px] w-full items-center justify-center gap-2 rounded-xl bg-[#0B5338] px-5 py-2.5 text-[0.9rem] font-bold text-white shadow-[0_8px_20px_-8px_rgba(11,83,56,0.55)] transition-colors duration-150 hover:bg-[#0E6245] active:scale-[0.99] sm:h-[46px] lg:mt-2 lg:h-auto lg:min-h-[48px] lg:py-3 lg:text-[0.9375rem] lg:font-semibold"
                        >
                            <span>Masuk ke Akun</span>
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M5 12h14"/>
                                <path d="m12 5 7 7-7 7"/>
                            </svg>
                        </button>
                    </form>

                    @if ($googleOAuthReady || $demoAllowed)
                    <!-- Horizontal Divider ("atau") -->
                    <div class="my-3 flex items-center gap-3 text-[0.76rem] text-[#6B7280] sm:my-3.5 lg:my-5 lg:text-[0.8rem]">
                        <span class="h-px flex-1 bg-gray-200"></span>
                        <span>atau</span>
                        <span class="h-px flex-1 bg-gray-200"></span>
                    </div>

                    <!-- Secondary Google Button -->
                    @if ($googleOAuthReady)
                        <a
                            href="{{ route('auth.google.redirect') }}"
                            class="flex h-[44px] w-full items-center justify-center gap-2.5 rounded-xl border border-[#D1D5DB] bg-white px-4 py-2 text-[0.875rem] font-semibold text-[#1F2937] transition-colors hover:border-[#9CA3AF] hover:bg-[#F9FAFB] sm:h-[46px] lg:h-auto lg:min-h-[48px] lg:py-2.5 lg:text-[0.9rem]"
                        >
                            <svg class="h-[18px] w-[18px] shrink-0" viewBox="0 0 24 24" aria-hidden="true">
                                <path fill="#4285F4" d="M23.49 12.27c0-.79-.07-1.54-.19-2.27H12v4.51h6.47a5.53 5.53 0 0 1-2.4 3.63v3.02h3.88c2.27-2.09 3.54-5.17 3.54-8.89Z"/>
                                <path fill="#34A853" d="M12 24c3.24 0 5.95-1.08 7.93-2.91l-3.88-3.02c-1.08.72-2.45 1.16-4.05 1.16-3.12 0-5.77-2.11-6.72-4.96H1.29v3.11A12 12 0 0 0 12 24Z"/>
                                <path fill="#FBBC05" d="M5.28 14.27A7.12 7.12 0 0 1 4.91 12c0-.79.14-1.56.37-2.27V6.62H1.29A12 12 0 0 0 0 12c0 1.94.46 3.77 1.29 5.38l3.99-3.11Z"/>
                                <path fill="#EA4335" d="M12 4.77c1.76 0 3.34.61 4.58 1.8l3.44-3.44C17.95 1.19 15.24 0 12 0A12 12 0 0 0 1.29 6.62l3.99 3.11c.95-2.85 3.6-4.96 6.72-4.96Z"/>
                            </svg>
                            <span>Masuk dengan Google</span>
                        </a>
                    @else
                        <button
                            type="button"
                            @click="googleModalOpen = true"
                            class="flex h-[44px] w-full items-center justify-center gap-2.5 rounded-xl border border-[#D1D5DB] bg-white px-4 py-2 text-[0.875rem] font-semibold text-[#1F2937] transition-colors hover:border-[#9CA3AF] hover:bg-[#F9FAFB] sm:h-[46px] lg:h-auto lg:min-h-[48px] lg:py-2.5 lg:text-[0.9rem]"
                        >
                            <svg class="h-[18px] w-[18px] shrink-0" viewBox="0 0 24 24" aria-hidden="true">
                                <path fill="#4285F4" d="M23.49 12.27c0-.79-.07-1.54-.19-2.27H12v4.51h6.47a5.53 5.53 0 0 1-2.4 3.63v3.02h3.88c2.27-2.09 3.54-5.17 3.54-8.89Z"/>
                                <path fill="#34A853" d="M12 24c3.24 0 5.95-1.08 7.93-2.91l-3.88-3.02c-1.08.72-2.45 1.16-4.05 1.16-3.12 0-5.77-2.11-6.72-4.96H1.29v3.11A12 12 0 0 0 12 24Z"/>
                                <path fill="#FBBC05" d="M5.28 14.27A7.12 7.12 0 0 1 4.91 12c0-.79.14-1.56.37-2.27V6.62H1.29A12 12 0 0 0 0 12c0 1.94.46 3.77 1.29 5.38l3.99-3.11Z"/>
                                <path fill="#EA4335" d="M12 4.77c1.76 0 3.34.61 4.58 1.8l3.44-3.44C17.95 1.19 15.24 0 12 0A12 12 0 0 0 1.29 6.62l3.99 3.11c.95-2.85 3.6-4.96 6.72-4.96Z"/>
                            </svg>
                            <span>Masuk dengan Google</span>
                        </button>
                    @endif
                    @endif

                    <!-- Register Link -->
                    <p class="mt-3 text-center text-[0.8rem] text-[#4B5563] sm:mt-3.5 lg:mt-5 lg:text-[0.84rem]">
                        Belum punya akun?
                        <a href="{{ route('register') }}" class="font-semibold text-[#0E6245] underline underline-offset-4 transition-colors hover:text-[#0B5338]">
                            Daftar Sekarang
                        </a>
                    </p>
                </div>

                <!-- Bottom Divider & Back to Home Link (Always Visible Inside Viewport) -->
                <div class="mx-auto mt-1 w-full max-w-[360px] border-t border-gray-100 pt-2.5 text-center lg:mt-2 lg:pt-4">
                    <a
                        href="{{ route('home') }}"
                        class="inline-flex min-h-[34px] items-center justify-center gap-1.5 rounded-lg px-3 py-1 text-[0.8rem] font-semibold text-[#0E6245] transition-colors hover:bg-[#E8F5EF] hover:text-[#0B5338] lg:min-h-[38px] lg:gap-2 lg:py-1.5 lg:text-[0.82rem]"
                    >
                        <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/>
                            <polyline points="9 22 9 12 15 12 15 22"/>
                        </svg>
                        <span>Kembali ke Beranda</span>
                    </a>
                </div>
            </main>
        </div>

        @if ($demoAllowed)
            <!-- Modal Pop-Up: Akses Cepat Demo Juri / Warga -->
            <div
                x-show="demoMenuOpen"
                x-cloak
                x-transition.opacity.duration.180ms
                role="dialog"
                aria-modal="true"
                aria-label="{{ $demoStaffAllowed ? 'Akses Cepat Demo Juri' : 'Akses Demo Warga' }}"
                @click.self="demoMenuOpen = false"
                class="fixed inset-0 z-50 flex items-end justify-center bg-[#111827]/45 p-3 backdrop-blur-[2px] sm:items-center sm:p-4"
            >
                <div
                    x-show="demoMenuOpen"
                    x-transition:enter="transition ease-out duration-180"
                    x-transition:enter-start="opacity-0 translate-y-3 sm:translate-y-0 sm:scale-95"
                    x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                    class="w-full max-w-md overflow-hidden rounded-[24px] border border-[#DCE5E1] bg-white shadow-[0_24px_60px_-16px_rgba(15,76,58,0.28)]"
                >
                    <div class="flex items-center justify-between gap-3 border-b border-black/[0.06] bg-[#FAFAF7] px-5 py-4">
                        <div>
                            <p class="text-[0.92rem] font-extrabold text-[#0F4C3A]">
                                {{ $demoStaffAllowed ? 'Akses Cepat Demo Juri' : 'Akses Demo Warga' }}
                            </p>
                            <p class="mt-0.5 text-[0.74rem] text-[#6B7280]">
                                Pilih peran untuk masuk langsung tanpa kata sandi.
                            </p>
                        </div>
                        <button
                            type="button"
                            @click="demoMenuOpen = false"
                            aria-label="Tutup modal demo"
                            class="inline-flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-white text-[#4B5563] ring-1 ring-black/[0.08] transition-colors hover:bg-[#F3F4F6] hover:text-[#111827]"
                        >
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M18 6 6 18"/><path d="m6 6 12 12"/>
                            </svg>
                        </button>
                    </div>

                    @php
                        $juryRoles = $demoStaffAllowed
                            ? [
                                ['key' => 'citizen', 'label' => 'Warga', 'desc' => 'Portal Warga & Buat Laporan'],
                                ['key' => 'cs', 'label' => 'CS / Moderator', 'desc' => 'Verifikasi Tiket & Live Chat'],
                                ['key' => 'polisi', 'label' => 'Polisi (Propam)', 'desc' => 'Tindak Lanjut Kepolisian'],
                                ['key' => 'pemda', 'label' => 'Admin Pemda', 'desc' => 'Inspektorat / Disdukcapil'],
                                ['key' => 'super_admin', 'label' => 'Super Admin', 'desc' => 'Kelola Radar, Akun & Audit'],
                            ]
                            : [
                                ['key' => 'citizen', 'label' => 'Masuk Demo Warga', 'desc' => 'Portal Warga & Buat Laporan'],
                            ];
                    @endphp

                    <div class="grid {{ $demoStaffAllowed ? 'grid-cols-1 sm:grid-cols-2' : 'grid-cols-1' }} gap-2.5 p-5">
                        @foreach ($juryRoles as $idx => $jr)
                            <form action="{{ route('login.demo') }}" method="POST" class="{{ $demoStaffAllowed && $idx === 4 ? 'sm:col-span-2' : '' }}">
                                @csrf
                                <input type="hidden" name="role" value="{{ $jr['key'] }}">
                                <button
                                    type="submit"
                                    class="flex min-h-[48px] w-full flex-col items-start justify-center rounded-2xl border border-[#DCE5E1] bg-[#FAFAF7] px-3.5 py-2.5 text-left transition-colors hover:border-[#0F4C3A]/45 hover:bg-[#EDF7F2] active:scale-[0.99]"
                                >
                                    <span class="text-[0.82rem] font-extrabold text-[#0F4C3A]">{{ $jr['label'] }}</span>
                                    <span class="text-[0.7rem] font-medium text-[#6B7280]">{{ $jr['desc'] }}</span>
                                </button>
                            </form>
                        @endforeach
                    </div>
                </div>
            </div>
        @endif

        <!-- Local Google OAuth Simulation Modal -->
        @include('pages.partials.auth-google-modal')
    </div>
</body>
</html>
