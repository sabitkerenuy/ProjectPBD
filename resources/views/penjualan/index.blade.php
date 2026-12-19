@extends('layouts.app')
@section('title', 'Penjualan')

@section('content')
<x-card judul="Daftar Penjualan">
    <x-slot:aksi>
        @if (bisa('penjualan', 'tulis'))
            <a href="{{ route('penjualan.create') }}" class="btn btn-primary btn-sm">
                <i class="bi bi-plus-lg"></i> Penjualan baru
            </a>
        @endif
    </x-slot:aksi>

    <table class="table table-striped align-middle">
        <thead>
            <tr>
                <th>No</th><th>Tanggal</th><th>Kasir</th><th class="text-end">Margin</th>
                <th class="text-end">Subtotal</th><th class="text-end">PPN</th>
                <th class="text-end">Total</th><th class="text-end">Aksi</th>
            </tr>
        </thead>
        <tbody>
        @forelse ($data as $j)
            <tr>
                <td>{{ $j->NO }}</td>
                <td>{{ $j->Tanggal }}</td>
                <td>{{ $j->Kasir }}</td>
                <td class="text-end">{{ $j->{'Margin (%)'} }}%</td>
                <td class="text-end">{{ numberToRupiah($j->Subtotal) }}</td>
                <td class="text-end">{{ numberToRupiah($j->PPN) }}</td>
                <td class="text-end">{{ numberToRupiah($j->Total) }}</td>
                <td class="text-end">
                    <a href="{{ route('penjualan.show', $j->NO) }}" class="btn btn-sm btn-info">Detail</a>
                    @if (bisa('penjualan', 'tulis'))
                        <a href="{{ route('penjualan.edit', $j->NO) }}" class="btn btn-sm btn-warning">Ubah</a>
                        <form action="{{ route('penjualan.destroy', $j->NO) }}" method="POST"
                              class="d-inline form-hapus"
                              data-nama="penjualan #{{ $j->NO }} beserta {{ $j->jml_item }} jenis barang di dalamnya. Stok barang tersebut akan dikembalikan">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                        </form>
                    @endif
                </td>
            </tr>
        @empty
            <tr><td colspan="8" class="text-center text-muted">Belum ada penjualan.</td></tr>
        @endforelse
        </tbody>
    </table>
</x-card>
@endsection
