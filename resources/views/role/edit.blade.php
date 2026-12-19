@extends('layouts.app')
@section('title', 'Ubah Role')

@section('content')
<x-card judul="Form ubah role">
    <form method="POST" action="{{ route('role.update', $row->idrole) }}">
        @csrf
        @method('PUT')
        @include('role._form')
        <a href="{{ route('role.index') }}" class="btn btn-secondary">Batal</a>
        <button type="submit" class="btn btn-primary">Perbarui</button>
    </form>
</x-card>
@endsection
