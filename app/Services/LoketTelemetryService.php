<?php

namespace App\Services;

use App\Models\LoketPulse;
use App\Models\PublicOffice;
use Illuminate\Support\Collection;

class LoketTelemetryService
{
    /**
     * Build live telemetry payload for a single PublicOffice using active (non-expired) pulses.
     *
     * @param  Collection<int, LoketPulse>|null  $preloadedPulses
     * @param  Collection<int, PublicOffice>|null  $cityOffices
     * @return array<string, mixed>
     */
    public function summarizeOffice(PublicOffice $office, ?Collection $preloadedPulses = null, ?Collection $cityOffices = null): array
    {
        $pulses = $preloadedPulses ?? LoketPulse::active()
            ->where('public_office_id', $office->id)
            ->latest('created_at')
            ->get();

        $counts = [
            LoketPulse::TYPE_LANCAR => 0,
            LoketPulse::TYPE_PADAT => 0,
            LoketPulse::TYPE_BLANKO_HABIS => 0,
            LoketPulse::TYPE_SERVER_EROR => 0,
            LoketPulse::TYPE_ADA_CALO => 0,
        ];

        $gpsVerifiedCount = 0;
        $waitSamples = [];

        foreach ($pulses as $pulse) {
            if (isset($counts[$pulse->pulse_type])) {
                $counts[$pulse->pulse_type]++;
            }
            if ($pulse->gps_verified) {
                $gpsVerifiedCount++;
            }
            if ($pulse->wait_minutes !== null && $pulse->wait_minutes > 0) {
                $waitSamples[] = (int) $pulse->wait_minutes;
            }
        }

        $totalReports = $pulses->count();
        $latestPulse = $pulses->first();

        // Priority status resolution: critical operational alerts win when reported recently
        $status = 'lancar';
        if ($counts[LoketPulse::TYPE_BLANKO_HABIS] >= 1 && $counts[LoketPulse::TYPE_BLANKO_HABIS] >= $counts[LoketPulse::TYPE_LANCAR]) {
            $status = LoketPulse::TYPE_BLANKO_HABIS;
        } elseif ($counts[LoketPulse::TYPE_SERVER_EROR] >= 1 && $counts[LoketPulse::TYPE_SERVER_EROR] >= $counts[LoketPulse::TYPE_LANCAR]) {
            $status = LoketPulse::TYPE_SERVER_EROR;
        } elseif ($counts[LoketPulse::TYPE_ADA_CALO] >= 1 && $counts[LoketPulse::TYPE_ADA_CALO] >= $counts[LoketPulse::TYPE_LANCAR]) {
            $status = LoketPulse::TYPE_ADA_CALO;
        } elseif ($counts[LoketPulse::TYPE_PADAT] > $counts[LoketPulse::TYPE_LANCAR]) {
            $status = LoketPulse::TYPE_PADAT;
        } elseif ($totalReports === 0) {
            $status = $office->clean_rate >= 85 ? LoketPulse::TYPE_LANCAR : LoketPulse::TYPE_PADAT;
        }

        $estimatedWait = ! empty($waitSamples)
            ? (int) round(array_sum($waitSamples) / count($waitSamples))
            : match ($status) {
                LoketPulse::TYPE_LANCAR => 14,
                LoketPulse::TYPE_PADAT => 48,
                LoketPulse::TYPE_BLANKO_HABIS => 65,
                LoketPulse::TYPE_SERVER_EROR => 60,
                LoketPulse::TYPE_ADA_CALO => 40,
            };

        $blankoStatus = match ($status) {
            LoketPulse::TYPE_BLANKO_HABIS => 'Habis',
            LoketPulse::TYPE_SERVER_EROR => 'Gangguan Server',
            LoketPulse::TYPE_PADAT => 'Terbatas',
            LoketPulse::TYPE_ADA_CALO => 'Waspada Calo',
            default => 'Tersedia',
        };

        $statusLabel = match ($status) {
            LoketPulse::TYPE_BLANKO_HABIS => 'Blanko Habis',
            LoketPulse::TYPE_SERVER_EROR => 'Server Gangguan',
            LoketPulse::TYPE_PADAT => 'Antre Padat',
            LoketPulse::TYPE_ADA_CALO => 'Waspada Calo',
            default => 'Lancar',
        };

        $tone = match ($status) {
            LoketPulse::TYPE_BLANKO_HABIS, LoketPulse::TYPE_SERVER_EROR => 'critical',
            LoketPulse::TYPE_PADAT, LoketPulse::TYPE_ADA_CALO => 'warning',
            default => 'healthy',
        };

        $needsReroute = in_array($status, [LoketPulse::TYPE_BLANKO_HABIS, LoketPulse::TYPE_SERVER_EROR], true);
        $alternative = null;

        if ($needsReroute && $cityOffices !== null) {
            $altOffice = $this->findHealthyAlternative($office, $cityOffices);
            if ($altOffice !== null) {
                $alternative = [
                    'id' => $altOffice->id,
                    'name' => $altOffice->name,
                    'address' => $altOffice->address,
                    'lat' => (float) $altOffice->latitude,
                    'lng' => (float) $altOffice->longitude,
                    'estimated_wait_minutes' => 12,
                ];
            }
        }

        return [
            'status' => $status,
            'status_label' => $statusLabel,
            'tone' => $tone,
            'blanko_status' => $blankoStatus,
            'estimated_wait_minutes' => $estimatedWait,
            'active_reports' => $totalReports,
            'gps_verified_reports' => $gpsVerifiedCount,
            'counts' => $counts,
            'last_updated' => $latestPulse?->created_at?->diffForHumans() ?? 'Pantauan standar',
            'needs_reroute' => $needsReroute,
            'alternative' => $alternative,
            'golden_hours' => $this->goldenHoursForOffice($office),
        ];
    }

    /**
     * Build city-level active reroute alerts (for /peta, /diagnosa, and /admin).
     *
     * @return array<int, array<string, mixed>>
     */
    public function cityAlerts(?string $city = null): array
    {
        $query = PublicOffice::query();
        if ($city !== null && $city !== '' && $city !== 'Semua') {
            $query->where('city', $city);
        }

        $offices = $query->get();
        if ($offices->isEmpty()) {
            return [];
        }

        $pulsesByOffice = LoketPulse::active()
            ->whereIn('public_office_id', $offices->pluck('id'))
            ->latest('created_at')
            ->get()
            ->groupBy('public_office_id');

        $alerts = [];
        foreach ($offices as $office) {
            $sameCityOffices = $offices->where('city', $office->city);
            $summary = $this->summarizeOffice($office, $pulsesByOffice->get($office->id, collect()), $sameCityOffices);
            if ($summary['needs_reroute'] || $summary['status'] === LoketPulse::TYPE_ADA_CALO) {
                $alerts[] = [
                    'office_id' => $office->id,
                    'office_name' => $office->name,
                    'office_type' => $office->type,
                    'city' => $office->city,
                    'status' => $summary['status'],
                    'status_label' => $summary['status_label'],
                    'blanko_status' => $summary['blanko_status'],
                    'active_reports' => $summary['active_reports'],
                    'gps_verified_reports' => $summary['gps_verified_reports'],
                    'last_updated' => $summary['last_updated'],
                    'alternative' => $summary['alternative'],
                ];
            }
        }

        return $alerts;
    }

    public function haversineMeters(float $lat1, float $lng1, float $lat2, float $lng2): int
    {
        $earthRadius = 6371000.0;
        $dLat = deg2rad($lat2 - $lat1);
        $dLng = deg2rad($lng2 - $lng1);
        $a = sin($dLat / 2) * sin($dLat / 2)
            + cos(deg2rad($lat1)) * cos(deg2rad($lat2))
            * sin($dLng / 2) * sin($dLng / 2);

        return (int) round($earthRadius * 2 * atan2(sqrt($a), sqrt(1 - $a)));
    }

    /**
     * @param  Collection<int, PublicOffice>  $cityOffices
     */
    private function findHealthyAlternative(PublicOffice $source, Collection $cityOffices): ?PublicOffice
    {
        $candidates = $cityOffices
            ->filter(fn (PublicOffice $o) => $o->id !== $source->id)
            ->sortByDesc(function (PublicOffice $o) use ($source) {
                $bonus = 0;
                if ($o->type === 'mpp') {
                    $bonus += 50;
                }
                if ($o->type === $source->type) {
                    $bonus += 25;
                }

                return $bonus + $o->clean_rate;
            });

        return $candidates->first();
    }

    /**
     * Deterministic hourly load profile (08:00–15:00) for "Waktu Emas Berangkat".
     *
     * @return array<int, array{hour: string, load: int, level: string}>
     */
    private function goldenHoursForOffice(PublicOffice $office): array
    {
        $base = $office->type === 'mpp'
            ? [55, 72, 64, 48, 22, 18, 30]
            : [82, 94, 78, 58, 28, 24, 42];

        $hours = ['08', '09', '10', '11', '13', '14', '15'];
        $result = [];

        foreach ($hours as $idx => $h) {
            $load = $base[$idx];
            $level = $load <= 35 ? 'best' : ($load <= 65 ? 'moderate' : 'busy');
            $result[] = [
                'hour' => $h,
                'load' => $load,
                'level' => $level,
            ];
        }

        return $result;
    }
}
