<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsurePhoneFilled
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::check()) {
            $user = Auth::user();

            // Hanya batasi pengguna dengan peran 'user' (pelanggan biasa) yang belum mengisi nomor telepon
            if ($user->isUser() && empty($user->phone)) {
                // Jangan cekal jika rute saat ini adalah rute verifikasi/pengisian nomor telepon atau logout
                if (!$request->routeIs('user.verify-phone') &&
                    !$request->routeIs('user.verify-phone.store') &&
                    !$request->routeIs('logout')) {

                    return redirect()->route('user.verify-phone')
                        ->with('warning', 'Silakan isi nomor WhatsApp aktif Anda terlebih dahulu untuk menyelesaikan data pelanggan.');
                }
            }
        }

        return $next($request);
    }
}
