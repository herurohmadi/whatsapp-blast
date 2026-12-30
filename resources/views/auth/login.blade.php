<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk - {{ config('app.name') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('css/velora.css') }}?v=5" rel="stylesheet">
</head>
<body class="vl-auth">
<div class="container min-vh-100 d-flex align-items-center justify-content-center py-4">
    <div class="vl-login">
        <div class="row g-4 align-items-center">
            <div class="col-lg-6">
                <div class="brand-panel">
                    <img src="{{ asset('images/logo-pos.png') }}" alt="Pos Indonesia" class="logo">
                    <h1>WA Layanan<br>POS KC Bantul 55700</h1>
                    <p>Sistem pengiriman pesan WhatsApp untuk layanan pelanggan Kantor Pos.</p>

                    <div class="mt-4">
                        <div class="feature">
                            <i class="bi bi-shield-check"></i>
                            <span>Pengiriman bertahap dengan jeda acak untuk menjaga keamanan nomor.</span>
                        </div>
                        <div class="feature">
                            <i class="bi bi-people"></i>
                            <span>Kelola kontak pelanggan dan kirim informasi layanan dengan rapi.</span>
                        </div>
                        <div class="feature">
                            <i class="bi bi-clock-history"></i>
                            <span>Pantau riwayat pengiriman pesan secara transparan.</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="card login-card">
                    <div class="card-body">
                        <div class="mb-4">
                            <span class="vl-chip is-info" style="background:#e0eefc;color:#0052a3;"><i class="bi bi-lock"></i>Akses internal</span>
                            <h4 class="mt-3 mb-1" style="color:#0a2554; font-weight:600;">Masuk ke Aplikasi</h4>
                            <p class="text-muted mb-0 small">Gunakan akun petugas untuk melanjutkan.</p>
                        </div>

                        <form action="{{ route('login.process') }}" method="POST">
                            @csrf

                            <div class="mb-3">
                                <label class="form-label">Email</label>
                                <div class="input-group has-validation">
                                    <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                                    <input type="email" name="email" value="{{ old('email') }}" placeholder="nama@kantorpos.local"
                                           class="form-control @error('email') is-invalid @enderror" autofocus autocomplete="username">
                                    @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Password</label>
                                <div class="input-group has-validation">
                                    <span class="input-group-text"><i class="bi bi-lock"></i></span>
                                    <input type="password" name="password" placeholder="Masukkan password"
                                           class="form-control @error('password') is-invalid @enderror" autocomplete="current-password">
                                    @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                            </div>

                            <div class="d-flex justify-content-between align-items-center mb-4">
                                <div class="form-check">
                                    <input type="checkbox" name="remember" id="remember" class="form-check-input">
                                    <label for="remember" class="form-check-label small">Ingat saya</label>
                                </div>
                            </div>

                            <button type="submit" class="btn btn-pos w-100">
                                <i class="bi bi-box-arrow-in-right me-1"></i> Masuk
                            </button>
                        </form>

                        <div class="small-note text-center mt-4">
                            &copy; {{ date('Y') }} POS KC Bantul 55700
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
(function () {
    const loginUrl = '{{ route('login') }}';

    // Timpa entri history saat ini supaya tombol Back tidak kembali ke halaman setelah logout
    try { history.replaceState({ page: 'login' }, '', loginUrl); } catch (e) {}

    // Jika halaman login dipulihkan dari bfcache (tombol Back), paksa muat ulang
    window.addEventListener('pageshow', function (e) {
        if (e.persisted) window.location.replace(loginUrl);
    });

    // Pengaman tambahan: setiap navigasi kembali, tetap arahkan ke halaman login
    window.addEventListener('popstate', function () {
        window.location.replace(loginUrl);
    });
})();
</script>
</body>
</html>
