@extends('layouts.app')
@section('title', 'Dashboard')

@section('content')
@php
    $kotak = [
        ['modul' => 'penjualan', 'url' => '/penjualan', 'warna' => 'primary', 'angka' => $ringkas->penjualan_hari_ini,
         'label' => 'Penjualan hari ini (' . numberToRupiah($ringkas->omzet_hari_ini) . ')'],
        ['modul' => 'pengadaan', 'url' => '/pengadaan', 'warna' => 'warning', 'angka' => $ringkas->pengadaan_berjalan,
         'label' => 'Pengadaan belum selesai'],
        ['modul' => 'barang', 'url' => '/barang', 'warna' => 'success', 'angka' => $ringkas->barang_aktif,
         'label' => 'Barang aktif'],
        ['modul' => 'vendor', 'url' => '/vendor', 'warna' => 'info', 'angka' => $ringkas->vendor_aktif,
         'label' => 'Vendor aktif'],
    ];
@endphp

<p class="lead">Halo, <strong>{{ auth_user('username') }}</strong> ({{ auth_user('nama_role') }}).</p>

<div class="row">
    @foreach ($kotak as $k)
        @if (bisa($k['modul'], 'lihat'))
            <div class="col-md-3 col-6">
                <div class="small-box text-bg-{{ $k['warna'] }}">
                    <div class="inner">
                        <h3>{{ $k['angka'] }}</h3>
                        <p>{{ $k['label'] }}</p>
                    </div>
                    <a href="{{ url($k['url']) }}"
                       class="small-box-footer link-light link-underline-opacity-0 link-underline-opacity-50-hover">
                        Buka halaman
                    </a>
                </div>
            </div>
        @endif
    @endforeach
</div>

<x-card judul="Stok menipis">
    @if (count($menipis))
        <table class="table table-sm mb-0">
            <thead><tr><th>Barang</th><th class="text-end">Stok</th></tr></thead>
            <tbody>
            @foreach ($menipis as $m)
                <tr>
                    <td>{{ $m->{'Nama Merchandise'} }}</td>
                    <td class="text-end">
                        <span class="badge text-bg-{{ $m->Stok <= 0 ? 'danger' : 'warning' }}">{{ $m->Stok }} {{ $m->{'Tipe Satuan'} }}</span>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
        <div class="form-text mt-2">Batasnya diatur di config/toko.php (stok_menipis = {{ config('toko.stok_menipis') }}).</div>
    @else
        <span class="text-muted">Semua stok aman.</span>
    @endif
</x-card>
@endsection
