@extends('layouts.app')
@section('title', 'Detail Pengiriman')

@section('content')
@php
    $sent      = $counts['sent'] ?? 0;
    $failed    = $counts['failed'] ?? 0;
    $pending   = ($counts['pending'] ?? 0) + ($counts['sending'] ?? 0);
    $cancelled = $counts['cancelled'] ?? 0;
    $done      = $sent + $failed + $cancelled;
    $percent   = $campaign->total > 0 ? round($done / $campaign->total * 100) : 0;
@endphp

<div class="container-fluid px-0">

    <div class="card mb-3">
        <div class="card-body p-3 p-lg-4">
            <div class="d-flex flex-column flex-lg-row justify-content-between gap-3">
                <div>
                    <div class="d-flex align-items-center gap-2 flex-wrap mb-1">
                        <h5 class="mb-0 fw-bold" style="color:#0a2554;">{{ $campaign->title }}</h5>
                        <span class="badge bg-{{ $campaign->status_color }}">{{ $campaign->status_label }}</span>
                    </div>
                    <div class="text-muted small">Dibuat {{ $campaign->created_at->format('d/m/Y H:i') }}</div>
                </div>
                <div class="d-flex gap-2 align-items-start flex-wrap">
                    @if ($campaign->status === 'running')
                        <form action="{{ route('campaigns.cancel', $campaign) }}" method="POST"
                              data-confirm="Batalkan sisa pengiriman? Pesan yang sudah terkirim tidak akan ditarik."
                              data-confirm-title="Batalkan Pengiriman" data-confirm-button="Ya, batalkan">
                            @csrf
                            <button class="btn btn-sm btn-outline-danger"><i class="bi bi-x-circle me-1"></i>Batalkan</button>
                        </form>
                    @elseif ($failed > 0)
                        <form action="{{ route('campaigns.retry', $campaign) }}" method="POST"
                              data-confirm="Kirim ulang {{ $failed }} pesan yang gagal?"
                              data-confirm-title="Kirim Ulang" data-confirm-button="Ya, kirim ulang" data-confirm-class="btn-pos">
                            @csrf
                            <button class="btn btn-sm btn-outline-pos"><i class="bi bi-arrow-repeat me-1"></i>Kirim ulang yang gagal</button>
                        </form>
                    @endif
                    <a href="{{ route('campaigns.index') }}" class="btn btn-sm btn-light border"><i class="bi bi-arrow-left me-1"></i>Kembali</a>
                </div>
            </div>

            <div class="mt-4">
                <div class="d-flex justify-content-between small text-muted mb-1">
                    <span>Progres pengiriman</span>
                    <span class="fw-semibold">{{ $percent }}%</span>
                </div>
                <div class="progress" style="height:10px; background:#e1ebf8;">
                    <div class="progress-bar" style="width: {{ $percent }}%; background: linear-gradient(90deg,#1f8f5f,#34b37a);"></div>
                </div>
            </div>

            <div class="row g-3 mt-2">
                <div class="col-6 col-md-3">
                    <div class="p-3 rounded-3 border bg-white h-100">
                        <div class="small text-muted">Total</div>
                        <div class="fs-4 fw-bold" style="color:#0a2554;">{{ $campaign->total }}</div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="p-3 rounded-3 h-100" style="background:#f4fbf7; border:1px solid #d9efe4;">
                        <div class="small text-muted">Terkirim</div>
                        <div class="fs-4 fw-bold text-success">{{ $sent }}</div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="p-3 rounded-3 h-100" style="background:#fffaf0; border:1px solid #f3e6bf;">
                        <div class="small text-muted">Menunggu</div>
                        <div class="fs-4 fw-bold" style="color:#b07a00;">{{ $pending }}</div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="p-3 rounded-3 h-100" style="background:#fff7f7; border:1px solid #f3dada;">
                        <div class="small text-muted">Gagal</div>
                        <div class="fs-4 fw-bold text-danger">{{ $failed }}</div>
                    </div>
                </div>
            </div>

            <hr class="my-4">
            <div class="small text-muted mb-2 fw-semibold">Isi pesan</div>
            <div class="p-3 rounded-3 small" style="background:#f8fafc; border:1px solid #e7ebf2; white-space:pre-wrap; color:#34495e;">{{ $campaign->message }}</div>
        </div>
    </div>

    <div class="card">
        <div class="card-header py-3">
            <h6 class="mb-0">Detail Penerima</h6>
        </div>
        <div class="table-responsive">
            <table class="table table-sm align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-3" style="width:60px;">#</th>
                        <th>Nama</th>
                        <th>Nomor</th>
                        <th>Status</th>
                        <th>Waktu</th>
                        <th>Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                @forelse ($recipients as $r)
                    <tr>
                        <td class="ps-3 text-muted">{{ $recipients->firstItem() + $loop->index }}</td>
                        <td class="fw-semibold" style="color:#0a2554;">{{ $r->name }}</td>
                        <td><span class="font-monospace" style="font-size:.84rem;">{{ $r->phone }}</span></td>
                        <td><span class="badge bg-{{ $r->status_color }}">{{ $r->status_label }}</span></td>
                        <td class="text-muted small">{{ $r->sent_at?->format('H:i:s') ?? '-' }}</td>
                        <td class="small text-muted">{{ $r->error }}</td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center py-4 text-muted">Tidak ada data penerima.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        @if($recipients->hasPages())
        <div class="card-footer bg-white py-3">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2">
                <div class="small text-muted">Menampilkan {{ $recipients->firstItem() ?? 0 }}-{{ $recipients->lastItem() ?? 0 }} dari {{ $recipients->total() }} data</div>
                <div>{{ $recipients->links() }}</div>
            </div>
        </div>
        @endif
    </div>
</div>
@endsection

@if ($campaign->status === 'running')
@push('scripts')
<script>setTimeout(() => location.reload(), 5000);</script>
@endpush
@endif
