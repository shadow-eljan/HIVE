@extends('layouts.user')

@section('title', 'My Books - HMS Platform')

@section('content')
<div class="p-8">
    <div class="max-w-7xl mx-auto">
        <div class="mb-12">
            <h1 class="text-4xl font-black text-charcoal tracking-tighter mb-2">My Books</h1>
            <p class="text-gray-500 font-medium italic">Manage your active library borrowings and access digital assets.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @forelse($bookings as $booking)
                <div class="bg-white rounded-[2.5rem] overflow-hidden shadow-sm hover:shadow-2xl transition-all duration-500 border border-gray-100 flex flex-col group">
                    <!-- Book Cover Area -->
                    <div class="h-48 bg-jack-grey relative overflow-hidden">
                        @if($booking->bookable->cover_image_url)
                            <img src="{{ $booking->bookable->cover_image_url }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700" alt="{{ $booking->bookable->title }}">
                        @else
                            <div class="w-full h-full flex items-center justify-center opacity-20">
                                <svg class="w-20 h-20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                            </div>
                        @endif

                        <div class="absolute top-4 left-4">
                            <span class="px-3 py-1.5 {{ $booking->bookable->type === 'Virtual' ? 'bg-amber text-charcoal' : 'bg-charcoal text-white' }} text-[10px] font-black uppercase rounded-full shadow-lg">
                                {{ $booking->bookable->type }}
                            </span>
                        </div>
                    </div>

                    <div class="p-8 flex-1 flex flex-col">
                        <div class="flex-1">
                            <h3 class="font-black text-charcoal text-xl mb-1 truncate">{{ $booking->bookable->title }}</h3>
                            <p class="text-xs text-gray-400 font-bold mb-6">by {{ $booking->bookable->author }}</p>

                            <div class="space-y-3 mb-8">
                                <div class="flex items-center justify-between text-[10px] font-black uppercase tracking-widest text-gray-400">
                                    <span>Due Date</span>
                                    <span class="{{ $booking->end_time->isPast() ? 'text-crimson' : 'text-charcoal' }}">
                                        {{ $booking->end_time->format('M d, Y') }}
                                    </span>
                                </div>
                                @if(!$booking->end_time->isPast())
                                    <div class="w-full bg-gray-100 h-1.5 rounded-full overflow-hidden">
                                        @php
                                            $total = (int) $booking->start_time->diffInDays($booking->end_time) ?: 1;
                                            $remaining = (int) now()->diffInDays($booking->end_time, false);
                                            $percent = max(0, min(100, ($remaining / $total) * 100));
                                        @endphp
                                        <div class="h-full bg-amber transition-all duration-1000" style="width: {{ 100 - $percent }}%"></div>
                                    </div>
                                    <div class="text-[9px] font-bold text-gray-500 text-right">
                                        {{ max(0, $remaining) }} DAYS REMAINING
                                    </div>
                                @else
                                    <div class="p-3 bg-red-50 border border-red-100 rounded-xl">
                                        <p class="text-[10px] font-black text-crimson uppercase text-center">OVERDUE - FINE ACCRUING</p>
                                    </div>
                                @endif
                            </div>
                        </div>

                        <div class="space-y-3">
                            @if($booking->bookable->type === 'Virtual')
                                <a href="{{ route('user.library.read', $booking->bookable_id) }}" class="w-full py-4 bg-charcoal text-white rounded-2xl text-[10px] font-black uppercase tracking-widest hover:bg-amber hover:text-charcoal transition shadow-lg flex items-center justify-center gap-2">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                                    Open eBook
                                </a>
                            @else
                                @php
                                    $remainingDays = now()->diffInDays($booking->end_time, false);
                                    $canExtend = !$booking->end_time->isPast() && $remainingDays > 2 && !$booking->extension_requested;
                                @endphp
                                @if($booking->extension_requested && $booking->extension_status === 'pending')
                                    <div class="w-full py-4 bg-amber/20 text-amber rounded-2xl text-[10px] font-black uppercase tracking-widest flex items-center justify-center gap-2 border border-amber/30">
                                        <svg class="w-4 h-4 animate-spin" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg>
                                        Extension Pending
                                    </div>
                                @elseif($canExtend)
                                    <form action="{{ route('user.library.my-books.extend', $booking) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="w-full py-4 bg-amber text-charcoal rounded-2xl text-[10px] font-black uppercase tracking-widest hover:bg-charcoal hover:text-white transition shadow-lg flex items-center justify-center gap-2">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                            Extend by 3 Days
                                        </button>
                                    </form>
                                @else
                                    <button disabled class="w-full py-4 bg-gray-100 text-gray-400 rounded-2xl text-[10px] font-black uppercase tracking-widest cursor-not-allowed opacity-50 flex items-center justify-center gap-2">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                        Extension Unavailable
                                    </button>
                                    @if($remainingDays <= 2 && !$booking->end_time->isPast() && !$booking->extension_requested)
                                        <p class="text-[8px] text-gray-400 font-bold uppercase text-center mt-2 tracking-tighter italic">Cannot extend with 2 or fewer days left</p>
                                    @endif
                                @endif
                            @endif
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-full py-20 bg-white rounded-[3rem] border-2 border-dashed border-gray-200 flex flex-col items-center justify-center">
                    <div class="w-20 h-20 bg-jack-grey rounded-full flex items-center justify-center mb-6 text-gray-300">
                        <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                    </div>
                    <h3 class="text-2xl font-black text-charcoal mb-2">Shelf is Empty</h3>
                    <p class="text-gray-400 font-medium max-w-xs text-center mb-8">You haven't borrowed any assets yet. Visit the library to browse our collection.</p>
                    <a href="{{ route('user.library') }}" class="px-8 py-4 bg-charcoal text-white rounded-2xl text-[10px] font-black uppercase tracking-widest hover:bg-amber hover:text-charcoal transition shadow-xl">
                        Browse Library
                    </a>
                </div>
            @endforelse
        </div>
    </div>
</div>
@endsection
