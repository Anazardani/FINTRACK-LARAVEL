<?php

namespace App\Providers;

use Carbon\Carbon;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Tampilkan nama hari & bulan dalam Bahasa Indonesia
        // (dipakai oleh translatedFormat() di view, mis. "Senin, 07 Juni 2026").
        Carbon::setLocale('id');
    }
}
