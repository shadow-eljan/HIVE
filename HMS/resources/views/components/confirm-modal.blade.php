<div x-data="{ 
        show: false, 
        title: '', 
        message: '', 
        confirmCallback: null,
        cancelCallback: null,
        confirmText: 'Confirm',
        cancelText: 'Cancel',
        type: 'warning',

        open(options) {
            this.title = options.title || 'Are you sure?';
            this.message = options.message || '';
            this.confirmText = options.confirmText || 'Confirm';
            this.cancelText = options.cancelText || 'Cancel';
            this.confirmCallback = options.onConfirm || null;
            this.cancelCallback = options.onCancel || null;
            this.type = options.type || 'warning';
            this.show = true;
        },

        confirm() {
            if (this.confirmCallback) this.confirmCallback();
            this.show = false;
        },

        cancel() {
            if (this.cancelCallback) this.cancelCallback();
            this.show = false;
        }
     }"
     x-on:confirm.window="open($event.detail)"
     class="relative z-9999"
     x-show="show"
     x-on:keydown.escape.window="cancel()"
     x-cloak>
    
    <!-- Backdrop -->
    <div x-show="show" 
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         class="fixed inset-0 bg-charcoal/60 backdrop-blur-md transition-opacity"></div>

    <!-- Modal Container -->
    <div class="fixed inset-0 z-10 overflow-y-auto">
        <div class="flex min-h-full items-end justify-center p-6 text-center sm:items-center sm:p-0">
            <div x-show="show"
                 x-transition:enter="transition ease-out duration-300"
                 x-transition:enter-start="opacity-0 translate-y-8 sm:translate-y-0 sm:scale-90"
                 x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                 x-transition:leave="transition ease-in duration-200"
                 x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
                 x-transition:leave-end="opacity-0 translate-y-8 sm:translate-y-0 sm:scale-90"
                 @click.away="cancel()"
                 class="relative transform overflow-hidden rounded-[2.5rem] bg-theme-surface p-10 text-left shadow-2xl border border-theme-border/50 transition-all sm:my-8 sm:w-full sm:max-w-lg">
                
                <div class="sm:flex sm:items-start gap-8">
                    <div :class="{
                        'bg-amber/10 text-amber-600 border border-amber/20': type === 'warning',
                        'bg-crimson/10 text-crimson border border-crimson/20': type === 'danger',
                        'bg-blue-50 text-blue-600 border border-blue-100': type === 'info'
                    }" class="mx-auto flex h-20 w-20 shrink-0 items-center justify-center rounded-3xl sm:mx-0 shadow-sm">
                        <template x-if="type === 'warning'">
                            <svg class="h-10 w-10" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z" />
                            </svg>
                        </template>
                        <template x-if="type === 'danger'">
                            <svg class="h-10 w-10" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z" />
                                </svg>
                        </template>
                    </div>
                    
                    <div class="mt-4 text-center sm:mt-0 sm:text-left">
                        <h3 class="font-display text-3xl font-bold text-theme-text-primary leading-tight tracking-tight" x-text="title"></h3>
                        <div class="mt-3">
                            <p class="text-sm font-medium text-theme-text-muted leading-relaxed" x-text="message"></p>
                        </div>
                    </div>
                </div>

                <div class="mt-10 flex flex-col sm:flex-row-reverse gap-4">
                    <button @click="confirm()" 
                            type="button" 
                            :class="{
                                'bg-accent-gradient text-white border-amber shadow-btn-primary hover:shadow-btn-primary-hover': type === 'warning',
                                'bg-crimson text-white border-crimson shadow-lg shadow-crimson/20 hover:bg-red-700': type === 'danger'
                            }"
                            class="inline-flex w-full justify-center rounded-full px-10 py-4 text-[10px] font-black uppercase tracking-[0.2em] transition-all hover:-translate-y-1 active:scale-95 sm:w-auto border-[1.5px]" 
                            x-text="confirmText"></button>
                    
                    <button @click="cancel()" 
                            type="button" 
                            class="inline-flex w-full justify-center rounded-full bg-theme-bg px-10 py-4 text-[10px] font-black uppercase tracking-[0.2em] text-theme-text-muted border border-theme-border hover:bg-gray-50 transition-all hover:-translate-y-1 active:scale-95 sm:w-auto" 
                            x-text="cancelText"></button>
                </div>
            </div>
        </div>
    </div>
</div>
