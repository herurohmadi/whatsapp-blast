@extends('layouts.app')
@section('title', 'Edit Kontak')
@section('content')
<div class="container-fluid px-0">
    <div class="row justify-content-center">
        <div class="col-12">
            <form action="{{ route('contacts.update', $contact) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="card">
                    <div class="card-header py-3">
                        <h6 class="mb-0"><i class="bi bi-pencil-square me-2" style="color:#0066cc;"></i>Edit Kontak</h6>
                        <div class="small text-muted mt-1">Perbarui informasi kontak pelanggan.</div>
                    </div>
                    <div class="card-body p-3 p-lg-4">
                        @include('contacts._form')
                    </div>
                    <div class="card-footer bg-white py-3 d-flex justify-content-end gap-2">
                        <a href="{{ route('contacts.index') }}" class="btn btn-light border">Batal</a>
                        <button class="btn btn-pos"><i class="bi bi-save me-1"></i> Simpan Perubahan</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
