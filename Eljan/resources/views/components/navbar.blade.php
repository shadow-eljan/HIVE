<header class="bg-white shadow-sm fixed top-0 left-0 right-0 z-50">
    <div class="px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-16">
            <div class="flex items-center">
                <span class="text-2xl font-bold text-amber">⬡HIVE</span>
                <span class="ml-4 text-sm text-gray-600">HMS Platform</span>
            </div>
            
            <div class="flex items-center space-x-4">
                @auth
                    <span class="text-sm text-gray-600 uppercase">{{ Auth::user()->role ?? 'ADMIN' }}</span>
                    <button class="w-10 h-10 bg-gray-200 rounded-full flex items-center justify-center text-charcoal hover:bg-gray-300">
                        P
                    </button>
                @endauth
            </div>
        </div>
    </div>
</header>