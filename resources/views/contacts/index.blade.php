@extends('layouts.app')
@section('title', 'Kontak')

@section('content')
<div class="container-fluid px-0">

    <div class="card mb-3">
        <div class="card-body p-3">
            <div class="vl-toolbar">
                <form method="GET" class="vl-toolbar-form">
                    <div class="input-group vl-tb-search">
                        <span class="input-group-text"><i class="bi bi-search"></i></span>
                        <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari nama atau nomor WhatsApp" aria-label="Cari kontak">
                    </div>
                    <div class="vl-tb-group">
                        <select name="group" class="form-select" aria-label="Filter grup">
                            <option value="">Semua grup</option>
                            @foreach ($groups as $g)
                                <option value="{{ $g->id }}" @selected(request('group') == $g->id)>{{ $g->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <button class="btn btn-outline-secondary"><i class="bi bi-funnel me-1"></i>Filter</button>
                    @if(request('q') || request('group'))
                        <a href="{{ route('contacts.index') }}" class="btn btn-light border vl-tb-reset" title="Reset filter" aria-label="Reset filter"><i class="bi bi-x-lg"></i></a>
                    @endif
                </form>
                <div class="vl-toolbar-actions">
                    <a href="{{ route('contacts.import.form') }}" class="btn btn-outline-pos">
                        <i class="bi bi-upload me-1"></i> Import CSV
                    </a>
                    <a href="{{ route('contacts.create') }}" class="btn btn-pos">
                        <i class="bi bi-plus-lg me-1"></i> Tambah Kontak
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header py-3 d-flex justify-content-between align-items-center gap-2 flex-wrap">
            <div>
                <h6 class="mb-0">Daftar Kontak</h6>
                <div class="small text-muted mt-1">Total {{ $contacts->total() }} kontak</div>
            </div>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-3" style="width:70px;">No</th>
                        <th>Nama</th>
                        <th>Nomor WhatsApp</th>
                        <th>Grup</th>
                        <th class="text-end pe-3" style="width:120px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                @forelse ($contacts as $c)
                    <tr>
                        <td class="ps-3 text-muted">{{ $contacts->firstItem() + $loop->index }}</td>
                        <td>
                            <div class="fw-semibold" style="color:#0a2554;">{{ $c->name }}</div>
                        </td>
                        <td>
                            <span class="font-monospace" style="font-size:.86rem;">{{ $c->phone }}</span>
                        </td>
                        <td>
                            @if ($c->group)
                                <span class="badge rounded-pill" style="background:#e0eefc;color:#0052a3;border:1px solid #bcd8f6;">{{ $c->group->name }}</span>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td class="text-end pe-3">
                            <div class="vl-row-actions">
                                <a href="{{ route('contacts.edit', $c) }}" class="vl-icon-btn is-edit" title="Edit" aria-label="Edit kontak">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('contacts.destroy', $c) }}" method="POST" class="d-inline"
                                      data-confirm="Hapus kontak &quot;{{ $c->name }}&quot;? Tindakan ini tidak dapat dibatalkan."
                                      data-confirm-title="Hapus Kontak" data-confirm-button="Ya, hapus">
                                    @csrf @method('DELETE')
                                    <button class="vl-icon-btn is-del" title="Hapus" aria-label="Hapus kontak"><i class="bi bi-trash"></i></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center py-5">
                            <div class="text-muted">
                                <i class="bi bi-person-lines-fill fs-1 d-block mb-2" style="color:#b3c9e8;"></i>
                                <div class="fw-semibold" style="color:#0a2554;">Belum ada kontak</div>
                                <div class="small mt-1">Tambahkan kontak manual atau impor dari file CSV.</div>
                            </div>
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
        @if($contacts->hasPages() || $contacts->total() > 0)
        <div class="card-footer bg-white py-3">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2">
                <div class="small text-muted">
                    Menampilkan {{ $contacts->firstItem() ?? 0 }}-{{ $contacts->lastItem() ?? 0 }} dari {{ $contacts->total() }} kontak
                </div>
                <div>{{ $contacts->links() }}</div>
            </div>
        </div>
        @endif
    </div>
</div>
@endsection
