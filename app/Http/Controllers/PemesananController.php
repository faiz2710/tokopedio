<?php

namespace App\Http\Controllers;

use App\Models\Form;
use App\Models\Product;
use Auth;
use Illuminate\Http\Request;

class PemesananController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
       $pesanan = Form::with('product')->latest()->get();
        return view('pemesanan.index', compact('pesanan'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
       // load a single Form (not a collection)
       $pesanan = Form::with('product')->findOrFail($id);

       // pass product separately if the view expects $product
       $product = $pesanan->product;

        return view('pemesanan.show', compact('pesanan', 'product'));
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
    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:Pending,Processed,Confirmed,Sending,Canceled'
        ]);

        // use the same relation name 'product' used elsewhere
        $pesanan = Form::with('product')->findOrFail($id);
        $user = Auth::user();

        if (!$user || $user->role !== 'Seller') {
            abort(403, 'Hanya penjual yang bisa mengubah status pesanan.');
        }

        $prevStatus = $pesanan->status;
        $newStatus = $request->status;
        $product = $pesanan->product;
        $jumlah = $pesanan->jumlah;

        $reduceStatuses = ['Processed', 'Confirmed', 'Sending'];

        // Kalau status berubah ke "Canceled", stok dikembalikan sebanyak jumlah yang dibeli
        if ($newStatus === 'Canceled') {
            // Cuma balikin stok kalau stok sebelumnya memang sudah dikurangi
            if (in_array($prevStatus, $reduceStatuses)) {
                $product->increment('stok', $jumlah);
            }
        }
        // Kalau dari Canceled ke status pengurang stok → kurangi stok lagi
        elseif ($prevStatus === 'Canceled' && in_array($newStatus, $reduceStatuses)) {
            if ($product->stok < $jumlah) {
                return back()->with('error', 'Stok produk tidak mencukupi.');
            }
            $product->decrement('stok', $jumlah);
        }

        // Kalau dari status pengurang stok ke Pending → balikin stok
        elseif (in_array($prevStatus, $reduceStatuses) && $newStatus === 'Pending') {
            $product->increment('stok', $jumlah);
        }

        $pesanan->update(['status' => $newStatus]);

        $messages = [
            'Pending' => 'Status diubah ke Pending.',
            'Processed' => 'Pesanan diproses dan stok dikurangi.',
            'Sending' => 'Pesanan sedang dikirim.',
            'Confirmed' => 'Pesanan dikonfirmasi selesai.',
            'Canceled' => 'Pesanan dibatalkan dan stok dikembalikan.'
        ];

        return back()->with('success', $messages[$newStatus] ?? 'Status diperbarui.');
    }
}