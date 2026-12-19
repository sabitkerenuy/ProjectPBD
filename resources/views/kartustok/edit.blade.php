@extends('layouts.app')
@section('title', 'Ubah Koreksi Stok')

@section('content')
<x-card judul="Ubah koreksi stok">
    <form method="POST" action="{{ route('kartu-stok.update', $row->idkartu_stok) }}">
        @csrf
        @method('PUT')
        @include('kartustok._form')
        <a href="{{ route('kartu-stok.index', ['barang' => $row->idbarang]) }}" class="btn btn-secondary">Batal</a>
        <button type="submit" class="btn btn-primary">Perbarui</button>
    </form>
</x-card>
@endsection
