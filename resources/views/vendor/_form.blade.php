@php $r = $row ?? null; @endphp

<div class="mb-3">
    <label class="form-label">Nama vendor</label>
    <input type="text" name="nama_vendor"
           value="{{ old('nama_vendor', $r->nama_vendor ?? '') }}"
           class="form-control @error('nama_vendor') is-invalid @enderror"
           placeholder="contoh: CetakPacar">
    @error('nama_vendor') <div class="invalid-feedback">{{ $message }}</div> @enderror
    <div class="form-text">Contoh pengisian: CetakPacar.</div>
</div>

<div class="mb-3">
    <label class="form-label">Badan hukum</label>
    <select name="badan_hukum" class="form-select @error('badan_hukum') is-invalid @enderror">
        <option value="Y" @selected(old('badan_hukum', $r->badan_hukum ?? '') == 'Y')>Ya, berbadan hukum</option>
        <option value="N" @selected(old('badan_hukum', $r->badan_hukum ?? '') == 'N')>Tidak</option>
    </select>
    @error('badan_hukum') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

@if ($r)
    <div class="mb-3">
        <label class="form-label">Status</label>
        <select name="status" class="form-select">
            <option value="A" @selected(old('status', $r->status) == 'A')>Aktif</option>
            <option value="N" @selected(old('status', $r->status) == 'N')>Nonaktif</option>
        </select>
    </div>
@endif
