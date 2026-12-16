<?php

namespace Tests\Feature;

use App\Models\CivicService;
use App\Models\PungliTicket;
use App\Models\TransparencyReport;
use App\Models\User;
use Database\Seeders\Phase3PortalSeeder;
use Database\Seeders\PublicOfficeSeeder;
use Database\Seeders\SakpintuSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SakpintuCoreTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed([
            SakpintuSeeder::class,
            PublicOfficeSeeder::class,
            Phase3PortalSeeder::class,
        ]);
    }

    public function test_diagnose_and_inspector_round_trip_preserve_safe_return_to(): void
    {
        $response = $this->get('/diagnosa?dokumen=ktp-hilang,sim-baru&kota=Semarang');
        $response->assertOk()
            ->assertSee('Lembar Siap ke Loket')
            ->assertSee('Surat Kehilangan Polisi')
            ->assertSee('Cetak Lembar ke Loket');

        $inspectorOk = $this->get('/inspektor-berkas?layanan=ktp-hilang&item=ktp-hilang::1&return_to=/diagnosa?kota=Semarang');
        $inspectorOk->assertOk()
            ->assertSee('Kembali ke Lembar Siap ke Loket');

        // External return_to must be sanitized out
        $inspectorBlocked = $this->get('/inspektor-berkas?return_to=https://evil.example/phish');
        $inspectorBlocked->assertOk()
            ->assertDontSee('https://evil.example/phish');
    }

    public function test_demo_login_prevents_open_redirect(): void
    {
        config(['sakpintu.demo_login' => true]);

        $response = $this->post('/masuk-demo', [
            'role' => 'citizen',
            'redirect' => 'https://evil.example/steal',
        ]);

        $response->assertRedirect(route('portal.warga'));
    }

    public function test_ticket_evidence_is_stored_privately_and_authorized_per_owner_and_agency(): void
    {
        Storage::fake('local');
        Storage::fake('public');

        $owner = User::where('email', 'warga@sakpintu.id')->firstOrFail();
        $otherCitizen = User::factory()->create(['role' => 'citizen']);
        $polisi = User::where('email', 'polisi@sakpintu.id')->firstOrFail();
        $pemda = User::where('email', 'pemda@sakpintu.id')->firstOrFail();
        $cs = User::where('email', 'cs@sakpintu.id')->firstOrFail();
        $service = CivicService::where('slug', 'ktp-hilang')->firstOrFail();

        $this->actingAs($owner)->post('/portal-warga/tiket', [
            'reporter_name' => $owner->name,
            'civic_service_id' => $service->id,
            'city' => 'Semarang',
            'amount_asked' => 50000,
            'chronology' => 'Diminta biaya tambahan tidak resmi di loket.',
            'evidence' => UploadedFile::fake()->create('bukti.pdf', 120, 'application/pdf'),
        ])->assertRedirect();

        $ticket = PungliTicket::latest('id')->firstOrFail();
        $this->assertNotNull($ticket->evidence_path);
        Storage::disk('local')->assertExists($ticket->evidence_path);
        Storage::disk('public')->assertMissing($ticket->evidence_path);

        // Unauthenticated lookup redirects to login; other citizen lookup hides raw chronology
        auth()->logout();
        $this->get('/portal-warga/tiket?kode='.$ticket->ticket_code)
            ->assertRedirect(route('login'));

        // Legacy query string redirects cleanly to /portal-warga/tiket
        $this->actingAs($otherCitizen)->get('/portal-warga?kode='.$ticket->ticket_code)
            ->assertRedirect(route('portal.warga.tickets', ['kode' => $ticket->ticket_code]));

        $this->actingAs($otherCitizen)->get('/portal-warga/tiket?kode='.$ticket->ticket_code)
            ->assertOk()
            ->assertDontSee('Diminta biaya tambahan tidak resmi di loket.');

        // Guest redirects to login & other citizen cannot view evidence
        auth()->logout();
        $this->get(route('ticket.evidence', $ticket))->assertRedirect(route('login'));
        $this->actingAs($otherCitizen)->get(route('ticket.evidence', $ticket))->assertForbidden();

        // Owner & CS can view evidence
        $this->actingAs($owner)->get(route('ticket.evidence', $ticket))->assertOk();
        $this->actingAs($cs)->get(route('ticket.evidence', $ticket))->assertOk();

        // Assign to polisi -> polisi can view, pemda cannot
        $ticket->update(['status' => 'assigned_agency', 'target_agency_type' => 'polisi']);
        $this->actingAs($polisi)->get(route('ticket.evidence', $ticket))->assertOk();
        $this->actingAs($pemda)->get(route('ticket.evidence', $ticket))->assertForbidden();
    }

    public function test_anonymous_radar_report_is_queued_as_pending(): void
    {
        $service = CivicService::where('slug', 'ktp-hilang')->firstOrFail();

        $this->post('/radar-transparansi/laporan', [
            'civic_service_id' => $service->id,
            'city' => 'Semarang',
            'office_name' => 'Loket Contoh',
            'amount_asked' => 99000,
            'wait_minutes' => 20,
            'rating' => 2,
            'notes' => 'Pengujian anti-spam radar.',
        ])->assertRedirect();

        $report = TransparencyReport::latest('id')->firstOrFail();
        $this->assertSame('pending', $report->status);
    }

    public function test_gemini_diagnosis_filters_unknown_slugs_and_chat_falls_back_gracefully(): void
    {
        config(['services.gemini.api_key' => 'test-fake-key']);

        Http::fake([
            'generativelanguage.googleapis.com/*' => Http::sequence()
                ->push([
                    'candidates' => [[
                        'content' => [
                            'parts' => [[
                                'text' => json_encode([
                                    'slugs' => ['paspor-baru', 'slug-halusinasi-tidak-ada'],
                                    'is_pungli_concern' => false,
                                    'is_sim_expired' => false,
                                    'summary_note' => 'Siapkan M-Paspor dan dokumen identitas asli.',
                                ]),
                            ]],
                        ],
                    ]],
                ], 200)
                ->push(['error' => ['message' => 'Simulated outage']], 500),
        ]);

        // 1. Gemini succeeds for diagnosis & strips hallucinated slug
        $diag = $this->get('/diagnosa?q=mau+ke+luar+negeri+perlu+dokumen+perjalanan');
        $diag->assertOk()
            ->assertSee('Triase Semantik Gemini AI')
            ->assertSee('Paspor');

        // 2. Gemini fails (500) -> ChatController seamlessly falls back to LocalChatBotService
        $chat = $this->postJson('/api/chat/send', [
            'body' => 'Berapa tarif resmi KTP hilang?',
        ]);
        $chat->assertOk()
            ->assertJsonPath('session.status', 'bot');

        $messages = $chat->json('messages');
        $lastBot = collect($messages)->where('sender_type', 'bot')->last();
        $this->assertNotNull($lastBot);
        $this->assertStringContainsString('Rp 0', $lastBot['body']);
    }

    public function test_all_core_routes_and_admin_rbac_work_end_to_end(): void
    {
        $this->get('/dompet-ajaib')->assertOk()->assertSee('Penuhkan lagi dompetmu');
        $this->get('/api/dompet-ajaib/plan?cards=ktp,sim&city=Semarang&hour=9')
            ->assertOk()
            ->assertJsonPath('city', 'Semarang');
        $this->get('/peta')->assertOk()->assertSee('Peta');
        $this->get('/api/peta/search?q=ingin+buat+sim&city=Semarang')
            ->assertOk()
            ->assertJsonStructure(['reference', 'journey', 'offices']);
        $this->get('/studio-surat')->assertOk();
        $this->get('/radar-transparansi')->assertOk();

        // Citizen cannot access admin portal; CS & Super Admin can
        $citizen = User::where('email', 'warga@sakpintu.id')->firstOrFail();
        $cs = User::where('email', 'cs@sakpintu.id')->firstOrFail();
        $this->actingAs($citizen)->get('/admin')->assertForbidden();
        $this->actingAs($cs)->get('/admin')->assertOk();
    }
}
