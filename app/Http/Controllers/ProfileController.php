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
            'phone' => [
                'nullable', 
                'string', 
                'digits:10', 
                'regex:/^9[78]\d{8}$/',
                Rule::unique('users')->ignore($user->id)
            ],
        ], [
            'phone.unique' => 'This phone number is already associated with another account.',
            'phone.regex' => 'The phone number must be a valid 10-digit Nepal mobile number.',
            'phone.digits' => 'The phone number must be exactly 10 digits.',
        ]);

        $user->update($validated);

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'status' => 'success',
                'message' => 'Profile updated successfully!'
            ]);
        }

        return back()->with('success', 'Profile updated successfully!');
    }

    public function updateSettings(Request $request)
    {
        $user = Auth::user();

        $user->update([
            'email_notifications' => $request->boolean('email_notifications'),
            'email_bk_reminders' => $request->boolean('email_bk_reminders'),
            'notify_on_booking_request' => $request->boolean('notify_on_booking_request'),
        ]);

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'status' => 'success',
                'message' => 'Settings updated successfully!'
            ]);
        }

        return back()->with('success', 'Settings updated successfully!');
    }
}
