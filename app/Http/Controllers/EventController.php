<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class EventController extends Controller
{
    // Method untuk merender halaman event-detail.blade.php
    public function show()
    {
        return view('event-detail');
    }

    // Method untuk merender halaman checkout.blade.php
    public function checkout()
    {
        return view('checkout');
    }
}
