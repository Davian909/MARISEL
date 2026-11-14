<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Restrict access to Admin-only routes.
 *
 * Behaviour:
 * - Guest (unauthenticated) → redirect to /login.
 * - Authenticated user with role='user' → abort(403).
 * - Authenticated user with role='admin' → allow through.
 *
 * The role is read from the database via the User model — no string
 * comparison against email addresses or other indirect heuristics.
 */
class EnsureUserIsAdmin
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->user()) {
            return redirect()->route('login');
        }

        if (! $request->user()->isAdmin()) {
            abort(403, 'Akses ditolak. Halaman ini hanya untuk Administrator.');
        }

        return $next($request);
    }
}
