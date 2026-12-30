<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use App\Models\ContactGroup;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Throwable;

class ContactController extends Controller
{
    public function index(Request $request)
    {
        $contacts = Contact::with('group')
            ->when($request->q, function ($query, $q) {
                $query->where(function ($w) use ($q) {
                    $w->where('name', 'like', "%{$q}%")->orWhere('phone', 'like', "%{$q}%");
                });
            })
            ->when($request->group, fn ($query, $g) => $query->where('contact_group_id', $g))
            ->latest()
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        $groups = ContactGroup::orderBy('name')->get();

        return view('contacts.index', compact('contacts', 'groups'));
    }

    public function create()
    {
        return view('contacts.create', ['groups' => ContactGroup::orderBy('name')->get()]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        Contact::create($data);

        return redirect()->route('contacts.index')->with('success', 'Kontak berhasil ditambahkan.');
    }

    public function edit(Contact $contact)
    {
        return view('contacts.edit', [
            'contact' => $contact,
            'groups' => ContactGroup::orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Contact $contact)
    {
        $contact->update($this->validated($request, $contact->id));

        return redirect()->route('contacts.index')->with('success', 'Kontak berhasil diperbarui.');
    }

    public function destroy(Contact $contact)
    {
        $contact->delete();

        return back()->with('success', 'Kontak berhasil dihapus.');
    }

    public function importForm()
    {
        return view('contacts.import');
    }

    public function importTemplate()
    {
        return response()->streamDownload(function () {
            echo "nama;nomor;grup\nBudi;081234567890;Pelanggan\nSiti;6285212345678;Pelanggan\n";
        }, 'template-kontak.csv', ['Content-Type' => 'text/csv']);
    }

    public function import(Request $request)
    {
        // Validasi berbasis ekstensi: CSV dari Excel sering terdeteksi MIME
        // application/vnd.ms-excel / application/octet-stream sehingga mimes:csv,txt menolaknya.
        $request->validate([
            'file' => ['required', 'file', 'max:2048', function (string $attribute, $value, $fail) {
                if (! $value instanceof \Illuminate\Http\UploadedFile) {
                    return;
                }
                $ext = strtolower((string) $value->getClientOriginalExtension());
                if (! in_array($ext, ['csv', 'txt'], true)) {
                    $fail('File harus berformat CSV.');
                }
            }],
        ], [
            'file.required' => 'File CSV wajib dipilih.',
            'file.max' => 'Ukuran file CSV maksimal 2 MB.',
        ]);

        $handle = fopen($request->file('file')->getRealPath(), 'r');
        if ($handle === false) {
            return back()->with('error', 'File CSV tidak dapat dibaca.');
        }

        try {
            $first = fgets($handle);
            if ($first === false) {
                return back()->with('error', 'File CSV kosong.');
            }
            rewind($handle);
            $delimiter = substr_count($first, ';') > substr_count($first, ',') ? ';' : ',';

            // Semua baris diproses dalam satu transaksi: jika terjadi error, tidak ada data parsial.
            [$added, $skipped] = DB::transaction(function () use ($handle, $delimiter) {
                $existing = array_fill_keys(Contact::pluck('phone')->all(), true);
                $groupIds = ContactGroup::pluck('id', 'name')->all();
                $added = $skipped = 0;
                $seen = [];
                $row = 0;

                while (($cols = fgetcsv($handle, 0, $delimiter)) !== false) {
                    $row++;
                    if (! is_array($cols) || count($cols) < 2) {
                        continue;
                    }
                    if ($row === 1) {
                        $cols[0] = ltrim((string) ($cols[0] ?? ''), "\xEF\xBB\xBF"); // buang BOM
                    }

                    $name = trim((string) ($cols[0] ?? ''));
                    if ($row === 1 && in_array(strtolower($name), ['nama', 'name'], true)) {
                        continue; // lewati baris header
                    }

                    $phone = Contact::normalizePhone($cols[1] ?? '');
                    if ($name === '' || mb_strlen($name) > 100 || strlen($phone) < 9 || strlen($phone) > 15
                        || isset($seen[$phone]) || isset($existing[$phone])) {
                        $skipped++;

                        continue;
                    }
                    $seen[$phone] = true;

                    $groupName = mb_substr(trim((string) ($cols[2] ?? '')), 0, 100);
                    $groupId = null;
                    if ($groupName !== '') {
                        if (! isset($groupIds[$groupName])) {
                            $groupIds[$groupName] = ContactGroup::firstOrCreate(['name' => $groupName])->id;
                        }
                        $groupId = $groupIds[$groupName];
                    }

                    Contact::create(['name' => $name, 'phone' => $phone, 'contact_group_id' => $groupId]);
                    $existing[$phone] = true;
                    $added++;
                }

                return [$added, $skipped];
            });
        } catch (Throwable $e) {
            report($e);

            return back()->with('error', 'Import gagal dan dibatalkan. Tidak ada kontak yang disimpan; periksa format file lalu coba lagi.');
        } finally {
            if (is_resource($handle)) {
                fclose($handle);
            }
        }

        return redirect()->route('contacts.index')
            ->with('success', "Import selesai: {$added} kontak ditambahkan, {$skipped} dilewati (kosong/duplikat/tidak valid).");
    }

    private function validated(Request $request, ?int $ignoreId = null): array
    {
        $request->merge(['phone' => Contact::normalizePhone($request->phone)]);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'phone' => ['required', 'digits_between:9,15', Rule::unique('contacts', 'phone')->ignore($ignoreId)],
            'contact_group_id' => ['nullable', 'exists:contact_groups,id'],
            'new_group_name' => ['nullable', 'string', 'max:100'],
        ], [
            'name.required' => 'Nama wajib diisi.',
            'phone.required' => 'Nomor wajib diisi.',
            'phone.digits_between' => 'Nomor tidak valid (9-15 digit).',
            'phone.unique' => 'Nomor ini sudah terdaftar.',
            'new_group_name.max' => 'Nama grup maksimal 100 karakter.',
        ]);

        // Grup baru yang diketik langsung: dipakai bila sudah ada, dibuat bila belum
        $newGroup = trim((string) ($data['new_group_name'] ?? ''));
        unset($data['new_group_name']);
        if ($newGroup !== '') {
            $data['contact_group_id'] = ContactGroup::firstOrCreate(['name' => $newGroup])->id;
        }

        return $data;
    }
}
