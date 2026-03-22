@extends('layouts.admin')

@section('title', 'Borrowers — ' . $book->title . ' - HMS Platform')

@section('content')
<div class="flex flex-col h-full bg-theme-bg overflow-hidden relative">
    <!-- Background -->
    <div class="fixed inset-0 pointer-events-none z-0" style="background-image: url('{{ asset('images/hexagon-pattern.png') }}'); background-repeat: repeat; background-size: 750px; opacity: 0.085;"></div>

    <div class="flex-1 overflow-y-auto p-8 lg:p-10 scrollbar-thin scrollbar-thumb-theme-border scrollbar-track-transparent relative z-10">
        <div class="max-w-6xl mx-auto">

            {{-- Header --}}
            <div class="flex items-start justify-between gap-6 mb-10">
                <div class="flex items-start gap-4">
                    {{-- Book Cover --}}
                    <div class="w-14 aspect-2/3 bg-theme-surface border border-theme-border rounded-xl overflow-hidden shrink-0 shadow-md">
                        @if($book->cover_image_url)
                            <img src="{{ $book->cover_image_url }}" class="w-full h-full object-cover">
                        @else
                            <div class="w-full h-full flex items-center justify-center text-theme-text-muted/30">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                                </svg>
                            </div>
                        @endif
                    </div>
                    <div>
                        <a href="{{ route('admin.books') }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-theme-text-muted uppercase tracking-widest hover:text-amber transition mb-2">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"/></svg>
                            Library Inventory
                        </a>
                        <h1 class="font-sans text-3xl font-semibold text-theme-text-primary mb-1" style="letter-spacing: -0.03em; line-height: 1.1">{{ $book->title }}</h1>
                        <p class="text-sm text-theme-text-muted font-semibold tracking-wide">by {{ $book->author }}</p>
                        @if($book->isbn)
                            <p class="text-[10px] text-theme-text-muted/60 mt-1 uppercase font-medium">ISBN: {{ $book->isbn }}</p>
                        @endif
                    </div>
                </div>

                {{-- Stats --}}
                <div class="flex gap-3 shrink-0">
                    <div class="bg-theme-surface border border-theme-border rounded-2xl px-5 py-4 text-center min-w-[90px]">
                        <div class="text-2xl font-bold text-theme-text-primary">{{ $book->stock }}</div>
                        <div class="text-[10px] font-semibold text-theme-text-muted uppercase tracking-widest mt-1">Total Stock</div>
                    </div>
                    <div class="bg-theme-surface border border-theme-border rounded-2xl px-5 py-4 text-center min-w-[90px]">
                        <div class="text-2xl font-bold {{ $borrowers->count() > 0 ? 'text-amber' : 'text-green-500' }}">{{ $borrowers->count() }}</div>
                        <div class="text-[10px] font-semibold text-theme-text-muted uppercase tracking-widest mt-1">Currently Out</div>
                    </div>
                    <div class="bg-theme-surface border border-theme-border rounded-2xl px-5 py-4 text-center min-w-[90px]">
                        <div class="text-2xl font-bold {{ $borrowers->where('is_overdue', true)->count() > 0 ? 'text-crimson' : 'text-theme-text-muted' }}">{{ $borrowers->where('is_overdue', true)->count() }}</div>
                        <div class="text-[10px] font-semibold text-theme-text-muted uppercase tracking-widest mt-1">Overdue</div>
                    </div>
                </div>
            </div>

            {{-- Borrowers Table --}}
            <div class="bg-theme-surface border border-theme-border rounded-3xl overflow-hidden shadow-sm">
                @if($borrowers->isEmpty())
                    <div class="py-24 text-center">
                        <div class="w-16 h-16 bg-theme-bg border border-theme-border rounded-2xl flex items-center justify-center mx-auto mb-5">
                            <svg class="w-8 h-8 text-theme-text-muted/40" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                        </div>
                        <div class="text-lg font-bold text-theme-text-primary mb-1">No Active Borrowers</div>
                        <p class="text-sm text-theme-text-muted">This book is not currently checked out by anyone.</p>
                    </div>
                @else
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead class="bg-theme-bg/50 border-b border-theme-border">
                                <tr>
                                    <th class="px-6 py-4 text-left text-[10px] font-semibold text-theme-text-muted uppercase tracking-widest">Borrower</th>
                                    <th class="px-6 py-4 text-left text-[10px] font-semibold text-theme-text-muted uppercase tracking-widest">Handed Over</th>
                                    <th class="px-6 py-4 text-left text-[10px] font-semibold text-theme-text-muted uppercase tracking-widest">Due Date</th>
                                    <th class="px-6 py-4 text-left text-[10px] font-semibold text-theme-text-muted uppercase tracking-widest">Status</th>
                                    <th class="px-6 py-4 text-left text-[10px] font-semibold text-theme-text-muted uppercase tracking-widest">Fine</th>
                                    <th class="px-6 py-4 text-right text-[10px] font-semibold text-theme-text-muted uppercase tracking-widest">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-theme-border">
                                @foreach($borrowers as $booking)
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
                                                    @if($booking->user->phone ?? null)
                                                        <div class="text-[10px] font-mono text-theme-text-muted/40 mt-0.5">{{ $booking->user->phone }}</div>
                                                    @endif
                                                </div>
                                            </div>
                                        </td>

                                        {{-- Handed Over Date --}}
                                        <td class="px-6 py-4">
                                            @if($booking->handed_over_at)
                                                <div class="text-xs font-semibold text-theme-text-secondary leading-tight">{{ $booking->handed_over_at->format('M d, Y') }}</div>
                                                <div class="text-[10px] font-semibold text-theme-text-muted uppercase mt-1 tracking-wider">{{ $booking->handed_over_at->diffForHumans() }}</div>
                                            @else
                                                <span class="text-[10px] text-theme-text-muted/40 italic uppercase tracking-widest">WAITING</span>
                                            @endif
                                        </td>

                                        {{-- Due Date --}}
                                        <td class="px-6 py-4">
                                            @if($booking->end_time)
                                                <div class="text-xs font-semibold {{ $booking->is_overdue ? 'text-crimson' : 'text-theme-text-secondary' }} leading-tight">
                                                    {{ $booking->end_time->format('M d, Y') }}
                                                </div>
                                                <div class="text-[10px] font-semibold {{ $booking->is_overdue ? 'text-crimson/70' : 'text-theme-text-muted' }} uppercase mt-1 tracking-wider">
                                                    {{ $booking->end_time->diffForHumans() }}
                                                </div>
                                            @else
                                                <span class="text-[10px] text-theme-text-muted/40 italic uppercase tracking-widest">NOT SET</span>
                                            @endif
                                        </td>

                                        {{-- Status Badge --}}
                                        <td class="px-6 py-4">
                                            @if($booking->is_overdue)
                                                <span class="inline-flex items-center gap-1.5 px-3 py-1 text-[10px] font-semibold rounded-full bg-crimson/10 text-crimson border border-crimson/20 uppercase tracking-widest">
                                                    <span class="w-1.5 h-1.5 rounded-full bg-current animate-pulse"></span>
                                                    OVERDUE
                                                </span>
                                            @elseif($booking->days_remaining <= 2)
                                                <span class="inline-flex items-center gap-1.5 px-3 py-1 text-[10px] font-semibold rounded-full bg-amber/10 text-amber border border-amber/20 uppercase tracking-widest">
                                                    <span class="w-1.5 h-1.5 rounded-full bg-current animate-pulse"></span>
                                                    DUE SOON
                                                </span>
                                            @else
                                                <span class="inline-flex items-center gap-1.5 px-3 py-1 text-[10px] font-semibold rounded-full bg-green-500/10 text-green-600 border border-green-200 uppercase tracking-widest">
                                                    <span class="w-1.5 h-1.5 rounded-full bg-current"></span>
                                                    ACTIVE
                                                </span>
                                            @endif
                                        </td>

                                        {{-- Fine --}}
                                        <td class="px-6 py-4">
                                            @if($booking->fine > 0)
                                                <span class="text-xs font-bold text-crimson tracking-tight">NPR {{ number_format($booking->fine) }}</span>
                                            @else
                                                <span class="text-[10px] font-semibold text-theme-text-muted/40 uppercase tracking-widest">CLEAR</span>
                                            @endif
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
