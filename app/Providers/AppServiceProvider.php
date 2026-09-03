<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }

    /**
     * Bikin URL asset publik yang otomatis berubah tiap kali file-nya diganti,
     * supaya browser user tidak nyimpen versi lama di cache (cache-busting).
     * Kalau file-nya tidak ketemu, tetap balikin URL asset biasa tanpa error.
     */
    public static function versionedAsset(string $relativePath): string
    {
        $fullPath = public_path($relativePath);
        $version = file_exists($fullPath) ? filemtime($fullPath) : time();

        return asset($relativePath) . '?v=' . $version;
    }
}
