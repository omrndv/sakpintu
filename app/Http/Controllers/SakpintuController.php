<?php

namespace App\Http\Controllers;

use App\Models\CivicService;
use App\Models\RuleSuggestion;
use App\Models\TransparencyReport;
use App\Services\CivicDiagnosisService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SakpintuController extends Controller
{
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

        return view('pages.home', [
            'services' => $services,
            'categories' => $categories,
            'stats' => [
                'services_count' => $services->count(),
                'free_count' => $freeServicesCount,
                'clean_rate' => $cleanRate,
                'avg_wait' => $avgWait,
                'total_reports' => $totalReports,
            ],
        ]);
    }

    public function diagnose(Request $request): View
    {
        $query = trim((string) $request->query('q', ''));
        $slug = trim((string) $request->query('layanan', ''));

        $services = CivicService::orderBy('priority_order')->get();
        $result = null;

        if ($slug !== '') {
            $selected = $services->firstWhere('slug', $slug);
            if ($selected) {
                $chainSlugs = array_merge($selected->prerequisites ?? [], [$selected->slug]);
                $chain = $services->whereIn('slug', $chainSlugs)->sortBy('priority_order')->values();
                $alerts = [];
                if ($chain->count() > 1) {
                    $alerts[] = [
                        'type' => 'chain',
                        'title' => 'Urutan Prasyarat Lintas-Instansi',
                        'message' => 'Selesaikan langkah di urutan pertama sebelum menuju loket utama agar berkas tidak ditolak.',
                    ];
                }
                $result = [
                    'query' => $selected->name,
                    'chain' => $chain,
                    'alerts' => $alerts,
                    'total_official_fee' => $chain->sum('official_fee'),
                    'is_multi_case' => $chain->count() > 1,
                    'suggested_letter' => $chain->pluck('default_letter_template')->filter()->first(),
                ];
            }
        } elseif ($query !== '') {
            $result = $this->diagnosisService->diagnose($query);
        }

        return view('pages.diagnose', [
            'services' => $services,
            'query' => $query,
            'result' => $result,
        ]);
    }

    public function inspector(Request $request): View
    {
        $contextService = null;
        if ($slug = $request->query('layanan')) {
            $contextService = CivicService::where('slug', $slug)->first();
        }

        return view('pages.inspector', [
            'contextService' => $contextService,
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
                'clean_percent' => $count > 0 ? (int) round((($count - $pungliCount) / $count) * 100) : 100,
                'avg_asked' => $avgAsked,
                'avg_wait' => $avgWait,
            ];
        });

        $selectedSlug = $request->query('layanan', $services->first()?->slug);
        $suggestionsCount = RuleSuggestion::count();

        return view('pages.radar', [
            'services' => $services,
            'serviceStats' => $serviceStats,
            'reports' => $reports,
            'selectedSlug' => $selectedSlug,
            'suggestionsCount' => $suggestionsCount,
        ]);
    }

    public function storeReport(Request $request): RedirectResponse
    {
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
            'status' => 'verified',
        ]);

        return redirect()
            ->route('radar', ['layanan' => $service->slug])
            ->with('report_success', 'Laporan transparansi anonim berhasil dicatat dan langsung memperbarui Radar Transparansi.');
    }

    public function storeSuggestion(Request $request): RedirectResponse
    {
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

        return redirect()
            ->route('radar')
            ->with('suggestion_success', 'Usulan pembaruan aturan telah masuk antrean verifikasi. Terima kasih membantu menjaga akurasi data publik.');
    }
}
