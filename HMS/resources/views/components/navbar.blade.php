<header class="bg-white shadow-sm fixed top-0 left-0 right-0 z-50">
    <div class="px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-16">
            <a href="/" class="flex items-center hover:opacity-80 transition">
                <img src="{{ asset('images/hive.png') }}" alt="Logo" class="h-8">
                <span class="ml-4 text-sm text-gray-600">HMS Platform</span>
            </a>
            
            <div class="flex items-center space-x-4">
                @auth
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