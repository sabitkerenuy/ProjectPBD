@extends('layouts.app')
@section('title', 'Tambah User')

@section('content')
<x-card judul="Form user baru">
    <form method="POST" action="{{ route('user.store') }}">
        @csrf
        @include('user._form')
        <a href="{{ route('user.index') }}" class="btn btn-secondary">Batal</a>
        <button type="submit" class="btn btn-primary">Simpan</button>
    </form>
</x-card>
@endsection
