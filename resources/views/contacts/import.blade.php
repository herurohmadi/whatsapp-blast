@extends('layouts.app')
@section('title', 'Import Kontak')
@section('content')
<div class="container-fluid px-0">
    <div class="row justify-content-center">
        <div class="col-12">
            <form action="{{ route('contacts.import') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="card">
                    <div class="card-header py-3">
                        <h6 class="mb-0"><i class="bi bi-upload me-2" style="color:#0066cc;"></i>Import Kontak dari CSV</h6>
                        <div class="small text-muted mt-1">Unggah file CSV untuk menambahkan banyak kontak sekaligus.</div>
                    </div>
                    <div class="card-body p-3 p-lg-4">
                        <div class="alert border-0 mb-4" style="background:#f8fafc; border:1px solid #e7ebf2 !important;">
                            <div class="fw-semibold mb-1" style="color:#0a2554;">Format file</div>
                            <div class="small text-muted">Kolom: <code>nama;nomor;grup</code> (grup boleh kosong).
                                <a href="{{ route('contacts.template') }}" class="ms-1 fw-semibold text-decoration-none" style="color:#0066cc;">
                                    <i class="bi bi-download"></i> Unduh template
                                </a>
                            </div>
                        </div>

                        <label class="form-label">File CSV <span class="text-danger">*</span></label>
                        <input type="file" name="file" accept=".csv,.txt"
                               class="form-control @error('file') is-invalid @enderror">
                        @error('file') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        <div class="form-text">Maksimal 2 MB. Nomor ganda atau tidak valid akan dilewati.</div>
                    </div>
                    <div class="card-footer bg-white py-3 d-flex justify-content-end gap-2">
                        <a href="{{ route('contacts.index') }}" class="btn btn-light border">Batal</a>
                        <button class="btn btn-pos"><i class="bi bi-upload me-1"></i> Import</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
