@extends('layouts.admin')

@section('title', 'Admin Dashboard - HMS Platform')

@section('content')
<div class="px-8 py-8 lg:px-10 lg:py-10 w-full relative">
    {{-- Hexagon Pattern Overlay --}}
    <div class="fixed inset-0 pointer-events-none z-0" 
         style="background-image: url('{{ asset('images/hexagon-pattern.png') }}'); 
                background-repeat: repeat; 
                background-size: 750px; 
                opacity: 0.085;"></div>

    <div class="w-full relative z-10">
        <!-- Header -->
        <div class="mb-6">
            <h1 class="font-sans text-4xl font-semibold text-theme-text-primary mb-2" style="letter-spacing: -0.03em; line-height: 1.1">Admin Dashboard</h1>
            <p class="text-sm text-theme-text-muted">Real-time platform telemetry and administrative control center.</p>
        </div>

        <!-- Stats Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">
            <!-- Pending Approvals -->
            <div onclick="window.location='{{ route('admin.bookings') }}'" class="bg-theme-surface rounded-2xl p-5 border border-theme-border hover:border-amber shadow-sm hover:shadow-md hover:-translate-y-1 transition-all duration-300 cursor-pointer group relative overflow-hidden flex flex-col">
                <div class="absolute right-0 top-0 w-24 h-24 bg-theme-bg rounded-full blur-2xl -mr-8 -mt-8 pointer-events-none"></div>
                <div class="flex justify-between items-start mb-4">
                    <div class="w-10 h-10 bg-theme-bg rounded-xl flex items-center justify-center text-theme-text-muted group-hover:bg-amber group-hover:text-white transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <span class="text-2xl font-bold text-theme-text-primary group-hover:text-amber transition-colors">{{ sprintf('%02d', $pendingBookingsCount) }}</span>
                </div>
                <h3 class="text-xs font-semibold text-theme-text-muted uppercase tracking-wider">Pending Bookings</h3>
            </div>

            <!-- Active Members -->
            <div onclick="window.location='{{ route('admin.members') }}'" class="bg-theme-surface rounded-2xl p-5 border border-theme-border hover:border-amber shadow-sm hover:shadow-md hover:-translate-y-1 transition-all duration-300 cursor-pointer group relative overflow-hidden flex flex-col">
                <div class="absolute right-0 top-0 w-24 h-24 bg-theme-bg rounded-full blur-2xl -mr-8 -mt-8 pointer-events-none"></div>
                <div class="flex justify-between items-start mb-4">
                    <div class="w-10 h-10 bg-theme-bg rounded-xl flex items-center justify-center text-theme-text-muted group-hover:bg-amber group-hover:text-white transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                    </div>
                    <span class="text-2xl font-bold text-theme-text-primary group-hover:text-amber transition-colors">{{ sprintf('%02d', $totalMembers) }}</span>
                </div>
                <h3 class="text-xs font-semibold text-theme-text-muted uppercase tracking-wider">Total Members</h3>
            </div>

            <!-- Active Sessions -->
            <div class="bg-theme-surface rounded-2xl p-5 border border-theme-border hover:border-amber shadow-sm hover:shadow-md hover:-translate-y-1 transition-all duration-300 group relative overflow-hidden flex flex-col">
                <div class="absolute right-0 top-0 w-24 h-24 bg-theme-bg rounded-full blur-2xl -mr-8 -mt-8 pointer-events-none"></div>
                <div class="flex justify-between items-start mb-4">
                    <div class="w-10 h-10 bg-theme-bg rounded-xl flex items-center justify-center text-theme-text-muted group-hover:bg-amber group-hover:text-white transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                    </div>
                    <span class="text-2xl font-bold text-theme-text-primary group-hover:text-amber transition-colors">{{ sprintf('%02d', $activeBookings) }}</span>
                </div>
                <h3 class="text-xs font-semibold text-theme-text-muted uppercase tracking-wider">Active Bookings</h3>
            </div>

            <!-- Revenue/Fines -->
            <div class="bg-theme-surface rounded-2xl p-5 border border-theme-border hover:border-amber shadow-sm hover:shadow-md hover:-translate-y-1 transition-all duration-300 group relative overflow-hidden flex flex-col">
                <div class="absolute right-0 top-0 w-24 h-24 bg-theme-bg rounded-full blur-2xl -mr-8 -mt-8 pointer-events-none"></div>
                <div class="flex justify-between items-start mb-4">
                    <div class="w-10 h-10 bg-theme-bg rounded-xl flex items-center justify-center text-theme-text-muted group-hover:bg-amber group-hover:text-white transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <span class="text-2xl font-bold text-theme-text-primary group-hover:text-amber transition-colors">Rs. {{ number_format($totalFines) }}</span>
                </div>
                <h3 class="text-xs font-semibold text-theme-text-muted uppercase tracking-wider">Cumulative Fines</h3>
            </div>
        </div>

        <!-- Main Content Grid -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">
            <!-- Line Chart -->
            <div class="lg:col-span-2 bg-theme-surface rounded-[1.25rem] p-6 border border-theme-border shadow-sm flex flex-col">
                <div class="flex justify-between items-center mb-6">
                    <div>
                        <h2 class="font-sans text-xl font-bold text-theme-text-primary tracking-tight mb-1">Booking Volume</h2>
                        <p class="text-[10px] font-semibold text-theme-text-muted uppercase tracking-widest">7-Day Rolling Analytics</p>
                    </div>
                    <div class="flex gap-4">
                        <div class="flex items-center gap-2">
                            <span class="w-3 h-3 bg-[#854d0e]/40 rounded-md shadow-sm"></span>
                            <span class="text-[10px] font-black text-[#854d0e]/80 uppercase tracking-widest">Books</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="w-3 h-3 bg-amber rounded-md shadow-sm"></span>
                            <span class="text-[10px] font-black text-amber uppercase tracking-widest">Tables</span>
                        </div>
                    </div>
                </div>

                <div class="w-full h-[180px] mt-auto flex items-end justify-between px-4 pb-2 border-b border-theme-border">
                    @foreach($dates as $index => $date)
                    <div class="flex-1 flex flex-col items-center group relative">
                        <!-- Tooltip -->
                        <div class="absolute -top-16 opacity-0 group-hover:opacity-100 transition-all duration-300 pointer-events-none z-10 group-hover:-translate-y-2">
                            <div class="bg-charcoal text-white text-[10px] font-black px-3 py-2 rounded-xl shadow-2xl whitespace-nowrap flex items-center gap-2">
                                <svg class="w-3 h-3 text-[#f59e0b]/60" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg> {{ $bookData[$index] }} 
                                <span class="text-white/30">|</span>
                                <svg class="w-3 h-3 text-amber" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 21h6l-.75-4M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg> {{ $tableData[$index] }}
                            </div>
                            <div class="w-2 h-2 bg-charcoal rotate-45 mx-auto -mt-1"></div>
                        </div>

                        @php
                            $bookHeight = ($bookData[$index] * 12) + 10;
                            $tableHeight = ($tableData[$index] * 12) + 10;
                            $maxHeight = 140;
                            $bookHeight = min($bookHeight, $maxHeight);
                            $tableHeight = min($tableHeight, $maxHeight);
                        @endphp
                        <div class="flex items-end gap-1 w-full justify-center px-1">
                            <div style="height: {{ $bookHeight }}px" class="w-4 bg-[#854d0e]/30 rounded-t-lg transition-all duration-500 group-hover:bg-[#854d0e]/60 group-hover:scale-y-110 origin-bottom shadow-sm"></div>
                            <div style="height: {{ $tableHeight }}px" class="w-4 bg-amber rounded-t-lg transition-all duration-500 group-hover:bg-[#d97706] group-hover:scale-y-110 origin-bottom shadow-sm"></div>
                        </div>
                        <div class="mt-4 text-[10px] font-black text-theme-text-muted uppercase tracking-widest">{{ \Carbon\Carbon::parse($date)->format('D') }}</div>
                    </div>
                    @endforeach
                </div>
            </div>

            <!-- Recent Activity -->
            <div class="bg-theme-surface rounded-[1.25rem] p-6 border border-theme-border shadow-sm flex flex-col h-full max-h-[320px]">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="font-sans text-xl font-bold text-theme-text-primary tracking-tight">Recent Activity</h2>
                    <span class="text-[10px] font-black text-amber uppercase tracking-widest">Live</span>
                </div>

                <div class="space-y-3 overflow-y-auto pr-2 custom-scrollbar flex-1">
                    @forelse($recentActivity as $activity)
                    <div class="flex gap-4 relative">
                        @if(!$loop->last)
                        <div class="absolute left-5 top-10 bottom-0 w-px bg-theme-border"></div>
                        @endif
                        <div class="shrink-0 w-10 h-10 rounded-full border-2 border-theme-bg overflow-hidden bg-theme-bg z-10">
                            <img src="{{ $activity->user->avatar_url ?? asset('images/default-avatar.png') }}" class="w-full h-full object-cover grayscale hover:grayscale-0 transition-all duration-300" alt="">
                        </div>
                        <div class="flex-1 pt-0.5">
                            <p class="text-sm text-theme-text-primary font-medium leading-snug">
                                <span class="font-semibold">{{ $activity->user->name ?? 'Deleted User' }}</span>
                                <span class="text-theme-text-muted">{{ $activity->message }}</span>
                            </p>
                            <span class="text-[10px] font-semibold text-theme-text-muted uppercase tracking-wider">{{ $activity->created_at->diffForHumans() }}</span>
                        </div>
                    </div>
                    @empty
                    <p class="text-sm text-theme-text-muted italic">No recent activity detected.</p>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Top Members & Collections -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Top Members -->
            <div class="bg-theme-surface rounded-[1.25rem] p-6 border border-theme-border shadow-sm">
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <h2 class="font-sans text-xl font-bold text-theme-text-primary tracking-tight mb-1">Top Active Members</h2>
                        <p class="text-[10px] font-bold text-theme-text-muted uppercase tracking-widest">Lifetime Engagement</p>
                    </div>
                </div>

                <div class="space-y-4">
                    @foreach($topMembers as $member)
                    <div class="flex items-center justify-between p-4 bg-theme-bg rounded-2xl border border-transparent hover:border-amber/20 transition-all group cursor-pointer" onclick="window.location='{{ route('admin.members.show', $member) }}'">
                        <div class="flex items-center gap-4">
                            <div class="w-12 h-12 rounded-xl overflow-hidden border-2 border-theme-border group-hover:border-amber transition-colors">
                                <img src="{{ $member->avatar_url ?? asset('images/default-avatar.png') }}" class="w-full h-full object-cover" alt="">
                            </div>
                            <div>
                                <h4 class="text-sm font-bold text-theme-text-primary">{{ $member->name }}</h4>
                                <p class="text-xs text-theme-text-muted">{{ $member->email }}</p>
                            </div>
                        </div>
                        <div class="text-right">
                            <div class="text-lg font-bold text-theme-text-primary">{{ $member->bookings_count }}</div>
                            <div class="text-[10px] font-semibold text-theme-text-muted uppercase tracking-widest">Bookings</div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>

            <!-- Management Shortcuts -->
            <div class="grid grid-cols-2 gap-4">
                <div onclick="window.location='{{ route('admin.books') }}'" class="bg-theme-surface rounded-2xl p-6 border border-theme-border hover:border-amber transition-all cursor-pointer group flex flex-col justify-between">
                    <div class="w-12 h-12 bg-theme-bg rounded-xl flex items-center justify-center text-theme-text-muted group-hover:bg-amber group-hover:text-white transition-colors">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                    </div>
                    <div>
                        <h3 class="text-sm font-semibold text-theme-text-primary mb-1">Inventory</h3>
                        <p class="text-[10px] text-theme-text-muted uppercase tracking-widest">{{ $totalBooks }} Assets</p>
                    </div>
                </div>

                <div onclick="window.location='{{ route('admin.tables') }}'" class="bg-theme-surface rounded-2xl p-6 border border-theme-border hover:border-amber transition-all cursor-pointer group flex flex-col justify-between">
                    <div class="w-12 h-12 bg-theme-bg rounded-xl flex items-center justify-center text-theme-text-muted group-hover:bg-amber group-hover:text-white transition-colors">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                    </div>
                    <div>
                        <h3 class="text-sm font-semibold text-theme-text-primary mb-1">Workspaces</h3>
                        <p class="text-[10px] text-theme-text-muted uppercase tracking-widest">{{ $totalTables }} Entities</p>
                    </div>
                </div>

                <div onclick="window.location='{{ route('admin.returns') }}'" class="bg-theme-surface rounded-2xl p-6 border border-theme-border hover:border-amber transition-all cursor-pointer group flex flex-col justify-between">
                    <div class="w-12 h-12 bg-theme-bg rounded-xl flex items-center justify-center text-theme-text-muted group-hover:bg-amber group-hover:text-white transition-colors">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 15v-1a4 4 0 00-4-4H8m0 0l3 3m-3-3l3-3m9 14V5a2 2 0 00-2-2H6a2 2 0 00-2 2v16m16 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                    </div>
                    <div>
                        <h3 class="text-sm font-semibold text-theme-text-primary mb-1">Returns</h3>
                        <p class="text-[10px] text-theme-text-muted uppercase tracking-widest">Processing Queue</p>
                    </div>
                </div>

                <div onclick="window.location='{{ route('admin.analytics') }}'" class="bg-theme-surface rounded-2xl p-6 border border-theme-border hover:border-amber transition-all cursor-pointer group flex flex-col justify-between">
                    <div class="w-12 h-12 bg-theme-bg rounded-xl flex items-center justify-center text-theme-text-muted group-hover:bg-amber group-hover:text-white transition-colors">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2m0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>
                    </div>
                    <div>
                        <h3 class="text-sm font-semibold text-theme-text-primary mb-1">Analytics</h3>
                        <p class="text-[10px] text-theme-text-muted uppercase tracking-widest">Full Reports</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection