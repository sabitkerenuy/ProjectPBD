@extends('layouts.app')
@section('title', 'Tambah Vendor')

@section('content')
<x-card judul="Form vendor baru">
    <form method="POST" action="{{ route('vendor.store') }}">
        @csrf
        @include('vendor._form')
        <a href="{{ route('vendor.index') }}" class="btn btn-secondary">Batal</a>
        <button type="submit" class="btn btn-primary">Simpan</button>
    </form>
</x-card>
@endsection

