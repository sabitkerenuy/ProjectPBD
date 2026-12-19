@php $r = $row ?? null; @endphp

<div class="mb-3">
    <label class="form-label">Nama satuan</label>
    <input type="text" name="nama_satuan"
           value="{{ old('nama_satuan', $r->nama_satuan ?? '') }}"
           class="form-control @error('nama_satuan') is-invalid @enderror"
           placeholder="contoh: Lusin">
    @error('nama_satuan') <div class="invalid-feedback">{{ $message }}</div> @enderror
    <div class="form-text">Contoh pengisian: Pcs, Box, Pack, Set, Lusin.</div>
</div>

@if ($r)
    <div class="mb-3">
        <label class="form-label">Status</label>
        <select name="status" class="form-select">
            <option value="1" @selected(old('status', $r->status) == 1)>Aktif</option>
            <option value="0" @selected(old('status', $r->status) == 0)>Nonaktif</option>
        </select>
    </div>
@endif
