@extends('layouts.app')
@section('title', 'Pengguna')

@section('content')
<div class="container-fluid px-0">
    <div class="card">
        <div class="card-header py-3 d-flex justify-content-between align-items-center gap-2 flex-wrap">
            <div>
                <h6 class="mb-0"><i class="bi bi-people me-2" style="color:#0066cc;"></i>Daftar Pengguna</h6>
                <div class="small text-muted mt-1">Kelola akun dan hak akses aplikasi.</div>
            </div>
            <a href="{{ route('users.create') }}" class="btn btn-pos btn-sm">
                <i class="bi bi-person-plus me-1"></i> Tambah Pengguna
            </a>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-3">Nama</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Dibuat</th>
                        <th class="text-end pe-3" style="width:130px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                @foreach ($users as $u)
                    <tr>
                        <td class="ps-3 fw-semibold" style="color:#0a2554;">
                            {{ $u->name }}
                            @if (auth()->id() === $u->id)
                                <span class="badge bg-info ms-1">Anda</span>
                            @endif
                        </td>
                        <td>{{ $u->email }}</td>
                        <td>
                            <span class="badge bg-{{ $u->role === 'admin' ? 'primary' : 'secondary' }}">{{ $u->roleLabel() }}</span>
                        </td>
                        <td class="text-muted small">{{ $u->created_at?->format('d/m/Y H:i') }}</td>
                        <td class="text-end pe-3">
                            <div class="vl-row-actions">
                                <a href="{{ route('users.edit', $u) }}" class="vl-icon-btn is-edit" title="Edit" aria-label="Edit pengguna">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                @if (auth()->id() !== $u->id)
                                    <form action="{{ route('users.destroy', $u) }}" method="POST"
                                          data-confirm="Hapus pengguna &quot;{{ $u->name }}&quot;?"
                                          data-confirm-title="Hapus Pengguna" data-confirm-button="Ya, hapus" data-confirm-class="btn-danger">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="vl-icon-btn is-del" title="Hapus" aria-label="Hapus pengguna">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
