<header class="bg-white shadow-sm fixed top-0 left-0 right-0 z-50">
    <div class="px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-16">
            <a href="/" class="flex items-center hover:opacity-80 transition">
                <img src="{{ asset('images/hive.png') }}" alt="Logo" class="h-8">
                <span class="ml-4 text-sm text-gray-600">HMS Platform</span>
            </a>
            
            <div class="flex items-center space-x-4">
                @auth
                    <!-- Notifications Dropdown -->
                    <div class="relative" x-data="{ 
                        open: false, 
                        unreadCount: {{ Auth::user()->unreadNotifications->count() }},
                        async markAllRead() {
                            if (this.unreadCount === 0) return;
                            try {
                                await fetch('{{ route('notifications.readAll') }}', {
                                    method: 'POST',
                                    headers: {
                                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                        'Accept': 'application/json'
                                    }
                                });
                                this.unreadCount = 0;
                            } catch (e) {
                                console.error('Failed to mark notifications as read');
                            }
                        }
                    }">
                        <button @click="open = !open" class="relative p-2 text-gray-400 hover:text-charcoal transition-colors rounded-full hover:bg-gray-100">
                            <span class="sr-only">Notifications</span>
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path></svg>
                            
                            <span x-show="unreadCount > 0" class="absolute top-1 right-1 w-2.5 h-2.5 bg-crimson rounded-full border-2 border-white"></span>
                        </button>

                        <!-- Dropdown Panel -->
                        <div x-show="open" 
                             @click.away="open = false"
                             x-transition:enter="transition ease-out duration-200"
                             x-transition:enter-start="opacity-0 translate-y-2"
                             x-transition:enter-end="opacity-100 translate-y-0"
                             x-transition:leave="transition ease-in duration-150"
                             x-transition:leave-start="opacity-100 translate-y-0"
                             x-transition:leave-end="opacity-0 translate-y-2"
                             class="absolute right-0 mt-2 w-80 bg-white rounded-2xl shadow-xl border border-gray-100 z-50 overflow-hidden"
                             style="display: none;">
                            
                            <div class="px-4 py-3 border-b border-gray-100 flex justify-between items-center bg-gray-50/50">
                                <div class="flex items-center gap-2">
                                    <h3 class="text-xs font-black text-charcoal uppercase tracking-widest">Notifications</h3>
                                    <span x-show="unreadCount > 0" x-text="unreadCount + ' New'" class="text-[9px] bg-charcoal text-white px-2 py-0.5 rounded-full font-bold"></span>
                                </div>
                                <button @click="markAllRead()" x-show="unreadCount > 0" class="text-[9px] font-black uppercase tracking-widest text-amber hover:text-charcoal transition-colors flex items-center gap-1">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                    Mark Read
                                </button>
                            </div>

                            <div class="max-h-80 overflow-y-auto">
                                @forelse(Auth::user()->unreadNotifications as $notification)
                                    <a href="{{ $notification->data['url'] ?? '#' }}" class="block px-4 py-3 hover:bg-jack-grey transition-colors border-b border-gray-50 last:border-0 group">
                                        <div class="flex items-start gap-3">
                                            <div class="w-2 h-2 mt-1.5 bg-amber rounded-full flex-shrink-0 group-hover:scale-110 transition-transform"></div>
                                            <div>
                                                <p class="text-xs font-bold text-charcoal">{{ $notification->data['message'] ?? 'New Notification' }}</p>
                                                <p class="text-[10px] text-gray-400 mt-0.5">{{ $notification->created_at->diffForHumans() }}</p>
                                                <p class="text-[10px] font-medium text-gray-500 mt-1">
                                                    by <span class="text-charcoal font-bold">{{ $notification->data['user_name'] ?? 'User' }}</span>
                                                </p>
                                            </div>
                                        </div>
                                    </a>
                                @empty
                                    <div class="px-4 py-8 text-center">
                                        <div class="inline-flex items-center justify-center w-10 h-10 rounded-full bg-gray-100 text-gray-300 mb-2">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path></svg>
                                        </div>
                                        <p class="text-xs text-gray-400 font-medium">No new notifications</p>
                                    </div>
                                @endforelse
                            </div>
                        </div>
                    </div>

                    <span class="text-[10px] font-black bg-jack-grey px-3 py-1 rounded-full text-charcoal uppercase tracking-widest border border-gray-100">
                        {{ str_replace('_', ' ', Auth::user()->role) }}
                    </span>
                    @if(Auth::user()->avatar)
                    <a href="{{ route('profile.show') }}" class="flex items-center">
                        <img src="{{ Auth::user()->avatar ?? 'https://ui-avatars.com/api/?name='.urlencode(Auth::user()->name).'&size=40&background=DC142C&color=fff&bold=true' }}" 
                             alt="Profile" 
                             class="w-10 h-10 rounded-full border-2 border-jack-grey shadow-sm hover:border-amber transition object-cover">
                    </a>
                    @else
                        <button class="w-10 h-10 bg-gray-200 rounded-full flex items-center justify-center text-charcoal hover:bg-gray-300 font-black">
                            {{ substr(Auth::user()->name, 0, 1) }}
                        </button>
                    @endif
                @endauth
            </div>
        </div>
    </div>
</header>