@extends('layouts.admin')

@section('title', 'Booking Approvals - HMS Platform')

@section('content')
<div class="p-8">
    <div class="max-w-7xl mx-auto">
        <h1 class="text-3xl font-bold text-charcoal mb-8">Booking Approvals</h1>

        <div class="bg-white rounded-xl shadow-sm overflow-hidden">
            <!-- Tabs -->
            <div class="border-b border-gray-200">
                <div class="flex">
                    <button class="px-6 py-4 text-sm font-semibold text-charcoal border-b-2 border-charcoal bg-white">
                        Pending
                    </button>
                    <button class="px-6 py-4 text-sm font-semibold text-gray-500 hover:text-charcoal bg-white">
                        Processed
                    </button>
                </div>
            </div>

            <!-- Table -->
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">User</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Table/Seat</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Date / Slot</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Status</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Review</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach([
                            ['name' => 'Alice Johnson', 'id' => '#M-6767', 'table' => 'HUB H1', 'seat' => 'SEAT S-3', 'date' => 'Oct 29', 'time' => '10:00-14:00'],
                            ['name' => 'Bob Smith', 'id' => '#M-8767', 'table' => 'HUB H3', 'seat' => 'SEAT S-5', 'date' => 'Oct 30', 'time' => '09:00-14:00'],
                            ['name' => 'Rick Grimes', 'id' => '#M-6767', 'table' => 'HUB H2', 'seat' => 'SEAT S-4', 'date' => 'Oct 30', 'time' => '10:00-14:00'],
                            ['name' => 'Rick Grimes', 'id' => '#M-6767', 'table' => 'HUB H1', 'seat' => 'SEAT S-1', 'date' => 'Oct 31', 'time' => '10:00-14:00'],
                            ['name' => 'Rick Grimes', 'id' => '#M-6767', 'table' => 'HUB H1', 'seat' => 'SEAT S-3', 'date' => 'Nov 01', 'time' => '10:00-14:00'],
                        ] as $booking)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4">
                                <div class="font-semibold text-charcoal">{{ $booking['name'] }}</div>
                                <div class="text-xs text-gray-500">{{ $booking['id'] }}</div>
                            </td>
                            <td class="px-6 py-4">
                                <span class="inline-block bg-charcoal text-white text-xs font-medium px-3 py-1 rounded-full">
                                    {{ $booking['table'] }}
                                </span>
                                <div class="text-xs text-gray-500 mt-1">{{ $booking['seat'] }}</div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="font-medium text-charcoal">{{ $booking['date'] }}</div>
                                <div class="text-xs text-gray-500">{{ $booking['time'] }}</div>
                            </td>
                            <td class="px-6 py-4">
                                <span class="inline-flex items-center px-3 py-1 text-xs font-semibold bg-yellow-100 text-yellow-800 rounded-full">
                                    PENDING APPROVAL
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex space-x-2">
                                    <button class="px-4 py-2 bg-green-500 text-white text-xs font-semibold rounded-lg hover:bg-green-600 transition">
                                        APPROVE
                                    </button>
                                    <button class="px-4 py-2 bg-crimson text-white text-xs font-semibold rounded-lg hover:bg-red-700 transition">
                                        REJECT
                                    </button>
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