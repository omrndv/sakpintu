<?php

namespace App\Http\Middleware;

use App\Models\SystemSetting;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckMaintenanceMode
{
    public function handle(Request $request, Closure $next): Response
    {
        if (
            $request->is('admin*')
            || $request->is('masuk*')
            || $request->is('keluar')
            || $request->is('up')
        ) {
            return $next($request);
        }

        $user = $request->user();
        if ($user && $user->isSuperAdmin()) {
            return $next($request);
        }

        if (SystemSetting::getValue('maintenance_mode', '0') === '1') {
            abort(503, 'SAKPINTU sedang dalam pemeliharaan terjadwal.');
        }

        return $next($request);
    }
}
