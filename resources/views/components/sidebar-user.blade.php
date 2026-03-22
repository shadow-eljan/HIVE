@php
    $menuItems = [
        ['route' => 'user.dashboard', 'label' => 'Dashboard', 'icon' => '<rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/>'],
        ['route' => 'user.bookings', 'label' => 'Reservations', 'icon' => '<rect x="2" y="4" width="20" height="14" rx="2"/><path d="M6 8v8m4-8v8m4-8v8m4-8v8"/>'],
        ['route' => 'user.library', 'label' => 'Library', 'icon' => '<path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/>'],
        ['route' => 'user.books', 'label' => 'My Books', 'icon' => '<path d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>'],
        ['route' => 'user.requests', 'label' => 'Usage History', 'icon' => '<circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/>'],
        ['route' => 'profile.show', 'label' => 'My Profile', 'icon' => '<path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/>'],
    ];

    $baseClass = "flex items-center justify-center p-2.5 rounded-xl transition-all duration-300 group relative";
    $navActive = "bg-accent-gradient !text-white shadow-btn-primary scale-[1.02]";
    $navInactive = "text-theme-text-muted hover:text-theme-text-primary hover:bg-theme-accent-subtle hover:scale-[1.02]";
    $iconClass = "w-6 h-6 shrink-0 transition-colors duration-300";
@endphp

{{-- Desktop Sidebar --}}
<aside x-data="{ ready: false }"
       x-init="$nextTick(() => { ready = true })"
       class="hidden md:flex flex-col border-r border-theme-border bg-theme-surface h-screen sticky top-0 transition-all duration-300 ease-in-out z-40"
       :class="$store.sidebar.expanded ? 'w-64' : 'w-20'">

    {{-- Logo Area --}}
    <div class="h-16 w-full items-center justify-center border-b border-theme-border relative mb-4 flex">
        <a href="{{ route('user.dashboard') }}" class="flex items-center justify-center transition-all duration-300 w-full px-4 group">
            <img src="{{ asset('images/hive.png') }}" alt="Hive Full Logo"
                 class="logo-full-only h-8 w-auto object-contain transition-all duration-300 group-hover:scale-105"
                 x-show="$store.sidebar.expanded">
            <img src="{{ asset('images/hive_logo.png') }}" alt="Hive Logo Icon"
                 class="logo-icon-only h-8 w-auto object-contain transition-all duration-300 group-hover:scale-105"
                 x-show="!$store.sidebar.expanded">
        </a>
    </div>
    
    {{-- Navigation --}}
    <nav class="flex-1 flex flex-col gap-2 p-4 pt-0 w-full overflow-y-auto overflow-x-hidden scrollbar-none">
        @foreach($menuItems as $item)
        <a href="{{ route($item['route']) }}" 
           class="{{ $baseClass }} md:px-3 md:py-3 md:justify-start md:gap-3 {{ request()->routeIs($item['route']) ? $navActive : $navInactive }}"
           title="{{ $item['label'] }}">
            
            <svg class="{{ $iconClass }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">{!! $item['icon'] !!}</svg>
            <span class="font-medium whitespace-nowrap overflow-hidden text-sm transition-colors duration-300 hidden md:block" 
                  x-show="$store.sidebar.expanded">{{ $item['label'] }}</span>
            
            @if(request()->routeIs($item['route']))
            <div class="absolute left-0 top-1/2 -translate-y-1/2 w-1 h-8 bg-white rounded-r-md z-20" x-show="!$store.sidebar.expanded"></div>
            @endif
        </a>
        @endforeach
    </nav>
    
    {{-- Footer Logout --}}
    <div class="p-4 border-t border-theme-border w-full mt-auto shrink-0 overflow-hidden">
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

{{-- Mobile Bottom Nav --}}
<nav class="md:hidden fixed bottom-0 inset-x-0 h-16 bg-theme-surface border-t border-theme-border z-9999 flex flex-row items-center justify-around px-4 shadow-[0_-4px_12px_rgba(0,0,0,0.05)]">
    @foreach($menuItems as $item)
    <a href="{{ route($item['route']) }}" 
       class="flex flex-col items-center justify-center p-2 rounded-xl transition-all duration-300 relative {{ request()->routeIs($item['route']) ? 'text-amber-dark scale-110' : 'text-theme-text-muted' }}"
       title="{{ $item['label'] }}">
        
        <svg class="w-6 h-6 transition-colors duration-300" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">{!! $item['icon'] !!}</svg>
        
        @if(request()->routeIs($item['route']))
        <div class="absolute -bottom-1 w-1 h-1 bg-amber-dark rounded-full"></div>
        @endif
    </a>
    @endforeach
</nav>