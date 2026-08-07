<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class AuthenticateUser
{
    /**
     * Batas waktu idle (tidak ada request) sebelum sesi dianggap habis.
     */
    private const SESSION_TIMEOUT_MINUTES = 180; // 3 jam

    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next)
    {
        if (!session('logged_in')) {
            return $this->unauthorized($request, 'Silakan login terlebih dahulu untuk mengakses halaman ini.');
        }

        $lastActivity = session('last_activity_at');

        if ($lastActivity && now()->diffInMinutes($lastActivity) >= self::SESSION_TIMEOUT_MINUTES) {
            session()->flush();

            return $this->unauthorized($request, 'Sesi Anda telah berakhir karena tidak ada aktivitas selama 3 jam. Silakan login kembali.');
        }

        // Perpanjang sesi selama user masih aktif
        session(['last_activity_at' => now()]);

        return $next($request);
    }

    private function unauthorized(Request $request, string $message)
    {
        if ($request->expectsJson()) {
            return response()->json(['error' => $message], 401);
        }

        return redirect()->route('login_form')->with('error', $message);
    }
}
