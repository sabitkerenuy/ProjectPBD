@extends('layouts.app')
@section('title', 'Tambah Margin')

@section('content')
<x-card judul="Form margin baru">
    <form method="POST" action="{{ route('margin.store') }}">
        @csrf
        @include('margin._form')
        <a href="{{ route('margin.index') }}" class="btn btn-secondary">Batal</a>
        <button type="submit" class="btn btn-primary">Simpan</button>
    </form>
</x-card>
@endsection
