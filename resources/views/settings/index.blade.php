@extends('layouts.app')
@section('title', 'Pengaturan')

@section('content')
<div class="container-fluid px-0">
    <div class="row g-3 align-items-start">
        <div class="col-12 col-xl-8">
            <form action="{{ route('settings.update') }}" method="POST">
                @csrf

                {{-- GATEWAY --}}
                <div class="card mb-3">
                    <div class="card-header py-3">
                        <h6 class="mb-0"><i class="bi bi-hdd-network me-2" style="color:#0066cc;"></i>Gateway WhatsApp</h6>
                        <div class="small text-muted mt-1">Koneksi aplikasi ke layanan gateway WhatsApp.</div>
                    </div>
                    <div class="card-body p-3 p-lg-4">
                        <div class="row g-3">
                            <div class="col-12">
                                <label class="form-label">URL Gateway <span class="text-danger">*</span></label>
                                <div class="input-group has-validation">
                                    <span class="input-group-text"><i class="bi bi-link-45deg"></i></span>
                                    <input type="text" name="gateway_url" value="{{ old('gateway_url', $s['gateway_url']) }}"
                                           placeholder="http://127.0.0.1:3000"
                                           class="form-control @error('gateway_url') is-invalid @enderror">
                                    @error('gateway_url') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                            </div>
                            <div class="col-12 col-md-6">
                                <label class="form-label">API Key</label>
                                <div class="input-group has-validation">
                                    <span class="input-group-text"><i class="bi bi-key"></i></span>
                                    <input type="password" name="api_key" value=""
                                           autocomplete="new-password" spellcheck="false"
                                           placeholder="{{ $s['api_key'] !== '' ? '•••••••• (kosongkan jika tidak diubah)' : 'Tempel API_KEY dari file wa-gateway\\.env' }}"
                                           class="form-control @error('api_key') is-invalid @enderror">
                                    @error('api_key') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                                <div class="form-text">Nilai tersimpan tidak ditampilkan demi keamanan. Harus sama dengan <code>API_KEY</code> di file <code>wa-gateway/.env</code>.</div>
                            </div>
                            <div class="col-12 col-md-6">
                                <label class="form-label">Nomor WhatsApp Pengirim</label>
                                <div class="input-group has-validation">
                                    <span class="input-group-text"><i class="bi bi-whatsapp"></i></span>
                                    <input type="text" name="sender_number" value="{{ old('sender_number', $s['sender_number']) }}"
                                           placeholder="Contoh: 6281234567890"
                                           class="form-control @error('sender_number') is-invalid @enderror">
                                    @error('sender_number') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                                <div class="form-text">Nomor WA yang dipakai untuk mengirim (nomor yang terhubung di gateway).</div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- PENGIRIMAN --}}
                <div class="card mb-3">
                    <div class="card-header py-3">
                        <h6 class="mb-0"><i class="bi bi-shield-check me-2" style="color:#0066cc;"></i>Pengaturan Pengiriman (Anti-Blokir)</h6>
                        <div class="small text-muted mt-1">Atur jeda dan batas agar pengiriman lebih aman.</div>
                    </div>
                    <div class="card-body p-3 p-lg-4">
                        <div class="alert border-0 small mb-4" style="background:#eaf3fd; border:1px solid #c6ddf6 !important; color:#123f78;">
                            <div class="fw-semibold mb-1"><i class="bi bi-shield-exclamation me-1"></i>Penting untuk keamanan nomor</div>
                            <ul class="mb-0 ps-3">
                                <li>Jarak antar pesan dipilih <b>acak</b> antara delay minimal-maksimal (minimal 20 detik). Jangan turunkan.</li>
                                <li>Kirim hanya ke pelanggan yang memang membutuhkan informasi layanan (hindari spam/promosi massal ke nomor asing).</li>
                                <li>Batasi jumlah harian, gunakan isi pesan yang relevan &amp; personal (gunakan <code>{nama}</code>), dan naikkan volume secara bertahap.</li>
                                <li>Otomatisasi WhatsApp non-resmi tetap punya risiko pembatasan/blokir. Untuk kebutuhan resmi ber-volume besar, pertimbangkan <b>WhatsApp Business API resmi</b>.</li>
                            </ul>
                        </div>

                        <div class="row g-3">
                            <div class="col-12 col-md-6">
                                <label class="form-label">Delay minimal <span class="text-danger">*</span></label>
                                <div class="input-group has-validation">
                                    <input type="number" name="delay_min" min="20" value="{{ old('delay_min', $s['delay_min']) }}"
                                           placeholder="Contoh: 20"
                                           class="form-control @error('delay_min') is-invalid @enderror">
                                    <span class="input-group-text">detik</span>
                                    @error('delay_min') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                            </div>
                            <div class="col-12 col-md-6">
                                <label class="form-label">Delay maksimal <span class="text-danger">*</span></label>
                                <div class="input-group has-validation">
                                    <input type="number" name="delay_max" min="25" value="{{ old('delay_max', $s['delay_max']) }}"
                                           placeholder="Contoh: 40"
                                           class="form-control @error('delay_max') is-invalid @enderror">
                                    <span class="input-group-text">detik</span>
                                    @error('delay_max') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                            </div>

                            <div class="col-12 col-md-6">
                                <label class="form-label">Pesan per batch <span class="text-danger">*</span></label>
                                <div class="input-group has-validation">
                                    <input type="number" name="batch_size" min="1" value="{{ old('batch_size', $s['batch_size']) }}"
                                           placeholder="Contoh: 20"
                                           class="form-control @error('batch_size') is-invalid @enderror">
                                    <span class="input-group-text">pesan</span>
                                    @error('batch_size') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                            </div>
                            <div class="col-12 col-md-6">
                                <label class="form-label">Jeda antar batch <span class="text-danger">*</span></label>
                                <div class="input-group has-validation">
                                    <input type="number" name="batch_pause" min="0" value="{{ old('batch_pause', $s['batch_pause']) }}"
                                           placeholder="Contoh: 5"
                                           class="form-control @error('batch_pause') is-invalid @enderror">
                                    <span class="input-group-text">menit</span>
                                    @error('batch_pause') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                            </div>

                            <div class="col-12 col-md-6">
                                <label class="form-label">Batas pesan per hari <span class="text-danger">*</span></label>
                                <div class="input-group has-validation">
                                    <input type="number" name="daily_limit" min="1" value="{{ old('daily_limit', $s['daily_limit']) }}"
                                           placeholder="Contoh: 200"
                                           class="form-control @error('daily_limit') is-invalid @enderror">
                                    <span class="input-group-text">pesan</span>
                                    @error('daily_limit') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- OPSI --}}
                <div class="card mb-3">
                    <div class="card-header py-3">
                        <h6 class="mb-0"><i class="bi bi-sliders me-2" style="color:#0066cc;"></i>Opsi Lainnya</h6>
                    </div>
                    <div class="card-body p-3 p-lg-4">
                        <div class="p-3 rounded-3 border mb-3" style="background:#f8fafc;">
                            <div class="form-check form-switch mb-0">
                                <input type="checkbox" name="simulation_mode" value="1" id="sim" class="form-check-input"
                                       @checked(old('simulation_mode', $s['simulation_mode']) == '1')>
                                <label for="sim" class="form-check-label fw-semibold" style="color:#0a2554;">Mode simulasi</label>
                                <div class="form-text mt-1">Pesan tidak benar-benar dikirim. Cocok untuk uji coba alur pengiriman.</div>
                            </div>
                        </div>
                        <div class="p-3 rounded-3 border" style="background:#f8fafc;">
                            <div class="form-check form-switch mb-0">
                                <input type="checkbox" name="auto_start" value="1" id="auto" class="form-check-input"
                                       @checked(old('auto_start', $s['auto_start']) == '1')>
                                <label for="auto" class="form-check-label fw-semibold" style="color:#0a2554;">Jalankan gateway &amp; antrian otomatis</label>
                                <div class="form-text mt-1">Khusus Windows/Laragon. Dijalankan saat aplikasi dibuka (jendela minimized di taskbar).</div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="d-flex justify-content-start">
                    <button class="btn btn-pos px-4"><i class="bi bi-save me-1"></i> Simpan Pengaturan</button>
                </div>
            </form>
        </div>

        <div class="col-12 col-xl-4">
            <div class="card mb-3">
                <div class="card-header py-3">
                    <h6 class="mb-0"><i class="bi bi-plug me-2" style="color:#0066cc;"></i>Tes Koneksi</h6>
                </div>
                <div class="card-body p-3 p-lg-4">
                    <p class="small text-muted mb-3">Simpan pengaturan dulu, lalu cek apakah aplikasi bisa menghubungi gateway WhatsApp.</p>
                    <form action="{{ route('settings.test') }}" method="POST">
                        @csrf
                        <button class="btn btn-outline-pos w-100"><i class="bi bi-plug me-1"></i> Tes Koneksi Gateway</button>
                    </form>
                </div>
            </div>

            <div class="card">
                <div class="card-body p-3 p-lg-4">
                    <div class="d-flex gap-2">
                        <i class="bi bi-info-circle" style="color:#0088c2;"></i>
                        <div class="small text-muted">
                            <div class="fw-semibold mb-1" style="color:#0a2554;">Catatan</div>
                            Pengaturan ini berlaku untuk seluruh pengiriman pesan dari aplikasi POS KC Bantul 55700.
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
