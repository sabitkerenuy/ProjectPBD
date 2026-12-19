@php $r = $row ?? null; @endphp

<div class="mb-3">
    <label class="form-label">Nama merchandise</label>
    <input type="text" name="nama" value="{{ old('nama', $r->nama ?? '') }}"
           class="form-control @error('nama') is-invalid @enderror"
           placeholder="contoh: Acrylic Stand Kitsurii">
    @error('nama') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="row">
    <div class="col-md-6 mb-3">
        <label class="form-label">Kategori</label>
        <select name="kategori" class="form-select @error('kategori') is-invalid @enderror">
            <option value="">-- pilih kategori --</option>
            @foreach (config('toko.kategori') as $kode => $nama)
                <option value="{{ $kode }}" @selected(old('kategori', $r->jenis ?? '') == $kode)>
                    {{ $kode }} - {{ $nama }}
                </option>
            @endforeach
        </select>
        @error('kategori') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6 mb-3">
        <label class="form-label">Satuan</label>
        <select name="satuan" class="form-select @error('satuan') is-invalid @enderror">
            <option value="">-- pilih satuan --</option>
            @foreach ($satuan as $s)
                <option value="{{ $s->id }}" @selected(old('satuan', $r->idsatuan ?? '') == $s->id)>
                    {{ $s->nama }}
                </option>
            @endforeach
        </select>
        @error('satuan') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
</div>

<div class="mb-3">
    <label class="form-label">Harga dasar (Rp)</label>
    <input type="number" min="0" name="harga" value="{{ old('harga', $r->harga ?? '') }}"
           class="form-control @error('harga') is-invalid @enderror"
           placeholder="contoh: 250000">
    @error('harga') <div class="invalid-feedback">{{ $message }}</div> @enderror
    <div class="form-text">Angka saja tanpa titik, contoh 250000. Harga jual = harga dasar + margin aktif.</div>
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
