@extends('layouts.app')
@section('title', 'Kartu Stok')

@section('content')
<div class="row">
    <div class="col-md-4">
        <x-card judul="Stok saat ini">
            <table class="table table-sm mb-0">
                <tbody>
                @foreach ($ringkasan as $s)
                    <tr>
                        <td><a href="{{ route('kartu-stok.index', ['barang' => $s->NO]) }}">{{ $s->{'Nama Merchandise'} }}</a></td>
                        <td class="text-end">{{ $s->Stok }} {{ $s->{'Tipe Satuan'} }}</td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </x-card>
    </div>

    <div class="col-md-8">
        <x-card judul="Riwayat">
            <x-slot:aksi>
                @if (bisa('kartu-stok', 'tulis'))
                    <a href="{{ route('kartu-stok.create') }}" class="btn btn-primary btn-sm">
                        <i class="bi bi-plus-lg"></i> Koreksi stok
                    </a>
                @endif
            </x-slot:aksi>

            <form method="GET" action="{{ route('kartu-stok.index') }}" class="d-flex gap-2 mb-3">
                <select name="barang" class="form-select form-select-sm">
                    <option value="">Semua barang</option>
                    @foreach ($barang as $b)
                        <option value="{{ $b->id }}" @selected($filter == $b->id)>{{ $b->nama }}</option>
                    @endforeach
                </select>
                <button class="btn btn-sm btn-secondary" type="submit">Tampilkan</button>
            </form>

            <table class="table table-striped table-sm align-middle">
                <thead>
                    <tr>
                        <th>Tanggal</th><th>Barang</th><th>Transaksi</th>
                        <th class="text-end">Masuk</th><th class="text-end">Keluar</th>
                        <th class="text-end">Stok</th><th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                @forelse ($data as $k)
                    <tr>
                        <td>{{ $k->Tanggal }}</td>
                        <td>{{ $k->{'Nama Merchandise'} }}</td>
                        <td>{{ $k->Transaksi }}</td>
                        <td class="text-end">{{ $k->Masuk }}</td>
                        <td class="text-end">{{ $k->Keluar }}</td>
                        <td class="text-end">{{ $k->Stok }}</td>
                        <td class="text-end">
                            @if (bisa('kartu-stok', 'tulis') && $k->KodeTransaksi === 'K')
                                <a href="{{ route('kartu-stok.edit', $k->NO) }}" class="btn btn-sm btn-warning">Ubah</a>
                                <form action="{{ route('kartu-stok.destroy', $k->NO) }}" method="POST"
                                      class="d-inline form-hapus"
                                      data-nama="koreksi stok {{ $k->nama }}. Saldo stok akan dihitung ulang">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center text-muted">Belum ada riwayat stok.</td></tr>
                @endforelse
                </tbody>
            </table>
            <div class="form-text">Menampilkan paling banyak 200 baris terbaru.</div>
        </x-card>
    </div>
</div>
@endsection
