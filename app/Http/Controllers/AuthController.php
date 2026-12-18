<?php

namespace App\Http\Controllers;

use App\Enums\UserRole;
use App\Models\User;
use App\Services\DemoDataResetService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;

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

        $remember = $request->boolean('remember');

        if (Auth::attempt([
            'email' => $credentials['email'],
            'password' => $credentials['password'],
        ], $remember)) {
            $request->session()->forget('sakpintu_chat_token');
            $request->session()->regenerate();
            $user = Auth::user();

            $defaultRoute = $user->isStaff() ? route('admin.portal') : route('portal.warga');

            return redirect()->intended($defaultRoute)
                ->with('auth_success', "Selamat datang kembali, {$user->name} ({$user->role_label})!");
        }

        // Generic error message so registered emails are never enumerated
        return redirect()->route('login')
            ->withErrors(['email' => 'Email atau kata sandi tidak sesuai.'])
            ->onlyInput('email', 'auth_mode');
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
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'email.required' => 'Alamat email wajib diisi.',
            'email.email' => 'Format alamat email tidak valid.',
            'email.unique' => 'Email tersebut sudah terdaftar. Silakan masuk atau gunakan email lain.',
            'password.required' => 'Kata sandi wajib diisi.',
            'password.min' => 'Kata sandi minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
        ]);

        if (Auth::check()) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
        }

        $user = new User([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
        ]);
        $user->forceFill([
            'role' => UserRole::Citizen->value,
        ])->save();

        Auth::login($user, false);
        $request->session()->forget('sakpintu_chat_token');
        $request->session()->regenerate();

        return redirect()->to(route('portal.warga'))
            ->with('auth_success', "Selamat datang, {$user->name}! Akun warga berhasil dibuat dan siap digunakan.");
    }

    /**
     * Redirect to Google OAuth when Socialite + credentials are configured,
     * or gracefully fall back to the built-in local Google OAuth modal (when demo_login is enabled).
     */
    public function redirectToGoogle(): RedirectResponse
    {
        if ($this->isGoogleOAuthConfigured()) {
            $socialiteClass = Socialite::class;

            return $socialiteClass::driver('google')->redirect();
        }

        abort_unless((bool) config('sakpintu.demo_login', false), 403, 'Login Google belum dikonfigurasi.');

        return redirect()->route('login', ['google_modal' => 1]);
    }

    /**
     * Handle Google OAuth callback when Socialite is installed & configured.
     */
    public function handleGoogleCallback(Request $request): RedirectResponse
    {
        if (! $this->isGoogleOAuthConfigured()) {
            abort_unless((bool) config('sakpintu.demo_login', false), 403, 'Login Google belum dikonfigurasi.');

            return redirect()->route('login', ['google_modal' => 1]);
        }

        try {
            $socialiteClass = Socialite::class;
            $googleUser = $socialiteClass::driver('google')->user();
            $email = strtolower(trim((string) $googleUser->getEmail()));
            $name = trim((string) ($googleUser->getName() ?: Str::before($email, '@')));

            if ($email === '') {
                return redirect()->route('login')->withErrors([
                    'email' => 'Akun Google tidak menyertakan alamat email.',
                ]);
            }

            return $this->loginOrCreateGoogleUser($request, $name, $email, null, true);
        } catch (\Throwable) {
            return redirect()->route('login')->withErrors([
                'email' => 'Gagal menghubungkan akun Google. Silakan coba lagi.',
            ]);
        }
    }

    /**
     * Local Google OAuth simulation for demo environments (strictly gated by config('sakpintu.demo_login')).
     * Staff accounts are NEVER allowed to sign in through this demo endpoint.
     */
    public function googleDemoLogin(Request $request): RedirectResponse
    {
        abort_unless((bool) config('sakpintu.demo_login', false), 403, 'Login demo dinonaktifkan.');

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

        $existing = User::where('email', $validated['google_email'])->first();
        if ($existing && $existing->isStaff()) {
            abort(403, 'Akun staff tidak diperbolehkan masuk melalui jalur demo Google.');
        }

        return $this->loginOrCreateGoogleUser(
            $request,
            $validated['google_name'],
            $validated['google_email'],
            $request->input('redirect'),
            false
        );
    }

    private function loginOrCreateGoogleUser(
        Request $request,
        string $name,
        string $email,
        ?string $redirectCandidate = null,
        bool $allowStaff = false
    ): RedirectResponse {
        if (Auth::check()) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
        }

        $existing = User::where('email', $email)->first();

        if ($existing && $existing->isStaff()) {
            abort_unless($allowStaff, 403, 'Akun staff tidak diperbolehkan masuk melalui jalur demo.');
            $user = $existing;
        } else {
            $user = $existing ?? new User(['email' => $email]);
            $user->forceFill([
                'name' => $name,
                'role' => UserRole::Citizen->value,
                'password' => $existing?->password ?: Hash::make(Str::random(32)),
                'email_verified_at' => now(),
            ])->save();
        }

        Auth::login($user, false);
        $request->session()->forget('sakpintu_chat_token');
        $request->session()->regenerate();

        $defaultRedirect = $user->isStaff() ? route('admin.portal') : route('portal.warga');
        $target = $this->sanitizeLocalRedirect($redirectCandidate, $defaultRedirect);

        return redirect()->to($target)
            ->with('auth_success', "Berhasil masuk dengan Google sebagai {$user->name}!");
    }

    private function isGoogleOAuthConfigured(): bool
    {
        return class_exists(Socialite::class)
            && filled(config('services.google.client_id'))
            && filled(config('services.google.client_secret'));
    }

    /**
     * 1-Click Demo Login - strictly gated by config('sakpintu.demo_login') and config('sakpintu.demo_staff_login').
     * Matches ONLY allowlisted demo account emails from config/sakpintu.php.
     */
    public function demoLogin(Request $request): RedirectResponse
    {
        abort_unless((bool) config('sakpintu.demo_login', false), 403, 'Login demo dinonaktifkan pada lingkungan produksi.');

        $roleKey = strtolower(trim((string) $request->input('role', UserRole::Citizen->value)));
        $allowlist = (array) config('sakpintu.demo_accounts', []);
        abort_unless(array_key_exists($roleKey, $allowlist), 403, 'Role demo tidak valid.');

        $isCitizenDemo = $roleKey === UserRole::Citizen->value;
        if (! $isCitizenDemo) {
            abort_unless(
                DemoDataResetService::isDemoStaffMode(),
                403,
                'Akun staff tidak diperbolehkan masuk melalui jalur demo.'
            );
        }

        $demoEmail = strtolower(trim((string) $allowlist[$roleKey]));

        if (Auth::check()) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
        }

        $user = User::where('email', $demoEmail)->first();
        if (! $user && $isCitizenDemo) {
            $user = new User([
                'name' => 'Budi Santoso',
                'email' => $demoEmail,
                'password' => Hash::make(Str::random(32)),
            ]);
            $user->forceFill([
                'role' => UserRole::Citizen->value,
                'agency_type' => null,
                'agency_name' => null,
                'email_verified_at' => now(),
            ])->save();
        }

        abort_unless($user !== null, 404, 'Akun demo belum diinisialisasi.');

        Auth::login($user, false);
        $request->session()->forget('sakpintu_chat_token');
        $request->session()->regenerate();

        $defaultRoute = $user->isStaff() ? route('admin.portal') : route('portal.warga');
        $target = $this->sanitizeLocalRedirect($request->input('redirect'), $defaultRoute);

        return redirect()->to($target)
            ->with('auth_success', "Masuk sebagai {$user->name} ({$user->role_label}).");
    }

    /**
     * Optional token-protected backup endpoint to trigger demo reset on shared hosting.
     * No public UI button should point here.
     */
    public function resetDemo(Request $request, DemoDataResetService $service): JsonResponse
    {
        abort_unless(DemoDataResetService::isDemoStaffMode(), 403, 'Mode demo penjurian tidak aktif.');

        $configuredToken = (string) config('sakpintu.demo_reset_token', '');
        $providedToken = (string) ($request->header('X-Demo-Reset-Token') ?: $request->input('token', ''));

        abort_unless(
            $configuredToken !== '' && $providedToken !== '' && hash_equals($configuredToken, $providedToken),
            403,
            'Token reset demo tidak valid.'
        );

        $result = $service->reset(true);

        return response()->json([
            'ok' => true,
            'message' => 'Data demo SAKPINTU berhasil direset.',
            'result' => $result,
        ]);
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
