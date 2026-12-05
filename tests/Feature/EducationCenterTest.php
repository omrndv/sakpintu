<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EducationCenterTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_can_access_public_education_center(): void
    {
        $response = $this->get('/edukasi');

        $response->assertOk();
        $response->assertSee('PUSAT EDUKASI WARGA');
        $response->assertSee('Warga cerdas, urusan publik');
        $response->assertSee('Civic Quest');
        $response->assertSee('Persiapan sebelum ke loket dalam 5 tahap');
        $response->assertSee('Sudah siap berangkat ke loket?');
        $response->assertSee(route('diagnose'), false);
        $response->assertSee(route('maps'), false);
        $response->assertSee(route('inspector'), false);
        $response->assertSee(route('studio'), false);
        $response->assertSee(route('radar'), false);
        $response->assertSee(route('dompet.ajaib'), false);
    }

    public function test_edukasii_alias_redirects_permanently_to_edukasi(): void
    {
        $response = $this->get('/edukasii');

        $response->assertRedirect('/edukasi');
        $response->assertStatus(301);
    }

    public function test_all_13_education_module_detail_pages_render_cleanly(): void
    {
        $modules = config('education.modules', []);

        $this->assertGreaterThanOrEqual(13, count($modules));

        foreach ($modules as $module) {
            $response = $this->get('/edukasi/'.$module['slug']);
            $response->assertOk();
            $response->assertSee($module['title']);
            $response->assertSee('Kembali ke Katalog');
            $response->assertSee('Sumber rujukan');
        }
    }

    public function test_invalid_education_slug_returns_404(): void
    {
        $this->get('/edukasi/modul-yang-tidak-pernah-ada')->assertNotFound();
    }

    public function test_public_navbar_contains_edukasi_navigation_link(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee(route('edukasi.index'), false);
        $response->assertSee('Edukasi');
    }
}
