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
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-12" 
             x-data="{ 
                bookingModal: false, 
                selectedSeat: null, 
                selectedTable: null,
                selectedSeatNum: null,
                bookingType: 'seat',
                bookingStep: 1,
                date: '{{ date('Y-m-d') }}',
                startTime: '09:00',
                endTime: '11:00'
             }">
            @foreach($tables as $table)
            <div class="bg-white rounded-2xl p-8 shadow-sm border border-gray-100 hover:shadow-xl transition-all duration-300">
                <!-- Header -->
                <div class="flex justify-between items-start mb-12">
                    <div>
                        <div class="text-[10px] font-black text-gray-400 uppercase tracking-[0.2em] mb-1">STATION {{ $table->table_number }}</div>
                        <h3 class="text-2xl font-black text-charcoal hover:text-amber cursor-pointer transition" 
                            @click="bookingModal = true; selectedTable = '{{ $table->id }}'; bookingType = 'table'; bookingStep = 1;">
                            Cluster {{ $table->table_number }}
                        </h3>
                    </div>
                    <button class="w-10 h-10 rounded-full bg-jack-grey flex items-center justify-center text-charcoal hover:bg-charcoal hover:text-white transition shadow-inner">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </button>
                </div>

                <!-- Hexagonal Table Layout Visualization -->
                <div class="relative h-64 w-64 mx-auto mb-12 flex items-center justify-center">
                    <!-- The Hexagon Table -->
                    <div class="absolute w-32 h-32 bg-amber shadow-2xl flex items-center justify-center z-10 cursor-pointer hover:scale-105 transition active:scale-95" 
                         @click="bookingModal = true; selectedTable = '{{ $table->id }}'; bookingType = 'table'; selectedSeat = null; bookingStep = 1;"
                         style="clip-path: polygon(25% 0%, 75% 0%, 100% 50%, 75% 100%, 25% 100%, 0% 50%);">
                        <div class="text-charcoal font-black text-xl italic tracking-tighter">{{ $table->table_number }}</div>
                    </div>
                    
                    <!-- Seats facing the hexagon faces -->
                    @foreach($table->seats as $seat)
                        @php
                            $angles = [0, 60, 120, 180, 240, 300]; 
                            $index = ($seat->seat_number - 1) % 6;
                            $angle = $angles[$index];
                            $radius = 80;
                            $x = 50 + ($radius * cos(deg2rad($angle - 90)));
                            $y = 50 + ($radius * sin(deg2rad($angle - 90)));
                        @endphp
                        <div class="absolute group" style="left: {{ $x }}%; top: {{ $y }}%; transform: translate(-50%, -50%);">
                            <button type="button" 
                                    @click="bookingModal = true; selectedSeat = '{{ $seat->id }}'; selectedSeatNum = '{{ $seat->seat_number }}'; selectedTable = '{{ $table->id }}'; bookingType = 'seat'; bookingStep = 1;"
                                    class="w-12 h-12 rounded-xl border-2 {{ $seat->is_booked ? 'bg-red-500 border-red-600 cursor-not-allowed text-white' : 'bg-white border-gray-200 hover:border-charcoal hover:bg-charcoal hover:text-white' }} shadow-sm flex items-center justify-center text-xs font-black transition-all duration-200"
                                    {{ $seat->is_booked ? 'disabled' : '' }}>
                                S{{ $seat->seat_number }}
                            </button>
                            <div class="absolute -top-10 left-1/2 -translate-x-1/2 bg-charcoal text-white text-[10px] px-2 py-1 rounded opacity-0 group-hover:opacity-100 transition whitespace-nowrap pointer-events-none z-20">
                                {{ $seat->is_booked ? 'BUSY' : 'VACANT' }}
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Footer Stats -->
                <div class="pt-6 border-t border-gray-100 flex justify-between items-center">
                    <div class="flex items-center space-x-2">
                        <div class="relative flex h-3 w-3">
                            <span class="animate-ping absolute inline-flex h-full w-full rounded-full {{ $table->seats->where('is_booked', false)->count() > 0 ? 'bg-green-400' : 'bg-red-400' }} opacity-75"></span>
                            <span class="relative inline-flex rounded-full h-3 w-3 {{ $table->seats->where('is_booked', false)->count() > 0 ? 'bg-green-500' : 'bg-red-500' }}"></span>
                        </div>
                        <span class="text-xs font-bold text-gray-600 uppercase tracking-tighter">{{ $table->seats->where('is_booked', false)->count() }}/6 SLOTS VACANT</span>
                    </div>
                </div>
            </div>
            @endforeach

            <!-- Booking Modal -->
            <div x-show="bookingModal" 
                 class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-charcoal/80 backdrop-blur-sm"
                 x-cloak
                 @click.self="bookingModal = false; bookingStep = 1; selectedSeat = null; selectedTable = null;">
                <div class="bg-white rounded-3xl w-full max-w-md overflow-hidden shadow-2xl transform transition-all"
                     x-show="bookingModal"
                     x-transition:enter="ease-out duration-300"
                     x-transition:enter-start="opacity-0 scale-95"
                     x-transition:enter-end="opacity-100 scale-100"
                     x-transition:leave="ease-in duration-200"
                     x-transition:leave-start="opacity-100 scale-100"
                     x-transition:leave-end="opacity-0 scale-95">
                    
                    <div class="p-8">
                        <!-- Step 1: Selection Confirmation -->
                        <div x-show="bookingStep === 1">
                            <div class="flex justify-between items-center mb-8">
                                <h3 class="text-3xl font-black text-charcoal tracking-tighter">Reservation</h3>
                                <button @click="bookingModal = false" class="text-gray-400 hover:text-charcoal transition">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                                </button>
                            </div>

                            <div class="bg-jack-grey rounded-2xl p-6 mb-8 text-center border border-gray-100">
                                <div class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2">Selected Resource</div>
                                <div class="text-2xl font-black text-charcoal">
                                    <span x-text="bookingType === 'table' ? 'Full Cluster Hub' : 'Dedicated Station'"></span>
                                </div>
                                <div class="mt-4 flex justify-center items-center gap-3">
                                    <span class="px-3 py-1 bg-amber text-charcoal text-[10px] font-black rounded-full" x-text="bookingType === 'table' ? 'CLUSTER HUB' : 'STATION S' + selectedSeatNum"></span>
                                    <span class="text-gray-300 font-bold">/</span>
                                    <span class="text-xs font-bold text-gray-500 uppercase tracking-widest">Ready for Booking</span>
                                </div>
                            </div>

                            <template x-if="bookingType === 'table'">
                                <div class="bg-amber/10 border border-amber/30 p-4 rounded-xl mb-8">
                                    <p class="text-[10px] text-amber-800 font-black leading-relaxed uppercase tracking-tight text-center">
                                        ⚠️ WARNING: This covers all 6 seats.
                                    </p>
                                </div>
                            </template>

                            <button @click="bookingStep = 2" class="w-full py-5 bg-charcoal text-white rounded-2xl font-black uppercase tracking-widest hover:bg-amber transition shadow-xl active:scale-95 group">
                                Select Schedule <span class="ml-2 group-hover:translate-x-1 inline-block transition">→</span>
                            </button>
                        </div>

                        <!-- Step 2: Date & Time Picker -->
                        <div x-show="bookingStep === 2" x-transition>
                            <div class="flex justify-between items-center mb-6">
                                <button @click="bookingStep = 1" class="text-gray-400 hover:text-charcoal transition flex items-center gap-2 text-xs font-black uppercase">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
                                    Back
                                </button>
                                <h3 class="text-xl font-black text-charcoal uppercase tracking-tighter">Schedule</h3>
                                <button @click="bookingModal = false" class="text-gray-400 hover:text-charcoal transition">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                                </button>
                            </div>

                            <form :action="bookingType === 'table' ? '/tables/' + selectedTable + '/book' : '/seats/' + selectedSeat + '/book'" method="POST" class="space-y-4">
                                @csrf
                                <div>
                                    <label class="block text-[10px] font-black text-gray-400 mb-2 uppercase">Date</label>
                                    <input type="date" name="date" x-model="date" class="w-full px-4 py-4 bg-jack-grey border-none rounded-2xl font-black text-charcoal focus:ring-2 focus:ring-amber transition">
                                </div>
    
                                <div class="grid grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-[10px] font-black text-gray-400 mb-2 uppercase">Start</label>
                                        <input type="time" name="start_time" x-model="startTime" class="w-full px-4 py-4 bg-jack-grey border-none rounded-2xl font-black text-charcoal focus:ring-2 focus:ring-amber transition">
                                    </div>
                                    <div>
                                        <label class="block text-[10px] font-black text-gray-400 mb-2 uppercase">End</label>
                                        <input type="time" name="end_time" x-model="endTime" class="w-full px-4 py-4 bg-jack-grey border-none rounded-2xl font-black text-charcoal focus:ring-2 focus:ring-amber transition">
                                    </div>
                                </div>
    
                                <div class="pt-6">
                                    <button type="submit" class="w-full py-5 bg-amber text-charcoal rounded-2xl font-black uppercase tracking-widest hover:bg-charcoal hover:text-white transition shadow-2xl active:scale-95">
                                        Finalize
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection