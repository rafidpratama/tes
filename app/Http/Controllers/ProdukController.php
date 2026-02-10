<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use Illuminate\Http\Request;

class ProdukController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = Produk::all();
        return view('produk.index', compact('data'));
    }

    /**
     * Show the form for creating a new resource.
     */
    // Menampilkan halaman form (Add)
    public function create()
    {
        return view('produk.add');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // 1️⃣ ATURAN VALIDASI (DITAMBAHKAN)
        $request->validate([
            'nama_barang' => 'required|min:3|max:50|regex:/^[a-zA-Z\s]+$/',
            'jumlah'      => 'required|numeric|min:1',
        ], [
            // 2️⃣ PESAN ERROR (DITAMBAHKAN)
            'nama_barang.required' => 'Nama barang tidak boleh kosong',
            'nama_barang.regex'    => 'Nama barang harus huruf, tidak boleh angka',
            'jumlah.required'      => 'Jumlah barang tidak boleh kosong',
            'jumlah.numeric'       => 'Isi jumlah harus dengan angka',
            'jumlah.min'           => 'Jumlah minimal 1',
        ]);

        // 3️⃣ SIMPAN DATA
        Produk::create([
            'nama_barang' => $request->nama_barang,
            'jumlah'      => $request->jumlah,
        ]);

        // 4️⃣ REDIRECT + FLASH MESSAGE
        return redirect()->route('produk.index')
            ->with('success', 'Produk berhasil ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(Produk $produk)
    {
        return view('produk.detail', compact('produk'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Produk $produk)
    {
        return view('produk.edit', compact('produk'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Produk $produk)
    {
        $produk->update([
            'nama_barang' => $request->nama_barang,
            'jumlah'      => $request->jumlah,
        ]);

        return redirect()->route('produk.index')
            ->with('success', 'Produk berhasil diupdate');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Produk $produk)
    {
        $produk->delete();

        return redirect()->route('produk.index')
            ->with('success', 'Produk berhasil dihapus');
    }
}
