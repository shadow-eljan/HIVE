@extends('layouts.admin')

@section('title', 'Books Returned - HMS Platform')

@section('content')
<div class="flex flex-col h-full bg-theme-bg overflow-hidden relative">
    <!-- Background Overlay -->
    <div class="fixed inset-0 pointer-events-none z-0" 
         style="background-image: url('{{ asset('images/hexagon-pattern.png') }}'); 
                background-repeat: repeat; 
                background-size: 750px; 
                opacity: 0.085;"></div>

    <div class="flex-1 overflow-y-auto p-8 scrollbar-thin scrollbar-thumb-theme-border scrollbar-track-transparent relative z-10">
        <div class="max-w-7xl mx-auto">
            <div class="flex flex-col md:flex-row justify-between items-start md:items-end gap-6 mb-12">
                <div>
                    <h1 class="font-display text-5xl font-bold text-theme-text-primary mb-2 tracking-tight">Active Returns</h1>
                    <p class="text-sm text-theme-text-muted">Confirm returns and manage fine collections for late book submissions.</p>
                </div>
            </div>

            <div class="bg-theme-surface rounded-3xl shadow-sm border border-theme-border overflow-hidden mb-10">
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-theme-bg/50 border-b border-theme-border">
                            <tr>
                                <th class="px-8 py-5 text-left text-[10px] font-black text-theme-text-muted uppercase tracking-widest">Member Details</th>
                                <th class="px-8 py-5 text-left text-[10px] font-black text-theme-text-muted uppercase tracking-widest">Book Title</th>
                                <th class="px-8 py-5 text-left text-[10px] font-black text-theme-text-muted uppercase tracking-widest">Due Date</th>
                                <th class="px-8 py-5 text-left text-[10px] font-black text-theme-text-muted uppercase tracking-widest">Calculated Fine</th>
                                <th class="px-8 py-5 text-right text-[10px] font-black text-theme-text-muted uppercase tracking-widest">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-theme-border">
                            @forelse($bookings as $booking)
                            <tr class="hover:bg-[rgba(255,249,230,0.3)] transition-all group" 
                                x-data="{ removed: false }" 
                                x-show="!removed" 
                                x-on:return-success.window="if($event.detail.bookingId == {{ $booking->id }}) removed = true"
                                x-transition:leave="transition ease-in duration-300" 
                                x-transition:leave-start="opacity-100 scale-100" 
                                x-transition:leave-end="opacity-0 scale-95">
                                <td class="px-8 py-6">
                                    <div class="font-bold text-theme-text-primary text-lg leading-tight">{{ $booking->user->name }}</div>
                                    <div class="text-[10px] font-semibold text-theme-text-muted uppercase tracking-wider mt-1">UID: {{ $booking->user->id }}</div>
                                </td>
                                <td class="px-8 py-6">
                                    <div class="text-sm font-bold text-theme-text-primary">
                                        {{ $booking->bookable->title ?? 'DELETED BOOK' }}
                                    </div>
                                    <div class="text-[10px] font-semibold text-theme-text-muted uppercase mt-1">{{ $booking->bookable->author ?? 'Unknown Author' }}</div>
                                </td>
                                <td class="px-8 py-6">
                                    @if($booking->start_time && $booking->end_time)
                                        <div class="text-sm font-bold text-theme-text-primary">
                                            {{ $booking->start_time->format('M d') }} - {{ $booking->end_time->format('M d, Y') }}
                                        </div>
                                        <div class="flex items-center gap-2 mt-1.5">
                                            <span class="text-[10px] font-bold text-theme-text-muted uppercase tracking-widest">
                                                {{ (int) $booking->start_time->diffInDays($booking->end_time) }} Days Duration
                                            </span>
                                            @if($booking->extension_status === 'approved')
                                                <span class="px-2 py-0.5 bg-amber/10 text-amber text-[8px] font-black rounded-md border border-amber/20 uppercase">EXTENDED</span>
                                            @endif
                                            @if($booking->end_time->isPast())
                                                <span class="px-2 py-0.5 bg-crimson/10 text-crimson text-[8px] font-black rounded-md border border-crimson/20 uppercase">OVERDUE</span>
                                            @endif
                                        </div>
                                    @else
                                        <span class="text-theme-text-muted/40 italic font-bold text-[10px] uppercase tracking-widest">Schedule Not Set</span>
                                    @endif
                                </td>
                                <td class="px-8 py-6">
                                    @php $fine = $booking->calculateFine(); @endphp
                                    @if($fine > 0)
                                        <span class="px-3 py-1 bg-crimson/10 text-crimson border border-crimson/20 text-[10px] font-black uppercase rounded-full shadow-sm flex items-center w-fit">
                                            <span class="w-1.5 h-1.5 rounded-full bg-crimson mr-2 animate-pulse"></span>
                                            NPR {{ $fine }} Fine
                                        </span>
                                    @else
                                        <span class="px-3 py-1 bg-green-500/10 text-green-600 border border-green-200 text-[10px] font-black uppercase rounded-full w-fit flex items-center">
                                            <span class="w-1.5 h-1.5 rounded-full bg-green-500 mr-2"></span>
                                            CLEAR
                                        </span>
                                    @endif
                                </td>
                                <td class="px-8 py-6 text-right">
                                    <div class="flex justify-end gap-3 translate-x-4 opacity-0 group-hover:opacity-100 group-hover:translate-x-0 transition-all duration-300">
                                        @if($booking->extension_requested && $booking->extension_status === 'pending')
                                            <button type="button" 
                                                    @click="window.submitAjax({
                                                        url: '{{ route('admin.extension.approve', $booking) }}',
                                                        onSuccess: (res) => {
                                                            removed = true;
                                                        }
                                                    })"
                                                    title="Approve Extension" class="p-3 bg-amber/10 text-amber border border-amber/20 rounded-xl hover:bg-amber hover:text-white transition shadow-sm active:scale-95">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                            </button>
                                            <button type="button" 
                                                    @click="window.submitAjax({
                                                        url: '{{ route('admin.extension.reject', $booking) }}',
                                                        onSuccess: () => removed = true
                                                    })"
                                                    title="Reject Extension" class="p-3 bg-crimson/5 text-crimson border border-crimson/10 rounded-xl hover:bg-crimson hover:text-white transition shadow-sm active:scale-95">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                                            </button>
                                        @endif

                                        <button type="button" 
                                                @click="window.dispatchEvent(new CustomEvent('open-return-modal', { 
                                                    detail: { 
                                                        booking: {{ json_encode($booking->load('user', 'bookable')) }},
                                                        fineAmount: {{ $booking->calculateFine() }},
                                                        url: '{{ route('admin.bookings.return', $booking) }}'
                                                    } 
                                                }))"
                                                class="px-5 py-2.5 bg-accent-gradient text-white text-[10px] font-black uppercase rounded-xl shadow-btn-primary hover:shadow-btn-primary-hover hover:-translate-y-0.5 transition-all duration-200 active:scale-95">
                                            Return Asset
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="px-8 py-20 text-center">
                                    <div class="flex flex-col items-center justify-center">
                                        <div class="w-20 h-20 bg-theme-accent-subtle border border-theme-border rounded-3xl flex items-center justify-center text-theme-text-muted/30 mb-6 font-sans text-4xl font-bold italic">
                                            H
                                        </div>
                                        <h4 class="text-2xl font-bold text-theme-text-primary tracking-tight mb-2">No active holdings</h4>
                                        <p class="text-[0.9375rem] text-theme-text-muted">All borrowed assets have been successfully returned.</p>
                                    </div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="mt-8">
                {{ $bookings->links('vendor.pagination.tailwind-custom') }}
            </div>
        </div>
    </div>
</div>
@endsection
