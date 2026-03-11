<?php

namespace App\Http\Controllers;


use Illuminate\Http\Request;
use App\Models\Product;

class ProductController extends Controller
{
    public function store(Request $request)
    {
        $sellerId = session('person_id');

        if (!$sellerId) {
            return redirect()->route('seller.login')->with('error', 'Please login first.');
        }
        $request->validate([
            'image' => 'required|image|max:2048',
            'vehicle_name' => 'required|string',
            'kms_run' => 'required|numeric',
            'owner' => 'required|string',
            'years' => 'required|numeric',
            'price' => 'required|numeric',
            'number_plate' => 'required|string',
            'rc_book_number' => 'required|string',

        ]);

        $imageData = file_get_contents($request->file('image'));

        Product::create([
            'image' => $imageData,
            'vehicle_name' => $request->vehicle_name,
            'kms_run' => $request->kms_run,
            'owner' => $request->owner,
            'years' => $request->years,
            'price' => $request->price,
            'number_plate' => $request->number_plate,
            'rc_book_number' => $request->rc_book_number,
            'seller_id' => $sellerId,
        ]);

        return redirect()->route('seller.products')->with('success', 'Product added successfully!');

    }

    public function create()
    {
        return view('add_product');
    }

    public function viewProducts()
    {
        $sellerId = session('person_id');

        $products = Product::where('seller_id', $sellerId)->get();

        return view('view_product', compact('products'));
    }
    public function showAllCars()
    {
        // Fetch all unsold cars
        $products = Product::where('sold', false)->get();

        return view('all_cars', compact('products'));
    }
    public function showAllProducts()
    {
        $products = Product::all();
        return view('all_cars', compact('products'));
    }
}
