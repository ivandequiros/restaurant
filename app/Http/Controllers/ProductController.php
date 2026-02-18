<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return response()->json(Product::all());
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $product = new Product;
        $product->name = "name example";
        $product->price = "price example";
        $product->image_path = "This is image_path.";
        $product->save();
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
   
    $product = Product::create($request->all());
        
        return response()->json($product, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Product $product) {
    
        return response()->json($product);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Product $product)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Product $product) {
        $product->update($request->all());
        return response()->json($product);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $product) {
        $product->delete();
        return response()->json(['message' => 'Deleted successfully']);
    }
}
