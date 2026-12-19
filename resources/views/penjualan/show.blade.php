@extends('layouts.app')
@section('title', 'Detail Penjualan #' . $p->id)

@section('content')
<x-card judul="Rincian penjualan">
    <p class="mb-3">
        Penjualan #{{ $p->id }} pada {{ $p->tanggal }}, kasir {{ $p->kasir }}, margin {{ $p->margin }}%.
    </p>

    <table class="table table-sm">
        <thead>
            <tr><th>Barang</th><th class="text-end">Jumlah</th><th class="text-end">Harga satuan</th><th class="text-end">Subtotal</th></tr>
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
            <tr><th colspan="3" class="text-end">Subtotal</th><td class="text-end">{{ numberToRupiah($p->subtotal) }}</td></tr>
            <tr><th colspan="3" class="text-end">PPN 11%</th><td class="text-end">{{ numberToRupiah($p->ppn) }}</td></tr>
            <tr><th colspan="3" class="text-end">Total</th><th class="text-end">{{ numberToRupiah($p->total) }}</th></tr>
        </tfoot>
    </table>
</x-card>

<a href="{{ route('penjualan.index') }}" class="btn btn-secondary">Kembali</a>
<button type="button" class="btn btn-outline-secondary" onclick="window.print()">Cetak</button>
@endsection
