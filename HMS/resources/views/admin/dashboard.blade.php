@extends('layouts.admin')

@section('title', 'Admin Dashboard - HMS Platform')

@section('content')
<div class="p-8">
    <div class="max-w-7xl mx-auto">
        <!-- Header -->
        <div class="mb-12">
            <h1 class="text-4xl font-black text-charcoal tracking-loose mb-2">Admin Dashboard</h1>
            <p class="text-gray-500 font-medium italic">Real-time platform telemetry and administrative control center.</p>
        </div>

        <!-- Stats Cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <!-- Pending Bookings -->
            <div class="bg-white rounded-3xl p-8 shadow-sm border border-gray-100 group hover:shadow-xl transition-all duration-500">
                <div class="flex justify-between items-start mb-6">
                    <div class="w-12 h-12 bg-jack-grey rounded-2xl flex items-center justify-center text-charcoal group-hover:bg-amber transition-colors">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <span class="text-[10px] font-black text-gray-400 uppercase tracking-widest">Active Requests</span>
                </div>
                <div class="text-4xl font-black text-charcoal mb-4 tracking-tighter">{{ sprintf('%02d', $pendingBookingsCount) }}</div>
                <a href="{{ route('admin.bookings') }}" class="text-[10px] font-medium text-amber tracking-widest hover:underline ">Operational Review →</a>
            </div>

            <!-- Total Tables -->
            <div class="bg-white rounded-3xl p-8 shadow-sm border border-gray-100 group hover:shadow-xl transition-all duration-500">
                <div class="flex justify-between items-start mb-6">
                    <div class="w-12 h-12 bg-jack-grey rounded-2xl flex items-center justify-center text-charcoal group-hover:bg-amber transition-colors">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 21h6l-.75-4M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                    </div>
                    <span class="text-[10px] font-black text-gray-400 uppercase tracking-widest">Hub Infrastructure</span>
                </div>
                <div class="text-4xl font-black text-charcoal mb-4 tracking-tighter">{{ sprintf('%02d', $totalTables) }}</div>
                <a href="{{ route('admin.tables') }}" class="text-[10px] font-medium text-amber tracking-widest hover:underline">Infrastructure Map →</a>
            </div>

            <!-- Total Books -->
            <div class="bg-white rounded-3xl p-8 shadow-sm border border-gray-100 group hover:shadow-xl transition-all duration-500">
                <div class="flex justify-between items-start mb-6">
                    <div class="w-12 h-12 bg-jack-grey rounded-2xl flex items-center justify-center text-charcoal group-hover:bg-amber transition-colors">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                    </div>
                    <span class="text-[10px] font-black text-gray-400 uppercase tracking-widest">Global Assets</span>
                </div>
                <div class="text-4xl font-black text-charcoal mb-4 tracking-tighter">{{ sprintf('%02d', $totalBooks) }}</div>
                <a href="{{ route('admin.books') }}" class="text-[10px] font-medium text-amber tracking-widest hover:underline">Library Inventory →</a>
            </div>
        </div>

        <!-- Chart and Alerts Grid -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Booking Volume Chart -->
            <div class="lg:col-span-2 bg-white rounded-3xl p-8 shadow-sm border border-gray-100 flex flex-col">
                <div class="flex justify-between items-center mb-10">
                    <div>
                        <h2 class="text-xl font-black text-charcoal tracking-tight mb-1">Booking Volume</h2>
                        <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">7-Day Rolling Analytics</p>
                    </div>
                    <div class="flex gap-4">
                        <div class="flex items-center gap-2">
                            <span class="w-3 h-3 bg-charcoal rounded-md shadow-sm"></span>
                            <span class="text-[10px] font-black text-gray-500 uppercase tracking-widest">Books</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="w-3 h-3 bg-amber rounded-md shadow-sm"></span>
                            <span class="text-[10px] font-black text-gray-500 uppercase tracking-widest">Tables</span>
                        </div>
                    </div>
                </div>

                <!-- Custom SVG Bar Chart -->
                <div class="flex-1 min-h-[300px] flex items-end justify-between px-4 pb-2 border-b border-gray-100">
                    @foreach($dates as $index => $date)
                    <div class="flex-1 flex flex-col items-center group relative">
                        <!-- Tooltip -->
                        <div class="absolute -top-16 opacity-0 group-hover:opacity-100 transition-opacity pointer-events-none z-10">
                            <div class="bg-charcoal text-white text-[10px] font-black px-3 py-2 rounded-xl shadow-2xl whitespace-nowrap flex items-center gap-2">
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg> {{ $bookData[$index] }} 
                                <span class="text-white/30">|</span>
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 21h6l-.75-4M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg> {{ $tableData[$index] }}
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
                                class="w-4 bg-charcoal rounded-t-lg transition-all duration-500 group-hover:bg-amber group-hover:scale-x-125"></div>
                            <!-- Table Bar -->
                            <div style="height: {{ $tableHeight }}px"
                                class="w-4 bg-amber/30 rounded-t-lg border-2 border-amber/20 transition-all duration-500 group-hover:bg-amber/60"></div>
                        </div>
                        <div class="mt-4 text-[10px] font-black text-gray-400 uppercase tracking-tighter">{{ \Carbon\Carbon::parse($date)->format('D') }}</div>
                    </div>
                    @endforeach
                </div>
            </div>

            <!-- Platform Notifications -->
            <div class="flex flex-col gap-6" x-data="createAlertsManager('{{ route('admin.alerts.api') }}')" x-init="startAutoRefresh()">
                <!-- Notifications Box -->
                <div class="bg-white rounded-3xl p-8 shadow-sm border border-gray-100">
                    <h2 class="text-xl font-black text-charcoal mb-6 flex items-center">
                        <svg class="w-5 h-5 mr-3 text-amber" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path></svg>
                        Platform Notifications
                    </h2>
                    
                    <div class="space-y-4">
                        <!-- Loading State -->
                        <div x-show="loading" class="text-center py-6">
                            <div class="animate-spin w-5 h-5 border-2 border-amber border-t-transparent rounded-full mx-auto mb-2"></div>
                            <span class="text-[10px] font-black text-gray-400 uppercase tracking-widest">Updating Feed...</span>
                        </div>
 
                        <!-- Notifications List -->
                        <template x-for="alert in alerts" :key="alert.id">
                            <div class="flex items-center justify-between p-4 bg-jack-grey rounded-2xl border border-gray-50 group transition-all duration-300 hover:border-amber hover:shadow-md">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-xl bg-white flex items-center justify-center text-charcoal transition-colors duration-300 group-hover:bg-amber group-hover:text-white shadow-sm">
                                        <!-- Resource Icons -->
                                        <template x-if="alert.icon === 'book'">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                                        </template>
                                        <template x-if="alert.icon === 'table'">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 21h6l-.75-4M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                                        </template>
                                        <template x-if="alert.icon === 'user'">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                                        </template>
                                        <template x-if="alert.icon === 'shield'">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                                        </template>
                                        <template x-if="alert.icon === 'activity'">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                                        </template>
                                    </div>
                                    <div class="min-w-0">
                                        <div class="text-[10px] font-black text-charcoal uppercase tracking-tighter truncate" x-text="alert.message"></div>
                                        <div class="text-[9px] font-bold text-gray-400 uppercase tracking-widest truncate" x-text="alert.user_name"></div>
                                    </div>
                                </div>
                                <div class="text-right ml-4 shrink-0">
                                    <div class="inline-block px-2 py-0.5 rounded-full text-[7px] font-black uppercase tracking-widest mb-1 shadow-sm"
                                         :class="alert.color_class"
                                         x-text="alert.status_label"></div>
                                    <div class="text-[8px] font-black text-gray-400 uppercase block" x-text="alert.time"></div>
                                </div>
                            </div>
                        </template>
 
                        <!-- Empty State -->
                        <div x-show="!loading && alerts.length === 0" class="text-center py-6" x-cloak>
                             <span class="text-xs font-bold text-gray-400 uppercase italic">No recent notifications</span>
                        </div>
                    </div>
                </div>

                </div>
            </div>
        </div>
    </div>
</div>
@endsection