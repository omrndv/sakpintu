<?php

namespace App\Http\Controllers;

use App\Models\CivicService;
use App\Models\FamilyCarePacket;
use App\Models\PublicOffice;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class FamilyCareController extends Controller
{
    /**
     * Create a no-login "Paket Siap Loket" for parents/elderly and return the shareable link.
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'recipient_name' => ['nullable', 'string', 'max:100'],
            'creator_name' => ['nullable', 'string', 'max:100'],
            'service_slug' => ['nullable', 'string', 'max:120', 'exists:civic_services,slug'],
            'service_title' => ['nullable', 'string', 'max:160'],
            'office_id' => ['nullable', 'integer', 'exists:public_offices,id'],
            'city' => ['nullable', 'string', 'max:60'],
            'language' => ['required', 'string', 'in:'.implode(',', FamilyCarePacket::ALLOWED_LANGUAGES)],
            'family_phone' => ['nullable', 'string', 'regex:/^[0-9+]{8,16}$/'],
            'notes' => ['nullable', 'string', 'max:300'],
        ]);

        $service = isset($validated['service_slug'])
            ? CivicService::where('slug', $validated['service_slug'])->first()
            : null;

        $office = isset($validated['office_id'])
            ? PublicOffice::find($validated['office_id'])
            : (PublicOffice::where('city', $validated['city'] ?? 'Semarang')->where('type', 'mpp')->first()
                ?? PublicOffice::where('type', 'mpp')->first());

        $serviceTitle = $service?->short_name ?: trim((string) ($validated['service_title'] ?? ''));
        if ($serviceTitle === '') {
            return response()->json([
                'message' => 'Pilih layanan atau isi nama layanan yang akan diurus.',
                'errors' => ['service_title' => ['Layanan wajib diisi.']],
            ], 422);
        }

        $checklist = $service
            ? collect($service->requirements ?? [])->pluck('label')->filter()->take(6)->values()->all()
            : [];

        $creator = auth()->user()?->name ?: trim((string) ($validated['creator_name'] ?? 'Keluarga'));

        $packet = FamilyCarePacket::create([
            'token' => Str::lower(Str::random(24)),
            'user_id' => auth()->id(),
            'creator_name' => $creator !== '' ? $creator : 'Keluarga',
            'recipient_name' => trim((string) ($validated['recipient_name'] ?? '')) ?: 'Bapak / Ibu',
            'service_title' => $serviceTitle,
            'office_name' => $office?->name ?? 'Mal Pelayanan Publik terdekat',
            'office_address' => $office?->address,
            'office_lat' => $office?->latitude,
            'office_lng' => $office?->longitude,
            'fee_label' => $service?->formatted_fee ?? 'Sesuai tarif resmi',
            'legal_basis' => $service?->legal_basis,
            'language' => $validated['language'],
            'checklist_items' => $checklist,
            'family_phone' => $validated['family_phone'] ?? null,
            'notes' => isset($validated['notes']) ? trim($validated['notes']) : null,
        ]);

        $url = route('family.show', ['token' => $packet->token]);

        return response()->json([
            'message' => 'Paket siap loket berhasil dibuat.',
            'token' => $packet->token,
            'url' => $url,
            'whatsapp_url' => 'https://wa.me/?text='.rawurlencode(
                "Halo {$packet->recipient_name}, ini panduan SAKPINTU untuk mengurus {$packet->service_title}. Buka tautan ini, lalu tekan tombol suara: {$url}"
            ),
        ], 201);
    }

    /**
     * Public (no-login) elderly-friendly high-contrast guide.
     */
    public function show(string $token): View
    {
        $packet = FamilyCarePacket::where('token', $token)->firstOrFail();

        return view('pages.paket-keluarga', [
            'packet' => $packet,
            'scripts' => $packet->regionalScripts(),
        ]);
    }

    /**
     * Parent taps "Kabari Anak Saya": records the status so the family can see it.
     */
    public function ping(Request $request, string $token): JsonResponse
    {
        $packet = FamilyCarePacket::where('token', $token)->firstOrFail();

        $validated = $request->validate([
            'status' => ['required', 'string', 'in:sudah_tiba,butuh_bantuan'],
        ]);

        $packet->update([
            'last_ping_status' => $validated['status'],
            'last_ping_at' => now(),
        ]);

        $label = $validated['status'] === 'sudah_tiba' ? 'sudah tiba di lokasi' : 'membutuhkan bantuan di loket';
        $message = "SAKPINTU: {$packet->recipient_name} {$label} ({$packet->office_name}).";

        return response()->json([
            'message' => 'Kabar sudah dicatat.',
            'whatsapp_url' => $packet->family_phone
                ? 'https://wa.me/'.ltrim($packet->family_phone, '+').'?text='.rawurlencode($message)
                : 'https://wa.me/?text='.rawurlencode($message),
        ]);
    }
}
