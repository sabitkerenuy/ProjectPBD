@extends('layouts.app')
@section('title', 'Ubah Margin')

@section('content')
<x-card judul="Form ubah margin">
    <form method="POST" action="{{ route('margin.update', $row->idmargin_penjualan) }}">
        @csrf
        @method('PUT')
        @include('margin._form')
        <a href="{{ route('margin.index') }}" class="btn btn-secondary">Batal</a>
        <button type="submit" class="btn btn-primary">Perbarui</button>
    </form>
</x-card>
@endsection
