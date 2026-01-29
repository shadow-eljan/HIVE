@extends('layouts.admin')

@section('title', 'Booking Approvals - HMS Platform')

@section('content')
<div class="p-8">
    <div class="max-w-7xl mx-auto">
        <div class="flex justify-between items-end mb-12">
            <div>
                <h1 class="text-4xl font-black text-charcoal tracking-tighter mb-2">Booking Approvals</h1>
                <p class="text-gray-500 font-medium italic">Review pending requests and manage physical asset handovers.</p>
            </div>
            <a href="{{ route('admin.export.bookings') }}" class="px-8 py-4 bg-charcoal text-white rounded-2xl text-[10px] font-black uppercase tracking-widest hover:bg-amber hover:text-charcoal transition shadow-xl flex items-center">
                <svg class="w-4 h-4 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M9 19l3 3m0 0l3-3m-3 3V10"></path></svg>
                Export History CSV
            </a>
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
                        <tr class="hover:bg-jack-grey/30 transition group">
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
                                    {{ \Carbon\Carbon::parse($booking->start_time)->format('M d, H:i') }}
                                </div>
                                <div class="text-[10px] font-bold text-gray-400">
                                    THRU {{ \Carbon\Carbon::parse($booking->end_time)->format('H:i') }}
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
                                        <form action="{{ route('admin.bookings.approve', $booking) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="p-3 bg-green-500 text-white rounded-2xl hover:bg-green-600 transition shadow-lg active:scale-95">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                            </button>
                                        </form>
                                        <form action="{{ route('admin.bookings.reject', $booking) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="p-3 bg-crimson text-white rounded-2xl hover:bg-red-700 transition shadow-lg active:scale-95">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                                            </button>
                                        </form>
                                    @elseif($booking->status === 'handover_pending')
                                        <form action="{{ route('admin.bookings.handover', $booking) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="px-5 py-3 bg-charcoal text-white text-[10px] font-black uppercase rounded-2xl hover:bg-amber hover:text-charcoal transition shadow-2xl active:scale-95">
                                                Confirm Handover
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection