@extends('layouts.app')
@section('title', 'Terima Barang')

@section('content')
<x-card judul="Form penerimaan barang">
    <p>Dari pengadaan <strong>#{{ $pengadaan->idpengadaan }}</strong></p>

    <form method="POST" action="{{ route('penerimaan.store') }}">
        @csrf
        <input type="hidden" name="idpengadaan" value="{{ $pengadaan->idpengadaan }}">
        @include('penerimaan._form')
        <a href="{{ route('penerimaan.create') }}" class="btn btn-secondary">Kembali</a>
        <button type="submit" class="btn btn-primary">Simpan penerimaan</button>
    </form>
</x-card>
@endsection
