@extends('layouts.user')

@section('title', 'Co-working Tables - HMS Platform')

@section('content')
<div class="p-8">
    <div class="max-w-7xl mx-auto">
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-charcoal mb-2">Co-working Space</h1>
            <p class="text-gray-600">Browse real-time table availability for focused personal work clusters.</p>
        </div>

        <!-- Filter Buttons -->
        <div class="flex space-x-3 mb-8">
            <button class="px-5 py-2.5 bg-charcoal text-white rounded-lg text-sm font-medium">FREE</button>
            <button class="px-5 py-2.5 border-2 border-gray-300 text-charcoal rounded-lg text-sm font-medium hover:bg-gray-50">BUSY</button>
            <button class="px-5 py-2.5 border-2 border-gray-300 text-charcoal rounded-lg text-sm font-medium hover:bg-gray-50">BLOCK</button>
        </div>

        <!-- Hub Cards Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach([
                ['station' => 'H1', 'name' => 'Alpha Cluster', 'available' => 4],
                ['station' => 'H2', 'name' => 'Beta Cluster', 'available' => 4],
                ['station' => 'H3', 'name' => 'Gamma Cluster', 'available' => 4],
            ] as $hub)
            <div class="bg-white rounded-xl border-2 border-gray-200 hover:border-blue-500 transition cursor-pointer overflow-hidden">
                <div class="p-6">
                    <!-- Header -->
                    <div class="flex justify-between items-start mb-4">
                        <div>
                            <div class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">Station {{ $hub['station'] }}</div>
                            <h3 class="text-xl font-bold text-charcoal">{{ $hub['name'] }}</h3>
                        </div>
                        <span class="px-3 py-1 text-xs font-bold bg-blue-100 text-blue-700 rounded">{{ $hub['station'] }}</span>
                    </div>

                    <!-- Seat Layout Visualization -->
                    <div class="relative h-48 bg-gray-50 rounded-lg mb-4 border border-gray-200">
                        <!-- Center Table -->
                        <div class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2">
                            <div class="bg-blue-200 rounded-lg px-4 py-2 text-center">
                                <div class="text-xs font-semibold text-blue-800">TABLE</div>
                                <div class="text-sm font-bold text-blue-900">{{ $hub['station'] }}</div>
                            </div>
                        </div>
                        
                        <!-- Seats -->
                        <div class="absolute top-4 left-1/2 transform -translate-x-1/2 w-8 h-8 bg-gray-300 rounded-full flex items-center justify-center text-xs font-medium">S1</div>
                        <div class="absolute top-1/2 left-4 transform -translate-y-1/2 w-8 h-8 bg-gray-300 rounded-full flex items-center justify-center text-xs font-medium">S2</div>
                        <div class="absolute bottom-8 left-8 w-8 h-8 bg-gray-300 rounded-full flex items-center justify-center text-xs font-medium">S3</div>
                        <div class="absolute bottom-4 left-1/2 transform -translate-x-1/2 w-8 h-8 bg-gray-300 rounded-full flex items-center justify-center text-xs font-medium">S4</div>
                        <div class="absolute bottom-8 right-8 w-8 h-8 bg-gray-300 rounded-full flex items-center justify-center text-xs font-medium">S5</div>
                        <div class="absolute top-1/2 right-4 transform -translate-y-1/2 w-8 h-8 bg-gray-300 rounded-full flex items-center justify-center text-xs font-medium">S6</div>
                    </div>

                    <!-- Footer -->
                    <div class="flex justify-between items-center">
                        <div class="flex items-center space-x-2 text-sm">
                            <span class="w-2 h-2 bg-green-500 rounded-full"></span>
                            <span class="text-green-600 font-medium">{{ $hub['available'] }}/6 AVAILABLE</span>
                        </div>
                        <button class="text-sm text-blue-600 font-medium hover:underline">DETAILS</button>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>
@endsection