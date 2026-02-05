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

            <div x-show="!sidebarMinimized" x-transition class="text-[10px] font-black text-gray-400 mb-6 tracking-[0.2em] uppercase px-2">Member Panel</div>
            
            <nav class="space-y-2">
                @php
                    $userMenuItems = [
                        ['route' => 'user.dashboard', 'label' => 'User Dashboard', 'icon' => '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path></svg>'],
                        ['route' => 'user.bookings', 'label' => 'Co-working Space', 'icon' => '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9.75 17L9 21h6l-.75-4M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>'],
                        ['route' => 'user.library', 'label' => 'Library Resources', 'icon' => '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>'],
                        ['route' => 'user.library.my-books', 'label' => 'My Books', 'icon' => '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z"></path></svg>'],
                        ['route' => 'user.requests', 'label' => 'Usage History', 'icon' => '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path></svg>'],
                        ['route' => 'profile.show', 'label' => 'My Profile', 'icon' => '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>'],
                    ];
                @endphp

                @foreach($userMenuItems as $item)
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
            <form method="POST" action="{{ route('logout') }}" id="logout-form-user" @submit.prevent="window.dispatchEvent(new CustomEvent('confirm', { 
                detail: { 
                    title: 'System Exit', 
                    message: 'Are you sure you want to terminate your current session?', 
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