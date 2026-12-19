@extends('layouts.app')
@section('title', 'Profil Saya')

@section('content')
<div class="row">
    <div class="col-md-4">
        <x-card judul="Detail akun">
            <dl class="row mb-0">
                <dt class="col-5">ID</dt><dd class="col-7">{{ $akun->iduser }}</dd>
                <dt class="col-5">Username</dt><dd class="col-7">{{ $akun->username }}</dd>
                <dt class="col-5">Role</dt><dd class="col-7">{{ $akun->nama_role }}</dd>
            </dl>
            <p class="text-muted small mt-3 mb-0">Role hanya bisa diubah oleh Admin lewat menu User.</p>
        </x-card>
    </div>

    <div class="col-md-8">
        <x-card judul="Ubah username dan password">
            <form method="POST" action="/profil">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Username</label>
                    <input type="text" name="username"
                           value="{{ old('username', $akun->username) }}"
                           class="form-control @error('username') is-invalid @enderror">
                    @error('username') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Password baru
                        <span class="text-muted">(kosongkan jika tidak ingin mengganti)</span>
                    </label>
                    <input type="password" name="password_baru"
                           class="form-control @error('password_baru') is-invalid @enderror">
                    @error('password_baru') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Ulangi password baru</label>
                    <input type="password" name="password_baru_confirmation" class="form-control">
                </div>

                <hr>

                <div class="mb-3">
                    <label class="form-label">Password saat ini <span class="text-danger">*</span></label>
                    <input type="password" name="password_sekarang"
                           class="form-control @error('password_sekarang') is-invalid @enderror">
                    @error('password_sekarang') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    <div class="form-text">Wajib diisi untuk menyimpan perubahan apa pun.</div>
                </div>

                <button type="submit" class="btn btn-primary">Simpan perubahan</button>
            </form>
        </x-card>
    </div>
</div>
@endsection
