<?php

namespace App\Http\Controllers;

use App\Models\MenuProduct;
use Illuminate\Http\Request;

class MenuProductController extends Controller
{
    public function index() {
    // Eager load both 'menu' and 'product'
    $menuProducts = MenuProduct::with(['menu', 'product'])->get();
    
    return response()->json($menuProducts);
}

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $menuProduct = new MenuProduct;
        //$product->menu_id = 1;
        //$product->product_id = 1;
        $menuProduct->save();
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request) {
        $validated = $request->validate([
            'menu_id'    => 'required|exists:menus,id',
            'product_id' => 'required|exists:products,id',
        ]);

        // Prevent duplicate links if you want uniqueness
        $exists = MenuProduct::where($validated)->first();
        if ($exists) return response()->json(['message' => 'Already linked'], 422);

        $link = MenuProduct::create($validated);
        return response()->json($link, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(MenuProduct $menuProduct) 
{
    // Load the relationships onto the already-retrieved model
    return response()->json($menuProduct->load(['menu', 'product']), 200); 
}
    /**
     * Show the form for editing the specified resource.
     */
    public function edit(MenuProduct $menuProduct)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, MenuProduct $menuProduct) {
        $validated = $request->validate([
            'menu_id'    => 'exists:menus,id',
            'product_id' => 'exists:products,id',
        ]);

        $menuProduct->update($validated);
        return response()->json($menuProduct);
    }

    /**
     * Remove the specified resource from storage.
     */
   public function destroy(MenuProduct $menuProduct) {
        $menuProduct->delete();
        return response()->json(['message' => 'Relationship removed']);
    }
}
