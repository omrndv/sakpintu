<?php

namespace App\Http\Controllers;

use App\Models\CivicService;
use App\Models\PublicOffice;
use App\Models\RuleSuggestion;
use App\Models\TransparencyReport;
use App\Services\CivicDiagnosisService;
use App\Services\EducationCatalogService;
use App\Services\LoketTelemetryService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SakpintuController extends Controller
{
    private const PILOT_CITIES = ['Semarang', 'Jakarta', 'Bandung', 'Surabaya', 'Yogyakarta'];

    public function __construct(
        private readonly CivicDiagnosisService $diagnosisService
    ) {}

    public function home(): View
    {
        $services = CivicService::orderBy('priority_order')->get();
        $categories = $services->pluck('category')->unique()->values();

        $totalReports = TransparencyReport::where('status', 'verified')->count();
        $cleanReports = TransparencyReport::where('status', 'verified')->where('pungli_delta', 0)->count();
        $cleanRate = $totalReports > 0 ? (int) round(($cleanReports / $totalReports) * 100) : 100;
        $avgWait = (int) round(TransparencyReport::where('status', 'verified')->avg('wait_minutes') ?? 35);
        $freeServicesCount = $services->where('official_fee', 0)->count();

        $allOffices = PublicOffice::query()
            ->orderByDesc('clean_rate')
            ->get();

        $officesByCity = [];
        foreach (self::PILOT_CITIES as $city) {
            $cityOffices = $allOffices
                ->where('city', $city)
                ->sortBy(fn (PublicOffice $office) => $office->type === 'klinik_sim' ? 1 : 0)
                ->take(4)
                ->values()
                ->map(fn (PublicOffice $office) => $office->toMapPayload())
                ->all();

            if (! empty($cityOffices)) {
                $officesByCity[$city] = $cityOffices;
            }
        }

        $educationModulesCount = count(app(EducationCatalogService::class)->modules());

        return view('pages.home', [
            'services' => $services,
            'categories' => $categories,
            'pilotCities' => self::PILOT_CITIES,
            'officesByCity' => $officesByCity,
            'stats' => [
                'services_count' => $services->count(),
                'free_count' => $freeServicesCount,
                'clean_rate' => $cleanRate,
                'avg_wait' => $avgWait,
                'total_reports' => $totalReports,
                'offices_count' => $allOffices->count() ?: 24,
                'cities_count' => $allOffices->pluck('city')->unique()->count() ?: count(self::PILOT_CITIES),
                'education_modules' => $educationModulesCount,
            ],
        ]);
    }

    public function diagnose(Request $request): View
    {
        $query = trim((string) $request->query('q', ''));
        $slug = trim((string) $request->query('layanan', ''));
        $docsParam = trim((string) $request->query('dokumen', ''));
        $city = trim((string) $request->query('kota', 'Semarang'));
        if (! in_array($city, self::PILOT_CITIES, true)) {
            $city = 'Semarang';
        }

        $services = CivicService::orderBy('priority_order')->get();
        $result = null;

        if ($docsParam !== '') {
            $requestedSlugs = array_values(array_unique(array_filter(array_map('trim', explode(',', $docsParam)))));
            $result = $this->diagnosisService->buildChainFromSlugs($requestedSlugs, $query);
        } elseif ($slug !== '') {
            $selected = $services->firstWhere('slug', $slug);
            if ($selected) {
                $result = $this->diagnosisService->buildChainFromSlugs([$selected->slug], $selected->name);
            }
        } elseif ($query !== '') {
            $result = $this->diagnosisService->diagnose($query);
        }

        $locationJourney = null;
        if ($result && $result['chain']->isNotEmpty()) {
            $journeyQuery = $query;
            if ($journeyQuery === '' || $docsParam !== '') {
                $slugs = $result['chain']->pluck('slug')->all();
                if (in_array('ktp-hilang', $slugs, true) && count($slugs) > 1) {
                    $journeyQuery = 'dompet hilang';
                } elseif (in_array('ktp-hilang', $slugs, true)) {
                    $journeyQuery = 'ktp hilang';
                } elseif (in_array('sim-baru', $slugs, true)) {
                    $journeyQuery = 'buat sim';
                } elseif (in_array('paspor-baru', $slugs, true)) {
                    $journeyQuery = 'paspor';
                } else {
                    $journeyQuery = (string) $result['chain']->first()->name;
                }
            }
            $locationJourney = app(MapController::class)->journeyForQuery($journeyQuery, $city);
        }

        return view('pages.diagnose', [
            'services' => $services,
            'query' => $query,
            'city' => $city,
            'cities' => self::PILOT_CITIES,
            'result' => $result,
            'locationJourney' => $locationJourney,
            'loketAlerts' => app(LoketTelemetryService::class)->cityAlerts($city),
        ]);
    }

    public function inspector(Request $request): View
    {
        $contextService = null;
        if ($slug = $request->query('layanan')) {
            $contextService = CivicService::where('slug', $slug)->first();
        }

        $itemId = trim((string) $request->query('item', ''));
        $rawReturnTo = trim((string) $request->query('return_to', ''));
        $returnTo = (str_starts_with($rawReturnTo, '/') && ! str_starts_with($rawReturnTo, '//'))
            ? $rawReturnTo
            : null;

        return view('pages.inspector', [
            'contextService' => $contextService,
            'itemId' => $itemId !== '' ? $itemId : null,
            'returnTo' => $returnTo,
        ]);
    }

    public function studio(Request $request): View
    {
        $template = $request->query('template', 'kehilangan');
        if (! in_array($template, ['kehilangan', 'kuasa', 'domisili', 'perubahan'], true)) {
            $template = 'kehilangan';
        }

        $contextService = null;
        if ($slug = $request->query('layanan')) {
            $contextService = CivicService::where('slug', $slug)->first();
        }

        return view('pages.studio', [
            'initialTemplate' => $template,
            'contextService' => $contextService,
        ]);
    }

    public function radar(Request $request): View
    {
        $services = CivicService::withCount(['reports as verified_reports_count' => fn ($q) => $q->where('status', 'verified')])
            ->orderBy('priority_order')
            ->get();

        $reports = TransparencyReport::with('service')
            ->where('status', 'verified')
            ->latest()
            ->get();

        // Hitung indeks transparansi per layanan
        $serviceStats = $services->map(function (CivicService $service) use ($reports) {
            $serviceReports = $reports->where('civic_service_id', $service->id);
            $count = $serviceReports->count();
            $pungliCount = $serviceReports->where('pungli_delta', '>', 0)->count();
            $avgAsked = $count > 0 ? (int) round($serviceReports->avg('amount_asked')) : $service->official_fee;
            $avgWait = $count > 0 ? (int) round($serviceReports->avg('wait_minutes')) : null;

            return [
                'service' => $service,
                'count' => $count,
                'pungli_count' => $pungliCount,
                'clean_percent' => $count > 0 ? (int) round((($count - $pungliCount) / $count) * 100) : null,
                'avg_asked' => $avgAsked,
                'avg_wait' => $avgWait,
            ];
        });

        $selectedSlug = $request->query('layanan', $services->first()?->slug);
        $suggestionsCount = RuleSuggestion::count();

        return view('pages.radar', [
            'services' => $services,
            'offices' => PublicOffice::orderBy('city')->orderBy('name')->get(['id', 'name', 'city']),
            'serviceStats' => $serviceStats,
            'reports' => $reports,
            'selectedSlug' => $selectedSlug,
            'suggestionsCount' => $suggestionsCount,
        ]);
    }

    public function storeReport(Request $request): RedirectResponse
    {
        if (\App\Models\SystemSetting::getValue('allow_public_reports', '1') !== '1') {
            return back()->withErrors(['report' => 'Penerimaan laporan anonim publik sedang dinonaktifkan sementara oleh Administrator.']);
        }

        $validated = $request->validate([
            'civic_service_id' => ['required', 'exists:civic_services,id'],
            'city' => ['required', 'string', 'max:80'],
            'office_name' => ['required', 'string', 'max:120'],
            'amount_asked' => ['required', 'integer', 'min:0', 'max:50000000'],
            'wait_minutes' => ['required', 'integer', 'min:1', 'max:1440'],
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        $service = CivicService::findOrFail($validated['civic_service_id']);
        $delta = max(0, (int) $validated['amount_asked'] - $service->official_fee);

        TransparencyReport::create([
            'civic_service_id' => $service->id,
            'city' => $validated['city'],
            'office_name' => $validated['office_name'],
            'amount_asked' => (int) $validated['amount_asked'],
            'official_fee_snapshot' => $service->official_fee,
            'pungli_delta' => $delta,
            'wait_minutes' => (int) $validated['wait_minutes'],
            'rating' => (int) $validated['rating'],
            'notes' => $validated['notes'] ?? null,
            'is_sample' => false,
            // Anti-spam: queue public anonymous reports as pending until verified
            'status' => 'pending',
        ]);

        $targetRoute = str_contains((string) $request->headers->get('referer'), '/portal-warga/radar')
            ? 'portal.warga.radar'
            : 'radar';

        return redirect()
            ->route($targetRoute, ['layanan' => $service->slug])
            ->with('report_success', 'Laporan transparansi anonim berhasil dicatat dan masuk antrean verifikasi sebelum memperbarui indeks Radar.');
    }

    public function storeSuggestion(Request $request): RedirectResponse
    {
        if (\App\Models\SystemSetting::getValue('allow_rule_suggestions', '1') !== '1') {
            return back()->withErrors(['suggestion' => 'Formulir usulan pembaruan aturan sedang dinonaktifkan sementara oleh Administrator.']);
        }

        $validated = $request->validate([
            'civic_service_id' => ['nullable', 'exists:civic_services,id'],
            'city' => ['nullable', 'string', 'max:80'],
            'description' => ['required', 'string', 'min:10', 'max:600'],
            'source_url' => ['nullable', 'url', 'max:255'],
        ]);

        RuleSuggestion::create([
            'civic_service_id' => $validated['civic_service_id'] ?? null,
            'city' => $validated['city'] ?? null,
            'description' => $validated['description'],
            'source_url' => $validated['source_url'] ?? null,
            'status' => 'pending',
        ]);

        $targetRoute = str_contains((string) $request->headers->get('referer'), '/portal-warga/radar')
            ? 'portal.warga.radar'
            : 'radar';

        return redirect()
            ->route($targetRoute)
            ->with('suggestion_success', 'Usulan pembaruan aturan telah masuk antrean verifikasi. Terima kasih membantu menjaga akurasi data publik.');
    }
}
