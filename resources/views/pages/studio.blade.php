@extends(request()->routeIs('portal.warga.*') ? 'layouts.warga' : 'layouts.app')

@section('title', 'Studio Surat Resmi A4 - SAKPINTU')

@section('content')
    @if (request()->routeIs('portal.warga.*'))
        <div
            x-data="{ ...letterStudio('{{ $initialTemplate }}'), mobileTab: 'form' }"
            class="mx-auto w-full max-w-[1280px] space-y-5 px-4 pt-6 pb-20 sm:px-6 lg:px-8"
        >
            <header class="no-print flex flex-wrap items-start justify-between gap-4">
                <div class="space-y-1">
                    <h1 class="text-[1.45rem] leading-tight font-bold tracking-[-0.025em] text-[#111827] sm:text-[1.65rem]">
                        Buat Surat Resmi A4
                    </h1>
                    <p class="text-[0.86rem] text-[#6B7280]">
                        Studio dokumen resmi siap cetak—isi formulir di kiri, pratinjau kertas A4 diperbarui otomatis.
                    </p>
                </div>
            </header>
    @else
        <section class="no-print border-b border-[#17191A]/[0.08] bg-[#F2F1EC]">
            <div class="mx-auto max-w-7xl px-6 py-8 sm:px-10 sm:py-10 lg:px-12 lg:py-12">
                <p class="text-[0.8125rem] font-medium text-[#005A30]">Studio dokumen resmi</p>
                <h1 class="mt-1.5 text-[1.75rem] leading-[1.12] font-semibold tracking-[-0.025em] text-[#17191A] sm:text-[2.25rem]">
                    Buat Surat Resmi A4
                </h1>
            </div>
        </section>

        <div
            x-data="{ ...letterStudio('{{ $initialTemplate }}'), mobileTab: 'form' }"
            class="mx-auto max-w-7xl px-6 py-8 sm:px-10 sm:py-10 lg:px-12 lg:py-12"
        >
    @endif
        @if ($contextService)
            <div class="no-print mb-4 flex items-center justify-between gap-3 rounded-xl border border-[#1D70B8] bg-[#E8F1FA]/50 px-4 py-2.5 text-[0.8rem] text-[#111827]">
                <span>Template disesuaikan: <strong>{{ $contextService->name }}</strong></span>
                <a href="{{ route('diagnose', ['layanan' => $contextService->slug]) }}" class="shrink-0 font-semibold text-[#1E3A8A] hover:underline">← Kembali</a>
            </div>
        @endif

        <!-- Mobile Dual-Tab Switcher (Non-sticky so it NEVER occludes form inputs while scrolling!) -->
        <div class="no-print mb-4 lg:hidden">
            <div class="grid grid-cols-2 gap-1.5 rounded-2xl bg-[#F3F2F1] p-1.5">
                <button
                    type="button"
                    @click="mobileTab = 'form'"
                    :class="mobileTab === 'form' ? 'bg-[#00703C] text-white shadow-xs font-bold' : 'text-[#505A5F] font-semibold'"
                    class="rounded-xl py-2.5 text-[0.8rem] transition-all"
                >
                    1. Isi Data
                </button>
                <button
                    type="button"
                    @click="mobileTab = 'preview'"
                    :class="mobileTab === 'preview' ? 'bg-[#00703C] text-white shadow-xs font-bold' : 'text-[#505A5F] font-semibold'"
                    class="rounded-xl py-2.5 text-[0.8rem] transition-all"
                >
                    2. Pratinjau A4
                </button>
            </div>
        </div>

        <div class="grid grid-cols-1 items-start gap-8 lg:grid-cols-12 lg:gap-10">
            <!-- Left (5 cols): Form Controls -->
            <div
                :class="mobileTab === 'form' ? 'block' : 'hidden lg:block'"
                class="no-print space-y-6 lg:col-span-5"
            >
                <!-- Template Picker -->
                <div data-ai-guide="studio-template-picker" class="rounded-2xl border border-[#17191A]/[0.08] bg-white p-6">
                    <div class="flex items-center justify-between gap-2">
                        <p class="text-[0.8125rem] font-medium text-[#4F5659]">Pilih jenis surat</p>
                        <button
                            type="button"
                            data-ai-guide="studio-fill-example"
                            @click="fillExample()"
                            class="rounded-lg border border-[#17191A]/12 bg-[#FAFAF7] px-3 py-1.5 text-[0.75rem] font-medium text-[#17191A] transition-colors hover:border-[#00703C]/40 hover:bg-[#EAF4EE] hover:text-[#005A30]"
                        >
                            Isi contoh otomatis
                        </button>
                    </div>
                    <div class="mt-3.5 grid grid-cols-2 gap-2.5">
                        <template x-for="tpl in templates" :key="tpl.id">
                            <button
                                type="button"
                                @click="template = tpl.id"
                                :class="template === tpl.id ? 'btn-gov border-transparent' : 'border-[#17191A]/10 bg-[#FAFAF7] text-[#4F5659] hover:border-[#007E44]/30 hover:text-[#0B5338]'"
                                class="rounded-xl border px-3.5 py-2.5 text-left text-[0.8125rem] font-medium transition-all"
                                x-text="tpl.label"
                            ></button>
                        </template>
                    </div>
                </div>

                <!-- Data Pemohon Form -->
                <div class="space-y-5 rounded-2xl border border-[#17191A]/[0.08] bg-white p-6">
                    <p class="text-[0.8125rem] font-medium text-[#4F5659]">Data pemohon</p>

                    <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                        <div class="sm:col-span-2">
                            <label class="block text-[0.78rem] font-semibold text-[#111827]">Nama Lengkap (sesuai KTP)</label>
                            <input type="text" x-model="form.nama" placeholder="Contoh: Budi Santoso" class="mt-1 w-full rounded-xl border border-black/15 px-3 py-2 text-[0.85rem] focus:border-[#111827] focus:outline-none">
                        </div>
                        <div>
                            <div class="flex items-center justify-between gap-2">
                                <label for="studio-nik" class="block text-[0.78rem] font-semibold text-[#111827]">NIK (16 Digit)</label>
                                <span x-show="form.nik.length > 0" x-cloak class="font-mono-num text-[0.68rem] font-semibold" :class="form.nik.length === 16 ? 'text-[#00703C]' : 'text-[#6B7280]'" x-text="form.nik.length + '/16'"></span>
                            </div>
                            <input
                                id="studio-nik"
                                type="text"
                                inputmode="numeric"
                                pattern="[0-9]*"
                                maxlength="16"
                                autocomplete="off"
                                x-model="form.nik"
                                @input="$el.value = $el.value.replace(/\D/g, '').slice(0, 16); form.nik = $el.value"
                                placeholder="3374010101010001"
                                class="font-mono-num mt-1 w-full rounded-xl border border-black/15 px-3 py-2 text-[0.85rem] focus:border-[#111827] focus:outline-none"
                            >
                        </div>
                        <div>
                            <label class="block text-[0.78rem] font-semibold text-[#111827]">Tempat, Tgl Lahir</label>
                            <input type="text" x-model="form.ttl" placeholder="Semarang, 12 Mei 2002" class="mt-1 w-full rounded-xl border border-black/15 px-3 py-2 text-[0.85rem] focus:border-[#111827] focus:outline-none">
                        </div>
                        <div class="sm:col-span-2">
                            <label class="block text-[0.78rem] font-semibold text-[#111827]">Alamat Lengkap</label>
                            <input type="text" x-model="form.alamat" placeholder="Jl. Sudirman No. 12, Semarang" class="mt-1 w-full rounded-xl border border-black/15 px-3 py-2 text-[16px] focus:border-[#00703C] focus:outline-none sm:text-[0.85rem]">
                        </div>
                        <div class="grid grid-cols-2 gap-3 sm:col-span-2">
                            <div>
                                <label class="block text-[0.78rem] font-semibold text-[#111827]">Kota</label>
                                <input type="text" x-model="form.kota" placeholder="Semarang" class="mt-1 w-full rounded-xl border border-black/15 px-3 py-2 text-[0.85rem] focus:border-[#111827] focus:outline-none">
                            </div>
                            <div>
                                <label class="block text-[0.78rem] font-semibold text-[#111827]">Tanggal Surat</label>
                                <input type="text" x-model="form.tanggal" class="mt-1 w-full rounded-xl border border-black/15 px-3 py-2 text-[0.85rem] focus:border-[#111827] focus:outline-none">
                            </div>
                        </div>
                    </div>

                    <!-- Conditional Fields per Template -->
                    <div x-show="template === 'kuasa'" class="space-y-3 border-t border-black/[0.06] pt-4">
                        <p class="text-[0.72rem] font-bold tracking-[0.04em] text-[#6B7280] uppercase">Data Penerima Kuasa</p>
                        <input type="text" x-model="form.penerimaNama" placeholder="Nama Penerima Kuasa" class="w-full rounded-xl border border-black/15 px-3 py-2 text-[0.85rem] focus:border-[#111827] focus:outline-none">
                        <input
                            type="text"
                            inputmode="numeric"
                            pattern="[0-9]*"
                            maxlength="16"
                            autocomplete="off"
                            x-model="form.penerimaNik"
                            @input="$el.value = $el.value.replace(/\D/g, '').slice(0, 16); form.penerimaNik = $el.value"
                            placeholder="NIK Penerima Kuasa (16 Digit)"
                            class="font-mono-num w-full rounded-xl border border-black/15 px-3 py-2 text-[0.85rem] focus:border-[#111827] focus:outline-none"
                        >
                    </div>

                    <div class="border-t border-black/[0.06] pt-4">
                        <label class="block text-[0.78rem] font-semibold text-[#111827]" x-text="detailLabel()"></label>
                        <textarea rows="3" x-model="form.detail" class="mt-1 w-full rounded-xl border border-black/15 px-3 py-2 text-[0.85rem] focus:border-[#111827] focus:outline-none"></textarea>
                    </div>

                    <div class="pt-2">
                        <div class="lg:hidden">
                            <button
                                type="button"
                                @click="mobileTab = 'preview'; window.scrollTo({ top: 0, behavior: 'smooth' })"
                                class="btn-gov w-full py-2.5 text-[0.85rem]"
                            >
                                Lihat Pratinjau A4
                                <i data-lucide="chevron-right" class="h-4 w-4"></i>
                            </button>
                        </div>
                        <div class="hidden lg:block">
                            <button
                                type="button"
                                data-ai-guide="studio-print-btn"
                                @click="window.print()"
                                class="btn-gov w-full py-3 text-[0.875rem]"
                            >
                                <i data-lucide="printer" class="h-4 w-4"></i>
                                Cetak / Simpan PDF (A4)
                            </button>
                            <p class="mt-2 flex items-center justify-center gap-1.5 text-center text-[0.72rem] text-[#6B7280]">
                                <i data-lucide="lock" class="h-3 w-3 shrink-0 text-[#0B5338]"></i>
                                <span>Diproses 100% lokal di perangkat. Data KTP tidak disimpan di server.</span>
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right (7 cols): Live A4 Paper Preview -->
            <div
                :class="mobileTab === 'preview' ? 'block' : 'hidden lg:block'"
                class="lg:col-span-7 lg:pb-16 print:!block"
            >
                <div class="no-print mb-3 flex flex-wrap items-center justify-between gap-2">
                    <span class="text-[0.78rem] font-medium text-[#6B7280]">Pratinjau Kertas A4 (210 × 297 mm)</span>
                    <button
                        type="button"
                        @click="window.print()"
                        class="btn-gov px-4 py-2 text-[0.8rem] lg:hidden"
                    >
                        <i data-lucide="printer" class="h-4 w-4"></i>
                        Cetak / Simpan PDF
                    </button>
                </div>

                <div class="print-sheet rounded-2xl border border-black/10 bg-white p-5 text-[#111827] shadow-sm sm:p-10 lg:p-12" style="min-height: 680px; font-family: Georgia, 'Times New Roman', Times, serif;">
                    <!-- Document Header -->
                    <div class="text-center">
                        <h2 class="text-[18px] font-bold tracking-[0.06em] uppercase underline underline-offset-4" x-text="documentTitle()"></h2>
                    </div>

                    <!-- Body -->
                    <div class="mt-8 space-y-5 text-[14px] leading-[1.75]">
                        <p>Saya yang bertanda tangan di bawah ini:</p>

                        <table class="w-full table-fixed text-[13px] sm:text-[14px]">
                            <tbody>
                                <tr>
                                    <td class="w-32 py-1 pr-2 align-top text-slate-700 sm:w-44">Nama Lengkap</td>
                                    <td class="w-3 py-1 align-top sm:w-4">:</td>
                                    <td class="break-words py-1" :class="form.nama.trim() ? 'font-semibold text-[#111827]' : 'italic text-[#9CA3AF]'" x-text="form.nama || '........................'"></td>
                                </tr>
                                <tr>
                                    <td class="py-1 pr-2 align-top text-slate-700">NIK</td>
                                    <td class="py-1 align-top">:</td>
                                    <td class="break-all py-1" :class="form.nik.trim() ? 'text-[#111827]' : 'italic text-[#9CA3AF]'" x-text="form.nik || '........................'"></td>
                                </tr>
                                <tr>
                                    <td class="py-1 pr-2 align-top text-slate-700">Tempat, Tgl Lahir</td>
                                    <td class="py-1 align-top">:</td>
                                    <td class="break-words py-1" :class="form.ttl.trim() ? 'text-[#111827]' : 'italic text-[#9CA3AF]'" x-text="form.ttl || '........................'"></td>
                                </tr>
                                <tr>
                                    <td class="py-1 pr-2 align-top text-slate-700">Alamat</td>
                                    <td class="py-1 align-top">:</td>
                                    <td class="break-words py-1" :class="form.alamat.trim() ? 'text-[#111827]' : 'italic text-[#9CA3AF]'" x-text="form.alamat || '........................'"></td>
                                </tr>
                            </tbody>
                        </table>

                        <!-- Kuasa Recipient Block -->
                        <template x-if="template === 'kuasa'">
                            <div class="space-y-3">
                                <p>Dengan ini memberikan kuasa penuh kepada:</p>
                                <table class="w-full text-[14px]">
                                    <tbody>
                                        <tr>
                                            <td class="w-40 py-1 align-top text-slate-700">Nama Penerima</td>
                                            <td class="w-4 py-1 align-top">:</td>
                                            <td class="py-1" :class="form.penerimaNama.trim() ? 'font-semibold text-[#111827]' : 'italic text-[#9CA3AF]'" x-text="form.penerimaNama || '........................................................'"></td>
                                        </tr>
                                        <tr>
                                            <td class="py-1 align-top text-slate-700">NIK Penerima</td>
                                            <td class="py-1 align-top">:</td>
                                            <td class="py-1" :class="form.penerimaNik.trim() ? 'text-[#111827]' : 'italic text-[#9CA3AF]'" x-text="form.penerimaNik || '........................................................'"></td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </template>

                        <!-- Main Legal Clause -->
                        <p class="text-justify">
                            <span x-text="bodyPrefix()"></span>
                            <span
                                :class="form.detail.trim() ? 'text-[#111827]' : 'italic text-[#9CA3AF]'"
                                x-text="bodyDetail()"
                            ></span><span x-text="bodySuffix()"></span>
                        </p>

                        <p class="text-justify">
                            Demikian surat ini saya buat dengan sebenar-benarnya dalam keadaan sadar dan tanpa paksaan dari pihak mana pun, untuk dipergunakan sebagaimana mestinya dalam pengurusan pelayanan publik. Apabila di kemudian hari ternyata pernyataan ini tidak benar, saya bersedia mempertanggungjawabkannya sesuai peraturan perundang-undangan yang berlaku.
                        </p>
                    </div>

                    <!-- Signature Block -->
                    <div class="mt-14 flex justify-end">
                        <div class="w-60 text-center text-[14px]">
                            <p><span x-text="form.kota || 'Semarang'"></span>, <span x-text="form.tanggal"></span></p>
                            <p class="mt-1" x-text="template === 'kuasa' ? 'Pemberi Kuasa,' : 'Yang membuat pernyataan,'"></p>

                            <div class="mx-auto my-5 flex h-14 w-28 items-center justify-center border border-dashed border-slate-400 text-[11px] text-slate-400" style="font-family: 'Plus Jakarta Sans', sans-serif;">
                                Materai Rp 10.000
                            </div>

                            <p class="font-bold underline underline-offset-4" :class="form.nama.trim() ? 'text-[#111827]' : 'text-[#9CA3AF]'" x-text="form.nama || '( Nama Lengkap )'"></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    document.addEventListener('alpine:init', () => {
        const todayStr = new Intl.DateTimeFormat('id-ID', {
            day: 'numeric',
            month: 'long',
            year: 'numeric'
        }).format(new Date());

        Alpine.data('letterStudio', (initialTpl) => ({
            template: initialTpl || 'kehilangan',
            templates: [
                { id: 'kehilangan', label: 'Pernyataan Kehilangan' },
                { id: 'kuasa', label: 'Surat Kuasa Loket' },
                { id: 'domisili', label: 'Pernyataan Domisili' },
                { id: 'perubahan', label: 'Perubahan Data (KK/KTP)' },
            ],
            form: {
                nama: '',
                nik: '',
                ttl: '',
                alamat: '',
                kota: 'Semarang',
                tanggal: todayStr,
                penerimaNama: '',
                penerimaNik: '',
                detail: '',
            },
            fillExample() {
                this.form.nama = 'Raka Pratama Wijaya';
                this.form.nik = '3374091205020004';
                this.form.ttl = 'Semarang, 12 Mei 2002';
                this.form.alamat = 'Jl. Prof. H. Soedarto No. 18, Tembalang, Kota Semarang';
                this.form.kota = 'Semarang';
                this.form.penerimaNama = 'Dimas Adi Nugroho';
                this.form.penerimaNik = '3374092008980002';
                if (this.template === 'kehilangan') {
                    this.form.detail = 'KTP-el dan SIM C terjatuh di sekitar Jl. Ngesrep Timur V, Tembalang, pada 2 Desember 2026 sekitar pukul 17.30 WIB.';
                } else if (this.template === 'kuasa') {
                    this.form.detail = 'Pengurusan pengambilan duplikat STNK sepeda motor pelat H 4321 AB di Samsat Semarang I.';
                } else if (this.template === 'domisili') {
                    this.form.detail = 'Berdomisili sementara sebagai mahasiswa aktif di Kecamatan Tembalang, Kota Semarang sejak Agustus 2024.';
                } else {
                    this.form.detail = 'Pembaruan elemen data pendidikan terakhir menjadi Diploma/Sarjana pada Kartu Keluarga berdasarkan ijazah resmi.';
                }
            },
            documentTitle() {
                return {
                    kehilangan: 'SURAT PERNYATAAN KEHILANGAN DOKUMEN',
                    kuasa: 'SURAT KUASA PENGURUSAN ADMINISTRASI',
                    domisili: 'SURAT PERNYATAAN DOMISILI',
                    perubahan: 'SURAT PERNYATAAN PERUBAHAN ELEMEN DATA',
                }[this.template];
            },
            detailLabel() {
                return {
                    kehilangan: 'Rincian Dokumen & Kronologi Kehilangan',
                    kuasa: 'Keperluan Pengurusan yang Dikuasakan',
                    domisili: 'Keterangan Alamat Domisili Saat Ini',
                    perubahan: 'Rincian Elemen Data yang Diubah',
                }[this.template];
            },
            bodyPrefix() {
                return {
                    kehilangan: 'Dengan ini menyatakan dengan sesungguhnya bahwa saya telah mengalami kehilangan dokumen penting berupa: ',
                    kuasa: 'Untuk bertindak atas nama saya guna mengurus dan menyelesaikan keperluan administrasi berupa: ',
                    domisili: 'Dengan ini menyatakan bahwa saya benar-benar bertempat tinggal pada alamat tersebut di atas dengan keterangan: ',
                    perubahan: 'Dengan ini mengajukan permohonan dan menyatakan kebenaran atas perubahan elemen data kependudukan berupa: ',
                }[this.template];
            },
            bodyDetail() {
                const rawDetail = (this.form.detail || '[uraian rincian keperluan atau kronologi dokumen]').trim();
                return rawDetail.replace(/\.+$/, '');
            },
            bodySuffix() {
                return {
                    kehilangan: '. Surat pernyataan ini dibuat sebagai kelengkapan pengurusan penerbitan kembali dokumen kependudukan/administrasi pada instansi terkait.',
                    kuasa: '. Segala hak dan kewajiban yang timbul akibat pemberian kuasa ini menjadi tanggung jawab pemberi kuasa.',
                    domisili: '. Surat ini dibuat sebagai kelengkapan administrasi kependudukan/layanan publik.',
                    perubahan: ', sesuai dengan dokumen bukti otentik yang saya lampirkan.',
                }[this.template];
            }
        }));
    });
</script>
@endpush
