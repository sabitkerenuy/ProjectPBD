@extends('layouts.app')
@section('title', 'Detail Pengadaan #' . $p->id)

@section('content')
<div class="row">
    <div class="col-md-4">
        <x-card judul="Ringkasan">
            <dl class="row mb-0">
                <dt class="col-5">Tanggal</dt><dd class="col-7">{{ $p->tanggal }}</dd>
                <dt class="col-5">Vendor</dt><dd class="col-7">{{ $p->vendor }}</dd>
                <dt class="col-5">Status</dt><dd class="col-7">{{ $p->status }}</dd>
                <dt class="col-5">PJ</dt><dd class="col-7">{{ $p->pj }}</dd>
                <dt class="col-5">Subtotal</dt><dd class="col-7">{{ numberToRupiah($p->subtotal) }}</dd>
                <dt class="col-5">PPN 11%</dt><dd class="col-7">{{ numberToRupiah($p->ppn) }}</dd>
                <dt class="col-5">Total</dt><dd class="col-7 fw-bold">{{ numberToRupiah($p->total) }}</dd>
            </dl>
        </x-card>
    </div>

    <div class="col-md-8">
        <x-card judul="Barang yang dipesan">
            <table class="table table-sm mb-0">
                <thead>
                    <tr>
                        <th>Barang</th><th class="text-end">Harga</th><th class="text-end">Dipesan</th>
                        <th class="text-end">Diterima</th><th class="text-end">Sisa</th>
                        <th class="text-end">Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                @foreach ($item as $i)
                    <tr>
                        <td>{{ $i->nama }}</td>
                        <td class="text-end">{{ numberToRupiah($i->harga) }}</td>
                        <td class="text-end">{{ $i->jumlah }}</td>
                        <td class="text-end">{{ $i->diterima }}</td>
                        <td class="text-end">{{ $i->jumlah - $i->diterima }}</td>
                        <td class="text-end">{{ numberToRupiah($i->subtotal) }}</td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </x-card>

        <x-card judul="Riwayat penerimaan">
            @forelse ($penerimaan as $r)
                <div>#{{ $r->id }} pada {{ $r->tanggal }} oleh {{ $r->pj }}</div>
            @empty
                <span class="text-muted">Belum ada penerimaan.</span>
            @endforelse
        </x-card>
    </div>
</div>

<a href="{{ route('pengadaan.index') }}" class="btn btn-secondary">Kembali</a>
@endsection
