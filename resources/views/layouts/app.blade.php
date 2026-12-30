<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') - {{ config('app.name') }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('css/velora.css') }}?v=6" rel="stylesheet">
    @stack('styles')
</head>
<body class="vl-body">
<div class="vl-shell">

    {{-- TOP BAR --}}
    <header class="vl-top">
        <a href="{{ route('dashboard') }}" class="vl-brand">
            <img src="{{ asset('images/logo-pos.png') }}" alt="Pos Indonesia">
            <span>
                <b>WA Layanan</b>
                <small>POS KC BANTUL 55700</small>
            </span>
        </a>

        <nav class="vl-nav" aria-label="Menu utama">
            <a href="{{ route('dashboard') }}" title="Dashboard"
               class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i class="bi bi-grid-1x2"></i><span class="vl-nav-label">Dashboard</span>
            </a>
            <a href="{{ route('contacts.index') }}" title="Kontak"
               class="{{ request()->routeIs('contacts.*') ? 'active' : '' }}">
                <i class="bi bi-person-lines-fill"></i><span class="vl-nav-label">Kontak</span>
            </a>
            <a href="{{ route('groups.index') }}" title="Grup Kontak"
               class="{{ request()->routeIs('groups.*') ? 'active' : '' }}">
                <i class="bi bi-collection"></i><span class="vl-nav-label">Grup Kontak</span>
            </a>
            <a href="{{ route('blast.create') }}" title="Kirim Pesan"
               class="{{ request()->routeIs('blast.*') ? 'active' : '' }}">
                <i class="bi bi-send"></i><span class="vl-nav-label">Kirim Pesan</span>
            </a>
            <a href="{{ route('campaigns.index') }}" title="Riwayat"
               class="{{ request()->routeIs('campaigns.*') ? 'active' : '' }}">
                <i class="bi bi-clock-history"></i><span class="vl-nav-label">Riwayat</span>
            </a>
            <a href="{{ route('whatsapp.index') }}" title="Koneksi WhatsApp"
               class="{{ request()->routeIs('whatsapp.*') ? 'active' : '' }}">
                <i class="bi bi-whatsapp"></i><span class="vl-nav-label">Koneksi WhatsApp</span>
            </a>
            @if (auth()->user()->isAdmin())
                <a href="{{ route('settings.index') }}" title="Pengaturan"
                   class="{{ request()->routeIs('settings.*') ? 'active' : '' }}">
                    <i class="bi bi-gear"></i><span class="vl-nav-label">Pengaturan</span>
                </a>
                <a href="{{ route('users.index') }}" title="Pengguna"
                   class="{{ request()->routeIs('users.*') ? 'active' : '' }}">
                    <i class="bi bi-people"></i><span class="vl-nav-label">Pengguna</span>
                </a>
            @endif
            <a href="{{ route('help.index') }}" title="Bantuan"
               class="{{ request()->routeIs('help.*') ? 'active' : '' }}">
                <i class="bi bi-question-circle"></i><span class="vl-nav-label">Bantuan</span>
            </a>
        </nav>

        <div class="vl-user">
            <div class="who">
                <b>{{ auth()->user()->name }}</b>
                <span>{{ auth()->user()->roleLabel() }}</span>
            </div>
            <a href="{{ route('password.edit') }}" class="vl-user-btn {{ request()->routeIs('password.*') ? 'is-active' : '' }}"
               title="Ganti Password" aria-label="Ganti Password">
                <i class="bi bi-key"></i>
            </a>
            <span class="vl-avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span>
            <form action="{{ route('logout') }}" method="POST" class="m-0"
                  data-confirm="Yakin ingin keluar dari aplikasi?"
                  data-confirm-title="Konfirmasi Logout"
                  data-confirm-button="Ya, keluar"
                  data-confirm-class="btn-danger">
                @csrf
                <button type="submit" title="Keluar" aria-label="Keluar"><i class="bi bi-box-arrow-right"></i></button>
            </form>
        </div>
    </header>

    {{-- JUDUL HALAMAN --}}
    <div class="vl-head">
        <div>
            <span class="vl-live"><i></i>{{ now()->format('d M Y, H:i') }}</span>
            <h1 class="vl-title">@hasSection('heading')@yield('heading')@else @yield('title', 'Dashboard') @endif</h1>
            <p class="vl-sub">@hasSection('subtitle')@yield('subtitle')@else Layanan pesan WhatsApp internal - POS KC Bantul 55700 @endif</p>
        </div>
        @hasSection('page_actions')
            <div class="vl-actions">@yield('page_actions')</div>
        @endif
    </div>

    <main class="vl-main">
        @yield('content')
    </main>

    <footer class="vl-footer">
        &copy; {{ date('Y') }} POS KC Bantul 55700 &middot; WA Layanan &middot; Gunakan secara bijak sesuai kebijakan WhatsApp.
    </footer>
</div>

{{-- MODAL NOTIFIKASI --}}
<div class="modal fade" id="alertModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content shadow">
            <div class="modal-body text-center p-4">
                <div id="alertIcon" class="mb-2" style="font-size:3rem; line-height:1"></div>
                <h5 id="alertTitle" class="mb-2"></h5>
                <p id="alertMessage" class="text-muted mb-4" style="white-space:pre-line"></p>
                <button type="button" class="btn btn-pos px-4" data-bs-dismiss="modal">OK</button>
            </div>
        </div>
    </div>
</div>

{{-- MODAL KONFIRMASI --}}
<div class="modal fade" id="confirmModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content shadow">
            <div class="modal-body text-center p-4">
                <div id="confirmIcon" class="mb-2 text-warning" style="font-size:3rem; line-height:1">
                    <i class="bi bi-question-circle-fill"></i>
                </div>
                <h5 id="confirmTitle" class="mb-2">Konfirmasi</h5>
                <p id="confirmMessage" class="text-muted mb-4" style="white-space:pre-line"></p>
                <div class="d-flex gap-2 justify-content-center">
                    <button type="button" class="btn btn-light px-4" data-bs-dismiss="modal">Batal</button>
                    <button type="button" class="btn btn-success px-4" id="confirmOk">Ya, lanjutkan</button>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
(function () {
    const ICONS = {
        success: ['bi-check-circle-fill', 'text-success', 'Berhasil'],
        error:   ['bi-x-circle-fill', 'text-danger', 'Gagal'],
        warning: ['bi-exclamation-triangle-fill', 'text-warning', 'Perhatian'],
        info:    ['bi-info-circle-fill', 'text-primary', 'Informasi'],
    };

    // Notifikasi: alertModal('Pesan', 'success|error|warning|info', 'Judul opsional')
    window.alertModal = function (message, type = 'success', title = null) {
        const [icon, color, defTitle] = ICONS[type] || ICONS.info;
        const el = document.getElementById('alertModal');
        document.getElementById('alertIcon').className = 'mb-2 ' + color;
        document.getElementById('alertIcon').innerHTML = '<i class="bi ' + icon + '"></i>';
        document.getElementById('alertTitle').textContent = title || defTitle;
        document.getElementById('alertMessage').textContent = message;
        bootstrap.Modal.getOrCreateInstance(el).show();
    };

    // Persetujuan: confirmModal({title, message, confirmText, confirmClass, onConfirm})
    window.confirmModal = function (opt) {
        const el = document.getElementById('confirmModal');
        const ok = document.getElementById('confirmOk');
        document.getElementById('confirmTitle').textContent = opt.title || 'Konfirmasi';
        document.getElementById('confirmMessage').textContent = opt.message || '';
        ok.textContent = opt.confirmText || 'Ya, lanjutkan';
        ok.className = 'btn px-4 ' + (opt.confirmClass || 'btn-pos');
        ok.onclick = function () {
            bootstrap.Modal.getOrCreateInstance(el).hide();
            if (opt.onConfirm) opt.onConfirm();
        };
        bootstrap.Modal.getOrCreateInstance(el).show();
    };

    // Form dengan atribut data-confirm otomatis meminta persetujuan lewat modal
    document.addEventListener('submit', function (e) {
        const form = e.target;
        if (!form.dataset || !form.dataset.confirm) return;
        e.preventDefault();
        window.confirmModal({
            title: form.dataset.confirmTitle || 'Konfirmasi',
            message: form.dataset.confirm,
            confirmText: form.dataset.confirmButton || 'Ya, lanjutkan',
            confirmClass: form.dataset.confirmClass || 'btn-danger',
            onConfirm: function () { form.submit(); },
        });
    });

    // Pesan dari server (flash) ditampilkan sebagai modal
    document.addEventListener('DOMContentLoaded', function () {
        @if (session('success'))
            window.alertModal(@json(session('success')), 'success');
        @elseif (session('error'))
            window.alertModal(@json(session('error')), 'error');
        @endif
    });
})();
</script>
<script src="{{ asset('js/velora.js') }}?v=2"></script>
@stack('scripts')
<script>
(function () {
    var top = document.querySelector('.vl-top');
    function cek() { top.classList.toggle('is-stuck', window.scrollY > 4); }
    window.addEventListener('scroll', cek, { passive: true });
    cek();
})();
</script>
</body>
</html>
