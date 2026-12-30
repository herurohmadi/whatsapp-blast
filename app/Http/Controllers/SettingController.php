<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use App\Services\WhatsAppGateway;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SettingController extends Controller
{
    public function index()
    {
        return view('settings.index', ['s' => Setting::allValues()]);
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'gateway_url' => ['required', 'url'],
            'api_key' => ['nullable', 'string', 'max:255'],
            'sender_number' => ['nullable', 'string', 'max:30'],
            'delay_min' => ['required', 'integer', 'min:20', 'max:600'],
            'delay_max' => ['required', 'integer', 'max:3600', function ($attribute, $value, $fail) use ($request) {
                if ((int) $value < (int) $request->delay_min + 5) {
                    $fail('Delay maksimal minimal 5 detik lebih besar dari delay minimal, supaya jarak pesan acak.');
                }
            }],
            'batch_size' => ['required', 'integer', 'min:1', 'max:1000'],
            'batch_pause' => ['required', 'integer', 'min:0', 'max:120'],
            'daily_limit' => ['required', 'integer', 'min:1', 'max:10000'],
        ], [
            'required' => ':attribute wajib diisi.',
            'url' => ':attribute harus berupa URL yang valid (contoh http://127.0.0.1:3000).',
            'integer' => ':attribute harus berupa angka bulat.',
            'min.numeric' => ':attribute minimal :min.',
            'max.numeric' => ':attribute maksimal :max.',
            'delay_min.min' => 'Delay minimal tidak boleh kurang dari 20 detik (supaya aman dari blokir).',
        ], [
            'gateway_url' => 'URL Gateway',
            'api_key' => 'API Key',
            'sender_number' => 'Nomor pengirim',
            'delay_min' => 'Delay minimal',
            'delay_max' => 'Delay maksimal',
            'batch_size' => 'Pesan per batch',
            'batch_pause' => 'Jeda antar batch',
            'daily_limit' => 'Batas harian',
        ]);

        $data['gateway_url'] = rtrim($data['gateway_url'], '/');
        $data['sender_number'] = preg_replace('/\D/', '', (string) ($data['sender_number'] ?? ''));
        $data['simulation_mode'] = $request->boolean('simulation_mode') ? '1' : '0';
        $data['auto_start'] = $request->boolean('auto_start') ? '1' : '0';

        // API key kosong berarti tidak diubah (nilai lama dipertahankan).
        if (($data['api_key'] ?? null) === null || $data['api_key'] === '') {
            unset($data['api_key']);
        }

        DB::transaction(function () use ($data) {
            foreach ($data as $key => $value) {
                Setting::put($key, $value);
            }
        });

        return back()->with('success', 'Pengaturan berhasil disimpan.');
    }

    public function test(WhatsAppGateway $wa)
    {
        $st = $wa->status();

        if (($st['status'] ?? '') === 'ready') {
            return back()->with('success', 'Koneksi berhasil. WhatsApp terhubung: '.($st['name'] ?? '').' ('.($st['number'] ?? '').')');
        }

        if (in_array($st['status'] ?? '', ['offline', 'unauthorized'])) {
            return back()->with('error', $st['message'] ?? 'Gateway tidak dapat dihubungi atau API key tidak sesuai.');
        }

        return back()->with('success', 'Gateway terjangkau, tetapi WhatsApp belum siap (status: '.$st['status'].'). Buka menu Koneksi WhatsApp.');
    }
}
