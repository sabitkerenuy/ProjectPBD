@extends('layouts.app')
@section('title', 'Tambah Role')

@section('content')
<x-card judul="Form role baru">
    <form method="POST" action="{{ route('role.store') }}">
        @csrf
        @include('role._form')
        <a href="{{ route('role.index') }}" class="btn btn-secondary">Batal</a>
        <button type="submit" class="btn btn-primary">Simpan</button>
    </form>
</x-card>
@endsection
