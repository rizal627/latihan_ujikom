<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // menampilkan halaman dashboard
        return view('home.dashboard');
    }
}
