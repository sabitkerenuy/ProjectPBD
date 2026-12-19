<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MarginPenjualanController extends Controller
{
    public function index()
    {
        $data = DB::select('SELECT * FROM V_MARJUL ORDER BY `NO`');

        return view('margin.index', compact('data'));
    }

    public function create()
    {
        return view('margin.create');
    }

    public function store(Request $request)
    {
        $v = $request->validate($this->aturan(), $this->pesan());

        // dibuat nonaktif; yang aktif diatur lewat tombol Aktifkan
        DB::insert(
            'INSERT INTO margin_penjualan (persen, status, iduser) VALUES (?, 0, ?)',
            [$v['persen'], auth_user('iduser')]
        );

        return redirect()->route('margin.index')
            ->with('success', 'Margin ditambahkan (nonaktif). Klik Aktifkan untuk memakainya.');
    }

    public function edit($id)
    {
        $row = $this->cari($id);

        return view('margin.edit', compact('row'));
    }

    public function update(Request $request, $id)
    {
        $row = $this->cari($id);
        $v = $request->validate($this->aturan(), $this->pesan());

        $dipakai = cek_relasi(['Penjualan' => ['penjualan', 'idmargin_penjualan']], $id);

        if ($dipakai && (float) $v['persen'] != (float) $row->persen) {
            return back()->withInput()->with('error',
                "Margin ini sudah dipakai {$dipakai['Penjualan']} penjualan, persennya tidak bisa diubah. "
                . 'Buat margin baru lalu aktifkan.');
        }

        DB::update(
            'UPDATE margin_penjualan SET persen = ?, updated_at = NOW() WHERE idmargin_penjualan = ?',
            [$v['persen'], $id]
        );

        return redirect()->route('margin.index')->with('success', 'Margin berhasil diperbarui.');
    }

    // Tombol Aktifkan: memanggil prosedur milikmu
    public function aktifkan($id)
    {
        $this->cari($id);

        DB::statement('CALL aktifinMarjul(?)', [$id]);

        return back()->with('success', 'Margin diaktifkan. Margin lain otomatis nonaktif.');
    }

    public function destroy($id)
    {
        $row = $this->cari($id);

        if ($row->status == 1) {
            return back()->with('error', 'Margin yang sedang aktif tidak bisa dihapus. Aktifkan margin lain dulu.');
        }

        $relasi = cek_relasi(['Penjualan' => ['penjualan', 'idmargin_penjualan']], $id);

        if ($relasi) {
            return back()->with('error', pesan_relasi("Margin {$row->persen}%", $relasi));
        }

        DB::delete('DELETE FROM margin_penjualan WHERE idmargin_penjualan = ?', [$id]);

        return redirect()->route('margin.index')->with('success', 'Margin berhasil dihapus.');
    }

    private function aturan(): array
    {
        return ['persen' => 'required|numeric|min:0|max:100'];
    }

    private function pesan(): array
    {
        return [
            'persen.required' => 'Persentase wajib diisi.',
            'persen.numeric'  => 'Persentase harus berupa angka.',
            'persen.min'      => 'Persentase tidak boleh negatif.',
            'persen.max'      => 'Persentase maksimal 100.',
        ];
    }

    private function cari($id)
    {
        return DB::select('SELECT * FROM margin_penjualan WHERE idmargin_penjualan = ?', [$id])[0] ?? abort(404);
    }
}
