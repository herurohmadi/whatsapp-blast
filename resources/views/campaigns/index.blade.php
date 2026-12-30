@extends('layouts.app')
@section('title', 'Riwayat Pengiriman')

@php
    $exportParams = array_filter([
        'date_from' => $filters['date_from'] ?? null,
        'date_to'   => $filters['date_to'] ?? null,
    ], fn ($value) => $value !== null && $value !== '');

    $today = now()->toDateString();
    $weekFrom = now()->subDays(6)->toDateString();
    $monthFrom = now()->subDays(29)->toDateString();
    $isToday = $filters['date_from'] === $today && $filters['date_to'] === $today;
    $isWeek = $filters['date_from'] === $weekFrom && $filters['date_to'] === $today;
    $isMonth = $filters['date_from'] === $monthFrom && $filters['date_to'] === $today;
    $isAll = ! $filters['active'];
    $bulan = ['01' => 'Jan', '02' => 'Feb', '03' => 'Mar', '04' => 'Apr', '05' => 'Mei', '06' => 'Jun',
              '07' => 'Jul', '08' => 'Agu', '09' => 'Sep', '10' => 'Okt', '11' => 'Nov', '12' => 'Des'];
@endphp

@section('heading', 'Riwayat Pengiriman')
@section('subtitle', 'Pantau performa pengiriman pesan layanan, saring berdasarkan tanggal, dan buka detail setiap campaign.')

@section('page_actions')
    <a href="{{ route('campaigns.export', $exportParams) }}" class="vl-btn-ghost">
        <i class="bi bi-file-earmark-spreadsheet"></i> Export XLSX
    </a>
    <a href="{{ route('blast.create') }}" class="vl-btn-solid">
        Kirim Pesan <span class="plus"><i class="bi bi-plus-lg"></i></span>
    </a>
@endsection

@section('content')
<div class="container-fluid px-0">

    @if ($errors->any())
        <div class="alert alert-danger border-0 mb-3">
            <div class="fw-semibold mb-1"><i class="bi bi-exclamation-triangle-fill me-1"></i>Periksa kembali input Anda:</div>
            <ul class="mb-0 small">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- RINGKASAN --}}
    <div class="row g-3 mb-3">
        <div class="col-6 col-xl-3">
            <div class="cp-stat is-main">
                <div class="cp-stat-icon"><i class="bi bi-collection-play"></i></div>
                <div class="min-w-0">
                    <div class="cp-stat-label">Total Riwayat</div>
                    <div class="cp-stat-num">{{ number_format($summary['campaigns']) }}</div>
                    <div class="cp-stat-sub">{{ number_format($summary['total']) }} pesan tercatat</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="cp-stat is-success">
                <div class="cp-stat-icon"><i class="bi bi-check2-circle"></i></div>
                <div class="min-w-0">
                    <div class="cp-stat-label">Terkirim</div>
                    <div class="cp-stat-num">
                        {{ number_format($summary['sent']) }}
                        @if ($summary['sent'] + $summary['failed'] > 0)
                            <span class="cp-rate">{{ $summary['rate'] }}%</span>
                        @endif
                    </div>
                    <div class="cp-stat-sub">Tingkat keberhasilan</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="cp-stat is-danger">
                <div class="cp-stat-icon"><i class="bi bi-exclamation-circle"></i></div>
                <div class="min-w-0">
                    <div class="cp-stat-label">Gagal</div>
                    <div class="cp-stat-num">{{ number_format($summary['failed']) }}</div>
                    <div class="cp-stat-sub">{{ $summary['failed'] > 0 ? 'Perlu dicek & kirim ulang' : 'Tidak ada kendala' }}</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="cp-stat is-warning">
                <div class="cp-stat-icon"><i class="bi bi-hourglass-split"></i></div>
                <div class="min-w-0">
                    <div class="cp-stat-label">Dalam Proses</div>
                    <div class="cp-stat-num">{{ number_format($summary['pending']) }}</div>
                    <div class="cp-stat-sub">Menunggu / sedang dikirim</div>
                </div>
            </div>
        </div>
    </div>

    {{-- FILTER TANGGAL --}}
    <div class="card cp-filter-card mb-3">
        <div class="card-body">
            <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3">
                <div class="d-flex align-items-center gap-2">
                    <span class="cp-icon-soft"><i class="bi bi-calendar-range"></i></span>
                    <div>
                        <div class="fw-semibold">Filter Tanggal Kirim</div>
                        <div class="small text-muted">Tampilkan riwayat berdasarkan waktu pesan dikirim atau diproses.</div>
                    </div>
                </div>
                <div class="d-flex flex-wrap gap-2">
                    <a href="{{ route('campaigns.index', ['date_from' => $today, 'date_to' => $today]) }}" class="cp-chip-link {{ $isToday ? 'is-active' : '' }}"><i class="bi bi-sun"></i>Hari ini</a>
                    <a href="{{ route('campaigns.index', ['date_from' => $weekFrom, 'date_to' => $today]) }}" class="cp-chip-link {{ $isWeek ? 'is-active' : '' }}"><i class="bi bi-calendar-week"></i>7 Hari</a>
                    <a href="{{ route('campaigns.index', ['date_from' => $monthFrom, 'date_to' => $today]) }}" class="cp-chip-link {{ $isMonth ? 'is-active' : '' }}"><i class="bi bi-calendar-month"></i>30 Hari</a>
                    <a href="{{ route('campaigns.index') }}" class="cp-chip-link {{ $isAll ? 'is-active' : '' }}"><i class="bi bi-infinity"></i>Semua</a>
                </div>
            </div>

            <form action="{{ route('campaigns.index') }}" method="GET" class="mt-3">
                <div class="row g-2 align-items-end">
                    <div class="col-12 col-md-4 col-lg-3">
                        <label class="form-label small mb-1" for="date_from">Tanggal awal</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-calendar3"></i></span>
                            <input type="date" id="date_from" name="date_from" value="{{ old('date_from', $filters['date_from']) }}" class="form-control">
                        </div>
                    </div>
                    <div class="col-12 col-md-4 col-lg-3">
                        <label class="form-label small mb-1" for="date_to">Tanggal akhir</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-calendar-check"></i></span>
                            <input type="date" id="date_to" name="date_to" value="{{ old('date_to', $filters['date_to']) }}" class="form-control">
                        </div>
                    </div>
                    <div class="col-12 col-md-4 col-lg-3">
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-pos flex-fill"><i class="bi bi-funnel me-1"></i>Terapkan</button>
                            <a href="{{ route('campaigns.index') }}" class="btn btn-light border" title="Reset filter"><i class="bi bi-arrow-counterclockwise"></i></a>
                        </div>
                    </div>
                    <div class="col-12 col-lg-3">
                        <div class="cp-filter-note">
                            <i class="bi bi-info-circle me-1"></i>Kosongkan tanggal untuk menampilkan semua riwayat.
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- DAFTAR RIWAYAT --}}
    <div class="card cp-list-card">
        <div class="card-header cp-table-head">
            <div class="d-flex align-items-center gap-2 flex-wrap">
                <span class="cp-icon-soft"><i class="bi bi-clock-history"></i></span>
                <div>
                    <h6 class="mb-0">Daftar Riwayat</h6>
                    <div class="small text-muted">
                        {{ number_format($campaigns->total()) }} campaign ditemukan
                        @if ($filters['active'])
                            &middot; {{ $filters['date_from'] ?: '...' }} s/d {{ $filters['date_to'] ?: '...' }}
                        @endif
                    </div>
                </div>
                @if ($filters['active'])
                    <span class="badge bg-info"><i class="bi bi-funnel me-1"></i>Terfilter</span>
                @endif
            </div>

            @if (auth()->user()->isAdmin())
                <div class="d-flex flex-wrap gap-2">
                    @if ($filters['active'])
                        <form action="{{ route('campaigns.destroy-all') }}" method="POST"
                              data-confirm="Hapus {{ $campaigns->total() }} riwayat yang sesuai filter tanggal? Tindakan ini tidak dapat dibatalkan."
                              data-confirm-title="Hapus Riwayat Terfilter" data-confirm-button="Ya, hapus" data-confirm-class="btn-danger">
                            @csrf
                            @method('DELETE')
                            <input type="hidden" name="filtered" value="1">
                            <input type="hidden" name="date_from" value="{{ $filters['date_from'] }}">
                            <input type="hidden" name="date_to" value="{{ $filters['date_to'] }}">
                            <button type="submit" class="btn btn-sm btn-outline-danger">
                                <i class="bi bi-eraser me-1"></i>Hapus Terfilter
                            </button>
                        </form>
                    @endif

                    <form action="{{ route('campaigns.destroy-all') }}" method="POST"
                          data-confirm="Hapus SEMUA riwayat pesan? Pesan yang sudah terkirim tidak bisa dikembalikan. Filter tanggal akan diabaikan."
                          data-confirm-title="Hapus Semua Riwayat" data-confirm-button="Ya, hapus semua" data-confirm-class="btn-danger">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-outline-danger">
                            <i class="bi bi-trash3 me-1"></i>Hapus Semua
                        </button>
                    </form>
                </div>
            @endif
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 cp-table">
                <thead class="table-light">
                    <tr>
                        <th class="ps-3">Campaign</th>
                        <th>Waktu</th>
                        <th>Hasil Pengiriman</th>
                        <th>Status</th>
                        <th class="text-end pe-3">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                @forelse ($campaigns as $c)
                    @php
                        $total = (int) ($c->filtered_count ?? $c->total);
                        $sent = (int) $c->sent_count;
                        $failed = (int) $c->failed_count;
                        $pct = $total > 0 ? (int) round($sent / $total * 100) : 0;
                        $tgl = $c->created_at;
                    @endphp
                    <tr>
                        <td class="ps-3">
                            <div class="d-flex align-items-start gap-2">
                                <span class="cp-row-icon"><i class="bi bi-chat-left-text"></i></span>
                                <div class="min-w-0">
                                    <a href="{{ route('campaigns.show', $c) }}" class="cp-title-link">{{ $c->title }}</a>
                                    <div class="cp-preview" title="{{ $c->message }}">
                                        {{ \Illuminate\Support\Str::limit($c->message, 90) }}
                                    </div>
                                </div>
                            </div>
                        </td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <div class="cp-date-badge">
                                    <b>{{ $tgl->format('d') }}</b>
                                    <span>{{ $bulan[$tgl->format('m')] ?? $tgl->format('m') }}</span>
                                </div>
                                <div>
                                    <div class="fw-semibold small">{{ $tgl->format('Y') }} &middot; {{ $tgl->format('H:i') }}</div>
                                    <div class="text-muted cp-tiny">Dibuat</div>
                                    @if ($c->last_sent_at)
                                        <div class="text-muted cp-tiny mt-1"><i class="bi bi-send-check me-1"></i>Terakhir: {{ $c->last_sent_at->format('d/m H:i') }}</div>
                                    @endif
                                </div>
                            </div>
                        </td>
                        <td>
                            <div class="cp-metrics">
                                <span class="cp-pill is-total"><i class="bi bi-people"></i>{{ number_format($total) }} total</span>
                                <span class="cp-pill is-sent"><i class="bi bi-check2"></i>{{ number_format($sent) }} terkirim</span>
                                <span class="cp-pill {{ $failed > 0 ? 'is-failed' : 'is-zero' }}"><i class="bi bi-x-lg"></i>{{ number_format($failed) }} gagal</span>
                            </div>
                            <div class="cp-mini-progress" role="img" aria-label="{{ $pct }} persen terkirim">
                                <span style="width: {{ $pct }}%;"></span>
                            </div>
                            <div class="cp-mini-label">{{ $pct }}% dari total terkirim</div>
                        </td>
                        <td>
                            <span class="badge bg-{{ $c->status_color }} cp-status"><span class="dot"></span>{{ $c->status_label }}</span>
                        </td>
                        <td class="text-end pe-3">
                            <div class="cp-actions">
                                <a href="{{ route('campaigns.show', $c) }}" class="btn btn-sm btn-outline-pos cp-btn">
                                    <i class="bi bi-eye"></i><span>Detail</span>
                                </a>
                                @if ($c->status === 'running')
                                    <form action="{{ route('campaigns.cancel', $c) }}" method="POST"
                                          data-confirm="Batalkan sisa pengiriman untuk campaign ini? Pesan yang sudah terkirim tidak akan ditarik."
                                          data-confirm-title="Batalkan Pengiriman" data-confirm-button="Ya, batalkan" data-confirm-class="btn-danger">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-outline-danger cp-btn">
                                            <i class="bi bi-x-circle"></i><span>Batalkan</span>
                                        </button>
                                    </form>
                                @elseif ($c->failed_count > 0)
                                    <form action="{{ route('campaigns.retry', $c) }}" method="POST"
                                          data-confirm="Kirim ulang semua pesan yang gagal pada campaign ini?"
                                          data-confirm-title="Kirim Ulang" data-confirm-button="Ya, kirim ulang" data-confirm-class="btn-pos">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-outline-pos cp-btn">
                                            <i class="bi bi-arrow-repeat"></i><span>Kirim ulang</span>
                                        </button>
                                    </form>
                                @endif
                                @if (auth()->user()->isAdmin())
                                    <form action="{{ route('campaigns.destroy', $c) }}" method="POST"
                                          data-confirm="Hapus riwayat &quot;{{ $c->title }}&quot; beserta seluruh detail penerimanya? Tindakan ini tidak dapat dibatalkan."
                                          data-confirm-title="Hapus Riwayat" data-confirm-button="Ya, hapus" data-confirm-class="btn-danger">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="vl-icon-btn is-del" title="Hapus" aria-label="Hapus riwayat {{ $c->title }}">
                                            <i class="bi bi-trash3"></i>
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center py-5">
                            <div class="cp-empty">
                                <span class="cp-empty-icon"><i class="bi bi-clock-history"></i></span>
                                <div class="cp-empty-title">
                                    {{ $filters['active'] ? 'Tidak ada riwayat pada rentang tanggal ini' : 'Belum ada riwayat pengiriman' }}
                                </div>
                                <div class="small text-muted mt-1">
                                    {{ $filters['active'] ? 'Coba ubah tanggal awal/akhir atau tampilkan semua riwayat.' : 'Mulai kirim pesan layanan, riwayatnya akan muncul di sini.' }}
                                </div>
                                <div class="d-flex justify-content-center gap-2 flex-wrap mt-3">
                                    @if ($filters['active'])
                                        <a href="{{ route('campaigns.index') }}" class="btn btn-sm btn-outline-pos"><i class="bi bi-arrow-counterclockwise me-1"></i>Tampilkan Semua</a>
                                    @endif
                                    <a href="{{ route('blast.create') }}" class="btn btn-sm btn-pos"><i class="bi bi-send me-1"></i>Kirim Pesan</a>
                                </div>
                            </div>
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>

        @if ($campaigns->hasPages() || $campaigns->total() > 0)
        <div class="card-footer py-3">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2">
                <div class="small text-muted">
                    Menampilkan <b>{{ $campaigns->firstItem() ?? 0 }}-{{ $campaigns->lastItem() ?? 0 }}</b> dari <b>{{ $campaigns->total() }}</b> campaign
                </div>
                <div>{{ $campaigns->links() }}</div>
            </div>
        </div>
        @endif
    </div>
</div>
@endsection

@push('styles')
<style>
    .cp-stat {
        display: flex; align-items: center; gap: .9rem; height: 100%; padding: 1rem 1.1rem;
        border-radius: 20px; background: rgba(255, 255, 255, .9); border: 1px solid #d8e6f8;
        box-shadow: 0 10px 26px rgba(7, 53, 121, .10); position: relative; overflow: hidden;
    }
    .cp-stat::after {
        content: ""; position: absolute; right: -26px; top: -26px; width: 92px; height: 92px; border-radius: 50%;
        background: var(--cp-soft, #e6f1fd); opacity: .7; pointer-events: none;
    }
    .cp-stat > * { position: relative; z-index: 1; }
    .cp-stat-icon {
        width: 46px; height: 46px; border-radius: 15px; display: inline-flex; align-items: center; justify-content: center;
        font-size: 1.2rem; flex-shrink: 0; background: var(--cp-soft, #e6f1fd); color: var(--cp-accent, #0066cc);
    }
    .cp-stat-label { font-size: .75rem; font-weight: 600; color: var(--vl-muted); }
    .cp-stat-num { font-size: 1.65rem; font-weight: 600; line-height: 1.12; color: var(--vl-ink); margin-top: 2px; }
    .cp-stat-sub { font-size: .7rem; color: var(--vl-muted); margin-top: 2px; }
    .cp-stat.is-main {
        background: radial-gradient(ellipse 180px 140px at 100% 0%, rgba(0, 200, 255, .45), transparent 70%), linear-gradient(145deg, #062a63, #0a5fc0);
        border-color: rgba(255, 255, 255, .25); box-shadow: 0 14px 30px rgba(7, 53, 121, .26); color: #fff;
    }
    .cp-stat.is-main::after { background: rgba(255, 255, 255, .12); }
    .cp-stat.is-main .cp-stat-icon { background: rgba(255, 255, 255, .18); color: #fff; }
    .cp-stat.is-main .cp-stat-label, .cp-stat.is-main .cp-stat-sub { color: rgba(255, 255, 255, .78); }
    .cp-stat.is-main .cp-stat-num { color: #fff; }
    .cp-stat.is-success { --cp-soft: var(--vl-green-soft); --cp-accent: #1d9a6c; }
    .cp-stat.is-danger { --cp-soft: var(--vl-coral-soft); --cp-accent: #cf4a3f; }
    .cp-stat.is-warning { --cp-soft: var(--vl-amber-soft); --cp-accent: #c98a1d; }
    .cp-rate {
        display: inline-flex; vertical-align: middle; margin-left: .25rem; padding: .18rem .5rem; border-radius: 999px;
        background: var(--vl-green-soft); color: #167a54; font-size: .68rem; font-weight: 700;
    }
    .cp-icon-soft {
        width: 42px; height: 42px; border-radius: 13px; display: inline-flex; align-items: center; justify-content: center;
        flex-shrink: 0; background: var(--vl-mint); color: var(--vl-teal); font-size: 1.05rem;
    }
    .cp-chip-link {
        display: inline-flex; align-items: center; gap: .35rem; padding: .42rem .8rem; border-radius: 999px;
        border: 1px solid #c9dcf3; background: rgba(255, 255, 255, .82); color: var(--vl-ink-2);
        font-size: .76rem; font-weight: 600; text-decoration: none; transition: all .15s ease; white-space: nowrap;
    }
    .cp-chip-link:hover { border-color: var(--vl-teal-2); color: var(--vl-teal-deep); background: #fff; transform: translateY(-1px); }
    .cp-chip-link.is-active {
        background: linear-gradient(145deg, var(--vl-teal-2), var(--vl-teal-deep)); color: #fff; border-color: transparent;
        box-shadow: 0 6px 14px rgba(0, 102, 204, .25);
    }
    .cp-filter-note {
        display: flex; align-items: center; gap: .1rem; padding: .55rem .75rem; border-radius: 12px;
        background: #eef5fd; border: 1px dashed #bfd7f3; color: #34557f; font-size: .74rem; min-height: 44px;
    }
    .cp-table-head { display: flex; justify-content: space-between; align-items: center; gap: .8rem; flex-wrap: wrap; }
    .cp-table { min-width: 750px; }
    .cp-table thead th { white-space: nowrap; }
    .cp-table tbody tr { transition: background .15s ease; }
    .cp-table td, .cp-table th { padding-left: .55rem; padding-right: .55rem; }
    .cp-table td:first-child, .cp-table th:first-child { padding-left: 1rem; }
    .cp-table td:last-child, .cp-table th:last-child { padding-right: 1rem; }
    .cp-row-icon {
        width: 38px; height: 38px; border-radius: 12px; display: inline-flex; align-items: center; justify-content: center;
        flex-shrink: 0; background: linear-gradient(145deg, #eaf3fd, #d8eaff); color: var(--vl-teal-deep); font-size: .95rem;
    }
    .cp-title-link {
        display: inline-block; max-width: 280px; color: var(--vl-ink); font-weight: 600; text-decoration: none;
        overflow: hidden; text-overflow: ellipsis; white-space: nowrap; vertical-align: bottom;
    }
    .cp-title-link:hover { color: var(--vl-teal); text-decoration: underline; }
    .cp-preview { max-width: 300px; font-size: .74rem; color: var(--vl-muted); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; margin-top: 2px; }
    .cp-date-badge {
        width: 44px; height: 44px; border-radius: 12px; background: #eef4fd; border: 1px solid var(--vl-line);
        display: flex; flex-direction: column; align-items: center; justify-content: center; line-height: 1.05; flex-shrink: 0;
    }
    .cp-date-badge b { font-size: 1rem; color: var(--vl-teal-deep); font-weight: 700; }
    .cp-date-badge span { font-size: .6rem; text-transform: uppercase; color: var(--vl-muted); font-weight: 700; letter-spacing: .04em; }
    .cp-tiny { font-size: .7rem; }
    .cp-metrics { display: flex; flex-wrap: wrap; gap: .3rem; margin-bottom: .4rem; }
    .cp-pill {
        display: inline-flex; align-items: center; gap: .25rem; padding: .22rem .5rem; border-radius: 999px;
        font-size: .68rem; font-weight: 600; white-space: nowrap;
    }
    .cp-pill.is-total { background: #e8f1fc; color: #274472; }
    .cp-pill.is-sent { background: var(--vl-green-soft); color: #167a54; }
    .cp-pill.is-failed { background: var(--vl-coral-soft); color: #c4473d; }
    .cp-pill.is-zero { background: #eef2f7; color: #7a8ba6; }
    .cp-mini-progress { height: 6px; border-radius: 999px; background: #e1ebf8; overflow: hidden; min-width: 130px; }
    .cp-mini-progress span { display: block; height: 100%; border-radius: 999px; background: linear-gradient(90deg, #1f8f5f, #34b37a); }
    .cp-mini-label { font-size: .67rem; color: var(--vl-muted); margin-top: 3px; }
    .cp-status { display: inline-flex; align-items: center; gap: .35rem; }
    .cp-status .dot { width: 6px; height: 6px; border-radius: 50%; background: currentColor; display: inline-block; }
    .cp-actions { display: flex; align-items: center; justify-content: flex-end; gap: .4rem; flex-wrap: nowrap; }
    .cp-actions form { display: flex; margin: 0; }
    .cp-btn { display: inline-flex; align-items: center; gap: .3rem; white-space: nowrap; }
    .cp-empty { max-width: 420px; margin: 0 auto; }
    .cp-empty-icon {
        width: 72px; height: 72px; border-radius: 24px; display: inline-flex; align-items: center; justify-content: center;
        background: linear-gradient(145deg, #eaf3fd, #d3e6fb); color: var(--vl-teal); font-size: 2rem; margin-bottom: .8rem;
    }
    .cp-empty-title { font-weight: 600; color: var(--vl-ink); }
    .min-w-0 { min-width: 0; }
    @media (max-width: 1199.98px) {
        .cp-title-link { max-width: 190px; }
        .cp-preview { max-width: 200px; }
    }
    @media (max-width: 767.98px) {
        .cp-stat { padding: .85rem .9rem; gap: .7rem; border-radius: 18px; }
        .cp-stat-icon { width: 40px; height: 40px; border-radius: 13px; font-size: 1.05rem; }
        .cp-stat-num { font-size: 1.35rem; }
        .cp-stat-sub { font-size: .65rem; }
        .cp-title-link, .cp-preview { max-width: 230px; }
    }
</style>
@endpush
