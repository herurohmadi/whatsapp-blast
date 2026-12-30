<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Cache;
use Throwable;

/**
 * Pemroses antrean berbasis web untuk hosting shared tanpa queue worker/CLI.
 * Dipanggil oleh cron eksternal (mis. cron-job.org) setiap 1 menit:
 *   https://domainanda/cron/queue?token=QUEUE_CRON_TOKEN
 *
 * Hanya satu job due yang diproses per panggilan agar jeda antar pesan
 * tetap aman dan request tidak melewati batas waktu hosting.
 */
class QueueCronController extends Controller
{
    public function run(Request $request)
    {
        $configured = (string) config('app.queue_cron_token');
        $provided = (string) ($request->header('X-Cron-Token') ?: $request->query('token', ''));

        if (strlen($configured) < 16 || $provided === '' || ! hash_equals($configured, $provided)) {
            abort(404);
        }

        // Pastikan job yang sedang mengirim pesan tidak diproses ganda.
        if (! Cache::add('queue_cron_running', 1, 120)) {
            return response()->json(['ok' => true, 'skipped' => 'masih berjalan']);
        }

        @set_time_limit(130);
        @ignore_user_abort(true);

        try {
            $exitCode = Artisan::call('queue:work', [
                '--once' => true,
                '--tries' => 1,
                '--timeout' => 120,
                '--sleep' => 0,
                '--no-interaction' => true,
            ]);

            return response()->json([
                'ok' => $exitCode === 0,
                'exit_code' => $exitCode,
                'output' => mb_substr(trim(Artisan::output()), 0, 500),
            ], $exitCode === 0 ? 200 : 500);
        } catch (Throwable $e) {
            report($e);

            return response()->json(['ok' => false, 'error' => 'Gagal memproses antrean.'], 500);
        } finally {
            Cache::forget('queue_cron_running');
        }
    }
}
