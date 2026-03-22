@php
    $menuItems = [
        ['route' => 'admin.dashboard', 'label' => 'Dashboard', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 3.055A9.001 9.001 0 1020.945 13H11V3.055z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.488 9H15V3.512A9.025 9.025 0 0120.488 9z"></path>'],
        ['route' => 'admin.analytics', 'label' => 'Analytics', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>'],
        ['route' => 'admin.bookings', 'label' => 'Approvals', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>'],
        ['route' => 'admin.tables', 'label' => 'Tables', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>'],
        ['route' => 'admin.books', 'label' => 'Inventory', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>'],
        ['route' => 'admin.returns', 'label' => 'Returns', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M11 15l-3-3m0 0l3-3m-3 3h8M3 12a9 9 0 1118 0 9 9 0 01-18 0z"></path>'],
        ['route' => 'admin.members', 'label' => 'Members', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>'],
        ['route' => 'profile.show', 'label' => 'Profile', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>'],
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
        <a href="{{ route('admin.dashboard') }}" class="flex items-center justify-center transition-all duration-300 w-full px-4 group">
            <img src="{{ asset('images/hive.png') }}" alt="Hive Full Logo"
                 class="logo-full-only h-8 w-auto object-contain transition-all duration-300 group-hover:scale-105"
                 x-show="$store.sidebar.expanded">
            <img src="{{ asset('images/hive_logo.png') }}" alt="Hive Logo Icon"
                 class="logo-icon-only h-8 w-auto object-contain transition-all duration-300 group-hover:scale-105"
                 x-show="!$store.sidebar.expanded">
        </a>
    </div>
    
    {{-- Administration Label --}}
    <div x-show="$store.sidebar.expanded" class="hidden md:block text-[10px] font-black text-theme-text-muted mb-2 tracking-[0.2em] uppercase px-6 w-full">Administration</div>

    {{-- Navigation --}}
    <nav class="flex-1 flex flex-col gap-2 p-4 pt-0 w-full overflow-y-auto overflow-x-hidden scrollbar-none">
        @foreach($menuItems as $item)
        <a href="{{ route($item['route']) }}" 
           class="{{ $baseClass }} md:px-3 md:py-3 md:justify-start md:gap-3 {{ request()->routeIs($item['route']) ? $navActive : $navInactive }}"
           title="{{ $item['label'] }}">
            
            <svg class="{{ $iconClass }}" viewBox="0 0 24 24" fill="none" stroke="currentColor">{!! $item['icon'] !!}</svg>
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
        <form method="POST" action="{{ route('logout') }}" id="logout-form-admin" @submit.prevent="window.dispatchEvent(new CustomEvent('confirm', { 
            detail: { 
                title: 'Admin Exit', 
                message: 'Confirm exit from the administrative panel?', 
                confirmText: 'Log Out',
                onConfirm: () => $el.submit() 
            } 
        }))">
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
<nav class="md:hidden fixed bottom-0 inset-x-0 h-16 bg-theme-surface border-t border-theme-border z-9999 flex flex-row items-center justify-around px-2 shadow-[0_-4px_12px_rgba(0,0,0,0.05)] overflow-x-auto scrollbar-none">
    @foreach($menuItems as $item)
    <a href="{{ route($item['route']) }}" 
       class="flex flex-col items-center justify-center p-2 min-w-[56px] rounded-xl transition-all duration-300 relative {{ request()->routeIs($item['route']) ? 'text-amber-dark scale-110' : 'text-theme-text-muted' }}"
       title="{{ $item['label'] }}">
        
        <svg class="w-5 h-5 transition-colors duration-300" viewBox="0 0 24 24" fill="none" stroke="currentColor">{!! $item['icon'] !!}</svg>
        
        @if(request()->routeIs($item['route']))
        <div class="absolute -bottom-1 w-1 h-1 bg-amber-dark rounded-full"></div>
        @endif
    </a>
    @endforeach
</nav>