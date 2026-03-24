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
    <div class="flex-1 overflow-y-auto px-8 py-8 lg:px-10 lg:py-10 scrollbar-thin scrollbar-thumb-theme-border scrollbar-track-transparent relative z-10 w-full">
        <div class="w-full">
        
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
                <p class="text-sm font-medium text-theme-text-muted">
                    Track your bookings and borrowing history
                </p>
            </div>

            <!-- Stats Grid -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                <!-- Active Requests Card -->
                <div class="bg-theme-surface rounded-2xl p-5 border border-theme-border hover:border-amber shadow-sm hover:shadow-md hover:-translate-y-1 transition-all duration-300 group relative overflow-hidden flex flex-col">
                    <div class="absolute right-0 top-0 w-24 h-24 bg-theme-bg rounded-full blur-2xl -mr-8 -mt-8 pointer-events-none"></div>
                    <div class="flex justify-between items-start mb-4">
                        <div class="w-10 h-10 bg-theme-bg rounded-xl flex items-center justify-center text-theme-text-muted group-hover:bg-amber group-hover:text-white transition-colors">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <span class="text-2xl font-bold text-theme-text-primary group-hover:text-amber transition-colors">{{ sprintf('%02d', $stats['active_count']) }}</span>
                    </div>
                    <h3 class="text-xs font-semibold text-theme-text-muted uppercase tracking-wider">Active Requests</h3>
                </div>

                <!-- Completed This Month Card -->
                <div class="bg-theme-surface rounded-2xl p-5 border border-theme-border hover:border-amber shadow-sm hover:shadow-md hover:-translate-y-1 transition-all duration-300 group relative overflow-hidden flex flex-col">
                    <div class="absolute right-0 top-0 w-24 h-24 bg-theme-bg rounded-full blur-2xl -mr-8 -mt-8 pointer-events-none"></div>
                    <div class="flex justify-between items-start mb-4">
                        <div class="w-10 h-10 bg-theme-bg rounded-xl flex items-center justify-center text-theme-text-muted group-hover:bg-amber group-hover:text-white transition-colors">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <span class="text-2xl font-bold text-theme-text-primary group-hover:text-amber transition-colors">{{ sprintf('%02d', $stats['completed_this_month']) }}</span>
                    </div>
                    <h3 class="text-xs font-semibold text-theme-text-muted uppercase tracking-wider">Completed (This Month)</h3>
                </div>

                <!-- Penalties Card -->
                <div class="bg-theme-surface rounded-2xl p-5 border border-theme-border hover:border-amber shadow-sm hover:shadow-md hover:-translate-y-1 transition-all duration-300 group relative overflow-hidden flex flex-col">
                    <div class="absolute right-0 top-0 w-24 h-24 bg-theme-bg rounded-full blur-2xl -mr-8 -mt-8 pointer-events-none"></div>
                    <div class="flex justify-between items-start mb-4">
                        <div class="w-10 h-10 bg-theme-bg rounded-xl flex items-center justify-center text-theme-text-muted group-hover:bg-amber group-hover:text-white transition-colors">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 10h18M7 15h1m4 0h1m-7 4h12a2 2 0 002-2V5a2 2 0 00-2-2H6a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                            </svg>
                        </div>
                        <span class="text-xl font-bold text-theme-text-primary group-hover:text-amber transition-colors">
                            {{ $stats['total_penalties'] > 0 ? 'Rs '.number_format($stats['total_penalties']) : 'Rs 0' }}
                        </span>
                    </div>
                    <h3 class="text-xs font-semibold text-theme-text-muted uppercase tracking-wider">Total Penalties</h3>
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
            </div>            <!-- Active Requests Tab -->
            <div x-show="activeTab === 'active'" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0" class="space-y-10">
                
                @if($activeCollection->isEmpty())
                    <div class="text-center py-20 bg-theme-surface rounded-3xl border border-theme-border flex flex-col items-center justify-center">
                        <div class="bg-theme-bg p-6 rounded-full mb-6">
                            <svg class="w-12 h-12 text-theme-text-muted" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                            </svg>
                        </div>
                        <h3 class="text-xl font-bold text-theme-text-primary mb-2">No Active Requests</h3>
                        <p class="text-theme-text-muted max-w-sm mx-auto">You don't have any ongoing bookings or borrowings at the moment.</p>
                        <div class="mt-8 flex gap-4">
                            <a href="{{ route('user.bookings') }}" class="inline-flex items-center justify-center px-6 py-2.5 bg-accent-gradient text-white rounded-lg text-sm font-semibold shadow-btn-primary hover:shadow-btn-primary-hover hover:-translate-y-0.5 transition-all duration-200 active:scale-95">Book a Desk</a>
                            <a href="{{ route('user.library') }}" class="px-6 py-3 bg-theme-surface border border-theme-border text-theme-text-primary font-bold rounded-xl hover:bg-theme-accent-subtle transition-colors shadow-sm">Browse Library</a>
                        </div>
                    </div>
                @else
                    
                    {{-- Desk Reservations Section --}}
                    @if(!$activeRequests['table_bookings']->isEmpty())
                        <div class="space-y-4">
                            <h2 class="text-sm font-bold uppercase tracking-widest text-theme-text-muted flex items-center gap-3 ml-2">
                                Desk Reservations
                            </h2>
                            <div class="bg-theme-surface rounded-3xl border border-theme-border overflow-hidden shadow-sm">
                                <div class="hidden md:block overflow-x-auto">
                                    <table class="w-full text-left">
                                        <thead class="bg-theme-accent-subtle/30 border-b border-theme-border">
                                            <tr>
                                                <th class="px-8 py-5 text-[10px] font-semibold uppercase tracking-widest text-theme-text-muted w-[35%]">Reservation Details</th>
                                                <th class="px-8 py-5 text-center text-[10px] font-semibold uppercase tracking-widest text-theme-text-muted w-[30%]">Schedule</th>
                                                <th class="px-8 py-5 text-center text-[10px] font-semibold uppercase tracking-widest text-theme-text-muted w-[15%]">Status</th>
                                                <th class="px-8 py-5 text-right text-[10px] font-semibold uppercase tracking-widest text-theme-text-muted w-[20%]">Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody class="divide-y divide-theme-border">
                                            @foreach($activeRequests['table_bookings'] as $booking)
                                                @php
                                                    $name = 'Unknown';
                                                    if ($booking->bookable_type === 'App\Models\Seat') {
                                                        $name = 'Table ' . ($booking->bookable->table->table_number ?? '?') . ' / Seat ' . ($booking->bookable->seat_number ?? '?');
                                                    } elseif ($booking->bookable_type === 'App\Models\CoworkingTable') {
                                                        $name = 'Full Table ' . ($booking->bookable->table_number ?? '?');
                                                    }
                                                @endphp
                                                <tr data-booking-id="{{ $booking->id }}" class="hover:bg-theme-accent-subtle/20 transition-colors group">
                                                    <td class="px-8 py-6">
                                                        <div class="flex items-center gap-4">
                                                            <div class="w-11 h-16 bg-theme-bg/50 rounded-xl flex items-center justify-center text-theme-accent-text border border-theme-border group-hover:bg-theme-surface group-hover:shadow-sm transition-all">
                                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                                                            </div>
                                                            <div>
                                                                <div class="font-semibold text-theme-text-secondary group-hover:text-amber-dark transition-colors">{{ $name }}</div>
                                                                <div class="text-[10px] font-semibold text-theme-text-muted uppercase tracking-widest mt-0.5 opacity-70">TB-{{ $booking->id }}</div>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td class="px-8 py-6 text-center">
                                                        <div class="text-[0.8125rem] font-semibold text-theme-text-secondary">{{ \Carbon\Carbon::parse($booking->start_time)->format('M d, H:i') }}</div>
                                                        <div class="text-[10px] font-bold text-theme-text-muted uppercase tracking-widest mt-1 opacity-60">
                                                            End: {{ \Carbon\Carbon::parse($booking->end_time)->format('H:i') }}
                                                        </div>
                                                    </td>
                                                    <td class="px-8 py-6">
                                                        @php
                                                            $statusClasses = match($booking->status) {
                                                                'pending' => 'bg-amber/10 text-amber border border-amber/20 shadow-sm',
                                                                'approved' => 'bg-green-500/10 text-green-600 border border-green-200 shadow-md',
                                                                default => 'bg-theme-bg text-theme-text-muted border-theme-border'
                                                            };
                                                        @endphp
                                                        <span class="px-2.5 py-1 rounded-lg text-[10px] font-bold uppercase tracking-widest border {{ $statusClasses }} flex mx-auto w-fit items-center justify-center text-center gap-2 transition-all">
                                                            {{ str_replace('_', ' ', $booking->status) }}
                                                        </span>
                                                    </td>
                                                    <td class="px-8 py-6 text-right">
                                                        <div class="flex justify-end gap-2">
                                                            @if($booking->status === 'pending')
                                                                <button @click="selectedRequestId = '{{ $booking->id }}'; showCancelModal = true;" 
                                                                        title="Cancel Reservation"
                                                                        class="p-2.5 bg-crimson/10 text-crimson border border-crimson/20 rounded-xl hover:bg-crimson hover:text-white hover:shadow-lg hover:shadow-crimson/20 hover:-translate-y-0.5 transition-all duration-300 shadow-sm active:scale-95 group/btn">
                                                                    <svg class="w-4 h-4 transition-transform group-hover/btn:scale-110" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                                                                </button>
                                                            @endif
                                                        </div>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                            {{-- Mobile card list for Desk Reservations --}}
                            <div class="md:hidden divide-y divide-theme-border mt-4 bg-theme-surface rounded-3xl border border-theme-border overflow-hidden">
                                @foreach($activeRequests['table_bookings'] as $booking)
                                @php
                                    $name = 'Unknown';
                                    if ($booking->bookable_type === 'App\Models\Seat') {
                                        $name = 'Table ' . ($booking->bookable->table->table_number ?? '?') . ' / Seat ' . ($booking->bookable->seat_number ?? '?');
                                    } elseif ($booking->bookable_type === 'App\Models\CoworkingTable') {
                                        $name = 'Full Table ' . ($booking->bookable->table_number ?? '?');
                                    }
                                    $statusClasses = match($booking->status) {
                                        'pending' => 'bg-amber/10 text-amber border border-amber/20',
                                        'approved' => 'bg-green-500/10 text-green-600 border border-green-200',
                                        default => 'bg-theme-bg text-theme-text-muted border-theme-border'
                                    };
                                @endphp
                                <div data-booking-id="{{ $booking->id }}" class="p-5 space-y-3 hover:bg-theme-accent-subtle/20 transition-colors">
                                    <div class="flex items-start justify-between gap-3">
                                        <div>
                                            <div class="font-semibold text-theme-text-secondary text-sm">{{ $name }}</div>
                                            <div class="text-[10px] font-semibold text-theme-text-muted uppercase tracking-widest mt-0.5">TB-{{ $booking->id }}</div>
                                        </div>
                                        <span class="px-2.5 py-1 rounded-lg text-[10px] font-bold uppercase tracking-widest {{ $statusClasses }} shrink-0">
                                            {{ str_replace('_', ' ', $booking->status) }}
                                        </span>
                                    </div>
                                    <div class="text-xs font-semibold text-theme-text-muted">
                                        {{ \Carbon\Carbon::parse($booking->start_time)->format('M d, H:i') }} — {{ \Carbon\Carbon::parse($booking->end_time)->format('H:i') }}
                                    </div>
                                    @if($booking->status === 'pending')
                                    <button @click="selectedRequestId = '{{ $booking->id }}'; showCancelModal = true;"
                                            class="w-full py-3 mt-2 bg-crimson/10 text-crimson border border-crimson/20 rounded-xl text-xs font-bold uppercase tracking-widest hover:bg-crimson hover:text-white transition-all duration-300 active:scale-95">
                                        Cancel Reservation
                                    </button>
                                    @endif
                                </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    {{-- Library Books Section --}}
                    @if(!$activeRequests['book_borrowings']->isEmpty())
                        <div class="space-y-4">
                            <h2 class="text-sm font-bold uppercase tracking-widest text-theme-text-muted flex items-center gap-3 ml-2">
                                Library Books
                            </h2>
                            <div class="bg-theme-surface rounded-3xl border border-theme-border overflow-hidden shadow-sm">
                                <div class="hidden md:block overflow-x-auto">
                                    <table class="w-full text-left">
                                        <thead class="bg-theme-accent-subtle/30 border-b border-theme-border">
                                            <tr>
                                                <th class="px-8 py-5 text-[10px] font-semibold uppercase tracking-widest text-theme-text-muted w-[35%]">Book Details</th>
                                                <th class="px-8 py-5 text-center text-[10px] font-semibold uppercase tracking-widest text-theme-text-muted w-[30%]">Schedule</th>
                                                <th class="px-8 py-5 text-center text-[10px] font-semibold uppercase tracking-widest text-theme-text-muted w-[15%]">Status</th>
                                                <th class="px-8 py-5 text-right text-[10px] font-semibold uppercase tracking-widest text-theme-text-muted w-[20%]">Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody class="divide-y divide-theme-border">
                                            @foreach($activeRequests['book_borrowings'] as $borrowing)
                                                <tr class="hover:bg-theme-accent-subtle/20 transition-colors group">
                                                    <td class="px-8 py-6">
                                                        <div class="flex items-center gap-4">
                                                            @if($borrowing->bookable?->cover_image_url)
                                                                <img src="{{ $borrowing->bookable->cover_image_url }}" class="w-11 h-16 object-cover rounded-lg shadow-sm border border-theme-border group-hover:shadow-md transition-shadow" alt="">
                                                            @else
                                                                <div class="w-11 h-16 bg-theme-bg/50 rounded-xl flex items-center justify-center text-theme-accent-text border border-theme-border group-hover:bg-theme-surface transition-colors">
                                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3.063 6.253M12 6.253c1.168-.777 2.754-1.253 4.5-1.253s3.332.476 4.437 1.253v13c-1.105-.777-2.731-1.253-4.437-1.253C14.246 19 12.66 19.477 12 20.253M12 20.253C10.832 19.477 9.246 19 7.5 19 5.865 19 4.385 19.344 3.063 20.253"></path></svg>
                                                                </div>
                                                            @endif
                                                            <div>
                                                                <div class="font-semibold text-theme-text-secondary group-hover:text-amber-dark transition-colors leading-tight">{{ $borrowing->bookable->title ?? 'Untitled' }}</div>
                                                                <div class="text-[10px] font-semibold text-theme-text-muted uppercase tracking-widest mt-0.5 opacity-70">BB-{{ $borrowing->id }}</div>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td class="px-8 py-6 text-center">
                                                        <div class="text-[0.8125rem] font-semibold text-theme-text-secondary">{{ \Carbon\Carbon::parse($borrowing->start_time)->format('M d, Y') }}</div>
                                                        <div class="text-[10px] font-bold text-theme-text-muted uppercase tracking-widest mt-1 opacity-60">
                                                            Due: {{ \Carbon\Carbon::parse($borrowing->end_time)->format('M d') }}
                                                        </div>
                                                    </td>
                                                    <td class="px-8 py-6">
                                                        @php
                                                            $bookStatusClasses = match($borrowing->status) {
                                                                'approved' => 'bg-green-500/10 text-green-600 border border-green-200 shadow-md',
                                                                'out' => 'bg-charcoal text-white shadow-lg',
                                                                'overdue' => 'bg-rose-50 text-rose-700 border-rose-200/50',
                                                                'handover_pending' => 'bg-theme-accent-bg/10 text-theme-accent-text border border-theme-accent-text shadow-sm',
                                                                default => 'bg-theme-bg text-theme-text-muted border-theme-border'
                                                            };
                                                        @endphp
                                                        <span class="px-2.5 py-1 rounded-lg text-[10px] font-bold uppercase tracking-widest border {{ $bookStatusClasses }} flex mx-auto w-fit items-center justify-center text-center gap-2 transition-all">
                                                            {{ str_replace('_', ' ', $borrowing->status) }}
                                                        </span>
                                                    </td>
                                                    <td class="px-8 py-6 text-right">
                                                        <div class="flex justify-end gap-2">
                                                            @if(in_array($borrowing->status, ['out', 'approved']))
                                                                <button @click="selectedRequestId = '{{ $borrowing->id }}'; extendUrl = '{{ route('user.books.extend', $borrowing->id) }}'; showExtendModal = true;" 
                                                                        title="Extend Due Date"
                                                                        class="p-2.5 bg-amber/10 text-amber border border-amber/20 rounded-xl hover:bg-amber hover:text-charcoal hover:shadow-lg hover:shadow-amber/20 hover:-translate-y-0.5 transition-all duration-300 shadow-sm active:scale-95 group/btn">
                                                                    <svg class="w-4 h-4 transition-transform group-hover/btn:scale-110" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                                                </button>
                                                                @if($borrowing->extension_status === 'rejected')
                                                                    <div class="px-3 py-1.5 bg-red-50 text-red-600 border border-red-200 rounded-lg text-xs font-bold uppercase tracking-widest text-center cursor-not-allowed" title="Extension was rejected">Ext. Rejected</div>
                                                                @elseif($borrowing->extension_status === 'approved')
                                                                    <div class="px-3 py-1.5 bg-green-50 text-green-600 border border-green-200 rounded-lg text-xs font-bold uppercase tracking-widest text-center">Extended</div>
                                                                @elseif($borrowing->extension_status === 'pending')
                                                                    <div class="px-3 py-1.5 bg-theme-bg text-theme-text-muted border border-theme-border rounded-lg text-xs font-bold uppercase tracking-widest text-center opacity-75">Pending Ext.</div>
                                                                @elseif(!$borrowing->extension_requested)
                                                                    <button @click="selectedRequestId = '{{ $borrowing->id }}'; extendUrl = '{{ route('user.books.extend', $borrowing->id) }}'; showExtendModal = true;" 
                                                                            title="Extend Due Date"
                                                                            class="p-2.5 bg-theme-accent-subtle text-theme-accent-text border border-theme-border rounded-xl hover:bg-theme-accent hover:text-white hover:shadow-lg hover:shadow-theme-accent/20 hover:-translate-y-0.5 transition-all duration-300 active:scale-95 group/btn">
                                                                        <svg class="w-4 h-4 transition-transform group-hover/btn:scale-110" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                                                    </button>
                                                                @else
                                                                    <button @click="alert('You can only request an extension 1 time per borrowing.')" 
                                                                            title="Extension Already Requested"
                                                                            class="p-2.5 bg-theme-bg text-theme-text-muted border border-theme-border rounded-xl cursor-not-allowed opacity-50">
                                                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                                                    </button>
                                                                @endif
                                                            @endif
                                                        </div>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                            {{-- Mobile card list for Library Books --}}
                            <div class="md:hidden divide-y divide-theme-border mt-4 bg-theme-surface rounded-3xl border border-theme-border overflow-hidden">
                                @foreach($activeRequests['book_borrowings'] as $borrowing)
                                @php
                                    $bookFullName = $borrowing->bookable->title ?? 'Untitled';
                                    $bookStatusClasses = match($borrowing->status) {
                                        'approved' => 'bg-green-500/10 text-green-600 border border-green-200 shadow-md',
                                        'out' => 'bg-charcoal text-white shadow-lg',
                                        'overdue' => 'bg-rose-50 text-rose-700 border-rose-200/50',
                                        'handover_pending' => 'bg-theme-accent-bg/10 text-theme-accent-text border border-theme-accent-text shadow-sm',
                                        default => 'bg-theme-bg text-theme-text-muted border-theme-border'
                                    };
                                @endphp
                                <div class="p-5 space-y-3 hover:bg-theme-accent-subtle/20 transition-colors">
                                    <div class="flex items-start justify-between gap-3">
                                        <div class="flex items-center gap-3">
                                            @if($borrowing->bookable?->cover_image_url)
                                                <img src="{{ $borrowing->bookable->cover_image_url }}" class="w-10 h-14 object-cover rounded-lg shadow-sm border border-theme-border" alt="">
                                            @else
                                                <div class="w-10 h-14 bg-theme-bg/50 rounded-lg flex items-center justify-center text-theme-accent-text border border-theme-border">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3.063 6.253M12 6.253c1.168-.777 2.754-1.253 4.5-1.253s3.332.476 4.437 1.253v13c-1.105-.777-2.731-1.253-4.437-1.253C14.246 19 12.66 19.477 12 20.253M12 20.253C10.832 19.477 9.246 19 7.5 19 5.865 19 4.385 19.344 3.063 20.253"></path></svg>
                                                </div>
                                            @endif
                                            <div>
                                                <div class="font-semibold text-theme-text-secondary text-sm leading-tight">{{ $bookFullName }}</div>
                                                <div class="text-[10px] font-semibold text-theme-text-muted uppercase tracking-widest mt-0.5">BB-{{ $borrowing->id }}</div>
                                            </div>
                                        </div>
                                        <span class="px-2.5 py-1 rounded-lg text-[10px] font-bold uppercase tracking-widest border {{ $bookStatusClasses }} shrink-0 text-center flex items-center justify-center">
                                            {{ str_replace('_', ' ', $borrowing->status) }}
                                        </span>
                                    </div>
                                    <div class="text-xs font-semibold text-theme-text-muted mt-2">
                                        Schedule: {{ \Carbon\Carbon::parse($borrowing->start_time)->format('M d, Y') }} — Due: {{ \Carbon\Carbon::parse($borrowing->end_time)->format('M d') }}
                                    </div>
                                    @if(in_array($borrowing->status, ['out', 'approved']))
                                    <button @click="selectedRequestId = '{{ $borrowing->id }}'; extendUrl = '{{ route('user.books.extend', $borrowing->id) }}'; showExtendModal = true;"
                                            class="w-full mt-2 py-3 bg-amber text-charcoal rounded-xl text-xs font-bold uppercase tracking-widest hover:bg-amber-dark transition-all duration-300 shadow-sm hover:shadow-md active:scale-95">
                                        Extend Due Date
                                    </button>
                                        @if($borrowing->extension_status === 'rejected')
                                            <div class="w-full mt-2 py-2.5 bg-red-50 text-red-600 border border-red-200 rounded-xl text-xs font-bold uppercase tracking-widest text-center cursor-not-allowed" title="Extension was rejected">
                                                Ext. Rejected
                                            </div>
                                        @elseif($borrowing->extension_status === 'approved')
                                            <div class="w-full mt-2 py-2.5 bg-green-50 text-green-600 border border-green-200 rounded-xl text-xs font-bold uppercase tracking-widest text-center">
                                                Extended
                                            </div>
                                        @elseif($borrowing->extension_status === 'pending')
                                            <div class="w-full mt-2 py-2.5 bg-theme-bg text-theme-text-muted border border-theme-border rounded-xl text-xs font-bold uppercase tracking-widest text-center opacity-75">
                                                Pending Ext.
                                            </div>
                                        @elseif(!$borrowing->extension_requested)
                                            <button @click="selectedRequestId = '{{ $borrowing->id }}'; extendUrl = '{{ route('user.books.extend', $borrowing->id) }}'; showExtendModal = true;"
                                                    class="w-full mt-2 py-2.5 bg-theme-accent-subtle text-theme-accent-text border border-theme-border rounded-xl text-xs font-bold uppercase tracking-widest active:scale-95 transition-all">
                                                Extend Due Date
                                            </button>
                                        @else
                                            <button @click="alert('You can only request an extension 1 time per borrowing.')"
                                                    class="w-full mt-2 py-2.5 bg-theme-bg text-theme-text-muted border border-theme-border rounded-xl text-xs font-bold uppercase tracking-widest cursor-not-allowed opacity-50">
                                                Extend Due Date (Max 1)
                                            </button>
                                        @endif
                                    @endif
                                </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                @endif
            </div>

            <!-- Request History Tab -->
            <div x-show="activeTab === 'history'" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0">
                 <div class="bg-theme-surface rounded-3xl border border-theme-border overflow-hidden">
                    <div class="hidden md:block overflow-x-auto">
                        <table class="w-full text-left">
                            <thead class="bg-theme-bg border-b border-theme-border">
                                <tr>
                                    <th class="p-6 text-[10px] font-semibold uppercase tracking-widest text-theme-text-muted">ID / Resource</th>
                                    <th class="p-6 text-[10px] font-semibold uppercase tracking-widest text-theme-text-muted">Type</th>
                                    <th class="p-6 text-[10px] font-semibold uppercase tracking-widest text-theme-text-muted">Date</th>
                                    <th class="p-6 text-[10px] font-semibold uppercase tracking-widest text-theme-text-muted">Status</th>
                                    <th class="p-6 text-[10px] font-semibold uppercase tracking-widest text-theme-text-muted text-right">Details</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-theme-border">
                                @forelse($historyRequests as $request)
                                    @php
                                        // Resolve name
                                        $itemName = 'Unknown';
                                        $itemId = 'REQ-' . $request->id;
                                        if ($request->bookable_type === 'App\Models\Seat') {
                                           $itemName = 'Table ' . ($request->bookable->table->table_number ?? '?') . ' / Seat ' . ($request->bookable->seat_number ?? '?');
                                        } elseif ($request->bookable_type === 'App\Models\CoworkingTable') {
                                            $itemName = 'Full Table ' . ($request->bookable->table_number ?? '?');
                                        } elseif ($request->bookable_type === 'App\Models\Book') {
                                            $itemName = $request->bookable->title ?? 'Book';
                                        }
                                    @endphp
                                    <tr class="hover:bg-[rgba(255,249,230,0.3)] transition-colors">
                                        <td class="p-6">
                                            <div class="font-semibold text-theme-text-secondary">{{ $itemName }}</div>
                                            <div class="text-xs text-theme-text-muted font-mono mt-1 opacity-70">{{ $itemId }}</div>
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
                                            <div class="font-medium text-theme-text-secondary text-sm">{{ \Carbon\Carbon::parse($request->start_time)->format('M d, Y') }}</div>
                                        </td>
                                        <td class="p-6">
                                            @php
                                                $statusClasses = match($request->status) {
                                                    'completed', 'returned' => 'bg-green-600/10 text-green-700 border border-green-300 shadow-sm',
                                                    'cancelled' => 'bg-slate-50 text-slate-500 border-slate-200/50',
                                                    'rejected', 'overdue' => 'bg-crimson/10 text-crimson border border-crimson/20 shadow-sm',
                                                    default => 'bg-theme-accent-subtle text-theme-text-primary border-theme-border'
                                                };
                                            @endphp
                                            <span class="px-2 py-1 rounded-lg text-[10px] font-bold uppercase tracking-widest border {{ $statusClasses }} flex w-fit items-center justify-center text-center gap-2 transition-all">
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

                {{-- Mobile card list for Request History --}}
                <div class="md:hidden divide-y divide-theme-border mt-4 bg-theme-surface rounded-3xl border border-theme-border overflow-hidden">
                    @forelse($historyRequests as $request)
                    @php
                        $itemName = 'Unknown';
                        $itemId = 'REQ-' . $request->id;
                        if ($request->bookable_type === 'App\Models\Seat') {
                           $itemName = 'Table ' . ($request->bookable->table->table_number ?? '?') . ' / Seat ' . ($request->bookable->seat_number ?? '?');
                        } elseif ($request->bookable_type === 'App\Models\CoworkingTable') {
                            $itemName = 'Full Table ' . ($request->bookable->table_number ?? '?');
                        } elseif ($request->bookable_type === 'App\Models\Book') {
                            $itemName = $request->bookable->title ?? 'Book';
                        }
                        $statusClasses = match($request->status) {
                            'completed', 'returned' => 'bg-green-600/10 text-green-700 border border-green-300 shadow-sm',
                            'cancelled' => 'bg-slate-50 text-slate-500 border-slate-200/50',
                            'rejected', 'overdue' => 'bg-crimson/10 text-crimson border border-crimson/20 shadow-sm',
                            default => 'bg-theme-accent-subtle text-theme-text-primary border-theme-border'
                        };
                    @endphp
                    <div class="p-5 space-y-2 hover:bg-[rgba(255,249,230,0.3)] transition-colors">
                        <div class="flex items-start justify-between gap-3">
                            <div class="font-semibold text-theme-text-secondary text-sm leading-tight">{{ $itemName }}</div>
                            <span class="px-2 py-1 rounded-lg text-[10px] font-bold uppercase tracking-widest border {{ $statusClasses }} shrink-0">{{ $request->status }}</span>
                        </div>
                        <div class="text-xs text-theme-text-muted mt-1">{{ \Carbon\Carbon::parse($request->start_time)->format('M d, Y') }}</div>
                        @if(isset($request->penalty) && $request->penalty > 0)
                            <div class="text-xs font-bold text-crimson mt-1.5">Penalty: ${{ number_format($request->penalty, 2) }}</div>
                        @endif
                    </div>
                    @empty
                    <div class="p-8 text-center text-theme-text-muted italic text-sm">No request history found.</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <template x-teleport="body">
        <!-- Cancel Confirmation Modal -->
        <div x-show="showCancelModal" class="fixed inset-0 z-9999 flex items-center justify-center p-4 bg-charcoal/40 backdrop-blur-md"
             x-cloak
             @click.self="showCancelModal = false">
            <div class="bg-theme-surface border border-theme-border rounded-3xl w-full max-w-sm overflow-hidden shadow-2xl transform transition-all font-sans"
                 x-transition:enter="transition ease-out duration-300" 
                 x-transition:enter-start="opacity-0 scale-90 translate-y-4" 
                 x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                 x-transition:leave="transition ease-in duration-200" 
                 x-transition:leave-start="opacity-100 scale-100 translate-y-0" 
                 x-transition:leave-end="opacity-0 scale-90 translate-y-4">
                <div class="p-8">
                    <h3 class="font-sans text-2xl font-semibold text-theme-text-primary tracking-tight mb-4">Confirm Cancellation</h3>
                    <div class="border-b border-dashed border-theme-border/40 mb-6"></div>

                    <p class="text-[0.875rem] px-1 text-theme-text-muted mb-8 leading-relaxed">Are you sure you want to cancel this request? This action cannot be undone.</p>
                    
                    <div x-data="{ cancelling: false }" class="flex gap-3">
                        <button @click="showCancelModal = false" class="flex-1 py-3 bg-white border border-theme-border rounded-xl font-medium text-[0.88rem] text-theme-text-muted hover:text-theme-text-primary transition-colors">Go Back</button>
                        <button @click="
                            cancelling = true;
                            fetch(cancelUrl, {
                                method: 'POST',
                                headers: {
                                    'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content,
                                    'X-Requested-With': 'XMLHttpRequest',
                                    'Accept': 'application/json',
                                    'Content-Type': 'application/json',
                                },
                                body: JSON.stringify({ booking_id: selectedRequestId })
                            })
                            .then(r => r.json())
                            .then(data => {
                                if (data.status === 'success') {
                                    showCancelModal = false;
                                    document.querySelectorAll('[data-booking-id]').forEach(el => {
                                        if (el.dataset.bookingId == selectedRequestId) {
                                            el.style.transition = 'opacity 0.3s, transform 0.3s';
                                            el.style.opacity = '0';
                                            el.style.transform = 'scale(0.95)';
                                            setTimeout(() => el.remove(), 300);
                                        }
                                    });
                                }
                                cancelling = false;
                            })
                            .catch(() => { cancelling = false; })
                        "
                        :disabled="cancelling"
                        class="flex-1 py-3 bg-crimson text-white rounded-xl font-medium text-[0.88rem] hover:bg-red-700 transition-colors border-none disabled:opacity-60">
                            <span x-show="!cancelling">Yes, Cancel</span>
                            <span x-show="cancelling">Cancelling...</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </template>

    <template x-teleport="body">
        <!-- Extend Confirmation Modal -->
        <div x-show="showExtendModal" class="fixed inset-0 z-9999 flex items-center justify-center p-4 bg-charcoal/40 backdrop-blur-md"
             x-cloak
             @click.self="showExtendModal = false">
            <div class="bg-theme-surface border border-theme-border rounded-3xl w-full max-w-sm overflow-hidden shadow-2xl transform transition-all font-sans"
                 x-transition:enter="transition ease-out duration-300" 
                 x-transition:enter-start="opacity-0 scale-90 translate-y-4" 
                 x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                 x-transition:leave="transition ease-in duration-200" 
                 x-transition:leave-start="opacity-100 scale-100 translate-y-0" 
                 x-transition:leave-end="opacity-0 scale-90 translate-y-4">
                <div class="p-8">
                    <h3 class="font-sans text-2xl font-semibold text-theme-text-primary tracking-tight mb-4">Request Extension</h3>
                    <div class="border-b border-dashed border-theme-border/40 mb-6"></div>

                    <p class="text-[0.875rem] px-1 text-theme-text-muted mb-8 leading-relaxed">This will extend your due date by 3 days. Note that extensions are subject to availability and policy limits.</p>

                    <div id="extendFeedback" class="hidden mb-4 px-4 py-3 rounded-xl text-sm font-semibold"></div>

                    <div x-data="{ extending: false }" class="flex gap-3">
                        <button @click="showExtendModal = false" class="flex-1 py-3 bg-white border border-theme-border rounded-xl font-medium text-[0.88rem] text-theme-text-muted hover:text-theme-text-primary transition-colors">Cancel</button>
                        <button @click="
                            extending = true;
                            document.getElementById('extendFeedback').classList.add('hidden');
                            fetch(extendUrl, {
                                method: 'POST',
                                headers: {
                                    'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content,
                                    'X-Requested-With': 'XMLHttpRequest',
                                    'Accept': 'application/json',
                                },
                            })
                            .then(r => r.json())
                            .then(data => {
                                const fb = document.getElementById('extendFeedback');
                                fb.classList.remove('hidden', 'bg-green-50', 'text-green-700', 'bg-red-50', 'text-crimson');
                                if (data.status === 'success') {
                                    fb.classList.add('bg-green-50', 'text-green-700');
                                    fb.textContent = data.message;
                                    setTimeout(() => { showExtendModal = false; window.location.reload(); }, 1500);
                                } else {
                                    fb.classList.add('bg-red-50', 'text-crimson');
                                    fb.textContent = data.message || 'Something went wrong.';
                                }
                                extending = false;
                            })
                            .catch(() => { extending = false; })
                        "
                        :disabled="extending"
                        class="flex-1 py-3 bg-accent-gradient text-white rounded-xl font-medium text-[0.88rem] transition-colors border-none disabled:opacity-60">
                            <span x-show="!extending">Confirm Extension</span>
                            <span x-show="extending">Requesting...</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </template>
</div>
@endsection
