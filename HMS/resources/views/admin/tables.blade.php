@extends('layouts.admin')

@section('title', 'Manage Tables - HMS Platform')

@section('content')
<div class="p-8">
    <div class="max-w-7xl mx-auto">
<div class="p-8 h-[calc(100vh-64px)] overflow-hidden" 
     x-data="{ 
        selectedTable: {{ $tables->first()->id ?? 'null' }},
        tables: {{ $tables->toJson() }},
        get currentTable() {
            return this.tables.find(t => t.id === this.selectedTable) || this.tables[0];
        }
     }">
    <div class="flex h-full gap-8">
        <!-- Main Map Area (Left) -->
        <div class="flex-1 bg-white rounded-3xl shadow-sm border border-gray-100 overflow-y-auto p-12 custom-scrollbar">
            <div class="flex justify-between items-center mb-12">
                <div>
                    <h1 class="text-4xl font-black text-charcoal tracking-tighter mb-2">Hub Operations Map</h1>
                    <p class="text-gray-500 font-medium">Real-time floor plan and station telemetry overview.</p>
                </div>
                <div class="flex gap-4">
                    <div class="flex items-center space-x-2 px-4 py-2 bg-jack-grey rounded-full">
                        <span class="w-2 h-2 bg-green-500 rounded-full animate-pulse"></span>
                        <span class="text-[10px] font-black text-gray-500 uppercase tracking-widest">Live Telemetry</span>
                    </div>
                </div>
            </div>

            <!-- Hexagonal Hubs Grid -->
            <div class="grid grid-cols-2 xl:grid-cols-3 gap-16">
                @foreach($tables as $table)
                <div class="relative group cursor-pointer active:scale-95 transition-all duration-300" 
                     @click="selectedTable = {{ $table->id }}">
                    <!-- Background Glow for selection -->
                    <div class="absolute -inset-4 bg-amber/20 rounded-full blur-2xl transition-opacity duration-500" 
                         :class="selectedTable === {{ $table->id }} ? 'opacity-100' : 'opacity-0 pointer-events-none'"></div>
                    
                    <div class="relative flex flex-col items-center">
                        <!-- Hexagon UI -->
                        <div class="w-32 h-32 bg-jack-grey flex items-center justify-center transition-all duration-500 border-2 border-transparent"
                             :class="selectedTable === {{ $table->id }} ? 'bg-amber shadow-2xl scale-110 !border-white' : 'hover:bg-gray-200'"
                             style="clip-path: polygon(25% 0%, 75% 0%, 100% 50%, 75% 100%, 25% 100%, 0% 50%);">
                            <span class="text-2xl font-black italic tracking-tighter"
                                  :class="selectedTable === {{ $table->id }} ? 'text-charcoal' : 'text-gray-400'">H{{ $table->table_number }}</span>
                        </div>
                        
                        <!-- Mini Seat Dots Visualization -->
                        <div class="mt-4 flex gap-1">
                            @foreach($table->seats as $seat)
                            <div class="w-2 h-2 rounded-full {{ $seat->is_booked ? 'bg-red-500' : 'bg-green-500' }} shadow-sm"></div>
                            @endforeach
                        </div>
                        
                        <div class="mt-2 text-[10px] font-black uppercase tracking-widest text-gray-400"
                             :class="selectedTable === {{ $table->id }} ? 'text-charcoal' : ''">Station {{ $table->table_number }}</div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        <!-- Management Sidebar (Right) -->
        <div class="w-96 flex flex-col gap-6">
            <!-- Selected Hub Details -->
            <div class="bg-white rounded-3xl p-8 shadow-sm border border-gray-100 transition-all duration-500"
                 :class="selectedTable ? 'opacity-100 translate-x-0' : 'opacity-50 translate-x-4 pointer-events-none'">
                
                <div class="flex justify-between items-start mb-8">
                    <div>
                        <div class="text-[10px] font-black text-amber uppercase tracking-[0.2em] mb-1">Active Selection</div>
                        <h2 class="text-3xl font-black text-charcoal tracking-tighter" x-text="'Cluster H' + currentTable.table_number"></h2>
                    </div>
                    <div class="bg-jack-grey px-3 py-1 rounded-full text-[10px] font-black text-gray-400 uppercase tracking-widest"
                         x-text="currentTable.seats.length + ' Capacity'"></div>
                </div>

                <!-- Global Actions -->
                <div class="space-y-3 mb-10">
                    <button class="w-full py-4 bg-charcoal text-white rounded-2xl font-black uppercase text-xs tracking-widest hover:bg-amber transition shadow-lg active:scale-95 flex items-center justify-center">
                        <span class="mr-2">🔓</span> Unlock All Seats
                    </button>
                    <button class="w-full py-4 bg-crimson text-white rounded-2xl font-black uppercase text-xs tracking-widest hover:bg-red-700 transition shadow-lg active:scale-95 flex items-center justify-center">
                        <span class="mr-2">🔒</span> Flag Maintenance
                    </button>
                </div>

                <!-- Seat Grid Telemetry -->
                <div class="space-y-4 max-h-[400px] overflow-y-auto pr-2 custom-scrollbar">
                    <div class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-4">Seat Telemetry</div>
                    
                    <template x-for="seat in currentTable.seats" :key="seat.id">
                        <div class="p-4 bg-jack-grey rounded-2xl border border-gray-100 group transition hover:bg-white hover:shadow-md">
                            <div class="flex justify-between items-center">
                                <div class="flex items-center gap-3">
                                    <div :class="seat.is_booked ? 'bg-red-500' : 'bg-green-500'" 
                                         class="w-8 h-8 rounded-xl flex items-center justify-center text-[10px] font-black text-white shadow-sm"
                                         x-text="'S' + seat.seat_number"></div>
                                    <div>
                                        <div class="text-xs font-black text-charcoal" x-text="'Slot ' + seat.seat_number"></div>
                                        <div class="text-[10px] font-black text-gray-400 uppercase tracking-tighter" 
                                             x-text="seat.is_booked ? 'BUSY / ACTIVE' : 'VACANT / STANDBY'"></div>
                                    </div>
                                </div>
                                <div class="flex gap-2" x-data="{ open: false }">
                                    <div class="relative">
                                        <button @click="open = !open" @click.away="open = false"
                                                class="p-2.5 rounded-xl transition-all duration-300 shadow-sm active:scale-95 group/btn"
                                                :class="seat.is_booked ? 'bg-amber text-charcoal hover:bg-charcoal hover:text-white' : 'bg-white text-gray-400 hover:text-charcoal border border-gray-100'">
                                            <svg class="w-4 h-4 transition-transform group-hover/btn:rotate-90" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                            </svg>
                                        </button>

                                        <!-- Dropdown Menu -->
                                        <div x-show="open" 
                                             x-transition:enter="transition ease-out duration-200"
                                             x-transition:enter-start="opacity-0 scale-95 translate-y-2"
                                             x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                                             class="absolute right-0 mt-2 w-48 bg-white rounded-2xl shadow-2xl border border-gray-100 z-50 overflow-hidden">
                                            <div class="p-2 space-y-1">
                                                <div class="px-3 py-2 text-[8px] font-black text-gray-400 uppercase tracking-[0.2em] border-b border-gray-50 mb-1">Set Station Status</div>
                                                
                                                <form :action="'/admin/seats/' + seat.id + '/toggle'" method="POST">
                                                    @csrf
                                                    <button type="submit" 
                                                            class="w-full flex items-center px-4 py-3 rounded-xl text-[10px] font-black uppercase tracking-widest transition"
                                                            :class="!seat.is_booked ? 'bg-amber text-charcoal' : 'text-gray-500 hover:bg-jack-grey'">
                                                        <span class="mr-3 text-sm" :class="!seat.is_booked ? 'opacity-100' : 'opacity-0'">✅</span>
                                                        Available
                                                    </button>
                                                </form>

                                                <form :action="'/admin/seats/' + seat.id + '/toggle'" method="POST">
                                                    @csrf
                                                    <button type="submit" 
                                                            class="w-full flex items-center px-4 py-3 rounded-xl text-[10px] font-black uppercase tracking-widest transition"
                                                            :class="seat.is_booked ? 'bg-charcoal text-white' : 'text-gray-500 hover:bg-jack-grey'">
                                                        <span class="mr-3 text-sm" :class="seat.is_booked ? 'opacity-100' : 'opacity-0'">🔒</span>
                                                        Booked
                                                    </button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </template>
                </div>
            </div>

            <!-- Health Indicator Card -->
            <div class="bg-charcoal rounded-3xl p-8 shadow-2xl text-white">
                <div class="text-[10px] font-black text-amber uppercase tracking-[0.2em] mb-4">System Health</div>
                <div class="flex items-end gap-2 mb-2">
                    <div class="text-4xl font-black italic">98.4<span class="text-xl text-amber">%</span></div>
                </div>
                <div class="text-[10px] font-black text-gray-400 uppercase tracking-widest">Network Consistency</div>
            </div>
        </div>
    </div>
</div>

<style>
.custom-scrollbar::-webkit-scrollbar { width: 6px; }
.custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
.custom-scrollbar::-webkit-scrollbar-thumb { background: #e5e7eb; border-radius: 10px; }
.custom-scrollbar::-webkit-scrollbar-thumb:hover { background: #d1d5db; }
</style>
    </div>
</div>
@endsection