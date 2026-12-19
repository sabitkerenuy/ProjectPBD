@extends('layouts.app')
@section('title', 'Penjualan Baru')

@section('content')
<x-card judul="Form penjualan baru">
    <form method="POST" action="{{ route('penjualan.store') }}">
        @csrf
        @include('penjualan._form')
        <a href="{{ route('penjualan.index') }}" class="btn btn-secondary">Batal</a>
        <button type="submit" class="btn btn-primary">Simpan penjualan</button>
    </form>
</x-card>
@endsection
