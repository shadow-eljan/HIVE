@extends('layouts.admin')

@section('title', 'Table Operations - HMS Platform')

@section('content')

@php
    // Help functions for SVG geometry (matching user-side exactly)
    if (!function_exists('hexPoints')) {
        function hexPoints($cx, $cy, $r) {
            $points = [];
            for ($i = 0; $i < 6; $i++) {
                $angle = (M_PI / 3) * $i - M_PI / 2;
                $x = $cx + $r * cos($angle);
                $y = $cy + $r * sin($angle);
                $points[] = round($x, 1) . ',' . round($y, 1);
            }
            return implode(' ', $points);
        }
    }
    if (!function_exists('seatPosition')) {
        function seatPosition($index, $cx, $cy, $radius) {
            $angle = (M_PI / 3) * $index;
            return [
                'x' => $cx + $radius * cos($angle),
                'y' => $cy + $radius * sin($angle),
                'rotation' => ($angle * 180 / M_PI) + 90
            ];
        }
    }
@endphp

{{-- Fix #1 & #2: editingSeat lives ONLY inside createTableManager — no nested x-data on the right panel --}}
<div class="px-8 py-8 lg:px-10 lg:py-10 w-full relative transition-all duration-300 flex flex-col min-h-full" 
     x-data="createTableManager({{ json_encode($tables->items()) }}, {{ request('selected_table') ?? ($tables->first()->id ?? 'null') }})">
    
    {{-- Hexagon Pattern Overlay --}}
    <div class="fixed inset-0 pointer-events-none z-0" 
         style="background-image: url('{{ asset('images/hexagon-pattern.png') }}'); 
                background-repeat: repeat; 
                background-size: 750px; 
                opacity: 0.085;"></div>

    <div class="w-full relative z-10 flex flex-col flex-1" x-init="
        $nextTick(() => scrollToActiveTable());
        $watch('selectedTable', () => scrollToActiveTable());
    ">
        <!-- Dashboard Header -->
        <div class="flex flex-col md:flex-row justify-between items-start md:items-end mb-10 gap-4">
            <div>
                <h1 class="font-sans text-4xl font-semibold text-theme-text-primary mb-2" style="letter-spacing: -0.03em; line-height: 1.1">Table Management</h1>
                <p class="text-sm text-theme-text-muted">Command center for table occupancy and mission-critical desk logistics.</p>
            </div>
            
            <div class="flex items-center gap-4">
                <button type="button" @click="lockdownModal = true"
                        class="px-6 py-2.5 rounded-full text-sm font-medium border-[1.5px] transition-all duration-300 ease-in-out active:scale-95 inline-flex items-center gap-2 group shadow-md hover:-translate-y-1 {{ $isWorkspaceLocked ? 'bg-green-600 text-white border-green-500 shadow-green-500/20 hover:bg-green-700' : 'bg-crimson text-white border-crimson shadow-crimson/20 hover:bg-red-700' }}">
                    @if($isWorkspaceLocked)
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0"></path></svg>
                        Resume Operations
                    @else
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                        Emergency Close
                    @endif
                </button>

                <button @click="openTableCreate()" class="px-6 py-2.5 bg-accent-gradient text-white rounded-full text-sm font-medium border-[1.5px] border-amber shadow-btn-primary ring-4 ring-amber/5 hover:-translate-y-1 hover:shadow-btn-primary-hover transition-all duration-300 ease-in-out active:scale-95 inline-flex items-center gap-2 group">
                    <svg class="w-4 h-4 transition-transform group-hover:scale-110" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 4v16m8-8H4"></path></svg>
                    Register New Table
                </button>
            </div>
        </div>

        <!-- Horizontal Table Navigation Bar -->
        <div class="mb-10 w-full">
            <div class="flex gap-3 overflow-x-auto custom-scrollbar-horizontal pt-4 pb-4 pr-12 w-full">
                @foreach($tables as $table)
                <button @click="selectedTable = {{ $table->id }}"
                        id="table-btn-{{ $table->id }}"
                        :class="selectedTable === {{ $table->id }} ? 'bg-accent-gradient text-white border-amber shadow-btn-primary ring-4 ring-amber/5' : 'bg-theme-surface text-theme-text-muted border-theme-border hover:border-amber hover:bg-theme-surface hover:-translate-y-1 hover:shadow-md'"
                        class="px-6 py-2.5 rounded-full border-[1.5px] text-[0.88rem] font-medium transition-all duration-300 ease-in-out active:scale-95 flex items-center gap-2 whitespace-nowrap shrink-0 font-sans">
                    <span class="opacity-40 text-[9px] font-bold">#{{ sprintf('%02d', $table->id) }}</span>
                    Table T{{ $table->table_number }}
                </button>
                @endforeach
            </div>
        </div>

        <div class="mb-6">
            {{ $tables->links('vendor.pagination.tailwind-custom') }}
        </div>

        {{-- Fix #4: Left SVG panel gets self-start so it doesn't reflow/jump when right panel expands --}}
        <div class="flex flex-col xl:flex-row flex-1 min-h-[500px] gap-8 items-start">
            <!-- Live View Matrix (Left) -->
            {{-- self-start prevents it from stretching to match the ever-growing roster panel height --}}
            <div class="flex-1 bg-theme-surface rounded-4xl shadow-sm border border-theme-border overflow-hidden p-8 lg:p-12 relative flex flex-col items-center justify-center min-h-[400px] self-start sticky top-4">
                <div class="absolute top-8 left-8 lg:top-10 lg:left-10 z-20">
                    <div class="flex items-center gap-2 mb-1">
                        <div class="w-1.5 h-1.5 bg-amber rounded-full animate-pulse"></div>
                        <div class="text-[9px] font-bold text-theme-text-primary uppercase tracking-[0.2em] font-sans">Live View Matrix</div>
                    </div>
                    <div class="text-[9px] font-bold text-theme-text-muted uppercase tracking-widest font-sans" x-text="'Tracking Table T' + (currentTable ? currentTable.table_number : '??')"></div>
                </div>

                {{-- PRE-RENDERED SVGs (One per table for absolute rendering reliability) --}}
                @foreach($tables as $table)
                <div x-show="selectedTable === {{ $table->id }}" 
                     x-cloak
                     class="relative w-full h-full flex items-center justify-center p-10 bg-[#FAFAFA]/50 rounded-4xl">
                    
                    <div class="relative w-80 h-80">
                        <svg class="w-full h-full" viewBox="0 0 320 320">
                            <!-- TABLE (Hexagon) -->
                            <polygon class="stroke-amber fill-transparent transition-all duration-300 stroke-3"
                                     points="{{ hexPoints(160, 160, 85) }}" />
                            
                            <text x="160" y="152" 
                                  class="text-[9px] font-bold fill-theme-text-muted uppercase text-anchor-middle pointer-events-none tracking-widest transition-all font-sans">TABLE</text>
                            <text x="160" y="172" 
                                  class="text-sm font-bold fill-theme-text-primary text-anchor-middle pointer-events-none transition-all font-sans">{{ $table->table_number }}</text>
                             
                            <!-- SEATS — Fix #7: guard against index >= 6 to avoid overlapping positions -->
                            @foreach($table->seats as $index => $seat)
                                @if($index < 6)
                                @php $pos = seatPosition($index, 160, 160, 115); @endphp
                                {{-- Fix #2: clicking seat here sets the SHARED editingSeat in createTableManager scope --}}
                                <g class="transition-all duration-300 cursor-pointer" 
                                   @click="editingSeat === {{ $seat->id }} ? editingSeat = null : editingSeat = {{ $seat->id }}"
                                   transform="rotate({{ $pos['rotation'] }}, {{ $pos['x'] }}, {{ $pos['y'] }})">
                                    
                                    <rect class="transition-all duration-200"
                                          :class="{
                                              'fill-theme-accent-bg stroke-theme-border stroke-2': getSeatById({{ $seat->id }})?.is_booked && editingSeat !== {{ $seat->id }},
                                              'fill-theme-surface stroke-theme-border stroke-2': !getSeatById({{ $seat->id }})?.is_booked && editingSeat !== {{ $seat->id }},
                                              'fill-crimson/80 stroke-crimson stroke-3 shadow-lg': editingSeat === {{ $seat->id }}
                                          }"
                                          x="{{ $pos['x'] - 16 }}" y="{{ $pos['y'] - 16 }}" width="32" height="32" rx="6" />
                                    
                                    <text x="{{ $pos['x'] }}" y="{{ $pos['y'] + 2 }}" 
                                          class="text-[10px] font-semibold pointer-events-none transition-all text-anchor-middle font-sans"
                                          :class="editingSeat === {{ $seat->id }} ? 'fill-white font-bold' : 'fill-theme-text-muted'"
                                          transform="rotate({{ -$pos['rotation'] }}, {{ $pos['x'] }}, {{ $pos['y'] + 2 }})">S{{ $seat->seat_number }}</text>
                                </g>
                                @endif
                            @endforeach
                        </svg>
                    </div>
                </div>
                @endforeach
            </div>

            <!-- Operational Roster (Right) -->
            {{-- Fix #1: Removed nested x-data="{ editingSeat: null }" — editingSeat now lives in the parent createTableManager scope --}}
            <div class="w-full xl:w-[450px] shrink-0 bg-theme-surface rounded-4xl shadow-sm border border-theme-border flex flex-col overflow-hidden relative">
                <!-- Management Console Header -->
                <div class="p-8 pb-4 shrink-0">
                    <div class="flex justify-between items-start mb-6">
                        <div>
                            <div class="flex items-center gap-2 mb-1">
                                <div class="w-1.5 h-1.5 bg-amber rounded-full"></div>
                                <div class="text-[9px] font-semibold text-theme-text-muted uppercase tracking-[0.2em] font-sans">Management Console</div>
                            </div>
                            <h2 class="text-xl font-bold text-theme-text-primary tracking-tight" x-text="'Table T' + (currentTable ? currentTable.table_number : '')"></h2>
                        </div>
                        <div class="bg-theme-bg border border-theme-border px-3 py-1.5 rounded-xl text-[9px] font-medium text-theme-text-muted uppercase tracking-widest font-sans"
                                x-text="currentTable ? currentTable.seats.length + ' Seats' : ''"></div>
                    </div>

                    <!-- Table CRUD Actions -->
                    <div class="grid grid-cols-3 gap-3 mb-4 font-sans">
                        <a :href="currentTable ? `/admin/tables/${currentTable.id}/bookings` : '#'" class="py-3 bg-theme-bg border border-theme-border text-theme-text-muted rounded-xl font-semibold uppercase text-[10px] tracking-widest hover:border-blue-300 hover:text-blue-500 hover:bg-white hover:-translate-y-1 hover:shadow-md transition-all active:scale-95 flex items-center justify-center gap-2">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            History
                        </a>
                        <button @click="openTableEdit()" class="py-3 bg-theme-bg border border-theme-border text-theme-text-muted rounded-xl font-semibold uppercase text-[10px] tracking-widest hover:border-amber hover:text-amber-600 hover:bg-white hover:-translate-y-1 hover:shadow-md transition-all active:scale-95 flex items-center justify-center gap-2">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                            Modify Table
                        </button>
                        <button @click="triggerTableDelete()" class="py-3 bg-theme-bg border border-theme-border text-theme-text-muted rounded-xl font-semibold uppercase text-[10px] tracking-widest hover:border-red-300 hover:text-red-500 hover:bg-white hover:-translate-y-1 hover:shadow-md transition-all active:scale-95 flex items-center justify-center gap-2">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                            Delete Table
                        </button>
                    </div>

                    <!-- Global Status Overrides -->
                    <div class="flex gap-3 mb-6 font-sans">
                        <form :action="currentTable ? `/admin/tables/${currentTable.id}/unlock-all` : '#'" method="POST" class="flex-1"
                              @submit.prevent="window.submitAjax({
                                  url: $el.action,
                                  onSuccess: () => window.location.href = '/admin/tables?selected_table=' + currentTable.id
                              })">
                            @csrf
                            <button type="submit" class="w-full py-3 bg-theme-bg border border-theme-border text-theme-text-muted rounded-xl font-semibold uppercase text-[10px] tracking-widest hover:border-green-300 hover:text-green-600 hover:bg-white hover:-translate-y-1 hover:shadow-md transition-all duration-300 active:scale-95 flex items-center justify-center gap-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                Bulk Vacant
                            </button>
                        </form>
                        <form :action="currentTable ? `/admin/tables/${currentTable.id}/maintenance` : '#'" method="POST" class="flex-1"
                              @submit.prevent="window.submitAjax({
                                  url: $el.action,
                                  onSuccess: () => window.location.href = '/admin/tables?selected_table=' + currentTable.id
                              })">
                            @csrf
                            <button type="submit" class="w-full py-3 bg-theme-bg border border-theme-border text-theme-text-muted rounded-xl font-semibold uppercase text-[10px] tracking-widest hover:border-red-300 hover:text-red-500 hover:bg-white hover:-translate-y-1 hover:shadow-md transition-all duration-300 active:scale-95 flex items-center justify-center gap-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"></path></svg>
                                Bulk Busy
                            </button>   
                        </form>
                    </div>

                    <div class="h-px bg-theme-border/50 mb-6"></div>
                </div>

                <!-- Seat List -->
                <div class="flex-1 overflow-y-auto px-8 pb-8 custom-scrollbar space-y-3 font-sans">
                    <template x-for="(seat, index) in (currentTable ? currentTable.seats : [])" :key="seat.id">
                        <div class="p-4 bg-theme-bg rounded-2xl border border-transparent hover:border-theme-border hover:shadow-sm transition-all duration-300">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-4">
                                    <div :class="seat.is_booked ? 'bg-crimson text-white shadow-md' : 'bg-green-500 text-white shadow-md'" 
                                            class="w-10 h-10 rounded-xl flex items-center justify-center font-semibold text-[10px] transition-all duration-500">
                                        <span x-text="seat.seat_number"></span>
                                    </div>
                                    <div>
                                        <div class="text-[11px] font-semibold text-theme-text-secondary uppercase tracking-tight" x-text="'Seat S' + seat.seat_number"></div>
                                        <div class="flex items-center gap-1.5 mt-0.5">
                                            <div class="w-1.5 h-1.5 rounded-full" :class="seat.is_booked ? 'bg-crimson/50' : 'bg-green-500/50'"></div>
                                            <span class="text-[8px] font-semibold uppercase tracking-widest text-theme-text-muted" x-text="seat.is_booked ? 'Occupied' : 'Vacant'"></span>
                                        </div>
                                    </div>
                                </div>

                                {{-- Fix #2: clicking gear icon in roster uses shared editingSeat — same value as SVG click --}}
                                <button @click="editingSeat === seat.id ? editingSeat = null : editingSeat = seat.id"
                                        class="w-10 h-10 rounded-xl bg-theme-surface border border-theme-border flex items-center justify-center text-theme-text-muted hover:text-theme-text-primary hover:border-amber hover:shadow-md transition-all group">
                                    <svg class="w-5 h-5 transition-transform duration-500 group-hover:rotate-45" :class="editingSeat === seat.id ? 'rotate-90' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                                </button>
                            </div>

                            <!-- Seat Control Panel -->
                            <div x-show="editingSeat === seat.id" 
                                 x-transition:enter="transition ease-out duration-300"
                                 x-transition:enter-start="opacity-0 -translate-y-4"
                                 x-transition:enter-end="opacity-100 translate-y-0"
                                 class="mt-6 pt-6 border-t border-theme-border">
                                <div class="flex gap-2">
                                    {{-- Call setSeatStatus() method — keeps @click as a simple one-liner so Alpine can't mangle it --}}
                                    <button type="button" 
                                            @click="setSeatStatus(seat, false)"
                                            :disabled="!seat.is_booked"
                                            class="flex-1 py-3 rounded-xl border-[1.5px] font-semibold text-[10px] uppercase tracking-widest transition-all"
                                            :class="!seat.is_booked
                                                ? 'bg-green-500 border-green-500 text-white shadow-md cursor-default'
                                                : 'bg-theme-bg border-theme-border text-theme-text-muted hover:border-green-300 hover:text-green-600 hover:bg-white hover:-translate-y-1 hover:shadow-md'">
                                        Mark Vacant
                                    </button>
                                    <button type="button" 
                                            @click="setSeatStatus(seat, true)"
                                            :disabled="seat.is_booked"
                                            class="flex-1 py-3 rounded-xl border-[1.5px] font-semibold text-[10px] uppercase tracking-widest transition-all"
                                            :class="seat.is_booked
                                                ? 'bg-crimson border-crimson text-white shadow-md cursor-default'
                                                : 'bg-theme-bg border-theme-border text-theme-text-muted hover:border-red-300 hover:text-red-500 hover:bg-white hover:-translate-y-1 hover:shadow-md'">
                                        Mark Occupied
                                    </button>
                                </div>
                            </div>
                        </div>
                    </template>
                </div>
            </div>
        </div>
    </div>

    <!-- Table Create / Edit Modal -->
    {{-- Fix #5: Removed the stray </template> that was here before — it was corrupting the DOM parser for all 3 modals below --}}
    <template x-teleport="body">
        <div x-show="tableModal" 
             class="fixed inset-0 z-9999 flex items-center justify-center p-4 bg-charcoal/40 backdrop-blur-md"
             x-cloak
             @click.self="tableModal = false">
            <div class="bg-theme-surface rounded-3xl w-full max-w-md overflow-hidden shadow-2xl transform transition-all border border-theme-border"
                 x-show="tableModal"
                 x-transition:enter="ease-out duration-300"
                 x-transition:enter-start="opacity-0 scale-95"
                 x-transition:enter-end="opacity-100 scale-100">
                
                <div class="p-8 font-sans">
                    <div class="flex justify-between items-start mb-8">
                        <div>
                            <h3 class="font-sans text-4xl font-semibold text-theme-text-primary mb-2 tracking-tight" x-text="editMode ? 'Edit Table' : 'Register Table'"></h3>
                        </div>
                        <button @click="tableModal = false" class="text-theme-text-muted hover:text-theme-text-primary transition p-2 hover:bg-theme-bg rounded-xl shrink-0 mt-1">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                        </button>
                    </div>

                    {{-- Fix #8: Table edit form submits normally (no @submit.prevent) so the page reloads with fresh server data.
                         Note: openTableEdit() pre-fills seat_count from the stale Alpine array — this is intentional because
                         the page always reloads after submit, making the stale value irrelevant. --}}
                    <form :action="editMode ? '/admin/tables/' + tableData.id : '/admin/tables'" method="POST" class="space-y-6">
                        @csrf
                        <template x-if="editMode">
                            <input type="hidden" name="_method" value="PUT">
                        </template>
                        <div>
                            <label class="block text-[10px] font-bold text-theme-text-muted mb-2 uppercase tracking-widest ml-2">Table ID (e.g. 01, 02)</label>
                            <div class="relative group">
                                <div class="absolute left-5 top-1/2 -translate-y-1/2 flex items-center pointer-events-none">
                                    <span class="text-amber font-bold text-xl w-4 text-center transition-transform group-focus-within:scale-110">T</span>
                                    <div class="w-px h-5 bg-theme-border mx-2"></div>
                                </div>
                                <input type="text" name="table_number" x-model="tableData.table_number" placeholder="Enter ID" required
                                       class="w-full pl-16 pr-6 py-4 bg-theme-bg border border-theme-border rounded-2xl font-medium text-theme-text-primary focus:ring-4 focus:ring-amber/10 focus:border-amber focus:outline-none placeholder:text-theme-text-muted/50 placeholder:font-normal transition text-lg tracking-tighter shadow-sm">
                            </div>
                            <p class="text-sm text-theme-text-muted mt-2 flex items-start gap-1.5">
                                <svg class="w-3 h-3 text-theme-text-muted mt-1 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                <span>This identifier helps members locate the table in the physical space.</span>
                            </p>
                        </div>
 
                        <div class="border-t border-dashed border-theme-border opacity-50 my-2"></div>

                        <div>
                            <label class="block text-[10px] font-bold text-theme-text-muted mb-2 uppercase tracking-widest ml-2">Number of Seats</label>
                            {{-- Fix #7: seat_count max is 6 (matching max:6 backend validation + SVG positions) --}}
                            <div class="relative group flex items-center bg-theme-bg border border-theme-border rounded-2xl focus-within:ring-4 focus-within:ring-amber/10 focus-within:border-amber transition shadow-sm h-[60px] overflow-hidden px-2">
                                <div class="pl-3 pr-1 flex items-center pointer-events-none">
                                    <span class="text-amber font-bold text-xl w-4 text-center transition-transform group-focus-within:scale-110">#</span>
                                    <div class="w-px h-5 bg-theme-border mx-2"></div>
                                </div>
                                <div class="flex-1 flex items-center justify-between h-full">
                                    <button type="button" 
                                            @click="if(tableData.seat_count > 1) tableData.seat_count--" 
                                            class="w-8 h-8 rounded-lg text-theme-text-muted hover:bg-theme-accent-bg hover:text-amber transition-all active:scale-95 flex items-center justify-center shrink-0">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M20 12H4"></path></svg>
                                    </button>
                                    <div class="flex-1 flex items-center justify-center">
                                        <input type="hidden" name="seat_count" :value="tableData.seat_count" x-model="tableData.seat_count">
                                        <span class="font-medium text-theme-text-primary text-xl tracking-tighter" x-text="tableData.seat_count || 6"></span>
                                    </div>
                                    <button type="button" 
                                            @click="if(!tableData.seat_count) tableData.seat_count=6; if(tableData.seat_count < 6) tableData.seat_count++" 
                                            class="w-8 h-8 rounded-lg text-theme-text-muted hover:bg-theme-accent-bg hover:text-amber transition-all active:scale-95 flex items-center justify-center shrink-0">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"></path></svg>
                                    </button>
                                </div>
                            </div>
                            <p class="text-sm text-theme-text-muted mt-2 flex items-start gap-1.5">
                                <svg class="w-3 h-3 text-theme-text-muted mt-1 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                <span>Define how many work seats this table provides (1–6).</span>
                            </p>
                        </div>
 
                        <div class="pt-8">
                            <button type="submit" class="w-full py-5 bg-accent-gradient text-white rounded-full font-bold uppercase tracking-widest text-[10px] border-[1.5px] border-amber shadow-btn-primary ring-4 ring-amber/5 hover:-translate-y-1 hover:shadow-btn-primary-hover transition-all duration-300 ease-in-out active:scale-95 flex items-center justify-center gap-3">
                                <span x-text="editMode ? 'Update Table Registry' : 'Finalize Registration'"></span>
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </template>

    <!-- Table Delete Confirmation Modal -->
    <template x-teleport="body">
        <div x-show="deleteTableModal" 
             class="fixed inset-0 z-9999 flex items-center justify-center p-4 bg-charcoal/40 backdrop-blur-md"
             x-cloak
             @click.self="deleteTableModal = false">
            <div class="bg-theme-surface rounded-3xl w-full max-w-sm overflow-hidden shadow-2xl transform transition-all border border-theme-border font-sans"
                 x-show="deleteTableModal"
                 x-transition:enter="ease-out duration-300"
                 x-transition:enter-start="opacity-0 scale-90 translate-y-4"
                 x-transition:enter-end="opacity-100 scale-100 translate-y-0">
                
                <div class="p-8">
                    <h3 class="font-sans text-2xl font-semibold text-theme-text-primary tracking-tight mb-4">Delete Table?</h3>
                    <div class="border-b border-dashed border-theme-border/40 mb-6"></div>
                    
                    <p class="text-[0.875rem] px-1 text-theme-text-muted mb-8 leading-relaxed">
                        Are you sure you want to permanently delete <span class="text-crimson font-bold" x-text="'TABLE T' + tableData.table_number"></span>? This cannot be undone.
                    </p>
 
                    <div class="flex gap-3">
                        <button type="button" @click="deleteTableModal = false" class="flex-1 py-3 bg-white border border-theme-border rounded-xl font-medium text-[0.88rem] text-theme-text-muted hover:text-theme-text-primary transition-colors">
                            Cancel
                        </button>
                        <form :action="'/admin/tables/' + tableData.id" method="POST" class="flex-1 flex">
                            @csrf
                            <input type="hidden" name="_method" value="DELETE">
                            <button type="submit" class="w-full py-3 bg-crimson text-white rounded-xl font-medium text-[0.88rem] hover:bg-red-700 transition-colors border-none">
                                Confirm Deletion
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </template>

    <!-- Workspace Lockdown Confirmation Modal -->
    <template x-teleport="body">
        <div x-show="lockdownModal" 
             class="fixed inset-0 z-9999 flex items-center justify-center p-4 bg-charcoal/40 backdrop-blur-md"
             x-cloak
             @click.self="lockdownModal = false">
            <div class="bg-theme-surface rounded-3xl w-full max-w-sm overflow-hidden shadow-2xl transform transition-all border border-theme-border font-sans"
                 x-show="lockdownModal"
                 x-transition:enter="ease-out duration-300"
                 x-transition:enter-start="opacity-0 scale-90 translate-y-4"
                 x-transition:enter-end="opacity-100 scale-100 translate-y-0">
                
                <div class="p-8">
                    <h3 class="font-sans text-2xl font-semibold text-theme-text-primary tracking-tight mb-4">
                        {{ $isWorkspaceLocked ? 'Resume Operations?' : 'Emergency Close?' }}
                    </h3>
                    <div class="border-b border-dashed border-theme-border/40 mb-6"></div>
                    
                    <p class="text-[0.875rem] px-1 text-theme-text-muted mb-8 leading-relaxed">
                        {{ $isWorkspaceLocked ? 'This will restore normal operations and allow members to book tables again.' : 'This will make ALL tables unavailable for users immediately. Proceed with Emergency Close?' }}
                    </p>
 
                    <div class="flex gap-3">
                        <button type="button" @click="lockdownModal = false" class="flex-1 py-3 bg-white border border-theme-border rounded-xl font-medium text-[0.88rem] text-theme-text-muted hover:text-theme-text-primary transition-colors">
                            Cancel
                        </button>
                        <form action="{{ route('admin.workspace.lockdown') }}" method="POST" class="flex-1 flex">
                            @csrf
                            <button type="submit" class="w-full py-3 {{ $isWorkspaceLocked ? 'bg-green-600 hover:bg-green-700' : 'bg-crimson hover:bg-red-700' }} text-white rounded-xl font-medium text-[0.88rem] transition-colors border-none">
                                {{ $isWorkspaceLocked ? 'Confirm Resume' : 'Confirm Close' }}
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </template>
</div>

<style>
    .custom-scrollbar::-webkit-scrollbar { width: 4px; }
    .custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
    .custom-scrollbar::-webkit-scrollbar-thumb { background: var(--border); border-radius: 20px; }
    .custom-scrollbar::-webkit-scrollbar-thumb:hover { background: var(--text-muted); }

    .custom-scrollbar-horizontal::-webkit-scrollbar { height: 6px; }
    .custom-scrollbar-horizontal::-webkit-scrollbar-track { background: rgba(0,0,0,0.02); border-radius: 20px; }
    .custom-scrollbar-horizontal::-webkit-scrollbar-thumb { background: #F5E6C3; border-radius: 20px; border: 2px solid transparent; background-clip: content-box; }
    .custom-scrollbar-horizontal::-webkit-scrollbar-thumb:hover { background: #FFC107; }
    .text-anchor-middle { text-anchor: middle; }
</style>
@endsection

@push('scripts')
<script>
function createTableManager(tables, selectedTableId = null) {
    return {
        selectedTable: selectedTableId,
        tables: tables,
        tableModal: false,
        deleteTableModal: false,
        lockdownModal: false,
        editMode: false,
        // Fix #1: Single shared editingSeat — used by both SVG click handlers and roster gear buttons
        editingSeat: null,
        tableData: { id: null, table_number: '', seat_count: 6 },

        // Fix #10: currentTable getter falls back to first table on the page if the requested ID
        // isn't present (e.g. it belongs to a different pagination page).
        get currentTable() {
            const found = this.tables.find(t => t.id === this.selectedTable);
            if (!found && this.tables.length) {
                this.selectedTable = this.tables[0].id;
                return this.tables[0];
            }
            return found || null;
        },

        openTableCreate() {
            this.editMode = false;
            this.tableData = { id: null, table_number: '', seat_count: 6 };
            this.tableModal = true;
        },

        openTableEdit() {
            if (!this.currentTable) return;
            this.editMode = true;
            // Fix #8: seat_count is read from the stale Alpine array — this is intentional
            // because the form does a full page reload on submit, so stale data is irrelevant.
            this.tableData = {
                id: this.currentTable.id,
                table_number: this.currentTable.table_number,
                seat_count: this.currentTable.seats ? this.currentTable.seats.length : 0
            };
            this.tableModal = true;
        },

        triggerTableDelete() {
            if (!this.currentTable) return;
            this.tableData = {
                id: this.currentTable.id,
                table_number: this.currentTable.table_number,
                seat_count: this.currentTable.seats ? this.currentTable.seats.length : 0
            };
            this.deleteTableModal = true;
        },

        // Sets a seat to an explicit booked state (true=occupied, false=vacant).
        // Defined as a proper method so @click stays a simple one-liner that Alpine can parse safely.
        setSeatStatus(seat, targetStatus) {
            if (seat.is_booked === targetStatus) return; // already in target state — no-op
            const csrfToken = document.querySelector('meta[name="csrf-token"]').content;
            fetch('/admin/seats/' + seat.id + '/set-status', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json'
                },
                body: JSON.stringify({ status: targetStatus })
            })
            .then(r => r.json())
            .then(res => {
                seat.is_booked = res.is_booked;
                this.editingSeat = null;
            })
            .catch(err => console.error('setSeatStatus failed', err));
        },

        // Live Alpine lookup — lets the SVG rect :class read from the same seats array
        // that setSeatStatus mutates, so SVG colors update reactively without a reload.
        getSeatById(id) {
            return this.currentTable?.seats.find(s => s.id === id) ?? null;
        },

        scrollToActiveTable() {
            const activeBtn = document.getElementById('table-btn-' + this.selectedTable);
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