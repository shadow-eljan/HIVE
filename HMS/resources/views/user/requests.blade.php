    @extends('layouts.user')

@section('title', 'My Requests - HMS Platform')

@section('content')
<div class="p-8">
    <div class="max-w-7xl mx-auto">
        <h1 class="text-3xl font-bold text-charcoal mb-8">My Booking Requests</h1>

<div x-data="{ 
    search: '', 
    typeFilter: '', 
    statusFilter: '',
    bookings: [
        @foreach($bookings as $booking)
        {
            id: 'B-{{ $booking->id }}',
            title: '@php
                if ($booking->bookable_type === "App\\Models\\Seat") {
                     $tableNum = $booking->bookable?->table?->table_number ?? "?";
                     $seatNum = $booking->bookable?->seat_number ?? "?";
                     echo "Cluster " . $tableNum . " - Station " . $seatNum;
                } elseif ($booking->bookable_type === "App\\Models\\CoworkingTable") {
                     echo "Entire Cluster Hub " . ($booking->bookable?->table_number ?? "?");
                } else {
                     echo addslashes($booking->bookable?->title ?? "Deleted Item");
                }
            @endphp',
            type: '{{ in_array($booking->bookable_type, [\App\Models\Seat::class, \App\Models\CoworkingTable::class]) ? 'Workspace' : 'Library' }}',
            date: '{{ $booking->bookable_type === "App\\Models\\Book" ? \Carbon\Carbon::parse($booking->start_time)->format("M d") . " - " . \Carbon\Carbon::parse($booking->end_time)->format("M d, Y") : \Carbon\Carbon::parse($booking->start_time)->format("M d, Y") }}',
            time: '{{ $booking->bookable_type === "App\\Models\\Book" ? (int)\Carbon\Carbon::parse($booking->start_time)->diffInDays(\Carbon\Carbon::parse($booking->end_time)) . " Days" : \Carbon\Carbon::parse($booking->start_time)->format("H:i") . " - " . \Carbon\Carbon::parse($booking->end_time)->format("H:i") }}',
            status: '{{ $booking->status }}',
            statusLabel: '{{ strtoupper($booking->status) }}'
        },
        @endforeach
    ],
    get filteredBookings() {
        return this.bookings.filter(b => {
            const matchesSearch = b.title.toLowerCase().includes(this.search.toLowerCase()) || b.id.toLowerCase().includes(this.search.toLowerCase());
            const matchesType = !this.typeFilter || b.type === this.typeFilter;
            const matchesStatus = !this.statusFilter || b.status === this.statusFilter;
            return matchesSearch && matchesType && matchesStatus;
        });
    }
}">
    <!-- Filters Header -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-8">
        <div class="col-span-1 md:col-span-2">
            <input type="text" x-model="search" placeholder="Search by ID or Item..." 
                   class="w-full px-6 py-4 bg-white border border-gray-100 rounded-2xl shadow-sm focus:ring-2 focus:ring-amber outline-none font-medium transition">
        </div>
        <div>
            <select x-model="typeFilter" class="w-full px-6 py-4 bg-white border border-gray-100 rounded-2xl shadow-sm outline-none font-bold text-charcoal appearance-none">
                <option value="">All Types</option>
                <option value="Workspace">Workspace</option>
                <option value="Library">Library</option>
            </select>
        </div>
        <div>
            <select x-model="statusFilter" class="w-full px-6 py-4 bg-white border border-gray-100 rounded-2xl shadow-sm outline-none font-bold text-charcoal appearance-none">
                <option value="">All Status</option>
                <option value="pending">Pending</option>
                <option value="approved">Approved</option>
                <option value="out">Out</option>
                <option value="rejected">Rejected</option>
            </select>
        </div>
    </div>

    <!-- Table -->
    <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-jack-grey/50 border-b border-gray-100">
                    <tr>
                        <th class="px-8 py-4 text-left text-[10px] font-black text-gray-400 uppercase tracking-widest">Item Details</th>
                        <th class="px-8 py-4 text-left text-[10px] font-black text-gray-400 uppercase tracking-widest">Category</th>
                        <th class="px-8 py-4 text-left text-[10px] font-black text-gray-400 uppercase tracking-widest">Schedule</th>
                        <th class="px-8 py-4 text-right text-[10px] font-black text-gray-400 uppercase tracking-widest">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    <template x-for="booking in filteredBookings" :key="booking.id">
                        <tr class="hover:bg-jack-grey/30 transition">
                            <td class="px-8 py-5">
                                <div class="font-black text-charcoal" x-text="booking.title"></div>
                                <div class="text-[10px] font-black text-gray-400 uppercase tracking-tighter" x-text="'REQ ID: ' + booking.id"></div>
                            </td>
                            <td class="px-8 py-5">
                                <span :class="booking.type === 'Workspace' ? 'bg-amber/20 text-charcoal' : 'bg-charcoal text-white'"
                                      class="px-3 py-1 text-[10px] font-black uppercase rounded-full tracking-widest"
                                      x-text="booking.type"></span>
                            </td>
                            <td class="px-8 py-5">
                                <div class="text-xs font-black text-charcoal" x-text="booking.date"></div>
                                <div class="text-[10px] font-black text-gray-400 uppercase tracking-widest" x-text="booking.time"></div>
                            </td>
                            <td class="px-8 py-5 text-right">
                                <span :class="{
                                    'bg-amber text-charcoal': booking.status === 'pending',
                                    'bg-green-500 text-white': booking.status === 'approved' || booking.status === 'out',
                                    'bg-crimson text-white': booking.status === 'rejected',
                                    'bg-gray-100 text-gray-400': booking.status === 'returned'
                                }" class="px-4 py-1.5 text-[10px] font-black uppercase rounded-full tracking-widest shadow-sm" x-text="booking.statusLabel"></span>
                            </td>
                        </tr>
                    </template>
                    <template x-if="filteredBookings.length === 0">
                        <tr>
                            <td colspan="4" class="px-8 py-16 text-center">
                                <div class="text-gray-300 font-black italic uppercase text-sm">No matching requests found within the last 7 days</div>
                            </td>
                        </tr>
                    </template>
                </tbody>
            </table>
        </div>
    </div>
</div>
    </div>
</div>
@endsection
