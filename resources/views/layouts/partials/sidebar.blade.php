@php
    $grup = [
        'Master Data' => [
            ['modul' => 'satuan', 'label' => 'Satuan',           'ikon' => 'bi-rulers'],
            ['modul' => 'barang', 'label' => 'Barang',           'ikon' => 'bi-box-seam'],
            ['modul' => 'vendor', 'label' => 'Vendor',           'ikon' => 'bi-truck'],
            ['modul' => 'margin', 'label' => 'Margin Penjualan', 'ikon' => 'bi-percent'],
            ['modul' => 'role',   'label' => 'Role',             'ikon' => 'bi-shield-lock'],
            ['modul' => 'user',   'label' => 'User',             'ikon' => 'bi-people'],
        ],
        'Transaksi' => [
            ['modul' => 'pengadaan',  'label' => 'Pengadaan',  'ikon' => 'bi-cart-plus'],
            ['modul' => 'penerimaan', 'label' => 'Penerimaan', 'ikon' => 'bi-box-arrow-in-down'],
            ['modul' => 'penjualan',  'label' => 'Penjualan',  'ikon' => 'bi-cash-coin'],
        ],
        'Stok' => [
            ['modul' => 'kartu-stok', 'label' => 'Kartu Stok', 'ikon' => 'bi-card-list'],
        ],
    ];
@endphp

<aside class="app-sidebar bg-body-secondary shadow" data-bs-theme="dark">
    <div class="sidebar-brand">
        <a href="/dashboard" class="brand-link">
            <span class="brand-text fw-light">{{ config('toko.nama') }}</span>
        </a>
    </div>
    <div class="sidebar-wrapper">
        <nav class="mt-2">
            <ul class="nav sidebar-menu flex-column" data-lte-toggle="treeview" role="menu">
                <li class="nav-item">
                    <a href="/dashboard" class="nav-link {{ request()->is('dashboard') ? 'active' : '' }}">
                        <i class="nav-icon bi bi-speedometer"></i><p>Dashboard</p>
                    </a>
                </li>

                @foreach ($grup as $judul => $daftar)
                    @php $tampil = array_filter($daftar, fn ($m) => bisa($m['modul'])); @endphp
                    @if (count($tampil) > 0)
                        <li class="nav-header">{{ strtoupper($judul) }}</li>
                        @foreach ($tampil as $m)
                            <li class="nav-item">
                                <a href="/{{ $m['modul'] }}"
                                   class="nav-link {{ request()->is($m['modul'] . '*') ? 'active' : '' }}">
                                    <i class="nav-icon bi {{ $m['ikon'] }}"></i><p>{{ $m['label'] }}</p>
                                </a>
                            </li>
                        @endforeach
                    @endif
                @endforeach
            </ul>
        </nav>
    </div>
</aside>
