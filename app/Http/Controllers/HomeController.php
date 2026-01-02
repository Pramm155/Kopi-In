<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\Category;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Display home page.
     */
    public function index()
    {
        $featuredMenus = Menu::where('is_available', true)
                            ->inRandomOrder()
                            ->limit(6)
                            ->get();
        
        $categories = Category::with(['menus' => function($query) {
            $query->where('is_available', true)->limit(3);
        }])->get();
        
        return view('home', compact('featuredMenus', 'categories'));
    }
}