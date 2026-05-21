<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TicketController extends Controller
{
    // Method untuk merender halaman ticket.blade.php
    public function index()
    {
        return view('ticket');
    }
}
