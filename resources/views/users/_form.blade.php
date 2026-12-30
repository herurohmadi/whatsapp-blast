<div class="row g-3">
    <div class="col-12 col-md-6">
        <label class="form-label">Nama <span class="text-danger">*</span></label>
        <div class="input-group has-validation">
            <span class="input-group-text"><i class="bi bi-person"></i></span>
            <input type="text" name="name" value="{{ old('name', $user->name ?? '') }}" maxlength="100"
                   class="form-control @error('name') is-invalid @enderror">
            @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
    </div>

    <div class="col-12 col-md-6">
        <label class="form-label">Email <span class="text-danger">*</span></label>
        <div class="input-group has-validation">
            <span class="input-group-text"><i class="bi bi-envelope"></i></span>
            <input type="email" name="email" value="{{ old('email', $user->email ?? '') }}" maxlength="255"
                   class="form-control @error('email') is-invalid @enderror">
            @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
    </div>

    <div class="col-12 col-md-6">
        <label class="form-label">Role <span class="text-danger">*</span></label>
        <div class="input-group has-validation">
            <span class="input-group-text"><i class="bi bi-shield-lock"></i></span>
            <select name="role" class="form-select @error('role') is-invalid @enderror">
                @foreach ($roles as $value => $label)
                    <option value="{{ $value }}" @selected(old('role', $user->role ?? 'operator') === $value)>{{ $label }}</option>
                @endforeach
            </select>
            @error('role') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="form-text">Operator: kontak, blast, riwayat. Administrator: semua akses termasuk pengaturan, pengguna, dan hapus riwayat.</div>
    </div>

    <div class="col-12">
        <label class="form-label">Password {{ isset($user) ? '(kosongkan jika tidak diubah)' : '' }} @unless(isset($user))<span class="text-danger">*</span>@endunless</label>
        <div class="row g-2">
            <div class="col-12 col-md-6">
                <div class="input-group has-validation">
                    <span class="input-group-text"><i class="bi bi-lock"></i></span>
                    <input type="password" name="password" autocomplete="new-password" minlength="8" placeholder="Password baru"
                           class="form-control @error('password') is-invalid @enderror">
                    @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="form-text">Minimal 8 karakter.</div>
            </div>
            <div class="col-12 col-md-6">
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
                    <input type="password" name="password_confirmation" autocomplete="new-password" placeholder="Ulangi password"
                           class="form-control">
                </div>
            </div>
        </div>
    </div>
</div>
