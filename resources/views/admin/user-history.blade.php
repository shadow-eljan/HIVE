@extends('layouts.admin')

@section('title', 'Member Activity History - HMS Platform')

@section('content')
<div class="px-8 py-8 lg:px-10 lg:py-10 w-full relative">
    {{-- Hexagon Pattern Overlay --}}
    <div class="fixed inset-0 pointer-events-none z-0" 
         style="background-image: url('{{ asset('images/hexagon-pattern.png') }}'); 
                background-repeat: repeat; 
                background-size: 750px; 
                opacity: 0.05;"></div>

    <div class="w-full relative z-10">
        <!-- Page Header -->
        <div class="mb-10 flex items-center justify-between">
            <div class="flex items-center gap-5">
                <a href="{{ route('admin.members.show', $user) }}" class="w-11 h-11 bg-theme-surface border border-theme-border rounded-xl shadow-sm flex items-center justify-center text-theme-text-primary hover:bg-theme-accent-bg hover:text-theme-accent-text transition-all duration-200">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                </a>
                <div>
                    <h1 class="font-sans text-4xl font-semibold text-theme-text-primary mb-1" style="letter-spacing: -0.03em; line-height: 1.1">Activity History</h1>
                    <p class="text-sm text-theme-text-muted">Platform interactions for <span class="text-theme-text-secondary font-semibold">{{ $user->name }}</span></p>
                </div>
            </div>
        </div>

        <!-- Quick Stats -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-12">
            <div class="bg-theme-surface rounded-3xl p-7 border border-theme-border shadow-sm hover:shadow-md transition-all duration-300">
                <div class="text-[10px] font-semibold text-theme-text-muted uppercase tracking-[0.2em] mb-3">Total Records</div>
                <div class="text-4xl font-bold text-theme-text-primary tracking-tight">{{ sprintf('%02d', $bookings->total()) }}</div>
            </div>
            
            <div class="bg-theme-surface rounded-3xl p-7 border border-theme-border shadow-sm hover:shadow-md transition-all duration-300">
                <div class="text-[10px] font-semibold text-theme-text-muted uppercase tracking-[0.2em] mb-3">Member Type</div>
                <div class="flex items-center gap-2">
                    <span class="px-3 py-1 bg-theme-accent-bg text-theme-accent-text rounded-lg text-xs font-semibold uppercase tracking-wider">
                        {{ str_replace('_', ' ', $user->role) }}
                    </span>
                </div>
            </div>

            <div class="bg-theme-surface rounded-3xl p-7 border border-theme-border shadow-sm hover:shadow-md transition-all duration-300">
                <div class="text-[10px] font-semibold text-theme-text-muted uppercase tracking-[0.2em] mb-3">System Status</div>
                <div class="flex items-center gap-2">
                    <span class="w-2.5 h-2.5 rounded-full {{ $user->status !== 'inactive' ? 'bg-green-500 shadow-[0_0_8px_rgba(16,185,129,0.5)]' : 'bg-red-500 shadow-[0_0_8px_rgba(239,68,68,0.5)]' }}"></span>
                    <span class="text-base font-semibold text-theme-text-primary capitalize">{{ $user->status ?? 'Active' }}</span>
                </div>
            </div>
        </div>

        <!-- History Table -->
        <div class="bg-theme-surface rounded-4xl shadow-sm border border-theme-border overflow-hidden mb-10">
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead>
                        <tr class="bg-theme-bg/50 border-b border-theme-border">
                            <th class="px-8 py-5 text-left text-[10px] font-semibold text-theme-text-muted uppercase tracking-widest">Resource Type</th>
                            <th class="px-8 py-6 text-left text-[10px] font-semibold text-theme-text-muted uppercase tracking-widest">Resource Name</th>
                            <th class="px-8 py-6 text-left text-[10px] font-semibold text-theme-text-muted uppercase tracking-widest">Booking Period</th>
                            <th class="px-8 py-6 text-left text-[10px] font-semibold text-theme-text-muted uppercase tracking-widest">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-theme-border/30">
                        @forelse($bookings as $booking)
                        <tr class="hover:bg-theme-accent-subtle/30 transition-colors group">
                            <td class="px-8 py-6">
                                <span class="px-2.5 py-1 bg-theme-bg border border-theme-border rounded text-[10px] font-semibold uppercase text-theme-text-muted tracking-wider group-hover:border-theme-accent-text/30 transition-colors">
                                    {{ class_basename($booking->bookable_type) }}
                                </span>
                            </td>
                            <td class="px-8 py-6">
                                <div class="font-semibold text-theme-text-secondary group-hover:text-amber transition-colors leading-tight">
                                    @if($booking->bookable_type === 'App\Models\Book')
                                        {{ $booking->bookable?->title ?? 'N/A' }}
                                    @elseif($booking->bookable_type === 'App\Models\Seat')
                                        <div class="flex flex-col">
                                            <span>Seat {{ $booking->bookable?->seat_number ?? '?' }}</span>
                                            <span class="text-[10px] text-theme-text-muted uppercase font-semibold tracking-wide mt-0.5">Table {{ $booking->bookable?->table?->table_number ?? '?' }}</span>
                                        </div>
                                    @else
                                        Full Table {{ $booking->bookable?->table_number ?? '?' }}
                                    @endif
                                </div>
                            </td>
                            <td class="px-8 py-6">
                                <div class="flex flex-col gap-0.5">
                                    <span class="text-xs font-semibold text-theme-text-secondary leading-tight">{{ \Carbon\Carbon::parse($booking->start_time)->format('M d, Y') }}</span>
                                    <span class="text-[10px] font-semibold text-theme-text-muted uppercase tracking-widest">{{ \Carbon\Carbon::parse($booking->start_time)->format('H:i') }} - {{ \Carbon\Carbon::parse($booking->end_time)->format('H:i') }}</span>
                                </div>
                            </td>
                            <td class="px-8 py-6 border-l border-theme-border/10">
                                @php
                                    $statusClasses = match($booking->status) {
                                        'approved', 'completed' => 'bg-green-500/10 text-green-600 border-green-200',
                                        'rejected', 'cancelled', 'expired' => 'bg-crimson/10 text-crimson border-crimson/20',
                                        default => 'bg-amber-500/10 text-amber-600 border-amber-200',
                                    };
                                @endphp
                                <span class="px-3 py-1 text-[10px] font-semibold uppercase rounded-full border {{ $statusClasses }} tracking-widest inline-flex items-center gap-1.5">
                                    <span class="w-1 h-1 rounded-full bg-current"></span>
                                    {{ $booking->status }}
                                </span>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="px-8 py-20 text-center">
                                <div class="flex flex-col items-center">
                                    <div class="w-16 h-16 bg-theme-accent-subtle rounded-2xl flex items-center justify-center text-theme-text-muted mb-4">
                                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                    </div>
                                    <h3 class="font-display text-xl font-bold text-theme-text-primary italic">No history found</h3>
                                    <p class="text-xs font-bold text-theme-text-muted uppercase tracking-widest mt-2">This member hasn't interacted with the platform yet.</p>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div>
            {{ $bookings->links('vendor.pagination.tailwind-custom') }}
        </div>
    </div>
</div>
@endsection
