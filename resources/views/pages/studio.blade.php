@extends('layouts.app')

@section('title', 'Studio Surat Resmi A4 — SAKPINTU')

@section('content')
    <section class="no-print border-b border-slate-200 bg-white">
        <div class="mx-auto max-w-6xl px-4 py-8 sm:px-6 lg:px-8">
            <div class="flex flex-wrap items-center justify-between gap-4">
                <div>
                    <p class="text-[12px] font-semibold tracking-[0.05em] text-[#1D4ED8] uppercase">Pilar 03 · Tata Naskah Dinas Instan</p>
                    <h1 class="mt-1 text-[28px] font-extrabold tracking-[-0.025em] text-[#0F172A] sm:text-[34px]">
                        Studio Surat Resmi Siap Cetak A4
                    </h1>
                    <p class="mt-1.5 max-w-2xl text-[14.5px] text-slate-600">
                        Susun surat pernyataan dan surat kuasa berstandar administrasi Indonesia dengan pratinjau A4 langsung. Cetak atau simpan PDF gratis tanpa biaya calo/fotokopian.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <div
        x-data="letterStudio('{{ $initialTemplate }}')"
        class="mx-auto max-w-6xl px-4 py-8 sm:px-6 lg:px-8"
    >
        @if ($contextService)
            <div class="no-print mb-6 flex items-center justify-between gap-3 rounded-xl border border-blue-200 bg-blue-50/70 px-4 py-3 text-[13px] text-slate-800">
                <span>Template otomatis disesuaikan untuk: <strong>{{ $contextService->name }}</strong></span>
                <a href="{{ route('diagnose', ['layanan' => $contextService->slug]) }}" class="font-semibold text-[#1D4ED8] hover:underline">← Kembali ke Diagnosa</a>
            </div>
        @endif

        <div class="grid grid-cols-1 items-start gap-6 lg:grid-cols-12">
            <!-- Left (5 cols): Form Controls -->
            <div class="no-print space-y-5 lg:col-span-5">
                <!-- Template Picker -->
                <div class="rounded-xl border border-slate-200 bg-white p-4">
                    <div class="flex items-center justify-between">
                        <p class="text-[12px] font-bold tracking-[0.03em] text-slate-500 uppercase">Jenis Surat Resmi</p>
                        <button
                            type="button"
                            @click="fillExample()"
                            class="text-[12px] font-semibold text-[#1D4ED8] hover:underline"
                        >
                            Isi data contoh
                        </button>
                    </div>
                    <div class="mt-2.5 grid grid-cols-2 gap-2">
                        <template x-for="tpl in templates" :key="tpl.id">
                            <button
                                type="button"
                                @click="template = tpl.id"
                                :class="template === tpl.id ? 'border-[#0F172A] bg-[#0F172A] text-white' : 'border-slate-200 bg-white text-slate-700 hover:bg-slate-50'"
                                class="rounded-lg border px-3 py-2 text-left text-[12.5px] font-semibold transition-colors"
                                x-text="tpl.label"
                            ></button>
                        </template>
                    </div>
                </div>

                <!-- Data Pemohon Form -->
                <div class="rounded-xl border border-slate-200 bg-white p-5 space-y-4">
                    <p class="text-[12px] font-bold tracking-[0.03em] text-slate-500 uppercase">Data Pemohon</p>

                    <div class="grid grid-cols-1 gap-3.5 sm:grid-cols-2">
                        <div class="sm:col-span-2">
                            <label class="block text-[12.5px] font-semibold text-slate-700">Nama Lengkap (sesuai KTP)</label>
                            <input type="text" x-model="form.nama" placeholder="Contoh: Budi Santoso" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-[13.5px] focus:border-[#1D4ED8] focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-[12.5px] font-semibold text-slate-700">NIK (16 Digit)</label>
                            <input type="text" x-model="form.nik" placeholder="3374010101010001" class="font-mono-num mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-[13.5px] focus:border-[#1D4ED8] focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-[12.5px] font-semibold text-slate-700">Tempat, Tgl Lahir</label>
                            <input type="text" x-model="form.ttl" placeholder="Semarang, 12 Mei 2002" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-[13.5px] focus:border-[#1D4ED8] focus:outline-none">
                        </div>
                        <div class="sm:col-span-2">
                            <label class="block text-[12.5px] font-semibold text-slate-700">Alamat Lengkap</label>
                            <input type="text" x-model="form.alamat" placeholder="Jl. Prof. H. Soedarto No. 12, Tembalang, Semarang" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-[13.5px] focus:border-[#1D4ED8] focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-[12.5px] font-semibold text-slate-700">Kota Pembuatan</label>
                            <input type="text" x-model="form.kota" placeholder="Semarang" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-[13.5px] focus:border-[#1D4ED8] focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-[12.5px] font-semibold text-slate-700">Tanggal Surat</label>
                            <input type="text" x-model="form.tanggal" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-[13.5px] focus:border-[#1D4ED8] focus:outline-none">
                        </div>
                    </div>

                    <!-- Conditional Fields per Template -->
                    <div x-show="template === 'kuasa'" class="space-y-3 border-t border-slate-100 pt-4">
                        <p class="text-[12px] font-bold tracking-[0.03em] text-slate-500 uppercase">Data Penerima Kuasa</p>
                        <input type="text" x-model="form.penerimaNama" placeholder="Nama Penerima Kuasa" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-[13.5px] focus:border-[#1D4ED8] focus:outline-none">
                        <input type="text" x-model="form.penerimaNik" placeholder="NIK Penerima Kuasa" class="font-mono-num w-full rounded-lg border border-slate-300 px-3 py-2 text-[13.5px] focus:border-[#1D4ED8] focus:outline-none">
                    </div>

                    <div class="border-t border-slate-100 pt-4">
                        <label class="block text-[12.5px] font-semibold text-slate-700" x-text="detailLabel()"></label>
                        <textarea rows="3" x-model="form.detail" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-[13.5px] focus:border-[#1D4ED8] focus:outline-none"></textarea>
                    </div>

                    <div class="flex items-center gap-2 pt-2">
                        <button
                            type="button"
                            @click="window.print()"
                            class="inline-flex flex-1 items-center justify-center gap-2 rounded-lg bg-[#0F172A] px-4 py-2.5 text-[13.5px] font-semibold text-white transition-colors hover:bg-[#1D4ED8]"
                        >
                            <i data-lucide="printer" class="h-4 w-4"></i>
                            Cetak / Simpan PDF (A4)
                        </button>
                    </div>
                </div>
            </div>

            <!-- Right (7 cols): Live A4 Paper Preview -->
            <div class="lg:col-span-7">
                <div class="no-print mb-2.5 flex items-center justify-between text-[12px] text-slate-500">
                    <span>Pratinjau Kertas A4 Langsung (Standar Tata Naskah)</span>
                    <span class="font-mono-num">210 × 297 mm</span>
                </div>

                <div class="print-sheet rounded-xl border border-slate-200 bg-white p-8 shadow-sm sm:p-12 text-[#111827]" style="min-height: 760px;">
                    <!-- Document Header -->
                    <div class="text-center">
                        <h2 class="text-[18px] font-bold tracking-[0.06em] uppercase underline underline-offset-4" x-text="documentTitle()"></h2>
                    </div>

                    <!-- Body -->
                    <div class="mt-8 space-y-5 text-[14px] leading-[1.75]">
                        <p>Saya yang bertanda tangan di bawah ini:</p>

                        <table class="w-full text-[14px]">
                            <tbody>
                                <tr>
                                    <td class="w-44 whitespace-nowrap py-1 pr-2 align-top text-slate-700">Nama Lengkap</td>
                                    <td class="w-4 py-1 align-top">:</td>
                                    <td class="py-1 font-semibold" x-text="form.nama || '........................................'"></td>
                                </tr>
                                <tr>
                                    <td class="whitespace-nowrap py-1 pr-2 align-top text-slate-700">NIK</td>
                                    <td class="py-1 align-top">:</td>
                                    <td class="font-mono-num py-1" x-text="form.nik || '........................................'"></td>
                                </tr>
                                <tr>
                                    <td class="whitespace-nowrap py-1 pr-2 align-top text-slate-700">Tempat, Tgl Lahir</td>
                                    <td class="py-1 align-top">:</td>
                                    <td class="py-1" x-text="form.ttl || '........................................'"></td>
                                </tr>
                                <tr>
                                    <td class="whitespace-nowrap py-1 pr-2 align-top text-slate-700">Alamat</td>
                                    <td class="py-1 align-top">:</td>
                                    <td class="py-1" x-text="form.alamat || '........................................'"></td>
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
                                            <td class="py-1 font-semibold" x-text="form.penerimaNama || '........................................................'"></td>
                                        </tr>
                                        <tr>
                                            <td class="py-1 align-top text-slate-700">NIK Penerima</td>
                                            <td class="py-1 align-top">:</td>
                                            <td class="font-mono-num py-1" x-text="form.penerimaNik || '........................................................'"></td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </template>

                        <!-- Main Legal Clause -->
                        <p class="text-justify" x-text="bodyParagraph()"></p>

                        <p class="text-justify">
                            Demikian surat ini saya buat dengan sebenar-benarnya dalam keadaan sadar dan tanpa paksaan dari pihak mana pun, untuk dipergunakan sebagaimana mestinya dalam pengurusan pelayanan publik. Apabila di kemudian hari ternyata pernyataan ini tidak benar, saya bersedia mempertanggungjawabkannya sesuai peraturan perundang-undangan yang berlaku.
                        </p>
                    </div>

                    <!-- Signature Block -->
                    <div class="mt-14 flex justify-end">
                        <div class="w-60 text-center text-[14px]">
                            <p><span x-text="form.kota || 'Semarang'"></span>, <span x-text="form.tanggal"></span></p>
                            <p class="mt-1" x-text="template === 'kuasa' ? 'Pemberi Kuasa,' : 'Yang membuat pernyataan,'"></p>

                            <div class="mx-auto my-5 flex h-14 w-28 items-center justify-center border border-dashed border-slate-400 text-[11px] text-slate-400">
                                Materai Rp 10.000
                            </div>

                            <p class="font-bold underline underline-offset-4" x-text="form.nama || '( Nama Lengkap )'"></p>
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
            bodyParagraph() {
                const rawDetail = (this.form.detail || '[uraian rincian keperluan atau kronologi dokumen]').trim();
                const detail = rawDetail.replace(/\.+$/, '');
                if (this.template === 'kehilangan') {
                    return `Dengan ini menyatakan dengan sesungguhnya bahwa saya telah mengalami kehilangan dokumen penting berupa: ${detail}. Surat pernyataan ini dibuat sebagai kelengkapan pengurusan penerbitan kembali dokumen kependudukan/administrasi pada instansi terkait.`;
                }
                if (this.template === 'kuasa') {
                    return `Untuk bertindak atas nama saya guna mengurus dan menyelesaikan keperluan administrasi berupa: ${detail}. Segala hak dan kewajiban yang timbul akibat pemberian kuasa ini menjadi tanggung jawab pemberi kuasa.`;
                }
                if (this.template === 'domisili') {
                    return `Dengan ini menyatakan bahwa saya benar-benar bertempat tinggal pada alamat tersebut di atas dengan keterangan: ${detail}. Surat ini dibuat sebagai kelengkapan administrasi kependudukan/layanan publik.`;
                }
                return `Dengan ini mengajukan permohonan dan menyatakan kebenaran atas perubahan elemen data kependudukan berupa: ${detail}, sesuai dengan dokumen bukti otentik yang saya lampirkan.`;
            }
        }));
    });
</script>
@endpush
