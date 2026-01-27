@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900">My Requests</h1>
        <p class="mt-2 text-sm text-gray-600">Track the status of your library and workspace bookings.</p>
    </div>

    @if($bookings->isEmpty())
        <div class="bg-white overflow-hidden shadow-sm rounded-xl p-12 text-center border border-gray-100">
            <div class="w-16 h-16 bg-gray-50 text-gray-400 rounded-full flex items-center justify-center mx-auto mb-4">
                <span class="text-2xl">📋</span>
            </div>
            <h3 class="text-lg font-medium text-gray-900">No requests yet</h3>
            <p class="mt-1 text-gray-500">When you book a seat or a book, it will appear here.</p>
            <div class="mt-6">
                <a href="{{ route('dashboard') }}" class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 transition">
                    Go to Dashboard
                </a>
            </div>
        </div>
    @else
        <div class="bg-white shadow-sm rounded-xl border border-gray-100 overflow-hidden">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50 text-gray-500 text-xs font-semibold uppercase tracking-wider">
                    <tr>
                        <th class="px-6 py-4 text-left">Item / Type</th>
                        <th class="px-6 py-4 text-left">Duration / Date</th>
                        <th class="px-6 py-4 text-left">Status</th>
                        <th class="px-6 py-4 text-left">Requested At</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($bookings as $booking)
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-6 py-4">
                                <div class="flex items-center">
                                    <div class="w-8 h-8 rounded bg-indigo-50 flex items-center justify-center text-sm mr-3">
                                        {{ $booking->bookable_type === 'App\Models\Book' ? '📚' : '🪑' }}
                                    </div>
                                    <div>
                                        <div class="text-sm font-bold text-gray-900">
                                            @if($booking->bookable_type === 'App\Models\Book')
                                                {{ $booking->bookable->title }}
                                            @else
                                                Seat {{ $booking->bookable->seat_number }} ({{ $booking->bookable->table->table_number ?? 'Table' }})
                                            @endif
                                        </div>
                                        <div class="text-xs text-gray-500">
                                            {{ $booking->bookable_type === 'App\Models\Book' ? 'Library Book' : 'Coworking Seat' }}
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-600">
                                @if($booking->start_time)
                                    <div>{{ \Carbon\Carbon::parse($booking->start_time)->format('M d, H:i') }}</div>
                                    <div class="text-xs text-gray-400">to {{ \Carbon\Carbon::parse($booking->end_time)->format('M d, H:i') }}</div>
                                @else
                                    <span class="text-gray-400">N/A</span>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                @php
                                    $statusClasses = [
                                        'pending' => 'bg-amber-100 text-amber-700',
                                        'approved' => 'bg-green-100 text-green-700',
                                        'rejected' => 'bg-red-100 text-red-700',
                                        'cancelled' => 'bg-gray-100 text-gray-600'
                                    ];
                                @endphp
                                <span class="px-2.5 py-1 rounded-full text-xs font-bold uppercase tracking-tight {{ $statusClasses[$booking->status] ?? 'bg-gray-100 text-gray-600' }}">
                                    {{ $booking->status }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-500">
                                {{ $booking->created_at->diffForHumans() }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection
