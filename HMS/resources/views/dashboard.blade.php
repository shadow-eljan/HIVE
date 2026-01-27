@extends('layouts.app')

@section('content')
<div class="relative min-h-screen bg-slate-50 pt-8 pb-24">
    <div class="absolute inset-0 bg-grid opacity-10 pointer-events-none"></div>
    
    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Welcome Header -->
        <div class="mb-12">
            <h1 class="text-4xl font-bold text-slate-900 mb-2">
                Welcome back, <span class="text-indigo-600">{{ $user->name ?? 'Member' }}</span>!
            </h1>
            <p class="text-slate-600">Here's what's happening in your workspace today.</p>
        </div>

        <!-- Dashboard Grid -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Quick Actions -->
            <div class="lg:col-span-2 space-y-8">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <a href="{{ route('member.books.index') }}" class="group bg-white p-6 rounded-3xl shadow-sm border border-slate-100 hover:shadow-xl hover:-translate-y-1 transition duration-300">
                        <div class="w-12 h-12 bg-indigo-50 border border-indigo-100 text-indigo-600 rounded-2xl flex items-center justify-center mb-4 group-hover:bg-indigo-600 group-hover:text-white transition duration-300">
                            <span class="text-xl">📚</span>
                        </div>
                        <h3 class="text-xl font-bold text-slate-900 mb-2">Browse Library</h3>
                        <p class="text-slate-500 text-sm">Explore thousands of books and resources in our collection.</p>
                    </a>

                    <a href="{{ route('member.seats.index') }}" class="group bg-white p-6 rounded-3xl shadow-sm border border-slate-100 hover:shadow-xl hover:-translate-y-1 transition duration-300">
                        <div class="w-12 h-12 bg-purple-50 border border-purple-100 text-purple-600 rounded-2xl flex items-center justify-center mb-4 group-hover:bg-purple-600 group-hover:text-white transition duration-300">
                            <span class="text-xl">🪑</span>
                        </div>
                        <h3 class="text-xl font-bold text-slate-900 mb-2">Book Workspace</h3>
                        <p class="text-slate-500 text-sm">Find and reserve the perfect desk for your focus hours.</p>
                    </a>
                </div>

                <!-- Recent Activity (Placeholder) -->
                <div class="bg-white p-8 rounded-3xl shadow-sm border border-slate-100">
                    <h3 class="text-xl font-bold text-slate-900 mb-6">Your Recent Activity</h3>
                    <div class="space-y-6">
                        <div class="flex items-center gap-4 text-slate-400 italic">
                            No recent activity found. Start by exploring our library or booking a seat!
                        </div>
                    </div>
                </div>
            </div>

            <!-- Profile / Stats Sidebar -->
            <div class="space-y-8">
                <div class="bg-indigo-600 p-8 rounded-3xl shadow-xl text-white relative overflow-hidden group">
                    <div class="absolute -right-8 -bottom-8 w-32 h-32 bg-white/10 rounded-full blur-2xl group-hover:scale-125 transition duration-500"></div>
                    <h3 class="text-xl font-bold mb-6">Profile Summary</h3>
                    <div class="space-y-4 relative z-10">
                        <div class="flex justify-between items-center py-2 border-b border-white/10">
                            <span class="text-indigo-100">Status</span>
                            <span class="bg-indigo-500/50 px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider">Active Member</span>
                        </div>
                        <div class="flex justify-between items-center py-2 border-b border-white/10">
                            <span class="text-indigo-100">Active Bookings</span>
                            <span class="font-bold">0</span>
                        </div>
                    </div>
                </div>

                <div class="bg-white p-8 rounded-3xl shadow-sm border border-slate-100">
                    <h3 class="text-lg font-bold text-slate-900 mb-4">Quick Tips</h3>
                    <ul class="space-y-4 text-sm text-slate-600">
                        <li class="flex gap-2">
                            <span class="text-indigo-500">✔</span>
                            Reserve seats 24h in advance for peak hours.
                        </li>
                        <li class="flex gap-2">
                            <span class="text-indigo-500">✔</span>
                            You can renew books directly from the portal.
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
