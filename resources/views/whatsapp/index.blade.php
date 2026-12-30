@extends('layouts.app')
@section('title', 'Koneksi WhatsApp')

@section('content')
<div class="container-fluid px-0">
    <div class="row g-3">
        <div class="col-12 col-lg-5">
            <div class="card h-100">
                <div class="card-header py-3 d-flex justify-content-between align-items-center gap-2">
                    <h6 class="mb-0"><i class="bi bi-whatsapp me-2" style="color:#1f8f5f;"></i>Koneksi Perangkat</h6>
                    <span id="badge" class="badge bg-secondary">memuat...</span>
                </div>
                <div class="card-body p-4 text-center">
                    <div class="mx-auto mb-3 rounded-circle d-flex align-items-center justify-content-center" style="width:72px;height:72px;background:#e8f1fc;color:#0a2554;">
                        <i class="bi bi-whatsapp fs-2"></i>
                    </div>
                    <div id="info" class="small text-muted mb-3">Memeriksa status koneksi...</div>

                    <div class="p-3 rounded-3 border bg-light mb-3">
                        <img id="qr" class="img-fluid d-none mx-auto" alt="QR WhatsApp" style="max-width:260px; border-radius:8px;">
                        <div id="qrhelp" class="small text-muted d-none mt-3">
                            Buka WhatsApp di HP &rarr; <b>Perangkat tertaut</b> &rarr; <b>Tautkan perangkat</b>, lalu scan QR ini.
                        </div>
                        <div id="qrplaceholder" class="text-muted small py-4">
                            <i class="bi bi-qr-code fs-1 d-block mb-2" style="color:#b3c9e8;"></i>
                            QR akan muncul di sini jika perlu scan.
                        </div>
                    </div>

                    @if (auth()->user()->isAdmin())
                        <div class="d-flex gap-2 justify-content-center flex-wrap">
                            <form action="{{ route('whatsapp.restart') }}" method="POST">
                                @csrf
                                <button class="btn btn-outline-secondary"><i class="bi bi-arrow-repeat me-1"></i>Mulai ulang</button>
                            </form>
                            <form action="{{ route('whatsapp.logout') }}" method="POST"
                                  data-confirm="Logout dari WhatsApp? Kamu perlu scan QR lagi untuk menghubungkan."
                                  data-confirm-title="Logout WhatsApp" data-confirm-button="Ya, logout">
                                @csrf
                                <button class="btn btn-outline-danger"><i class="bi bi-box-arrow-right me-1"></i>Logout WhatsApp</button>
                            </form>
                            <form action="{{ route('whatsapp.reset-session') }}" method="POST"
                                  data-confirm="Reset sesi WhatsApp? Ini akan menghapus sesi lokal yang tersimpan dan meminta scan QR ulang. Gunakan jika status terus 'memproses autentikasi'."
                                  data-confirm-title="Reset Sesi WhatsApp" data-confirm-button="Ya, reset" data-confirm-class="btn-danger">
                                @csrf
                                <button class="btn btn-outline-warning text-dark"><i class="bi bi-eraser me-1"></i>Reset sesi (scan ulang)</button>
                            </form>
                        </div>
                    @else
                        <div class="small text-muted"><i class="bi bi-info-circle me-1"></i>Restart, logout, dan reset sesi hanya dapat dilakukan Administrator.</div>
                    @endif
                </div>
            </div>
        </div>

        @if (auth()->user()->isAdmin())
        <div class="col-12 col-lg-7">
            <div class="card h-100">
                <div class="card-header py-3">
                    <h6 class="mb-0"><i class="bi bi-send me-2" style="color:#0066cc;"></i>Kirim Pesan Tes</h6>
                    <div class="small text-muted mt-1">Gunakan fitur ini untuk memastikan koneksi WhatsApp berfungsi.</div>
                </div>
                <div class="card-body p-3 p-lg-4">
                    <form action="{{ route('whatsapp.test-send') }}" method="POST"
                          data-confirm="Kirim pesan tes ke nomor ini?"
                          data-confirm-title="Kirim Pesan Tes" data-confirm-button="Ya, kirim" data-confirm-class="btn-pos">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">Nomor tujuan <span class="text-danger">*</span></label>
                            <div class="input-group has-validation">
                                <span class="input-group-text"><i class="bi bi-telephone"></i></span>
                                <input type="text" name="phone" value="{{ old('phone') }}" placeholder="Contoh: 08123456789"
                                       class="form-control @error('phone') is-invalid @enderror">
                                @error('phone') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="form-text">Gunakan nomor WhatsApp aktif untuk uji coba.</div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Pesan <span class="text-danger">*</span></label>
                            <textarea name="message" rows="4" placeholder="Contoh: Halo Bapak/Ibu, ini pesan layanan dari POS KC Bantul 55700."
                                      class="form-control @error('message') is-invalid @enderror">{{ old('message') }}</textarea>
                            @error('message') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="d-flex justify-content-end">
                            <button class="btn btn-pos"><i class="bi bi-send me-1"></i>Kirim Pesan Tes</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        @endif
    </div>
</div>
@endsection

@push('scripts')
<script>
const labels = {
    ready: ['Terhubung', 'success'],
    qr: ['Menunggu scan QR', 'warning'],
    authenticating: ['Memproses autentikasi...', 'info'],
    starting: ['Gateway sedang memulai...', 'secondary'],
    disconnected: ['Terputus', 'danger'],
    error: ['Error', 'danger'],
    offline: ['Gateway mati', 'danger'],
    unauthorized: ['API key salah', 'danger'],
};

const placeholder = document.getElementById('qrplaceholder');
const placeholderDefault = placeholder.innerHTML;

async function refresh() {
    try {
        const r = await fetch('{{ route('whatsapp.status') }}', { headers: { 'Accept': 'application/json' } });
        const s = await r.json();
        const [text, color] = labels[s.status] || [s.status, 'secondary'];
        const isReady = s.status === 'ready';

        document.getElementById('badge').textContent = text;
        document.getElementById('badge').className = 'badge bg-' + color;
        document.getElementById('info').textContent =
            isReady ? `${s.name || ''} (${s.number || '-'})` : (s.error || s.message || 'Status: ' + s.status);

        const qr = document.getElementById('qr');
        qr.classList.toggle('d-none', !s.qr);
        document.getElementById('qrhelp').classList.toggle('d-none', !s.qr);
        if (isReady) {
            placeholder.innerHTML = '<div class="text-success fw-semibold"><i class="bi bi-check-circle-fill me-1"></i>WhatsApp sudah terhubung</div><div class="small text-muted mt-1">Tidak perlu scan QR.</div>';
        } else {
            placeholder.innerHTML = placeholderDefault;
        }
        placeholder.classList.toggle('d-none', !!s.qr || isReady);
        if (s.qr) qr.src = s.qr;
    } catch (e) {
        document.getElementById('badge').textContent = 'Gagal memuat';
        document.getElementById('badge').className = 'badge bg-danger';
    }
}
refresh();
setInterval(refresh, 3000);
</script>
@endpush

