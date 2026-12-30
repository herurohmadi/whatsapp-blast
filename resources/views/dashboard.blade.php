@extends('layouts.app')

@php
    $waMap = [
        'ready'          => ['Terhubung', 'success', 'bi-check-circle-fill', 'WhatsApp siap digunakan untuk pengiriman pesan layanan.'],
        'qr'             => ['Menunggu scan QR', 'warning', 'bi-qr-code', 'Silakan scan QR untuk menghubungkan WhatsApp.'],
        'authenticating' => ['Memproses login', 'info', 'bi-hourglass-split', 'Sedang memproses autentikasi perangkat.'],
        'starting'       => ['Gateway memulai', 'secondary', 'bi-arrow-repeat', 'Gateway WhatsApp sedang dimulai.'],
        'disconnected'   => ['Terputus', 'danger', 'bi-x-circle-fill', 'Koneksi WhatsApp terputus. Silakan hubungkan kembali.'],
        'error'          => ['Error', 'danger', 'bi-exclamation-triangle-fill', 'Terjadi kendala pada koneksi WhatsApp.'],
        'offline'        => ['Gateway mati', 'danger', 'bi-wifi-off', 'Gateway tidak aktif. Pastikan layanan gateway berjalan.'],
        'unauthorized'   => ['API key salah', 'danger', 'bi-key-fill', 'API key tidak sesuai. Periksa pengaturan.'],
    ];
    [$waText, $waColor, $waIcon, $waDesc] = $waMap[$waStatus['status'] ?? 'offline'] ?? [$waStatus['status'] ?? 'Tidak diketahui', 'secondary', 'bi-question-circle', 'Status tidak diketahui.'];
    $isReady = ($waStatus['status'] ?? '') === 'ready';
    $hour = (int) now()->format('H');
    $salam = $hour < 11 ? 'Selamat pagi' : ($hour < 15 ? 'Selamat siang' : ($hour < 18 ? 'Selamat sore' : 'Selamat malam'));

    // Angka turunan untuk tampilan (tidak mengubah data/logika)
    $kirim = (int) $stats['terkirim'];
    $gagal = (int) $stats['gagal'];
    $totalPesan = $kirim + $gagal;
    $rate = $totalPesan > 0 ? (int) round($kirim / $totalPesan * 100) : 0;
    $pKirim = $totalPesan > 0 ? round($kirim / $totalPesan * 100, 2) : 0;
    $pGagal = $totalPesan > 0 ? round($gagal / $totalPesan * 100, 2) : 0;
    $rataPerCampaign = $stats['campaign'] > 0 ? (int) round($totalPesan / $stats['campaign']) : 0;

    // Gauge setengah lingkaran
    $ticks = 44; $cx = 160; $cy = 158; $r1 = 100; $r2 = 130;
    $filled = (int) round($ticks * $rate / 100);
@endphp

@section('title', 'Dashboard')
@section('heading', 'Ringkasan Layanan')
@section('subtitle', $salam . ', ' . auth()->user()->name . ' - ini kondisi pengiriman pesan layanan Anda saat ini.')

@section('page_actions')
    <a href="{{ route('campaigns.index') }}" class="vl-btn-ghost"><i class="bi bi-clock-history"></i> Riwayat</a>
    <a href="{{ route('blast.create') }}" class="vl-btn-solid">Kirim Pesan <span class="plus"><i class="bi bi-plus-lg"></i></span></a>
@endsection

@section('content')
<div class="container-fluid px-0">

    {{-- STATISTIK UTAMA --}}
    <div class="row g-3">
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="vl-stat">
                <div class="vl-stat-top">
                    <span class="vl-ico"><i class="bi bi-person-lines-fill"></i></span>
                    <span class="vl-stat-label">Total Kontak</span>
                    <span class="vl-chip">Tersimpan</span>
                </div>
                <div class="vl-stat-num">{{ number_format($stats['kontak']) }}<small>kontak</small></div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="vl-stat">
                <div class="vl-stat-top">
                    <span class="vl-ico"><i class="bi bi-megaphone"></i></span>
                    <span class="vl-stat-label">Total Campaign</span>
                    <span class="vl-chip">Riwayat</span>
                </div>
                <div class="vl-stat-num">{{ number_format($stats['campaign']) }}<small>pengiriman</small></div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="vl-stat">
                <div class="vl-stat-top">
                    <span class="vl-ico"><i class="bi bi-check2-circle"></i></span>
                    <span class="vl-stat-label">Pesan Terkirim</span>
                    @if ($totalPesan > 0)
                        <span class="vl-chip is-success"><i class="bi bi-arrow-up-right"></i>{{ $rate }}% berhasil</span>
                    @else
                        <span class="vl-chip">Belum ada</span>
                    @endif
                </div>
                <div class="vl-stat-num">{{ number_format($kirim) }}<small>pesan</small></div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="vl-stat">
                <div class="vl-stat-top">
                    <span class="vl-ico"><i class="bi bi-exclamation-circle"></i></span>
                    <span class="vl-stat-label">Pesan Gagal</span>
                    @if ($gagal > 0)
                        <span class="vl-chip is-danger"><i class="bi bi-exclamation-triangle"></i>Perlu dicek</span>
                    @else
                        <span class="vl-chip is-success">Aman</span>
                    @endif
                </div>
                <div class="vl-stat-num">{{ number_format($gagal) }}<small>pesan</small></div>
            </div>
        </div>
    </div>

    {{-- BARIS 2: RINGKASAN - GAUGE - WHATSAPP --}}
    <div class="row g-3 mt-0">
        <div class="col-12 col-xl-5">
            <div class="card h-100">
                <div class="vl-card-head">
                    <span class="vl-ico"><i class="bi bi-activity"></i></span>
                    <div class="grow">
                        <h3>Aktivitas Pengiriman</h3>
                        <p>Seluruh campaign sampai saat ini</p>
                    </div>
                </div>
                <div class="vl-card-body">
                    <div class="d-flex align-items-baseline flex-wrap gap-2 mb-3">
                        <span class="vl-big">{{ number_format($totalPesan) }}<small>pesan diproses</small></span>
                        @if ($totalPesan > 0)
                            <span class="vl-chip is-success"><i class="bi bi-arrow-up-right"></i>{{ $rate }}% terkirim</span>
                        @endif
                    </div>

                    <div class="vl-bar" role="img" aria-label="Perbandingan pesan terkirim dan gagal">
                        @if ($totalPesan > 0)
                            @if ($kirim > 0)<span style="flex: {{ $pKirim }} 1 0; background: linear-gradient(90deg, #0a8ee6, #0057ad);"></span>@endif
                            @if ($gagal > 0)<span style="flex: {{ $pGagal }} 1 0; background: var(--vl-coral);"></span>@endif
                        @else
                            <span class="empty"></span>
                        @endif
                    </div>
                    <div class="vl-legend">
                        <span><i style="background:#0a8ee6"></i>Terkirim<b>{{ number_format($kirim) }}</b></span>
                        <span><i style="background:var(--vl-coral)"></i>Gagal<b>{{ number_format($gagal) }}</b></span>
                    </div>

                    <div class="vl-tiles">
                        <div class="vl-tile t-mint"><span>Kontak</span><b>{{ number_format($stats['kontak']) }}</b></div>
                        <div class="vl-tile t-purple"><span>Campaign</span><b>{{ number_format($stats['campaign']) }}</b></div>
                        <div class="vl-tile t-amber"><span>Per campaign</span><b>{{ number_format($rataPerCampaign) }}</b></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-md-6 col-xl-4">
            <div class="card h-100">
                <div class="vl-card-head">
                    <span class="vl-ico"><i class="bi bi-speedometer2"></i></span>
                    <div class="grow">
                        <h3>Tingkat Keberhasilan</h3>
                        <p>Pesan terkirim dari seluruh pesan diproses</p>
                    </div>
                </div>
                <div class="vl-card-body">
                    <div class="vl-gauge">
                        <svg viewBox="0 0 320 170" role="img" aria-label="Tingkat keberhasilan {{ $rate }} persen">
                            @for ($i = 0; $i < $ticks; $i++)
                                @php
                                    $a = M_PI + M_PI * ($i + 0.5) / $ticks;
                                    $x1 = round($cx + $r1 * cos($a), 2); $y1 = round($cy + $r1 * sin($a), 2);
                                    $x2 = round($cx + $r2 * cos($a), 2); $y2 = round($cy + $r2 * sin($a), 2);
                                    $on = $i < $filled;
                                    $shade = $on ? sprintf('hsl(%d, 72%%, %d%%)', 184 + (int) round(8 * $i / $ticks), 46 - (int) round(14 * $i / $ticks)) : '#dce6f4';
                                @endphp
                                <line x1="{{ $x1 }}" y1="{{ $y1 }}" x2="{{ $x2 }}" y2="{{ $y2 }}" stroke="{{ $shade }}" stroke-width="4.2" stroke-linecap="round"/>
                            @endfor
                        </svg>
                        <div class="center">
                            <b>{{ $rate }}%</b>
                            <span>berhasil terkirim</span>
                        </div>
                    </div>

                    <div class="vl-tiles">
                        <div class="vl-tile"><span>Terkirim</span><b>{{ number_format($kirim) }}</b></div>
                        <div class="vl-tile"><span>Gagal</span><b>{{ number_format($gagal) }}</b></div>
                        <div class="vl-tile"><span>Total</span><b>{{ number_format($totalPesan) }}</b></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-md-6 col-xl-3">
            <div class="vl-dark">
                <div class="vl-card-head">
                    <span class="vl-ico"><i class="bi bi-whatsapp"></i></span>
                    <div class="grow">
                        <h3>Koneksi WhatsApp</h3>
                        <p>Gateway pengiriman pesan</p>
                    </div>
                    <span class="vl-chip is-{{ $waColor }}">{{ $isReady ? 'Aktif' : 'Perlu cek' }}</span>
                </div>

                @if ($isReady)
                    <div class="vl-dark-tiles">
                        <div class="vl-dark-tile"><b>{{ $waStatus['name'] ?? 'WhatsApp' }}</b><span>Perangkat</span></div>
                        <div class="vl-dark-tile"><b>{{ $waStatus['number'] ?? '-' }}</b><span>Nomor</span></div>
                    </div>
                    <p class="msg">{{ $waDesc }}</p>
                @else
                    <div class="vl-dark-tiles">
                        <div class="vl-dark-tile" style="grid-column: 1 / -1;"><b><i class="bi {{ $waIcon }} me-1"></i>{{ $waText }}</b><span>Status saat ini</span></div>
                    </div>
                    <p class="msg">{{ $waStatus['message'] ?? $waStatus['error'] ?? $waDesc }}</p>
                @endif

                <div class="vl-dark-cta">
                    <div>
                        <b>{{ $isReady ? 'Siap mengirim' : 'WhatsApp belum siap' }}</b>
                        <span>{{ $isReady ? 'Kelola perangkat tertaut' : 'Hubungkan perangkat Anda' }}</span>
                    </div>
                    <a href="{{ route('whatsapp.index') }}">{{ $isReady ? 'Kelola' : 'Hubungkan' }} <i class="bi bi-arrow-right"></i></a>
                </div>
            </div>
        </div>
    </div>

    {{-- BARIS 3: AKSI CEPAT - PENGINGAT --}}
    <div class="row g-3 mt-0">
        <div class="col-12 col-xl-7">
            <div class="card h-100">
                <div class="vl-card-head">
                    <span class="vl-ico"><i class="bi bi-lightning-charge"></i></span>
                    <div class="grow">
                        <h3>Aksi Cepat</h3>
                        <p>Pintasan ke pekerjaan yang paling sering dilakukan</p>
                    </div>
                </div>
                <div class="vl-card-body">
                    <div class="vl-quick">
                        <a href="{{ route('blast.create') }}">
                            <span class="vl-ico ico-teal"><i class="bi bi-send"></i></span>
                            <span><b>Kirim Pesan Layanan</b><small>Buat dan jadwalkan pengiriman pesan</small></span>
                        </a>
                        <a href="{{ route('contacts.index') }}">
                            <span class="vl-ico ico-purple"><i class="bi bi-person-lines-fill"></i></span>
                            <span><b>Kelola Kontak</b><small>Tambah atau impor data pelanggan</small></span>
                        </a>
                        <a href="{{ route('campaigns.index') }}">
                            <span class="vl-ico ico-amber"><i class="bi bi-clock-history"></i></span>
                            <span><b>Riwayat Pengiriman</b><small>Lihat status dan hasil pengiriman</small></span>
                        </a>
                        @if (auth()->user()->isAdmin())
                            <a href="{{ route('settings.index') }}">
                                <span class="vl-ico ico-green"><i class="bi bi-sliders"></i></span>
                                <span><b>Pengaturan Pengiriman</b><small>Atur jeda, batas harian, dan gateway</small></span>
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-xl-5">
            <div class="card h-100">
                <div class="vl-card-head">
                    <span class="vl-ico"><i class="bi bi-shield-check"></i></span>
                    <div class="grow">
                        <h3>Pengingat Keamanan</h3>
                        <p>Agar nomor tetap aman dari pembatasan WhatsApp</p>
                    </div>
                </div>
                <div class="vl-card-body">
                    <div class="vl-tiles" style="margin-top:0;">
                        <div class="vl-tile t-purple"><span>Jeda</span><b style="font-size:.95rem;"><i class="bi bi-shuffle me-1"></i>Acak</b></div>
                        <div class="vl-tile t-mint"><span>Kuota</span><b style="font-size:.95rem;"><i class="bi bi-speedometer2 me-1"></i>Harian</b></div>
                        <div class="vl-tile t-amber"><span>Isi pesan</span><b style="font-size:.95rem;"><i class="bi bi-chat-heart me-1"></i>Relevan</b></div>
                    </div>
                    <p class="small text-muted mt-3 mb-0">Gunakan jeda acak, batasi kuota harian, dan kirim pesan yang relevan untuk pelanggan agar nomor tetap aman dari pembatasan WhatsApp.</p>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection
