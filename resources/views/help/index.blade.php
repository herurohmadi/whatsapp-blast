@extends('layouts.app')

@section('title', 'Bantuan')
@section('heading', 'Pusat Bantuan')
@section('subtitle', 'Panduan lengkap, langkah demi langkah, dan troubleshooting WA Layanan POS KC Bantul 55700.')

@section('page_actions')
    <a href="#panduan-cepat" class="vl-btn-ghost"><i class="bi bi-rocket-takeoff me-1"></i>Panduan cepat</a>
    <a href="#kontak" class="vl-btn-solid">
        <i class="bi bi-headset me-1"></i>Butuh bantuan
        <span class="plus"><i class="bi bi-arrow-right"></i></span>
    </a>
@endsection

@push('styles')
<style>
    .help-page [hidden] { display: none !important; }
    .help-page .help-section { scroll-margin-top: 120px; }
    .help-sidebar { position: sticky; top: 96px; }
    .help-search-box { border-bottom: 1px solid var(--vl-line); background: rgba(234, 243, 253, .55); border-radius: var(--vl-radius) var(--vl-radius) 0 0; }
    .help-search-box .form-control { font-size: .86rem; }
    .help-nav { display: flex; flex-direction: column; gap: .15rem; }
    .help-nav a {
        display: flex; align-items: center; gap: .7rem; padding: .6rem .75rem; border-radius: 12px;
        color: var(--vl-ink-2); text-decoration: none; font-size: .84rem; font-weight: 500;
        transition: background .15s, color .15s;
    }
    .help-nav a i { width: 20px; text-align: center; color: var(--vl-teal); }
    .help-nav a:hover { background: #eaf3fd; color: var(--vl-teal-deep); }
    .help-nav a.is-active { background: var(--vl-mint); color: var(--vl-teal-deep); font-weight: 600; }
    .help-nav small { margin-left: auto; color: var(--vl-muted); font-size: .7rem; }
    .help-hero {
        border-radius: 20px; padding: 1.25rem 1.35rem; color: #fff;
        background: radial-gradient(ellipse 320px 200px at 100% 0%, rgba(0, 200, 255, .45), transparent 70%),
                    linear-gradient(145deg, #061a45, #0a4a9c 60%, #0066cc);
        border: 1px solid rgba(255, 255, 255, .22);
    }
    .help-hero h2 { font-size: 1.15rem; font-weight: 600; margin: 0 0 .35rem; }
    .help-hero p { font-size: .86rem; color: rgba(255, 255, 255, .82); margin: 0; max-width: 72ch; }
    .help-hero .help-hero-tags { display: flex; flex-wrap: wrap; gap: .4rem; margin-top: .9rem; }
    .help-hero .help-hero-tags span {
        font-size: .7rem; padding: .25rem .65rem; border-radius: 999px;
        background: rgba(255, 255, 255, .14); border: 1px solid rgba(255, 255, 255, .28);
    }
    .help-metrics { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: .6rem; margin-top: 1rem; }
    @media (min-width: 576px) { .help-metrics { grid-template-columns: repeat(3, minmax(0, 1fr)); } }
    .help-metric { padding: .7rem .85rem; border-radius: 14px; background: rgba(255, 255, 255, .85); border: 1px solid var(--vl-line); min-width: 0; }
    .help-metric span { display: block; font-size: .7rem; color: var(--vl-muted); }
    .help-metric b { display: block; font-size: .86rem; margin-top: 2px; color: var(--vl-ink); overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
    .help-section-title { display: flex; align-items: flex-start; gap: .75rem; }
    .help-section-title .vl-ico { width: 42px; height: 42px; border-radius: 13px; }
    .help-section-title h5 { font-size: 1rem; font-weight: 600; margin: 0; color: var(--vl-ink); }
    .help-section-title p { margin: 2px 0 0; font-size: .78rem; color: var(--vl-muted); }
    .help-step {
        display: flex; gap: .9rem; padding: .95rem 0; border-bottom: 1px dashed var(--vl-line);
    }
    .help-step:last-child { border-bottom: 0; padding-bottom: 0; }
    .help-step:first-child { padding-top: .25rem; }
    .help-step-num {
        width: 32px; height: 32px; flex: 0 0 32px; border-radius: 50%; display: inline-flex; align-items: center; justify-content: center;
        background: linear-gradient(145deg, var(--vl-teal-2), var(--vl-teal-deep)); color: #fff; font-size: .82rem; font-weight: 700;
    }
    .help-step h6 { font-size: .9rem; font-weight: 600; margin: 0 0 .2rem; color: var(--vl-ink); }
    .help-step p { font-size: .82rem; color: var(--vl-muted); margin: 0 0 .35rem; line-height: 1.55; }
    .help-step ul { font-size: .8rem; color: var(--vl-ink-2); margin: .35rem 0 0; padding-left: 1.1rem; line-height: 1.6; }
    .help-inline-link { font-size: .78rem; font-weight: 600; text-decoration: none; display: inline-flex; align-items: center; gap: .25rem; }
    .help-inline-link:hover { text-decoration: underline; }
    .help-code {
        display: block; margin: .5rem 0; padding: .75rem .9rem; border-radius: 12px; font-size: .78rem; line-height: 1.5;
        background: #f2f7fd; border: 1px solid #cbdcf2; color: #134a80; white-space: pre-wrap; word-break: break-word;
    }
    .help-note {
        margin-top: .6rem; padding: .65rem .8rem; border-radius: 12px; font-size: .78rem; line-height: 1.55;
        background: #eaf3fd; border: 1px solid #c6ddf6; color: #123f78;
    }
    .help-note.is-warning { background: var(--vl-amber-soft); border-color: #f2dba6; color: #8a5f12; }
    .help-note.is-success { background: var(--vl-green-soft); border-color: #bfe8d6; color: #1a7a55; }
    .help-faq-toolbar { display: flex; flex-wrap: wrap; align-items: center; gap: .5rem; }
    .help-faq-group-title {
        display: flex; align-items: center; gap: .55rem; font-size: .86rem; font-weight: 600; color: var(--vl-teal-deep);
        margin: 0 0 .6rem;
    }
    .help-faq-group-title::after { content: ""; flex: 1; height: 1px; background: var(--vl-line); }
    .help-faq-item { border-radius: 14px !important; overflow: hidden; border-color: #d8e6f8 !important; margin-bottom: .45rem; }
    .help-faq-item .accordion-button {
        font-size: .84rem; font-weight: 600; color: var(--vl-ink); padding: .8rem 1rem; background: rgba(255, 255, 255, .72);
        box-shadow: none !important;
    }
    .help-faq-item .accordion-button:not(.collapsed) { background: var(--vl-mint); color: var(--vl-teal-deep); }
    .help-faq-item .accordion-button:hover { background: #f2f7fd; }
    .help-faq-item .accordion-button::after { width: 1rem; height: 1rem; background-size: 1rem; }
    .help-faq-item .accordion-body { font-size: .82rem; line-height: 1.65; color: var(--vl-ink-2); background: rgba(255, 255, 255, .8); padding: 1rem; }
    .help-faq-item .accordion-body p:last-child, .help-faq-item .accordion-body ul:last-child { margin-bottom: 0; }
    .help-faq-item .accordion-body ul { padding-left: 1.15rem; margin: .4rem 0 .6rem; }
    .help-faq-item .accordion-body code { color: #0a5fa8; background: #e8f1fc; border-radius: 6px; padding: .05rem .3rem; font-size: .78rem; }
    .help-empty { text-align: center; padding: 2rem 1rem; color: var(--vl-muted); font-size: .86rem; }
    .help-tbl { font-size: .8rem; }
    .help-tbl th { font-size: .72rem; text-transform: none; letter-spacing: .01em; }
    .help-tbl td { line-height: 1.55; vertical-align: top; }
    .help-tbl code { color: #0a5fa8; background: #e8f1fc; border-radius: 6px; padding: .05rem .3rem; font-size: .76rem; }
    .help-kv { display: grid; grid-template-columns: minmax(130px, 1fr) 2fr; gap: .4rem .8rem; font-size: .82rem; }
    .help-kv dt { color: var(--vl-muted); font-weight: 500; }
    .help-kv dd { margin: 0; color: var(--vl-ink); }
    .help-callout {
        display: flex; gap: .9rem; padding: 1rem; border-radius: 16px;
        background: linear-gradient(145deg, #eaf3fd, #f7fbff); border: 1px solid #c6ddf6;
    }
    .help-callout .vl-ico { flex: 0 0 42px; }
    .help-callout h6 { font-size: .9rem; font-weight: 600; margin: 0 0 .2rem; color: var(--vl-ink); }
    .help-callout p { font-size: .8rem; color: var(--vl-muted); margin: 0; line-height: 1.6; }
    @media (max-width: 991.98px) {
        .help-sidebar { position: static; }
        .help-nav { flex-direction: row; overflow-x: auto; padding-bottom: .35rem; }
        .help-nav a { white-space: nowrap; }
        .help-nav small { display: none; }
    }
</style>
@endpush

@php
    $waKey = $waStatus['status'] ?? 'unknown';
    $waLabels = [
        'ready'          => ['Terhubung', 'success', 'bi-check-circle-fill'],
        'qr'             => ['Menunggu scan QR', 'warning', 'bi-qr-code'],
        'authenticating' => ['Memproses autentikasi', 'info', 'bi-hourglass-split'],
        'starting'       => ['Gateway memulai', 'secondary', 'bi-play-circle'],
        'disconnected'   => ['Terputus', 'danger', 'bi-wifi-off'],
        'error'          => ['Error gateway', 'danger', 'bi-exclamation-octagon-fill'],
        'offline'        => ['Gateway mati', 'danger', 'bi-power'],
        'unauthorized'   => ['API key salah', 'danger', 'bi-key'],
    ];
    [$waText, $waColor, $waIcon] = $waLabels[$waKey] ?? ['Tidak diketahui', 'secondary', 'bi-question-circle'];
    $simActive  = (string) ($settings['simulation_mode'] ?? '0') === '1';
    $autoActive = (string) ($settings['auto_start'] ?? '0') === '1';
@endphp

@section('content')
<div class="container-fluid px-0 help-page">
    <div class="row g-3 align-items-start">

        {{-- SIDEBAR --}}
        <div class="col-12 col-xl-3">
            <div class="card help-sidebar">
                <div class="card-body p-0">
                    <div class="help-search-box p-3">
                        <label class="form-label small mb-1" for="helpSearch">Cari di FAQ</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-search"></i></span>
                            <input type="search" id="helpSearch" class="form-control" placeholder="Contoh: QR, kuota, gagal...">
                            <button type="button" id="helpSearchClear" class="btn btn-light border d-none" title="Hapus pencarian" aria-label="Hapus pencarian">
                                <i class="bi bi-x"></i>
                            </button>
                        </div>
                        <div id="faqCount" class="form-text mt-2">41 pertanyaan</div>
                    </div>
                    <nav class="help-nav p-2" aria-label="Daftar isi bantuan">
                        <a href="#ringkasan" class="is-active"><i class="bi bi-grid-1x2"></i>Ringkasan <small>01</small></a>
                        <a href="#panduan-cepat"><i class="bi bi-rocket-takeoff"></i>Panduan cepat <small>02</small></a>
                        <a href="#modul"><i class="bi bi-menu-button-wide"></i>Peta modul <small>03</small></a>
                        <a href="#faq"><i class="bi bi-question-circle"></i>FAQ <small>04</small></a>
                        <a href="#status"><i class="bi bi-clipboard-check"></i>Memahami status <small>05</small></a>
                        <a href="#troubleshooting"><i class="bi bi-tools"></i>Troubleshooting <small>06</small></a>
                        <a href="#glosarium"><i class="bi bi-journal-bookmark"></i>Glosarium <small>07</small></a>
                        <a href="#kontak"><i class="bi bi-headset"></i>Hubungi admin <small>08</small></a>
                    </nav>
                </div>
            </div>
        </div>

        {{-- KONTEN --}}
        <div class="col-12 col-xl-9">

            {{-- RINGKASAN --}}
            <section id="ringkasan" class="help-section card mb-3">
                <div class="card-body p-3 p-lg-4">
                    <div class="help-hero">
                        <h2><i class="bi bi-life-preserver me-2"></i>Selamat datang di Pusat Bantuan</h2>
                        <p>
                            Halaman ini merangkum seluruh alur kerja WA Layanan: dari menyiapkan gateway,
                            menghubungkan WhatsApp, mengelola kontak, mengirim pesan bertahap, sampai membaca
                            status pengiriman. Gunakan pencarian di samping untuk menemukan jawaban spesifik.
                        </p>
                        <div class="help-hero-tags">
                            <span><i class="bi bi-search me-1"></i>FAQ dapat dicari</span>
                            <span><i class="bi bi-list-ol me-1"></i>Panduan langkah demi langkah</span>
                            <span><i class="bi bi-shield-check me-1"></i>Tips anti-blokir</span>
                            <span><i class="bi bi-gear me-1"></i>Konfigurasi terkini</span>
                        </div>
                    </div>

                    <div class="help-metrics">
                        <div class="help-metric">
                            <span>Koneksi WhatsApp</span>
                            <b class="text-{{ $waColor }}"><i class="bi {{ $waIcon }} me-1"></i>{{ $waText }}</b>
                        </div>
                        <div class="help-metric">
                            <span>Sisa kuota hari ini</span>
                            <b>{{ $remaining }} pesan nyata</b>
                        </div>
                        <div class="help-metric">
                            <span>Jarak antar pesan</span>
                            <b>{{ (int) ($settings['delay_min'] ?? 20) }}–{{ (int) ($settings['delay_max'] ?? 60) }} detik</b>
                        </div>
                        <div class="help-metric">
                            <span>Batch / jeda</span>
                            <b>{{ (int) ($settings['batch_size'] ?? 20) }} pesan / {{ (int) ($settings['batch_pause'] ?? 5) }} menit</b>
                        </div>
                        <div class="help-metric">
                            <span>Mode simulasi</span>
                            <b>{{ $simActive ? 'AKTIF (tidak mengirim)' : 'Nonaktif (kirim nyata)' }}</b>
                        </div>
                        <div class="help-metric">
                            <span>Auto-start layanan</span>
                            <b>{{ $autoActive ? 'Aktif' : 'Nonaktif' }}</b>
                        </div>
                    </div>

                    <div class="help-note mt-3 mb-0">
                        <i class="bi bi-info-circle me-1"></i>
                        Ringkasan di atas dibaca langsung dari pengaturan aplikasi saat halaman dibuka.
                        API key sengaja tidak ditampilkan lengkap di sini. Jika nilainya tidak sesuai, ubah di
                        <a href="{{ route('settings.index') }}" class="help-inline-link">Menu Pengaturan <i class="bi bi-arrow-right"></i></a>.
                    </div>
                </div>
            </section>

            {{-- PANDUAN CEPAT --}}
            <section id="panduan-cepat" class="help-section card mb-3">
                <div class="card-header py-3">
                    <div class="help-section-title">
                        <span class="vl-ico ico-teal"><i class="bi bi-rocket-takeoff"></i></span>
                        <div>
                            <h5>Panduan cepat: dari nol sampai pesan terkirim</h5>
                            <p>Ikuti enam langkah berikut untuk pertama kali menggunakan aplikasi.</p>
                        </div>
                    </div>
                </div>
                <div class="card-body p-3 p-lg-4">

                    <div class="help-step">
                        <span class="help-step-num">1</span>
                        <div>
                            <h6>Pastikan gateway dan antrian berjalan</h6>
                            <p>
                                Aplikasi memakai dua layanan pendukung: <b>gateway WhatsApp</b> (Node.js) dan
                                <b>queue worker</b> (Laravel) yang mengirim pesan satu per satu. Pada Windows/Laragon,
                                keduanya dapat dijalankan otomatis saat halaman dibuka bila opsi <code>auto_start</code> aktif.
                            </p>
                            <ul>
                                <li>Jika belum otomatis, jalankan <code>start-gateway.bat</code> di folder <code>wa-gateway</code> dan <code>start-queue.bat</code> di folder aplikasi.</li>
                                <li>Cek hasilnya di menu <a href="{{ route('whatsapp.index') }}" class="help-inline-link">Koneksi WhatsApp <i class="bi bi-arrow-right"></i></a>.</li>
                            </ul>
                        </div>
                    </div>

                    <div class="help-step">
                        <span class="help-step-num">2</span>
                        <div>
                            <h6>Samakan API key aplikasi dan gateway</h6>
                            <p>
                                Nilai <code>API_KEY</code> di <code>wa-gateway/.env</code> harus <b>persis sama</b> dengan
                                kolom API Key di Pengaturan. Jika berbeda, semua permintaan akan ditolak dengan status 401.
                            </p>
                            <ul>
                                <li>Ubah API key di file <code>.env</code> gateway, lalu restart gateway agar terbaca ulang.</li>
                                <li>Tempel kunci yang sama di Pengaturan, simpan, lalu klik <b>Tes Koneksi Gateway</b>.</li>
                            </ul>
                        </div>
                    </div>

                    <div class="help-step">
                        <span class="help-step-num">3</span>
                        <div>
                            <h6>Hubungkan nomor WhatsApp</h6>
                            <p>
                                Buka menu Koneksi WhatsApp. Jika QR muncul, pindai dari HP melalui
                                <b>WhatsApp → Perangkat tertaut → Tautkan perangkat</b>. Tunggu hingga badge berubah menjadi
                                <span class="badge bg-success">Terhubung</span> dan nama/nomor perangkat tampil.
                            </p>
                            <ul>
                                <li>QR bersifat sementara. Muat ulang halaman jika gambar sudah kedaluwarsa.</li>
                                <li>Gunakan nomor yang memang disiapkan untuk layanan cabang.</li>
                            </ul>
                        </div>
                    </div>

                    <div class="help-step">
                        <span class="help-step-num">4</span>
                        <div>
                            <h6>Siapkan daftar penerima</h6>
                            <p>
                                Tambahkan kontak satu per satu atau impor CSV. Nomor akan otomatis dinormalisasi ke format
                                <code>628...</code>, sehingga <code>0812...</code>, <code>812...</code>, dan <code>+62812...</code>
                                dianggap sama.
                            </p>
                            <pre class="help-code"><code>nama;nomor;grup
Budi;081234567890;Pelanggan
Siti;6285212345678;Pelanggan</code></pre>
                            <ul>
                                <li>Unduh format contoh lewat tombol <b>Template CSV</b> di menu
                                    <a href="{{ route('contacts.index') }}" class="help-inline-link">Kontak <i class="bi bi-arrow-right"></i></a>.</li>
                                <li>Grup boleh dikosongkan. Baris duplikat dan nomor tidak valid akan dilewati saat impor.</li>
                            </ul>
                        </div>
                    </div>

                    <div class="help-step">
                        <span class="help-step-num">5</span>
                        <div>
                            <h6>Susun pesan dan kirim</h6>
                            <p>
                                Di menu <a href="{{ route('blast.create') }}" class="help-inline-link">Kirim Pesan <i class="bi bi-arrow-right"></i></a>,
                                centang penerima, tulis pesan, lalu gunakan variabel <code>{nama}</code> dan <code>{nomor}</code>
                                agar pesan terasa personal. Periksa preview sebelum menekan tombol Kirim.
                            </p>
                            <ul>
                                <li>Tombol Kirim hanya <b>menjadwalkan</b> pesan ke antrian, bukan mengirim seketika.</li>
                                <li>Pesan akan dikirim bertahap dengan jeda acak sesuai Pengaturan.</li>
                                <li>Uji dulu dengan <b>Mode simulasi</b> bila belum yakin alurnya.</li>
                            </ul>
                        </div>
                    </div>

                    <div class="help-step">
                        <span class="help-step-num">6</span>
                        <div>
                            <h6>Pantau progres dan tangani yang gagal</h6>
                            <p>
                                Buka <a href="{{ route('campaigns.index') }}" class="help-inline-link">Riwayat <i class="bi bi-arrow-right"></i></a>
                                untuk melihat progres. Halaman detail akan memuat ulang otomatis selama campaign masih berjalan.
                            </p>
                            <ul>
                                <li>Gunakan <b>Kirim ulang yang gagal</b> setelah status campaign selesai/dibatalkan.</li>
                                <li>Gunakan <b>Batalkan</b> hanya untuk menghentikan pesan yang masih menunggu.</li>
                            </ul>
                        </div>
                    </div>

                    <div class="help-callout mt-3">
                        <span class="vl-ico ico-amber"><i class="bi bi-shield-exclamation"></i></span>
                        <div>
                            <h6>Prinsip penggunaan yang aman</h6>
                            <p>
                                Kirim hanya informasi layanan yang relevan, gunakan sapaan personal, naikkan volume secara
                                bertahap, dan jangan menurunkan jeda di bawah batas minimal. Otomatisasi WhatsApp non-resmi
                                tetap memiliki risiko pembatasan nomor.
                            </p>
                        </div>
                    </div>
                </div>
            </section>

            {{-- PETA MODUL --}}
            <section id="modul" class="help-section card mb-3">
                <div class="card-header py-3">
                    <div class="help-section-title">
                        <span class="vl-ico ico-purple"><i class="bi bi-menu-button-wide"></i></span>
                        <div>
                            <h5>Peta modul dan fungsinya</h5>
                            <p>Tujuh menu utama plus halaman Bantuan ini.</p>
                        </div>
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table help-tbl align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th style="width:170px;">Menu</th>
                                    <th>Fungsi utama</th>
                                    <th style="width:230px;">Digunakan saat</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td class="fw-semibold"><i class="bi bi-grid-1x2 me-1 text-primary"></i>Dashboard</td>
                                    <td>Ringkasan jumlah kontak, campaign, pesan terkirim, gagal, dan status koneksi WhatsApp.</td>
                                    <td>Mengetes kondisi aplikasi sekilas setelah login.</td>
                                </tr>
                                <tr>
                                    <td class="fw-semibold"><i class="bi bi-person-lines-fill me-1 text-primary"></i>Kontak</td>
                                    <td>Tambah, edit, hapus, cari, dan impor penerima dari CSV.</td>
                                    <td>Menyiapkan atau memperbarui daftar penerima.</td>
                                </tr>
                                <tr>
                                    <td class="fw-semibold"><i class="bi bi-collection me-1 text-primary"></i>Grup Kontak</td>
                                    <td>Membuat kategori kontak untuk memfilter penerima saat pengiriman.</td>
                                    <td>Ingin mengirim hanya ke segmen tertentu.</td>
                                </tr>
                                <tr>
                                    <td class="fw-semibold"><i class="bi bi-send me-1 text-primary"></i>Kirim Pesan</td>
                                    <td>Menyusun campaign: memilih penerima, menulis pesan, preview, dan estimasi waktu.</td>
                                    <td>Melaksanakan pengiriman layanan.</td>
                                </tr>
                                <tr>
                                    <td class="fw-semibold"><i class="bi bi-clock-history me-1 text-primary"></i>Riwayat</td>
                                    <td>Melihat campaign, filter tanggal kirim, ekspor XLSX, hapus satu/all, detail penerima, batal, dan kirim ulang.</td>
                                    <td>Memantau hasil, membuat laporan, dan membersihkan riwayat lama.</td>
                                </tr>
                                <tr>
                                    <td class="fw-semibold"><i class="bi bi-whatsapp me-1 text-success"></i>Koneksi WhatsApp</td>
                                    <td>Melihat status, memindai QR, tes kirim, restart, logout, dan reset sesi.</td>
                                    <td>Menghubungkan atau memperbaiki perangkat WhatsApp.</td>
                                </tr>
                                <tr>
                                    <td class="fw-semibold"><i class="bi bi-gear me-1 text-primary"></i>Pengaturan</td>
                                    <td>Mengatur gateway, API key, jeda, batch, kuota harian, simulasi, dan auto-start.</td>
                                    <td>Menyesuaikan perilaku pengiriman dan koneksi.</td>
                                </tr>
                                <tr>
                                    <td class="fw-semibold"><i class="bi bi-question-circle me-1 text-primary"></i>Bantuan</td>
                                    <td>Panduan ini: FAQ,-status, troubleshooting, glosarium, dan kontak admin.</td>
                                    <td>Saat ragu atau menemui kendala.</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </section>

            {{-- FAQ --}}
            <section id="faq" class="help-section card mb-3">
                <div class="card-header py-3">
                    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2">
                        <div class="help-section-title">
                            <span class="vl-ico ico-teal"><i class="bi bi-question-circle"></i></span>
                            <div>
                                <h5>Pertanyaan yang sering diajukan</h5>
                                <p>Jawaban lengkap beserta alasan dan langkah perbaikannya.</p>
                            </div>
                        </div>
                        <div class="help-faq-toolbar">
                            <button type="button" id="faqExpand" class="btn btn-sm btn-outline-pos"><i class="bi bi-arrows-expand me-1"></i>Buka semua</button>
                            <button type="button" id="faqCollapse" class="btn btn-sm btn-light border"><i class="bi bi-arrows-collapse me-1"></i>Tutup semua</button>
                        </div>
                    </div>
                </div>
                <div class="card-body p-3 p-lg-4">

                    {{-- UMUM --}}
                    <div class="help-faq-group">
                        <h6 class="help-faq-group-title"><i class="bi bi-info-circle"></i>Umum</h6>
                        <div class="accordion" id="accUmum">
                            <div class="accordion-item help-faq-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faqU1" aria-expanded="false" aria-controls="faqU1">Apa itu WA Layanan dan untuk apa aplikasi ini digunakan?</button>
                                </h2>
                                <div id="faqU1" class="accordion-collapse collapse" data-bs-parent="#accUmum">
                                    <div class="accordion-body">
                                        <p>
                                            WA Layanan adalah aplikasi internal POS KC Bantul 55700 untuk mengirim informasi
                                            layanan kepada pelanggan secara massal tetapi tetap bertahap. Pengiriman memakai
                                            satu nomor WhatsApp yang ditautkan ke gateway, bukan banyak nomor sekaligus.
                                        </p>
                                        <p>
                                            Gunakan untuk kebutuhan layanan, misalnya pemberitahuan pengambilan, jadwal,
                                            atau informasi yang memang dibutuhkan penerima. Hindari promosi massal ke nomor
                                            yang tidak memiliki hubungan dengan layanan.
                                        </p>
                                        <div class="help-note is-warning"><i class="bi bi-exclamation-triangle me-1"></i>Penggunaan di luar kebijakan WhatsApp dapat menyebabkan nomor dibatasi atau diblokir.</div>
                                    </div>
                                </div>
                            </div>

                            <div class="accordion-item help-faq-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faqU2" aria-expanded="false" aria-controls="faqU2">Siapa yang bisa memakai aplikasi ini? Apakah pengaturannya bersama?</button>
                                </h2>
                                <div id="faqU2" class="accordion-collapse collapse" data-bs-parent="#accUmum">
                                    <div class="accordion-body">
                                        <p>
                                            Aplikasi hanya dapat dibuka oleh pengguna yang memiliki akun dan berhasil login
                                            dengan email serta password. Setelah login, seluruh pengguna melihat data kontak,
                                            campaign, dan pengaturan yang sama karena aplikasi ini tidak memisahkan data per pengguna.
                                        </p>
                                        <p>
                                            Artinya, perubahan pada Pengaturan berlaku untuk semua pengiriman. Koordinasikan
                                            perubahan jeda, kuota, atau mode simulasi dengan rekan yang juga memakai aplikasi.
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <div class="accordion-item help-faq-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faqU3" aria-expanded="false" aria-controls="faqU3">Apakah pesan langsung terkirim setelah tombol Kirim ditekan?</button>
                                </h2>
                                <div id="faqU3" class="accordion-collapse collapse" data-bs-parent="#accUmum">
                                    <div class="accordion-body">
                                        <p>
                                            Tidak. Tombol Kirim hanya membuat campaign dan memasukkan setiap penerima ke
                                            <b>antrian pengiriman</b> dengan jadwal yang sudah dihitung. Pesan baru benar-benar
                                            dikirim oleh queue worker pada waktu yang dijadwalkan.
                                        </p>
                                        <p>
                                            Itulah sebabnya notifikasi setelah kirim berbunyi “Blast dijadwalkan…”. Jika worker
                                            tidak berjalan, pesan akan tetap berstatus <span class="badge bg-warning">Menunggu</span>
                                            walaupun WhatsApp sudah terhubung.
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <div class="accordion-item help-faq-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faqU4" aria-expanded="false" aria-controls="faqU4">Apakah ini WhatsApp Business API resmi?</button>
                                </h2>
                                <div id="faqU4" class="accordion-collapse collapse" data-bs-parent="#accUmum">
                                    <div class="accordion-body">
                                        <p>
                                            Bukan. Aplikasi memakai gateway berbasis <code>whatsapp-web.js</code> yang
                                            menautkan WhatsApp seperti perangkat tambahan. Solusi ini cocok untuk kebutuhan
                                            internal berskala kecil sampai menengah dengan pengawasan.
                                        </p>
                                        <p>
                                            Untuk kebutuhan resmi bervolume besar, multi-agen, atau persyaratan kepatuhan
                                            tertentu, sebaiknya menggunakan WhatsApp Business API resmi.
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <div class="accordion-item help-faq-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faqU5" aria-expanded="false" aria-controls="faqU5">Di mana data kontak, pesan, dan riwayat disimpan?</button>
                                </h2>
                                <div id="faqU5" class="accordion-collapse collapse" data-bs-parent="#accUmum">
                                    <div class="accordion-body">
                                        <p>
                                            Data disimpan di database lokal aplikasi (pada instalasi ini memakai MySQL di
                                            Laragon dengan nama database <code>wa_blast</code>). Antrian pesan juga tersimpan
                                            di tabel <code>jobs</code> sehingga tetap ada walaupun komputer dimatikan.
                                        </p>
                                        <p>
                                            Isi pesan yang terkirim merupakan <b>salinan</b> pada saat campaign dibuat.
                                            Mengubah kontak atau template setelah itu tidak mengubah campaign yang sudah ada.
                                        </p>
                                        <div class="help-note"><i class="bi bi-hdd me-1"></i>Backup database secara berkala agar riwayat dan daftar kontak tidak hilang.</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- KONEKSI WHATSAPP --}}
                    <div class="help-faq-group">
                        <h6 class="help-faq-group-title"><i class="bi bi-whatsapp"></i>Koneksi WhatsApp &amp; Gateway</h6>
                        <div class="accordion" id="accKoneksi">
                            <div class="accordion-item help-faq-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faqK1" aria-expanded="false" aria-controls="faqK1">Status menunjukkan “Gateway mati” atau offline. Apa yang harus dilakukan?</button>
                                </h2>
                                <div id="faqK1" class="accordion-collapse collapse" data-bs-parent="#accKoneksi">
                                    <div class="accordion-body">
                                        <p>
                                            Artinya aplikasi belum bisa menghubungi layanan gateway di alamat yang tertera
                                            di Pengaturan (bawaan <code>http://127.0.0.1:3000</code>). Periksa urutan berikut:
                                        </p>
                                        <ul>
                                            <li>Pastikan Laragon dan Node.js terpasang, lalu jalankan <code>start-gateway.bat</code> di folder <code>wa-gateway</code>.</li>
                                            <li>Pastikan opsi <b>Jalankan gateway &amp; antrian otomatis</b> aktif jika ingin dijalankan otomatis saat halaman dibuka.</li>
                                            <li>Periksa kembali URL gateway. Jika gateway di komputer lain, gunakan alamat IP yang dapat dijangkau.</li>
                                            <li>Lihat jendela terminal gateway untuk pesan error, misalnya kegagalan unduh Chromium.</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>

                            <div class="accordion-item help-faq-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faqK2" aria-expanded="false" aria-controls="faqK2">Mengapa muncul “API key salah” atau status 401?</button>
                                </h2>
                                <div id="faqK2" class="accordion-collapse collapse" data-bs-parent="#accKoneksi">
                                    <div class="accordion-body">
                                        <p>
                                            Gateway menolak permintaan karena nilai header <code>x-api-key</code> dari aplikasi
                                            tidak cocok dengan <code>API_KEY</code> di <code>wa-gateway/.env</code>.
                                        </p>
                                        <ul>
                                            <li>Salin kunci persis sama, tanpa spasi di awal/akhir.</li>
                                            <li>Setelah mengubah <code>.env</code>, <b>restart gateway</b> agar kunci baru terbaca.</li>
                                            <li>Simpan kunci di menu Pengaturan, lalu klik <b>Tes Koneksi Gateway</b>.</li>
                                        </ul>
                                        <div class="help-note is-warning"><i class="bi bi-key me-1"></i>Jangan bagikan API key. Siapa pun yang memilikinya dapat memerintahkan gateway.</div>
                                    </div>
                                </div>
                            </div>

                            <div class="accordion-item help-faq-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faqK3" aria-expanded="false" aria-controls="faqK3">Bagaimana cara memindai QR dan di mana QR-nya?</button>
                                </h2>
                                <div id="faqK3" class="accordion-collapse collapse" data-bs-parent="#accKoneksi">
                                    <div class="accordion-body">
                                        <p>
                                            Buka menu <a href="{{ route('whatsapp.index') }}" class="help-inline-link">Koneksi WhatsApp <i class="bi bi-arrow-right"></i></a>.
                                            Jika status <span class="badge bg-warning">Menunggu scan QR</span>, gambar QR akan tampil otomatis.
                                        </p>
                                        <ul>
                                            <li>Di HP, buka WhatsApp → titik tiga → <b>Perangkat tertaut</b> → <b>Tautkan perangkat</b>.</li>
                                            <li>Arahkan kamera ke QR di layar. Jangan kirim screenshot QR ke orang lain.</li>
                                            <li>QR berubah berkala. Muat ulang halaman bila scan gagal atau QR tampak buram.</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>

                            <div class="accordion-item help-faq-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faqK4" aria-expanded="false" aria-controls="faqK4">Status “Memproses autentikasi...” tidak berubah. Apakah rusak?</button>
                                </h2>
                                <div id="faqK4" class="accordion-collapse collapse" data-bs-parent="#accKoneksi">
                                    <div class="accordion-body">
                                        <p>
                                            Biasanya ini hanya proses awal saat gateway menyiapkan sesi. Beri waktu beberapa menit,
                                            lalu muat ulang halaman. Jika tetap demikian:
                                        </p>
                                        <ul>
                                            <li>Klik <b>Mulai ulang</b> pada menu Koneksi WhatsApp.</li>
                                            <li>Jika masih macet, klik <b>Reset sesi (scan ulang)</b>. Ini menghapus sesi lokal dan meminta QR baru.</li>
                                            <li>Pastikan jam komputer kurang lebih akurat dan koneksi internet stabil.</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>

                            <div class="accordion-item help-faq-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faqK5" aria-expanded="false" aria-controls="faqK5">Tadi sudah terhubung, tiba-tiba statusnya “Terputus”. Mengapa?</button>
                                </h2>
                                <div id="faqK5" class="accordion-collapse collapse" data-bs-parent="#accKoneksi">
                                    <div class="accordion-body">
                                        <p>
                                            Sesi WhatsApp dapat terputus bila perangkat di HP logout, gateway di-restart dengan
                                            sesi rusak, atau WhatsApp mencabut perangkat tertaut. Cek lagi menu Koneksi WhatsApp:
                                        </p>
                                        <ul>
                                            <li>Jika QR muncul, lakukan scan ulang seperti langkah awal.</li>
                                            <li>Jika bukan intentionally logout, hindari membuka <b>Perangkat tertaut</b> dan menekan hapus perangkat di HP.</li>
                                            <li>Gunakan <b>Reset sesi</b> hanya saat status terus macet, bukan setiap hari.</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>

                            <div class="accordion-item help-faq-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faqK6" aria-expanded="false" aria-controls="faqK6">Bagaimana cara mengganti nomor WhatsApp pengirim?</button>
                                </h2>
                                <div id="faqK6" class="accordion-collapse collapse" data-bs-parent="#accKoneksi">
                                    <div class="accordion-body">
                                        <p>
                                            Klik <b>Logout WhatsApp</b> di menu Koneksi WhatsApp, lalu pindai QR dengan nomor
                                            baru melalui <b>Perangkat tertaut</b>. Setelah status kembali Terhubung, perbarui juga
                                            kolom <b>Nomor WhatsApp Pengirim</b> di Pengaturan agar catatan aplikasi sesuai.
                                        </p>
                                        <div class="help-note"><i class="bi bi-info-circle me-1"></i>Kolom “Nomor WhatsApp Pengirim” hanya untuk referensi tampilan. Yang menentukan nomor asli adalah perangkat yang ditautkan lewat QR.</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- KONTAK & GRUP --}}
                    <div class="help-faq-group">
                        <h6 class="help-faq-group-title"><i class="bi bi-people"></i>Kontak &amp; Grup</h6>
                        <div class="accordion" id="accKontak">
                            <div class="accordion-item help-faq-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faqC1" aria-expanded="false" aria-controls="faqC1">Bagaimana cara menambah kontak dan format nomor apa yang diterima?</button>
                                </h2>
                                <div id="faqC1" class="accordion-collapse collapse" data-bs-parent="#accKontak">
                                    <div class="accordion-body">
                                        <p>
                                          Di menu Kontak, klik <b>Tambah Kontak</b>. Isi nama (maksimal 100 karakter) dan nomor
                                          9–15 digit. Nomor yang sama tidak boleh diduplikat.
                                        </p>
                                        <p>
                                          Saat disimpan, nomor dinormalisasi otomatis: <code>081234567890</code>,
                                          <code>81234567890</code>, dan <code>+6281234567890</code> semuanya menjadi
                                          <code>6281234567890</code>. Anda juga bisa langsung mengetik nama grup baru di form kontak;
                                          grup akan dibuat otomatis bila belum ada.
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <div class="accordion-item help-faq-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faqC2" aria-expanded="false" aria-controls="faqC2">Bagaimana format file CSV untuk impor kontak?</button>
                                </h2>
                                <div id="faqC2" class="accordion-collapse collapse" data-bs-parent="#accKontak">
                                    <div class="accordion-body">
                                        <p>
                                            Gunakan file <code>.csv</code> atau <code>.txt</code> maksimal 2 MB dengan tiga kolom:
                                            <code>nama</code>, <code>nomor</code>, dan <code>grup</code>. Pemisah titik koma
                                            (<code>;</code>) atau koma (<code>,</code>) keduanya dikenali. Baris header boleh disertakan.
                                        </p>
                                        <pre class="help-code"><code>nama;nomor;grup
Andi;081234567890;Pelanggan
Dewi,6285212345678,Pelanggan</code></pre>
                                        <ul>
                                            <li>Nama grup akan dibuat otomatis jika belum ada; kolom grup boleh dikosongkan.</li>
                                            <li>Setelah impor, notifikasi menampilkan jumlah kontak yang ditambahkan dan dilewati.</li>
                                            <li>Gunakan tombol <b>Template CSV</b> untuk mendapatkan contoh siap pakai.</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>

                            <div class="accordion-item help-faq-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faqC3" aria-expanded="false" aria-controls="faqC3">Kenapa sebagian baris CSV dilewati saat impor?</button>
                                </h2>
                                <div id="faqC3" class="accordion-collapse collapse" data-bs-parent="#accKontak">
                                    <div class="accordion-body">
                                        <p>Baris akan dilewati bila:</p>
                                        <ul>
                                            <li>nama kosong atau jumlah kolom kurang dari dua;</li>
                                            <li>nomor kurang dari 9 digit atau lebih dari 15 digit setelah dinormalisasi;</li>
                                            <li>nomor sudah ada di database;</li>
                                            <li>nomor duplikat di dalam file yang sama (yang pertama yang dipakai).</li>
                                        </ul>
                                        <p>
                                            Ini sengaja dilakukan agar tidak mengirim pesan ganda ke satu nomor. Perbaiki baris
                                            yang bermasalah, lalu impor ulang; baris yang sudah berhasil tidak akan ditambahkan dua kali.
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <div class="accordion-item help-faq-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faqC4" aria-expanded="false" aria-controls="faqC4">Apa yang terjadi pada kontak jika grupnya dihapus?</button>
                                </h2>
                                <div id="faqC4" class="accordion-collapse collapse" data-bs-parent="#accKontak">
                                    <div class="accordion-body">
                                        <p>
                                            Kontaknya <b>tidak ikut terhapus</b>. Mereka hanya berubah menjadi “Tanpa grup”
                                            dan masih bisa dipilih saat mengirim pesan. Filter grup di halaman Kontak dan
                                            Kirim Pesan juga menampilkan opsi <b>Tanpa grup</b>.
                                        </p>
                                        <p>
                                            Satu kontak hanya dapat memiliki satu grup. Jika ingin mengubah kategori,
                                            edit kontak tersebut dan pilih grup lain.
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <div class="accordion-item help-faq-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faqC5" aria-expanded="false" aria-controls="faqC5">Saya mengedit nama kontak setelah campaign dibuat. Apakah pesannya ikut berubah?</button>
                                </h2>
                                <div id="faqC5" class="accordion-collapse collapse" data-bs-parent="#accKontak">
                                    <div class="accordion-body">
                                        <p>
                                            Tidak. Saat campaign dibuat, aplikasi menyalin nama, nomor, dan isi pesan yang sudah
                                            dirender ke tabel penerima. Perubahan pada data kontak hanya memengaruhi campaign
                                            baru, bukan campaign lama.
                                        </p>
                                        <p>
                                            Hal ini menjaga riwayat tetap sesuai dengan pesan yang benar-benar dikirim.
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- PENGIRIMAN --}}
                    <div class="help-faq-group">
                        <h6 class="help-faq-group-title"><i class="bi bi-send"></i>Pesan &amp; Pengiriman</h6>
                        <div class="accordion" id="accKirim">
                            <div class="accordion-item help-faq-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faqP1" aria-expanded="false" aria-controls="faqP1">Apa fungsi variabel {nama} dan {nomor}?</button>
                                </h2>
                                <div id="faqP1" class="accordion-collapse collapse" data-bs-parent="#accKirim">
                                    <div class="accordion-body">
                                        <p>
                                            Keduanya adalah placeholder yang akan diganti otomatis untuk setiap penerima saat
                                            campaign dibuat. Penulisan huruf besar/kecil tidak dibedakan, sehingga
                                            <code>{NAMA}</code> juga dikenali.
                                        </p>
                                        <pre class="help-code"><code>Yth. Bapak/Ibu {nama},

Informasi layanan untuk nomor {nomor} telah tersedia.
Terima kasih.</code></pre>
                                        <p>
                                            Tombol <b>+ {nama}</b> dan <b>+ {nomor}</b> di editor akan menyisipkan placeholder
                                            pada posisi kursor. Panel preview memakai contoh “Budi” dan “6281234567890”.
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <div class="accordion-item help-faq-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faqP2" aria-expanded="false" aria-controls="faqP2">Berapa panjang pesan dan judul yang diizinkan?</button>
                                </h2>
                                <div id="faqP2" class="accordion-collapse collapse" data-bs-parent="#accKirim">
                                    <div class="accordion-body">
                                        <p>
                                            Isi pesan maksimal <b>4.000 karakter</b> dan judul pengiriman maksimal
                                            <b>150 karakter</b>. Judul boleh kosong; jika dikosongkan, aplikasi membuat judul
                                            otomatis berbentuk <code>Blast dd/mm/yyyy HH:mm</code>.
                                        </p>
                                        <p>
                                            Pesan yang terlalu panjang akan ditolak sebelum campaign dibuat. Potong menjadi
                                            lebih ringkas atau bagi menjadi beberapa pengiriman di hari berbeda.
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <div class="accordion-item help-faq-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faqP3" aria-expanded="false" aria-controls="faqP3">Bagaimana aplikasi menghitung estimasi selesai?</button>
                                </h2>
                                <div id="faqP3" class="accordion-collapse collapse" data-bs-parent="#accKirim">
                                    <div class="accordion-body">
                                        <p>
                                            Estimasi dihitung dari jumlah penerima dikali rata-rata jeda acak, ditambah jeda
                                            panjang setiap kali batch terlampaui:
                                        </p>
                                        <pre class="help-code"><code>(n - 1) × rata-rata delay
+ floor((n - 1) / batch_size) × batch_pause</code></pre>
                                        <p>
                                            Contoh: 100 penerima, delay 20–60 detik (rata-rata 40 detik), batch 20 pesan,
                                            jeda 5 menit → sekitar 66 menit + 20 menit = <b>± 1 jam 26 menit</b>.
                                        </p>
                                        <div class="help-note"><i class="bi bi-clock me-1"></i>Estimasi bukan jaminan. Waktu nyata dipengaruhi antrean worker, respons gateway, dan kuota harian.</div>
                                    </div>
                                </div>
                            </div>

                            <div class="accordion-item help-faq-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faqP4" aria-expanded="false" aria-controls="faqP4">Apa bedanya Mode simulasi dengan pengiriman asli?</button>
                                </h2>
                                <div id="faqP4" class="accordion-collapse collapse" data-bs-parent="#accKirim">
                                    <div class="accordion-body">
                                        <p>
                                            Mode simulasi menjalankan seluruh alur antrian tanpa memanggil gateway. Penerima
                                            ditandai <span class="badge bg-success">Terkirim</span>, tetapi kolom keterangan
                                            berisi “Mode simulasi (pesan tidak dikirim)” dan WhatsApp Anda tidak menerima pesan apa pun.
                                        </p>
                                        <ul>
                                            <li>Pesan simulasi <b>tidak</b> mengurangi kuota harian.</li>
                                            <li>Cocok untuk mencoba format pesan, filter penerima, dan alur antrian.</li>
                                            <li>Nonaktifkan di Pengaturan sebelum melakukan pengiriman nyata.</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>

                            <div class="accordion-item help-faq-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faqP5" aria-expanded="false" aria-controls="faqP5">Status penerima tetap “Menunggu” padahal WhatsApp sudah terhubung</button>
                                </h2>
                                <div id="faqP5" class="accordion-collapse collapse" data-bs-parent="#accKirim">
                                    <div class="accordion-body">
                                        <p>
                                            Koneksi WhatsApp dan antrian adalah dua hal berbeda. Jika status masih Menunggu,
                                            besar kemungkinan <b>queue worker belum berjalan</b>.
                                        </p>
                                        <ul>
                                            <li>Jalankan <code>start-queue.bat</code> atau aktifkan opsi auto-start di Pengaturan.</li>
                                            <li>Perintah manual: <code>php artisan queue:work --sleep=3 --tries=1 --timeout=120</code>.</li>
                                            <li>Pastikan worker dibiarkan terbuka sampai campaign selesai.</li>
                                        </ul>
                                        <p>
                                            Perlu diingat: jeda memang sengaja dibuat 20–60 detik per pesan, jadi pada campaign
                                            besar status Menunggu memang wajar untuk sementara waktu.
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <div class="accordion-item help-faq-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faqP6" aria-expanded="false" aria-controls="faqP6">Bisakah mengirim ke nomor yang belum ada di daftar kontak?</button>
                                </h2>
                                <div id="faqP6" class="accordion-collapse collapse" data-bs-parent="#accKirim">
                                    <div class="accordion-body">
                                        <p>
                                            Belum bisa. Halaman Kirim Pesan hanya menampilkan kontak yang tersimpan. Tambahkan
                                            nomor tersebut lewat menu Kontak atau impor CSV terlebih dahulu, lalu kembali ke
                                            halaman Kirim Pesan.
                                        </p>
                                        <p>
                                            Untuk uji coba cepat satu nomor, gunakan kolom <b>Kirim Pesan Tes</b> pada menu
                                            Koneksi WhatsApp.
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <div class="accordion-item help-faq-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faqP7" aria-expanded="false" aria-controls="faqP7">Bagaimana membuat pesan lebih personal dan aman dari blokir?</button>
                                </h2>
                                <div id="faqP7" class="accordion-collapse collapse" data-bs-parent="#accKirim">
                                    <div class="accordion-body">
                                        <ul>
                                            <li>Gunakan <code>{nama}</code> dan kalimat yang jelas tentang kebutuhan penerima.</li>
                                            <li>Kirim hanya ke pelanggan yang memang berhubungan dengan layanan.</li>
                                            <li>Biarkan jeda acak minimal 20 detik dan jangan menurunkan batas harian tanpa alasan.</li>
                                            <li>Naikkan volume secara bertahap, misalnya 50 → 100 → 200 pesan per hari.</li>
                                            <li>Hindari tautan mencurigakan, kata-kata promosi berlebihan, dan pengiriman pada jam istirahat.</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>

                            <div class="accordion-item help-faq-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faqP8" aria-expanded="false" aria-controls="faqP8">Apakah pesan bisa dijeda atau diubah setelah tombol Kirim ditekan?</button>
                                </h2>
                                <div id="faqP8" class="accordion-collapse collapse" data-bs-parent="#accKirim">
                                    <div class="accordion-body">
                                        <p>
                                            Isi pesan <b>tidak bisa diubah</b> karena sudah disalin ke setiap penerima. Yang bisa
                                            dilakukan adalah <b>membatalkan</b> campaign selama statusnya masih Berjalan; pesan
                                            yang masih Menunggu akan berubah menjadi Dibatalkan.
                                        </p>
                                        <p>
                                            Pesan yang sudah Terkirim tidak dapat ditarik. Jika ada kesalahan isi, buat campaign
                                            baru dengan pesan koreksi setelah koordinasi internal.
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- RIWAYAT --}}
                    <div class="help-faq-group">
                        <h6 class="help-faq-group-title"><i class="bi bi-clock-history"></i>Riwayat &amp; Status Pengiriman</h6>
                        <div class="accordion" id="accRiwayat">
                            <div class="accordion-item help-faq-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faqR1" aria-expanded="false" aria-controls="faqR1">Apa arti status Berjalan, Selesai, dan Dibatalkan pada campaign?</button>
                                </h2>
                                <div id="faqR1" class="accordion-collapse collapse" data-bs-parent="#accRiwayat">
                                    <div class="accordion-body">
                                        <ul>
                                            <li><span class="badge bg-primary">Berjalan</span>: masih ada penerima berstatus Menunggu.</li>
                                            <li><span class="badge bg-success">Selesai</span>: tidak ada lagi penerima yang menunggu; sistem menandai otomatis.</li>
                                            <li><span class="badge bg-secondary">Dibatalkan</span>: pengiriman sengaja dihentikan saat masih berjalan.</li>
                                        </ul>
                                        <p>
                                            Campaign yang Selesai bisa memiliki penerima Gagal. Status campaign hanya menggambarkan
                                            bahwa antrean sudah habis, bukan bahwa semua pesan berhasil.
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <div class="accordion-item help-faq-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faqR2" aria-expanded="false" aria-controls="faqR2">Apa perbedaan Menunggu, Terkirim, Gagal, dan Dibatalkan pada penerima?</button>
                                </h2>
                                <div id="faqR2" class="accordion-collapse collapse" data-bs-parent="#accRiwayat">
                                    <div class="accordion-body">
                                        <ul>
                                            <li><span class="badge bg-warning">Menunggu</span>: sudah dijadwalkan, belum diproses worker.</li>
                                            <li><span class="badge bg-success">Terkirim</span>: gateway mengonfirmasi pengiriman berhasil (atau simulasi).</li>
                                            <li><span class="badge bg-danger">Gagal</span>: gateway menolak, kuota habis, atau job mengalami error. Keterangan error tampil di kolom terakhir.</li>
                                            <li><span class="badge bg-secondary">Dibatalkan</span>: pesan dihentikan lewat tombol Batalkan.</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>

                            <div class="accordion-item help-faq-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faqR3" aria-expanded="false" aria-controls="faqR3">Bagaimana cara kerja tombol “Kirim ulang yang gagal”?</button>
                                </h2>
                                <div id="faqR3" class="accordion-collapse collapse" data-bs-parent="#accRiwayat">
                                    <div class="accordion-body">
                                        <p>
                                            Tombol ini hanya tersedia bila campaign sudah tidak Berjalan dan ada penerima Gagal.
                                            Penerima gagal dikembalikan ke status Menunggu, keterangan error dihapus, lalu dijadwalkan
                                            ulang memakai <b>pengaturan yang berlaku saat itu</b>.
                                        </p>
                                        <ul>
                                            <li>Pesan yang sudah Terkirim tidak dikirim ulang.</li>
                                            <li>Pesan yang Dibatalkan tidak ikut dikirim ulang.</li>
                                            <li>Perbaiki penyebab gagal dulu (misalnya hubungkan WhatsApp atau tambah kuota) sebelum menekan tombol ini.</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>

                            <div class="accordion-item help-faq-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faqR4" aria-expanded="false" aria-controls="faqR4">Apa yang terjadi saat menekan tombol Batalkan?</button>
                                </h2>
                                <div id="faqR4" class="accordion-collapse collapse" data-bs-parent="#accRiwayat">
                                    <div class="accordion-body">
                                        <p>
                                            Status campaign menjadi Dibatalkan dan semua penerima yang masih Menunggu berubah
                                            menjadi Dibatalkan. Penerima yang sudah Terkirim tetap Terkirim; pesan yang sudah
                                            sampai tidak bisa ditarik kembali.
                                        </p>
                                        <div class="help-note is-warning"><i class="bi bi-exclamation-triangle me-1"></i>Gunakan pembatalan hanya jika memang perlu menghentikan sisa pengiriman.</div>
                                    </div>
                                </div>
                            </div>

                            <div class="accordion-item help-faq-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faqR5" aria-expanded="false" aria-controls="faqR5">Berapa lama riwayat disimpan? Apakah bisa dihapus?</button>
                                </h2>
                                <div id="faqR5" class="accordion-collapse collapse" data-bs-parent="#accRiwayat">
                                    <div class="accordion-body">
                                        <p>
                                            Aplikasi tidak menghapus riwayat otomatis, tetapi menu Riwayat menyediakan tombol
                                            hapus per campaign, <b>Hapus hasil filter</b>, dan <b>Hapus Semua</b>. Menghapus campaign
                                            juga menghapus seluruh detail penerimanya.
                                        </p>
                                        <p>
                                            Gunakan filter tanggal kirim untuk memilih periode, lalu ekspor XLSX terlebih dahulu
                                            sebagai arsip sebelum menghapus. Tindakan hapus tidak dapat dibatalkan.
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <div class="accordion-item help-faq-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faqR6" aria-expanded="false" aria-controls="faqR6">Kenapa ada keterangan “Batas pesan harian tercapai”?</button>
                                </h2>
                                <div id="faqR6" class="accordion-collapse collapse" data-bs-parent="#accRiwayat">
                                    <div class="accordion-body">
                                        <p>
                                            Batas harian di Pengaturan adalah kuota pesan nyata yang dihitung dari penerima
                                            berstatus Terkirim dan bukan simulasi pada hari yang sama. Pengecekan dilakukan dua kali:
                                            saat campaign dibuat dan kembali saat setiap job dijalankan.
                                        </p>
                                        <p>
                                            Artinya, jika kuota habis di tengah campaign, sisa penerima akan Gagal dengan keterangan
                                            tersebut. Tunggu hingga hari berikutnya atau ubah kuota di Pengaturan, lalu gunakan
                                            <b>Kirim ulang yang gagal</b>.
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- PENGATURAN --}}
                    <div class="help-faq-group">
                        <h6 class="help-faq-group-title"><i class="bi bi-gear"></i>Pengaturan &amp; Keamanan</h6>
                        <div class="accordion" id="accSetting">
                            <div class="accordion-item help-faq-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faqS1" aria-expanded="false" aria-controls="faqS1">Apa saja pengaturan yang tersedia dan apa pengaruhnya?</button>
                                </h2>
                                <div id="faqS1" class="accordion-collapse collapse" data-bs-parent="#accSetting">
                                    <div class="accordion-body">
                                        <dl class="help-kv mb-0">
                                            <dt>URL Gateway</dt><dd>Alamat layanan WhatsApp gateway, bawaan <code>http://127.0.0.1:3000</code>.</dd>
                                            <dt>API Key</dt><dd>Kunci rahasia yang harus sama dengan <code>API_KEY</code> di gateway.</dd>
                                            <dt>Nomor pengirim</dt><dd>Catatan nomor untuk referensi; tidak menggantikan nomor yang ditautkan via QR.</dd>
                                            <dt>Delay minimal/maksimal</dt><dd>Jeda acak antar pesan dalam detik. Minimal 20 detik, maksimal minimal 5 detik lebih besar dari minimal.</dd>
                                            <dt>Pesan per batch</dt><dd>Jumlah pesan sebelum jeda panjang berikutnya diberikan.</dd>
                                            <dt>Jeda antar batch</dt><dd>Jeda tambahan dalam menit setelah setiap batch selesai.</dd>
                                            <dt>Batas harian</dt><dd>Maksimum pesan nyata per hari, dihitung dari tanggal pengiriman.</dd>
                                            <dt>Mode simulasi</dt><dd>Menjalankan alur tanpa mengirim pesan ke WhatsApp.</dd>
                                            <dt>Auto-start</dt><dd>Menjalankan gateway dan queue otomatis saat halaman dibuka (Windows/Laragon).</dd>
                                        </dl>
                                    </div>
                                </div>
                            </div>

                            <div class="accordion-item help-faq-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faqS2" aria-expanded="false" aria-controls="faqS2">Kenapa delay minimal tidak boleh kurang dari 20 detik?</button>
                                </h2>
                                <div id="faqS2" class="accordion-collapse collapse" data-bs-parent="#accSetting">
                                    <div class="accordion-body">
                                        <p>
                                            Pengiriman massal dengan jeda terlalu rapat memicu sistem anti-spam WhatsApp.
                                            Aplikasi memaksa minimal 20 detik dan membuat jeda tersebut <b>acak</b> agar pola
                                            pengiriman tidak terlalu mesin.
                                        </p>
                                        <p>
                                            Jika Anda mengisi delay maksimal lebih kecil atau hanya 5 detik di atas minimal,
                                            form akan menolak dengan pesan agar jarak pesan tetap acak.
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <div class="accordion-item help-faq-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faqS3" aria-expanded="false" aria-controls="faqS3">Bagaimana tepatnya perhitungan kuota harian bekerja?</button>
                                </h2>
                                <div id="faqS3" class="accordion-collapse collapse" data-bs-parent="#accSetting">
                                    <div class="accordion-body">
                                        <p>
                                            Kuota dihitung dari jumlah penerima dengan status Terkirim, bukan simulasi, dan
                                            waktu kirim pada hari kalender saat ini. Pesan Gagal dan Dibatalkan tidak dihitung,
                                            begitu juga pesan simulasi.
                                        </p>
                                        <p>
                                            Sisa kuota yang tampil di halaman Bantuan diambil langsung dengan aturan yang sama.
                                            Jika sisa kuota lebih kecil dari jumlah penerima yang dipilih, campaign baru akan
                                            ditolak di awal.
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <div class="accordion-item help-faq-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faqS4" aria-expanded="false" aria-controls="faqS4">Apa yang dimaksud auto-start gateway &amp; antrian otomatis?</button>
                                </h2>
                                <div id="faqS4" class="accordion-collapse collapse" data-bs-parent="#accSetting">
                                    <div class="accordion-body">
                                        <p>
                                            Jika opsi ini aktif dan aplikasi dijalankan di Windows, membuka halaman akan memeriksa
                                            apakah gateway dan queue sudah berjalan. Jika belum, aplikasi membuka jendela kecil
                                            di taskbar untuk menjalankan keduanya. Pemeriksaan dibatasi agar tidak menyalakan
                                            proses berulang kali.
                                        </p>
                                        <ul>
                                            <li>Gateway hanya dijalankan otomatis bila URL menunjuk ke <code>127.0.0.1</code> atau <code>localhost</code>.</li>
                                            <li>Queue worker tetap dapat dijalankan otomatis selama opsi ini aktif.</li>
                                            <li>Pada sistem selain Windows, layanan harus dijalankan manual.</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>

                            <div class="accordion-item help-faq-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faqS5" aria-expanded="false" aria-controls="faqS5">Bagaimana cara menjaga API key tetap aman?</button>
                                </h2>
                                <div id="faqS5" class="accordion-collapse collapse" data-bs-parent="#accSetting">
                                    <div class="accordion-body">
                                        <ul>
                                            <li>Gunakan kunci panjang dan sulit ditebak, bukan tanggal lahir atau nama cabang.</li>
                                            <li>Jangan kirim kunci melalui chat atau simpan di dokumen bersama.</li>
                                            <li>Halaman Bantuan hanya menampilkan status “Tersimpan/Belum diisi”, bukan nilai lengkapnya.</li>
                                            <li>Jika kunci bocor, ganti di <code>wa-gateway/.env</code>, restart gateway, lalu perbarui Pengaturan.</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>

                            <div class="accordion-item help-faq-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faqS6" aria-expanded="false" aria-controls="faqS6">Bisakah aplikasi diakses dari komputer atau jaringan lain?</button>
                                </h2>
                                <div id="faqS6" class="accordion-collapse collapse" data-bs-parent="#accSetting">
                                    <div class="accordion-body">
                                        <p>
                                            Bisa, selama alamat aplikasi dan alamat gateway dapat dijangkau serta API key sesuai.
                                            Namun fitur auto-start gateway hanya berfungsi jika gateway berada di komputer yang sama
                                            (alamat <code>localhost</code>).
                                        </p>
                                        <p>
                                            Pastikan hak akses jaringan dan pembatasan IP ditangani oleh administrator agar
                                            gateway tidak terbuka sembarangan.
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- AKUN & TEKNIS --}}
                    <div class="help-faq-group">
                        <h6 class="help-faq-group-title"><i class="bi bi-person-lock"></i>Akun &amp; Kendala Teknis</h6>
                        <div class="accordion" id="accTeknis">
                            <div class="accordion-item help-faq-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faqT1" aria-expanded="false" aria-controls="faqT1">Saya lupa password login. Bagaimana cara reset?</button>
                                </h2>
                                <div id="faqT1" class="accordion-collapse collapse" data-bs-parent="#accTeknis">
                                    <div class="accordion-body">
                                        <p>
                                            Menu login belum menyediakan tautan “Lupa password”. Hubungi administrator aplikasi
                                            agar akun direset. Setelah itu, login kembali dengan email dan password baru.
                                        </p>
                                        <p>
                                            Demi keamanan, jangan meminta administrator mengirimkan password lama melalui chat.
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <div class="accordion-item help-faq-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faqT2" aria-expanded="false" aria-controls="faqT2">Halaman tidak terbuka atau aplikasi terasa lama saat dibuka</button>
                                </h2>
                                <div id="faqT2" class="accordion-collapse collapse" data-bs-parent="#accTeknis">
                                    <div class="accordion-body">
                                        <p>
                                            Saat halaman dibuka, aplikasi mencoba memastikan gateway dan antrian berjalan.
                                            Proses ini hanya terjadi sesekali, tetapi dapat menambah beberapa detik pada pembukaan pertama.
                                        </p>
                                        <ul>
                                            <li>Pastikan Laragon (web server + MySQL) aktif.</li>
                                            <li>Pastikan koneksi database di <code>.env</code> sesuai.</li>
                                            <li>Jika gateway tidak merespons, pemeriksaan status menunggu hingga batas waktu gateway sebelum halaman tampil.</li>
                                            <li>Muat ulang halaman setelah layanan pendukung menyala.</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>

                            <div class="accordion-item help-faq-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faqT3" aria-expanded="false" aria-controls="faqT3">Di mana melihat log error aplikasi, gateway, dan antrian?</button>
                                </h2>
                                <div id="faqT3" class="accordion-collapse collapse" data-bs-parent="#accTeknis">
                                    <div class="accordion-body">
                                        <ul>
                                            <li>Aplikasi Laravel: <code>storage/logs/laravel.log</code>.</li>
                                            <li>Gateway WhatsApp: jendela terminal tempat <code>node server.js</code> berjalan.</li>
                                            <li>Queue worker: jendela tempat perintah <code>queue:work</code> dijalankan.</li>
                                            <li>Detail per penerima: kolom <b>Keterangan</b> di halaman detail campaign.</li>
                                        </ul>
                                        <p>
                                            Sertakan potongan log yang relevan saat melaporkan masalah agar admin lebih mudah
                                            menemukan penyebabnya.
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <div class="accordion-item help-faq-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faqT4" aria-expanded="false" aria-controls="faqT4">Apa yang harus disiapkan sebelum melaporkan masalah ke admin?</button>
                                </h2>
                                <div id="faqT4" class="accordion-collapse collapse" data-bs-parent="#accTeknis">
                                    <div class="accordion-body">
                                        <ul>
                                            <li>Jam dan tanggal saat masalah terjadi.</li>
                                            <li>Judul campaign dan jumlah penerima yang terkena.</li>
                                            <li>Status koneksi WhatsApp dan sisa kuota pada halaman Bantuan.</li>
                                            <li>Teks error persisnya atau screenshot halaman detail campaign.</li>
                                            <li>Nomor penerima contoh untuk ditelusuri (cukup 1–2 nomor).</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>

                            <div class="accordion-item help-faq-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faqT5" aria-expanded="false" aria-controls="faqT5">Browser apa yang sebaiknya dipakai?</button>
                                </h2>
                                <div id="faqT5" class="accordion-collapse collapse" data-bs-parent="#accTeknis">
                                    <div class="accordion-body">
                                        <p>
                                            Gunakan Chrome atau Edge versi terbaru. Halaman memakai JavaScript untuk pencarian FAQ,
                                            preview pesan, modal konfirmasi, dan pembaruan status otomatis. Jika tombol tidak merespons,
                                            muat ulang halaman atau hapus cache browser terlebih dahulu.
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div id="faqEmpty" class="help-empty d-none">
                        <i class="bi bi-search fs-1 d-block mb-2"></i>
                        <div class="fw-semibold mb-1">Tidak ada pertanyaan yang cocok</div>
                        <div class="small">Coba kata kunci lain, misalnya “QR”, “kuota”, “simulasi”, atau “gagal”.</div>
                    </div>
                </div>
            </section>

            {{-- STATUS --}}
            <section id="status" class="help-section card mb-3">
                <div class="card-header py-3">
                    <div class="help-section-title">
                        <span class="vl-ico ico-green"><i class="bi bi-clipboard-check"></i></span>
                        <div>
                            <h5>Memahami status di aplikasi</h5>
                            <p>Tiga kelompok status yang sering tertukar.</p>
                        </div>
                    </div>
                </div>
                <div class="card-body p-3 p-lg-4">
                    <h6 class="small fw-semibold mb-2" style="color:#0a2554;">1. Status koneksi WhatsApp</h6>
                    <div class="table-responsive mb-4">
                        <table class="table help-tbl align-middle mb-0">
                            <thead class="table-light"><tr><th style="width:190px;">Status</th><th>Artinya</th><th>Tindakan</th></tr></thead>
                            <tbody>
                                <tr><td><span class="badge bg-success">ready / Terhubung</span></td><td>Perangkat WhatsApp siap menerima perintah kirim.</td><td>Tidak perlu tindakan.</td></tr>
                                <tr><td><span class="badge bg-warning">qr</span></td><td>Menunggu pemindaian QR.</td><td>Scan dari menu Koneksi WhatsApp.</td></tr>
                                <tr><td><span class="badge bg-info">authenticating / starting</span></td><td>Gateway sedang menyiapkan sesi.</td><td>Tunggu, lalu muat ulang.</td></tr>
                                <tr><td><span class="badge bg-danger">disconnected</span></td><td>Sesi terputus.</td><td>Scan ulang atau reset sesi.</td></tr>
                                <tr><td><span class="badge bg-danger">unauthorized</span></td><td>API key tidak cocok.</td><td>Samakan kunci di Pengaturan dan <code>.env</code> gateway.</td></tr>
                                <tr><td><span class="badge bg-danger">offline</span></td><td>Gateway tidak dapat dihubungi.</td><td>Jalankan gateway atau periksa URL.</td></tr>
                            </tbody>
                        </table>
                    </div>

                    <h6 class="small fw-semibold mb-2" style="color:#0a2554;">2. Status campaign</h6>
                    <div class="table-responsive mb-4">
                        <table class="table help-tbl align-middle mb-0">
                            <thead class="table-light"><tr><th style="width:190px;">Status</th><th>Artinya</th><th>Tindakan</th></tr></thead>
                            <tbody>
                                <tr><td><span class="badge bg-primary">Berjalan</span></td><td>Masih ada penerima Menunggu; halaman detail memuat ulang otomatis.</td><td>Pantau progres.</td></tr>
                                <tr><td><span class="badge bg-success">Selesai</span></td><td>Semua penerima sudah diproses (terkirim/gagal/dibatalkan).</td><td>Evaluasi hasil, kirim ulang yang gagal bila perlu.</td></tr>
                                <tr><td><span class="badge bg-secondary">Dibatalkan</span></td><td>Sisa pengiriman dihentikan manual.</td><td>Buat campaign baru bila ingin melanjutkan.</td></tr>
                            </tbody>
                        </table>
                    </div>

                    <h6 class="small fw-semibold mb-2" style="color:#0a2554;">3. Status penerima</h6>
                    <div class="table-responsive">
                        <table class="table help-tbl align-middle mb-0">
                            <thead class="table-light"><tr><th style="width:190px;">Status</th><th>Artinya</th><th>Tindakan</th></tr></thead>
                            <tbody>
                                <tr><td><span class="badge bg-warning">Menunggu</span></td><td>Masih dalam antrian.</td><td>Pastikan queue worker berjalan.</td></tr>
                                <tr><td><span class="badge bg-success">Terkirim</span></td><td>Gateway mengonfirmasi berhasil.</td><td>Tidak perlu tindakan.</td></tr>
                                <tr><td><span class="badge bg-danger">Gagal</span></td><td>Ada error; lihat kolom Keterangan.</td><td>Perbaiki sebab lalu kirim ulang yang gagal.</td></tr>
                                <tr><td><span class="badge bg-secondary">Dibatalkan</span></td><td>Dihentikan saat campaign dibatalkan.</td><td>Tidak akan dikirim ulang otomatis.</td></tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </section>

            {{-- TROUBLESHOOTING --}}
            <section id="troubleshooting" class="help-section card mb-3">
                <div class="card-header py-3">
                    <div class="help-section-title">
                        <span class="vl-ico ico-amber"><i class="bi bi-tools"></i></span>
                        <div>
                            <h5>Troubleshooting cepat</h5>
                            <p>Cocokkan gejala yang Anda lihat dengan solusi di bawah ini.</p>
                        </div>
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table help-tbl align-middle mb-0">
                            <thead class="table-light">
                                <tr><th style="width:210px;">Gejala</th><th style="width:230px;">Kemungkinan penyebab</th><th>Solusi</th></tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td class="fw-semibold">Status “Gateway mati”</td>
                                    <td>Node gateway belum jalan, URL salah, atau auto-start nonaktif.</td>
                                    <td>Jalankan <code>start-gateway.bat</code>, cek URL di Pengaturan, aktifkan auto-start, lalu tes koneksi.</td>
                                </tr>
                                <tr>
                                    <td class="fw-semibold">Status “API key salah”</td>
                                    <td>Kunci di aplikasi dan <code>wa-gateway/.env</code> berbeda.</td>
                                    <td>Samakan kunci persis, restart gateway, simpan Pengaturan.</td>
                                </tr>
                                <tr>
                                    <td class="fw-semibold">QR tidak muncul</td>
                                    <td>Sesi masih disiapkan atau QR sudah kedaluwarsa.</td>
                                    <td>Tunggu beberapa detik, muat ulang halaman, atau klik Mulai ulang.</td>
                                </tr>
                                <tr>
                                    <td class="fw-semibold">Autentikasi macet terus</td>
                                    <td>Sesi lokal rusak.</td>
                                    <td>Klik Reset sesi, lalu scan QR dengan HP.</td>
                                </tr>
                                <tr>
                                    <td class="fw-semibold">Semua penerima tetap Menunggu</td>
                                    <td>Queue worker tidak berjalan.</td>
                                    <td>Jalankan <code>start-queue.bat</code> atau aktifkan auto-start; biarkan jendela worker terbuka.</td>
                                </tr>
                                <tr>
                                    <td class="fw-semibold">Ada penerima Gagal</td>
                                    <td>Nomor tidak aktif, gateway putus, atau kuota habis.</td>
                                    <td>Baca Keterangan pada detail campaign, perbaiki penyebab, lalu kirim ulang yang gagal.</td>
                                </tr>
                                <tr>
                                    <td class="fw-semibold">Campaign ditolak: melebihi batas harian</td>
                                    <td>Jumlah penerima lebih besar dari sisa kuota.</td>
                                    <td>Kurangi penerima, naikkan kuota di Pengaturan, atau tunggu hari berikutnya.</td>
                                </tr>
                                <tr>
                                    <td class="fw-semibold">Pesan tes berhasil, tapi blast tidak jalan</td>
                                    <td>Pesan tes langsung dikirim gateway; blast melalui antrian.</td>
                                    <td>Pastikan worker berjalan dan lihat status campaign di menu Riwayat.</td>
                                </tr>
                                <tr>
                                    <td class="fw-semibold">Import CSV hanya sedikit yang masuk</td>
                                    <td>Baris duplikat, nomor pendek, atau nama kosong.</td>
                                    <td>Perbaiki file sesuai format template, lalu impor ulang.</td>
                                </tr>
                                <tr>
                                    <td class="fw-semibold">Tombol di halaman tidak merespons</td>
                                    <td>JavaScript terblokir atau halaman belum dimuat penuh.</td>
                                    <td>Gunakan Chrome/Edge terbaru, muat ulang, lalu hapus cache jika perlu.</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </section>

            {{-- GLOSARIUM --}}
            <section id="glosarium" class="help-section card mb-3">
                <div class="card-header py-3">
                    <div class="help-section-title">
                        <span class="vl-ico ico-purple"><i class="bi bi-journal-bookmark"></i></span>
                        <div>
                            <h5>Glosarium istilah</h5>
                            <p>Istilah teknis yang muncul di aplikasi.</p>
                        </div>
                    </div>
                </div>
                <div class="card-body p-3 p-lg-4">
                    <dl class="help-kv mb-0">
                        <dt>Gateway WhatsApp</dt><dd>Layanan penghubung antara aplikasi dan WhatsApp, berjalan di Node.js pada alamat <code>gateway_url</code>.</dd>
                        <dt>API Key</dt><dd>Kunci rahasia untuk mengotorisasi aplikasi memanggil gateway.</dd>
                        <dt>QR / Perangkat tertaut</dt><dd>Cara menghubungkan nomor WhatsApp ke gateway tanpa memakai kata sandi.</dd>
                        <dt>Sesi</dt><dd>Data autentikasi yang disimpan gateway agar tidak perlu scan QR setiap kali aplikasi dibuka.</dd>
                        <dt>Campaign</dt><dd>Satu paket pengiriman yang berisi judul, template pesan, dan daftar penerima.</dd>
                        <dt>Penerima</dt><dd>Satu baris tujuan dalam campaign dengan status dan salinan pesan sendiri.</dd>
                        <dt>Queue / Antrian</dt><dd>Daftar job pengiriman yang diproses bertahap oleh worker.</dd>
                        <dt>Queue worker</dt><dd>Proses yang menjalankan job antrian; dijalankan lewat <code>queue:work</code>.</dd>
                        <dt>Delay</dt><dd>Jeda acak antar dua pesan berturut-turut, dalam detik.</dd>
                        <dt>Batch</dt><dd>Kelompok sejumlah pesan sebelum jeda panjang ditambahkan.</dd>
                        <dt>Kuota harian</dt><dd>Batas pesan nyata yang dikirim dalam satu hari kalender.</dd>
                        <dt>Mode simulasi</dt><dd>Alur pengiriman dijalankan tanpa pesan benar-benar sampai ke WhatsApp.</dd>
                        <dt>Placeholder</dt><dd>Teks seperti <code>{nama}</code> yang diganti otomatis dengan data penerima.</dd>
                    </dl>
                </div>
            </section>

            {{-- KONTAK --}}
            <section id="kontak" class="help-section card mb-3">
                <div class="card-header py-3">
                    <div class="help-section-title">
                        <span class="vl-ico ico-teal"><i class="bi bi-headset"></i></span>
                        <div>
                            <h5>Masih butuh bantuan?</h5>
                            <p>Hubungi administrator aplikasi / tim IT POS KC Bantul 55700.</p>
                        </div>
                    </div>
                </div>
                <div class="card-body p-3 p-lg-4">
                    <div class="help-callout">
                        <span class="vl-ico ico-teal"><i class="bi bi-chat-dots"></i></span>
                        <div>
                            <h6>Sampaikan informasi berikut agar masalah lebih cepat ditangani</h6>
                            <p>
                                Jam kejadian, judul campaign, status WhatsApp di halaman Bantuan, sisa kuota,
                                teks error persisnya, serta screenshot halaman detail campaign bila ada.
                            </p>
                        </div>
                    </div>
                    <div class="row g-3 mt-1">
                        <div class="col-12 col-md-6">
                            <div class="p-3 rounded-3 border h-100" style="background:#f8fafc;">
                                <div class="small fw-semibold mb-1" style="color:#0a2554;"><i class="bi bi-1-circle me-1"></i>Cek dulu sendiri</div>
                                <div class="small text-muted" style="line-height:1.6;">
                                    Coba langkah di bagian Troubleshooting, muat ulang halaman, lalu cek kembali status gateway dan antrian.
                                </div>
                            </div>
                        </div>
                        <div class="col-12 col-md-6">
                            <div class="p-3 rounded-3 border h-100" style="background:#f8fafc;">
                                <div class="small fw-semibold mb-1" style="color:#0a2554;"><i class="bi bi-2-circle me-1"></i>Laporkan dengan jelas</div>
                                <div class="small text-muted" style="line-height:1.6;">
                                    Sertakan nomor penerima contoh bila masalah hanya terjadi pada sebagian kontak.
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="help-note mb-0 mt-3">
                        <i class="bi bi-shield-check me-1"></i>
                        Gunakan aplikasi secara bijak sesuai kebijakan WhatsApp dan kebijakan internal kantor.
                    </div>
                </div>
            </section>

        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
(function () {
    const input   = document.getElementById('helpSearch');
    const clear   = document.getElementById('helpSearchClear');
    const counter = document.getElementById('faqCount');
    const empty   = document.getElementById('faqEmpty');
    const items   = Array.from(document.querySelectorAll('.help-faq-item'));
    const groups  = Array.from(document.querySelectorAll('.help-faq-group'));
    const total   = items.length;

    function normalize(text) {
        return (text || '')
            .toLowerCase()
            .normalize('NFD')
            .replace(/[\u0300-\u036f]/g, '');
    }

    function applySearch() {
        const query = normalize(input.value.trim());
        let shown = 0;

        items.forEach(function (item) {
            const haystack = normalize((item.dataset.search || '') + ' ' + item.textContent);
            const match = !query || haystack.indexOf(query) !== -1;
            item.hidden = !match;
            if (match) shown++;
        });

        groups.forEach(function (group) {
            group.hidden = !Array.from(group.querySelectorAll('.help-faq-item')).some(function (item) {
                return !item.hidden;
            });
        });

        counter.textContent = query ? shown + ' dari ' + total + ' pertanyaan' : total + ' pertanyaan';
        empty.classList.toggle('d-none', shown !== 0);
        clear.classList.toggle('d-none', !query);
    }

    input.addEventListener('input', applySearch);
    clear.addEventListener('click', function () {
        input.value = '';
        applySearch();
        input.focus();
    });

    document.getElementById('faqExpand').addEventListener('click', function () {
        document.querySelectorAll('.help-faq-item:not([hidden]) .collapse').forEach(function (el) {
            bootstrap.Collapse.getOrCreateInstance(el, { toggle: false }).show();
        });
    });
    document.getElementById('faqCollapse').addEventListener('click', function () {
        document.querySelectorAll('.help-faq-item .collapse').forEach(function (el) {
            bootstrap.Collapse.getOrCreateInstance(el, { toggle: false }).hide();
        });
    });

    const links = Array.from(document.querySelectorAll('.help-nav a'));
    const sections = links
        .map(function (link) { return document.querySelector(link.getAttribute('href')); })
        .filter(Boolean);

    function setActive(href) {
        links.forEach(function (link) {
            link.classList.toggle('is-active', link.getAttribute('href') === href);
        });
    }

    links.forEach(function (link) {
        link.addEventListener('click', function () { setActive(link.getAttribute('href')); });
    });

    if (location.hash) {
        try {
            if (document.querySelector(location.hash)) setActive(location.hash);
        } catch (e) { /* abaikan hash tidak valid */ }
    }

    if ('IntersectionObserver' in window) {
        const observer = new IntersectionObserver(function (entries) {
            const visible = entries.filter(function (entry) { return entry.isIntersecting; })
                .sort(function (a, b) { return b.intersectionRatio - a.intersectionRatio; })[0];
            if (visible) setActive('#' + visible.target.id);
        }, { rootMargin: '-120px 0px -65% 0px', threshold: [0, 0.1, 0.5] });

        sections.forEach(function (section) { observer.observe(section); });
    }

    applySearch();
})();
</script>
@endpush
