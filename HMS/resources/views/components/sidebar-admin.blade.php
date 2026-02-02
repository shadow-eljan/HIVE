<aside class="bg-white min-h-screen border-r border-gray-200 fixed left-0 top-16 overflow-y-auto transition-all duration-300 z-40 shadow-sm"
       :class="sidebarMinimized ? 'w-20' : 'w-64'">
    <div class="p-4 flex flex-col h-[calc(100vh-64px)] justify-between">
        <div>
            <!-- Toggle Button -->
            <button @click="sidebarMinimized = !sidebarMinimized" 
                    class="w-full mb-8 flex items-center justify-center p-3 bg-jack-grey hover:bg-amber/20 text-charcoal rounded-2xl transition shadow-sm group">
                <span class="transition-transform duration-300" :class="sidebarMinimized ? 'rotate-180' : ''">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 19l-7-7 7-7m8 14l-7-7 7-7"></path></svg>
                </span>
                <span x-show="!sidebarMinimized" x-transition.opacity class="ml-3 text-[10px] font-black uppercase tracking-widest">Collapse View</span>
            </button>

            <div x-show="!sidebarMinimized" x-transition class="text-[10px] font-black text-gray-400 mb-6 tracking-[0.2em] uppercase px-2">Administration Panel</div>
            
            <nav class="space-y-2">
                @php
                    $menuItems = [
                        ['route' => 'admin.dashboard', 'label' => 'Admin Dashboard', 'icon' => '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 3.055A9.001 9.001 0 1020.945 13H11V3.055z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.488 9H15V3.512A9.025 9.025 0 0120.488 9z"></path></svg>'],
                        ['route' => 'admin.bookings', 'label' => 'Booking Approvals', 'icon' => '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>'],
                        ['route' => 'admin.tables', 'label' => 'Table Management', 'icon' => '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>'],
                        ['route' => 'admin.books', 'label' => 'Library Inventory', 'icon' => '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>'],
                        ['route' => 'admin.returns', 'label' => 'Books Returned', 'icon' => '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M11 15l-3-3m0 0l3-3m-3 3h8M3 12a9 9 0 1118 0 9 9 0 01-18 0z"></path></svg>'],
                        ['route' => 'admin.members', 'label' => 'Member Management', 'icon' => '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>'],
                        ['route' => 'profile.show', 'label' => 'My Profile', 'icon' => '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>'],
                    ];
                @endphp

                @foreach($menuItems as $item)
                <a href="{{ route($item['route']) }}" 
                   class="flex items-center px-4 py-4 rounded-2xl transition-all duration-300 group {{ request()->routeIs($item['route']) ? 'bg-charcoal text-white shadow-xl shadow-charcoal/20 scale-[1.02]' : 'text-gray-500 hover:bg-jack-grey hover:scale-[1.02]' }}"
                   :class="sidebarMinimized ? 'justify-center' : ''">
                    <span class="transition-transform group-hover:scale-110" :class="sidebarMinimized ? '' : 'mr-4'">{!! $item['icon'] !!}</span>
                    <span x-show="!sidebarMinimized" x-transition.opacity class="text-xs font-black uppercase tracking-widest">{{ $item['label'] }}</span>
                </a>
                @endforeach
            </nav>
        </div>
        
        <div class="pt-6 border-t border-gray-100">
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
                        class="w-full flex items-center p-4 rounded-2xl text-crimson hover:bg-crimson/10 transition active:scale-95 group"
                        :class="sidebarMinimized ? 'justify-center' : ''">
                    <span class="transition-transform group-hover:-translate-x-1" :class="sidebarMinimized ? '' : 'mr-4'">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                    </span>
                    <span x-show="!sidebarMinimized" x-transition.opacity class="text-[10px] font-black uppercase tracking-widest">Log Out</span>
                </button>
            </form>
        </div>
    </div>
</aside>