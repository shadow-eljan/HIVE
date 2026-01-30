@extends('layouts.app')

@section('title', 'Welcome - HMS Platform')

@section('content')
<div class="min-h-screen flex flex-col">
    <!-- Header -->
    <header class="bg-white shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <div class="flex items-center">
                    <img src="{{ asset('images/hive.png') }}" alt="Logo" class="h-8">
                </div>
                <div class="flex items-center gap-4">
                    <a href="{{ route('google.login') }}" class="px-6 py-2 bg-white border-2 border-charcoal text-charcoal rounded-lg text-sm font-black uppercase tracking-widest hover:bg-charcoal hover:text-white transition shadow-sm">
                        Sign in with Google
                    </a>
                    <a href="{{ route('dashboard') }}" class="px-6 py-2 bg-charcoal text-white rounded-lg text-sm font-black uppercase tracking-widest hover:bg-amber hover:text-charcoal transition shadow-sm">
                        Dashboard
                    </a>
                </div>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="flex-1 flex items-center justify-center px-4 py-12">
        <div class="max-w-6xl w-full">
            <div class="text-center mb-16">
                <h1 class="text-5xl font-bold text-charcoal mb-4">HMS: Co-Working & Library</h1>
                <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                    A unified platform for managing workspace bookings and physical book borrowing workflows efficiently.
                </p>
            </div>

            <div class="flex justify-center mb-12">
                <a href="{{ route('google.login') }}" class="px-8 py-4 bg-charcoal text-white rounded-lg text-lg font-black uppercase tracking-widest hover:bg-amber hover:text-charcoal transition shadow-lg active:scale-95 group">
                    Sign in with Google <span class="ml-2 transition-transform group-hover:translate-x-1 inline-block">→</span>
                </a>
            </div>

            <div class="grid md:grid-cols-2 gap-8 max-w-4xl mx-auto">
                <!-- Co-working Card -->
                <div class="bg-white border-2 border-dashed border-gray-300 rounded-xl p-8 hover:border-crimson transition-all cursor-pointer">
                    <div class="w-20 h-20 bg-jack-grey rounded-lg flex items-center justify-center mx-auto mb-6">
                        <svg class="w-10 h-10 text-charcoal" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold text-charcoal mb-3 text-center">Co-working Space</h3>
                    <p class="text-gray-600 text-center">Real-time table availability, slot booking, and seat reservation.</p>
                </div>

                <!-- Library Card -->
                <div class="bg-white border-2 border-dashed border-gray-300 rounded-xl p-8 hover:border-crimson transition-all cursor-pointer">
                    <div class="w-20 h-20 bg-jack-grey rounded-lg flex items-center justify-center mx-auto mb-6">
                        <svg class="w-10 h-10 text-charcoal" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold text-charcoal mb-3 text-center">Library Management</h3>
                    <p class="text-gray-600 text-center">Browse catalog, request books, and track physical holdings status.</p>
                </div>
            </div>
        </div>
    </main>
</div>
@endsection
