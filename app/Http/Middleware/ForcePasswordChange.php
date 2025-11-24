<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class ForcePasswordChange
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next)
    {
        // Skip check if not logged in
        if (!session('logged_in')) {
            return $next($request);
        }

        // Skip check if already on settings page
        if ($request->is('settings') || $request->is('settings/*') || $request->is('logout')) {
            return $next($request);
        }

        // Check if user needs to change password
        if (session('must_change_password', false)) {
            return redirect()->route('settings')
                ->with('force_password_change', true)
                ->with('warning', 'You must change your password before accessing the system. Default password is not secure.');
        }

        return $next($request);
    }
}