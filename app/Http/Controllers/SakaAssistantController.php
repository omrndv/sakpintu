<?php

namespace App\Http\Controllers;

use App\Models\CivicService;
use App\Services\GeminiService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class SakaAssistantController extends Controller
{
    private const ALLOWED_PATHS = [
        '/',
        '/dompet-ajaib',
        '/diagnosa',
        '/peta',
        '/inspektor-berkas',
        '/studio-surat',
        '/radar-transparansi',
        '/portal-warga',
        '/portal-warga/dompet-ajaib',
        '/portal-warga/peta',
        '/portal-warga/diagnosa',
        '/portal-warga/berkas',
        '/portal-warga/surat',
        '/portal-warga/radar',
        '/masuk',
    ];

    public function __construct(
        private readonly GeminiService $gemini
    ) {}

    /**
     * Conversational + Agentic Tool-Calling endpoint for Saka Live Voice Co-Pilot.
     */
    public function chat(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'message' => ['required', 'string', 'max:600'],
            'current_pathname' => ['nullable', 'string', 'max:120'],
            'history' => ['nullable', 'array', 'max:12'],
            'history.*.role' => ['required_with:history', 'string', 'in:user,model'],
            'history.*.text' => ['required_with:history', 'string', 'max:600'],
            'registry' => ['nullable', 'array'],
        ]);

        $userMessage = trim($validated['message']);
        $currentPath = $this->sanitizePath($validated['current_pathname'] ?? '/') ?? '/';
        $history = $validated['history'] ?? [];
        $registry = $validated['registry'] ?? [];

        $catalogFacts = CivicService::orderBy('priority_order')
            ->get()
            ->map(fn (CivicService $s) => "- {$s->short_name} ({$s->agency}): tarif resmi {$s->formatted_fee}, SLA {$s->sla_estimate}, rujukan {$s->legal_basis}")
            ->implode("\n");

        $routesText = collect($registry['routes'] ?? [])
            ->map(fn ($r) => '- '.($r['path'] ?? '/').' ('.($r['name'] ?? '').'): '.($r['purpose'] ?? ''))
            ->implode("\n");

        $targetsText = collect($registry['targets'] ?? [])
            ->map(fn ($t) => '- id="'.($t['id'] ?? '').'" di '.($t['path'] ?? '/').' ('.($t['label'] ?? '').'): '.($t['desc'] ?? ''))
            ->implode("\n");

        $systemInstruction = <<<PROMPT
Kamu adalah **Saka**, karakter pemandu AI suara interaktif (Live Co-Pilot) di aplikasi **SAKPINTU** (Satu Pintu Kesiapan Layanan Publik Indonesia).

Gaya bicara:
- Ramah, hangat, komunikatif, natural khas Bahasa Indonesia sehari-hari yang sopan (panggil dirimu "Saka").
- Jawaban singkat dan enak didengar saat dibacakan suara (maksimal 2-3 kalimat pendek, tanpa markdown tebal/bullet rumit, tanpa emoji).
- Selalu sadar posisi halaman aktif warga saat ini: "{$currentPath}".

Fakta Katalog Resmi SAKPINTU (WAJIB dipakai untuk tarif & layanan, JANGAN pernah mengarang biaya):
{$catalogFacts}

Daftar Halaman SAKPINTU:
{$routesText}

Daftar Elemen Layar (`data-ai-guide`) yang Bisa Kamu Sorot dengan Spotlight:
{$targetsText}

Aturan Pemakaian Tool (Function Calling):
1. Jika warga ingin melakukan sesuatu, mencari halaman, mengurus dokumen (dompet hilang, KTP, SIM, Paspor, SKCK, NIB), mengecek foto berkas, membuat surat A4, mengecek/melapor pungli, atau mencari lokasi kantor -> PANGGIL tool `focus_and_highlight` atau `start_guided_workflow` atau `navigate_to_page` dengan `targetId` dan `path` yang PERSIS sesuai daftar di atas!
2. Jika warga meminta panduan langkah demi langkah ("pandu saya", "ajarin cara...", "dompet saya hilang", "cara lapor pungli"), panggil `start_guided_workflow`.
3. Jika warga meminta mematikan sorotan ("tutup panduan", "selesai", "hilangkan sorotan"), panggil `clear_guide`.
4. Jika warga hanya mengobrol atau bertanya info tarif/syarat umum, jawab ramah langsung tanpa memaksa pindah halaman, atau tawarkan untuk menyorot tombol terkait.
5. Selalu sertakan ucapan ramah singkat dalam Bahasa Indonesia bersama pemanggilan tool agar suara Saka menjelaskan aksinya.
PROMPT;

        $contents = [];
        foreach (array_slice($history, -8) as $turn) {
            $contents[] = [
                'role' => $turn['role'] === 'model' ? 'model' : 'user',
                'parts' => [['text' => $turn['text']]],
            ];
        }
        $contents[] = [
            'role' => 'user',
            'parts' => [['text' => "[Halaman saat ini: {$currentPath}] {$userMessage}"]],
        ];

        $aiTurn = $this->gemini->sakaAgentTurn($systemInstruction, $contents, $this->functionDeclarations());

        if ($aiTurn !== null && ($aiTurn['text'] !== '' || ! empty($aiTurn['tool_calls']))) {
            $sanitizedCalls = $this->sanitizeToolCalls($aiTurn['tool_calls']);
            $replyText = $aiTurn['text'] !== ''
                ? $this->cleanForSpeech($aiTurn['text'])
                : $this->defaultSpeechForToolCalls($sanitizedCalls);

            return response()->json([
                'reply' => $replyText,
                'tool_calls' => $sanitizedCalls,
                'engine' => 'gemini',
                'model' => (string) ($aiTurn['model'] ?? $this->gemini->modelName()),
            ]);
        }

        // Graceful deterministic Indonesian Agentic Fallback so live guidance works 100% even offline/quota-limited
        $fallback = $this->deterministicFallback($userMessage, $currentPath);

        return response()->json([
            'reply' => $fallback['reply'],
            'tool_calls' => $fallback['tool_calls'],
            'engine' => 'local_fallback',
            'model' => 'sakpintu-agent-local',
        ]);
    }

    /**
     * Optional Neural Indonesian TTS endpoint (ElevenLabs Multilingual v2 -> Gemini TTS -> 204 Web Speech fallback).
     */
    public function tts(Request $request): Response
    {
        $validated = $request->validate([
            'text' => ['required', 'string', 'max:480'],
        ]);

        $audio = $this->gemini->synthesizeIndonesianSpeech($validated['text']);
        if ($audio === null) {
            return response()->noContent();
        }

        return response($audio['binary'], 200, [
            'Content-Type' => $audio['mime'],
            'X-Saka-TTS-Provider' => $audio['provider'],
            'Cache-Control' => 'no-store',
        ]);
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function functionDeclarations(): array
    {
        return [
            [
                'name' => 'navigate_to_page',
                'description' => 'Memindahkan layar pengguna secara otomatis ke halaman tujuan di aplikasi SAKPINTU.',
                'parameters' => [
                    'type' => 'OBJECT',
                    'properties' => [
                        'path' => ['type' => 'STRING', 'description' => 'Path route SAKPINTU yang valid, misal /peta, /diagnosa, /dompet-ajaib, /inspektor-berkas, /studio-surat, /radar-transparansi, /portal-warga, /masuk.'],
                        'reason' => ['type' => 'STRING', 'description' => 'Alasan singkat mengapa halaman ini dibuka.'],
                    ],
                    'required' => ['path'],
                ],
            ],
            [
                'name' => 'focus_and_highlight',
                'description' => 'Menyorot tombol, kolom, atau bagian spesifik pada layar dengan Interactive Spotlight Overlay + panah penunjuk. Jika target berada di halaman lain, sistem akan otomatis pindah halaman dulu.',
                'parameters' => [
                    'type' => 'OBJECT',
                    'properties' => [
                        'path' => ['type' => 'STRING', 'description' => 'Path route tempat elemen berada (opsional jika di halaman saat ini).'],
                        'targetId' => ['type' => 'STRING', 'description' => 'Nilai atribut data-ai-guide elemen target persis dari registry.'],
                        'title' => ['type' => 'STRING', 'description' => 'Judul singkat kartu panduan (3-6 kata).'],
                        'instruction' => ['type' => 'STRING', 'description' => 'Instruksi singkat dan jelas tentang apa yang perlu dilakukan warga pada elemen ini.'],
                        'badgeText' => ['type' => 'STRING', 'description' => 'Label pendek opsional misal Langkah 1 atau Tips Saka.'],
                        'position' => ['type' => 'STRING', 'description' => 'Posisi kartu panduan: auto, top, bottom, left, right.'],
                    ],
                    'required' => ['targetId', 'title', 'instruction'],
                ],
            ],
            [
                'name' => 'start_guided_workflow',
                'description' => 'Memulai panduan interaktif multi-langkah lintas halaman yang otomatis lanjut ke langkah berikutnya begitu warga mengklik target.',
                'parameters' => [
                    'type' => 'OBJECT',
                    'properties' => [
                        'workflowName' => ['type' => 'STRING', 'description' => 'Nama singkat alur panduan.'],
                        'steps' => [
                            'type' => 'ARRAY',
                            'description' => 'Daftar langkah panduan berurutan (2 sampai 4 langkah).',
                            'items' => [
                                'type' => 'OBJECT',
                                'properties' => [
                                    'path' => ['type' => 'STRING'],
                                    'targetId' => ['type' => 'STRING'],
                                    'title' => ['type' => 'STRING'],
                                    'instruction' => ['type' => 'STRING'],
                                    'badgeText' => ['type' => 'STRING'],
                                ],
                                'required' => ['path', 'targetId', 'title', 'instruction'],
                            ],
                        ],
                    ],
                    'required' => ['workflowName', 'steps'],
                ],
            ],
            [
                'name' => 'clear_guide',
                'description' => 'Menghapus sorotan spotlight dan menutup panduan aktif pada layar.',
                'parameters' => [
                    'type' => 'OBJECT',
                    'properties' => [
                        'reason' => ['type' => 'STRING'],
                    ],
                ],
            ],
        ];
    }

    /**
     * @param  array<int, array{name: string, args: array<string, mixed>}>  $calls
     * @return array<int, array{name: string, args: array<string, mixed>}>
     */
    private function sanitizeToolCalls(array $calls): array
    {
        $allowedNames = ['navigate_to_page', 'focus_and_highlight', 'start_guided_workflow', 'clear_guide'];
        $clean = [];

        foreach ($calls as $call) {
            $name = $call['name'] ?? '';
            $args = is_array($call['args'] ?? null) ? $call['args'] : [];
            if (! in_array($name, $allowedNames, true)) {
                continue;
            }

            if ($name === 'navigate_to_page') {
                $path = $this->sanitizePath($args['path'] ?? null);
                if (! $path) {
                    continue;
                }
                $clean[] = [
                    'name' => 'navigate_to_page',
                    'args' => [
                        'path' => $path,
                        'reason' => trim((string) ($args['reason'] ?? '')),
                    ],
                ];
            } elseif ($name === 'focus_and_highlight') {
                $targetId = preg_replace('/[^a-z0-9\-_]/i', '', (string) ($args['targetId'] ?? ''));
                if ($targetId === '') {
                    continue;
                }
                $path = isset($args['path']) ? $this->sanitizePath((string) $args['path']) : null;
                $pos = (string) ($args['position'] ?? 'auto');
                $clean[] = [
                    'name' => 'focus_and_highlight',
                    'args' => [
                        'path' => $path,
                        'targetId' => $targetId,
                        'title' => trim((string) ($args['title'] ?? 'Panduan Saka')),
                        'instruction' => trim((string) ($args['instruction'] ?? 'Silakan klik area yang disorot ini.')),
                        'badgeText' => trim((string) ($args['badgeText'] ?? 'Panduan Saka')),
                        'position' => in_array($pos, ['auto', 'top', 'bottom', 'left', 'right'], true) ? $pos : 'auto',
                    ],
                ];
            } elseif ($name === 'start_guided_workflow') {
                $rawSteps = is_array($args['steps'] ?? null) ? $args['steps'] : [];
                $steps = [];
                foreach (array_slice($rawSteps, 0, 5) as $idx => $st) {
                    if (! is_array($st)) {
                        continue;
                    }
                    $targetId = preg_replace('/[^a-z0-9\-_]/i', '', (string) ($st['targetId'] ?? ''));
                    $path = $this->sanitizePath((string) ($st['path'] ?? '/'));
                    if ($targetId === '' || ! $path) {
                        continue;
                    }
                    $steps[] = [
                        'path' => $path,
                        'targetId' => $targetId,
                        'title' => trim((string) ($st['title'] ?? 'Langkah '.($idx + 1))),
                        'instruction' => trim((string) ($st['instruction'] ?? 'Klik elemen yang disorot ini untuk lanjut.')),
                        'badgeText' => trim((string) ($st['badgeText'] ?? 'Langkah '.($idx + 1))),
                    ];
                }
                if (! empty($steps)) {
                    $clean[] = [
                        'name' => 'start_guided_workflow',
                        'args' => [
                            'workflowName' => trim((string) ($args['workflowName'] ?? 'Panduan SAKPINTU')),
                            'steps' => $steps,
                        ],
                    ];
                }
            } elseif ($name === 'clear_guide') {
                $clean[] = [
                    'name' => 'clear_guide',
                    'args' => ['reason' => trim((string) ($args['reason'] ?? ''))],
                ];
            }
        }

        return $clean;
    }

    private function sanitizePath(?string $raw): ?string
    {
        if (! is_string($raw) || trim($raw) === '') {
            return null;
        }
        $parsed = parse_url(trim($raw));
        $path = $parsed['path'] ?? '';
        if (! in_array($path, self::ALLOWED_PATHS, true)) {
            return null;
        }
        if (! empty($parsed['query'])) {
            return $path.'?'.$parsed['query'];
        }

        return $path;
    }

    private function cleanForSpeech(string $text): string
    {
        $clean = preg_replace('/[*_`#]+/', '', $text) ?? $text;
        $clean = preg_replace('/\s+/', ' ', trim($clean)) ?? trim($clean);

        return $clean;
    }

    /**
     * @param  array<int, array{name: string, args: array<string, mixed>}>  $calls
     */
    private function defaultSpeechForToolCalls(array $calls): string
    {
        $first = $calls[0] ?? null;
        if (! $first) {
            return 'Siap! Ada lagi yang bisa Saka bantu di Sakpintu?';
        }

        return match ($first['name']) {
            'clear_guide' => 'Oke, panduan layarnya sudah Saka tutup ya. Panggil Saka lagi kapan saja!',
            'navigate_to_page' => 'Siap! Saka langsung antarkan layarnya ke halaman yang kamu butuhkan ya.',
            'start_guided_workflow' => 'Siap! Saka mulai panduan langkah demi langkahnya ya, ikuti sorotan di layar.',
            'focus_and_highlight' => trim((string) ($first['args']['instruction'] ?? 'Nah, ini bagian yang perlu kamu klik ya!')),
            default => 'Siap! Saka bantu arahkan layarnya ya.',
        };
    }

    /**
     * Smart local fallback that still drives real spotlight & multi-step workflows.
     *
     * @return array{reply: string, tool_calls: array<int, array{name: string, args: array<string, mixed>}>}
     */
    private function deterministicFallback(string $message, string $currentPath): array
    {
        $q = mb_strtolower($message);

        if (str_contains($q, 'tutup panduan') || str_contains($q, 'hilangkan sorotan') || str_contains($q, 'stop panduan') || $q === 'selesai') {
            return [
                'reply' => 'Baik, sorotan panduannya sudah Saka matikan. Kalau butuh bantuan lagi tinggal bicara saja ya!',
                'tool_calls' => [['name' => 'clear_guide', 'args' => ['reason' => 'user_requested']]],
            ];
        }

        if (str_contains($q, 'dompet') || str_contains($q, 'kecopetan')) {
            return [
                'reply' => 'Tenang, Saka bantu urus dompet hilang langkah demi langkah. Pertama pilih kartu yang hilang di Dompet Ajaib ya!',
                'tool_calls' => [[
                    'name' => 'start_guided_workflow',
                    'args' => [
                        'workflowName' => 'Panduan Dompet Hilang',
                        'steps' => [
                            [
                                'path' => '/dompet-ajaib',
                                'targetId' => 'dompet-card-stage',
                                'title' => 'Pilih Kartu yang Hilang',
                                'instruction' => 'Ketuk kartu KTP-el, SIM C, atau STNK yang hilang agar urutan instansi langsung tersusun otomatis.',
                                'badgeText' => 'Langkah 1',
                            ],
                            [
                                'path' => '/dompet-ajaib',
                                'targetId' => 'dompet-launch-map',
                                'title' => 'Lihat Simulasi Peta 3D',
                                'instruction' => 'Klik tombol ini untuk melihat rute berantai 20 detik ke Polsek, Disdukcapil, Satpas, dan Samsat.',
                                'badgeText' => 'Langkah 2',
                            ],
                        ],
                    ],
                ]],
            ];
        }

        if (str_contains($q, 'peta') || str_contains($q, 'lokasi') || str_contains($q, 'kantor') || str_contains($q, 'rute') || str_contains($q, 'satpas') || str_contains($q, 'mpp')) {
            return [
                'reply' => 'Siap! Saka arahkan ke Peta Instansi ya. Ketik tujuanmu di kolom pencarian ini, nanti tampil foto lokasi, radar pungli, dan pilihan rute.',
                'tool_calls' => [[
                    'name' => 'focus_and_highlight',
                    'args' => [
                        'path' => '/peta',
                        'targetId' => 'peta-search-input',
                        'title' => 'Cari Lokasi Instansi',
                        'instruction' => 'Ketik tujuan seperti buat SIM, paspor, atau dompet hilang di sini, lalu tekan Cari.',
                        'badgeText' => 'Peta & Rute',
                        'position' => 'bottom',
                    ],
                ]],
            ];
        }

        if (str_contains($q, 'foto') || str_contains($q, 'kompres') || str_contains($q, 'berkas') || str_contains($q, 'blur') || str_contains($q, '200')) {
            return [
                'reply' => 'Bisa banget! Saka bawa ke Cek Berkas ya. Semua foto dicek ketajamannya dan dikompres 100% lokal di perangkatmu.',
                'tool_calls' => [[
                    'name' => 'start_guided_workflow',
                    'args' => [
                        'workflowName' => 'Cek & Kompres Foto Berkas',
                        'steps' => [
                            [
                                'path' => '/inspektor-berkas',
                                'targetId' => 'inspector-presets',
                                'title' => 'Pilih Target Portal',
                                'instruction' => 'Pilih dulu batas ukuran portal seperti M-Paspor 200 KB atau OSS 500 KB.',
                                'badgeText' => 'Langkah 1',
                            ],
                            [
                                'path' => '/inspektor-berkas',
                                'targetId' => 'inspector-upload-btn',
                                'title' => 'Pilih Foto Berkas',
                                'instruction' => 'Klik tombol ini untuk memilih foto KTP, KK, atau pasfoto Anda.',
                                'badgeText' => 'Langkah 2',
                            ],
                        ],
                    ],
                ]],
            ];
        }

        if (str_contains($q, 'surat') || str_contains($q, 'kuasa') || str_contains($q, 'kehilangan') || str_contains($q, 'a4')) {
            return [
                'reply' => 'Saka arahkan ke Studio Surat A4 ya! Kamu tinggal pilih jenis suratnya, isi data atau klik contoh otomatis, lalu cetak gratis.',
                'tool_calls' => [[
                    'name' => 'focus_and_highlight',
                    'args' => [
                        'path' => '/studio-surat',
                        'targetId' => 'studio-template-picker',
                        'title' => 'Pilih Template Surat A4',
                        'instruction' => 'Pilih jenis surat resmi yang Anda butuhkan seperti Surat Kehilangan atau Surat Kuasa.',
                        'badgeText' => 'Studio Surat',
                        'position' => 'bottom',
                    ],
                ]],
            ];
        }

        if (str_contains($q, 'pungli') || str_contains($q, 'calo') || str_contains($q, 'lapor') || str_contains($q, 'mahal') || str_contains($q, 'tarif')) {
            return [
                'reply' => 'Jangan mau kena pungli! Yuk cek selisih tarif resminya dulu di Kalkulator Radar Pungli, lalu laporkan resmi lewat Portal Warga.',
                'tool_calls' => [[
                    'name' => 'start_guided_workflow',
                    'args' => [
                        'workflowName' => 'Cek & Lapor Pungli',
                        'steps' => [
                            [
                                'path' => '/radar-transparansi',
                                'targetId' => 'radar-calculator-form',
                                'title' => 'Cek Selisih Pungli',
                                'instruction' => 'Pilih jenis layanan dan masukkan nominal yang diminta petugas untuk melihat dasar hukum tarif resminya.',
                                'badgeText' => 'Langkah 1',
                            ],
                            [
                                'path' => '/portal-warga',
                                'targetId' => 'portal-lapor-btn',
                                'title' => 'Kirim Laporan Resmi',
                                'instruction' => 'Klik Laporkan Pungli ini untuk membuat tiket pelaporan resmi yang bisa dipantau progresnya.',
                                'badgeText' => 'Langkah 2',
                            ],
                        ],
                    ],
                ]],
            ];
        }

        if (str_contains($q, 'sim') || str_contains($q, 'ktp') || str_contains($q, 'paspor') || str_contains($q, 'skck') || str_contains($q, 'nib') || str_contains($q, 'syarat') || str_contains($q, 'diagnosa')) {
            return [
                'reply' => 'Siap! Saka arahkan ke halaman Diagnosa Syarat ya. Pilih kasus cepat atau ketik urusanmu supaya keluar urutan loket dan tarif resminya.',
                'tool_calls' => [[
                    'name' => 'focus_and_highlight',
                    'args' => [
                        'path' => '/diagnosa',
                        'targetId' => 'diagnose-quick-chips',
                        'title' => 'Pilih atau Cari Syarat',
                        'instruction' => 'Ketuk salah satu chip kasus cepat di sini, atau ketik langsung keluhan Anda di kolom pencarian atas.',
                        'badgeText' => 'Diagnosa',
                        'position' => 'bottom',
                    ],
                ]],
            ];
        }

        if (str_contains($q, 'masuk') || str_contains($q, 'login') || str_contains($q, 'daftar') || str_contains($q, 'akun') || str_contains($q, 'dashboard') || str_contains($q, 'tiket')) {
            return [
                'reply' => 'Yuk masuk ke Portal Warga! Kamu bisa langsung coba 1-klik tombol Masuk sebagai Warga di sini untuk akses navigasi live dan pelacakan tiket.',
                'tool_calls' => [[
                    'name' => 'focus_and_highlight',
                    'args' => [
                        'path' => '/masuk',
                        'targetId' => 'auth-demo-warga',
                        'title' => 'Masuk Portal Warga',
                        'instruction' => 'Klik tombol ini untuk langsung masuk sebagai Warga dan melihat ringkasan tiket serta layanan cepat.',
                        'badgeText' => 'Portal Warga',
                        'position' => 'bottom',
                    ],
                ]],
            ];
        }

        return [
            'reply' => 'Halo! Saka siap bantu kamu di Sakpintu. Kamu mau cek syarat KTP, bikin SIM, cari peta instansi, kompres foto berkas, atau cek pungli? Bilang saja, nanti Saka arahkan layarnya langsung!',
            'tool_calls' => [],
        ];
    }
}
