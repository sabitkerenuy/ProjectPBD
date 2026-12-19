@php $lama = $lama ?? []; @endphp

@if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach ($errors->all() as $e) <li>{{ $e }}</li> @endforeach
        </ul>
    </div>
@endif

<div class="table-responsive">
<table class="table table-sm align-middle">
    <thead>
        <tr>
            <th>Barang</th>
            <th class="text-end">Harga satuan</th>
            <th class="text-end">Dipesan</th>
            <th class="text-end">Diterima sebelumnya</th>
            <th class="text-end">Sisa</th>
            <th style="width: 190px">Diterima kali ini</th>
        </tr>
    </thead>
    <tbody>
    @foreach ($sisa as $s)
        @php $batas = $s->dipesan - $s->diterima; @endphp
        <tr>
            <td>{{ $s->nama }}</td>
            <td class="text-end">{{ numberToRupiah($s->harga) }}</td>
            <td class="text-end">{{ $s->dipesan }}</td>
            <td class="text-end">{{ $s->diterima }}</td>
            <td class="text-end">{{ $batas }}</td>
            <td>
                @if ($batas > 0)
                    <input type="number" min="0" max="{{ $batas }}" data-sisa="{{ $batas }}"
                           name="jumlah[{{ $s->idbarang }}]"
                           value="{{ old('jumlah.' . $s->idbarang, $lama[$s->idbarang] ?? '') }}"
                           class="form-control isi-jumlah" placeholder="0 sampai {{ $batas }}">
                @else
                    <span class="text-muted">sudah lengkap</span>
                @endif
            </td>
        </tr>
    @endforeach
    </tbody>
</table>
</div>

<button type="button" id="isi-sisa" class="btn btn-outline-secondary btn-sm mb-2">Isi semua sesuai sisa</button>
<div class="form-text mb-3">
    Contoh: pesanan 10 buah dan yang datang baru 6, isi 6. Sisa 4 diterima di penerimaan berikutnya.
    Kolom yang dikosongkan dianggap 0 (tidak ada barang itu pada kiriman ini).
</div>

@push('scripts')
<script>
    document.getElementById('isi-sisa').addEventListener('click', function () {
        document.querySelectorAll('.isi-jumlah').forEach(function (el) { el.value = el.dataset.sisa; });
    });
</script>
@endpush
