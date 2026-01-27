<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        // In a real app, we'd fetch actual user bookings here
        // For now, we'll pass the user to the view
        return view('dashboard', [
            'user' => $user,
        ]);
    }
}
