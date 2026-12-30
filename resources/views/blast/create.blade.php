@extends('layouts.app')
@section('title', 'Kirim Pesan Layanan')

@section('content')
<div class="container-fluid px-0">
<form action="{{ route('blast.store') }}" method="POST" id="blastForm" novalidate>
@csrf
    <div class="row g-3">

        {{-- DAFTAR KONTAK --}}
        <div class="col-12 col-xl-7">
            <div class="card h-100">
                <div class="card-header py-3">
                    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2 mb-3">
                        <div>
                            <h6 class="mb-0"><i class="bi bi-people me-2" style="color:#0066cc;"></i>Pilih Penerima</h6>
                            <div class="small text-muted mt-1">Pilih kontak yang akan menerima pesan.</div>
                        </div>
                        <span class="badge rounded-pill align-self-start align-self-md-center" style="background:#e0eefc;color:#0052a3;border:1px solid #bcd8f6;">
                            <span id="count">0</span> dipilih
                        </span>
                    </div>
                    <div class="row g-2">
                        <div class="col-12 col-md-7">
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-search"></i></span>
                                <input type="text" id="search" class="form-control" placeholder="Cari nama atau nomor...">
                            </div>
                        </div>
                        <div class="col-12 col-md-5">
                            <select id="groupFilter" class="form-select">
                                <option value="">Semua grup</option>
                                @foreach ($groups as $g)
                                    <option value="{{ $g->id }}">{{ $g->name }}</option>
                                @endforeach
                                <option value="none">Tanpa grup</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="table-responsive" style="max-height:520px; overflow:auto;">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light" style="position:sticky; top:0; z-index:1;">
                            <tr>
                                <th style="width:52px" class="ps-3">
                                    <input type="checkbox" id="checkAll" class="form-check-input" title="Pilih semua yang tampil">
                                </th>
                                <th>Nama</th>
                                <th>Nomor</th>
                                <th>Grup</th>
                            </tr>
                        </thead>
                        <tbody>
                        @php $oldContacts = array_map('strval', old('contacts', [])); @endphp
                        @forelse ($contacts as $c)
                            <tr class="crow" data-text="{{ strtolower($c->name . ' ' . $c->phone) }}" data-group="{{ $c->contact_group_id ?? 'none' }}">
                                <td class="ps-3">
                                    <input type="checkbox" name="contacts[]" value="{{ $c->id }}" class="form-check-input pick"
                                           @checked(in_array((string) $c->id, $oldContacts))>
                                </td>
                                <td class="fw-semibold" style="color:#0a2554;">{{ $c->name }}</td>
                                <td><span class="font-monospace" style="font-size:.85rem;">{{ $c->phone }}</span></td>
                                <td>
                                    @if($c->group)
                                        <span class="badge rounded-pill" style="background:#e8f1fc;color:#55696b;border:1px solid #d5e3f5;">{{ $c->group->name }}</span>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center py-5">
                                    <div class="text-muted">
                                        <i class="bi bi-person-lines-fill fs-1 d-block mb-2" style="color:#b3c9e8;"></i>
                                        <div class="fw-semibold" style="color:#0a2554;">Belum ada kontak</div>
                                        <div class="small mt-1">Tambahkan kontak terlebih dahulu di menu Kontak.</div>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="card-footer bg-white py-2">
                    <div class="small text-muted"><i class="bi bi-info-circle me-1"></i>Centang kontak yang ingin dikirimi pesan. Gunakan pencarian/filter untuk mempermudah.</div>
                </div>
            </div>
            @error('contacts') <div class="text-danger small mt-2">{{ $message }}</div> @enderror
            @foreach ($errors->get('contacts.*') as $messages)
                @foreach ($messages as $message)
                    <div class="text-danger small mt-2">{{ $message }}</div>
                @endforeach
            @endforeach
        </div>

        {{-- PESAN --}}
        <div class="col-12 col-xl-5">
            <div class="card h-100">
                <div class="card-header py-3">
                    <h6 class="mb-0"><i class="bi bi-chat-text me-2" style="color:#0066cc;"></i>Tulis Pesan</h6>
                    <div class="small text-muted mt-1">Susun pesan layanan yang akan dikirim.</div>
                </div>
                <div class="card-body p-3 p-lg-4">
                    <div class="mb-3">
                        <label class="form-label">Judul pengiriman <span class="text-muted fw-normal">(opsional)</span></label>
                        <div class="input-group has-validation">
                            <span class="input-group-text"><i class="bi bi-tag"></i></span>
                            <input type="text" name="title" value="{{ old('title') }}" placeholder="Contoh: Informasi Layanan Pelanggan"
                                   class="form-control @error('title') is-invalid @enderror">
                            @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <div class="d-flex justify-content-between align-items-end gap-2 mb-1 flex-wrap">
                            <label class="form-label mb-0">Pesan <span class="text-danger">*</span></label>
                            <div class="d-flex gap-1">
                                <button type="button" class="btn btn-sm btn-light border py-0 px-2" onclick="insertVar('{nama}')">+ &#123;nama&#125;</button>
                                <button type="button" class="btn btn-sm btn-light border py-0 px-2" onclick="insertVar('{nomor}')">+ &#123;nomor&#125;</button>
                            </div>
                        </div>
                        <textarea name="message" id="message" rows="7"
                                  class="form-control @error('message') is-invalid @enderror"
                                  placeholder="Yth. Bapak/Ibu {nama}, kami dari POS KC Bantul 55700 menyampaikan informasi layanan...">{{ old('message') }}</textarea>
                        @error('message') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        <div class="form-text text-end"><span id="chars">0</span> karakter</div>
                    </div>

                    <div class="mb-3">
                        <div class="small text-muted mb-1 fw-semibold">Preview pesan</div>
                        <div id="preview" class="p-3 rounded-3 small" style="background:#eaf3fd; border:1px solid #c6ddf6; white-space:pre-wrap; min-height:56px; color:#123f78;"></div>
                    </div>

                    <div class="p-3 rounded-3" style="background:#f8fafc; border:1px solid #e7ebf2;">
                        <div class="small fw-semibold mb-2" style="color:#0a2554;"><i class="bi bi-clock me-1"></i>Ringkasan pengiriman</div>
                        <div class="small text-muted mb-1">Jarak antar pesan <b class="text-dark">acak {{ $s['delay_min'] }}-{{ $s['delay_max'] }} detik</b> (lebih aman).</div>
                        <div class="small text-muted mb-1">Jeda <b class="text-dark">{{ $s['batch_pause'] }} menit</b> tiap <b class="text-dark">{{ $s['batch_size'] }}</b> pesan.</div>
                        <div class="small text-muted">Estimasi selesai: <b id="eta" style="color:#0066cc;">-</b></div>
                        @if ($s['simulation_mode'] == '1')
                            <div class="alert alert-warning py-2 px-3 small mb-0 mt-2">
                                <i class="bi bi-exclamation-triangle me-1"></i><b>Mode simulasi AKTIF:</b> pesan tidak benar-benar dikirim.
                            </div>
                        @endif
                    </div>
                </div>
                <div class="card-footer bg-white py-3">
                    <button type="submit" class="btn btn-pos w-100 py-2">
                        <i class="bi bi-send me-1"></i> Kirim Pesan
                    </button>
                    <div class="text-center small text-muted mt-2">Pastikan koneksi WhatsApp aktif sebelum mengirim.</div>
                </div>
            </div>
        </div>
    </div>
</form>
</div>
@endsection

@push('scripts')
<script>
const cfg = {
    min: {{ (int) $s['delay_min'] }}, max: {{ (int) $s['delay_max'] }},
    batch: {{ max(1, (int) $s['batch_size']) }}, pause: {{ (int) $s['batch_pause'] }},
};

const rows = [...document.querySelectorAll('.crow')];
const picks = [...document.querySelectorAll('.pick')];
const $ = (id) => document.getElementById(id);

const isVisible = (r) => r.style.display !== 'none';
const selected = () => picks.filter((p) => p.checked).length;

function formatDuration(sec) {
    if (sec <= 0) return '< 1 menit';
    const m = Math.round(sec / 60);
    if (m < 1) return '< 1 menit';
    if (m < 60) return m + ' menit';
    return Math.floor(m / 60) + ' jam ' + (m % 60) + ' menit';
}

function estimate(n) {
    const avg = (cfg.min + cfg.max) / 2;
    return (n - 1) * avg + Math.floor((n - 1) / cfg.batch) * cfg.pause * 60;
}

function update() {
    const n = selected();
    $('count').textContent = n;

    const visibleRows = rows.filter(isVisible);
    $('checkAll').checked = visibleRows.length > 0 && visibleRows.every((r) => r.querySelector('.pick').checked);
    $('checkAll').indeterminate = n > 0 && visibleRows.some((r) => !r.querySelector('.pick').checked);

    $('eta').textContent = n === 0 ? '-' : '± ' + formatDuration(estimate(n));
}

function applyFilter() {
    const q = $('search').value.toLowerCase().trim();
    const g = $('groupFilter').value;
    rows.forEach((r) => {
        const ok = (!q || r.dataset.text.includes(q)) && (!g || r.dataset.group === g);
        r.style.display = ok ? '' : 'none';
    });
    update();
}

function renderPreview() {
    const text = $('message').value;
    $('chars').textContent = text.length;
    $('preview').textContent = text
        .replace(/\{nama\}/gi, 'Budi')
        .replace(/\{nomor\}/gi, '6281234567890') || 'Preview pesan akan muncul di sini...';
}

function insertVar(v) {
    const t = $('message');
    const start = t.selectionStart, end = t.selectionEnd;
    t.value = t.value.slice(0, start) + v + t.value.slice(end);
    t.focus();
    t.selectionStart = t.selectionEnd = start + v.length;
    renderPreview();
}

$('search').addEventListener('input', applyFilter);
$('groupFilter').addEventListener('change', applyFilter);
$('message').addEventListener('input', renderPreview);
$('checkAll').addEventListener('change', (e) => {
    rows.filter(isVisible).forEach((r) => (r.querySelector('.pick').checked = e.target.checked));
    update();
});
picks.forEach((p) => p.addEventListener('change', update));

$('blastForm').addEventListener('submit', (e) => {
    e.preventDefault();
    const form = e.target;
    const n = selected();

    if (n === 0) { alertModal('Pilih minimal 1 kontak penerima.', 'warning'); return; }
    if (!$('message').value.trim()) { alertModal('Pesan belum diisi.', 'warning'); return; }

    confirmModal({
        title: 'Kirim Pesan',
        message: 'Kirim pesan ke ' + n + ' kontak?\n\nPesan dikirim bertahap dengan jeda acak ' + cfg.min + '-' + cfg.max +
                 ' detik. Estimasi selesai ± ' + formatDuration(estimate(n)) + '.',
        confirmText: 'Ya, kirim',
        confirmClass: 'btn-pos',
        onConfirm: () => form.submit(),
    });
});

renderPreview();
update();
</script>
@endpush
