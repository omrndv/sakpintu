<?php

namespace Tests\Feature;

use App\Models\PublicOffice;
use App\Services\GooglePlacesService;
use Database\Seeders\PublicOfficeSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class PublicServiceMapFlowTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed([PublicOfficeSeeder::class]);
    }

    public function test_buat_ktp_di_purwokerto_returns_clarifications_steps_and_only_ktp_offices(): void
    {
        config(['services.google_places.enabled' => false, 'services.google_places.api_key' => null]);

        $response = $this->getJson('/api/peta/search?q='.urlencode('buat KTP di Purwokerto').'&city=Semarang');

        $response->assertOk()
            ->assertJsonPath('detected_city', 'Purwokerto')
            ->assertJsonPath('effective_city', 'Purwokerto')
            ->assertJsonPath('intent.key', 'ktp')
            ->assertJsonPath('intent.sub_key', 'ktp-baru')
            ->assertJsonPath('places_provider.configured', false);

        $clarificationKeys = collect($response->json('intent.clarifications'))->pluck('key')->all();
        $this->assertEquals(['ktp-baru', 'ktp-hilang', 'ktp-rusak', 'ktp-ubah-data', 'ktp-pindah'], $clarificationKeys);

        $steps = $response->json('journey.steps');
        $this->assertNotEmpty($steps);
        $this->assertNotEmpty($steps[0]['documents']);
        $this->assertNotEmpty($steps[0]['source_name']);
        $this->assertNotEmpty($steps[0]['verified_at']);

        // Every returned office MUST be in Purwokerto AND support 'ktp'
        $offices = $response->json('offices');
        $this->assertNotEmpty($offices);
        foreach ($offices as $office) {
            $this->assertSame('Purwokerto', $office['city']);
            $this->assertContains('ktp', $office['services']);
            $this->assertArrayHasKey('source_label', $office);
            $this->assertArrayHasKey('verification_label', $office);
            $this->assertArrayHasKey('verified_at_label', $office);
            $this->assertArrayHasKey('google_maps_url', $office);
        }
    }

    public function test_ktp_hilang_di_purwokerto_starts_at_polresta_then_dukcapil(): void
    {
        $response = $this->getJson('/api/peta/search?q='.urlencode('KTP hilang di Purwokerto'));

        $response->assertOk()
            ->assertJsonPath('detected_city', 'Purwokerto')
            ->assertJsonPath('intent.sub_key', 'ktp-hilang');

        $steps = $response->json('journey.steps');
        $this->assertCount(2, $steps);
        $this->assertStringContainsString('STPLK', $steps[0]['title']);
        $this->assertSame('polsek', $steps[0]['office']['type']);
        $this->assertSame('dukcapil', $steps[1]['office']['type']);
    }

    public function test_office_with_zero_reports_is_never_falsely_labeled_aman(): void
    {
        $office = PublicOffice::create([
            'name' => 'Kantor Uji Tanpa Laporan',
            'slug' => 'kantor-uji-tanpa-laporan',
            'type' => 'dukcapil',
            'category_label' => 'Kependudukan',
            'city' => 'Purwokerto',
            'address' => 'Jl. Contoh No. 1, Purwokerto',
            'latitude' => -7.4250,
            'longitude' => 109.2400,
            'opening_hours' => 'Senin–Jumat, 08.00–15.00 WIB',
            'services' => ['ktp'],
            'clean_rate' => 95,
            'reports_count' => 0,
        ]);

        $payload = $office->toMapPayload(1.2, 'city_center');

        $this->assertFalse($payload['has_sufficient_data']);
        $this->assertSame('Belum Cukup Data', $payload['integrity_short_label']);
        $this->assertSame('Belum Ada Laporan Terverifikasi', $payload['radar_label']);
    }

    public function test_place_photo_endpoint_returns_503_when_google_places_is_unconfigured(): void
    {
        config(['services.google_places.enabled' => false, 'services.google_places.api_key' => null]);

        $this->getJson('/api/peta/place-photo?name=places/ChIJ123/photos/abc')
            ->assertStatus(503);
    }

    public function test_google_places_service_uses_explicit_field_mask_and_preserves_attributions(): void
    {
        config([
            'services.google_places.enabled' => true,
            'services.google_places.api_key' => 'test-server-key',
            'services.google_places.base_url' => 'https://places.googleapis.com/v1',
        ]);

        Http::fake([
            'https://places.googleapis.com/v1/places:searchText' => Http::response([
                'places' => [[
                    'id' => 'ChIJ_banyumas_dukcapil',
                    'displayName' => ['text' => 'Dindukcapil Kabupaten Banyumas'],
                    'formattedAddress' => 'Jl. Jend. Sudirman No. 139, Purwokerto',
                    'location' => ['latitude' => -7.42442, 'longitude' => 109.23965],
                    'rating' => 4.6,
                    'userRatingCount' => 180,
                    'googleMapsUri' => 'https://maps.google.com/?cid=123',
                    'photos' => [[
                        'name' => 'places/ChIJ_banyumas_dukcapil/photos/photo_01',
                        'authorAttributions' => [[
                            'displayName' => 'Kontributor Warga',
                            'uri' => 'https://maps.google.com/maps/contrib/1',
                        ]],
                    ]],
                ]],
            ], 200),
        ]);

        $service = app(GooglePlacesService::class);
        $results = $service->searchText('Disdukcapil Purwokerto', -7.4243, 109.2391, 4);

        $this->assertCount(1, $results);
        $this->assertSame('google_places', $results[0]['provider']);
        $this->assertSame('Kontributor Warga', $results[0]['photos'][0]['attributions'][0]['name']);

        Http::assertSent(function ($request) {
            $mask = $request->header('X-Goog-FieldMask')[0] ?? '';

            return $request->hasHeader('X-Goog-Api-Key', 'test-server-key')
                && $mask !== ''
                && ! str_contains($mask, '*');
        });
    }

    public function test_office_live_place_endpoint_enriches_place_id_and_fresh_photos_when_configured(): void
    {
        $office = PublicOffice::where('slug', 'disdukcapil-kota-semarang')->firstOrFail();

        // When unconfigured, never pretends Google Places is live
        config(['services.google_places.enabled' => false, 'services.google_places.api_key' => null]);
        $this->getJson("/api/peta/office/{$office->id}/live-place")
            ->assertOk()
            ->assertJsonPath('configured', false);

        // When configured, fetches fresh Google Places photo proxy + attribution and stores only allowed place_id
        config([
            'services.google_places.enabled' => true,
            'services.google_places.api_key' => 'test-live-key',
            'services.google_places.base_url' => 'https://places.googleapis.com/v1',
        ]);

        Http::fake([
            'https://places.googleapis.com/v1/places:searchText' => Http::response([
                'places' => [[
                    'id' => 'ChIJ_semarang_dukcapil_real',
                    'displayName' => ['text' => 'Disdukcapil Kota Semarang'],
                    'formattedAddress' => 'Jl. Kanguru Raya No. 3, Semarang',
                    'location' => ['latitude' => -6.99495, 'longitude' => 110.44372],
                    'rating' => 4.5,
                    'userRatingCount' => 310,
                    'googleMapsUri' => 'https://maps.google.com/?cid=semarang_dukcapil',
                    'photos' => [[
                        'name' => 'places/ChIJ_semarang_dukcapil_real/photos/real_01',
                        'authorAttributions' => [[
                            'displayName' => 'Warga Semarang',
                            'uri' => 'https://maps.google.com/maps/contrib/99',
                        ]],
                    ]],
                ]],
            ], 200),
        ]);

        $this->getJson("/api/peta/office/{$office->id}/live-place")
            ->assertOk()
            ->assertJsonPath('configured', true)
            ->assertJsonPath('found', true)
            ->assertJsonPath('provider_place_id', 'ChIJ_semarang_dukcapil_real')
            ->assertJsonPath('photos.0.attributions.0.name', 'Warga Semarang');

        $this->assertSame('ChIJ_semarang_dukcapil_real', $office->fresh()->provider_place_id);
    }

    public function test_map_payload_exposes_verified_coordinates_street_view_and_exact_photo_policy(): void
    {
        // Semarang MPP points to exact Terminal Mangkang coordinates and uses verified official photo
        $semarang = $this->getJson('/api/peta/search?city=Semarang')->assertOk();
        $semarangOffices = collect($semarang->json('offices'));
        $mppSemarang = $semarangOffices->firstWhere('slug', 'mpp-kota-semarang');
        $this->assertNotNull($mppSemarang);
        $this->assertEqualsWithDelta(-6.9691161, (float) $mppSemarang['lat'], 0.0002);
        $this->assertEqualsWithDelta(110.2889752, (float) $mppSemarang['lng'], 0.0002);
        $this->assertSame('official_gov', $mppSemarang['photo_status']);
        $this->assertSame('/images/offices/real/mpp-kota-semarang.jpg', $mppSemarang['photo_url']);
        $this->assertSame('https://www.google.com/maps/@?api=1&map_action=pano&viewpoint=-6.9691161,110.2889752&fov=90', $mppSemarang['street_view_url']);
        $this->assertStringContainsString('maps.google.com/maps?q=', (string) $mppSemarang['google_maps_embed_url']);
        $this->assertStringContainsString('ll=-6.9691161,110.2889752', (string) $mppSemarang['google_maps_embed_url']);

        $imigrasiSemarang = $semarangOffices->firstWhere('slug', 'imigrasi-kelas-1-semarang');
        $this->assertSame('official_gov', $imigrasiSemarang['photo_status']);
        $this->assertSame('/images/offices/real/imigrasi-kelas-1-semarang.jpg', $imigrasiSemarang['photo_url']);

        $klinikSemarang = $semarangOffices->firstWhere('slug', 'klinik-sim-bhayangkara-semarang');
        $this->assertSame('official_gov', $klinikSemarang['photo_status']);
        $this->assertSame('/images/offices/real/klinik-sim-bhayangkara-semarang.jpg', $klinikSemarang['photo_url']);

        // Purwokerto offices point to exact building coordinates and serve verified real building photos
        $purwokerto = $this->getJson('/api/peta/search?city=Purwokerto')->assertOk();
        $pwtOffices = collect($purwokerto->json('offices'));
        $mppBanyumas = $pwtOffices->firstWhere('slug', 'mpp-kabupaten-banyumas-purwokerto');
        $this->assertNotNull($mppBanyumas);
        $this->assertEqualsWithDelta(-7.4168701, (float) $mppBanyumas['lat'], 0.0002);
        $this->assertEqualsWithDelta(109.2391728, (float) $mppBanyumas['lng'], 0.0002);
        $this->assertSame('official_gov', $mppBanyumas['photo_status']);
        $this->assertSame('/images/offices/real/mpp-kabupaten-banyumas-purwokerto.jpg', $mppBanyumas['photo_url']);
        $this->assertSame('https://www.google.com/maps/@?api=1&map_action=pano&viewpoint=-7.4168701,109.2391728&fov=90', $mppBanyumas['street_view_url']);

        $polrestaBanyumas = $pwtOffices->firstWhere('slug', 'spkt-skck-polresta-banyumas-purwokerto');
        $this->assertSame('/images/offices/real/spkt-skck-polresta-banyumas-purwokerto.jpg', $polrestaBanyumas['photo_url']);
        $satpasBanyumas = $pwtOffices->firstWhere('slug', 'satpas-polresta-banyumas-purwokerto');
        $this->assertSame('/images/offices/real/satpas-polresta-banyumas-purwokerto.jpg', $satpasBanyumas['photo_url']);
        $dindukcapilBanyumas = $pwtOffices->firstWhere('slug', 'dindukcapil-kabupaten-banyumas-purwokerto');
        $this->assertSame('/images/offices/real/dindukcapil-kabupaten-banyumas-purwokerto.jpg', $dindukcapilBanyumas['photo_url']);

        // Exact Wikimedia Commons matches (Gedung Siola & Polrestabes Surabaya) stored locally with open-licensed attribution
        $surabaya = $this->getJson('/api/peta/search?city=Surabaya')->assertOk();
        $surabayaOffices = collect($surabaya->json('offices'));
        $siolaSurabaya = $surabayaOffices->firstWhere('slug', 'mpp-siola-surabaya');
        $this->assertSame('wikimedia_commons', $siolaSurabaya['photo_status']);
        $this->assertSame('/images/offices/real/mpp-siola-surabaya.jpg', $siolaSurabaya['photo_url']);
        $satpasSurabaya = $surabayaOffices->firstWhere('slug', 'satpas-colombo-surabaya');
        $this->assertSame('wikimedia_commons', $satpasSurabaya['photo_status']);
        $this->assertSame('/images/offices/real/satpas-colombo-surabaya.jpg', $satpasSurabaya['photo_url']);
        $this->assertStringContainsString('Wikimedia Commons', (string) $satpasSurabaya['photo_attribution']);
    }

    public function test_nationwide_nusantara_cities_border_aliases_and_verified_photos(): void
    {
        $this->assertGreaterThanOrEqual(95, PublicOffice::count());
        $this->assertGreaterThanOrEqual(19, PublicOffice::distinct('city')->count('city'));

        // Sabang (ujung barat) resolves to Banda Aceh gateway
        $sabang = $this->getJson('/api/peta/search?q='.urlencode('buat KTP di Sabang'))->assertOk();
        $sabang->assertJsonPath('detected_city', 'Banda Aceh')
            ->assertJsonPath('effective_city', 'Banda Aceh');
        $this->assertNotEmpty($sabang->json('offices'));

        // Merauke (ujung timur) resolves directly to Merauke
        $merauke = $this->getJson('/api/peta/search?q='.urlencode('buat paspor di Merauke'))->assertOk();
        $merauke->assertJsonPath('detected_city', 'Merauke')
            ->assertJsonPath('effective_city', 'Merauke');
        $meraukeSlugs = collect($merauke->json('offices'))->pluck('slug')->all();
        $this->assertContains('imigrasi-kelas-2-merauke', $meraukeSlugs);

        // Pulau Rote (ujung selatan) resolves to Kupang gateway
        $rote = $this->getJson('/api/peta/search?q='.urlencode('buat KTP di Pulau Rote'))->assertOk();
        $rote->assertJsonPath('detected_city', 'Kupang')
            ->assertJsonPath('effective_city', 'Kupang');
        $this->assertNotEmpty($rote->json('offices'));

        // Miangas (ujung utara) resolves to Manado gateway with verified real photo
        $miangas = $this->getJson('/api/peta/search?q='.urlencode('buat KTP di Miangas'))->assertOk();
        $miangas->assertJsonPath('detected_city', 'Manado')
            ->assertJsonPath('effective_city', 'Manado');
        $mppManado = collect($miangas->json('offices'))->firstWhere('slug', 'mpp-kota-manado');
        $this->assertNotNull($mppManado);
        $this->assertGreaterThan(1.0, (float) $mppManado['lat']); // Northern hemisphere
        $this->assertSame('/images/offices/real/mpp-kota-manado.jpg', $mppManado['photo_url']);

        // Denpasar & Palembang serve their visually verified local real building photos
        $denpasar = $this->getJson('/api/peta/search?city=Denpasar')->assertOk();
        $mppDenpasar = collect($denpasar->json('offices'))->firstWhere('slug', 'mpp-sewaka-dharma-denpasar');
        $this->assertNotNull($mppDenpasar);
        $this->assertSame('wikimedia_commons', $mppDenpasar['photo_status']);
        $this->assertSame('/images/offices/real/mpp-sewaka-dharma-denpasar.jpg', $mppDenpasar['photo_url']);

        $palembang = $this->getJson('/api/peta/search?city=Palembang')->assertOk();
        $mppPalembang = collect($palembang->json('offices'))->firstWhere('slug', 'mpp-kota-palembang');
        $this->assertNotNull($mppPalembang);
        $this->assertSame('official_gov', $mppPalembang['photo_status']);
        $this->assertSame('/images/offices/real/mpp-kota-palembang.jpg', $mppPalembang['photo_url']);
    }
}
