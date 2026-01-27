@extends('layouts.admin')

@section('title', 'Admin Dashboard - HMS Platform')

@section('content')
<div class="p-8">
    <div class="max-w-7xl mx-auto">
        <!-- Header -->
        <div class="flex justify-between items-center mb-8">
            <h1 class="text-3xl font-bold text-charcoal">Admin Operations Hub</h1>
            <div class="flex space-x-3">
                <button class="px-4 py-2 border border-gray-300 bg-white rounded-lg text-sm font-medium hover:bg-gray-50 transition">
                    EXPORT LOGS
                </button>
                <button class="px-4 py-2 bg-charcoal text-white rounded-lg text-sm font-medium hover:bg-opacity-90 transition">
                    NEW REPORT
                </button>
            </div>
        </div>

        <!-- Stats Cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <!-- Pending Bookings -->
            <div class="bg-white rounded-xl p-6 shadow-sm border-l-4 border-blue-500">
                <div class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">Pending Bookings</div>
                <div class="text-4xl font-bold text-charcoal mb-3">08</div>
                <a href="{{ route('admin.bookings') }}" class="text-sm text-blue-600 font-medium hover:underline">Review</a>
            </div>

            <!-- Total Tables -->
            <div class="bg-white rounded-xl p-6 shadow-sm border-l-4 border-gray-500">
                <div class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">Total Tables</div>
                <div class="text-4xl font-bold text-charcoal mb-3">18</div>
                <a href="{{ route('admin.tables') }}" class="text-sm text-gray-600 font-medium hover:underline">Manage</a>
            </div>

            <!-- Total Books -->
            <div class="bg-white rounded-xl p-6 shadow-sm border-l-4 border-gray-700">
                <div class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">Total Books</div>
                <div class="text-4xl font-bold text-charcoal mb-3">452</div>
                <a href="{{ route('admin.books') }}" class="text-sm text-gray-600 font-medium hover:underline">Inventory</a>
            </div>
        </div>

        <!-- Chart and Alerts Grid -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Booking Volume Chart -->
            <div class="lg:col-span-2 bg-white rounded-xl p-6 shadow-sm">
                <div class="flex justify-between items-center mb-6">
                    <h2 class="text-xl font-bold text-charcoal">Booking Volume (Last 7 Days)</h2>
                    <div class="flex space-x-2">
                        <span class="w-3 h-3 bg-blue-500 rounded-full"></span>
                        <span class="w-3 h-3 bg-purple-500 rounded-full"></span>
                    </div>
                </div>
                <div class="border-2 border-dashed border-gray-300 rounded-lg h-80 flex items-center justify-center">
                    <p class="text-gray-400 italic">[Multi-series Activity Chart]</p>
                </div>
            </div>

            <!-- Urgent Actions -->
            <div class="bg-white rounded-xl p-6 shadow-sm">
                <h2 class="text-xl font-bold text-charcoal mb-6">Urgent Actions</h2>
                <div class="space-y-4">
                    <!-- Critical Alert -->
                    <div class="bg-red-50 border border-red-200 rounded-lg p-4">
                        <div class="flex justify-between items-start mb-3">
                            <h3 class="font-semibold text-charcoal text-sm">Table Overstay Alert</h3>
                            <span class="text-xs bg-crimson text-white px-2 py-1 rounded font-medium">CRITICAL</span>
                        </div>
                        <p class="text-xs text-gray-600 mb-4">User #104 has exceeded booking time on T-4 by 45 mins.</p>
                        <button class="text-xs text-crimson font-medium hover:underline">Notify User</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection