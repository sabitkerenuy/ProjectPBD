@extends('layouts.app')
@section('title', 'Role')

@section('content')
<x-card judul="Daftar Role">
    <x-slot:aksi>
        @if (bisa('role', 'tulis'))
            <a href="{{ route('role.create') }}" class="btn btn-primary btn-sm">
                <i class="bi bi-plus-lg"></i> Tambah role
            </a>
        @endif
    </x-slot:aksi>

    <table class="table table-striped align-middle">
        <thead>
            <tr>
                <th style="width: 60px">No</th>
                <th>Nama role</th>
                @if (bisa('role', 'tulis')) <th class="text-end">Aksi</th> @endif
            </tr>
        </thead>
        <tbody>
        @forelse ($data as $r)
            <tr>
                <td>{{ $r->NO }}</td>
                <td>{{ $r->Role }}</td>
                @if (bisa('role', 'tulis'))
                    <td class="text-end">
                        <a href="{{ route('role.edit', $r->NO) }}" class="btn btn-sm btn-warning">
                            <i class="bi bi-pencil"></i> Ubah
                        </a>
                        <form action="{{ route('role.destroy', $r->NO) }}" method="POST"
                              class="d-inline form-hapus" data-nama="role {{ $r->Role }}">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger">
                                <i class="bi bi-trash"></i> Hapus
                            </button>
                        </form>
                    </td>
                @endif
            </tr>
        @empty
            <tr><td colspan="3" class="text-center text-muted">Belum ada data.</td></tr>
        @endforelse
        </tbody>
    </table>
</x-card>
@endsection
