@extends('layouts.user')

@section('title', 'Dashboard - HMS Platform')

@section('content')
<div class="p-8">
    <div class="max-w-7xl mx-auto">
        <!-- Header -->
        <div class="flex justify-between items-center mb-8">
            <h1 class="text-3xl font-bold text-charcoal">Welcome back, Member</h1>
            <div class="text-right">
                <div class="text-xs text-gray-500 uppercase tracking-wider">Today's Date</div>
                <div class="text-lg font-semibold text-charcoal">Oct 29, 2026</div>
            </div>
        </div>

        <!-- Stats Cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <!-- Active Bookings -->
            <div class="bg-white rounded-xl p-6 shadow-sm border-l-4 border-blue-500">
                <div class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">Active Bookings</div>
                <div class="text-4xl font-bold text-charcoal mb-3">02</div>
                <a href="{{ route('user.bookings') }}" class="text-sm text-blue-600 font-medium hover:underline">Book Table</a>
            </div>

            <!-- Books Borrowed -->
            <div class="bg-white rounded-xl p-6 shadow-sm border-l-4 border-green-500">
                <div class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">Books Borrowed</div>
                <div class="text-4xl font-bold text-charcoal mb-3">03</div>
                <a href="{{ route('user.library') }}" class="text-sm text-green-600 font-medium hover:underline">Browse Library</a>
            </div>

            <!-- Pending Requests -->
            <div class="bg-white rounded-xl p-6 shadow-sm border-l-4 border-amber">
                <div class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">Pending Requests</div>
                <div class="text-4xl font-bold text-amber mb-3">01</div>
                <a href="#" class="text-sm text-amber font-medium hover:underline">View Status</a>
            </div>
        </div>

        <!-- Upcoming Bookings -->
        <div class="bg-white rounded-xl p-6 shadow-sm">
            <div class="flex justify-between items-center mb-6">
                <h2 class="text-xl font-bold text-charcoal">Upcoming Bookings</h2>
                <a href="{{ route('user.bookings') }}" class="text-sm text-blue-600 font-medium hover:underline">CO-WORKING</a>
            </div>

            <div class="space-y-3">
                @foreach([
                    ['table' => 'Table #T-1', 'time' => '(TUE 14:00-18:00 hours)', 'status' => 'APPROVED', 'color' => 'green'],
                    ['table' => 'Table #T-05', 'time' => '(WED 09:00-13:00 hours)', 'status' => 'PENDING', 'color' => 'amber'],
                ] as $booking)
                <div class="flex justify-between items-center p-4 border border-gray-200 rounded-lg hover:border-blue-500 transition">
                    <div>
                        <div class="font-semibold text-charcoal">{{ $booking['table'] }}</div>
                        <div class="text-sm text-gray-500">{{ $booking['time'] }}</div>
                    </div>
                    <span class="inline-flex items-center px-3 py-1 text-xs font-semibold rounded-full
                        {{ $booking['color'] == 'green' ? 'bg-green-100 text-green-700' : '' }}
                        {{ $booking['color'] == 'amber' ? 'bg-amber-100 text-amber-700' : '' }}">
                        {{ $booking['status'] }}
                    </span>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection