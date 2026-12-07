{{-- Readiness Checklist & Curated FAQ --}}
<section id="kesiapan-dan-faq" aria-labelledby="heading-checklist" class="edu-reveal border-t border-black/[0.07] bg-[#F3F2F1] py-14 sm:py-16">
    <div class="mx-auto max-w-7xl px-6 sm:px-10 lg:px-12">
        <div class="grid grid-cols-1 gap-10 lg:grid-cols-12">
            {{-- Left Column: Readiness Checklist --}}
            <div class="lg:col-span-6">
                <div class="flex flex-wrap items-end justify-between gap-3">
                    <div>
                        <p class="text-xs font-bold tracking-[0.08em] text-[#005A30] uppercase">Checklist Kesiapan Warga</p>
                        <h2 id="heading-checklist" class="mt-2 text-2xl font-extrabold tracking-[-0.02em] text-[#0B0C0C]">
                            Sudah siap berangkat ke loket?
                        </h2>
                    </div>
                    <button
                        type="button"
                        @click="resetAllProgress()"
                        class="inline-flex min-h-[40px] items-center gap-1.5 rounded-lg border border-[#D8DDE0] bg-white px-3 py-1.5 text-xs font-bold text-[#505A5F] transition-colors hover:text-[#0B0C0C]"
                    >
                        <i data-lucide="rotate-ccw" class="h-3.5 w-3.5" aria-hidden="true"></i>
                        <span>Reset Progres</span>
                    </button>
                </div>

                <p class="mt-2 text-sm leading-relaxed text-[#505A5F]">
                    Centang butir yang sudah Anda siapkan. Status tersimpan lokal di browser tanpa mengirim data pribadi ke server.
                </p>

                <div class="mt-4 flex items-center justify-between text-xs font-bold text-[#0B0C0C]">
                    <span x-text="checkedItems.length + ' dari {{ count($checklist) }} kesiapan terpenuhi'">0 dari {{ count($checklist) }} kesiapan terpenuhi</span>
                    <span class="font-mono text-[#00703C]" x-text="checklistProgress + '%'">0%</span>
                </div>
                <div class="mt-2 h-2 w-full overflow-hidden rounded-full bg-black/[0.08]" aria-hidden="true">
                    <div class="edu-progress-fill h-full rounded-full bg-[#00703C]" :style="'width: ' + checklistProgress + '%'" style="width: 0%;"></div>
                </div>

                <ul class="mt-5 space-y-3">
                    @foreach ($checklist as $item)
                        <li class="rounded-2xl border border-[#D8DDE0] bg-white p-4 transition-colors" :class="checkedItems.includes('{{ $item['id'] }}') ? 'border-[#00703C]/40 bg-[#E6F4EC]/35' : ''">
                            <div class="flex items-start gap-3">
                                <input
                                    id="chk-{{ $item['id'] }}"
                                    type="checkbox"
                                    :checked="checkedItems.includes('{{ $item['id'] }}')"
                                    @change="toggleChecklist('{{ $item['id'] }}')"
                                    class="mt-1 h-5 w-5 shrink-0 cursor-pointer rounded border-[#6F777B] accent-[#00703C]"
                                >
                                <div class="min-w-0 flex-1">
                                    <label for="chk-{{ $item['id'] }}" class="block cursor-pointer text-sm font-bold text-[#0B0C0C] sm:text-[0.95rem]">
                                        {{ $item['title'] }}
                                    </label>
                                    <p class="mt-1 text-xs leading-relaxed text-[#505A5F] sm:text-sm">{{ $item['detail'] }}</p>
                                    <a href="{{ route($item['route']) }}" class="mt-2 inline-flex items-center gap-1 text-xs font-bold text-[#1D70B8] hover:text-[#003078]">
                                        <span>{{ $item['action_label'] }}</span>
                                        <i data-lucide="arrow-right" class="h-3.5 w-3.5" aria-hidden="true"></i>
                                    </a>
                                </div>
                            </div>
                        </li>
                    @endforeach
                </ul>
            </div>

            {{-- Right Column: Semantic FAQ Accordion --}}
            <div class="lg:col-span-6">
                <p class="text-xs font-bold tracking-[0.08em] text-[#005A30] uppercase">Pertanyaan Umum</p>
                <h2 id="heading-faq" class="mt-2 text-2xl font-extrabold tracking-[-0.02em] text-[#0B0C0C]">
                    Hal yang sering ditanyakan warga
                </h2>
                <p class="mt-2 text-sm leading-relaxed text-[#505A5F]">
                    Penjelasan jujur mengenai tarif resmi, batas alat bantu aplikasi, privasi foto berkas, dan alur pelaporan.
                </p>

                <div class="mt-5 divide-y divide-[#D8DDE0] overflow-hidden rounded-2xl border border-[#D8DDE0] bg-white">
                    @foreach ($faqs as $faq)
                        <div>
                            <h3>
                                <button
                                    type="button"
                                    id="btn-{{ $faq['id'] }}"
                                    aria-controls="panel-{{ $faq['id'] }}"
                                    :aria-expanded="openFaq === '{{ $faq['id'] }}' ? 'true' : 'false'"
                                    @click="openFaq = openFaq === '{{ $faq['id'] }}' ? null : '{{ $faq['id'] }}'"
                                    class="flex min-h-[52px] w-full items-center justify-between gap-4 px-5 py-4 text-left text-sm font-bold text-[#0B0C0C] transition-colors hover:bg-[#F8FAF9] sm:text-[0.95rem]"
                                >
                                    <span>{{ $faq['question'] }}</span>
                                    <i
                                        data-lucide="chevron-down"
                                        class="h-4 w-4 shrink-0 text-[#505A5F] transition-transform duration-200"
                                        :class="openFaq === '{{ $faq['id'] }}' ? 'rotate-180 text-[#00703C]' : ''"
                                        aria-hidden="true"
                                    ></i>
                                </button>
                            </h3>
                            <div
                                id="panel-{{ $faq['id'] }}"
                                role="region"
                                aria-labelledby="btn-{{ $faq['id'] }}"
                                x-show="openFaq === '{{ $faq['id'] }}'"
                                x-transition.opacity.duration.180ms
                                @if ($loop->index > 0) x-cloak @endif
                                class="px-5 pb-5 text-sm leading-relaxed text-[#505A5F]"
                            >
                                {{ $faq['answer'] }}
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- Closing CTA Banner (Clear of floating Chat/Saka widgets) --}}
        <div class="mt-12 rounded-2xl border border-[#00703C]/25 bg-white p-6 sm:p-8">
            <div class="flex flex-col gap-5 md:flex-row md:items-center md:justify-between">
                <div class="max-w-2xl">
                    <h2 class="text-xl font-extrabold tracking-[-0.02em] text-[#0B0C0C] sm:text-2xl">
                        Siap mengurus layanan Anda sekarang?
                    </h2>
                    <p class="mt-1.5 text-sm leading-relaxed text-[#505A5F] sm:text-base">
                        Mulai dari Diagnosa Kasus untuk menyusun daftar berkas lintas-instansi, atau tanyakan langsung melalui Live Chat CS/AI maupun Saka Pemandu Suara.
                    </p>
                </div>
                <div class="flex flex-wrap items-center gap-3">
                    <a href="{{ route('diagnose') }}" class="btn-gov min-h-[46px] px-5 py-2.5 text-sm">
                        <span>Buka Diagnosa Kasus</span>
                        <i data-lucide="arrow-right" class="h-4 w-4" aria-hidden="true"></i>
                    </a>
                    <button
                        type="button"
                        @click="$dispatch('open-sakpintu-chat')"
                        class="inline-flex min-h-[46px] items-center justify-center gap-2 rounded-xl border border-[#D8DDE0] bg-[#F3F2F1] px-4 py-2.5 text-sm font-bold text-[#0B0C0C] transition-colors hover:bg-[#E6F4EC] hover:text-[#005A30]"
                    >
                        <i data-lucide="message-circle" class="h-4 w-4 text-[#00703C]" aria-hidden="true"></i>
                        <span>Tanya CS / AI</span>
                    </button>
                </div>
            </div>
        </div>
    </div>
</section>
