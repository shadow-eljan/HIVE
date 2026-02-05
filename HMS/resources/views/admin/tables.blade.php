@extends('layouts.admin')

@section('title', 'Hub Operations - HMS Platform')

@section('content')
<div class="p-8 transition-all duration-300" 
     x-data="createTableManager({{ $tables->toJson() }}, {{ request('selected_hub') ?? ($tables->first()->id ?? 'null') }})">
    <div class="max-w-[1600px] mx-auto" x-init="
        $nextTick(() => scrollToActiveHub());
        $watch('selectedTable', () => scrollToActiveHub());
    ">
        <!-- Dashboard Header -->
        <div class="flex justify-between items-end mb-8">
            <div>
                <h1 class="text-4xl font-black text-charcoal tracking-tighter mb-2">Table Management</h1>
                <p class="text-gray-500 font-medium italic">Command center for hub occupancy and mission-critical desk logistics.</p>
            </div>
            
            <div class="flex items-center gap-4">
                <button @click="openHubCreate()" class="px-8 py-4 bg-charcoal text-white rounded-2xl text-[10px] font-black uppercase tracking-widest hover:bg-amber hover:text-charcoal transition shadow-xl active:scale-95 leading-none">
                    + REGISTER NEW CLUSTER
                </button>
            </div>
        </div>

        <!-- Horizontal Cluster Navigation Bar -->
        <div class="mb-8 w-full max-w-[100%] overflow-hidden">
            <div class="flex gap-4 overflow-x-auto custom-scrollbar-horizontal pb-4 pr-12 w-full">
                @foreach($tables as $table)
                <button @click="selectedTable = {{ $table->id }}"
                        id="hub-btn-{{ $table->id }}"
                        :class="selectedTable === {{ $table->id }} ? 'bg-amber text-charcoal shadow-lg border-amber' : 'bg-white text-gray-400 border-gray-100 hover:border-amber hover:text-charcoal'"
                        class="px-6 py-3 rounded-2xl border-2 font-black text-[10px] tracking-[0.2em] transition-all duration-300 active:scale-95 flex items-center gap-2 whitespace-nowrap shrink-0">
                    <span class="opacity-50 text-[9px]">#{{ $table->id }}</span>
                    H{{ $table->table_number }}
                </button>
                @endforeach
            </div>
        </div>

        <div class="flex h-[calc(100vh-320px)] gap-8">
            <!-- Live View Matrix (Left) -->
            <div class="flex-[1.5] bg-white rounded-[3rem] shadow-sm border border-gray-500/10 overflow-hidden p-12 relative flex flex-col items-center justify-center">
                <div class="absolute top-10 left-10">
                    <div class="flex items-center gap-2 mb-1">
                        <div class="w-2 h-2 bg-amber rounded-full animate-pulse shadow-[0_0_10px_#FFC007]"></div>
                        <div class="text-[10px] font-black text-charcoal uppercase tracking-[0.3em]">Live View Matrix</div>
                    </div>
                    <div class="text-[9px] font-bold text-gray-400 uppercase tracking-widest" x-text="'Tracking Cluster H' + (currentTable ? currentTable.table_number : '??')"></div>
                </div>

                <!-- Simplified Premium Hexagon Visualization -->
                <div x-show="selectedTable" 
                     x-transition:enter="transition ease-out duration-700"
                     x-transition:enter-start="opacity-0 scale-75 rotate-45"
                     x-transition:enter-end="opacity-100 scale-100 rotate-0"
                     class="relative w-80 h-80 flex items-center justify-center">
                    
                    <!-- SVG Hexagon Hub (User Style) -->
                    <div class="relative w-48 h-48 flex items-center justify-center z-10">
                        <svg viewBox="0 0 100 100" class="absolute inset-0 w-full h-full drop-shadow-2xl">
                            <path d="M50 5 L89 27.5 L89 72.5 L50 95 L11 72.5 L11 27.5 Z" 
                                  fill="none" 
                                  class="stroke-amber/10" 
                                  stroke-width="12" />
                            <path d="M50 5 L89 27.5 L89 72.5 L50 95 L11 72.5 L11 27.5 Z" 
                                  class="transition-all duration-500 fill-amber" 
                                  stroke="#b45309"
                                  stroke-width="2.5" />
                        </svg>
                        <div class="relative z-20 text-center select-none text-charcoal">
                            <div class="text-[10px] font-black uppercase tracking-[0.4em] opacity-40 mb-1">HUB</div>
                            <div class="text-5xl font-black italic tracking-tighter leading-none" x-text="currentTable ? currentTable.table_number : ''"></div>
                        </div>
                    </div>

                    <!-- Satellite Stations (Live Status) -->
                    <template x-for="(seat, index) in (currentTable ? currentTable.seats : [])" :key="seat.id">
                        <div class="absolute"
                             :style="`
                                left: 50%;
                                top: 50%;
                                transform: translate(
                                    calc(-50% + ${(125 * Math.cos((index * 60 - 90) * Math.PI / 180))}px), 
                                    calc(-50% + ${(125 * Math.sin((index * 60 - 90) * Math.PI / 180))}px)
                                );
                             `">
                            <div class="w-14 h-14 rounded-2xl border-2 flex flex-col items-center justify-center transition-all duration-500 shadow-lg hover:scale-110"
                                 :class="seat.is_booked ? 'bg-crimson border-crimson/50 text-white' : 'bg-green-500 border-green-500/50 text-white'">
                                <span class="text-[8px] font-black opacity-50 tracking-widest">S<span x-text="seat.seat_number"></span></span>
                                <div class="w-1.5 h-1.5 rounded-full mt-1" :class="seat.is_booked ? 'bg-white' : 'bg-white animate-pulse'"></div>
                            </div>
                        </div>
                    </template>
                </div>
            </div>

            <!-- Operational Roster (Right) -->
            <div class="w-[450px] shrink-0 bg-white rounded-[3rem] shadow-sm border border-gray-500/10 flex flex-col overflow-hidden relative" x-data="{ editingSeat: null }">
                <!-- Management Console Header -->
                <div class="p-8 pb-4 shrink-0">
                    <div class="flex justify-between items-start mb-4">
                        <div>
                            <div class="flex items-center gap-2 mb-1">
                                <div class="w-1.5 h-1.5 bg-amber rounded-full"></div>
                                <div class="text-[9px] font-black text-gray-400 uppercase tracking-[0.2em]">Management Console</div>
                            </div>
                            <h2 class="text-2xl font-black text-charcoal tracking-tighter" x-text="'CLUSTER H' + (currentTable ? currentTable.table_number : '')"></h2>
                        </div>
                        <div class="bg-jack-grey border border-gray-100 px-3 py-1 rounded-xl text-[8px] font-black text-gray-400 uppercase tracking-widest"
                                x-text="currentTable ? currentTable.seats.length + ' Stations' : ''"></div>
                    </div>

                    <!-- Hub CRUD Actions -->
                    <div class="grid grid-cols-2 gap-2 mb-4">
                        <button @click="openHubEdit()" class="py-2.5 bg-white border border-gray-200 text-charcoal rounded-xl font-black uppercase text-[8px] tracking-[0.1em] hover:bg-jack-grey transition-all active:scale-95 flex items-center justify-center gap-2">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                            Edit
                        </button>
                        <button @click="triggerHubDelete()" class="py-2.5 bg-crimson/5 border border-crimson/10 text-crimson rounded-xl font-black uppercase text-[8px] tracking-[0.1em] hover:bg-crimson/10 transition-all active:scale-95 flex items-center justify-center gap-2">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                            Delete
                        </button>
                    </div>

                    <!-- Global Status Overrides -->
                    <div class="flex gap-2 mb-6">
                        <form :action="currentTable ? `/admin/tables/${currentTable.id}/unlock-all` : '#'" method="POST" class="flex-1">
                            @csrf
                            <button type="submit" class="w-full py-2.5 bg-amber text-charcoal rounded-xl font-black uppercase text-[9px] tracking-wider hover:bg-white transition-all duration-300 shadow active:scale-95 flex items-center justify-center gap-2 border border-amber">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                ALL VACANT
                            </button>
                        </form>
                        <form :action="currentTable ? `/admin/tables/${currentTable.id}/maintenance` : '#'" method="POST" class="flex-1">
                            @csrf
                            <button type="submit" class="w-full py-2.5 bg-crimson/10 border border-crimson/20 text-crimson rounded-xl font-black uppercase text-[9px] tracking-wider hover:bg-crimson hover:text-white transition-all duration-300 active:scale-95 flex items-center justify-center gap-2">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"></path></svg>
                                ALL BUSY
                            </button>
                        </form>
                    </div>

                    <div class="h-[1px] bg-gray-100 mb-6"></div>
                </div>

                <!-- Station List -->
                <div class="flex-1 overflow-y-auto px-8 pb-8 custom-scrollbar space-y-3">
                    <template x-for="(seat, index) in (currentTable ? currentTable.seats : [])" :key="seat.id">
                        <div class="p-4 bg-jack-grey/30 rounded-2xl border border-transparent hover:border-gray-200 transition-all duration-300">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-4">
                                    <div :class="seat.is_booked ? 'bg-crimson text-white' : 'bg-green-500 text-white'" 
                                            class="w-10 h-10 rounded-xl flex items-center justify-center font-black text-[10px] shadow transition-all duration-500">
                                        <span x-text="seat.seat_number"></span>
                                    </div>
                                    <div>
                                        <div class="text-[11px] font-black text-charcoal uppercase tracking-tight" x-text="'STATION S' + seat.seat_number"></div>
                                        <div class="flex items-center gap-1.5 mt-0.5">
                                            <div class="w-1 h-1 rounded-full" :class="seat.is_booked ? 'bg-crimson' : 'bg-green-500'"></div>
                                            <span class="text-[8px] font-black uppercase tracking-widest opacity-60" :class="seat.is_booked ? 'text-crimson' : 'text-green-500'" x-text="seat.is_booked ? 'Occupied' : 'Vacant'"></span>
                                        </div>
                                    </div>
                                </div>

                                <button @click="editingSeat === seat.id ? editingSeat = null : editingSeat = seat.id"
                                        class="w-10 h-10 rounded-xl bg-white border border-gray-100 flex items-center justify-center text-gray-400 hover:text-charcoal hover:shadow-md transition-all">
                                    <svg class="w-5 h-5 transition-transform duration-500" :class="editingSeat === seat.id ? 'rotate-90' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                                </button>
                            </div>

                            <!-- Station Control Panel -->
                            <div x-show="editingSeat === seat.id" 
                                 x-transition:enter="transition ease-out duration-300"
                                 x-transition:enter-start="opacity-0 -translate-y-4"
                                 x-transition:enter-end="opacity-100 translate-y-0"
                                 class="mt-6 pt-6 border-t border-gray-100">
                                <form :action="'/admin/seats/' + seat.id + '/toggle'" method="POST" class="flex gap-2">
                                    @csrf
                                    <button type="submit" name="status" value="vacant"
                                            class="flex-1 py-3 rounded-2xl border-2 font-black text-[9px] uppercase tracking-widest transition-all"
                                            :class="!seat.is_booked ? 'bg-green-500 border-green-500 text-white shadow-lg' : 'bg-white border-gray-100 text-gray-400 hover:border-green-500 hover:text-green-500'">
                                        MARK VACANT
                                    </button>
                                    <button type="submit" name="status" value="occupied"
                                            class="flex py-3 rounded-2xl border-2 font-black text-[9px] uppercase tracking-widest transition-all"
                                            :class="seat.is_booked ? 'bg-crimson border-crimson text-white shadow-lg' : 'bg-white border-gray-100 text-gray-400 hover:border-crimson hover:text-crimson'">
                                        MARK OCCUPIED
                                    </button>
                                </form>
                            </div>
                        </div>
                    </template>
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
                        <p class="mt-4 text-[9px] font-bold text-gray-400 uppercase tracking-widest leading-relaxed">This identifier helps members locate the cluster in the physical space.</p>
                    </div>

                    <div>
                        <label class="block text-[10px] font-black text-gray-400 mb-2 uppercase tracking-widest">Number of Stations</label>
                        <div class="relative">
                            <span class="absolute left-6 top-1/2 -translate-y-1/2 text-gray-400 font-black text-lg italic">#</span>
                            <input type="number" name="seat_count" x-model="hubData.seat_count" required min="1" max="20"
                                   class="w-full pl-12 pr-6 py-5 bg-jack-grey border-none rounded-2xl font-black text-charcoal focus:ring-2 focus:ring-amber transition text-lg tracking-tighter">
                        </div>
                        <p class="mt-4 text-[9px] font-bold text-gray-400 uppercase tracking-widest leading-relaxed">Define how many work stations this cluster provides (1-20).</p>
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
                
                <h3 class="text-3xl font-black text-charcoal tracking-tighter mb-4">Delete Workspace</h3>
                <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-10 leading-loose px-4">
                    Are you certain you want to permanently delete <span class="text-crimson transition-colors" x-text="'WORKSPACE H' + hubData.table_number"></span>? This will remove all associated member stations.
                </p>

                <div class="flex flex-col gap-4">
                    <form :action="'/admin/tables/' + hubData.id" method="POST">
                        @csrf
                        <input type="hidden" name="_method" value="DELETE">
                        <button type="submit" class="w-full py-5 bg-crimson text-white rounded-2xl font-black uppercase tracking-widest text-[10px] hover:bg-red-700 transition shadow-xl active:scale-95">
                            Confirm Deletion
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

    .custom-scrollbar-horizontal::-webkit-scrollbar { height: 8px; }
    .custom-scrollbar-horizontal::-webkit-scrollbar-track { background: rgba(0,0,0,0.03); border-radius: 20px; }
    .custom-scrollbar-horizontal::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 20px; border: 2px solid transparent; background-clip: content-box; }
    .custom-scrollbar-horizontal::-webkit-scrollbar-thumb:hover { background: #94a3b8; }
    .custom-scrollbar-horizontal { scrollbar-width: thin; scrollbar-color: #cbd5e1 transparent; }
</style>
@endsection

@push('scripts')
<script>
function createTableManager(tables, selectedTableId = null) {
    return {
        selectedTable: selectedTableId,
        tables: tables,
        hubModal: false,
        deleteHubModal: false,
        editMode: false,
        hubData: { id: null, table_number: '', seat_count: 6 },

        get currentTable() {
            return this.tables.find(t => t.id === this.selectedTable) || this.tables[0];
        },

        openHubCreate() {
            this.editMode = false;
            this.hubData = { id: null, table_number: '', seat_count: 6 };
            this.hubModal = true;
        },

        openHubEdit() {
            if (!this.currentTable) return;
            this.editMode = true;
            this.hubData = {
                id: this.currentTable.id,
                table_number: this.currentTable.table_number,
                seat_count: this.currentTable.seats ? this.currentTable.seats.length : 0
            };
            this.hubModal = true;
        },

        triggerHubDelete() {
            if (!this.currentTable) return;
            this.hubData = {
                id: this.currentTable.id,
                table_number: this.currentTable.table_number,
                seat_count: this.currentTable.seats ? this.currentTable.seats.length : 0
            };
            this.deleteHubModal = true;
        },

        scrollToActiveHub() {
            const activeBtn = document.getElementById('hub-btn-' + this.selectedTable);
            if (activeBtn) {
                activeBtn.scrollIntoView({
                    behavior: 'smooth',
                    block: 'nearest',
                    inline: 'center'
                });
            }
        }
    };
}
</script>
@endpush