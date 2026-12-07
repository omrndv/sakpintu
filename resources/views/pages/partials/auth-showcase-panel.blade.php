@php
    $isRegister = ($authVariant ?? 'login') === 'register';
@endphp

<!-- Left Column: Sellora-Inspired Framed Product Dashboard Showcase -->
<div class="hidden lg:flex lg:w-1/2 lg:p-5 xl:p-6">
    <div class="relative flex w-full flex-col justify-between overflow-hidden rounded-3xl bg-[#072B1F] p-10 text-white xl:p-14">
        <!-- Top Copy -->
        <div class="relative z-10 max-w-lg">
            <p class="text-[0.8125rem] font-medium text-emerald-300">
                {{ $isRegister ? 'Portal Warga SAKPINTU' : 'Satu Pintu Layanan Publik' }}
            </p>
            <h2 class="mt-3 text-[2rem] leading-[1.12] font-semibold tracking-[-0.025em] text-white xl:text-[2.375rem]">
                {{ $isRegister
                    ? 'Siapkan berkas, pantau tiket, dan hindari pungli dalam satu portal'
                    : 'Urus dokumen publik lebih tenang dengan panduan dan tarif resmi' }}
            </h2>
            <p class="mt-4 text-[0.9375rem] leading-relaxed text-white/75">
                {{ $isRegister
                    ? 'Buat akun gratis untuk menyimpan riwayat laporan warga, memantau tindak lanjut CS, dan mengakses navigasi GPS live.'
                    : 'Masuk untuk melacak laporan pengawasan loket, membuka Lembar Siap ke Loket tersimpan, atau beralih ke dashboard instansi.' }}
            </p>
        </div>

        <!-- Centerpiece: Elevated Real SAKPINTU Product Dashboard Preview -->
        <div class="relative z-10 my-8">
            <div class="rounded-2xl border border-white/10 bg-white p-6 text-[#17191A] shadow-[0_28px_64px_-24px_rgba(0,0,0,0.55)]">
                <!-- Preview Header -->
                <div class="flex items-center justify-between gap-3 border-b border-[#17191A]/[0.08] pb-4">
                    <div>
                        <p class="text-[0.75rem] text-[#6E767A]">Ringkasan kesiapan warga</p>
                        <p class="mt-0.5 text-[1rem] font-semibold text-[#17191A]">Alur Dompet &amp; KTP Hilang</p>
                    </div>
                    <span class="inline-flex items-center gap-1.5 rounded-md bg-[#EAF4EE] px-2.5 py-1 font-mono-num text-[0.75rem] font-medium text-[#005A30]">
                        <span class="h-2 w-2 rounded-full bg-[#00703C]"></span>
                        96% bersih
                    </span>
                </div>

                <!-- 3 Compact KPI Tiles -->
                <div class="mt-5 grid grid-cols-3 gap-3">
                    <div class="rounded-xl bg-[#FAFAF7] p-3.5 border border-[#17191A]/[0.06]">
                        <p class="text-[0.6875rem] text-[#6E767A]">MPP Semarang</p>
                        <p class="font-mono-num mt-1 text-[1.125rem] font-semibold text-[#005A30]">96%</p>
                    </div>
                    <div class="rounded-xl bg-[#FAFAF7] p-3.5 border border-[#17191A]/[0.06]">
                        <p class="text-[0.6875rem] text-[#6E767A]">Loket terpantau</p>
                        <p class="font-mono-num mt-1 text-[1.125rem] font-semibold text-[#17191A]">24</p>
                    </div>
                    <div class="rounded-xl bg-[#FAFAF7] p-3.5 border border-[#17191A]/[0.06]">
                        <p class="text-[0.6875rem] text-[#6E767A]">Tarif Adminduk</p>
                        <p class="font-mono-num mt-1 text-[1.125rem] font-semibold text-[#17191A]">Rp 0</p>
                    </div>
                </div>

                <!-- Clean Mini-Table of Official Steps -->
                <div class="mt-5 divide-y divide-[#17191A]/[0.06] rounded-xl border border-[#17191A]/[0.06] bg-[#FAFAF7] px-4">
                    <div class="flex items-center justify-between py-3 text-[0.8125rem]">
                        <div class="flex items-center gap-2.5">
                            <span class="font-mono-num flex h-5 w-5 items-center justify-center rounded bg-[#17191A] text-[0.6875rem] font-medium text-white">1</span>
                            <span class="font-medium text-[#17191A]">STPLK Kehilangan · Polsek</span>
                        </div>
                        <span class="font-mono-num font-medium text-[#005A30]">Rp 0</span>
                    </div>
                    <div class="flex items-center justify-between py-3 text-[0.8125rem]">
                        <div class="flex items-center gap-2.5">
                            <span class="font-mono-num flex h-5 w-5 items-center justify-center rounded bg-[#00703C] text-[0.6875rem] font-medium text-white">2</span>
                            <span class="font-medium text-[#17191A]">Cetak Ulang e-KTP · Dukcapil</span>
                        </div>
                        <span class="font-mono-num font-medium text-[#005A30]">Rp 0</span>
                    </div>
                    <div class="flex items-center justify-between py-3 text-[0.8125rem]">
                        <div class="flex items-center gap-2.5">
                            <span class="font-mono-num flex h-5 w-5 items-center justify-center rounded bg-[#00703C] text-[0.6875rem] font-medium text-white">3</span>
                            <span class="font-medium text-[#17191A]">Penggantian SIM C · Satpas</span>
                        </div>
                        <span class="font-mono-num font-medium text-[#17191A]">Rp 75.000</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Bottom Quiet Trust Strip -->
        <div class="relative z-10 flex flex-wrap items-center justify-between gap-4 border-t border-white/12 pt-5 text-[0.75rem] text-white/65">
            <span>Privasi foto berkas 100% lokal di perangkat</span>
            <span>Rujukan UU &amp; PP resmi</span>
        </div>
    </div>
</div>
