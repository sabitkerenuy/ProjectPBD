@extends('layouts.app')
@section('title', 'Ubah Barang')

@section('content')
<x-card judul="Form ubah barang">
    <form method="POST" action="{{ route('barang.update', $row->idbarang) }}">
        @csrf
        @method('PUT')
        @include('barang._form')
        <a href="{{ route('barang.index') }}" class="btn btn-secondary">Batal</a>
        <button type="submit" class="btn btn-primary">Perbarui</button>
    </form>
</x-card>
@endsection
