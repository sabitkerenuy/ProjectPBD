@php
    $pilihVendor = old('vendor_id', old('idvendor', $p->vendor_idvendor ?? ''));
    $baris = old('items', isset($items)
        ? array_map(fn ($i) => ['idbarang' => $i->idbarang, 'jumlah' => $i->jumlah, 'harga' => $i->harga], $items)
        : [['idbarang' => '', 'jumlah' => 1, 'harga' => '']]);
    $baris = array_values($baris);
@endphp

@if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach ($errors->all() as $e) <li>{{ $e }}</li> @endforeach
        </ul>
    </div>
@endif

<div class="mb-3">
    <label class="form-label">Vendor</label>
    <select name="idvendor" class="form-select @error('idvendor') is-invalid @enderror">
        <option value="">-- pilih vendor aktif --</option>
        @foreach ($vendor as $v)
            <option value="{{ $v->id }}" @selected($pilihVendor == $v->id)>{{ $v->nama }}</option>
        @endforeach
    </select>
</div>

<table class="table table-sm align-middle">
    <thead>
        <tr>
            <th>Barang</th>
            <th style="width: 120px">Jumlah</th>
            <th style="width: 190px">Harga satuan (Rp)</th>
            <th style="width: 50px"></th>
        </tr>
    </thead>
    <tbody id="baris-item">
        @foreach ($baris as $n => $b)
            <tr>
                <td>
                    <select name="items[{{ $n }}][idbarang]" class="form-select pilih-barang">
                        <option value="">-- pilih barang --</option>
                        @foreach ($barang as $br)
                            <option value="{{ $br->id }}" data-harga="{{ $br->harga }}"
                                @selected(($b['idbarang'] ?? '') == $br->id)>{{ $br->nama }}</option>
                        @endforeach
                    </select>
                </td>
                <td>
                    <input type="number" min="1" name="items[{{ $n }}][jumlah]"
                           value="{{ $b['jumlah'] ?? 1 }}" data-default="1"
                           class="form-control" placeholder="contoh: 10">
                </td>
                <td>
                    <input type="number" min="0" name="items[{{ $n }}][harga]"
                           value="{{ $b['harga'] ?? '' }}"
                           class="form-control harga" placeholder="contoh: 250000">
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
    Contoh: Acrylic Stand Kitsurii, jumlah 10, harga satuan 250000. Harga terisi otomatis dari harga dasar
    barang dan boleh diubah. Subtotal, PPN 11%, dan total dihitung otomatis oleh database.
</div>

@push('scripts')
    <script src="{{ asset('js/baris-item.js') }}"></script>
@endpush
