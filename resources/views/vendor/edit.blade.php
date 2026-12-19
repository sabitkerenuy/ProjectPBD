@extends('layouts.app')
@section('title', 'Ubah Vendor')

@section('content')
<x-card judul="Form ubah vendor">
    <form method="POST" action="{{ route('vendor.update', $row->idvendor) }}">
        @csrf
        @method('PUT')
        @include('vendor._form')
        <a href="{{ route('vendor.index') }}" class="btn btn-secondary">Batal</a>
        <button type="submit" class="btn btn-primary">Perbarui</button>
    </form>
</x-card>
@endsection


