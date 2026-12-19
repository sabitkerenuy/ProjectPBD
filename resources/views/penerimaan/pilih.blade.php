@extends('layouts.app')
@section('title', 'Terima Barang')

@section('content')
<x-card judul="Pilih pengadaan yang barangnya datang">
    <table class="table table-striped align-middle">
        <thead>
            <tr><th>No</th><th>Tanggal</th><th>Vendor</th><th>Status</th><th class="text-end">Aksi</th></tr>
        </thead>
        <tbody>
        @forelse ($menunggu as $p)
            <tr>
                <td>#{{ $p->id }}</td>
                <td>{{ $p->tanggal }}</td>
                <td>{{ $p->vendor }}</td>
                <td>{{ $p->status }}</td>
                <td class="text-end">
                    <a href="{{ route('penerimaan.create', ['pengadaan' => $p->id]) }}"
                       class="btn btn-sm btn-primary">Terima barang</a>
                </td>
            </tr>
        @empty
            <tr><td colspan="5" class="text-center text-muted">
                Tidak ada pengadaan yang menunggu barang. Semua sudah diterima lengkap.
            </td></tr>
        @endforelse
        </tbody>
    </table>
</x-card>
@endsection
