@extends('layouts.app')
@section('title', 'User')

@section('content')
<x-card judul="Daftar User">
    <x-slot:aksi>
        @if (bisa('user', 'tulis'))
            <a href="{{ route('user.create') }}" class="btn btn-primary btn-sm">
                <i class="bi bi-plus-lg"></i> Tambah user
            </a>
        @endif
    </x-slot:aksi>

    <table class="table table-striped align-middle">
        <thead>
            <tr>
                <th style="width: 60px">No</th>
                <th>Username</th>
                <th>Role</th>
                @if (bisa('user', 'tulis')) <th class="text-end">Aksi</th> @endif
            </tr>
        </thead>
        <tbody>
        @forelse ($data as $u)
            <tr>
                <td>{{ $u->id }}</td>
                <td>{{ $u->username }}</td>
                <td>{{ $u->role }}</td>
                @if (bisa('user', 'tulis'))
                    <td class="text-end">
                        @if (bisa_kelola_user($u->idrole))
                            <a href="{{ route('user.edit', $u->id) }}" class="btn btn-sm btn-warning">
                                <i class="bi bi-pencil"></i> Ubah
                            </a>
                            <form action="{{ route('user.destroy', $u->id) }}" method="POST"
                                  class="d-inline form-hapus" data-nama="user {{ $u->username }}">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">
                                    <i class="bi bi-trash"></i> Hapus
                                </button>
                            </form>
                        @else
                            <span class="text-muted" title="Role lebih tinggi">
                                <i class="bi bi-lock"></i>
                            </span>
                        @endif
                    </td>
                @endif
            </tr>
        @empty
            <tr><td colspan="4" class="text-center text-muted">Belum ada data.</td></tr>
        @endforelse
        </tbody>
    </table>
</x-card>
@endsection
