@extends('layouts.admin')

@section('title', 'Booking Approvals - HMS Platform')

@section('content')
<div class="p-8">
    <div class="max-w-7xl mx-auto">
        <div class="flex justify-between items-end mb-8">
            <div>
                <h1 class="text-4xl font-black text-charcoal tracking-tighter mb-2">Booking Approvals</h1>
                <p class="text-gray-500 font-medium italic">Review pending requests and manage physical asset handovers.</p>
            </div>
            <a href="{{ route('admin.export.bookings') }}" class="px-8 py-4 bg-charcoal text-white rounded-2xl text-[10px] font-black uppercase tracking-widest hover:bg-amber hover:text-charcoal transition shadow-xl flex items-center">
                <svg class="w-4 h-4 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M9 19l3 3m0 0l3-3m-3 3V10"></path></svg>
                Export History CSV
            </a>
        </div>

        <!-- Search & Filter -->
        <div class="mb-12 bg-white p-2 rounded-3xl shadow-sm border border-gray-100">
            <form action="{{ request()->url() }}" method="GET" class="flex gap-2">
                <div class="flex-1 relative">
                    <svg class="w-5 h-5 absolute left-6 top-1/2 -translate-y-1/2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Search by user name or ID..." class="w-full pl-16 pr-6 py-4 bg-gray-50 border-none rounded-2xl focus:ring-0 focus:bg-white focus:shadow-inner transition font-bold text-charcoal placeholder-gray-400">
                </div>
                <div class="w-64 relative">
                    <select name="type" class="w-full px-6 py-4 bg-gray-50 border-none rounded-2xl focus:ring-0 focus:bg-white focus:shadow-inner transition font-bold text-charcoal appearance-none cursor-pointer">
                        <option value="">All Asset Types</option>
                        <option value="seat" {{ request('type') == 'seat' ? 'selected' : '' }}>Seats</option>
                        <option value="coworking_table" {{ request('type') == 'coworking_table' ? 'selected' : '' }}>Coworking Tables</option>
                        <option value="book" {{ request('type') == 'book' ? 'selected' : '' }}>Books</option>
                    </select>
                    <div class="absolute right-6 top-1/2 -translate-y-1/2 pointer-events-none text-gray-400">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                    </div>
                </div>
                <div class="w-64 relative">
                    <select name="status" class="w-full px-6 py-4 bg-gray-50 border-none rounded-2xl focus:ring-0 focus:bg-white focus:shadow-inner transition font-bold text-charcoal appearance-none cursor-pointer">
                        <option value="">All Statuses</option>
                        <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>Approved</option>
                        <option value="handover_pending" {{ request('status') == 'handover_pending' ? 'selected' : '' }}>Handover Pending</option>
                        <option value="out" {{ request('status') == 'out' ? 'selected' : '' }}>Out</option>
                        <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>Rejected</option>
                    </select>
                    <div class="absolute right-6 top-1/2 -translate-y-1/2 pointer-events-none text-gray-400">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                    </div>
                </div>
                <button type="submit" class="px-8 py-4 bg-charcoal text-white font-black uppercase tracking-widest rounded-2xl hover:bg-amber hover:text-charcoal transition shadow-lg">
                    Search
                </button>
                @if(request()->anyFilled(['search', 'type', 'status']))
                    <a href="{{ request()->url() }}" class="px-6 py-4 bg-gray-50 text-gray-400 hover:text-crimson font-bold rounded-2xl hover:bg-red-50 transition flex items-center justify-center">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </a>
                @endif
            </form>
        </div>

        <div class="mb-6">
            {{ $bookings->appends(request()->query())->links('vendor.pagination.tailwind-custom') }}
        </div>
        <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
            <!-- Table -->
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-jack-grey/50 border-b border-gray-100">
                        <tr>
                            <th class="px-8 py-4 text-left text-[10px] font-black text-gray-400 uppercase tracking-widest">User Details</th>
                            <th class="px-8 py-4 text-left text-[10px] font-black text-gray-400 uppercase tracking-widest">Asset Allocated</th>
                            <th class="px-8 py-4 text-left text-[10px] font-black text-gray-400 uppercase tracking-widest">Schedule Period</th>
                            <th class="px-8 py-4 text-left text-[10px] font-black text-gray-400 uppercase tracking-widest">Status</th>
                            <th class="px-8 py-4 text-right text-[10px] font-black text-gray-400 uppercase tracking-widest">Life-cycle Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @foreach($bookings ?? [] as $booking)
                        <tr class="hover:bg-jack-grey/30 transition group" x-data="{ removed: false }" x-show="!removed" x-transition:leave="transition ease-in duration-300" x-transition:leave-start="opacity-100 scale-100" x-transition:leave-end="opacity-0 scale-95">
                            <td class="px-8 py-6">
                                <div class="font-black text-charcoal transition-colors group-hover:text-amber">{{ $booking->user->name }}</div>
                                <div class="text-[10px] font-extrabold text-gray-400 uppercase">SYS UID: {{ $booking->user->id }}</div>
                            </td>
                            <td class="px-8 py-6">
                                <span class="px-3 py-1 bg-charcoal text-white text-[10px] font-black uppercase rounded-full tracking-tighter">
                                    {{ str_replace('App\\Models\\', '', $booking->bookable_type) }}
                                </span>
                                <div class="text-xs font-black text-gray-500 mt-2">
                                    @if($booking->bookable)
                                        @if($booking->bookable_type === 'App\\Models\\Seat')
                                            STATION {{ $booking->bookable->seat_number }} (CLSTR H{{ $booking->bookable->table->table_number ?? '?' }})
                                        @elseif($booking->bookable_type === 'App\\Models\\CoworkingTable')
                                            CLUSTER HUB {{ $booking->bookable->table_number }}
                                        @else
                                            {{ $booking->bookable->title ?? 'UNREGISTERED' }}
                                        @endif
                                    @else
                                        <span class="text-crimson italic">DELETED RESOURCE</span>
                                    @endif
                                </div>
                            </td>
                            <td class="px-8 py-6">
                                <div class="text-xs font-black text-charcoal">
                                    @if($booking->bookable_type === 'App\\Models\\Book')
                                        {{ \Carbon\Carbon::parse($booking->start_time)->format('M d') }} 
                                        <span class="text-gray-400 mx-1">-</span> 
                                        {{ \Carbon\Carbon::parse($booking->end_time)->format('M d') }}
                                    @else
                                        {{ \Carbon\Carbon::parse($booking->start_time)->format('M d, H:i') }}
                                    @endif
                                </div>
                                <div class="text-[10px] font-bold text-gray-400">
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
                                        'pending' => 'bg-amber text-charcoal shadow-sm',
                                        'approved' => 'bg-green-500 text-white shadow-md',
                                        'handover_pending' => 'bg-charcoal text-white border-2 border-amber shadow-lg animate-pulse',
                                        'out' => 'bg-charcoal text-white shadow-lg',
                                        'rejected' => 'bg-crimson text-white',
                                    ];
                                @endphp
                                <span class="px-4 py-2 text-[10px] font-black uppercase rounded-full {{ $statusColors[$booking->status] ?? 'bg-gray-100' }}">
                                    {{ str_replace('_', ' ', $booking->status) }}
                                </span>
                            </td>
                            <td class="px-8 py-6">
                                <div class="flex justify-end gap-3 translate-x-4 opacity-0 group-hover:opacity-100 group-hover:translate-x-0 transition-all duration-300">
                                    @if($booking->status === 'pending')
                                        <button type="button" 
                                                @click="window.submitAjax({
                                                    url: '{{ route('admin.bookings.approve', $booking) }}',
                                                    onSuccess: () => removed = true
                                                })"
                                                title="Approve Request" class="p-3 bg-green-500 text-white rounded-2xl hover:bg-green-600 transition shadow-lg active:scale-95">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                        </button>
                                        <button type="button" 
                                                @click="window.submitAjax({
                                                    url: '{{ route('admin.bookings.reject', $booking) }}',
                                                    onSuccess: () => removed = true,
                                                    confirmText: 'Are you sure you want to reject this booking?'
                                                })"
                                                title="Reject Request" class="p-3 bg-crimson text-white rounded-2xl hover:bg-red-700 transition shadow-lg active:scale-95">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                                        </button>
                                    @elseif($booking->status === 'handover_pending')
                                        <button type="button" 
                                                @click="window.submitAjax({
                                                    url: '{{ route('admin.bookings.handover', $booking) }}',
                                                    onSuccess: () => removed = true
                                                })"
                                                class="px-5 py-3 bg-charcoal text-white text-[10px] font-black uppercase rounded-2xl hover:bg-amber hover:text-charcoal transition shadow-2xl active:scale-95">
                                            Confirm Handover
                                        </button>
                                    @elseif($booking->extension_requested && $booking->extension_status === 'pending')
                                        <button type="button" 
                                                @click="window.submitAjax({
                                                    url: '{{ route('admin.extension.approve', $booking) }}',
                                                    onSuccess: () => removed = true
                                                })"
                                                title="Approve Extension" class="p-3 bg-amber text-charcoal rounded-2xl hover:bg-amber/80 transition shadow-lg active:scale-95">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                        </button>
                                        <button type="button" 
                                                @click="window.submitAjax({
                                                    url: '{{ route('admin.extension.reject', $booking) }}',
                                                    onSuccess: () => removed = true
                                                })"
                                                title="Reject Extension" class="p-3 bg-gray-100 text-gray-400 rounded-2xl hover:bg-gray-200 transition shadow-sm active:scale-95">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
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