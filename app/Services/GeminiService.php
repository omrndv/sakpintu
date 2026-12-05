<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

class GeminiService
{
    public function isConfigured(): bool
    {
        return trim((string) config('services.gemini.api_key', '')) !== '';
    }

    public function modelName(): string
    {
        return (string) config('services.gemini.model', 'gemini-3.5-flash-lite');
    }

    /**
     * Ordered candidate Gemini models (primary + automatic Flash Lite failover on 429/503).
     *
     * @return array<int, string>
     */
    private function candidateModels(): array
    {
        $configured = trim($this->modelName());
        $fallbacks = (array) config('services.gemini.fallback_models', ['gemini-3.5-flash-lite', 'gemini-3.1-flash-lite']);

        return array_values(array_unique(array_filter(array_merge([$configured], $fallbacks))));
    }

    /**
     * Send a prompt to Google Gemini generateContent API.
     * Automatically fails over across configured Flash models on 429/503 and returns null gracefully on failure.
     */
    public function generateText(string $systemInstruction, string $userPrompt, array $generationConfig = []): ?string
    {
        if (! $this->isConfigured()) {
            return null;
        }

        $apiKey = (string) config('services.gemini.api_key');
        $baseUrl = rtrim((string) config('services.gemini.base_url', 'https://generativelanguage.googleapis.com/v1beta'), '/');
        $timeout = max(3, (int) config('services.gemini.timeout', 12));

        foreach ($this->candidateModels() as $model) {
            $endpoint = "{$baseUrl}/models/{$model}:generateContent";
            $genCfg = array_merge([
                'temperature' => 0.2,
                'maxOutputTokens' => 1024,
            ], $generationConfig);

            if (! str_contains($model, 'lite') && ! isset($genCfg['thinkingConfig'])) {
                $genCfg['thinkingConfig'] = ['thinkingBudget' => 0];
            }

            try {
                $response = Http::timeout($timeout)
                    ->withHeaders([
                        'Content-Type' => 'application/json',
                        'x-goog-api-key' => $apiKey,
                    ])
                    ->post($endpoint, [
                        'system_instruction' => [
                            'parts' => [['text' => $systemInstruction]],
                        ],
                        'contents' => [
                            [
                                'role' => 'user',
                                'parts' => [['text' => $userPrompt]],
                            ],
                        ],
                        'generationConfig' => $genCfg,
                    ]);

                if (! $response->successful()) {
                    Log::warning('Gemini API returned non-2xx response.', [
                        'status' => $response->status(),
                        'model' => $model,
                    ]);

                    continue;
                }

                $text = data_get($response->json(), 'candidates.0.content.parts.0.text');
                if (is_string($text) && trim($text) !== '') {
                    return trim($text);
                }
            } catch (Throwable $e) {
                Log::warning('Gemini API request failed; trying next model or fallback.', [
                    'model' => $model,
                    'error' => $e->getMessage(),
                ]);
            }
        }

        return null;
    }

    /**
     * Extract verified service slugs and rule flags from natural-language Indonesian citizen queries.
     * Output is strictly constrained to known catalog slugs to prevent tariff/procedure hallucination.
     *
     * @param  array<int, array{slug: string, name: string, short_name: string}>  $serviceCatalog
     * @return array{slugs: array<int, string>, is_pungli_concern: bool, is_sim_expired: bool, summary_note: string}|null
     */
    public function extractDiagnosisIntent(string $userQuery, array $serviceCatalog): ?array
    {
        if (! $this->isConfigured() || trim($userQuery) === '') {
            return null;
        }

        $catalogJson = json_encode($serviceCatalog, JSON_UNESCAPED_UNICODE);
        $system = <<<PROMPT
Anda adalah mesin klasifikasi layanan publik Indonesia untuk SAKPINTU (Smart Governance).
Tugas Anda: petakan keluhan warga ke slug layanan yang paling relevan HANYA dari katalog JSON berikut:
{$catalogJson}

Aturan ketat:
1. Jangan pernah mengarang slug di luar daftar katalog.
2. Jika warga kehilangan dompet/tas berisi KTP/SIM/STNK, sertakan "surat-kehilangan-polisi" dan layanan dokumen yang hilang.
3. Jika SIM disebut mati/telat/lewat masa berlaku/kedaluwarsa, pilih "sim-baru" (bukan "sim-perpanjang") dan set "is_sim_expired": true.
4. Jika warga menyebut pungli, calo, dimintai uang di luar tarif resmi, set "is_pungli_concern": true.
5. "summary_note" maksimal 1 kalimat ringkas dalam Bahasa Indonesia tentang urutan persiapan utama.

Balas HANYA dalam JSON valid dengan skema:
{"slugs":["slug"],"is_pungli_concern":false,"is_sim_expired":false,"summary_note":"..."}
PROMPT;

        $raw = $this->generateText($system, $userQuery, [
            'temperature' => 0.1,
            'maxOutputTokens' => 512,
            'responseMimeType' => 'application/json',
        ]);

        if ($raw === null) {
            return null;
        }

        // Strip markdown fences if model wraps JSON
        $clean = preg_replace('/^```(?:json)?\s*|\s*```$/m', '', trim($raw)) ?? trim($raw);
        $decoded = json_decode($clean, true);
        if (! is_array($decoded)) {
            return null;
        }

        $validSlugs = array_column($serviceCatalog, 'slug');
        $slugs = array_values(array_filter(
            (array) ($decoded['slugs'] ?? []),
            fn ($s) => is_string($s) && in_array($s, $validSlugs, true)
        ));

        return [
            'slugs' => $slugs,
            'is_pungli_concern' => (bool) ($decoded['is_pungli_concern'] ?? false),
            'is_sim_expired' => (bool) ($decoded['is_sim_expired'] ?? false),
            'summary_note' => is_string($decoded['summary_note'] ?? null) ? trim($decoded['summary_note']) : '',
        ];
    }

    /**
     * Grounded conversational reply for the citizen Live Chat widget.
     * Strictly uses verified database facts and never fabricates PNBP fees or official integrations.
     *
     * @param  array<int, array{sender_type: string, body: string}>  $history
     */
    public function chatWithContext(string $userMessage, string $catalogContext, array $history = []): ?string
    {
        if (! $this->isConfigured()) {
            return null;
        }

        $historyLines = collect($history)
            ->take(-6)
            ->map(fn (array $m) => strtoupper($m['sender_type']).': '.$m['body'])
            ->implode("\n");

        $system = <<<PROMPT
Anda adalah Asisten AI SAKPINTU (Satu Pintu Kesiapan Layanan Publik Indonesia).
Jawab pertanyaan warga dengan ringkas, ramah, terstruktur (bullet singkat), dan berbahasa Indonesia yang mudah dipahami semua umur.

Fakta Katalog Terverifikasi (WAJIB dijadikan rujukan tunggal untuk tarif & syarat):
{$catalogContext}

Aturan Keamanan & Akurasi:
1. JANGAN pernah mengarang tarif resmi PNBP atau dasar hukum di luar fakta di atas. Jika tidak ada di katalog, katakan jujur agar warga mengonfirmasi ke loket/portal instansi resmi atau klik "Chat dengan Agen (CS)".
2. JANGAN mengklaim SAKPINTU terhubung langsung dengan sistem internal Dukcapil/Polri/Samsat. SAKPINTU adalah alat persiapan warga, pelaporan transparan, dan navigasi.
3. Ingatkan fitur SAKPINTU yang relevan bila cocok: menu Diagnosa (/diagnosa), Cek Berkas on-device (/inspektor-berkas), Studio Surat A4 (/studio-surat), Peta Instansi (/peta), dan Radar Pungli (/radar-transparansi).
4. Maksimal ~140 kata agar nyaman dibaca di layar HP.
PROMPT;

        $prompt = ($historyLines !== '' ? "Riwayat singkat percakapan:\n{$historyLines}\n\n" : '')
            ."Pertanyaan warga terbaru:\n{$userMessage}";

        return $this->generateText($system, $prompt, [
            'temperature' => 0.3,
            'maxOutputTokens' => 900,
        ]);
    }

    /**
     * Multi-turn Saka Live Co-Pilot call with native Gemini Function/Tool Calling.
     *
     * @param  array<int, array<string, mixed>>  $contents
     * @param  array<int, array<string, mixed>>  $functionDeclarations
     * @return array{text: string, tool_calls: array<int, array{name: string, args: array<string, mixed>}>}|null
     */
    public function sakaAgentTurn(string $systemInstruction, array $contents, array $functionDeclarations): ?array
    {
        if (! $this->isConfigured()) {
            return null;
        }

        $apiKey = (string) config('services.gemini.api_key');
        $baseUrl = rtrim((string) config('services.gemini.base_url', 'https://generativelanguage.googleapis.com/v1beta'), '/');
        $timeout = max(5, (int) config('services.gemini.timeout', 12));

        foreach ($this->candidateModels() as $model) {
            $endpoint = "{$baseUrl}/models/{$model}:generateContent";
            $genCfg = [
                'temperature' => 0.35,
                'maxOutputTokens' => 700,
            ];
            if (! str_contains($model, 'lite')) {
                $genCfg['thinkingConfig'] = ['thinkingBudget' => 0];
            }

            try {
                $response = Http::timeout($timeout)
                    ->withHeaders([
                        'Content-Type' => 'application/json',
                        'x-goog-api-key' => $apiKey,
                    ])
                    ->post($endpoint, [
                        'system_instruction' => [
                            'parts' => [['text' => $systemInstruction]],
                        ],
                        'contents' => $contents,
                        'tools' => [
                            [
                                'functionDeclarations' => $functionDeclarations,
                            ],
                        ],
                        'toolConfig' => [
                            'functionCallingConfig' => [
                                'mode' => 'AUTO',
                            ],
                        ],
                        'generationConfig' => $genCfg,
                    ]);

                if (! $response->successful()) {
                    Log::warning('Gemini Saka tool-calling returned non-2xx.', [
                        'status' => $response->status(),
                        'model' => $model,
                    ]);

                    continue;
                }

                $parts = data_get($response->json(), 'candidates.0.content.parts', []);
                if (! is_array($parts)) {
                    continue;
                }

                $textChunks = [];
                $toolCalls = [];

                foreach ($parts as $part) {
                    if (isset($part['text']) && is_string($part['text']) && trim($part['text']) !== '') {
                        $textChunks[] = trim($part['text']);
                    }
                    if (isset($part['functionCall']) && is_array($part['functionCall'])) {
                        $name = (string) ($part['functionCall']['name'] ?? '');
                        $args = is_array($part['functionCall']['args'] ?? null) ? $part['functionCall']['args'] : [];
                        if ($name !== '') {
                            $toolCalls[] = [
                                'name' => $name,
                                'args' => $args,
                            ];
                        }
                    }
                }

                return [
                    'text' => trim(implode(' ', $textChunks)),
                    'tool_calls' => $toolCalls,
                    'model' => $model,
                ];
            } catch (Throwable $e) {
                Log::warning('Gemini Saka agent turn failed; trying next model or fallback.', [
                    'model' => $model,
                    'error' => $e->getMessage(),
                ]);
            }
        }

        return null;
    }

    /**
     * Synthesize natural Indonesian speech via ElevenLabs Multilingual v2 (priority 1)
     * or opt-in Gemini 2.5 Flash Preview TTS (priority 2). Returns null for instant browser Web Speech fallback.
     *
     * @return array{binary: string, mime: string, provider: string}|null
     */
    public function synthesizeIndonesianSpeech(string $text): ?array
    {
        $cleanText = trim(preg_replace('/\s+/', ' ', strip_tags($text)) ?? '');
        if ($cleanText === '') {
            return null;
        }

        // Priority 1: ElevenLabs Multilingual v2 (studio-grade Indonesian voice, low latency)
        $elevenKey = trim((string) config('services.elevenlabs.api_key', ''));
        if ($elevenKey !== '') {
            $voiceId = (string) config('services.elevenlabs.voice_id', 'EXAVITQu4vr4xnSDxMaL');
            $modelId = (string) config('services.elevenlabs.model_id', 'eleven_multilingual_v2');
            $timeout = max(4, (int) config('services.elevenlabs.timeout', 12));

            try {
                $res = Http::timeout($timeout)
                    ->withHeaders([
                        'xi-api-key' => $elevenKey,
                        'Accept' => 'audio/mpeg',
                        'Content-Type' => 'application/json',
                    ])
                    ->post("https://api.elevenlabs.io/v1/text-to-speech/{$voiceId}", [
                        'text' => $cleanText,
                        'model_id' => $modelId,
                        'voice_settings' => [
                            'stability' => 0.45,
                            'similarity_boost' => 0.78,
                            'style' => 0.25,
                            'use_speaker_boost' => true,
                        ],
                    ]);

                if ($res->successful() && strlen($res->body()) > 512) {
                    return [
                        'binary' => $res->body(),
                        'mime' => 'audio/mpeg',
                        'provider' => 'elevenlabs',
                    ];
                }
            } catch (Throwable $e) {
                Log::warning('ElevenLabs TTS failed; falling back.', ['error' => $e->getMessage()]);
            }
        }

        // Priority 2: Opt-in Gemini 2.5 Flash Preview TTS (wraps 24kHz PCM L16 -> WAV)
        if ($this->isConfigured() && (bool) config('services.gemini.tts_enabled', false)) {
            $apiKey = (string) config('services.gemini.api_key');
            $baseUrl = rtrim((string) config('services.gemini.base_url', 'https://generativelanguage.googleapis.com/v1beta'), '/');
            $ttsModel = (string) config('services.gemini.tts_model', 'gemini-2.5-flash-preview-tts');
            $voiceName = (string) config('services.gemini.tts_voice', 'Aoede');

            try {
                $res = Http::timeout(14)
                    ->withHeaders([
                        'Content-Type' => 'application/json',
                        'x-goog-api-key' => $apiKey,
                    ])
                    ->post("{$baseUrl}/models/{$ttsModel}:generateContent", [
                        'contents' => [
                            [
                                'parts' => [
                                    ['text' => "Bacakan dengan ramah, hangat, dan natural dalam Bahasa Indonesia: {$cleanText}"],
                                ],
                            ],
                        ],
                        'generationConfig' => [
                            'responseModalities' => ['AUDIO'],
                            'speechConfig' => [
                                'voiceConfig' => [
                                    'prebuiltVoiceConfig' => ['voiceName' => $voiceName],
                                ],
                            ],
                        ],
                    ]);

                $b64 = data_get($res->json(), 'candidates.0.content.parts.0.inlineData.data');
                if ($res->successful() && is_string($b64) && $b64 !== '') {
                    $pcm = base64_decode($b64, true);
                    if (is_string($pcm) && strlen($pcm) > 64) {
                        return [
                            'binary' => $this->wrapPcmAsWav($pcm, 24000, 1, 16),
                            'mime' => 'audio/wav',
                            'provider' => 'gemini_tts',
                        ];
                    }
                }
            } catch (Throwable $e) {
                Log::warning('Gemini TTS failed; falling back to Web Speech.', ['error' => $e->getMessage()]);
            }
        }

        return null;
    }

    private function wrapPcmAsWav(string $pcmData, int $sampleRate = 24000, int $channels = 1, int $bitsPerSample = 16): string
    {
        $dataLen = strlen($pcmData);
        $byteRate = $sampleRate * $channels * ($bitsPerSample / 8);
        $blockAlign = $channels * ($bitsPerSample / 8);

        return 'RIFF'
            .pack('V', 36 + $dataLen)
            .'WAVEfmt '
            .pack('V', 16)
            .pack('v', 1)
            .pack('v', $channels)
            .pack('V', $sampleRate)
            .pack('V', (int) $byteRate)
            .pack('v', (int) $blockAlign)
            .pack('v', $bitsPerSample)
            .'data'
            .pack('V', $dataLen)
            .$pcmData;
    }
}
