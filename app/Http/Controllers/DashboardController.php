<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        // This dashboard is shared for Admin and Pemilik
        // We can pass data to view based on their role
        
        return view('dashboard.index', compact('user'));
    }
}
