<?php

namespace Tests\Feature;

use Database\Seeders\SakpintuSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class SakaAssistantTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(SakpintuSeeder::class);
    }

    public function test_saka_chat_executes_gemini_tool_calling_and_sanitizes_response(): void
    {
        config()->set('services.gemini.api_key', 'test-key');
        config()->set('services.gemini.model', 'gemini-2.5-flash');

        Http::fake([
            'https://generativelanguage.googleapis.com/*' => Http::response([
                'candidates' => [[
                    'content' => [
                        'parts' => [
                            ['text' => 'Siap! Saka arahkan ke kolom pencarian Peta Instansi ya.'],
                            [
                                'functionCall' => [
                                    'name' => 'focus_and_highlight',
                                    'args' => [
                                        'path' => '/peta',
                                        'targetId' => 'peta-search-input',
                                        'title' => 'Cari Lokasi Instansi',
                                        'instruction' => 'Ketik tujuanmu di kolom ini lalu tekan Cari.',
                                        'badgeText' => 'Langkah 1',
                                    ],
                                ],
                            ],
                        ],
                    ],
                ]],
            ], 200),
        ]);

        $res = $this->postJson(route('saka.chat'), [
            'message' => 'Arahkan saya ke peta instansi terdekat',
            'current_pathname' => '/',
        ]);

        $res->assertOk()
            ->assertJsonPath('engine', 'gemini')
            ->assertJsonPath('tool_calls.0.name', 'focus_and_highlight')
            ->assertJsonPath('tool_calls.0.args.path', '/peta')
            ->assertJsonPath('tool_calls.0.args.targetId', 'peta-search-input');
    }

    public function test_saka_chat_blocks_unsafe_external_paths_from_tool_calls(): void
    {
        config()->set('services.gemini.api_key', 'test-key');

        Http::fake([
            'https://generativelanguage.googleapis.com/*' => Http::response([
                'candidates' => [[
                    'content' => [
                        'parts' => [
                            ['text' => 'Mari buka halaman tujuan.'],
                            [
                                'functionCall' => [
                                    'name' => 'navigate_to_page',
                                    'args' => [
                                        'path' => 'https://evil.example/phish',
                                    ],
                                ],
                            ],
                        ],
                    ],
                ]],
            ], 200),
        ]);

        $res = $this->postJson(route('saka.chat'), [
            'message' => 'Buka halaman lain',
            'current_pathname' => '/',
        ]);

        $res->assertOk()
            ->assertJsonPath('tool_calls', []);
    }

    public function test_saka_local_fallback_returns_guided_workflow_for_dompet_hilang(): void
    {
        config()->set('services.gemini.api_key', '');

        $res = $this->postJson(route('saka.chat'), [
            'message' => 'Pandu saya urus dompet hilang',
            'current_pathname' => '/',
        ]);

        $res->assertOk()
            ->assertJsonPath('engine', 'local_fallback')
            ->assertJsonPath('tool_calls.0.name', 'start_guided_workflow')
            ->assertJsonPath('tool_calls.0.args.steps.0.path', '/dompet-ajaib')
            ->assertJsonPath('tool_calls.0.args.steps.0.targetId', 'dompet-card-stage');
    }

    public function test_saka_tts_returns_204_when_server_tts_is_not_enabled(): void
    {
        config()->set('services.elevenlabs.api_key', '');
        config()->set('services.gemini.tts_enabled', false);

        $res = $this->postJson(route('saka.tts'), [
            'text' => 'Halo! Saka siap membantu di Sakpintu.',
        ]);

        $res->assertNoContent();
    }
}
