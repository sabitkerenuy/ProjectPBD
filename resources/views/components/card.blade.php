@props(['judul' => ''])
<div class="card">
    <div class="card-header d-flex align-items-center">
        <h5 class="card-title mb-0">{{ $judul }}</h5>
        <div class="ms-auto">{{ $aksi ?? '' }}</div>
    </div>
    <div class="card-body">{{ $slot }}</div>
</div>
