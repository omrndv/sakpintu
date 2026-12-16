<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\Phase3PortalSeeder;
use Database\Seeders\PublicOfficeSeeder;
use Database\Seeders\SakpintuSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SakpintuUpdatesTest extends TestCase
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

    public function test_surat_a4_nik_input_has_numeric_16_digit_constraints(): void
    {
        $response = $this->get('/studio-surat');

        $response->assertOk()
            ->assertSee('inputmode="numeric"', false)
            ->assertSee('pattern="[0-9]*"', false)
            ->assertSee('maxlength="16"', false)
            ->assertSee('$el.value.replace(/\D/g, \'\').slice(0, 16)', false);
    }

    public function test_register_logout_and_login_back_with_same_email_and_password(): void
    {
        // 1. Register new citizen account
        $registerRes = $this->post('/daftar', [
            'auth_mode' => 'register',
            'name' => 'Afief Amar',
            'email' => 'afiefamar@gmail.com',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
        ]);

        $registerRes->assertRedirect(route('portal.warga'));
        $this->assertAuthenticated();

        $user = User::where('email', 'afiefamar@gmail.com')->firstOrFail();
        $this->assertSame('Afief Amar', $user->name);
        $this->assertSame('citizen', $user->role);
        $this->assertTrue($user->isCitizen());

        $this->get('/portal-warga')
            ->assertOk()
            ->assertSee('Halo, Afief Amar')
            ->assertDontSee('Budi Santoso')
            ->assertDontSee('Siti Rahmawati');

        // 2. Logout
        $this->post('/keluar')->assertRedirect(route('home'));
        $this->assertGuest();

        // 3. Login back with the exact same email & password
        $loginRes = $this->post('/masuk', [
            'auth_mode' => 'login',
            'email' => 'afiefamar@gmail.com',
            'password' => 'rahasia123',
        ]);

        $loginRes->assertRedirect(route('portal.warga'));
        $this->assertAuthenticatedAs($user);

        $this->get('/portal-warga')
            ->assertOk()
            ->assertSee('Halo, Afief Amar');

        $this->get('/')
            ->assertOk()
            ->assertSee('Afief Amar')
            ->assertDontSee('Budi Santoso');
    }

    public function test_wrong_password_for_existing_email_returns_generic_error_without_enumeration(): void
    {
        $targetUser = User::factory()->create([
            'name' => 'Afief Amar',
            'email' => 'afiefamar@gmail.com',
            'password' => bcrypt('benar123'),
            'role' => 'citizen',
        ]);

        $res = $this->post('/masuk', [
            'auth_mode' => 'login',
            'email' => $targetUser->email,
            'password' => 'salah123',
        ]);

        $res->assertRedirect(route('login'))
            ->assertSessionHasErrors(['email' => 'Email atau kata sandi tidak sesuai.']);
        $this->assertGuest();
    }

    public function test_unregistered_email_on_login_does_not_auto_register(): void
    {
        $res = $this->post('/masuk', [
            'auth_mode' => 'login',
            'email' => 'belum.terdaftar@gmail.com',
            'password' => 'rahasia123',
        ]);

        $res->assertRedirect(route('login'))
            ->assertSessionHasErrors(['email' => 'Email atau kata sandi tidak sesuai.']);
        $this->assertGuest();
        $this->assertDatabaseMissing('users', ['email' => 'belum.terdaftar@gmail.com']);
    }

    public function test_login_page_removes_dummy_google_accounts_and_staff_demo_buttons(): void
    {
        config(['sakpintu.demo_login' => true, 'services.google.client_id' => null]);

        $this->get('/masuk')
            ->assertOk()
            ->assertSee('Masuk dengan Google')
            ->assertSee('Mode Demo Cepat Instansi')
            ->assertSee('Ingat saya')
            ->assertDontSee('Polisi / Propam')
            ->assertDontSee('Super Admin')
            ->assertDontSee('Siti Rahmawati')
            ->assertDontSee('Irfan Fandi');
    }

    public function test_google_login_local_simulation_uses_update_or_create_with_citizen_role(): void
    {
        config([
            'sakpintu.demo_login' => true,
            'services.google.client_id' => null,
            'services.google.client_secret' => null,
        ]);

        $this->get(route('auth.google.redirect'))
            ->assertRedirect(route('login', ['google_modal' => 1]));

        $response = $this->post(route('auth.google.demo'), [
            'google_name' => 'Afief Amar',
            'google_email' => 'afiefamar@gmail.com',
        ]);

        $response->assertRedirect(route('portal.warga'));
        $this->assertAuthenticated();

        $user = User::where('email', 'afiefamar@gmail.com')->firstOrFail();
        $this->assertSame('Afief Amar', $user->name);
        $this->assertSame('citizen', $user->role);

        $this->get('/portal-warga')
            ->assertOk()
            ->assertSee('Halo, Afief Amar');
    }

    public function test_unified_saka_and_cs_widget_is_single_bottom_right_and_supports_context_handover(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Saka AI &amp; CS', false)
            ->assertSee('Alihkan ke Agen CS')
            ->assertDontSee('Ngobrol Live');

        $init = $this->postJson('/api/chat/init')->assertOk();
        $token = $init->json('session.token');

        $escalate = $this->postJson('/api/chat/request-agent', [
            'token' => $token,
            'context_summary' => "Warga: Dompet saya hilang\nSaka AI: Mulai dari Polsek lalu Dukcapil.",
        ]);

        $escalate->assertOk()
            ->assertJsonPath('session.status', 'waiting_cs');

        $bodies = collect($escalate->json('messages'))->pluck('body')->implode("\n");
        $this->assertStringContainsString('Dompet saya hilang', $bodies);
    }

    public function test_home_cta_banner_has_mobile_centered_classes(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Satu pintu, langkah lebih pasti.')
            ->assertSee('text-center', false)
            ->assertSee('md:text-left', false);
    }

    public function test_redesigned_maps_has_north_reset_separate_nav_board_no_duplicate_gps_and_indonesia_offices(): void
    {
        $this->get('/peta')
            ->assertOk()
            ->assertSee('Mode Navigasi Aktif')
            ->assertSee('Denyut Loket Live')
            ->assertSee('Peringatan Lapangan Live')
            ->assertSee('data-ai-guide="peta-search-input"', false)
            ->assertSee('data-ai-guide="peta-gps-button"', false)
            ->assertSee('data-ai-guide="peta-layer-button"', false);

        // Verify multi-city Indonesian public office coverage (e.g. Medan, Makassar, Denpasar, Balikpapan, Jayapura)
        foreach (['Medan', 'Makassar', 'Denpasar', 'Balikpapan', 'Jayapura'] as $city) {
            $res = $this->getJson('/api/peta/search?city='.urlencode($city).'&q=ingin+buat+sim');
            $res->assertOk()
                ->assertJsonStructure(['offices', 'journey']);
            $this->assertNotEmpty($res->json('offices'), "Expected seeded offices in {$city}");
            $this->assertNotEmpty($res->json('journey.steps'), "Expected SIM journey steps in {$city}");
        }

        // Verify local office photo assets exist
        foreach (['mpp.jpg', 'satpas.jpg', 'dukcapil.jpg', 'polsek.jpg', 'imigrasi.jpg', 'klinik.jpg'] as $img) {
            $this->assertFileExists(public_path('images/offices/'.$img));
        }
    }
}
