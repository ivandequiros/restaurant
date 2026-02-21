<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use Illuminate\Http\Request;

class MenuController extends Controller
{
    /**
     * Display a listing of the resource.
     */
     public function index() {
        return response()->json(Menu::all());
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $menu = new Menu;
        $menu-> name = "name example";
        $menu->save();
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request) {
        $validated = $request->validate([
            'name'  => 'required|string|max:255'
        ]);

        $menu = Menu::create($validated);
        return response()->json($menu, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Menu $menu) {
    return response()->json($menu->load('products'));
}

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Menu $menu)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Menu $menu) {
        $validated = $request->validate([
            'name'  => 'string|max:255',
        ]);

        $menu->update($validated);
        return response()->json($menu);
    }
    /**
     * Remove the specified resource from storage.
     */
   public function destroy(Menu $menu) {
        $menu->delete();
        return response()->json(['message' => 'Menu deleted']);
    }
}
