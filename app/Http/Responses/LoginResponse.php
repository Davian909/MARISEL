<?php

namespace App\Http\Responses;

use Illuminate\Http\RedirectResponse;
use Laravel\Fortify\Contracts\LoginResponse as LoginResponseContract;

/**
 * Role-based login redirection for MARISEL.
 *
 * After successful authentication, redirect users strictly based on their
 * database `role` value:
 *
 * - Administrator (role === 'admin'):
 *   Redirects to `/admin/dashboard` (or intended Admin module if attempting
 *   to access an Admin page prior to login). An Admin will NEVER be directed
 *   to the normal User Dashboard upon login.
 *
 * - Regular User (role === 'user'):
 *   Redirects to `/dashboard` (or intended User module). Any unintended admin
 *   route from a previous attempt is cleared to prevent 403 loops.
 */
class LoginResponse implements LoginResponseContract
{
    /**
     * Create an HTTP response that represents the object.
     *
     * @param  \Illuminate\Http\Request  $request
     */
    public function toResponse($request): RedirectResponse
    {
        $user = $request->user();

        // Regenerate the session upon successful login for security
        $request->session()->regenerate();

        if ($user && $user->isAdmin()) {
            $intended = session()->get('url.intended');

            // If the operator specifically tried to access an admin module, honour it.
            if ($intended && str_contains($intended, '/admin')) {
                return redirect()->intended(route('admin.dashboard', absolute: false));
            }

            // Otherwise, always direct to the Admin Dashboard.
            // Under no circumstances should an Admin land on the normal User Dashboard.
            session()->forget('url.intended');

            return redirect()->route('admin.dashboard');
        }

        // For regular users:
        $intended = session()->get('url.intended');

        // Clear any intended URL pointing to admin routes so users don't get 403
        if ($intended && str_contains($intended, '/admin')) {
            session()->forget('url.intended');

            return redirect()->route('dashboard');
        }

        return redirect()->intended(route('dashboard', absolute: false));
    }
}
