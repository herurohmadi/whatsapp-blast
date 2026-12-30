<?php

namespace App\Services;

use App\Models\Setting;
use Illuminate\Support\Facades\Http;
use Throwable;

class WhatsAppGateway
{
    private function url(string $path): string
    {
        return rtrim((string) Setting::get('gateway_url'), '/').$path;
    }

    private function client()
    {
        return Http::withHeaders(['x-api-key' => (string) Setting::get('api_key')])
            ->acceptJson()
            ->asJson();
    }

    /** Status koneksi gateway + QR (jika ada) */
    public function status(float $timeout = 6): array
    {
        try {
            $res = $this->client()->timeout($timeout)->get($this->url('/status'));

            if ($res->status() === 401) {
                return ['status' => 'unauthorized', 'message' => 'API key salah. Samakan API Key di Pengaturan dengan wa-gateway/.env.'];
            }

            $json = $res->json();
            if (! is_array($json)) {
                return ['status' => 'offline', 'message' => 'Respons gateway tidak dikenali. Pastikan gateway yang benar sedang berjalan.'];
            }

            // pastikan ada field status
            if (! isset($json['status'])) {
                $json['status'] = $res->successful() ? 'unknown' : 'offline';
            }

            return $json;
        } catch (Throwable $e) {
            return [
                'status' => 'offline',
                'message' => 'Gateway tidak dapat dihubungi. Pastikan layanan gateway WhatsApp berjalan dan URL gateway di Pengaturan benar.',
            ];
        }
    }

    public function send(string $phone, string $message): array
    {
        try {
            $res = $this->client()->timeout(60)->post($this->url('/send'), [
                'phone' => $phone,
                'message' => $message,
            ]);
            $json = $res->json() ?? [];

            return [
                'success' => (bool) ($json['success'] ?? false),
                'message' => $json['message'] ?? ($res->successful() ? 'OK' : 'HTTP '.$res->status()),
                'id' => $json['id'] ?? null,
            ];
        } catch (Throwable $e) {
            return ['success' => false, 'message' => 'Gateway tidak dapat dihubungi: '.$e->getMessage()];
        }
    }

    public function logout(): array
    {
        return $this->post('/logout');
    }

    public function restart(): array
    {
        return $this->post('/restart');
    }

    public function resetSession(): array
    {
        return $this->post('/reset-session');
    }

    private function post(string $path): array
    {
        try {
            $res = $this->client()->timeout(30)->post($this->url($path));
            $json = $res->json() ?? [];

            return [
                'success' => (bool) ($json['success'] ?? false),
                'message' => $json['message'] ?? ($res->successful() ? 'OK' : 'HTTP '.$res->status()),
            ];
        } catch (Throwable $e) {
            return ['success' => false, 'message' => 'Gateway tidak dapat dihubungi.'];
        }
    }
}
