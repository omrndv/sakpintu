{{-- SECTION 10: ACCESSIBLE HELP CENTER & FAQ --}}
<section
    data-reveal
    x-data="{ openFaq: 0 }"
    class="bg-[#FAF9F5] py-14 sm:py-20 lg:py-22"
>
    <div class="mx-auto max-w-7xl px-5 sm:px-8 lg:px-12">
        <div class="grid grid-cols-1 gap-10 lg:grid-cols-12 lg:gap-14">
            <div class="lg:col-span-5">
                <p class="civic-kicker">Pusat Bantuan Warga</p>
                <h2 class="civic-headline-section mt-3">
                    Pertanyaan yang paling sering ditanyakan
                </h2>
                <p class="mt-3.5 text-[0.96rem] leading-relaxed text-[#4C635B]">
                    Dirancang agar warga usia 20 hingga 60+ tahun dapat memahami setiap fitur dengan cepat, tanpa istilah teknis yang membingungkan.
                </p>

                <div class="mt-6 flex flex-wrap gap-3">
                    <button
                        type="button"
                        @click="$dispatch('open-sakpintu-chat')"
                        class="civic-btn-primary px-5 py-2.5 text-[0.875rem]"
                    >
                        <i data-lucide="message-circle" class="h-4 w-4"></i>
                        Tanya Saka AI &amp; CS
                    </button>
                    <button
                        type="button"
                        @click="toggleComfort()"
                        class="civic-btn-secondary px-5 py-2.5 text-[0.875rem]"
                    >
                        <i data-lucide="eye" class="h-4 w-4 text-[#087F5B]"></i>
                        <span x-text="comfortMode ? 'Kembali ke Mode Interaktif' : 'Aktifkan Mode Nyaman'">Aktifkan Mode Nyaman</span>
                    </button>
                </div>
            </div>

            <div class="divide-y divide-[#142B24]/[0.09] rounded-3xl border border-[#142B24]/10 bg-white px-6 py-2 shadow-[0_10px_28px_-16px_rgba(7,61,48,0.12)] sm:px-8 lg:col-span-7">
                @php
                    $homeFaqs = [
                        [
                            'q' => 'Apakah SAKPINTU gratis dan harus membuat akun terlebih dahulu?',
                            'a' => '100% gratis. Anda dapat langsung menggunakan Cek Syarat, Dompet Ajaib 3D, Peta Radar 4 Warna, Cek Foto Berkas, Studio Surat A4, dan Pusat Edukasi tanpa login. Akun hanya dibutuhkan jika ingin melacak tiket pengaduan atau memakai navigasi GPS live.',
                        ],
                        [
                            'q' => 'Bagaimana perbedaan Mode Interaktif dan Mode Nyaman?',
                            'a' => 'Mode Interaktif menampilkan kota layanan 3D dan animasi panduan secara penuh. Mode Nyaman memperbesar ukuran teks, memperbesar tombol sentuh, menyederhanakan tampilan, dan menonaktifkan animasi bergerak - dengan seluruh fungsi layanan yang tetap setara.',
                        ],
                        [
                            'q' => 'Apakah foto KTP atau KK saya aman di fitur Cek Foto Berkas?',
                            'a' => 'Aman. Pengecekan ketajaman (blur) dan kompresi ukuran ≤200KB dijalankan sepenuhnya secara lokal di browser HP atau laptop Anda menggunakan HTML5 Canvas. Foto dokumen pribadi tidak pernah dikirim ke server.',
                        ],
                        [
                            'q' => 'Apakah SAKPINTU merupakan aplikasi resmi milik pemerintah?',
                            'a' => 'Bukan. SAKPINTU adalah platform kesiapan layanan publik independen yang merangkum rujukan aturan resmi (UU, PP, Perpres) untuk membantu warga sebelum datang ke loket resmi instansi terkait.',
                        ],
                        [
                            'q' => 'Bagaimana jika orang tua saya kesulitan membaca layar di loket?',
                            'a' => 'Anda dapat mengaktifkan Mode Nyaman di bagian atas halaman, menggunakan suara Saka AI, atau membuat tautan Paket Keluarga (Titip Urus) yang berhuruf besar dan memiliki kartu khusus untuk ditunjukkan langsung kepada petugas loket.',
                        ],
                    ];
                @endphp

                @foreach ($homeFaqs as $idx => $faq)
                    <div class="py-4">
                        <button
                            type="button"
                            @click="openFaq = openFaq === {{ $idx }} ? null : {{ $idx }}"
                            :aria-expanded="(openFaq === {{ $idx }}).toString()"
                            class="flex min-h-[48px] w-full items-center justify-between gap-4 py-1 text-left text-[0.96rem] font-bold text-[#142B24] transition-colors hover:text-[#087F5B]"
                        >
                            <span>{{ $faq['q'] }}</span>
                            <i data-lucide="chevron-down" class="h-4 w-4 shrink-0 text-[#5E756D] transition-transform duration-200" :class="openFaq === {{ $idx }} ? 'rotate-180 text-[#087F5B]' : ''"></i>
                        </button>
                        <div
                            x-show="openFaq === {{ $idx }}"
                            x-cloak
                            x-transition.opacity.duration.150ms
                            class="mt-2.5 pr-4 text-[0.9rem] leading-[1.7] text-[#4C635B]"
                        >
                            {{ $faq['a'] }}
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section>
