<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Services\TotpService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;

class AdminAuthController extends Controller
{
    public function showLogin()
    {
        if (Auth::check()) {
            return redirect()->route('admin.dashboard');
        }
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ], [
            'email.required' => 'E-posta adresi zorunludur.',
            'email.email' => 'Geçerli bir e-posta adresi giriniz.',
            'password.required' => 'Şifre zorunludur.',
        ]);

        $throttleKey = Str::lower($request->input('email')) . '|' . $request->ip();
        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            $seconds = RateLimiter::availableIn($throttleKey);
            return back()->withErrors([
                'email' => "Çok fazla hatalı giriş denemesi. Lütfen {$seconds} saniye sonra tekrar deneyin.",
            ])->onlyInput('email');
        }

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $user = Auth::user();
            if (!$user->is_active) {
                Auth::logout();
                return back()->withErrors(['email' => 'Hesabınız devre dışı bırakılmıştır.']);
            }

            RateLimiter::clear($throttleKey);
            $request->session()->regenerate();
            $user->update(['last_login_at' => now()]);

            ActivityLog::record('admin_login', $user);

            if ($user->two_factor_confirmed_at) {
                $request->session()->put('2fa_verified', false);
                return redirect()->route('admin.2fa.challenge');
            }

            $request->session()->put('2fa_verified', true);
            return redirect()->intended(route('admin.dashboard'));
        }

        RateLimiter::hit($throttleKey, 60);

        return back()->withErrors([
            'email' => 'Girdiğiniz e-posta veya şifre hatalı.',
        ])->onlyInput('email');
    }

    public function showTwoFactorChallenge()
    {
        if (!Auth::check() || session('2fa_verified')) {
            return redirect()->route('admin.dashboard');
        }
        return view('auth.two-factor');
    }

    public function verifyTwoFactor(Request $request)
    {
        $request->validate([
            'code' => ['required', 'digits:6'],
        ], [
            'code.required' => 'Doğrulama kodunu giriniz.',
            'code.digits' => 'Doğrulama kodu 6 haneli olmalıdır.',
        ]);

        $user = Auth::user();
        if ($user && $user->two_factor_secret && TotpService::verifyCode($user->two_factor_secret, $request->code)) {
            $request->session()->put('2fa_verified', true);
            return redirect()->intended(route('admin.dashboard'));
        }

        return back()->withErrors(['code' => 'Doğrulama kodu geçersiz.']);
    }

    public function logout(Request $request)
    {
        if (Auth::check()) {
            ActivityLog::record('admin_logout', Auth::user());
        }
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('admin.login');
    }
}
