@extends('layouts.admin')

@section('title', 'Booking Approvals - HMS Platform')

@section('content')
<div class="p-6 lg:p-10 w-full relative">
    {{-- Hexagon Pattern Overlay --}}
    <div class="fixed inset-0 pointer-events-none z-0" 
         style="background-image: url('{{ asset('images/hexagon-pattern.png') }}'); 
                background-repeat: repeat; 
                background-size: 750px; 
                opacity: 0.085;"></div>

    <div class="max-w-7xl mx-auto relative z-10">
        <div class="flex justify-between items-end mb-10">
            <div>
                <h1 class="font-display text-4xl font-bold text-theme-text-primary tracking-tight mb-2">Booking Approvals</h1>
                <p class="text-sm text-theme-text-muted">Review pending requests and manage physical asset handovers.</p>
            </div>
            <a href="{{ route('admin.export.bookings') }}" class="px-6 py-2.5 bg-accent-gradient text-white rounded-full text-sm font-medium border-[1.5px] border-amber shadow-btn-primary ring-4 ring-amber/5 hover:-translate-y-1 hover:shadow-btn-primary-hover transition-all duration-300 ease-in-out active:scale-95 inline-flex items-center gap-2 group">
                <svg class="w-4 h-4 transition-transform group-hover:scale-110" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M9 19l3 3m0 0l3-3m-3 3V10"></path></svg>
                Export CSV
            </a>
        </div>

        <div class="bg-theme-surface rounded-[2.5rem] shadow-sm border border-theme-border overflow-hidden">
            <!-- Search & Filter -->
            <div class="p-8 bg-theme-accent-subtle/30 border-b border-theme-border">
                <form action="{{ request()->url() }}" method="GET" class="flex flex-col md:flex-row gap-6 items-center justify-between">
                    <div class="flex-1 w-full max-w-xl relative group">
                        <div class="absolute left-6 top-1/2 -translate-y-1/2 text-theme-text-muted group-focus-within:text-amber transition-colors">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                        </div>
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Search by user name or ID..." 
                               class="w-full pl-16 pr-8 py-4 bg-theme-surface border border-theme-border rounded-2xl focus:ring-2 focus:ring-amber focus:border-amber focus:outline-none text-theme-text-primary font-medium placeholder:text-theme-text-muted/50 transition-all text-sm">
                    </div>
                    
                    <div class="flex flex-wrap md:flex-nowrap gap-4 w-full md:w-auto items-center">
                        <div class="relative flex-1 md:flex-none">
                            <select name="type" class="w-full px-6 py-4 border border-theme-border bg-theme-surface rounded-2xl text-xs font-bold uppercase tracking-widest focus:ring-2 focus:ring-amber focus:border-amber focus:outline-none shadow-sm min-w-[160px] text-theme-text-muted cursor-pointer transition-all appearance-none">
                                <option value="">TYPE: ALL</option>
                                <option value="seat" {{ request('type') == 'seat' ? 'selected' : '' }}>SEATS</option>
                                <option value="coworking_table" {{ request('type') == 'coworking_table' ? 'selected' : '' }}>TABLES</option>
                                <option value="book" {{ request('type') == 'book' ? 'selected' : '' }}>BOOKS</option>
                            </select>
                            <div class="absolute right-6 top-1/2 -translate-y-1/2 pointer-events-none text-theme-text-muted">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                            </div>
                        </div>

                        <div class="relative flex-1 md:flex-none">
                            <select name="status" class="w-full px-6 py-4 border border-theme-border bg-theme-surface rounded-2xl text-xs font-bold uppercase tracking-widest focus:ring-2 focus:ring-amber focus:border-amber focus:outline-none shadow-sm min-w-[160px] text-theme-text-muted cursor-pointer transition-all appearance-none">
                                <option value="">STATUS: ALL</option>
                                <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>PENDING</option>
                                <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>APPROVED</option>
                                <option value="handover_pending" {{ request('status') == 'handover_pending' ? 'selected' : '' }}>HANDOVER PENDING</option>
                                <option value="out" {{ request('status') == 'out' ? 'selected' : '' }}>OUT</option>
                                <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>REJECTED</option>
                            </select>
                            <div class="absolute right-6 top-1/2 -translate-y-1/2 pointer-events-none text-theme-text-muted">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                            </div>
                        </div>

                        <div class="flex gap-2">
                            <button type="submit" class="px-6 py-4 bg-theme-surface text-theme-text-muted border border-theme-border rounded-2xl text-[10px] font-bold uppercase tracking-widest hover:border-amber hover:text-amber transition-all shadow-sm active:scale-95 flex items-center gap-2">
                                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/></svg>
                                Search
                            </button>
                            @if(request()->anyFilled(['search', 'type', 'status']))
                                <a href="{{ request()->url() }}" class="p-4 bg-theme-bg border border-theme-border text-theme-text-muted hover:text-crimson rounded-2xl hover:bg-red-50 transition-all flex items-center justify-center shadow-sm">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"></path></svg>
                                </a>
                            @endif
                        </div>
                    </div>
                </form>
            </div>

            <!-- Table -->
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-theme-bg/50">
                        <tr>
                            <th class="px-8 py-5 text-left text-[10px] font-black text-theme-text-muted uppercase tracking-widest">User Details</th>
                            <th class="px-8 py-5 text-left text-[10px] font-black text-theme-text-muted uppercase tracking-widest">Asset Allocated</th>
                            <th class="px-8 py-5 text-left text-[10px] font-black text-theme-text-muted uppercase tracking-widest">Schedule Period</th>
                            <th class="px-8 py-5 text-left text-[10px] font-black text-theme-text-muted uppercase tracking-widest">Status</th>
                            <th class="px-8 py-5 text-right text-[10px] font-black text-theme-text-muted uppercase tracking-widest">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-theme-border/50">
                        @foreach($bookings ?? [] as $booking)
                        <tr class="hover:bg-[rgba(255,249,230,0.3)] transition-all group">
                            <td class="px-8 py-6">
                                <div class="font-bold text-theme-text-primary transition-colors group-hover:text-amber text-lg leading-tight">{{ $booking->user->name }}</div>
                                <div class="text-[10px] font-bold text-theme-text-muted uppercase mt-1 tracking-wider whitespace-nowrap">UID: {{ $booking->user->id }}</div>
                            </td>
                            <td class="px-8 py-6">
                                <span class="px-3 py-1 bg-theme-bg border border-theme-border text-theme-text-muted text-[10px] font-bold uppercase rounded-lg tracking-wider">
                                    {{ str_replace('App\\Models\\', '', $booking->bookable_type) }}
                                </span>
                                <div class="text-xs font-semibold text-theme-text-secondary mt-2 tracking-tight">
                                    @if($booking->bookable)
                                        @if($booking->bookable_type === 'App\\Models\\Seat')
                                            SEAT {{ $booking->bookable->seat_number }} (TABLE T{{ $booking->bookable->table->table_number ?? '?' }})
                                        @elseif($booking->bookable_type === 'App\\Models\\CoworkingTable')
                                            TABLE T{{ $booking->bookable->table_number }}
                                        @else
                                            {{ $booking->bookable->title ?? 'UNREGISTERED' }}
                                        @endif
                                    @else
                                        <span class="text-crimson italic">DELETED RESOURCE</span>
                                    @endif
                                </div>
                            </td>
                            <td class="px-8 py-6">
                                <div class="text-xs font-bold text-theme-text-primary">
                                    @if($booking->bookable_type === 'App\\Models\\Book')
                                        {{ \Carbon\Carbon::parse($booking->start_time)->format('M d') }} 
                                        <span class="text-theme-text-muted mx-1">-</span> 
                                        {{ \Carbon\Carbon::parse($booking->end_time)->format('M d') }}
                                    @else
                                        {{ \Carbon\Carbon::parse($booking->start_time)->format('M d, H:i') }}
                                    @endif
                                </div>
                                <div class="text-[10px] font-bold text-theme-text-muted uppercase mt-1 tracking-widest">
                                    @if($booking->bookable_type === 'App\\Models\\Book')
                                        {{ (int) \Carbon\Carbon::parse($booking->start_time)->diffInDays(\Carbon\Carbon::parse($booking->end_time)) }} DAYS
                                    @else
                                        THRU {{ \Carbon\Carbon::parse($booking->end_time)->format('H:i') }}
                                    @endif
                                </div>
                            </td>
                            <td class="px-8 py-6">
                                @php
                                    $statusColors = [
                                        'pending' => 'bg-amber/10 text-amber border border-amber/20 shadow-sm',
                                        'approved' => 'bg-green-500/10 text-green-600 border border-green-200 shadow-md',
                                        'handover_pending' => 'bg-theme-accent-bg text-theme-accent-text border border-theme-accent-text shadow-lg animate-pulse',
                                        'out' => 'bg-charcoal text-white shadow-lg',
                                        'rejected' => 'bg-crimson/10 text-crimson border border-crimson/20',
                                    ];
                                @endphp
                                <span class="px-3 py-1.5 text-[10px] font-black uppercase rounded-lg tracking-wider whitespace-nowrap {{ $statusColors[$booking->status] ?? 'bg-gray-100' }}">
                                    {{ str_replace('_', ' ', $booking->status) }}
                                </span>
                            </td>
                            <td class="px-8 py-6 text-right">
                                <div class="flex justify-end gap-3 opacity-0 group-hover:opacity-100 transition-all duration-300 translate-x-2 group-hover:translate-x-0">
                                    @if($booking->status === 'pending')
                                        <button type="button" 
                                                @click="window.submitAjax({
                                                    url: '{{ route('admin.bookings.approve', $booking) }}',
                                                    onSuccess: () => setTimeout(() => window.location.reload(), 1000)
                                                })"
                                                title="Approve Request" class="w-10 h-10 flex items-center justify-center bg-green-500 text-white rounded-xl hover:bg-green-600 transition shadow-md active:scale-95">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                        </button>
                                        <button type="button" 
                                                @click="window.submitAjax({
                                                    url: '{{ route('admin.bookings.reject', $booking) }}',
                                                    onSuccess: () => setTimeout(() => window.location.reload(), 1000),
                                                    confirmText: 'Are you sure you want to reject this booking?',
                                                    confirmType: 'danger'
                                                })"
                                                title="Reject Request" class="w-10 h-10 flex items-center justify-center bg-crimson text-white rounded-xl hover:bg-red-700 transition shadow-md active:scale-95">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                                        </button>
                                    @elseif($booking->status === 'handover_pending')
                                        <button type="button" 
                                                @click="window.submitAjax({
                                                    url: '{{ route('admin.bookings.handover', $booking) }}',
                                                    onSuccess: () => setTimeout(() => window.location.reload(), 1000)
                                                })"
                                                class="px-6 py-3 bg-accent-gradient text-white text-[10px] font-black uppercase rounded-full hover:shadow-btn-primary-hover hover:-translate-y-1 transition-all duration-300 shadow-btn-primary active:scale-95 tracking-widest whitespace-nowrap">
                                            Confirm Handover
                                        </button>
                                    @elseif($booking->extension_requested && $booking->extension_status === 'pending')
                                        <button type="button" 
                                                @click="window.submitAjax({
                                                    url: '{{ route('admin.extension.approve', $booking) }}',
                                                    onSuccess: () => setTimeout(() => window.location.reload(), 1000)
                                                })"
                                                title="Approve Extension" class="w-10 h-10 flex items-center justify-center bg-amber text-charcoal rounded-xl hover:bg-amber-dark transition shadow-md active:scale-95">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                        </button>
                                        <button type="button" 
                                                @click="window.submitAjax({
                                                    url: '{{ route('admin.extension.reject', $booking) }}',
                                                    onSuccess: () => setTimeout(() => window.location.reload(), 1000)
                                                })"
                                                title="Reject Extension" class="w-10 h-10 flex items-center justify-center bg-theme-bg text-theme-text-muted border border-theme-border rounded-xl hover:bg-gray-100 transition shadow-sm active:scale-95">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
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
        <div class="mt-8">
            {{ $bookings->appends(request()->query())->links('vendor.pagination.tailwind-custom') }}
        </div>
    </div>
</div>
@endsection