@extends('layouts.app')
@section('title', 'Tambah Pengguna')
@section('content')
<div class="container-fluid px-0">
    <form action="{{ route('users.store') }}" method="POST">
        @csrf
        <div class="card">
            <div class="card-header py-3">
                <h6 class="mb-0"><i class="bi bi-person-plus me-2" style="color:#0066cc;"></i>Tambah Pengguna</h6>
            </div>
            <div class="card-body p-3 p-lg-4">
                @include('users._form')
            </div>
            <div class="card-footer bg-white py-3 d-flex justify-content-end gap-2">
                <a href="{{ route('users.index') }}" class="btn btn-light border">Batal</a>
                <button class="btn btn-pos"><i class="bi bi-save me-1"></i> Simpan</button>
            </div>
        </div>
    </form>
</div>
@endsection
