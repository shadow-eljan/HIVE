<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = Booking::selectRaw('DATE(created_at) as date, COUNT(*) as total')
            ->where('status', 'approved')
            ->where('created_at', '>=', now()->subDays(30))
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        $dates = $stats->pluck('date')->map(fn($d) => $d->format('Y-m-d'));
        $totals = $stats->pluck('total');

        return view('admin.dashboard', [
            'dates'  => $dates,
            'totals' => $totals,
        ]);
    }
}

