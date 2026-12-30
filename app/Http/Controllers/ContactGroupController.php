<?php

namespace App\Http\Controllers;

use App\Models\ContactGroup;
use Illuminate\Http\Request;

class ContactGroupController extends Controller
{
    public function index()
    {
        $groups = ContactGroup::withCount('contacts')->orderBy('name')->get();

        return view('groups.index', compact('groups'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100', 'unique:contact_groups,name'],
        ], [
            'name.required' => 'Nama grup wajib diisi.',
            'name.unique' => 'Nama grup sudah ada.',
        ]);

        ContactGroup::create($data);

        return back()->with('success', 'Grup berhasil ditambahkan.');
    }

    public function destroy(ContactGroup $group)
    {
        $group->delete(); // kontak di grup ini tidak dihapus, hanya jadi "tanpa grup"

        return back()->with('success', 'Grup berhasil dihapus.');
    }
}
