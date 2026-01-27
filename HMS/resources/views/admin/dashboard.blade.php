@extends('layouts.admin')

@section('title', 'Admin Dashboard - HMS Platform')

@section('content')
<div class="p-8">
    <div class="max-w-7xl mx-auto">
        <!-- Header -->
        <div class="flex justify-between items-end mb-12">
            <div>
                <h1 class="text-4xl font-black text-charcoal tracking-tighter mb-2">Operations Hub</h1>
                <p class="text-gray-500 font-medium italic">Real-time platform telemetry and administrative control center.</p>
            </div>
            <div class="flex space-x-4">
                <button class="px-6 py-3 border-2 border-charcoal/10 bg-white rounded-2xl text-[10px] font-black uppercase tracking-widest hover:bg-jack-grey transition shadow-sm">
                    SYS ARCHIVE
                </button>
                <button class="px-8 py-4 bg-charcoal text-white rounded-2xl text-[10px] font-black uppercase tracking-widest hover:bg-amber hover:text-charcoal transition shadow-xl active:scale-95">
                    GENERATE AUDIT
                </button>
            </div>
        </div>

        <!-- Stats Cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <!-- Pending Bookings -->
            <div class="bg-white rounded-xl p-6 shadow-sm border-l-4 border-blue-500">
                <div class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">Pending Bookings</div>
                <div class="text-4xl font-bold text-charcoal mb-3">{{ sprintf('%02d', $pendingBookingsCount) }}</div>
                <a href="{{ route('admin.bookings') }}" class="text-sm text-blue-600 font-medium hover:underline">Review</a>
            </div>

            <!-- Total Tables -->
            <div class="bg-white rounded-xl p-6 shadow-sm border-l-4 border-gray-500">
                <div class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">Total Tables</div>
                <div class="text-4xl font-bold text-charcoal mb-3">{{ $totalTables }}</div>
                <a href="{{ route('admin.tables') }}" class="text-sm text-gray-600 font-medium hover:underline">Manage</a>
            </div>

            <!-- Total Books -->
            <div class="bg-white rounded-xl p-6 shadow-[0_10px_15px_-3px_rgba(255,192,7,0.3)] border-l-4 border-amber">
                <div class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">Total Books</div>
                <div class="text-4xl font-bold text-amber mb-3">{{ $totalBooks }}</div>
                <a href="{{ route('admin.books') }}" class="text-sm text-gray-600 font-medium hover:underline">Inventory</a>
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
                            <div class="bg-charcoal text-white text-[10px] font-black px-3 py-2 rounded-xl shadow-2xl whitespace-nowrap">
                                📚 {{ $bookData[$index] }} | 🖥️ {{ $tableData[$index] }}
                            </div>
                            <div class="w-2 h-2 bg-charcoal rotate-45 mx-auto -mt-1"></div>
                        </div>

                        <div class="flex items-end gap-1 w-full justify-center px-1">
                            <!-- Book Bar -->
                            <div style="height: {{ ($bookData[$index] * 20) + 10 }}px;" 
                                 class="w-4 bg-charcoal rounded-t-lg transition-all duration-500 group-hover:bg-amber group-hover:scale-x-125"></div>
                            <!-- Table Bar -->
                            <div style="height: {{ ($tableData[$index] * 20) + 10 }}px;" 
                                 class="w-4 bg-amber/30 rounded-t-lg border-2 border-amber/20 transition-all duration-500 group-hover:bg-amber/60"></div>
                        </div>
                        <div class="mt-4 text-[10px] font-black text-gray-400 uppercase tracking-tighter">{{ \Carbon\Carbon::parse($date)->format('D') }}</div>
                    </div>
                    @endforeach
                </div>
            </div>

            <!-- Urgent Actions & Stock Alerts -->
            <div class="flex flex-col gap-6">
                <!-- Low Stock Box -->
                <div class="bg-white rounded-3xl p-8 shadow-sm border border-gray-100">
                    <h2 class="text-xl font-black text-charcoal mb-6">Inventory Health</h2>
                    <div class="space-y-4">
                        @forelse($lowStockBooks as $book)
                        <div class="flex items-center justify-between p-4 bg-jack-grey rounded-2xl border border-gray-50">
                            <div class="flex items-center gap-3">
                                <span class="text-lg">📚</span>
                                <div>
                                    <div class="text-[10px] font-black text-charcoal uppercase tracking-tighter">{{ $book->title }}</div>
                                    <div class="text-[9px] font-bold text-red-500 uppercase tracking-widest">Low Stock: {{ $book->stock }} left</div>
                                </div>
                            </div>
                            <button class="p-2 bg-white rounded-lg text-gray-400 hover:text-charcoal transition">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                            </button>
                        </div>
                        @empty
                        <div class="text-center py-6">
                             <span class="text-xs font-bold text-gray-400 uppercase italic">Stock levels consistent</span>
                        </div>
                        @endforelse
                    </div>
                </div>

                </div>
            </div>
        </div>
    </div>
</div>
@endsection