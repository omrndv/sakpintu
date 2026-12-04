<?php

namespace App\Http\Controllers;

use App\Models\CivicService;
use App\Models\PublicOffice;
use App\Models\PungliTicket;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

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

        $officeName = $office?->name ?: ($validated['office_name'] ?: 'Loket '.$service->agency);
        $city = $office?->city ?: $validated['city'];
        $delta = max(0, (int) $validated['amount_asked'] - (int) $service->official_fee);

        $evidencePath = null;
        if ($request->hasFile('evidence')) {
            $evidencePath = $request->file('evidence')->store('ticket-evidence', 'public');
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
}
