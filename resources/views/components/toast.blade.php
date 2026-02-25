<div x-data="{ 
    toasts: [],
    addToast(message, type = 'success') {
        const id = Date.now();
        this.toasts.push({ id, message, type });
        setTimeout(() => this.removeToast(id), 5000);
    },
    removeToast(id) {
        this.toasts = this.toasts.filter(t => t.id !== id);
    }
}" 
@notify.window="addToast($event.detail.message, $event.detail.type)"
x-init="
    @if(session('success')) addToast('{{ session('success') }}', 'success'); @endif
    @if(session('error')) addToast('{{ session('error') }}', 'error'); @endif
    @if($errors->any()) addToast('{{ $errors->first() }}', 'error'); @endif
"
class="fixed top-24 right-10 z-[200] flex flex-col gap-4 pointer-events-none">
    
    <template x-for="toast in toasts" :key="toast.id">
        <div x-show="true"
             x-transition:enter="transition ease-out duration-500"
             x-transition:enter-start="opacity-0 translate-x-24 blur-sm"
             x-transition:enter-end="opacity-100 translate-x-0 blur-0"
             x-transition:leave="transition ease-in duration-400"
             x-transition:leave-start="opacity-100 translate-x-0 blur-0"
             x-transition:leave-end="opacity-0 translate-x-24 blur-sm"
             class="pointer-events-auto px-8 py-5 backdrop-blur-md text-white rounded-[2rem] font-black text-[10px] uppercase tracking-[0.2em] flex items-center gap-5 min-w-[320px] transition-all"
             :class="toast.type === 'success' ? 'bg-charcoal/95 border border-white/10 shadow-[0_30px_60px_rgba(0,0,0,0.4)]' : 'bg-crimson/95 border border-white/10 shadow-[0_30px_60px_rgba(220,20,44,0.4)]'">
            
            <div class="w-2.5 h-2.5 rounded-full" 
                 :class="toast.type === 'success' ? 'bg-green-500 shadow-[0_0_15px_#22C55E]' : 'bg-white shadow-[0_0_15px_rgba(255,255,255,0.8)] animate-pulse'"></div>
            
            <div class="flex-1" x-text="toast.message"></div>
            
            <button @click="removeToast(toast.id)" class="text-white/20 hover:text-white transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
        </div>
    </template>
</div>
