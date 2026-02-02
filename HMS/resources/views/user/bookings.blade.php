@extends('layouts.user')

@section('title', 'Co-working Space - HMS Platform')

@section('content')
<div class="p-8">
    <div class="max-w-7xl mx-auto">
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-charcoal mb-2">Co-working Space</h1>
            <p class="text-gray-600">Browse real-time table availability for focused personal work spacing.</p>
        </div>

        <!-- Availability Checker -->
        <form method="GET" action="{{ route('user.bookings') }}" class="mb-12 bg-white p-8 rounded-[2rem] shadow-xl shadow-gray-200/40 border border-gray-100 relative overflow-hidden">
            <div class="absolute top-0 right-0 p-4 opacity-5 pointer-events-none">
                <svg class="w-32 h-32 text-amber" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 18c-4.41 0-8-3.59-8-8s3.59-8 8-8 8 3.59 8 8-3.59 8-8 8zm.5-13H11v6l5.25 3.15.75-1.23-4.5-2.67z"/></svg>
            </div>
            
            <div class="relative z-10">
                <h2 class="text-lg font-black text-charcoal uppercase tracking-tighter mb-6 flex items-center gap-2">
                    <svg class="w-5 h-5 text-amber" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    Check Availability
                </h2>
                
                @if(isset($warning))
                <div class="mb-6 p-4 bg-red-50 border border-red-100 rounded-2xl flex items-start gap-3">
                    <svg class="w-5 h-5 text-red-500 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                    <p class="text-xs font-bold text-red-600 leading-relaxed">{{ $warning }}</p>
                </div>
                @endif
                <div class="grid grid-cols-1 md:grid-cols-4 gap-6 items-end">
                    <div class="space-y-2">
                        <label class="text-[10px] font-black text-gray-400 uppercase tracking-widest ml-2">Date</label>
                        <input type="date" name="date" value="{{ $date }}" class="w-full px-5 py-4 bg-jack-grey border-2 border-transparent rounded-2xl font-bold text-charcoal focus:ring-4 focus:ring-amber/10 focus:border-amber transition appearance-none">
                    </div>
                    <div class="space-y-2">
                        <label class="text-[10px] font-black text-gray-400 uppercase tracking-widest ml-2">Start Time</label>
                        <input type="time" name="start_time" value="{{ $startTime }}" class="w-full px-5 py-4 bg-jack-grey border-2 border-transparent rounded-2xl font-bold text-charcoal focus:ring-4 focus:ring-amber/10 focus:border-amber transition appearance-none">
                    </div>
                    <div class="space-y-2">
                        <label class="text-[10px] font-black text-gray-400 uppercase tracking-widest ml-2">Duration</label>
                        <select name="duration" class="w-full px-5 py-4 bg-jack-grey border-2 border-transparent rounded-2xl font-bold text-charcoal focus:ring-4 focus:ring-amber/10 focus:border-amber transition appearance-none">
                            <option value="15" @selected($duration == 15)>15 Minutes</option>
                            <option value="30" @selected($duration == 30)>30 Minutes</option>
                            <option value="60" @selected($duration == 60)>1 Hour</option>
                            <option value="120" @selected($duration == 120)>2 Hours</option>
                            <option value="180" @selected($duration == 180)>3 Hours</option>
                        </select>
                    </div>
                    <button type="submit" class="w-full py-4 bg-charcoal text-white rounded-2xl font-black uppercase tracking-widest hover:bg-amber hover:text-charcoal transition shadow-lg active:scale-95 flex items-center justify-center gap-2">
                        Find Slots
                    </button>
                </div>
            </div>
        </form>


        <!-- Hub Cards Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-2 gap-12" 
             x-data="{ 
                bookingModal: false, 
                selectedSeat: null, 
                selectedTable: null,
                selectedSeatNum: null,
                bookingType: 'seat',
                bookingStep: 1,
                date: '{{ $date }}',
                startTime: '{{ $startTime }}',
                duration: '{{ $duration }}',

                async submitBooking() {
                    let url = this.bookingType === 'table' ? `/tables/${this.selectedTable}/book` : `/seats/${this.selectedSeat}/book`;
                    // Fetch duration from the select element within the same x-data scope if needed, 
                    // or just use this.duration if we x-model it. Let's x-model it for simplicity.
                    
                    try {
                        const response = await fetch(url, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                'Accept': 'application/json',
                                'X-Requested-With': 'XMLHttpRequest'
                            },
                            body: JSON.stringify({
                                date: this.date,
                                start_time: this.startTime,
                                duration: this.duration
                            })
                        });

                        const data = await response.json();

                        if (response.ok) {
                            window.dispatchEvent(new CustomEvent('notify', { 
                                detail: { message: data.success, type: 'success' } 
                            }));
                            this.bookingModal = false;
                        } else {
                            window.dispatchEvent(new CustomEvent('notify', { 
                                detail: { message: data.error || 'Request failed', type: 'error' } 
                            }));
                        }
                    } catch (error) {
                        window.dispatchEvent(new CustomEvent('notify', { 
                            detail: { message: 'Network error. Please try again.', type: 'error' } 
                        }));
                    }
                }
             }">
            @foreach($tables as $table)
            <div class="bg-white rounded-2xl p-8 shadow-sm border border-gray-100 hover:shadow-xl transition-all duration-300">
                <!-- Header -->
                <div class="flex justify-between items-start mb-12">
                    <div>
                        <div class="text-[10px] font-black text-gray-400 uppercase tracking-[0.2em] mb-1">STATION {{ $table->table_number }}</div>
                        <h3 class="text-2xl font-black text-charcoal hover:text-amber cursor-pointer transition" 
                            @click="bookingModal = true; selectedTable = '{{ $table->id }}'; bookingType = 'table'; bookingStep = 1;">
                            HIVE {{ $table->table_number }}
                        </h3>
                    </div>
                </div>

                <!-- Hexagonal Table Layout Visualization -->
                <div class="relative h-64 w-64 mx-auto mb-12 flex items-center justify-center">
                    <!-- The Hexagon Table (SVG) -->
                    <div class="absolute w-40 h-40 flex items-center justify-center z-10 transition-all duration-500 group/hub hover:scale-105 active:scale-95"
                         @click="{{ !($table->is_active ?? true) ? '' : "bookingModal = true; selectedTable = '$table->id'; bookingType = 'table'; selectedSeat = null; bookingStep = 1;" }}">
                        
                        <svg viewBox="0 0 100 100" class="absolute inset-0 w-full h-full drop-shadow-xl transition-transform duration-500 group-hover/hub:scale-110">
                            <!-- Outer Glow / Soft Border -->
                            <path d="M50 5 L89 27.5 L89 72.5 L50 95 L11 72.5 L11 27.5 Z" 
                                  fill="none" 
                                  class="stroke-amber/10" 
                                  stroke-width="12" />
                            
                            <!-- Main Hexagon Body -->
                            <path d="M50 5 L89 27.5 L89 72.5 L50 95 L11 72.5 L11 27.5 Z" 
                                  class="transition-all duration-500 {{ !($table->is_active ?? true) ? 'fill-gray-400 opacity-50' : ($table->is_booked ? 'fill-crimson/20 cursor-pointer' : 'fill-amber cursor-pointer') }}" 
                                  stroke="{{ !($table->is_active ?? true) ? '#9ca3af' : ($table->is_booked ? '#dc2626' : '#b45309') }}"
                                  stroke-width="2.5" />
                            
                            <!-- Inner Technical Detail -->
                            <path d="M50 15 L79 32.5 L79 67.5 L50 85 L21 67.5 L21 32.5 Z" 
                                  fill="none" 
                                  class="{{ !($table->is_active ?? true) ? 'stroke-white/5' : 'stroke-white/20' }}" 
                                  stroke-width="1" />
                        </svg>

                        <!-- Hub Label -->
                        <div class="relative z-20 text-center select-none pointer-events-none transition-all duration-500 group-hover/hub:scale-110"
                             :class="{{ !($table->is_active ?? true) ? 'text-gray-300' : 'text-charcoal' }}">
                            <div class="text-[8px] font-black uppercase tracking-[0.3em] opacity-40 mb-0.5">HUB</div>
                            <div class="text-3xl font-black italic tracking-tighter leading-none">{{ $table->table_number }}</div>
                        </div>

                        <!-- Maintainence/Busy Indicator Tag -->
                        @if(!($table->is_active ?? true))
                        <div class="absolute inset-0 flex items-center justify-center z-30 pointer-events-none">
                            <div class="bg-red-500 text-white text-[9px] font-black px-3 py-1 rounded-full uppercase tracking-widest shadow-xl border-2 border-white animate-pulse">Maintainence</div>
                        </div>
                        @elseif($table->is_booked)
                        <div class="absolute inset-0 flex items-center justify-center z-30 pointer-events-none">
                            <div class="bg-crimson text-white text-[9px] font-black px-3 py-1 rounded-full uppercase tracking-widest shadow-xl border-2 border-white">BUSY</div>
                        </div>
                        @endif
                    </div>
                    
                    <!-- Seats facing the hexagon faces -->
                    @foreach($table->seats as $seat)
                        @php
                            $angles = [0, 60, 120, 180, 240, 300]; 
                            $index = ($seat->seat_number - 1) % 6;
                            $angle = $angles[$index];
                            $radius = 62;
                            $x = 50 + ($radius * cos(deg2rad($angle - 90)));
                            $y = 50 + ($radius * sin(deg2rad($angle - 90)));
                        @endphp
                        <div class="absolute group" style="left: {{ $x }}%; top: {{ $y }}%; transform: translate(-50%, -50%);">
                            <button type="button" 
                                    @click="{{ !($table->is_active ?? true) ? '' : "bookingModal = true; selectedSeat = '$seat->id'; selectedSeatNum = '$seat->seat_number'; selectedTable = '$table->id'; bookingType = 'seat'; bookingStep = 1;" }}"
                                    class="w-12 h-12 rounded-xl border-2 {{ ($seat->is_booked || !($table->is_active ?? true)) ? 'bg-red-500 border-red-600 text-white' : 'bg-green-500/10 border-green-500/30 text-green-500 hover:bg-green-500 hover:text-white' }} shadow-sm flex items-center justify-center text-xs font-black transition-all duration-200"
                                    {{ (!($table->is_active ?? true)) ? 'disabled' : '' }}>
                                S{{ $seat->seat_number }}
                            </button>
                            <div class="absolute -top-10 left-1/2 -translate-x-1/2 bg-charcoal text-white text-[10px] px-2 py-1 rounded opacity-0 group-hover:opacity-100 transition whitespace-nowrap pointer-events-none z-20">
                                {{ !($table->is_active ?? true) ? 'Maintainence' : ($seat->is_booked ? 'BUSY' : 'VACANT') }}
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Footer Stats -->
                <div class="pt-6 border-t border-gray-100 flex justify-between items-center">
                    <div class="flex items-center space-x-2">
                        @if(!($table->is_active ?? true))
                            <span class="text-xs font-bold text-red-500 uppercase tracking-tighter">TABLE FOR MAINTENANCE</span>
                        @else
                            <div class="relative flex h-3 w-3">
                                <span class="animate-ping absolute inline-flex h-full w-full rounded-full {{ $table->seats->where('is_booked', false)->count() > 0 ? 'bg-green-400' : 'bg-red-400' }} opacity-75"></span>
                                <span class="relative inline-flex rounded-full h-3 w-3 {{ $table->seats->where('is_booked', false)->count() > 0 ? 'bg-green-500' : 'bg-red-500' }}"></span>
                            </div>
                            <span class="text-xs font-bold text-gray-600 uppercase tracking-tighter">{{ $table->seats->where('is_booked', false)->count() }}/6 SLOTS VACANT</span>
                        @endif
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
                                <div class="bg-amber/10 border border-amber/30 p-4 rounded-xl mb-8 flex items-center gap-3">
                                    <svg class="w-5 h-5 text-amber-800 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                                    <p class="text-[10px] text-amber-800 font-black leading-relaxed uppercase tracking-tight">
                                        CRITICAL: This operation reserves all 6 working seats.
                                    </p>
                                </div>
                            </template>

                            <button @click="bookingStep = 2" class="w-full py-5 bg-charcoal text-white rounded-2xl font-black uppercase tracking-widest hover:bg-amber transition shadow-xl active:scale-95 group">
                                Continue to Schedule <span class="ml-2 group-hover:translate-x-1 inline-block transition">→</span>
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

                            <div class="space-y-4">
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
                                        <label class="block text-[10px] font-black text-gray-400 mb-2 uppercase">Duration</label>
                                        <select name="duration" x-model="duration" class="w-full px-4 py-4 bg-jack-grey border-none rounded-2xl font-black text-charcoal focus:ring-2 focus:ring-amber transition appearance-none">
                                            <option value="15">15 Mins</option>
                                            <option value="30">30 Mins</option>
                                            <option value="60">1 Hour</option>
                                            <option value="120">2 Hours</option>
                                            <option value="180">3 Hours</option>
                                        </select>
                                    </div>
                                </div>
    
                                <div class="pt-6">
                                    <button type="button" @click="submitBooking()" class="w-full py-5 bg-amber text-charcoal rounded-2xl font-black uppercase tracking-widest hover:bg-charcoal hover:text-white transition shadow-2xl active:scale-95">
                                        Finalize
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection