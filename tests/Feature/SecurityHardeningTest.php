<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\ChatSession;
use App\Models\CivicService;
use App\Models\User;
use Database\Seeders\Phase3PortalSeeder;
use Database\Seeders\PublicOfficeSeeder;
use Database\Seeders\SakpintuSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SecurityHardeningTest extends TestCase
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

    public function test_citizen_is_forbidden_on_admin_routes(): void
    {
        $citizen = User::where('email', 'warga@sakpintu.id')->firstOrFail();

        $this->actingAs($citizen)->get('/admin')->assertForbidden();
        $this->actingAs($citizen)->post("/admin/users/{$citizen->id}/role", [
            'role' => UserRole::SuperAdmin->value,
        ])->assertForbidden();
    }

    public function test_guest_is_redirected_from_portal_warga_but_can_submit_public_anonymous_report(): void
    {
        $this->get('/portal-warga')->assertRedirect(route('login'));
        $this->get('/portal-warga/peta')->assertRedirect(route('login'));

        $service = CivicService::where('slug', 'ktp-hilang')->firstOrFail();

        $this->post('/lapor', [
            'reporter_name' => 'Anonim',
            'civic_service_id' => $service->id,
            'city' => 'Semarang',
            'amount_asked' => 75000,
            'chronology' => 'Diminta biaya tambahan tidak resmi di loket pengurusan e-KTP.',
        ])->assertRedirect(route('radar'))
            ->assertSessionHas('ticket_success');

        $this->assertDatabaseHas('pungli_tickets', [
            'reporter_name' => 'Anonim',
            'user_id' => null,
            'status' => 'submitted',
        ]);
    }

    public function test_failed_login_returns_identical_generic_error_for_existing_and_nonexistent_emails(): void
    {
        $existingRes = $this->post('/masuk', [
            'email' => 'admin@sakpintu.id',
            'password' => 'wrong-password-123',
        ]);

        $nonexistentRes = $this->post('/masuk', [
            'email' => 'tidak-pernah-ada@sakpintu.id',
            'password' => 'wrong-password-123',
        ]);

        $existingRes->assertRedirect(route('login'))
            ->assertSessionHasErrors(['email' => 'Email atau kata sandi tidak sesuai.']);

        $nonexistentRes->assertRedirect(route('login'))
            ->assertSessionHasErrors(['email' => 'Email atau kata sandi tidak sesuai.']);

        $this->assertGuest();
        $this->assertDatabaseMissing('users', ['email' => 'tidak-pernah-ada@sakpintu.id']);
    }

    public function test_demo_login_and_google_demo_are_blocked_when_config_is_false(): void
    {
        config(['sakpintu.demo_login' => false]);

        $this->post('/masuk-demo', ['role' => 'citizen'])->assertForbidden();

        $this->post('/auth/google/demo', [
            'google_name' => 'Warga Demo',
            'google_email' => 'wargademo@gmail.com',
        ])->assertForbidden();

        $this->assertGuest();
    }

    public function test_staff_cannot_login_via_demo_or_google_demo_even_when_demo_enabled(): void
    {
        config(['sakpintu.demo_login' => true]);

        // Staff roles rejected on /masuk-demo
        $this->post('/masuk-demo', ['role' => 'super_admin'])->assertForbidden();
        $this->post('/masuk-demo', ['role' => 'cs'])->assertForbidden();
        $this->post('/masuk-demo', ['role' => 'polisi'])->assertForbidden();
        $this->assertGuest();

        // Staff emails rejected on /auth/google/demo (prevents Super Admin takeover)
        $this->post('/auth/google/demo', [
            'google_name' => 'Attacker',
            'google_email' => 'admin@sakpintu.id',
        ])->assertForbidden();

        $this->post('/auth/google/demo', [
            'google_name' => 'Attacker CS',
            'google_email' => 'cs@sakpintu.id',
        ])->assertForbidden();

        $this->assertGuest();
    }

    public function test_chat_token_belonging_to_another_user_is_rejected(): void
    {
        $owner = User::factory()->create(['role' => UserRole::Citizen->value]);
        $attacker = User::factory()->create(['role' => UserRole::Citizen->value]);

        $session = ChatSession::create([
            'session_token' => 'secret-owner-token-123456789012',
            'user_id' => $owner->id,
            'visitor_name' => $owner->name,
            'status' => 'bot',
            'last_message_at' => now(),
        ]);

        // Another logged-in user cannot hijack the session via X-Chat-Token
        $this->actingAs($attacker)
            ->withHeaders(['X-Chat-Token' => $session->session_token])
            ->getJson('/api/chat/messages')
            ->assertForbidden();

        // Guest cannot hijack an authenticated user's session either
        auth()->logout();
        $this->withHeaders(['X-Chat-Token' => $session->session_token])
            ->getJson('/api/chat/messages')
            ->assertForbidden();

        // Owner CAN access their own session via X-Chat-Token
        $this->actingAs($owner)
            ->withHeaders(['X-Chat-Token' => $session->session_token])
            ->getJson('/api/chat/messages')
            ->assertOk()
            ->assertJsonPath('session.id', $session->id);
    }

    public function test_super_admin_cannot_demote_themselves(): void
    {
        $admin = User::where('email', 'admin@sakpintu.id')->firstOrFail();

        $this->actingAs($admin)
            ->post("/admin/users/{$admin->id}/role", [
                'role' => UserRole::Citizen->value,
            ])
            ->assertSessionHasErrors('role');

        $this->assertSame(UserRole::SuperAdmin->value, $admin->fresh()->role);
    }
}
