@extends('layouts.warga')

@section('title', 'Buat Tiket Laporan Resmi - SAKPINTU')

@section('content')
    <div
        x-data="{
            offices: @js($offices->map(fn ($o) => ['id' => $o->id, 'name' => $o->name, 'city' => $o->city])->values()),
            services: @js($services->map(fn ($s) => ['id' => $s->id, 'fee' => (int) $s->official_fee])->values()),
            selectedServiceId: '{{ old('civic_service_id', $selectedServiceId ?? $services->first()?->id ?? '') }}',
            amountAsked: @js((string) old('amount_asked', '')),
            selectedOfficeId: '{{ old('public_office_id', $selectedOfficeId ?? '') }}',
            officeName: @js(old('office_name', '')),
            officeQuery: @js(old('office_name', '')),
            officeDropdownOpen: false,
            city: @js(old('city', 'Semarang')),
            anonymousMode: false,
            reporterName: @js(old('reporter_name', auth()->user()?->name ?? 'Warga Pelapor')),
            selectedFileName: '',
            init() {
                if (this.selectedOfficeId) this.onOfficeSelect();
            },
            officialFee() {
                const srv = this.services.find(s => String(s.id) === String(this.selectedServiceId));
                return srv ? Number(srv.fee) : 0;
            },
            pungliDelta() {
                if (this.amountAsked === '' || isNaN(Number(this.amountAsked))) return null;
                return Math.max(0, Number(this.amountAsked) - this.officialFee());
            },
            formatRupiah(n) {
                return 'Rp ' + Number(n).toLocaleString('id-ID');
            },
            onOfficeSelect() {
                const found = this.offices.find(o => String(o.id) === String(this.selectedOfficeId));
                if (found) {
                    this.officeName = found.name;
                    this.officeQuery = found.name;
                    this.city = found.city;
                }
            },
            filteredOffices() {
                const q = (this.officeQuery || '').trim().toLowerCase();
                if (!q) return this.offices.slice(0, 6);
                return this.offices.filter(o =>
                    o.name.toLowerCase().includes(q) || o.city.toLowerCase().includes(q)
                ).slice(0, 8);
            },
            pickOffice(off) {
                this.selectedOfficeId = String(off.id);
                this.officeName = off.name;
                this.officeQuery = off.name;
                this.city = off.city;
                this.officeDropdownOpen = false;
            },
            onOfficeInput() {
                this.selectedOfficeId = '';
                this.officeName = this.officeQuery;
                this.officeDropdownOpen = true;
            },
            toggleAnonymous() {
                if (this.anonymousMode) {
                    this.reporterName = 'Anonim';
                } else {
                    this.reporterName = @js(auth()->user()?->name ?? '');
                }
            },
            maskedPreview() {
                if (this.anonymousMode) return 'Pelapor Anonim';
                const raw = (this.reporterName || 'Warga').trim();
                const parts = raw.split(/\s+/);
                return parts.map(p => p.length <= 1 ? p : p[0] + '*'.repeat(Math.min(5, p.length - 1))).join(' ');
            }
        }"
        class="mx-auto w-full max-w-[1280px] space-y-5 px-4 py-6 sm:px-6 lg:px-8"
    >
        <!-- Breadcrumb Navigation -->
        <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-2 text-[0.82rem] text-[#6B7280]">
            <a href="{{ route('portal.warga.tickets') }}" class="inline-flex items-center gap-1.5 font-semibold text-[#0B5338] hover:underline">
                <i data-lucide="chevron-left" class="h-4 w-4"></i>
                Kembali
            </a>
            <span class="text-black/20">|</span>
            <a href="{{ route('portal.warga.tickets') }}" class="hover:text-[#111827]">Tiket Laporan</a>
            <span>/</span>
            <span class="font-semibold text-[#111827]">Buat Laporan Baru</span>
        </nav>

        @if ($errors->any())
            <div role="alert" class="animate-fade-up rounded-2xl border border-red-200 bg-red-50 px-4 py-3 text-[0.875rem] font-semibold text-red-800">
                {{ $errors->first() }}
            </div>
        @endif

        <section class="grid grid-cols-1 items-start gap-6 lg:grid-cols-12">
            <!-- Left 7 Cols: Clean Form -->
            <div class="rounded-2xl border border-black/[0.06] bg-white p-6 shadow-2xs sm:p-7 lg:col-span-7">
                <header>
                    <h1 class="text-[1.25rem] font-bold tracking-[-0.02em] text-[#111827]">Buat Tiket Laporan Pungli Resmi</h1>
                    <p class="mt-1 text-[0.84rem] text-[#6B7280]">
                        Laporkan pungutan di luar tarif resmi negara secara aman dan terenkripsi.
                    </p>
                </header>

                <form action="{{ route('portal.warga.ticket') }}" method="POST" enctype="multipart/form-data" class="mt-6 space-y-5">
                    @csrf

                    <!-- Row 1: Reporter Name + WhatsApp -->
                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div>
                            <div class="flex items-center justify-between gap-2">
                                <label for="ticket-reporter-name" class="inline-flex items-center gap-1.5 text-[0.82rem] font-semibold text-[#111827]">
                                    <span>Nama Pelapor</span>
                                    <i data-lucide="lock" class="h-3.5 w-3.5 text-[#0B5338]"></i>
                                </label>
                                <label for="ticket-anon-toggle" class="inline-flex cursor-pointer items-center gap-1.5 text-[0.76rem] font-medium text-[#4B5563]">
                                    <input id="ticket-anon-toggle" type="checkbox" x-model="anonymousMode" @change="toggleAnonymous()" class="h-3.5 w-3.5 rounded border-black/20 accent-[#0B5338]">
                                    <span>Anonim penuh</span>
                                </label>
                            </div>
                            <input
                                id="ticket-reporter-name"
                                type="text"
                                name="reporter_name"
                                required
                                x-model="reporterName"
                                :readonly="anonymousMode"
                                placeholder="Nama Anda (atau Anonim)"
                                class="mt-1.5 h-11 w-full rounded-xl border border-black/15 bg-white px-3.5 text-[0.875rem] text-[#111827] placeholder:text-[#9CA3AF] focus:border-[#0B5338] focus:outline-none read-only:bg-[#F9FAFB]"
                            >
                            @error('reporter_name') <p class="mt-1 text-[0.74rem] text-red-600">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="ticket-reporter-contact" class="block text-[0.82rem] font-semibold text-[#111827]">
                                Kontak / WhatsApp <span class="font-normal text-[#6B7280]">(opsional)</span>
                            </label>
                            <input
                                id="ticket-reporter-contact"
                                type="text"
                                name="reporter_contact"
                                value="{{ old('reporter_contact') }}"
                                placeholder="0812-xxxx-xxxx"
                                class="mt-1.5 h-11 w-full rounded-xl border border-black/15 bg-white px-3.5 text-[0.875rem] text-[#111827] placeholder:text-[#9CA3AF] focus:border-[#0B5338] focus:outline-none"
                            >
                        </div>
                    </div>

                    <!-- Row 2: Service + Amount Asked -->
                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div>
                            <label for="ticket-service" class="block text-[0.82rem] font-semibold text-[#111827]">Jenis Layanan Publik</label>
                            <div class="relative mt-1.5">
                                <select
                                    id="ticket-service"
                                    name="civic_service_id"
                                    x-model="selectedServiceId"
                                    required
                                    class="h-11 w-full appearance-none rounded-xl border border-black/15 bg-white pr-10 pl-3.5 text-[0.875rem] text-[#111827] focus:border-[#0B5338] focus:outline-none"
                                >
                                    @foreach ($services as $srv)
                                        <option value="{{ $srv->id }}" @selected(old('civic_service_id') == $srv->id)>{{ $srv->short_name }} - Resmi {{ $srv->official_fee === 0 ? 'Rp 0' : 'Rp ' . number_format($srv->official_fee, 0, ',', '.') }}</option>
                                    @endforeach
                                </select>
                                <i data-lucide="chevron-down" class="pointer-events-none absolute top-1/2 right-3.5 h-4 w-4 -translate-y-1/2 text-[#6B7280]"></i>
                            </div>
                            @error('civic_service_id') <p class="mt-1 text-[0.74rem] text-red-600">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="ticket-amount" class="block text-[0.82rem] font-semibold text-[#111827]">Nominal yang Diminta di Loket (Rp)</label>
                            <div class="mt-1.5 flex h-11 items-center rounded-xl border border-black/15 bg-white px-3.5 focus-within:border-[#0B5338]">
                                <span class="mr-2 text-[0.84rem] font-semibold text-[#6B7280]">Rp</span>
                                <input
                                    id="ticket-amount"
                                    type="number"
                                    name="amount_asked"
                                    x-model="amountAsked"
                                    required
                                    min="0"
                                    value="{{ old('amount_asked') }}"
                                    placeholder="Contoh: 150000"
                                    class="font-mono-num w-full border-0 bg-transparent text-[0.9rem] font-semibold text-[#111827] placeholder:font-normal placeholder:text-[#9CA3AF] focus:outline-none"
                                >
                            </div>
                            <template x-if="pungliDelta() !== null">
                                <p
                                    class="mt-1.5 text-[0.74rem] font-semibold"
                                    :class="pungliDelta() > 0 ? 'text-[#D4351C]' : 'text-[#0B5338]'"
                                    x-text="pungliDelta() > 0 ? ('Selisih +' + formatRupiah(pungliDelta()) + ' di atas tarif resmi (' + formatRupiah(officialFee()) + ')') : ('Sesuai tarif resmi (' + formatRupiah(officialFee()) + ') — tidak ada selisih pungli')"
                                ></p>
                            </template>
                            @error('amount_asked') <p class="mt-1 text-[0.74rem] text-red-600">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <!-- Row 3: Office Autocomplete Input with Recommendations -->
                    <div class="relative" @click.outside="officeDropdownOpen = false">
                        <label for="ticket-office-input" class="block text-[0.82rem] font-semibold text-[#111827]">Lokasi Kantor / Instansi</label>
                        <div class="relative mt-1.5">
                            <input
                                id="ticket-office-input"
                                type="text"
                                autocomplete="off"
                                x-model="officeQuery"
                                @focus="officeDropdownOpen = true"
                                @input="onOfficeInput()"
                                placeholder="Ketik nama kantor / instansi (misal: Polsek, Disdukcapil, Samsat)..."
                                class="h-11 w-full rounded-xl border border-black/15 bg-white px-3.5 pr-9 text-[0.875rem] text-[#111827] placeholder:text-[#9CA3AF] focus:border-[#0B5338] focus:outline-none"
                            >
                            <i data-lucide="search" class="pointer-events-none absolute top-1/2 right-3.5 h-4 w-4 -translate-y-1/2 text-[#9CA3AF]"></i>
                        </div>

                        <div
                            x-show="officeDropdownOpen && filteredOffices().length > 0"
                            x-cloak
                            class="absolute z-20 mt-1.5 max-h-56 w-full overflow-y-auto rounded-xl border border-black/10 bg-white py-1.5 shadow-lg"
                        >
                            <p class="px-3.5 py-1 text-[0.68rem] font-bold tracking-wider text-[#6B7280] uppercase">Rekomendasi Instansi</p>
                            <template x-for="off in filteredOffices()" :key="off.id">
                                <button
                                    type="button"
                                    @click="pickOffice(off)"
                                    class="flex w-full items-center justify-between gap-2 px-3.5 py-2 text-left text-[0.84rem] text-[#111827] transition-colors hover:bg-[#EDF7F2]"
                                >
                                    <span class="font-medium" x-text="off.name"></span>
                                    <span class="shrink-0 rounded-md bg-[#F3F4F6] px-2 py-0.5 text-[0.72rem] font-medium text-[#6B7280]" x-text="off.city"></span>
                                </button>
                            </template>
                        </div>

                        <div x-show="!selectedOfficeId && officeQuery.trim().length > 0" x-cloak class="mt-2.5">
                            <label for="ticket-city" class="block text-[0.76rem] font-semibold text-[#6B7280]">Kota / Kabupaten</label>
                            <input id="ticket-city" type="text" name="city" required x-model="city" placeholder="Contoh: Semarang" class="mt-1 h-10 w-full rounded-xl border border-black/15 bg-white px-3.5 text-[0.84rem] focus:border-[#0B5338] focus:outline-none">
                        </div>

                        <input type="hidden" name="public_office_id" :value="selectedOfficeId">
                        <input type="hidden" name="office_name" :value="officeName">
                        <input x-show="selectedOfficeId || officeQuery.trim().length === 0" type="hidden" name="city" :value="city">
                        @error('city') <p class="mt-1 text-[0.74rem] text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <!-- Row 4: Chronology -->
                    <div>
                        <label for="ticket-chronology" class="block text-[0.82rem] font-semibold text-[#111827]">Kronologi Kejadian</label>
                        <textarea
                            id="ticket-chronology"
                            name="chronology"
                            required
                            rows="3"
                            minlength="10"
                            placeholder="Jelaskan waktu kejadian, nomor loket, dan biaya tidak resmi yang diminta..."
                            class="mt-1.5 w-full rounded-xl border border-black/15 bg-white px-3.5 py-2.5 text-[0.875rem] leading-relaxed text-[#111827] placeholder:text-[#9CA3AF] focus:border-[#0B5338] focus:outline-none"
                        >{{ old('chronology') }}</textarea>
                        @error('chronology') <p class="mt-1 text-[0.74rem] text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <!-- Row 5: Upload Dropzone -->
                    <div>
                        <div class="flex items-center justify-between gap-2">
                            <label for="ticket-evidence" class="block text-[0.82rem] font-semibold text-[#111827]">
                                Lampiran Bukti <span class="font-normal text-[#6B7280]">(opsional)</span>
                            </label>
                            <span class="text-[0.74rem] font-medium text-[#6B7280]">JPG, PNG, WebP, PDF · Maks 5 MB</span>
                        </div>
                        <label
                            for="ticket-evidence"
                            class="mt-1.5 flex cursor-pointer items-center justify-between gap-3 rounded-xl border border-dashed border-black/20 bg-[#FAFBFA] px-4 py-3.5 transition-colors hover:border-[#0B5338]/50 hover:bg-[#EDF7F2]/40"
                        >
                            <div class="flex min-w-0 items-center gap-3">
                                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-white text-[#4B5563] shadow-2xs">
                                    <i data-lucide="upload-cloud" class="h-4 w-4"></i>
                                </span>
                                <span class="truncate text-[0.84rem] text-[#4B5563]" x-text="selectedFileName || 'Pilih file foto struk / kuitansi atau PDF...'"></span>
                            </div>
                            <span class="btn-gov shrink-0 px-3 py-1.5 text-[0.76rem] font-semibold">
                                Pilih File
                            </span>
                            <input
                                id="ticket-evidence"
                                type="file"
                                name="evidence"
                                accept=".jpg,.jpeg,.png,.webp,.pdf"
                                @change="selectedFileName = $event.target.files[0]?.name || ''"
                                class="sr-only"
                            >
                        </label>
                        @error('evidence') <p class="mt-1 text-[0.74rem] text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <button type="submit" class="btn-gov min-h-[46px] w-full py-3 text-[0.9rem] font-semibold">
                        <span>Kirim Tiket Laporan Resmi</span>
                        <i data-lucide="arrow-right" class="h-4 w-4"></i>
                    </button>
                </form>
            </div>

            <!-- Right 5 Cols: Trust & SLA Cards -->
            <aside class="space-y-4 lg:col-span-5">
                <div class="space-y-4 rounded-2xl border border-black/[0.06] bg-white p-5 shadow-2xs sm:p-6">
                    <h2 class="text-[0.98rem] font-bold text-[#111827]">Alur Penanganan</h2>
                    <ol class="space-y-3 text-[0.84rem] text-[#4B5563]">
                        <li class="flex items-start gap-3">
                            <span class="btn-gov font-mono-num mt-0.5 !h-6 !w-6 shrink-0 !rounded-full !p-0 text-[0.72rem] font-bold">1</span>
                            <span><strong class="text-[#111827]">Tiket Terbit</strong> - Dapat kode lacak unik</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <span class="btn-gov font-mono-num mt-0.5 !h-6 !w-6 shrink-0 !rounded-full !p-0 text-[0.72rem] font-bold">2</span>
                            <span><strong class="text-[#111827]">Verifikasi 1×24 Jam</strong> - Bukti dicek tim CS</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <span class="btn-gov font-mono-num mt-0.5 !h-6 !w-6 shrink-0 !rounded-full !p-0 text-[0.72rem] font-bold">3</span>
                            <span><strong class="text-[#111827]">Tindak Lanjut</strong> - Diteruskan ke instansi berwenang</span>
                        </li>
                    </ol>
                </div>

                <div class="rounded-2xl border border-black/[0.06] bg-white p-5 shadow-2xs sm:p-6">
                    <div class="flex items-center gap-2 text-[0.9rem] font-bold text-[#111827]">
                        <i data-lucide="shield-check" class="h-4.5 w-4.5 text-[#0B5338]"></i>
                        <span>Identitas Pelapor Disamarkan</span>
                    </div>
                    <p class="mt-1.5 text-[0.8rem] leading-relaxed text-[#6B7280]">
                        Nama otomatis disamarkan di pelacakan publik:
                    </p>
                    <div class="mt-3 flex items-center justify-between gap-2 rounded-xl border border-[#0B5338]/15 bg-[#EDF7F2] px-3.5 py-2.5">
                        <span class="font-code text-[0.82rem] font-semibold text-[#083D29]" x-text="maskedPreview()"></span>
                        <span class="btn-gov !rounded-md px-2 py-0.5 text-[0.7rem] font-semibold">Terenkripsi</span>
                    </div>
                </div>
            </aside>
        </section>
    </div>
@endsection
