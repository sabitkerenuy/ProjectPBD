@php
    $r = $row ?? null;
    $arahLama   = $r ? ($r->masuk > 0 ? 'masuk' : 'keluar') : 'masuk';
    $jumlahLama = $r ? max($r->masuk, $r->keluar) : '';
@endphp

<div class="mb-3">
    <label class="form-label">Barang</label>
    @if ($r)
        <input type="text" class="form-control" value="{{ $r->nama }}" disabled>
    @else
        <select name="idbarang" class="form-select @error('idbarang') is-invalid @enderror">
            <option value="">-- pilih barang --</option>
            @foreach ($barang as $b)
                <option value="{{ $b->id }}" @selected(old('idbarang') == $b->id)>{{ $b->nama }}</option>
            @endforeach
        </select>
        @error('idbarang') <div class="invalid-feedback">{{ $message }}</div> @enderror
    @endif
</div>

<div class="mb-3">
    <label class="form-label">Koreksi</label>
    <select name="arah" class="form-select @error('arah') is-invalid @enderror">
        <option value="masuk" @selected(old('arah', $arahLama) === 'masuk')>Tambah stok</option>
        <option value="keluar" @selected(old('arah', $arahLama) === 'keluar')>Kurangi stok</option>
    </select>
    @error('arah') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label class="form-label">Jumlah</label>
    <input type="number" min="1" name="jumlah" value="{{ old('jumlah', $jumlahLama) }}"
           class="form-control @error('jumlah') is-invalid @enderror" placeholder="contoh: 2">
    @error('jumlah') <div class="invalid-feedback">{{ $message }}</div> @enderror
    <div class="form-text">
        Contoh: catatan sistem Can Badges 20, hitung fisik hanya 18.
        Pilih Can Badges, Kurangi stok, jumlah 2.
    </div>
</div>
