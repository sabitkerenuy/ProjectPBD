@php $r = $row ?? null; @endphp

<div class="mb-3">
    <label class="form-label">Username</label>
    <input type="text" name="username"
           value="{{ old('username', $r->username ?? '') }}"
           class="form-control @error('username') is-invalid @enderror"
           placeholder="contoh: kasir_siti">
    @error('username') <div class="invalid-feedback">{{ $message }}</div> @enderror
    <div class="form-text">Contoh pengisian: kasir_siti (minimal 3 karakter).</div>
</div>

<div class="mb-3">
    <label class="form-label">Password</label>
    <input type="password" name="password" autocomplete="new-password"
           class="form-control @error('password') is-invalid @enderror"
           placeholder="minimal 6 karakter">
    @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
    @if ($r)
        <div class="form-text">Kosongkan jika tidak ingin mengganti.</div>
    @endif
</div>

<div class="mb-3">
    <label class="form-label">Konfirmasi password</label>
    <input type="password" name="password_confirmation" autocomplete="new-password"
           class="form-control" placeholder="ulangi password">
</div>

<div class="mb-3">
    <label class="form-label">Role</label>
    <select name="idrole" class="form-select @error('idrole') is-invalid @enderror">
        <option value="">-- pilih role --</option>
        @foreach ($roles as $role)
            <option value="{{ $role->idrole }}"
                @selected(old('idrole', $r->idrole ?? '') == $role->idrole)>
                {{ $role->nama_role }}
            </option>
        @endforeach
    </select>
    @error('idrole') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>
