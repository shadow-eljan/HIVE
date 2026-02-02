@extends('layouts.admin')

@section('title', 'Member Activity History - HMS Platform')

@section('content')
<div class="p-8">
    <div class="max-w-7xl mx-auto">
        <div class="mb-8 flex items-center gap-4">
            <a href="{{ route('admin.members') }}" class="w-10 h-10 bg-white rounded-xl shadow-sm flex items-center justify-center text-charcoal hover:bg-amber transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            </a>
            <div>
                <h1 class="text-4xl font-black text-charcoal tracking-tighter">Activity History</h1>
                <p class="text-gray-500 font-medium tracking-tight">Viewing platform interactions for <span class="text-charcoal font-black">{{ $user->name }}</span></p>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-12">
            <div class="bg-white rounded-3xl p-6 shadow-sm border border-gray-100">
                <div class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2">Total Records</div>
                <div class="text-3xl font-black text-charcoal">{{ $bookings->total() }}</div>
            </div>
            <div class="bg-white rounded-3xl p-6 shadow-sm border border-gray-100">
                <div class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2">Member Since</div>
                <div class="text-3xl font-black text-charcoal text-sm">{{ $user->created_at->format('M d, Y') }}</div>
            </div>
             <div class="bg-white rounded-3xl p-6 shadow-sm border border-gray-100">
                <div class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2">Current Status</div>
                <span class="px-2 py-1 rounded text-[10px] font-black uppercase tracking-widest {{ $user->status !== 'inactive' ? 'bg-green-100 text-green-600' : 'bg-red-100 text-red-600' }}">
                    {{ $user->status ?? 'Active' }}
                </span>
            </div>
        </div>

        <div class="mb-6">
            {{ $bookings->links('vendor.pagination.tailwind-custom') }}
        </div>
        <div class="bg-white rounded-[2.5rem] shadow-sm border border-gray-100 overflow-hidden">
            <table class="w-full">
                <thead class="bg-jack-grey/50 border-b border-gray-100">
                    <tr>
                        <th class="px-8 py-5 text-left text-[10px] font-black text-gray-400 uppercase tracking-widest">Resource Type</th>
                        <th class="px-8 py-5 text-left text-[10px] font-black text-gray-400 uppercase tracking-widest">Resource Name</th>
                        <th class="px-8 py-5 text-left text-[10px] font-black text-gray-400 uppercase tracking-widest">Booking Period</th>
                        <th class="px-8 py-5 text-left text-[10px] font-black text-gray-400 uppercase tracking-widest">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse($bookings as $booking)
                    <tr class="hover:bg-jack-grey/30 transition">
                        <td class="px-8 py-5">
                            <span class="text-[10px] font-black uppercase text-gray-400 tracking-wider">
                                {{ class_basename($booking->bookable_type) }}
                            </span>
                        </td>
                        <td class="px-8 py-5">
                            <div class="font-black text-charcoal">
                                @if($booking->bookable_type === 'App\Models\Book')
                                    {{ $booking->bookable?->title ?? 'N/A' }}
                                @elseif($booking->bookable_type === 'App\Models\Seat')
                                    Seat {{ $booking->bookable?->seat_number ?? '?' }} (Table {{ $booking->bookable?->table?->table_number ?? '?' }})
                                @else
                                    Full Table {{ $booking->bookable?->table_number ?? '?' }}
                                @endif
                            </div>
                        </td>
                        <td class="px-8 py-5">
                            <div class="text-sm font-bold text-gray-500">
                                {{ \Carbon\Carbon::parse($booking->start_time)->format('M d, H:i') }} - 
                                {{ \Carbon\Carbon::parse($booking->end_time)->format('M d, H:i') }}
                            </div>
                        </td>
                        <td class="px-8 py-5">
                            <span class="px-3 py-1 text-[9px] font-black uppercase rounded-full 
                                {{ $booking->status == 'approved' ? 'bg-green-500 text-white' : ($booking->status == 'rejected' ? 'bg-crimson text-white' : 'bg-amber text-charcoal') }}">
                                {{ $booking->status }}
                            </span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="px-8 py-12 text-center text-gray-400 font-bold uppercase italic text-xs">No activity history found for this member</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-8">
            {{ $bookings->links('vendor.pagination.tailwind-custom') }}
        </div>
    </div>
</div>
@endsection
