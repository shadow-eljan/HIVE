@extends('layouts.admin')

@section('title', 'Hub Operations - HMS Platform')

@section('content')
<div class="p-8 transition-all duration-300" 
     x-data="{ 
        selectedTable: {{ $tables->first()->id ?? 'null' }},
        tables: {{ $tables->toJson() }},
        hubModal: false,
        deleteHubModal: false,
        editMode: false,
        hubData: { id: null, table_number: '' },
        get currentTable() {
            return this.tables.find(t => t.id === this.selectedTable) || this.tables[0];
        },
        openHubCreate() {
            this.editMode = false;
            this.hubData = { id: null, table_number: '' };
            this.hubModal = true;
        },
        openHubEdit() {
            if (!this.currentTable) return;
            this.editMode = true;
            this.hubData = { id: this.currentTable.id, table_number: this.currentTable.table_number };
            this.hubModal = true;
        },
        triggerHubDelete() {
            if (!this.currentTable) return;
            this.hubData = { id: this.currentTable.id, table_number: this.currentTable.table_number };
            this.deleteHubModal = true;
        }
     }">
    <div class="max-w-[1600px] mx-auto">
        <div class="flex justify-between items-end mb-12">
            <div>
                <h1 class="text-4xl font-black text-charcoal tracking-tighter mb-2">Space Management</h1>
                <p class="text-gray-500 font-medium italic">Review facility occupancy and manage workspace station status.</p>
            </div>
            
            <div class="flex items-center gap-4">
                <div class="px-5 py-2.5 bg-white border border-gray-100 rounded-2xl flex items-center gap-3 shadow-sm">
                    <span class="relative flex h-2 w-2">
                      <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-green-400 opacity-75"></span>
                      <span class="relative inline-flex rounded-full h-2 w-2 bg-green-500"></span>
                    </span>
                    <span class="text-[10px] font-black text-charcoal uppercase tracking-widest">Facility Online</span>
                </div>
                <button @click="openHubCreate()" class="px-8 py-4 bg-charcoal text-white rounded-2xl text-[10px] font-black uppercase tracking-widest hover:bg-amber hover:text-charcoal transition shadow-xl active:scale-95 leading-none">
                    + REGISTER NEW CLUSTER
                </button>
            </div>
        </div>

        <div class="flex h-[calc(100vh-280px)] gap-6">
        <!-- Control Center Map (Left) -->
        <div class="flex-1 bg-white rounded-[2.5rem] shadow-sm border border-gray-100 overflow-y-auto p-8 lg:p-12 custom-scrollbar relative">
            <div class="flex justify-between items-start mb-16">
                <div>
                    <div class="flex items-center gap-2 mb-3">
                        <span class="px-2 py-0.5 bg-jack-grey text-gray-400 text-[9px] font-black uppercase rounded tracking-widest border border-gray-200">Workspace Map View</span>
                        <div class="w-1 h-1 bg-gray-300 rounded-full"></div>
                        <span class="text-[9px] font-bold text-gray-400 uppercase tracking-widest">{{ $tables->count() }} Clusters Configured</span>
                    </div>
                </div>
                <div class="text-[9px] font-bold text-gray-300 uppercase tracking-widest">Node ID: {{ strtoupper(bin2hex(random_bytes(4))) }}</div>
            </div>


            <!-- Hub Cluster Grid -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 py-8">
                @foreach($tables as $table)
                <div class="relative flex flex-col items-center group cursor-pointer" 
                     @click="selectedTable = {{ $table->id }}">
                    
                    <!-- Selective indicator -->
                    <div class="absolute -top-6 transition-all duration-300"
                         :class="selectedTable === {{ $table->id }} ? 'opacity-100 scale-100' : 'opacity-0 scale-50'">
                        <div class="w-1.5 h-1.5 bg-amber rounded-full shadow-[0_0_10px_#FFC007]"></div>
                    </div>

                    <!-- Hexagon Terminal Interface -->
                    <div class="relative w-32 h-32 flex items-center justify-center transition-all duration-700"
                         :class="selectedTable === {{ $table->id }} ? 'rotate-90' : 'group-hover:rotate-12'">
                        
                        <!-- Outer decoration -->
                        <div class="absolute inset-0 border-2 border-jack-grey transition-all duration-500 opacity-0 group-hover:opacity-100 scale-110 rounded-full border-dashed"
                             :class="selectedTable === {{ $table->id }} ? '!opacity-30 !scale-[1.15] !rotate-45' : ''"></div>

                        <!-- Main Hub Body -->
                        <div class="w-full h-full bg-jack-grey flex items-center justify-center transition-all duration-500 border-2 border-transparent relative z-10"
                             :class="selectedTable === {{ $table->id }} ? 'bg-charcoal shadow-2xl scale-110 border-amber/50' : 'hover:bg-gray-200 group-hover:shadow-lg'"
                             style="clip-path: polygon(25% 0%, 75% 0%, 100% 50%, 75% 100%, 25% 100%, 0% 50%);">
                            
                            <!-- Counter Rotation -->
                            <div class="transition-transform duration-700" :class="selectedTable === {{ $table->id }} ? '-rotate-90' : ''">
                                <span class="text-2xl font-black tracking-tighter transition-colors"
                                      :class="selectedTable === {{ $table->id }} ? 'text-amber' : 'text-gray-300 group-hover:text-charcoal'">H{{ $table->table_number }}</span>
                            </div>
                        </div>

                        <!-- Mini Status Lights on Hexagon sides -->
                        @foreach($table->seats as $seat)
                            <div class="absolute w-2 h-2 rounded-full border-2 border-white shadow-sm z-20 transition-all duration-500"
                                 style="
                                    @php
                                        $angle = ($loop->index * 60) - 30;
                                        $dist = 64;
                                        echo "transform: translate(" . ($dist * cos(deg2rad($angle))) . "px, " . ($dist * sin(deg2rad($angle))) . "px);";
                                    @endphp
                                 "
                                 :class="{{ $seat->is_booked ? 'true' : 'false' }} ? 'bg-crimson' : 'bg-green-500'"></div>
                        @endforeach
                    </div>
                    
                    <!-- Labeling -->
                    <div class="mt-8 text-center p-3 rounded-2xl transition-all duration-500"
                         :class="selectedTable === {{ $table->id }} ? 'bg-charcoal text-white shadow-xl scale-110' : ''">
                        <div class="text-[10px] font-black uppercase tracking-[0.2em] transition-colors"
                             :class="selectedTable === {{ $table->id }} ? 'text-amber' : 'text-gray-400 group-hover:text-charcoal'">CLUSTER H{{ $table->table_number }}</div>
                        <div class="mt-1 flex items-center justify-center gap-2">
                             @php $vacantCount = $table->seats->where('is_booked', false)->count(); @endphp
                             <div class="w-1 h-1 rounded-full" :class="selectedTable === {{ $table->id }} ? 'bg-amber' : '{{ $vacantCount > 0 ? 'bg-green-500' : 'bg-crimson' }}'"></div>
                             <span class="text-[9px] font-black uppercase tracking-widest"
                                   :class="selectedTable === {{ $table->id }} ? 'text-white' : 'text-gray-500'">{{ $vacantCount }} VACANT</span>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        <!-- System Management Sidebar (Right) -->
        <div class="w-full lg:w-[400px] xl:w-[450px] shrink-0">
            <!-- Selected Hub Interface -->
            <div class="h-full bg-white rounded-[3rem] shadow-sm border border-gray-100 flex flex-col overflow-hidden relative">
                
                <!-- Empty State -->
                <div x-show="!selectedTable" 
                     x-transition:enter="transition ease-out duration-300"
                     x-transition:enter-start="opacity-0 scale-95"
                     x-transition:enter-end="opacity-100 scale-100"
                     class="absolute inset-0 z-20 flex flex-col items-center justify-center p-12 text-center bg-white">
                    <div class="w-32 h-32 bg-jack-grey rounded-[2.5rem] flex items-center justify-center mb-8 shadow-inner">
                        <svg class="w-12 h-12 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"></path></svg>
                    </div>
                    <h3 class="text-2xl font-black text-charcoal tracking-tighter mb-3">Facility Overview</h3>
                    <p class="text-[10px] font-black text-gray-400 uppercase tracking-[0.2em] leading-loose px-4">
                        Select a workspace cluster from the facility map to initialize specific management protocols.
                    </p>
                </div>

                <!-- Management Console Content -->
                <div x-show="selectedTable" 
                     x-transition:enter="transition ease-out duration-500 delay-100"
                     x-transition:enter-start="opacity-0 translate-x-10"
                     x-transition:enter-end="opacity-100 translate-x-0"
                     class="relative z-10 flex flex-col h-full p-10">
                    
                    <!-- Background visual -->
                    <div class="absolute top-0 right-0 w-64 h-64 bg-amber/5 rounded-full blur-[80px] -mr-32 -mt-32"></div>

                    <div class="relative z-10 flex flex-col h-full">
                        <div class="flex justify-between items-start mb-10">
                            <div>
                                <div class="flex items-center gap-2 mb-2">
                                    <div class="w-1.5 h-1.5 bg-amber rounded-full"></div>
                                    <div class="text-[10px] font-black text-gray-400 uppercase tracking-[0.2em]">Management Console</div>
                                </div>
                                <h2 class="text-3xl font-black text-charcoal tracking-tighter" x-text="'CLUSTER H' + (currentTable ? currentTable.table_number : '')"></h2>
                            </div>
                            <div class="bg-jack-grey border border-gray-100 px-4 py-2 rounded-2xl text-[9px] font-black text-gray-400 uppercase tracking-widest"
                                 x-text="currentTable ? currentTable.seats.length + ' Stations' : ''"></div>
                        </div>

                        <!-- Hub CRUD Actions -->
                        <div class="grid grid-cols-2 gap-3 mb-8">
                            <button @click="openHubEdit()" class="py-4 bg-white border border-gray-200 text-charcoal rounded-2xl font-black uppercase text-[8px] tracking-[0.2em] hover:bg-jack-grey transition-all active:scale-95 flex items-center justify-center gap-2">
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                                Edit ID
                            </button>
                            <button @click="triggerHubDelete()" class="py-4 bg-crimson/5 border border-crimson/10 text-crimson rounded-2xl font-black uppercase text-[8px] tracking-[0.2em] hover:bg-crimson/10 transition-all active:scale-95 flex items-center justify-center gap-2">
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                Retire
                            </button>
                        </div>

                        <!-- Global Override Controls -->
                        <div class="flex gap-3 mb-12">
                            <form :action="currentTable ? `/admin/tables/${currentTable.id}/unlock-all` : '#'" method="POST" class="flex-1">
                                @csrf
                                <button type="submit" class="w-full py-5 bg-amber text-charcoal rounded-[1.5rem] font-black uppercase text-[10px] tracking-widest hover:bg-white transition-all duration-300 shadow-xl active:scale-95 flex items-center justify-center group border border-amber">
                                    <svg class="w-3.5 h-3.5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M8 11V7a4 4 0 118 0m-4 8v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2z"></path></svg>
                                    Unlock
                                </button>
                            </form>
                            <form :action="currentTable ? `/admin/tables/${currentTable.id}/maintenance` : '#'" method="POST" class="flex-1">
                                @csrf
                                <button type="submit" class="w-full py-5 bg-crimson/10 border border-crimson/20 text-crimson rounded-[1.5rem] font-black uppercase text-[10px] tracking-widest hover:bg-crimson hover:text-white transition-all duration-300 active:scale-95 flex items-center justify-center group">
                                    <svg class="w-3.5 h-3.5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                                    Offline
                                </button>
                            </form>
                        </div>

                        <!-- Station Telemetry List -->
                        <div class="flex-1 min-h-0 overflow-hidden flex flex-col">
                            <div class="flex items-center justify-between px-2 mb-6 shrink-0">
                                <h4 class="text-[10px] font-black text-gray-500 uppercase tracking-[0.3em]">Operational Roster</h4>
                                <div class="w-24 h-[1px] bg-gray-100"></div>
                            </div>
                            
                            <div class="flex-1 overflow-y-auto pr-2 custom-scrollbar space-y-3">
                                <template x-for="(seat, index) in (currentTable ? currentTable.seats : [])" :key="seat.id">
                                    <div class="group relative">
                                        <div class="absolute inset-0 bg-jack-grey/50 rounded-2xl opacity-0 group-hover:opacity-100 transition-all duration-300 translate-x-2"></div>
                                        <div class="relative p-4 flex items-center justify-between border border-transparent group-hover:border-gray-100 rounded-2xl transition-all duration-300">
                                            <div class="flex items-center gap-4">
                                                <div :class="seat.is_booked ? 'bg-crimson/10 border-crimson/30 text-crimson' : 'bg-green-500/10 border-green-500/30 text-green-500'" 
                                                     class="w-10 h-10 rounded-xl border flex items-center justify-center font-black transition-all duration-500">
                                                    <span class="text-[10px]" x-text="seat.seat_number"></span>
                                                </div>
                                                <div>
                                                    <div class="text-[11px] font-black text-charcoal uppercase tracking-tight" x-text="'STN S' + seat.seat_number"></div>
                                                    <div class="flex items-center gap-1.5 mt-0.5">
                                                        <div class="w-1 h-1 rounded-full" :class="seat.is_booked ? 'bg-crimson' : 'bg-green-500'"></div>
                                                        <div class="text-[8px] font-black uppercase tracking-widest opacity-60" 
                                                             :class="seat.is_booked ? 'text-crimson' : 'text-green-500'" 
                                                             x-text="seat.is_booked ? 'Occupied' : 'Vacant'"></div>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="flex gap-2" x-data="{ open: false }">
                                                <button @click="open = !open" 
                                                        class="w-9 h-9 rounded-xl flex items-center justify-center transition-all duration-300 border border-gray-100 active:scale-90"
                                                        :class="seat.is_booked ? 'bg-amber text-charcoal border-amber shadow-sm' : 'bg-white text-gray-400 hover:bg-charcoal hover:text-white'">
                                                    <svg class="w-4 h-4" :class="open ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 5v14M5 12h14"></path>
                                                    </svg>
                                                </button>

                                                <!-- Contextual Actions -->
                                                <div x-show="open" 
                                                     @click.away="open = false"
                                                     x-transition:enter="transition ease-out duration-300"
                                                     x-transition:enter-start="opacity-0 translate-x-10"
                                                     x-transition:enter-end="opacity-100 translate-x-0"
                                                     class="absolute right-[65px] flex gap-2 z-50">
                                                    
                                                    <template x-if="seat.is_booked">
                                                        <form :action="'/admin/seats/' + seat.id + '/toggle'" method="POST">
                                                            @csrf
                                                            <button type="submit" 
                                                                    class="px-5 py-2.5 bg-charcoal text-white rounded-xl text-[8px] font-black uppercase tracking-widest shadow-xl border border-charcoal hover:bg-amber hover:text-charcoal transition-all">
                                                                Release Station
                                                            </button>
                                                        </form>
                                                    </template>

                                                    <template x-if="!seat.is_booked">
                                                        <form :action="'/admin/seats/' + seat.id + '/toggle'" method="POST">
                                                            @csrf
                                                            <button type="submit" 
                                                                    class="px-5 py-2.5 bg-amber text-charcoal rounded-xl text-[8px] font-black uppercase tracking-widest shadow-xl border border-amber hover:bg-charcoal hover:text-white transition-all">
                                                                Direct Assign
                                                            </button>
                                                        </form>
                                                    </template>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </template>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Hub Modal -->
    <div x-show="hubModal" 
         class="fixed inset-0 z-[100] flex items-center justify-center p-4 bg-charcoal/90 backdrop-blur-md"
         x-cloak
         @click.self="hubModal = false">
        <div class="bg-white rounded-[3rem] w-full max-w-md overflow-hidden shadow-2xl transform transition-all border border-gray-100"
             x-show="hubModal"
             x-transition:enter="ease-out duration-300"
             x-transition:enter-start="opacity-0 scale-95"
             x-transition:enter-end="opacity-100 scale-100">
            
            <div class="p-12">
                <div class="flex justify-between items-center mb-10">
                    <h3 class="text-3xl font-black text-charcoal tracking-tighter" x-text="editMode ? 'Edit Workspace' : 'Register Workspace'"></h3>
                    <button @click="hubModal = false" class="text-gray-400 hover:text-charcoal transition">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </button>
                </div>

                <form :action="editMode ? '/admin/tables/' + hubData.id : '/admin/tables'" method="POST" class="space-y-6">
                    @csrf
                    <template x-if="editMode">
                        <input type="hidden" name="_method" value="PUT">
                    </template>
                    
                    <div>
                        <label class="block text-[10px] font-black text-gray-400 mb-2 uppercase tracking-widest">Workspace ID (e.g. 01, 02)</label>
                        <div class="relative">
                            <span class="absolute left-6 top-1/2 -translate-y-1/2 text-gray-400 font-black text-lg italic">W</span>
                            <input type="text" name="table_number" x-model="hubData.table_number" required
                                   class="w-full pl-12 pr-6 py-5 bg-jack-grey border-none rounded-2xl font-black text-charcoal focus:ring-2 focus:ring-amber transition text-lg tracking-tighter">
                        </div>
                        <p class="mt-4 text-[9px] font-bold text-gray-400 uppercase tracking-widest leading-relaxed">This will create a cluster of 6 work stations for your members.</p>
                    </div>

                    <div class="pt-8">
                        <button type="submit" class="w-full py-6 bg-charcoal text-white rounded-2xl font-black uppercase tracking-[0.2em] text-[10px] hover:bg-amber hover:text-charcoal transition shadow-2xl active:scale-95"
                                x-text="editMode ? 'Update Space Registry' : 'Finalize Registration'">
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Hub Decommission Confirmation Modal -->
    <div x-show="deleteHubModal" 
         class="fixed inset-0 z-[110] flex items-center justify-center p-4 bg-charcoal/90 backdrop-blur-lg"
         x-cloak
         @click.self="deleteHubModal = false">
        <div class="bg-white rounded-[3rem] w-full max-w-sm overflow-hidden shadow-2xl transform transition-all border border-gray-100"
             x-show="deleteHubModal"
             x-transition:enter="ease-out duration-300"
             x-transition:enter-start="opacity-0 scale-90 translate-y-4"
             x-transition:enter-end="opacity-100 scale-100 translate-y-0">
            
            <div class="p-12 text-center">
                <div class="w-24 h-24 bg-red-50 text-crimson rounded-[2rem] flex items-center justify-center mx-auto mb-8 shadow-inner">
                    <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                </div>
                
                <h3 class="text-3xl font-black text-charcoal tracking-tighter mb-4">Retire Workspace</h3>
                <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-10 leading-loose px-4">
                    Are you certain you want to permanently retire <span class="text-crimson transition-colors" x-text="'WORKSPACE H' + hubData.table_number"></span>? This will remove all associated member stations.
                </p>

                <div class="flex flex-col gap-4">
                    <form :action="'/admin/tables/' + hubData.id" method="POST">
                        @csrf
                        <input type="hidden" name="_method" value="DELETE">
                        <button type="submit" class="w-full py-5 bg-crimson text-white rounded-2xl font-black uppercase tracking-widest text-[10px] hover:bg-red-700 transition shadow-xl active:scale-95">
                            Confirm Retirement
                        </button>
                    </form>
                    <button @click="deleteHubModal = false" class="w-full py-4 text-[10px] font-black text-gray-400 uppercase tracking-[0.3em] hover:text-charcoal transition">
                        Cancel Request
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .custom-scrollbar::-webkit-scrollbar { width: 5px; }
    .custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
    .custom-scrollbar::-webkit-scrollbar-thumb { background: #f0f0f0; border-radius: 20px; }
    .custom-scrollbar::-webkit-scrollbar-thumb:hover { background: #e0e0e0; }

    .custom-scrollbar-dark::-webkit-scrollbar { width: 4px; }
    .custom-scrollbar-dark::-webkit-scrollbar-track { background: transparent; }
    .custom-scrollbar-dark::-webkit-scrollbar-thumb { background: rgba(255,255,255,0.05); border-radius: 20px; }
    .custom-scrollbar-dark::-webkit-scrollbar-thumb:hover { background: rgba(255,255,255,0.1); }
</style>
@endsection