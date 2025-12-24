<?php

namespace App\Http\Controllers\Peminjaman;

use App\Http\Controllers\Controller;
use App\Models\Peminjaman\Barang;
use App\Models\Peminjaman\DetailPeminjaman;
use Illuminate\Http\Request;


class BarangController extends Controller
{

    //Tampilkan daftar semua barang.
    public function index()
    {
        $barangs = Barang::all();
        // PATH DIPERBAIKI: dari 'barang.index' menjadi 'peminjaman.barang.index'
        return view('peminjaman.barang.index', compact('barangs'));
    }

    //Tampilkan formulir untuk menambah barang baru.
    public function create()
    {
        return view('peminjaman.barang.create');
    }

    //Simpan barang baru ke database.
    public function store(Request $request)
    {
        $request->validate([
            'nama_barang' => 'required|string|max:255',
            'jumlah' => 'required|integer|min:0',
        ]);

        Barang::create($request->all());

        return redirect()->route('barang.index')->with('success', 'Barang berhasil ditambahkan!');
    }

    //Tampilkan formulir untuk mengedit barang.
    public function edit(Barang $barang)
    {
        return view('peminjaman.barang.edit', compact('barang'));
    }

    //Perbarui data barang di database.
    public function update(Request $request, Barang $barang)
    {
        $request->validate([
            'nama_barang' => 'required|string|max:255',
            'jumlah' => 'required|integer|min:0',
        ]);

        $barang->update($request->all());

        return redirect()->route('barang.index')->with('success', 'Barang berhasil diperbarui!');
    }

    
    //Hapus barang dari database.
    public function destroy(Barang $barang)
    {
        $pending_loans = DetailPeminjaman::where('barang_id', $barang->id)
            ->whereHas('peminjaman', function ($query) {
                $query->whereNull('tanggal_pengembalian');
            })
            ->count();

        if ($pending_loans > 0) {
            return back()->with('error', 'Barang ini tidak bisa dihapus karena masih ada yang dipinjam dan belum dikembalikan.');
        }

        $barang->delete();
        return redirect()->route('barang.index')->with('success', 'Barang berhasil dihapus.');
    }
}
