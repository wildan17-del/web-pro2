<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Produk;
use App\Models\Kategori;

class ProdukController extends Controller
{
    /**
     * Display a listing of the resource.
     */
public function index()
{
    $produk = Produk::with('kategori')->get();
    return view('produk.index', compact('produk'));
}

public function create()
{
    $kategori = Kategori::all();
    return view('produk.create', compact('kategori'));
}

public function store(Request $request)
{
    Produk::create([
        'nama' => $request->nama,
        'kategori_id' => $request->kategori_id,
        'qty' => $request->qty,
        'harga_beli' => $request->harga_beli,
        'harga_jual' => $request->harga_jual,
    ]);

    return redirect()->route('produk.index');
}


public function edit(Produk $produk)
{
    $kategori = Kategori::all();
    return view('produk.edit', compact('produk', 'kategori'));
}

public function show(Produk $produk)
{
    return view('produk.show', compact('produk'));
}

public function update(Request $request, Produk $produk)
{
    $produk->update([
        'nama' => $request->nama,
        'kategori_id' => $request->kategori_id,
        'qty' => $request->qty,
        'harga_beli' => $request->harga_beli,
        'harga_jual' => $request->harga_jual,
    ]);

    return redirect()->route('produk.index');
}

public function destroy(Produk $produk)
{
    $produk->delete();
    return redirect()->route('produk.index');
}
}