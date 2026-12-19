@php $r = $row ?? null; @endphp

<div class="mb-3">
    <label class="form-label">Persentase margin (%)</label>
    <input type="number" step="0.01" min="0" max="100" name="persen"
           value="{{ old('persen', $r->persen ?? '') }}"
           class="form-control @error('persen') is-invalid @enderror"
           placeholder="contoh: 15">
    @error('persen') <div class="invalid-feedback">{{ $message }}</div> @enderror
    <div class="form-text">Contoh: 15 berarti harga jual = harga dasar + 15%.</div>
</div>
