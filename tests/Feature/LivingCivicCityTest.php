<?php

namespace Tests\Feature;

use Database\Seeders\Phase3PortalSeeder;
use Database\Seeders\PublicOfficeSeeder;
use Database\Seeders\SakpintuSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LivingCivicCityTest extends TestCase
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

    public function test_living_civic_city_landing_renders_all_core_sections_and_real_db_data(): void
    {
        $response = $this->get('/');

        $response->assertOk()
            // Hero & Living Civic City
            ->assertSee('Urus layanan publik,')
            ->assertSee('lebih mudah, lebih pasti.')
            ->assertSee('livingCivicHero(', false)
            ->assertSee('civicJourneyLoader()', false)
            // Mode Nyaman / Mode Interaktif adaptive accessibility toggle
            ->assertSee('Mode Interaktif')
            ->assertSee('toggleComfort()', false)
            // Quick Services populated from real CivicService database records
            ->assertSee('Apa yang ingin Anda urus hari ini?')
            ->assertSee('KTP-el Hilang / Rusak')
            ->assertSee('Surat Kehilangan Polisi')
            // Interactive Civic Transit Board & Bento Ecosystem
            ->assertSee('Simulasi Rute Instansi')
            ->assertSee('Dompet Ajaib 3D')
            ->assertSee('Studio Surat Resmi A4')
            ->assertSee('Radar Anti-Pungli')
            // Live Radar 4 Warna populated from real PublicOffice database records
            ->assertSee('Mal Pelayanan Publik (MPP) Kota Semarang')
            ->assertSee('Aman')
            ->assertSee('Waspada')
            ->assertSee('Rawan')
            ->assertSee('Kritis')
            // Saka AI, Paket Keluarga, Transparency & Trust, Open Door CTA
            ->assertSee('Tanya Saka AI &amp; CS', false)
            ->assertSee('Lihat Paket Keluarga')
            ->assertSee('UU No. 24 Tahun 2013 (Pasal 79A)')
            ->assertSee('Satu pintu, langkah lebih pasti.');
    }

    public function test_home_preserves_all_saka_ai_guided_navigation_hooks(): void
    {
        $response = $this->get('/');

        $response->assertOk();

        foreach ([
            'data-ai-guide="nav-home"',
            'data-ai-guide="nav-dompet"',
            'data-ai-guide="nav-peta"',
            'data-ai-guide="nav-tools"',
            'data-ai-guide="nav-edukasi"',
            'data-ai-guide="home-search-input"',
            'data-ai-guide="home-search-submit"',
            'data-ai-guide="home-btn-dompet"',
            'data-ai-guide="home-card-peta"',
            'data-ai-guide="home-card-berkas"',
            'data-ai-guide="home-card-surat"',
            'data-ai-guide="home-card-radar"',
        ] as $hook) {
            $response->assertSee($hook, false);
        }
    }
}
