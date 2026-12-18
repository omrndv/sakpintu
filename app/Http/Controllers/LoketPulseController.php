<?php

namespace App\Http\Controllers;

use App\Models\LoketPulse;
use App\Models\PublicOffice;
use App\Services\LoketTelemetryService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class LoketPulseController extends Controller
{
    public function __construct(
        private readonly LoketTelemetryService $telemetry
    ) {}

    /**
     * List active city-level reroute alerts & live telemetry snapshots.
     */
    public function index(Request $request): JsonResponse
    {
        $city = trim((string) $request->query('city', 'Semarang'));

        return response()->json([
            'city' => $city,
            'alerts' => $this->telemetry->cityAlerts($city),
        ]);
    }

    /**
     * Store a 1-tap citizen field pulse ("Lancar", "Blanko Habis", "Antre Padat", "Server Eror", "Ada Calo")
     * with automatic Haversine GPS geofence verification (<= 500m) and 3-hour auto-decay TTL.
     */
    public function store(Request $request): JsonResponse
    {
        if (\App\Models\SystemSetting::getValue('enable_loket_pulse', '1') !== '1') {
            return response()->json([
                'message' => 'Fitur Denyut Loket Live sedang dinonaktifkan sementara oleh Administrator.',
            ], 503);
        }

        $validated = $request->validate([
            'public_office_id' => ['required', 'integer', 'exists:public_offices,id'],
            'pulse_type' => ['required', 'string', 'in:'.implode(',', LoketPulse::ALLOWED_TYPES)],
            'wait_minutes' => ['nullable', 'integer', 'min:1', 'max:240'],
            'note' => ['nullable', 'string', 'max:200'],
            'lat' => ['nullable', 'numeric', 'between:-90,90'],
            'lng' => ['nullable', 'numeric', 'between:-180,180'],
        ]);

        $office = PublicOffice::findOrFail($validated['public_office_id']);

        $distanceMeters = null;
        $gpsVerified = false;
        if (isset($validated['lat'], $validated['lng'])) {
            $distanceMeters = $this->telemetry->haversineMeters(
                (float) $validated['lat'],
                (float) $validated['lng'],
                (float) $office->latitude,
                (float) $office->longitude
            );
            $gpsVerified = $distanceMeters <= 500;
        }

        $defaultWait = match ($validated['pulse_type']) {
            LoketPulse::TYPE_LANCAR => 12,
            LoketPulse::TYPE_PADAT => 60,
            LoketPulse::TYPE_BLANKO_HABIS => 65,
            LoketPulse::TYPE_SERVER_EROR => 60,
            LoketPulse::TYPE_ADA_CALO => 45,
        };

        LoketPulse::create([
            'public_office_id' => $office->id,
            'user_id' => auth()->id(),
            'pulse_type' => $validated['pulse_type'],
            'wait_minutes' => $validated['wait_minutes'] ?? $defaultWait,
            'note' => isset($validated['note']) ? trim($validated['note']) : null,
            'reporter_lat' => $validated['lat'] ?? null,
            'reporter_lng' => $validated['lng'] ?? null,
            'distance_meters' => $distanceMeters,
            'gps_verified' => $gpsVerified,
            'expires_at' => now()->addHours(3),
        ]);

        $cityOffices = PublicOffice::where('city', $office->city)->get();
        $summary = $this->telemetry->summarizeOffice($office, null, $cityOffices);

        return response()->json([
            'message' => 'Denyut lapangan berhasil dicatat dan langsung memperbarui radar loket.',
            'office_id' => $office->id,
            'gps_verified' => $gpsVerified,
            'distance_meters' => $distanceMeters,
            'telemetry' => $summary,
            'alerts' => $this->telemetry->cityAlerts($office->city),
        ], 201);
    }
}
