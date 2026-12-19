@extends('layouts.app')
@section('title', 'Barang')

@section('content')
<x-card judul="Daftar Barang">
    <x-slot:aksi>
        @if (bisa('barang', 'tulis'))
            <a href="{{ route('barang.create') }}" class="btn btn-primary btn-sm">
                <i class="bi bi-plus-lg"></i> Tambah barang
            </a>
        @endif
    </x-slot:aksi>

    <table class="table table-striped align-middle">
        <thead>
            <tr>
                <th>No</th><th>Nama Merchandise</th><th>Kategori</th><th>Satuan</th>
                <th class="text-end">Harga dasar</th><th>Status</th>
                @if (bisa('barang', 'tulis')) <th class="text-end">Aksi</th> @endif
            </tr>
        </thead>
        <tbody>
        @forelse ($data as $b)
            <tr>
                <td>{{ $b->NO }}</td>
                <td>{{ $b->{'Nama Merchandise'} }}</td>
                <td>{{ config('toko.kategori')[$b->Kategori] ?? $b->Kategori }}</td>
                <td>{{ $b->{'Tipe Satuan'} }}</td>
                <td class="text-end">{{ numberToRupiah($b->Harga) }}</td>
                <td>
                    @if ($b->Status == 1)
                        <span class="badge text-bg-success">Aktif</span>
                    @else
                        <span class="badge text-bg-secondary">Nonaktif</span>
                    @endif
                </td>
                @if (bisa('barang', 'tulis'))
                    <td class="text-end">
                        <a href="{{ route('barang.edit', $b->NO) }}" class="btn btn-sm btn-warning">Ubah</a>
                        <form action="{{ route('barang.destroy', $b->NO) }}" method="POST"
                            class="d-inline form-hapus" data-nama="barang {{ $b->{'Nama Merchandise'} }}">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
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
