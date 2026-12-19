@extends('layouts.app')
@section('title', 'Ubah User')

@section('content')
<x-card judul="Form ubah user">
    <form method="POST" action="{{ route('user.update', $row->iduser) }}">
        @csrf
        @method('PUT')
        @include('user._form')
        <a href="{{ route('user.index') }}" class="btn btn-secondary">Batal</a>
        <button type="submit" class="btn btn-primary">Perbarui</button>
    </form>
</x-card>
@endsection
