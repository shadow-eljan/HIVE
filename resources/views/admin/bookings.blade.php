    @extends('layouts.admin')

    @section('title', 'Booking Approvals - HMS Platform')

    @section('content')
        <div class="px-8 py-8 lg:px-10 lg:py-10 w-full relative">
            {{-- Hexagon Pattern Overlay --}}
            <div class="fixed inset-0 pointer-events-none z-0" style="background-image: url('{{ asset('images/hexagon-pattern.png') }}'); 
                            background-repeat: repeat; 
                            background-size: 750px; 
                            opacity: 0.085;"></div>

            <div class="w-full relative z-10">
                <div class="flex justify-between items-end mb-10">
                    <div>
                        <h1 class="font-sans text-4xl font-semibold text-theme-text-primary mb-2" style="letter-spacing: -0.03em; line-height: 1.1">Booking
                            Approvals</h1>
                        <p class="text-sm text-theme-text-muted">Review pending requests and manage physical asset handovers.
                        </p>
                    </div>
                    <a href="{{ route('admin.export.bookings') }}"
                        class="px-6 py-2.5 bg-accent-gradient text-white rounded-full text-sm font-medium border-[1.5px] border-amber shadow-btn-primary ring-4 ring-amber/5 hover:-translate-y-1 hover:shadow-btn-primary-hover transition-all duration-300 ease-in-out active:scale-95 inline-flex items-center gap-2 group">
                        <svg class="w-4 h-4 transition-transform group-hover:scale-110" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M9 19l3 3m0 0l3-3m-3 3V10">
                            </path>
                        </svg>
                        Export CSV
                    </a>
                </div>

                <div class="bg-theme-surface rounded-[2.5rem] shadow-sm border border-theme-border overflow-hidden">
                    <!-- Search & Filter -->
                    <div class="p-8 bg-theme-accent-subtle/30 border-b border-theme-border">
                        <form action="{{ request()->url() }}" method="GET"
                            class="flex flex-col md:flex-row gap-6 items-center justify-between">
                            <div class="flex-1 w-full max-w-xl relative group">
                                <div
                                    class="absolute left-6 top-1/2 -translate-y-1/2 text-theme-text-muted group-focus-within:text-amber transition-colors">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                                    </svg>
                                </div>
                                <input type="text" name="search" value="{{ request('search') }}"
                                    placeholder="Search by user name or ID..."
                                    class="w-full pl-16 pr-8 py-4 bg-theme-surface border border-theme-border rounded-2xl focus:ring-2 focus:ring-amber focus:border-amber focus:outline-none text-theme-text-primary font-medium placeholder:text-theme-text-muted/50 transition-all text-sm">
                            </div>

                            <div class="flex flex-wrap md:flex-nowrap gap-4 w-full md:w-auto items-center">
                                <div class="relative flex-1 md:flex-none">
                                    <select name="type"
                                        class="w-full px-6 py-4 border border-theme-border bg-theme-surface rounded-2xl text-xs font-bold uppercase tracking-widest focus:ring-2 focus:ring-amber focus:border-amber focus:outline-none shadow-sm min-w-[160px] text-theme-text-muted cursor-pointer transition-all appearance-none">
                                        <option value="">TYPE: ALL</option>
                                        <option value="seat" {{ request('type') == 'seat' ? 'selected' : '' }}>SEATS</option>
                                        <option value="coworking_table" {{ request('type') == 'coworking_table' ? 'selected' : '' }}>TABLES</option>
                                        <option value="book" {{ request('type') == 'book' ? 'selected' : '' }}>BOOKS</option>
                                    </select>
                                    <div
                                        class="absolute right-6 top-1/2 -translate-y-1/2 pointer-events-none text-theme-text-muted">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M19 9l-7 7-7-7"></path>
                                        </svg>
                                    </div>
                                </div>

                                <div class="relative flex-1 md:flex-none">
                                    <select name="status"
                                        class="w-full px-6 py-4 border border-theme-border bg-theme-surface rounded-2xl text-xs font-bold uppercase tracking-widest focus:ring-2 focus:ring-amber focus:border-amber focus:outline-none shadow-sm min-w-[160px] text-theme-text-muted cursor-pointer transition-all appearance-none">
                                        <option value="">STATUS: ALL</option>
                                        <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>PENDING
                                        </option>
                                        <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>APPROVED
                                        </option>
                                        <option value="handover_pending" {{ request('status') == 'handover_pending' ? 'selected' : '' }}>HANDOVER PENDING</option>
                                        <option value="out" {{ request('status') == 'out' ? 'selected' : '' }}>OUT</option>
                                        <option value="returned" {{ request('status') == 'returned' ? 'selected' : '' }}>RETURNED
                                        </option>
                                        <option value="expired" {{ request('status') == 'expired' ? 'selected' : '' }}>EXPIRED
                                        </option>
                                        <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>REJECTED
                                        </option>
                                    </select>
                                    <div
                                        class="absolute right-6 top-1/2 -translate-y-1/2 pointer-events-none text-theme-text-muted">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M19 9l-7 7-7-7"></path>
                                        </svg>
                                    </div>
                                </div>

                                <div class="flex gap-2">
                                    <button type="submit"
                                        class="px-6 py-4 bg-theme-surface text-theme-text-muted border border-theme-border rounded-2xl text-[10px] font-bold uppercase tracking-widest hover:border-amber hover:text-amber transition-all shadow-sm active:scale-95 flex items-center gap-2">
                                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                            stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                            <circle cx="11" cy="11" r="8" />
                                            <path d="m21 21-4.35-4.35" />
                                        </svg>
                                        Search
                                    </button>
                                    @if(request()->anyFilled(['search', 'type', 'status']))
                                        <a href="{{ request()->url() }}"
                                            class="p-4 bg-theme-bg border border-theme-border text-theme-text-muted hover:text-crimson rounded-2xl hover:bg-red-50 transition-all flex items-center justify-center shadow-sm">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                                    d="M6 18L18 6M6 6l12 12"></path>
                                            </svg>
                                        </a>
                                    @endif
                                </div>
                            </div>
                        </form>
                    </div>

                    <!-- Table -->
                    <div class="hidden xl:block overflow-x-auto">
                        <table class="w-full">
                            <thead class="bg-theme-bg/50">
                                <tr>
                                    <th
                                        class="px-8 py-5 text-left text-[10px] font-semibold text-theme-text-muted uppercase tracking-widest">
                                        User Details</th>
                                    <th
                                        class="px-8 py-5 text-left text-[10px] font-semibold text-theme-text-muted uppercase tracking-widest">
                                        Asset Allocated</th>
                                    <th
                                        class="px-8 py-5 text-left text-[10px] font-semibold text-theme-text-muted uppercase tracking-widest">
                                        Schedule Period</th>
                                    <th
                                        class="px-8 py-5 text-left text-[10px] font-semibold text-theme-text-muted uppercase tracking-widest">
                                        Status</th>
                                    <th
                                        class="px-8 py-5 text-right text-[10px] font-semibold text-theme-text-muted uppercase tracking-widest">
                                        Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-theme-border/50">
                                @foreach($bookings ?? [] as $booking)
                                    <tr class="hover:bg-[rgba(255,249,230,0.3)] transition-all group"
                                        x-data="{ removed: false }" 
                                        x-show="!removed"
                                        x-transition:leave="transition ease-in duration-300"
                                        x-transition:leave-start="opacity-100 scale-100"
                                        x-transition:leave-end="opacity-0 scale-95"
                                        x-on:booking-processed.window="if($event.detail.id == {{ $booking->id }}) removed = true">
                                        <td class="px-8 py-6">
                                            <div
                                                class="font-semibold text-theme-text-secondary transition-colors group-hover:text-amber text-sm leading-tight">
                                                {{ $booking->user->name }}
                                            </div>
                                            <div
                                                class="text-[10px] font-semibold text-theme-text-muted uppercase mt-1 tracking-wider whitespace-nowrap">
                                                UID: {{ $booking->user->id }}</div>
                                        </td>
                                        <td class="px-8 py-6">
                                            <span
                                                class="px-3 py-1 bg-theme-bg border border-theme-border text-theme-text-muted text-[10px] font-semibold uppercase rounded-lg tracking-wider">
                                                {{ str_replace('App\\Models\\', '', $booking->bookable_type) }}
                                            </span>
                                            <div class="text-xs font-semibold text-theme-text-secondary mt-2 tracking-tight">
                                                @if($booking->bookable)
                                                    @if($booking->bookable_type === 'App\Models\Seat')
                                                        SEAT {{ $booking->bookable->seat_number }} (TABLE
                                                        T{{ $booking->bookable->table->table_number ?? '?' }})
                                                    @elseif($booking->bookable_type === 'App\Models\CoworkingTable')
                                                        TABLE T{{ $booking->bookable->table_number }}
                                                    @else
                                                        {{ $booking->bookable->title ?? 'UNREGISTERED' }}
                                                        @if($booking->bookable->isbn)
                                                            <span class="text-theme-text-muted font-normal ml-1">ISBN:
                                                                {{ $booking->bookable->isbn }}</span>
                                                        @endif
                                                    @endif
                                                @else
                                                    <span class="text-crimson italic">DELETED RESOURCE</span>
                                                @endif
                                            </div>
                                        </td>
                                        <td class="px-8 py-6">
                                            <div class="text-xs font-semibold text-theme-text-secondary">
                                                @if($booking->bookable_type === 'App\Models\Book')
                                                    {{ \Carbon\Carbon::parse($booking->start_time)->format('M d') }}
                                                    <span class="text-theme-text-muted mx-1">-</span>
                                                    {{ \Carbon\Carbon::parse($booking->end_time)->format('M d') }}
                                                @else
                                                    {{ \Carbon\Carbon::parse($booking->start_time)->format('M d, H:i') }}
                                                @endif
                                            </div>
                                            <div class="text-[10px] font-semibold text-theme-text-muted uppercase mt-1 tracking-widest">
                                                @if($booking->bookable_type === 'App\Models\Book')
                                                    {{ (int) \Carbon\Carbon::parse($booking->start_time)->diffInDays(\Carbon\Carbon::parse($booking->end_time)) }}
                                                    DAYS
                                                    @if($booking->expires_at && $booking->status === 'handover_pending')
                                                        <span class="text-amber ml-1">-+ Collect by
                                                            {{ $booking->expires_at->format('M d, H:i') }}</span>
                                                    @endif
                                                @else
                                                    THRU {{ \Carbon\Carbon::parse($booking->end_time)->format('H:i') }}
                                                @endif
                                            </div>
                                        </td>
                                        <td class="px-8 py-6">
                                            @php
                                                $statusColors = [
                                                    'pending' => 'bg-amber/10 text-amber border border-amber/20 shadow-sm',
                                                    'approved' => 'bg-green-500/10 text-green-600 border border-green-200 shadow-md',
                                                    'handover_pending' => 'bg-theme-accent-bg text-theme-accent-text border border-theme-accent-text shadow-lg animate-pulse',
                                                    'out' => 'bg-charcoal text-white shadow-lg',
                                                    'returned' => 'bg-green-600/10 text-green-700 border border-green-300 shadow-sm',
                                                    'expired' => 'bg-gray-100 text-gray-500 border border-gray-200',
                                                    'rejected' => 'bg-crimson/10 text-crimson border border-crimson/20',
                                                ];
                                            @endphp
                                            <span
                                                class="px-3 py-1.5 text-[10px] font-semibold uppercase rounded-lg tracking-wider whitespace-nowrap {{ $statusColors[$booking->status] ?? 'bg-gray-100' }}">
                                                {{ str_replace('_', ' ', $booking->status) }}
                                            </span>
                                        </td>
                                        <td class="px-8 py-6 text-right">
                                            <div
                                                class="flex justify-end gap-3 transition-all duration-300">
                                                @if($booking->status === 'pending')
                                                    <button type="button" onclick="openApproveModal('{{ route('admin.bookings.approve', $booking) }}', 'booking')" title="Approve Request"
                                                        class="p-2.5 bg-green-500/10 text-green-600 border border-green-200 rounded-xl hover:bg-green-500 hover:text-white hover:shadow-lg hover:shadow-green-500/20 hover:-translate-y-0.5 transition-all duration-300 shadow-sm active:scale-95 group/btn">
                                                        <svg class="w-5 h-5 transition-transform group-hover/btn:scale-110" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                                d="M5 13l4 4L19 7"></path>
                                                        </svg>
                                                    </button>
                                                    <button type="button" onclick="openRejectModal('{{ route('admin.bookings.reject', $booking) }}', 'booking')" title="Reject Request"
                                                        class="p-2.5 bg-crimson/10 text-crimson border border-crimson/20 rounded-xl hover:bg-crimson hover:text-white hover:shadow-lg hover:shadow-crimson/20 hover:-translate-y-0.5 transition-all duration-300 shadow-sm active:scale-95 group/btn">
                                                        <svg class="w-5 h-5 transition-transform group-hover/btn:scale-110" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                                d="M6 18L18 6M6 6l12 12"></path>
                                                        </svg>
                                                    </button>

                                                @elseif($booking->status === 'handover_pending')
                                                    {{-- Open the barcode scan modal for physical handover --}}
                                                    <button type="button" onclick="openHandoverModal({
                                                                                bookingId: {{ $booking->id }},
                                                                                userName: '{{ addslashes($booking->user->name) }}',
                                                                                bookTitle: '{{ addslashes($booking->bookable->title ?? 'Unknown') }}',
                                                                                expectedIsbn: '{{ $booking->bookable->isbn ?? '' }}',
                                                                                handoverUrl: '{{ route('admin.bookings.handover', $booking) }}'
                                                                            })"
                                                        class="px-5 py-2.5 bg-accent-gradient text-white rounded-xl text-[10px] font-bold uppercase tracking-widest shadow-btn-primary hover:shadow-btn-primary-hover hover:-translate-y-0.5 transition-all duration-300 active:scale-95 inline-flex items-center gap-2">
                                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                                d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z">
                                                            </path>
                                                        </svg>
                                                        Scan & Handover
                                                    </button>

                                                @elseif($booking->extension_requested && $booking->extension_status === 'pending')
                                                    <button type="button" onclick="openApproveModal('{{ route('admin.extension.approve', $booking) }}', 'extension')" title="Approve Extension"
                                                        class="p-2.5 bg-amber/10 text-amber border border-amber/20 rounded-xl hover:bg-amber hover:text-charcoal hover:shadow-lg hover:shadow-amber/20 hover:-translate-y-0.5 transition-all duration-300 shadow-sm active:scale-95 group/btn">
                                                        <svg class="w-5 h-5 transition-transform group-hover/btn:scale-110" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                                d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                                        </svg>
                                                    </button>
                                                    <button type="button" onclick="openRejectModal('{{ route('admin.extension.reject', $booking) }}', 'extension')" title="Reject Extension"
                                                        class="p-2.5 bg-crimson/10 text-crimson border border-crimson/20 rounded-xl hover:bg-crimson hover:text-white hover:shadow-lg hover:shadow-crimson/20 hover:-translate-y-0.5 transition-all duration-300 shadow-sm active:scale-95 group/btn">
                                                        <svg class="w-5 h-5 transition-transform group-hover/btn:scale-110" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                                d="M6 18L18 6M6 6l12 12"></path>
                                                        </svg>
                                                    </button>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    {{-- Show card list on mobile, hide on xl --}}
                    <div class="xl:hidden space-y-3 p-4">
                        @forelse($bookings ?? [] as $booking)
                            <div class="bg-theme-surface border border-theme-border rounded-2xl p-5 space-y-4"
                                x-data="{ removed: false }" x-show="!removed"
                                x-transition:leave="transition ease-in duration-300"
                                x-transition:leave-start="opacity-100 scale-100"
                                x-transition:leave-end="opacity-0 scale-95"
                                x-on:booking-processed.window="if($event.detail.id == {{ $booking->id }}) removed = true">
                                
                                {{-- Top row: Member + UID --}}
                                <div class="flex items-start justify-between gap-3">
                                    <div>
                                        <div class="font-semibold text-theme-text-secondary text-sm">{{ $booking->user->name }}</div>
                                        <div class="text-[10px] font-semibold text-theme-text-muted uppercase tracking-wider mt-0.5">UID: {{ $booking->user->id }}</div>
                                    </div>
                                </div>

                                {{-- Middle: Asset Type + Asset Details --}}
                                <div class="flex items-start gap-3">
                                    <span class="px-2 py-1 bg-theme-bg border border-theme-border text-theme-text-muted text-[8px] font-semibold uppercase rounded-md tracking-wider shrink-0 mt-0.5">
                                        {{ str_replace('App\\Models\\', '', $booking->bookable_type) }}
                                    </span>
                                    <div class="text-sm font-semibold text-theme-text-secondary leading-tight">
                                        @if($booking->bookable)
                                            @if($booking->bookable_type === 'App\Models\Seat')
                                                SEAT {{ $booking->bookable->seat_number }} <span class="text-theme-text-muted text-xs">(TABLE T{{ $booking->bookable->table->table_number ?? '?' }})</span>
                                            @elseif($booking->bookable_type === 'App\Models\CoworkingTable')
                                                TABLE T{{ $booking->bookable->table_number }}
                                            @else
                                                {{ $booking->bookable->title ?? 'UNREGISTERED' }}
                                            @endif
                                        @else
                                            <span class="text-crimson italic">DELETED RESOURCE</span>
                                        @endif
                                    </div>
                                </div>

                                {{-- Schedule & Status --}}
                                <div class="flex items-center justify-between gap-2 border-t border-theme-border/50 pt-3">
                                    <div>
                                        <div class="text-xs font-semibold text-theme-text-secondary">
                                            @if($booking->bookable_type === 'App\Models\Book')
                                                {{ \Carbon\Carbon::parse($booking->start_time)->format('M d') }} - {{ \Carbon\Carbon::parse($booking->end_time)->format('M d') }}
                                            @else
                                                {{ \Carbon\Carbon::parse($booking->start_time)->format('M d, H:i') }}
                                            @endif
                                        </div>
                                        <div class="text-[10px] font-semibold text-theme-text-muted uppercase mt-0.5 tracking-wider">
                                            @if($booking->bookable_type === 'App\Models\Book')
                                                {{ (int) \Carbon\Carbon::parse($booking->start_time)->diffInDays(\Carbon\Carbon::parse($booking->end_time)) }} DAYS
                                            @else
                                                THRU {{ \Carbon\Carbon::parse($booking->end_time)->format('H:i') }}
                                            @endif
                                        </div>
                                    </div>
                                    <div>
                                        <span class="px-2.5 py-1 text-[9px] font-semibold uppercase rounded-md tracking-wider {{ $statusColors[$booking->status] ?? 'bg-gray-100' }}">
                                            {{ str_replace('_', ' ', $booking->status) }}
                                        </span>
                                    </div>
                                </div>

                                {{-- Actions --}}
                                <div class="flex gap-2 pt-2">
                                    @if($booking->status === 'pending')
                                        <button type="button" onclick="openApproveModal('{{ route('admin.bookings.approve', $booking) }}', 'booking')"
                                                class="flex-1 py-3 bg-green-500/10 text-green-600 border border-green-200 rounded-xl text-[10px] font-bold uppercase tracking-widest hover:bg-green-500 hover:text-white transition-all duration-300 active:scale-95 flex items-center justify-center">
                                            Approve
                                        </button>
                                        <button type="button" onclick="openRejectModal('{{ route('admin.bookings.reject', $booking) }}', 'booking')"
                                                class="flex-1 py-3 bg-crimson/10 text-crimson border border-crimson/20 rounded-xl text-[10px] font-bold uppercase tracking-widest hover:bg-crimson hover:text-white transition-all duration-300 active:scale-95 flex items-center justify-center">
                                            Reject
                                        </button>
                                    @elseif($booking->status === 'handover_pending')
                                        <button type="button" onclick="openHandoverModal({
                                                    bookingId: {{ $booking->id }},
                                                    userName: '{{ addslashes($booking->user->name) }}',
                                                    bookTitle: '{{ addslashes($booking->bookable->title ?? 'Unknown') }}',
                                                    expectedIsbn: '{{ $booking->bookable->isbn ?? '' }}',
                                                    handoverUrl: '{{ route('admin.bookings.handover', $booking) }}'
                                                })"
                                                class="flex-1 py-3 bg-accent-gradient text-white rounded-xl text-[10px] font-bold uppercase tracking-widest shadow-btn-primary hover:shadow-btn-primary-hover transition-all duration-300 flex items-center justify-center gap-2 active:scale-95">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"></path></svg>
                                            Scan & Handover
                                        </button>
                                    @endif
                                    @if($booking->extension_requested && $booking->extension_status === 'pending')
                                        <button type="button" onclick="openApproveModal('{{ route('admin.extension.approve', $booking) }}', 'extension')"
                                                class="flex-1 py-3 bg-amber/10 text-amber border border-amber/20 rounded-xl text-[10px] font-bold uppercase tracking-widest hover:bg-amber hover:text-charcoal transition-all duration-300 active:scale-95 flex items-center justify-center">
                                            Approve Ext.
                                        </button>
                                        <button type="button" onclick="openRejectModal('{{ route('admin.extension.reject', $booking) }}', 'extension')"
                                                class="flex-1 py-3 bg-crimson/10 text-crimson border border-crimson/20 rounded-xl text-[10px] font-bold uppercase tracking-widest hover:bg-crimson hover:text-white transition-all duration-300 active:scale-95 flex items-center justify-center">
                                            Reject Ext.
                                        </button>
                                    @endif
                                </div>
                            </div>
                        @empty
                            <div class="bg-theme-surface border border-theme-border rounded-2xl p-8 text-center flex flex-col items-center">
                                <h4 class="text-xl font-bold text-theme-text-primary mb-2">No pending requests</h4>
                            </div>
                        @endforelse
                    </div>
                </div>
                <div class="mt-8">
                    {{ $bookings->appends(request()->query())->links('vendor.pagination.tailwind-custom') }}
                </div>
            </div>
        </div>
    @endsection

    @push('modals')
        {{--
        GGGGGGGGGGGGGGGGGGGGGGGGGGGGGGGGGGGGGGGGGGGGGGGGGGGGGGGGGGGGGGGGGGG
        BARCODE SCAN MODAL  Handover
        GGGGGGGGGGGGGGGGGGGGGGGGGGGGGGGGGGGGGGGGGGGGGGGGGGGGGGGGGGGGGGGGGGGG
        --}}
        <div id="handoverModal" class="fixed inset-0 z-9999 hidden items-center justify-center p-4" role="dialog"
            aria-modal="true" aria-labelledby="handoverModalTitle">
            {{-- Backdrop --}}
            <div class="absolute inset-0 bg-charcoal/40 backdrop-blur-md" onclick="closeHandoverModal()"></div>

            {{-- Panel --}}
            <div
                class="relative bg-theme-surface rounded-3xl shadow-2xl border border-theme-border w-full max-w-lg p-8 animate-scale-in">
                {{-- Header --}}
                <div class="flex items-start justify-between mb-6">
                    <div>
                        <h2 id="handoverModalTitle" class="text-2xl font-bold text-theme-text-primary tracking-tight">Scan to
                            Handover</h2>
                        <p class="text-sm text-theme-text-muted mt-1">Scan the physical book's barcode to confirm handover</p>
                    </div>
                    <button onclick="closeHandoverModal()"
                        class="w-9 h-9 flex items-center justify-center rounded-xl hover:bg-theme-bg text-theme-text-muted transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12">
                            </path>
                        </svg>
                    </button>
                </div>

                {{-- Booking Info Card --}}
                <div class="bg-theme-bg rounded-2xl p-5 mb-6 border border-theme-border">
                    <div class="flex items-center gap-4">
                        <div
                            class="w-12 h-12 bg-amber/10 border border-amber/20 rounded-xl flex items-center justify-center flex-shrink-0">
                            <svg class="w-6 h-6 text-amber" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253">
                                </path>
                            </svg>
                        </div>
                        <div class="flex-1 min-w-0">
                            <div id="hm-book-title" class="font-bold text-theme-text-primary text-sm truncate">�</div>
                            <div class="text-[11px] font-semibold text-theme-text-muted mt-0.5">Member: <span
                                    id="hm-user-name">�</span></div>
                            <div class="text-[11px] font-mono text-theme-text-muted mt-0.5">Expected ISBN: <span
                                    id="hm-expected-isbn" class="font-bold text-theme-text-primary">�</span></div>
                        </div>
                    </div>
                </div>

                {{-- Scanner Input --}}
                <div class="mb-5">
                    <label class="block text-xs font-bold text-theme-text-muted uppercase tracking-widest mb-2">Scan Barcode /
                        Enter ISBN</label>
                    <div class="relative">
                        <div class="absolute left-4 top-1/2 -translate-y-1/2 text-theme-text-muted">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z">
                                </path>
                            </svg>
                        </div>
                        <input id="handoverIsbnInput" type="text" inputmode="numeric"
                            placeholder="Point scanner at barcode or type ISBN..." autocomplete="off"
                            class="w-full pl-12 pr-4 py-4 bg-theme-surface border-2 border-theme-border rounded-2xl focus:ring-0 focus:border-amber focus:outline-none text-theme-text-primary font-mono font-bold text-sm placeholder:font-sans placeholder:font-normal placeholder:text-theme-text-muted/50 transition-all"
                            onkeydown="if(event.key === 'Enter') submitHandoverScan()">
                    </div>
                </div>

                {{-- Feedback area --}}
                <div id="handoverFeedback"
                    class="hidden mb-5 px-4 py-3 rounded-xl text-sm font-semibold flex items-center gap-3"></div>

                {{-- Actions --}}
                <div class="flex gap-3">
                    <button onclick="closeHandoverModal()"
                        class="flex-1 px-6 py-3.5 bg-theme-bg text-theme-text-muted border border-theme-border rounded-2xl text-xs font-bold uppercase tracking-widest hover:border-crimson hover:text-crimson transition-all active:scale-95">
                        Cancel
                    </button>
                    <button id="handoverSubmitBtn" onclick="submitHandoverScan()"
                        class="flex-1 px-6 py-3.5 bg-accent-gradient text-white rounded-2xl text-xs font-black uppercase tracking-widest shadow-btn-primary hover:shadow-btn-primary-hover hover:-translate-y-0.5 transition-all duration-200 active:scale-95 flex items-center justify-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                        Confirm Handover
                    </button>
                </div>
            </div>
        </div>

        <style>
            @keyframes scale-in {
                from {
                    opacity: 0;
                    transform: scale(0.95) translateY(8px);
                }

                to {
                    opacity: 1;
                    transform: scale(1) translateY(0);
                }
            }

            .animate-scale-in {
                animation: scale-in 0.2s ease forwards;
            }
        </style>

        <script>
            // G��G�� State G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��
            let _handoverState = {};

            // G��G�� Open / Close G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��
            function openHandoverModal({ bookingId, userName, bookTitle, expectedIsbn, handoverUrl }) {
                _handoverState = { bookingId, expectedIsbn, handoverUrl };

                document.getElementById('hm-book-title').textContent = bookTitle;
                document.getElementById('hm-user-name').textContent = userName;
                document.getElementById('hm-expected-isbn').textContent = expectedIsbn || 'N/A (no ISBN on file)';

                const input = document.getElementById('handoverIsbnInput');
                input.value = '';
                input.classList.remove('border-green-400', 'border-crimson');
                input.classList.add('border-theme-border');

                document.getElementById('handoverFeedback').classList.add('hidden');
                const btn = document.getElementById('handoverSubmitBtn');
                btn.disabled = false;
                btn.innerHTML = '<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg> Confirm Handover';

                const modal = document.getElementById('handoverModal');
                modal.classList.remove('hidden');
                modal.classList.add('flex');

                setTimeout(() => input.focus(), 100);
            }

            function closeHandoverModal() {
                const modal = document.getElementById('handoverModal');
                modal.classList.add('hidden');
                modal.classList.remove('flex');
            }

            // G��G�� Submit G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��
            async function submitHandoverScan() {
                const scannedIsbn = document.getElementById('handoverIsbnInput').value.trim();
                if (!scannedIsbn) {
                    showHandoverFeedback('error', 'Please scan or enter the ISBN first.');
                    return;
                }

                const btn = document.getElementById('handoverSubmitBtn');
                btn.disabled = true;
                btn.innerHTML = '<svg class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8z"></path></svg> Verifying...';

                try {
                    const res = await fetch(_handoverState.handoverUrl, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        },
                        body: JSON.stringify({ scanned_isbn: scannedIsbn }),
                    });

                    const data = await res.json();

                    if (data.status === 'success') {
                        showHandoverFeedback('success', data.message);
                        // Flash input green
                        const input = document.getElementById('handoverIsbnInput');
                        input.classList.remove('border-theme-border');
                        input.classList.add('border-green-400');
                        setTimeout(() => {
                            window.dispatchEvent(new CustomEvent('booking-processed', { detail: { id: _handoverState.bookingId } }));
                            closeHandoverModal();
                        }, 1500);
                    } else {
                        showHandoverFeedback('error', data.message || 'Validation failed.');
                        document.getElementById('handoverIsbnInput').classList.remove('border-theme-border');
                        document.getElementById('handoverIsbnInput').classList.add('border-red-400');
                        btn.disabled = false;
                        btn.innerHTML = '<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg> Confirm Handover';
                    }
                } catch (err) {
                    showHandoverFeedback('error', 'Network error � please try again.');
                    btn.disabled = false;
                    btn.innerHTML = '<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg> Confirm Handover';
                }
            }

            function showHandoverFeedback(type, message) {
                const el = document.getElementById('handoverFeedback');
                el.classList.remove('hidden', 'bg-green-50', 'text-green-700', 'border-green-200',
                    'bg-red-50', 'text-crimson', 'border-red-200', 'border');
                if (type === 'success') {
                    el.classList.add('bg-green-50', 'text-green-700', 'border', 'border-green-200');
                    el.innerHTML = `<svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg><span>${message}</span>`;
                } else {
                    el.classList.add('bg-red-50', 'text-crimson', 'border', 'border-red-200');
                    el.innerHTML = `<svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg><span>${message}</span>`;
                }
                el.classList.remove('hidden');
            }

            // Close modal on Escape key
            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape') closeHandoverModal();
            });
        </script>

        {{-- ================================================================
            REJECT CONFIRMATION MODAL
            Styled to match the Emergency Close / Resume lockdown modal
            from tables.blade.php
        ================================================================ --}}
        <div id="rejectModal" class="fixed inset-0 z-9999 hidden items-center justify-center p-4" role="dialog"
            aria-modal="true">
            {{-- Backdrop --}}
            <div class="absolute inset-0 bg-charcoal/40 backdrop-blur-md" onclick="closeRejectModal()"></div>

            {{-- Panel --}}
            <div class="relative bg-theme-surface rounded-3xl w-full max-w-sm overflow-hidden shadow-2xl border border-theme-border font-sans animate-scale-in">
                <div class="p-8">
                    <h3 class="font-sans text-2xl font-semibold text-theme-text-primary tracking-tight mb-4" id="rejectModalTitle">
                        Reject Booking?
                    </h3>
                    <div class="border-b border-dashed border-theme-border/40 mb-6"></div>

                    <p class="text-[0.875rem] px-1 text-theme-text-muted mb-8 leading-relaxed" id="rejectModalBody">
                        Are you sure you want to reject this request? This action cannot be undone.
                    </p>

                    <div class="flex gap-3">
                        <button type="button" onclick="closeRejectModal()"
                            class="flex-1 py-3 bg-white border border-theme-border rounded-xl font-medium text-[0.88rem] text-theme-text-muted hover:text-theme-text-primary transition-colors">
                            Cancel
                        </button>
                        <form id="rejectModalForm" method="POST" class="flex-1 flex">
                            @csrf
                            <button type="submit"
                                class="w-full py-3 bg-crimson text-white rounded-xl font-medium text-[0.88rem] hover:bg-red-700 transition-colors border-none">
                                Confirm Reject
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <script>
            function openRejectModal(url, type) {
                const modal = document.getElementById('rejectModal');
                const form  = document.getElementById('rejectModalForm');
                const title = document.getElementById('rejectModalTitle');
                const body  = document.getElementById('rejectModalBody');

                form.action = url;

                if (type === 'extension') {
                    title.textContent = 'Reject Extension?';
                    body.textContent  = 'Are you sure you want to reject this extension request? This action cannot be undone.';
                } else {
                    title.textContent = 'Reject Booking?';
                    body.textContent  = 'Are you sure you want to reject this booking request? This action cannot be undone.';
                }

                modal.classList.remove('hidden');
                modal.classList.add('flex');
            }

            function closeRejectModal() {
                const modal = document.getElementById('rejectModal');
                modal.classList.add('hidden');
                modal.classList.remove('flex');
            }

            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape') closeRejectModal();
            });
        </script>

        {{-- ================================================================
            APPROVE CONFIRMATION MODAL
            Styled to match the lockdown/reject modal pattern
        ================================================================ --}}
        <div id="approveModal" class="fixed inset-0 z-9999 hidden items-center justify-center p-4" role="dialog"
            aria-modal="true">
            {{-- Backdrop --}}
            <div class="absolute inset-0 bg-charcoal/40 backdrop-blur-md" onclick="closeApproveModal()"></div>

            {{-- Panel --}}
            <div class="relative bg-theme-surface rounded-3xl w-full max-w-sm overflow-hidden shadow-2xl border border-theme-border font-sans animate-scale-in">
                <div class="p-8">
                    <h3 class="font-sans text-2xl font-semibold text-theme-text-primary tracking-tight mb-4" id="approveModalTitle">
                        Approve Booking?
                    </h3>
                    <div class="border-b border-dashed border-theme-border/40 mb-6"></div>

                    <p class="text-[0.875rem] px-1 text-theme-text-muted mb-8 leading-relaxed" id="approveModalBody">
                        Are you sure you want to approve this booking request?
                    </p>

                    <div class="flex gap-3">
                        <button type="button" onclick="closeApproveModal()"
                            class="flex-1 py-3 bg-white border border-theme-border rounded-xl font-medium text-[0.88rem] text-theme-text-muted hover:text-theme-text-primary transition-colors">
                            Cancel
                        </button>
                        <form id="approveModalForm" method="POST" class="flex-1 flex">
                            @csrf
                            <button type="submit"
                                class="w-full py-3 bg-green-600 text-white rounded-xl font-medium text-[0.88rem] hover:bg-green-700 transition-colors border-none">
                                Confirm Approve
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <script>
            function openApproveModal(url, type) {
                const modal = document.getElementById('approveModal');
                const form  = document.getElementById('approveModalForm');
                const title = document.getElementById('approveModalTitle');
                const body  = document.getElementById('approveModalBody');

                form.action = url;

                if (type === 'extension') {
                    title.textContent = 'Approve Extension?';
                    body.textContent  = 'Are you sure you want to approve this extension request?';
                } else {
                    title.textContent = 'Approve Booking?';
                    body.textContent  = 'Are you sure you want to approve this booking request?';
                }

                modal.classList.remove('hidden');
                modal.classList.add('flex');
            }

            function closeApproveModal() {
                const modal = document.getElementById('approveModal');
                modal.classList.add('hidden');
                modal.classList.remove('flex');
            }

            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape') closeApproveModal();
            });
        </script>
    @endpush