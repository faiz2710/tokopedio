<?php

namespace App\Http\Controllers;

use App\Models\Form;
use App\Models\Product;
use DB;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $product = Product::where('status', 'available')->latest()->get();
        return view('dashboard', compact('product'));
    }

    public function store(Request $request)
    {
        //
    }
}
