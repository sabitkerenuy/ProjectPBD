@extends('layouts.app')
@section('title', 'Penerimaan')

@section('content')
<x-card judul="Daftar Penerimaan">
    <x-slot:aksi>
        @if (bisa('penerimaan', 'tulis'))
            <a href="{{ route('penerimaan.create') }}" class="btn btn-primary btn-sm">
                <i class="bi bi-plus-lg"></i> Terima barang
            </a>
        @endif
    </x-slot:aksi>

    <table class="table table-striped align-middle">
        <thead>
            <tr>
                <th>No</th><th>Tanggal</th><th>Dari pengadaan</th>
                <th class="text-end">Nilai</th><th>PJ</th><th class="text-end">Aksi</th>
            </tr>
        </thead>
        <tbody>
        @forelse ($data as $r)
            <tr>
                <td>{{ $r->NO }}</td>
                <td>{{ $r->Tanggal }}</td>
                <td>#{{ $r->Pengadaan }}</td>
                <td class="text-end">{{ numberToRupiah($r->nilai) }}</td>
                <td>{{ $r->PJ }}</td>
                <td class="text-end">
                    <a href="{{ route('penerimaan.show', $r->NO) }}" class="btn btn-sm btn-info">Detail</a>
                    @if (bisa('penerimaan', 'tulis'))
                        <a href="{{ route('penerimaan.edit', $r->NO) }}" class="btn btn-sm btn-warning">Ubah</a>
                        <form action="{{ route('penerimaan.destroy', $r->NO) }}" method="POST"
                              class="d-inline form-hapus"
                              data-nama="penerimaan #{{ $r->NO }}. Stok barangnya akan berkurang dan status pengadaan dihitung ulang">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                        </form>
                    @endif
                </td>
            </tr>
        @empty
            <tr><td colspan="6" class="text-center text-muted">Belum ada penerimaan.</td></tr>
        @endforelse
        </tbody>
    </table>
</x-card>
@endsection
