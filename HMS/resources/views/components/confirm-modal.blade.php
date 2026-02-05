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
     class="relative z-[100]"
     x-show="show"
     x-cloak>
    
    <!-- Backdrop -->
    <div x-show="show" 
         x-transition:enter="ease-out duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="ease-in duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         class="fixed inset-0 bg-charcoal/80 backdrop-blur-sm transition-opacity"></div>

    <!-- Modal -->
    <div class="fixed inset-0 z-10 overflow-y-auto">
        <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
            <div x-show="show"
                 x-transition:enter="ease-out duration-300"
                 x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                 x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                 x-transition:leave="ease-in duration-200"
                 x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
                 x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                 @click.away="cancel()"
                 class="relative transform overflow-hidden rounded-3xl bg-white p-8 text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-lg">
                
                <div class="absolute top-0 right-0 pt-6 pr-6">
                    <button @click="cancel()" class="text-gray-400 hover:text-charcoal transition-colors">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <div class="sm:flex sm:items-start">
                    <div :class="{
                        'bg-amber/10 text-amber-600': type === 'warning',
                        'bg-red-100 text-red-600': type === 'danger',
                        'bg-blue-100 text-blue-600': type === 'info'
                    }" class="mx-auto flex h-16 w-16 flex-shrink-0 items-center justify-center rounded-2xl sm:mx-0">
                        <template x-if="type === 'warning'">
                            <svg class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z" />
                            </svg>
                        </template>
                        <template x-if="type === 'danger'">
                            <svg class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z" />
                                </svg>
                        </template>
                    </div>
                    <div class="mt-3 text-center sm:ml-6 sm:mt-0 sm:text-left">
                        <h3 class="text-2xl font-black text-charcoal leading-tight tracking-tighter" x-text="title"></h3>
                        <div class="mt-4">
                            <p class="text-sm font-medium text-gray-500 leading-relaxed" x-text="message"></p>
                        </div>
                    </div>
                </div>

                <div class="mt-8 flex flex-col sm:flex-row-reverse gap-3">
                    <button @click="confirm()" 
                            type="button" 
                            :class="{
                                'bg-charcoal hover:bg-amber hover:text-charcoal': type === 'warning',
                                'bg-red-600 hover:bg-red-700': type === 'danger'
                            }"
                            class="inline-flex w-full justify-center rounded-2xl px-8 py-4 text-xs font-black uppercase tracking-widest text-white shadow-xl transition-all active:scale-95 sm:w-auto" 
                            x-text="confirmText"></button>
                    <button @click="cancel()" 
                            type="button" 
                            class="inline-flex w-full justify-center rounded-2xl bg-jack-grey px-8 py-4 text-xs font-black uppercase tracking-widest text-charcoal hover:bg-gray-200 transition-all active:scale-95 sm:w-auto" 
                            x-text="cancelText"></button>
                </div>
            </div>
        </div>
    </div>
</div>
