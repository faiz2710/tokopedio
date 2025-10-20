<?php

namespace App\Http\Controllers;

use App\Models\Form;
use App\Models\Product;
use DB;
use Illuminate\Http\Request;

class FormController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $product = Product::where('status', 'available')->latest()->get();
        return view('dashboard', compact('Product'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {

    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // dd($request->all()); 
        $data = $request->validate([
            'product_id' => 'required|exists:products,id',
            'nama_pemesan' => 'required|string|max:255',
            'alamat' => 'required|string|max:500',
            'jumlah' => 'required|integer|min:1',
            'kurir' => 'required|in:JNT,SiCepat,Pos Indonesia,AnterAja',
            'metode_pembayaran' => 'required|in:Transfer Bank,E-Wallet,COD',
        ]);

        $product = Product::where('status', 'available')->findOrFail($data['product_id']);

        $harga = (int) $product->harga;
        $jumlah = (int) $data['jumlah'];
        $total_harga = $harga * $jumlah;

        DB::transaction(function () use ($request, $product, $total_harga, $harga, $jumlah) {
            Form::create([
                'user_id' => auth()->user()->id,
                'product_id' => $product->id,
                'nama_pemesan' => $request->nama_pemesan,
                'alamat' => $request->alamat,
                'jumlah' => $request->jumlah,
                'kurir' => $request->kurir,
                'metode_pembayaran' => $request->metode_pembayaran,
                'total_harga' => $total_harga,
                'status' => 'pending',
            ]);

            $product->update(['stok' => $product->stok - $jumlah]);
        });

        return redirect()->route('dashboard')->with('success', 'Order placed successfully!');

    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $product = Product::findOrFail($id);
        return view('form.create', compact('product'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
