<?php

namespace App\Http\Controllers;

use App\Models\Campaign;
use App\Models\Contact;
use App\Models\Setting;
use App\Services\BlastService;
use App\Services\WhatsAppGateway;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class WhatsAppController extends Controller
{
    public function index()
    {
        return view('whatsapp.index');
    }

    public function status(WhatsAppGateway $wa)
    {
        return response()->json($wa->status());
    }

    public function logout(WhatsAppGateway $wa)
    {
        $r = $wa->logout();

        return back()->with($r['success'] ? 'success' : 'error', $r['message']);
    }

    public function restart(WhatsAppGateway $wa)
    {
        $r = $wa->restart();

        return back()->with($r['success'] ? 'success' : 'error', $r['message']);
    }

    public function resetSession(WhatsAppGateway $wa)
    {
        $r = $wa->resetSession();

        return back()->with($r['success'] ? 'success' : 'error', $r['message']);
    }

    public function testSend(Request $request, WhatsAppGateway $wa, BlastService $blast)
    {
        $request->merge(['phone' => Contact::normalizePhone($request->phone)]);

        $data = $request->validate([
            'phone' => ['required', 'string', 'digits_between:9,15'],
            'message' => ['required', 'string', 'max:4000'],
        ], [
            'phone.required' => 'Nomor tujuan wajib diisi.',
            'phone.digits_between' => 'Nomor tujuan tidak valid (9-15 digit).',
            'message.required' => 'Pesan wajib diisi.',
            'message.max' => 'Pesan terlalu panjang (maks 4000 karakter).',
        ]);

        if (Setting::get('simulation_mode') === '1') {
            return back()->withInput()->with('error', 'Mode simulasi aktif. Pesan tes tidak dikirim; matikan mode simulasi di Pengaturan untuk mengirim pesan nyata.');
        }

        $st = $wa->status();
        if (($st['status'] ?? '') !== 'ready') {
            return back()->withInput()->with('error', 'WhatsApp belum terhubung. Status saat ini: '.($st['status'] ?? 'tidak diketahui').'.');
        }

        if (! $blast->canSendMoreToday()) {
            return back()->withInput()->with('error', 'Batas pesan harian tercapai. Pesan tes tidak dikirim.');
        }

        $r = $wa->send($data['phone'], $data['message']);

        // Catat pesan tes ke riwayat agar ikut terhitung dalam kuota harian & statistik nyata.
        DB::transaction(function () use ($data, $r) {
            $campaign = Campaign::create([
                'title' => 'Pesan Tes '.now()->format('d/m/Y H:i'),
                'message' => $data['message'],
                'status' => 'completed',
                'total' => 1,
            ]);

            $campaign->recipients()->create([
                'contact_id' => null,
                'name' => 'Pesan Tes',
                'phone' => $data['phone'],
                'message' => $data['message'],
                'status' => $r['success'] ? 'sent' : 'failed',
                'error' => $r['success'] ? null : mb_substr((string) $r['message'], 0, 500),
                'simulated' => false,
                'sent_at' => $r['success'] ? now() : null,
            ]);
        });

        return back()->with($r['success'] ? 'success' : 'error', $r['success'] ? 'Pesan tes terkirim.' : 'Gagal: '.$r['message']);
    }
}
