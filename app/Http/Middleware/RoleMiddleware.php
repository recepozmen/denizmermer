<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = Auth::user();

        if (!$user || !$user->is_active) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
            return redirect()->route('admin.login')->with('error', 'Hesabınız aktif değil veya oturumunuz sona erdi.');
        }

        if (!empty($roles) && !$user->hasRole($roles)) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Bu işlem için yetkiniz bulunmamaktadır.'], 403);
            }
            abort(403, 'Bu modüle erişim yetkiniz bulunmamaktadır.');
        }

        // Two-factor verification check if user has 2FA enabled
        if ($user->two_factor_confirmed_at && !$request->session()->get('2fa_verified') && !$request->routeIs('admin.2fa.*') && !$request->routeIs('admin.logout')) {
            return redirect()->route('admin.2fa.challenge');
        }

        return $next($request);
    }
}
