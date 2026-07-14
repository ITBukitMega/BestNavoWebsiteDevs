<?php
// app/Http/Middleware/CheckModuleAccess.php
 
namespace App\Http\Middleware;
 
use Closure;
use Illuminate\Http\Request;
 
class CheckModuleAccess
{
    /**
     * Prefix nama route yang termasuk kategori "ROAD"
     * (Road Shipments + Direct Surat Jalan / DSJ).
     */
    private const ROAD_ROUTE_PREFIXES = [
        'road-shipments',
        'dsj',
    ];
 
    public function handle(Request $request, Closure $next)
    {
        $module = session('module', 'ALL');
        $routeName = $request->route()?->getName();
 
        // Kalau route tidak punya nama, atau module ALL/kosong (user lama
        // yang belum punya data Module), jangan dibatasi.
        if (!$routeName || empty($module) || $module === 'ALL') {
            return $next($request);
        }
 
        // Endpoint api.* (containers/shipment detail) dipakai bersama oleh
        // halaman Road maupun Ocean, jadi tidak ikut dibatasi di sini.
        if (str_starts_with($routeName, 'api.')) {
            return $next($request);
        }
 
        $isRoadRoute = collect(self::ROAD_ROUTE_PREFIXES)->contains(
            fn ($prefix) => $routeName === $prefix || str_starts_with($routeName, $prefix.'.')
        );
 
        // User ROAD cuma boleh ke route Road/DSJ
        if ($module === 'ROAD' && !$isRoadRoute) {
            return redirect()->route('road-shipments')
                ->with('error', 'Akun Anda hanya memiliki akses ke menu Road Shipments.');
        }
 
        // User OCEAN tidak boleh ke route Road/DSJ
        if ($module === 'OCEAN' && $isRoadRoute) {
            return redirect()->route('dashboard-db')
                ->with('error', 'Akun Anda tidak memiliki akses ke menu Road Shipments.');
        }
 
        return $next($request);
    }
}
 