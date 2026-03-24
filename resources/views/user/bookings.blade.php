@extends('layouts.user')

@section('title', 'Table Reservations – HMS Platform')

@section('content')
<script>
    window.__bookingTablesData = @json($tables);
    window.__bookingDate = '{{ $date }}';
    window.__bookingStartTime = '{{ $startTime }}';
    window.__bookingDuration = '{{ $duration }}';
    window.__bookingCsrf = '{{ csrf_token() }}';

    function bookingApp() {
        return {
            view: 'card',
            selections: {},
            showConfirmModal: false,
            currentTableId: null,
            isSubmitting: false,

            notify(message, type = 'success', title = 'Notification') {
                window.dispatchEvent(new CustomEvent('notify', { 
                    detail: { message: message, type: type, title: title } 
                }));
            },

            getTableStatus(tableId, is_active, is_booked, seats) {
                if (!is_active) return 'maintenance';
                const busySeats = seats.filter(function(s) { return s.is_booked; }).length;
                if (is_booked || busySeats === seats.length) return 'occupied';
                return 'available';
            },

            toggleSeat(tableId, seatId, isOccupied) {
                if (isOccupied) return;
                if (!this.selections[tableId]) this.selections[tableId] = [];
                var seatStr = seatId.toString();
                var index = this.selections[tableId].indexOf(seatStr);
                if (index > -1) {
                    this.selections[tableId].splice(index, 1);
                } else {
                    this.selections[tableId].push(seatStr);
                }
                this.selections[tableId] = [].concat(this.selections[tableId]);
                this.selections = Object.assign({}, this.selections);
            },

            toggleTable(tableId, is_active, is_booked, seats) {
                if (!is_active || is_booked) return;
                var availableSeats = seats.filter(function(s) { return !s.is_booked; }).map(function(s) { return s.seat_number.toString(); });
                var currentSelections = this.selections[tableId] || [];
                if (availableSeats.length > 0 && availableSeats.every(function(s) { return currentSelections.includes(s); })) {
                    this.selections[tableId] = [];
                } else {
                    this.selections[tableId] = availableSeats;
                }
                this.selections = Object.assign({}, this.selections);
            },

            isSeatSelected(tableId, seatId) {
                return this.selections[tableId] && this.selections[tableId].includes(seatId.toString());
            },

            isTableSelected(tableId, seats) {
                var availableSeats = seats.filter(function(s) { return !s.is_booked; }).length;
                if (availableSeats === 0) return false;
                return this.selections[tableId] && this.selections[tableId].length === availableSeats;
            },

            get totalSelectedSeats() {
                return Object.values(this.selections).reduce(function(acc, curr) { return acc + curr.length; }, 0);
            },

            get totalSelectedTables() {
                return Object.values(this.selections).filter(function(s) { return s.length > 0; }).length;
            },

            openReservationModal(tableId) {
                console.log('Opening modal for table:', tableId);
                this.currentTableId = tableId || null;
                this.showConfirmModal = true;
            },

            confirmBooking() {
                if (this.isSubmitting) return;
                this.isSubmitting = true;
                var self = this;

                var date = window.__bookingDate;
                var startTime = window.__bookingStartTime;
                var duration = window.__bookingDuration;

                // Case 1: Specific Table selected (Consolidated Request)
                if (self.currentTableId) {
                    fetch('/tables/' + self.currentTableId + '/book', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': window.__bookingCsrf,
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest'
                        },
                        body: JSON.stringify({ date: date, start_time: startTime, duration: duration })
                    })
                    .then(function(response) { return response.json().then(function(data) { return { ok: response.ok, data: data }; }); })
                    .then(function(result) {
                        if (result.ok) {
                            self.notify(result.data.message || 'Table reservation request sent!', 'success', 'Reservation Sent');
                            self.selections = {};
                            self.showConfirmModal = false;
                        } else {
                            var errorMsg = result.data.message || 'Unknown error';
                            self.notify('Table booking failed: ' + errorMsg, 'error', 'Error');
                        }
                    })
                    .catch(function() {
                        self.notify('Network error during table booking.', 'error', 'Error');
                    })
                    .finally(function() {
                        self.isSubmitting = false;
                    });
                    return;
                }

                // Case 2: Individual seats selected (Legacy/Multi-table)
                var seatsToBook = [];
                Object.keys(self.selections).forEach(function(tableId) {
                    var seats = self.selections[tableId];
                    var tbl = window.__bookingTablesData.find(function(t) { return t.id == tableId; });
                    if (!tbl) return;
                    seats.forEach(function(seatNum) {
                        var seatObj = tbl.seats.find(function(s) { return s.seat_number == seatNum; });
                        if (seatObj) seatsToBook.push(seatObj.id);
                    });
                });

                if (seatsToBook.length === 0) {
                    self.notify('No seats selected.', 'error', 'Selection Required');
                    self.isSubmitting = false;
                    return;
                }

                var successCount = 0;
                var errors = [];
                var completed = 0;

                seatsToBook.forEach(function(seatId) {
                    fetch('/seats/' + seatId + '/book', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': window.__bookingCsrf,
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest'
                        },
                        body: JSON.stringify({ date: date, start_time: startTime, duration: duration })
                    })
                    .then(function(response) { return response.json().then(function(data) { return { ok: response.ok, data: data }; }); })
                    .then(function(result) {
                        if (result.ok) {
                            successCount++;
                        } else {
                            var errorMsg = result.data.message || 'Unknown error';
                            if (result.data.errors) errorMsg = Object.values(result.data.errors).flat().join(', ');
                            errors.push('Seat ' + seatId + ': ' + errorMsg);
                        }
                    })
                    .catch(function() {
                        errors.push('Seat ' + seatId + ': Network error');
                    })
                    .finally(function() {
                        completed++;
                        if (completed === seatsToBook.length) {
                            self.isSubmitting = false;
                            if (successCount > 0) {
                                if (errors.length === 0) {
                                    self.notify('Successfully booked ' + successCount + ' seats!', 'success', 'Success');
                                } else {
                                    self.notify('Booked ' + successCount + ' seats. Some failed:\n' + errors.join('\n'), 'error', 'Partial Success');
                                }
                                self.selections = {};
                                self.showConfirmModal = false;
                            } else {
                                self.notify('Booking failed:\n' + errors.join('\n'), 'error', 'Error');
                            }
                        }
                    });
                });
            }
        };
    }
</script>
<div class="flex-1 bg-theme-bg px-8 py-8 lg:px-10 lg:py-10 w-full relative h-full" 
     x-data="bookingApp()">
    
        {{-- Hexagon Pattern Overlay --}}
        <div class="fixed inset-0 pointer-events-none z-0" 
             style="background-image: url('{{ asset('images/hexagon-pattern.png') }}'); 
                    background-repeat: repeat; 
                    background-size: 750px; 
                    opacity: 0.06;"></div>
        
        <div class="w-full relative z-10">
            
            {{-- Page Header --}}
            <div class="mb-10">
                <h1 class="font-sans text-4xl font-semibold text-theme-text-primary mb-2" style="letter-spacing: -0.03em; line-height: 1.1">
                    Book Your Space
                </h1>
                <p class="text-sm font-medium text-theme-text-muted">
                    Select your preferred seating and reserve instantly
                </p>
            </div>
            
            {{-- Filters: Wrapped in Form for GET functionality --}}
            <form action="{{ route('user.bookings') }}" method="GET" class="bg-theme-surface border border-theme-border rounded-xl p-6 mb-8 grid grid-cols-1 md:grid-cols-4 gap-5 shadow-sm">
                <div class="flex flex-col gap-2">
                    <label class="text-[0.8rem] font-semibold text-theme-text-muted uppercase tracking-widest px-1">Date</label>
                    <input type="date" name="date" value="{{ $date }}" class="w-full px-3.5 py-2.5 bg-white border border-[#E8E8E8] rounded-lg text-sm font-medium text-[#1d1d1f] focus:ring-2 focus:ring-[#DC143C]/10 focus:border-[#DC143C] hover:border-[#1d1d1f]/40 transition-all outline-none">
                </div>
                <div class="flex flex-col gap-2">
                    <label class="text-[0.8rem] font-semibold text-theme-text-muted uppercase tracking-widest px-1">Start Time</label>
                    <input type="time" name="start_time" value="{{ $startTime }}" class="w-full px-3.5 py-2.5 bg-theme-surface border border-theme-border rounded-lg text-sm font-medium text-theme-text-primary focus:ring-2 focus:ring-amber/10 focus:border-amber hover:border-theme-text-primary/40 transition-all outline-none">
                </div>
                <div class="flex flex-col gap-2">
                    <label class="text-[0.8rem] font-semibold text-theme-text-muted uppercase tracking-widest px-1">Duration</label>
                    <select name="duration" class="w-full px-3.5 py-2.5 bg-white border border-[#E8E8E8] rounded-lg text-sm font-medium text-[#1d1d1f] focus:ring-2 focus:ring-[#DC143C]/10 focus:border-[#DC143C] hover:border-[#1d1d1f]/40 transition-all outline-none appearance-none cursor-pointer">
                        <option value="15" @selected($duration == 15)>15 Minutes</option>
                        <option value="30" @selected($duration == 30)>30 Minutes</option>
                        <option value="60" @selected($duration == 60)>1 Hour</option>
                        <option value="120" @selected($duration == 120)>2 Hours</option>
                        <option value="180" @selected($duration == 180)>3 Hours</option>
                    </select>
                </div>
                <div class="flex items-end">
                    <button type="submit" class="w-full py-2.5 bg-accent-gradient text-white rounded-lg text-sm font-semibold shadow-btn-primary hover:shadow-btn-primary-hover hover:-translate-y-0.5 transition-all duration-200 active:scale-95">Check Availability</button>
                </div>
            </form>
            
            @if(isset($warning))
            <div class="mb-6 p-4 bg-amber/10 border border-amber/20 rounded-xl flex items-start gap-3">
                <svg class="w-5 h-5 text-amber shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                <p class="text-sm font-medium text-amber-800">{{ $warning }}</p>
            </div>
            @endif
            
            {{-- Results Header with View Switcher --}}
            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-6 gap-4">
                <div class="text-[0.9rem] text-theme-text-muted font-medium">
                    Showing <strong class="text-theme-text-primary font-semibold">{{ $tables->count() }} tables</strong> for <span class="text-theme-text-primary font-semibold">{{ \Carbon\Carbon::parse($date)->format('M d') }}, {{ $startTime }}</span>
                </div>
                <div class="relative flex items-center bg-theme-surface border border-theme-border rounded-[12px] p-[8px] w-80" x-cloak>
                    <!-- Sliding Pill -->
                    <div class="absolute top-[8px] bottom-[8px] left-[8px] bg-white border border-theme-border shadow-sm rounded-[12px] transition-all duration-200 ease-[cubic-bezier(0.4,0,0.2,1)]"
                         :style="view === 'card' ? 'width: calc(50% - 8px); transform: translateX(0)' : 'width: calc(50% - 8px); transform: translateX(100%)'"></div>

                    <button @click="view = 'card'"
                            class="relative z-10 flex-1 px-4 py-1 rounded-md text-[0.82rem] font-medium transition-colors duration-200 inline-flex items-center justify-center gap-1.5 whitespace-nowrap"
                            :class="view === 'card' ? 'text-theme-text-primary' : 'text-theme-text-muted hover:text-theme-text-primary'">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/>
                            <rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/>
                        </svg>
                        Cards
                    </button>
                    <button @click="view = 'room'"
                            class="relative z-10 flex-1 px-4 py-1 rounded-md text-[0.82rem] font-medium transition-colors duration-200 inline-flex items-center justify-center gap-1.5 whitespace-nowrap"
                            :class="view === 'room' ? 'text-theme-text-primary' : 'text-theme-text-muted hover:text-theme-text-primary'">
                        <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 16 16">
                            <rect width="3" height="3" x="0" y="0" rx=".5"/><rect width="3" height="3" x="0" y="6.5" rx=".5"/>
                            <rect width="3" height="3" x="0" y="13" rx=".5"/><rect width="3" height="3" x="6.5" y="0" rx=".5"/>
                            <rect width="3" height="3" x="6.5" y="6.5" rx=".5"/><rect width="3" height="3" x="6.5" y="13" rx=".5"/>
                            <rect width="3" height="3" x="13" y="0" rx=".5"/><rect width="3" height="3" x="13" y="6.5" rx=".5"/>
                            <rect width="3" height="3" x="13" y="13" rx=".5"/>
                        </svg>
                        Explore Room
                    </button>
                </div>
            </div>
            
            {{-- Helper Functions for Hexagon Logic --}}
            @php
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

            <!-- Card View -->
            <div x-show="view === 'card'" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4" x-transition:enter-end="opacity-100 translate-y-0">
                {{-- Status Legend for Cards --}}
                <div class="flex flex-wrap gap-8 pb-6 mb-8 border-b border-theme-border/60">
                    <div class="flex items-center gap-2.5">
                        <div class="w-3.5 h-3.5 rounded bg-theme-surface border-2 border-theme-border"></div>
                        <span class="text-[10px] font-bold text-theme-text-muted uppercase tracking-widest">Available</span>
                    </div>
                    <div class="flex items-center gap-2.5">
                        <div class="w-3.5 h-3.5 rounded bg-crimson border-2 border-crimson shadow-btn-primary"></div>
                        <span class="text-[10px] font-bold text-theme-text-muted uppercase tracking-widest">Selected</span>
                    </div>
                    <div class="flex items-center gap-2.5">
                        <div class="w-3.5 h-3.5 rounded bg-theme-accent-bg border-2 border-theme-border"></div>
                        <span class="text-[10px] font-bold text-theme-text-muted uppercase tracking-widest">Occupied</span>
                    </div>
                    <div class="flex items-center gap-2.5">
                        <div class="w-3.5 h-3.5 rounded bg-gray-200 border-2 border-gray-400"></div>
                        <span class="text-[10px] font-bold text-theme-text-muted uppercase tracking-widest">Maintenance</span>
                    </div>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-2 2xl:grid-cols-3 gap-6">
                @foreach($tables as $table)
                @php
                    $is_active = $table->is_active ?? true;
                    $is_booked = $table->is_booked ?? false;
                    $seats = $table->seats->map(function($s) {
                        return ['seat_number' => $s->seat_number, 'is_booked' => $s->is_booked];
                    });
                    $seats_json = json_encode($seats);
                @endphp
                <div class="bg-theme-surface border border-theme-border rounded-2xl overflow-hidden shadow-sm hover:shadow-[0_8px_24px_rgba(245,158,11,0.08)] hover:border-amber hover:-translate-y-0.5 transition-all duration-300 group {{ !$is_active ? 'opacity-60 cursor-not-allowed' : '' }}">
                    <div class="p-5 px-6 border-b border-theme-border">
                        <div class="flex justify-between items-start mb-3">
                            <div>
                                <div class="text-[0.75rem] font-semibold text-theme-text-muted uppercase tracking-widest mb-1 group-hover:text-amber transition-colors">TABLE {{ $table->table_number }}</div>
                                <h3 class="text-xl font-bold text-theme-text-primary tracking-tight">Table T{{ $table->table_number }}</h3>
                            </div>
                                <div class="px-3 py-1.5 rounded-md text-[0.75rem] font-semibold uppercase tracking-wider flex items-center gap-1.5"
                                    :class="{
                                        'bg-theme-accent-bg text-theme-accent-text border-theme-border': getTableStatus('{{ $table->id }}', {{ $is_active ? 'true' : 'false' }}, {{ $is_booked ? 'true' : 'false' }}, {{ $seats_json }}) === 'available',
                                        'bg-theme-accent-subtle text-theme-text-muted border-theme-border': getTableStatus('{{ $table->id }}', {{ $is_active ? 'true' : 'false' }}, {{ $is_booked ? 'true' : 'false' }}, {{ $seats_json }}) === 'occupied',
                                        'bg-gray-100 text-gray-400 border-gray-200': getTableStatus('{{ $table->id }}', {{ $is_active ? 'true' : 'false' }}, {{ $is_booked ? 'true' : 'false' }}, {{ $seats_json }}) === 'maintenance',
                                    }">
                                <span class="w-1.5 h-1.5 rounded-full" 
                                        :class="{
                                            'bg-theme-accent-text': getTableStatus('{{ $table->id }}', {{ $is_active ? 'true' : 'false' }}, {{ $is_booked ? 'true' : 'false' }}, {{ $seats_json }}) === 'available',
                                            'bg-theme-text-muted': getTableStatus('{{ $table->id }}', {{ $is_active ? 'true' : 'false' }}, {{ $is_booked ? 'true' : 'false' }}, {{ $seats_json }}) === 'occupied',
                                            'bg-gray-400': getTableStatus('{{ $table->id }}', {{ $is_active ? 'true' : 'false' }}, {{ $is_booked ? 'true' : 'false' }}, {{ $seats_json }}) === 'maintenance',
                                        }"></span>
                                <span x-text="getTableStatus('{{ $table->id }}', {{ $is_active ? 'true' : 'false' }}, {{ $is_booked ? 'true' : 'false' }}, {{ $seats_json }}).replace('_', ' ').toUpperCase()"></span>
                            </div>
                        </div>
                        
                        <div class="flex gap-4">
                            <div class="flex items-center gap-1.5 text-[0.85rem] font-semibold text-theme-text-muted">
                                <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                                {{ $table->seats->count() }} seats
                            </div>
                            <div class="flex items-center gap-1.5 text-[0.85rem] font-semibold text-theme-text-muted">
                                <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><polyline points="9 11 12 14 22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>
                                {{ $table->seats->where('is_booked', false)->count() }} available
                            </div>
                        </div>
                    </div>
                    
                    {{-- Visual Table Section --}}
                    <div class="p-10 flex justify-center items-center bg-[#FAFAFA]">
                        <div class="relative w-80 h-80">
                            <svg class="w-full h-full" viewBox="0 0 320 320">
                                <!-- TABLE (Hexagon) -->
                                <polygon @click="toggleTable('{{ $table->id }}', {{ $is_active ? 'true' : 'false' }}, {{ $is_booked ? 'true' : 'false' }}, {{ $seats_json }})"
                                            :class="{
                                                'stroke-amber fill-transparent hover:stroke-[#F59E0B] hover:stroke-4': !isTableSelected('{{ $table->id }}', {{ $seats_json }}) && getTableStatus('{{ $table->id }}', {{ $is_active ? 'true' : 'false' }}, {{ $is_booked ? 'true' : 'false' }}, {{ $seats_json }}) === 'available',
                                                'fill-crimson/20 stroke-crimson stroke-4': isTableSelected('{{ $table->id }}', {{ $seats_json }}),
                                                'fill-theme-accent-bg stroke-theme-border': !isTableSelected('{{ $table->id }}', {{ $seats_json }}) && getTableStatus('{{ $table->id }}', {{ $is_active ? 'true' : 'false' }}, {{ $is_booked ? 'true' : 'false' }}, {{ $seats_json }}) === 'occupied',
                                                'fill-gray-200 stroke-gray-400 cursor-not-allowed': getTableStatus('{{ $table->id }}', {{ $is_active ? 'true' : 'false' }}, {{ $is_booked ? 'true' : 'false' }}, {{ $seats_json }}) === 'maintenance',
                                                'cursor-pointer': {{ $is_active ? 'true' : 'false' }} && getTableStatus('{{ $table->id }}', {{ $is_active ? 'true' : 'false' }}, {{ $is_booked ? 'true' : 'false' }}, {{ $seats_json }}) !== 'maintenance'
                                            }"
                                            class="transition-all duration-300 stroke-3"
                                            fill="transparent"
                                            points="{{ hexPoints(160, 160, 85) }}" />
                                
                                <text x="160" y="152" 
                                        :class="isTableSelected('{{ $table->id }}', {{ $seats_json }}) ? 'fill-white' : 'fill-theme-text-muted'"
                                        class="text-[9px] font-bold uppercase pointer-events-none tracking-widest transition-all"
                                        text-anchor="middle"
                                        dominant-baseline="middle">TABLE</text>
                                <text x="160" y="172" 
                                        :class="isTableSelected('{{ $table->id }}', {{ $seats_json }}) ? 'fill-white' : 'fill-theme-text-primary'"
                                        class="text-sm font-bold pointer-events-none transition-all"
                                        text-anchor="middle"
                                        dominant-baseline="middle">{{ $table->table_number }}</text>
                                
                                @foreach($table->seats as $index => $seat)
                                @php 
                                    $pos = seatPosition($index, 160, 160, 115); 
                                    $is_seat_booked = $seat->is_booked;
                                    $status = $is_seat_booked ? ($is_booked ? 'reserved' : 'occupied') : 'available';
                                @endphp
                                <g class="transition-all duration-300" 
                                    @click="toggleSeat('{{ $table->id }}', '{{ $seat->seat_number }}', {{ $is_seat_booked ? 'true' : 'false' }})"
                                    transform="rotate({{ $pos['rotation'] }}, {{ $pos['x'] }}, {{ $pos['y'] }})">
                                    
                                    <rect class="transition-all duration-200"
                                            :class="{
                                                'fill-theme-accent-bg stroke-theme-border stroke-2 cursor-not-allowed': {{ $is_seat_booked ? 'true' : 'false' }} && !isSeatSelected('{{ $table->id }}', '{{ $seat->seat_number }}'),
                                                'fill-theme-surface stroke-theme-border stroke-2 cursor-pointer': !{{ $is_seat_booked ? 'true' : 'false' }} && !isSeatSelected('{{ $table->id }}', '{{ $seat->seat_number }}') && getTableStatus('{{ $table->id }}', {{ $is_active ? 'true' : 'false' }}, {{ $is_booked ? 'true' : 'false' }}, {{ $seats_json }}) !== 'maintenance',
                                                'fill-crimson/80 stroke-crimson stroke-3': isSeatSelected('{{ $table->id }}', '{{ $seat->seat_number }}'),
                                                'fill-gray-200 stroke-gray-400 stroke-2': getTableStatus('{{ $table->id }}', {{ $is_active ? 'true' : 'false' }}, {{ $is_booked ? 'true' : 'false' }}, {{ $seats_json }}) === 'maintenance'
                                            }"
                                            fill="transparent"
                                            x="{{ $pos['x'] - 16 }}" y="{{ $pos['y'] - 16 }}" width="32" height="32" rx="6" />
                                    
                                    <text x="{{ $pos['x'] }}" y="{{ $pos['y'] + 2 }}" 
                                            class="text-[10px] font-semibold pointer-events-none transition-all"
                                            :class="{
                                                'fill-white font-bold': isSeatSelected('{{ $table->id }}', '{{ $seat->seat_number }}'),
                                                'fill-theme-text-muted opacity-50': {{ $is_seat_booked ? 'true' : 'false' }} && !isSeatSelected('{{ $table->id }}', '{{ $seat->seat_number }}'),
                                                'fill-theme-text-muted': !{{ $is_seat_booked ? 'true' : 'false' }} && !isSeatSelected('{{ $table->id }}', '{{ $seat->seat_number }}'),
                                                'fill-gray-400!': getTableStatus('{{ $table->id }}', {{ $is_active ? 'true' : 'false' }}, {{ $is_booked ? 'true' : 'false' }}, {{ $seats_json }}) === 'maintenance'
                                            }"
                                            text-anchor="middle"
                                            transform="rotate({{ -$pos['rotation'] }}, {{ $pos['x'] }}, {{ $pos['y'] + 2 }})">S{{ $seat->seat_number }}</text>
                                </g>
                                @endforeach
                            </svg>
                        </div>
                    </div>
                    
                    <div class="p-5 px-6 bg-theme-surface border-t border-theme-border flex justify-between items-center">
                        <div class="text-[0.9rem] font-medium" :class="selections['{{ $table->id }}'] && selections['{{ $table->id }}'].length > 0 ? 'text-theme-text-primary' : 'text-theme-text-muted'">
                            <span x-html="selections['{{ $table->id }}'] && selections['{{ $table->id }}'].length > 0 ? '<strong>' + selections['{{ $table->id }}'].length + '</strong> seat' + (selections['{{ $table->id }}'].length > 1 ? 's' : '') + ' selected' : 'No seats selected'"></span>
                        </div>
                        <button @click="openReservationModal('{{ $table->id }}')" 
                                :disabled="!selections['{{ $table->id }}'] || selections['{{ $table->id }}'].length === 0"
                                class="px-6 py-2.5 bg-transparent border-[1.5px] border-amber text-amber rounded-lg text-sm font-semibold hover:bg-amber/10 transition-all duration-200 disabled:border-theme-border disabled:text-theme-text-muted/40 disabled:cursor-not-allowed active:scale-95">
                            Reserve
                        </button>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

            <!-- Room View -->
            <div x-show="view === 'room'" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4" x-transition:enter-end="opacity-100 translate-y-0" class="relative">
                <div class="bg-theme-surface border border-theme-border rounded-2xl p-10 overflow-hidden shadow-sm">
                    {{-- Legend --}}
                        <div class="flex flex-wrap gap-8 pb-8 mb-10 border-b border-theme-border">
                        <div class="flex items-center gap-2.5">
                            <div class="w-4 h-4 rounded bg-theme-surface border-2 border-theme-border"></div>
                            <span class="text-[10px] font-bold text-theme-text-muted uppercase tracking-widest">Available</span>
                        </div>
                        <div class="flex items-center gap-2.5">
                            <div class="w-4 h-4 rounded bg-crimson border-2 border-crimson shadow-btn-primary"></div>
                            <span class="text-[10px] font-bold text-theme-text-muted uppercase tracking-widest">Selected</span>
                        </div>
                        <div class="flex items-center gap-2.5">
                            <div class="w-4 h-4 rounded bg-theme-accent-bg border-2 border-theme-border"></div>
                            <span class="text-[10px] font-bold text-theme-text-muted uppercase tracking-widest">Occupied</span>
                        </div>
                        <div class="flex items-center gap-2.5">
                            <div class="w-4 h-4 rounded bg-gray-200 border-2 border-gray-400"></div>
                            <span class="text-[10px] font-bold text-theme-text-muted uppercase tracking-widest">Maintenance</span>
                        </div>
                    </div>

                    {{-- Layout Container --}}
                    <div class="room-layout__canvas relative w-full h-[700px] bg-[#FCFCFC] border-2 border-[#E8E8E8] rounded-lg overflow-auto custom-scrollbar">
                        <div class="room-layout__canvas-inner min-w-[1200px] min-h-[750px] relative p-16">
                            {{-- Screen/Wall Indicators --}}
                            <div class="absolute top-[30px] left-1/2 -translate-x-1/2 w-[600px] h-[25px] bg-linear-to-b from-[#1d1d1f] to-[#1d1d1f]/80 rounded flex items-center justify-center shadow-md">
                                <span class="text-[0.65rem] font-bold text-charcoal uppercase tracking-[0.15em]">SCREEN</span>
                            </div>
                            <div class="absolute top-1/2 left-[20px] -translate-y-1/2 w-[60px] h-[40px] bg-theme-surface border-3 border-theme-border border-l-0 rounded-r-md flex items-center justify-center">
                                    <span class="absolute -left-[45px] text-[0.65rem] font-semibold text-theme-text-muted uppercase tracking-widest -rotate-90">EXIT</span>
                                    <div class="w-1.5 h-1.5 bg-theme-border rounded-full mr-1.5"></div>
                            </div>

                            {{-- Tables Positioning Logic --}}
                            @php
                                $positions = [
                                    ['x' => 150, 'y' => 120], ['x' => 450, 'y' => 120], ['x' => 750, 'y' => 120],
                                    ['x' => 300, 'y' => 380], ['x' => 600, 'y' => 380], ['x' => 900, 'y' => 380],
                                    ['x' => 150, 'y' => 540], ['x' => 450, 'y' => 540], ['x' => 750, 'y' => 540],
                                    ['x' => 300, 'y' => 700], ['x' => 600, 'y' => 700], ['x' => 900, 'y' => 700]
                                ];
                            @endphp

                            @foreach($tables as $index => $table)
                            @php
                                $pos_xy = $positions[$index % count($positions)];
                                $is_active = $table->is_active ?? true;
                                $is_booked = $table->is_booked ?? false;
                                $seats = $table->seats->map(function($s) {
                                    return ['seat_number' => $s->seat_number, 'is_booked' => $s->is_booked];
                                });
                                $seats_json = json_encode($seats);
                            @endphp
                            <div class="absolute group" style="left: {{ $pos_xy['x'] }}px; top: {{ $pos_xy['y'] }}px;">
                                <div class="mb-2 text-center">
                                    <span class="text-[0.6rem] font-bold text-theme-text-muted uppercase tracking-widest transition-opacity whitespace-nowrap">TABLE {{ $table->table_number }}</span>
                                </div>
                                    <svg class="w-56 h-56" viewBox="0 0 220 220">
                                        <polygon @click="toggleTable('{{ $table->id }}', {{ $is_active ? 'true' : 'false' }}, {{ $is_booked ? 'true' : 'false' }}, {{ $seats_json }})"
                                                :class="{
                                                    'stroke-amber fill-transparent hover:stroke-amber-dark hover:stroke-4': !isTableSelected('{{ $table->id }}', {{ $seats_json }}) && getTableStatus('{{ $table->id }}', {{ $is_active ? 'true' : 'false' }}, {{ $is_booked ? 'true' : 'false' }}, {{ $seats_json }}) === 'available',
                                                    'fill-crimson/20 stroke-crimson stroke-4': isTableSelected('{{ $table->id }}', {{ $seats_json }}),
                                                    'fill-theme-accent-bg stroke-theme-border': !isTableSelected('{{ $table->id }}', {{ $seats_json }}) && getTableStatus('{{ $table->id }}', {{ $is_active ? 'true' : 'false' }}, {{ $is_booked ? 'true' : 'false' }}, {{ $seats_json }}) === 'occupied',
                                                    'fill-gray-200 stroke-gray-400 cursor-not-allowed': getTableStatus('{{ $table->id }}', {{ $is_active ? 'true' : 'false' }}, {{ $is_booked ? 'true' : 'false' }}, {{ $seats_json }}) === 'maintenance',
                                                    'cursor-pointer': {{ $is_active ? 'true' : 'false' }} && getTableStatus('{{ $table->id }}', {{ $is_active ? 'true' : 'false' }}, {{ $is_booked ? 'true' : 'false' }}, {{ $seats_json }}) !== 'maintenance'
                                                }"
                                                class="transition-all duration-300 stroke-3"
                                                fill="transparent"
                                                points="{{ hexPoints(110, 110, 60) }}" />
                                        
                                        <text x="110" y="115" 
                                            :class="isTableSelected('{{ $table->id }}', {{ $seats_json }}) ? 'fill-white' : 'fill-theme-text-primary'"
                                            class="text-sm font-bold pointer-events-none transition-all"
                                            text-anchor="middle"
                                            dominant-baseline="middle">{{ $table->table_number }}</text>
                                        
                                        @foreach($table->seats as $seatIndex => $seat)
                                        @php 
                                            $seat_pos = seatPosition($seatIndex, 110, 110, 88); 
                                            $is_seat_booked = $seat->is_booked;
                                            $status = $is_seat_booked ? ($is_booked ? 'reserved' : 'occupied') : 'available';
                                        @endphp
                                        <g class="transition-all duration-300" 
                                            @click="toggleSeat('{{ $table->id }}', '{{ $seat->seat_number }}', {{ $is_seat_booked ? 'true' : 'false' }})"
                                            transform="rotate({{ $seat_pos['rotation'] }}, {{ $seat_pos['x'] }}, {{ $seat_pos['y'] }})">
                                            
                                            <rect class="transition-all duration-200"
                                                :class="{
                                                    'fill-theme-accent-bg stroke-theme-border stroke-2 cursor-not-allowed': {{ $is_seat_booked ? 'true' : 'false' }} && !isSeatSelected('{{ $table->id }}', '{{ $seat->seat_number }}'),
                                                    'fill-white stroke-theme-border stroke-2 cursor-pointer': !{{ $is_seat_booked ? 'true' : 'false' }} && !isSeatSelected('{{ $table->id }}', '{{ $seat->seat_number }}') && getTableStatus('{{ $table->id }}', {{ $is_active ? 'true' : 'false' }}, {{ $is_booked ? 'true' : 'false' }}, {{ $seats_json }}) !== 'maintenance',
                                                    'fill-crimson/80 stroke-crimson stroke-3': isSeatSelected('{{ $table->id }}', '{{ $seat->seat_number }}'),
                                                    'fill-gray-200 stroke-gray-400 stroke-2': getTableStatus('{{ $table->id }}', {{ $is_active ? 'true' : 'false' }}, {{ $is_booked ? 'true' : 'false' }}, {{ $seats_json }}) === 'maintenance'
                                                }"
                                                fill="transparent"
                                                x="{{ $seat_pos['x'] - 14 }}" y="{{ $seat_pos['y'] - 14 }}" width="28" height="28" rx="4" />
                                            
                                            <text x="{{ $seat_pos['x'] }}" y="{{ $seat_pos['y'] + 1 }}" 
                                                class="text-[9px] font-semibold pointer-events-none transition-all"
                                                :class="{
                                                    'fill-white font-bold': isSeatSelected('{{ $table->id }}', '{{ $seat->seat_number }}'),
                                                    'fill-theme-text-muted opacity-50': {{ $is_seat_booked ? 'true' : 'false' }} && !isSeatSelected('{{ $table->id }}', '{{ $seat->seat_number }}'),
                                                    'fill-theme-text-muted': !{{ $is_seat_booked ? 'true' : 'false' }} && !isSeatSelected('{{ $table->id }}', '{{ $seat->seat_number }}'),
                                                    'fill-gray-400!': getTableStatus('{{ $table->id }}', {{ $is_active ? 'true' : 'false' }}, {{ $is_booked ? 'true' : 'false' }}, {{ $seats_json }}) === 'maintenance'
                                                }"
                                                text-anchor="middle"
                                                transform="rotate({{ -$seat_pos['rotation'] }}, {{ $seat_pos['x'] }}, {{ $seat_pos['y'] + 1 }})">S{{ $seat->seat_number }}</text>
                                        </g>
                                        @endforeach
                                    </svg>
                            </div>
                            @endforeach
                        </div>
                    </div>

                    {{-- Footer Selection Panel --}}
                    <div class="mt-6 p-6 bg-theme-surface border border-theme-border rounded-xl flex justify-between items-center gap-5 shadow-sm">
                        <div class="flex gap-8">
                            <div class="flex flex-col gap-1">
                                <span class="text-[0.75rem] font-semibold text-theme-text-muted uppercase tracking-widest">Active Tables</span>
                                <span class="text-xl font-bold text-theme-text-primary tracking-tight" x-text="totalSelectedTables">0</span>
                            </div>
                            <div class="flex flex-col gap-1">
                                <span class="text-[0.75rem] font-semibold text-theme-text-muted uppercase tracking-widest">Total Dedicated Seats</span>
                                <span class="text-xl font-bold text-theme-text-primary tracking-tight" x-text="totalSelectedSeats">0</span>
                            </div>
                        </div>
                        <button @click="openReservationModal()" 
                                :disabled="totalSelectedSeats === 0"
                                class="px-10 py-3 bg-transparent border-[1.5px] border-amber text-amber rounded-lg text-sm font-semibold hover:bg-amber/10 transition-all duration-200 disabled:border-theme-border disabled:text-theme-text-muted/40 disabled:cursor-not-allowed active:scale-95">
                            RESERVE SELECTION
                        </button>
                    </div>
                </div>
            </div>

            {{-- Confirmation Modal --}}
            <template x-teleport="body">
                <div x-show="showConfirmModal" 
                        class="fixed inset-0 z-9999 flex items-center justify-center p-6 bg-charcoal/40 backdrop-blur-md"
                        x-cloak
                        x-transition:enter="transition ease-out duration-300"
                        x-transition:enter-start="opacity-0"
                        x-transition:enter-end="opacity-100"
                        x-transition:leave="transition ease-in duration-200"
                        x-transition:leave-start="opacity-100"
                        x-transition:leave-end="opacity-0">
                    
                    <div class="bg-theme-surface rounded-2xl w-full max-w-md overflow-hidden shadow-2xl"
                            @click.outside="showConfirmModal = false"
                            x-show="showConfirmModal"
                            x-transition:enter="ease-out duration-300 transform"
                            x-transition:enter-start="scale-95 opacity-0"
                            x-transition:enter-end="scale-100 opacity-100">
                        
                        <div class="p-8 pb-4 border-b border-theme-border flex justify-between items-center">
                            <h3 class="text-xl font-bold text-theme-text-primary tracking-tight">Confirm Booking</h3>
                            <button @click="showConfirmModal = false" class="text-theme-text-muted hover:text-theme-text-primary transition">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M6 18L18 6M6 6l12 12"></path></svg>
                            </button>
                        </div>
                        
                        <div class="p-8 space-y-4">
                            <div class="flex justify-between items-center py-3 border-b border-gray-50">
                                <span class="text-[0.8rem] font-semibold text-gray-500 uppercase tracking-widest">Date</span>
                                <span class="text-[0.9rem] font-medium text-[#1d1d1f]">{{ \Carbon\Carbon::parse($date)->format('F j, Y') }}</span>
                            </div>
                            <div class="flex justify-between items-center py-3 border-b border-gray-50">
                                <span class="text-[0.8rem] font-semibold text-gray-500 uppercase tracking-widest">Time Window</span>
                                <span class="text-[0.9rem] font-medium text-[#1d1d1f]">{{ $startTime }} ({{ $duration }} mins)</span>
                            </div>
                            
                            <template x-if="currentTableId">
                                <div class="flex justify-between items-center py-3 border-b border-theme-accent-subtle">
                                    <span class="text-[0.8rem] font-semibold text-theme-text-muted uppercase tracking-widest">Selected Seats</span>
                                    <span class="text-[0.9rem] font-semibold text-amber" x-text="selections[currentTableId] ? selections[currentTableId].join(', ') : ''"></span>
                                </div>
                            </template>
                            <template x-if="!currentTableId">
                                <div class="max-h-48 overflow-y-auto custom-scrollbar pr-2 space-y-3 pt-2">
                                    <template x-for="(seats, tableId) in selections" :key="tableId">
                                        <template x-if="seats.length > 0">
                                            <div class="flex justify-between items-center bg-theme-bg p-3 rounded-lg border border-theme-border">
                                                <span class="text-[0.8rem] font-black text-theme-text-primary uppercase tracking-widest">HIVE <span x-text="tableId"></span></span>
                                                <span class="text-[0.85rem] font-bold text-amber" x-text="seats.join(', ')"></span>
                                            </div>
                                        </template>
                                    </template>
                                </div>
                            </template>
                            
                            <div class="flex justify-between pt-6 items-center">
                                <span class="text-[0.8rem] font-semibold text-theme-text-muted uppercase tracking-widest">Total Reservations</span>
                                <span class="text-xl font-bold text-amber tracking-tight" x-text="totalSelectedSeats + ' Seats'"></span>
                            </div>

                            <div class="flex gap-3 pt-6">
                                <button @click="showConfirmModal = false" :disabled="isSubmitting" class="flex-1 py-3 bg-theme-accent-subtle text-theme-text-muted rounded-lg font-semibold hover:bg-theme-accent-bg hover:text-theme-text-primary transition-all active:scale-95 disabled:opacity-50">Cancel</button>
                                <button @click="confirmBooking()" :disabled="isSubmitting" class="flex-1 py-3 bg-accent-gradient text-white rounded-lg font-semibold shadow-btn-primary hover:shadow-btn-primary-hover hover:-translate-y-0.5 transition-all active:scale-95 flex justify-center items-center disabled:opacity-50 disabled:cursor-wait">
                                    <span x-show="!isSubmitting">Confirm</span>
                                    <span x-show="isSubmitting" class="animate-pulse">Processing...</span>
                                </button>
                            </div>
                        </div>
                        
                        <div class="bg-[#FFC107] p-3 text-center">
                            <p class="text-[0.65rem] font-bold text-[#1d1d1f]/60 uppercase tracking-widest">Request will be reviewed by admin for approval</p>
                        </div>
                    </div>
                </div>
            </template>
        </div>
    </div>

@push('styles')
<style>
    [x-cloak] { display: none !important; }
    .custom-scrollbar::-webkit-scrollbar { width: 6px; height: 6px; }
    .custom-scrollbar::-webkit-scrollbar-track { background: var(--bg); border-radius: 10px; }
    .custom-scrollbar::-webkit-scrollbar-thumb { background: var(--border); border-radius: 10px; }
    .custom-scrollbar::-webkit-scrollbar-thumb:hover { background: var(--text-muted); }
    .text-anchor-middle { text-anchor: middle; }
    .border-3 { border-width: 3px; }
</style>
@endpush
@endsection