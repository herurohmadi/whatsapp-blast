<?php

namespace App\Services;

use App\Models\Setting;
use Illuminate\Support\Facades\Cache;

/**
 * Menjalankan gateway WhatsApp (node) dan antrian (queue:work) otomatis
 * saat aplikasi dibuka, jika keduanya belum berjalan. Khusus Windows/Laragon.
 */
class ServiceStarter
{
    public function ensureRunning(): void
    {
        if (PHP_OS_FAMILY !== 'Windows') {
            return;
        }
        if (Setting::get('auto_start') !== '1') {
            return;
        }

        $this->ensureGateway();
        $this->ensureQueue();
    }

    private function ensureGateway(): void
    {
        // Hanya jika gateway ada di komputer ini
        $host = parse_url((string) Setting::get('gateway_url'), PHP_URL_HOST);
        if (! in_array($host, ['127.0.0.1', 'localhost'], true)) {
            return;
        }

        $dir = base_path('wa-gateway');
        if (! is_file($dir.DIRECTORY_SEPARATOR.'server.js')) {
            return;
        }

        // Sudah hidup? (status selain "offline" berarti gateway menjawab). Timeout singkat agar halaman tidak tertahan.
        if ((app(WhatsAppGateway::class)->status(2)['status'] ?? '') !== 'offline') {
            return;
        }

        // Cegah start berulang selama gateway masih menyala (90 detik)
        if (! Cache::add('autostart_gateway_lock', 1, 90)) {
            return;
        }

        $this->spawn('WA Gateway', $dir, '"'.$this->findNode().'" server.js');
    }

    private function ensureQueue(): void
    {
        // Worker mencatat "detak" tiap beberapa detik (lihat AppServiceProvider)
        $heartbeat = (int) Cache::get('queue_heartbeat', 0);
        if ($heartbeat && (time() - $heartbeat) < 90) {
            return;
        }

        if (! Cache::add('autostart_queue_lock', 1, 60)) {
            return;
        }

        $this->spawn(
            'WA Queue',
            base_path(),
            '"'.$this->findPhp().'" artisan queue:work --sleep=3 --tries=1 --timeout=120'
        );
    }

    /** Buka proses baru di jendela terkecil (minimized) pada folder kerja tertentu */
    private function spawn(string $title, string $dir, string $command): void
    {
        $cmd = 'start "'.$title.'" /min /D "'.$dir.'" '.$command;

        @pclose(@popen($cmd, 'r'));
    }

    private function findNode(): string
    {
        $out = trim((string) @shell_exec('where node 2>NUL'));
        $first = trim(strtok($out, "\r\n") ?: '');
        if ($first !== '' && is_file($first)) {
            return $first;
        }

        foreach (['C:\\Program Files\\nodejs\\node.exe', 'C:\\Program Files (x86)\\nodejs\\node.exe'] as $path) {
            if (is_file($path)) {
                return $path;
            }
        }

        return 'node';
    }

    private function findPhp(): string
    {
        $ini = php_ini_loaded_file();
        if ($ini && is_file(dirname($ini).'\\php.exe')) {
            return dirname($ini).'\\php.exe';
        }

        $found = glob('C:\\laragon\\bin\\php\\php-*\\php.exe') ?: [];
        if ($found) {
            return end($found);
        }

        return 'php';
    }
}
