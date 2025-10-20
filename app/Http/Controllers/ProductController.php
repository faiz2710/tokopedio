<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        $items = Product::all();
        return view('seller.product.index', compact('product'));
    }

    public function create()
    {
        return view('seller.product.create');
    }
    public function store(Request $request) {

        $ValidateData = $request->validate([
            'nama' => 'required',
            'harga' => 'required',
            'stok' => 'required',
            'status' => 'required',
            'deskripsi' => 'required',
            'gambar' => 'image|file|mimes:png,jpg,jpeg,gif,svg'
        ]);

        if ($request->hasFile('gambar')) {
            $path = $request->file('gambar')->store('product', 'public');
            $ValidateData['gambar'] = $path;
        }

        Product::create($ValidateData);
        return redirect()->route('seller.index')->with('success', 'product Berhasil Ditambahkan!');
    }

    
    
    public function edit($id)
    {
        $items = Product::findOrFail($id);
        return view('seller.product.edit', compact('items'));
    }

    public function update(Request $request, $id)
{
    $produk = Product::findOrFail($id);
    $validated = $request->validate([
        'nama' => 'required|string|max:255',
        'harga' => 'required|numeric|min:0',
        'stok' => 'required|integer|min:1',
        'deskripsi' => 'nullable|string',
        'gambar' => 'nullable|image|max:2048'
    ]);

    if ($request->hasFile('gambar')) {
        $path = $request->file('gambar')->store('images', 'public');
        $validated['gambar'] = $path;
    }

    $produk->update($validated);

    return redirect()->route('seller.index')->with('success', 'Produk berhasil diperbarui!');
}


    public function destroy($id)
    {
        $items = Product::findOrFail($id);
        $items->delete();
        return redirect()->route('seller.index')->with('success', 'product Berhasil Dihapus!');
    }
}