@extends('layouts.app')
@section('title', 'Buat Pengadaan')

@section('content')
<x-card judul="Form pengadaan baru">
    <form method="POST" action="{{ route('pengadaan.store') }}">
        @csrf
        @include('pengadaan._form')
        <a href="{{ route('pengadaan.index') }}" class="btn btn-secondary">Batal</a>
        <button type="submit" class="btn btn-primary">Simpan pengadaan</button>
    </form>
</x-card>
@endsection
