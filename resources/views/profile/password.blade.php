@extends('layouts.app')
@section('title', 'Ganti Password')

@section('content')
<div class="container-fluid px-0">
    <div class="row justify-content-center">
        <div class="col-12 col-lg-7">
            <form action="{{ route('password.update') }}" method="POST">
                @csrf
                <div class="card">
                    <div class="card-header py-3">
                        <h6 class="mb-0"><i class="bi bi-key me-2" style="color:#0066cc;"></i>Ganti Password</h6>
                        <div class="small text-muted mt-1">Gunakan password yang kuat dan tidak mudah ditebak (minimal 8 karakter).</div>
                    </div>
                    <div class="card-body p-3 p-lg-4">
                        <div class="mb-3">
                            <label class="form-label">Password saat ini <span class="text-danger">*</span></label>
                            <div class="input-group has-validation">
                                <span class="input-group-text"><i class="bi bi-lock"></i></span>
                                <input type="password" name="current_password" autocomplete="current-password"
                                       class="form-control @error('current_password') is-invalid @enderror">
                                @error('current_password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Password baru <span class="text-danger">*</span></label>
                            <div class="input-group has-validation">
                                <span class="input-group-text"><i class="bi bi-shield-lock"></i></span>
                                <input type="password" name="password" autocomplete="new-password" minlength="8"
                                       class="form-control @error('password') is-invalid @enderror">
                                @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>
                        <div class="mb-0">
                            <label class="form-label">Konfirmasi password baru <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
                                <input type="password" name="password_confirmation" autocomplete="new-password" class="form-control">
                            </div>
                        </div>
                    </div>
                    <div class="card-footer bg-white py-3 d-flex justify-content-end">
                        <button class="btn btn-pos"><i class="bi bi-save me-1"></i> Simpan Password</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
