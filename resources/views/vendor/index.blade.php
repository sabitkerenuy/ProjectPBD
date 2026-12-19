@extends('layouts.app')
@section('title', 'Vendor')

@section('content')
<x-card judul="Daftar Vendor">
    <x-slot:aksi>
        @if (bisa('vendor', 'tulis'))
            <a href="{{ route('vendor.create') }}" class="btn btn-primary btn-sm">
                <i class="bi bi-plus-lg"></i> Tambah vendor
            </a>
        @endif
    </x-slot:aksi>

    <table class="table table-striped align-middle">
        <thead>
            <tr>
                <th style="width: 60px">No</th>
                <th>Nama vendor</th>
                <th>Badan hukum</th>
                <th>Status</th>
                @if (bisa('vendor', 'tulis')) <th class="text-end">Aksi</th> @endif
            </tr>
        </thead>
        <tbody>
        @forelse ($data as $v)
            <tr>
                <td>{{ $v->NO }}</td>
                <td>{{ $v->Vendor }}</td>
                <td>{{ $v->{'Badan Hukum'} == 'Y' ? 'Ya' : 'Tidak' }}</td>
                <td>
                    @if ($v->Status == 'A')
                        <span class="badge text-bg-success">Aktif</span>
                    @else
                        <span class="badge text-bg-secondary">Nonaktif</span>
                    @endif
                </td>
                @if (bisa('vendor', 'tulis'))
                    <td class="text-end">
                        <a href="{{ route('vendor.edit', $v->NO) }}" class="btn btn-sm btn-warning">
                            <i class="bi bi-pencil"></i> Ubah
                        </a>
                        <form action="{{ route('vendor.destroy', $v->NO) }}" method="POST"
                              class="d-inline form-hapus" data-nama="vendor {{ $v->Vendor }}">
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
            <tr><td colspan="5" class="text-center text-muted">Belum ada data.</td></tr>
        @endforelse
        </tbody>
    </table>
</x-card>
@endsection
