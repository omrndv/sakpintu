<?php

namespace Tests\Feature;

use App\Models\FamilyCarePacket;
use App\Models\LoketPulse;
use App\Models\PublicOffice;
use App\Services\LoketTelemetryService;
use Database\Seeders\PublicOfficeSeeder;
use Database\Seeders\SakpintuSeeder;
use Database\Seeders\SuperGongSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SuperGongFeaturesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed([
            SakpintuSeeder::class,
            PublicOfficeSeeder::class,
            SuperGongSeeder::class,
        ]);
    }

    public function test_map_page_and_search_api_expose_live_telemetry_and_alerts(): void
    {
        $this->get('/peta')
            ->assertOk()
            ->assertSee('Denyut Loket Live')
            ->assertSee('Peringatan Lapangan Live');

        $json = $this->getJson('/api/peta/search?city=Semarang')->assertOk()->json();

        $this->assertNotEmpty($json['alerts']);
        $this->assertArrayHasKey('telemetry', $json['offices'][0]);

        $dukcapil = collect($json['offices'])->firstWhere('type', 'dukcapil');
        $this->assertSame('blanko_habis', $dukcapil['telemetry']['status']);
        $this->assertTrue($dukcapil['telemetry']['needs_reroute']);
        $this->assertNotNull($dukcapil['telemetry']['alternative']);
    }

    public function test_pulse_within_500_meters_is_gps_verified_and_updates_status(): void
    {
        $office = PublicOffice::where('city', 'Semarang')->where('type', 'satpas')->firstOrFail();

        $response = $this->postJson('/api/loket-pulse', [
            'public_office_id' => $office->id,
            'pulse_type' => 'server_eror',
            'lat' => $office->latitude + 0.0005,
            'lng' => $office->longitude,
        ]);

        $response->assertCreated()
            ->assertJsonPath('gps_verified', true)
            ->assertJsonPath('telemetry.status', 'server_eror')
            ->assertJsonPath('telemetry.needs_reroute', true);

        $this->assertDatabaseHas('loket_pulses', [
            'public_office_id' => $office->id,
            'pulse_type' => 'server_eror',
            'gps_verified' => 1,
        ]);
    }

    public function test_pulse_far_from_office_is_stored_but_not_gps_verified(): void
    {
        $office = PublicOffice::where('city', 'Semarang')->where('type', 'mpp')->firstOrFail();

        $this->postJson('/api/loket-pulse', [
            'public_office_id' => $office->id,
            'pulse_type' => 'padat',
            'lat' => $office->latitude + 0.2,
            'lng' => $office->longitude,
        ])->assertCreated()->assertJsonPath('gps_verified', false);
    }

    public function test_pulse_rejects_unknown_type_and_missing_office(): void
    {
        $office = PublicOffice::firstOrFail();

        $this->postJson('/api/loket-pulse', [
            'public_office_id' => $office->id,
            'pulse_type' => 'hack',
        ])->assertUnprocessable();

        $this->postJson('/api/loket-pulse', [
            'public_office_id' => 999999,
            'pulse_type' => 'lancar',
        ])->assertUnprocessable();
    }

    public function test_expired_pulses_no_longer_count_toward_telemetry(): void
    {
        $office = PublicOffice::where('city', 'Semarang')->where('type', 'dukcapil')->firstOrFail();
        LoketPulse::where('public_office_id', $office->id)->update(['expires_at' => now()->subMinute()]);

        $summary = app(LoketTelemetryService::class)->summarizeOffice($office);

        $this->assertSame(0, $summary['active_reports']);
        $this->assertNotSame('blanko_habis', $summary['status']);
    }

    public function test_diagnose_page_shows_family_packet_builder_and_live_alert(): void
    {
        $this->get('/diagnosa?dokumen=ktp-hilang&kota=Semarang')
            ->assertOk()
            ->assertSee('Titip urus untuk orang tua atau keluarga')
            ->assertSee('Peringatan lapangan live');
    }

    public function test_family_packet_can_be_created_and_opened_without_login(): void
    {
        $create = $this->postJson('/api/paket-keluarga', [
            'service_slug' => 'ktp-hilang',
            'recipient_name' => 'Ibu Siti',
            'language' => 'su',
            'family_phone' => '628123456789',
            'city' => 'Semarang',
        ]);

        $create->assertCreated()->assertJsonStructure(['token', 'url', 'whatsapp_url']);

        $token = $create->json('token');
        $this->get('/paket-keluarga/'.$token)
            ->assertOk()
            ->assertSee('Ibu Siti')
            ->assertSee('Tunjukkan ke petugas')
            ->assertSee('Dengarkan suara Saka');

        $packet = FamilyCarePacket::where('token', $token)->firstOrFail();
        $this->assertSame('su', $packet->language);
        $this->assertNotEmpty($packet->checklist_items);
    }

    public function test_family_packet_validates_language_phone_and_service(): void
    {
        $this->postJson('/api/paket-keluarga', [
            'service_slug' => 'ktp-hilang',
            'language' => 'xx',
        ])->assertUnprocessable();

        $this->postJson('/api/paket-keluarga', [
            'service_slug' => 'ktp-hilang',
            'language' => 'id',
            'family_phone' => 'abc',
        ])->assertUnprocessable();

        $this->postJson('/api/paket-keluarga', [
            'language' => 'id',
        ])->assertUnprocessable();
    }

    public function test_family_packet_unknown_token_returns_404_and_ping_is_recorded(): void
    {
        $this->get('/paket-keluarga/token-tidak-ada-123')->assertNotFound();

        $packet = FamilyCarePacket::where('token', 'demo-lansia-mpp')->firstOrFail();

        $this->postJson('/api/paket-keluarga/demo-lansia-mpp/ping', ['status' => 'sudah_tiba'])
            ->assertOk()
            ->assertJsonStructure(['whatsapp_url']);

        $this->assertSame('sudah_tiba', $packet->fresh()->last_ping_status);

        $this->postJson('/api/paket-keluarga/demo-lansia-mpp/ping', ['status' => 'bebas'])
            ->assertUnprocessable();
    }

    public function test_regional_scripts_cover_javanese_sundanese_and_indonesian(): void
    {
        $packet = FamilyCarePacket::where('token', 'demo-lansia-mpp')->firstOrFail();
        $scripts = $packet->regionalScripts();

        $this->assertSame(['jv', 'su', 'id'], array_keys($scripts));
        $this->assertStringContainsString('Sugeng rawuh', $scripts['jv']['greeting']);
        $this->assertStringContainsString('Wilujeng sumping', $scripts['su']['greeting']);
        $this->assertLessThanOrEqual(480, mb_strlen($scripts['jv']['speech']));
    }

    public function test_saka_assistant_supports_denyut_loket_and_mode_lansia_guidance(): void
    {
        config()->set('services.gemini.api_key', '');

        $lansiaRes = $this->postJson('/api/ai-assistant/chat', [
            'message' => 'Tolong bukakan panduan untuk orang tua lansia pakai bahasa jawa',
            'current_pathname' => '/',
        ])->assertOk();

        $lansiaRes->assertJsonPath('engine', 'local_fallback')
            ->assertJsonPath('tool_calls.0.args.path', '/paket-keluarga/demo-lansia-mpp');

        $blankoRes = $this->postJson('/api/ai-assistant/chat', [
            'message' => 'Cek kondisi blanko habis dan antrean loket hari ini',
            'current_pathname' => '/',
        ])->assertOk();

        $blankoRes->assertJsonPath('engine', 'local_fallback')
            ->assertJsonPath('tool_calls.0.args.path', '/peta');
    }

    public function test_diagnose_empty_state_and_portal_warga_show_mode_lansia_entry(): void
    {
        $this->get('/diagnosa')
            ->assertOk()
            ->assertSee('Lihat Contoh Mode Lansia');

        $citizen = \App\Models\User::factory()->create(['role' => 'citizen']);

        $this->actingAs($citizen)->get('/portal-warga')
            ->assertOk()
            ->assertSee('Titip Urus');
    }
}
