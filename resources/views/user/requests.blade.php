@extends('layouts.user')

@section('title', 'My Activity – HMS Platform')

@section('content')
@php
    // Partition logic to support the view structure
    $activeStatuses = ['pending', 'approved', 'out', 'handover_pending', 'overdue'];
    $historyStatuses = ['completed', 'returned', 'cancelled', 'rejected'];

    // Function to filter out redundant seat bookings that are part of a table reservation
    $filterRedundantSeats = function ($collection) {
        $tableBookings = $collection->filter(fn($b) => $b->bookable_type === \App\Models\CoworkingTable::class);
        return $collection->filter(function($b) use ($tableBookings) {
            if ($b->bookable_type !== \App\Models\Seat::class) return true;
            
            // If it's a seat, check if there's an active table booking for the same time & table
            $hasParentTable = $tableBookings->contains(function($tbl) use ($b) {
                return $tbl->bookable_id === ($b->bookable->coworking_table_id ?? null) &&
                       $tbl->user_id === $b->user_id &&
                       $tbl->start_time->eq($b->start_time) &&
                       $tbl->end_time->eq($b->end_time);
            });
            return !$hasParentTable;
        });
    };

    // Partition Active vs History
    $activeCollection = $filterRedundantSeats($bookings->filter(fn($b) => in_array($b->status, $activeStatuses)));
    $historyRequests = $filterRedundantSeats($bookings->filter(fn($b) => in_array($b->status, $historyStatuses)));

    // Partition Active into Tables and Books
    $activeRequests = [
        'table_bookings' => $activeCollection->filter(fn($b) => in_array($b->bookable_type, [\App\Models\Seat::class, \App\Models\CoworkingTable::class, 'App\Models\Table'])),
        'book_borrowings' => $activeCollection->filter(fn($b) => $b->bookable_type === \App\Models\Book::class),
    ];
    
    // Calculate Stats
    $stats = [
        'active_count' => $activeCollection->count(),
        'completed_this_month' => $bookings->filter(fn($b) => 
            ($b->status === 'returned' || $b->status === 'completed') && 
            \Carbon\Carbon::parse($b->end_time)->isCurrentMonth()
        )->count(),
        'total_penalties' => 0, // Placeholder
    ];
@endphp

<div class="flex flex-col h-full bg-theme-bg overflow-hidden" 
     x-data="{ 
         activeTab: 'active',
         showCancelModal: false,
         showExtendModal: false,
         selectedRequestId: null,
         cancelUrl: '{{ route('member.bookings.cancel') }}',
         extendUrl: '',
         searchBooks(query) {
            // Search functionality placeholder
         }
     }">
    
    {{-- Main Content Inner Scrollable --}}
    <div class="flex-1 overflow-y-auto p-8 lg:p-10 scrollbar-thin scrollbar-thumb-theme-border scrollbar-track-transparent relative z-10 w-full">
        <div class="max-w-7xl mx-auto">
        
        <!-- Background Overlay -->
        <div class="fixed inset-0 pointer-events-none z-0" 
             style="background-image: url('{{ asset('images/hexagon-pattern.png') }}'); 
                    background-repeat: repeat; 
                    background-size: 750px; 
                    opacity: 0.085;"></div>

        <div class="relative z-10">
            
            {{-- Page Header --}}
            <div class="mb-10">
                <h1 class="font-sans text-4xl font-semibold text-theme-text-primary mb-2" style="letter-spacing: -0.03em; line-height: 1.1">
                    My Activity
                </h1>
                <p class="text-sm font-medium text-theme-text-secondary">
                    Track your bookings and borrowing history
                </p>
            </div>

            <!-- Stats Grid -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-9">
                <!-- Active Requests Card -->
                <div class="bg-theme-surface rounded-2xl p-6 border border-theme-border hover:border-amber shadow-sm hover:shadow-md hover:-translate-y-1 transition-all duration-300 relative overflow-hidden group">
                    <div class="absolute top-0 right-0 p-4 opacity-10 group-hover:opacity-20 transition-opacity">
                        <svg class="w-24 h-24 text-theme-accent" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <div class="relative z-10">
                        <div class="text-theme-text-muted text-xs font-bold uppercase tracking-widest mb-1">Active Requests</div>
                        <div class="text-4xl font-black text-theme-text-primary tracking-tighter">{{ $stats['active_count'] }}</div>
                        <div class="mt-4 flex items-center gap-2 text-xs font-bold text-theme-accent">
                            <span class="w-2 h-2 rounded-full bg-theme-accent animate-pulse"></span>
                            <span>In Progress</span>
                        </div>
                    </div>
                </div>

                <!-- Completed This Month Card -->
                <div class="bg-theme-surface rounded-2xl p-6 border border-theme-border hover:border-amber shadow-sm hover:shadow-md hover:-translate-y-1 transition-all duration-300 relative overflow-hidden group">
                    <div class="absolute top-0 right-0 p-4 opacity-10 group-hover:opacity-20 transition-opacity">
                        <svg class="w-24 h-24 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <div class="relative z-10">
                        <div class="text-theme-text-muted text-xs font-bold uppercase tracking-widest mb-1">Completed (This Month)</div>
                        <div class="text-4xl font-black text-theme-text-primary tracking-tighter">{{ $stats['completed_this_month'] }}</div>
                        <div class="mt-4 text-xs font-bold text-green-500">
                            Success Rate: 100%
                        </div>
                    </div>
                </div>

                <!-- Penalties Card -->
                <div class="bg-theme-surface rounded-2xl p-6 border border-theme-border hover:border-amber shadow-sm hover:shadow-md hover:-translate-y-1 transition-all duration-300 relative overflow-hidden group">
                    <div class="absolute top-0 right-0 p-4 opacity-10 group-hover:opacity-20 transition-opacity">
                        <svg class="w-24 h-24 text-crimson" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                        </svg>
                    </div>
                    <div class="relative z-10">
                        <div class="text-theme-text-muted text-xs font-bold uppercase tracking-widest mb-1">Total Penalties</div>
                        <div class="text-4xl font-black text-theme-text-primary tracking-tighter">{{ $stats['total_penalties'] > 0 ? 'NRP'.number_format($stats['total_penalties'], 2) : 'NRP0.00' }}</div>
                        <div class="mt-4 text-xs font-bold {{ $stats['total_penalties'] > 0 ? 'text-crimson' : 'text-theme-text-muted' }}">
                             {{ $stats['total_penalties'] > 0 ? 'Action Required' : 'All Clear' }}
                        </div>
                    </div>
                </div>
            </div>

            <!-- Navigation Tabs -->
            <div class="mb-9 flex flex-col gap-3">
                <nav class="flex gap-7 px-1" aria-label="Tabs">
                    <button @click="activeTab = 'active'"
                        class="relative pb-3 text-[0.9rem] font-medium transition-all duration-300 ease-in-out inline-flex items-center gap-2 group">
                        <span :class="activeTab === 'active' ? 'text-amber-dark font-semibold' : 'text-theme-text-muted group-hover:text-theme-text-primary'">Active Requests</span>
                        <span :class="activeTab === 'active' ? 'bg-theme-accent text-theme-accent-text' : 'bg-theme-surface border border-theme-border text-theme-text-muted'" 
                              class="ml-1 py-0.5 px-2 rounded-full text-[10px] font-black transition-colors duration-300">
                            {{ $stats['active_count'] }}
                        </span>
                        <div class="absolute bottom-0 left-1/2 -translate-x-1/2 h-0.5 bg-amber-dark transition-all duration-300 ease-in-out"
                             :class="activeTab === 'active' ? 'w-full' : 'w-0'"></div>
                    </button>
                    <button @click="activeTab = 'history'"
                        class="relative pb-3 text-[0.9rem] font-medium transition-all duration-300 ease-in-out inline-flex items-center gap-2 group">
                        <span :class="activeTab === 'history' ? 'text-amber-dark font-semibold' : 'text-theme-text-muted group-hover:text-theme-text-primary'">Request History</span>
                        <span :class="activeTab === 'history' ? 'bg-theme-accent text-theme-accent-text' : 'bg-theme-surface border border-theme-border text-theme-text-muted'"
                              class="ml-1 py-0.5 px-2 rounded-full text-[10px] font-black transition-colors duration-300">
                            {{ count($historyRequests) }}
                        </span>
                        <div class="absolute bottom-0 left-1/2 -translate-x-1/2 h-0.5 bg-amber-dark transition-all duration-300 ease-in-out"
                             :class="activeTab === 'history' ? 'w-full' : 'w-0'"></div>
                    </button>
                </nav>
            </div>

            <!-- Active Requests Tab -->
            <div x-show="activeTab === 'active'" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0" class="space-y-6">
                
                @if($activeRequests['table_bookings']->isEmpty() && $activeRequests['book_borrowings']->isEmpty())
                    <div class="text-center py-20 bg-theme-surface rounded-3xl border border-theme-border flex flex-col items-center justify-center">
                        <div class="bg-theme-bg p-6 rounded-full mb-6">
                            <svg class="w-12 h-12 text-theme-text-muted" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                            </svg>
                        </div>
                        <h3 class="text-xl font-bold text-theme-text-primary mb-2">No Active Requests</h3>
                        <p class="text-theme-text-muted max-w-sm mx-auto">You don't have any ongoing bookings or borrowings at the moment.</p>
                        <div class="mt-8 flex gap-4">
                            <a href="{{ route('user.bookings') }}" class="inline-flex items-center justify-center px-6 py-2.5 bg-accent-gradient text-white rounded-lg text-sm font-semibold shadow-btn-primary hover:shadow-btn-primary-hover hover:-translate-y-0.5 transition-all duration-200 disabled:bg-theme-text-muted/20 disabled:cursor-not-allowed disabled:shadow-none active:scale-95">Book a Desk</a>
                            <a href="{{ route('user.library') }}" class="px-6 py-3 bg-theme-surface border border-theme-border text-theme-text-primary font-bold rounded-xl hover:bg-theme-accent-subtle transition-colors">Browse Library</a>
                        </div>
                    </div>
                @else

                    <!-- Table Bookings Section -->
                    @if(!$activeRequests['table_bookings']->isEmpty())
                        <h2 class="text-lg font-bold uppercase tracking-widest text-theme-text-muted flex items-center gap-3">
                            <span class="w-8 h-px bg-theme-border"></span>
                            Desk Reservations
                        </h2>
                        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                            @foreach($activeRequests['table_bookings'] as $booking)
                                @php
                                    // Resolve name
                                    $name = 'Unknown';
                                    $detail = 'Seat ?';
                                    if ($booking->bookable_type === 'App\Models\Seat') {
                                        $name = 'Cluster ' . ($booking->bookable->table->table_number ?? '?');
                                        $detail = 'Seat ' . ($booking->bookable->seat_number ?? '?');
                                    } elseif ($booking->bookable_type === 'App\Models\CoworkingTable') {
                                        $name = 'Full Cluster ' . ($booking->bookable->table_number ?? '?');
                                        $detail = 'Entire Table';
                                    }
                                @endphp
                                <div class="bg-theme-surface rounded-2xl p-6 border border-theme-border hover:border-amber shadow-sm hover:shadow-md hover:-translate-y-1 transition-all duration-300 relative overflow-hidden group">
                                    <div class="absolute top-0 left-0 w-1 h-full bg-theme-accent"></div>
                                    
                                    <div class="flex-1 pl-2">
                                        <div class="flex flex-wrap items-center gap-3 mb-2">
                                            @php
                                                $statusColor = match($booking->status) {
                                                    'approved' => 'bg-[rgba(34,197,94,0.08)] text-[#22c55e]', // Green
                                                    'pending' => 'bg-[rgba(255,193,7,0.08)] text-[#F59E0B]', // Amber
                                                    default => 'bg-[rgba(59,130,246,0.08)] text-[#3B82F6]' // Blue
                                                };
                                            @endphp
                                            <span class="px-3 py-1 {{ $statusColor }} text-[10px] font-black uppercase rounded-full tracking-widest flex items-center gap-2">
                                                @if($booking->status === 'approved')
                                                    <span class="w-1.5 h-1.5 rounded-full bg-current animate-pulse"></span>
                                                @elseif($booking->status === 'pending')
                                                    <span class="w-1.5 h-1.5 rounded-full bg-current"></span>
                                                @endif
                                                {{ $booking->status }}
                                            </span>
                                            <span class="text-[10px] font-black text-theme-text-muted uppercase tracking-widest">
                                                ID: TB-{{ $booking->id }}
                                            </span>
                                        </div>
                                        <h3 class="text-xl font-bold text-theme-text-primary mb-2">{{ $name }}</h3>
                                        <div class="flex items-center gap-2 text-theme-text-muted text-sm font-medium mb-4">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                                            {{ $detail }}
                                        </div>
                                        
                                        <div class="grid grid-cols-2 gap-4 mt-4">
                                            <div class="bg-theme-bg p-3 rounded-lg border border-theme-border">
                                                <div class="text-[10px] uppercase font-black text-theme-text-muted mb-1">Date</div>
                                                <div class="font-bold text-theme-text-primary">{{ \Carbon\Carbon::parse($booking->start_time)->format('M d, Y') }}</div>
                                            </div>
                                            <div class="bg-theme-bg p-3 rounded-lg border border-theme-border">
                                                <div class="text-[10px] uppercase font-black text-theme-text-muted mb-1">Time</div>
                                                <div class="font-bold text-theme-text-primary">
                                                    {{ \Carbon\Carbon::parse($booking->start_time)->format('H:i') }} - {{ \Carbon\Carbon::parse($booking->end_time)->format('H:i') }}
                                                </div>
                                            </div>
                                        </div>

                                        @if(in_array($booking->status, ['pending', 'approved']))
                                        <div class="mt-6">
                                            <button @click="
                                                selectedRequestId = '{{ $booking->id }}';
                                                {{-- Using static route since we pass ID in body --}}
                                                // cancelUrl = '{{ route('member.bookings.cancel') }}';
                                                showCancelModal = true;" 
                                                class="w-full py-3 px-4 bg-crimson/10 text-crimson font-bold rounded-xl hover:bg-crimson/20 transition-all duration-200 hover:scale-[1.02] flex items-center justify-center gap-2 text-sm uppercase tracking-wider">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                                                Cancel Request
                                            </button>
                                        </div>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif

                    <!-- Book Borrowings Section -->
                    @if(!$activeRequests['book_borrowings']->isEmpty())
                        <h2 class="text-lg font-bold uppercase tracking-widest text-theme-text-muted flex items-center gap-3 mt-8">
                            <span class="w-8 h-px bg-theme-border"></span>
                            Library Books
                        </h2>
                        <div class="grid grid-cols-1 gap-6">
                            @foreach($activeRequests['book_borrowings'] as $borrowing)
                                <div class="bg-theme-surface rounded-2xl p-6 border border-theme-border hover:border-amber shadow-sm hover:shadow-md hover:-translate-y-1 transition-all duration-300 relative overflow-hidden group">
                                    <div class="absolute top-0 left-0 w-1 h-full {{ $borrowing->status === 'overdue' ? 'bg-crimson' : 'bg-green-500' }}"></div>
                                    
                                    <div class="flex-1 pl-2">
                                        <div class="flex flex-wrap items-center gap-3 mb-2">
                                            @php
                                                $bookStatusColor = match($borrowing->status) {
                                                    'approved' => 'bg-[rgba(34,197,94,0.08)] text-[#22c55e]', // Green
                                                    'overdue' => 'bg-[rgba(220,20,60,0.08)] text-[#DC143C]', // Crimson
                                                    default => 'bg-[rgba(59,130,246,0.08)] text-[#3B82F6]' // Blue
                                                };
                                            @endphp
                                            <span class="px-3 py-1 {{ $bookStatusColor }} text-[10px] font-black uppercase rounded-full tracking-widest flex items-center gap-2">
                                                @if($borrowing->status === 'approved')
                                                    <span class="w-1.5 h-1.5 rounded-full bg-current animate-pulse"></span>
                                                @elseif($borrowing->status === 'overdue')
                                                    <span class="w-1.5 h-1.5 rounded-full bg-current"></span>
                                                @endif
                                                {{ $borrowing->status }}
                                            </span>
                                            <span class="text-[10px] font-black text-theme-text-muted uppercase tracking-widest">
                                                ID: BB-{{ $borrowing->id }}
                                            </span>
                                        </div>
                                        <h3 class="text-xl font-bold text-theme-text-primary mb-1">{{ $borrowing->bookable->title }}</h3>
                                        <div class="text-theme-text-muted font-medium text-sm mb-4">by {{ $borrowing->bookable->author }}</div>
                                        
                                        <div class="grid grid-cols-2 md:grid-cols-3 gap-4 mt-6">
                                            <div class="bg-theme-bg p-3 rounded-lg border border-theme-border">
                                                <div class="text-[10px] uppercase font-black text-theme-text-muted mb-1">Borrowed On</div>
                                                <div class="font-bold text-theme-text-primary">{{ \Carbon\Carbon::parse($borrowing->start_time)->format('M d, Y') }}</div>
                                            </div>
                                            <div class="bg-theme-bg p-3 rounded-lg border border-theme-border">
                                                <div class="text-[10px] uppercase font-black text-theme-text-muted mb-1">Due Date</div>
                                                <div class="font-bold {{ $borrowing->status === 'overdue' ? 'text-crimson' : 'text-theme-text-primary' }}">
                                                    {{ \Carbon\Carbon::parse($borrowing->end_time)->format('M d, Y') }}
                                                </div>
                                            </div>
                                            @if($borrowing->status === 'out' || $borrowing->status === 'approved')
                                            <button @click="
                                                selectedRequestId = '{{ $borrowing->id }}';
                                                extendUrl = '{{ route('user.books.extend', $borrowing->id) }}';
                                                showExtendModal = true;" 
                                                class="col-span-2 md:col-span-1 px-6 py-2.5 bg-accent-gradient text-white rounded-lg text-sm font-semibold shadow-btn-primary hover:shadow-btn-primary-hover hover:-translate-y-0.5 transition-all duration-200 disabled:bg-theme-text-muted/20 disabled:cursor-not-allowed disabled:shadow-none active:scale-95 flex items-center justify-center gap-2">
                                                Extend
                                            </button>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif

                @endif
            </div>

            <!-- Request History Tab -->
            <div x-show="activeTab === 'history'" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0">
                 <div class="bg-theme-surface rounded-3xl border border-theme-border overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="w-full text-left">
                            <thead class="bg-theme-bg border-b border-theme-border">
                                <tr>
                                    <th class="p-6 text-[10px] font-black uppercase tracking-widest text-theme-text-muted">ID / Resource</th>
                                    <th class="p-6 text-[10px] font-black uppercase tracking-widest text-theme-text-muted">Type</th>
                                    <th class="p-6 text-[10px] font-black uppercase tracking-widest text-theme-text-muted">Date</th>
                                    <th class="p-6 text-[10px] font-black uppercase tracking-widest text-theme-text-muted">Status</th>
                                    <th class="p-6 text-[10px] font-black uppercase tracking-widest text-theme-text-muted text-right">Details</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-theme-border">
                                @forelse($historyRequests as $request)
                                    @php
                                        // Resolve name
                                        $itemName = 'Unknown';
                                        $itemId = 'REQ-' . $request->id;
                                        if ($request->bookable_type === 'App\Models\Seat') {
                                           $itemName = 'Cluster ' . ($request->bookable->table->table_number ?? '?') . ' / Seat ' . ($request->bookable->seat_number ?? '?');
                                        } elseif ($request->bookable_type === 'App\Models\CoworkingTable') {
                                            $itemName = 'Full Cluster ' . ($request->bookable->table_number ?? '?');
                                        } elseif ($request->bookable_type === 'App\Models\Book') {
                                            $itemName = $request->bookable->title ?? 'Book';
                                        }
                                    @endphp
                                    <tr class="hover:bg-[rgba(255,249,230,0.3)] transition-colors">
                                        <td class="p-6">
                                            <div class="font-bold text-theme-text-primary">{{ $itemName }}</div>
                                            <div class="text-xs text-theme-text-muted font-mono mt-1">{{ $itemId }}</div>
                                        </td>
                                        <td class="p-6">
                                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md text-[10px] bg-theme-bg border border-theme-border font-bold uppercase tracking-wider text-theme-text-muted">
                                                @if(str_contains($request->bookable_type, 'Seat') || str_contains($request->bookable_type, 'Table'))
                                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                                                    Workspace
                                                @else
                                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3.063 6.253M12 6.253c1.168-.777 2.754-1.253 4.5-1.253s3.332.476 4.437 1.253v13c-1.105-.777-2.731-1.253-4.437-1.253C14.246 19 12.66 19.477 12 20.253M12 20.253C10.832 19.477 9.246 19 7.5 19 5.865 19 4.385 19.344 3.063 20.253"></path></svg>
                                                    Book
                                                @endif
                                            </span>
                                        </td>
                                        <td class="p-6">
                                            <div class="font-medium text-theme-text-primary text-sm">{{ \Carbon\Carbon::parse($request->start_time)->format('M d, Y') }}</div>
                                        </td>
                                        <td class="p-6">
                                            @php
                                                $statusClasses = match($request->status) {
                                                    'completed' => 'bg-[rgba(59,130,246,0.08)] text-[#3B82F6]', // Blue
                                                    'returned' => 'bg-[rgba(59,130,246,0.08)] text-[#3B82F6]', // Blue
                                                    'cancelled' => 'bg-theme-accent-subtle/20 text-theme-text-muted', // Muted
                                                    'rejected' => 'bg-[rgba(220,20,60,0.08)] text-[#DC143C]', // Crimson
                                                    'overdue' => 'bg-[rgba(220,20,60,0.08)] text-[#DC143C]', // Crimson
                                                    default => 'bg-theme-accent-subtle text-theme-text-primary'
                                                };
                                            @endphp
                                            <span class="px-2.5 py-1 rounded-full text-[10px] font-black uppercase tracking-widest {{ $statusClasses }} flex w-fit items-center gap-2">
                                                <span class="w-1.5 h-1.5 rounded-full bg-current"></span>
                                                {{ $request->status }}
                                            </span>
                                        </td>
                                        <td class="p-6 text-right">
                                            @if(isset($request->penalty) && $request->penalty > 0)
                                                <span class="text-[#DC143C] font-bold text-xs">Penalty: ${{ number_format($request->penalty, 2) }}</span>
                                            @else
                                                <span class="text-theme-text-muted text-xs mx-auto block w-3 h-px bg-current opacity-50"></span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="p-12 text-center text-theme-text-muted italic">No request history found.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <template x-teleport="body">
        <!-- Cancel Confirmation Modal -->
        <div x-show="showCancelModal" style="display: none;" class="fixed inset-0 z-9999 flex items-center justify-center p-4 bg-charcoal/40 backdrop-blur-md"
             x-cloak
             @click.self="showCancelModal = false"
             x-transition:enter="transition ease-out duration-300" 
             x-transition:enter-start="opacity-0 scale-90 translate-y-4" 
             x-transition:enter-end="opacity-100 scale-100 translate-y-0"
             x-transition:leave="transition ease-in duration-200" 
             x-transition:leave-start="opacity-100 scale-100 translate-y-0" 
             x-transition:leave-end="opacity-0 scale-90 translate-y-4">
            <div class="bg-theme-surface border border-theme-border rounded-3xl w-full max-w-sm overflow-hidden shadow-2xl transform transition-all font-sans">
                <div class="p-8">
                    <h3 class="font-sans text-2xl font-semibold text-theme-text-primary tracking-tight mb-4">Confirm Cancellation</h3>
                    <div class="border-b border-dashed border-theme-border/40 mb-6"></div>

                    <p class="text-[0.875rem] px-1 text-theme-text-muted mb-8 leading-relaxed">Are you sure you want to cancel this request? This action cannot be undone.</p>
                    
                    <div class="flex gap-3">
                        <button @click="showCancelModal = false" class="flex-1 py-3 bg-white border border-theme-border rounded-xl font-medium text-[0.88rem] text-theme-text-muted hover:text-theme-text-primary transition-colors">Go Back</button>
                        <form :action="cancelUrl" method="POST" class="flex-1">
                            @csrf
                            <input type="hidden" name="booking_id" :value="selectedRequestId">
                            <button type="submit" class="w-full py-3 bg-crimson text-white rounded-xl font-medium text-[0.88rem] hover:bg-red-700 transition-colors border-none">Yes, Cancel</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </template>

    <template x-teleport="body">
        <!-- Extend Confirmation Modal -->
        <div x-show="showExtendModal" style="display: none;" class="fixed inset-0 z-9999 flex items-center justify-center p-4 bg-charcoal/40 backdrop-blur-md"
             x-cloak
             @click.self="showExtendModal = false"
             x-transition:enter="transition ease-out duration-300" 
             x-transition:enter-start="opacity-0 scale-90 translate-y-4" 
             x-transition:enter-end="opacity-100 scale-100 translate-y-0"
             x-transition:leave="transition ease-in duration-200" 
             x-transition:leave-start="opacity-100 scale-100 translate-y-0" 
             x-transition:leave-end="opacity-0 scale-90 translate-y-4">
            <div class="bg-theme-surface border border-theme-border rounded-3xl w-full max-w-sm overflow-hidden shadow-2xl transform transition-all font-sans">
                <div class="p-8">
                    <h3 class="font-sans text-2xl font-semibold text-theme-text-primary tracking-tight mb-4">Request Extension</h3>
                    <div class="border-b border-dashed border-theme-border/40 mb-6"></div>

                    <p class="text-[0.875rem] px-1 text-theme-text-muted mb-8 leading-relaxed">This will extend your due date by 3 days. Note that extensions are subject to availability and policy limits.</p>
                    
                    <div class="flex gap-3">
                        <button @click="showExtendModal = false" class="flex-1 py-3 bg-white border border-theme-border rounded-xl font-medium text-[0.88rem] text-theme-text-muted hover:text-theme-text-primary transition-colors">Cancel</button>
                        <form :action="extendUrl" method="POST" class="flex-1">
                            @csrf
                            <button type="submit" class="w-full py-3 bg-accent-gradient text-white rounded-xl font-medium text-[0.88rem] hover:bg-theme-accent-hover transition-colors border-none">Confirm Extension</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </template>
</div>
@endsection
