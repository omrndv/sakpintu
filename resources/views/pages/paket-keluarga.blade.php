<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="noindex, nofollow">
    <title>Panduan ke Loket untuk {{ $packet->recipient_name }} - SAKPINTU</title>
    <link rel="icon" type="image/png" href="{{ asset('images/sakpintu/logo-sakpintu.png') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        @keyframes familyWave { 0%, 100% { transform: scaleY(0.35); } 50% { transform: scaleY(1); } }
        .family-wave-bar { transform-origin: bottom; animation: familyWave 900ms ease-in-out infinite; }
        @media (prefers-reduced-motion: reduce) { .family-wave-bar { animation: none; transform: scaleY(0.7); } }
    </style>
</head>
<body class="min-h-dvh bg-[#F6F7F5] text-[#161B18]">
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
        class="min-h-dvh w-full"
    >
        <!-- Clean Official Top Navbar (Consistent with SAKPINTU Branding) -->
        <header class="sticky top-0 z-40 border-b border-black/[0.07] bg-white/95 backdrop-blur-md">
            <div class="mx-auto flex h-16 max-w-2xl items-center justify-between gap-3 px-4 sm:px-6">
                <a href="{{ auth()->check() ? route('portal.warga') : route('home') }}" class="flex min-w-0 items-center gap-2.5" aria-label="Kembali ke SAKPINTU">
                    <img
                        src="{{ asset('images/sakpintu/logo-sakpintu.png') }}"
                        alt="Logo SAKPINTU"
                        class="h-8 w-8 shrink-0 rounded-lg object-contain"
                    >
                    <div class="min-w-0 leading-tight">
                        <span class="block text-[0.9375rem] font-bold tracking-[0.02em] text-[#111827]">SAKPINTU</span>
                        <span class="block text-[0.68rem] font-semibold text-[#006636]">Mode Lansia · Tanpa Login</span>
                    </div>
                </a>

                <div class="inline-flex shrink-0 rounded-xl border border-[#DCE7E1] bg-[#F7FAF8] p-1" role="group" aria-label="Pilih bahasa suara">
                    @foreach ($scripts as $code => $script)
                        <button
                            type="button"
                            @click="setLanguage('{{ $code }}')"
                            :aria-pressed="language === '{{ $code }}' ? 'true' : 'false'"
                            class="min-h-[38px] rounded-lg px-2.5 text-[0.82rem] font-bold transition-all sm:px-3.5 sm:text-[0.875rem]"
                            :class="language === '{{ $code }}' ? 'bg-[#006636] text-white shadow-xs' : 'text-[#4B5563] hover:text-[#111827]'"
                        >{{ $script['short'] }}</button>
                    @endforeach
                </div>
            </div>
        </header>

        <main class="mx-auto w-full max-w-2xl flex-1 space-y-5 px-4 pt-6 pb-14 sm:px-6">
            <!-- Hero Summary Card -->
            <section aria-labelledby="family-title" class="rounded-3xl border border-black/[0.07] bg-white p-5 shadow-[0_4px_20px_rgba(15,76,58,0.05)] sm:p-7">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <span class="inline-flex items-center gap-1.5 rounded-full bg-[#EDF7F2] px-3 py-1 text-[0.82rem] font-bold text-[#006636]">
                        <i data-lucide="heart-handshake" class="h-4 w-4"></i>
                        <span>Untuk {{ $packet->recipient_name }}</span>
                    </span>
                    <span class="text-[0.82rem] font-medium text-[#6B7280]">Dari {{ $packet->creator_name }}</span>
                </div>

                <h1 id="family-title" class="mt-3.5 text-[1.65rem] leading-[1.18] font-bold tracking-[-0.02em] text-[#111827] sm:text-[2.1rem]">
                    {{ $packet->service_title }}
                </h1>

                <div class="mt-4 flex items-start gap-2.5 rounded-2xl border border-[#00703C]/15 bg-[#F4FAF6] px-4 py-3 text-[0.98rem] text-[#161B18]">
                    <i data-lucide="map-pin" class="mt-0.5 h-5 w-5 shrink-0 text-[#006636]"></i>
                    <div>
                        <span class="block text-[0.76rem] font-semibold text-[#59635E]">Lokasi Tujuan</span>
                        <strong class="font-bold text-[#111827]">{{ $packet->office_name }}</strong>
                    </div>
                </div>
            </section>

            <!-- Saka Voice Card (Elevated Editorial Emerald Design) -->
            <section class="overflow-hidden rounded-3xl border border-[#00703C]/25 bg-white shadow-[0_10px_28px_-12px_rgba(11,83,56,0.18)]" aria-labelledby="voice-title" data-ai-guide="family-voice-card">
                <div class="warga-hero-banner-bg flex items-center justify-between gap-3 px-5 py-4 text-white sm:px-6">
                    <div class="flex items-center gap-3">
                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-2xl bg-white/15 text-white ring-1 ring-white/25">
                            <i data-lucide="headphones" class="h-5 w-5"></i>
                        </span>
                        <div>
                            <h2 id="voice-title" class="text-[1.0625rem] font-bold text-white">Pemandu Suara Saka</h2>
                            <p class="text-[0.84rem] text-white/80" x-text="speaking ? 'Sedang membacakan panduan...' : 'Tekan tombol di bawah untuk mendengarkan'"></p>
                        </div>
                    </div>
                    <div class="flex h-8 items-end gap-1" aria-hidden="true" x-show="speaking" x-cloak>
                        <span class="family-wave-bar h-6 w-1.5 rounded bg-[#A7F3D0]" style="animation-delay:0ms"></span>
                        <span class="family-wave-bar h-8 w-1.5 rounded bg-[#A7F3D0]" style="animation-delay:120ms"></span>
                        <span class="family-wave-bar h-4 w-1.5 rounded bg-[#A7F3D0]" style="animation-delay:240ms"></span>
                        <span class="family-wave-bar h-7 w-1.5 rounded bg-[#A7F3D0]" style="animation-delay:360ms"></span>
                    </div>
                </div>

                <div class="p-5 sm:p-6">
                    <p class="text-[1.2rem] leading-relaxed font-bold text-[#111827] sm:text-[1.3rem]" x-text="current.greeting"></p>
                    <p class="mt-2.5 text-[1.02rem] leading-relaxed text-[#4B5563]" x-text="current.detail"></p>

                    <button
                        type="button"
                        @click="toggleSpeech()"
                        class="btn-gov mt-5 min-h-[56px] w-full !rounded-2xl px-5 text-[1.0625rem] font-bold shadow-md"
                    >
                        <i data-lucide="volume-2" class="h-5 w-5" aria-hidden="true"></i>
                        <span x-text="speaking ? 'Hentikan Suara Saka' : 'Dengarkan Suara Saka'"></span>
                    </button>
                    <p class="mt-3 text-center text-[0.82rem] leading-snug text-[#6B7280]">
                        Suara dibacakan otomatis. Teks besar di atas tetap bisa dibaca langsung atau ditunjukkan ke petugas loket.
                    </p>
                </div>
            </section>

            <!-- Checklist -->
            @if (! empty($packet->checklist_items))
                <section aria-labelledby="bawa-title" class="rounded-3xl border border-black/[0.07] bg-white p-5 shadow-[0_2px_12px_rgba(0,0,0,0.03)] sm:p-6">
                    <h2 id="bawa-title" class="text-[1.125rem] font-bold text-[#111827]">Berkas yang Perlu Dibawa</h2>
                    <ul class="mt-3.5 space-y-2.5">
                        @foreach ($packet->checklist_items as $idx => $item)
                            <li>
                                <label class="flex min-h-[52px] cursor-pointer items-center gap-3.5 rounded-2xl border border-black/[0.06] bg-[#FAFAF7] px-4 py-3 text-[1.02rem] leading-snug font-medium text-[#111827] transition-colors has-[:checked]:border-[#00703C]/30 has-[:checked]:bg-[#EDF7F2]">
                                    <input type="checkbox" class="h-6 w-6 shrink-0 rounded accent-[#006636]" x-model="checked" value="{{ $idx }}">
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
