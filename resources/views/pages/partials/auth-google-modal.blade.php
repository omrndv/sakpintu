<!-- Local Google OAuth Simulation Modal (Shared across /masuk & /daftar) -->
<div
    x-show="googleModalOpen"
    x-cloak
    x-transition.opacity.duration.150ms
    @click.self="googleModalOpen = false"
    class="fixed inset-0 z-[70] flex items-center justify-center bg-black/50 p-4 backdrop-blur-xs"
>
    <div class="w-full max-w-md overflow-hidden rounded-2xl border border-[#17191A]/12 bg-white p-6 shadow-2xl sm:p-7">
        <div class="flex items-start justify-between gap-3">
            <div class="flex items-center gap-3">
                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full border border-[#17191A]/10 bg-white">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" aria-hidden="true">
                        <path fill="#4285F4" d="M23.49 12.27c0-.79-.07-1.54-.19-2.27H12v4.51h6.47a5.53 5.53 0 0 1-2.4 3.63v3.02h3.88c2.27-2.09 3.54-5.17 3.54-8.89Z"/>
                        <path fill="#34A853" d="M12 24c3.24 0 5.95-1.08 7.93-2.91l-3.88-3.02c-1.08.72-2.45 1.16-4.05 1.16-3.12 0-5.77-2.11-6.72-4.96H1.29v3.11A12 12 0 0 0 12 24Z"/>
                        <path fill="#FBBC05" d="M5.28 14.27A7.12 7.12 0 0 1 4.91 12c0-.79.14-1.56.37-2.27V6.62H1.29A12 12 0 0 0 0 12c0 1.94.46 3.77 1.29 5.38l3.99-3.11Z"/>
                        <path fill="#EA4335" d="M12 4.77c1.76 0 3.34.61 4.58 1.8l3.44-3.44C17.95 1.19 15.24 0 12 0A12 12 0 0 0 1.29 6.62l3.99 3.11c.95-2.85 3.6-4.96 6.72-4.96Z"/>
                    </svg>
                </span>
                <div>
                    <h2 class="text-[1rem] font-semibold text-[#17191A]">Lanjutkan dengan Google</h2>
                    <p class="text-[0.75rem] text-[#6E767A]">Simulasi Google OAuth lokal — tersimpan ke SQLite</p>
                </div>
            </div>
            <button
                type="button"
                @click="googleModalOpen = false"
                aria-label="Tutup modal Google"
                class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-[#F2F1EC] text-[#17191A] transition-colors hover:bg-black/10"
            >
                <i data-lucide="x" class="h-4 w-4"></i>
            </button>
        </div>

        <form action="{{ route('auth.google.demo') }}" method="POST" class="mt-5 space-y-4">
            @csrf
            <input type="hidden" name="redirect" value="{{ request()->query('redirect', route('portal.warga')) }}">
            <div>
                <label class="block text-[0.8125rem] font-medium text-[#17191A]">Nama lengkap</label>
                <input
                    type="text"
                    name="google_name"
                    x-model="customGoogleName"
                    required
                    minlength="2"
                    maxlength="80"
                    autocomplete="name"
                    placeholder="Masukkan nama lengkap Anda"
                    class="mt-1.5 w-full rounded-xl border border-[#17191A]/15 px-3.5 py-2.5 text-[16px] text-[#17191A] placeholder:text-[#6E767A] focus:border-[#00703C] focus:outline-none sm:text-[0.875rem]"
                >
            </div>
            <div>
                <label class="block text-[0.8125rem] font-medium text-[#17191A]">Email Google</label>
                <input
                    type="email"
                    name="google_email"
                    x-model="customGoogleEmail"
                    required
                    maxlength="120"
                    autocomplete="email"
                    placeholder="nama@gmail.com"
                    class="mt-1.5 w-full rounded-xl border border-[#17191A]/15 px-3.5 py-2.5 text-[16px] text-[#17191A] placeholder:text-[#6E767A] focus:border-[#00703C] focus:outline-none sm:text-[0.875rem]"
                >
            </div>
            <button type="submit" class="btn-gov min-h-[46px] w-full py-2.5 text-[0.9375rem]">
                Lanjutkan dengan Google
            </button>
        </form>
    </div>
</div>
