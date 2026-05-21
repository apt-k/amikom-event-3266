<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Event;
use App\Models\Partner;
use App\Models\Category;

class HomeController extends Controller
{
     public function index(Request $request)
{
    $categories = Category::oldest()->get();
    $partners = Partner::latest()->get();

    $eventQuery = Event::with('category')->latest();

    if ($request->has('category')) {
        $categorySlug = $request->input('category');
        // Bagian ini yang krusial membawa variabel ke dalam query relasi
        $eventQuery->whereHas('category', function($query) use ($categorySlug) {
            $query->where('slug', $categorySlug);
        });
    }

    $events = $eventQuery->get();

    return view('welcome', compact('categories', 'partners', 'events'));
}

}
