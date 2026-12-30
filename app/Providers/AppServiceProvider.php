<?php

namespace App\Providers;

use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Paginator::useBootstrapFive();

        // Jika APP_URL memakai HTTPS (hosting ber-SSL), paksa semua URL/aset tetap HTTPS.
        if (str_starts_with((string) config('app.url'), 'https://')) {
            URL::forceScheme('https');
        }

        // "Detak" worker antrian: dipakai untuk mengetahui apakah worker sedang berjalan
        Queue::looping(function () {
            Cache::put('queue_heartbeat', time(), 3600);
        });
    }
}
