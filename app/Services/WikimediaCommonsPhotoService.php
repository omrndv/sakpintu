<?php

namespace App\Services;

use App\Models\PublicOffice;
use Illuminate\Http\Client\Pool;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

class WikimediaCommonsPhotoService
{
    private const API_URL = 'https://commons.wikimedia.org/w/api.php';

    private const USER_AGENT = 'SAKPINTU/1.0 (https://sakpintu.vercel.app; contact@sakpintu.id) LaravelHttp/1.0';

    /**
     * Terms in file titles/descriptions that indicate non-building graphics,
     * logos, portraits, maps, or promotional posters rather than real exterior photos.
     *
     * @var array<int, string>
     */
    private const REJECT_TERMS = [
        'logo',
        'lambang',
        'emblem',
        'seal',
        'coat of arms',
        'bendera',
        'flag',
        'peta ',
        'map of',
        'locator',
        'diagram',
        'chart',
        'poster',
        'flyer',
        'brosur',
        'infografis',
        'screenshot',
        'tangkapan layar',
        'bupati ',
        'walikota ',
        'wali kota ',
        'gubernur ',
        'kapolda',
        'kapolres',
        'presiden',
        'menteri',
        'portrait',
        'potret',
        'pas foto',
        'kartu tanda penduduk',
        'e-ktp',
        'sim card',
        'paspor ',
        'passport',
        'blanko',
        'formulir',
        'dokumen',
        'stempel',
        'stamp',
        'icon',
        'ikon',
        'banner',
        'spanduk',
        'bazar',
        'pasar murah',
        'pameran',
        'demo ',
        'unjuk rasa',
        'demonstrasi',
        'kecelakaan',
        'banjir',
        'kebakaran',
        'stasiun',
        'bandara',
        'airport',
        'masjid',
        'gereja',
        'tugu ',
        'monumen',
        'patung',
        'hotel ',
        'bioskop',
        'universitas',
        'kampus',
        'sekolah',
        'sma ',
        'smp ',
        'sdn ',
        'kereta ',
        'pesawat',
        'kapal ',
        'jembatan',
        'pelabuhan',
        'pantai',
        'tropenmuseum',
        'kitlv',
        'collectie',
        'halte',
        'honda',
        'toyota',
        'suzuki',
        'daihatsu',
        'mitsubishi',
        'mobil ',
        'motor ',
        'protest',
    ];

    /**
     * Curated primary & fallback search queries per office slug / type so Wikimedia returns
     * authentic exterior photos of Indonesian civic buildings.
     *
     * @return array<int, string>
     */
    public function buildSearchQueries(PublicOffice $office): array
    {
        $slugOverrides = [
            'mpp-kota-semarang' => ['Balai Kota Semarang', 'Mal Pelayanan Publik Semarang'],
            'disdukcapil-kota-semarang' => ['Disdukcapil Semarang', 'Kantor Gubernur Jawa Tengah Semarang'],
            'satpas-polrestabes-semarang' => ['Polrestabes Semarang', 'Polda Jawa Tengah Semarang'],
            'polsek-tembalang-semarang' => ['Polsek Semarang', 'Polrestabes Semarang'],
            'imigrasi-kelas-1-semarang' => ['Kantor Imigrasi Semarang', 'Kemenkumham Jawa Tengah Semarang'],
            'klinik-sim-bhayangkara-semarang' => ['RS Bhayangkara Semarang', 'RSUP Dr Kariadi Semarang'],
            'samsat-semarang-2' => ['Samsat Semarang', 'Bapenda Jawa Tengah Semarang'],

            'mpp-kabupaten-banyumas-purwokerto' => ['Mal Pelayanan Publik Banyumas', 'Pendopo Si Panji Purwokerto', 'Alun-alun Purwokerto'],
            'dindukcapil-kabupaten-banyumas' => ['Kantor Bupati Banyumas', 'Pendopo Banyumas Purwokerto'],
            'satpas-polresta-banyumas' => ['Polresta Banyumas', 'Polres Banyumas Purwokerto'],
            'polsek-purwokerto-timur' => ['Polres Banyumas', 'Polresta Banyumas'],
            'klinik-sim-dokkes-polresta-banyumas' => ['RSUD Prof Dr Margono Soekarjo Purwokerto', 'RSUD Banyumas'],
            'mpp-imigrasi-purwokerto' => ['Kantor Imigrasi Cilacap', 'Alun-alun Purwokerto'],

            'mpp-dki-jakarta' => ['Mal Pelayanan Publik DKI Jakarta', 'Balai Kota DKI Jakarta'],
            'satpas-daan-mogot-jakarta' => ['Polda Metro Jaya Jakarta', 'Polres Metro Jakarta'],
            'imigrasi-jakarta-selatan' => ['Kantor Imigrasi Jakarta', 'Direktorat Jenderal Imigrasi Jakarta'],
            'klinik-sim-daan-mogot-jakarta' => ['RS Bhayangkara Jakarta', 'RS Polri Kramat Jati'],

            'mpp-kota-bandung' => ['Balai Kota Bandung', 'Gedung Sate Bandung'],
            'mpp-kota-surabaya' => ['Balai Kota Surabaya', 'Mal Pelayanan Publik Surabaya'],
            'mpp-kota-yogyakarta' => ['Balai Kota Yogyakarta', 'Kantor Walikota Yogyakarta'],
            'mpp-kota-medan' => ['Balai Kota Medan', 'Kantor Walikota Medan'],
            'mpp-kota-makassar' => ['Balai Kota Makassar', 'Kantor Walikota Makassar'],
            'mpp-kota-denpasar' => ['Kantor Walikota Denpasar', 'Balai Kota Denpasar'],
            'mpp-kota-balikpapan' => ['Balai Kota Balikpapan', 'Kantor Walikota Balikpapan'],
            'mpp-kota-jayapura' => ['Kantor Walikota Jayapura', 'Kantor Gubernur Papua Jayapura'],
        ];

        $queries = $slugOverrides[$office->slug] ?? [];

        $cleanName = trim((string) preg_replace('/\([^)]*\)/', '', $office->name));
        $cleanName = trim((string) preg_replace('/\s+/', ' ', $cleanName));
        $city = trim($office->city);

        $queries[] = $cleanName;

        $typeQueries = match ($office->type) {
            'mpp' => ["Balai Kota {$city}", "Kantor Walikota {$city}"],
            'dukcapil' => ["Disdukcapil {$city}", "Balai Kota {$city}"],
            'imigrasi' => ["Kantor Imigrasi {$city}"],
            'polsek' => ["Polrestabes {$city}", "Polresta {$city}", "Polres {$city}", "Polda {$city}"],
            'satpas' => str_contains(mb_strtolower($cleanName), 'samsat')
                ? ["Samsat {$city}", "Polrestabes {$city}", "Polda {$city}"]
                : ["Polrestabes {$city}", "Polresta {$city}", "Polda {$city}"],
            'klinik_sim' => ["RS Bhayangkara {$city}", "RSUD {$city}", "Rumah Sakit {$city}"],
            default => ["Balai Kota {$city}"],
        };

        foreach ($typeQueries as $q) {
            $queries[] = $q;
        }

        return array_values(array_unique(array_filter($queries)));
    }

    /**
     * Find a legally reusable, open-licensed photo for a single office.
     *
     * @return array{
     *     photo_url: string,
     *     photo_source: string,
     *     photo_attribution: string,
     *     photo_license: string,
     *     photo_source_url: string,
     *     file_title: string
     * }|null
     */
    public function findPhotoForOffice(PublicOffice $office): ?array
    {
        foreach ($this->buildSearchQueries($office) as $query) {
            $pages = $this->fetchGeneratorSearchPages($query);
            $match = $this->pickBestFromPages($pages, $office);
            if ($match !== null) {
                return $match;
            }
        }

        return null;
    }

    /**
     * Fast parallel sync across a collection of PublicOffice records using Http::pool()
     * with query deduplication so we respect Wikimedia Commons API rate limits and finish quickly.
     *
     * @param  Collection<int, PublicOffice>  $offices
     * @return array<int, array{
     *     office: PublicOffice,
     *     match: array{
     *         photo_url: string,
     *         photo_source: string,
     *         photo_attribution: string,
     *         photo_license: string,
     *         photo_source_url: string,
     *         file_title: string
     *     }|null
     * }>
     */
    public function findPhotosInBatch(Collection $offices): array
    {
        // Step 1: Collect unique candidate queries across all offices (up to 3 per office for speed)
        $uniqueQueries = [];
        $officeQueries = [];

        foreach ($offices as $office) {
            $qs = array_slice($this->buildSearchQueries($office), 0, 3);
            $officeQueries[$office->id] = $qs;
            foreach ($qs as $q) {
                $uniqueQueries[$q] = true;
            }
        }

        // Step 2: Fetch unique queries in polite concurrent chunks of 5
        $queryCache = [];
        $queryList = array_keys($uniqueQueries);
        foreach (array_chunk($queryList, 5) as $chunk) {
            try {
                $responses = Http::pool(function (Pool $pool) use ($chunk) {
                    foreach ($chunk as $q) {
                        $pool->as($q)
                            ->timeout(15)
                            ->withHeaders(['User-Agent' => self::USER_AGENT])
                            ->get(self::API_URL, [
                                'action' => 'query',
                                'format' => 'json',
                                'generator' => 'search',
                                'gsrsearch' => $q,
                                'gsrnamespace' => 6,
                                'gsrlimit' => 10,
                                'prop' => 'imageinfo',
                                'iiprop' => 'url|size|mime|extmetadata',
                                'iiurlwidth' => 800,
                            ]);
                    }
                });

                foreach ($chunk as $q) {
                    $res = $responses[$q] ?? null;
                    if ($res instanceof Response && $res->successful()) {
                        $pages = $res->json('query.pages', []);
                        $queryCache[$q] = is_array($pages) ? $pages : [];
                    } else {
                        $queryCache[$q] = [];
                    }
                }
            } catch (Throwable $e) {
                Log::warning('Wikimedia batch pool error', ['error' => $e->getMessage()]);
                foreach ($chunk as $q) {
                    $queryCache[$q] = $queryCache[$q] ?? [];
                }
            }

            usleep(150000);
        }

        // Step 3: Score & pick best unique photo per office (avoid reusing identical photo across two offices in the same city when alternatives exist)
        $results = [];
        $usedUrlsByCity = [];

        foreach ($offices as $office) {
            $cityKey = mb_strtolower($office->city);
            $usedInCity = $usedUrlsByCity[$cityKey] ?? [];
            $match = null;

            foreach ($officeQueries[$office->id] ?? [] as $q) {
                $pages = $queryCache[$q] ?? [];
                if ($pages === []) {
                    continue;
                }

                $candidate = $this->pickBestFromPages($pages, $office, $usedInCity);
                if ($candidate !== null) {
                    $match = $candidate;
                    break;
                }
            }

            // If every candidate was already used in the same city, allow reuse as second pass rather than losing a real photo
            if ($match === null) {
                foreach ($officeQueries[$office->id] ?? [] as $q) {
                    $pages = $queryCache[$q] ?? [];
                    if ($pages === []) {
                        continue;
                    }
                    $candidate = $this->pickBestFromPages($pages, $office, []);
                    if ($candidate !== null) {
                        $match = $candidate;
                        break;
                    }
                }
            }

            if ($match !== null) {
                $usedUrlsByCity[$cityKey][] = $match['photo_url'];
            }

            $results[] = [
                'office' => $office,
                'match' => $match,
            ];
        }

        return $results;
    }

    /**
     * @return array<string, mixed>
     */
    private function fetchGeneratorSearchPages(string $query): array
    {
        try {
            $response = Http::timeout(15)
                ->withHeaders(['User-Agent' => self::USER_AGENT])
                ->get(self::API_URL, [
                    'action' => 'query',
                    'format' => 'json',
                    'generator' => 'search',
                    'gsrsearch' => $query,
                    'gsrnamespace' => 6,
                    'gsrlimit' => 10,
                    'prop' => 'imageinfo',
                    'iiprop' => 'url|size|mime|extmetadata',
                    'iiurlwidth' => 800,
                ]);

            if (! $response->successful()) {
                return [];
            }

            $pages = $response->json('query.pages', []);

            return is_array($pages) ? $pages : [];
        } catch (Throwable $e) {
            Log::warning('Wikimedia generator search failed', ['query' => $query, 'error' => $e->getMessage()]);

            return [];
        }
    }

    /**
     * @param  array<string, mixed>  $pages
     * @param  array<int, string>  $excludeUrls
     * @return array{
     *     photo_url: string,
     *     photo_source: string,
     *     photo_attribution: string,
     *     photo_license: string,
     *     photo_source_url: string,
     *     file_title: string
     * }|null
     */
    private function pickBestFromPages(array $pages, PublicOffice $office, array $excludeUrls = []): ?array
    {
        $cityLower = mb_strtolower($office->city);
        $typeKeywords = $this->typePositiveKeywords($office->type, $office->name);

        $bestScore = -1;
        $bestMatch = null;

        foreach ($pages as $page) {
            $title = (string) ($page['title'] ?? '');
            $info = $page['imageinfo'][0] ?? null;
            if (! is_array($info)) {
                continue;
            }

            $mime = (string) ($info['mime'] ?? '');
            if (! in_array($mime, ['image/jpeg', 'image/png'], true)) {
                continue;
            }

            $width = (int) ($info['width'] ?? 0);
            $height = (int) ($info['height'] ?? 0);
            if ($width < 500 || $height < 300) {
                continue;
            }

            $ratio = $width / max(1, $height);
            if ($ratio < 0.85 || $ratio > 2.3) {
                continue;
            }

            $meta = is_array($info['extmetadata'] ?? null) ? $info['extmetadata'] : [];
            $license = trim(strip_tags((string) ($meta['LicenseShortName']['value'] ?? '')));
            if (! $this->isAllowedOpenLicense($license)) {
                continue;
            }

            $description = trim(strip_tags((string) ($meta['ImageDescription']['value'] ?? '')));
            $categories = trim(strip_tags((string) ($meta['Categories']['value'] ?? '')));
            $haystack = mb_strtolower($title.' '.$description.' '.$categories);

            if ($this->containsRejectedTerm($haystack)) {
                continue;
            }

            $cityMatches = str_contains($haystack, $cityLower)
                || ($cityLower === 'purwokerto' && (str_contains($haystack, 'banyumas') || str_contains($haystack, 'cilacap')))
                || ($cityLower === 'yogyakarta' && str_contains($haystack, 'jogja'))
                || ($cityLower === 'denpasar' && str_contains($haystack, 'bali'))
                || ($cityLower === 'semarang' && str_contains($haystack, 'jawa tengah'))
                || ($cityLower === 'jayapura' && str_contains($haystack, 'papua'))
                || ($cityLower === 'jakarta' && (str_contains($haystack, 'dki') || str_contains($haystack, 'metro jaya')));

            if (! $cityMatches) {
                continue;
            }

            $typeScore = 0;
            foreach ($typeKeywords as $kw) {
                if (str_contains($haystack, $kw)) {
                    $typeScore += 3;
                }
            }

            if ($typeScore < 3) {
                continue;
            }

            $thumbUrl = (string) ($info['thumburl'] ?? $info['url'] ?? '');
            // Remove Wikimedia tracking query params so URLs stay clean & cacheable
            if (str_contains($thumbUrl, '?utm_source=')) {
                $thumbUrl = substr($thumbUrl, 0, strpos($thumbUrl, '?utm_source='));
            }
            $sourceUrl = (string) ($info['descriptionurl'] ?? '');

            if ($thumbUrl === '' || $sourceUrl === '' || in_array($thumbUrl, $excludeUrls, true)) {
                continue;
            }

            $exactCityBonus = str_contains($haystack, $cityLower) ? 4 : 1;
            $score = $typeScore + $exactCityBonus + ($ratio >= 1.2 && $ratio <= 1.9 ? 2 : 0) + ($width >= 1000 ? 1 : 0);

            if ($score > $bestScore) {
                $artist = $this->cleanArtistName((string) ($meta['Artist']['value'] ?? 'Kontributor Wikimedia'));
                $bestScore = $score;
                $bestMatch = [
                    'photo_url' => $thumbUrl,
                    'photo_source' => 'wikimedia_commons',
                    'photo_attribution' => "Foto asli: {$artist} · Wikimedia Commons ({$license})",
                    'photo_license' => $license,
                    'photo_source_url' => $sourceUrl,
                    'file_title' => $title,
                ];
            }
        }

        return $bestMatch;
    }

    /**
     * @return array<int, string>
     */
    private function typePositiveKeywords(string $type, string $officeName): array
    {
        return match ($type) {
            'mpp' => ['mal pelayanan publik', 'mpp', 'balai kota', 'balaikota', 'walikota', 'wali kota', 'pendopo', 'gedung sate', 'alun-alun', 'kantor gubernur'],
            'dukcapil' => ['dukcapil', 'disdukcapil', 'dindukcapil', 'kependudukan', 'catatan sipil', 'balai kota', 'kantor bupati', 'kantor gubernur', 'pendopo'],
            'imigrasi' => ['imigrasi', 'kanim', 'kemenkumham', 'alun-alun'],
            'polsek' => ['polsek', 'polrestabes', 'polresta', 'polres', 'polda', 'polisi', 'kepolisian'],
            'satpas' => str_contains(mb_strtolower($officeName), 'samsat')
                ? ['samsat', 'bapenda', 'pajak', 'polrestabes', 'polresta', 'polda']
                : ['satpas', 'polrestabes', 'polresta', 'polres', 'polda', 'polisi', 'lalu lintas'],
            'klinik_sim' => ['bhayangkara', 'rumah sakit', 'rsud', 'rsup', 'rs polri', 'klinik', 'margono', 'kariadi', 'dokkes'],
            default => ['kantor', 'gedung', 'balai kota'],
        };
    }

    private function containsRejectedTerm(string $haystack): bool
    {
        foreach (self::REJECT_TERMS as $term) {
            if (str_contains($haystack, $term)) {
                return true;
            }
        }

        return false;
    }

    private function isAllowedOpenLicense(string $license): bool
    {
        if ($license === '') {
            return false;
        }

        $lower = mb_strtolower($license);

        return str_contains($lower, 'cc by')
            || str_contains($lower, 'cc-by')
            || str_contains($lower, 'cc0')
            || str_contains($lower, 'public domain')
            || str_contains($lower, 'pd-');
    }

    private function cleanArtistName(string $raw): string
    {
        $clean = trim(html_entity_decode(strip_tags($raw), ENT_QUOTES | ENT_HTML5, 'UTF-8'));
        $clean = trim((string) preg_replace('/\s+/', ' ', $clean));

        if ($clean === '') {
            return 'Kontributor Wikimedia';
        }

        if (mb_strlen($clean) > 55) {
            return mb_substr($clean, 0, 52).'...';
        }

        return $clean;
    }
}
