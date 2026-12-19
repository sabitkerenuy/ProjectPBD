@extends('layouts.app')
@section('title', 'Detail Penerimaan #' . $p->id)

@section('content')
<x-card judul="Rincian barang diterima">
    <p class="mb-3">
        Penerimaan #{{ $p->id }} pada {{ $p->tanggal }}, dari pengadaan #{{ $p->pengadaan }}, oleh {{ $p->pj }}.
    </p>

    <table class="table table-sm">
        <thead>
            <tr><th>Barang</th><th class="text-end">Jumlah</th><th class="text-end">Harga</th><th class="text-end">Subtotal</th></tr>
        </thead>
        <tbody>
        @foreach ($item as $i)
            <tr>
                <td>{{ $i->nama }}</td>
                <td class="text-end">{{ $i->jumlah }}</td>
                <td class="text-end">{{ numberToRupiah($i->harga) }}</td>
                <td class="text-end">{{ numberToRupiah($i->subtotal) }}</td>
            </tr>
        @endforeach
        </tbody>
        <tfoot>
            <tr>
                <th colspan="3" class="text-end">Total</th>
                <th class="text-end">{{ numberToRupiah(array_sum(array_column($item, 'subtotal'))) }}</th>
            </tr>
        </tfoot>
    </table>
</x-card>

<a href="{{ route('penerimaan.index') }}" class="btn btn-secondary">Kembali</a>
@endsection
