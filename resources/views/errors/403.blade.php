@extends('layouts.admin')

@section('title', '403 Forbidden - HMS Platform')

@section('content')
<div class="px-8 py-8 lg:px-10 lg:py-10 w-full relative transition-all duration-300 flex flex-col min-h-full">
    
    {{-- Hexagon Pattern Overlay --}}
    <div class="fixed inset-0 pointer-events-none z-0" 
         style="background-image: url('{{ asset('images/hexagon-pattern.png') }}'); 
                background-repeat: repeat; 
                background-size: 750px; 
                opacity: 0.085;"></div>

    <div class="w-full relative z-10 flex flex-col flex-1">
        
        <!-- Dashboard Header -->
        <div class="flex flex-col md:flex-row justify-between items-start md:items-end mb-10 gap-4">
            <div>
                <h1 class="font-sans text-4xl font-semibold text-theme-text-primary mb-2" style="letter-spacing: -0.03em; line-height: 1.1">Restricted Zone</h1>
                <p class="text-sm text-theme-text-muted">You don't have the clearance level required to access this area.</p>
            </div>
            
            <div class="flex items-center gap-4">
                <a href="{{ route('admin.dashboard') }}" 
                   class="px-6 py-2.5 bg-accent-gradient text-white rounded-full text-sm font-medium border-[1.5px] border-amber shadow-btn-primary ring-4 ring-amber/5 hover:-translate-y-1 hover:shadow-btn-primary-hover transition-all duration-300 ease-in-out active:scale-95 inline-flex items-center gap-2 group">
                    <svg class="w-4 h-4 transition-transform group-hover:-translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                    Return to Dashboard
                </a>
            </div>
        </div>

        <div class="flex flex-col flex-1 min-h-[500px]">
            <!-- Main Content Area -->
            <div class="flex-1 bg-theme-surface rounded-[1.25rem] shadow-sm border border-theme-border overflow-hidden p-8 lg:p-12 relative flex flex-col items-start justify-center">
                <div class="absolute top-8 left-8 lg:top-10 lg:left-10 z-20">
                    <div class="flex items-center gap-2 mb-1">
                        <div class="w-1.5 h-1.5 bg-crimson rounded-full animate-pulse"></div>
                        <div class="text-[9px] font-bold text-theme-text-primary uppercase tracking-[0.2em] font-sans">System Gateway</div>
                    </div>
                    <div class="text-[9px] font-bold text-theme-text-muted uppercase tracking-widest font-sans">Authentication Locked</div>
                </div>

                <div class="max-w-2xl mt-12 mb-8">
                    <!-- Hexagon + Lock Icon -->
                    <div class="relative w-24 h-24 flex items-center justify-center mb-8">
                        <svg class="absolute inset-0 w-full h-full text-crimson/20" viewBox="0 0 100 100" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <polygon points="50,2 93,27 93,73 50,98 7,73 7,27" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" class="fill-crimson/5"/>
                        </svg>
                        <div class="relative z-10 text-crimson">
                            <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z" />
                            </svg>
                        </div>
                    </div>
                    
                    <h2 class="font-sans text-3xl font-semibold text-theme-text-primary tracking-tight mb-4">Clearance Check Failed</h2>
                    <p class="text-[0.9375rem] text-theme-text-muted leading-relaxed mb-10">
                        {{ $exception->getMessage() ?: "The current user profile does not hold the super-administrator authorization privileges required to view or modify this directory." }}
                    </p>

                    <div class="flex flex-wrap items-center gap-4">
                        <button onclick="window.history.back()" 
                           class="px-6 py-2.5 bg-theme-bg text-theme-text-muted rounded-full text-sm font-medium border border-theme-border hover:border-amber hover:text-amber-700 hover:bg-white hover:-translate-y-1 hover:shadow-md transition-all duration-300 ease-in-out active:scale-95 inline-flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                            Go Back
                        </button>
                    </div>
                </div>
                
                {{-- Decorative Large Hexagon on the right --}}
                <div class="absolute -right-32 -bottom-32 w-[600px] h-[600px] text-theme-border opacity-30 pointer-events-none overflow-hidden">
                    <svg class="w-full h-full" viewBox="0 0 100 100" fill="none" preserveAspectRatio="xMidYMid meet">
                        <polygon points="50,2 93,27 93,73 50,98 7,73 7,27" stroke="currentColor" stroke-width="0.5" class="fill-transparent"/>
                        <polygon points="50,15 80,33 80,67 50,85 20,67 20,33" stroke="currentColor" stroke-width="0.5" class="fill-transparent"/>
                    </svg>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection
