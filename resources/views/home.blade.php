@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<x-card judul="Selamat datang">
    Halo, <strong>{{ session('username') }}</strong>. Anda berhasil login.
</x-card>
@endsection
