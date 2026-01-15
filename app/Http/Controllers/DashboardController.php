<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Hiển thị dashboard
     */
    public function index()
    {
        return view('dashboard');
    }
}
