<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Restrict access strictly to the Super Administrator (AdminMaster).
 */
class EnsureUserIsAdminMaster
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->user()) {
            return redirect()->route('login');
        }

        if (! $request->user()->isAdminMaster()) {
            abort(403, 'Akses ditolak. Tindakan ini hanya dapat dilakukan oleh Admin Master.');
        }

        return $next($request);
    }
}
