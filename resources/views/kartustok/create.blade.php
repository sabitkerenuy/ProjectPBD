@extends('layouts.app')
@section('title', 'Koreksi Stok')

@section('content')
<x-card judul="Koreksi stok">
    <form method="POST" action="{{ route('kartu-stok.store') }}">
        @csrf
        @include('kartustok._form')
        <a href="{{ route('kartu-stok.index') }}" class="btn btn-secondary">Batal</a>
        <button type="submit" class="btn btn-primary">Simpan</button>
    </form>
</x-card>
@endsection
