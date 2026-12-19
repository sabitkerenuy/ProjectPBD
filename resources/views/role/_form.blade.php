@php $r = $row ?? null; @endphp

<div class="mb-3">
    <label class="form-label">Nama role</label>
    <input type="text" name="nama_role"
           value="{{ old('nama_role', $r->nama_role ?? '') }}"
           class="form-control @error('nama_role') is-invalid @enderror"
           placeholder="contoh: Supervisor">
    @error('nama_role') <div class="invalid-feedback">{{ $message }}</div> @enderror
    <div class="form-text">
        Contoh pengisian: Supervisor. Role baru belum punya hak akses apa pun sampai
        ID-nya ditambahkan di <code>config/akses.php</code>.
    </div>
</div>
