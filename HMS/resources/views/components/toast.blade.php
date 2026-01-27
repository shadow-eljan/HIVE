@if(session('success') || session('error') || $errors->any())
    <div x-data="{ show: true }" 
         x-init="setTimeout(() => show = false, 5000)"
         x-show="show"
         x-cloak
         x-transition:enter="transition ease-out duration-500"
         x-transition:enter-start="opacity-0 translate-x-24 blur-sm"
         x-transition:enter-end="opacity-100 translate-x-0 blur-0"
         x-transition:leave="transition ease-in duration-400"
         x-transition:leave-start="opacity-100 translate-x-0 blur-0"
         x-transition:leave-end="opacity-0 translate-x-24 blur-sm"
         class="fixed top-24 right-10 z-[200] flex flex-col gap-4 pointer-events-none">
        
        @if(session('success'))
            <div class="pointer-events-auto px-8 py-5 bg-charcoal/95 backdrop-blur-md text-white rounded-[2rem] font-black text-[10px] uppercase tracking-[0.2em] flex items-center gap-5 shadow-[0_30px_60px_rgba(0,0,0,0.4)] border border-white/10 min-w-[320px]">
                <div class="w-2.5 h-2.5 bg-green-500 rounded-full shadow-[0_0_15px_#22C55E]"></div>
                <div class="flex-1">{{ session('success') }}</div>
                <button @click="show = false" class="text-white/20 hover:text-white transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>
        @endif

        @if(session('error') || $errors->any())
            <div class="pointer-events-auto px-8 py-5 bg-crimson/95 backdrop-blur-md text-white rounded-[2rem] font-black text-[10px] uppercase tracking-[0.2em] flex items-center gap-5 shadow-[0_30px_60px_rgba(220,20,44,0.4)] border border-white/10 min-w-[320px]">
                <div class="w-2.5 h-2.5 bg-white rounded-full shadow-[0_0_15px_rgba(255,255,255,0.8)] animate-pulse"></div>
                <div class="flex-1">{{ session('error') ?? $errors->first() }}</div>
                <button @click="show = false" class="text-white/40 hover:text-white transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>
        @endif
    </div>
@endif
