{{-- SECTION 08: SAKA AI EXPERIENCE — Friendly Mature Civic Assistant + Live Widget Trigger --}}
<section
    data-reveal
    x-data="sakaShowcase()"
    class="border-y border-[#142B24]/[0.08] bg-white py-14 sm:py-20 lg:py-24"
>
    <div class="mx-auto max-w-7xl px-5 sm:px-8 lg:px-12">
        <div class="grid grid-cols-1 items-center gap-10 lg:grid-cols-12 lg:gap-14">

            {{-- LEFT: Original Refined Saka AI Architectural Mascot + Mission --}}
            <div class="lg:col-span-5">
                <p class="civic-kicker">Asisten Warga Cerdas</p>
                <h2 class="civic-headline-section mt-3">
                    Bingung istilah birokrasi? Tanyakan langsung pada Saka AI
                </h2>
                <p class="mt-3.5 text-[1rem] leading-relaxed text-[#4C635B]">
                    Saka memahami pertanyaan sehari-hari dalam Bahasa Indonesia, menyorot tombol yang perlu diklik di layar Anda, dan dapat mengalihkan percakapan ke Agen CS manusia kapan saja dibutuhkan.
                </p>

                <div class="mt-6 flex flex-wrap items-center gap-3">
                    <button
                        type="button"
                        @click="$dispatch('open-sakpintu-chat')"
                        class="civic-btn-primary px-5 py-3 text-[0.9375rem]"
                    >
                        <i data-lucide="message-circle" class="h-4 w-4"></i>
                        Buka Chat Saka AI &amp; CS
                    </button>
                    <a
                        href="{{ route('edukasi.index') }}"
                        class="civic-btn-secondary px-5 py-3 text-[0.9375rem]"
                    >
                        Pelajari di Pusat Edukasi
                    </a>
                </div>

                {{-- Mature Trustworthy Capabilities Strip --}}
                <ul class="mt-6 space-y-2.5 border-t border-[#142B24]/[0.08] pt-5 text-[0.875rem] text-[#3B524A]">
                    <li class="flex items-center gap-2.5">
                        <i data-lucide="check" class="h-4 w-4 shrink-0 text-[#087F5B]"></i>
                        <span>Pemandu sorot layar interaktif lintas halaman SAKPINTU</span>
                    </li>
                    <li class="flex items-center gap-2.5">
                        <i data-lucide="check" class="h-4 w-4 shrink-0 text-[#087F5B]"></i>
                        <span>Handover langsung dengan ringkasan konteks ke Agen CS manusia</span>
                    </li>
                    <li class="flex items-center gap-2.5">
                        <i data-lucide="check" class="h-4 w-4 shrink-0 text-[#087F5B]"></i>
                        <span>Rujukan prosedur &amp; tarif resmi terintegrasi dari basis data layanan</span>
                    </li>
                </ul>
            </div>

            {{-- RIGHT: Interactive Saka Mascot Card + Clickable Example Questions --}}
            <div class="lg:col-span-7">
                <div class="rounded-3xl border border-[#073D30]/14 bg-gradient-to-br from-[#F3FBF7] via-[#FAF9F5] to-[#EFECE2] p-5 shadow-[0_22px_50px_-24px_rgba(7,61,48,0.2)] sm:p-7">
                    {{-- Header with Original Saka Architectural Mascot --}}
                    <div class="flex items-center justify-between gap-4 border-b border-[#142B24]/[0.08] pb-4">
                        <div class="flex items-center gap-3.5">
                            {{-- Original Mature Friendly Saka Mascot SVG --}}
                            <div class="relative flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-gradient-to-br from-[#073D30] to-[#087F5B] shadow-md">
                                <svg viewBox="0 0 56 56" class="h-12 w-12" aria-hidden="true">
                                    {{-- Subtle civic arch halo --}}
                                    <path d="M12 44 V24 A16 16 0 0 1 44 24 V44" fill="none" stroke="#D6A44A" stroke-width="2" stroke-opacity="0.75"/>
                                    {{-- Calm visor face --}}
                                    <rect x="14" y="18" width="28" height="20" rx="10" fill="#FAF9F5"/>
                                    {{-- Expressive friendly eyes --}}
                                    <circle cx="23" cy="27.5" r="2.6" fill="#073D30" class="saka-eye"/>
                                    <circle cx="33" cy="27.5" r="2.6" fill="#073D30" class="saka-eye"/>
                                    {{-- Gentle smile --}}
                                    <path d="M24 33 Q28 36.2 32 33" fill="none" stroke="#087F5B" stroke-width="2.2" stroke-linecap="round"/>
                                    {{-- Brass civic crest beacon --}}
                                    <circle cx="28" cy="11" r="3" fill="#D6A44A"/>
                                </svg>
                            </div>
                            <div>
                                <p class="text-[0.9375rem] font-bold text-[#142B24]">Saka · Asisten Layanan SAKPINTU</p>
                                <p class="text-[0.78rem] font-medium text-[#087F5B]">Siap memandu 24 jam · Terhubung ke Agen CS</p>
                            </div>
                        </div>
                        <span class="hidden rounded-full border border-[#087F5B]/20 bg-[#E5F5ED] px-3 py-1 text-[0.72rem] font-bold text-[#073D30] sm:inline-flex">
                            Pratinjau Interaktif
                        </span>
                    </div>

                    {{-- Clickable Sample Citizen Questions --}}
                    <div class="mt-4">
                        <p class="text-[0.75rem] font-bold tracking-[0.04em] text-[#5E756D] uppercase">Pilih contoh pertanyaan warga:</p>
                        <div class="mt-2.5 flex flex-wrap gap-2">
                            <template x-for="(item, idx) in prompts" :key="idx">
                                <button
                                    type="button"
                                    @click="activePrompt = idx"
                                    :aria-pressed="(activePrompt === idx).toString()"
                                    class="min-h-[40px] rounded-xl border px-3.5 py-2 text-left text-[0.8125rem] font-semibold transition-all"
                                    :class="activePrompt === idx
                                        ? 'border-[#073D30] bg-[#073D30] text-white shadow-xs'
                                        : 'border-[#142B24]/12 bg-white text-[#3B524A] hover:border-[#087F5B] hover:text-[#073D30]'"
                                    x-text="item.q"
                                ></button>
                            </template>
                        </div>
                    </div>

                    {{-- Live Conversation Preview Bubble --}}
                    <div class="mt-5 space-y-3 rounded-2xl border border-[#142B24]/[0.08] bg-white p-4 sm:p-5">
                        <div class="ml-auto max-w-[90%] rounded-2xl rounded-br-sm bg-[#142B24] px-4 py-2.5 text-[0.875rem] text-[#FAF9F5]">
                            <span x-text="current().q"></span>
                        </div>
                        <div class="max-w-[94%] rounded-2xl rounded-bl-sm border border-[#087F5B]/20 bg-[#F3FBF7] px-4 py-3 text-[0.875rem] leading-relaxed text-[#142B24]">
                            <p x-text="current().a"></p>
                            <div class="mt-3 flex flex-wrap items-center gap-2 border-t border-[#087F5B]/12 pt-2.5">
                                <a
                                    :href="current().actionUrl"
                                    class="inline-flex min-h-[36px] items-center gap-1.5 rounded-lg bg-[#087F5B] px-3 py-1.5 text-[0.78rem] font-bold text-white transition-colors hover:bg-[#073D30]"
                                >
                                    <span x-text="current().actionLabel"></span>
                                    <i data-lucide="arrow-right" class="h-3.5 w-3.5"></i>
                                </a>
                                <button
                                    type="button"
                                    @click="$dispatch('open-sakpintu-chat')"
                                    class="inline-flex min-h-[36px] items-center gap-1.5 rounded-lg border border-[#142B24]/15 bg-white px-3 py-1.5 text-[0.78rem] font-semibold text-[#142B24] transition-colors hover:border-[#087F5B]"
                                >
                                    Tanyakan langsung di Widget Saka AI
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
