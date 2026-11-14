<?php

namespace App\Http\Responses;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Laravel\Fortify\Contracts\RegisterResponse as RegisterResponseContract;

/**
 * Custom Fortify RegisterResponse for MARISEL.
 *
 * Requirements:
 * 1. Newly registered users must NOT be automatically logged in.
 * 2. The user is redirected to the /login page.
 * 3. A success notification is flashed to the session:
 *    "Registrasi berhasil. Silakan masuk menggunakan email dan password yang telah didaftarkan."
 * 4. The user must manually log in using their credentials before accessing the app.
 */
class RegisterResponse implements RegisterResponseContract
{
    /**
     * Create an HTTP response that represents the object.
     *
     * @param  \Illuminate\Http\Request  $request
     */
    public function toResponse($request): JsonResponse|RedirectResponse
    {
        // Immediately end the automatic session created by Fortify's controller
        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        $message = 'Registrasi berhasil. Silakan masuk menggunakan email dan password yang telah didaftarkan.';

        if ($request->wantsJson()) {
            return new JsonResponse(['message' => $message], 201);
        }

        return redirect()->route('login')->with('status', $message);
    }
}
