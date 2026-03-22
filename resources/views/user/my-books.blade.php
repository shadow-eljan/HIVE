@extends('layouts.user')

@section('title', 'My Books – HMS Platform')

@section('content')

{{-- Main Content --}}
<div class="px-8 py-8 lg:px-10 lg:py-10 w-full relative">
    <div class="w-full relative z-10">
    
    <!-- Page Header -->
    <div class="mb-10">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
            <div>
                <h1 class="font-sans text-4xl font-semibold text-theme-text-primary mb-2" style="letter-spacing: -0.03em; line-height: 1.1">
                    My Books
                </h1>
                <p class="text-sm font-medium text-theme-text-secondary">
                    Manage your active library borrowings and access digital assets
                </p>
            </div>
            <a href="{{ route('user.library') }}" class="inline-flex items-center justify-center px-6 py-2.5 bg-accent-gradient text-white rounded-lg text-sm font-semibold shadow-btn-primary hover:shadow-btn-primary-hover hover:-translate-y-0.5 transition-all duration-200 disabled:bg-theme-text-muted/20 disabled:cursor-not-allowed disabled:shadow-none active:scale-95 whitespace-nowrap">
                Browse Library →
            </a>
        </div>
    </div>
    
    @php
        // Calculate stats from the available bookings collection
        $activeLoansCount = $bookings->count();
        $dueSoonCount = $bookings->filter(function($booking) {
            return !$booking->end_time->isPast() && now()->diffInDays($booking->end_time, false) <= 3;
        })->count();
    @endphp

    <!-- Stats Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-2 gap-6 mb-10">
        <div class="bg-theme-surface border border-theme-border rounded-[1.25rem] p-7 transition-all duration-200 hover:-translate-y-1 hover:shadow-lg">
            <div class="flex items-center gap-3 mb-5">
                <div class="w-10 h-10 p-2.5 bg-theme-accent-bg text-theme-accent-text rounded-[0.625rem]">
                    <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                    </svg>
                </div>
                <span class="text-[0.9375rem] text-theme-text-muted font-medium">Active Borrowings</span>
            </div>
            <div class="font-sans text-5xl font-bold text-theme-text-primary mb-2 tracking-tight">{{ $activeLoansCount }}</div>
        </div>
        
        <div class="bg-theme-surface border border-theme-border rounded-[1.25rem] p-7 transition-all duration-200 hover:-translate-y-1 hover:shadow-lg">
            <div class="flex items-center gap-3 mb-5">
                <div class="w-10 h-10 p-2.5 bg-theme-accent-bg text-theme-accent-text rounded-[0.625rem]">
                    <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <span class="text-[0.9375rem] text-theme-text-muted font-medium">Due Soon</span>
            </div>
            <div class="font-sans text-5xl font-bold text-theme-text-primary mb-2 tracking-tight">{{ $dueSoonCount }}</div>
        </div>
    </div>
    
    <!-- Books Section -->
    <div class="bg-theme-surface border border-theme-border rounded-[1.25rem] p-8">
        <div class="mb-8 pb-5 border-b border-theme-border">
            <h2 class="font-sans text-[1.75rem] font-bold text-theme-text-primary mb-1.5 tracking-tight">Asset Schedule</h2>
            <p class="text-[0.9375rem] text-theme-text-muted">Tracked Library Holdings</p>
        </div>
        
        @if(isset($bookings) && $bookings->count() > 0)
            <!-- Books Grid -->
            <div class="space-y-6">
                @foreach($bookings as $booking)
                <div class="bg-theme-accent-subtle border border-theme-border rounded-2xl p-6 transition-all duration-200 hover:bg-theme-accent-bg hover:shadow-md group">
                    <div class="flex flex-col md:flex-row gap-6 md:items-center">
                        
                        {{-- Icon / Thumbnail --}}
                        <div class="flex gap-5 flex-1">
                            <div class="w-16 aspect-2/3 bg-theme-surface border border-theme-border rounded-lg shrink-0 overflow-hidden shadow-sm">
                                @if($booking->bookable?->cover_image_url)
                                    <img src="{{ $booking->bookable->cover_image_url }}" alt="{{ $booking->bookable->title }}" class="w-full h-full object-cover">
                                @else
                                    <div class="w-full h-full flex items-center justify-center text-theme-accent-text">
                                        <svg width="24" height="24" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                                        </svg>
                                    </div>
                                @endif
                            </div>
                            <div>
                                <div class="flex items-center gap-2 mb-1">
                                    <span class="text-xs uppercase tracking-wider text-theme-text-muted font-bold">
                                        {{ $booking->bookable?->type ?? 'Unknown' }}
                                    </span>
                                    @if($booking->end_time->isPast())
                                        <span class="px-2 py-0.5 bg-red-100 text-red-700 rounded text-[10px] font-bold uppercase">Overdue</span>
                                    @endif
                                </div>
                                <div class="text-xl font-bold text-theme-text-primary leading-tight mb-1">{{ $booking->bookable?->title ?? 'Untitled' }}</div>
                                <div class="text-sm text-theme-text-secondary font-medium">by {{ $booking->bookable?->author ?? 'Unknown Author' }}</div>
                            </div>
                        </div>

                        {{-- Dates & Status --}}
                        <div class="flex flex-col md:items-end gap-2 md:gap-1 min-w-[200px]">
                            <div class="flex items-center gap-2 text-sm font-medium">
                                <span class="text-theme-text-muted">Due:</span>
                                <span class="{{ $booking->end_time->isPast() ? 'text-crimson font-bold' : 'text-theme-text-primary' }}">
                                    {{ $booking->end_time->format('M d, Y') }}
                                </span>
                            </div>
                            <div class="w-full bg-theme-border h-1.5 rounded-full overflow-hidden mt-1 max-w-[200px]">
                                @php
                                    $total = (int) $booking->start_time->diffInDays($booking->end_time) ?: 1;
                                    $remaining = (int) now()->diffInDays($booking->end_time, false);
                                    $percent = $booking->end_time->isPast() ? 100 : max(0, min(100, (1 - ($remaining / $total)) * 100)); // Percent complete
                                @endphp
                                <div class="h-full {{ $booking->end_time->isPast() ? 'bg-crimson' : 'bg-amber' }}" style="width: {{ $percent }}%"></div>
                            </div>
                            <div class="text-xs text-theme-text-muted mt-1">
                                {{ max(0, $remaining) }} days remaining
                            </div>
                        </div>

                        {{-- Actions --}}
                        <div class="flex items-center gap-3 mt-4 md:mt-0 md:ml-6">
                            @if($booking->bookable?->type === 'Virtual')
                                <a href="{{ route('user.library.read', $booking->bookable_id) }}" class="px-5 py-2.5 bg-charcoal text-white rounded-lg text-xs font-bold uppercase tracking-wide hover:bg-theme-accent-text transition shadow-md whitespace-nowrap">
                                    Read Now
                                </a>
                            @else
                                {{-- Determine Extension Eligibility --}}
                                @php
                                    $diffInDays = now()->diffInDays($booking->end_time, false);
                                    // Can extend if within 2 days of due date AND valid booking
                                    $canExtend = $diffInDays <= 2 && !$booking->end_time->isPast();
                                @endphp

                                @if($booking->extension_requested)
                                    <button disabled class="px-5 py-2.5 bg-theme-border text-theme-text-muted rounded-lg text-xs font-bold uppercase tracking-wide cursor-default opacity-75 whitespace-nowrap">
                                        Pending
                                    </button>
                                @elseif($canExtend)
                                    <form action="{{ route('user.books.extend', $booking) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="px-5 py-2.5 bg-amber text-charcoal rounded-lg text-xs font-bold uppercase tracking-wide hover:bg-amber-dark transition shadow-md whitespace-nowrap">
                                            Extend
                                        </button>
                                    </form>
                                @else
                                    <button disabled class="px-5 py-2.5 bg-theme-surface border border-theme-border text-theme-text-muted rounded-lg text-xs font-bold uppercase tracking-wide cursor-not-allowed opacity-50 whitespace-nowrap" title="Available 2 days before due date">
                                        Extend
                                    </button>
                                @endif
                            @endif
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        @else
            <!-- Empty State -->
            <div class="text-center py-16 px-8">
                <div class="w-20 h-20 mx-auto mb-6 p-5 bg-theme-accent-subtle border border-theme-border rounded-2xl flex items-center justify-center">
                    <svg width="40" height="40" fill="none" stroke="#8B7355" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                    </svg>
                </div>
                <h3 class="font-sans text-2xl font-bold text-theme-text-primary mb-2">Shelf is Empty</h3>
                <p class="text-base text-theme-text-muted mb-8 leading-relaxed">You haven't borrowed any assets yet.<br>Visit the library to browse our collection.</p>
                <a href="{{ route('user.library') }}" class="inline-flex items-center justify-center px-6 py-2.5 bg-accent-gradient text-white rounded-lg text-sm font-semibold shadow-btn-primary hover:shadow-btn-primary-hover hover:-translate-y-0.5 transition-all duration-200 disabled:bg-theme-text-muted/20 disabled:cursor-not-allowed disabled:shadow-none active:scale-95">
                    Browse Library
                </a>
            </div>
        @endif
    </div>
    </div>
</div>
@endsection
