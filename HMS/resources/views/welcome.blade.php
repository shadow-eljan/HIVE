@extends('layouts.app')

@section('content')
<div class="relative overflow-hidden bg-white">
    <!-- Grid Decoration -->
    <div class="absolute inset-0 bg-grid opacity-20 pointer-events-none"></div>
    
    <!-- Hero Section -->
    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-24 lg:py-32">
        <div class="lg:grid lg:grid-cols-2 lg:gap-8 items-center">
            <div class="z-10 text-center lg:text-left">
                <h1 class="text-5xl lg:text-7xl font-bold tracking-tight text-slate-900 mb-6">
                    Where Knowledge <br>
                    <span class="text-gradient">Meets Collaboration</span>
                </h1>
                <p class="text-lg text-slate-600 mb-10 max-w-2xl mx-auto lg:mx-0">
                    Discover a sanctuary for readers and a high-performance hub for professionals. 
                    Manage your library and reserve your workspace in one seamless experience.
                </p>
                <div class="flex flex-col sm:flex-row gap-4 justify-center lg:justify-start">
                    <a href="{{ route('login') }}" class="px-8 py-4 bg-indigo-600 text-white font-semibold rounded-2xl hover:bg-indigo-700 transition duration-300 shadow-lg shadow-indigo-200">
                        Get Started
                    </a>
                    <a href="{{ route('member.books.index') }}" class="px-8 py-4 bg-white text-indigo-600 font-semibold rounded-2xl border border-indigo-100 hover:border-indigo-200 hover:bg-indigo-50 transition duration-300">
                        Explore Library
                    </a>
                </div>
            </div>
            
            <div class="mt-16 lg:mt-0 relative">
                <div class="absolute -inset-4 bg-indigo-500/10 blur-3xl rounded-full"></div>
                <div class="relative rounded-3xl overflow-hidden shadow-2xl border border-white/20 glass">
                    <img src="https://images.unsplash.com/photo-1497366216548-37526070297c?auto=format&fit=crop&q=80&w=1200" alt="Modern Library and Co-working Space" class="w-full h-auto transform hover:scale-105 transition duration-700">
                </div>
            </div>
        </div>
    </div>

    <!-- Features Bento Grid -->
    <div class="bg-slate-50 py-24 sm:py-32">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-3xl font-bold text-slate-900">Elevate Your Daily Workspace</h2>
                <p class="mt-4 text-lg text-slate-600">Everything you need to focus, learn, and grow.</p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- Library Feature -->
                <div class="md:col-span-2 relative group">
                    <div class="absolute inset-x-0 bottom-0 h-1/2 bg-gradient-to-t from-slate-900/40 to-transparent rounded-3xl"></div>
                    <div class="bg-white p-8 rounded-3xl shadow-sm border border-slate-100 h-96 flex flex-col justify-end overflow-hidden group-hover:shadow-xl transition duration-300">
                        <img src="https://images.unsplash.com/photo-1507842217343-583bb7270b66?auto=format&fit=crop&q=80&w=1200" class="absolute inset-0 w-full h-full object-cover opacity-10 group-hover:scale-110 transition duration-500" alt="Library">
                        <div class="relative">
                            <h3 class="text-2xl font-bold text-slate-900 mb-2">Smart Library Browsing</h3>
                            <p class="text-slate-600 mb-6">Explore our curated collection of books and digital resources with ease. Check availability and reserve in seconds.</p>
                            <a href="{{ route('member.books.index') }}" class="text-indigo-600 font-semibold flex items-center gap-2 hover:gap-3 transition-all">
                                Browse Books 
                                <span>&rarr;</span>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Booking Feature -->
                <div class="bg-indigo-600 p-8 rounded-3xl shadow-xl flex flex-col justify-center h-96 text-white overflow-hidden relative group">
                    <div class="absolute top-0 right-0 p-8">
                        <svg class="h-12 w-12 text-indigo-400 opacity-50 group-hover:scale-110 transition duration-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold mb-4">Instant Workspace Booking</h3>
                    <p class="text-indigo-100 mb-8 leading-relaxed">Secure your favorite desk or meeting room. Live availability maps help you find the perfect spot instantly.</p>
                    <a href="{{ route('member.seats.index') }}" class="inline-block px-6 py-3 bg-white text-indigo-600 font-bold rounded-xl hover:bg-slate-50 transition duration-300 text-center">
                        Book a Seat
                    </a>
                </div>

                <!-- Amenities List -->
                <div class="bg-white p-8 rounded-3xl shadow-sm border border-slate-100 md:col-span-3">
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-8 text-center">
                        <div>
                            <div class="h-12 w-12 bg-indigo-50 border border-indigo-100 text-indigo-600 rounded-full flex items-center justify-center mx-auto mb-4">
                                <span class="font-bold">Gb</span>
                            </div>
                            <h4 class="font-semibold text-slate-900">Gigabit WiFi</h4>
                        </div>
                        <div>
                            <div class="h-12 w-12 bg-purple-50 border border-purple-100 text-purple-600 rounded-full flex items-center justify-center mx-auto mb-4">
                                <span class="font-bold">☕</span>
                            </div>
                            <h4 class="font-semibold text-slate-900">Premium Coffee</h4>
                        </div>
                        <div>
                            <div class="h-12 w-12 bg-blue-50 border border-blue-100 text-blue-600 rounded-full flex items-center justify-center mx-auto mb-4">
                                <span class="font-bold">🔇</span>
                            </div>
                            <h4 class="font-semibold text-slate-900">Quiet Zones</h4>
                        </div>
                        <div>
                            <div class="h-12 w-12 bg-amber-50 border border-amber-100 text-amber-600 rounded-full flex items-center justify-center mx-auto mb-4">
                                <span class="font-bold">🏪</span>
                            </div>
                            <h4 class="font-semibold text-slate-900">24/7 Access</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
