<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="robots" content="noindex, nofollow">
    <title>@yield('code', 'Error') - @yield('title', 'Terjadi Kendala') | SAKPINTU</title>
    <link rel="icon" type="image/png" href="{{ asset('images/sakpintu/logo-sakpintu.png') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-dvh bg-[#FAFAF7] text-[#17191A] antialiased selection:bg-[#FFDD00] selection:text-[#111827]">
    @php
        $code = trim($__env->yieldContent('code', '500'));
        $accent = trim($__env->yieldContent('accent', 'emerald'));
        $kickerText = match ($accent) {
            'amber' => 'text-amber-700',
            'red' => 'text-[#B42318]',
            'sky' => 'text-sky-700',
            default => 'text-[#0B5338]',
        };
        $kickerBar = match ($accent) {
            'amber' => 'bg-amber-600',
            'red' => 'bg-[#D4351C]',
            'sky' => 'bg-sky-600',
            default => 'bg-[#0B5338]',
        };
        $archBg = match ($accent) {
            'amber' => 'from-[#FFFBEB] via-[#FEF3C7]/70 to-[#FDE68A]/55 border-amber-200/80',
            'red' => 'from-[#FEF2F2] via-[#FEE2E2]/70 to-[#FECACA]/50 border-red-200/80',
            'sky' => 'from-[#F0F9FF] via-[#E0F2FE]/70 to-[#BAE6FD]/50 border-sky-200/80',
            default => 'from-[#F3FBF7] via-[#E6F4EC] to-[#D1EBDD] border-[#C3E3D1]/85',
        };
        $homeUrl = auth()->check() && auth()->user()->isStaff()
            ? route('admin.portal')
            : (auth()->check() ? route('portal.warga') : url('/'));
    @endphp

    <div class="relative flex min-h-dvh flex-col justify-between overflow-x-hidden">
        <!-- Subtle Ambient Background Glow -->
        <div aria-hidden="true" class="pointer-events-none absolute inset-x-0 top-0 -z-10 h-80 bg-gradient-to-b from-[#EDF7F2]/70 to-transparent"></div>

        <!-- Clean Minimal Top Header -->
        <header class="mx-auto flex w-full max-w-5xl items-center justify-between px-4 py-4 sm:px-6 sm:py-5">
            <a href="{{ url('/') }}" class="group inline-flex items-center gap-2.5">
                <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-white shadow-2xs ring-1 ring-black/[0.06] transition-transform duration-150 group-hover:scale-105">
                    <img src="{{ asset('images/sakpintu/logo-sakpintu.png') }}" alt="Logo SAKPINTU" class="h-6 w-6 object-contain">
                </span>
                <span class="leading-tight">
                    <span class="block text-[0.92rem] font-extrabold tracking-[0.03em] text-[#111827]">SAKPINTU</span>
                    <span class="block text-[0.66rem] font-medium text-[#6B7280]">Satu Pintu Layanan Publik</span>
                </span>
            </a>
        </header>

        <!-- Main Error Card -->
        <main class="mx-auto flex w-full max-w-5xl flex-1 items-center px-4 py-4 sm:px-6 sm:py-8">
            <section class="w-full overflow-hidden rounded-[28px] border border-black/[0.07] bg-white shadow-[0_22px_52px_-20px_rgba(11,83,56,0.14),0_4px_14px_-4px_rgba(17,24,39,0.05)]">
                <div class="grid grid-cols-1 items-center lg:grid-cols-12">
                    <!-- Illustration Stage (Top on mobile, Right on desktop) -->
                    <div class="relative flex flex-col items-center justify-end overflow-hidden bg-gradient-to-b {{ $archBg }} border-b px-6 pt-6 lg:order-2 lg:col-span-5 lg:h-full lg:min-h-[420px] lg:border-b-0 lg:border-l">
                        <!-- Decorative Watermark Code -->
                        <span
                            aria-hidden="true"
                            class="font-mono-num pointer-events-none absolute top-3 left-1/2 -translate-x-1/2 text-[5.25rem] leading-none font-black tracking-tighter text-[#0B5338]/[0.07] select-none sm:text-[6.5rem]"
                        >
                            {{ $code }}
                        </span>

                        <!-- Soft White Arch Frame behind cutout -->
                        <div aria-hidden="true" class="absolute inset-x-8 bottom-0 h-[78%] rounded-t-full border-x border-t border-white/75 bg-white/55 backdrop-blur-[2px]"></div>

                        <img
                            src="@yield('image')"
                            alt="@yield('image_alt', 'Ilustrasi status ' . $code)"
                            class="relative z-10 h-[230px] w-auto max-w-full select-none object-contain object-bottom drop-shadow-[0_14px_24px_rgba(17,24,39,0.16)] sm:h-[290px] lg:h-[340px]"
                        >
                    </div>

                    <!-- Copy & Action Controls -->
                    <div class="p-6 sm:p-8 lg:order-1 lg:col-span-7 lg:p-11">
                        <div class="flex items-center gap-2.5 text-[0.74rem] font-extrabold tracking-[0.08em] uppercase {{ $kickerText }}">
                            <span aria-hidden="true" class="h-[2.5px] w-5 rounded-full {{ $kickerBar }}"></span>
                            <span class="font-mono-num">{{ $code }}</span>
                            <span aria-hidden="true" class="text-[#9CA3AF]">&mdash;</span>
                            <span>@yield('tag', 'Pemberitahuan')</span>
                        </div>

                        <h1 class="mt-4 text-[1.55rem] leading-[1.18] font-extrabold tracking-[-0.025em] text-[#111827] sm:text-[2.05rem]">
                            @yield('title')
                        </h1>

                        <p class="mt-3 max-w-xl text-[0.92rem] leading-relaxed text-[#4F5659] sm:text-[0.98rem]">
                            @yield('message')
                        </p>

                        @hasSection('hint')
                            <div class="mt-4 rounded-2xl border border-black/[0.06] bg-[#FAFAF7] px-4 py-3 text-[0.8rem] leading-relaxed text-[#505A5F]">
                                @yield('hint')
                            </div>
                        @endif

                        <!-- Action Buttons -->
                        <div class="mt-6 flex flex-col gap-2.5 sm:flex-row sm:flex-wrap sm:items-center">
                            @yield('actions')
                        </div>
                    </div>
                </div>
            </section>
        </main>

        <!-- Minimal Footer -->
        <footer class="mx-auto flex w-full max-w-5xl flex-wrap items-center justify-between gap-2 px-4 py-4 text-[0.74rem] text-[#6E767A] sm:px-6">
            <span>&copy; {{ date('Y') }} SAKPINTU &middot; Layanan Publik Transparan</span>
            <div class="flex items-center gap-4 font-semibold">
                <a href="{{ route('maps') }}" class="hover:text-[#0B5338]">Peta Loket</a>
                <a href="{{ route('radar') }}" class="hover:text-[#0B5338]">Radar Transparansi</a>
            </div>
        </footer>
    </div>
</body>
</html>
