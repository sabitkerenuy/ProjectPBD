@extends('layouts.app')
@section('title', 'Satuan')

@section('content')
<x-card judul="Daftar Satuan">
    <x-slot:aksi>
        @if (bisa('satuan', 'tulis'))
            <a href="{{ route('satuan.create') }}" class="btn btn-primary btn-sm">
                <i class="bi bi-plus-lg"></i> Tambah satuan
            </a>
        @endif
    </x-slot:aksi>

    <table class="table table-striped align-middle">
        <thead>
            <tr>
                <th style="width: 60px">No</th>
                <th>Tipe Satuan</th>
                <th>Status</th>
                @if (bisa('satuan', 'tulis')) <th class="text-end">Aksi</th> @endif
            </tr>
        </thead>
        <tbody>
        @forelse ($data as $s)
            <tr>
                <td>{{ $s->NO }}</td>
                <td>{{ $s->{'Tipe Satuan'} }}</td>
                <td>
                    @if ($s->Status == 1)
                        <span class="badge text-bg-success">Aktif</span>
                    @else
                        <span class="badge text-bg-secondary">Nonaktif</span>
                    @endif
                </td>
                @if (bisa('satuan', 'tulis'))
                    <td class="text-end">
                        <a href="{{ route('satuan.edit', $s->NO) }}" class="btn btn-sm btn-warning">
                            <i class="bi bi-pencil"></i> Ubah
                        </a>
                        <form action="{{ route('satuan.destroy', $s->NO) }}" method="POST"
                              class="d-inline form-hapus" data-nama="satuan {{ $s->{'Tipe Satuan'} }}">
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
            <tr><td colspan="4" class="text-center text-muted">Belum ada data.</td></tr>
        @endforelse
        </tbody>
    </table>
</x-card>
@endsection
