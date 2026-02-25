@extends('layouts.admin')

@section('title', 'Admin Dashboard - HMS Platform')

@section('content')
<div class="p-6 lg:p-10 w-full relative">
    {{-- Hexagon Pattern Overlay --}}
    <div class="fixed inset-0 pointer-events-none z-0" 
         style="background-image: url('{{ asset('images/hexagon-pattern.png') }}'); 
                background-repeat: repeat; 
                background-size: 750px; 
                opacity: 0.085;"></div>

    <div class="max-w-7xl mx-auto relative z-10">
        <!-- Header -->
        <div class="mb-10">
            <h1 class="font-display text-4xl font-bold text-theme-text-primary tracking-tight mb-2">Admin Dashboard</h1>
            <p class="text-sm text-theme-text-muted">Real-time platform telemetry and administrative control center.</p>
        </div>

        <!-- Stats Cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <!-- Pending Approvals -->
            <div onclick="window.location='{{ route('admin.bookings') }}'" class="bg-theme-surface rounded-2xl p-5 border border-theme-border hover:border-amber shadow-sm hover:shadow-md hover:-translate-y-1 transition-all duration-300 cursor-pointer group relative overflow-hidden flex flex-col">
                <div class="absolute right-0 top-0 w-32 h-32 bg-theme-bg rounded-full blur-2xl -mr-10 -mt-10 pointer-events-none"></div>
                
                <div class="w-12 h-12 bg-theme-bg rounded-xl flex items-center justify-center mb-6 text-theme-text-muted group-hover:bg-amber group-hover:text-white transition-colors">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
                <h3 class="text-lg font-bold text-theme-text-primary mb-1">Pending Approvals</h3>
                <p class="text-theme-text-muted text-sm leading-relaxed mb-6">Review and process workspace reservation requests</p>
                
                <div class="flex items-center justify-between pt-4 border-t border-theme-border mt-auto">
                    <span class="text-xs font-bold text-theme-text-muted">{{ sprintf('%02d', $pendingBookingsCount) }} Requests</span>
                    <span class="text-sm text-theme-text-muted font-bold flex items-center gap-1 group-hover:gap-2 transition-all">
                        Review <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
                    </span>
                </div>
            </div>

            <!-- Workspace Tables -->
            <div onclick="window.location='{{ route('admin.tables') }}'" class="bg-theme-surface rounded-2xl p-5 border border-theme-border hover:border-amber shadow-sm hover:shadow-md hover:-translate-y-1 transition-all duration-300 cursor-pointer group relative overflow-hidden flex flex-col">
                <div class="absolute right-0 top-0 w-32 h-32 bg-theme-bg rounded-full blur-2xl -mr-10 -mt-10 pointer-events-none"></div>

                <div class="w-12 h-12 bg-theme-bg rounded-xl flex items-center justify-center mb-6 text-theme-text-muted group-hover:bg-amber group-hover:text-white transition-colors">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                </div>
                <h3 class="text-lg font-bold text-theme-text-primary mb-1">Workspace Tables</h3>
                <p class="text-theme-text-muted text-sm leading-relaxed mb-6">Monitor and manage library desk availability</p>
                
                <div class="flex items-center justify-between pt-4 border-t border-theme-border mt-auto">
                    <span class="text-xs font-bold text-theme-text-muted">{{ sprintf('%02d', $totalTables) }} Entities</span>
                    <span class="text-sm text-theme-text-muted font-bold flex items-center gap-1 group-hover:gap-2 transition-all">
                        Manage <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
                    </span>
                </div>
            </div>

            <!-- Library Collection -->
            <div onclick="window.location='{{ route('admin.books') }}'" class="bg-theme-surface rounded-2xl p-5 border border-theme-border hover:border-amber shadow-sm hover:shadow-md hover:-translate-y-1 transition-all duration-300 cursor-pointer group relative overflow-hidden flex flex-col">
                <div class="absolute right-0 top-0 w-32 h-32 bg-theme-bg rounded-full blur-2xl -mr-10 -mt-10 pointer-events-none"></div>

                <div class="w-12 h-12 bg-theme-bg rounded-xl flex items-center justify-center mb-6 text-theme-text-muted group-hover:bg-amber group-hover:text-white transition-colors">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                </div>
                <h3 class="text-lg font-bold text-theme-text-primary mb-1">Library Collection</h3>
                <p class="text-theme-text-muted text-sm leading-relaxed mb-6">Manage books, digital assets, and inventory</p>
                
                <div class="flex items-center justify-between pt-4 border-t border-theme-border mt-auto">
                    <span class="text-xs font-bold text-theme-text-muted">{{ sprintf('%02d', $totalBooks) }} Items</span>
                    <span class="text-sm text-theme-text-muted font-bold flex items-center gap-1 group-hover:gap-2 transition-all">
                        Inventory <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
                    </span>
                </div>
            </div>
        </div>

        <!-- Chart and Alerts Grid -->
        <div class="grid grid-cols-1 gap-6">
            <!-- Booking Volume Chart -->
            <div class="bg-theme-surface rounded-[1.25rem] p-8 border border-theme-border shadow-sm flex flex-col">
                <div class="flex justify-between items-center mb-10">
                    <div>
                        <h2 class="font-sans text-2xl font-bold text-theme-text-primary tracking-tight mb-1">Booking Volume</h2>
                        <p class="text-[10px] font-bold text-theme-text-muted uppercase tracking-widest">7-Day Rolling Analytics</p>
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

                <!-- Custom SVG Bar Chart -->
                <div class="flex-1 min-h-[300px] flex items-end justify-between px-4 pb-2 border-b border-theme-border">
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
                            $bookHeight = ($bookData[$index] * 20) + 10;
                            $tableHeight = ($tableData[$index] * 20) + 10;
                        @endphp
                        <div class="flex items-end gap-1 w-full justify-center px-1">
                            <!-- Book Bar -->
                            <div style="height: {{ $bookHeight }}px"
                                class="w-4 bg-[#854d0e]/30 rounded-t-lg transition-all duration-500 group-hover:bg-[#854d0e]/60 group-hover:scale-y-110 origin-bottom shadow-sm"></div>
                            <!-- Table Bar -->
                            <div style="height: {{ $tableHeight }}px"
                                class="w-4 bg-amber rounded-t-lg border-none transition-all duration-500 group-hover:bg-[#d97706] group-hover:scale-y-110 origin-bottom shadow-sm"></div>
                        </div>
                        <div class="mt-4 text-[10px] font-black text-theme-text-muted uppercase tracking-widest">{{ \Carbon\Carbon::parse($date)->format('D') }}</div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>
@endsection