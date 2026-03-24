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
                    <p class="text-sm font-medium text-theme-text-muted">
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
            $dueSoonCount = $bookings->filter(function ($booking) {
                return !$booking->end_time->isPast() && now()->diffInDays($booking->end_time, false) <= 3;
            })->count();
        @endphp

        <!-- Stats Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-2 gap-6 mb-10">
            <!-- Active Borrowings Card -->
            <div class="bg-theme-surface rounded-2xl p-5 border border-theme-border hover:border-amber shadow-sm hover:shadow-md hover:-translate-y-1 transition-all duration-300 group relative overflow-hidden flex flex-col">
                <div class="absolute right-0 top-0 w-24 h-24 bg-theme-bg rounded-full blur-2xl -mr-8 -mt-8 pointer-events-none"></div>
                <div class="flex justify-between items-start mb-4">
                    <div class="w-10 h-10 bg-theme-bg rounded-xl flex items-center justify-center text-theme-text-muted group-hover:bg-amber group-hover:text-white transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                        </svg>
                    </div>
                    <span class="text-2xl font-bold text-theme-text-primary group-hover:text-amber transition-colors">{{ sprintf('%02d', $activeLoansCount) }}</span>
                </div>
                <h3 class="text-xs font-semibold text-theme-text-muted uppercase tracking-wider">Active Borrowings</h3>
            </div>

            <!-- Due Soon Card -->
            <div class="bg-theme-surface rounded-2xl p-5 border border-theme-border hover:border-amber shadow-sm hover:shadow-md hover:-translate-y-1 transition-all duration-300 group relative overflow-hidden flex flex-col">
                <div class="absolute right-0 top-0 w-24 h-24 bg-theme-bg rounded-full blur-2xl -mr-8 -mt-8 pointer-events-none"></div>
                <div class="flex justify-between items-start mb-4">
                    <div class="w-10 h-10 bg-theme-bg rounded-xl flex items-center justify-center text-theme-text-muted group-hover:bg-amber group-hover:text-white transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <span class="text-2xl font-bold text-theme-text-primary group-hover:text-amber transition-colors">{{ sprintf('%02d', $dueSoonCount) }}</span>
                </div>
                <h3 class="text-xs font-semibold text-theme-text-muted uppercase tracking-wider">Due Soon</h3>
            </div>
        </div>

        <!-- Books Section -->
        <div class="bg-theme-surface border border-theme-border rounded-[1.25rem] overflow-hidden">
            <div class="p-8 pb-5 border-b border-theme-border bg-theme-accent-subtle/30">
                <h2 class="text-xl font-bold uppercase tracking-widest text-theme-text-primary flex items-center gap-2">Asset Schedule</h2>
                <p class="text-sm font-semibold text-theme-text-muted">Tracked Library Holdings</p>
            </div>

            @if(isset($bookings) && $bookings->count() > 0)
                <div class="hidden md:block overflow-x-auto">
                    <table class="w-full text-left">
                        <thead>
                            <tr class="bg-theme-bg/50 border-b border-theme-border">
                                <th class="px-8 py-5 text-[10px] font-semibold uppercase tracking-widest text-theme-text-muted w-[45%]">Resource Details</th>
                                <th class="px-8 py-5 text-center text-[10px] font-semibold uppercase tracking-widest text-theme-text-muted w-[15%]">Type</th>
                                <th class="px-8 py-5 text-center text-[10px] font-semibold uppercase tracking-widest text-theme-text-muted w-[20%]">Due Date & Progress</th>
                                <th class="px-8 py-5 text-right text-[10px] font-semibold uppercase tracking-widest text-theme-text-muted w-[20%]">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-theme-border/60">
                            @foreach($bookings as $booking)
                                <tr class="hover:bg-theme-accent-subtle/20 transition-colors group">
                                    <td class="px-8 py-6">
                                        <div class="flex items-center gap-5">
                                            {{-- Thumbnail --}}
                                            <div class="w-11 h-16 bg-theme-surface border border-theme-border rounded-lg shrink-0 overflow-hidden shadow-sm group-hover:shadow-md transition-shadow">
                                                @if($booking->bookable?->cover_image_url)
                                                    <img src="{{ $booking->bookable->cover_image_url }}" alt="{{ $booking->bookable->title }}" class="w-full h-full object-cover">
                                                @else
                                                    <div class="w-full h-full flex items-center justify-center text-theme-accent-text bg-theme-accent-subtle/50">
                                                        <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                                                        </svg>
                                                    </div>
                                                @endif
                                            </div>
                                            <div>
                                                <div class="text-base font-semibold text-theme-text-secondary leading-tight mb-0.5 group-hover:text-amber-dark transition-colors">{{ $booking->bookable?->title ?? 'Untitled' }}</div>
                                                <div class="flex items-center gap-2">
                                                    <span class="text-xs text-theme-text-muted font-medium italic opacity-80">by {{ $booking->bookable?->author ?? 'Unknown Author' }}</span>
                                                    @if($booking->bookable?->is_deleted)
                                                        <span class="px-2 py-0.5 bg-red-50 text-red-600 border border-red-100 rounded text-[9px] font-bold uppercase tracking-wider">Removed from Catalog</span>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-8 py-6 text-center">
                                        <span class="px-2.5 py-1 bg-theme-accent-subtle text-theme-accent-text border border-theme-border rounded-full text-[10px] font-bold uppercase tracking-wider">
                                            {{ $booking->bookable?->type ?? 'Unknown' }}
                                        </span>
                                    </td>
                                    <td class="px-8 py-6 text-center">
                                        <div class="flex flex-col items-center gap-1.5">
                                            <div class="text-[0.8125rem] font-semibold {{ $booking->end_time->isPast() ? 'text-crimson' : 'text-theme-text-secondary' }}">
                                                {{ $booking->end_time->format('M d, Y') }}
                                                @if($booking->end_time->isPast())
                                                    <span class="ml-1 text-[9px] uppercase tracking-tighter">(Overdue)</span>
                                                @endif
                                            </div>
                                            <div class="w-24 bg-theme-border/50 h-1.5 rounded-full overflow-hidden shadow-inner">
                                                @php
                                                    $total = (int) $booking->start_time->diffInDays($booking->end_time) ?: 1;
                                                    $remaining = (int) now()->diffInDays($booking->end_time, false);
                                                    $percent = $booking->end_time->isPast() ? 100 : max(0, min(100, (1 - ($remaining / $total)) * 100));
                                                @endphp
                                                <div class="h-full {{ $booking->end_time->isPast() ? 'bg-crimson' : 'bg-amber' }} transition-all duration-500" style="width: {{ $percent }}%"></div>
                                            </div>
                                            <div class="text-[10px] text-theme-text-muted font-semibold tracking-wide">
                                                {{ max(0, $remaining) }} days left
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-8 py-6 text-right">
                                        <div class="flex justify-end items-center gap-3">
                                            @if($booking->bookable?->type === 'Virtual')
                                                <a href="{{ route('user.library.read', $booking->bookable_id) }}" class="inline-flex items-center px-4 py-2 bg-charcoal text-white rounded-lg text-xs font-bold uppercase tracking-wide hover:bg-theme-accent-text transition-all shadow-sm hover:shadow-md active:scale-95">
                                                    Read
                                                </a>
                                            @else
                                                @if($booking->bookable?->is_deleted)
                                                    <button disabled class="px-4 py-2 bg-gray-100 border border-gray-200 text-gray-400 rounded-lg text-xs font-bold uppercase tracking-wide cursor-not-allowed opacity-70" title="Cannot extend a deleted book">
                                                        Unavailable
                                                    </button>
                                                @else
                                                    @php
                                                        $diffInDays = now()->diffInDays($booking->end_time, false);
                                                        $canExtend = $diffInDays <= 2 && !$booking->end_time->isPast();
                                                    @endphp

                                                    @if($booking->extension_status === 'approved')
                                                        <span class="px-4 py-2 bg-green-500/10 border border-green-200 text-green-600 rounded-lg text-xs font-bold uppercase tracking-wide opacity-90">
                                                            Extended
                                                        </span>
                                                    @elseif($booking->extension_status === 'rejected')
                                                        <span class="px-4 py-2 bg-red-500/10 border border-red-200 text-red-600 rounded-lg text-xs font-bold uppercase tracking-wide opacity-90 cursor-not-allowed" title="Extension was rejected">
                                                            Ext. Rejected
                                                        </span>
                                                    @elseif($booking->extension_requested)
                                                        <span class="px-4 py-2 bg-theme-bg border border-theme-border text-theme-text-muted rounded-lg text-xs font-bold uppercase tracking-wide opacity-75">
                                                            Pending Ext.
                                                        </span>
                                                    @elseif($canExtend)
                                                        <form action="{{ route('user.books.extend', $booking) }}" method="POST">
                                                            @csrf
                                                            <button type="submit" class="px-4 py-2 bg-amber text-charcoal rounded-lg text-xs font-bold uppercase tracking-wide hover:bg-amber-dark transition-all shadow-sm hover:shadow-md active:scale-95">
                                                                Extend
                                                            </button>
                                                        </form>
                                                    @else
                                                        <button disabled class="px-4 py-2 bg-theme-surface border border-theme-border text-theme-text-muted rounded-lg text-xs font-bold uppercase tracking-wide cursor-not-allowed opacity-40 transition-opacity" title="Available 2 days before due date">
                                                            Extend
                                                        </button>
                                                    @endif
                                                @endif
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                {{-- Mobile card list --}}
                <div class="md:hidden divide-y divide-theme-border/60">
                    @foreach($bookings as $booking)
                        <div class="p-5 hover:bg-theme-accent-subtle/20 transition-colors">

                            {{-- Top: cover + title + type badge --}}
                            <div class="flex items-start gap-4 mb-4">
                                <div class="w-10 h-14 bg-theme-surface border border-theme-border rounded-lg shrink-0 overflow-hidden shadow-sm">
                                    @if($booking->bookable?->cover_image_url)
                                        <img src="{{ $booking->bookable->cover_image_url }}" class="w-full h-full object-cover">
                                    @else
                                        <div class="w-full h-full flex items-center justify-center text-theme-accent-text bg-theme-accent-subtle/50">
                                            <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                                        </div>
                                    @endif
                                </div>
                                <div class="flex-1 min-w-0">
                                    <div class="font-semibold text-theme-text-secondary text-sm leading-tight truncate">{{ $booking->bookable?->title ?? 'Untitled' }}</div>
                                    <div class="text-xs text-theme-text-muted italic opacity-80 mt-0.5">by {{ $booking->bookable?->author ?? 'Unknown' }}</div>
                                    <span class="mt-1.5 inline-block px-2 py-0.5 bg-theme-accent-subtle text-theme-accent-text border border-theme-border rounded-full text-[10px] font-bold uppercase tracking-wider">
                                        {{ $booking->bookable?->type ?? 'Unknown' }}
                                    </span>
                                </div>
                            </td>
                            <td class="px-8 py-6 text-right">
                                <div class="flex justify-end items-center gap-3">
                                    @if($booking->bookable?->type === 'Virtual')
                                        <a href="{{ route('user.library.read', $booking->bookable_id) }}" class="inline-flex items-center px-4 py-2 bg-charcoal text-white rounded-xl text-[10px] font-bold uppercase tracking-widest hover:bg-black hover:shadow-md hover:-translate-y-0.5 transition-all duration-300 shadow-sm active:scale-95 whitespace-nowrap">
                                            Read
                                        </a>
                                    @else
                                        @php
                                            $diffInDays = now()->diffInDays($booking->end_time, false);
                                            $canExtend = $diffInDays <= 2 && !$booking->end_time->isPast();
                                        @endphp

                                        @if($booking->extension_requested)
                                            <span class="px-4 py-2 bg-theme-surface border border-theme-border text-theme-text-muted rounded-xl text-[10px] font-bold uppercase tracking-widest opacity-60 cursor-not-allowed">
                                                Pending
                                            </span>
                                        @elseif($canExtend)
                                            <form action="{{ route('user.books.extend', $booking) }}" method="POST">
                                                @csrf
                                                <button type="submit" class="px-4 py-2 bg-amber text-charcoal rounded-xl text-[10px] font-bold uppercase tracking-widest hover:bg-amber-dark hover:shadow-md hover:-translate-y-0.5 transition-all duration-300 shadow-sm active:scale-95 whitespace-nowrap">
                                                    Extend
                                                </button>
                                            </form>
                                        @else
                                            <button disabled class="px-4 py-2 bg-theme-surface border border-theme-border text-theme-text-muted rounded-xl text-[10px] font-bold uppercase tracking-widest cursor-not-allowed opacity-40 transition-opacity" title="Available 2 days before due date">
                                                Extend
                                            </button>
                                        @endif
                                    @endif
                                </div>
                                <span class="text-[0.8125rem] font-semibold {{ $booking->end_time->isPast() ? 'text-crimson' : 'text-theme-text-secondary' }} shrink-0">
                                    {{ $booking->end_time->format('M d, Y') }}
                                    @if($booking->end_time->isPast()) <span class="text-[9px]">(Overdue)</span>@endif
                                </span>
                            </div>
                            <div class="text-[10px] text-theme-text-muted font-semibold tracking-wide mb-4">{{ max(0, $remaining) }} days left</div>

                            {{-- Action full-width --}}
                            @if($booking->bookable?->type === 'Virtual')
                                <a href="{{ route('user.library.read', $booking->bookable_id) }}" class="w-full flex items-center justify-center py-2.5 bg-charcoal text-white rounded-xl text-xs font-bold uppercase tracking-wide transition-all active:scale-95">
                                    Read Now
                                </a>
                            @else
                                @php
                                    $diffInDays = now()->diffInDays($booking->end_time, false);
                                    $canExtend = $diffInDays <= 2 && !$booking->end_time->isPast();
                                @endphp
                                @if($booking->extension_requested)
                                    <div class="w-full py-2.5 bg-theme-bg border border-theme-border text-theme-text-muted rounded-xl text-xs font-bold uppercase tracking-wide text-center opacity-75">Extension Pending</div>
                                @elseif($canExtend)
                                    <form action="{{ route('user.books.extend', $booking) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="w-full py-2.5 bg-amber text-charcoal rounded-xl text-xs font-bold uppercase tracking-wide active:scale-95 transition-all">Extend</button>
                                    </form>
                                @else
                                    <div class="w-full py-2.5 bg-theme-surface border border-theme-border text-theme-text-muted rounded-xl text-xs font-bold uppercase tracking-wide text-center opacity-40">Extend (available 2 days before due)</div>
                                @endif
                            @endif
                        </div>
                        <div class="flex-1 min-w-0">
                            <div class="font-semibold text-theme-text-secondary text-sm leading-tight truncate">{{ $booking->bookable?->title ?? 'Untitled' }}</div>
                            <div class="text-xs text-theme-text-muted italic opacity-80 mt-0.5">by {{ $booking->bookable?->author ?? 'Unknown' }}</div>
                            <span class="mt-1.5 inline-block px-2 py-0.5 bg-theme-accent-subtle text-theme-accent-text border border-theme-border rounded-full text-[10px] font-bold uppercase tracking-wider">
                                {{ $booking->bookable?->type ?? 'Unknown' }}
                            </span>
                        </div>
                    </div>

                    {{-- Due date progress --}}
                    @php
                        $total = (int) $booking->start_time->diffInDays($booking->end_time) ?: 1;
                        $remaining = (int) now()->diffInDays($booking->end_time, false);
                        $percent = $booking->end_time->isPast() ? 100 : max(0, min(100, (1 - ($remaining / $total)) * 100));
                    @endphp
                    <div class="flex items-center gap-3 mb-4">
                        <div class="flex-1 bg-theme-border/50 h-1.5 rounded-full overflow-hidden">
                            <div class="h-full {{ $booking->end_time->isPast() ? 'bg-crimson' : 'bg-amber' }}" style="width: {{ $percent }}%"></div>
                        </div>
                        <span class="text-[0.8125rem] font-semibold {{ $booking->end_time->isPast() ? 'text-crimson' : 'text-theme-text-secondary' }} shrink-0">
                            {{ $booking->end_time->format('M d, Y') }}
                            @if($booking->end_time->isPast()) <span class="text-[9px]">(Overdue)</span>@endif
                        </span>
                    </div>
                    <div class="text-[10px] text-theme-text-muted font-semibold tracking-wide mb-4">{{ max(0, $remaining) }} days left</div>

                    {{-- Action full-width --}}
                    @if($booking->bookable?->type === 'Virtual')
                        <a href="{{ route('user.library.read', $booking->bookable_id) }}" class="w-full flex items-center justify-center py-3 bg-charcoal text-white rounded-xl text-xs font-bold uppercase tracking-widest hover:bg-black transition-all duration-300 shadow-sm hover:shadow-md active:scale-95">
                            Read Now
                        </a>
                    @else
                        @php
                            $diffInDays = now()->diffInDays($booking->end_time, false);
                            $canExtend = $diffInDays <= 2 && !$booking->end_time->isPast();
                        @endphp
                        @if($booking->extension_requested)
                            <div class="w-full py-3 bg-theme-surface border border-theme-border text-theme-text-muted rounded-xl text-xs font-bold uppercase tracking-widest text-center opacity-60">Extension Pending</div>
                        @elseif($canExtend)
                            <form action="{{ route('user.books.extend', $booking) }}" method="POST">
                                @csrf
                                <button type="submit" class="w-full py-3 bg-amber text-charcoal rounded-xl text-xs font-bold uppercase tracking-widest hover:bg-amber-dark transition-all duration-300 shadow-sm hover:shadow-md active:scale-95">Extend</button>
                            </form>
                        @else
                            <div class="w-full py-3 bg-theme-surface border border-theme-border text-theme-text-muted rounded-xl text-[10px] font-bold uppercase tracking-widest text-center opacity-40">Extend (at 2 days remaining)</div>
                        @endif
                    @endif
                </div>
            @else
                <!-- Empty State -->
                <div class="text-center py-20 px-8">
                    <div class="w-20 h-20 mx-auto mb-6 p-5 bg-theme-accent-subtle/50 border border-theme-border rounded-3xl flex items-center justify-center">
                        <svg width="40" height="40" fill="none" stroke="#8B7355" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                        </svg>
                    </div>
                    <h3 class="font-sans text-2xl font-bold text-theme-text-primary mb-2">Shelf is Empty</h3>
                    <p class="text-base text-theme-text-muted mb-8 leading-relaxed max-w-sm mx-auto">You haven't borrowed any assets yet. Visit the library to browse our collection.</p>
                    <a href="{{ route('user.library') }}" class="inline-flex items-center justify-center px-8 py-3 bg-accent-gradient text-white rounded-xl text-sm font-bold shadow-btn-primary hover:shadow-btn-primary-hover hover:-translate-y-0.5 transition-all active:scale-95">
                        Browse Library
                    </a>
                </div>
            @endif
        </div>
        </div>
    </div>
@endsection
