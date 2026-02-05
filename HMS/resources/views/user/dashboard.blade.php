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
                <div class="bg-white rounded-3xl p-6 shadow-sm border border-gray-100 hover:shadow-xl hover:-translate-y-1 transition-all duration-300 group">
                    <div class="w-12 h-12 bg-jack-grey rounded-2xl flex items-center justify-center text-charcoal mb-4 group-hover:bg-amber transition-colors">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                    </div>
                    <div class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-1">{{ Str::limit($book->author, 20) }}</div>
                    <div class="text-sm font-black text-charcoal leading-tight mb-4 min-h-[2.5rem] line-clamp-2" title="{{ $book->title }}">{{ $book->title }}</div>
                    <a href="{{ route('user.library') }}" class="inline-flex items-center text-[10px] font-black text-charcoal uppercase tracking-widest group-hover:text-amber transition-colors">
                        Reserve Item <span class="ml-2 transition-transform group-hover:translate-x-1">→</span>
                    </a>
                </div>
                @endforeach
            </div>
        <hr class="border-t-2 border-gray-300 my-12 opacity-80">
        </div>

        <!-- Stats Cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-12">
            <!-- Active Bookings -->
            <div class="bg-white rounded-3xl p-8 shadow-sm border border-gray-100 group hover:shadow-xl transition-all duration-300">
                <div class="flex justify-between items-start mb-6">
                    <div class="w-12 h-12 bg-jack-grey rounded-2xl flex items-center justify-center text-charcoal group-hover:bg-amber transition-colors">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9.75 17L9 21h6l-.75-4M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                    </div>
                    <span class="text-[10px] font-black text-gray-400 uppercase tracking-widest">Active Stations</span>
                </div>
                <div class="text-4xl font-black text-charcoal mb-4 tracking-tighter">{{ sprintf('%02d', $activeBookingsCount ?? 0) }}</div>
                <a href="{{ route('user.bookings') }}" class="text-[10px] font-black text-amber uppercase tracking-widest hover:underline italic">Book Table →</a>
            </div>

            <!-- Books Borrowed -->
            <div class="bg-white rounded-3xl p-8 shadow-sm border border-gray-100 group hover:shadow-xl transition-all duration-300">
                <div class="flex justify-between items-start mb-6">
                    <div class="w-12 h-12 bg-jack-grey rounded-2xl flex items-center justify-center text-charcoal group-hover:bg-amber transition-colors">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                    </div>
                    <span class="text-[10px] font-black text-gray-400 uppercase tracking-widest">Digital Assets</span>
                </div>
                <div class="text-4xl font-black text-charcoal mb-4 tracking-tighter">{{ sprintf('%02d', $borrowedBooksCount ?? 0) }}</div>
                <a href="{{ route('user.library') }}" class="text-[10px] font-black text-amber uppercase tracking-widest hover:underline italic">Browse Library →</a>
            </div>

            <!-- Pending Requests -->
            <div class="bg-white rounded-3xl p-8 shadow-sm border border-gray-100 group hover:shadow-xl transition-all duration-300">
                <div class="flex justify-between items-start mb-6">
                    <div class="w-12 h-12 bg-jack-grey rounded-2xl flex items-center justify-center text-charcoal group-hover:bg-amber transition-colors">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <span class="text-[10px] font-black text-gray-400 uppercase tracking-widest">Queue Status</span>
                </div>
                <div class="text-4xl font-black text-charcoal mb-4 tracking-tighter">{{ sprintf('%02d', $pendingRequestsCount ?? 0) }}</div>
                <a href="{{ route('user.requests') }}" class="text-[10px] font-black text-amber uppercase tracking-widest hover:underline italic">View Status →</a>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <!-- Space Schedule -->
            <div class="bg-white rounded-[2.5rem] p-8 shadow-sm border border-gray-100 h-fit">
                <div class="mb-8">
                    <h2 class="text-2xl font-black text-charcoal tracking-tight">Space Schedule</h2>
                    <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Confirmed Hub Reservations</p>
                </div>

                <div class="space-y-4">
                    @forelse($spaceBookings ?? [] as $booking)
                    <div class="p-5 bg-jack-grey/30 rounded-3xl group hover:bg-white hover:shadow-lg transition-all duration-300 border border-transparent hover:border-gray-50">
                        <div class="flex items-center gap-4 mb-4">
                            <div class="w-12 h-12 bg-white rounded-2xl shadow-sm flex items-center justify-center text-charcoal group-hover:bg-amber transition-colors">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                            </div>
                            <div>
                                <div class="text-[9px] font-black text-gray-400 uppercase tracking-widest">Station Allocation</div>
                                <div class="text-sm font-black text-charcoal tracking-tighter">
                                    @if($booking->bookable_type === 'App\\Models\\Seat')
                                        Seat {{ $booking->bookable?->seat_number ?? '?' }} (Hub H{{ $booking->bookable?->table?->table_number ?? '?' }})
                                    @else
                                        Full Hub Cluster H{{ $booking->bookable?->table_number ?? '?' }}
                                    @endif
                                </div>
                            </div>
                        </div>
                        <div class="flex items-center justify-between">
                            <div class="text-[10px] font-black text-gray-500">
                                {{ \Carbon\Carbon::parse($booking->start_time)->format('D, M d | H:i') }} - {{ \Carbon\Carbon::parse($booking->end_time)->format('H:i') }}
                            </div>
                            <span class="px-3 py-1 text-[9px] font-black uppercase rounded-full
                                {{ $booking->status == 'approved' ? 'bg-green-500 text-white' : ($booking->status == 'rejected' ? 'bg-crimson text-white' : 'bg-amber text-charcoal') }}">
                                {{ strtoupper($booking->status) }}
                            </span>
                        </div>
                    </div>
                    @empty
                    <div class="text-center py-12 bg-jack-grey/20 rounded-3xl border-2 border-dashed border-gray-100">
                        <span class="text-[10px] font-bold text-gray-400 uppercase italic tracking-widest">No space reservations</span>
                    </div>
                    @endforelse
                </div>
            </div>

            <!-- Library Assets -->
            <div class="bg-white rounded-[2.5rem] p-8 shadow-sm border border-gray-100 h-fit">
                <div class="mb-8">
                    <h2 class="text-2xl font-black text-charcoal tracking-tight">Asset Schedule</h2>
                    <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Tracked Library Holdings</p>
                </div>

                <div class="space-y-4">
                    @forelse($libraryBookings ?? [] as $booking)
                    <div class="p-5 bg-jack-grey/30 rounded-3xl group hover:bg-white hover:shadow-lg transition-all duration-300 border border-transparent hover:border-gray-50">
                        <div class="flex items-center gap-4 mb-4">
                            <div class="w-12 h-12 bg-white rounded-2xl shadow-sm flex items-center justify-center text-charcoal group-hover:bg-amber transition-colors">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                            </div>
                            <div class="flex-1">
                                <div class="text-[9px] font-black text-gray-400 uppercase tracking-widest">Asset Title</div>
                                <div class="text-sm font-black text-charcoal tracking-tighter line-clamp-1" title="{{ $booking->bookable?->title ?? 'Unknown Asset' }}">
                                    {{ $booking->bookable?->title ?? 'Unknown Asset' }}
                                </div>
                            </div>
                        </div>
                        <div class="flex items-center justify-between">
                            <div class="text-[10px] font-black text-gray-500">
                                {{ \Carbon\Carbon::parse($booking->start_time)->format('M d') }} - {{ \Carbon\Carbon::parse($booking->end_time)->format('M d') }}
                            </div>
                            @php
                                $statusColors = [
                                    'pending' => 'bg-amber text-charcoal',
                                    'approved' => 'bg-green-500 text-white',
                                    'handover_pending' => 'bg-charcoal text-white animate-pulse border border-amber/30',
                                    'out' => 'bg-charcoal text-white',
                                    'rejected' => 'bg-crimson text-white',
                                ];
                            @endphp
                            <span class="px-3 py-1 text-[9px] font-black uppercase rounded-full {{ $statusColors[$booking->status] ?? 'bg-gray-100' }}">
                                {{ str_replace('_', ' ', $booking->status) }}
                            </span>
                        </div>
                    </div>
                    @empty
                    <div class="text-center py-12 bg-jack-grey/20 rounded-3xl border-2 border-dashed border-gray-100">
                        <span class="text-[10px] font-bold text-gray-400 uppercase italic tracking-widest">No active borrowings</span>
                    </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection