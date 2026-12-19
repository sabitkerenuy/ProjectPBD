@extends('layouts.app')

@section('title', 'Tambah Barang')

@section('content')
<div class="row justify-content-center">
    <div class="col-xl-8">
        <x-card>
            <form method="POST" action="{{ route('barang.store') }}">
                @csrf

                @include('barang._form')

                <div class="row mb-0">
                    <div class="col-md-6 offset-md-4">
                        <button type="submit" class="btn btn-primary">ADD</button>
                        <a href="{{ route('barang.index') }}" class="btn btn-secondary">Batal</a>
                    </div>
                </div>
            </form>
        </x-card>
    </div>
</div>
@endsection

@extends('layouts.app')
@section('title', 'Tambah Barang')

@section('content')
<x-card judul="Form barang baru">
    <form method="POST" action="{{ route('barang.store') }}">
        @csrf
        @include('barang._form')
        <a href="{{ route('barang.index') }}" class="btn btn-secondary">Batal</a>
        <button type="submit" class="btn btn-primary">Simpan</button>
    </form>
</x-card>
@endsection
