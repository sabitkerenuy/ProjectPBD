@php
    $baris = old('items', isset($items)
        ? array_map(fn ($i) => ['idbarang' => $i->idbarang, 'jumlah' => $i->jumlah], $items)
        : [['idbarang' => '', 'jumlah' => 1]]);
    $baris = array_values($baris);
@endphp

@if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach ($errors->all() as $e) <li>{{ $e }}</li> @endforeach
        </ul>
    </div>
@endif

<table class="table table-sm align-middle">
    <thead>
        <tr>
            <th>Barang (harga jual, stok)</th>
            <th style="width: 140px">Jumlah</th>
            <th style="width: 50px"></th>
        </tr>
    </thead>
    <tbody id="baris-item">
        @foreach ($baris as $n => $b)
            <tr>
                <td>
                    <select name="items[{{ $n }}][idbarang]" class="form-select">
                        <option value="">-- pilih barang --</option>
                        @foreach ($barang as $br)
                            <option value="{{ $br->id }}" @selected(($b['idbarang'] ?? '') == $br->id)>
                                {{ $br->nama }} | {{ numberToRupiah($br->harga) }} | stok {{ $br->stok }}
                            </option>
                        @endforeach
                    </select>
                </td>
                <td>
                    <input type="number" min="1" name="items[{{ $n }}][jumlah]"
                           value="{{ $b['jumlah'] ?? 1 }}" data-default="1"
                           class="form-control" placeholder="contoh: 2">
                </td>
                <td><button type="button" class="btn btn-outline-danger btn-sm hapus-baris">&times;</button></td>
            </tr>
        @endforeach
    </tbody>
</table>

<button type="button" id="tambah-baris" class="btn btn-outline-primary btn-sm mb-2">
    <i class="bi bi-plus-lg"></i> Tambah barang
</button>
<div class="form-text mb-3">
    Contoh: Nuigurumi Koarais, jumlah 2. Dengan margin aktif 10%, harga jual Rp 550.000 sehingga subtotal Rp 1.100.000,
    PPN 11% Rp 121.000, total Rp 1.221.000. Harga dan total dihitung database, tidak perlu diisi.
</div>

@push('scripts')
    <script src="{{ asset('js/baris-item.js') }}"></script>
@endpush
