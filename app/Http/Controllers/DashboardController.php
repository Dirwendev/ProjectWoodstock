<?php

namespace App\Http\Controllers;

use App\Models\Kayu;

class DashboardController extends Controller
{
    public function index()
    {
        return view('dashboard', Kayu::rekap());
    }
}
