<?php

namespace App\Http\Controllers;

use App\Models\CivicService;
use App\Models\PublicOffice;
use App\Models\PungliTicket;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\StreamedResponse;

class CitizenPortalController extends Controller
{
    public function index(Request $request): View|RedirectResponse
    {
        $tab = (string) $request->query('tab', '');
        $lookupCode = strtoupper(trim((string) $request->query('kode', '')));
        $selectedOfficeId = $request->query('office_id');

        if ($tab === 'tiket' || $lookupCode !== '') {
            return redirect()->route('portal.warga.tickets', array_filter([
                'kode' => $lookupCode !== '' ? $lookupCode : null,
            ]));
        }

        if ($tab === 'lapor' || filled($selectedOfficeId)) {
            return redirect()->route('portal.warga.create', array_filter([
                'office_id' => filled($selectedOfficeId) ? $selectedOfficeId : null,
            ]));
        }

        $offices = PublicOffice::orderBy('city')
            ->orderBy('name')
            ->get([
                'id',
                'name',
                'slug',
                'city',
                'type',
                'address',
                'latitude',
                'longitude',
                'clean_rate',
                'opening_hours',
                'photo_url',
                'photo_source',
                'is_active',
            ]);
        $tickets = PungliTicket::with(['service', 'office'])
            ->where('user_id', auth()->id())
            ->latest()
            ->get();

        $userCity = trim((string) ($request->cookie('sakpintu_user_city')
            ?: ($tickets->first()?->city ?? '')
            ?: 'Semarang'));

        $officeCards = $offices->map(function (PublicOffice $office) {
            $localReal = $office->resolveLocalRealPhotoPath();
            $fallbackPhoto = match ($office->type) {
                'dukcapil' => '/images/offices/dukcapil-thumb.webp',
                'satpas' => '/images/offices/satpas-thumb.webp',
                'imigrasi' => '/images/offices/imigrasi.jpg',
                'klinik_sim' => '/images/offices/klinik.jpg',
                'polsek' => '/images/offices/polsek.jpg',
                default => '/images/offices/mpp-thumb.webp',
            };

            return [
                'id' => $office->id,
                'name' => $office->name,
                'slug' => $office->slug,
                'city' => $office->city,
                'type' => $office->type,
                'type_label' => strtoupper((string) ($office->type ?: 'MPP')),
                'address' => $office->address ?: $office->city,
                'lat' => (float) $office->latitude,
                'lng' => (float) $office->longitude,
                'clean_rate' => (int) $office->clean_rate,
                'opening_hours' => $office->opening_hours ?: 'Senin–Jumat 08.00–15.00',
                'is_active' => (bool) ($office->is_active ?? true),
                'photo_url' => $office->photo_url ?: ($localReal ?: $fallbackPhoto),
                'is_real_photo' => ! empty($office->photo_url) || $localReal !== null,
                'maps_url' => route('portal.warga.maps', ['q' => $office->name, 'city' => $office->city]),
            ];
        })->values();

        $needleCity = mb_strtolower($userCity);
        $initialFeaturedOffice = $officeCards->first(fn (array $o) => $o['is_active'] && $o['type'] === 'mpp' && str_contains(mb_strtolower($o['city']), $needleCity))
            ?? $officeCards->first(fn (array $o) => $o['is_active'] && str_contains(mb_strtolower($o['city']), $needleCity))
            ?? $officeCards->first(fn (array $o) => $o['type'] === 'mpp' && str_contains(mb_strtolower($o['city']), 'semarang'))
            ?? $officeCards->firstWhere('type', 'mpp')
            ?? $officeCards->first();

        return view('pages.warga.overview', [
            'offices' => $offices,
            'officeCards' => $officeCards,
            'initialFeaturedOffice' => $initialFeaturedOffice,
            'userCity' => $userCity,
            'tickets' => $tickets,
        ]);
    }

    public function tickets(Request $request): View
    {
        $lookupCode = strtoupper(trim((string) $request->query('kode', '')));

        $tickets = PungliTicket::with(['service', 'office', 'csHandler', 'agencyHandler'])
            ->where('user_id', auth()->id())
            ->latest()
            ->get();

        $lookedUpTicket = null;
        if ($lookupCode !== '') {
            $lookedUpTicket = PungliTicket::with(['service', 'office', 'csHandler', 'agencyHandler'])
                ->where('ticket_code', $lookupCode)
                ->first();
        }

        return view('pages.warga.tickets', [
            'tickets' => $tickets,
            'lookupCode' => $lookupCode,
            'lookedUpTicket' => $lookedUpTicket,
        ]);
    }

    public function create(Request $request): View
    {
        $services = CivicService::orderBy('priority_order')->get();
        $serviceParam = $request->query('service');
        $selectedServiceId = null;

        if (filled($serviceParam)) {
            $matched = $services->first(fn ($s) => (string) $s->id === (string) $serviceParam || $s->slug === $serviceParam);
            $selectedServiceId = $matched?->id;
        }

        return view('pages.warga.create', [
            'services' => $services,
            'offices' => PublicOffice::orderBy('city')->orderBy('name')->get(),
            'selectedOfficeId' => $request->query('office_id'),
            'selectedServiceId' => $selectedServiceId,
        ]);
    }

    public function storeTicket(Request $request): RedirectResponse
    {
        $ticket = $this->createTicket($request);

        return redirect()
            ->route('portal.warga.tickets', ['kode' => $ticket->ticket_code])
            ->with('ticket_success', "Tiket {$ticket->ticket_code} berhasil dikirim! Skor Radar Peta akan diperbarui otomatis setelah diverifikasi CS.");
    }

    /**
     * Public anonymous ticket submission endpoint (POST /lapor, throttled).
     */
    public function storePublicTicket(Request $request): RedirectResponse
    {
        if (\App\Models\SystemSetting::getValue('allow_public_reports', '1') !== '1') {
            return back()->withErrors(['report' => 'Penerimaan laporan anonim publik sedang dinonaktifkan sementara oleh Administrator.']);
        }

        $ticket = $this->createTicket($request);

        return redirect()
            ->route('radar')
            ->with('ticket_success', "Laporan anonim dengan kode {$ticket->ticket_code} berhasil dikirim! Skor Radar Peta akan diperbarui setelah diverifikasi CS.")
            ->with('ticket_code', $ticket->ticket_code);
    }

    private function createTicket(Request $request): PungliTicket
    {
        $validated = $request->validate([
            'reporter_name' => ['required', 'string', 'max:100'],
            'reporter_contact' => ['nullable', 'string', 'max:100'],
            'civic_service_id' => ['required', 'exists:civic_services,id'],
            'public_office_id' => ['nullable', 'exists:public_offices,id'],
            'office_name' => ['nullable', 'string', 'max:150'],
            'city' => ['required', 'string', 'max:80'],
            'amount_asked' => ['required', 'integer', 'min:0', 'max:50000000'],
            'chronology' => ['required', 'string', 'min:10', 'max:1200'],
            'evidence' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp,pdf', 'max:5120'],
        ]);

        $service = CivicService::findOrFail($validated['civic_service_id']);
        $office = ! empty($validated['public_office_id'])
            ? PublicOffice::find($validated['public_office_id'])
            : null;

        $officeName = $office?->name ?: (($validated['office_name'] ?? null) ?: 'Loket '.$service->agency);
        $city = $office?->city ?: $validated['city'];
        $delta = max(0, (int) $validated['amount_asked'] - (int) $service->official_fee);

        $evidencePath = null;
        if ($request->hasFile('evidence')) {
            // Store ticket evidence on private local disk - never expose citizen documents publicly
            $evidencePath = $request->file('evidence')->store('ticket-evidence', 'local');
        }

        $code = 'SKP-'.now()->format('Y').'-'.strtoupper(Str::random(4));
        while (PungliTicket::where('ticket_code', $code)->exists()) {
            $code = 'SKP-'.now()->format('Y').'-'.strtoupper(Str::random(4));
        }

        // Security / Anti-Spam: DO NOT lower PublicOffice clean_rate before CS verifies the ticket!
        return PungliTicket::create([
            'ticket_code' => $code,
            'user_id' => auth()->id(),
            'reporter_name' => $validated['reporter_name'],
            'reporter_contact' => $validated['reporter_contact'] ?? null,
            'civic_service_id' => $service->id,
            'public_office_id' => $office?->id,
            'office_name' => $officeName,
            'city' => $city,
            'official_fee' => $service->official_fee,
            'amount_asked' => (int) $validated['amount_asked'],
            'pungli_delta' => $delta,
            'chronology' => $validated['chronology'],
            'evidence_path' => $evidencePath,
            'status' => 'submitted',
        ]);
    }

    /**
     * Serve private ticket evidence only to the ticket owner, CS/Super Admin, or the assigned agency.
     */
    public function showEvidence(PungliTicket $ticket): StreamedResponse|BinaryFileResponse
    {
        $user = auth()->user();
        abort_unless($user, 403, 'Masuk terlebih dahulu untuk melihat lampiran bukti.');

        Gate::forUser($user)->authorize('viewEvidence', $ticket);

        $canView = ($ticket->user_id !== null && $ticket->user_id === $user->id)
            || $user->isCs()
            || $user->isSuperAdmin()
            || ($user->isAgency() && $ticket->target_agency_type === $user->agency_type);

        abort_unless($canView, 403, 'Anda tidak berwenang mengakses lampiran tiket ini.');
        abort_unless($ticket->evidence_path, 404);

        if (str_starts_with($ticket->evidence_path, 'demo-assets/') && ! str_contains($ticket->evidence_path, '..')) {
            $demoFile = public_path($ticket->evidence_path);
            if (is_file($demoFile)) {
                return response()->file($demoFile);
            }
        }

        if (Storage::disk('local')->exists($ticket->evidence_path)) {
            return Storage::disk('local')->response($ticket->evidence_path);
        }

        if (Storage::disk('public')->exists($ticket->evidence_path)) {
            return Storage::disk('public')->response($ticket->evidence_path);
        }

        abort(404);
    }
}
