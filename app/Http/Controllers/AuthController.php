<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    public function showLogin(): Response|RedirectResponse
    {
        if (Auth::check() && ! session()->has('errors')) {
            $user = Auth::user();

            return redirect()->to($user->isStaff() ? route('admin.portal') : route('portal.warga'));
        }

        return response()
            ->view('pages.auth-login', [
                'googleOAuthConfigured' => $this->isGoogleOAuthConfigured(),
            ])
            ->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0');
    }

    public function showRegister(): Response|RedirectResponse
    {
        if (Auth::check() && ! session()->has('errors')) {
            $user = Auth::user();

            return redirect()->to($user->isStaff() ? route('admin.portal') : route('portal.warga'));
        }

        return response()
            ->view('pages.auth-register', [
                'googleOAuthConfigured' => $this->isGoogleOAuthConfigured(),
            ])
            ->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0');
    }

    public function login(Request $request): RedirectResponse
    {
        $request->merge([
            'email' => strtolower(trim((string) $request->input('email'))),
        ]);

        $credentials = $request->validate([
            'email' => ['required', 'email', 'max:120'],
            'password' => ['required', 'string'],
        ], [
            'email.required' => 'Alamat email wajib diisi.',
            'email.email' => 'Format alamat email tidak valid.',
            'password.required' => 'Kata sandi wajib diisi.',
        ]);

        // Clear any pre-existing session so a login attempt can never fall back to another account
        if (Auth::check()) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
        }

        $existingUser = User::where('email', $credentials['email'])->first();

        if ($existingUser) {
            if (Auth::attempt([
                'email' => $credentials['email'],
                'password' => $credentials['password'],
            ], true)) {
                $request->session()->forget('sakpintu_chat_token');
                $request->session()->regenerate();
                $user = Auth::user();

                $defaultRoute = $user->isStaff() ? route('admin.portal') : route('portal.warga');

                return redirect()->intended($defaultRoute)
                    ->with('auth_success', "Selamat datang kembali, {$user->name} ({$user->role_label})!");
            }

            return redirect()->route('login')
                ->withErrors(['password' => 'Kata sandi tidak sesuai.'])
                ->onlyInput('email', 'auth_mode');
        }

        // Auto-register new citizen account in SQLite when email is not yet registered
        $user = User::create([
            'name' => $this->formatNameFromEmail($credentials['email']),
            'email' => $credentials['email'],
            'password' => Hash::make($credentials['password']),
            'role' => 'warga',
        ]);

        Auth::login($user, true);
        $request->session()->forget('sakpintu_chat_token');
        $request->session()->regenerate();

        return redirect()->to(route('portal.warga'))
            ->with('auth_success', "Selamat datang, {$user->name}! Akun warga Anda berhasil dibuat otomatis.");
    }

    private function formatNameFromEmail(string $email): string
    {
        $localPart = Str::before($email, '@');
        $normalized = preg_replace('/[._\-+]+/', ' ', $localPart) ?? $localPart;
        $normalized = trim(preg_replace('/\s+/', ' ', $normalized) ?? $normalized);

        return $normalized !== '' ? Str::title($normalized) : 'Warga SAKPINTU';
    }

    public function register(Request $request): RedirectResponse
    {
        $request->merge([
            'name' => trim((string) $request->input('name')),
            'email' => strtolower(trim((string) $request->input('email'))),
        ]);

        $validated = $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:80'],
            'email' => ['required', 'email', 'max:120', 'unique:users,email'],
            'password' => ['required', 'string', 'min:6'],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'email.required' => 'Alamat email wajib diisi.',
            'email.email' => 'Format alamat email tidak valid.',
            'email.unique' => 'Email tersebut sudah terdaftar. Silakan masuk atau gunakan email lain.',
            'password.required' => 'Kata sandi wajib diisi.',
            'password.min' => 'Kata sandi minimal 6 karakter.',
        ]);

        if (Auth::check()) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
        }

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => 'warga',
        ]);

        Auth::login($user, true);
        $request->session()->forget('sakpintu_chat_token');
        $request->session()->regenerate();

        return redirect()->to(route('portal.warga'))
            ->with('auth_success', "Selamat datang, {$user->name}! Akun warga berhasil dibuat dan siap digunakan.");
    }

    /**
     * Redirect to Google OAuth when Socialite + credentials are configured,
     * or gracefully fall back to the built-in local Google OAuth modal.
     */
    public function redirectToGoogle(): RedirectResponse
    {
        if ($this->isGoogleOAuthConfigured()) {
            $socialiteClass = \Laravel\Socialite\Facades\Socialite::class;

            return $socialiteClass::driver('google')->redirect();
        }

        return redirect()->route('login', ['google_modal' => 1]);
    }

    /**
     * Handle Google OAuth callback when Socialite is installed & configured.
     */
    public function handleGoogleCallback(Request $request): RedirectResponse
    {
        if (! $this->isGoogleOAuthConfigured()) {
            return redirect()->route('login', ['google_modal' => 1]);
        }

        try {
            $socialiteClass = \Laravel\Socialite\Facades\Socialite::class;
            $googleUser = $socialiteClass::driver('google')->user();
            $email = strtolower(trim((string) $googleUser->getEmail()));
            $name = trim((string) ($googleUser->getName() ?: Str::before($email, '@')));

            if ($email === '') {
                return redirect()->route('login')->withErrors([
                    'email' => 'Akun Google tidak menyertakan alamat email.',
                ]);
            }

            return $this->loginOrCreateGoogleUser($request, $name, $email);
        } catch (\Throwable) {
            return redirect()->route('login')->withErrors([
                'email' => 'Gagal menghubungkan akun Google. Silakan coba lagi.',
            ]);
        }
    }

    /**
     * Local Google OAuth simulation for environments without Socialite or GOOGLE_CLIENT_ID.
     */
    public function googleDemoLogin(Request $request): RedirectResponse
    {
        $request->merge([
            'google_name' => trim((string) $request->input('google_name')),
            'google_email' => strtolower(trim((string) $request->input('google_email'))),
        ]);

        $validated = $request->validate([
            'google_name' => ['required', 'string', 'min:2', 'max:80'],
            'google_email' => ['required', 'email', 'max:120'],
        ], [
            'google_name.required' => 'Nama lengkap wajib diisi.',
            'google_email.required' => 'Email Google wajib diisi.',
            'google_email.email' => 'Format email Google tidak valid.',
        ]);

        return $this->loginOrCreateGoogleUser(
            $request,
            $validated['google_name'],
            $validated['google_email'],
            $request->input('redirect')
        );
    }

    private function loginOrCreateGoogleUser(
        Request $request,
        string $name,
        string $email,
        ?string $redirectCandidate = null
    ): RedirectResponse {
        if (Auth::check()) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
        }

        $existing = User::where('email', $email)->first();

        if ($existing && $existing->isStaff()) {
            $user = $existing;
        } else {
            $user = User::updateOrCreate(
                ['email' => $email],
                [
                    'name' => $name,
                    'role' => 'warga',
                    'password' => $existing?->password ?: Hash::make(Str::random(32)),
                    'email_verified_at' => now(),
                ]
            );
        }

        Auth::login($user, true);
        $request->session()->forget('sakpintu_chat_token');
        $request->session()->regenerate();

        $defaultRedirect = $user->isStaff() ? route('admin.portal') : route('portal.warga');
        $target = $this->sanitizeLocalRedirect($redirectCandidate, $defaultRedirect);

        return redirect()->to($target)
            ->with('auth_success', "Berhasil masuk dengan Google sebagai {$user->name}!");
    }

    private function isGoogleOAuthConfigured(): bool
    {
        return class_exists(\Laravel\Socialite\Facades\Socialite::class)
            && filled(config('services.google.client_id'))
            && filled(config('services.google.client_secret'));
    }

    /**
     * 1-Click Demo Login for agency/judge testing roles: cs, polisi, pemda, super_admin (and citizen fallback).
     */
    public function demoLogin(Request $request): RedirectResponse
    {
        $demoAllowed = app()->isLocal() || config('app.debug') || filter_var(env('SAKPINTU_DEMO_LOGIN', false), FILTER_VALIDATE_BOOLEAN);
        abort_unless($demoAllowed, 403, 'Login demo dinonaktifkan pada lingkungan produksi.');

        if (Auth::check()) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
        }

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
        $request->session()->forget('sakpintu_chat_token');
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
        $request->session()->forget('sakpintu_chat_token');
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
}
