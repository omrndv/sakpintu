{{-- Section 5: Checklist Kesiapan Warga (#F2F1EC) --}}
<section id="kesiapan-dan-faq" aria-labelledby="heading-checklist" class="edu-checklist-section">
    <div class="mx-auto max-w-7xl px-6 sm:px-10 lg:px-12">
        <div class="grid grid-cols-1 gap-10 lg:grid-cols-12 lg:gap-16">
            {{-- LEFT (5 cols): Header, Progress & Reset --}}
            <div class="lg:col-span-5">
                <p class="edu-s5-eyebrow">Checklist Kesiapan Warga</p>
                <h2 id="heading-checklist" class="edu-s5-title">Sudah siap berangkat ke loket?</h2>
                <p class="edu-s5-subtitle">
                    Centang poin yang sudah siap. Tersimpan lokal di browser Anda.
                </p>

                {{-- Honest Progress Header --}}
                <div class="mt-7 rounded-2xl border border-[#D8D6CE] bg-white p-5">
                    <div class="mb-2.5 flex items-baseline justify-between gap-4">
                        <span
                            class="tabular-nums text-[0.84rem] font-semibold text-[#17191A]"
                            x-text="checkedItems.length + ' dari {{ count($checklist) }} kesiapan terpenuhi'"
                        >
                            0 dari {{ count($checklist) }} kesiapan terpenuhi
                        </span>
                        <span
                            class="tabular-nums text-[0.95rem] font-bold text-[#00703C]"
                            x-text="checklistProgress + '%'"
                        >
                            0%
                        </span>
                    </div>
                    <div
                        class="h-2 w-full overflow-hidden rounded-full bg-[#E2E1DC]"
                        role="progressbar"
                        aria-valuemin="0"
                        aria-valuemax="100"
                        :aria-valuenow="checklistProgress"
                    >
                        <div
                            class="h-full rounded-full bg-[#00703C] transition-[width] duration-300"
                            :style="'width: ' + checklistProgress + '%'"
                            style="width: 0%;"
                        ></div>
                    </div>

                    <div class="mt-4 flex items-center justify-between gap-3 border-t border-[#ECEAE4] pt-4">
                        <span class="text-xs text-[#6E767A]">Tanpa kirim data ke server</span>
                        <button
                            type="button"
                            @click="resetAllProgress()"
                            class="btn-reset"
                        >
                            <i data-lucide="rotate-ccw" class="h-3.5 w-3.5" aria-hidden="true"></i>
                            <span>Reset Progres</span>
                        </button>
                    </div>
                </div>
            </div>

            {{-- RIGHT (7 cols): Unified Editorial Checklist Card --}}
            <div class="lg:col-span-7">
                <div class="editorial-card" role="list">
                    @foreach ($checklist as $item)
                        <div
                            class="checklist-row"
                            :class="checkedItems.includes('{{ $item['id'] }}') ? 'is-checked' : ''"
                            role="listitem"
                            tabindex="0"
                            :aria-checked="checkedItems.includes('{{ $item['id'] }}') ? 'true' : 'false'"
                            @click="if (!$event.target.closest('a')) toggleChecklist('{{ $item['id'] }}')"
                            @keydown.enter.prevent="if (!$event.target.closest('a')) toggleChecklist('{{ $item['id'] }}')"
                            @keydown.space.prevent="if (!$event.target.closest('a')) toggleChecklist('{{ $item['id'] }}')"
                        >
                            <span class="check-box" aria-hidden="true">
                                <svg class="h-3.5 w-3.5 overflow-visible" viewBox="0 0 16 16">
                                    <path class="check-path" d="M3.2 8.4 L6.5 11.6 L12.8 4.6" />
                                </svg>
                            </span>
                            <div class="min-w-0 flex-1">
                                <p
                                    class="m-0 text-[0.965rem] font-semibold leading-[1.4] transition-colors"
                                    :class="checkedItems.includes('{{ $item['id'] }}') ? 'text-[#073D30]' : 'text-[#17191A]'"
                                >
                                    {{ $item['title'] }}
                                </p>
                                <p class="mt-1 text-[0.875rem] leading-[1.58] text-[#4F5659]">
                                    {{ $item['detail'] }}
                                </p>
                                <a
                                    href="{{ route($item['route']) }}"
                                    class="mt-2 inline-flex items-center gap-1 text-[0.825rem] font-semibold text-[#1D70B8] hover:text-[#003078] hover:underline hover:underline-offset-3"
                                >
                                    <span>{{ $item['action_label'] }} →</span>
                                </a>
                            </div>
                        </div>
                    @endforeach

                    {{-- Calm 100% Readiness Footer Banner --}}
                    <div
                        class="ready-banner"
                        :class="checklistProgress === 100 ? 'is-visible' : ''"
                        role="status"
                        aria-live="polite"
                    >
                        <div class="ready-banner-inner">
                            <div class="flex items-center gap-3 px-5 py-4 text-[0.885rem] font-semibold leading-[1.45] text-[#073D30]">
                                <i data-lucide="check-circle-2" class="h-[19px] w-[19px] shrink-0 text-[#00703C]" aria-hidden="true"></i>
                                <span>Semua kesiapan terpenuhi — Anda siap berangkat ke loket dengan tenang.</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Section 6: Pertanyaan Umum (FAQ) & Bottom CTA Banner (#FAFAF7) --}}
<section id="faq-edukasi" aria-labelledby="heading-faq" class="edu-faq-section">
    <div class="mx-auto max-w-7xl px-6 sm:px-10 lg:px-12">
        <div class="grid grid-cols-1 gap-10 lg:grid-cols-12 lg:gap-16">
            {{-- LEFT (5 cols): FAQ Intro & Ask Saka AI --}}
            <div class="lg:col-span-5">
                <p class="edu-s5-eyebrow">Pertanyaan Umum</p>
                <h2 id="heading-faq" class="edu-s5-title">Hal yang sering ditanyakan warga</h2>
                <p class="edu-s5-subtitle">
                    Jawaban ringkas soal tarif resmi, privasi berkas, dan alur laporan.
                </p>

                <div class="mt-7 flex flex-wrap gap-3">
                    <button
                        type="button"
                        @click="$dispatch('open-sakpintu-chat')"
                        class="btn-gov min-h-[44px] px-5 py-2.5 text-[0.875rem]"
                    >
                        <i data-lucide="message-circle" class="h-4 w-4" aria-hidden="true"></i>
                        <span>Tanya Saka AI &amp; CS</span>
                    </button>
                    <a
                        href="{{ route('diagnose') }}"
                        class="inline-flex min-h-[44px] items-center justify-center gap-2 rounded-lg border border-[#17191A]/15 bg-white px-5 py-2.5 text-[0.875rem] font-medium text-[#17191A] transition-colors hover:border-[#17191A]/30 hover:bg-[#F2F1EC]"
                    >
                        <span>Buka Diagnosa</span>
                        <i data-lucide="arrow-right" class="h-4 w-4" aria-hidden="true"></i>
                    </a>
                </div>
            </div>

            {{-- RIGHT (7 cols): Unified Editorial FAQ Accordion Card --}}
            <div class="lg:col-span-7">
                <div class="editorial-card">
                    @foreach ($faqs as $faq)
                        <div
                            class="faq-item"
                            :class="openFaq === '{{ $faq['id'] }}' ? 'is-open' : ''"
                        >
                            <h3>
                                <button
                                    type="button"
                                    id="btn-{{ $faq['id'] }}"
                                    aria-controls="panel-{{ $faq['id'] }}"
                                    :aria-expanded="openFaq === '{{ $faq['id'] }}' ? 'true' : 'false'"
                                    @click="openFaq = openFaq === '{{ $faq['id'] }}' ? null : '{{ $faq['id'] }}'"
                                    class="faq-trigger"
                                >
                                    <span>{{ $faq['question'] }}</span>
                                    <i data-lucide="chevron-down" class="faq-chevron" aria-hidden="true"></i>
                                </button>
                            </h3>
                            <div
                                id="panel-{{ $faq['id'] }}"
                                role="region"
                                aria-labelledby="btn-{{ $faq['id'] }}"
                                class="faq-panel"
                            >
                                <div class="faq-panel-inner">
                                    <p class="m-0 px-[1.35rem] pb-[1.35rem] text-[0.915rem] leading-[1.68] text-[#4F5659]">
                                        {{ $faq['answer'] }}
                                    </p>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- Bottom CTA Banner --}}
        <div class="mt-16 sm:mt-24" aria-labelledby="cta-heading">
            <div class="cta-banner">
                <div>
                    <h2 id="cta-heading" class="m-0 text-[1.45rem] font-semibold leading-[1.2] tracking-[-0.025em] text-white sm:text-[1.85rem]">
                        Siap mengurus layanan Anda sekarang?
                    </h2>
                    <p class="mt-2.5 max-w-[52ch] text-[0.94rem] leading-[1.62] text-[#EBF8F2]/86">
                        Susun daftar berkas lewat Diagnosa Kasus atau tanyakan langsung ke Saka AI.
                    </p>
                </div>

                <div class="flex flex-wrap items-center gap-3">
                    <a href="{{ route('diagnose') }}" class="btn-cta-white">
                        <span>Buka Diagnosa Kasus</span>
                        <i data-lucide="arrow-right" class="h-[17px] w-[17px]" aria-hidden="true"></i>
                    </a>
                    <button
                        type="button"
                        @click="$dispatch('open-sakpintu-chat')"
                        class="btn-cta-glass"
                    >
                        <i data-lucide="message-circle" class="h-[17px] w-[17px]" aria-hidden="true"></i>
                        <span>Tanya Saka AI</span>
                    </button>
                </div>
            </div>
        </div>
    </div>
</section>
