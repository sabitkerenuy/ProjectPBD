@extends('layouts.app')
@section('title', 'Pengadaan')

@section('content')
<x-card judul="Daftar Pengadaan">
    <x-slot:aksi>
        @if (bisa('pengadaan', 'tulis'))
            <a href="{{ route('pengadaan.create') }}" class="btn btn-primary btn-sm">
                <i class="bi bi-plus-lg"></i> Buat pengadaan
            </a>
        @endif
    </x-slot:aksi>

    <table class="table table-striped align-middle">
        <thead>
            <tr>
                <th>No</th><th>Tanggal</th><th>Vendor</th>
                <th class="text-end">Subtotal</th><th class="text-end">PPN</th>
                <th class="text-end">Total</th><th>Status</th><th>PJ</th>
                <th class="text-end">Aksi</th>
            </tr>
        </thead>
        <tbody>
        @forelse ($data as $p)
            <tr>
                <td>{{ $p->NO }}</td>
                <td>{{ $p->Tanggal }}</td>
                <td>{{ $p->Vendor }}</td>
                <td class="text-end">{{ numberToRupiah($p->Subtotal) }}</td>
                <td class="text-end">{{ numberToRupiah($p->PPN) }}</td>
                <td class="text-end">{{ numberToRupiah($p->Total) }}</td>
                <td>
                    <span class="badge text-bg-{{ ['P' => 'warning', 'S' => 'info', 'D' => 'success'][$p->KodeStatus] ?? 'secondary' }}">
                        {{ $p->Status }}
                    </span>
                </td>
                <td>{{ $p->PJ }}</td>
                <td class="text-end">
                    <a href="{{ route('pengadaan.show', $p->NO) }}" class="btn btn-sm btn-info">Detail</a>
                    @if (bisa('pengadaan', 'tulis') && $p->KodeStatus === 'P')
                        <a href="{{ route('pengadaan.edit', $p->NO) }}" class="btn btn-sm btn-warning">Ubah</a>
                        <form action="{{ route('pengadaan.destroy', $p->NO) }}" method="POST"
                              class="d-inline form-hapus"
                              data-nama="pengadaan #{{ $p->NO }} beserta semua rincian barangnya">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                        </form>
                    @endif
                </td>
            </tr>
        @empty
            <tr><td colspan="9" class="text-center text-muted">Belum ada pengadaan.</td></tr>
        @endforelse
        </tbody>
    </table>
</x-card>
@endsection
