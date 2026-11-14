<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/**
 * Enforce that currently authenticated accounts have an active status.
 *
 * If an account is deactivated while logged in:
 * - End and invalidate the session immediately.
 * - Regenerate the CSRF token.
 * - Redirect to /login with an explicit notification.
 */
class EnsureUserIsActive
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->user() && ! $request->user()->isActive()) {
            Auth::guard('web')->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')->withErrors([
                'email' => 'Sesi Anda telah berakhir karena akun ini berstatus tidak aktif. Silakan hubungi Administrator MARISEL.',
            ]);
        }

        return $next($request);
    }
}
