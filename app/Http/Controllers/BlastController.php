<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use App\Models\ContactGroup;
use App\Models\Setting;
use App\Services\BlastService;
use App\Services\WhatsAppGateway;
use Illuminate\Http\Request;

class BlastController extends Controller
{
    public function create(BlastService $blast)
    {
        $s = Setting::allValues();
        [$s['delay_min'], $s['delay_max']] = $blast->delayRange();

        return view('blast.create', [
            'contacts' => Contact::with('group')->orderBy('name')->get(),
            'groups' => ContactGroup::orderBy('name')->get(),
            's' => $s,
        ]);
    }

    public function store(Request $request, BlastService $blast, WhatsAppGateway $wa)
    {
        $data = $request->validate([
            'title' => ['nullable', 'string', 'max:150'],
            'message' => ['required', 'string', 'max:4000'],
            'contacts' => ['required', 'array', 'min:1'],
            'contacts.*' => ['integer', 'exists:contacts,id'],
        ], [
            'message.required' => 'Pesan wajib diisi.',
            'message.max' => 'Pesan terlalu panjang (maks 4000 karakter).',
            'contacts.required' => 'Pilih minimal 1 kontak.',
            'contacts.min' => 'Pilih minimal 1 kontak.',
        ]);

        $simulation = Setting::get('simulation_mode') === '1';

        // Ambil kontak unik yang benar-benar ada (abaikan ID ganda pada request)
        $contactIds = array_values(array_unique(array_map('intval', $data['contacts'])));
        $contacts = Contact::whereIn('id', $contactIds)->orderBy('id')->get();

        if (! $simulation) {
            if (($wa->status()['status'] ?? '') !== 'ready') {
                return back()->withInput()->with('error', 'WhatsApp belum terhubung. Cek menu Koneksi WhatsApp.');
            }

            $remaining = $blast->remainingToday();
            if ($contacts->count() > $remaining) {
                return back()->withInput()->with('error', "Melebihi batas harian. Sisa kuota hari ini: {$remaining} pesan (ubah di Pengaturan).");
            }
        }

        $title = trim($data['title'] ?? '') ?: 'Blast '.now()->format('d/m/Y H:i');

        $campaign = $blast->create($title, $data['message'], $contacts, $simulation);

        return redirect()->route('campaigns.show', $campaign)
            ->with('success', 'Blast dijadwalkan untuk '.$contacts->count().' kontak. Pastikan antrian (start-queue.bat) berjalan.');
    }
}
