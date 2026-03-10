<header class="h-16 bg-theme-surface border-b border-theme-border flex items-center justify-between px-6 md:px-8 shrink-0 z-50"
    x-data="{ 
        notifOpen: false, 
        notifications: @js(Auth::user()->unreadNotifications->map(fn($n) => [
            'id' => $n->id,
            'title' => $n->data['title'] ?? 'Notification',
            'message' => $n->data['message'] ?? '',
            'type' => $n->data['type'] ?? 'info',
            'time' => $n->created_at->diffForHumans(),
            'url' => $n->data['url'] ?? '#',
            'read' => false
        ])),
        get unreadCount() {
            return this.notifications.filter(n => !n.read).length;
        },
        markAllRead() {
            fetch('{{ route('notifications.readAll') }}', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                }
            }).then(response => {
                if (response.ok) {
                    this.notifications = this.notifications.map(n => ({ ...n, read: true }));
                }
            });
        },
        markAsRead(notif) {
            if (notif.read) return;
            fetch('{{ url('/notifications') }}/' + notif.id + '/read', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                }
            }).then(response => {
                if (response.ok) {
                    notif.read = true;
                    if (notif.url && notif.url !== '#') {
                        setTimeout(() => {
                            window.location.href = notif.url;
                        }, 100);
                    }
                }
            });
        }
    }">
    
    {{-- Left Side: Hamburger --}}
    <div class="flex items-center gap-4">
        {{-- Hamburger Toggle (Desktop) --}}
        <button @click="$store.sidebar.toggle()" 
                class="hidden md:flex bg-white border-none rounded-lg p-1.5 text-theme-text-muted hover:text-amber transition-colors focus:outline-none">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
            </svg>
        </button>
        
        {{-- Mobile Logo (Visible only on mobile) --}}
        <div class="md:hidden flex items-center gap-2">
             <img src="{{ asset('images/hive.png') }}" alt="Hive" class="h-8 w-auto">
        </div>
    </div>
    
    {{-- Right Side --}}
    <div class="flex items-center gap-4">
        <div class="relative" @click.outside="notifOpen = false">
            <button @click="notifOpen = !notifOpen"
                    class="relative w-10 h-10 rounded-xl flex items-center justify-center text-theme-text-muted hover:bg-gray-50 hover:text-charcoal border border-transparent hover:border-gray-200 transition-all">
                <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/>
                    <path d="M13.73 21a2 2 0 0 1-3.46 0"/>
                </svg>
                <div x-show="unreadCount > 0" class="absolute top-2 right-2 w-2 h-2 bg-crimson rounded-full ring-2 ring-white" style="display: none;"></div>
            </button>

            {{-- Notifications Dropdown --}}
            <div x-show="notifOpen"
                 x-transition:enter="transition ease-out duration-200"
                 x-transition:enter-start="opacity-0 translate-y-2 scale-95"
                 x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                 x-transition:leave="transition ease-in duration-150"
                 x-transition:leave-start="opacity-100 translate-y-0 scale-100"
                 x-transition:leave-end="opacity-0 translate-y-2 scale-95"
                 class="absolute right-0 top-full mt-2 w-80 bg-white rounded-2xl shadow-xl border border-gray-100 overflow-hidden z-50 origin-top-right transition-all"
                 style="display: none;">
                <div class="px-5 py-4 border-b border-gray-50 flex items-center justify-between">
                    <div class="font-bold text-charcoal">Notifications</div>
                    <span x-show="unreadCount > 0" class="text-[0.65rem] font-bold text-gray-400 uppercase tracking-widest" x-text="unreadCount + ' New'"></span>
                    <span x-show="unreadCount === 0" class="text-[0.65rem] font-bold text-gray-400 uppercase tracking-widest" style="display: none;">All caught up</span>
                </div>
                <div class="max-h-96 overflow-y-auto">
                    {{-- All Read Banner --}}
                    <template x-if="unreadCount === 0 && notifications.length > 0">
                        <div class="px-5 py-2.5 bg-gray-50/50 border-b border-gray-50 text-center">
                            <span class="text-[0.65rem] font-bold text-gray-400 uppercase tracking-widest">All notifications read</span>
                        </div>
                    </template>

                    {{-- Empty State --}}
                    <template x-if="notifications.length === 0">
                        <div class="px-8 py-12 text-center">
                            <div class="w-12 h-12 bg-gray-50 rounded-2xl flex items-center justify-center mx-auto mb-4">
                                <svg class="w-6 h-6 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                            </div>
                            <p class="text-xs font-bold text-gray-400 uppercase tracking-widest">No new notifications</p>
                        </div>
                    </template>

                    <template x-for="notif in notifications" :key="notif.id">
                        <div @click="markAsRead(notif)" 
                             class="px-5 py-4 border-b border-gray-50 last:border-0 transition-colors group"
                             :class="{ 
                                 'opacity-50 cursor-default': notif.read,
                                 'hover:bg-gray-50 cursor-pointer': !notif.read
                             }">
                            <div class="flex items-start gap-3">
                                <div :class="{
                                    'bg-red-50 text-red-500': !notif.read && (notif.type === 'urgent' || notif.type === 'Seat' || notif.type === 'CoworkingTable'),
                                    'bg-blue-50 text-blue-500': !notif.read && (notif.type === 'info' || notif.type === 'Book'),
                                    'bg-gray-50 text-gray-400': notif.read
                                }" class="w-8 h-8 rounded-lg flex items-center justify-center shrink-0">
                                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path x-show="notif.type !== 'Book' && notif.type !== 'info'" d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x-show="notif.type !== 'Book' && notif.type !== 'info'" x1="12" y1="9" x2="12" y2="13"/><line x-show="notif.type !== 'Book' && notif.type !== 'info'" x1="12" y1="17" x2="12.01" y2="17"/>
                                        <circle x-show="notif.type === 'Book' || notif.type === 'info'" cx="12" cy="12" r="10"/><line x-show="notif.type === 'Book' || notif.type === 'info'" x1="12" y1="16" x2="12" y2="12"/><line x-show="notif.type === 'Book' || notif.type === 'info'" x1="12" y1="8" x2="12.01" y2="8"/>
                                    </svg>
                                </div>
                                <div class="flex-1">
                                    <div class="text-sm font-bold mb-0.5" :class="notif.read ? 'text-gray-400' : 'text-charcoal'" x-text="notif.title"></div>
                                    <div class="text-xs text-gray-500 line-clamp-2" x-text="notif.message"></div>
                                    <div class="text-[0.6rem] font-bold text-gray-400 uppercase tracking-widest mt-1.5" x-text="notif.time"></div>
                                </div>
                            </div>
                        </div>
                    </template>
                </div>
                <div class="p-2 border-t border-gray-50" x-show="unreadCount > 0">
                    <button @click="markAllRead()" class="w-full py-2 bg-gray-50 hover:bg-gray-100 rounded-xl text-xs font-bold text-gray-500 transition-colors uppercase tracking-widest">Mark all as read</button>
                </div>
            </div>
        </div>
        
        {{-- User Menu Trigger --}}
        <div class="relative" x-data="{ userMenuOpen: false }">
            <button @click="userMenuOpen = !userMenuOpen" @click.outside="userMenuOpen = false"
                    class="flex items-center gap-3 pl-1 pr-3 py-1 rounded-xl hover:bg-gray-50 border border-transparent hover:border-gray-200 transition-all group"
                    :class="{ 'bg-gray-50 border-gray-200': userMenuOpen }">
                
                <div class="h-9 w-9 rounded-lg bg-accent-gradient flex items-center justify-center text-sm font-bold text-white shadow-btn-primary">
                    {{ substr(Auth::user()->name, 0, 3) }}
                </div>
                
                <div class="flex-col items-start hidden sm:flex">
                    <span class="text-xs font-bold text-charcoal leading-none mb-0.5">{{ Auth::user()->name }}</span>
                    <span class="text-[0.65rem] font-bold text-gray-400 uppercase tracking-wider">{{ Auth::user()->role ?? 'Member' }}</span>
                </div>
                
                <svg class="w-4 h-4 text-gray-400 group-hover:text-charcoal transition-transform duration-200 ml-1" 
                     :class="{ 'rotate-180': userMenuOpen }"
                     viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <polyline points="6 9 12 15 18 9"/>
                </svg>
            </button>
            
            {{-- Dropdown Menu --}}
            <div x-show="userMenuOpen"
                 x-transition:enter="transition ease-out duration-200"
                 x-transition:enter-start="opacity-0 translate-y-2"
                 x-transition:enter-end="opacity-100 translate-y-0"
                 x-transition:leave="transition ease-in duration-150"
                 x-transition:leave-start="opacity-100 translate-y-0"
                 x-transition:leave-end="opacity-0 translate-y-2"
                 class="absolute right-0 top-full mt-2 w-72 bg-white rounded-2xl shadow-xl border border-gray-100 overflow-hidden z-60 origin-top-right text-left"
                 style="display: none;">
                
                {{-- Dropdown Header --}}
                <div class="px-5 py-4 bg-gray-50 border-b border-gray-100">
                    <div class="font-bold text-charcoal">{{ Auth::user()->name }}</div>
                    <div class="text-xs font-medium text-gray-400">{{ Auth::user()->email }}</div>
                </div>
                
                {{-- Menu Items --}}
                <div class="p-2 flex flex-col gap-1">
                    <a href="{{ route('profile.show') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl hover:bg-theme-accent-subtle hover:scale-[1.02] text-theme-text-muted hover:text-charcoal transition-all group">
                        <div class="w-5 h-5 flex items-center justify-center text-theme-text-muted group-hover:text-charcoal">
                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                        </div>
                        <span class="text-sm font-medium">My Profile</span>
                    </a>
                    
                    @if(Auth::user()->role === 'member')
                    <a href="{{ route('user.bookings') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl hover:bg-theme-accent-subtle hover:scale-[1.02] text-theme-text-muted hover:text-charcoal transition-all group">
                        <div class="w-5 h-5 flex items-center justify-center text-theme-text-muted group-hover:text-charcoal">
                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="4" width="20" height="14" rx="2"/><path d="M6 8v8m4-8v8m4-8v8m4-8v8"/></svg>
                        </div>
                        <span class="text-sm font-medium">My Reservations</span>
                    </a>
                    
                    <a href="{{ route('user.requests') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl hover:bg-theme-accent-subtle hover:scale-[1.02] text-theme-text-muted hover:text-charcoal transition-all group">
                        <div class="w-5 h-5 flex items-center justify-center text-theme-text-muted group-hover:text-charcoal">
                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                        </div>
                        <span class="text-sm font-medium">Usage History</span>
                    </a>
                    @endif
                    
                    @if(in_array(Auth::user()->role, ['admin', 'super_admin']))
                    <a href="{{ route('admin.bookings') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl hover:bg-theme-accent-subtle hover:scale-[1.02] text-theme-text-muted hover:text-charcoal transition-all group">
                        <div class="w-5 h-5 flex items-center justify-center text-theme-text-muted group-hover:text-charcoal">
                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                        <span class="text-sm font-medium">Approvals</span>
                    </a>

                    <a href="{{ route('admin.returns') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl hover:bg-theme-accent-subtle hover:scale-[1.02] text-theme-text-muted hover:text-charcoal transition-all group">
                        <div class="w-5 h-5 flex items-center justify-center text-theme-text-muted group-hover:text-charcoal">
                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M11 15l-3-3m0 0l3-3m-3 3h8M3 12a9 9 0 1118 0 9 9 0 01-18 0z"></path></svg>
                        </div>
                        <span class="text-sm font-medium">Returns</span>
                    </a>
                    @endif
                    
                    
                    <div class="h-px bg-gray-100 my-1"></div>
                    
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="w-full flex items-center gap-3 px-3 py-2.5 rounded-xl hover:bg-red-50 text-theme-text-muted hover:text-red-600 transition-colors group text-left">
                            <div class="w-5 h-5 flex items-center justify-center text-theme-text-muted group-hover:text-red-500">
                                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
                            </div>
                            <span class="text-sm font-medium">Log Out</span>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</header>