<?php

namespace App\Http\Controllers;

use App\Models\CivicService;
use App\Models\PublicOffice;
use App\Models\PungliTicket;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class CitizenPortalController extends Controller
{
    public function index(Request $request): View
    {
        $services = CivicService::orderBy('priority_order')->get();
        $offices = PublicOffice::orderBy('city')->orderBy('name')->get();
        $lookupCode = strtoupper(trim((string) $request->query('kode', '')));
        $selectedOfficeId = $request->query('office_id');

        $tickets = collect();
        if (auth()->check()) {
            $tickets = PungliTicket::with(['service', 'office', 'csHandler', 'agencyHandler'])
                ->where('user_id', auth()->id())
                ->latest()
                ->get();
        }

        $lookedUpTicket = null;
        if ($lookupCode !== '') {
            $lookedUpTicket = PungliTicket::with(['service', 'office', 'csHandler', 'agencyHandler'])
                ->where('ticket_code', $lookupCode)
                ->first();
        }

        return view('pages.portal-warga', [
            'services' => $services,
            'offices' => $offices,
            'tickets' => $tickets,
            'lookupCode' => $lookupCode,
            'lookedUpTicket' => $lookedUpTicket,
            'selectedOfficeId' => $selectedOfficeId,
        ]);
    }

    public function storeTicket(Request $request): RedirectResponse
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
            // Store ticket evidence on private local disk — never expose citizen documents publicly
            $evidencePath = $request->file('evidence')->store('ticket-evidence', 'local');
        }

        $code = 'SKP-'.now()->format('Y').'-'.strtoupper(Str::random(4));
        while (PungliTicket::where('ticket_code', $code)->exists()) {
            $code = 'SKP-'.now()->format('Y').'-'.strtoupper(Str::random(4));
        }

        // Security / Anti-Spam: DO NOT lower PublicOffice clean_rate before CS verifies the ticket!
        $ticket = PungliTicket::create([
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

        return redirect()
            ->route('portal.warga', ['kode' => $ticket->ticket_code])
            ->with('ticket_success', "Tiket {$ticket->ticket_code} berhasil dikirim! Skor Radar Peta akan diperbarui otomatis setelah diverifikasi CS.");
    }

    /**
     * Serve private ticket evidence only to the ticket owner, CS/Super Admin, or the assigned agency.
     */
    public function showEvidence(PungliTicket $ticket): StreamedResponse
    {
        $user = auth()->user();
        abort_unless($user, 403, 'Masuk terlebih dahulu untuk melihat lampiran bukti.');

        $canView = ($ticket->user_id !== null && $ticket->user_id === $user->id)
            || $user->isCs()
            || $user->isSuperAdmin()
            || ($user->isAgency() && $ticket->target_agency_type === $user->agency_type);

        abort_unless($canView, 403, 'Anda tidak berwenang mengakses lampiran tiket ini.');
        abort_unless($ticket->evidence_path, 404);

        if (Storage::disk('local')->exists($ticket->evidence_path)) {
            return Storage::disk('local')->response($ticket->evidence_path);
        }

        if (Storage::disk('public')->exists($ticket->evidence_path)) {
            return Storage::disk('public')->response($ticket->evidence_path);
        }

        abort(404);
    }
}
