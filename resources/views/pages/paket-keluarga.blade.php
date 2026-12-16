<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="noindex, nofollow">
    <title>Panduan ke Loket untuk {{ $packet->recipient_name }} - SAKPINTU</title>
    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 32 32'%3E%3Ccircle cx='16' cy='16' r='15' fill='%230B0C0C'/%3E%3Cpath d='M10 22V13a6 6 0 0 1 12 0v9' fill='none' stroke='%23FFFFFF' stroke-width='2.4' stroke-linecap='round'/%3E%3Ccircle cx='16' cy='15' r='2.5' fill='%2300703C'/%3E%3C/svg%3E">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        @keyframes familyWave { 0%, 100% { transform: scaleY(0.35); } 50% { transform: scaleY(1); } }
        .family-wave-bar { transform-origin: bottom; animation: familyWave 900ms ease-in-out infinite; }
        @media (prefers-reduced-motion: reduce) { .family-wave-bar { animation: none; transform: scaleY(0.7); } }
    </style>
</head>
<body class="min-h-dvh bg-[#FAFAF7] text-[#17191A]">
    @php
        $mapsUrl = ($packet->office_lat && $packet->office_lng)
            ? 'https://www.google.com/maps/dir/?api=1&destination='.$packet->office_lat.','.$packet->office_lng
            : route('maps');
    @endphp

    <div
        x-data="familyGuide({
            token: @js($packet->token),
            language: @js($packet->language),
            scripts: @js($scripts),
            ttsUrl: @js(route('saka.tts')),
            pingUrl: @js(route('family.ping', ['token' => $packet->token])),
        })"
        class="mx-auto flex min-h-dvh w-full max-w-xl flex-col px-5 pt-5 pb-10"
    >
        <header class="flex items-center justify-between gap-3">
            <a href="{{ route('home') }}" class="flex items-center gap-2.5" aria-label="SAKPINTU beranda">
                <span class="flex h-9 w-9 items-center justify-center rounded-full border-[1.5px] border-[#17191A] bg-white">
                    <svg class="h-[18px] w-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M6 20V11a6 6 0 0 1 12 0v9" />
                        <circle cx="12" cy="13.5" r="2.2" fill="#17191A" stroke="none" />
                    </svg>
                </span>
                <span class="text-base font-semibold tracking-[0.02em]">SAKPINTU</span>
            </a>
            <div class="inline-flex rounded-xl border border-[#17191A]/15 bg-white p-1" role="group" aria-label="Pilih bahasa suara">
                @foreach ($scripts as $code => $script)
                    <button
                        type="button"
                        @click="setLanguage('{{ $code }}')"
                        :aria-pressed="language === '{{ $code }}' ? 'true' : 'false'"
                        class="min-h-[44px] min-w-[64px] rounded-lg px-3 text-[0.9375rem] font-semibold transition-colors"
                        :class="language === '{{ $code }}' ? 'bg-[#17191A] text-white' : 'text-[#17191A] hover:bg-[#F2F1EC]'"
                    >{{ $script['short'] }}</button>
                @endforeach
            </div>
        </header>

        <main class="mt-7 flex-1 space-y-5">
            <section aria-labelledby="family-title">
                <p class="text-[1.0625rem] font-medium text-[#005A30]">Panduan untuk {{ $packet->recipient_name }}</p>
                <h1 id="family-title" class="mt-1 text-[2rem] leading-[1.15] font-semibold tracking-[-0.02em]">{{ $packet->service_title }}</h1>
                <p class="mt-3 text-[1.125rem] leading-relaxed text-[#4F5659]">
                    Dikirim oleh {{ $packet->creator_name }}. Tujuan: <strong class="font-semibold text-[#17191A]">{{ $packet->office_name }}</strong>.
                </p>
            </section>

            <!-- Saka voice card -->
            <section class="rounded-2xl border-2 border-[#00703C] bg-white p-5" aria-labelledby="voice-title" data-ai-guide="family-voice-card">
                <div class="flex items-center justify-between gap-3">
                    <div>
                        <h2 id="voice-title" class="text-[1.125rem] font-semibold">Suara Saka</h2>
                        <p class="text-[1rem] text-[#4F5659]" x-text="speaking ? 'Sedang dibacakan' : 'Tekan tombol hijau untuk mendengarkan'"></p>
                    </div>
                    <div class="flex h-9 items-end gap-1" aria-hidden="true" x-show="speaking" x-cloak>
                        <span class="family-wave-bar h-7 w-1.5 rounded bg-[#00703C]" style="animation-delay:0ms"></span>
                        <span class="family-wave-bar h-9 w-1.5 rounded bg-[#00703C]" style="animation-delay:120ms"></span>
                        <span class="family-wave-bar h-5 w-1.5 rounded bg-[#00703C]" style="animation-delay:240ms"></span>
                        <span class="family-wave-bar h-8 w-1.5 rounded bg-[#00703C]" style="animation-delay:360ms"></span>
                    </div>
                </div>

                <p class="mt-4 text-[1.25rem] leading-relaxed font-semibold" x-text="current.greeting"></p>
                <p class="mt-2 text-[1.0625rem] leading-relaxed text-[#4F5659]" x-text="current.detail"></p>

                <button
                    type="button"
                    @click="toggleSpeech()"
                    class="btn-gov mt-5 min-h-[60px] w-full px-5 text-[1.125rem]"
                >
                    <i data-lucide="headphones" class="h-5 w-5" aria-hidden="true"></i>
                    <span x-text="speaking ? 'Hentikan suara' : 'Dengarkan suara Saka'"></span>
                </button>
                <p class="mt-3 text-[0.9375rem] leading-snug text-[#6E767A]">
                    Suara dibacakan mesin berbahasa Indonesia, jadi logat daerah mungkin belum sempurna. Teks di atas tetap bisa dibaca.
                </p>
            </section>

            <!-- Checklist -->
            @if (! empty($packet->checklist_items))
                <section aria-labelledby="bawa-title" class="rounded-2xl border border-[#17191A]/10 bg-white p-5">
                    <h2 id="bawa-title" class="text-[1.125rem] font-semibold">Yang perlu dibawa</h2>
                    <ul class="mt-3 space-y-3">
                        @foreach ($packet->checklist_items as $idx => $item)
                            <li>
                                <label class="flex min-h-[48px] cursor-pointer items-start gap-3 text-[1.0625rem] leading-snug">
                                    <input type="checkbox" class="mt-1 h-6 w-6 shrink-0 accent-[#00703C]" x-model="checked" value="{{ $idx }}">
                                    <span>{{ $item }}</span>
                                </label>
                            </li>
                        @endforeach
                    </ul>
                </section>
            @endif

            @if ($packet->notes)
                <section class="rounded-2xl border border-[#17191A]/10 bg-[#F2F1EC] p-5">
                    <h2 class="text-[1.125rem] font-semibold">Pesan dari {{ $packet->creator_name }}</h2>
                    <p class="mt-1 text-[1.0625rem] leading-relaxed">{{ $packet->notes }}</p>
                </section>
            @endif

            <!-- Three giant actions -->
            <section class="grid gap-3" aria-label="Tindakan utama">
                <button
                    type="button"
                    @click="cardOpen = true"
                    data-ai-guide="family-show-card"
                    class="flex min-h-[72px] w-full items-center gap-3 rounded-2xl bg-[#17191A] px-5 py-4 text-left text-white"
                >
                    <i data-lucide="file-check" class="h-6 w-6 shrink-0" aria-hidden="true"></i>
                    <span>
                        <span class="block text-[1.1875rem] font-semibold">Tunjukkan ke petugas</span>
                        <span class="block text-[1rem] text-white/75">Layar besar berisi tujuan dan tarif resmi</span>
                    </span>
                </button>

                <a
                    href="{{ $mapsUrl }}"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="flex min-h-[72px] w-full items-center gap-3 rounded-2xl border-2 border-[#1D70B8] bg-[#E8F1FA] px-5 py-4 text-[#0B2F57]"
                >
                    <i data-lucide="navigation" class="h-6 w-6 shrink-0" aria-hidden="true"></i>
                    <span>
                        <span class="block text-[1.1875rem] font-semibold">Buka arah jalan</span>
                        <span class="block text-[1rem]">{{ $packet->office_address ?: $packet->office_name }}</span>
                    </span>
                </a>

                <button
                    type="button"
                    @click="sendPing('sudah_tiba')"
                    :disabled="pinging"
                    class="flex min-h-[72px] w-full items-center gap-3 rounded-2xl border-2 border-[#B45309] bg-[#FEF3C7] px-5 py-4 text-left text-[#4A2A04] disabled:opacity-60"
                >
                    <i data-lucide="message-circle" class="h-6 w-6 shrink-0" aria-hidden="true"></i>
                    <span>
                        <span class="block text-[1.1875rem] font-semibold">Kabari anak saya</span>
                        <span class="block text-[1rem]">Sudah sampai di lokasi</span>
                    </span>
                </button>

                <button
                    type="button"
                    @click="sendPing('butuh_bantuan')"
                    :disabled="pinging"
                    class="min-h-[56px] w-full rounded-2xl border border-[#17191A]/20 bg-white px-5 py-3 text-[1.0625rem] font-semibold text-[#17191A] disabled:opacity-60"
                >
                    Saya butuh bantuan di loket
                </button>
            </section>

            <p x-show="pingMessage" x-cloak role="status" aria-live="polite" class="rounded-xl border border-[#00703C]/30 bg-[#EAF4EE] p-4 text-[1.0625rem] font-medium text-[#005A30]" x-text="pingMessage"></p>
            <a x-show="pingLink" x-cloak :href="pingLink" target="_blank" rel="noopener noreferrer" class="btn-gov min-h-[56px] w-full px-5 text-[1.0625rem]">Kirim kabar lewat WhatsApp</a>

            @if ($packet->last_ping_at)
                <p class="text-[0.9375rem] text-[#6E767A]">Kabar terakhir: {{ $packet->last_ping_status === 'sudah_tiba' ? 'sudah tiba' : 'butuh bantuan' }}, {{ $packet->last_ping_at->diffForHumans() }}.</p>
            @endif
        </main>

        <footer class="mt-8 text-[0.9375rem] leading-relaxed text-[#6E767A]">
            Panduan ini membantu persiapan. Persyaratan dan tarif dapat berbeda antar daerah, jadi ikuti petunjuk resmi di loket.
        </footer>

        <!-- Full-screen card for the officer -->
        <div
            x-show="cardOpen"
            x-cloak
            x-transition.opacity.duration.150ms
            @keydown.escape.window="cardOpen = false"
            class="fixed inset-0 z-50 flex flex-col bg-[#FAFAF7] p-5"
            role="dialog"
            aria-modal="true"
            aria-labelledby="card-title"
        >
            <div class="mx-auto flex w-full max-w-xl flex-1 flex-col">
                <div class="flex items-center justify-between">
                    <p class="text-[1rem] font-semibold text-[#005A30]">Untuk petugas loket</p>
                    <button type="button" @click="cardOpen = false" class="min-h-[48px] rounded-xl border border-[#17191A]/20 bg-white px-5 text-[1.0625rem] font-semibold">Tutup</button>
                </div>
                <h2 id="card-title" class="mt-6 text-[2.25rem] leading-[1.1] font-semibold tracking-[-0.02em]">{{ $packet->service_title }}</h2>
                <dl class="mt-6 space-y-5 text-[1.25rem] leading-snug">
                    <div>
                        <dt class="text-[1rem] font-semibold text-[#6E767A]">Pemohon</dt>
                        <dd class="font-semibold">{{ $packet->recipient_name }}</dd>
                    </div>
                    <div>
                        <dt class="text-[1rem] font-semibold text-[#6E767A]">Tarif resmi</dt>
                        <dd class="font-semibold text-[#005A30]">{{ $packet->fee_label }}</dd>
                    </div>
                    @if ($packet->legal_basis)
                        <div>
                            <dt class="text-[1rem] font-semibold text-[#6E767A]">Dasar hukum</dt>
                            <dd>{{ $packet->legal_basis }}</dd>
                        </div>
                    @endif
                    @if (! empty($packet->checklist_items))
                        <div>
                            <dt class="text-[1rem] font-semibold text-[#6E767A]">Berkas yang dibawa</dt>
                            <dd>
                                <ul class="mt-1 list-disc space-y-1 pl-6">
                                    @foreach ($packet->checklist_items as $item)
                                        <li>{{ $item }}</li>
                                    @endforeach
                                </ul>
                            </dd>
                        </div>
                    @endif
                </dl>
                <p class="mt-auto pt-8 text-[1rem] leading-relaxed text-[#4F5659]">
                    Mohon bantu kami memastikan biaya sesuai ketentuan resmi dan meminta bukti pembayaran bila ada pungutan.
                </p>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('familyGuide', (config) => ({
                language: config.language,
                scripts: config.scripts,
                speaking: false,
                cardOpen: false,
                checked: [],
                pinging: false,
                pingMessage: '',
                pingLink: '',
                audio: null,

                get current() {
                    return this.scripts[this.language] || this.scripts.id;
                },

                setLanguage(code) {
                    if (!this.scripts[code]) return;
                    this.stopSpeech();
                    this.language = code;
                },

                stopSpeech() {
                    this.speaking = false;
                    if (this.audio) {
                        this.audio.pause();
                        this.audio = null;
                    }
                    if ('speechSynthesis' in window) window.speechSynthesis.cancel();
                },

                async toggleSpeech() {
                    if (this.speaking) {
                        this.stopSpeech();
                        return;
                    }
                    this.speaking = true;
                    const text = this.current.speech.slice(0, 470);

                    try {
                        const res = await fetch(config.ttsUrl, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'audio/*',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '',
                            },
                            body: JSON.stringify({ text }),
                        });
                        if (res.status === 200) {
                            const blob = await res.blob();
                            if (!this.speaking) return;
                            this.audio = new Audio(URL.createObjectURL(blob));
                            this.audio.onended = () => { this.speaking = false; };
                            this.audio.onerror = () => this.speakWithBrowser(text);
                            await this.audio.play();
                            return;
                        }
                    } catch (e) {
                        // fall through to browser speech
                    }
                    if (this.speaking) this.speakWithBrowser(text);
                },

                speakWithBrowser(text) {
                    if (!('speechSynthesis' in window)) {
                        this.speaking = false;
                        return;
                    }
                    window.speechSynthesis.cancel();
                    const utter = new SpeechSynthesisUtterance(text);
                    utter.lang = 'id-ID';
                    utter.rate = 0.85;
                    utter.onend = () => { this.speaking = false; };
                    utter.onerror = () => { this.speaking = false; };
                    window.speechSynthesis.speak(utter);
                },

                async sendPing(status) {
                    if (this.pinging) return;
                    this.pinging = true;
                    this.pingMessage = '';
                    this.pingLink = '';
                    try {
                        const res = await fetch(config.pingUrl, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '',
                            },
                            body: JSON.stringify({ status }),
                        });
                        if (!res.ok) throw new Error('ping failed');
                        const data = await res.json();
                        this.pingMessage = status === 'sudah_tiba'
                            ? 'Kabar sudah dicatat. Tekan tombol di bawah untuk mengirimnya lewat WhatsApp.'
                            : 'Permintaan bantuan sudah dicatat. Tekan tombol di bawah untuk menghubungi keluarga.';
                        this.pingLink = data.whatsapp_url || '';
                    } catch (e) {
                        this.pingMessage = 'Kabar belum terkirim. Coba lagi sebentar.';
                    } finally {
                        this.pinging = false;
                        this.$nextTick(() => window.refreshLucideIcons?.());
                    }
                },
            }));
        });
    </script>
</body>
</html>
