@extends('layouts.app')
@section('title', 'Tambah Satuan')

@section('content')
<x-card judul="Form satuan baru">
    <form method="POST" action="{{ route('satuan.store') }}">
        @csrf
        @include('satuan._form')
        <a href="{{ route('satuan.index') }}" class="btn btn-secondary">Batal</a>
        <button type="submit" class="btn btn-primary">Simpan</button>
    </form>
</x-card>
@endsection
