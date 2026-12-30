<?php

namespace App\Http\Middleware;

use App\Services\ServiceStarter;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Throwable;

class EnsureServicesRunning
{
    public function handle(Request $request, Closure $next)
    {
        // Hanya untuk pengguna yang sudah login, saat membuka halaman (bukan AJAX/polling),
        // dan paling sering sekali per 15 detik. Request publik (mis. halaman login) tidak memicu spawn proses.
        if ($request->user() && $request->isMethod('GET') && ! $request->expectsJson() && ! $request->ajax()) {
            try {
                if (Cache::add('autostart_check', 1, 15)) {
                    app(ServiceStarter::class)->ensureRunning();
                }
            } catch (Throwable $e) {
                report($e); // jangan sampai halaman gagal dibuka karena ini
            }
        }

        return $next($request);
    }
}
