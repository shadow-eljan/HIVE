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

            // Reactive state — updated live by filterApp via 'tablesUpdated' event
            tablesData:       window.__bookingTablesData,
            bookingDate:      window.__bookingDate,
            bookingStartTime: window.__bookingStartTime,
            bookingDuration:  window.__bookingDuration,
            warning:          @json($warning ?? null),

            roomPositions: [
                {x:150,y:120},{x:450,y:120},{x:750,y:120},
                {x:300,y:380},{x:600,y:380},{x:900,y:380},
                {x:150,y:540},{x:450,y:540},{x:750,y:540},
                {x:300,y:700},{x:600,y:700},{x:900,y:700},
            ],

            get formattedDateShort() {
                if (!this.bookingDate) return '';
                const d = new Date(this.bookingDate + 'T00:00:00');
                return d.toLocaleDateString('en', { month: 'short', day: 'numeric' });
            },

            get formattedDateLong() {
                if (!this.bookingDate) return '';
                const d = new Date(this.bookingDate + 'T00:00:00');
                return d.toLocaleDateString('en', { month: 'long', day: 'numeric', year: 'numeric' });
            },

            tablePos(i) { return this.roomPositions[i % this.roomPositions.length]; },

            // Port of PHP hexPoints()
            hexPts(cx, cy, r) {
                const pts = [];
                for (let i = 0; i < 6; i++) {
                    const a = (Math.PI / 3) * i - Math.PI / 2;
                    pts.push((Math.round((cx + r * Math.cos(a)) * 10) / 10) + ',' + (Math.round((cy + r * Math.sin(a)) * 10) / 10));
                }
                return pts.join(' ');
            },

            // Port of PHP seatPosition() — augments each seat with pos:{x,y,rotation}
            seatsWithPos(seats, cx, cy, radius) {
                return seats.map((seat, i) => {
                    const a = (Math.PI / 3) * i;
                    return Object.assign({}, seat, { pos: { x: cx + radius * Math.cos(a), y: cy + radius * Math.sin(a), rotation: (a * 180 / Math.PI) + 90 } });
                });
            },

            notify(message, type = 'success', title = 'Notification') {
                window.dispatchEvent(new CustomEvent('notify', { detail: { message, type, title } }));
            },

            getTableNum(id) { const t = this.tablesData.find(t => t.id == id); return t ? t.table_number : id; },

            getTableStatus(tableId, is_active, is_booked, seats) {
                if (!is_active) return 'maintenance';
                const busySeats = seats.filter(s => s.is_booked).length;
                if (is_booked || busySeats === seats.length) return 'occupied';
                return 'available';
            },

            toggleSeat(tableId, seatId, isOccupied) {
                if (isOccupied) return;
                if (!this.selections[tableId]) this.selections[tableId] = [];
                var seatStr = seatId.toString();
                var index = this.selections[tableId].indexOf(seatStr);
                if (index > -1) { this.selections[tableId].splice(index, 1); } else { this.selections[tableId].push(seatStr); }
                this.selections[tableId] = [].concat(this.selections[tableId]);
                this.selections = Object.assign({}, this.selections);
            },

            toggleTable(tableId, is_active, is_booked, seats) {
                if (!is_active || is_booked) return;
                var avail = seats.filter(s => !s.is_booked).map(s => s.seat_number.toString());
                var cur = this.selections[tableId] || [];
                this.selections[tableId] = (avail.length > 0 && avail.every(s => cur.includes(s))) ? [] : avail;
                this.selections = Object.assign({}, this.selections);
            },

            isSeatSelected(tableId, seatId) {
                return this.selections[tableId] && this.selections[tableId].includes(seatId.toString());
            },

            isTableSelected(tableId, seats) {
                var avail = seats.filter(s => !s.is_booked).length;
                if (avail === 0) return false;
                return this.selections[tableId] && this.selections[tableId].length === avail;
            },

            get totalSelectedSeats() { return Object.values(this.selections).reduce((acc, c) => acc + c.length, 0); },
            get totalSelectedTables() { return Object.values(this.selections).filter(s => s.length > 0).length; },

            openReservationModal(tableId) {
                this.currentTableId = tableId || null;
                this.showConfirmModal = true;
            },

            confirmBooking() {
                if (this.isSubmitting) return;
                this.isSubmitting = true;
                var self = this;
                var date = this.bookingDate;
                var startTime = this.bookingStartTime;
                var duration = this.bookingDuration;

                if (self.currentTableId) {
                    fetch('/tables/' + self.currentTableId + '/book', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': window.__bookingCsrf, 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                        body: JSON.stringify({ date, start_time: startTime, duration })
                    })
                    .then(r => r.json().then(data => ({ ok: r.ok, data })))
                    .then(result => {
                        if (result.ok) { self.notify(result.data.message || 'Table reservation request sent!', 'success', 'Reservation Sent'); self.selections = {}; self.showConfirmModal = false; }
                        else { self.notify('Table booking failed: ' + (result.data.message || 'Unknown error'), 'error', 'Error'); }
                    })
                    .catch(() => self.notify('Network error during table booking.', 'error', 'Error'))
                    .finally(() => { self.isSubmitting = false; });
                    return;
                }

                var seatsToBook = [];
                Object.keys(self.selections).forEach(tableId => {
                    var tbl = self.tablesData.find(t => t.id == tableId);
                    if (!tbl) return;
                    self.selections[tableId].forEach(seatNum => {
                        var seatObj = tbl.seats.find(s => s.seat_number == seatNum);
                        if (seatObj) seatsToBook.push(seatObj.id);
                    });
                });

                if (seatsToBook.length === 0) { self.notify('No seats selected.', 'error', 'Selection Required'); self.isSubmitting = false; return; }

                var successCount = 0, errors = [], completed = 0;
                seatsToBook.forEach(seatId => {
                    fetch('/seats/' + seatId + '/book', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': window.__bookingCsrf, 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                        body: JSON.stringify({ date, start_time: startTime, duration })
                    })
                    .then(r => r.json().then(data => ({ ok: r.ok, data })))
                    .then(result => {
                        if (result.ok) { successCount++; }
                        else { var msg = result.data.message || 'Unknown error'; if (result.data.errors) msg = Object.values(result.data.errors).flat().join(', '); errors.push('Seat ' + seatId + ': ' + msg); }
                    })
                    .catch(() => errors.push('Seat ' + seatId + ': Network error'))
                    .finally(() => {
                        completed++;
                        if (completed === seatsToBook.length) {
                            self.isSubmitting = false;
                            if (successCount > 0) {
                                self.notify(errors.length === 0 ? 'Successfully booked ' + successCount + ' seats!' : 'Booked ' + successCount + ' seats. Some failed:\n' + errors.join('\n'), errors.length === 0 ? 'success' : 'error', errors.length === 0 ? 'Success' : 'Partial Success');
                                self.selections = {}; self.showConfirmModal = false;
                            } else { self.notify('Booking failed:\n' + errors.join('\n'), 'error', 'Error'); }
                        }
                    });
                });
            },

            init() {
                window.addEventListener('tablesUpdated', (e) => {
                    this.tablesData       = e.detail.tables;
                    this.bookingDate      = e.detail.date;
                    this.bookingStartTime = e.detail.startTime;
                    this.bookingDuration  = e.detail.duration;
                    this.warning          = e.detail.warning ?? null;
                    this.selections       = {};
                    this.$nextTick(() => this.notify('Tables updated for new time slot.', 'success', 'Availability refreshed'));
                });
            }
        };
    }

    function filterApp() {
        return {
            collapsed: false,
            quickActive: null,
            isLoading: false,
            debounceTimer: null,

            selectedDate: '{{ $date }}',
            selectedDateLabel: '{{ \Carbon\Carbon::parse($date)->format("D d M") }}',
            selectedTime: '{{ $startTime }}',
            selectedDuration: {{ $duration }},

            durations: [
                { value: 15, label: '15 min' }, { value: 30, label: '30 min' },
                { value: 60, label: '1 hour' }, { value: 120, label: '2 hours' }, { value: 180, label: '3 hours' },
            ],

            get calDays() {
                const days = [], labels = ['Mo','Tu','We','Th','Fr','Sa','Su'], pool = ['high','high','mid','high','low','high','mid'];
                for (let i = 0; i < 7; i++) {
                    const d = new Date(); d.setDate(d.getDate() + i);
                    days.push({ date: d.toISOString().split('T')[0], day: d.getDate(), label: labels[(d.getDay()+6)%7], past: false, avail: pool[i] });
                }
                return days;
            },

            get timeSlots() {
                const taken = ['8:00','8:30','9:00','12:00','12:30'], slots = [];
                for (let h = 8; h < 20; h++) ['00','30'].forEach(m => slots.push({ time: h+':'+m, taken: taken.includes(h+':'+m) }));
                return slots;
            },

            pickDate(d) { this.quickActive = null; this.selectedDate = d.date; this.selectedDateLabel = d.label+' '+d.day+' '+new Date(d.date+'T00:00:00').toLocaleString('en',{month:'short'}); this.triggerFetch(); },
            pickTime(t) { this.quickActive = null; this.selectedTime = t; this.triggerFetch(); },
            pickDuration(v) { this.quickActive = null; this.selectedDuration = v; this.triggerFetch(); },

            quickPick(which) {
                this.quickActive = which;
                const today = new Date(), tomorrow = new Date(today), friday = new Date(today);
                tomorrow.setDate(today.getDate()+1);
                friday.setDate(today.getDate() + ((5-today.getDay()+7)%7 || 7));
                const map = { now:{date:today,time:this._roundToNext30(),dur:60}, tomorrow:{date:tomorrow,time:'9:00',dur:60}, friday:{date:friday,time:'9:00',dur:60} };
                const pick = map[which];
                this.selectedDate = pick.date.toISOString().split('T')[0];
                this.selectedTime = pick.time; this.selectedDuration = pick.dur;
                const labels = ['Su','Mo','Tu','We','Th','Fr','Sa'];
                this.selectedDateLabel = labels[pick.date.getDay()]+' '+pick.date.getDate()+' '+pick.date.toLocaleString('en',{month:'short'});
                this.triggerFetch();
            },

            _roundToNext30() { const n = new Date(), m = n.getMinutes(), h = n.getHours(); return m < 30 ? h+':30' : (h+1)+':00'; },

            triggerFetch() { clearTimeout(this.debounceTimer); this.debounceTimer = setTimeout(() => this.fetchTables(), 400); },

            fetchTables() {
                if (!this.selectedDate || !this.selectedTime || !this.selectedDuration) return;
                this.isLoading = true;
                const params = new URLSearchParams({ date: this.selectedDate, start_time: this.selectedTime, duration: this.selectedDuration });
                fetch(window.location.pathname + '?' + params.toString(), {
                    headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
                })
                .then(r => r.json())
                .then(data => {
                    history.replaceState({}, '', window.location.pathname + '?' + params.toString());
                    window.dispatchEvent(new CustomEvent('tablesUpdated', { detail: {
                        tables: data.tables, date: this.selectedDate,
                        startTime: this.selectedTime, duration: this.selectedDuration,
                        warning: data.warning ?? null,
                    }}));
                    setTimeout(() => { this.collapsed = true; }, 300);
                })
                .catch(() => window.dispatchEvent(new CustomEvent('notify', { detail: { message: 'Could not refresh tables. Please reload.', type: 'error', title: 'Error' } })))
                .finally(() => { this.isLoading = false; });
            },

            init() { if (this.selectedDate && this.selectedTime && this.selectedDuration) this.collapsed = true; }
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
            
            {{-- Smart Filter Bar --}}
            <div x-data="filterApp()" x-init="init()" class="mb-8">

                {{-- Expanded filter panel --}}
                <div x-show="!collapsed"
                     x-transition:enter="transition ease-out duration-300"
                     x-transition:enter-start="opacity-0 -translate-y-2"
                     x-transition:enter-end="opacity-100 translate-y-0"
                     x-transition:leave="transition ease-in duration-200"
                     x-transition:leave-start="opacity-100 translate-y-0"
                     x-transition:leave-end="opacity-0 -translate-y-2"
                     class="bg-theme-surface border border-theme-border rounded-2xl shadow-sm overflow-hidden">

                    {{-- Quick picks --}}
                    <div class="px-6 pt-5 pb-4 border-b border-theme-border/60">
                        <div class="flex items-center justify-between mb-3">
                            <p class="text-[0.7rem] font-bold text-theme-text-muted uppercase tracking-widest">Quick pick</p>
                            <button @click="collapsed = true"
                                    x-show="selectedDate && selectedTime && selectedDuration"
                                    class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-theme-bg border border-theme-border text-[0.72rem] font-semibold text-theme-text-muted hover:border-amber hover:text-amber transition-all duration-200">
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 15l7-7 7 7"/></svg>
                                Collapse
                            </button>
                        </div>
                        <div class="flex flex-wrap gap-2">
                            <button @click="quickPick('now')"
                                    :class="quickActive === 'now' ? 'bg-amber text-white border-amber' : 'bg-theme-bg text-theme-text-muted border-theme-border hover:border-amber hover:text-amber'"
                                    class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full border text-[0.78rem] font-semibold transition-all duration-200">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                                Now
                            </button>
                            <button @click="quickPick('tomorrow')"
                                    :class="quickActive === 'tomorrow' ? 'bg-amber text-white border-amber' : 'bg-theme-bg text-theme-text-muted border-theme-border hover:border-amber hover:text-amber'"
                                    class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full border text-[0.78rem] font-semibold transition-all duration-200">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                                Tomorrow 9am
                            </button>
                            <button @click="quickPick('friday')"
                                    :class="quickActive === 'friday' ? 'bg-amber text-white border-amber' : 'bg-theme-bg text-theme-text-muted border-theme-border hover:border-amber hover:text-amber'"
                                    class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full border text-[0.78rem] font-semibold transition-all duration-200">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/></svg>
                                This Friday
                            </button>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 divide-y md:divide-y-0 md:divide-x divide-theme-border/60">

                        {{-- Date mini-calendar --}}
                        <div class="px-6 py-5">
                            <p class="text-[0.7rem] font-bold text-theme-text-muted uppercase tracking-widest mb-3">Date</p>
                            <div class="flex gap-1.5 flex-wrap">
                                <template x-for="d in calDays" :key="d.date">
                                    <button @click="pickDate(d)"
                                            :disabled="d.past"
                                            :class="{
                                                'bg-amber text-white border-amber shadow-btn-primary': selectedDate === d.date,
                                                'bg-theme-bg border-theme-border text-theme-text-muted hover:border-amber hover:text-amber': selectedDate !== d.date && !d.past,
                                                'opacity-30 cursor-not-allowed bg-theme-bg border-theme-border text-theme-text-muted': d.past,
                                            }"
                                            class="flex flex-col items-center px-2.5 py-2 rounded-xl border text-center transition-all duration-200 min-w-[44px]">
                                        <span class="text-[0.6rem] font-bold uppercase tracking-wider" x-text="d.label"></span>
                                        <span class="text-[0.95rem] font-bold leading-tight" x-text="d.day"></span>
                                        <span class="mt-1 w-1.5 h-1.5 rounded-full"
                                              :class="{
                                                  'bg-emerald-400': d.avail === 'high',
                                                  'bg-amber':       d.avail === 'mid',
                                                  'bg-rose-400':    d.avail === 'low',
                                              }"></span>
                                    </button>
                                </template>
                            </div>
                            <div class="flex gap-3 mt-3">
                                <span class="flex items-center gap-1 text-[0.65rem] font-medium text-theme-text-muted"><span class="w-1.5 h-1.5 rounded-full bg-emerald-400 inline-block"></span>Available</span>
                                <span class="flex items-center gap-1 text-[0.65rem] font-medium text-theme-text-muted"><span class="w-1.5 h-1.5 rounded-full bg-amber inline-block"></span>Limited</span>
                                <span class="flex items-center gap-1 text-[0.65rem] font-medium text-theme-text-muted"><span class="w-1.5 h-1.5 rounded-full bg-rose-400 inline-block"></span>Full</span>
                            </div>
                        </div>

                        {{-- Time slot pills --}}
                        <div class="px-6 py-5">
                            <div class="flex items-center justify-between mb-3">
                                <p class="text-[0.7rem] font-bold text-theme-text-muted uppercase tracking-widest">Time slots</p>
                                <span class="text-[0.7rem] font-semibold text-amber" x-text="selectedTime ? selectedTime : 'None'"></span>
                            </div>
                            <div class="grid grid-cols-4 gap-1.5 max-h-36 overflow-y-auto custom-scrollbar pr-1">
                                <template x-for="slot in timeSlots" :key="slot.time">
                                    <button @click="!slot.taken && pickTime(slot.time)"
                                            :disabled="slot.taken"
                                            :class="{
                                                'bg-amber text-white border-amber shadow-btn-primary': selectedTime === slot.time,
                                                'bg-theme-bg border-theme-border text-theme-text-muted hover:border-amber hover:text-amber': selectedTime !== slot.time && !slot.taken,
                                                'bg-theme-accent-subtle text-theme-text-muted/40 border-theme-border cursor-not-allowed line-through': slot.taken,
                                            }"
                                            class="px-1 py-1.5 rounded-lg border text-[0.65rem] font-semibold transition-all duration-150 text-center"
                                            x-text="slot.time">
                                    </button>
                                </template>
                            </div>
                        </div>

                        {{-- Duration pills --}}
                        <div class="px-6 py-5">
                            <p class="text-[0.7rem] font-bold text-theme-text-muted uppercase tracking-widest mb-3">Duration</p>
                            <div class="flex flex-wrap gap-2">
                                <template x-for="dur in durations" :key="dur.value">
                                    <button @click="pickDuration(dur.value)"
                                            :class="{
                                                'bg-amber text-white border-amber shadow-btn-primary': selectedDuration === dur.value,
                                                'bg-theme-bg border-theme-border text-theme-text-muted hover:border-amber hover:text-amber': selectedDuration !== dur.value,
                                            }"
                                            class="px-4 py-2 rounded-xl border text-[0.78rem] font-semibold transition-all duration-200"
                                            x-text="dur.label">
                                    </button>
                                </template>
                            </div>
                        </div>

                    </div>
                </div>

                {{-- Collapsed summary bar (shows once a date has been selected and bar is collapsed) --}}
                <div x-show="collapsed"
                     x-transition:enter="transition ease-out duration-300"
                     x-transition:enter-start="opacity-0 translate-y-1"
                     x-transition:enter-end="opacity-100 translate-y-0"
                     x-cloak
                     class="bg-theme-surface border border-theme-border rounded-2xl px-5 py-3 flex items-center justify-between shadow-sm">
                    <div class="flex items-center gap-2 text-[0.85rem] font-semibold text-theme-text-primary flex-wrap">
                        <svg class="w-4 h-4 text-amber shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                        <span x-text="selectedDateLabel"></span>
                        <span class="text-theme-text-muted font-normal">·</span>
                        <span x-text="selectedTime"></span>
                        <span class="text-theme-text-muted font-normal">·</span>
                        <span x-text="durations.find(d => d.value === selectedDuration)?.label ?? selectedDuration + ' min'"></span>
                        <span x-show="isLoading" class="inline-flex items-center gap-1 text-[0.72rem] text-amber animate-pulse">
                            <svg class="w-3 h-3 animate-spin" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M4 12a8 8 0 018-8v8H4z"/></svg>
                            Updating...
                        </span>
                    </div>
                    <button @click="collapsed = false"
                            class="ml-4 shrink-0 px-3.5 py-1.5 rounded-full bg-theme-bg border border-theme-border text-[0.75rem] font-semibold text-theme-text-muted hover:border-amber hover:text-amber transition-all duration-200">
                        Edit filters
                    </button>
                </div>

            </div>
            
            <div x-show="warning" class="mb-6 p-4 bg-amber/10 border border-amber/20 rounded-xl flex items-start gap-3">
                <svg class="w-5 h-5 text-amber shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                <p class="text-sm font-medium text-amber-800" x-text="warning"></p>
            </div>
            
            {{-- Results Header with View Switcher --}}
            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-6 gap-4">
                <div class="text-[0.9rem] text-theme-text-muted font-medium flex flex-wrap items-center gap-2">
                    Showing <strong class="text-theme-text-primary font-semibold" x-text="tablesData.length + ' tables'">{{ $tables->count() }} tables</strong> for
                    <span class="text-theme-text-primary font-semibold" x-text="formattedDateShort + ', ' + bookingStartTime">{{ \Carbon\Carbon::parse($date)->format('M d') }}, {{ $startTime }}</span>
                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-amber/10 border border-amber/25 text-amber text-[0.7rem] font-semibold uppercase tracking-wider">
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        Admin approval required
                    </span>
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

                <div x-show="tablesData.length === 0" class="col-span-full flex flex-col items-center justify-center py-24 text-center" style="display: none;">
                    <div class="w-20 h-20 mb-6 rounded-full bg-theme-accent-bg flex items-center justify-center">
                        <svg class="w-10 h-10 text-theme-text-muted" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 016 3.75h2.25A2.25 2.25 0 0110.5 6v2.25a2.25 2.25 0 01-2.25 2.25H6a2.25 2.25 0 01-2.25-2.25V6zM3.75 15.75A2.25 2.25 0 016 13.5h2.25a2.25 2.25 0 012.25 2.25V18a2.25 2.25 0 01-2.25 2.25H6A2.25 2.25 0 013.75 18v-2.25zM13.5 6a2.25 2.25 0 012.25-2.25H18A2.25 2.25 0 0120.25 6v2.25A2.25 2.25 0 0118 10.5h-2.25a2.25 2.25 0 01-2.25-2.25V6zM13.5 15.75a2.25 2.25 0 012.25-2.25H18a2.25 2.25 0 012.25 2.25V18A2.25 2.25 0 0118 20.25h-2.25A2.25 2.25 0 0113.5 18v-2.25z"/></svg>
                    </div>
                    <h3 class="text-xl font-bold text-theme-text-primary mb-2">No tables available</h3>
                    <p class="text-sm text-theme-text-muted mb-6 max-w-xs">There are no tables available for this date and time. Try adjusting your filters.</p>
                </div>
                
                <div x-show="tablesData.length > 0" class="grid grid-cols-1 lg:grid-cols-2 2xl:grid-cols-3 gap-6" style="display: none;">
                <template x-for="table in tablesData" :key="table.id">
                <div class="bg-theme-surface border border-theme-border rounded-2xl overflow-hidden shadow-sm hover:shadow-[0_8px_24px_rgba(245,158,11,0.08)] hover:border-amber hover:-translate-y-0.5 transition-all duration-300 group" :class="{ 'opacity-60 cursor-not-allowed': !table.is_active }">
                    <div class="p-5 px-6 border-b border-theme-border">
                        <div class="flex justify-between items-start mb-3">
                            <div>
                                <div class="text-[0.75rem] font-semibold text-theme-text-muted uppercase tracking-widest mb-1 group-hover:text-amber transition-colors" x-text="'TABLE ' + table.table_number"></div>
                                <h3 class="text-xl font-bold text-theme-text-primary tracking-tight" x-text="'Table ' + table.table_number"></h3>
                            </div>
                                <div class="px-3 py-1.5 rounded-md text-[0.75rem] font-semibold uppercase tracking-wider flex items-center gap-1.5"
                                    :class="{
                                        'bg-theme-accent-bg text-theme-accent-text border-theme-border': getTableStatus(table.id, table.is_active, table.is_booked, table.seats) === 'available',
                                        'bg-theme-accent-subtle text-theme-text-muted border-theme-border': getTableStatus(table.id, table.is_active, table.is_booked, table.seats) === 'occupied',
                                        'bg-gray-100 text-gray-400 border-gray-200': getTableStatus(table.id, table.is_active, table.is_booked, table.seats) === 'maintenance',
                                    }">
                                <span class="w-1.5 h-1.5 rounded-full" 
                                        :class="{
                                            'bg-theme-accent-text': getTableStatus(table.id, table.is_active, table.is_booked, table.seats) === 'available',
                                            'bg-theme-text-muted': getTableStatus(table.id, table.is_active, table.is_booked, table.seats) === 'occupied',
                                            'bg-gray-400': getTableStatus(table.id, table.is_active, table.is_booked, table.seats) === 'maintenance',
                                        }"></span>
                                <span x-text="getTableStatus(table.id, table.is_active, table.is_booked, table.seats).replace('_', ' ').toUpperCase()"></span>
                            </div>
                        </div>
                        
                        <div class="flex gap-4">
                            <div class="flex items-center gap-1.5 text-[0.85rem] font-semibold text-theme-text-muted">
                                <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                                <span x-text="table.seats.length + ' seats'"></span>
                            </div>
                            <div class="flex items-center gap-1.5 text-[0.85rem] font-semibold text-theme-text-muted">
                                <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><polyline points="9 11 12 14 22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>
                                <span x-text="table.seats.filter(function(s) { return !s.is_booked; }).length + ' available'"></span>
                            </div>
                        </div>
                    </div>
                    
                    <div class="p-10 flex justify-center items-center bg-[#FAFAFA]">
                        <div class="relative w-80 h-80">
                            <svg class="w-full h-full" viewBox="0 0 320 320">
                                <polygon @click="toggleTable(table.id, table.is_active, table.is_booked, table.seats)"
                                            :class="{
                                                'stroke-amber fill-transparent hover:stroke-[#F59E0B] hover:stroke-4': !isTableSelected(table.id, table.seats) && getTableStatus(table.id, table.is_active, table.is_booked, table.seats) === 'available',
                                                'fill-crimson/20 stroke-crimson stroke-4': isTableSelected(table.id, table.seats),
                                                'fill-theme-accent-bg stroke-theme-border': !isTableSelected(table.id, table.seats) && getTableStatus(table.id, table.is_active, table.is_booked, table.seats) === 'occupied',
                                                'fill-gray-200 stroke-gray-400 cursor-not-allowed': getTableStatus(table.id, table.is_active, table.is_booked, table.seats) === 'maintenance',
                                                'cursor-pointer': table.is_active && getTableStatus(table.id, table.is_active, table.is_booked, table.seats) !== 'maintenance'
                                            }"
                                            class="transition-all duration-300 stroke-3"
                                            fill="transparent"
                                            :points="hexPts(160, 160, 85)" />
                                
                                <text x="160" y="152" 
                                        :class="isTableSelected(table.id, table.seats) ? 'fill-white' : 'fill-theme-text-muted'"
                                        class="text-[9px] font-bold uppercase pointer-events-none tracking-widest transition-all"
                                        text-anchor="middle"
                                        dominant-baseline="middle">TABLE</text>
                                <text x="160" y="172" 
                                        :class="isTableSelected(table.id, table.seats) ? 'fill-white' : 'fill-theme-text-primary'"
                                        class="text-sm font-bold pointer-events-none transition-all"
                                        text-anchor="middle"
                                        dominant-baseline="middle" x-text="table.table_number"></text>
                                
                                <template x-for="sd in seatsWithPos(table.seats, 160, 160, 115)" :key="sd.id">
                                <g class="transition-all duration-300" 
                                    @click="toggleSeat(table.id, sd.seat_number, sd.is_booked)"
                                    :transform="'rotate(' + sd.pos.rotation + ', ' + sd.pos.x + ', ' + sd.pos.y + ')'">
                                    
                                    <rect class="transition-all duration-200"
                                            :class="{
                                                'fill-theme-accent-bg stroke-theme-border stroke-2 cursor-not-allowed': sd.is_booked && !isSeatSelected(table.id, sd.seat_number),
                                                'fill-theme-surface stroke-theme-border stroke-2 cursor-pointer hover:fill-amber/20 hover:stroke-amber': !sd.is_booked && !isSeatSelected(table.id, sd.seat_number) && getTableStatus(table.id, table.is_active, table.is_booked, table.seats) !== 'maintenance',
                                                'fill-crimson/80 stroke-crimson stroke-3': isSeatSelected(table.id, sd.seat_number),
                                                'fill-gray-200 stroke-gray-400 stroke-2': getTableStatus(table.id, table.is_active, table.is_booked, table.seats) === 'maintenance'
                                            }"
                                            fill="transparent"
                                            :x="sd.pos.x - 16" :y="sd.pos.y - 16" width="32" height="32" rx="6" />
                                    
                                    <text :x="sd.pos.x" :y="sd.pos.y + 2" 
                                            class="text-[10px] font-semibold pointer-events-none transition-all"
                                            :class="{
                                                'fill-white font-bold': isSeatSelected(table.id, sd.seat_number),
                                                'fill-theme-text-muted opacity-50': sd.is_booked && !isSeatSelected(table.id, sd.seat_number),
                                                'fill-theme-text-muted': !sd.is_booked && !isSeatSelected(table.id, sd.seat_number),
                                                'fill-gray-400!': getTableStatus(table.id, table.is_active, table.is_booked, table.seats) === 'maintenance'
                                            }"
                                            text-anchor="middle"
                                            :transform="'rotate(' + (-sd.pos.rotation) + ', ' + sd.pos.x + ', ' + (sd.pos.y + 2) + ')'" x-text="'S' + sd.seat_number"></text>
                                </g>
                                </template>
                            </svg>
                        </div>
                        <p class="mt-2 text-center text-[0.68rem] font-medium text-theme-text-muted/60 tracking-wide">
                            Click seats or the table to select
                        </p>
                    </div>

                    <div class="px-6 py-2 border-t border-theme-border/60 bg-amber/5 flex items-center gap-1.5">
                        <svg class="w-3 h-3 text-amber shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <p class="text-[0.7rem] font-medium text-amber/80">Reservations are subject to admin approval</p>
                    </div>

                    <div class="p-5 px-6 bg-theme-surface border-t border-theme-border flex justify-between items-center">
                        <div class="text-[0.9rem] font-medium" :class="selections[table.id] && selections[table.id].length > 0 ? 'text-theme-text-primary' : 'text-theme-text-muted'">
                            <span x-html="selections[table.id] && selections[table.id].length > 0 ? '<strong>' + selections[table.id].length + '</strong> seat' + (selections[table.id].length > 1 ? 's' : '') + ' selected' : 'No seats selected'"></span>
                        </div>
                        <button @click="openReservationModal(table.id)" 
                                :disabled="!selections[table.id] || selections[table.id].length === 0"
                                class="px-6 py-2.5 bg-transparent border-[1.5px] border-amber text-amber rounded-lg text-sm font-semibold hover:bg-amber/10 transition-all duration-200 disabled:border-theme-border disabled:text-theme-text-muted/40 disabled:cursor-not-allowed active:scale-95">
                            Reserve
                        </button>
                    </div>
                </div>
                </template>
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
                    <div class="relative">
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



                            <div x-show="tablesData.length === 0" class="flex flex-col items-center justify-center h-full text-center py-24" style="display: none;">
                                <div class="w-20 h-20 mb-6 rounded-full bg-theme-accent-bg flex items-center justify-center">
                                    <svg class="w-10 h-10 text-theme-text-muted" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 016 3.75h2.25A2.25 2.25 0 0110.5 6v2.25a2.25 2.25 0 01-2.25 2.25H6a2.25 2.25 0 01-2.25-2.25V6zM3.75 15.75A2.25 2.25 0 016 13.5h2.25a2.25 2.25 0 012.25 2.25V18a2.25 2.25 0 01-2.25 2.25H6A2.25 2.25 0 013.75 18v-2.25zM13.5 6a2.25 2.25 0 012.25-2.25H18A2.25 2.25 0 0120.25 6v2.25A2.25 2.25 0 0118 10.5h-2.25a2.25 2.25 0 01-2.25-2.25V6zM13.5 15.75a2.25 2.25 0 012.25-2.25H18a2.25 2.25 0 012.25 2.25V18A2.25 2.25 0 0118 20.25h-2.25A2.25 2.25 0 0113.5 18v-2.25z"/></svg>
                                </div>
                                <h3 class="text-xl font-bold text-theme-text-primary mb-2">No tables available</h3>
                                <p class="text-sm text-theme-text-muted mb-6 max-w-xs">There are no tables available for this date and time. Try adjusting your filters.</p>
                            </div>
                            
                            <template x-for="(table, tableIndex) in tablesData" :key="table.id">
                            <div class="absolute group" :style="'left: ' + tablePos(tableIndex).x + 'px; top: ' + tablePos(tableIndex).y + 'px;'">
                                <div class="mb-2 text-center">
                                    <span class="text-[0.6rem] font-bold text-theme-text-muted uppercase tracking-widest transition-opacity whitespace-nowrap" x-text="'TABLE ' + table.table_number"></span>
                                </div>
                                    <svg class="w-56 h-56" viewBox="0 0 220 220">
                                        <polygon @click="toggleTable(table.id, table.is_active, table.is_booked, table.seats)"
                                                :class="{
                                                    'stroke-amber fill-transparent hover:stroke-amber-dark hover:stroke-4': !isTableSelected(table.id, table.seats) && getTableStatus(table.id, table.is_active, table.is_booked, table.seats) === 'available',
                                                    'fill-crimson/20 stroke-crimson stroke-4': isTableSelected(table.id, table.seats),
                                                    'fill-theme-accent-bg stroke-theme-border': !isTableSelected(table.id, table.seats) && getTableStatus(table.id, table.is_active, table.is_booked, table.seats) === 'occupied',
                                                    'fill-gray-200 stroke-gray-400 cursor-not-allowed': getTableStatus(table.id, table.is_active, table.is_booked, table.seats) === 'maintenance',
                                                    'cursor-pointer': table.is_active && getTableStatus(table.id, table.is_active, table.is_booked, table.seats) !== 'maintenance'
                                                }"
                                                class="transition-all duration-300 stroke-3"
                                                fill="transparent"
                                                :points="hexPts(110, 110, 60)" />
                                        
                                        <text x="110" y="115" 
                                            :class="isTableSelected(table.id, table.seats) ? 'fill-white' : 'fill-theme-text-primary'"
                                            class="text-sm font-bold pointer-events-none transition-all"
                                            text-anchor="middle"
                                            dominant-baseline="middle" x-text="table.table_number"></text>
                                        
                                        <template x-for="sd in seatsWithPos(table.seats, 110, 110, 88)" :key="sd.id">
                                        <g class="transition-all duration-300" 
                                            @click="toggleSeat(table.id, sd.seat_number, sd.is_booked)"
                                            :transform="'rotate(' + sd.pos.rotation + ', ' + sd.pos.x + ', ' + sd.pos.y + ')'">
                                            
                                            <rect class="transition-all duration-200"
                                                :class="{
                                                    'fill-theme-accent-bg stroke-theme-border stroke-2 cursor-not-allowed': sd.is_booked && !isSeatSelected(table.id, sd.seat_number),
                                                    'fill-white stroke-theme-border stroke-2 cursor-pointer hover:fill-amber/20 hover:stroke-amber': !sd.is_booked && !isSeatSelected(table.id, sd.seat_number) && getTableStatus(table.id, table.is_active, table.is_booked, table.seats) !== 'maintenance',
                                                    'fill-crimson/80 stroke-crimson stroke-3': isSeatSelected(table.id, sd.seat_number),
                                                    'fill-gray-200 stroke-gray-400 stroke-2': getTableStatus(table.id, table.is_active, table.is_booked, table.seats) === 'maintenance'
                                                }"
                                                fill="transparent"
                                                :x="sd.pos.x - 14" :y="sd.pos.y - 14" width="28" height="28" rx="4" />
                                            
                                            <text :x="sd.pos.x" :y="sd.pos.y + 1" 
                                                class="text-[9px] font-semibold pointer-events-none transition-all"
                                                :class="{
                                                    'fill-white font-bold': isSeatSelected(table.id, sd.seat_number),
                                                    'fill-theme-text-muted opacity-50': sd.is_booked && !isSeatSelected(table.id, sd.seat_number),
                                                    'fill-theme-text-muted': !sd.is_booked && !isSeatSelected(table.id, sd.seat_number),
                                                    'fill-gray-400!': getTableStatus(table.id, table.is_active, table.is_booked, table.seats) === 'maintenance'
                                                }"
                                                text-anchor="middle"
                                                :transform="'rotate(' + (-sd.pos.rotation) + ', ' + sd.pos.x + ', ' + (sd.pos.y + 1) + ')'" x-text="'S' + sd.seat_number"></text>
                                        </g>
                                        </template>
                                    </svg>
                            </div>
                            </template>
                        </div>
                    </div>
                    <div class="pointer-events-none absolute bottom-0 left-0 right-0 h-16 rounded-b-lg" style="background: linear-gradient(to bottom, transparent, rgba(252,252,252,0.92));"></div>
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
                                <span class="text-[0.9rem] font-medium text-[#1d1d1f]" x-text="formattedDateLong"></span>
                            </div>
                            <div class="flex justify-between items-center py-3 border-b border-gray-50">
                                <span class="text-[0.8rem] font-semibold text-gray-500 uppercase tracking-widest">Time Window</span>
                                <span class="text-[0.9rem] font-medium text-[#1d1d1f]" x-text="bookingStartTime + ' (' + bookingDuration + ' mins)'"></span>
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
                                                <span class="text-[0.8rem] font-black text-theme-text-primary uppercase tracking-widest">TABLE <span x-text="getTableNum(tableId)"></span></span>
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
