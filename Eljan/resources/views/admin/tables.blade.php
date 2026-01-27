@extends('layouts.admin')

@section('title', 'Manage Tables - HMS Platform')

@section('content')
<div class="p-8">
    <div class="max-w-7xl mx-auto">
        <!-- Header -->
        <div class="flex justify-between items-center mb-8">
            <h1 class="text-3xl font-bold text-charcoal">Table Status Management</h1>
            <button class="px-4 py-2 bg-charcoal text-white rounded-lg text-sm font-medium hover:bg-opacity-90 transition">
                REFRESH MAP
            </button>
        </div>

        <!-- Hub Tabs -->
        <div class="bg-white rounded-xl shadow-sm mb-6">
            <div class="flex border-b border-gray-200 overflow-x-auto">
                <button class="px-6 py-3 text-sm font-medium text-gray-500 hover:text-charcoal whitespace-nowrap">HUB H1</button>
                <button class="px-6 py-3 text-sm font-medium text-charcoal border-b-2 border-charcoal whitespace-nowrap">HUB H2</button>
                <button class="px-6 py-3 text-sm font-medium text-gray-500 hover:text-charcoal whitespace-nowrap">HUB H3</button>
                <button class="px-6 py-3 text-sm font-medium text-gray-500 hover:text-charcoal whitespace-nowrap">HUB H4</button>
                <button class="px-6 py-3 text-sm font-medium text-gray-500 hover:text-charcoal whitespace-nowrap">HUB H5</button>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Table Layout -->
            <div class="lg:col-span-2 bg-white rounded-xl p-8 shadow-sm">
                <div class="border-2 border-gray-300 rounded-xl p-8">
                    <div class="relative h-96">
                        <!-- Center Table -->
                        <div class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2">
                            <div class="bg-green-100 border-2 border-green-500 rounded-lg px-8 py-6 text-center">
                                <div class="text-xs font-semibold text-green-700 mb-1">TABLE</div>
                                <div class="text-2xl font-bold text-green-800">H2</div>
                            </div>
                        </div>
                        
                        <!-- Seats positioned around table -->
                        <div class="absolute top-8 left-1/2 transform -translate-x-1/2">
                            <div class="w-12 h-12 bg-gray-200 rounded-full flex items-center justify-center text-xs font-medium">S1</div>
                        </div>
                        <div class="absolute top-1/2 left-8 transform -translate-y-1/2">
                            <div class="w-12 h-12 bg-gray-200 rounded-full flex items-center justify-center text-xs font-medium">S2</div>
                        </div>
                        <div class="absolute bottom-16 left-16">
                            <div class="w-12 h-12 bg-gray-200 rounded-full flex items-center justify-center text-xs font-medium">S3</div>
                        </div>
                        <div class="absolute bottom-8 left-1/2 transform -translate-x-1/2">
                            <div class="w-12 h-12 bg-gray-200 rounded-full flex items-center justify-center text-xs font-medium">S4</div>
                        </div>
                        <div class="absolute bottom-16 right-16">
                            <div class="w-12 h-12 bg-gray-200 rounded-full flex items-center justify-center text-xs font-medium">S5</div>
                        </div>
                        <div class="absolute top-1/2 right-8 transform -translate-y-1/2">
                            <div class="w-12 h-12 bg-gray-200 rounded-full flex items-center justify-center text-xs font-medium">S6</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Seat Controls -->
            <div class="space-y-4">
                <div class="text-sm font-medium text-gray-500 mb-4">Individual Seat Telemetry: H2</div>
                
                @foreach([
                    ['seat' => 'S-1', 'status' => 'VACANT', 'available' => true],
                    ['seat' => 'S-2', 'status' => 'LOCKED', 'available' => false],
                    ['seat' => 'S-3', 'status' => 'VACANT', 'available' => true],
                    ['seat' => 'S-4', 'status' => 'VACANT', 'available' => true],
                ] as $seat)
                <div class="bg-white rounded-xl p-4 shadow-sm border border-gray-200">
                    <div class="flex justify-between items-center mb-3">
                        <h3 class="font-bold text-charcoal">Seat {{ $seat['seat'] }}</h3>
                        <span class="w-3 h-3 rounded-full {{ $seat['available'] ? 'bg-green-500' : 'bg-red-500' }}"></span>
                    </div>
                    <div class="text-xs text-gray-500 mb-3">STATUS: {{ $seat['status'] }}</div>
                    <div class="grid grid-cols-2 gap-2 mb-2">
                        <button class="py-1.5 text-xs font-semibold rounded {{ $seat['available'] ? 'bg-green-500 text-white' : 'bg-gray-200 text-gray-400' }}">
                            ENABLE
                        </button>
                        <button class="py-1.5 text-xs font-semibold rounded {{ !$seat['available'] ? 'bg-crimson text-white' : 'bg-gray-200 text-gray-400' }}">
                            DISABLE
                        </button>
                    </div>
                    <div class="text-xs text-gray-400 text-center">FLAG MAINTENANCE</div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection