<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class VendorController extends Controller
{
    public function index()
    {
        $data = DB::select('SELECT * FROM V_VENDOR ORDER BY `NO`');

        return view('vendor.index', compact('data'));
    }

    public function create()
    {
        return view('vendor.create');
    }

    public function store(Request $request)
    {
        $v = $request->validate($this->aturan());

        DB::insert(
            'INSERT INTO vendor (nama_vendor, badan_hukum, status) VALUES (?, ?, ?)',
            [$v['nama_vendor'], $v['badan_hukum'], 'A']
        );

        return redirect()->route('vendor.index')
            ->with('success', 'Vendor berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $row = $this->cari($id);

        return view('vendor.edit', compact('row'));
    }

    public function update(Request $request, $id)
    {
        $this->cari($id);

        $v = $request->validate($this->aturan() + ['status' => 'required|in:A,N']);

        DB::update(
            'UPDATE vendor SET nama_vendor = ?, badan_hukum = ?, status = ? WHERE idvendor = ?',
            [$v['nama_vendor'], $v['badan_hukum'], $v['status'], $id]
        );

        return redirect()->route('vendor.index')
            ->with('success', "Vendor {$v['nama_vendor']} berhasil diperbarui.");
    }

    public function destroy($id)
    {
        $row = $this->cari($id);

        $relasi = cek_relasi(['Pengadaan' => ['pengadaan', 'vendor_idvendor']], $id);

        if ($relasi) {
            return back()->with('error', pesan_relasi(
                "Vendor {$row->nama_vendor}",
                $relasi,
                'Kalau tidak ingin dipakai lagi, ubah statusnya menjadi Nonaktif.'
            ));
        }

        DB::delete('DELETE FROM vendor WHERE idvendor = ?', [$id]);

        return redirect()->route('vendor.index')
            ->with('success', "Vendor {$row->nama_vendor} berhasil dihapus.");
    }

    // ---------- bantu ----------
    private function aturan(): array
    {
        return [
            'nama_vendor' => 'required|string|max:100',
            'badan_hukum' => 'required|in:Y,N',
        ];
    }

    private function cari($id)
    {
        return DB::select('SELECT * FROM vendor WHERE idvendor = ?', [$id])[0] ?? abort(404);
    }
}
