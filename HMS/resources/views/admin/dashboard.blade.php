@extends('layouts.admin')

@section('title', 'Admin Dashboard - HMS Platform')

@section('content')
<div class="p-8">
    <div class="max-w-7xl mx-auto">
        <!-- Header -->
        <div class="mb-12">
            <h1 class="text-4xl font-black text-charcoal tracking-tighter mb-2">Operations Hub</h1>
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
                <a href="{{ route('admin.bookings') }}" class="text-[10px] font-black text-amber uppercase tracking-widest hover:underline italic">Operational Review →</a>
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
                <a href="{{ route('admin.tables') }}" class="text-[10px] font-black text-amber uppercase tracking-widest hover:underline italic">Infrastructure Map →</a>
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
                <a href="{{ route('admin.books') }}" class="text-[10px] font-black text-amber uppercase tracking-widest hover:underline italic">Asset Ledger →</a>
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

            <!-- Urgent Actions & Alerts -->
            <div class="flex flex-col gap-6" x-data="{ 
                alerts: [],
                loading: true,
                async fetchAlerts() {
                    try {
                        const response = await fetch('{{ route('admin.alerts.api') }}');
                        this.alerts = await response.json();
                    } catch (e) {
                        console.error('Failed to fetch alerts:', e);
                    } finally {
                        this.loading = false;
                    }
                }
            }" x-init="fetchAlerts(); setInterval(() => fetchAlerts(), 60000)">
                <!-- Urgent Alerts Box -->
                <div class="bg-white rounded-3xl p-8 shadow-sm border border-gray-100">
                    <h2 class="text-xl font-black text-charcoal mb-6 flex items-center">
                        <svg class="w-5 h-5 mr-3 text-amber" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                        Urgent Alerts
                    </h2>
                    
                    <div class="space-y-4">
                        <!-- Loading State -->
                        <div x-show="loading" class="text-center py-6">
                            <div class="animate-spin w-5 h-5 border-2 border-amber border-t-transparent rounded-full mx-auto mb-2"></div>
                            <span class="text-[10px] font-black text-gray-400 uppercase tracking-widest">Syncing Telemetry...</span>
                        </div>

                        <!-- Alerts List -->
                        <template x-for="alert in alerts" :key="alert.id">
                            <div class="flex items-center justify-between p-4 bg-jack-grey rounded-2xl border border-gray-50 group transition-all duration-300"
                                 :class="alert.is_finished ? 'hover:border-crimson' : 'hover:border-amber'">
                                <div class="flex items-center gap-3">
                                    <div class="w-8 h-8 rounded-lg bg-white flex items-center justify-center text-charcoal transition-colors duration-300"
                                         :class="alert.is_finished ? 'group-hover:bg-crimson group-hover:text-white' : 'group-hover:bg-amber group-hover:text-white'">
                                        <!-- Book Icon -->
                                        <template x-if="alert.resource_type === 'Book'">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                                        </template>
                                        <!-- Seat Icon -->
                                        <template x-if="alert.resource_type !== 'Book'">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 21h6l-.75-4M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                                        </template>
                                    </div>
                                    <div>
                                        <div class="text-[10px] font-black text-charcoal uppercase tracking-tighter" x-text="alert.resource_name"></div>
                                        <div class="text-[9px] font-bold text-gray-500 uppercase tracking-widest" x-text="alert.user_name"></div>
                                    </div>
                                </div>
                                <div class="text-right">
                                    <div class="text-[9px] font-bold uppercase tracking-widest"
                                         :class="alert.is_finished ? 'text-crimson' : 'text-amber'"
                                         x-text="alert.is_finished ? 'FINISHED' : 'ENDING SOON'"></div>
                                    <div class="text-[8px] font-bold text-gray-400 uppercase" x-text="alert.time_remaining"></div>
                                </div>
                            </div>
                        </template>

                        <!-- Empty State -->
                        <div x-show="!loading && alerts.length === 0" class="text-center py-6" x-cloak>
                             <span class="text-xs font-bold text-gray-400 uppercase italic">No urgent alerts at this time</span>
                        </div>
                    </div>
                </div>

                </div>
            </div>
        </div>
    </div>
</div>
@endsection