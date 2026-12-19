@extends('layouts.app')
@section('title', 'Ubah Satuan')

@section('content')
<x-card judul="Form ubah satuan">
    <form method="POST" action="{{ route('satuan.update', $row->idsatuan) }}">
        @csrf
        @method('PUT')
        @include('satuan._form')
        <a href="{{ route('satuan.index') }}" class="btn btn-secondary">Batal</a>
        <button type="submit" class="btn btn-primary">Perbarui</button>
    </form>
</x-card>
@endsection
