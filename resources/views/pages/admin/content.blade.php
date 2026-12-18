@extends('layouts.admin')

@section('title', 'Konten, Tarif & Syarat - SAKPINTU')

@section('content')
    @php
        $servicesPayload = $services->map(function ($svc) {
            $reqs = is_array($svc->requirements)
                ? collect($svc->requirements)->map(fn ($r) => is_array($r) ? (string) ($r['label'] ?? '') : (string) $r)->filter()->values()->all()
                : [];

            return [
                'id' => $svc->id,
                'name' => $svc->name,
                'short_name' => $svc->short_name,
                'category' => $svc->category,
                'agency' => $svc->agency,
                'official_fee' => (int) $svc->official_fee,
                'formatted_fee' => $svc->formatted_fee,
                'fee_note' => (string) $svc->fee_note,
                'legal_basis' => (string) $svc->legal_basis,
                'sla_estimate' => (string) $svc->sla_estimate,
                'anti_pungli_tip' => (string) $svc->anti_pungli_tip,
                'requirements' => $reqs,
                'verified_at' => $svc->verified_at?->format('d M Y') ?? '-',
                'update_url' => route('admin.content.service.update', $svc),
                'destroy_url' => route('admin.content.service.destroy', $svc),
                'search' => mb_strtolower($svc->name . ' ' . $svc->short_name . ' ' . $svc->agency . ' ' . $svc->category),
            ];
        })->values();
    @endphp

    <section
        x-data="{
            tab: 'tarif',
            q: '',
            eduCategory: 'all',
            services: @js($servicesPayload),
            addServiceOpen: false,
            drawerOpen: false,
            editing: null,
            reqList: [],
            mpasporKb: {{ (int) $settings['compress_limit_mpaspor_kb'] }},
            ossKb: {{ (int) $settings['compress_limit_oss_skck_kb'] }},
            arsipKb: {{ (int) $settings['compress_limit_arsip_a4_kb'] }},

            filteredServices() {
                const s = this.q.trim().toLowerCase();
                return this.services.filter((item) => !s || item.search.includes(s));
            },

            openEditor(svc) {
                this.editing = JSON.parse(JSON.stringify(svc));
                this.reqList = svc.requirements.length ? [...svc.requirements] : [''];
                this.drawerOpen = true;
            },

            addReq() {
                this.reqList.push('');
            },

            removeReq(idx) {
                if (this.reqList.length > 1) this.reqList.splice(idx, 1);
            }
        }"
        class="space-y-5"
    >
        <!-- 1. Top KPI Cards -->
        <div class="grid grid-cols-2 gap-3 lg:grid-cols-4">
            <div class="rounded-2xl border border-black/[0.06] bg-white p-4 shadow-2xs">
                <div class="flex items-center justify-between">
                    <span class="text-[0.68rem] font-bold tracking-wider text-[#6B7280] uppercase">Layanan &amp; Tarif</span>
                    <span class="flex h-8 w-8 items-center justify-center rounded-xl bg-[#EDF7F2] text-[#0B5338]">
                        <i data-lucide="banknote" class="h-4 w-4"></i>
                    </span>
                </div>
                <p class="font-mono-num mt-2 text-[1.5rem] leading-none font-extrabold text-[#111827]">{{ $services->count() }}</p>
                <p class="mt-1 text-[0.7rem] text-[#6B7280]">Aturan PNBP &amp; Cek Syarat</p>
            </div>

            <div class="rounded-2xl border border-black/[0.06] bg-white p-4 shadow-2xs">
                <div class="flex items-center justify-between">
                    <span class="text-[0.68rem] font-bold tracking-wider text-[#6B7280] uppercase">Modul Edukasi</span>
                    <span class="flex h-8 w-8 items-center justify-center rounded-xl bg-sky-50 text-sky-700">
                        <i data-lucide="book-open" class="h-4 w-4"></i>
                    </span>
                </div>
                <p class="font-mono-num mt-2 text-[1.5rem] leading-none font-extrabold text-[#111827]">{{ count($educationModules) }}</p>
                <p class="mt-1 text-[0.7rem] text-[#6B7280]">Terhubung ke Saka AI KB</p>
            </div>

            <div class="rounded-2xl border border-black/[0.06] bg-white p-4 shadow-2xs">
                <div class="flex items-center justify-between">
                    <span class="text-[0.68rem] font-bold tracking-wider text-[#6B7280] uppercase">Template Surat A4</span>
                    <span class="flex h-8 w-8 items-center justify-center rounded-xl bg-amber-50 text-amber-700">
                        <i data-lucide="file-text" class="h-4 w-4"></i>
                    </span>
                </div>
                <p class="font-mono-num mt-2 text-[1.5rem] leading-none font-extrabold text-[#111827]">{{ count($letterTemplates) }}</p>
                <p class="mt-1 text-[0.7rem] text-[#6B7280]">Aktif di Studio Surat</p>
            </div>

            <div class="rounded-2xl border border-[#DCE6DF] bg-[#F4F8F5] p-4 shadow-2xs">
                <div class="flex items-center justify-between">
                    <span class="text-[0.68rem] font-bold tracking-wider text-[#0B5338] uppercase">Kompresi Berkas</span>
                    <span class="flex h-8 w-8 items-center justify-center rounded-xl bg-[#E6F4EC] text-[#0B5338]">
                        <i data-lucide="file-sliders" class="h-4 w-4"></i>
                    </span>
                </div>
                <p class="font-mono-num mt-2 text-[1.1rem] leading-none font-extrabold text-[#0B5338]">{{ $settings['compress_limit_mpaspor_kb'] }} / {{ $settings['compress_limit_oss_skck_kb'] }} KB</p>
                <p class="mt-1 text-[0.7rem] text-[#505A5F]">M-Paspor · OSS/SKCK</p>
            </div>
        </div>

        <!-- 2. Segmented Tab Bar + Search -->
        <div class="flex flex-col gap-3 rounded-2xl border border-black/[0.06] bg-white p-3.5 shadow-2xs sm:flex-row sm:items-center sm:justify-between">
            <div class="scrollbar-none flex gap-1 overflow-x-auto rounded-xl bg-[#F4F5F7] p-1">
                <button type="button" @click="tab = 'tarif'" :class="tab === 'tarif' ? 'bg-white text-[#111827] shadow-2xs font-bold' : 'text-[#6B7280] font-semibold'" class="shrink-0 rounded-lg px-3.5 py-2 text-[0.78rem] transition-all">
                    Tarif &amp; Syarat ({{ $services->count() }})
                </button>
                <button type="button" @click="tab = 'edukasi'" :class="tab === 'edukasi' ? 'bg-white text-[#111827] shadow-2xs font-bold' : 'text-[#6B7280] font-semibold'" class="shrink-0 rounded-lg px-3.5 py-2 text-[0.78rem] transition-all">
                    Modul Edukasi ({{ count($educationModules) }})
                </button>
                <button type="button" @click="tab = 'surat'" :class="tab === 'surat' ? 'bg-white text-[#111827] shadow-2xs font-bold' : 'text-[#6B7280] font-semibold'" class="shrink-0 rounded-lg px-3.5 py-2 text-[0.78rem] transition-all">
                    Surat A4 &amp; Kompresi
                </button>
            </div>

            <div x-show="tab === 'tarif'" class="flex flex-wrap items-center gap-2">
                <div class="flex flex-1 items-center gap-2 rounded-xl border border-black/12 bg-[#FAFAF7] px-3 py-1.5 sm:w-64">
                    <i data-lucide="search" class="h-4 w-4 shrink-0 text-[#9CA3AF]"></i>
                    <input type="search" x-model="q" placeholder="Cari layanan atau instansi..." class="w-full border-0 bg-transparent text-[16px] text-[#111827] focus:outline-none sm:text-[0.8rem]">
                </div>
                <button type="button" @click="addServiceOpen = true" class="btn-gov min-h-[38px] px-3.5 py-1.5 text-[0.76rem] font-bold">
                    <i data-lucide="plus" class="h-4 w-4"></i>
                    <span>Tambah Layanan</span>
                </button>
            </div>
        </div>

        <!-- TAB 1: CLEAN DATA TABLE FOR TARIF & SYARAT (Opens Slide-Over Drawer) -->
        <div x-show="tab === 'tarif'" class="overflow-hidden rounded-2xl border border-black/[0.06] bg-white shadow-2xs">
            <div class="overflow-x-auto">
                <table class="w-full min-w-[760px] text-left text-[0.82rem]">
                    <thead class="border-b border-black/[0.06] bg-[#FAFAF7] text-[0.68rem] font-bold tracking-wider text-[#6B7280] uppercase">
                        <tr>
                            <th class="px-5 py-3.5">Layanan Publik</th>
                            <th class="px-4 py-3.5">Tarif Resmi</th>
                            <th class="px-4 py-3.5">Dasar Hukum</th>
                            <th class="px-4 py-3.5">Estimasi SLA</th>
                            <th class="px-4 py-3.5">Syarat</th>
                            <th class="px-5 py-3.5 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-black/[0.05]">
                        <template x-for="svc in filteredServices()" :key="svc.id">
                            <tr class="transition-colors hover:bg-[#FAFAF7]">
                                <td class="px-5 py-3.5">
                                    <p class="font-extrabold text-[#111827]" x-text="svc.name"></p>
                                    <p class="mt-0.5 text-[0.72rem] text-[#6B7280]" x-text="svc.agency + ' · ' + svc.category"></p>
                                </td>
                                <td class="px-4 py-3.5">
                                    <span
                                        class="font-mono-num inline-flex rounded-full px-2.5 py-0.5 text-[0.72rem] font-bold"
                                        :class="svc.official_fee === 0 ? 'bg-emerald-100 text-emerald-900' : 'bg-[#F4F5F7] text-[#111827]'"
                                        x-text="svc.formatted_fee"
                                    ></span>
                                </td>
                                <td class="max-w-[220px] truncate px-4 py-3.5 text-[0.76rem] text-[#4B5563]" x-text="svc.legal_basis"></td>
                                <td class="px-4 py-3.5 text-[0.76rem] font-medium text-[#374151]" x-text="svc.sla_estimate"></td>
                                <td class="px-4 py-3.5">
                                    <span class="font-mono-num rounded-lg bg-[#FAFAF7] px-2 py-0.5 text-[0.72rem] font-semibold text-[#4B5563]" x-text="svc.requirements.length + ' berkas'"></span>
                                </td>
                                <td class="px-5 py-3.5 text-right">
                                    <button
                                        type="button"
                                        @click="openEditor(svc)"
                                        class="inline-flex items-center gap-1.5 rounded-xl border border-[#C3E3D1] bg-[#EDF7F2] px-3 py-1.5 text-[0.74rem] font-bold text-[#0B5338] transition-colors hover:bg-[#0B5338] hover:text-white"
                                    >
                                        <i data-lucide="pencil" class="h-3.5 w-3.5"></i>
                                        <span>Kelola</span>
                                    </button>
                                </td>
                            </tr>
                        </template>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- TAB 2: MODUL PUSAT EDUKASI -->
        <div x-show="tab === 'edukasi'" x-cloak class="grid grid-cols-1 gap-4 md:grid-cols-2 xl:grid-cols-3">
            @foreach ($educationModules as $mod)
                <article class="flex flex-col justify-between rounded-2xl border border-black/[0.06] bg-white p-5 shadow-2xs transition-shadow hover:shadow-md">
                    <div>
                        <div class="flex items-center justify-between gap-2">
                            <span class="rounded-full bg-[#EDF7F2] px-2.5 py-0.5 text-[0.65rem] font-bold text-[#0B5338] uppercase">{{ $mod['category'] ?? 'Edukasi' }}</span>
                            <span class="font-mono-num inline-flex items-center gap-1 text-[0.7rem] text-[#6B7280]">
                                <i data-lucide="clock" class="h-3 w-3"></i>
                                {{ $mod['duration'] ?? '5 mnt' }}
                            </span>
                        </div>
                        <h3 class="mt-3 text-[0.94rem] leading-snug font-extrabold text-[#111827]">{{ $mod['title'] }}</h3>
                        <p class="mt-1.5 line-clamp-2 text-[0.78rem] leading-relaxed text-[#6B7280]">{{ $mod['summary'] ?? '' }}</p>
                    </div>
                    <div class="mt-4 flex items-center justify-between border-t border-black/[0.05] pt-3 text-[0.74rem]">
                        <span class="inline-flex items-center gap-1.5 font-semibold text-emerald-700">
                            <span class="h-2 w-2 rounded-full bg-emerald-500"></span>
                            Sinkron Saka AI KB
                        </span>
                        <a href="{{ route('edukasi.show', $mod['slug']) }}" target="_blank" class="inline-flex items-center gap-1 font-bold text-[#0B5338] hover:underline">
                            <span>Pratinjau</span>
                            <i data-lucide="external-link" class="h-3.5 w-3.5"></i>
                        </a>
                    </div>
                </article>
            @endforeach
        </div>

        <!-- TAB 3: SURAT A4 & PRESET KOMPRESI BERKAS -->
        <div x-show="tab === 'surat'" x-cloak class="grid grid-cols-1 gap-5 lg:grid-cols-12">
            <!-- Compression Presets with Interactive Sliders -->
            <form action="{{ route('admin.content.compression.update') }}" method="POST" class="space-y-4 rounded-2xl border border-black/[0.06] bg-white p-5 shadow-2xs lg:col-span-5">
                @csrf
                <div class="flex items-center gap-2.5 border-b border-black/[0.05] pb-3">
                    <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-[#EDF7F2] text-[#0B5338]">
                        <i data-lucide="file-sliders" class="h-4.5 w-4.5"></i>
                    </span>
                    <div>
                        <h3 class="text-[0.94rem] font-extrabold text-[#111827]">Batas Kompresi Inspektor Berkas</h3>
                        <p class="text-[0.72rem] text-[#6B7280]">Standar maksimal ukuran file hasil kompresi warga.</p>
                    </div>
                </div>

                <div class="space-y-4">
                    <div class="rounded-xl border border-black/[0.06] bg-[#FAFAF7] p-3.5">
                        <div class="flex items-center justify-between">
                            <label class="text-[0.76rem] font-bold text-[#111827]">M-Paspor (Imigrasi)</label>
                            <span class="font-mono-num rounded-full bg-[#EDF7F2] px-2.5 py-0.5 text-[0.72rem] font-extrabold text-[#0B5338]" x-text="'≤ ' + mpasporKb + ' KB'"></span>
                        </div>
                        <input type="range" min="100" max="1000" step="50" x-model.number="mpasporKb" class="mt-2 w-full accent-[#0B5338]">
                        <input type="hidden" name="compress_limit_mpaspor_kb" :value="mpasporKb">
                    </div>

                    <div class="rounded-xl border border-black/[0.06] bg-[#FAFAF7] p-3.5">
                        <div class="flex items-center justify-between">
                            <label class="text-[0.76rem] font-bold text-[#111827]">OSS / SKCK Online</label>
                            <span class="font-mono-num rounded-full bg-[#EDF7F2] px-2.5 py-0.5 text-[0.72rem] font-extrabold text-[#0B5338]" x-text="'≤ ' + ossKb + ' KB'"></span>
                        </div>
                        <input type="range" min="200" max="2000" step="50" x-model.number="ossKb" class="mt-2 w-full accent-[#0B5338]">
                        <input type="hidden" name="compress_limit_oss_skck_kb" :value="ossKb">
                    </div>

                    <div class="rounded-xl border border-black/[0.06] bg-[#FAFAF7] p-3.5">
                        <div class="flex items-center justify-between">
                            <label class="text-[0.76rem] font-bold text-[#111827]">Arsip Dokumen A4</label>
                            <span class="font-mono-num rounded-full bg-[#EDF7F2] px-2.5 py-0.5 text-[0.72rem] font-extrabold text-[#0B5338]" x-text="'≤ ' + arsipKb + ' KB'"></span>
                        </div>
                        <input type="range" min="500" max="5000" step="100" x-model.number="arsipKb" class="mt-2 w-full accent-[#0B5338]">
                        <input type="hidden" name="compress_limit_arsip_a4_kb" :value="arsipKb">
                    </div>
                </div>

                <button type="submit" class="btn-gov min-h-[42px] w-full px-4 py-2 text-[0.82rem] font-bold">
                    Simpan Batas Kompresi
                </button>
            </form>

            <!-- 4 Official Letter Templates -->
            <div class="space-y-3 rounded-2xl border border-black/[0.06] bg-white p-5 shadow-2xs lg:col-span-7">
                <div class="flex items-center justify-between border-b border-black/[0.05] pb-3">
                    <div>
                        <h3 class="text-[0.96rem] font-extrabold text-[#111827]">4 Template Surat Resmi A4</h3>
                        <p class="mt-0.5 text-[0.74rem] text-[#6B7280]">Tersedia di Studio Surat warga dan siap cetak PDF A4.</p>
                    </div>
                    <a href="{{ route('studio') }}" target="_blank" class="inline-flex items-center gap-1.5 rounded-xl border border-[#C3E3D1] bg-[#EDF7F2] px-3 py-1.5 text-[0.74rem] font-bold text-[#0B5338] hover:bg-[#0B5338] hover:text-white">
                        <span>Buka Studio</span>
                        <i data-lucide="external-link" class="h-3.5 w-3.5"></i>
                    </a>
                </div>

                <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                    @foreach ($letterTemplates as $tpl)
                        <div class="flex flex-col justify-between rounded-2xl border border-black/[0.06] bg-[#FAFAF7] p-4">
                            <div>
                                <div class="flex items-center justify-between">
                                    <span class="flex h-8 w-8 items-center justify-center rounded-xl bg-white text-[#0B5338] shadow-2xs">
                                        <i data-lucide="file-text" class="h-4 w-4"></i>
                                    </span>
                                    <span class="rounded-full bg-emerald-100 px-2 py-0.5 text-[0.64rem] font-bold text-emerald-900">Aktif</span>
                                </div>
                                <p class="mt-2.5 text-[0.86rem] font-extrabold text-[#111827]">{{ $tpl['title'] }}</p>
                                <p class="mt-1 text-[0.74rem] leading-relaxed text-[#6B7280]">{{ $tpl['desc'] }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- SLIDE-OVER EDITOR DRAWER FOR TARIF & SYARAT -->
        <div x-show="drawerOpen" x-cloak class="fixed inset-0 z-[95] flex justify-end">
            <div @click="drawerOpen = false" x-transition.opacity class="fixed inset-0 bg-[#111827]/45 backdrop-blur-[2px]"></div>

            <div
                x-show="drawerOpen"
                x-transition:enter="transition ease-out duration-200"
                x-transition:enter-start="translate-x-full"
                x-transition:enter-end="translate-x-0"
                x-transition:leave="transition ease-in duration-150"
                x-transition:leave-start="translate-x-0"
                x-transition:leave-end="translate-x-full"
                class="relative z-10 flex h-full w-full max-w-xl flex-col bg-white shadow-2xl"
            >
                <template x-if="editing">
                    <form :action="editing.update_url" method="POST" class="flex h-full flex-col">
                        @csrf
                        <div class="flex items-center justify-between border-b border-black/[0.06] bg-[#FAFAF7] px-5 py-4">
                            <div class="min-w-0">
                                <p class="text-[0.68rem] font-bold tracking-wider text-[#0B5338] uppercase" x-text="editing.agency + ' · ' + editing.category"></p>
                                <h2 class="truncate text-[1.02rem] font-extrabold text-[#111827]" x-text="editing.name"></h2>
                            </div>
                            <button type="button" @click="drawerOpen = false" class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-white text-[#4B5563] ring-1 ring-black/10 hover:bg-[#F3F4F6]">&times;</button>
                        </div>

                        <div class="flex-1 space-y-4 overflow-y-auto p-5">
                            <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                                <div>
                                    <label class="block text-[0.74rem] font-bold text-[#374151]">Tarif Resmi PNBP (Rp)</label>
                                    <input type="number" name="official_fee" min="0" x-model.number="editing.official_fee" required class="font-mono-num mt-1 w-full rounded-xl border border-black/15 px-3.5 py-2 text-[16px] font-bold sm:text-[0.86rem]">
                                </div>
                                <div>
                                    <label class="block text-[0.74rem] font-bold text-[#374151]">Estimasi SLA</label>
                                    <input type="text" name="sla_estimate" x-model="editing.sla_estimate" required class="mt-1 w-full rounded-xl border border-black/15 px-3.5 py-2 text-[16px] sm:text-[0.84rem]">
                                </div>
                            </div>

                            <div>
                                <label class="block text-[0.74rem] font-bold text-[#374151]">Dasar Hukum (UU / PP / Perpol)</label>
                                <input type="text" name="legal_basis" x-model="editing.legal_basis" required class="mt-1 w-full rounded-xl border border-black/15 px-3.5 py-2 text-[16px] sm:text-[0.84rem]">
                            </div>

                            <div>
                                <label class="block text-[0.74rem] font-bold text-[#374151]">Catatan Tarif</label>
                                <input type="text" name="fee_note" x-model="editing.fee_note" required class="mt-1 w-full rounded-xl border border-black/15 px-3.5 py-2 text-[16px] sm:text-[0.84rem]">
                            </div>

                            <div>
                                <label class="block text-[0.74rem] font-bold text-[#374151]">Tips Anti-Pungli</label>
                                <textarea name="anti_pungli_tip" rows="2" x-model="editing.anti_pungli_tip" required class="mt-1 w-full rounded-xl border border-black/15 px-3.5 py-2 text-[16px] sm:text-[0.82rem]"></textarea>
                            </div>

                            <!-- Interactive Checklist Builder for Requirements -->
                            <div class="rounded-2xl border border-black/[0.07] bg-[#FAFAF7] p-4">
                                <div class="mb-2.5 flex items-center justify-between">
                                    <label class="text-[0.76rem] font-extrabold text-[#111827]">Daftar Persyaratan Berkas</label>
                                    <button type="button" @click="addReq()" class="rounded-lg bg-[#EDF7F2] px-2.5 py-1 text-[0.7rem] font-bold text-[#0B5338] hover:bg-[#0B5338] hover:text-white">+ Tambah Syarat</button>
                                </div>
                                <div class="space-y-2">
                                    <template x-for="(item, idx) in reqList" :key="idx">
                                        <div class="flex items-center gap-2">
                                            <span class="font-mono-num w-5 text-center text-[0.72rem] font-bold text-[#9CA3AF]" x-text="idx + 1"></span>
                                            <input type="text" x-model="reqList[idx]" placeholder="Nama berkas syarat..." class="flex-1 rounded-xl border border-black/12 bg-white px-3 py-1.5 text-[16px] sm:text-[0.8rem]">
                                            <button type="button" @click="removeReq(idx)" aria-label="Hapus syarat" class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg text-[#9CA3AF] hover:bg-red-50 hover:text-red-700">&times;</button>
                                        </div>
                                    </template>
                                </div>
                                <input type="hidden" name="requirements_text" :value="reqList.filter(Boolean).join('\n')">
                            </div>
                        </div>

                        <div class="flex flex-wrap items-center justify-between gap-2 border-t border-black/[0.06] bg-[#FAFAF7] px-5 py-3.5">
                            <button
                                type="button"
                                @click="if (confirm('Hapus layanan publik ini dari katalog?')) $refs.deleteServiceForm.submit()"
                                class="inline-flex items-center gap-1 rounded-xl border border-red-200 bg-red-50 px-3 py-2 text-[0.74rem] font-bold text-red-700 hover:bg-red-100"
                            >
                                <i data-lucide="trash-2" class="h-3.5 w-3.5"></i>
                                <span>Hapus</span>
                            </button>
                            <div class="flex items-center gap-2">
                                <button type="button" @click="drawerOpen = false" class="rounded-xl border border-black/12 bg-white px-4 py-2 text-[0.8rem] font-bold text-[#4B5563]">Batal</button>
                                <button type="submit" class="btn-gov px-5 py-2 text-[0.8rem] font-bold">Simpan Perubahan</button>
                            </div>
                        </div>
                    </form>
                </template>
                <form x-ref="deleteServiceForm" :action="editing ? editing.destroy_url : ''" method="POST" class="hidden">
                    @csrf
                    @method('DELETE')
                </form>
            </div>
        </div>

        <!-- MODAL: + TAMBAH LAYANAN PUBLIK BARU -->
        <div x-show="addServiceOpen" x-cloak role="dialog" aria-modal="true" class="fixed inset-0 z-[95] flex items-center justify-center bg-[#111827]/50 p-3 backdrop-blur-xs">
            <div @click.outside="addServiceOpen = false" class="max-h-[90dvh] w-full max-w-lg overflow-y-auto rounded-2xl bg-white p-5 shadow-2xl">
                <div class="mb-4 flex items-center justify-between border-b border-black/[0.06] pb-3">
                    <h2 class="text-[0.98rem] font-extrabold text-[#111827]">Tambah Layanan Publik Baru</h2>
                    <button type="button" @click="addServiceOpen = false" class="flex h-8 w-8 items-center justify-center rounded-full bg-[#F3F4F6] text-[#4B5563]">&times;</button>
                </div>
                <form action="{{ route('admin.content.service.store') }}" method="POST" class="space-y-3">
                    @csrf
                    <div>
                        <label class="block text-[0.72rem] font-bold text-[#374151]">Nama Layanan Lengkap</label>
                        <input type="text" name="name" required placeholder="Mis. Pembuatan Kartu Identitas Anak (KIA)" class="mt-1 w-full rounded-xl border border-black/15 px-3 py-2 text-[16px] sm:text-[0.82rem]">
                    </div>
                    <div class="grid grid-cols-2 gap-2.5">
                        <div>
                            <label class="block text-[0.72rem] font-bold text-[#374151]">Nama Ringkas</label>
                            <input type="text" name="short_name" required placeholder="KIA Anak" class="mt-1 w-full rounded-xl border border-black/15 px-3 py-2 text-[16px] sm:text-[0.82rem]">
                        </div>
                        <div>
                            <label class="block text-[0.72rem] font-bold text-[#374151]">Kategori</label>
                            <input type="text" name="category" required placeholder="Kependudukan" class="mt-1 w-full rounded-xl border border-black/15 px-3 py-2 text-[16px] sm:text-[0.82rem]">
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-2.5">
                        <div>
                            <label class="block text-[0.72rem] font-bold text-[#374151]">Instansi Penyelenggara</label>
                            <input type="text" name="agency" required placeholder="Disdukcapil" class="mt-1 w-full rounded-xl border border-black/15 px-3 py-2 text-[16px] sm:text-[0.82rem]">
                        </div>
                        <div>
                            <label class="block text-[0.72rem] font-bold text-[#374151]">Tarif Resmi PNBP (Rp)</label>
                            <input type="number" name="official_fee" min="0" value="0" required class="font-mono-num mt-1 w-full rounded-xl border border-black/15 px-3 py-2 text-[16px] font-bold sm:text-[0.82rem]">
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-2.5">
                        <div>
                            <label class="block text-[0.72rem] font-bold text-[#374151]">Dasar Hukum</label>
                            <input type="text" name="legal_basis" required placeholder="UU No. 24 Tahun 2013" class="mt-1 w-full rounded-xl border border-black/15 px-3 py-2 text-[16px] sm:text-[0.82rem]">
                        </div>
                        <div>
                            <label class="block text-[0.72rem] font-bold text-[#374151]">Estimasi SLA</label>
                            <input type="text" name="sla_estimate" required placeholder="1 hari kerja" class="mt-1 w-full rounded-xl border border-black/15 px-3 py-2 text-[16px] sm:text-[0.82rem]">
                        </div>
                    </div>
                    <div>
                        <label class="block text-[0.72rem] font-bold text-[#374151]">Catatan Tarif</label>
                        <input type="text" name="fee_note" required placeholder="Gratis Rp 0 sesuai UU Adminduk" class="mt-1 w-full rounded-xl border border-black/15 px-3 py-2 text-[16px] sm:text-[0.82rem]">
                    </div>
                    <div>
                        <label class="block text-[0.72rem] font-bold text-[#374151]">Tips Anti-Pungli</label>
                        <input type="text" name="anti_pungli_tip" required placeholder="Tolak segala pungutan di luar loket resmi." class="mt-1 w-full rounded-xl border border-black/15 px-3 py-2 text-[16px] sm:text-[0.82rem]">
                    </div>
                    <div>
                        <label class="block text-[0.72rem] font-bold text-[#374151]">Daftar Syarat (1 syarat per baris)</label>
                        <textarea name="requirements_text" rows="3" placeholder="Kartu Keluarga Asli&#10;Akta Kelahiran Anak" class="mt-1 w-full rounded-xl border border-black/15 px-3 py-2 text-[16px] sm:text-[0.8rem]"></textarea>
                    </div>
                    <div class="flex justify-end gap-2 pt-2">
                        <button type="button" @click="addServiceOpen = false" class="rounded-xl border border-black/12 px-4 py-2 text-[0.8rem] font-bold text-[#4B5563]">Batal</button>
                        <button type="submit" class="btn-gov px-5 py-2 text-[0.8rem] font-bold">Simpan Layanan</button>
                    </div>
                </form>
            </div>
        </div>
    </section>
@endsection
