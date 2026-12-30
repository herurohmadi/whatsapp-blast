@extends('layouts.app')
@section('title', 'Grup Kontak')
@section('content')
<div class="container-fluid px-0">
    <div class="row g-3">
        <div class="col-12 col-lg-4">
            <form action="{{ route('groups.store') }}" method="POST">
                @csrf
                <div class="card h-100">
                    <div class="card-header py-3">
                        <h6 class="mb-0"><i class="bi bi-plus-circle me-2" style="color:#0066cc;"></i>Tambah Grup</h6>
                        <div class="small text-muted mt-1">Buat grup untuk memudahkan pengelompokan kontak.</div>
                    </div>
                    <div class="card-body p-3 p-lg-4">
                        <label class="form-label">Nama grup <span class="text-danger">*</span></label>
                        <div class="input-group has-validation">
                            <span class="input-group-text"><i class="bi bi-collection"></i></span>
                            <input type="text" name="name" value="{{ old('name') }}" placeholder="Contoh: Pelanggan VIP"
                                   class="form-control @error('name') is-invalid @enderror">
                            @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>
                    <div class="card-footer bg-white py-3 text-end">
                        <button class="btn btn-pos"><i class="bi bi-save me-1"></i> Simpan</button>
                    </div>
                </div>
            </form>
        </div>

        <div class="col-12 col-lg-8">
            <div class="card h-100">
                <div class="card-header py-3 d-flex justify-content-between align-items-center gap-2">
                    <div>
                        <h6 class="mb-0">Daftar Grup</h6>
                        <div class="small text-muted mt-1">Total {{ $groups->count() }} grup</div>
                    </div>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-3">Nama Grup</th>
                                <th style="width:180px;">Jumlah Kontak</th>
                                <th class="text-end pe-3" style="width:90px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                        @forelse ($groups as $g)
                            <tr>
                                <td class="ps-3">
                                    <div class="d-flex align-items-center gap-2">
                                        <span class="rounded-2 d-inline-flex align-items-center justify-content-center" style="width:32px;height:32px;background:#e0eefc;color:#0066cc;">
                                            <i class="bi bi-collection"></i>
                                        </span>
                                        <span class="fw-semibold" style="color:#0a2554;">{{ $g->name }}</span>
                                    </div>
                                </td>
                                <td>
                                    <a href="{{ route('contacts.index', ['group' => $g->id]) }}" class="badge rounded-pill text-decoration-none" style="background:#e2f5fd;color:#0088c2;border:1px solid #d8e6f6;">
                                        {{ $g->contacts_count }} kontak
                                    </a>
                                </td>
                                <td class="text-end pe-3">
                                    <form action="{{ route('groups.destroy', $g) }}" method="POST" class="d-inline"
                                          data-confirm="Hapus grup &quot;{{ $g->name }}&quot;? Kontak di dalamnya tidak ikut terhapus."
                                          data-confirm-title="Hapus Grup" data-confirm-button="Ya, hapus">
                                        @csrf @method('DELETE')
                                        <button class="vl-icon-btn is-del" title="Hapus" aria-label="Hapus grup"><i class="bi bi-trash"></i></button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="text-center py-5">
                                    <div class="text-muted">
                                        <i class="bi bi-collection fs-1 d-block mb-2" style="color:#b3c9e8;"></i>
                                        <div class="fw-semibold" style="color:#0a2554;">Belum ada grup</div>
                                        <div class="small mt-1">Tambahkan grup untuk mengelompokkan kontak.</div>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
