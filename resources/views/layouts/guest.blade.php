<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') | {{ config('toko.nama') }}</title>
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/admin-lte@4.10.0/dist/css/adminlte.min.css">
</head>
<body class="bg-body-secondary">
<div class="d-flex align-items-center justify-content-center min-vh-100 py-4">
    <div class="card" style="width: 26rem;">
        <div class="card-body">
            <h4 class="text-center mb-3">{{ config('toko.nama') }}</h4>

            @foreach (['success' => 'success', 'error' => 'danger'] as $kunci => $warna)
                @if (session($kunci))
                    <div class="alert alert-{{ $warna }}">{{ session($kunci) }}</div>
                @endif
            @endforeach

            @yield('content')
        </div>
    </div>
</div>
</body>
</html>
