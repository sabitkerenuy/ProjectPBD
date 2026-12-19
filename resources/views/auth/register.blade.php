@extends('layouts.guest')
@section('title', 'Daftar')

@section('content')
<form method="POST" action="{{ route('register') }}">
    @csrf
    <div class="mb-3">
        <label class="form-label">Username</label>
        <input type="text" name="username" value="{{ old('username') }}"
               class="form-control @error('username') is-invalid @enderror"
               placeholder="contoh: kasir_siti">
        @error('username') <div class="invalid-feedback">{{ $message }}</div> @enderror
        <div class="form-text">3 sampai 45 karakter. Contoh: kasir_siti</div>
    </div>
    <div class="mb-3">
        <label class="form-label">Password</label>
        <input type="password" name="password"
               class="form-control @error('password') is-invalid @enderror">
        @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
        <div class="form-text">Minimal 6 karakter.</div>
    </div>
    <div class="mb-3">
        <label class="form-label">Ulangi password</label>
        <input type="password" name="password_confirmation" class="form-control">
    </div>
    <div class="mb-3">
        <label class="form-label">Role</label>
        <select name="idrole" class="form-select @error('idrole') is-invalid @enderror">
            <option value="">-- pilih role --</option>
            @foreach ($roles as $r)
                <option value="{{ $r->idrole }}" @selected(old('idrole') == $r->idrole)>
                    {{ $r->nama_role }}
                </option>
            @endforeach
        </select>
        @error('idrole') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <button type="submit" class="btn btn-primary w-100">Daftar</button>
    <p class="text-center mt-3 mb-0">Sudah punya akun? <a href="{{ route('login') }}">Login</a></p>
</form>
@endsection
