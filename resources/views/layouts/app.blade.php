<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Dashboard') | {{ config('toko.nama') }}</title>
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.11.0/styles/overlayscrollbars.min.css">
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/admin-lte@4.10.0/dist/css/adminlte.min.css">
    @stack('styles')
</head>
<body class="layout-fixed sidebar-expand-lg bg-body-tertiary">
<div class="app-wrapper">
    @include('layouts.partials.navbar')
    @include('layouts.partials.sidebar')

    <main class="app-main">
        <div class="app-content-header">
            <div class="container-fluid">
                <h3 class="mb-0">@yield('title')</h3>
            </div>
        </div>
        <div class="app-content">
            <div class="container-fluid">
                {{-- pesan flash terpusat (Modul 12, Kegiatan 6) --}}
                @foreach (['success' => 'success', 'error' => 'danger', 'warning' => 'warning'] as $kunci => $warna)
                    @if (session($kunci))
                        <div class="alert alert-{{ $warna }} alert-dismissible fade show" role="alert">
                            {{ session($kunci) }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif
                @endforeach

                @yield('content')
            </div>
        </div>
    </main>

    @include('layouts.partials.footer')
</div>

<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.11.0/browser/overlayscrollbars.browser.es6.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/admin-lte@4.10.0/dist/js/adminlte.min.js"></script>

<script>
    // Konfirmasi setiap penghapusan (syarat 7).
    // Form hapus cukup diberi class="form-hapus" dan data-nama="...".
    document.addEventListener('submit', function (e) {
        const form = e.target;
        if (form.classList.contains('form-hapus')) {
            const nama = form.dataset.nama || 'data ini';
            if (!confirm('Yakin ingin menghapus ' + nama + '?\nTindakan ini tidak bisa dibatalkan.')) {
                e.preventDefault();
            }
        }
    });
</script>
@stack('scripts')
</body>
</html>
