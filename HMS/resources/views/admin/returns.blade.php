@extends('layouts.admin')

@section('title', 'Books Returned - HMS Platform')

@section('content')
<div class="p-8">
    <div class="max-w-7xl mx-auto">
        <div class="mb-8">
            <h1 class="text-4xl font-black text-charcoal tracking-tighter mb-2">Books Returned</h1>
            <p class="text-gray-500 font-medium italic">Confirm returns and manage fine collections for late book submissions.</p>
        </div>

        <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-jack-grey/50 border-b border-gray-100">
                        <tr>
                            
                            <th class="px-8 py-4 text-left text-[10px] font-black text-gray-400 uppercase tracking-widest">Member Details</th>
                            <th class="px-8 py-4 text-left text-[10px] font-black text-gray-400 uppercase tracking-widest">Book Title</th>
                            <th class="px-8 py-4 text-left text-[10px] font-black text-gray-400 uppercase tracking-widest">Due Date</th>
                            <th class="px-8 py-4 text-left text-[10px] font-black text-gray-400 uppercase tracking-widest">Calculated Fine</th>
                            <th class="px-8 py-4 text-right text-[10px] font-black text-gray-400 uppercase tracking-widest">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @forelse($bookings as $booking)
                        <tr class="hover:bg-jack-grey/30 transition group">
                            <td class="px-8 py-6">
                                <div class="font-black text-charcoal">{{ $booking->user->name }}</div>
                                <div class="text-[10px] font-extrabold text-gray-400 uppercase">UID: {{ $booking->user->id }}</div>
                            </td>
                            <td class="px-8 py-6">
                                <div class="text-xs font-black text-charcoal">
                                    {{ $booking->bookable->title ?? 'DELETED BOOK' }}
                                </div>
                            </td>
                            <td class="px-8 py-6">
                                @if($booking->start_time && $booking->end_time)
                                    <div class="text-xs font-black text-charcoal">
                                        {{ $booking->start_time->format('M d') }} - {{ $booking->end_time->format('M d, Y') }}
                                    </div>
                                    <div class="text-[10px] font-bold text-gray-400 mt-1 uppercase">
                                        {{ (int) $booking->start_time->diffInDays($booking->end_time) }} Days Duration
                                        @if($booking->extension_status === 'approved')
                                            <span class="text-amber ml-1">(EXTENDED)</span>
                                        @endif
                                        @if($booking->end_time->isPast())
                                            <span class="text-crimson ml-1">(OVERDUE)</span>
                                        @endif
                                    </div>
                                @else
                                    <span class="text-gray-400 italic font-bold">SCHEDULE NOT SET</span>
                                @endif
                            </td>
                            <td class="px-8 py-6">
                                @php $fine = $booking->calculateFine(); @endphp
                                @if($fine > 0)
                                    <span class="px-3 py-1 bg-crimson text-white text-[10px] font-black uppercase rounded-full shadow-md">
                                        NPR {{ $fine }} (LATE)
                                    </span>
                                @else
                                    <span class="px-3 py-1 bg-green-500 text-white text-[10px] font-black uppercase rounded-full">
                                        NO FINE
                                    </span>
                                @endif
                            </td>
                            <td class="px-8 py-6 text-right">
                                <div class="flex justify-end gap-3 translate-x-4 opacity-0 group-hover:opacity-100 group-hover:translate-x-0 transition-all duration-300">
                                    @if($booking->extension_requested && $booking->extension_status === 'pending')
                                        <form action="{{ route('admin.extension.approve', $booking) }}" method="POST">
                                            @csrf
                                            <button type="submit" title="Approve Extension" class="p-3 bg-amber text-charcoal rounded-2xl hover:bg-amber/80 transition shadow-lg active:scale-95">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                            </button>
                                        </form>
                                        <form action="{{ route('admin.extension.reject', $booking) }}" method="POST">
                                            @csrf
                                            <button type="submit" title="Reject Extension" class="p-3 bg-gray-100 text-gray-400 rounded-2xl hover:bg-gray-200 transition shadow-sm active:scale-95">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                                            </button>
                                        </form>
                                    @endif

                                    <form action="{{ route('admin.bookings.return', $booking) }}" method="POST" 
                                          @submit.prevent="window.dispatchEvent(new CustomEvent('confirm', { 
                                              detail: { 
                                                  title: 'Confirm Return', 
                                                  message: 'Confirm book return and fine collection of NPR {{ $booking->calculateFine() }}?', 
                                                  confirmText: 'Return Asset',
                                                  onConfirm: () => $el.submit() 
                                              } 
                                          }))">
                                        @csrf
                                        <button type="submit" class="px-6 py-3 bg-charcoal text-white text-[10px] font-black uppercase rounded-2xl hover:bg-amber hover:text-charcoal transition shadow-xl active:scale-95">
                                            Mark as Returned
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="px-8 py-12 text-center">
                                <div class="text-gray-400 font-bold italic">No books currently marked as OUT.</div>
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
@endsection
