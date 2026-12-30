<?php

namespace Tests\Feature;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class CronProbeJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function handle(): void
    {
        Cache::put('cron_probe_ran', true);
    }
}

class QueueCronTest extends TestCase
{
    use RefreshDatabase;

    public function test_endpoint_nonaktif_tanpa_token(): void
    {
        config(['app.queue_cron_token' => null]);

        $this->get('/cron/queue?token=apa-saja')->assertNotFound();
    }

    public function test_endpoint_menolak_token_salah(): void
    {
        config(['app.queue_cron_token' => str_repeat('a', 32)]);

        $this->get('/cron/queue?token=salah')->assertNotFound();
    }

    public function test_endpoint_memproses_satu_job_dengan_token_benar(): void
    {
        $token = str_repeat('b', 32);
        config(['app.queue_cron_token' => $token, 'queue.default' => 'database']);
        Cache::forget('cron_probe_ran');

        CronProbeJob::dispatch()->onConnection('database');
        $this->assertSame(1, DB::table('jobs')->count());

        $this->get('/cron/queue?token='.$token)
            ->assertOk()
            ->assertJson(['ok' => true]);

        $this->assertTrue(Cache::get('cron_probe_ran', false));
        $this->assertSame(0, DB::table('jobs')->count());
    }
}
