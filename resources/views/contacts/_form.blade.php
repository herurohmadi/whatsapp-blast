<div class="row g-3">
    <div class="col-12 col-md-6">
        <label class="form-label">Nama <span class="text-danger">*</span></label>
        <div class="input-group has-validation">
            <span class="input-group-text"><i class="bi bi-person"></i></span>
            <input type="text" name="name" value="{{ old('name', $contact->name ?? '') }}"
                   placeholder="Contoh: Budi Santoso"
                   class="form-control @error('name') is-invalid @enderror">
            @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
    </div>

    <div class="col-12 col-md-6">
        <label class="form-label">Nomor WhatsApp <span class="text-danger">*</span></label>
        <div class="input-group has-validation">
            <span class="input-group-text"><i class="bi bi-telephone"></i></span>
            <input type="text" name="phone" value="{{ old('phone', $contact->phone ?? '') }}"
                   placeholder="Contoh: 08123456789"
                   class="form-control @error('phone') is-invalid @enderror">
            @error('phone') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="form-text">Nomor akan disimpan dalam format 62xxx.</div>
    </div>

    @php
        $startNew = filled(old('new_group_name'));
    @endphp
    <div class="col-12 col-md-6" id="groupField" data-start-new="{{ $startNew ? '1' : '0' }}">
        <div class="d-flex justify-content-between align-items-center mb-1">
            <label class="form-label mb-0">Grup</label>
            <button type="button" class="vl-linkbtn" id="groupToggle">
                <i class="bi bi-plus-circle"></i> <span>Tulis grup baru</span>
            </button>
        </div>

        <div id="groupSelectWrap">
            <div class="input-group has-validation">
                <span class="input-group-text"><i class="bi bi-collection"></i></span>
                <select name="contact_group_id" id="groupSelect" class="form-select @error('contact_group_id') is-invalid @enderror">
                    <option value="">- Pilih grup (opsional) -</option>
                    @foreach ($groups as $g)
                        <option value="{{ $g->id }}"
                            @selected(old('contact_group_id', $contact->contact_group_id ?? '') == $g->id)>
                            {{ $g->name }}
                        </option>
                    @endforeach
                </select>
                @error('contact_group_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
        </div>

        <div id="groupNewWrap" class="d-none">
            <div class="input-group has-validation">
                <span class="input-group-text"><i class="bi bi-plus-lg"></i></span>
                <input type="text" name="new_group_name" id="groupNewInput" maxlength="100" autocomplete="off"
                       value="{{ old('new_group_name') }}" placeholder="Contoh: Pelanggan VIP" disabled
                       class="form-control @error('new_group_name') is-invalid @enderror">
                @error('new_group_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="form-text" id="groupNewHelp">Grup baru dibuat otomatis saat kontak disimpan.</div>
        </div>
    </div>
</div>

@push('scripts')
<script>
(function () {
    var field = document.getElementById('groupField');
    if (!field) return;
    var selWrap = document.getElementById('groupSelectWrap');
    var newWrap = document.getElementById('groupNewWrap');
    var select = document.getElementById('groupSelect');
    var input = document.getElementById('groupNewInput');
    var toggle = document.getElementById('groupToggle');
    var help = document.getElementById('groupNewHelp');
    var existing = @json($groups->pluck('name')->values());
    var defaultHelp = help.textContent;

    function setMode(isNew, focus) {
        selWrap.classList.toggle('d-none', isNew);
        newWrap.classList.toggle('d-none', !isNew);
        select.disabled = isNew;
        input.disabled = !isNew;
        toggle.querySelector('i').className = isNew ? 'bi bi-collection' : 'bi bi-plus-circle';
        toggle.querySelector('span').textContent = isNew ? 'Pilih grup yang ada' : 'Tulis grup baru';
        if (isNew && focus) input.focus();
    }

    input.addEventListener('input', function () {
        var v = input.value.trim().toLowerCase();
        var hit = v && existing.find(function (n) { return n.toLowerCase() === v; });
        help.textContent = hit ? 'Grup "' + hit + '" sudah ada, kontak akan dimasukkan ke grup tersebut.' : defaultHelp;
    });
    toggle.addEventListener('click', function () { setMode(newWrap.classList.contains('d-none'), true); });
    setMode(field.dataset.startNew === '1', false);
})();
</script>
@endpush
