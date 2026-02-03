<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    public function show()
    {
        $user = Auth::user();
        $layout = $user->isAdmin() ? 'layouts.admin' : 'layouts.user';

        // Booking Type Stats
        $typeStats = $user->bookings()
            ->select('bookable_type', \Illuminate\Support\Facades\DB::raw('count(*) as total'))
            ->groupBy('bookable_type')
            ->get()
            ->mapWithKeys(function ($item) {
                $type = class_basename($item->bookable_type);
                $label = match($type) {
                    'Seat' => 'Seat',
                    'CoworkingTable' => 'Table',
                    'Book' => 'Book',
                    default => $type
                };
                return [$label => $item->total];
            });

        // Approval Stats (Approved/Rejected only)
        $approvalStats = $user->bookings()
            ->whereIn('status', ['approved', 'rejected'])
            ->select('status', \Illuminate\Support\Facades\DB::raw('count(*) as total'))
            ->groupBy('status')
            ->get()
            ->mapWithKeys(function ($item) {
                return [ucfirst($item->status) => $item->total];
            });

        return view('profile', compact('user', 'layout', 'typeStats', 'approvalStats'));
    }

    public function update(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:20'],
        ]);

        $user->update($validated);

        return back()->with('success', 'Profile updated successfully!');
    }

    public function updateSettings(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'email_notifications' => ['required', 'boolean'],
        ]);

        $user->update($validated);

        return back()->with('success', 'Settings updated successfully!');
    }
}
