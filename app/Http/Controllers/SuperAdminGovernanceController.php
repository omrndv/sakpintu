<?php

namespace App\Http\Controllers;

use App\Enums\UserRole;
use App\Models\AdminAuditLog;
use App\Models\ChatMessage;
use App\Models\ChatSession;
use App\Models\CivicService;
use App\Models\FamilyCarePacket;
use App\Models\LoketPulse;
use App\Models\PublicOffice;
use App\Models\PungliTicket;
use App\Models\RuleSuggestion;
use App\Models\SystemSetting;
use App\Models\TransparencyReport;
use App\Models\User;
use App\Services\DemoDataResetService;
use App\Services\EducationCatalogService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class SuperAdminGovernanceController extends Controller
{
    public function __construct(
        private readonly AdminPortalController $portalController,
        private readonly EducationCatalogService $educationCatalog,
    ) {}

    public function storeOffice(Request $request): RedirectResponse
    {
        $user = auth()->user();
        abort_unless($user && $user->isSuperAdmin(), 403);

        $validated = $request->validate([
            'name' => ['required', 'string', 'min:3', 'max:140'],
            'city' => ['required', 'string', 'min:2', 'max:80'],
            'type' => ['required', 'in:mpp,polisi,disdukcapil,imigrasi,samsat,klinik,kecamatan'],
            'category_label' => ['required', 'string', 'min:3', 'max:100'],
            'address' => ['required', 'string', 'min:5', 'max:255'],
            'latitude' => ['required', 'numeric', 'between:-11,6'],
            'longitude' => ['required', 'numeric', 'between:95,141'],
            'opening_hours' => ['nullable', 'string', 'max:120'],
            'phone' => ['nullable', 'string', 'max:40'],
            'clean_rate' => ['required', 'integer', 'min:0', 'max:100'],
            'pungli_note' => ['nullable', 'string', 'max:400'],
        ]);

        $baseSlug = Str::slug($validated['name'] . '-' . $validated['city']);
        $slug = $baseSlug;
        $counter = 2;
        while (PublicOffice::where('slug', $slug)->exists()) {
            $slug = $baseSlug . '-' . $counter++;
        }

        $office = PublicOffice::create([
            'name' => $validated['name'],
            'slug' => $slug,
            'type' => $validated['type'],
            'category_label' => $validated['category_label'],
            'city' => $validated['city'],
            'address' => $validated['address'],
            'latitude' => (float) $validated['latitude'],
            'longitude' => (float) $validated['longitude'],
            'opening_hours' => $validated['opening_hours'] ?: 'Senin–Jumat 08.00–15.00 WIB',
            'phone' => $validated['phone'] ?: null,
            'data_source' => 'official',
            'verification_status' => 'verified_official',
            'verified_at' => now(),
            'services' => [],
            'clean_rate' => (int) $validated['clean_rate'],
            'reports_count' => 0,
            'pungli_note' => $validated['pungli_note'] ?: 'Lokasi resmi ditambahkan oleh Super Admin.',
            'is_active' => true,
        ]);

        AdminAuditLog::record(
            $user,
            'office.create',
            $office->name,
            "Menambahkan instansi baru {$office->name} ({$office->city}) dengan skor awal {$office->clean_rate}%.",
            'PublicOffice',
            $office->id,
            null,
            ['city' => $office->city, 'type' => $office->type, 'clean_rate' => $office->clean_rate],
        );

        return back()->with('admin_success', "Instansi {$office->name} berhasil ditambahkan ke Peta & Radar.");
    }

    public function updateOfficeProfile(Request $request, PublicOffice $office): RedirectResponse
    {
        $user = auth()->user();
        abort_unless($user && $user->isSuperAdmin(), 403);

        $validated = $request->validate([
            'name' => ['required', 'string', 'min:3', 'max:140'],
            'city' => ['required', 'string', 'min:2', 'max:80'],
            'category_label' => ['required', 'string', 'min:3', 'max:100'],
            'address' => ['required', 'string', 'min:5', 'max:255'],
            'latitude' => ['required', 'numeric', 'between:-11,6'],
            'longitude' => ['required', 'numeric', 'between:95,141'],
            'opening_hours' => ['nullable', 'string', 'max:120'],
            'is_active' => ['required', 'boolean'],
        ]);

        $old = [
            'name' => $office->name,
            'address' => $office->address,
            'opening_hours' => $office->opening_hours,
            'is_active' => (bool) $office->is_active,
        ];

        $office->update([
            'name' => $validated['name'],
            'city' => $validated['city'],
            'category_label' => $validated['category_label'],
            'address' => $validated['address'],
            'latitude' => (float) $validated['latitude'],
            'longitude' => (float) $validated['longitude'],
            'opening_hours' => $validated['opening_hours'],
            'is_active' => (bool) $validated['is_active'],
        ]);

        AdminAuditLog::record(
            $user,
            'office.update',
            $office->name,
            "Memperbarui profil lokasi {$office->name} (status: " . ($office->is_active ? 'Aktif' : 'Nonaktif') . ').',
            'PublicOffice',
            $office->id,
            $old,
            [
                'name' => $office->name,
                'address' => $office->address,
                'opening_hours' => $office->opening_hours,
                'is_active' => (bool) $office->is_active,
            ],
        );

        return back()->with('admin_success', "Profil lokasi {$office->name} berhasil diperbarui.");
    }

    public function destroyOffice(PublicOffice $office): RedirectResponse
    {
        $user = auth()->user();
        abort_unless($user && $user->isSuperAdmin(), 403);

        $name = $office->name;
        $city = $office->city;
        $id = $office->id;
        $office->delete();

        AdminAuditLog::record(
            $user,
            'office.delete',
            $name,
            "Menghapus instansi {$name} ({$city}) dari daftar Radar & Peta.",
            'PublicOffice',
            $id,
            ['name' => $name, 'city' => $city],
            null,
        );

        return back()->with('admin_success', "Instansi {$name} berhasil dihapus dan tercatat di Log Audit.");
    }

    public function moderation(): View
    {
        $user = auth()->user();
        abort_unless($user && $user->isSuperAdmin(), 403);

        $reports = TransparencyReport::with('service')->latest()->get();
        $suggestions = RuleSuggestion::with('service')->latest()->get();
        $pulses = LoketPulse::with('office')->latest()->take(40)->get();
        $familyPackets = FamilyCarePacket::with('user')->latest()->take(30)->get();

        return view('pages.admin.moderation', array_merge($this->portalController->buildSharedContext($user), [
            'pageHeading' => 'Moderasi & Usulan',
            'reports' => $reports,
            'suggestions' => $suggestions,
            'pulses' => $pulses,
            'familyPackets' => $familyPackets,
        ]));
    }

    public function expirePulse(LoketPulse $pulse): RedirectResponse
    {
        $user = auth()->user();
        abort_unless($user && $user->isSuperAdmin(), 403);

        $pulse->update(['expires_at' => now()->subMinute()]);

        AdminAuditLog::record(
            $user,
            'moderation.pulse',
            $pulse->office?->name ?? 'Loket #' . $pulse->public_office_id,
            "Menandai selesai/kedaluwarsa Denyut Loket ({$pulse->pulse_type}) di " . ($pulse->office?->name ?? 'Instansi') . '.',
            'LoketPulse',
            $pulse->id,
        );

        return back()->with('admin_success', 'Status Denyut Loket berhasil ditandai selesai.');
    }

    public function destroyPulse(LoketPulse $pulse): RedirectResponse
    {
        $user = auth()->user();
        abort_unless($user && $user->isSuperAdmin(), 403);

        $officeName = $pulse->office?->name ?? 'Instansi #' . $pulse->public_office_id;
        $type = $pulse->pulse_type;
        $id = $pulse->id;
        $pulse->delete();

        AdminAuditLog::record(
            $user,
            'moderation.pulse',
            $officeName,
            "Menghapus laporan Denyut Loket ({$type}) di {$officeName}.",
            'LoketPulse',
            $id,
        );

        return back()->with('admin_success', 'Laporan Denyut Loket berhasil dihapus.');
    }

    public function moderateReport(Request $request, TransparencyReport $report): RedirectResponse
    {
        $user = auth()->user();
        abort_unless($user && $user->isSuperAdmin(), 403);

        $validated = $request->validate([
            'status' => ['required', 'in:verified,rejected,pending'],
            'reason' => ['nullable', 'string', 'max:300'],
        ]);

        $oldStatus = $report->status;
        $report->update(['status' => $validated['status']]);

        $label = match ($validated['status']) {
            'verified' => 'Disetujui (Masuk Indeks)',
            'rejected' => 'Ditolak',
            default => 'Menunggu Tinjauan',
        };

        AdminAuditLog::record(
            $user,
            'moderation.report',
            $report->office_name . ' (' . $report->city . ')',
            "Mengubah status laporan anonim #{$report->id} dari {$oldStatus} menjadi {$validated['status']}.",
            'TransparencyReport',
            $report->id,
            ['status' => $oldStatus],
            ['status' => $validated['status']],
            $validated['reason'] ?: null,
        );

        return back()->with('admin_success', "Laporan anonim {$report->office_name} diperbarui: {$label}.");
    }

    public function moderateSuggestion(Request $request, RuleSuggestion $suggestion): RedirectResponse
    {
        $user = auth()->user();
        abort_unless($user && $user->isSuperAdmin(), 403);

        $validated = $request->validate([
            'status' => ['required', 'in:approved,rejected,pending'],
            'reason' => ['nullable', 'string', 'max:300'],
        ]);

        $oldStatus = $suggestion->status;
        $suggestion->update(['status' => $validated['status']]);

        $label = match ($validated['status']) {
            'approved' => 'Disetujui',
            'rejected' => 'Ditolak',
            default => 'Menunggu',
        };

        AdminAuditLog::record(
            $user,
            'moderation.suggestion',
            'Usulan Aturan #' . $suggestion->id,
            "Mengubah status usulan pembaruan aturan #{$suggestion->id} dari {$oldStatus} menjadi {$validated['status']}.",
            'RuleSuggestion',
            $suggestion->id,
            ['status' => $oldStatus],
            ['status' => $validated['status']],
            $validated['reason'] ?: null,
        );

        return back()->with('admin_success', "Usulan aturan #{$suggestion->id} diperbarui: {$label}.");
    }

    public function content(): View
    {
        $user = auth()->user();
        abort_unless($user && $user->isSuperAdmin(), 403);

        $services = CivicService::orderBy('priority_order')->orderBy('name')->get();
        $modules = $this->educationCatalog->modules();
        $settings = SystemSetting::allWithDefaults();

        $letterTemplates = [
            ['key' => 'kuasa', 'title' => 'Surat Kuasa Pengurusan Dokumen', 'desc' => 'Template resmi A4 bermeterai Rp 10.000 untuk perwakilan keluarga/kuasa.'],
            ['key' => 'kehilangan', 'title' => 'Surat Pernyataan Kehilangan', 'desc' => 'Pengantar resmi untuk penerbitan ulang KTP/KK/STPLK di Polsek/Disdukcapil.'],
            ['key' => 'domisili', 'title' => 'Surat Keterangan Domisili / Pengantar RT-RW', 'desc' => 'Format standar pengantar kelurahan untuk pengurusan administrasi kependudukan.'],
            ['key' => 'pengaduan', 'title' => 'Surat Keberatan / Pengaduan Tarif Pungli', 'desc' => 'Surat resmi pelaporan ketidaksesuaian tarif PNBP ke Inspektorat/Ombudsman.'],
        ];

        return view('pages.admin.content', array_merge($this->portalController->buildSharedContext($user), [
            'pageHeading' => 'Konten & Tarif',
            'services' => $services,
            'educationModules' => $modules,
            'letterTemplates' => $letterTemplates,
            'settings' => $settings,
        ]));
    }

    public function updateService(Request $request, CivicService $service): RedirectResponse
    {
        $user = auth()->user();
        abort_unless($user && $user->isSuperAdmin(), 403);

        $validated = $request->validate([
            'official_fee' => ['required', 'integer', 'min:0', 'max:50000000'],
            'fee_note' => ['required', 'string', 'max:200'],
            'legal_basis' => ['required', 'string', 'max:200'],
            'sla_estimate' => ['required', 'string', 'max:120'],
            'anti_pungli_tip' => ['required', 'string', 'max:500'],
            'requirements_text' => ['nullable', 'string', 'max:2000'],
        ]);

        $old = [
            'official_fee' => $service->official_fee,
            'legal_basis' => $service->legal_basis,
            'sla_estimate' => $service->sla_estimate,
        ];

        $requirements = $service->requirements;
        if (array_key_exists('requirements_text', $validated) && trim((string) $validated['requirements_text']) !== '') {
            $lines = array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', (string) $validated['requirements_text']) ?: [])));
            if ($lines !== []) {
                $existing = is_array($service->requirements) ? array_values($service->requirements) : [];
                $requirements = [];
                foreach ($lines as $idx => $line) {
                    $prev = $existing[$idx] ?? null;
                    if (is_array($prev)) {
                        $prev['label'] = $line;
                        $requirements[] = $prev;
                    } else {
                        $requirements[] = ['label' => $line, 'detail' => ''];
                    }
                }
            }
        }

        $service->update([
            'official_fee' => (int) $validated['official_fee'],
            'fee_note' => $validated['fee_note'],
            'legal_basis' => $validated['legal_basis'],
            'sla_estimate' => $validated['sla_estimate'],
            'anti_pungli_tip' => $validated['anti_pungli_tip'],
            'requirements' => $requirements,
            'verified_at' => now()->toDateString(),
        ]);

        AdminAuditLog::record(
            $user,
            'service.update',
            $service->short_name,
            "Memperbarui tarif resmi {$service->short_name} (Rp " . number_format((int) $old['official_fee'], 0, ',', '.') . ' → Rp ' . number_format((int) $service->official_fee, 0, ',', '.') . ').',
            'CivicService',
            $service->id,
            $old,
            [
                'official_fee' => $service->official_fee,
                'legal_basis' => $service->legal_basis,
                'sla_estimate' => $service->sla_estimate,
            ],
        );

        return back()->with('admin_success', "Tarif & syarat layanan {$service->short_name} berhasil diperbarui.");
    }

    public function storeService(Request $request): RedirectResponse
    {
        $user = auth()->user();
        abort_unless($user && $user->isSuperAdmin(), 403);

        $validated = $request->validate([
            'name' => ['required', 'string', 'min:3', 'max:140'],
            'short_name' => ['required', 'string', 'min:2', 'max:60'],
            'category' => ['required', 'string', 'max:60'],
            'agency' => ['required', 'string', 'max:100'],
            'official_fee' => ['required', 'integer', 'min:0', 'max:50000000'],
            'fee_note' => ['required', 'string', 'max:200'],
            'legal_basis' => ['required', 'string', 'max:200'],
            'sla_estimate' => ['required', 'string', 'max:120'],
            'anti_pungli_tip' => ['required', 'string', 'max:500'],
            'requirements_text' => ['nullable', 'string', 'max:2000'],
        ]);

        $baseSlug = Str::slug($validated['short_name'] ?: $validated['name']);
        $slug = $baseSlug;
        $i = 2;
        while (CivicService::where('slug', $slug)->exists()) {
            $slug = $baseSlug . '-' . $i++;
        }

        $lines = array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', (string) ($validated['requirements_text'] ?? '')) ?: [])));
        $reqs = array_map(fn ($line) => ['label' => $line, 'detail' => ''], $lines);
        if ($reqs === []) {
            $reqs = [['label' => 'e-KTP Asli & Fotokopi', 'detail' => '']];
        }

        $service = CivicService::create([
            'slug' => $slug,
            'name' => $validated['name'],
            'short_name' => $validated['short_name'],
            'category' => $validated['category'],
            'agency' => $validated['agency'],
            'official_fee' => (int) $validated['official_fee'],
            'fee_note' => $validated['fee_note'],
            'legal_basis' => $validated['legal_basis'],
            'sla_estimate' => $validated['sla_estimate'],
            'official_portal_name' => 'Portal Resmi ' . $validated['agency'],
            'official_portal_url' => 'https://indonesia.go.id',
            'keywords' => [mb_strtolower($validated['short_name']), mb_strtolower($validated['category'])],
            'prerequisites' => [],
            'requirements' => $reqs,
            'steps' => ['Siapkan berkas persyaratan', 'Datang ke loket resmi', 'Bayar sesuai tarif PNBP resmi'],
            'anti_pungli_tip' => $validated['anti_pungli_tip'],
            'priority_order' => 60,
            'verified_at' => now()->toDateString(),
        ]);

        AdminAuditLog::record(
            $user,
            'service.create',
            $service->short_name,
            "Menambahkan layanan publik baru {$service->name} (Tarif: {$service->formatted_fee}).",
            'CivicService',
            $service->id,
            null,
            ['name' => $service->name, 'official_fee' => $service->official_fee],
        );

        return back()->with('admin_success', "Layanan {$service->name} berhasil ditambahkan.");
    }

    public function destroyService(CivicService $service): RedirectResponse
    {
        $user = auth()->user();
        abort_unless($user && $user->isSuperAdmin(), 403);

        $name = $service->name;
        $id = $service->id;
        $service->delete();

        AdminAuditLog::record(
            $user,
            'service.delete',
            $name,
            "Menghapus layanan publik {$name} dari katalog Tarif & Syarat.",
            'CivicService',
            $id,
            ['name' => $name],
            null,
        );

        return back()->with('admin_success', "Layanan {$name} berhasil dihapus.");
    }

    public function updateCompressionLimits(Request $request): RedirectResponse
    {
        $user = auth()->user();
        abort_unless($user && $user->isSuperAdmin(), 403);

        $validated = $request->validate([
            'compress_limit_mpaspor_kb' => ['required', 'integer', 'min:50', 'max:2000'],
            'compress_limit_oss_skck_kb' => ['required', 'integer', 'min:100', 'max:5000'],
            'compress_limit_arsip_a4_kb' => ['required', 'integer', 'min:200', 'max:10000'],
        ]);

        $old = [
            'mpaspor' => (int) SystemSetting::getValue('compress_limit_mpaspor_kb', 200),
            'oss_skck' => (int) SystemSetting::getValue('compress_limit_oss_skck_kb', 500),
            'arsip_a4' => (int) SystemSetting::getValue('compress_limit_arsip_a4_kb', 1500),
        ];

        foreach ($validated as $k => $v) {
            SystemSetting::setValue($k, (int) $v);
        }

        AdminAuditLog::record(
            $user,
            'settings.update',
            'Batas Kompresi Berkas',
            "Memperbarui batas kompresi berkas (M-Paspor ≤{$validated['compress_limit_mpaspor_kb']} KB, OSS/SKCK ≤{$validated['compress_limit_oss_skck_kb']} KB, Arsip A4 ≤{$validated['compress_limit_arsip_a4_kb']} KB).",
            'SystemSetting',
            null,
            $old,
            [
                'mpaspor' => (int) $validated['compress_limit_mpaspor_kb'],
                'oss_skck' => (int) $validated['compress_limit_oss_skck_kb'],
                'arsip_a4' => (int) $validated['compress_limit_arsip_a4_kb'],
            ],
        );

        return back()->with('admin_success', 'Batas ukuran kompresi berkas berhasil diperbarui.');
    }

    public function auditLogs(Request $request): View
    {
        $user = auth()->user();
        abort_unless($user && $user->isSuperAdmin(), 403);

        $actionFilter = trim((string) $request->query('aksi', 'all'));
        $search = trim((string) $request->query('q', ''));

        $query = AdminAuditLog::latest();
        if ($actionFilter !== '' && $actionFilter !== 'all') {
            $query->where('action', $actionFilter);
        }
        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('actor_name', 'like', "%{$search}%")
                    ->orWhere('target_label', 'like', "%{$search}%")
                    ->orWhere('summary', 'like', "%{$search}%")
                    ->orWhere('reason', 'like', "%{$search}%");
            });
        }

        $logs = $query->paginate(20)->withQueryString();

        return view('pages.admin.audit', array_merge($this->portalController->buildSharedContext($user), [
            'pageHeading' => 'Log Audit & Aktivitas',
            'logs' => $logs,
            'actionFilter' => $actionFilter,
            'search' => $search,
            'totalLogsCount' => AdminAuditLog::count(),
            'radarOverridesCount' => AdminAuditLog::where('action', 'radar.override')->count(),
            'todayLogsCount' => AdminAuditLog::whereDate('created_at', today())->count(),
        ]));
    }

    public function settings(): View
    {
        $user = auth()->user();
        abort_unless($user && $user->isSuperAdmin(), 403);

        $settings = SystemSetting::allWithDefaults();

        // System health diagnostics
        $dbStart = microtime(true);
        $dbOk = true;
        try {
            DB::select('SELECT 1');
        } catch (\Throwable) {
            $dbOk = false;
        }
        $dbMs = (int) round((microtime(true) - $dbStart) * 1000);

        $health = [
            'database' => ['ok' => $dbOk, 'detail' => $dbOk ? "Terhubung ({$dbMs} ms)" : 'Gagal terhubung'],
            'gemini_ai' => ['ok' => filled(config('services.gemini.api_key', env('GEMINI_API_KEY'))), 'detail' => filled(config('services.gemini.api_key', env('GEMINI_API_KEY'))) ? 'API Key terkonfigurasi' : 'Mode fallback lokal (API key kosong)'],
            'google_places' => ['ok' => filled(config('services.google_places.api_key', env('GOOGLE_PLACES_API_KEY'))), 'detail' => filled(config('services.google_places.api_key', env('GOOGLE_PLACES_API_KEY'))) ? 'Live Places aktif' : 'Mode data kurasi lokal'],
            'storage' => ['ok' => is_writable(storage_path('app')), 'detail' => is_writable(storage_path('app')) ? 'Writable (enkripsi bukti siap)' : 'Tidak dapat menulis'],
        ];

        // Saka AI & Chat Analytics
        $totalChats = ChatSession::count();
        $escalatedChats = ChatSession::whereIn('status', ['waiting_cs', 'assigned_cs', 'closed'])->count();
        $escalationRate = $totalChats > 0 ? (int) round(($escalatedChats / $totalChats) * 100) : 0;
        $recentUserQuestions = ChatMessage::where('sender_type', 'user')
            ->latest()
            ->take(8)
            ->get();

        return view('pages.admin.settings', array_merge($this->portalController->buildSharedContext($user), [
            'pageHeading' => 'Pengaturan & Kesehatan',
            'settings' => $settings,
            'health' => $health,
            'aiAnalytics' => [
                'total_sessions' => $totalChats,
                'escalated_sessions' => $escalatedChats,
                'escalation_rate' => $escalationRate,
                'kb_services' => CivicService::count(),
                'kb_modules' => count($this->educationCatalog->modules()),
                'recent_questions' => $recentUserQuestions,
            ],
        ]));
    }

    public function storeStaffUser(Request $request): RedirectResponse
    {
        $user = auth()->user();
        abort_unless($user && $user->isSuperAdmin(), 403);

        $validated = $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:80'],
            'email' => ['required', 'email', 'max:120', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8'],
            'role' => ['required', Rule::in(UserRole::values())],
            'agency_type' => ['nullable', 'in:polisi,pemda,imigrasi,ombudsman'],
        ]);

        $agencyLabels = [
            'polisi' => 'Kepolisian / Propam',
            'pemda' => 'Pemda / Disdukcapil',
            'imigrasi' => 'Ditjen Imigrasi',
            'ombudsman' => 'Ombudsman RI',
        ];

        $agencyType = $validated['role'] === UserRole::Agency->value ? ($validated['agency_type'] ?: 'ombudsman') : null;
        $agencyName = match ($validated['role']) {
            UserRole::Agency->value => $agencyLabels[$agencyType] ?? 'Instansi Pengawas',
            UserRole::Cs->value => 'Tim CS & Verifikasi SAKPINTU',
            UserRole::SuperAdmin->value => 'Administrator Sistem',
            default => null,
        };

        $newUser = new User([
            'name' => trim($validated['name']),
            'email' => strtolower(trim($validated['email'])),
            'password' => Hash::make($validated['password']),
        ]);
        $newUser->forceFill([
            'role' => $validated['role'],
            'agency_type' => $agencyType,
            'agency_name' => $agencyName,
            'email_verified_at' => now(),
        ])->save();

        AdminAuditLog::record(
            $user,
            'role.update',
            $newUser->name,
            "Menambahkan akun baru {$newUser->email} dengan role {$newUser->role_label}.",
            'User',
            $newUser->id,
            null,
            ['email' => $newUser->email, 'role' => $newUser->role_label],
        );

        return back()->with('admin_success', "Akun {$newUser->name} ({$newUser->role_label}) berhasil dibuat.");
    }

    public function resetUserPassword(Request $request, User $targetUser): RedirectResponse
    {
        $user = auth()->user();
        abort_unless($user && $user->isSuperAdmin(), 403);

        if (DemoDataResetService::isProtectedDemoUser($targetUser)) {
            return back()->withErrors(['user' => "Kata sandi akun demo resmi ({$targetUser->email}) dikunci selama Mode Demo Penjurian."]);
        }

        $validated = $request->validate([
            'new_password' => ['required', 'string', 'min:8', 'max:100'],
        ]);

        $targetUser->forceFill([
            'password' => Hash::make($validated['new_password']),
        ])->save();

        AdminAuditLog::record(
            $user,
            'role.update',
            $targetUser->name,
            "Mereset kata sandi akun {$targetUser->email}.",
            'User',
            $targetUser->id,
        );

        return back()->with('admin_success', "Kata sandi untuk {$targetUser->name} berhasil direset.");
    }

    public function destroyUser(User $targetUser): RedirectResponse
    {
        $user = auth()->user();
        abort_unless($user && $user->isSuperAdmin(), 403);

        if ($targetUser->is($user)) {
            return back()->withErrors(['user' => 'Anda tidak dapat menghapus akun Anda sendiri.']);
        }

        if (DemoDataResetService::isProtectedDemoUser($targetUser)) {
            return back()->withErrors(['user' => "Akun demo resmi ({$targetUser->email}) tidak dapat dihapus selama Mode Demo Penjurian."]);
        }

        if ($targetUser->isSuperAdmin() && User::where('role', UserRole::SuperAdmin->value)->count() <= 1) {
            return back()->withErrors(['user' => 'Tidak dapat menghapus Super Admin terakhir di sistem.']);
        }

        $name = $targetUser->name;
        $email = $targetUser->email;
        $id = $targetUser->id;
        $targetUser->delete();

        AdminAuditLog::record(
            $user,
            'role.update',
            $name,
            "Menghapus akun {$email} dari sistem.",
            'User',
            $id,
            ['email' => $email],
            null,
        );

        return back()->with('admin_success', "Akun {$name} berhasil dihapus.");
    }

    public function executiveReport(): View
    {
        $user = auth()->user();
        abort_unless($user && $user->isSuperAdmin(), 403);

        $tickets = PungliTicket::with('service')->latest()->get();
        $offices = PublicOffice::orderByDesc('clean_rate')->get();
        $totalTickets = $tickets->count();
        $resolvedTickets = $tickets->where('status', 'resolved')->count();
        $resolveRate = $totalTickets > 0 ? (int) round(($resolvedTickets / $totalTickets) * 100) : 0;
        $totalPungli = (int) $tickets->sum('pungli_delta');
        $avgCleanRate = $offices->count() > 0 ? (int) round($offices->avg('clean_rate')) : 0;

        $agencyBreakdown = [
            'Kepolisian / Propam' => $tickets->where('target_agency_type', 'polisi')->count(),
            'Pemda / Disdukcapil' => $tickets->where('target_agency_type', 'pemda')->count(),
            'Ditjen Imigrasi' => $tickets->where('target_agency_type', 'imigrasi')->count(),
            'Ombudsman RI' => $tickets->where('target_agency_type', 'ombudsman')->count(),
            'Menunggu Verifikasi CS' => $tickets->where('status', 'submitted')->count(),
        ];

        return view('pages.admin.executive-report', [
            'user' => $user,
            'generatedAt' => now(),
            'stats' => [
                'total_tickets' => $totalTickets,
                'resolved_tickets' => $resolvedTickets,
                'resolve_rate' => $resolveRate,
                'total_pungli' => $totalPungli,
                'offices_count' => $offices->count(),
                'avg_clean_rate' => $avgCleanRate,
                'users_count' => User::count(),
                'chat_sessions' => ChatSession::count(),
            ],
            'topCleanOffices' => $offices->take(5),
            'watchOffices' => $offices->sortBy('clean_rate')->take(5)->values(),
            'agencyBreakdown' => $agencyBreakdown,
            'recentAudits' => AdminAuditLog::latest()->take(10)->get(),
        ]);
    }

    public function updateSettings(Request $request): RedirectResponse
    {
        $user = auth()->user();
        abort_unless($user && $user->isSuperAdmin(), 403);

        $validated = $request->validate([
            'sla_verification_hours' => ['required', 'integer', 'min:1', 'max:168'],
            'announcement_level' => ['nullable', 'in:info,warning,urgent'],
            'announcement_text' => ['nullable', 'string', 'max:220'],
        ]);

        $toggleKeys = [
            'maintenance_mode',
            'allow_public_reports',
            'allow_rule_suggestions',
            'enable_loket_pulse',
            'enable_live_chat_widget',
            'enable_saka_ai_auto_reply',
            'enable_saka_voice_tts',
            'mask_reporter_identity',
            'require_radar_override_reason',
            'announcement_enabled',
        ];

        $old = SystemSetting::allWithDefaults();
        SystemSetting::setValue('sla_verification_hours', (int) $validated['sla_verification_hours']);
        if ($request->has('announcement_level')) {
            SystemSetting::setValue('announcement_level', (string) ($validated['announcement_level'] ?: 'info'));
        }
        if ($request->has('announcement_text')) {
            SystemSetting::setValue('announcement_text', trim((string) ($validated['announcement_text'] ?? '')));
        }

        $newValues = ['sla_verification_hours' => (int) $validated['sla_verification_hours']];
        $maintenanceLockedNotice = false;
        foreach ($toggleKeys as $key) {
            $boolVal = $request->boolean($key);
            if ($key === 'maintenance_mode' && DemoDataResetService::isDemoStaffMode()) {
                if ($boolVal) {
                    $maintenanceLockedNotice = true;
                }
                $boolVal = false;
            }
            SystemSetting::setValue($key, $boolVal ? '1' : '0');
            $newValues[$key] = $boolVal;
        }

        $changedSummary = [];
        if ((int) $old['sla_verification_hours'] !== (int) $newValues['sla_verification_hours']) {
            $changedSummary[] = "SLA {$old['sla_verification_hours']}j → {$newValues['sla_verification_hours']}j";
        }
        foreach ($toggleKeys as $key) {
            if ((bool) ($old[$key] ?? false) !== (bool) $newValues[$key]) {
                $changedSummary[] = $key . ': ' . ($newValues[$key] ? 'ON' : 'OFF');
            }
        }

        AdminAuditLog::record(
            $user,
            'settings.update',
            'Pengaturan Sistem',
            $changedSummary !== []
                ? 'Memperbarui pengaturan sistem (' . implode(', ', $changedSummary) . ').'
                : 'Menyimpan konfigurasi sistem tanpa perubahan nilai.',
            'SystemSetting',
            null,
            $old,
            $newValues,
        );

        $msg = $maintenanceLockedNotice
            ? 'Pengaturan disimpan. Mode Maintenance tetap dinonaktifkan karena dikunci selama Mode Demo Penjurian.'
            : 'Seluruh pengaturan sistem berhasil disimpan.';

        return back()->with('admin_success', $msg);
    }

    public function exportCsv(string $type): StreamedResponse
    {
        $user = auth()->user();
        abort_unless($user && $user->isSuperAdmin(), 403);
        abort_unless(in_array($type, ['tickets', 'offices', 'audit'], true), 404);

        $filename = 'sakpintu-' . $type . '-' . now()->format('Ymd-His') . '.csv';

        return response()->streamDownload(function () use ($type) {
            $out = fopen('php://output', 'w');
            if ($out === false) {
                return;
            }
            // UTF-8 BOM for clean Excel opening
            fwrite($out, "\xEF\xBB\xBF");

            if ($type === 'tickets') {
                fputcsv($out, ['Kode Tiket', 'Status', 'Instansi', 'Kota', 'Tujuan', 'Tarif Resmi', 'Diminta', 'Selisih Pungli', 'Tanggal']);
                PungliTicket::latest()->get()->each(function (PungliTicket $t) use ($out) {
                    fputcsv($out, [
                        $t->ticket_code,
                        $t->status_label,
                        $t->office_name,
                        $t->city,
                        $t->agency_label,
                        $t->official_fee,
                        $t->amount_asked,
                        $t->pungli_delta,
                        $t->created_at?->format('Y-m-d H:i'),
                    ]);
                });
            } elseif ($type === 'offices') {
                fputcsv($out, ['Nama Instansi', 'Kota', 'Kategori', 'Skor Bersih (%)', 'Level Radar', 'Jumlah Laporan', 'Status Aktif', 'Catatan']);
                PublicOffice::orderBy('city')->orderBy('name')->get()->each(function (PublicOffice $o) use ($out) {
                    fputcsv($out, [
                        $o->name,
                        $o->city,
                        $o->category_label,
                        $o->clean_rate,
                        $o->radar_level,
                        $o->reports_count,
                        $o->is_active ? 'Aktif' : 'Nonaktif',
                        $o->pungli_note,
                    ]);
                });
            } else {
                fputcsv($out, ['Waktu', 'Aktor', 'Role', 'Aksi', 'Target', 'Ringkasan', 'Alasan', 'IP']);
                AdminAuditLog::latest()->get()->each(function (AdminAuditLog $l) use ($out) {
                    fputcsv($out, [
                        $l->created_at?->format('Y-m-d H:i:s'),
                        $l->actor_name,
                        $l->actor_role,
                        $l->action_label,
                        $l->target_label,
                        $l->summary,
                        $l->reason,
                        $l->ip_address,
                    ]);
                });
            }

            fclose($out);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }
}
