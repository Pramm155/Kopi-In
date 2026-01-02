<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\Category;
use Illuminate\Http\Request;

class MenuController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $categories = Category::with(['menus' => function($query) {
            $query->where('is_available', true);
        }])->get();
        
        return view('menu.index', compact('categories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // Untuk admin panel (menggunakan Filament)
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Untuk admin panel (menggunakan Filament)
    }

    /**
     * Display the specified resource.
     */
    public function show($slug)
    {
        $menu = \App\Models\Menu::with('category.menus')->where('slug', $slug)->firstOrFail();
        return view('menu.show', compact('menu'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Menu $menu)
    {
        // Untuk admin panel (menggunakan Filament)
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Menu $menu)
    {
        // Untuk admin panel (menggunakan Filament)
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Menu $menu)
    {
        // Untuk admin panel (menggunakan Filament)
    }
}