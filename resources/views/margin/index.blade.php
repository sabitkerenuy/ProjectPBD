@extends('layouts.app')
@section('title', 'Margin Penjualan')

@section('content')
<x-card judul="Daftar Margin Penjualan">
    <x-slot:aksi>
        @if (bisa('margin', 'tulis'))
            <a href="{{ route('margin.create') }}" class="btn btn-primary btn-sm">
                <i class="bi bi-plus-lg"></i> Tambah margin
            </a>
        @endif
    </x-slot:aksi>

    <table class="table table-striped align-middle">
        <thead>
            <tr>
                <th style="width: 60px">No</th>
                <th>Persentase</th>
                <th>Dibuat</th>
                <th>Diupdate</th>
                <th>PJ</th>
                <th>Status</th>
                @if (bisa('margin', 'tulis')) <th class="text-end">Aksi</th> @endif
            </tr>
        </thead>
        <tbody>
        @forelse ($data as $m)
            <tr>
                <td>{{ $m->NO }}</td>
                <td>{{ $m->Persentase }}%</td>
                <td>{{ $m->Dibuat }}</td>
                <td>{{ $m->Diupdate }}</td>
                <td>{{ $m->PJ }}</td>
                <td>
                    @if ($m->Status == 1)
                        <span class="badge text-bg-success">Aktif</span>
                    @elseif (bisa('margin', 'tulis'))
                        <form action="{{ route('margin.aktif', $m->NO) }}" method="POST" class="d-inline">
                            @csrf @method('PATCH')
                            <button type="submit" class="btn btn-sm btn-outline-success">Aktifkan</button>
                        </form>
                    @else
                        <span class="badge text-bg-secondary">Nonaktif</span>
                    @endif
                </td>
                @if (bisa('margin', 'tulis'))
                    <td class="text-end">
                        <a href="{{ route('margin.edit', $m->NO) }}" class="btn btn-sm btn-warning">
                            <i class="bi bi-pencil"></i> Ubah
                        </a>
                        <form action="{{ route('margin.destroy', $m->NO) }}" method="POST"
                              class="d-inline form-hapus" data-nama="margin {{ $m->Persentase }}%">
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
            <tr><td colspan="7" class="text-center text-muted">Belum ada data.</td></tr>
        @endforelse
        </tbody>
    </table>
</x-card>
@endsection
