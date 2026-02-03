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
        <div class="grid grid-cols-1 gap-6">
            <!-- Booking Volume Chart -->
            <div class="bg-white rounded-3xl p-8 shadow-sm border border-gray-100 flex flex-col">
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


        </div>
    </div>
</div>
@endsection