<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(): View|RedirectResponse
    {
        if (auth()->check()) {
            $user = auth()->user();

            return redirect()->to($user->isStaff() ? route('admin.portal') : route('portal.warga'));
        }

        return view('pages.auth-login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (Auth::attempt($credentials, true)) {
            $request->session()->regenerate();
            $user = auth()->user();

            $defaultRoute = $user->isStaff() ? route('admin.portal') : route('portal.warga');

            return redirect()->intended($defaultRoute)
                ->with('auth_success', "Selamat datang kembali, {$user->name} ({$user->role_label})!");
        }

        return back()->withErrors([
            'email' => 'Email atau kata sandi tidak cocok.',
        ])->onlyInput('email');
    }

    public function register(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:80'],
            'email' => ['required', 'email', 'max:120', 'unique:users,email'],
            'password' => ['required', 'string', 'min:6'],
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => 'citizen',
        ]);

        Auth::login($user, true);
        $request->session()->regenerate();

        return redirect()->intended(route('portal.warga'))
            ->with('auth_success', 'Akun warga berhasil dibuat! Navigasi real-time & tracking laporan kini aktif.');
    }

    /**
     * 1-Click Demo Login supporting all 5 roles: citizen, cs, polisi, pemda, super_admin.
     */
    public function demoLogin(Request $request): RedirectResponse
    {
        $demoAllowed = app()->isLocal() || config('app.debug') || filter_var(env('SAKPINTU_DEMO_LOGIN', false), FILTER_VALIDATE_BOOLEAN);
        abort_unless($demoAllowed, 403, 'Login demo dinonaktifkan pada lingkungan produksi.');

        $roleKey = $request->input('role', 'citizen');

        $profiles = [
            'citizen' => [
                'email' => 'warga@sakpintu.id',
                'name' => 'Budi Santoso',
                'role' => 'citizen',
                'agency_type' => null,
                'agency_name' => null,
            ],
            'cs' => [
                'email' => 'cs@sakpintu.id',
                'name' => 'Rina Pratiwi (CS)',
                'role' => 'cs',
                'agency_type' => null,
                'agency_name' => 'Tim CS & Verifikasi SAKPINTU',
            ],
            'polisi' => [
                'email' => 'polisi@sakpintu.id',
                'name' => 'AKP Hendra (Propam)',
                'role' => 'agency',
                'agency_type' => 'polisi',
                'agency_name' => 'Kepolisian / Propam',
            ],
            'pemda' => [
                'email' => 'pemda@sakpintu.id',
                'name' => 'Dina Lestari (Inspektorat)',
                'role' => 'agency',
                'agency_type' => 'pemda',
                'agency_name' => 'Pemda / Disdukcapil',
            ],
            'super_admin' => [
                'email' => 'admin@sakpintu.id',
                'name' => 'Super Admin SAKPINTU',
                'role' => 'super_admin',
                'agency_type' => null,
                'agency_name' => 'Administrator Sistem',
            ],
        ];

        $profile = $profiles[$roleKey] ?? $profiles['citizen'];

        $user = User::firstOrCreate(
            ['email' => $profile['email']],
            [
                'name' => $profile['name'],
                'password' => Hash::make('password'),
                'role' => $profile['role'],
                'agency_type' => $profile['agency_type'],
                'agency_name' => $profile['agency_name'],
            ]
        );

        Auth::login($user, true);
        $request->session()->regenerate();

        $defaultRedirect = $user->isStaff() ? route('admin.portal') : route('portal.warga');
        $target = $this->sanitizeLocalRedirect($request->input('redirect'), $defaultRedirect);

        return redirect()->to($target)
            ->with('auth_success', "Masuk sebagai {$user->name} ({$user->role_label}).");
    }

    /**
     * Prevent open redirect by allowing only relative paths or URLs matching the app host.
     */
    private function sanitizeLocalRedirect(?string $candidate, string $fallback): string
    {
        $candidate = trim((string) $candidate);
        if ($candidate === '') {
            return $fallback;
        }

        if (str_starts_with($candidate, '/') && ! str_starts_with($candidate, '//')) {
            return $candidate;
        }

        $parsedTarget = parse_url($candidate);
        $parsedApp = parse_url(url('/'));
        if (
            is_array($parsedTarget)
            && ! empty($parsedTarget['host'])
            && isset($parsedApp['host'])
            && strcasecmp($parsedTarget['host'], $parsedApp['host']) === 0
        ) {
            return $candidate;
        }

        return $fallback;
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
}
