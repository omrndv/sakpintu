@extends(request()->routeIs('portal.warga.*') ? 'layouts.warga' : 'layouts.app')

@section('title', 'Diagnosa Urusan & Syarat Berkas — SAKPINTU')

@section('content')
    @php
        $diagnoseAction = request()->routeIs('portal.warga.*') ? route('portal.warga.diagnose') : route('diagnose');
    @endphp
    <!-- Compact Top Search Header (No AI Slop, Slim on Mobile) -->
    <section class="border-b border-black/[0.06] bg-paper-band">
        <div class="mx-auto max-w-6xl px-4 py-4 sm:px-6 sm:py-6 lg:px-8">
            @unless (request()->routeIs('portal.warga.*'))
                <h1 class="text-[1.35rem] leading-[1.15] font-semibold tracking-[-0.025em] text-[#111827] sm:text-[1.85rem]">
                    Diagnosa Urusan & Syarat Berkas
                </h1>
            @endunless

            <form action="{{ $diagnoseAction }}" method="GET" class="{{ request()->routeIs('portal.warga.*') ? '' : 'mt-3.5 sm:mt-4' }} max-w-3xl">
                <div class="flex flex-col gap-2 rounded-xl border border-black/12 bg-white p-1.5 shadow-[0_8px_24px_-12px_rgba(17,24,39,0.12)] focus-within:border-[#111827] sm:flex-row sm:items-center">
                    <div class="flex flex-1 items-center gap-2.5 px-3">
                        <i data-lucide="search" class="h-4.5 w-4.5 shrink-0 text-[#94A3B8]"></i>
                        <input
                            type="text"
                            name="q"
                            value="{{ $query }}"
                            placeholder="Misal: Dompet hilang isinya KTP, SIM C, STNK..."
                            class="w-full border-0 bg-transparent py-2 text-[0.9rem] text-[#111827] placeholder:text-[#94A3B8] focus:outline-none"
                        >
                    </div>
                    <button
                        type="submit"
                        class="btn-lime shrink-0 px-5 py-2.5 text-[0.875rem]"
                    >
                        Cari Syarat
                        <i data-lucide="chevron-right" class="h-4 w-4"></i>
                    </button>
                </div>
            </form>
        </div>
    </section>

    <div
        x-data="diagnoseWorkspace()"
        class="mx-auto max-w-6xl px-4 py-6 sm:px-6 sm:py-8 lg:px-8"
    >
        @if ($result && $result['chain']->isNotEmpty())
            @php
                $chain = $result['chain'];
                $firstService = $chain->first();
            @endphp

            <!-- Compact Context Alert (Collapsible on Mobile) -->
            @if (! empty($result['alerts']))
                <div class="mb-4 space-y-2 animate-fade-up">
                    @foreach ($result['alerts'] as $alertIdx => $alert)
                        @php
                            $style = match ($alert['type']) {
                                'pungli' => 'border-red-200 bg-red-50 text-red-950',
                                'rule' => 'border-amber-200 bg-amber-50 text-amber-950',
                                default => 'border-[#1D70B8]/60 bg-[#E8F1FA]/50 text-[#111827]',
                            };
                        @endphp
                        <div x-data="{ open: false }" class="rounded-xl border px-3.5 py-2.5 sm:px-4 sm:py-3 {{ $style }}">
                            <button
                                type="button"
                                @click="open = !open"
                                class="flex w-full items-center justify-between gap-2 text-left"
                            >
                                <span class="flex items-center gap-2 text-[0.8125rem] font-bold">
                                    <i data-lucide="info" class="h-4 w-4 shrink-0"></i>
                                    {{ $alert['title'] }}
                                </span>
                                <span class="text-[0.72rem] font-semibold opacity-75 sm:hidden" x-text="open ? 'Tutup' : 'Detail'"></span>
                            </button>
                            <p class="mt-1 text-[0.8rem] leading-relaxed opacity-90 sm:block" :class="open ? 'block' : 'hidden sm:block'">
                                {{ $alert['message'] }}
                            </p>
                        </div>
                    @endforeach
                </div>
            @endif

            <!-- Compact Summary Strip -->
            <div class="mb-5 flex flex-wrap items-center justify-between gap-3 rounded-2xl border border-black/[0.08] bg-white p-4">
                <div class="flex items-center gap-4 sm:gap-6">
                    <div>
                        <p class="text-[0.68rem] font-semibold tracking-[0.04em] text-[#6B7280] uppercase">Urutan</p>
                        <p class="font-mono-num text-[1.05rem] font-bold text-[#111827] sm:text-[1.2rem]">
                            {{ $chain->count() }} Tahap
                        </p>
                    </div>
                    <div class="h-7 w-px bg-black/10"></div>
                    <div>
                        <p class="text-[0.68rem] font-semibold tracking-[0.04em] text-[#6B7280] uppercase">Total Tarif Resmi</p>
                        <p class="font-mono-num text-[1.05rem] font-bold sm:text-[1.2rem] {{ $result['total_official_fee'] === 0 ? 'text-emerald-700' : 'text-[#111827]' }}">
                            {{ $result['total_official_fee'] === 0 ? 'Rp 0 (Gratis)' : 'Rp ' . number_format($result['total_official_fee'], 0, ',', '.') }}
                        </p>
                    </div>
                </div>

                <div class="flex flex-wrap items-center gap-2">
                    @if ($result['suggested_letter'])
                        <a
                            href="{{ route('studio', ['template' => $result['suggested_letter'], 'layanan' => $firstService->slug]) }}"
                            class="btn-lime px-3.5 py-2 text-[0.78rem]"
                        >
                            <i data-lucide="file-text" class="h-3.5 w-3.5"></i>
                            Buat Surat A4
                        </a>
                    @endif
                    <a
                        href="{{ route('maps', ['q' => $query ?: $firstService->short_name]) }}"
                        class="inline-flex items-center gap-1.5 rounded-lg border border-black/12 bg-white px-3 py-2 text-[0.78rem] font-semibold text-[#111827] hover:border-[#111827]"
                    >
                        <i data-lucide="map-pin" class="h-3.5 w-3.5"></i>
                        Lihat di Peta
                    </a>
                    <a
                        href="{{ route('inspector', ['layanan' => $firstService->slug]) }}"
                        class="inline-flex items-center gap-1.5 rounded-lg border border-black/12 bg-white px-3 py-2 text-[0.78rem] font-semibold text-[#111827] hover:bg-gray-50"
                    >
                        <i data-lucide="scan-eye" class="h-3.5 w-3.5"></i>
                        Cek Berkas
                    </a>
                </div>
            </div>

            <!-- MUTUAL-EXCLUSIVE STAGE BUTTONS (Click a stage -> replaces previous stage!) -->
            @if ($chain->count() > 1)
                <div class="mb-4">
                    <p class="mb-2 text-[0.72rem] font-semibold tracking-[0.04em] text-[#6B7280] uppercase">Pilih Tahap Urutan:</p>
                    <div class="flex items-center gap-2 overflow-x-auto pb-1">
                        @foreach ($chain as $index => $service)
                            <button
                                type="button"
                                @click="selectStage({{ $index }})"
                                :class="activeStage === {{ $index }} ? 'bg-[#111827] text-white border-[#111827] shadow-sm' : 'bg-white text-[#6B7280] border-black/12 hover:border-[#111827]/40 hover:text-[#111827]'"
                                class="inline-flex shrink-0 items-center gap-2 rounded-xl border px-3.5 py-2.5 text-[0.8125rem] font-semibold transition-all"
                            >
                                <span
                                    :class="activeStage === {{ $index }} ? 'bg-[#E6F4EC] text-[#005A30]' : 'bg-[#F3F2F1] text-[#111827]'"
                                    class="font-mono-num flex h-5 w-5 items-center justify-center rounded-full text-[0.7rem] font-bold"
                                >
                                    {{ $index + 1 }}
                                </span>
                                <span class="whitespace-nowrap">{{ $service->short_name }}</span>
                            </button>
                        @endforeach
                    </div>
                </div>
            @endif

            <!-- ACTIVE STAGE CARD (Only the selected stage is visible!) -->
            @foreach ($chain as $index => $service)
                <article
                    x-show="activeStage === {{ $index }}"
                    x-transition.opacity.duration.150ms
                    x-data="serviceChecklist('sakpintu_chk_{{ $service->slug }}', {{ count($service->requirements) }})"
                    class="overflow-hidden rounded-2xl border border-black/[0.08] bg-white shadow-2xs"
                >
                    <!-- Stage Header -->
                    <div class="flex flex-wrap items-start justify-between gap-3 border-b border-black/[0.06] bg-[#F3F2F1] px-4 py-4 sm:px-6">
                        <div class="min-w-0">
                            <div class="flex flex-wrap items-center gap-1.5 text-[0.72rem] font-medium text-[#6B7280]">
                                <span class="rounded-md bg-[#111827] px-2 py-0.5 font-bold text-white">Tahap {{ $index + 1 }}</span>
                                <span class="font-semibold text-[#111827]">{{ $service->agency }}</span>
                                <span class="text-black/20">·</span>
                                <span>SLA {{ $service->sla_estimate }}</span>
                            </div>
                            <h2 class="mt-1.5 text-[1.125rem] font-bold tracking-[-0.015em] text-[#111827] sm:text-[1.25rem]">
                                {{ $service->name }}
                            </h2>
                        </div>

                        <span class="font-mono-num shrink-0 rounded-full px-3 py-1 text-[0.8rem] font-bold {{ $service->official_fee === 0 ? 'bg-[#E6F4EC] text-[#005A30]' : 'bg-[#F3F2F1] text-[#111827]' }}">
                            {{ $service->formatted_fee }}
                        </span>
                    </div>

                    <!-- MUTUAL-EXCLUSIVE INFO BUTTONS (Click one -> replaces previous info!) -->
                    <div class="border-b border-black/[0.06] bg-white px-4 py-3 sm:px-6">
                        <div class="grid grid-cols-2 gap-2 sm:flex sm:flex-wrap">
                            <button
                                type="button"
                                @click="activePanel = 'syarat'"
                                :class="activePanel === 'syarat' ? 'bg-[#E6F4EC] text-[#005A30] border-[#111827]/20 font-bold' : 'bg-[#F3F2F1] text-[#6B7280] border-black/[0.08] font-medium hover:text-[#111827]'"
                                class="inline-flex items-center justify-center gap-1.5 rounded-xl border px-3 py-2 text-[0.8rem] transition-colors"
                            >
                                <i data-lucide="list-checks" class="h-3.5 w-3.5"></i>
                                Syarat Berkas
                                <span class="font-mono-num text-[0.7rem] opacity-80" x-text="'(' + checkedCount + '/{{ count($service->requirements) }})'"></span>
                            </button>

                            <button
                                type="button"
                                @click="activePanel = 'langkah'"
                                :class="activePanel === 'langkah' ? 'bg-[#E6F4EC] text-[#005A30] border-[#111827]/20 font-bold' : 'bg-[#F3F2F1] text-[#6B7280] border-black/[0.08] font-medium hover:text-[#111827]'"
                                class="inline-flex items-center justify-center gap-1.5 rounded-xl border px-3 py-2 text-[0.8rem] transition-colors"
                            >
                                <i data-lucide="compass" class="h-3.5 w-3.5"></i>
                                Langkah Loket
                            </button>

                            <button
                                type="button"
                                @click="activePanel = 'tarif'"
                                :class="activePanel === 'tarif' ? 'bg-[#E6F4EC] text-[#005A30] border-[#111827]/20 font-bold' : 'bg-[#F3F2F1] text-[#6B7280] border-black/[0.08] font-medium hover:text-[#111827]'"
                                class="inline-flex items-center justify-center gap-1.5 rounded-xl border px-3 py-2 text-[0.8rem] transition-colors"
                            >
                                <i data-lucide="scale" class="h-3.5 w-3.5"></i>
                                Tarif & Hukum
                            </button>

                            <button
                                type="button"
                                @click="activePanel = 'pungli'"
                                :class="activePanel === 'pungli' ? 'bg-red-600 text-white border-red-600 font-bold' : 'bg-red-50/70 text-red-700 border-red-200 font-medium hover:bg-red-50'"
                                class="inline-flex items-center justify-center gap-1.5 rounded-xl border px-3 py-2 text-[0.8rem] transition-colors"
                            >
                                <i data-lucide="shield-alert" class="h-3.5 w-3.5"></i>
                                Anti-Pungli
                            </button>
                        </div>
                    </div>

                    <!-- PANEL 1: SYARAT BERKAS (Compact Checklist + Dropdown Detail + "Lihat Contoh" Photo Preview) -->
                    <div x-show="activePanel === 'syarat'" x-transition.opacity.duration.150ms class="p-4 sm:p-6">
                        <div class="flex items-center justify-between gap-3">
                            <p class="text-[0.8rem] font-semibold text-[#111827]">Centang berkas yang sudah Anda siapkan:</p>
                            <span class="font-mono-num shrink-0 whitespace-nowrap text-[0.75rem] font-bold" :class="progress === 100 ? 'text-emerald-700' : 'text-[#6B7280]'" x-text="progress + '% siap'"></span>
                        </div>
                        <div class="mt-2 h-1.5 w-full overflow-hidden rounded-full bg-[#F3F2F1]">
                            <div class="h-full rounded-full bg-[#111827] transition-all duration-300" :style="'width: ' + progress + '%'"></div>
                        </div>

                        <ul class="mt-4 divide-y divide-black/[0.06]">
                            @foreach ($service->requirements as $reqIdx => $req)
                                <li x-data="{ showDetail: false }" class="py-3 first:pt-0 last:pb-0">
                                    <div class="flex items-start gap-3">
                                        <input
                                            type="checkbox"
                                            :checked="isChecked({{ $reqIdx }})"
                                            @change="toggle({{ $reqIdx }})"
                                            class="mt-1 h-4.5 w-4.5 shrink-0 rounded border-black/25 text-[#111827] focus:ring-[#111827]"
                                        >
                                        <div class="min-w-0 flex-1">
                                            <div class="flex items-start justify-between gap-2">
                                                <button
                                                    type="button"
                                                    @click="toggle({{ $reqIdx }})"
                                                    class="text-left text-[0.875rem] font-semibold transition-colors"
                                                    :class="isChecked({{ $reqIdx }}) ? 'text-[#94A3B8] line-through' : 'text-[#111827]'"
                                                >
                                                    {{ $req['label'] }}
                                                </button>
                                            </div>

                                            <!-- Action Pills Row: Unified Ink/Lime styling -->
                                            <div class="mt-2 flex flex-wrap items-center gap-1.5">
                                                <button
                                                    type="button"
                                                    @click="openDocPreview(@js($req['label']), @js($req['detail'] ?? ''))"
                                                    class="inline-flex items-center gap-1 rounded-lg border border-black/15 bg-[#F3F2F1] px-2.5 py-1 text-[0.72rem] font-semibold text-[#111827] transition-colors hover:bg-[#E6F4EC] hover:text-[#005A30]"
                                                >
                                                    <i data-lucide="eye" class="h-3 w-3"></i>
                                                    Contoh
                                                </button>

                                                @if (! empty($req['detail']))
                                                    <button
                                                        type="button"
                                                        @click="showDetail = !showDetail"
                                                        class="inline-flex items-center gap-1 rounded-lg border border-black/10 bg-white px-2.5 py-1 text-[0.72rem] font-medium text-[#6B7280] hover:text-[#111827]"
                                                    >
                                                        <span x-text="showDetail ? 'Tutup' : 'Rincian'"></span>
                                                        <i data-lucide="chevron-down" class="h-3 w-3 transition-transform" :class="showDetail ? 'rotate-180' : ''"></i>
                                                    </button>
                                                @endif

                                                @if (! empty($req['canGenerateLetter']))
                                                    <a
                                                        href="{{ route('studio', ['template' => $req['canGenerateLetter'], 'layanan' => $service->slug]) }}"
                                                        class="inline-flex items-center gap-1 rounded-lg bg-[#00703C] px-2.5 py-1 text-[0.72rem] font-bold text-white hover:bg-[#005A30]"
                                                    >
                                                        <i data-lucide="file-text" class="h-3 w-3"></i>
                                                        Buat Surat
                                                    </a>
                                                @endif

                                                @if (! empty($req['needsPhotoCheck']))
                                                    <a
                                                        href="{{ route('inspector', ['layanan' => $service->slug]) }}"
                                                        class="inline-flex items-center gap-1 rounded-lg border border-black/12 bg-white px-2.5 py-1 text-[0.72rem] font-semibold text-[#111827] hover:bg-gray-50"
                                                    >
                                                        <i data-lucide="scan-eye" class="h-3 w-3"></i>
                                                        Cek Foto
                                                    </a>
                                                @endif
                                            </div>

                                            <!-- Collapsible Description Detail -->
                                            @if (! empty($req['detail']))
                                                <p
                                                    x-show="showDetail"
                                                    x-cloak
                                                    x-transition.opacity.duration.150ms
                                                    class="mt-2 rounded-lg bg-[#F3F2F1] px-3 py-2 text-[0.8rem] leading-relaxed text-[#6B7280]"
                                                >
                                                    {{ $req['detail'] }}
                                                </p>
                                            @endif
                                        </div>
                                    </div>
                                </li>
                            @endforeach
                        </ul>
                    </div>

                    <!-- PANEL 2: LANGKAH LOKET (Collapsible Accordion Steps on Mobile) -->
                    <div x-show="activePanel === 'langkah'" x-cloak x-transition.opacity.duration.150ms class="p-4 sm:p-6">
                        <p class="mb-3 text-[0.8rem] font-semibold text-[#6B7280]">Ketuk tiap langkah untuk melihat detailnya:</p>
                        <ol class="space-y-2.5">
                            @foreach ($service->steps as $stepIdx => $stepText)
                                @php
                                    $parts = preg_split('/[:.—-]\s+/', $stepText, 2);
                                    $stepTitle = $parts[0] ?? $stepText;
                                    $stepBody = $parts[1] ?? null;
                                @endphp
                                <li x-data="{ expanded: {{ $stepIdx === 0 ? 'true' : 'false' }} }" class="rounded-xl border border-black/[0.08] bg-[#F3F2F1]">
                                    <button
                                        type="button"
                                        @click="expanded = !expanded"
                                        class="flex w-full items-center justify-between gap-3 px-3.5 py-3 text-left"
                                    >
                                        <span class="flex items-center gap-2.5">
                                            <span class="font-mono-num flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-[#111827] text-[0.7rem] font-bold text-white">
                                                {{ $stepIdx + 1 }}
                                            </span>
                                            <span class="text-[0.85rem] font-semibold text-[#111827]">
                                                {{ $stepBody ? $stepTitle : \Illuminate\Support\Str::limit($stepText, 64) }}
                                            </span>
                                        </span>
                                        <i data-lucide="chevron-down" class="h-4 w-4 shrink-0 text-[#6B7280] transition-transform" :class="expanded ? 'rotate-180' : ''"></i>
                                    </button>
                                    <div x-show="expanded" x-cloak class="border-t border-black/[0.06] bg-white px-4 py-3 text-[0.825rem] leading-relaxed text-[#6B7280] rounded-b-xl">
                                        {{ $stepText }}
                                    </div>
                                </li>
                            @endforeach
                        </ol>

                        <div class="mt-4">
                            <a
                                href="{{ $service->official_portal_url }}"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="inline-flex w-full items-center justify-between rounded-xl border border-black/12 bg-white px-4 py-3 text-[0.825rem] font-semibold text-[#111827] hover:border-[#111827] sm:w-auto sm:gap-3"
                            >
                                <span>Buka Portal Resmi: {{ $service->official_portal_name }}</span>
                                <i data-lucide="external-link" class="h-4 w-4"></i>
                            </a>
                        </div>
                    </div>

                    <!-- PANEL 3: TARIF & DASAR HUKUM -->
                    <div x-show="activePanel === 'tarif'" x-cloak x-transition.opacity.duration.150ms class="p-4 sm:p-6 space-y-4">
                        <div class="rounded-xl border border-black/[0.08] bg-[#F3F2F1] p-4">
                            <p class="text-[0.7rem] font-semibold tracking-[0.06em] text-[#6B7280] uppercase">Tarif Resmi Negara</p>
                            <p class="font-mono-num mt-1 text-[1.5rem] font-bold {{ $service->official_fee === 0 ? 'text-emerald-700' : 'text-[#111827]' }}">
                                {{ $service->formatted_fee }}
                            </p>
                            <p class="mt-2 text-[0.85rem] leading-relaxed text-[#111827]">{{ $service->fee_note }}</p>
                            <p class="font-mono-num mt-2.5 text-[0.75rem] text-[#6B7280]">Dasar Hukum: {{ $service->legal_basis }}</p>
                            <p class="mt-1 text-[0.72rem] text-[#94A3B8]">Terverifikasi: {{ $service->verified_at->translatedFormat('d F Y') }}</p>
                        </div>

                        <a
                            href="{{ $service->official_portal_url }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="flex w-full items-center justify-between rounded-xl border border-black/12 bg-white px-4 py-3 text-[0.825rem] font-semibold text-[#111827] hover:border-[#111827]"
                        >
                            <span>Portal Resmi: {{ $service->official_portal_name }}</span>
                            <i data-lucide="external-link" class="h-4 w-4"></i>
                        </a>
                    </div>

                    <!-- PANEL 4: PERLINDUNGAN ANTI-PUNGLI -->
                    <div x-show="activePanel === 'pungli'" x-cloak x-transition.opacity.duration.150ms class="p-4 sm:p-6 space-y-4">
                        <div class="rounded-xl border border-red-200 bg-red-50/70 p-4">
                            <div class="flex items-center gap-2 text-[0.78rem] font-bold text-red-800 uppercase">
                                <i data-lucide="shield-check" class="h-4 w-4"></i>
                                Tips Anti-Pungli di Loket
                            </div>
                            <p class="mt-2 text-[0.85rem] leading-relaxed text-red-950">
                                {{ $service->anti_pungli_tip }}
                            </p>
                        </div>

                        <a
                            href="{{ route('radar', ['layanan' => $service->slug]) }}#kalkulator-pungli"
                            class="btn-lime w-full py-3 text-[0.85rem] sm:w-auto sm:px-5"
                        >
                            Diminta Biaya Tidak Wajar? Cek di Kalkulator Pungli
                            <i data-lucide="chevron-right" class="h-4 w-4"></i>
                        </a>
                    </div>

                    <!-- Stage Navigation Footer (Compact, zero wrapping on 390px!) -->
                    @if ($chain->count() > 1)
                        <div class="flex items-center justify-between gap-2 border-t border-black/[0.06] bg-[#F3F2F1] px-4 py-3 sm:px-6">
                            <button
                                type="button"
                                @click="selectStage(Math.max(0, activeStage - 1))"
                                :disabled="activeStage === 0"
                                class="shrink-0 whitespace-nowrap rounded-lg border border-black/12 bg-white px-3 py-1.5 text-[0.76rem] font-semibold text-[#111827] disabled:opacity-40"
                            >
                                ← Sebelumnya
                            </button>
                            <span class="font-mono-num shrink-0 whitespace-nowrap text-[0.75rem] font-semibold text-[#6B7280]">{{ $index + 1 }} / {{ $chain->count() }}</span>
                            <button
                                type="button"
                                @click="selectStage(Math.min({{ $chain->count() - 1 }}, activeStage + 1))"
                                :disabled="activeStage === {{ $chain->count() - 1 }}"
                                class="shrink-0 whitespace-nowrap rounded-lg bg-[#111827] px-3 py-1.5 text-[0.76rem] font-semibold text-white disabled:opacity-40"
                            >
                                Berikutnya →
                            </button>
                        </div>
                    @endif
                </article>
            @endforeach
        @elseif ($query !== '')
            <div class="rounded-2xl border border-black/[0.08] bg-white p-6 text-center sm:p-8">
                <p class="text-[1rem] font-bold text-[#111827]">Belum ditemukan hasil untuk "{{ $query }}"</p>
                <p class="mt-1 text-[0.85rem] text-[#6B7280]">
                    Coba ketik nama dokumen seperti KTP, KK, SIM, STNK, Paspor, SKCK, atau pilih dari daftar di bawah.
                </p>
            </div>
        @endif

        <!-- Quick Service Picker (Balanced 2-col grid -> 10 items = 5 full rows, zero orphan!) -->
        <div class="mt-8 border-t border-black/[0.06] pt-6 sm:mt-10 sm:pt-8">
            <h2 class="text-[0.95rem] font-bold text-[#111827]">Pilih langsung layanan terverifikasi:</h2>
            <div class="mt-3.5 grid grid-cols-1 gap-2.5 sm:grid-cols-2">
                @foreach ($services as $srv)
                    <a
                        href="{{ route('diagnose', ['layanan' => $srv->slug]) }}"
                        class="flex items-center justify-between gap-3 rounded-xl border border-black/[0.08] bg-white px-4 py-3 text-[0.85rem] font-medium text-[#111827] transition-colors hover:border-[#111827]"
                    >
                        <span class="truncate">{{ $srv->short_name }}</span>
                        <span class="font-mono-num shrink-0 rounded-full px-2.5 py-0.5 text-[0.72rem] font-semibold {{ $srv->official_fee === 0 ? 'bg-[#E6F4EC] text-[#005A30]' : 'bg-[#F3F2F1] text-[#6B7280]' }}">
                            {{ $srv->official_fee === 0 ? 'Rp 0' : 'Rp ' . number_format($srv->official_fee, 0, ',', '.') }}
                        </span>
                    </a>
                @endforeach
            </div>
        </div>

        <!-- DOCUMENT EXAMPLE PREVIEW MODAL / BOTTOM-SHEET (For Everyday Citizens) -->
        <div
            x-show="previewOpen"
            x-cloak
            x-transition.opacity.duration.150ms
            @keydown.escape.window="previewOpen = false"
            class="fixed inset-0 z-[60] flex items-end justify-center bg-black/50 p-0 backdrop-blur-xs sm:items-center sm:p-4"
        >
            <div
                @click.outside="previewOpen = false"
                class="max-h-[90dvh] w-full max-w-md overflow-y-auto rounded-t-3xl bg-white p-5 pb-7 shadow-2xl sm:rounded-2xl sm:p-6"
            >
                <!-- Header -->
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <span class="inline-block rounded-md bg-[#E6F4EC] px-2 py-0.5 text-[0.68rem] font-bold text-[#005A30] uppercase">Contoh Bentuk Berkas</span>
                        <h3 class="mt-1.5 text-[1.05rem] font-bold text-[#111827]" x-text="previewDoc.title"></h3>
                    </div>
                    <button
                        type="button"
                        @click="previewOpen = false"
                        aria-label="Tutup pratinjau"
                        class="flex h-8 w-8 items-center justify-center rounded-full bg-[#F3F2F1] text-[#111827] hover:bg-black/10"
                    >
                        <i data-lucide="x" class="h-4 w-4"></i>
                    </button>
                </div>

                <!-- Realistic Visual Document Illustration Card -->
                <div class="mt-4 overflow-hidden rounded-2xl border border-black/10 bg-[#F3F2F1] p-4">
                    <!-- ID Card style (KTP / SIM / NPWP) -->
                    <template x-if="previewDoc.visual === 'card'">
                        <div class="mx-auto max-w-[18rem] rounded-xl border border-sky-300 bg-gradient-to-br from-sky-100 via-sky-50 to-white p-3.5 shadow-sm">
                            <div class="border-b border-sky-200 pb-1.5 text-center">
                                <p class="text-[0.6rem] font-extrabold tracking-[0.08em] text-sky-900 uppercase" x-text="previewDoc.badge"></p>
                                <p class="text-[0.55rem] font-semibold text-sky-700">REPUBLIK INDONESIA</p>
                            </div>
                            <div class="mt-2.5 flex items-center gap-3">
                                <div class="flex-1 space-y-1.5">
                                    <div class="h-2.5 w-28 rounded bg-sky-900/20"></div>
                                    <div class="h-2 w-24 rounded bg-sky-900/15"></div>
                                    <div class="h-2 w-20 rounded bg-sky-900/15"></div>
                                    <div class="h-2 w-24 rounded bg-sky-900/15"></div>
                                </div>
                                <div class="flex h-16 w-12 shrink-0 flex-col items-center justify-end overflow-hidden rounded bg-red-600/85 pt-2">
                                    <div class="h-4 w-4 rounded-full bg-white/90"></div>
                                    <div class="mt-1 h-6 w-8 rounded-t-full bg-white/90"></div>
                                </div>
                            </div>
                        </div>
                    </template>

                    <!-- Pasfoto style -->
                    <template x-if="previewDoc.visual === 'photo'">
                        <div class="mx-auto flex max-w-[14rem] items-center justify-center gap-4 py-2">
                            <div class="flex h-28 w-22 flex-col items-center justify-end overflow-hidden rounded-lg border-2 border-white bg-red-600 shadow-md">
                                <div class="h-7 w-7 rounded-full bg-amber-100"></div>
                                <div class="mt-1 h-11 w-14 rounded-t-2xl bg-slate-900"></div>
                            </div>
                            <div class="text-[0.72rem] text-[#6B7280] space-y-1">
                                <p class="font-bold text-[#111827]">Latar Polos</p>
                                <p>Baju rapi/berkerah</p>
                                <p>Wajah menghadap depan</p>
                                <p>Tidak pakai kacamata hitam</p>
                            </div>
                        </div>
                    </template>

                    <!-- Official Letter / A4 Document style (KK, Surat Kehilangan, SKCK, Surat Pernyataan) -->
                    <template x-if="previewDoc.visual === 'document'">
                        <div class="mx-auto max-w-[16rem] rounded-lg border border-black/15 bg-white p-4 shadow-sm">
                            <div class="flex items-center justify-between border-b-2 border-[#111827] pb-2">
                                <div class="h-5 w-5 rounded-full bg-[#E8F1FA] border border-[#111827]/30"></div>
                                <div class="flex-1 px-2 text-center">
                                    <p class="text-[0.58rem] font-extrabold tracking-[0.06em] text-[#111827] uppercase" x-text="previewDoc.badge"></p>
                                    <div class="mx-auto mt-1 h-1.5 w-24 rounded bg-black/15"></div>
                                </div>
                                <div class="h-5 w-5"></div>
                            </div>
                            <div class="mt-3 space-y-1.5">
                                <div class="h-2 w-full rounded bg-black/10"></div>
                                <div class="h-2 w-5/6 rounded bg-black/10"></div>
                                <div class="h-2 w-4/6 rounded bg-black/10"></div>
                            </div>
                            <div class="mt-4 flex items-end justify-between">
                                <span class="rounded bg-[#E6F4EC] px-1.5 py-0.5 text-[0.55rem] font-bold text-[#005A30]">STEMPEL / QR RESMI</span>
                                <div class="text-right">
                                    <div class="ml-auto h-4 w-12 rounded border-b border-black/30"></div>
                                    <p class="mt-0.5 text-[0.52rem] text-[#6B7280]">Tanda Tangan</p>
                                </div>
                            </div>
                        </div>
                    </template>
                </div>

                <!-- Practical Citizen Tips -->
                <div class="mt-4 space-y-2">
                    <p class="text-[0.75rem] font-bold tracking-[0.04em] text-[#6B7280] uppercase">Yang Perlu Diperhatikan:</p>
                    <ul class="space-y-1.5 text-[0.82rem] text-[#111827]">
                        <template x-for="tip in previewDoc.tips" :key="tip">
                            <li class="flex items-start gap-2">
                                <span class="mt-1 h-1.5 w-1.5 shrink-0 rounded-full bg-[#111827]"></span>
                                <span x-text="tip"></span>
                            </li>
                        </template>
                    </ul>
                    <p x-show="previewDoc.detail" class="mt-2 rounded-xl bg-[#F3F2F1] px-3 py-2 text-[0.78rem] text-[#6B7280]" x-text="previewDoc.detail"></p>
                </div>

                <div class="mt-5 flex items-center gap-2">
                    <a href="{{ route('inspector') }}" class="btn-lime flex-1 py-2.5 text-[0.82rem]">
                        Cek Kualitas Foto Saya
                    </a>
                    <button
                        type="button"
                        @click="previewOpen = false"
                        class="rounded-lg border border-black/15 px-4 py-2.5 text-[0.82rem] font-semibold text-[#111827] hover:bg-gray-50"
                    >
                        Tutup
                    </button>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('diagnoseWorkspace', () => ({
            activeStage: 0,
            activePanel: 'syarat',
            previewOpen: false,
            previewDoc: {
                title: '',
                badge: 'DOKUMEN RESMI',
                visual: 'document',
                detail: '',
                tips: [],
            },

            selectStage(index) {
                this.activeStage = index;
                this.activePanel = 'syarat';
            },

            openDocPreview(label, detail) {
                const lower = (label || '').toLowerCase();
                let visual = 'document';
                let badge = 'DOKUMEN RESMI A4';
                let tips = [
                    'Pastikan seluruh tulisan, nomor surat, dan tanda tangan/QR terbaca jelas.',
                    'Bawa dokumen asli sekaligus 1–2 lembar fotokopi rapi jika diminta di loket.',
                    'Jika perlu diunggah online, cek ketajaman & ukuran file dulu di menu Cek Berkas.',
                ];

                if (lower.includes('ktp') || lower.includes('sim') || lower.includes('stnk') || lower.includes('npwp')) {
                    visual = 'card';
                    badge = lower.includes('sim') ? 'SURAT IZIN MENGEMUDI' : (lower.includes('stnk') ? 'STNK KENDARAAN' : 'KARTU IDENTITAS (e-KTP)');
                    tips = [
                        'Foto dalam posisi mendatar, semua 4 sudut kartu harus terlihat utuh.',
                        'Hindari pantulan lampu/flash tepat di atas NIK atau foto wajah.',
                        'Pastikan kartu masih terbaca jelas dan tidak patah di bagian nomor identitas.',
                    ];
                } else if (lower.includes('pasfoto') || lower.includes('pas foto') || lower.includes('foto')) {
                    visual = 'photo';
                    badge = 'PASFOTO RESMI';
                    tips = [
                        'Gunakan pakaian rapi berkerah dengan latar belakang polos (merah/biru sesuai ketentuan).',
                        'Wajah menghadap lurus ke kamera, pencahayaan merata tanpa bayangan gelap.',
                        'Ukuran file digital ideal ≤ 200 KB (format JPG) agar tidak ditolak portal.',
                    ];
                } else if (lower.includes('kk') || lower.includes('keluarga')) {
                    visual = 'document';
                    badge = 'KARTU KELUARGA (KK)';
                    tips = [
                        'KK terbaru sudah memakai kertas HVS A4 dengan QR Code (tidak perlu legalisir).',
                        'Pastikan nama, NIK, dan alamat pada KK sama persis dengan dokumen lain.',
                        'Foto/scan dari atas secara tegak lurus agar tabel anggota keluarga tidak miring.',
                    ];
                } else if (lower.includes('kehilangan') || lower.includes('polsek') || lower.includes('skck')) {
                    visual = 'document';
                    badge = lower.includes('skck') ? 'SKCK KEPOLISIAN' : 'SURAT KETERANGAN KEHILANGAN';
                    tips = [
                        'Periksa kembali nomor dokumen yang hilang sebelum meninggalkan loket Polsek.',
                        'Pastikan ada cap basah atau tanda tangan petugas yang berwenang.',
                        'Simpan foto cadangannya di HP sebelum menyerahkan lembar asli di loket berikutnya.',
                    ];
                }

                this.previewDoc = { title: label, badge, visual, detail, tips };
                this.previewOpen = true;
            },
        }));

        Alpine.data('serviceChecklist', (storageKey, total) => ({
            checked: [],
            init() {
                try {
                    const saved = JSON.parse(localStorage.getItem(storageKey) || '[]');
                    if (Array.isArray(saved)) this.checked = saved;
                } catch {
                    this.checked = [];
                }
            },
            isChecked(idx) {
                return this.checked.includes(idx);
            },
            toggle(idx) {
                if (this.checked.includes(idx)) {
                    this.checked = this.checked.filter(i => i !== idx);
                } else {
                    this.checked.push(idx);
                }
                localStorage.setItem(storageKey, JSON.stringify(this.checked));
            },
            get checkedCount() {
                return this.checked.length;
            },
            get progress() {
                return total > 0 ? Math.round((this.checked.length / total) * 100) : 0;
            }
        }));
    });
</script>
@endpush
