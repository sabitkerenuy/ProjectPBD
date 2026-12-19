// Tombol "Tambah barang" dan "x" pada form transaksi (pengadaan, penjualan)
document.addEventListener('DOMContentLoaded', function () {
    const tbody = document.getElementById('baris-item');
    if (!tbody) return;

    let nomor = tbody.rows.length;   // indeks berikutnya untuk items[n]

    document.getElementById('tambah-baris').addEventListener('click', function () {
        const baru = tbody.rows[0].cloneNode(true);

        baru.querySelectorAll('select, input').forEach(function (el) {
            el.name = el.name.replace(/items\[\d+\]/, 'items[' + nomor + ']');
            el.value = el.dataset.default || '';
        });

        tbody.appendChild(baru);
        nomor++;
    });

    // hapus baris (minimal satu baris tersisa)
    tbody.addEventListener('click', function (e) {
        const tombol = e.target.closest('.hapus-baris');
        if (tombol && tbody.rows.length > 1) {
            tombol.closest('tr').remove();
        }
    });

    // pilih barang -> isi harga otomatis kalau kolom harga masih kosong
    tbody.addEventListener('change', function (e) {
        if (e.target.classList.contains('pilih-barang')) {
            const harga = e.target.selectedOptions[0].dataset.harga;
            const input = e.target.closest('tr').querySelector('.harga');
            if (input && harga && !input.value) input.value = harga;
        }
    });
});
