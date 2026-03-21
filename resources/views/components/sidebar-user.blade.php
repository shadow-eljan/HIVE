<aside x-data="{ ready: false }"
       x-init="$nextTick(() => { ready = true })"
       class="fixed bottom-0 w-full h-[60px] bg-theme-surface border-t border-theme-border z-50 flex flex-row justify-around items-center px-2 md:relative md:border-t-0 md:flex-col md:border-r md:h-screen md:justify-start md:px-0 shadow-sm md:w-64"
       :class="[$store.sidebar.expanded ? 'md:w-64' : 'md:w-20!', ready ? 'md:transition-all md:duration-300 md:ease-in-out' : '']">

    {{-- Logo Area (Desktop Only) --}}
    {{-- Logo Area (Desktop Only) --}}
    <div class="hidden md:flex h-16 w-full items-center justify-center border-b border-theme-border relative mb-4">
        <a href="{{ route('user.dashboard') }}" class="flex items-center justify-center transition-all duration-300 w-full px-4 group">
            <img src="{{ asset('images/hive.png') }}" alt="Hive Full Logo"
                 class="logo-full-only h-8 w-auto object-contain transition-all duration-300 group-hover:scale-105">
            <img src="{{ asset('images/hive_logo.png') }}" alt="Hive Logo Icon"
                 class="logo-icon-only h-8 w-auto object-contain transition-all duration-300 group-hover:scale-105">
        </a>
    </div>
    
    {{-- Navigation --}}
    <nav class="
        flex flex-row w-full justify-between gap-1
        md:flex-col md:flex-1 md:gap-2 md:p-4 md:w-full md:justify-start md:overflow-y-auto
    ">
        
        @php
            // Base classes
            $baseClass = "flex items-center justify-center p-2 rounded-xl transition-all duration-300 group relative";
            $desktopClass = "md:px-3 md:py-3 md:justify-start md:gap-3";
            
            // Active: gradient background with forced white text
            $navActive    = "bg-accent-gradient !text-white shadow-btn-primary scale-[1.02]";
            
            // Inactive: muted text with hover effects
            $navInactive  = "text-theme-text-muted hover:text-theme-text-primary hover:bg-theme-accent-subtle hover:scale-[1.02]";
            
            // Text/Icon classes
            $contentClass = "font-medium whitespace-nowrap overflow-hidden text-sm transition-colors duration-300";
            $iconClass    = "w-6 h-6 shrink-0 transition-colors duration-300";
        @endphp

        {{-- Dashboard --}}
        <a href="{{ route('user.dashboard') }}" 
           class="{{ $baseClass }} {{ $desktopClass }} {{ request()->routeIs('user.dashboard') ? $navActive : $navInactive }}"
           title="Dashboard">
            
            <svg class="{{ $iconClass }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg>
            <span class="{{ $contentClass }} hidden md:block" x-show="$store.sidebar.expanded">Dashboard</span>
            
            {{-- Active Indicator (Desktop only) --}}
            @if(request()->routeIs('user.dashboard'))
            <div class="hidden md:block absolute left-0 top-1/2 -translate-y-1/2 w-1 h-8 bg-white rounded-r-md z-20" x-show="!$store.sidebar.expanded" x-cloak></div>
            @endif
        </a>
        
        {{-- Reservations --}}
        <a href="{{ route('user.bookings') }}" 
           class="{{ $baseClass }} {{ $desktopClass }} {{ request()->routeIs('user.bookings') ? $navActive : $navInactive }}" 
           title="Reservations">
            <svg class="{{ $iconClass }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="4" width="20" height="14" rx="2"/><path d="M6 8v8m4-8v8m4-8v8m4-8v8"/></svg>
            <span class="{{ $contentClass }} hidden md:block" x-show="$store.sidebar.expanded">Reservations</span>
            
            @if(request()->routeIs('user.bookings'))
            <div class="hidden md:block absolute left-0 top-1/2 -translate-y-1/2 w-1 h-8 bg-white rounded-r-md z-20" x-show="!$store.sidebar.expanded" x-cloak></div>
            @endif
        </a>
        
        {{-- Library --}}
        <a href="{{ route('user.library') }}" 
            class="{{ $baseClass }} {{ $desktopClass }} {{ request()->routeIs('user.library') ? $navActive : $navInactive }}" 
            title="Library">
            <svg class="{{ $iconClass }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>
            <span class="{{ $contentClass }} hidden md:block" x-show="$store.sidebar.expanded">Library</span>
            
            @if(request()->routeIs('user.library'))
            <div class="hidden md:block absolute left-0 top-1/2 -translate-y-1/2 w-1 h-8 bg-white rounded-r-md z-20" x-show="!$store.sidebar.expanded" x-cloak></div>
            @endif
        </a>

        {{-- My Books --}}
        <a href="{{ route('user.books') }}" 
           class="{{ $baseClass }} {{ $desktopClass }} {{ request()->routeIs('user.books') ? $navActive : $navInactive }}" 
           title="My Books">
            <svg class="{{ $iconClass }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
            <span class="{{ $contentClass }} hidden md:block" x-show="$store.sidebar.expanded">My Books</span>
            
            @if(request()->routeIs('user.books'))
            <div class="hidden md:block absolute left-0 top-1/2 -translate-y-1/2 w-1 h-8 bg-white rounded-r-md z-20" x-show="!$store.sidebar.expanded" x-cloak></div>
            @endif
        </a>
        
        {{-- History --}}
        <a href="{{ route('user.requests') }}" 
            class="{{ $baseClass }} {{ $desktopClass }} {{ request()->routeIs('user.requests') ? $navActive : $navInactive }}" 
            title="History">
            <svg class="{{ $iconClass }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
            <span class="{{ $contentClass }} hidden md:block" x-show="$store.sidebar.expanded">Usage History</span>
            
            @if(request()->routeIs('user.requests'))
            <div class="hidden md:block absolute left-0 top-1/2 -translate-y-1/2 w-1 h-8 bg-white rounded-r-md z-20" x-show="!$store.sidebar.expanded" x-cloak></div>
            @endif
        </a>
        
        {{-- Profile --}}
        <a href="{{ route('profile.show') }}" 
           class="{{ $baseClass }} {{ $desktopClass }} {{ request()->routeIs('profile.show') ? $navActive : $navInactive }}" 
           title="Profile">
            <svg class="{{ $iconClass }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
            <span class="{{ $contentClass }} hidden md:block" x-show="$store.sidebar.expanded">My Profile</span>
            
            @if(request()->routeIs('profile.show'))
            <div class="hidden md:block absolute left-0 top-1/2 -translate-y-1/2 w-1 h-8 bg-white rounded-r-md z-20" x-show="!$store.sidebar.expanded" x-cloak></div>
            @endif
        </a>
    </nav>
    
    {{-- Footer (Desktop Only) --}}
    <div class="hidden md:block p-4 border-t border-theme-border w-full mt-auto shrink-0">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" 
                    class="flex items-center gap-3 w-full px-3 py-3 rounded-xl text-theme-text-muted hover:bg-red-50 hover:text-red-500 transition-colors group relative overflow-hidden"
                    title="Log Out">
                <svg class="w-6 h-6 shrink-0 relative z-10 transition-colors" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
                <span class="font-medium whitespace-nowrap overflow-hidden text-sm relative z-10 transition-colors" x-show="$store.sidebar.expanded">Log Out</span>
            </button>
        </form>
    </div>
</aside>