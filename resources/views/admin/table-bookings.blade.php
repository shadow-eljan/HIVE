@extends('layouts.admin')

@section('title', 'Table Bookings — T' . $coworkingTable->table_number . ' - HMS Platform')

@section('content')
<div class="flex flex-col h-full bg-theme-bg overflow-hidden relative">
    <!-- Background -->
    <div class="fixed inset-0 pointer-events-none z-0" style="background-image: url('{{ asset('images/hexagon-pattern.png') }}'); background-repeat: repeat; background-size: 750px; opacity: 0.085;"></div>

    <div class="flex-1 overflow-y-auto p-8 lg:p-10 scrollbar-thin scrollbar-thumb-theme-border scrollbar-track-transparent relative z-10">
        <div class="max-w-6xl mx-auto">

            {{-- Header --}}
            <div class="flex items-start justify-between gap-6 mb-10">
                <div class="flex items-start gap-4">
                    <div>
                        <a href="{{ route('admin.tables', ['selected_table' => $coworkingTable->id]) }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-theme-text-muted uppercase tracking-widest hover:text-amber transition mb-2">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"/></svg>
                            Table Management
                        </a>
                        <h1 class="font-sans text-3xl font-semibold text-theme-text-primary mb-1" style="letter-spacing: -0.03em; line-height: 1.1">Table T{{ $coworkingTable->table_number }}</h1>
                        <p class="text-[10px] text-theme-text-muted/60 mt-1 uppercase font-medium">{{ $coworkingTable->seats()->count() }} Seats Total</p>
                    </div>
                </div>

                {{-- Stats --}}
                <div class="flex gap-3 shrink-0">
                    <div class="bg-theme-surface border border-theme-border rounded-2xl px-5 py-4 text-center min-w-[90px]">
                        <div class="text-2xl font-bold text-theme-text-primary">{{ $bookings->count() }}</div>
                        <div class="text-[10px] font-semibold text-theme-text-muted uppercase tracking-widest mt-1">Total History</div>
                    </div>
                    <div class="bg-theme-surface border border-theme-border rounded-2xl px-5 py-4 text-center min-w-[90px]">
                        @php
                            $activeCount = $bookings->where('status', 'approved')->where('end_time', '>', now())->count();
                        @endphp
                        <div class="text-2xl font-bold {{ $activeCount > 0 ? 'text-amber' : 'text-green-500' }}">{{ $activeCount }}</div>
                        <div class="text-[10px] font-semibold text-theme-text-muted uppercase tracking-widest mt-1">Active</div>
                    </div>
                </div>
            </div>

            {{-- Bookings Table --}}
            <div class="bg-theme-surface border border-theme-border rounded-3xl overflow-hidden shadow-sm">
                @if($bookings->isEmpty())
                    <div class="py-24 text-center">
                        <div class="w-16 h-16 bg-theme-bg border border-theme-border rounded-2xl flex items-center justify-center mx-auto mb-5">
                            <svg class="w-8 h-8 text-theme-text-muted/40" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                        </div>
                        <div class="text-lg font-bold text-theme-text-primary mb-1">No Bookings Found</div>
                        <p class="text-sm text-theme-text-muted">This table or its seats haven't been booked yet.</p>
                    </div>
                @else
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead class="bg-theme-bg/50 border-b border-theme-border">
                                <tr>
                                    <th class="px-6 py-4 text-left text-[10px] font-semibold text-theme-text-muted uppercase tracking-widest">Booked By</th>
                                    <th class="px-6 py-4 text-left text-[10px] font-semibold text-theme-text-muted uppercase tracking-widest">Resource</th>
                                    <th class="px-6 py-4 text-left text-[10px] font-semibold text-theme-text-muted uppercase tracking-widest">Start Time</th>
                                    <th class="px-6 py-4 text-left text-[10px] font-semibold text-theme-text-muted uppercase tracking-widest">End Time</th>
                                    <th class="px-6 py-4 text-left text-[10px] font-semibold text-theme-text-muted uppercase tracking-widest">Status</th>
                                    <th class="px-6 py-4 text-right text-[10px] font-semibold text-theme-text-muted uppercase tracking-widest">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-theme-border">
                                @foreach($bookings as $booking)
                                    <tr class="hover:bg-[rgba(255,249,230,0.3)] transition-all">
                                        {{-- Member Info --}}
                                        <td class="px-6 py-4">
                                            <div class="flex items-center gap-3">
                                                <div class="w-9 h-9 rounded-xl bg-theme-bg border border-theme-border flex items-center justify-center text-theme-text-muted font-bold text-xs shrink-0 group-hover:bg-amber group-hover:text-white transition-all">
                                                    {{ strtoupper(substr($booking->user->name ?? '?', 0, 1)) }}
                                                </div>
                                                <div>
                                                    <div class="font-semibold text-sm text-theme-text-secondary leading-tight group-hover:text-amber transition-colors">{{ $booking->user->name ?? 'Unknown' }}</div>
                                                    <div class="text-[10px] font-semibold text-theme-text-muted uppercase tracking-wider mt-0.5 opacity-60">{{ $booking->user->email ?? '—' }}</div>
                                                </div>
                                            </div>
                                        </td>

                                        {{-- Resource Info --}}
                                        <td class="px-6 py-4">
                                            @if($booking->bookable_type === 'App\Models\CoworkingTable')
                                                <span class="px-2.5 py-1 bg-amber/10 text-amber border border-amber/20 rounded text-[10px] font-semibold uppercase tracking-wider">
                                                    Full Table
                                                </span>
                                            @elseif($booking->bookable_type === 'App\Models\Seat')
                                                <span class="px-2.5 py-1 bg-theme-text-muted/10 text-theme-text-muted border border-theme-text-muted/20 rounded text-[10px] font-semibold uppercase tracking-wider">
                                                    Seat S{{ $booking->bookable->seat_number ?? '?' }}
                                                </span>
                                            @endif
                                        </td>

                                        {{-- Start Date --}}
                                        <td class="px-6 py-4">
                                            @if($booking->start_time)
                                                <div class="text-xs font-semibold text-theme-text-secondary leading-tight">{{ $booking->start_time->format('M d, Y') }}</div>
                                                <div class="text-[10px] font-semibold text-theme-text-muted uppercase mt-1 tracking-wider">{{ $booking->start_time->format('h:i A') }}</div>
                                            @endif
                                        </td>

                                        {{-- End Date --}}
                                        <td class="px-6 py-4">
                                            @if($booking->end_time)
                                                <div class="text-xs font-semibold text-theme-text-secondary leading-tight">
                                                    {{ $booking->end_time->format('M d, Y') }}
                                                </div>
                                                <div class="text-[10px] font-semibold text-theme-text-muted uppercase mt-1 tracking-wider">
                                                    {{ $booking->end_time->format('h:i A') }}
                                                </div>
                                            @endif
                                        </td>

                                        {{-- Status Badge --}}
                                        <td class="px-6 py-4">
                                            @php
                                                $statusClasses = match($booking->status) {
                                                    'approved', 'completed' => 'bg-green-500/10 text-green-600 border-green-200',
                                                    'rejected', 'cancelled', 'expired' => 'bg-crimson/10 text-crimson border-crimson/20',
                                                    default => 'bg-amber-500/10 text-amber-600 border-amber-200',
                                                };
                                                
                                                // If approved but time passed, it's effectively completed in terms of styling for table bookings
                                                if ($booking->status === 'approved' && $booking->end_time && $booking->end_time->isPast()) {
                                                    $displayStatus = 'completed';
                                                    $statusClasses = 'bg-theme-bg text-theme-text-muted border-theme-border';
                                                } else {
                                                    $displayStatus = $booking->status;
                                                }
                                            @endphp
                                            <span class="inline-flex items-center gap-1.5 px-3 py-1 text-[10px] font-semibold rounded-full border {{ $statusClasses }} uppercase tracking-widest shadow-sm">
                                                <span class="w-1.5 h-1.5 rounded-full bg-current {{ ($displayStatus === 'approved' || $displayStatus === 'pending') ? 'animate-pulse' : '' }}"></span>
                                                {{ $displayStatus }}
                                            </span>
                                        </td>

                                        {{-- Link to member profile --}}
                                        <td class="px-6 py-4 text-right">
                                            @if($booking->user)
                                                <a href="{{ route('admin.members.show', $booking->user->id) }}"
                                                   class="inline-flex items-center gap-1.5 px-4 py-2 bg-theme-bg border border-theme-border text-[10px] font-bold text-theme-text-muted uppercase tracking-widest rounded-xl hover:text-amber hover:border-amber/30 hover:bg-white hover:-translate-y-0.5 transition-all shadow-sm active:scale-95">
                                                    Profile
                                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/></svg>
                                                </a>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>

        </div>
    </div>
</div>
@endsection
