@extends('layouts.user')

@section('title', 'Dashboard - HMS Platform')

@section('content')
<div class="p-8">
    <div class="max-w-7xl mx-auto">
        <!-- Header -->
        <div class="flex justify-between items-center mb-8">
            <h1 class="text-3xl font-bold text-charcoal">Welcome back, {{ Auth::user()->name }}</h1>
            <div class="text-right">
                <div class="text-xs text-gray-500 uppercase tracking-wider">Today's Date</div>
                <div class="text-lg font-semibold text-charcoal">{{ date('M d, Y') }}</div>
            </div>
        </div>

        <!-- Curated Recommendations -->
        <div class="mb-12">
            <div class="flex justify-between items-center mb-6">
                <div>
                    <h2 class="text-xl font-black text-charcoal tracking-tight">Curated for You</h2>
                    <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Discovery Engine Recommendations</p>
                </div>
                <a href="{{ route('user.library') }}" class="text-[10px] font-black text-amber uppercase tracking-widest hover:underline italic">Discover More</a>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                @foreach($recommendedBooks as $book)
                <div class="bg-white rounded-3xl p-6 shadow-sm border border-gray-100 hover:shadow-xl hover:-translate-y-2 transition-all duration-500 group">
                    <div class="w-12 h-12 bg-jack-grey rounded-2xl flex items-center justify-center text-xl mb-4 group-hover:bg-amber transition-colors">📚</div>
                    <div class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-1">{{ $book->author }}</div>
                    <div class="text-lg font-black text-charcoal leading-tight mb-4">{{ $book->title }}</div>
                    <a href="{{ route('user.library') }}" class="inline-flex items-center text-[10px] font-black text-charcoal uppercase tracking-widest group-hover:text-amber transition-colors">
                        Reserve Item <span class="ml-2 transition-transform group-hover:translate-x-1">→</span>
                    </a>
                </div>
                @endforeach
            </div>
        </div>

        <!-- Stats Cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <!-- Active Bookings -->
            <div class="bg-white rounded-xl p-6 shadow-sm border-l-4 border-blue-500">
                <div class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">Active Bookings</div>
                <div class="text-4xl font-bold text-charcoal mb-3">{{ $activeBookingsCount ?? '0' }}</div>
                <a href="{{ route('user.bookings') }}" class="text-sm text-blue-600 font-medium hover:underline">Book Table</a>
            </div>

            <!-- Books Borrowed -->
            <div class="bg-white rounded-xl p-6 shadow-sm border-l-4 border-green-500">
                <div class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">Books Borrowed</div>
                <div class="text-4xl font-bold text-charcoal mb-3">{{ $borrowedBooksCount ?? '0' }}</div>
                <a href="{{ route('user.library') }}" class="text-sm text-green-600 font-medium hover:underline">Browse Library</a>
            </div>

            <!-- Pending Requests -->
            <div class="bg-white rounded-xl p-6 shadow-sm border-l-4 border-amber">
                <div class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">Pending Requests</div>
                <div class="text-4xl font-bold text-amber mb-3">{{ $pendingRequestsCount ?? '0' }}</div>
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
                @forelse($upcomingBookings ?? [] as $booking)
                <div class="flex justify-between items-center p-4 border border-gray-200 rounded-lg hover:border-blue-500 transition">
                    <div>
                        <div class="font-semibold text-charcoal">Table #{{ $booking->bookable->table->table_number ?? 'N/A' }}</div>
                        <div class="text-sm text-gray-500">({{ \Carbon\Carbon::parse($booking->start_time)->format('D H:i') }}-{{ \Carbon\Carbon::parse($booking->end_time)->format('H:i') }} hours)</div>
                    </div>
                    <span class="inline-flex items-center px-3 py-1 text-xs font-semibold rounded-full
                        {{ $booking->status == 'approved' ? 'bg-green-100 text-green-700' : 'bg-amber-100 text-amber-700' }}">
                        {{ strtoupper($booking->status) }}
                    </span>
                </div>
                @empty
                <div class="text-gray-500 italic">No upcoming bookings found.</div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection